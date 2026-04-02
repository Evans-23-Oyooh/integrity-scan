<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Roboto', Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .pin-box { background: white; border: 2px solid #10b981; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
        .pin { font-size: 36px; font-weight: 700; color: #10b981; letter-spacing: 6px; font-family: 'Courier New', monospace; }
        .warning { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; border-radius: 4px; margin: 20px 0; font-size: 14px; }
        .info { background: #d1fae5; border-left: 4px solid #10b981; padding: 15px; border-radius: 4px; margin: 20px 0; font-size: 14px; }
        .footer { text-align: center; padding: 20px; color: #999; font-size: 12px; }
        .device-info { background: #f3f4f6; padding: 12px; border-radius: 4px; margin: 15px 0; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Two-Factor Authentication</h1>
        </div>
        <div class="content">
            <p>Hi {{ $userName }},</p>
            
            <p>Someone just tried to log into your IntegrityScan account. If this was you, use the code below to complete your login:</p>
            
            <div class="pin-box">
                <div class="pin">{{ $pin }}</div>
            </div>
            
            <div class="info">
                <strong>⏱️ Important:</strong> This code will expire in 10 minutes. Do not share this code with anyone.
            </div>

            <div class="device-info">
                <strong>Login Details:</strong><br>
                IP Address: {{ $ipAddress }}<br>
                Device: {{ Str::limit($userAgent, 50) }}
            </div>
            
            <div class="warning">
                <strong>⚠️ Security Alert:</strong> If you didn't attempt to log in, your account may be compromised. Please change your password immediately and contact support.
            </div>
            
            <p>Best regards,<br><strong>IntegrityScan Security Team</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} IntegrityScan. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
