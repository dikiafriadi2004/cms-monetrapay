<?php

namespace App\Jobs;

use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Services\MailConfigService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendNewsletterCampaign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries = 1;

    public function __construct(
        public NewsletterCampaign $campaign,
        public string $fromAddress,
        public string $fromName,
    ) {}

    public function handle(): void
    {
        app(MailConfigService::class)->apply();

        $subscribers = NewsletterSubscriber::active()->get();
        $sent = 0;
        $failed = 0;

        foreach ($subscribers as $subscriber) {
            try {
                $unsubUrl = url('/newsletter/unsubscribe/' . ($subscriber->unsubscribe_token ?? $subscriber->confirmation_token ?? $subscriber->id));
                Mail::send('emails.newsletter-blast', [
                    'campaign'       => $this->campaign,
                    'subscriber'     => $subscriber,
                    'unsubscribeUrl' => $unsubUrl,
                ], function ($mail) use ($subscriber) {
                    $mail->to($subscriber->email, $subscriber->name ?? '')
                         ->subject($this->campaign->subject)
                         ->from($this->fromAddress, $this->fromName);
                });
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                report($e);
            }
        }

        // Update campaign status: all-failed -> 'failed', otherwise 'sent'
        if ($sent === 0 && $failed > 0) {
            $this->campaign->update([
                'status'     => 'failed',
                'sent_count' => $sent,
            ]);
        } else {
            $this->campaign->update([
                'status'     => 'sent',
                'sent_at'    => now(),
                'sent_count' => $sent,
            ]);
        }
    }

    public function failed(\Throwable $e): void
    {
        $this->campaign->update([
            'status'  => 'failed',
            'sent_at' => null,
        ]);
        \Illuminate\Support\Facades\Log::error('Newsletter campaign job failed', [
            'campaign_id' => $this->campaign->id,
            'error' => $e->getMessage(),
        ]);
    }
}
