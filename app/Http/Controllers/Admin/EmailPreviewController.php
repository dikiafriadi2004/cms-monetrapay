<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use Illuminate\View\View;

/**
 * Email preview — renders email templates in the browser.
 * Only registered as routes in local/staging environments (see web.php).
 * Protected by auth middleware — admin login required.
 */
class EmailPreviewController extends Controller
{
    /**
     * Preview: password reset email.
     */
    public function resetPassword(): View
    {
        return view('emails.reset-password', [
            'url' => url('/reset-password/preview-token-not-real'),
        ]);
    }

    /**
     * Preview: contact confirmation email sent to the submitter.
     * Uses the most recent real submission if one exists, otherwise a placeholder.
     */
    public function contactConfirmation(): View
    {
        $submission = ContactSubmission::latest()->first()
            ?? (object) [
                'name'       => 'Contoh Pengguna',
                'phone'      => '08123456789',
                'email'      => 'preview@example.com',
                'city'       => 'Jakarta Selatan',
                'subject'    => 'Daftar Agen/Reseller',
                'message'    => 'Halo, saya tertarik untuk bergabung sebagai agen. Mohon informasi lebih lanjut.',
                'created_at' => now(),
            ];

        return view('emails.contact-confirmation', compact('submission'));
    }

    /**
     * Preview: contact notification email sent to the admin.
     */
    public function contactNotification(): View
    {
        $submission = ContactSubmission::latest()->first()
            ?? (object) [
                'name'       => 'Contoh Pengguna',
                'phone'      => '08123456789',
                'email'      => 'preview@example.com',
                'city'       => 'Jakarta Selatan',
                'subject'    => 'Kendala teknis',
                'message'    => 'Saya mengalami masalah saat transaksi.',
                'created_at' => now(),
                'ip_address' => '127.0.0.1',
            ];

        return view('emails.contact-notification', compact('submission'));
    }

    /**
     * Preview: contact reply email sent from admin to submitter.
     */
    public function contactReply(): View
    {
        $submission = ContactSubmission::latest()->first()
            ?? (object) [
                'name'       => 'Contoh Pengguna',
                'phone'      => '08123456789',
                'email'      => 'preview@example.com',
                'message'    => 'Saya ingin mendaftar sebagai agen.',
                'created_at' => now(),
            ];

        $replyMessage = "Halo,\n\nTerima kasih telah menghubungi kami. Tim kami akan segera membantu Anda.\n\nSalam,\nTim Support";
        $adminName    = 'Tim Support';

        return view('emails.contact-reply', compact('submission', 'replyMessage', 'adminName'));
    }

    /**
     * Preview: newsletter blast email.
     * Uses the most recent real campaign and subscriber if available.
     */
    public function newsletterBlast(): View
    {
        $campaign = NewsletterCampaign::latest()->first()
            ?? (object) [
                'subject' => 'Preview: Newsletter Blast',
                'content' => '<p>Halo Mitra!</p><p>Ini adalah preview tampilan email newsletter Anda.</p><h2>Judul Bagian</h2><p>Isi konten newsletter di sini.</p>',
                'user'    => (object) ['name' => 'Admin'],
            ];

        $subscriber = NewsletterSubscriber::latest()->first()
            ?? (object) [
                'name'  => 'Contoh Subscriber',
                'email' => 'preview@example.com',
            ];

        $unsubscribeUrl = url('/newsletter/unsubscribe/preview-token-not-real');

        return view('emails.newsletter-blast', compact('campaign', 'subscriber', 'unsubscribeUrl'));
    }
}
