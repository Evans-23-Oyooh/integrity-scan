@extends('layouts.admin')

@section('content')
<div style="padding: 30px; max-width: 800px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <a href="{{ route('admin.users') }}" style="color: #10b981; text-decoration: none; font-weight: 500; margin-bottom: 16px; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-user-edit"></i> Edit User
        </h1>
        <p style="color: #666;">Update user information and subscription</p>
    </div>

    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                @error('name')
                    <span style="color: #ef4444; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                @error('email')
                    <span style="color: #ef4444; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Subscription Plan</label>
                <select name="subscription_plan" required
                        style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    @foreach($plans as $plan)
                        <option value="{{ $plan->slug }}" {{ $user->subscription_plan === $plan->slug ? 'selected' : '' }}>
                            {{ $plan->name }} (KSh {{ number_format($plan->price, 0) }}/month)
                        </option>
                    @endforeach
                </select>
                @error('subscription_plan')
                    <span style="color: #ef4444; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">User Role</label>
                <select name="role" required
                        style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <option value="user" {{ ($user->role ?? 'user') === 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ ($user->role ?? 'user') === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
                @error('role')
                    <span style="color: #ef4444; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: flex; align-items: center; cursor: pointer; padding: 16px; background: #fef2f2; border: 2px solid #fecaca; border-radius: 8px;">
                    <input type="checkbox" name="is_blacklisted" value="1" {{ $user->is_blacklisted ? 'checked' : '' }}
                           style="width: 20px; height: 20px; margin-right: 12px; cursor: pointer;">
                    <div>
                        <span style="font-weight: 600; color: #dc2626; display: block; margin-bottom: 4px;">
                            <i class="fas fa-ban"></i> Blacklist User
                        </span>
                        <span style="font-size: 13px; color: #991b1b;">Blacklisted users cannot access the system</span>
                    </div>
                </label>
                @error('is_blacklisted')
                    <span style="color: #ef4444; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="background: #f8f9fa; border-radius: 8px; padding: 16px; margin-bottom: 24px;">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 12px; color: #333;">Account Information</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 14px;">
                    <div>
                        <span style="color: #666;">User ID:</span>
                        <strong style="color: #333; margin-left: 8px;">{{ $user->id }}</strong>
                    </div>
                    <div>
                        <span style="color: #666;">Joined:</span>
                        <strong style="color: #333; margin-left: 8px;">{{ $user->created_at->format('M d, Y') }}</strong>
                    </div>
                    <div>
                        <span style="color: #666;">Current Plan:</span>
                        <strong style="color: #10b981; margin-left: 8px;">{{ ucfirst($user->subscription_plan) }}</strong>
                    </div>
                    <div>
                        <span style="color: #666;">Plan Price:</span>
                        @php
                            $currentPlan = $plans->firstWhere('slug', $user->subscription_plan);
                        @endphp
                        <strong style="color: #333; margin-left: 8px;">KSh {{ number_format($currentPlan->price ?? 0, 0) }}/mo</strong>
                    </div>
                    <div>
                        <span style="color: #666;">Subscription Starts:</span>
                        <strong style="color: #333; margin-left: 8px;">{{ $user->subscription_starts_at ? $user->subscription_starts_at->format('M d, Y') : 'N/A' }}</strong>
                    </div>
                    <div>
                        <span style="color: #666;">Subscription Ends:</span>
                        @php
                            $daysLeft = $user->subscription_ends_at ? now()->diffInDays($user->subscription_ends_at, false) : null;
                            $isExpiring = $daysLeft !== null && $daysLeft <= 7 && $daysLeft >= 0;
                            $isExpired = $daysLeft !== null && $daysLeft < 0;
                        @endphp
                        <strong style="color: {{ $isExpired ? '#dc2626' : ($isExpiring ? '#f59e0b' : '#333') }}; margin-left: 8px;">
                            {{ $user->subscription_ends_at ? $user->subscription_ends_at->format('M d, Y') : 'N/A' }}
                            @if($isExpired)
                                <span style="background:#fee2e2;color:#991b1b;padding:2px 6px;border-radius:4px;font-size:11px;margin-left:4px;">Expired</span>
                            @elseif($isExpiring)
                                <span style="background:#fef3c7;color:#92400e;padding:2px 6px;border-radius:4px;font-size:11px;margin-left:4px;">{{ $daysLeft }}d left</span>
                            @endif
                        </strong>
                    </div>
                    <div>
                        <span style="color: #666;">Payment Method:</span>
                        <strong style="color: #333; margin-left: 8px;">{{ ucfirst($user->payment_method ?? 'N/A') }}</strong>
                    </div>
                    <div>
                        <span style="color: #666;">Status:</span>
                        @php
                            $isActive = $user->subscription_ends_at && now()->lessThan($user->subscription_ends_at);
                        @endphp
                        <strong style="color: {{ $isActive ? '#10b981' : '#dc2626' }}; margin-left: 8px;">
                            {{ $isActive ? 'Active' : 'Inactive' }}
                        </strong>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" 
                        style="flex: 1; padding: 14px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 16px;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('admin.users') }}" 
                   style="flex: 1; padding: 14px; background: #e5e5e5; color: #666; border: none; border-radius: 8px; font-weight: 600; text-align: center; text-decoration: none; display: block;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
