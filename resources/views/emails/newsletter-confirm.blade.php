@php
    $siteName = \App\Models\Setting::get('site_name', 'general') ?? config('app.name');
    $siteUrl = config('app.url', url('/'));
    $logoPath = \App\Models\Setting::get('logo', 'general');
    $logoUrl = $logoPath ? url(\Illuminate\Support\Facades\Storage::url($logoPath)) : null;
    $confirmUrl = url('/newsletter/confirm/' . $subscriber->confirmation_token);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konfirmasi Langganan Newsletter - {{$siteName}}</title>
</head>
<body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif;background:#f0fdf4;">
<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f0fdf4;padding:32px 16px;">
<tr><td align="center">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;">

    {{-- HEADER --}}
    <tr>
      <td style="background:linear-gradient(135deg,#3D9E7A 0%,#2D7A5C 100%);border-radius:16px 16px 0 0;padding:32px 40px 28px;text-align:center;">
        @if($logoUrl)
          <img src="{{$logoUrl}}" alt="{{$siteName}}"
               style="max-height:48px;max-width:200px;width:auto;height:auto;display:inline-block;margin-bottom:8px;" />
          <br>
        @else
          <p style="margin:0 0 4px;font-size:28px;font-weight:900;color:#ffffff;letter-spacing:-0.5px;">{{$siteName}}</p>
        @endif
        <p style="margin:0;font-size:11px;color:#a7f3d0;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;">Newsletter</p>
      </td>
    </tr>

    {{-- BODY --}}
    <tr>
      <td style="background:#ffffff;padding:40px 40px 32px;">

        {{-- Icon --}}
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
          <tr><td align="center">
            <div style="width:72px;height:72px;background:#dcfce7;border-radius:50%;display:inline-block;line-height:72px;text-align:center;font-size:32px;">&#9993;</div>
          </td></tr>
        </table>

        <h1 style="margin:0 0 8px;font-size:24px;font-weight:900;color:#0f172a;text-align:center;">Konfirmasi Langganan Newsletter</h1>
        <p style="margin:0 0 28px;font-size:15px;color:#475569;text-align:center;line-height:1.7;">
          Halo <strong>{{$subscriber->name ?: $subscriber->email}}</strong>, terima kasih telah mendaftar newsletter <strong>{{$siteName}}</strong>.
          Klik tombol di bawah untuk mengaktifkan langganan Anda dan mulai menerima update terbaru dari kami.
        </p>

        {{-- CTA --}}
        <table width="100%" cellpadding="0" cellspacing="0" border="0">
          <tr><td align="center">
            <a href="{{$confirmUrl}}" style="display:inline-block;padding:14px 36px;background:linear-gradient(135deg,#3D9E7A,#2D7A5C);color:#fff;text-decoration:none;font-weight:700;border-radius:10px;font-size:15px;box-shadow:0 4px 15px rgba(61,158,122,0.4);letter-spacing:0.3px;">Konfirmasi Langganan</a>
          </td></tr>
        </table>

        <p style="margin:24px 0 0;font-size:12px;color:#94a3b8;text-align:center;line-height:1.7;">
          Jika tombol tidak berfungsi, salin dan buka tautan berikut di browser Anda:<br>
          <a href="{{$confirmUrl}}" style="color:#2D7A5C;word-break:break-all;">{{$confirmUrl}}</a>
        </p>

        {{-- Warning --}}
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#fefce8;border:1px solid #fde68a;border-radius:10px;margin-top:28px;">
          <tr><td style="padding:16px 20px;">
            <p style="margin:0;font-size:13px;color:#854d0e;line-height:1.6;">&#9888; Jika bukan Anda yang mendaftar, abaikan email ini. Email akan diabaikan tanpa tindakan lebih lanjut.</p>
          </td></tr>
        </table>

      </td>
    </tr>

    {{-- FOOTER --}}
    <tr>
      <td style="background:#1e293b;border-radius:0 0 16px 16px;padding:28px 40px;text-align:center;">
        <p style="margin:0 0 6px;font-size:15px;font-weight:700;color:#ffffff;">{{$siteName}}</p>
        <p style="margin:0;font-size:11px;color:#475569;">&copy; {{date('Y')}} {{$siteName}}. All rights reserved.</p>
      </td>
    </tr>

  </table>
</td></tr>
</table>
</body>
</html>
