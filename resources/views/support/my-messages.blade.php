@extends('layouts.app')

@section('content')
<style>
    .messages-wrap { max-width: 900px; margin: 0 auto; padding: 20px; }
    .messages-header { display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px; }
    .messages-header h1 { font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0; }
    .btn-new { padding: 12px 24px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: block; text-align: center; }
    .btn-new:hover { background: #059669; }
    
    .message-card { background: white; border-radius: 12px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 12px; border-left: 4px solid #10b981; }
    .message-card.resolved { border-left-color: #3b82f6; }
    .message-card.in_progress { border-left-color: #f59e0b; }
    .message-card.closed { border-left-color: #9ca3af; }
    
    .message-header { display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px; }
    .message-subject { font-size: 16px; font-weight: 600; color: #1a1a1a; word-break: break-word; }
    .message-status { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; width: fit-content; }
    .status-open { background: #dbeafe; color: #1d4ed8; }
    .status-in_progress { background: #fef3c7; color: #92400e; }
    .status-resolved { background: #d1fae5; color: #065f46; }
    .status-closed { background: #e5e7eb; color: #374151; }
    
    .message-meta { display: flex; flex-direction: column; gap: 8px; font-size: 12px; color: #666; margin-bottom: 12px; }
    .message-preview { color: #555; font-size: 13px; line-height: 1.5; margin-bottom: 12px; }
    .message-footer { display: flex; flex-direction: column; gap: 12px; }
    .message-date { font-size: 12px; color: #999; }
    .btn-view { padding: 10px 16px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; text-decoration: none; display: block; font-size: 13px; text-align: center; }
    .btn-view:hover { background: #1d4ed8; }
    
    .empty-state { text-align: center; padding: 40px 20px; }
    .empty-state i { font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block; }
    .empty-state p { color: #999; font-size: 14px; margin: 0 0 24px; }
    
    .pagination { display: flex; justify-content: center; gap: 4px; margin-top: 24px; flex-wrap: wrap; }
    .pagination a, .pagination span { padding: 6px 10px; border: 1px solid #e5e5e5; border-radius: 4px; text-decoration: none; color: #333; font-size: 12px; }
    .pagination a:hover { background: #f3f4f6; }
    .pagination .active { background: #10b981; color: white; border-color: #10b981; }
    
    @media (min-width: 640px) {
        .messages-wrap { padding: 40px 20px; }
        .messages-header { flex-direction: row; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .messages-header h1 { font-size: 32px; }
        .btn-new { display: inline-block; width: auto; }
        .message-card { padding: 20px; margin-bottom: 16px; }
        .message-header { flex-direction: row; justify-content: space-between; align-items: start; }
        .message-subject { font-size: 18px; }
        .message-meta { flex-direction: row; gap: 24px; font-size: 13px; }
        .message-footer { flex-direction: row; justify-content: space-between; align-items: center; }
        .btn-view { display: inline-block; width: auto; }
        .empty-state { padding: 60px 20px; }
        .empty-state i { font-size: 64px; }
        .empty-state p { font-size: 16px; }
        .pagination { gap: 8px; }
        .pagination a, .pagination span { padding: 8px 12px; font-size: 14px; }
    }
</style>

<div class="messages-wrap">
    <div class="messages-header">
        <h1><i class="fas fa-inbox" style="color: #10b981; margin-right: 12px;"></i>My Support Messages</h1>
        <a href="{{ route('support.index') }}" class="btn-new">
            <i class="fas fa-plus"></i> New Message
        </a>
    </div>

    @if($messages->count() > 0)
        @foreach($messages as $message)
        <div class="message-card {{ $message->status }}">
            <div class="message-header">
                <div class="message-subject">{{ $message->subject }}</div>
                <span class="message-status status-{{ $message->status }}">
                    {{ ucfirst(str_replace('_', ' ', $message->status)) }}
                </span>
            </div>

            <div class="message-meta">
                <span><i class="fas fa-envelope"></i> {{ $message->email }}</span>
                <span><i class="fas fa-calendar"></i> {{ $message->created_at->format('M d, Y H:i A') }}</span>
                @if($message->replied_at)
                <span><i class="fas fa-reply"></i> Replied {{ $message->replied_at->format('M d, Y H:i A') }}</span>
                @endif
            </div>

            <div class="message-preview">
                {{ Str::limit($message->message, 150) }}
            </div>

            <div class="message-footer">
                <div></div>
                <a href="{{ route('support.show', $message->id) }}" class="btn-view">
                    <i class="fas fa-eye"></i> View Details
                </a>
            </div>
        </div>
        @endforeach

        <div class="pagination">
            {{ $messages->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>You haven't sent any support messages yet.</p>
            <a href="{{ route('support.index') }}" class="btn-new">
                <i class="fas fa-plus"></i> Send Your First Message
            </a>
        </div>
    @endif
</div>
@endsection
