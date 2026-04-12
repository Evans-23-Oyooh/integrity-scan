{{--
    Guest usage banner + login modal.
    Included automatically on guest-accessible feature pages.
    Variables injected by GuestFeatureLimit middleware:
      $guestUsed    — how many times used this session
      $guestLimit   — max free uses (3)
      $guestFeature — feature key
--}}
@php
    $used    = $guestUsed    ?? 0;
    $limit   = $guestLimit   ?? 3;
    $feature = $guestFeature ?? '';
    $remaining = max(0, $limit - $used);
    $isGuest = !auth()->check();
@endphp

@if($isGuest)
{{-- ── Usage counter banner ─────────────────────────────────────────── --}}
<div id="guest-banner" style="
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 13px;
    border-bottom: 2px solid #10b981;
">
    <div style="display: flex; align-items: center; gap: 10px;">
        <span style="background: #10b981; color: white; padding: 3px 10px; border-radius: 20px; font-weight: 700; font-size: 12px;">FREE TRIAL</span>
        <span>
            @if($remaining > 0)
                You have <strong style="color: #10b981;">{{ $remaining }} free use{{ $remaining !== 1 ? 's' : '' }}</strong> remaining for this feature.
            @else
                <strong style="color: #f87171;">You've used all {{ $limit }} free uses.</strong> Create a free account to continue.
            @endif
        </span>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('login') }}" style="padding: 7px 16px; background: transparent; color: #10b981; border: 1px solid #10b981; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 12px;">
            Log In
        </a>
        <a href="{{ route('register') }}" style="padding: 7px 16px; background: #10b981; color: white; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 12px;">
            Sign Up Free
        </a>
    </div>
</div>

{{-- ── Usage dots ───────────────────────────────────────────────────── --}}
<div style="background: #f0fdf4; border-bottom: 1px solid #d1fae5; padding: 8px 20px; display: flex; align-items: center; gap: 12px; font-size: 12px; color: #065f46;">
    <span style="font-weight: 600;">Free uses:</span>
    <div style="display: flex; gap: 6px;">
        @for($i = 1; $i <= $limit; $i++)
            <div style="
                width: 14px; height: 14px; border-radius: 50%;
                background: {{ $i <= $used ? '#10b981' : '#d1fae5' }};
                border: 2px solid {{ $i <= $used ? '#059669' : '#a7f3d0' }};
            "></div>
        @endfor
    </div>
    <span style="color: #6b7280;">{{ $used }}/{{ $limit }} used this session</span>
</div>

{{-- ── Login modal (shown when limit reached via JS) ───────────────── --}}
<div id="guest-limit-modal" style="
    display: none;
    position: fixed; inset: 0; z-index: 9999;
    background: rgba(0,0,0,0.6);
    align-items: center; justify-content: center;
">
    <div style="
        background: white; border-radius: 16px; padding: 40px 36px;
        max-width: 440px; width: 90%; text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: slideUp 0.25s ease;
    ">
        <div style="font-size: 48px; margin-bottom: 16px;">🔒</div>
        <h2 style="margin: 0 0 10px 0; font-size: 22px; color: #1a1a1a;">Free limit reached</h2>
        <p style="margin: 0 0 24px 0; color: #666; font-size: 14px; line-height: 1.6;">
            You've used all <strong>{{ $limit }} free uses</strong> for this feature.
            Create a free account to get unlimited access.
        </p>

        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
            <a href="{{ route('register') }}" style="
                padding: 14px; background: linear-gradient(135deg, #10b981, #059669);
                color: white; border-radius: 8px; text-decoration: none;
                font-weight: 700; font-size: 15px;
            ">
                🚀 Create Free Account
            </a>
            <a href="{{ route('login') }}" style="
                padding: 14px; background: #f3f4f6; color: #333;
                border-radius: 8px; text-decoration: none;
                font-weight: 600; font-size: 14px;
            ">
                Already have an account? Log In
            </a>
        </div>

        <button onclick="document.getElementById('guest-limit-modal').style.display='none'"
            style="background: none; border: none; color: #999; font-size: 13px; cursor: pointer;">
            Maybe later
        </button>
    </div>
</div>

<style>
@keyframes slideUp {
    from { transform: translateY(30px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
}
</style>

<script>
// Show modal when AJAX response indicates limit reached
window._guestUsed  = {{ $used }};
window._guestLimit = {{ $limit }};

function checkGuestLimit(response) {
    if (response && response.guest_limit_reached) {
        document.getElementById('guest-limit-modal').style.display = 'flex';
        return true;
    }
    return false;
}

// Auto-show if already at limit and user tries to submit
document.addEventListener('DOMContentLoaded', function () {
    @if($remaining <= 0)
    // Intercept all form submissions on this page
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('guest-limit-modal').style.display = 'flex';
        });
    });
    // Intercept AJAX submit buttons
    document.querySelectorAll('[data-ajax-submit], button[type="button"]').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (window._guestUsed >= window._guestLimit) {
                e.preventDefault();
                e.stopPropagation();
                document.getElementById('guest-limit-modal').style.display = 'flex';
            }
        });
    });
    @endif
});

// Close modal on backdrop click
document.getElementById('guest-limit-modal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
@endif
