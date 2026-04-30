@extends('layouts.admin')
@section('title', 'Blog Posts - Admin')
@section('content')

<style>
    .blog-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .blog-header h1 { margin: 0; font-size: 20px; font-weight: 700; }
    .btn-create-post {
        background: white;
        color: #059669;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .btn-create-post:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.15); color: #059669; }
    .posts-grid {
        display: grid;
        gap: 20px;
    }
    .post-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        display: grid;
        grid-template-columns: 150px 1fr auto;
        gap: 20px;
        align-items: start;
    }
    .post-image {
        width: 150px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        background: #f3f4f6;
    }
    .post-content h3 {
        margin: 0 0 8px;
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
    }
    .post-excerpt {
        font-size: 13px;
        color: #6b7280;
        margin: 0 0 12px;
        line-height: 1.5;
    }
    .post-meta {
        display: flex;
        gap: 15px;
        font-size: 12px;
        color: #9ca3af;
    }
    .badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-published { background: #d1fae5; color: #065f46; }
    .badge-draft { background: #fee2e2; color: #991b1b; }
    .post-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .btn-action {
        padding: 8px 14px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s;
    }
    .btn-edit { background: #fef3c7; color: #92400e; }
    .btn-delete { background: #fee2e2; color: #991b1b; }
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <div class="blog-header">
        <div>
            <h1><i class="fas fa-blog"></i> Blog Posts & Newsletters</h1>
            <p style="margin: 5px 0 0; opacity: 0.9; font-size: 13px;">Create and send posts to your subscribers</p>
        </div>
        <a href="{{ route('admin.blog.create') }}" class="btn-create-post">
            <i class="fas fa-plus"></i> Create New Post
        </a>
    </div>

    @if(session('success'))
    <div style="background: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if($posts->count() > 0)
    <div class="posts-grid">
        @foreach($posts as $post)
        <div class="post-card">
            @if($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" 
                     alt="{{ $post->title }}" 
                     class="post-image"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                     title="Image path: {{ $post->featured_image }}">
                <div class="post-image" style="display: none; align-items: center; justify-content: center; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; font-size: 48px;">
                    <i class="fas fa-blog"></i>
                </div>
            @else
                <div class="post-image" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; font-size: 48px;">
                    <i class="fas fa-blog"></i>
                </div>
            @endif
            
            <!-- Debug info (remove after fixing) -->
            @if(config('app.debug'))
            <div style="font-size: 10px; color: #999; padding: 5px;">
                Image: {{ $post->featured_image ?? 'No image' }}<br>
                Full URL: {{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'N/A' }}
            </div>
            @endif
            
            <div class="post-content">
                <h3>{{ $post->title }}</h3>
                @if($post->excerpt)
                <p class="post-excerpt">{{ Str::limit($post->excerpt, 150) }}</p>
                @endif
                <div class="post-meta">
                    <span><i class="fas fa-user"></i> {{ $post->user->name }}</span>
                    <span><i class="fas fa-calendar"></i> {{ $post->created_at->format('M d, Y') }}</span>
                    @if($post->published_at)
                    <span><i class="fas fa-clock"></i> Published {{ $post->published_at->diffForHumans() }}</span>
                    @endif
                </div>
            </div>

            <div class="post-actions">
                <span class="badge {{ $post->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                    {{ ucfirst($post->status) }}
                </span>
                <a href="{{ route('admin.blog.replies', $post->id) }}" class="btn-action" style="background: #e0e7ff; color: #3730a3;">
                    <i class="fas fa-comments"></i> Replies ({{ $post->comments_count ?? 0 }})
                </a>
                @if($post->status === 'published')
                <a href="{{ route('admin.blog.send', $post->id) }}" class="btn-action" style="background: #d1fae5; color: #065f46;">
                    <i class="fas fa-paper-plane"></i> Send
                </a>
                @endif
                <a href="{{ route('admin.blog.preview', $post->id) }}" class="btn-action" style="background: #dbeafe; color: #1e40af;">
                    <i class="fas fa-eye"></i> Preview
                </a>
                <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn-action btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div style="margin-top: 30px;">
        {{ $posts->links() }}
    </div>
    @else
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08);">
        <i class="fas fa-blog" style="font-size: 64px; color: #d1d5db; margin-bottom: 20px;"></i>
        <h3 style="margin: 0 0 10px; font-size: 18px; color: #1a1a1a;">No Blog Posts Yet</h3>
        <p style="margin: 0 0 20px; font-size: 14px; color: #6b7280;">Create your first blog post to engage with your users</p>
        <a href="{{ route('admin.blog.create') }}" class="btn-create-post">
            <i class="fas fa-plus"></i> Create Your First Post
        </a>
    </div>
    @endif
</div>

@endsection
