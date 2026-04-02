@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.billing.audit') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Back to Audit Logs
        </a>
    </div>

    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-receipt"></i> Billing Audit Log Details
        </h1>
        <p style="color: #666;">View detailed information about this billing transaction</p>
    </div>

    <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            
            <!-- User Information -->
            <div>
                <h3 style="font-size: 14px; font-weight: 700; color: #333; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">User Information</h3>
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px;">
                    <div style="margin-bottom: 12px;">
                        <span style="color: #666; font-size: 12px; font-weight: 600;">Name</span>
                        <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">{{ $log->user->name }}</p>
                    </div>
                    <div style="margin-bottom: 12px;">
                        <span style="color: #666; font-size: 12px; font-weight: 600;">Email</span>
                        <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">{{ $log->user->email }}</p>
                    </div>
                    <div>
                        <span style="color: #666; font-size: 12px; font-weight: 600;">User ID</span>
                        <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">#{{ $log->user_id }}</p>
                    </div>
                </div>
            </div>

            <!-- Admin Information -->
            <div>
                <h3 style="font-size: 14px; font-weight: 700; color: #333; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">Admin Information</h3>
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px;">
                    @if($log->admin)
                        <div style="margin-bottom: 12px;">
                            <span style="color: #666; font-size: 12px; font-weight: 600;">Name</span>
                            <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">{{ $log->admin->name }}</p>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <span style="color: #666; font-size: 12px; font-weight: 600;">Email</span>
                            <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">{{ $log->admin->email }}</p>
                        </div>
                        <div>
                            <span style="color: #666; font-size: 12px; font-weight: 600;">Admin ID</span>
                            <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">#{{ $log->admin_id }}</p>
                        </div>
                    @else
                        <p style="color: #999; font-size: 13px;">System Action</p>
                    @endif
                </div>
            </div>

            <!-- Action Information -->
            <div>
                <h3 style="font-size: 14px; font-weight: 700; color: #333; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">Action Details</h3>
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px;">
                    <div style="margin-bottom: 12px;">
                        <span style="color: #666; font-size: 12px; font-weight: 600;">Action</span>
                        <p style="margin: 4px 0 0 0;">
                            <span style="background: {{ $log->action === 'plan_upgrade' ? '#d1fae5' : ($log->action === 'plan_downgrade' ? '#fee2e2' : '#dbeafe') }}; color: {{ $log->action === 'plan_upgrade' ? '#065f46' : ($log->action === 'plan_downgrade' ? '#7f1d1d' : '#1e40af') }}; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; display: inline-block;">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </p>
                    </div>
                    <div style="margin-bottom: 12px;">
                        <span style="color: #666; font-size: 12px; font-weight: 600;">Date & Time</span>
                        <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">{{ $log->created_at->format('M d, Y H:i:s') }}</p>
                    </div>
                    <div>
                        <span style="color: #666; font-size: 12px; font-weight: 600;">Log ID</span>
                        <p style="margin: 4px 0 0 0; color: #333; font-size: 14px;">#{{ $log->id }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plan Change -->
        <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #e5e5e5;">
            <h3 style="font-size: 14px; font-weight: 700; color: #333; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">Plan Change</h3>
            <div style="display: grid; grid-template-columns: 1fr auto 1fr; gap: 20px; align-items: center;">
                <div style="background: #fee2e2; padding: 20px; border-radius: 8px; text-align: center;">
                    <p style="color: #666; font-size: 12px; font-weight: 600; margin-bottom: 8px;">Old Plan</p>
                    <p style="color: #333; font-size: 18px; font-weight: 700; margin: 0;">{{ ucfirst($log->old_plan ?? 'N/A') }}</p>
                    <p style="color: #666; font-size: 13px; margin-top: 8px;">KSh {{ number_format($log->old_price ?? 0, 2) }}</p>
                </div>
                <div style="text-align: center;">
                    <i class="fas fa-arrow-right" style="font-size: 24px; color: #10b981;"></i>
                </div>
                <div style="background: #d1fae5; padding: 20px; border-radius: 8px; text-align: center;">
                    <p style="color: #666; font-size: 12px; font-weight: 600; margin-bottom: 8px;">New Plan</p>
                    <p style="color: #333; font-size: 18px; font-weight: 700; margin: 0;">{{ ucfirst($log->new_plan) }}</p>
                    <p style="color: #666; font-size: 13px; margin-top: 8px;">KSh {{ number_format($log->new_price, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Payment Information -->
        <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #e5e5e5;">
            <h3 style="font-size: 14px; font-weight: 700; color: #333; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">Payment Information</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px;">
                    <span style="color: #666; font-size: 12px; font-weight: 600;">Payment Status</span>
                    <p style="margin: 8px 0 0 0;">
                        <span style="background: {{ $log->payment_status === 'verified' ? '#d1fae5' : '#fef3c7' }}; color: {{ $log->payment_status === 'verified' ? '#065f46' : '#92400e' }}; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; display: inline-block;">
                            {{ ucfirst($log->payment_status ?? 'N/A') }}
                        </span>
                    </p>
                </div>
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px;">
                    <span style="color: #666; font-size: 12px; font-weight: 600;">Payment Reference</span>
                    <p style="margin: 8px 0 0 0; color: #333; font-size: 14px; word-break: break-all;">{{ $log->payment_reference ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Reason -->
        @if($log->reason)
        <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #e5e5e5;">
            <h3 style="font-size: 14px; font-weight: 700; color: #333; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">Reason</h3>
            <div style="background: #f8f9fa; padding: 16px; border-radius: 8px;">
                <p style="color: #333; font-size: 14px; line-height: 1.6; margin: 0;">{{ $log->reason }}</p>
            </div>
        </div>
        @endif

        <!-- Metadata -->
        @if($log->metadata && count($log->metadata) > 0)
        <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #e5e5e5;">
            <h3 style="font-size: 14px; font-weight: 700; color: #333; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">Additional Metadata</h3>
            <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; overflow-x: auto;">
                <pre style="margin: 0; color: #333; font-size: 12px; font-family: 'Courier New', monospace;">{{ json_encode($log->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
