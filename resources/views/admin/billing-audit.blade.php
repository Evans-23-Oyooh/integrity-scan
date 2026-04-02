@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-receipt"></i> Billing Audit Logs
        </h1>
        <p style="color: #666;">Track all billing changes, plan upgrades, and payment verifications</p>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; border: 2px solid #10b981; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <form method="GET" action="{{ route('admin.billing.audit') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">User</label>
                <select name="user_id" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Action</label>
                <select name="action" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Actions</option>
                    <option value="plan_upgrade" {{ request('action') == 'plan_upgrade' ? 'selected' : '' }}>Plan Upgrade</option>
                    <option value="plan_downgrade" {{ request('action') == 'plan_downgrade' ? 'selected' : '' }}>Plan Downgrade</option>
                    <option value="manual_change" {{ request('action') == 'manual_change' ? 'selected' : '' }}>Manual Change</option>
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" style="flex: 1; padding: 10px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('admin.billing.audit.export', request()->query()) }}" style="flex: 1; padding: 10px 16px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px; text-decoration: none; text-align: center; display: inline-block;">
                    <i class="fas fa-download"></i> Export CSV
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 2px solid #e5e5e5;">
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Date</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">User</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Action</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Plan Change</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Amount</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Status</th>
                        <th style="padding: 16px; text-align: center; font-weight: 600; color: #333; font-size: 14px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr style="border-bottom: 1px solid #e5e5e5; hover: background: #f8f9fa;">
                        <td style="padding: 16px; color: #666; font-size: 13px;">
                            {{ $log->created_at->format('M d, Y H:i') }}
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            <strong>{{ $log->user->name }}</strong><br>
                            <span style="color: #999; font-size: 12px;">{{ $log->user->email }}</span>
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            <span style="background: {{ $log->action === 'plan_upgrade' ? '#d1fae5' : ($log->action === 'plan_downgrade' ? '#fee2e2' : '#dbeafe') }}; color: {{ $log->action === 'plan_upgrade' ? '#065f46' : ($log->action === 'plan_downgrade' ? '#7f1d1d' : '#1e40af') }}; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            {{ ucfirst($log->old_plan ?? 'N/A') }} → {{ ucfirst($log->new_plan) }}
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            KSh {{ number_format($log->old_price ?? 0, 2) }} → KSh {{ number_format($log->new_price, 2) }}
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            <span style="background: {{ $log->payment_status === 'verified' ? '#d1fae5' : '#fef3c7' }}; color: {{ $log->payment_status === 'verified' ? '#065f46' : '#92400e' }}; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                {{ ucfirst($log->payment_status ?? 'N/A') }}
                            </span>
                        </td>
                        <td style="padding: 16px; text-align: center;">
                            <a href="{{ route('admin.billing.audit.show', $log) }}" style="color: #3b82f6; text-decoration: none; font-weight: 600; font-size: 13px;">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: #999;">
                            <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 12px; display: block;"></i>
                            No audit logs found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 24px;">
        {{ $logs->links() }}
    </div>
</div>
@endsection
