@extends('layouts.admin')
@section('title', 'Blog Replies - ' . $post->title)
@section('content')

<style>
    .replies-container { max-width: 1000px; margin: 0 auto; padding: 20px; }
    .replies-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 24px;
        border-radius: 12px 12px 0 0;
    }
    .replies-header h1 { margin: 0 0 8px; font-size: 20px; font-weight: 700; }
    .replies-header .post-title { margin: 0; opacity: 0.9; font-size: 14px; }
    .replies-body {
        background: white;
        padding: 30px;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .comment-card {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 16px;
        border-left: 3px solid #10b981;
    }
    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .comment-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .comment-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
    }
    .comment-info h4 { margin: 0; font-size: 14px; font-weight: 600; color: #1a1a1a; }
    .comment-info p { margin: 0; font-size: 12px; color: #6b7280; }
    .comment-status {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-approved { background: #d1fae5; color: #065f46; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .comment-text {
        font-size: 14px;
        color: #374151;
        line-height: 1.6;
        margin-bottom: 12px;
    }
    .comment-actions {
        display: flex;
        gap: 8px;
    }
    .btn-reply {
        background: #10b981;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }
    .btn-back {
        background: #f3f4f6;
        color: #374151;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 20px;
    }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-state i { font-size: 64px; color: #d1d5db; margin-bottom: 20px; }
    .empty-state h3 { margin: 0 0 10px; font-size: 18px; color: #1a1a1a; }
    .empty-state p { margin: 0; font-size: 14px; color: #6b7280; }
</style>

<div class="replies-container">
    <a href="{{ route('admin.blog.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Blog Posts
    </a>

    <div class="replies-header">
        <h1><i class="fas fa-comments"></i> Blog Replies & Comments</h1>
        <p class="post-title">{{ $post->title }}</p>
    </div>

    <div class="replies-body">
        @if($comments->count() > 0)
            @foreach($comments as $comment)
            <div class="comment-card">
                <div class="comment-header">
                    <div class="comment-user">
                        <div class="comment-avatar">
                            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                        </div>
                        <div class="comment-info">
                            <h4>{{ $comment->user->name }}</h4>
                            <p>{{ $comment->created_at->diffForHumans() }} • {{ $comment->user->email }}</p>
                        </div>
                    </div>
                    <span class="comment-status status-{{ $comment->status }}">
                        {{ ucfirst($comment->status) }}
                    </span>
                </div>
                
                <div class="comment-text">
                    {{ $comment->comment }}
                </div>

                <div class="comment-actions">
                    <button class="btn-reply" onclick="alert('Reply functionality coming soon!')">
                        <i class="fas fa-reply"></i> Reply
                    </button>
                </div>
            </div>
            @endforeach

            <div style="margin-top: 30px;">
                {{ $comments->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-comments"></i>
                <h3>No Comments Yet</h3>
                <p>This blog post hasn't received any comments from users yet.</p>
            </div>
        @endif
    </div>
</div>

@endsection
