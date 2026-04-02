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
        .code-box { background: white; border: 2px solid #10b981; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
        .code { font-size: 32px; font-weight: 700; color: #10b981; letter-spacing: 4px; font-family: 'Courier New', monospace; }
        .info { background: #d1fae5; border-left: 4px solid #10b981; padding: 15px; border-radius: 4px; margin: 20px 0; font-size: 14px; }
        .footer { text-align: center; padding: 20px; color: #999; font-size: 12px; }
        .button { display: inline-block; background: #10b981; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Email Verification</h1>
        </div>
        <div class="content">
            <p>Hi {{ $userName }},</p>
            
            <p>Thank you for registering with IntegrityScan! To complete your registration, please verify your email address using the code below:</p>
            
            <div class="code-box">
                <div class="code">{{ $verificationCode }}</div>
            </div>
            
            <div class="info">
                <strong>⏱️ Important:</strong> This code will expire in {{ $expiresInMinutes }} minutes. Please enter it on the verification page to complete your registration.
            </div>
            
            <p>If you didn't create this account, you can safely ignore this email.</p>
            
            <p>Best regards,<br><strong>IntegrityScan Team</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} IntegrityScan. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
