@extends('layouts.app')
@section('title', 'URL Shortened - IntegrityScan')
@section('content')

<style>
    .result-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
    }
    .result-header h1 { margin: 0 0 10px 0; font-size: 24px; }
    .result-card {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .url-display {
        background: #f0fdf4;
        padding: 20px;
        border-radius: 8px;
        border: 2px solid #10b981;
        margin-bottom: 20px;
        position: relative;
    }
    .url-display .label { font-size: 12px; color: #666; margin-bottom: 8px; font-weight: 600; text-transform: uppercase; }
    .url-display .url { font-size: 20px; color: #10b981; font-weight: 700; word-break: break-all; }
    .copy-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #10b981;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        transition: all 0.2s;
    }
    .copy-btn:hover { background: #059669; }
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .stat-box {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
    }
    .stat-value { font-size: 32px; font-weight: 700; color: #10b981; margin-bottom: 5px; }
    .stat-label { font-size: 13px; color: #666; }
    .action-btn {
        display: inline-block;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-right: 10px;
        transition: all 0.2s;
        font-size: 14px;
    }
    .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    .btn-secondary {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
    }
    .btn-outline {
        background: white;
        color: #10b981;
        border: 2px solid #10b981;
    }
    .btn-outline:hover { background: #f0fdf4; }
    .info-box {
        background: #fffbeb;
        border-left: 4px solid #f59e0b;
        padding: 15px;
        border-radius: 8px;
        margin-top: 20px;
    }
    .info-box p { margin: 0; font-size: 13px; color: #92400e; }
</style>

<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div class="result-header">
        <h1>
            <i class="fas fa-check-circle"></i>
            URL Shortened Successfully!
        </h1>
        <p style="margin: 0; opacity: 0.95;">Your short URL is ready to use</p>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-link" style="color: #10b981;"></i> Your Short URL
        </h3>
        
        <div class="url-display">
            <button class="copy-btn" onclick="copyUrl()">
                <i class="fas fa-copy"></i> Copy
            </button>
            <div class="label">Short URL</div>
            <div class="url" id="shortUrl">{{ $short_url }}</div>
        </div>

        <div style="background: #f9fafb; padding: 15px; border-radius: 8px;">
            <div class="label" style="font-size: 12px; color: #666; margin-bottom: 8px;">Original URL</div>
            <div style="font-size: 14px; color: #666; word-break: break-all;">{{ $original_url }}</div>
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-chart-bar" style="color: #10b981;"></i> URL Details
        </h3>
        <div class="stat-grid">
            <div class="stat-box">
                <div class="stat-value">{{ strlen($short_code) }}</div>
                <div class="stat-label">Characters</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">0</div>
                <div class="stat-label">Clicks</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">
                    @if($expires_at)
                        {{ $expires_at->diffInDays(now()) }}
                    @else
                        ∞
                    @endif
                </div>
                <div class="stat-label">
                    @if($expires_at)
                        Days Until Expiry
                    @else
                        Never Expires
                    @endif
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ round((strlen($short_url) / strlen($original_url)) * 100) }}%</div>
                <div class="stat-label">Size Reduction</div>
            </div>
        </div>

        @if($expires_at)
        <div class="info-box">
            <p><i class="fas fa-clock"></i> <strong>Expiration Notice:</strong> This short URL will expire on {{ $expires_at->format('F d, Y \a\t g:i A') }}</p>
        </div>
        @endif
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-share-alt" style="color: #10b981;"></i> Share Your Link
        </h3>
        <div style="text-align: center;">
            <a href="https://twitter.com/intent/tweet?url={{ urlencode($short_url) }}&text=Check%20this%20out!" target="_blank" class="action-btn btn-outline">
                <i class="fab fa-twitter"></i> Share on Twitter
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($short_url) }}" target="_blank" class="action-btn btn-outline">
                <i class="fab fa-facebook"></i> Share on Facebook
            </a>
            <a href="https://wa.me/?text={{ urlencode($short_url) }}" target="_blank" class="action-btn btn-outline">
                <i class="fab fa-whatsapp"></i> Share on WhatsApp
            </a>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('url.shortener') }}" class="action-btn btn-primary">
            <i class="fas fa-plus"></i> Shorten Another URL
        </a>
        <a href="{{ route('dashboard') }}" class="action-btn btn-secondary">
            <i class="fas fa-home"></i> Back to Dashboard
        </a>
    </div>
</div>

<script>
function copyUrl() {
    const url = document.getElementById('shortUrl').innerText;
    navigator.clipboard.writeText(url).then(() => {
        const btn = event.target.closest('.copy-btn');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(() => {
            btn.innerHTML = originalHTML;
        }, 2000);
    });
}
</script>

@endsection
