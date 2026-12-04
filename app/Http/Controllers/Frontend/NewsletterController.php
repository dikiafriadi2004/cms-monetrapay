<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    /**
     * Subscribe (with double opt-in flow).
     */
    public function subscribe(Request $request)
    {
        // Honeypot
        if (filled($request->input('website'))) {
            return back()->with('newsletter_error', 'Subscribe gagal. Coba lagi.');
        }

        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'name' => ['nullable', 'string', 'max:100'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $key = 'newsletter:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->with('newsletter_error', 'Terlalu banyak percobaan. Coba lagi nanti.');
        }
        RateLimiter::hit($key, 3600);

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $validated['email']]);

        // Already confirmed and active — short-circuit
        if ($subscriber->exists && $subscriber->isActive()) {
            return back()->with('newsletter_success', 'Email Anda sudah terdaftar dan aktif.');
        }

        $subscriber->fill([
            'name' => $validated['name'] ?? $subscriber->name,
            'confirmation_token' => NewsletterSubscriber::generateToken(),
            'unsubscribed_at' => null, // re-activate on resubscribe
            'ip_address' => $request->ip(),
        ]);
        if (empty($subscriber->unsubscribe_token)) {
            // PERMANEN — tidak pernah diubah setelah dibuat
            $subscriber->unsubscribe_token = Str::random(64);
        }
        $subscriber->save();

        // Kirim email konfirmasi (dengan queue jika tersedia)
        app(\App\Services\MailConfigService::class)->apply();
        try {
            Mail::to($subscriber->email)
                ->queue(new \App\Mail\ConfirmSubscription($subscriber));
        } catch (\Throwable $e) {
            report($e);
            // Fallback: kirim sync jika queue tidak tersedia
            try {
                Mail::to($subscriber->email)
                    ->send(new \App\Mail\ConfirmSubscription($subscriber));
            } catch (\Throwable $e2) {
                report($e2);
            }
        }

        return back()->with('newsletter_success', 'Cek email Anda untuk konfirmasi langganan!');
    }

    /**
     * Confirm subscription via emailed token.
     */
    public function confirm(string $token)
    {
        $subscriber = NewsletterSubscriber::where('confirmation_token', $token)->firstOrFail();

        if (! $subscriber->isConfirmed()) {
            $subscriber->update([
                'confirmed_at' => now(),
                'confirmation_token' => null,
            ]);
        }

        return view('frontend.newsletter.confirmed', compact('subscriber'));
    }

    /**
     * One-click unsubscribe via token.
     */
    public function unsubscribe(string $token)
    {
        $subscriber = NewsletterSubscriber::where('unsubscribe_token', $token)
            ->orWhere('confirmation_token', $token) // backward compat
            ->firstOrFail();

        $subscriber->update(['unsubscribed_at' => now()]);

        return view('frontend.newsletter.unsubscribed', compact('subscriber'));
    }
}
