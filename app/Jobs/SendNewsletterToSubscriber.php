<?php
namespace App\Jobs;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
class SendNewsletterToSubscriber implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public int $tries = 3;
    public int $backoff = 60;
    public function __construct(
        protected NewsletterSubscriber $subscriber,
        protected NewsletterCampaign $campaign,
        protected string $siteName,
    ) {}
    public function handle(): void
    {
        // Permanent unsubscribe token (never rotated by confirmation)
        $token = $this->subscriber->unsubscribe_token
            ?: $this->subscriber->confirmation_token;
        $unsubUrl = url(route('newsletter.unsubscribe', $token, false));
        Mail::send(
            'emails.newsletter-blast',
            [
                'campaign'        => $this->campaign,
                'subscriber'      => $this->subscriber,
                'siteName'        => $this->siteName,
                'unsubscribeUrl'  => $unsubUrl,
            ],
            function ($mail) {
                $mail->to($this->subscriber->email, $this->subscriber->name ?? '')
                    ->subject($this->campaign->subject)
                    ->from(
                        config('mail.from.address'),
                        $this->siteName
                    );
            }
        );
    }
    /**
     * The job failed after all retries. Mark the campaign as failed only
     * when every job in its batch has failed (no delivery succeeded).
     */
    public function failed(\Throwable $e): void
    {
        Log::error('Newsletter delivery to subscriber failed permanently', [
            'campaign_id'   => $this->campaign->id,
            'subscriber_id' => $this->subscriber->id,
            'error'         => $e->getMessage(),
        ]);
        $campaign = $this->campaign->fresh();
        if (! $campaign || $campaign->status !== 'sending') {
            return;
        }
        $allFailed = true;
        if ($this->batchId) {
            $batch = \Illuminate\Support\Facades\Bus::findBatch($this->batchId);
            // Any successful delivery keeps the campaign out of "failed".
            $allFailed = $batch && $batch->failedJobs() >= $batch->totalJobs;
        } else {
            // Not batched — treat this single permanent failure as fatal for
            // a campaign that has no successful deliveries recorded.
            $allFailed = true;
        }
        if ($allFailed) {
            $campaign->update(['status' => 'failed']);
        }
    }
}
