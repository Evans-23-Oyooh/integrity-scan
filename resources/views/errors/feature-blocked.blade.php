@extends('layouts.app')
@section('title', 'Limit Reached - IntegrityScan')
@section('content')
<style>
    .blocked-wrap { max-width: 600px; margin: 40px auto; padding: 0 16px; text-align: center; }

    .blocked-icon-wrap {
        width: 96px; height: 96px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 24px;
        border: 3px solid #fca5a5;
    }
    .blocked-icon-wrap i { font-size: 40px; color: #dc2626; }

    .blocked-card {
        background: white;
        border-radius: 16px;
        padding: 36px 32px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.1);
        border-top: 4px solid #dc2626;
    }

    .blocked-title { font-size: 22px; font-weight: 800; color: #1a1a1a; margin: 0 0 10px; }
    .blocked-msg   { font-size: 14px; color: #6b7280; line-height: 1.7; margin: 0 0 24px; }

    /* Usage bar */
    .usage-bar-wrap { background: #f3f4f6; border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; text-align: left; }
    .usage-bar-label { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
    .usage-bar-track { background: #e5e7eb; border-radius: 99px; height: 10px; overflow: hidden; }
    .usage-bar-fill  { height: 10px; border-radius: 99px; background: linear-gradient(90deg, #ef4444, #dc2626); transition: width .5s; }
    .usage-bar-sub   { font-size: 12px; color: #9ca3af; margin-top: 6px; }

    /* Plan badge */
    .plan-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fef3c7; color: #92400e;
        padding: 6px 14px; border-radius: 20px;
        font-size: 12px; font-weight: 700;
        margin-bottom: 24px;
    }

    /* Buttons */
    .btn-upgrade {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white; border: none; padding: 14px 32px;
        border-radius: 10px; font-weight: 700; font-size: 15px;
        cursor: pointer; text-decoration: none;
        transition: all .2s; width: 100%; justify-content: center;
        margin-bottom: 10px;
    }
    .btn-upgrade:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,.4); color: white; }

    .btn-back {
        display: inline-flex; align-items: center; gap: 8px;
        background: #f3f4f6; color: #374151; border: none;
        padding: 12px 24px; border-radius: 10px; font-weight: 600;
        font-size: 14px; cursor: pointer; text-decoration: none;
        transition: background .2s; width: 100%; justify-content: center;
    }
    .btn-back:hover { background: #e5e7eb; color: #374151; }

    /* What you get section */
    .upgrade-perks { background: #f0fdf4; border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; text-align: left; }
    .upgrade-perks h4 { font-size: 13px; font-weight: 700; color: #065f46; margin: 0 0 10px; }
    .perk-item { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #374151; padding: 4px 0; }
    .perk-item i { color: #10b981; font-size: 12px; flex-shrink: 0; }

    @media(max-width:480px) {
        .blocked-card { padding: 24px 16px; }
        .blocked-title { font-size: 18px; }
    }
</style>

<div class="blocked-wrap">
    <div class="blocked-card">
        <div class="blocked-icon-wrap">
            <i class="fas fa-{{ $reason === 'disabled' ? 'lock' : 'ban' }}"></i>
        </div>

        <div class="plan-badge">
            <i class="fas fa-tag"></i>
            {{ ucfirst($plan) }} Plan
        </div>

        <h1 class="blocked-title">
            {{ $reason === 'disabled' ? 'Feature Not Available' : 'Monthly Limit Reached' }}
        </h1>

        <p class="blocked-msg">{!! $message !!}
            @if($reason === 'exhausted')
                Your limit resets on <strong>{{ now()->endOfMonth()->format('M d, Y') }}</strong>.
                Upgrade now to continue without waiting.
            @else
                Upgrade your plan to unlock this feature and many more.
            @endif
        </p>

        @if($reason === 'exhausted' && $limit > 0)
        <div class="usage-bar-wrap">
            <div class="usage-bar-label">
                <span><i class="fas fa-chart-bar" style="margin-right:5px;color:#dc2626;"></i>{{ $featureName }} Usage</span>
                <span style="color:#dc2626;">{{ $used }} / {{ $limit }}</span>
            </div>
            <div class="usage-bar-track">
                <div class="usage-bar-fill" style="width:100%;"></div>
            </div>
            <div class="usage-bar-sub">Resets {{ now()->endOfMonth()->format('M d') }} · Upgrade for more</div>
        </div>
        @endif

        <div class="upgrade-perks">
            <h4><i class="fas fa-rocket" style="margin-right:6px;"></i>Upgrade to Pro and get:</h4>
            <div class="perk-item"><i class="fas fa-check-circle"></i>100 plagiarism checks/month</div>
            <div class="perk-item"><i class="fas fa-check-circle"></i>100 AI detections/month</div>
            <div class="perk-item"><i class="fas fa-check-circle"></i>AI Humanizer (50/month)</div>
            <div class="perk-item"><i class="fas fa-check-circle"></i>All converters & audio tools</div>
            <div class="perk-item"><i class="fas fa-check-circle"></i>Analytics dashboard</div>
        </div>

        <a href="{{ route('upgrade') }}" class="btn-upgrade">
            <i class="fas fa-arrow-up"></i> Upgrade Plan — Unlock Everything
        </a>

        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Go Back
        </a>
    </div>
</div>
@endsection
