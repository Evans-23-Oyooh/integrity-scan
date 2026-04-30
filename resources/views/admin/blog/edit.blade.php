@extends('layouts.admin')
@section('title', 'Edit Blog Post - Admin')
@section('content')

<style>
    .form-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }
    .form-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 24px;
        border-radius: 12px 12px 0 0;
        margin-bottom: 0;
    }
    .form-header h1 { margin: 0; font-size: 20px; font-weight: 700; }
    .form-body {
        background: white;
        padding: 30px;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .form-group {
        margin-bottom: 24px;
    }
    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    .form-group input[type="text"],
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 13px;
    }
    .form-group textarea {
        min-height: 80px;
        resize: vertical;
    }
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .checkbox-group input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
    .help-text {
        font-size: 12px;
        color: #6b7280;
        margin-top: 5px;
    }
    .btn-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
    }
    .btn-submit:hover { opacity: 0.9; }
    .btn-cancel {
        background: #f3f4f6;
        color: #374151;
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
    }
    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    .file-input {
        width: 100%;
        padding: 10px 12px;
        border: 2px dashed #d1d5db;
        border-radius: 6px;
        cursor: pointer;
    }
    .current-image {
        max-width: 300px;
        border-radius: 8px;
        margin-top: 10px;
    }
    .attachment-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: #f3f4f6;
        border-radius: 6px;
        margin-top: 8px;
        font-size: 12px;
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h1><i class="fas fa-edit"></i> Edit Blog Post</h1>
    </div>

    <div class="form-body">
        <form action="{{ route('admin.blog.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Post Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required>
                @error('title')
                <div class="help-text" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="excerpt">Excerpt (Short Description)</label>
                <textarea name="excerpt" id="excerpt" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
                <div class="help-text">Brief summary shown in email notifications and listings</div>
                @error('excerpt')
                <div class="help-text" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="content">Content *</label>
                <div id="editor" style="min-height: 400px; background: white; border: 1px solid #d1d5db; border-radius: 6px;"></div>
                <textarea name="content" id="content" style="display: none;">{{ old('content', $post->content) }}</textarea>
                @error('content')
                <div class="help-text" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="featured_image">Featured Image</label>
                @if($post->featured_image)
                <div>
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="Current featured image" class="current-image">
                    <div class="help-text">Current image (upload new to replace)</div>
                </div>
                @endif
                <input type="file" name="featured_image" id="featured_image" accept="image/*" class="file-input">
                <div class="help-text">Recommended size: 1200x630px (Max 5MB)</div>
                @error('featured_image')
                <div class="help-text" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="attachments">Add More Attachments (Optional)</label>
                @if($post->attachments && count($post->attachments) > 0)
                <div style="margin-bottom: 10px;">
                    <div class="help-text" style="margin-bottom: 8px;">Current attachments:</div>
                    @foreach($post->attachments as $attachment)
                    <div class="attachment-item">
                        <i class="fas fa-file"></i>
                        <span>{{ $attachment['name'] }}</span>
                        <span style="margin-left: auto; color: #6b7280;">({{ number_format($attachment['size'] / 1024, 1) }} KB)</span>
                    </div>
                    @endforeach
                </div>
                @endif
                <input type="file" name="attachments[]" id="attachments" multiple class="file-input">
                <div class="help-text">Upload additional files for users to download (Max 10MB per file)</div>
                @error('attachments.*')
                <div class="help-text" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status *</label>
                <select name="status" id="status" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px;">
                    <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
                </select>
                <div class="help-text">Published posts are visible to all users</div>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 30px;">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Post
                </button>
                <a href="{{ route('admin.blog.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Quill Editor CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<!-- Quill Editor JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Quill editor
        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    [{ 'font': [] }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'script': 'sub'}, { 'script': 'super' }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    [{ 'align': [] }],
                    ['blockquote', 'code-block'],
                    ['link', 'image', 'video'],
                    ['clean']
                ]
            },
            placeholder: 'Write your blog post content here...'
        });

        // Load existing content
        var existingContent = document.getElementById('content').value;
        if (existingContent && existingContent.trim().length > 0) {
            quill.root.innerHTML = existingContent;
        }

        // Sync content on every change
        quill.on('text-change', function() {
            document.getElementById('content').value = quill.root.innerHTML;
        });

        // Also sync on form submit as backup
        document.querySelector('form').addEventListener('submit', function(e) {
            var content = quill.root.innerHTML;
            document.getElementById('content').value = content;
            
            // Debug: log the content being submitted
            console.log('Submitting content:', content);
        });
    });
</script>

@endsection
