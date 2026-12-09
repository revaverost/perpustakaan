<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP SIPERPUS</title>
</head>
<body style="margin:0; padding:0; background:#F8FAFC; font-family:Arial, Helvetica, sans-serif; color:#111E36;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC; padding:24px 0;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:480px; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #E2E8F0; box-shadow:0 8px 24px rgba(17, 30, 54, 0.06);">
                    <tr>
                        <td style="background:#111E36; background:linear-gradient(135deg, #111E36, #1F3E6E); padding:24px; text-align:center; color:#ffffff;">
                            <h2 style="margin:0; font-size:20px; letter-spacing:0.5px;">SIPERPUS</h2>
                            <p style="margin:4px 0 0; font-size:13px; color:#CBD5E1;">Sistem Informasi Perpustakaan Kampus</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 24px;">
                            <p style="margin:0 0 12px; font-size:15px; color:#111E36;">Halo, <strong>{{ $nama }}</strong>,</p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.6; color:#334155;">
                                Gunakan kode OTP berikut untuk menyelesaikan proses login Anda:
                            </p>
                            <div style="text-align:center; margin:0 0 20px;">
                                <span style="display:inline-block; padding:14px 28px; background:#EEF2F6; border:1px solid #CBD5E1; color:#1F3E6E; font-size:28px; font-weight:bold; letter-spacing:8px; border-radius:10px;">
                                    {{ $kode }}
                                </span>
                            </div>
                            <p style="margin:0 0 8px; font-size:13px; color:#5E6D82;">
                                Kode ini berlaku sampai <strong style="color:#9B1C1C;">{{ $expiresAt->timezone(config('app.timezone'))->format('d-m-Y H:i') }}</strong>.
                            </p>
                            <p style="margin:0; font-size:13px; line-height:1.5; color:#5E6D82;">
                                Jangan bagikan kode ini kepada siapa pun. Jika Anda tidak merasa melakukan login, abaikan email ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 24px; background:#F1F5F9; border-top:1px solid #E2E8F0; text-align:center; font-size:12px; color:#5E6D82;">
                            &copy; {{ date('Y') }} <strong>SIPERPUS</strong> — Sistem Informasi Perpustakaan Kampus
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>