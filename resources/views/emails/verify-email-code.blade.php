@php($app = $app ?? config('app.name'))
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kode Verifikasi {{ $app }}</title>
</head>

<body style="margin:0;padding:0;background:#f5f7fb">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0;background:#f5f7fb">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellpadding="0" cellspacing="0"
                    style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:32px;
                font-family:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial;color:#111827">
                    <tr>
                        <td align="center" style="padding-bottom:12px">
                            <img src="{{ Vite::asset('resources/images/logo/square-logo.webp') }}" alt="logo pakebareng.id" width="44" height="44"
                                style="display:block;border-radius:12px">
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="font-size:20px;font-weight:700;padding-bottom:4px">
                            Kode verifikasi kamu
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="font-size:14px;color:#6b7280;padding-bottom:20px">
                            Gunakan kode di bawah ini untuk memverifikasi email di {{ $app }}.
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding-bottom:24px">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    @foreach(str_split($code) as $d)
                                    <td style="width:48px;height:56px;border:1px solid #e5e7eb;border-radius:12px;background:#f9fafb;
                     text-align:center;font-size:24px;font-weight:700;letter-spacing:2px;color:#111827">{{ $d }}</td>
                                    @if(!$loop->last)<td style="width:8px"></td>@endif
                                    @endforeach
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="font-size:13px;color:#6b7280;padding-bottom:18px">
                            Berlaku <strong>{{ $minutes }} menit</strong>. Jangan bagikan kode ini.
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="font-size:12px;color:#9ca3af">
                            Jika ini bukan kamu, abaikan email ini.
                        </td>
                    </tr>
                </table>

                <div style="color:#9ca3af;font-size:12px;margin-top:12px;font-family:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial">
                    © {{ date('Y') }} {{ $app }}. All rights reserved.
                </div>
            </td>
        </tr>
    </table>
</body>

</html>