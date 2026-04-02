@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-plus-circle"></i> Create Subscription
        </h1>
        <p style="color: #666;">Manually create a subscription for a user</p>
    </div>

    <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 600px;">
        <form action="{{ route('admin.subscriptions.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">User</label>
                <select name="user_id" required style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <option value="">Select User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Subscription Plan</label>
                <select name="subscription_plan" required style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <option value="">Select Plan</option>
                    <option value="pro">Pro - KSh 2,499/month</option>
                    <option value="enterprise">Enterprise - KSh 5,999/month</option>
                </select>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Duration (Months)</label>
                <input type="number" name="duration" value="1" min="1" required style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">Payment Method</label>
                <select name="payment_method" style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                    <option value="manual">Manual/Admin</option>
                    <option value="card">Card</option>
                    <option value="mpesa">M-Pesa</option>
                    <option value="bank">Bank Transfer</option>
                </select>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" style="flex: 1; background: #3b82f6; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-check"></i> Create Subscription
                </button>
                <a href="{{ route('admin.subscriptions') }}" style="flex: 1; background: #e5e5e5; color: #333; padding: 14px; border: none; border-radius: 8px; font-weight: 600; text-align: center; text-decoration: none; display: block;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
