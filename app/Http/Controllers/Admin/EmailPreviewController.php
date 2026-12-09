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
    /** Index — list semua template email yang bisa di-preview. */
    public function index(): View
    {
        return view('admin.email-preview.index');
    }

    /** Preview: password reset email. */
    public function resetPassword(): View
    {
        return view('emails.reset-password', [
            'url' => url('/reset-password/preview-token-not-real'),
        ]);
    }

    /** Preview: konfirmasi ke pengirim form kontak. */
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

    /** Preview: notifikasi admin saat ada pesan kontak masuk. */
    public function contactNotification(): View
    {
        $submission = ContactSubmission::latest()->first()
            ?? (object) [
                'id'         => 0,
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

    /** Preview: balasan admin ke pengirim form kontak. */
    public function contactReply(): View
    {
        // view menggunakan $contact (bukan $submission)
        $contact = ContactSubmission::latest()->first()
            ?? (object) [
                'name'       => 'Contoh Pengguna',
                'email'      => 'preview@example.com',
                'message'    => 'Saya ingin mendaftar sebagai agen.',
                'created_at' => now(),
            ];

        $replyMessage = "Halo,\n\nTerima kasih telah menghubungi kami. Tim kami akan segera membantu Anda.\n\nSalam,\nTim Support";
        $adminName    = 'Tim Support';

        return view('emails.contact-reply', compact('contact', 'replyMessage', 'adminName'));
    }

    /** Preview: newsletter blast ke subscriber. */
    public function newsletterBlast(): View
    {
        $campaign = NewsletterCampaign::latest()->first()
            ?? (object) [
                'subject' => 'Preview: Newsletter Blast',
                'content' => '<p>Halo Mitra!</p><p>Ini adalah preview tampilan email newsletter Anda.</p>'
                    . '<h2>Judul Bagian</h2><p>Isi konten newsletter di sini.</p>',
                'user'    => (object) ['name' => 'Admin'],
            ];

        $subscriber = NewsletterSubscriber::latest()->first()
            ?? (object) [
                'name'               => 'Contoh Subscriber',
                'email'              => 'preview@example.com',
                'unsubscribe_token'  => 'preview-token-not-real',
                'confirmation_token' => 'preview-token-not-real',
            ];

        $unsubscribeUrl = url('/newsletter/unsubscribe/preview-token-not-real');

        return view('emails.newsletter-blast', compact('campaign', 'subscriber', 'unsubscribeUrl'));
    }

    /** Preview: konfirmasi langganan newsletter. */
    public function newsletterConfirm(): View
    {
        $subscriber = NewsletterSubscriber::latest()->first()
            ?? (object) [
                'name'               => 'Contoh Subscriber',
                'email'              => 'preview@example.com',
                'confirmation_token' => 'preview-token-not-real',
            ];

        return view('emails.newsletter-confirm', compact('subscriber'));
    }
}
