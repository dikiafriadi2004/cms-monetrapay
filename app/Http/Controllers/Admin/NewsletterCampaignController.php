<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendNewsletterToSubscriber;
use App\Models\AuditLog;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use App\Services\MailConfigService;
use App\Traits\RespondsWithError;
use Illuminate\Bus\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;

class NewsletterCampaignController extends Controller
{
    use RespondsWithError;

    public function index()
    {
        $campaigns = NewsletterCampaign::with('user')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $activeCount = NewsletterSubscriber::active()->count();

        return view('admin.newsletter.campaigns', compact('campaigns', 'activeCount'));
    }

    public function create()
    {
        $activeCount = NewsletterSubscriber::active()->count();

        return view('admin.newsletter.create-campaign', compact('activeCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $campaign = NewsletterCampaign::create([
            'user_id' => auth()->id(),
            'subject' => $validated['subject'],
            'content' => $validated['content'],
            'status' => 'draft',
            'recipients_count' => NewsletterSubscriber::active()->count(),
        ]);

        return redirect()->route('admin.newsletter.campaigns.show', $campaign)
            ->with('success', 'Kampanye berhasil dibuat. Periksa dan kirim saat siap.');
    }

    public function show(NewsletterCampaign $campaign)
    {
        $activeCount = NewsletterSubscriber::active()->count();

        return view('admin.newsletter.show-campaign', compact('campaign', 'activeCount'));
    }

    public function send(NewsletterCampaign $campaign)
    {
        if ($campaign->isSent()) {
            return $this->respondError('Kampanye ini sudah pernah dikirim.');
        }

        if ($campaign->isSending()) {
            return $this->respondError('Kampanye ini sedang dalam proses pengiriman. Mohon tunggu hingga selesai.');
        }
        $subscribers = NewsletterSubscriber::active()->get();
        if ($subscribers->isEmpty()) {
            return $this->respondError('Tidak ada subscriber aktif untuk menerima newsletter.');
        }
        // Apply latest mail config
        app(MailConfigService::class)->apply();
        // Mark sending while the batch is queued; final status/sent_count
        // are set by the batch's finally() callback, which runs once every
        // job has either succeeded or failed (then() would never fire when
        // any job fails permanently, leaving the campaign stuck at sending).
        $campaign->update([
            'status' => 'sending',
            'recipients_count' => $subscribers->count(),
            'sent_count' => 0,
            'sent_at' => null,
        ]);
        $siteName = Setting::get('site_name', 'general') ?? config('app.name');
        $campaignId = $campaign->id;
        $total = $subscribers->count();
        $jobs = $subscribers
            ->map(fn ($subscriber) => new SendNewsletterToSubscriber($subscriber, $campaign, $siteName))
            ->all();
        Bus::batch($jobs)
            ->name("newsletter-campaign-{$campaignId}")
            ->allowFailure()
            ->finally(function (Batch $batch) use ($campaignId, $total) {
                $campaign = NewsletterCampaign::find($campaignId);
                if (! $campaign) {
                    return;
                }
                // Guard: per-job failed() may have already finalized the
                // campaign as failed; only finalize if still sending.
                if ($campaign->status !== 'sending') {
                    return;
                }
                $failed = $batch->failedJobs();
                $campaign->update([
                    'status' => $failed >= $total ? 'failed' : 'sent',
                    'sent_count' => max(0, $total - $failed),
                    'sent_at' => $failed >= $total ? null : now(),
                ]);
            })
            ->catch(function (Batch $batch, \Throwable $e) use ($campaignId) {
                \Illuminate\Support\Facades\Log::error('Newsletter campaign batch error', [
                    'campaign_id' => $campaignId,
                    'error' => $e->getMessage(),
                ]);
            })
            ->dispatch();
        AuditLog::record('newsletter.sent', [
            'campaign_id' => $campaign->id,
            'dispatched' => $subscribers->count(),
        ]);
        return back()->with('success', "Newsletter sedang dikirim ke {$subscribers->count()} subscriber melalui queue.");
    }

    public function destroy(NewsletterCampaign $campaign)
    {
        if ($campaign->status === 'sending') {
            return $this->respondError('Tidak bisa menghapus kampanye yang sedang dikirim.');
        }
        $campaign->delete();

        return redirect()->route('admin.newsletter.campaigns.index')
            ->with('success', 'Kampanye berhasil dihapus.');
    }
}
