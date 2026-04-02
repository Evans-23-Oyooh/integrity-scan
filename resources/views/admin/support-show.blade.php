@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div style="margin-bottom: 30px;">
        <a href="{{ route('admin.support.index') }}" style="color: #10b981; text-decoration: none; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Back to Messages
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 24px;">
        <!-- Main Content -->
        <div>
            <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 24px; border-bottom: 2px solid #e5e5e5; padding-bottom: 24px;">
                    <div>
                        <h1 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0 0 8px;">{{ $message->subject }}</h1>
                        <p style="color: #666; margin: 0;">From: <strong>{{ $message->name }}</strong> ({{ $message->email }})</p>
                    </div>
                    <span style="display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;
                        @if($message->status === 'open') background: #dbeafe; color: #1d4ed8;
                        @elseif($message->status === 'in_progress') background: #fef3c7; color: #92400e;
                        @elseif($message->status === 'resolved') background: #d1fae5; color: #065f46;
                        @else background: #e5e7eb; color: #374151;
                        @endif
                    ">
                        {{ ucfirst(str_replace('_', ' ', $message->status)) }}
                    </span>
                </div>

                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #666; text-transform: uppercase; margin: 0 0 12px;">Message</h3>
                    <div style="font-size: 15px; color: #333; line-height: 1.8; white-space: pre-wrap; word-wrap: break-word; background: #f9fafb; padding: 16px; border-radius: 8px;">{{ $message->message }}</div>
                </div>

                @if($message->admin_reply)
                <div style="background: #f0fdf4; border-left: 4px solid #10b981; padding: 20px; border-radius: 8px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #065f46; margin: 0 0 12px;">
                        <i class="fas fa-reply"></i> Your Reply
                    </h3>
                    <div style="font-size: 14px; color: #333; line-height: 1.8; white-space: pre-wrap; word-wrap: break-word;">{{ $message->admin_reply }}</div>
                    <p style="font-size: 12px; color: #999; margin: 12px 0 0;">Sent: {{ $message->replied_at->format('M d, Y H:i A') }}</p>
                </div>
                @endif
            </div>

            <!-- Reply Form -->
            @if($message->status !== 'closed')
            <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h2 style="font-size: 20px; font-weight: 600; margin: 0 0 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
                    <i class="fas fa-reply"></i> Send Reply
                </h2>

                <form method="POST" action="{{ route('admin.support.reply', $message->id) }}">
                    @csrf

                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Reply Message</label>
                        <textarea name="admin_reply" required rows="6"
                                  style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px; font-family: inherit;">{{ old('admin_reply') }}</textarea>
                        <p style="color: #666; font-size: 13px; margin-top: 4px;">This message will be sent to the user</p>
                    </div>

                    <div style="display: flex; gap: 12px;">
                        <button type="submit" name="action" value="reply" 
                                style="padding: 12px 24px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                            <i class="fas fa-paper-plane"></i> Send Reply
                        </button>
                        <button type="submit" name="action" value="resolve" 
                                style="padding: 12px 24px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                            <i class="fas fa-check"></i> Mark as Resolved
                        </button>
                    </div>
                </form>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div>
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
                <h3 style="font-size: 14px; font-weight: 600; color: #333; margin: 0 0 16px; border-bottom: 2px solid #e5e5e5; padding-bottom: 12px;">Details</h3>

                <div style="margin-bottom: 16px;">
                    <p style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin: 0 0 4px;">Sent</p>
                    <p style="font-size: 14px; color: #333; margin: 0;">{{ $message->created_at->format('M d, Y H:i A') }}</p>
                </div>

                @if($message->user_id)
                <div style="margin-bottom: 16px;">
                    <p style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin: 0 0 4px;">User</p>
                    <p style="font-size: 14px; color: #333; margin: 0;">
                        <a href="{{ route('admin.users.edit', $message->user_id) }}" style="color: #10b981; text-decoration: none;">
                            {{ $message->user?->name ?? 'Unknown' }}
                        </a>
                    </p>
                </div>
                @else
                <div style="margin-bottom: 16px;">
                    <p style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin: 0 0 4px;">User</p>
                    <p style="font-size: 14px; color: #999; margin: 0;">Guest (Not logged in)</p>
                </div>
                @endif

                <div style="margin-bottom: 16px;">
                    <p style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin: 0 0 4px;">Email</p>
                    <p style="font-size: 14px; color: #333; margin: 0;">
                        <a href="mailto:{{ $message->email }}" style="color: #10b981; text-decoration: none;">{{ $message->email }}</a>
                    </p>
                </div>

                @if($message->replied_at)
                <div style="margin-bottom: 16px;">
                    <p style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin: 0 0 4px;">Replied</p>
                    <p style="font-size: 14px; color: #333; margin: 0;">{{ $message->replied_at->format('M d, Y H:i A') }}</p>
                </div>
                @endif
            </div>

            <!-- Status Actions -->
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="font-size: 14px; font-weight: 600; color: #333; margin: 0 0 16px; border-bottom: 2px solid #e5e5e5; padding-bottom: 12px;">Status</h3>

                <form method="POST" action="{{ route('admin.support.update-status', $message->id) }}" style="display: flex; flex-direction: column; gap: 8px;">
                    @csrf
                    @method('PUT')

                    <button type="submit" name="status" value="open" 
                            style="padding: 10px; background: {{ $message->status === 'open' ? '#dbeafe' : '#f3f4f6' }}; color: {{ $message->status === 'open' ? '#1d4ed8' : '#666' }}; border: 2px solid {{ $message->status === 'open' ? '#3b82f6' : '#e5e5e5' }}; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-circle"></i> Open
                    </button>

                    <button type="submit" name="status" value="in_progress" 
                            style="padding: 10px; background: {{ $message->status === 'in_progress' ? '#fef3c7' : '#f3f4f6' }}; color: {{ $message->status === 'in_progress' ? '#92400e' : '#666' }}; border: 2px solid {{ $message->status === 'in_progress' ? '#f59e0b' : '#e5e5e5' }}; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-spinner"></i> In Progress
                    </button>

                    <button type="submit" name="status" value="resolved" 
                            style="padding: 10px; background: {{ $message->status === 'resolved' ? '#d1fae5' : '#f3f4f6' }}; color: {{ $message->status === 'resolved' ? '#065f46' : '#666' }}; border: 2px solid {{ $message->status === 'resolved' ? '#10b981' : '#e5e5e5' }}; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-check"></i> Resolved
                    </button>

                    <button type="submit" name="status" value="closed" 
                            style="padding: 10px; background: {{ $message->status === 'closed' ? '#e5e7eb' : '#f3f4f6' }}; color: {{ $message->status === 'closed' ? '#374151' : '#666' }}; border: 2px solid {{ $message->status === 'closed' ? '#9ca3af' : '#e5e5e5' }}; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-times"></i> Closed
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
