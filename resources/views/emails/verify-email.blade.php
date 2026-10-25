<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - {{ $namaDesa }}</title>
</head>
<body style="margin:0; padding:0; background:#f3f6f1; color:#263326; font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f6f1; padding:36px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background:#ffffff; border:1px solid #dce7da; border-radius:18px; overflow:hidden;">
                    <tr>
                        <td style="height:6px; background:#2f6b3a; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding:30px 34px 8px; text-align:center;">
                            <div style="font-size:22px; line-height:1.25; font-weight:700; color:#1f4d2a;">{{ $namaDesa }}</div>
                            <div style="margin-top:8px; font-size:12px; letter-spacing:1.2px; text-transform:uppercase; color:#71806f;">Verifikasi Alamat Email</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 34px 34px;">
                            <p style="margin:0 0 18px; font-size:16px; line-height:1.6;">Halo {{ $namaPenerima }},</p>
                            <p style="margin:0 0 18px; font-size:15px; line-height:1.7; color:#526052;">
                                Terima kasih telah membuat akun. Silakan verifikasi alamat email ini untuk mengaktifkan akses ke panel {{ $namaDesa }}.
                            </p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding:8px 0 24px;">
                                        <a href="{{ $url }}" style="display:inline-block; padding:13px 22px; border-radius:10px; background:#2f6b3a; color:#ffffff; font-size:14px; font-weight:700; text-decoration:none;">Verifikasi Email</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 12px; font-size:13px; line-height:1.6; color:#71806f;">
                                Tautan verifikasi ini hanya dapat digunakan dalam waktu terbatas. Jika tombol tidak berfungsi, salin tautan berikut ke browser:
                            </p>
                            <p style="margin:0 0 22px; word-break:break-all; font-size:12px; line-height:1.6; color:#2f6b3a;">{{ $url }}</p>
                            <p style="margin:0; font-size:13px; line-height:1.6; color:#71806f;">
                                Jika Anda tidak merasa membuat akun, abaikan email ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 34px; background:#f8faf7; border-top:1px solid #e5ede3; text-align:center;">
                            <p style="margin:0; font-size:12px; line-height:1.6; color:#879486;">Email otomatis dari {{ $namaDesa }}. Mohon tidak membalas email ini.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
