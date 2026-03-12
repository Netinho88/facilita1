<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Facilita' }}</title>
</head>
<body style="margin:0;padding:0;background:#fff7f1;font-family:Arial,Helvetica,sans-serif;color:#2a2a2a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#fff7f1;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #ffd9bf;">
                    <tr>
                        <td style="background:#f97316;padding:20px 24px;text-align:center;color:#ffffff;">
                            <div style="font-size:22px;font-weight:700;letter-spacing:0.8px;">FACILITA</div>
                            <div style="font-size:12px;opacity:0.9;margin-top:4px;">Plataforma de saude e servicos</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            @yield('email-content')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 24px;background:#fff1e6;border-top:1px solid #ffd9bf;color:#8a5a3b;font-size:12px;">
                            <div>Data: {{ $sentAt ?? now()->format('d/m/Y H:i') }}</div>
                            <div style="margin-top:6px;">Aviso de seguranca: se nao foi voce, ignore este email.</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
