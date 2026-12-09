@extends('admin.layouts.app')
@section('title', 'Preview Template Email')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Preview Template Email</h1>
            <p class="text-sm text-slate-500 mt-1">Lihat tampilan email sebelum dikirim ke pengguna.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-200">
            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            Hanya tersedia di environment local/staging
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

        {{-- Reset Password --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-content:center text-xl flex items-center justify-center">🔑</div>
                <div>
                    <h3 class="font-semibold text-slate-800 text-sm">Reset Password</h3>
                    <p class="text-xs text-slate-400">Dikirim saat user lupa password</p>
                </div>
            </div>
            <a href="{{ route('admin.email-preview.reset-password') }}"
               target="_blank"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Lihat Preview
            </a>
        </div>

        {{-- Konfirmasi Kontak --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center text-xl">✅</div>
                <div>
                    <h3 class="font-semibold text-slate-800 text-sm">Konfirmasi Kontak</h3>
                    <p class="text-xs text-slate-400">Dikirim ke pengirim form kontak</p>
                </div>
            </div>
            <a href="{{ route('admin.email-preview.contact-confirmation') }}"
               target="_blank"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Lihat Preview
            </a>
        </div>

        {{-- Notifikasi Admin --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center text-xl">🔔</div>
                <div>
                    <h3 class="font-semibold text-slate-800 text-sm">Notifikasi Admin</h3>
                    <p class="text-xs text-slate-400">Dikirim ke admin saat ada pesan masuk</p>
                </div>
            </div>
            <a href="{{ route('admin.email-preview.contact-notification') }}"
               target="_blank"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Lihat Preview
            </a>
        </div>

        {{-- Balasan Kontak --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-purple-50 flex items-center justify-center text-xl">↩️</div>
                <div>
                    <h3 class="font-semibold text-slate-800 text-sm">Balasan Kontak</h3>
                    <p class="text-xs text-slate-400">Balasan admin ke pengguna</p>
                </div>
            </div>
            <a href="{{ route('admin.email-preview.contact-reply') }}"
               target="_blank"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Lihat Preview
            </a>
        </div>

        {{-- Newsletter Blast --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-teal-50 flex items-center justify-center text-xl">📧</div>
                <div>
                    <h3 class="font-semibold text-slate-800 text-sm">Newsletter Blast</h3>
                    <p class="text-xs text-slate-400">Template email kampanye newsletter</p>
                </div>
            </div>
            <a href="{{ route('admin.email-preview.newsletter-blast') }}" target="_blank"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Lihat Preview
            </a>
        </div>

        {{-- Newsletter Konfirmasi --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-cyan-50 flex items-center justify-center text-xl">📩</div>
                <div>
                    <h3 class="font-semibold text-slate-800 text-sm">Konfirmasi Newsletter</h3>
                    <p class="text-xs text-slate-400">Email konfirmasi subscribe newsletter</p>
                </div>
            </div>
            <a href="{{ route('admin.email-preview.newsletter-confirm') }}" target="_blank"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Lihat Preview
            </a>
        </div>

    </div>

    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-700">
        <strong>Catatan:</strong> Preview menggunakan data real terbaru dari database. Halaman ini hanya muncul di environment <code class="bg-blue-100 px-1 rounded">local</code> dan <code class="bg-blue-100 px-1 rounded">staging</code> — tidak tersedia di production.
    </div>
</div>
@endsection
