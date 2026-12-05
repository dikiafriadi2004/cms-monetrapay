# Fix: Homepage settings tidak tersimpan & Page Editor (GrapesJS) rusak

Base commit: `0c97eeb2d8f4720ce9e923309e720010761f00b5`
Tanggal: 2026-11-21

## MASALAH 1 — Setting Homepage (statistik, testimoni, layanan, about, CTA) tidak tersimpan

### Temuan
Form di `resources/views/admin/settings/partials/homepage.blade.php` dan key yang dibaca frontend (`frontend/home.blade.php`) konsisten menggunakan nama field flat: `stat_1_value`, `statsbar_1_label`, `testimonial_1_name`, dst. Form satu tag, method PUT + `@method('PUT')` benar, route `admin/settings.update` benar.

Akar masalah ada di `SettingController::validateGroup()`: **aturan validasi grup `homepage` tidak memuat field `stat_*`, `statsbar_*`, dan `testimonial_*` sama sekali.** Karena controller hanya menyimpan key yang lolos `$request->validate($rules)`, semua field tersebut dibuang diam-diam saat submit. `service_*`, `about_*`, `cta_*`, dan `hero_*` sebenarnya sudah punya rule dan memang tersimpan — keluhan "tidak tersimpan" terlihat menyeluruh karena section statistik/testimoni di homepage memang tidak pernah berubah. (Terverifikasi: sebelum fix, submit `stat_1_value=999K+` → DB tetap `0+`; `service_1_title` dan `about_title` tersimpan.)

### Perbaikan
`app/Http/Controllers/Admin/SettingController.php`
- Menambah rule validasi untuk 16 field yang hilang via `homepageDynamicFieldRules()` (stat 1–4 value/label, statsbar 1–4 value/label, testimonial 1–3 name/role/text) dan digabung ke rule homepage.

### Verifikasi
Submit PUT grup homepage dengan nilai baru untuk semua section → semua key tersimpan ke tabel `settings` (stat_1_value=999K+, statsbar_1_value=888K, testimonial_1_name=Zed, dst) dan frontend homepage langsung menampilkan nilai baru. Setelah verifikasi, nilai dikembalikan ke default seeder.

## MASALAH 2 — Page Editor (GrapesJS) tidak bisa disimpan & tampilan halaman rusak

### Temuan
1. **Save GrapesJS selalu 500.** `PageBuilderController::grapesjsSave()` menyimpan HTML lewat `Purifier::clean($html, 'page_builder')`. Profil `page_builder` di `config/purifier.php` memakai doctype HTML 4.01, dan HTMLPurifier memicu `E_USER_WARNING` untuk elemen/properti yang tidak dikenalnya: `main`, `form`, `input`, `button`, `label`, `select`, `option`, `textarea`, plus semua properti CSS modern (`flex`, `grid-template-columns`, `box-shadow`, `align-items`, `gap`, …). Laravel mengubah warning tersebut menjadi `ErrorException` → respons 500 (`Gagal menyimpan halaman GrapesJS`, terlihat di `storage/logs/laravel.log`). Akibatnya tidak ada perubahan dari Visual Editor yang pernah tersimpan setelah commit sanitizer `798b9cd`.
2. **Konten halaman Kontak ter-flatten.** Sebelumnya halaman "Kontak" tersimpan sebagai HTML polos (`<p>` bertumpuk, tanpa form/div) sementara `gjs_css` masih berisi `.kontak-*` — karena elemen form & CSS modern dibuang HTMLPurifier saat konten melewati pipeline purifier. Inilah tampilan "plain HTML tanpa styling".
3. **Editor menghapus CSS saat edit ulang.** `loadContent()` di `grapesjs.blade.php` sengaja tidak memuat `gjs_css` ke editor ("hanya @import font"), sehingga begitu user edit + save, `getCss()` menghasilkan CSS baru tanpa rule class lama → layout halaman rusak setelah edit.

### Perbaikan
- `app/Http/Controllers/Admin/PageBuilderController.php`: `grapesjsSave()` tidak lagi memakai HTMLPurifier (doctype HTML4-nya tidak kompatibel dengan output editor modern). Diganti sanitizer terarah `sanitizeBuilderHtml()` yang menetralkan vektor XSS klasik: tag `<script>`, atribut `on*`, URI `javascript:`/`vbscript:`/`data:text/html`. Sanitizer yang sama diterapkan ke `gjs_components`/`gjs_styles`; sanitasi CSS (anti `</style>` injection & `javascript:`) dipertahankan.
- `resources/views/admin/page-builder/grapesjs.blade.php`: `loadContent()` sekarang memuat ulang `gjs_css` via `editor.setStyle()` untuk konten legacy (HTML tersimpan), dan memakai `loadProjectData()` hanya bila `gjs_components` berisi project JSON asli (ada key `pages`/`styles`).
- `config/purifier.php`: profil `page_builder` diperbaiki — custom definition kini juga mendaftarkan `main` dan seluruh elemen form (`form/input/button/label/select/option/optgroup/textarea/fieldset/legend`) beserta atributnya, dan `HTML.Allowed` disesuaikan (bump DefinitionRev → 2). Profil ini kini tidak lagi memicu warning fatal jika dipakai di pipeline lain.
- **Restore data**: halaman "Kontak" dikembalikan ke HTML desain lengkap (11739 karakter, form + grid + CTA) dari `KontakPageSeeder`, dengan nomor WhatsApp aktual (+62 821-8511-9002) diterapkan kembali.

### Verifikasi
- `grapesjsSave()` dengan HTML berisi `<main>`, `<form>` (input/select/textarea/button), inline style `display:flex` & `grid-template-columns` → `{"success":true}`, semua elemen/style tersimpan utuh; `<script>`, `onclick=`, `href="javascript:"` ter-strip; `</style>` injection pada gjs_css dinetralkan.
- `GET /kontak` → 200, form kontak + class `.kontak-*` ter-render, `gjs_css` ter-inject ke `<style>`.
- `GET /tentang-kami`, `GET /layanan` → 200, section + style tag lengkap.

## Verifikasi umum
- `php -l` bersih: `SettingController.php`, `PageBuilderController.php`, `config/purifier.php`.
- `php artisan route:list` — tanpa error (tidak ada perubahan route).
- Cache purifier dibersihkan setelah perubahan konfigurasi (`storage/app/purifier`).

## Review round 2 (CHANGES_REQUESTED → commit a45742e)

Reviewer menemukan dua masalah lanjutan setelah round pertama:

### Finding 1 — sanitizeBuilderHtml() diterapkan ke JSON (gjs_components, gjs_styles)
`grapesjsSave()` menjalankan sanitizer HTML pada `gjs_components` dan `gjs_styles`, padahal keduanya berisi JSON (output `JSON.stringify(editor.getProjectData())`/`editor.getStyle()`). Pola regex `on[a-z]+=` bisa menimpa substring seperti `"onChange"` atau nama transisi CSS; `javascript:` bisa menimpa snippet kode yang disimpan dalam label komponen. Korupsi bersifat senyap karena JSON tetap parseable.

**Perbaikan**: sanitizer HTML tidak lagi dipanggil untuk `gjs_components` atau `gjs_styles`. Sebagai gantinya, nilai non-kosong divalidasi dengan `json_decode`; request 422 jika bukan JSON valid. Sanitizer tetap pada `gjs_html` dan `gjs_css`.

### Finding 2 — Profil page_builder di config/purifier.php adalah dead code
Tidak ada pemanggil `Purifier::clean($x, 'page_builder')` di codebase setelah round 1. Profil tetap ada tapi menimbulkan kebingungan maintenance.

**Perbaikan**: Ditambahkan komentar panjang di atas entri `page_builder` dalam `config/purifier.php` yang menjelaskan secara eksplisit bahwa profil ini tidak dipakai oleh code path manapun saat ini, dan mengapa `sanitizeBuilderHtml()` dipakai sebagai gantinya.

**File yang diubah**: `app/Http/Controllers/Admin/PageBuilderController.php`, `config/purifier.php`
**Commit**: `a45742e`
**Verifikasi**: `php -l` bersih; `php artisan route:list` → 164 routes, tanpa error.

## Catatan untuk maintainer
- Mengedit halaman GrapesJS lewat editor teks biasa (`PageController::update` memurnikan konten dengan profil `blog`) akan tetap menghapus elemen form dari halaman — gunakan Visual Editor untuk halaman builder.
- `KontakPageSeeder` memuat nomor WA placeholder `6281234567890`; nomor aktual saat ini: `6282185119002`.
- Profil `page_builder` di `config/purifier.php` tidak dipakai — jangan tambahkan caller baru yang bergantung pada allow-list-nya tanpa memigrasikan doctype ke HTML5 terlebih dahulu.
