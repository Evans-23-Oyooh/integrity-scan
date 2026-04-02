@extends('layouts.app')
@section('title', 'Dashboard - IntegrityScan')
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
    .action-card { background: white; border-radius: 12px; padding: 20px 14px; text-align: center; text-decoration: none; color: inherit; box-shadow: 0 2px 8px rgba(0,0,0,0.07); transition: all 0.25s; display: block; }
    .action-card:hover { transform: translateY(-6px); box-shadow: 0 10px 24px rgba(0,0,0,0.12); color: inherit; }
    .action-card i { font-size: 26px; margin-bottom: 10px; display: block; }
    .action-card .label { font-size: 12px; font-weight: 600; color: #333; }

    .coming-soon { opacity: 0.5; cursor: not-allowed; }
    .coming-soon:hover { transform: none; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
    .coming-badge { font-size: 10px; background: #f3f4f6; color: #999; padding: 2px 6px; border-radius: 4px; margin-top: 4px; display: inline-block; }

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
    <h1>Welcome back, {{ Auth::user()->name }}! 👋</h1>
    <p>Here's your IntegrityScan dashboard overview</p>
</div>

@if(!Auth::user()->isSubscriptionActive())
<div class="upgrade-banner">
    <div>
        <h3>🚀 Upgrade Your Plan</h3>
        <p>Unlock unlimited documents, forms, and priority support</p>
    </div>
    <a href="{{ route('upgrade') }}" class="upgrade-btn">View Plans</a>
</div>
@else
<div class="upgrade-banner" style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
    <div>
        <h3>✅ {{ ucfirst(Auth::user()->subscription_plan) }} Plan Active</h3>
        <p>
            @if(Auth::user()->subscription_ends_at)
                @php
                    $latestPayment = \App\Models\Payment::where('user_id', Auth::id())
                        ->where('status', 'success')
                        ->orderBy('created_at', 'desc')
                        ->first();
                    $billingPeriod = $latestPayment ? $latestPayment->billing_period : 'monthly';
                @endphp
                <span style="display: inline-flex; align-items: center; gap: 8px;">
                    @if($billingPeriod === 'yearly')
                        <span style="background: rgba(255,255,255,0.25); padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                            <i class="fas fa-calendar-alt"></i> Yearly Subscription
                        </span>
                    @else
                        <span style="background: rgba(255,255,255,0.25); padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                            <i class="fas fa-calendar"></i> Monthly Subscription
                        </span>
                    @endif
                    <span style="margin-left: 4px;">• Renews on {{ \Carbon\Carbon::parse(Auth::user()->subscription_ends_at)->format('M d, Y') }}</span>
                </span>
            @else
                Your subscription is active
            @endif
        </p>
    </div>
    <a href="{{ route('payment.history') }}" class="upgrade-btn">Payment History</a>
</div>

{{-- Plan Usage Progress --}}
@if(!empty($planUsage))
<div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); margin-bottom: 30px;">
    <div class="section-title" style="margin-top: 0;"><i class="fas fa-chart-line"></i> Plan Usage - {{ $planUsage['plan_name'] }}</div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        {{-- Documents Usage --}}
        <div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 14px; font-weight: 600; color: #333;">Documents This Month</span>
                <span style="font-size: 14px; font-weight: 600; color: #10b981;">
                    {{ $planUsage['docs_used'] }} / {{ $planUsage['docs_max'] == -1 ? '∞' : $planUsage['docs_max'] }}
                </span>
            </div>
            <div style="background: #e5e5e5; height: 8px; border-radius: 4px; overflow: hidden;">
                @php
                    $docsPercent = $planUsage['docs_max'] == -1 ? 0 : min(100, ($planUsage['docs_used'] / max(1, $planUsage['docs_max'])) * 100);
                @endphp
                <div style="background: {{ $docsPercent > 80 ? '#ef4444' : '#10b981' }}; height: 100%; width: {{ $docsPercent }}%; transition: width 0.3s;"></div>
            </div>
        </div>
        
        {{-- Forms Usage --}}
        <div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 14px; font-weight: 600; color: #333;">Forms Created</span>
                <span style="font-size: 14px; font-weight: 600; color: #3b82f6;">
                    {{ $planUsage['forms_used'] }} / {{ $planUsage['forms_max'] == -1 ? '∞' : $planUsage['forms_max'] }}
                </span>
            </div>
            <div style="background: #e5e5e5; height: 8px; border-radius: 4px; overflow: hidden;">
                @php
                    $formsPercent = $planUsage['forms_max'] == -1 ? 0 : min(100, ($planUsage['forms_used'] / max(1, $planUsage['forms_max'])) * 100);
                @endphp
                <div style="background: {{ $formsPercent > 80 ? '#ef4444' : '#3b82f6' }}; height: 100%; width: {{ $formsPercent }}%; transition: width 0.3s;"></div>
            </div>
        </div>
        
        {{-- Days Remaining --}}
        @if($planUsage['days_left'] !== null)
        <div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 14px; font-weight: 600; color: #333;">Days Remaining</span>
                <span style="font-size: 14px; font-weight: 600; color: #f59e0b;">{{ $planUsage['days_left'] }} days</span>
            </div>
            <div style="background: #e5e5e5; height: 8px; border-radius: 4px; overflow: hidden;">
                @php
                    $daysPercent = min(100, ($planUsage['days_left'] / 30) * 100);
                @endphp
                <div style="background: {{ $daysPercent < 20 ? '#ef4444' : '#f59e0b' }}; height: 100%; width: {{ $daysPercent }}%; transition: width 0.3s;"></div>
            </div>
        </div>
        @endif
    </div>
    
    @if($docsPercent > 80 || $formsPercent > 80)
    <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 12px 16px; border-radius: 8px; margin-top: 16px; font-size: 13px; color: #92400e;">
        <i class="fas fa-exclamation-triangle"></i> <strong>Warning:</strong> You're approaching your plan limits. Consider upgrading to avoid interruptions.
    </div>
    @endif
</div>
@endif
@endif

{{-- Usage Stats --}}
<div class="section-title"><i class="fas fa-chart-bar"></i> Your Usage</div>
<div class="stats-grid" style="margin-bottom: 30px;">
    <div class="stat-card">
        <div class="stat-num">{{ $stats['plagiarism_checks'] }}</div>
        <div class="stat-lbl">Plagiarism Checks</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">{{ $stats['ai_detections'] }}</div>
        <div class="stat-lbl">AI Detections</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">{{ $stats['documents'] }}</div>
        <div class="stat-lbl">Documents</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">{{ $stats['forms'] }}</div>
        <div class="stat-lbl">Forms Created</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">{{ $stats['urls'] }}</div>
        <div class="stat-lbl">URLs Shortened</div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="section-title"><i class="fas fa-bolt"></i> Quick Actions</div>
<div class="action-grid">
    <a href="{{ route('plagiarism.check') }}" class="action-card">
        <i class="fas fa-search" style="color:#10b981;"></i>
        <div class="label">Plagiarism Check</div>
    </a>
    <a href="{{ route('plagiarism.removal') }}" class="action-card">
        <i class="fas fa-eraser" style="color:#10b981;"></i>
        <div class="label">Remove Plagiarism</div>
    </a>
    <a href="{{ route('ai.detection') }}" class="action-card">
        <i class="fas fa-robot" style="color:#3b82f6;"></i>
        <div class="label">AI Detection</div>
    </a>
    <a href="{{ route('text.summary') }}" class="action-card">
        <i class="fas fa-compress-alt" style="color:#8b5cf6;"></i>
        <div class="label">Text Summary</div>
    </a>
    <a href="{{ route('sentiment.analysis') }}" class="action-card">
        <i class="fas fa-smile" style="color:#f59e0b;"></i>
        <div class="label">Sentiment Analysis</div>
    </a>
    <a href="{{ route('text.statistics') }}" class="action-card">
        <i class="fas fa-chart-pie" style="color:#ec4899;"></i>
        <div class="label">Text Statistics</div>
    </a>
    <a href="{{ route('text.tts') }}" class="action-card">
        <i class="fas fa-volume-up" style="color:#10b981;"></i>
        <div class="label">Text to Speech</div>
    </a>
    <a href="{{ route('stt.index') }}" class="action-card">
        <i class="fas fa-microphone" style="color:#6366f1;"></i>
        <div class="label">Speech to Text</div>
    </a>
    <a href="{{ route('url.shortener') }}" class="action-card">
        <i class="fas fa-link" style="color:#06b6d4;"></i>
        <div class="label">URL Shortener</div>
    </a>
    <a href="{{ route('qr.generator') }}" class="action-card">
        <i class="fas fa-qrcode" style="color:#14b8a6;"></i>
        <div class="label">QR Generator</div>
    </a>
    <a href="{{ route('documents.create') }}" class="action-card">
        <i class="fas fa-file-upload" style="color:#6366f1;"></i>
        <div class="label">Add Document</div>
    </a>
    <a href="{{ route('forms.create') }}" class="action-card">
        <i class="fas fa-wpforms" style="color:#f59e0b;"></i>
        <div class="label">Create Form</div>
    </a>
    <a href="{{ route('analytics') }}" class="action-card">
        <i class="fas fa-chart-bar" style="color:#10b981;"></i>
        <div class="label">Analytics</div>
    </a>
    <a href="{{ route('image.converter') }}" class="action-card">
        <i class="fas fa-image" style="color:#8b5cf6;"></i>
        <div class="label">Image Converter</div>
    </a>
    <a href="{{ route('document.converter') }}" class="action-card">
        <i class="fas fa-file-export" style="color:#3b82f6;"></i>
        <div class="label">Doc Converter</div>
    </a>
    <a href="{{ route('video.converter') }}" class="action-card">
        <i class="fas fa-film" style="color:#7c3aed;"></i>
        <div class="label">Video to Audio</div>
    </a>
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
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 1:</strong> Upload or paste your text</span></div>
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 2:</strong> Select the analysis type</span></div>
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 3:</strong> Review detailed results</span></div>
        <div class="feature-item"><i class="fas fa-circle" style="font-size:8px; margin-top:5px;"></i><span><strong>Step 4:</strong> Export or share findings</span></div>
        <div class="tips-box">
            <h6><i class="fas fa-lightbulb"></i> Pro Tips</h6>
            <ul>
                <li>Add reference documents for better plagiarism detection</li>
                <li>Adjust sensitivity thresholds for accurate results</li>
                <li>Use form builder to collect structured data</li>
                <li>Check analytics to track your usage over time</li>
            </ul>
        </div>
    </div>
</div>

@endsection
