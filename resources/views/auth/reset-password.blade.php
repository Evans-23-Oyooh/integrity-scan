<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - IntegrityScan</title>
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
        .subtitle { font-size: 14px; color: #5f6368; }
        .form-group { margin-bottom: 16px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 13px; color: #202124; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px 40px 12px 14px; border: 1px solid #dadce0; border-radius: 4px; font-family: 'Roboto', sans-serif; font-size: 14px; transition: all 0.2s; }
        .form-group input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
        .toggle-pw { position: absolute; right: 12px; top: 36px; cursor: pointer; color: #9aa0a6; font-size: 14px; }
        .toggle-pw:hover { color: #5f6368; }
        .error   { background: #fce8e6; color: #c5221f; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #c5221f; }
        .success { background: #d1fae5; color: #065f46; padding: 12px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 13px; border-left: 4px solid #10b981; }
        .hint { font-size: 12px; color: #9aa0a6; margin-top: 4px; }
        .btn { width: 100%; padding: 11px 24px; background: #10b981; color: #fff; border: none; border-radius: 4px; font-weight: 500; font-size: 15px; cursor: pointer; transition: all 0.2s; margin-top: 4px; }
        .btn:hover { background: #059669; box-shadow: 0 2px 8px rgba(16,185,129,0.3); }
        .footer { text-align: center; margin-top: 24px; font-size: 13px; color: #5f6368; }
        .footer a { color: #10b981; text-decoration: none; font-weight: 500; }
        .footer a:hover { text-decoration: underline; }
        .strength { height: 4px; border-radius: 2px; margin-top: 6px; transition: all .3s; background: #e5e7eb; }
        .strength-bar { height: 100%; border-radius: 2px; transition: all .3s; width: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="logo">IntegrityScan</div>
                <div class="icon"><i class="fas fa-key"></i></div>
                <div class="subtitle">Set your new password below.</div>
            </div>

            @if($errors->any())
                <div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', request('email')) }}" required>
                </div>

                <div class="form-group">
                    <label for="password">New password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                    <i class="fas fa-eye toggle-pw" onclick="togglePw('password', this)"></i>
                    <div class="strength"><div class="strength-bar" id="strength-bar"></div></div>
                    <div class="hint" id="strength-text">At least 8 characters</div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm new password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                    <i class="fas fa-eye toggle-pw" onclick="togglePw('password_confirmation', this)"></i>
                </div>

                <button type="submit" class="btn">Reset Password</button>
            </form>

            <div class="footer">
                <a href="{{ route('login') }}"><i class="fas fa-arrow-left" style="font-size:11px;"></i> Back to Sign in</a>
            </div>
        </div>
    </div>

    <script>
        function togglePw(id, icon) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }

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

        document.getElementById('password').addEventListener('input', function () {
            const val = this.value;
            const bar = document.getElementById('strength-bar');
            const txt = document.getElementById('strength-text');
            let score = 0;
            if (val.length >= 8)  score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const levels = [
                { w: '0%',   color: '#e5e7eb', label: 'At least 8 characters' },
                { w: '25%',  color: '#ef4444', label: 'Weak' },
                { w: '50%',  color: '#f97316', label: 'Fair' },
                { w: '75%',  color: '#eab308', label: 'Good' },
                { w: '100%', color: '#10b981', label: 'Strong' },
            ];
            bar.style.width  = levels[score].w;
            bar.style.background = levels[score].color;
            txt.textContent  = levels[score].label;
            txt.style.color  = levels[score].color;
        });
    </script>
</body>
</html>
