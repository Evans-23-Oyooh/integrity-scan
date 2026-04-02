@extends('layouts.app')

@section('content')
<style>
    .message-wrap { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
    .message-header { margin-bottom: 32px; }
    .message-header h1 { font-size: 28px; font-weight: 700; color: #1a1a1a; margin: 0 0 8px; }
    .message-header p { color: #666; margin: 0; }
    
    .message-card { background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px; }
    
    .message-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; padding-bottom: 24px; border-bottom: 2px solid #e5e5e5; }
    .meta-item { }
    .meta-label { font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin-bottom: 4px; }
    .meta-value { font-size: 14px; color: #333; font-weight: 500; }
    
    .status-badge { display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .status-open { background: #dbeafe; color: #1d4ed8; }
    .status-in_progress { background: #fef3c7; color: #92400e; }
    .status-resolved { background: #d1fae5; color: #065f46; }
    .status-closed { background: #e5e7eb; color: #374151; }
    
    .message-content { margin-bottom: 24px; }
    .message-content h3 { font-size: 14px; font-weight: 600; color: #666; text-transform: uppercase; margin: 0 0 12px; }
    .message-text { font-size: 15px; color: #333; line-height: 1.8; white-space: pre-wrap; word-wrap: break-word; }
    
    .admin-reply { background: #f0fdf4; border-left: 4px solid #10b981; padding: 20px; border-radius: 8px; margin-top: 24px; }
    .admin-reply h3 { font-size: 14px; font-weight: 600; color: #065f46; margin: 0 0 12px; }
    .admin-reply-text { font-size: 14px; color: #333; line-height: 1.8; white-space: pre-wrap; word-wrap: break-word; }
    
    .btn-back { padding: 12px 24px; background: #e5e5e5; color: #333; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-back:hover { background: #d1d5db; }
</style>

<div class="message-wrap">
    <div class="message-header">
        <h1>{{ $message->subject }}</h1>
        <p>Support Message Details</p>
    </div>

    <div class="message-card">
        <div class="message-meta">
            <div class="meta-item">
                <div class="meta-label">Status</div>
                <div><span class="status-badge status-{{ $message->status }}">{{ ucfirst(str_replace('_', ' ', $message->status)) }}</span></div>
            </div>
            <div class="meta-item">
                <div class="meta-label">From</div>
                <div class="meta-value">{{ $message->name }} ({{ $message->email }})</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Sent</div>
                <div class="meta-value">{{ $message->created_at->format('M d, Y H:i A') }}</div>
            </div>
            @if($message->replied_at)
            <div class="meta-item">
                <div class="meta-label">Replied</div>
                <div class="meta-value">{{ $message->replied_at->format('M d, Y H:i A') }}</div>
            </div>
            @endif
        </div>

        <div class="message-content">
            <h3>Your Message</h3>
            <div class="message-text">{{ $message->message }}</div>
        </div>

        @if($message->admin_reply)
        <div class="admin-reply">
            <h3><i class="fas fa-reply"></i> Admin Reply</h3>
            <div class="admin-reply-text">{{ $message->admin_reply }}</div>
        </div>
        @endif
    </div>

    <a href="{{ route('support.my-messages') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Messages
    </a>
</div>
@endsection
