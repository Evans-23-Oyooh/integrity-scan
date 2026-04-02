@extends('layouts.app')
@section('title', 'URL Shortener - IntegrityScan')
@section('content')

<style>
    .url-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    .url-header h1 { margin: 0 0 8px 0; font-size: 20px; font-weight: 700; }
    .url-header p { margin: 0; opacity: 0.95; font-size: 13px; }
    .form-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .form-group { margin-bottom: 28px; }
    .form-label { display: block; margin-bottom: 12px; font-weight: 600; color: #1a1a1a; font-size: 13px; }
    .form-input { width: 100%; padding: 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; font-family: 'Segoe UI', sans-serif; }
    .form-input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .form-select { width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; background: white; cursor: pointer; }
    .form-select:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .submit-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3); }
    .info-box {
        background: #f0fdf4;
        border-left: 4px solid #10b981;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .info-box h4 { font-size: 14px; margin: 0 0 10px 0; color: #1a1a1a; }
    .info-box ul { margin: 0; padding-left: 20px; font-size: 13px; color: #666; }
    .info-box li { margin-bottom: 5px; }
    .history-table { width: 100%; border-collapse: collapse; }
    .history-table th { background: #f9fafb; padding: 12px; text-align: left; font-size: 12px; color: #666; font-weight: 600; border-bottom: 2px solid #e5e5e5; }
    .history-table td { padding: 12px; border-bottom: 1px solid #f0f0f0; font-size: 13px; }
    .history-table tr:hover { background: #f9fafb; }
    .short-link { color: #10b981; font-weight: 600; text-decoration: none; }
    .short-link:hover { text-decoration: underline; }
    .click-badge { background: #dcfce7; color: #065f46; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }
</style>

<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div class="url-header">
        <h1><i class="fas fa-link" style="margin-right: 12px;"></i>URL Shortener</h1>
        <p>Create short, memorable links with custom aliases and expiration dates</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="form-card">
        <div class="info-box">
            <h4><i class="fas fa-info-circle"></i> Features</h4>
            <ul>
                <li><strong>Short URLs:</strong> Generate compact 6-character links</li>
                <li><strong>Custom Aliases:</strong> Create memorable branded links</li>
                <li><strong>Expiration:</strong> Set automatic link expiration (1-365 days)</li>
                <li><strong>Click Tracking:</strong> Monitor how many times your links are clicked</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('url.shortener') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Long URL</label>
                <input type="url" name="url" class="form-input" placeholder="https://example.com/very/long/url/that/needs/shortening" required value="{{ old('url') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Custom Alias (Optional)</label>
                <input type="text" name="custom_alias" class="form-input" placeholder="my-custom-link" value="{{ old('custom_alias') }}">
                <small style="color: #666; font-size: 12px; display: block; margin-top: 5px;">
                    Leave empty for random 6-character code. Use letters, numbers, dashes, and underscores only.
                </small>
            </div>

            <div class="form-group">
                <label class="form-label">Expiration (Optional)</label>
                <select name="expires_in" class="form-select">
                    <option value="">Never expires</option>
                    <option value="1">1 day</option>
                    <option value="7">7 days</option>
                    <option value="30">30 days</option>
                    <option value="90">90 days</option>
                    <option value="365">1 year</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-compress-alt" style="margin-right: 8px;"></i>Shorten URL
            </button>
        </form>
    </div>

    @if($recentUrls->count() > 0)
    <div class="form-card">
        <h3 style="margin: 0 0 20px 0; font-size: 16px; color: #1a1a1a;">
            <i class="fas fa-history" style="color: #10b981;"></i> Recent Short URLs
        </h3>
        <div style="overflow-x: auto;">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Short URL</th>
                        <th>Original URL</th>
                        <th>Clicks</th>
                        <th>Expires</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentUrls as $url)
                    <tr>
                        <td>
                            <a href="{{ $url->getShortUrl() }}" target="_blank" class="short-link">
                                {{ $url->custom_alias ?? $url->short_code }}
                            </a>
                        </td>
                        <td>{{ Str::limit($url->original_url, 50) }}</td>
                        <td><span class="click-badge">{{ $url->clicks }} clicks</span></td>
                        <td>
                            @if($url->expires_at)
                                {{ $url->expires_at->format('M d, Y') }}
                            @else
                                <span style="color: #10b981;">Never</span>
                            @endif
                        </td>
                        <td>{{ $url->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

@endsection
