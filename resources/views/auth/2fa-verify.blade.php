<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - IntegrityScan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; font-family: 'Roboto', sans-serif; }
        .card { background: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 24px rgba(0,0,0,0.1); max-width: 420px; width: 100%; }
        .icon-wrap { width: 64px; height: 64px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .form-control { padding: 12px 16px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 20px; letter-spacing: 8px; text-align: center; }
        .form-control:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); outline: none; }
        .btn-verify { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 700; font-size: 14px; width: 100%; cursor: pointer; transition: all 0.2s; }
        .btn-verify:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-wrap">
            <i class="fas fa-shield-alt" style="font-size: 28px; color: white;"></i>
        </div>
        <h5 style="text-align: center; font-weight: 700; margin-bottom: 6px;">Two-Factor Authentication</h5>
        <p style="text-align: center; color: #6b7280; font-size: 13px; margin-bottom: 28px;">Enter the 6-digit code from your authenticator app.</p>

        @if($errors->any())
            <div class="alert alert-danger" style="font-size: 13px; border-radius: 8px;">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('2fa.verify.post') }}">
            @csrf
            <div style="margin-bottom: 20px;">
                <input type="text" name="code" class="form-control" placeholder="000000" maxlength="6" autofocus autocomplete="off" inputmode="numeric">
            </div>
            <button type="submit" class="btn-verify"><i class="fas fa-check" style="margin-right: 8px;"></i>Verify</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="margin-top: 16px; text-align: center;">
            @csrf
            <button type="submit" style="background: none; border: none; color: #6b7280; font-size: 13px; cursor: pointer;">
                <i class="fas fa-sign-out-alt" style="margin-right: 4px;"></i>Sign out and use a different account
            </button>
        </form>
    </div>
</body>
</html>
