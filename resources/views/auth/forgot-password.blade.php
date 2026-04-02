<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - IntegrityScan</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: linear-gradient(135deg, rgba(16,185,129,0.9) 0%, rgba(5,150,105,0.9) 100%), url('https://images.unsplash.com/photo-1552664730-d307ca884978?w=1200&h=800&fit=crop') center/cover; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; background-attachment: fixed; }
        .container { width: 100%; max-width: 420px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); padding: 48px 40px; }
        .header { text-align: center; margin-bottom: 32px; }
        .logo { font-size: 28px; font-weight: 700; color: #202124; margin-bottom: 12px; letter-spacing: -0.5px; }
        .icon { width: 56px; height: 56px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .icon i { font-size: 24px; color: #10b981; }
        .subtitle { font-size: 14px; color: #5f6368; line-height: 1.5; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 13px; color: #202124; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px 14px; border: 1px solid #dadce0; border-radius: 4px; font-family: 'Roboto', sans-serif; font-size: 14px; transition: all 0.2s; }
        .form-group input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
        .error   { background: #fce8e6; color: #c5221f; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #c5221f; }
        .success { background: #d1fae5; color: #065f46; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #10b981; }
        .btn { width: 100%; padding: 11px 24px; background: #10b981; color: #fff; border: none; border-radius: 4px; font-weight: 500; font-size: 15px; cursor: pointer; transition: all 0.2s; margin-top: 4px; }
        .btn:hover { background: #059669; box-shadow: 0 2px 8px rgba(16,185,129,0.3); }
        .footer { text-align: center; margin-top: 24px; font-size: 13px; color: #5f6368; }
        .footer a { color: #10b981; text-decoration: none; font-weight: 500; }
        .footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="logo">IntegrityScan</div>
                <div class="icon"><i class="fas fa-lock"></i></div>
                <div class="subtitle">Enter your email and we'll send you a link to reset your password.</div>
            </div>

            @if(session('status'))
                <div class="success"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="your@email.com">
                </div>
                <button type="submit" class="btn">Send Reset Link</button>
            </form>

            <div class="footer">
                <a href="{{ route('login') }}"><i class="fas fa-arrow-left" style="font-size:11px;"></i> Back to Sign in</a>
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
                    const tokenInput = document.querySelector('input[name="_token"]');
                    if (tokenInput) {
                        tokenInput.value = data.token;
                    }
                }
            })
            .catch(() => {});
        }

        // Refresh token every 50 minutes
        setInterval(refreshCsrfToken, 50 * 60 * 1000);

        // Also refresh when tab becomes visible or focused
        document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'visible') refreshCsrfToken(); });
        window.addEventListener('focus', refreshCsrfToken);
    </script>
