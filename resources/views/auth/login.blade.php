<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - IntegrityScan</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: linear-gradient(135deg, rgba(16,185,129,0.9) 0%, rgba(5,150,105,0.9) 100%), url('https://images.unsplash.com/photo-1552664730-d307ca884978?w=1200&h=800&fit=crop') center/cover; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; background-attachment: fixed; }
        .container { width: 100%; max-width: 1200px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
        .info-section { color: white; }
        .info-section h1 { font-size: 42px; font-weight: 700; margin-bottom: 20px; line-height: 1.2; }
        .info-section p { font-size: 16px; opacity: 0.95; margin-bottom: 24px; line-height: 1.6; }
        .features { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 32px; }
        .feature { background: rgba(255,255,255,0.1); padding: 20px; border-radius: 12px; backdrop-filter: blur(10px); }
        .feature-icon { font-size: 24px; color: #ffffff; margin-bottom: 12px; }
        .feature-title { font-weight: 600; font-size: 15px; margin-bottom: 8px; }
        .feature-desc { font-size: 13px; opacity: 0.9; line-height: 1.5; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); padding: 48px 40px; }
        .header { text-align: center; margin-bottom: 40px; }
        .logo { font-size: 28px; font-weight: 700; color: #202124; margin-bottom: 12px; letter-spacing: -0.5px; }
        .subtitle { font-size: 15px; color: #5f6368; font-weight: 400; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 13px; color: #202124; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px 14px; border: 1px solid #dadce0; border-radius: 4px; font-family: 'Roboto', sans-serif; font-size: 14px; transition: all 0.2s; }
        .form-group input:focus { outline: none; border-color: #1f71b8; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1), 0 0 0 3px rgba(31,113,184,0.1); }
        .form-group input::placeholder { color: #9aa0a6; }
        .error { background: #fce8e6; color: #c5221f; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #c5221f; }
        .success { background: #d1fae5; color: #065f46; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #10b981; }
        .btn-signin { width: 100%; padding: 10px 24px; background: #10b981; color: #fff; border: none; border-radius: 4px; font-weight: 500; font-size: 15px; cursor: pointer; transition: all 0.2s; margin-top: 8px; }
        .btn-signin:hover { background: #059669; box-shadow: 0 2px 8px rgba(16,185,129,0.3); }
        .btn-signin:active { background: #047857; }
        .footer { text-align: center; margin-top: 24px; }
        .footer p { font-size: 13px; color: #5f6368; }
        .footer a { color: #10b981; text-decoration: none; font-weight: 500; }
        .footer a:hover { text-decoration: underline; }
        .remember { display: flex; align-items: center; margin: 16px 0; }
        .remember input { margin-right: 8px; }
        .remember label { font-size: 13px; color: #5f6368; cursor: pointer; }
        .security-badge { background: rgba(16,185,129,0.1); border: 1px solid #10b981; padding: 12px; border-radius: 8px; margin-top: 20px; font-size: 12px; color: #065f46; text-align: center; }
        .security-badge i { margin-right: 6px; }
        .divider { display: flex; align-items: center; margin: 24px 0; color: #5f6368; font-size: 13px; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #dadce0; }
        .divider span { padding: 0 16px; }
        .btn-google { width: 100%; padding: 10px 24px; background: #fff; color: #3c4043; border: 1px solid #dadce0; border-radius: 4px; font-weight: 500; font-size: 15px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 12px; text-decoration: none; }
        .btn-google:hover { background: #f8f9fa; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .btn-google img { width: 18px; height: 18px; }

        @media (max-width: 1024px) {
            .container { grid-template-columns: 1fr; gap: 30px; }
            .info-section { display: none; }
            .card { padding: 40px 32px; }
        }

        @media (max-width: 768px) {
            body { padding: 16px; }
            .container { gap: 20px; }
            .card { padding: 32px 24px; }
            .header { margin-bottom: 32px; }
            .logo { font-size: 24px; }
            .subtitle { font-size: 14px; }
            .form-group { margin-bottom: 14px; }
            .form-group label { font-size: 12px; }
            .form-group input { padding: 11px 12px; font-size: 13px; }
            .btn-signin { padding: 9px 20px; font-size: 14px; }
            .footer p { font-size: 12px; }
            .security-badge { padding: 10px; font-size: 11px; }
        }

        @media (max-width: 480px) {
            body { padding: 12px; }
            .card { padding: 24px 16px; }
            .header { margin-bottom: 28px; }
            .logo { font-size: 22px; margin-bottom: 10px; }
            .subtitle { font-size: 13px; }
            .form-group { margin-bottom: 12px; }
            .form-group label { font-size: 11px; margin-bottom: 6px; }
            .form-group input { padding: 10px 11px; font-size: 12px; }
            .form-group label[style*="display:flex"] { flex-direction: column; align-items: flex-start; gap: 4px; }
            .form-group label a { font-size: 11px; }
            .remember { margin: 12px 0; }
            .remember label { font-size: 12px; }
            .btn-signin { padding: 8px 16px; font-size: 13px; margin-top: 6px; }
            .footer { margin-top: 20px; }
            .footer p { font-size: 11px; }
            .security-badge { padding: 8px; font-size: 10px; margin-top: 16px; }
            .security-badge i { margin-right: 4px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="info-section">
            <h1>Welcome to IntegrityScan</h1>
            <p>Your comprehensive platform for document analysis, plagiarism detection, and AI content verification.</p>
            
            <div class="features">
                <div class="feature">
                    <div class="feature-icon"><i class="fas fa-search"></i></div>
                    <div class="feature-title">Plagiarism Detection</div>
                    <div class="feature-desc">Advanced scanning to detect copied content across the web</div>
                </div>
                <div class="feature">
                    <div class="feature-icon"><i class="fas fa-robot"></i></div>
                    <div class="feature-title">AI Detection</div>
                    <div class="feature-desc">Identify AI-generated content with high accuracy</div>
                </div>
                <div class="feature">
                    <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                    <div class="feature-title">Text Analysis</div>
                    <div class="feature-desc">Comprehensive analysis including sentiment and statistics</div>
                </div>
                <div class="feature">
                    <div class="feature-icon"><i class="fas fa-lock"></i></div>
                    <div class="feature-title">Secure & Private</div>
                    <div class="feature-desc">Your data is encrypted and protected with 2FA</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="header">
                <div style="text-align: center; margin-bottom: 20px;">
                    <img src="{{ asset('logo.png') }}" alt="VLA Softwares" 
                         style="max-height: 60px; max-width: 200px; object-fit: contain; filter: hue-rotate(90deg) saturate(1.5) brightness(0.8);">
                </div>
                <div class="logo">IntegrityScan</div>
                <div class="subtitle">Sign in to your account</div>
            </div>

            @if(session('success'))
                <div class="success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <a href="{{ route('auth.google') }}" class="btn-google">
                <svg width="18" height="18" viewBox="0 0 18 18"><path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"/><path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9 18z"/><path fill="#FBBC05" d="M3.964 10.707c-.18-.54-.282-1.117-.282-1.707 0-.593.102-1.17.282-1.709V4.958H.957C.347 6.173 0 7.548 0 9c0 1.452.348 2.827.957 4.042l3.007-2.335z"/><path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0 5.482 0 2.438 2.017.957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z"/></svg>
                Continue with Google
            </a>

            <div class="divider"><span>or</span></div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password" style="display:flex;justify-content:space-between;align-items:center;">
                        Password
                        <a href="{{ route('password.request') }}" style="font-size:12px;color:#10b981;text-decoration:none;font-weight:500;">Forgot password?</a>
                    </label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="remember">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Keep me signed in</label>
                </div>
                <button type="submit" class="btn-signin">Sign in</button>
            </form>

            <div class="security-badge">
                <i class="fas fa-shield-alt"></i> Secured with Email Verification & 2FA
            </div>

            <div class="footer">
                <p>Don't have an account? <a href="{{ route('register') }}">Create one</a></p>
                <p style="margin-top: 12px; font-size: 12px; color: #9aa0a6;">
                    Powered by <span style="color: #10b981; font-weight: 600;">VLA-Softwares</span>
                </p>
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
</body>
</html>
