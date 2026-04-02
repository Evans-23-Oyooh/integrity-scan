<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Expired - IntegrityScan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: linear-gradient(135deg, #10b981 0%, #059669 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 16px; padding: 48px 40px; max-width: 480px; width: 100%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .icon { width: 80px; height: 80px; background: #fef3c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .icon i { font-size: 36px; color: #f59e0b; }
        h1 { font-size: 24px; font-weight: 700; color: #111827; margin-bottom: 12px; }
        p { font-size: 14px; color: #6b7280; line-height: 1.6; margin-bottom: 8px; }
        .actions { display: flex; gap: 12px; margin-top: 32px; flex-wrap: wrap; }
        .btn { flex: 1; padding: 12px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; border: none; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s; min-width: 120px; }
        .btn-primary { background: linear-gradient(135deg, #10b981, #059669); color: white; }
        .btn-primary:hover { box-shadow: 0 4px 14px rgba(16,185,129,0.4); transform: translateY(-1px); }
        .btn-secondary { background: #f3f4f6; color: #374151; }
        .btn-secondary:hover { background: #e5e7eb; }
        .tip { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 14px 16px; margin-top: 24px; font-size: 12px; color: #166534; text-align: left; line-height: 1.6; }
        .tip strong { display: block; margin-bottom: 4px; }
        @media(max-width: 480px) { .card { padding: 32px 24px; } .actions { flex-direction: column; } }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <i class="fas fa-clock"></i>
        </div>
        <h1>Page Expired</h1>
        <p>Your session token has expired for security reasons. This usually happens when:</p>
        <p style="color:#374151; font-size:13px; margin-top:8px;">
            • You left the page open for too long<br>
            • Your browser was idle<br>
            • You opened the page in multiple tabs
        </p>

        <div class="actions">
            <button onclick="goBack()" class="btn btn-primary">
                <i class="fas fa-redo"></i> Try Again
            </button>
            <a href="{{ url('/') }}" class="btn btn-secondary">
                <i class="fas fa-home"></i> Go Home
            </a>
        </div>

        <div class="tip">
            <strong><i class="fas fa-lightbulb" style="margin-right:6px;"></i> What happened?</strong>
            For your security, form submissions require a valid session token. Clicking "Try Again" will reload the page with a fresh token so you can resubmit.
        </div>
    </div>

    <script>
        function goBack() {
            // Try to go back and reload to get fresh CSRF token
            if (window.history.length > 1) {
                window.history.back();
                // After going back, reload to refresh the token
                setTimeout(() => window.location.reload(), 300);
            } else {
                window.location.reload();
            }
        }

        // Auto-redirect back after 5 seconds
        let countdown = 5;
        const btn = document.querySelector('.btn-primary');
        const interval = setInterval(() => {
            countdown--;
            btn.innerHTML = `<i class="fas fa-redo"></i> Try Again (${countdown}s)`;
            if (countdown <= 0) {
                clearInterval(interval);
                goBack();
            }
        }, 1000);
    </script>
</body>
</html>
