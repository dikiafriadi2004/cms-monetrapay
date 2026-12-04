<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use App\Traits\RespondsWithError;
use Illuminate\Http\Request;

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
        if (in_array($campaign->status, ['sent', 'sending'], true)) {
            if ($campaign->status === 'sending') {
                return $this->respondError('Kampanye ini sedang dikirim. Tunggu hingga selesai.');
            }

            return $this->respondError('Kampanye ini sudah pernah dikirim.');
        }

        $activeCount = NewsletterSubscriber::active()->count();

        if ($activeCount === 0) {
            return $this->respondError('Tidak ada subscriber aktif untuk menerima newsletter.');
        }

        $campaign->update([
            'status' => 'sending',
            'recipients_count' => $activeCount,
        ]);

        $siteName = Setting::get('site_name', 'general') ?? config('app.name');
        $fromAddress = config('mail.from.address');

        // Dispatch job instead of sending synchronously
        \App\Jobs\SendNewsletterCampaign::dispatch(
            $campaign,
            $fromAddress,
            $siteName,
        )->onQueue('default');

        AuditLog::record('newsletter.dispatched', [
            'campaign_id' => $campaign->id,
            'recipients' => $activeCount,
        ]);

        return redirect()->route('admin.newsletter.campaigns.index')
            ->with('success', "Campaign '{$campaign->subject}' sedang dikirim ke {$activeCount} subscriber di background.");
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
