<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - IntegrityScan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/mobile-responsive.css') }}" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8f9fa; }
        
        .admin-navbar {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .admin-brand { color: white; font-weight: 700; font-size: 20px; text-decoration: none; }
        .admin-brand i { color: #10b981; margin-right: 8px; }
        
        .admin-user {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }
        
        .admin-user img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #10b981;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }
        
        .admin-container {
            display: flex;
            min-height: calc(100vh - 72px);
        }
        
        .admin-sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e5e5e5;
            padding: 24px 0;
            box-shadow: 2px 0 8px rgba(0,0,0,0.05);
        }
        
        .sidebar-section {
            margin-bottom: 24px;
        }
        
        .sidebar-title {
            font-size: 12px;
            font-weight: 600;
            color: #999;
            text-transform: uppercase;
            padding: 0 24px;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }
        
        .sidebar-link {
            color: #333;
            padding: 12px 24px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            font-size: 15px;
        }
        
        .sidebar-link:hover {
            background: #f0f0f0;
            color: #10b981;
        }
        
        .sidebar-link.active {
            background: rgba(16,185,129,0.1);
            color: #10b981;
            border-left: 3px solid #10b981;
            padding-left: 21px;
        }
        
        .sidebar-link i {
            width: 20px;
            text-align: center;
        }
        
        .admin-content {
            flex: 1;
            background: #f8f9fa;
        }
        
        @media (max-width: 768px) {
            .menu-toggle { display: block; }
            .admin-sidebar {
                position: fixed;
                left: -280px;
                top: 72px;
                height: calc(100vh - 72px);
                z-index: 999;
                transition: left 0.3s;
            }
            .admin-sidebar.active { left: 0; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 72px;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 998;
            }
            .sidebar-overlay.active { display: block; }
        }
    </style>
</head>
<body>
    <div class="admin-navbar">
        <div style="display: flex; align-items: center; gap: 16px;">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                @if(!empty($appLogo))
                    <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo"
                         style="max-height: 36px; max-width: 140px; object-fit: contain; vertical-align: middle; margin-right: 6px;">
                @else
                    <i class="fas fa-shield-alt"></i>IntegrityScan Admin
                @endif
            </a>
        </div>
        <div class="admin-user">
            <div>
                <div style="font-weight: 600;">{{ Auth::user()->name }}</div>
                <div style="font-size: 12px; opacity: 0.8;">Administrator</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer; padding: 8px;">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-container">
        <nav class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Main</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Management</div>
                <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>Users
                </a>
                <a href="{{ route('admin.subscriptions') }}" class="sidebar-link {{ request()->routeIs('admin.subscriptions') ? 'active' : '' }}">
                    <i class="fas fa-crown"></i>Subscriptions
                </a>
                <a href="{{ route('admin.blog.index') }}" class="sidebar-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                    <i class="fas fa-blog"></i>Blog & Newsletter
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Financial</div>
                <a href="{{ route('admin.payments') }}" class="sidebar-link {{ request()->routeIs('admin.payments') ? 'active' : '' }}">
                    <i class="fas fa-credit-card"></i>Payments
                </a>
                <a href="{{ route('admin.payments.pending') }}" class="sidebar-link {{ request()->routeIs('admin.payments.pending') ? 'active' : '' }}">
                    <i class="fas fa-clock"></i>Pending Payments
                </a>
                <a href="{{ route('admin.revenue') }}" class="sidebar-link {{ request()->routeIs('admin.revenue') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>Revenue Analytics
                </a>
                <a href="{{ route('admin.billing.audit') }}" class="sidebar-link {{ request()->routeIs('admin.billing.audit') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i>Billing Audit
                </a>
                <a href="{{ route('admin.feature.usage') }}" class="sidebar-link {{ request()->routeIs('admin.feature.usage') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>Feature Usage
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Support</div>
                <a href="{{ route('admin.support.index') }}" class="sidebar-link {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
                    <i class="fas fa-headset"></i>Support Messages
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">API Management</div>
                <a href="{{ route('admin.api.index') }}" class="sidebar-link {{ request()->routeIs('admin.api.*') ? 'active' : '' }}">
                    <i class="fas fa-plug"></i>API Configuration
                </a>
                <a href="{{ route('admin.api.status') }}" class="sidebar-link {{ request()->routeIs('admin.api.status') ? 'active' : '' }}">
                    <i class="fas fa-heartbeat"></i>API Status
                </a>
                <a href="{{ route('admin.api.logs') }}" class="sidebar-link {{ request()->routeIs('admin.api.logs') ? 'active' : '' }}">
                    <i class="fas fa-history"></i>API Logs
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">System</div>
                <a href="{{ route('profile') }}" class="sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i>Profile Settings
                </a>
                <a href="{{ route('admin.settings') }}" class="sidebar-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>Settings
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="sidebar-link" style="width: 100%; background: none; border: none; cursor: pointer; text-align: left;">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </button>
                </form>
            </div>
        </nav>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    </script>

    @yield('scripts')
</body>
</html>
