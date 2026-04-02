<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:'Roboto',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:40px 20px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#10b981,#059669);padding:32px 40px;text-align:center;">
                            <div style="font-size:24px;font-weight:700;color:#ffffff;letter-spacing:-0.5px;">IntegrityScan</div>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:40px 40px 32px;">
                            <div style="width:56px;height:56px;background:#d1fae5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;">
                                <span style="font-size:26px;">🔑</span>
                            </div>
                            <h2 style="font-size:20px;font-weight:700;color:#1a1a1a;text-align:center;margin:0 0 12px;">Reset Your Password</h2>
                            <p style="font-size:14px;color:#5f6368;line-height:1.6;text-align:center;margin:0 0 28px;">
                                We received a request to reset the password for your IntegrityScan account.
                                Click the button below to set a new password.
                            </p>

                            <div style="text-align:center;margin-bottom:28px;">
                                <a href="{{ $resetUrl }}" style="display:inline-block;background:#10b981;color:#ffffff;text-decoration:none;padding:13px 32px;border-radius:6px;font-weight:600;font-size:15px;">
                                    Reset Password
                                </a>
                            </div>

                            <p style="font-size:13px;color:#9aa0a6;text-align:center;margin:0 0 16px;">
                                This link expires in <strong>60 minutes</strong>.
                            </p>

                            <div style="background:#f9fafb;border-radius:6px;padding:14px 16px;margin-bottom:8px;">
                                <p style="font-size:12px;color:#9aa0a6;margin:0 0 6px;">If the button doesn't work, copy this link:</p>
                                <p style="font-size:12px;color:#10b981;word-break:break-all;margin:0;">{{ $resetUrl }}</p>
                            </div>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#f9fafb;padding:20px 40px;text-align:center;border-top:1px solid #f0f0f0;">
                            <p style="font-size:12px;color:#9aa0a6;margin:0;">
                                If you didn't request a password reset, you can safely ignore this email.<br>
                                Your password will not be changed.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
