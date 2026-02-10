<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login verification code</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:6px;">
        <tr>
            <td style="padding:24px 24px 16px 24px; text-align:center;">
                <h2 style="margin:0 0 8px 0;font-size:20px;">Multi-Factor Authentication</h2>
                <p style="margin:0;color:#555;font-size:14px;">
                    Use the one-time code below to complete your sign in.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding:8px 24px 24px 24px; text-align:center;">
                <div style="display:inline-block;padding:12px 24px;border-radius:4px;border:1px solid #e5e7eb;font-size:24px;letter-spacing:4px;font-weight:bold;">
                    {{ $code }}
                </div>
                <p style="margin-top:16px;color:#777;font-size:13px;">
                    This code will expire shortly and can be used only once.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>

