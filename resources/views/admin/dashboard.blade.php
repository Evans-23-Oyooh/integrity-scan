@extends('layouts.admin')

@section('content')
<div class="admin-dashboard">
    <div class="page-header">
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
        <p>Welcome back, {{ Auth::user()->name }} • {{ now()->format('l, F j, Y') }}</p>
    </div>

    <!-- Primary Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['total_users']) }}</h3>
                <p>Total Users</p>
                <span class="growth {{ $growthStats['users_growth'] >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-{{ $growthStats['users_growth'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                    {{ abs($growthStats['users_growth']) }}% vs last month
                </span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                <i class="fas fa-crown"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['active_subscriptions']) }}</h3>
                <p>Active Subscriptions</p>
                <span class="growth {{ $growthStats['subscriptions_growth'] >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-{{ $growthStats['subscriptions_growth'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                    {{ abs($growthStats['subscriptions_growth']) }}% vs last month
                </span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-content">
                <h3>KSh {{ number_format($stats['revenue_this_month']) }}</h3>
                <p>Revenue This Month</p>
                <span class="growth-info">Total: KSh {{ number_format($stats['revenue_total']) }}</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['verified_users']) }}</h3>
                <p>Verified Users</p>
                <span class="growth-info">{{ round(($stats['verified_users'] / max($stats['total_users'], 1)) * 100, 1) }}% of total</span>
            </div>
        </div>
    </div>

    <!-- Monthly Generation Stats -->
    <div class="section-header">
        <h2><i class="fas fa-chart-line"></i> Monthly Generation Statistics</h2>
        <span class="month-badge">{{ now()->format('F Y') }}</span>
    </div>

    <div class="generation-grid">
        <div class="gen-card">
            <div class="gen-icon" style="background: #e0e7ff; color: #4f46e5;">
                <i class="fas fa-robot"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['ai_detections']) }}</h4>
                <p>AI Detections</p>
            </div>
        </div>

        <div class="gen-card">
            <div class="gen-icon" style="background: #fce7f3; color: #ec4899;">
                <i class="fas fa-search"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['plagiarism_checks']) }}</h4>
                <p>Plagiarism Checks</p>
            </div>
        </div>

        <div class="gen-card">
            <div class="gen-icon" style="background: #fef3c7; color: #f59e0b;">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['documents_created']) }}</h4>
                <p>Documents Created</p>
            </div>
        </div>

        <div class="gen-card">
            <div class="gen-icon" style="background: #d1fae5; color: #10b981;">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['forms_created']) }}</h4>
                <p>Forms Created</p>
            </div>
        </div>

        <div class="gen-card">
            <div class="gen-icon" style="background: #dbeafe; color: #3b82f6;">
                <i class="fas fa-reply-all"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['form_responses']) }}</h4>
                <p>Form Responses</p>
            </div>
        </div>

        <div class="gen-card">
            <div class="gen-icon" style="background: #e9d5ff; color: #8b5cf6;">
                <i class="fas fa-link"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['shortened_urls']) }}</h4>
                <p>URLs Shortened</p>
            </div>
        </div>

        <div class="gen-card">
            <div class="gen-icon" style="background: #fed7aa; color: #ea580c;">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['text_analyses']) }}</h4>
                <p>Text Analyses</p>
            </div>
        </div>

        <div class="gen-card">
            <div class="gen-icon" style="background: #fecaca; color: #dc2626;">
                <i class="fas fa-smile"></i>
            </div>
            <div class="gen-content">
                <h4>{{ number_format($monthlyStats['sentiment_analyses']) }}</h4>
                <p>Sentiment Analyses</p>
            </div>
        </div>
    </div>

    <!-- System Health & Additional Stats -->
    <div class="two-column-grid">
        <div class="info-card">
            <div class="card-header">
                <h2><i class="fas fa-server"></i> System Health</h2>
            </div>
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-database"></i> Database Size</span>
                    <span class="info-value">{{ $systemHealth['database_size'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-hdd"></i> Storage Used</span>
                    <span class="info-value">{{ $systemHealth['storage_used'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-bolt"></i> Cache Status</span>
                    <span class="info-value status-{{ strtolower($systemHealth['cache_status']) }}">{{ $systemHealth['cache_status'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-clock"></i> Server Time</span>
                    <span class="info-value">{{ now()->format('H:i:s') }}</span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <div class="card-header">
                <h2><i class="fas fa-chart-pie"></i> Platform Overview</h2>
            </div>
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-file"></i> Total Documents</span>
                    <span class="info-value">{{ number_format($stats['total_documents']) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-clipboard"></i> Total Forms</span>
                    <span class="info-value">{{ number_format($stats['total_forms']) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-comments"></i> Form Responses</span>
                    <span class="info-value">{{ number_format($stats['total_responses']) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-percentage"></i> Conversion Rate</span>
                    <span class="info-value">{{ round(($stats['active_subscriptions'] / max($stats['verified_users'], 1)) * 100, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="activity-grid">
        <div class="activity-card">
            <div class="card-header">
                <h2><i class="fas fa-user-plus"></i> Recent Users</h2>
                <a href="{{ route('admin.users') }}" class="btn-link">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Plan</th>
                            <th>Status</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentUsers as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge badge-{{ $user->subscription_plan }}">{{ ucfirst($user->subscription_plan) }}</span></td>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="status-badge verified"><i class="fas fa-check-circle"></i> Verified</span>
                                @else
                                    <span class="status-badge pending"><i class="fas fa-clock"></i> Pending</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No users yet</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="activity-card">
            <div class="card-header">
                <h2><i class="fas fa-star"></i> Recent Subscriptions</h2>
                <a href="{{ route('admin.subscriptions') }}" class="btn-link">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSubscriptions as $sub)
                        <tr>
                            <td><strong>{{ $sub->name }}</strong></td>
                            <td><span class="badge badge-{{ $sub->subscription_plan }}">{{ ucfirst($sub->subscription_plan) }}</span></td>
                            <td><strong style="color: #10b981;">KSh {{ number_format($sub->plan_price ?? 0) }}</strong></td>
                            <td>{{ $sub->subscription_starts_at ? $sub->subscription_starts_at->diffForHumans() : 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No subscriptions yet</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.admin-dashboard { padding: 30px; }
.page-header { margin-bottom: 30px; }
.page-header h1 { font-size: 32px; font-weight: 700; color: #111827; margin-bottom: 8px; }
.page-header p { color: #6b7280; font-size: 14px; }

.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-bottom: 40px; }
.stat-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px; transition: transform 0.2s; }
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
.stat-icon { width: 64px; height: 64px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; flex-shrink: 0; }
.stat-content { flex: 1; }
.stat-content h3 { font-size: 32px; font-weight: 700; color: #111827; margin: 0; line-height: 1; }
.stat-content p { color: #6b7280; margin: 8px 0 4px; font-size: 14px; }
.growth { font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
.growth.positive { color: #10b981; }
.growth.negative { color: #ef4444; }
.growth-info { font-size: 12px; color: #6b7280; }

.section-header { display: flex; justify-content: space-between; align-items: center; margin: 40px 0 20px; }
.section-header h2 { font-size: 24px; font-weight: 700; color: #111827; margin: 0; }
.month-badge { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; }

.generation-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 40px; }
.gen-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 16px; transition: transform 0.2s; }
.gen-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.12); }
.gen-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
.gen-content h4 { font-size: 24px; font-weight: 700; color: #111827; margin: 0; line-height: 1; }
.gen-content p { color: #6b7280; margin: 4px 0 0; font-size: 12px; }

.two-column-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px; margin-bottom: 40px; }
.info-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.info-list { display: flex; flex-direction: column; gap: 16px; }
.info-item { display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f9fafb; border-radius: 8px; }
.info-label { color: #6b7280; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
.info-value { color: #111827; font-size: 14px; font-weight: 700; }
.status-active { color: #10b981; }
.status-inactive { color: #ef4444; }

.activity-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 24px; }
.activity-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.card-header h2 { font-size: 18px; font-weight: 700; color: #111827; margin: 0; }
.btn-link { color: #10b981; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; }
.btn-link:hover { color: #059669; }

.table-responsive { overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; }
.admin-table thead { background: #f9fafb; }
.admin-table th { padding: 12px; text-align: left; font-weight: 600; color: #6b7280; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
.admin-table td { padding: 14px 12px; border-top: 1px solid #f3f4f6; color: #374151; font-size: 14px; }
.admin-table tbody tr:hover { background: #f9fafb; }
.text-center { text-align: center; color: #9ca3af; padding: 40px !important; }

.badge { padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.badge-free { background: #f3f4f6; color: #6b7280; }
.badge-basic { background: #fef3c7; color: #d97706; }
.badge-pro { background: #d1fae5; color: #059669; }
.badge-premium { background: #dbeafe; color: #2563eb; }
.badge-enterprise { background: #e9d5ff; color: #7c3aed; }

.status-badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
.status-badge.verified { background: #d1fae5; color: #059669; }
.status-badge.pending { background: #fef3c7; color: #d97706; }

@media (max-width: 768px) {
    .stats-grid { grid-template-columns: 1fr; }
    .generation-grid { grid-template-columns: repeat(2, 1fr); }
    .two-column-grid { grid-template-columns: 1fr; }
    .activity-grid { grid-template-columns: 1fr; }
}
</style>
@endsection
