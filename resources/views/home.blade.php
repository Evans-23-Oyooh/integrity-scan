@extends('layouts.app')
@section('title', 'Welcome - IntegrityScan')
@section('content')
<style>
    .dashboard-header { margin-bottom: 30px; }
    .dashboard-header h1 { font-size: 22px; font-weight: 700; color: #1a1a1a; margin-bottom: 6px; }
    .dashboard-header p { color: #666; font-size: 14px; margin: 0; }

    .upgrade-banner { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 20px 24px; border-radius: 12px; margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-shadow: 0 8px 20px rgba(16,185,129,0.2); }
    .upgrade-banner h3 { margin: 0 0 4px 0; font-size: 16px; font-weight: 700; }
    .upgrade-banner p { margin: 0; font-size: 13px; opacity: 0.9; }
    .upgrade-btn { background: white; color: #059669; padding: 9px 22px; border-radius: 7px; text-decoration: none; font-weight: 700; font-size: 13px; white-space: nowrap; transition: all 0.2s; }
    .upgrade-btn:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.15); color: #059669; }

    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px; margin-bottom: 30px; }
    .stat-card { background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
    .stat-card .stat-num { font-size: 32px; font-weight: 700; color: #10b981; }
    .stat-card .stat-lbl { font-size: 12px; color: #666; margin-top: 4px; }

    .section-title { font-size: 15px; font-weight: 700; color: #1a1a1a; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px; }
    .section-title i { color: #10b981; }

    .action-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 14px; margin-bottom: 30px; }
    .action-card { background: white; border-radius: 12px; padding: 20px 14px; text-align: center; text-decoration: none; color: inherit; box-shadow: 0 2px 8px rgba(0,0,0,0.07); transition: all 0.25s; display: block; cursor: pointer; }
    .action-card:hover { transform: translateY(-6px); box-shadow: 0 10px 24px rgba(0,0,0,0.12); color: inherit; }
    .action-card i { font-size: 26px; margin-bottom: 10px; display: block; }
    .action-card .label { font-size: 12px; font-weight: 600; color: #333; }

    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .info-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
    .feature-item { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; font-size: 13px; color: #555; }
    .feature-item i { color: #10b981; margin-top: 2px; flex-shrink: 0; }
    .tips-box { background: #f0fdf4; border-left: 4px solid #10b981; padding: 16px; border-radius: 8px; margin-top: 16px; }
    .tips-box h6 { color: #1a1a1a; margin: 0 0 10px 0; font-weight: 700; font-size: 13px; }
    .tips-box ul { margin: 0; padding-left: 18px; font-size: 13px; color: #666; }
    .tips-box li { margin-bottom: 6px; }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .action-grid { grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); }
    }
</style>

<div class="dashboard-header">
    <h1>Welcome to IntegrityScan! 👋</h1>
    <p>AI-Powered Content Analysis Platform with 15+ powerful tools</p>
</div>

<div class="upgrade-banner">
    <div>
        <h3>🚀 Get Started with IntegrityScan</h3>
        <p>Access plagiarism detection, AI analysis, and 15+ powerful tools</p>
    </div>
    @auth
    <a href="{{ route('dashboard') }}" class="upgrade-btn">Go to Dashboard</a>
    @else
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('login') }}" class="upgrade-btn">Login</a>
        <a href="{{ route('register') }}" class="upgrade-btn" style="background:rgba(255,255,255,0.2);color:white;border:2px solid rgba(255,255,255,0.6);">Register Free</a>
    </div>
    @endauth
</div>

{{-- Platform Stats --}}
<div class="section-title"><i class="fas fa-chart-bar"></i> Platform Statistics</div>
<div class="stats-grid" style="margin-bottom: 30px;">
    <div class="stat-card">
        <div class="stat-num">50K+</div>
        <div class="stat-lbl">Documents Analyzed</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">10K+</div>
        <div class="stat-lbl">Active Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">99.9%</div>
        <div class="stat-lbl">Accuracy Rate</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">15+</div>
        <div class="stat-lbl">Powerful Tools</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">&lt;2s</div>
        <div class="stat-lbl">Response Time</div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="section-title"><i class="fas fa-bolt"></i> Explore Features</div>
<div class="action-grid">
    <div class="action-card" onclick="handleFeatureClick('{{ route('plagiarism.check') }}')">
        <i class="fas fa-search" style="color:#10b981;"></i>
        <div class="label">Plagiarism Check</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('plagiarism.removal') }}')">
        <i class="fas fa-eraser" style="color:#10b981;"></i>
        <div class="label">Remove Plagiarism</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('ai.detection') }}')">
        <i class="fas fa-robot" style="color:#3b82f6;"></i>
        <div class="label">AI Detection</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('text.summary') }}')">
        <i class="fas fa-compress-alt" style="color:#8b5cf6;"></i>
        <div class="label">Text Summary</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('sentiment.analysis') }}')">
        <i class="fas fa-smile" style="color:#f59e0b;"></i>
        <div class="label">Sentiment Analysis</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('text.statistics') }}')">
        <i class="fas fa-chart-pie" style="color:#ec4899;"></i>
        <div class="label">Text Statistics</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('text.tts') }}')">
        <i class="fas fa-volume-up" style="color:#10b981;"></i>
        <div class="label">Text to Speech</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('stt.index') }}')">
        <i class="fas fa-microphone" style="color:#6366f1;"></i>
        <div class="label">Speech to Text</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('url.shortener') }}')">
        <i class="fas fa-link" style="color:#06b6d4;"></i>
        <div class="label">URL Shortener</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('qr.generator') }}')">
        <i class="fas fa-qrcode" style="color:#14b8a6;"></i>
        <div class="label">QR Generator</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('documents.create') }}')">
        <i class="fas fa-file-upload" style="color:#6366f1;"></i>
        <div class="label">Add Document</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('forms.create') }}')">
        <i class="fas fa-wpforms" style="color:#f59e0b;"></i>
        <div class="label">Create Form</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('analytics') }}')">
        <i class="fas fa-chart-bar" style="color:#10b981;"></i>
        <div class="label">Analytics</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('image.converter') }}')">
        <i class="fas fa-image" style="color:#8b5cf6;"></i>
        <div class="label">Image Converter</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('document.converter') }}')">
        <i class="fas fa-file-export" style="color:#3b82f6;"></i>
        <div class="label">Doc Converter</div>
    </div>
    <div class="action-card" onclick="handleFeatureClick('{{ route('video.converter') }}')">
        <i class="fas fa-film" style="color:#7c3aed;"></i>
        <div class="label">Video to Audio</div>
    </div>
</div>

{{-- Info Cards --}}
<div class="info-grid">
    <div class="info-card">
        <div class="section-title" style="margin-top:0;"><i class="fas fa-star"></i> Platform Features</div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>Multi-algorithm plagiarism detection</span></div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>AI content detection & humanization</span></div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>Advanced text summarization</span></div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>Sentiment analysis with scoring</span></div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>URL shortening with analytics</span></div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>QR code generation (10+ types)</span></div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>Form builder with responses</span></div>
        <div class="feature-item"><i class="fas fa-check-circle"></i><span>Text to speech & speech to text</span></div>
    </div>
    <div class="info-card">
        <div class="section-title" style="margin-top:0;"><i class="fas fa-graduation-cap"></i> Getting Started</div>
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 1:</strong> Create your free account</span></div>
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 2:</strong> Upload or paste your text</span></div>
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 3:</strong> Select the analysis type</span></div>
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 4:</strong> Review detailed results</span></div>
        <div class="tips-box">
            <h6><i class="fas fa-lightbulb"></i> Why Choose IntegrityScan?</h6>
            <ul>
                <li>Enterprise-grade security & encryption</li>
                <li>Lightning-fast results in under 2 seconds</li>
                <li>User-friendly interface for everyone</li>
                <li>Free forever plan with premium options</li>
            </ul>
        </div>
    </div>
</div>

<script>
function handleFeatureClick(route) {
    @auth
        window.location.href = route;
    @else
        // Store intended destination
        sessionStorage.setItem('intended_url', route);
        window.location.href = '{{ route('login') }}';
    @endauth
}
</script>

@endsection
