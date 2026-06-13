<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; background: #f3f4f6; }
        .container { max-width: 600px; margin: 40px auto; }
        .card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.07); }
        .header { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); padding: 32px; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 24px; }
        .header p { color: rgba(255,255,255,0.8); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 32px; }
        .greeting { font-size: 18px; font-weight: 600; color: #1f2937; margin-bottom: 16px; }
        .message { color: #6b7280; line-height: 1.7; margin-bottom: 24px; }
        .info-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .info-row { display: flex; margin-bottom: 12px; }
        .info-row:last-child { margin-bottom: 0; }
        .info-label { color: #94a3b8; font-size: 12px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; width: 100px; }
        .info-value { color: #1e293b; font-weight: 500; font-size: 14px; }
        .thank-you { background: linear-gradient(135deg, rgba(34,197,94,0.1) 0%, rgba(34,197,94,0.05) 100%); border: 1px solid rgba(34,197,94,0.2); border-radius: 12px; padding: 16px; text-align: center; color: #15803d; font-weight: 500; }
        .footer { padding: 24px 32px; text-align: center; color: #9ca3af; font-size: 12px; border-top: 1px solid #f1f5f9; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>✅ Pendaftaran Berhasil!</h1>
                <p>Konfirmasi pendaftaran event Anda</p>
            </div>
            <div class="body">
                <div class="greeting">Halo, {{ $userName }}!</div>
                <div class="message">
                    Kami mengkonfirmasi bahwa Anda telah berhasil mendaftar pada event berikut:
                </div>

                <div class="info-card">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="color: #94a3b8; font-size: 12px; text-transform: uppercase; font-weight: 600; padding-bottom: 8px; width: 100px;">Event</td>
                            <td style="color: #1e293b; font-weight: 600; font-size: 14px; padding-bottom: 8px;">{{ $eventTitle }}</td>
                        </tr>
                        <tr>
                            <td style="color: #94a3b8; font-size: 12px; text-transform: uppercase; font-weight: 600; padding-bottom: 8px;">Tanggal</td>
                            <td style="color: #1e293b; font-weight: 500; font-size: 14px; padding-bottom: 8px;">{{ $eventDate }}</td>
                        </tr>
                        <tr>
                            <td style="color: #94a3b8; font-size: 12px; text-transform: uppercase; font-weight: 600;">Status</td>
                            <td style="color: #16a34a; font-weight: 600; font-size: 14px;">Terdaftar ✓</td>
                        </tr>
                    </table>
                </div>

                <div class="thank-you">
                    🎉 Terima kasih telah mendaftar event ini.
                </div>
            </div>
            <div class="footer">
                &copy; {{ date('Y') }} EventApp. Email ini dikirim secara otomatis.
            </div>
        </div>
    </div>
</body>
</html>
