<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IntegrityScan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/mobile-responsive.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', 'Google Sans', -apple-system, BlinkMacSystemFont, sans-serif; background: #f8f9fa; }
        
        .navbar-top {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand { color: white; font-weight: 700; font-size: 18px; text-decoration: none; }
        
        .menu-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            display: none;
            padding: 0;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
        }
        
        .container-main {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        
        .sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e5e5e5;
            overflow-y: auto;
            transition: all 0.3s ease;
            box-shadow: 2px 0 8px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .sidebar-header h5 { margin: 0; font-weight: 600; font-size: 16px; }
        .sidebar-header small { opacity: 0.9; display: block; margin-top: 5px; }
        
        .nav-section { margin: 20px 0; }
        .nav-section-title { font-size: 12px; font-weight: 600; color: #999; text-transform: uppercase; padding: 0 20px; margin-bottom: 10px; letter-spacing: 0.5px; }
        
        .nav-link {
            color: #333;
            padding: 12px 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            font-size: 14px;
        }
        
        .nav-link:hover { background: #f0f0f0; color: #10b981; }
        .nav-link.active { background: rgba(16,185,129,0.1); color: #10b981; border-left: 3px solid #10b981; padding-left: 17px; }
        .nav-link i { width: 18px; text-align: center; }
        
        .logout-section { margin-top: auto; padding-top: 20px; border-top: 1px solid #e5e5e5; flex-shrink: 0; }
        
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f8f9fa;
        }
        
        .content-area {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        
        .footer {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            border-top: 1px solid #059669;
        }
        
        .footer a { color: #fff; text-decoration: none; font-weight: 500; }
        
        @media (max-width: 768px) {
            .menu-btn { display: flex; }
            .sidebar {
                position: fixed;
                left: -280px;
                top: 60px;
                height: calc(100vh - 60px);
                z-index: 999;
                max-height: calc(100vh - 60px);
                width: 280px;
            }
            .sidebar.active { left: 0; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 60px;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 998;
            }
            .sidebar-overlay.active { display: block; }
            .content-area { padding: 16px; }
            .logout-section { padding-bottom: 20px; }
            .navbar-top { padding: 10px 16px; width: 100%; }
            .container-main { width: 100%; }
            .main-content { width: 100%; min-width: 0; overflow-x: hidden; }
        }
        @media (max-width: 480px) {
            .content-area { padding: 12px; }
            .navbar-top { padding: 8px 12px; }
        }
    </style>
</head>
<body>
    <div class="navbar-top">
        <a href="/" class="navbar-brand">
            @if(!empty($appLogo))
                <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo"
                     style="max-height: 32px; max-width: 130px; object-fit: contain; vertical-align: middle; margin-right: 6px;">
            @else
                <i class="fas fa-shield-alt" style="margin-right: 8px;"></i>IntegrityScan
            @endif
        </a>
        <button class="menu-btn" id="menuBtn"><i class="fas fa-bars"></i></button>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="container-main">
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h5>Welcome!</h5>
                <small>{{ Auth::check() ? Auth::user()->name : 'Guest' }}</small>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Text Analysis</div>
                <a href="{{ route('plagiarism.check') }}" class="nav-link {{ request()->routeIs('plagiarism.check') ? 'active' : '' }}">
                    <i class="fas fa-search"></i>Plagiarism Check
                    @php $pc = \App\Models\PlagiarismCheck::where('user_id', Auth::id())->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(); $pcLimit = \App\Models\SubscriptionPlan::where('slug', Auth::user()->subscription_plan ?? 'free')->value('features_access'); $pcLimit = is_array($pcLimit) ? ($pcLimit['plagiarism_check']['limit'] ?? 5) : 5; @endphp
                    @if($pcLimit !== -1)<span style="margin-left:auto;font-size:10px;background:{{ $pc >= $pcLimit ? '#fee2e2' : '#f3f4f6' }};color:{{ $pc >= $pcLimit ? '#dc2626' : '#9ca3af' }};padding:2px 6px;border-radius:10px;font-weight:600;">{{ $pc }}/{{ $pcLimit }}</span>@endif
                </a>
                <a href="{{ route('ai.detection') }}" class="nav-link {{ request()->routeIs('ai.detection') ? 'active' : '' }}">
                    <i class="fas fa-robot"></i>AI Detection
                    @php $ai = \App\Models\AIDetection::where('user_id', Auth::id())->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(); $aiPlan = \App\Models\SubscriptionPlan::where('slug', Auth::user()->subscription_plan ?? 'free')->value('features_access'); $aiLimit = is_array($aiPlan) ? ($aiPlan['ai_detection']['limit'] ?? 5) : 5; @endphp
                    @if($aiLimit !== -1)<span style="margin-left:auto;font-size:10px;background:{{ $ai >= $aiLimit ? '#fee2e2' : '#f3f4f6' }};color:{{ $ai >= $aiLimit ? '#dc2626' : '#9ca3af' }};padding:2px 6px;border-radius:10px;font-weight:600;">{{ $ai }}/{{ $aiLimit }}</span>@endif
                </a>
                <a href="{{ route('text.summary') }}" class="nav-link {{ request()->routeIs('text.summary') ? 'active' : '' }}"><i class="fas fa-compress-alt"></i>Text Summary</a>
                <a href="{{ route('sentiment.analysis') }}" class="nav-link {{ request()->routeIs('sentiment.analysis') ? 'active' : '' }}"><i class="fas fa-smile"></i>Sentiment Analysis</a>
                <a href="{{ route('text.statistics') }}" class="nav-link {{ request()->routeIs('text.statistics') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i>Text Statistics</a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Tools</div>
                <a href="{{ route('url.shortener') }}" class="nav-link"><i class="fas fa-link"></i>URL Shortener</a>
                <a href="{{ route('qr.generator') }}" class="nav-link"><i class="fas fa-qrcode"></i>QR Generator</a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Audio Tools</div>
                <a href="{{ route('text.tts') }}" class="nav-link"><i class="fas fa-volume-up"></i>Text to Speech</a>
                <a href="{{ route('stt.index') }}" class="nav-link"><i class="fas fa-microphone"></i>Speech to Text</a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Documents</div>
                <a href="{{ route('documents.create') }}" class="nav-link"><i class="fas fa-plus"></i>Add Document</a>
                <a href="{{ route('documents.list') }}" class="nav-link"><i class="fas fa-file-alt"></i>Documents</a>
                <a href="{{ route('analytics') }}" class="nav-link"><i class="fas fa-chart-bar"></i>Analytics</a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Converters</div>
                <a href="{{ route('image.converter') }}" class="nav-link"><i class="fas fa-image"></i>Image Converter</a>
                <a href="{{ route('document.converter') }}" class="nav-link"><i class="fas fa-file-export"></i>Document Converter</a>
                <a href="{{ route('video.converter') }}" class="nav-link"><i class="fas fa-film"></i>Video to Audio</a>
            </div>

            <div class="nav-section">
                <a href="{{ route('forms.templates') }}" class="nav-link"><i class="fas fa-th-large"></i>Form Templates</a>
                <a href="{{ route('forms.create') }}" class="nav-link"><i class="fas fa-plus"></i>Create Form</a>
                <a href="{{ route('forms.index') }}" class="nav-link"><i class="fas fa-list"></i>My Forms</a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Support</div>
                <a href="{{ route('support.index') }}" class="nav-link {{ request()->routeIs('support.*') ? 'active' : '' }}"><i class="fas fa-headset"></i>Send Message</a>
                <a href="{{ route('support.my-messages') }}" class="nav-link {{ request()->routeIs('support.my-messages') ? 'active' : '' }}"><i class="fas fa-inbox"></i>My Messages</a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">My Plan</div>
                <div style="padding: 12px 20px;">
                    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 10px; padding: 14px; color: white;">
                        <div style="font-size: 11px; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.5px;">Current Plan</div>
                        <div style="font-weight: 700; font-size: 16px; margin: 4px 0; text-transform: capitalize;">
                            @if(Auth::check() && Auth::user()->isSubscriptionActive())
                                {{ Auth::user()->subscription_plan }}
                            @else
                                Free
                            @endif
                        </div>
                        @if(!Auth::check() || !Auth::user()->isSubscriptionActive())
                            <div style="font-size: 11px; opacity: 0.85; margin-bottom: 10px;">Limited features</div>
                            <a href="{{ route('upgrade') }}" style="display: block; background: white; color: #059669; text-align: center; padding: 6px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;">Upgrade Now</a>
                        @else
                            <div style="font-size: 11px; opacity: 0.85; margin-bottom: 10px;">
                                @if(Auth::check() && Auth::user()->subscription_ends_at)
                                    Expires {{ \Carbon\Carbon::parse(Auth::user()->subscription_ends_at)->format('M d, Y') }}
                                @else
                                    Active
                                @endif
                            </div>
                            <a href="{{ route('payment.history') }}" style="display: block; background: rgba(255,255,255,0.2); color: white; text-align: center; padding: 6px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;">View History</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="nav-section logout-section">
                <div class="nav-section-title">Settings</div>
                <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"><i class="fas fa-user-cog"></i>Profile Settings</a>
                <a href="{{ route('upgrade') }}" class="nav-link"><i class="fas fa-credit-card"></i>Upgrade Plan</a>
                @auth
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="nav-link" style="width: 100%; background: none; border: none; cursor: pointer; text-align: left;">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="nav-link"><i class="fas fa-sign-in-alt"></i>Login</a>
                <a href="{{ route('register') }}" class="nav-link"><i class="fas fa-user-plus"></i>Register</a>
                @endauth
            </div>
        </nav>

        <div class="main-content">
            <div class="content-area">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('guest_limit_message'))
                    <div style="background:#fef3c7; border-left:4px solid #f59e0b; color:#92400e; padding:14px 18px; font-size:13px; margin-bottom:0;">
                        <i class="fas fa-lock" style="margin-right:8px;"></i>
                        {{ session('guest_limit_message') }}
                        &nbsp;
                        <a href="{{ route('register') }}" style="color:#059669; font-weight:700;">Create free account →</a>
                    </div>
                @endif

                @includeIf('components.guest-limit-banner')

                @yield('content')
            </div>

            <footer class="footer">
                @if(!empty($appLogo))
                    <div style="margin-bottom: 8px;">
                        <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo"
                             style="max-height: 28px; max-width: 110px; object-fit: contain; filter: brightness(0) invert(1); opacity: 0.9;">
                    </div>
                @endif
                <p>&copy; {{ date('Y') }} IntegrityScan. Powered by <a href="#">VLA-Softwares</a></p>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    </script>

    @yield('scripts')

    <script>
    // ── Global CSRF Token Auto-Refresh ──────────────────────────────────────
    // Prevents 419 Page Expired on login, logout, upgrade, forgot password
    // and all authenticated pages. Refreshes every 50 minutes.
    (function() {
        function refreshCsrf() {
            fetch('/csrf-token', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (!data.token) return;
                // Update all CSRF hidden inputs
                document.querySelectorAll('input[name="_token"]')
                    .forEach(el => el.value = data.token);
                // Update meta tag
                const meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.setAttribute('content', data.token);
            })
            .catch(() => {});
        }

        // Refresh every 50 minutes (session is 120 min)
        setInterval(refreshCsrf, 50 * 60 * 1000);

        // Also refresh when tab becomes visible again after being hidden
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                refreshCsrf();
            }
        });

        // Refresh on window focus (user switches back to tab)
        window.addEventListener('focus', refreshCsrf);
    })();
    </script>

    @if(Auth::check() && !Auth::user()->isSubscriptionActive())
    {{-- FREE PLAN POPUP --}}
    <div id="upgradePopup" style="
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9999;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        border-radius: 14px;
        padding: 16px 20px;
        max-width: 320px;
        box-shadow: 0 8px 30px rgba(217,119,6,0.4);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        animation: slideUp 0.4s ease;
    ">
        <i class="fas fa-crown" style="font-size: 22px; margin-top: 2px; flex-shrink: 0;"></i>
        <div style="flex: 1;">
            <div style="font-weight: 700; font-size: 14px; margin-bottom: 4px;">You're on the Free Plan</div>
            <div style="font-size: 12px; opacity: 0.92; margin-bottom: 12px; line-height: 1.5;">Upgrade to unlock unlimited documents, forms, and all premium features.</div>
            <a href="{{ route('upgrade') }}" style="display: inline-block; background: white; color: #d97706; padding: 7px 16px; border-radius: 7px; font-weight: 700; font-size: 12px; text-decoration: none;">Upgrade Now →</a>
        </div>
        <button onclick="dismissPopup()" style="background: none; border: none; color: white; cursor: pointer; font-size: 16px; padding: 0; opacity: 0.8; flex-shrink: 0;">&times;</button>
    </div>

    <style>
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        const DISMISS_KEY = 'upgrade_popup_dismissed_at';
        const INTERVAL_MS = 5 * 60 * 1000; // re-show every 5 minutes

        function dismissPopup() {
            document.getElementById('upgradePopup').style.display = 'none';
            localStorage.setItem(DISMISS_KEY, Date.now());
        }

        // Hide if dismissed recently
        const dismissedAt = localStorage.getItem(DISMISS_KEY);
        if (dismissedAt && (Date.now() - parseInt(dismissedAt)) < INTERVAL_MS) {
            document.getElementById('upgradePopup').style.display = 'none';
        }

        // Re-show after interval
        setTimeout(() => {
            const popup = document.getElementById('upgradePopup');
            if (popup) {
                popup.style.display = 'flex';
                popup.style.animation = 'none';
                void popup.offsetWidth; // reflow
                popup.style.animation = 'slideUp 0.4s ease';
            }
        }, INTERVAL_MS);
    </script>
    @endif

    @if(Auth::check() && Auth::user()->isSubscriptionActive())
    @php 
        $usage = Auth::user()->planUsage();
        $latestPayment = \App\Models\Payment::where('user_id', Auth::id())
            ->where('status', 'success')
            ->orderBy('created_at', 'desc')
            ->first();
        $billingPeriod = $latestPayment ? $latestPayment->billing_period : 'monthly';
        $planPrice = $latestPayment ? $latestPayment->amount : 0;
        $currency = $latestPayment ? $latestPayment->currency : 'KES';
    @endphp
    @if(!empty($usage))
    <div id="planPopup" style="
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9999;
        background: white;
        border-radius: 16px;
        padding: 0;
        max-width: 360px;
        box-shadow: 0 12px 40px rgba(0,0,0,0.2);
        overflow: hidden;
        animation: slideUp 0.4s ease;
    ">
        {{-- Header --}}
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 18px 20px; position: relative;">
            <button onclick="dismissPlanPopup()" style="position: absolute; top: 12px; right: 12px; background: rgba(255,255,255,0.2); border: none; color: white; cursor: pointer; font-size: 18px; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">&times;</button>
            
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                <div style="width: 44px; height: 44px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-crown" style="font-size: 20px; color: white;"></i>
                </div>
                <div>
                    <div style="font-weight: 700; font-size: 17px; color: white;">{{ $usage['plan_name'] }} Plan</div>
                    <div style="font-size: 12px; color: rgba(255,255,255,0.9); display: flex; align-items: center; gap: 8px;">
                        @if($billingPeriod === 'yearly')
                            <span style="background: rgba(255,255,255,0.25); padding: 2px 8px; border-radius: 10px; font-weight: 600;">
                                <i class="fas fa-calendar-alt" style="font-size: 10px;"></i> Yearly
                            </span>
                        @else
                            <span style="background: rgba(255,255,255,0.25); padding: 2px 8px; border-radius: 10px; font-weight: 600;">
                                <i class="fas fa-calendar" style="font-size: 10px;"></i> Monthly
                            </span>
                        @endif
                        <span>{{ $currency }} {{ number_format($planPrice, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div style="padding: 18px 20px;">
            <div style="font-weight: 600; font-size: 13px; color: #666; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                <i class="fas fa-chart-line" style="color: #10b981;"></i> Usage Overview
            </div>

            {{-- Documents --}}
            @if($usage['docs_max'] !== -1)
                @php
                    $docsLeft = max(0, $usage['docs_max'] - $usage['docs_used']);
                    $docsPct  = $usage['docs_max'] > 0 ? min(100, round(($usage['docs_used'] / $usage['docs_max']) * 100)) : 0;
                    $docsColor = $docsPct >= 80 ? '#dc2626' : ($docsPct >= 50 ? '#f59e0b' : '#10b981');
                @endphp
                <div style="background: #f8fafc; padding: 12px; border-radius: 10px; margin-bottom: 12px; border-left: 3px solid {{ $docsColor }};">
                    <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:8px;">
                        <span style="font-size:13px; color:#333; font-weight: 600;"><i class="fas fa-file-alt" style="color:{{ $docsColor }}; margin-right: 6px;"></i> Documents</span>
                        <span style="font-weight:700; color:{{ $docsColor }}; font-size: 14px;">{{ $docsLeft }} / {{ $usage['docs_max'] }}</span>
                    </div>
                    <div style="background:#e5e7eb; border-radius:6px; height:8px; overflow: hidden;">
                        <div style="background:{{ $docsColor }}; width:{{ $docsPct }}%; height:8px; border-radius:6px; transition:width 0.3s;"></div>
                    </div>
                    <div style="font-size: 11px; color: #6b7280; margin-top: 6px;">{{ $docsLeft }} remaining this month</div>
                </div>
            @else
                <div style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); padding: 12px; border-radius: 10px; margin-bottom: 12px;">
                    <div style="font-size:13px; color:#065f46; font-weight: 700;">
                        <i class="fas fa-infinity" style="margin-right: 6px;"></i> Unlimited Documents
                    </div>
                    <div style="font-size: 11px; color: #047857; margin-top: 4px;">Create as many documents as you need</div>
                </div>
            @endif

            {{-- Forms --}}
            @if($usage['forms_max'] !== -1)
                @php
                    $formsLeft = max(0, $usage['forms_max'] - $usage['forms_used']);
                    $formsPct  = $usage['forms_max'] > 0 ? min(100, round(($usage['forms_used'] / $usage['forms_max']) * 100)) : 0;
                    $formsColor = $formsPct >= 80 ? '#dc2626' : ($formsPct >= 50 ? '#f59e0b' : '#3b82f6');
                @endphp
                <div style="background: #f8fafc; padding: 12px; border-radius: 10px; margin-bottom: 12px; border-left: 3px solid {{ $formsColor }};">
                    <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:8px;">
                        <span style="font-size:13px; color:#333; font-weight: 600;"><i class="fas fa-wpforms" style="color:{{ $formsColor }}; margin-right: 6px;"></i> Forms</span>
                        <span style="font-weight:700; color:{{ $formsColor }}; font-size: 14px;">{{ $formsLeft }} / {{ $usage['forms_max'] }}</span>
                    </div>
                    <div style="background:#e5e7eb; border-radius:6px; height:8px; overflow: hidden;">
                        <div style="background:{{ $formsColor }}; width:{{ $formsPct }}%; height:8px; border-radius:6px; transition:width 0.3s;"></div>
                    </div>
                    <div style="font-size: 11px; color: #6b7280; margin-top: 6px;">{{ $formsLeft }} remaining</div>
                </div>
            @else
                <div style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); padding: 12px; border-radius: 10px; margin-bottom: 12px;">
                    <div style="font-size:13px; color:#1e40af; font-weight: 700;">
                        <i class="fas fa-infinity" style="margin-right: 6px;"></i> Unlimited Forms
                    </div>
                    <div style="font-size: 11px; color: #1e3a8a; margin-top: 4px;">Create unlimited forms and collect responses</div>
                </div>
            @endif

            {{-- Renewal Info --}}
            @if($usage['days_left'] !== null)
                @php 
                    $daysColor = $usage['days_left'] <= 5 ? '#dc2626' : ($usage['days_left'] <= 10 ? '#f59e0b' : '#10b981');
                    $bgColor = $usage['days_left'] <= 5 ? '#fee2e2' : ($usage['days_left'] <= 10 ? '#fef3c7' : '#d1fae5');
                @endphp
                <div style="background: {{ $bgColor }}; padding: 12px; border-radius: 10px; margin-bottom: 14px; border-left: 3px solid {{ $daysColor }};">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                        <i class="fas fa-clock" style="color: {{ $daysColor }}; font-size: 14px;"></i>
                        <span style="font-size:13px; color:#333; font-weight: 600;">Subscription Renewal</span>
                    </div>
                    <div style="font-size:12px; color:#555;">
                        @if($usage['days_left'] <= 0)
                            <strong style="color: {{ $daysColor }};">Expired!</strong> Renew now to continue using premium features.
                        @else
                            Renews in <strong style="color: {{ $daysColor }};">{{ $usage['days_left'] }} day{{ $usage['days_left'] === 1 ? '' : 's' }}</strong>
                        @endif
                    </div>
                    @if(Auth::user()->subscription_ends_at)
                        <div style="font-size: 11px; color: #6b7280; margin-top: 4px;">
                            {{ \Carbon\Carbon::parse(Auth::user()->subscription_ends_at)->format('M d, Y') }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- Action Buttons --}}
            <div style="display: flex; gap: 8px;">
                @if(($usage['docs_max'] !== -1 && $docsLeft <= 2) ||
                    ($usage['forms_max'] !== -1 && $formsLeft <= 1) ||
                    ($usage['days_left'] !== null && $usage['days_left'] <= 7))
                    <a href="{{ route('upgrade') }}" style="flex: 1; display:block; text-align: center; background: linear-gradient(135deg,#10b981,#059669); color:white; padding:10px 16px; border-radius:10px; font-weight:700; font-size:13px; text-decoration:none; box-shadow: 0 4px 12px rgba(16,185,129,0.3); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(16,185,129,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(16,185,129,0.3)'">
                        <i class="fas fa-arrow-up"></i> Upgrade Plan
                    </a>
                @endif
                <a href="{{ route('payment.history') }}" style="flex: 1; display:block; text-align: center; background: #f3f4f6; color:#374151; padding:10px 16px; border-radius:10px; font-weight:600; font-size:13px; text-decoration:none; transition: all 0.2s;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                    <i class="fas fa-history"></i> History
                </a>
            </div>
        </div>
    </div>

    <script>
        const PLAN_DISMISS_KEY = 'plan_popup_dismissed_at';
        const PLAN_INTERVAL_MS = 10 * 60 * 1000; // re-show every 10 minutes

        function dismissPlanPopup() {
            document.getElementById('planPopup').style.display = 'none';
            localStorage.setItem(PLAN_DISMISS_KEY, Date.now());
        }

        const planDismissedAt = localStorage.getItem(PLAN_DISMISS_KEY);
        if (planDismissedAt && (Date.now() - parseInt(planDismissedAt)) < PLAN_INTERVAL_MS) {
            document.getElementById('planPopup').style.display = 'none';
        }

        setTimeout(() => {
            const popup = document.getElementById('planPopup');
            if (popup) {
                popup.style.display = 'flex';
                popup.style.animation = 'none';
                void popup.offsetWidth;
                popup.style.animation = 'slideUp 0.4s ease';
            }
        }, PLAN_INTERVAL_MS);
    </script>
    @endif
    @endif

<script>
// Global AJAX interceptor — catches guest limit responses from any feature
(function () {
    var origFetch = window.fetch;
    window.fetch = function () {
        return origFetch.apply(this, arguments).then(function (response) {
            var clone = response.clone();
            clone.json().then(function (data) {
                if (data && data.guest_limit_reached) {
                    var modal = document.getElementById('guest-limit-modal');
                    if (modal) modal.style.display = 'flex';
                }
            }).catch(function () {});
            return response;
        });
    };

    // Also intercept jQuery AJAX if present
    if (window.jQuery) {
        jQuery(document).ajaxComplete(function (event, xhr) {
            try {
                var data = JSON.parse(xhr.responseText);
                if (data && data.guest_limit_reached) {
                    var modal = document.getElementById('guest-limit-modal');
                    if (modal) modal.style.display = 'flex';
                }
            } catch (e) {}
        });
    }
})();
</script>
</body>
</html>
