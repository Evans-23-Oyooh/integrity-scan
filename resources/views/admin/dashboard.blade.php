@extends('layouts.admin')

@section('content')
<div class="admin-dashboard">
    <div class="page-header">
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
        <p>Welcome back, {{ Auth::user()->name }}</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: #10b981;">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['total_users']) }}</h3>
                <p>Total Users</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #3b82f6;">
                <i class="fas fa-crown"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['active_subscriptions']) }}</h3>
                <p>Active Subscriptions</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #f59e0b;">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['total_documents']) }}</h3>
                <p>Total Documents</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #8b5cf6;">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['total_forms']) }}</h3>
                <p>Total Forms</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #ec4899;">
                <i class="fas fa-reply-all"></i>
            </div>
            <div class="stat-content">
                <h3>{{ number_format($stats['total_responses']) }}</h3>
                <p>Form Responses</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #059669;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-content">
                <h3>KSh {{ number_format($stats['revenue_this_month']) }}</h3>
                <p>Revenue This Month</p>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="activity-grid">
        <div class="activity-card">
            <div class="card-header">
                <h2><i class="fas fa-user-plus"></i> Recent Users</h2>
                <a href="{{ route('admin.users') }}" class="btn-link">View All</a>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Plan</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge badge-{{ $user->subscription_plan }}">{{ ucfirst($user->subscription_plan) }}</span></td>
                            <td>{{ $user->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No users yet</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="activity-card">
            <div class="card-header">
                <h2><i class="fas fa-star"></i> Recent Subscriptions</h2>
                <a href="{{ route('admin.subscriptions') }}" class="btn-link">View All</a>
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
                            <td>{{ $sub->name }}</td>
                            <td><span class="badge badge-{{ $sub->subscription_plan }}">{{ ucfirst($sub->subscription_plan) }}</span></td>
                            <td>KSh {{ number_format($sub->plan_price ?? 0) }}</td>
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
.page-header h1 { font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px; }
.page-header p { color: #666; font-size: 16px; }

.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 40px; }
.stat-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px; }
.stat-icon { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; }
.stat-content h3 { font-size: 32px; font-weight: 700; color: #333; margin: 0; }
.stat-content p { color: #666; margin: 4px 0 0; }

.activity-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 24px; }
.activity-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.card-header h2 { font-size: 20px; font-weight: 600; color: #333; margin: 0; }
.btn-link { color: #10b981; text-decoration: none; font-weight: 500; }
.btn-link:hover { text-decoration: underline; }

.table-responsive { overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; }
.admin-table thead { background: #f8f9fa; }
.admin-table th { padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px; }
.admin-table td { padding: 12px; border-top: 1px solid #e5e5e5; color: #333; }
.admin-table tbody tr:hover { background: #f8f9fa; }
.text-center { text-align: center; }

.badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
.badge-free { background: #e5e5e5; color: #666; }
.badge-basic { background: #fef3c7; color: #d97706; }
.badge-pro { background: #d1fae5; color: #059669; }
.badge-enterprise { background: #dbeafe; color: #2563eb; }

@media (max-width: 768px) {
    .stats-grid { grid-template-columns: 1fr; }
    .activity-grid { grid-template-columns: 1fr; }
}
</style>
@endsection
