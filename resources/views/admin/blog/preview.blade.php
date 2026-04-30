@extends('layouts.admin')
@section('title', 'Preview: ' . $post->title)
@section('content')

<style>
    .preview-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }
    .preview-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 20px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .preview-header h1 { margin: 0; font-size: 18px; font-weight: 700; }
    .btn-back {
        background: white;
        color: #059669;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
    }
    .email-preview {
        background: #f3f4f6;
        padding: 40px 20px;
        border-radius: 12px;
    }
</style>

<div class="preview-container">
    <div class="preview-header">
        <h1><i class="fas fa-eye"></i> Email Preview</h1>
        <a href="{{ route('admin.blog.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Blog
        </a>
    </div>

    <div class="email-preview">
        @include('emails.blog-post-notification')
    </div>
</div>

@endsection
