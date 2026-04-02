<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - IntegrityScan</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: linear-gradient(135deg, rgba(16,185,129,0.9) 0%, rgba(5,150,105,0.9) 100%), url('https://images.unsplash.com/photo-1552664730-d307ca884978?w=1200&h=800&fit=crop') center/cover; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; background-attachment: fixed; }
        .container { width: 100%; max-width: 420px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); padding: 48px 40px; }
        .header { text-align: center; margin-bottom: 40px; }
        .logo { font-size: 28px; font-weight: 700; color: #202124; margin-bottom: 12px; letter-spacing: -0.5px; }
        .subtitle { font-size: 15px; color: #5f6368; font-weight: 400; }
        .email-display { background: #f0f0f0; padding: 12px; border-radius: 6px; text-align: center; margin: 16px 0; font-size: 14px; color: #333; word-break: break-all; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 13px; color: #202124; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px 14px; border: 1px solid #dadce0; border-radius: 4px; font-family: 'Roboto', sans-serif; font-size: 14px; transition: all 0.2s; letter-spacing: 2px; text-align: center; }
        .form-group input:focus { outline: none; border-color: #1f71b8; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1), 0 0 0 3px rgba(31,113,184,0.1); }
        .error { background: #fce8e6; color: #c5221f; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #c5221f; }
        .success { background: #d1fae5; color: #065f46; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #10b981; }
        .btn-verify { width: 100%; padding: 10px 24px; background: #10b981; color: #fff; border: none; border-radius: 4px; font-weight: 500; font-size: 15px; cursor: pointer; transition: all 0.2s; margin-top: 8px; }
        .btn-verify:hover { background: #059669; box-shadow: 0 2px 8px rgba(16,185,129,0.3); }
        .btn-verify:active { background: #047857; }
        .info-box { background: #f0fdf4; border-left: 4px solid #10b981; padding: 12px; border-radius: 4px; margin: 16px 0; font-size: 13px; color: #333; }
        .footer { text-align: center; margin-top: 24px; }
        .footer p { font-size: 13px; color: #5f6368; }
        .footer a { color: #10b981; text-decoration: none; font-weight: 500; }
        .footer a:hover { text-decoration: underline; }
        .resend-link { text-align: center; margin-top: 16px; }
        .resend-link a { color: #10b981; text-decoration: none; font-size: 13px; font-weight: 500; }
        .resend-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="logo">IntegrityScan</div>
                <div class="subtitle">Verify Your Email</div>
            </div>

            @if(session('success'))
                <div class="success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <p style="text-align: center; color: #5f6368; font-size: 14px; margin-bottom: 16px;">
                We've sent a verification code to:
            </p>

            <div class="email-display">
                {{ $email }}
            </div>

            <form method="POST" action="{{ route('email.verify') }}">
                @csrf

                <input type="hidden" name="email" value="{{ $email }}">

                <div class="form-group">
                    <label for="code">Verification Code</label>
                    <input type="text" id="code" name="code" placeholder="000000" maxlength="6" inputmode="numeric" required autofocus>
                </div>

                <div class="info-box">
                    <i class="fas fa-info-circle"></i> Enter the 6-digit code from your email. It expires in 30 minutes.
                </div>

                <button type="submit" class="btn-verify">
                    <i class="fas fa-check"></i> Verify Email
                </button>
            </form>

            <div class="resend-link">
                <p style="font-size: 13px; color: #5f6368; margin-bottom: 8px;">Didn't receive the code?</p>
                <form method="POST" action="{{ route('email.resend') }}" id="resendForm">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0; color: #10b981; text-decoration: underline; font-size: 13px; font-weight: 500;">
                        Resend Code
                    </button>
                </form>
            </div>

            <div class="footer">
                <p><a href="{{ route('login') }}">Back to login</a></p>
            </div>
        </div>
    </div>

    <script>
        // Prevent 419 errors by refreshing CSRF token every 2 minutes
        function refreshCsrfToken() {
            fetch('/csrf-token', {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.token) {
                    const tokenInputs = document.querySelectorAll('input[name="_token"]');
                    tokenInputs.forEach(input => {
                        input.value = data.token;
                    });
                }
            })
            .catch(() => {});
        }

        // Refresh token every 2 minutes
        setInterval(refreshCsrfToken, 120000);

        // Only allow numbers in code input
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Auto-submit when 6 digits are entered
        document.getElementById('code').addEventListener('input', function(e) {
            if (this.value.length === 6) {
                // Optional: auto-submit
                // this.form.submit();
            }
        });
    </script>
</body>
</html>
