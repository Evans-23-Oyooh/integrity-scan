@extends('layouts.app')

@section('content')
<style>
    .support-wrap { max-width: 800px; margin: 0 auto; padding: 20px; }
    .support-header { text-align: center; margin-bottom: 24px; }
    .support-header h1 { font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0 0 8px; }
    .support-header p { font-size: 14px; color: #666; margin: 0; }
    
    .support-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 13px; }
    .form-input, .form-textarea { width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px; font-family: inherit; box-sizing: border-box; }
    .form-input:focus, .form-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .form-textarea { resize: vertical; min-height: 120px; }
    
    .form-hint { font-size: 12px; color: #999; margin-top: 4px; }
    
    .btn-submit { width: 100%; padding: 12px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; }
    .btn-submit:hover { box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4); transform: translateY(-2px); }
    
    .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
    .alert-success { background: #d1fae5; color: #065f46; border: 2px solid #10b981; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 2px solid #ef4444; }
    
    .info-box { background: #f0fdf4; border-left: 4px solid #10b981; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
    .info-box p { margin: 8px 0; color: #333; font-size: 13px; line-height: 1.5; }
    .info-box strong { color: #065f46; }
    
    .support-link { text-align: center; margin-top: 24px; }
    .support-link a { color: #10b981; text-decoration: none; font-weight: 600; font-size: 14px; }
    
    @media (min-width: 640px) {
        .support-wrap { padding: 40px 20px; }
        .support-header { margin-bottom: 40px; }
        .support-header h1 { font-size: 32px; }
        .support-header p { font-size: 16px; }
        .support-card { padding: 32px; }
        .form-group { margin-bottom: 24px; }
        .form-label { font-size: 14px; }
        .form-textarea { min-height: 150px; }
        .btn-submit { padding: 14px; font-size: 16px; }
        .alert { padding: 16px; font-size: 14px; margin-bottom: 24px; }
        .info-box { padding: 16px; margin-bottom: 24px; }
        .info-box p { margin: 0; font-size: 14px; }
        .support-link { margin-top: 32px; }
        .support-link a { font-size: 16px; }
    }
</style>

<div class="support-wrap">
    <div class="support-header">
        <h1><i class="fas fa-headset" style="color: #10b981; margin-right: 12px;"></i>Support Center</h1>
        <p>We're here to help! Send us a message and we'll get back to you as soon as possible.</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> Please fix the errors below
    </div>
    @endif

    <div class="info-box">
        <p><strong>📧 Email:</strong> integrityscan@vla-software.com</p>
        <p><strong>⏱️ Response Time:</strong> We typically respond within 24-48 hours</p>
        <p><strong>💡 Tip:</strong> Be as detailed as possible to help us assist you better</p>
    </div>

    <div class="support-card">
        <form method="POST" action="{{ route('support.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Your Name *</label>
                <input type="text" name="name" class="form-input @error('name') is-invalid @enderror" 
                       value="{{ auth()->user()->name ?? old('name') }}" required>
                @error('name')
                <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" 
                       value="{{ auth()->user()->email ?? old('email') }}" required>
                @error('email')
                <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                @enderror
                <p class="form-hint">We'll use this to send you updates about your support request</p>
            </div>

            <div class="form-group">
                <label class="form-label">Subject *</label>
                <input type="text" name="subject" class="form-input @error('subject') is-invalid @enderror" 
                       value="{{ old('subject') }}" placeholder="e.g., Issue with plagiarism check" required>
                @error('subject')
                <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Message *</label>
                <textarea name="message" class="form-textarea @error('message') is-invalid @enderror" 
                          placeholder="Please describe your issue or question in detail..." required>{{ old('message') }}</textarea>
                @error('message')
                <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                @enderror
                <p class="form-hint">Minimum 10 characters, maximum 5000 characters</p>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Send Message
            </button>
        </form>
    </div>

    @if(auth()->check())
    <div class="support-link">
        <a href="{{ route('support.my-messages') }}">
            <i class="fas fa-inbox"></i> View My Support Messages
        </a>
    </div>
    @endif
</div>

<style>
    .is-invalid {
        border-color: #ef4444 !important;
    }
</style>
@endsection
