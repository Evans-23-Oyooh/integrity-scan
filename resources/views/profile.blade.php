@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.app')
@section('title', 'Profile Settings - IntegrityScan')
@section('content')
<style>
    .tool-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px; }
    .tool-header h1 { margin: 0 0 6px 0; font-size: 20px; font-weight: 700; }
    .tool-header p { margin: 0; opacity: 0.9; font-size: 13px; }
    .card { background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 24px; }
    .card-title { font-size: 15px; font-weight: 700; color: #1a1a1a; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; gap: 8px; }
    .card-title i { color: #10b981; }
    .form-label { font-weight: 600; font-size: 13px; color: #374151; margin-bottom: 6px; display: block; }
    .form-control { width: 100%; padding: 10px 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; transition: border-color 0.2s; }
    .form-control:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
    .form-control:disabled { background: #f9fafb; color: #6b7280; }
    .btn-save { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; transition: all 0.2s; }
    .btn-save:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
    .avatar { width: 72px; height: 72px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; color: white; flex-shrink: 0; }
    .field-group { margin-bottom: 18px; }
    .invalid-feedback { color: #dc2626; font-size: 12px; margin-top: 4px; display: block; }
</style>

<div style="max-width: 720px; margin: 0 auto; padding: 20px;">
    <div class="tool-header">
        <h1><i class="fas fa-user-cog" style="margin-right: 10px;"></i>Profile Settings</h1>
        <p>Manage your account information and security preferences</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Profile Info --}}
    <div class="card">
        <div class="card-title"><i class="fas fa-user"></i> Account Information</div>

        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div>
                <div style="font-weight: 700; font-size: 16px; color: #1a1a1a;">{{ $user->name }}</div>
                <div style="font-size: 13px; color: #6b7280;">{{ $user->email }}</div>
                <div style="margin-top: 4px;">
                    <span style="background: #d1fae5; color: #059669; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: capitalize;">
                        {{ $user->isSubscriptionActive() ? $user->subscription_plan : 'Free' }} Plan
                    </span>
                    @if($user->isAdmin())
                        <span style="background: #fef3c7; color: #d97706; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; margin-left: 4px;">Admin</span>
                    @endif
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PUT')
            <div class="field-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label class="form-label">Member Since</label>
                <input type="text" class="form-control" value="{{ $user->created_at->format('M d, Y') }}" disabled>
            </div>
            <button type="submit" class="btn-save"><i class="fas fa-save" style="margin-right: 6px;"></i>Save Changes</button>
        </form>
    </div>

    {{-- Two-Factor Authentication --}}
    <div class="card">
        <div class="card-title"><i class="fas fa-shield-alt"></i> Two-Factor Authentication</div>

        @if($user->two_factor_enabled)
            {{-- 2FA is ON --}}
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px; background: #d1fae5; border-radius: 10px; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="color: #059669; font-size: 20px;"></i>
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #065f46;">2FA is Enabled</div>
                    <div style="font-size: 12px; color: #047857;">Your account is protected with an authenticator app.</div>
                </div>
            </div>
            <form method="POST" action="{{ route('profile.2fa.disable') }}">
                @csrf
                <div class="field-group">
                    <label class="form-label">Confirm your password to disable 2FA</label>
                    <input type="password" name="password" class="form-control @error('disable_password') is-invalid @enderror" placeholder="Enter your password" required>
                    @error('disable_password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <button type="submit" style="background: #dc2626; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer;">
                    <i class="fas fa-times" style="margin-right: 6px;"></i>Disable 2FA
                </button>
            </form>
        @else
            {{-- 2FA is OFF --}}
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px; background: #fef3c7; border-radius: 10px; margin-bottom: 20px;">
                <i class="fas fa-exclamation-triangle" style="color: #d97706; font-size: 20px;"></i>
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #92400e;">2FA is Disabled</div>
                    <div style="font-size: 12px; color: #b45309;">Add an extra layer of security to your account.</div>
                </div>
            </div>

            <button id="setup2faBtn" type="button" class="btn-save" onclick="setup2fa()" style="margin-bottom: 20px;">
                <i class="fas fa-qrcode" style="margin-right: 6px;"></i>Set Up Two-Factor Auth
            </button>

            {{-- QR + confirm form (hidden until setup clicked) --}}
            <div id="qrSection" style="display:{{ $errors->has('code') ? 'block' : 'none' }}">
                <div style="text-align: center; margin-bottom: 16px;">
                    <p style="font-size: 13px; color: #374151; margin-bottom: 12px;">Scan this QR code with <strong>Google Authenticator</strong>, <strong>Authy</strong>, or any TOTP app.</p>
                    <img id="qrImage" src="" alt="QR Code" style="width: 200px; height: 200px; border: 1px solid #e5e5e5; border-radius: 8px; padding: 8px;">
                </div>
                <div style="background: #f9fafb; border: 1px solid #e5e5e5; border-radius: 8px; padding: 12px; margin-bottom: 16px; text-align: center;">
                    <div style="font-size: 11px; color: #6b7280; margin-bottom: 6px;">Or enter this key manually:</div>
                    <code id="secretKey" style="font-size: 14px; font-weight: 700; letter-spacing: 2px; color: #1a1a1a;"></code>
                    <button id="copyBtn" type="button" onclick="copySecret()" style="margin-left: 10px; background: #e5e7eb; border: none; padding: 4px 10px; border-radius: 6px; font-size: 11px; cursor: pointer;">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <form method="POST" action="{{ route('profile.2fa.enable') }}">
                    @csrf
                    <div class="field-group">
                        <label class="form-label">Enter the 6-digit code from your app to confirm</label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" placeholder="000000" maxlength="6" inputmode="numeric" style="letter-spacing: 6px; text-align: center; font-size: 18px;" required>
                        @error('code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn-save"><i class="fas fa-check" style="margin-right: 6px;"></i>Confirm & Enable 2FA</button>
                </form>
            </div>
        @endif
    </div>

    {{-- Change Password --}}
    <div class="card">
        <div class="card-title"><i class="fas fa-lock"></i> Change Password</div>

        @if($user->google_id && !$user->password)
            <div style="padding: 14px; background: #fef3c7; border-radius: 8px; font-size: 13px; color: #92400e; display: flex; align-items: center; gap: 8px;">
                <i class="fab fa-google"></i> Your account uses Google Sign-In. Password change is not available.
            </div>
        @else
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')
                <div class="field-group">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="field-group">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="field-group">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                </div>
                <button type="submit" class="btn-save"><i class="fas fa-key" style="margin-right: 6px;"></i>Update Password</button>
            </form>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function setup2fa() {
    const btn = document.getElementById('setup2faBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

    fetch('{{ route('profile.2fa.setup') }}')
        .then(r => r.json())
        .then(data => {
            document.getElementById('qrSection').style.display = 'block';
            document.getElementById('qrImage').src = 'data:image/svg+xml;base64,' + data.qr;
            document.getElementById('secretKey').textContent = data.secret;
            btn.style.display = 'none';
        });
}

function copySecret() {
    const text = document.getElementById('secretKey').textContent;
    navigator.clipboard.writeText(text);
    const btn = document.getElementById('copyBtn');
    btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
    setTimeout(() => btn.innerHTML = '<i class="fas fa-copy"></i> Copy', 2000);
}
</script>
@endsection
