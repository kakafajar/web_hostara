<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kode Verifikasi OTP Hostara</title>
</head>
<body style="margin:0;padding:24px;background-color:#F8FAFC;font-family:Arial,Helvetica,sans-serif;color:#101828;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;margin:0 auto;background-color:#FFFFFF;border:1px solid #E4E7EC;border-radius:12px;padding:28px;">
        <tr>
            <td>
                <p style="margin:0 0 12px;font-size:18px;font-weight:700;color:#7047EB;">Hostara</p>
                <h1 style="margin:0 0 12px;font-size:20px;font-weight:700;color:#101828;">
                    Verifikasi Email Akun Anda
                </h1>
                <p style="margin:0 0 16px;font-size:15px;line-height:24px;color:#475467;">
                    Halo {{ $userName }}, gunakan kode OTP berikut untuk memverifikasi alamat email Anda:
                </p>
                <div style="margin:0 0 20px;padding:16px;background-color:#F3EFFF;border-radius:10px;text-align:center;">
                    <span style="font-size:32px;font-weight:800;letter-spacing:8px;color:#101828;">{{ $otpCode }}</span>
                </div>
                <p style="margin:0 0 12px;font-size:14px;line-height:22px;color:#475467;">
                    Kode ini berlaku selama <strong>{{ $expiresMinutes }} menit</strong> dan hanya dapat digunakan satu kali.
                </p>
                <p style="margin:0;font-size:13px;line-height:20px;color:#667085;">
                    Jika Anda tidak merasa mendaftar di Hostara, abaikan email ini dan jangan bagikan kode kepada siapa pun.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
