@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    @if(session('success'))
        <div style="background: #d1fae5; border: 2px solid #10b981; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background: #fee2e2; border: 2px solid #ef4444; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="page-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
                <i class="fas fa-crown"></i> Subscription Management
            </h1>
            <p style="color: #666;">Monitor and manage user subscriptions</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <button onclick="showBulkActionModal()" style="background: #10b981; color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <i class="fas fa-users-cog"></i> Bulk Actions
            </button>
            <a href="{{ route('admin.subscriptions.create') }}" style="background: #3b82f6; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-plus"></i> Create Subscription
            </a>
        </div>
    </div>

    <!-- Subscription Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 30px;">
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #e5e5e5;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Free Users</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #333; margin: 0;">{{ $stats['free'] }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #f3f4f6; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users" style="font-size: 24px; color: #9ca3af;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #10b981;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Active Subscribers</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #10b981; margin: 0;">{{ $stats['pro'] + $stats['enterprise'] + $stats['basic'] + $stats['business'] + $stats['premium'] }}</h2>
                    <p style="color: #666; font-size: 12px; margin-top: 4px;">Total paid users</p>
                </div>
                <div style="width: 60px; height: 60px; background: #d1fae5; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-star" style="font-size: 24px; color: #10b981;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #3b82f6;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Monthly Revenue</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #3b82f6; margin: 0;">KSh {{ number_format($stats['monthly_revenue']) }}</h2>
                    <p style="color: #666; font-size: 12px; margin-top: 4px;">Estimated MRR</p>
                </div>
                <div style="width: 60px; height: 60px; background: #dbeafe; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-dollar-sign" style="font-size: 24px; color: #3b82f6;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #f59e0b;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Expiring Soon</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #f59e0b; margin: 0;">{{ $stats['expiring_soon'] }}</h2>
                    <p style="color: #666; font-size: 12px; margin-top: 4px;">Next 7 days</p>
                </div>
                <div style="width: 60px; height: 60px; background: #fef3c7; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 24px; color: #f59e0b;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscription Plans -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">Subscription Plans</h2>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <input type="text" id="searchPlans" placeholder="Search plans..." style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px; min-width: 180px;" onkeyup="filterPlans()">
                <select id="filterPlanStatus" onchange="filterPlans()" style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                <button onclick="printPlans()" style="background: #8b5cf6; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="showAddPlanModal()" style="background: #10b981; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-plus"></i> Add Plan
                </button>
                <button onclick="exportPlans()" style="background: #6366f1; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Plan Name</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Price</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Documents</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Forms</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Features</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Subscribers</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Status</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $plans = \App\Models\SubscriptionPlan::orderBy('sort_order')->get();
                    @endphp
                    @foreach($plans as $plan)
                    <tr style="border-top: 1px solid #e5e5e5;" data-plan="{{ strtolower($plan->name) }}" data-status="{{ $plan->is_active ? 'active' : 'inactive' }}">
                        <td style="padding: 12px; color: #333; font-weight: 600;">{{ $plan->name }}</td>
                        <td style="padding: 12px; color: #333;">KSh {{ number_format($plan->price) }}/mo</td>
                        <td style="padding: 12px; color: #666;">{{ $plan->max_documents == -1 ? 'Unlimited' : $plan->max_documents }}</td>
                        <td style="padding: 12px; color: #666;">{{ $plan->max_forms == -1 ? 'Unlimited' : $plan->max_forms }}</td>
                        <td style="padding: 12px;">
                            @if($plan->features && count($plan->features) > 0)
                                <div style="display: flex; flex-wrap: wrap; gap: 4px; max-width: 300px;">
                                    @foreach(array_slice($plan->features, 0, 3) as $feature)
                                        <span style="background: #e0e7ff; color: #3730a3; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">
                                            {{ $feature }}
                                        </span>
                                    @endforeach
                                    @if(count($plan->features) > 3)
                                        <span style="background: #f3f4f6; color: #6b7280; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">
                                            +{{ count($plan->features) - 3 }} more
                                        </span>
                                    @endif
                                </div>
                            @else
                                <span style="color: #9ca3af; font-size: 12px;">No features</span>
                            @endif
                        </td>
                        <td style="padding: 12px; color: #666;">{{ \App\Models\User::where('subscription_plan', $plan->slug)->count() }}</td>
                        <td style="padding: 12px;">
                            <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                         background: {{ $plan->is_active ? '#d1fae5' : '#fee2e2' }};
                                         color: {{ $plan->is_active ? '#059669' : '#991b1b' }};">
                                {{ $plan->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 8px;">
                                <button onclick='editPlan(@json($plan))' style="background: #3b82f6; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 14px;">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button onclick="duplicatePlan({{ $plan->id }})" style="background: #10b981; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 14px;">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <button type="button" onclick='showDeleteModal("plan", {{ $plan->id }}, "{{ addslashes($plan->name) }}", {{ $plan->price }})' style="background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 14px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Subscriptions Table -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">Active User Subscriptions</h2>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <input type="text" id="searchSubscriptions" placeholder="Search users..." style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px; min-width: 200px;" onkeyup="filterSubscriptions()">
                <select id="filterPlan" onchange="filterSubscriptions()" style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Plans</option>
                    @php
                        $allPlans = \App\Models\SubscriptionPlan::orderBy('sort_order')->get();
                    @endphp
                    @foreach($allPlans as $p)
                        <option value="{{ $p->slug }}">{{ $p->name }}</option>
                    @endforeach
                </select>
                <button onclick="printSubscriptions()" style="background: #8b5cf6; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="exportSubscriptions()" style="background: #6366f1; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-file-export"></i> Export
                </button>
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">User</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Email</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Plan</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Amount</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Started</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Expires</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Status</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                    <tr style="border-top: 1px solid #e5e5e5;" data-plan="{{ $sub->subscription_plan }}" data-user="{{ strtolower($sub->name . ' ' . $sub->email) }}">
                        <td style="padding: 12px; color: #333; font-weight: 500;">{{ $sub->name }}</td>
                        <td style="padding: 12px; color: #333;">{{ $sub->email }}</td>
                        <td style="padding: 12px;">
                            <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                         background: {{ $sub->subscription_plan === 'pro' ? '#d1fae5' : '#dbeafe' }};
                                         color: {{ $sub->subscription_plan === 'pro' ? '#059669' : '#2563eb' }};">
                                {{ ucfirst($sub->subscription_plan) }}
                            </span>
                        </td>
                        <td style="padding: 12px; color: #333; font-weight: 600;">KSh {{ number_format($sub->plan_price ?? 0, 0) }}/mo</td>
                        <td style="padding: 12px; color: #666; font-size: 14px;">
                            {{ $sub->subscription_starts_at ? $sub->subscription_starts_at->format('M d, Y') : 'N/A' }}
                        </td>
                        <td style="padding: 12px;">
                            @if($sub->subscription_ends_at)
                                @php
                                    $daysLeft = now()->diffInDays($sub->subscription_ends_at, false);
                                    $isExpiring = $daysLeft <= 7 && $daysLeft >= 0;
                                    $isExpired = $daysLeft < 0;
                                @endphp
                                <div style="display:flex;flex-direction:column;gap:4px;">
                                    <span style="color: {{ $isExpired ? '#dc2626' : ($isExpiring ? '#f59e0b' : '#666') }}; font-size: 14px;">
                                        {{ $sub->subscription_ends_at->format('M d, Y') }}
                                    </span>
                                    @if($isExpired)
                                        <span style="background:#fee2e2;color:#991b1b;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;">
                                            <i class="fas fa-exclamation-circle"></i> Expired
                                        </span>
                                    @elseif($isExpiring)
                                        <span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;">
                                            <i class="fas fa-clock"></i> {{ $daysLeft }} days left
                                        </span>
                                    @endif
                                </div>
                            @else
                                <span style="color:#999;">N/A</span>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            @php
                                $isActive = $sub->subscription_ends_at && now()->lessThan($sub->subscription_ends_at);
                            @endphp
                            <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                         background: {{ $isActive ? '#d1fae5' : '#fee2e2' }};
                                         color: {{ $isActive ? '#059669' : '#991b1b' }};">
                                {{ $isActive ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            <div style="display:flex;gap:8px;align-items:center;">
                                <a href="{{ route('admin.users.edit', $sub->id) }}" style="color: #3b82f6; text-decoration: none; font-size: 14px;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                @if($sub->subscription_plan !== 'free')
                                <button type="button" onclick='showDeleteModal("subscription", {{ $sub->id }}, "{{ addslashes($sub->name) }}")' style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 14px;">
                                    <i class="fas fa-times-circle"></i> Cancel
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #999;">
                            <i class="fas fa-crown" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                            No active subscriptions
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $subscriptions->links() }}
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div id="bulkActionModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%;">
        <h2 style="font-size: 24px; font-weight: 700; color: #333; margin-bottom: 20px;">Bulk Actions</h2>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Select Action</label>
            <select id="bulkAction" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                <option value="">Choose action...</option>
                <option value="extend">Extend Subscriptions (30 days)</option>
                <option value="upgrade">Upgrade to Plan</option>
                <option value="cancel">Cancel Subscriptions</option>
                <option value="notify">Send Notification</option>
            </select>
        </div>
        
        <div id="upgradePlanSelect" style="display: none; margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Target Plan</label>
            <select id="targetPlan" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                @foreach($allPlans ?? [] as $p)
                    <option value="{{ $p->slug }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div style="display: flex; gap: 12px;">
            <button onclick="executeBulkAction()" style="flex: 1; background: #10b981; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                Execute
            </button>
            <button onclick="closeBulkModal()" style="flex: 1; background: #e5e5e5; color: #333; padding: 14px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                Cancel
            </button>
        </div>
    </div>
</div>

<!-- Add Plan Modal -->
<div id="addPlanModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <h2 style="font-size: 24px; font-weight: 700; color: #333; margin-bottom: 24px;">Add New Plan</h2>
        
        <form method="POST" action="{{ route('admin.plans.store') }}">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Plan Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Slug</label>
                <input type="text" name="slug" required style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Price (KSh/month)</label>
                <input type="number" name="price" required min="0" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Description</label>
                <textarea name="description" rows="3" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;"></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Max Documents</label>
                    <input type="number" name="max_documents" min="-1" value="50" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <small style="color: #666; font-size: 12px;">-1 for unlimited</small>
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Max Forms</label>
                    <input type="number" name="max_forms" min="-1" value="25" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <small style="color: #666; font-size: 12px;">-1 for unlimited</small>
                </div>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" style="flex: 1; background: #10b981; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-plus"></i> Create Plan
                </button>
                <button type="button" onclick="closeAddPlanModal()" style="flex: 1; background: #e5e5e5; color: #333; padding: 14px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Plan Modal -->
<div id="editPlanModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 900px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 24px; font-weight: 700; color: #333; margin: 0;">Edit Subscription Plan</h2>
            <button onclick="closeEditModal()" style="background: none; border: none; font-size: 24px; color: #999; cursor: pointer;">&times;</button>
        </div>
        
        <form id="editPlanForm" method="POST" action="">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Plan Name</label>
                    <input type="text" name="name" id="edit_name" required style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Slug</label>
                    <input type="text" name="slug" id="edit_slug" required style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Price (KSh/month)</label>
                    <input type="number" name="price" id="edit_price" required min="0" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Max Documents</label>
                    <input type="number" name="max_documents" id="edit_max_documents" min="-1" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <small style="color: #666; font-size: 12px;">-1 for unlimited</small>
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Max Forms</label>
                    <input type="number" name="max_forms" id="edit_max_forms" min="-1" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <small style="color: #666; font-size: 12px;">-1 for unlimited</small>
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Description</label>
                <textarea name="description" id="edit_description" rows="2" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;"></textarea>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1" style="width: 18px; height: 18px;">
                    <span style="font-weight: 600; color: #333;">Active Plan</span>
                </label>
            </div>

            <!-- Feature Access Configuration -->
            <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h4 style="font-size: 15px; font-weight: 600; margin-bottom: 16px; color: #333;"><i class="fas fa-sliders-h"></i> Feature Access Limits</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px;">
                    @php
                        $features = [
                            'plagiarism_check' => 'Plagiarism Check',
                            'plagiarism_removal' => 'Plagiarism Removal',
                            'ai_detection' => 'AI Detection',
                            'text_summary' => 'Text Summary',
                            'sentiment_analysis' => 'Sentiment Analysis',
                            'text_statistics' => 'Text Statistics',
                            'text_to_speech' => 'Text to Speech',
                            'speech_to_text' => 'Speech to Text',
                            'url_shortener' => 'URL Shortener',
                            'qr_generator' => 'QR Generator',
                            'add_document' => 'Add Document',
                            'create_form' => 'Create Form',
                            'analytics' => 'Analytics',
                            'image_converter' => 'Image Converter',
                            'doc_converter' => 'Document Converter',
                            'video_to_audio' => 'Video to Audio',
                        ];
                    @endphp
                    @foreach($features as $key => $label)
                    <div style="background: white; padding: 10px; border-radius: 6px; border: 1px solid #e5e7eb;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <input type="checkbox" id="edit_{{ $key }}_enabled" name="features_access[{{ $key }}][enabled]" value="1" style="width: 16px; height: 16px;">
                            <label for="edit_{{ $key }}_enabled" style="font-weight: 600; color: #333; font-size: 12px; cursor: pointer; flex: 1;">{{ $label }}</label>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <label style="font-size: 11px; color: #666; white-space: nowrap;">Limit:</label>
                            <input type="number" id="edit_{{ $key }}_limit" name="features_access[{{ $key }}][limit]" value="-1" 
                                   style="width: 100%; padding: 5px 6px; border: 1px solid #e5e5e5; border-radius: 4px; font-size: 12px;">
                        </div>
                        <p style="font-size: 10px; color: #999; margin: 3px 0 0; line-height: 1.2;">-1 = unlimited</p>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" style="flex: 1; background: #3b82f6; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <button type="button" onclick="closeEditModal()" style="flex: 1; background: #e5e5e5; color: #333; padding: 14px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Professional Delete Confirmation Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; animation: fadeIn 0.2s ease;">
    <div id="deleteModalContent" style="background: white; border-radius: 16px; padding: 0; max-width: 480px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideUp 0.3s ease; overflow: hidden;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #ef4444, #dc2626); padding: 24px; text-align: center;">
            <div style="width: 64px; height: 64px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; animation: pulse 2s infinite;">
                <i class="fas fa-exclamation-triangle" style="font-size: 32px; color: white;"></i>
            </div>
            <h2 id="deleteModalTitle" style="font-size: 24px; font-weight: 700; color: white; margin: 0;">Confirm Action</h2>
        </div>
        
        <!-- Body -->
        <div style="padding: 28px;">
            <div id="deleteModalBody" style="color: #333; font-size: 15px; line-height: 1.6; margin-bottom: 24px;">
                <!-- Dynamic content -->
            </div>
            
            <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 14px 16px; border-radius: 6px; margin-bottom: 24px;">
                <p style="margin: 0; color: #991b1b; font-size: 13px; font-weight: 600;">
                    <i class="fas fa-shield-alt" style="margin-right: 6px;"></i> This action cannot be undone!
                </p>
            </div>
            
            <!-- Actions -->
            <div style="display: flex; gap: 12px;">
                <button onclick="closeDeleteModal()" style="flex: 1; padding: 14px; background: #f3f4f6; color: #374151; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 15px; transition: all 0.2s;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button id="confirmDeleteBtn" onclick="confirmDelete()" style="flex: 1; padding: 14px; background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 15px; box-shadow: 0 4px 12px rgba(239,68,68,0.3); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(239,68,68,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(239,68,68,0.3)'">
                    <i class="fas fa-check"></i> <span id="confirmDeleteText">Confirm</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden forms for submissions -->
<form id="planDeleteForm" method="POST" action="" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<form id="subscriptionCancelForm" method="POST" action="" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}
</style>

<script>
let deleteModalData = {};

function showDeleteModal(type, id = null, name = null, price = null) {
    deleteModalData = { type, id, name, price };
    const modal = document.getElementById('deleteModal');
    const title = document.getElementById('deleteModalTitle');
    const body = document.getElementById('deleteModalBody');
    const confirmText = document.getElementById('confirmDeleteText');
    
    if (type === 'plan') {
        title.textContent = 'Delete Subscription Plan?';
        body.innerHTML = `
            <div style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-crown" style="font-size: 20px; color: white;"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 16px; color: #1f2937;">${name}</div>
                        <div style="color: #10b981; font-weight: 600; font-size: 14px;">KSh ${new Intl.NumberFormat().format(price)}/month</div>
                    </div>
                </div>
            </div>
            <p style="margin-bottom: 12px;"><strong>This will permanently delete the subscription plan.</strong></p>
            <p style="color: #666;">All users currently on this plan will be automatically moved to the Free plan.</p>
        `;
        confirmText.textContent = 'Delete Plan';
    } else if (type === 'subscription') {
        title.textContent = 'Cancel Subscription?';
        body.innerHTML = `
            <div style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="font-size: 20px; color: white;"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 16px; color: #1f2937;">${name}</div>
                        <div style="color: #666; font-size: 13px;">Active Subscriber</div>
                    </div>
                </div>
            </div>
            <p style="margin-bottom: 12px;"><strong>This will cancel the user's subscription immediately.</strong></p>
            <p style="color: #666;">The user will be downgraded to the Free plan and will lose access to premium features.</p>
        `;
        confirmText.textContent = 'Cancel Subscription';
    }
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    deleteModalData = {};
}

function confirmDelete() {
    const { type, id } = deleteModalData;
    
    if (type === 'plan') {
        const form = document.getElementById('planDeleteForm');
        form.action = '{{ url("admin/plans") }}/' + id;
        form.submit();
    } else if (type === 'subscription') {
        const form = document.getElementById('subscriptionCancelForm');
        form.action = '{{ url("admin/subscriptions") }}/' + id + '/cancel';
        form.submit();
    }
    
    closeDeleteModal();
}

// Close modal when clicking outside
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('deleteModal')?.style.display === 'flex') {
        closeDeleteModal();
    }
});
</script>

<script>
function filterPlans() {
    const searchTerm = document.getElementById('searchPlans').value.toLowerCase();
    const statusFilter = document.getElementById('filterPlanStatus').value;
    const table = document.querySelector('#plansTable tbody');
    if (!table) return;
    const rows = table.querySelectorAll('tr[data-plan]');
    
    rows.forEach(row => {
        const planData = row.getAttribute('data-plan');
        const statusData = row.getAttribute('data-status');
        
        const matchesSearch = !searchTerm || planData.includes(searchTerm);
        const matchesStatus = !statusFilter || statusData === statusFilter;
        
        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
}

function printPlans() {
    const printWindow = window.open('', '', 'height=600,width=800');
    const table = document.querySelector('table');
    if (!table) return;
    const clonedTable = table.cloneNode(true);
    
    // Remove action buttons
    const actionCells = clonedTable.querySelectorAll('td:last-child, th:last-child');
    actionCells.forEach(cell => cell.remove());
    
    printWindow.document.write('<html><head><title>Subscription Plans Report</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { color: #333; margin-bottom: 20px; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fa; font-weight: 600; }');
    printWindow.document.write('tr:nth-child(even) { background-color: #f9f9f9; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<h1>Subscription Plans Report - ' + new Date().toLocaleDateString() + '</h1>');
    printWindow.document.write(clonedTable.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function printSubscriptions() {
    const printWindow = window.open('', '', 'height=600,width=800');
    const table = document.getElementById('subscriptionsTable');
    if (!table) return;
    const clonedTable = table.cloneNode(true);
    
    // Remove action buttons
    const actionCells = clonedTable.querySelectorAll('td:last-child, th:last-child');
    actionCells.forEach(cell => cell.remove());
    
    printWindow.document.write('<html><head><title>User Subscriptions Report</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { color: #333; margin-bottom: 20px; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fa; font-weight: 600; }');
    printWindow.document.write('tr:nth-child(even) { background-color: #f9f9f9; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<h1>User Subscriptions Report - ' + new Date().toLocaleDateString() + '</h1>');
    printWindow.document.write(clonedTable.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function showBulkActionModal() {
    document.getElementById('bulkActionModal').style.display = 'flex';
}

function closeBulkModal() {
    document.getElementById('bulkActionModal').style.display = 'none';
}

function showAddPlanModal() {
    document.getElementById('addPlanModal').style.display = 'flex';
}

function closeAddPlanModal() {
    document.getElementById('addPlanModal').style.display = 'none';
}

function executeBulkAction() {
    const action = document.getElementById('bulkAction').value;
    if (!action) {
        alert('Please select an action');
        return;
    }
    alert('Bulk action "' + action + '" will be executed. This feature requires backend implementation.');
    closeBulkModal();
}

function duplicatePlan(id) {
    if (confirm('Duplicate this plan?')) {
        alert('Plan duplication feature requires backend implementation.');
    }
}

function exportPlans() {
    alert('Exporting plans... This feature requires backend implementation.');
}

function exportSubscriptions() {
    alert('Exporting subscriptions... This feature requires backend implementation.');
}

function filterSubscriptions() {
    const searchTerm = document.getElementById('searchSubscriptions').value.toLowerCase();
    const planFilter = document.getElementById('filterPlan').value;
    const table = document.getElementById('subscriptionsTable');
    if (!table) return;
    const rows = table.querySelectorAll('tbody tr[data-plan]');
    
    rows.forEach(row => {
        const userData = row.getAttribute('data-user');
        const planData = row.getAttribute('data-plan');
        
        const matchesSearch = !searchTerm || userData.includes(searchTerm);
        const matchesPlan = !planFilter || planData === planFilter;
        
        row.style.display = (matchesSearch && matchesPlan) ? '' : 'none';
    });
}

document.getElementById('bulkAction').addEventListener('change', function() {
    document.getElementById('upgradePlanSelect').style.display = 
        this.value === 'upgrade' ? 'block' : 'none';
});

function editPlan(plan) {
    document.getElementById('edit_name').value = plan.name;
    document.getElementById('edit_slug').value = plan.slug;
    document.getElementById('edit_price').value = plan.price;
    document.getElementById('edit_description').value = plan.description || '';
    document.getElementById('edit_max_documents').value = plan.max_documents;
    document.getElementById('edit_max_forms').value = plan.max_forms;
    document.getElementById('edit_is_active').checked = plan.is_active;
    
    // Populate feature access
    const features = ['plagiarism_check','plagiarism_removal','ai_detection','text_summary','sentiment_analysis','text_statistics','text_to_speech','speech_to_text','url_shortener','qr_generator','add_document','create_form','analytics','image_converter','doc_converter','video_to_audio'];
    features.forEach(key => {
        const access = plan.features_access?.[key] || {enabled: false, limit: 0};
        const enabledEl = document.getElementById('edit_' + key + '_enabled');
        const limitEl = document.getElementById('edit_' + key + '_limit');
        if (enabledEl) enabledEl.checked = access.enabled || false;
        if (limitEl) limitEl.value = access.limit ?? 0;
    });
    
    document.getElementById('editPlanForm').action = '{{ url("admin/plans") }}/' + plan.id;
    document.getElementById('editPlanModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editPlanModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('editPlanModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});
</script>
@endsection
