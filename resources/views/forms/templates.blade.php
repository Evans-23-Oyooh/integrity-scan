@extends('layouts.app')
@section('title', 'Choose Form Type - IntegrityScan')
@section('content')

<style>
    * { font-family: 'Google Sans', 'Roboto', sans-serif; }
    
    .templates-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    
    .page-header {
        text-align: center;
        margin-bottom: 48px;
    }
    
    .page-header h1 {
        font-size: 32px;
        font-weight: 400;
        color: #202124;
        margin-bottom: 8px;
    }
    
    .page-header p {
        font-size: 16px;
        color: #5f6368;
    }
    
    .section-title {
        font-size: 14px;
        font-weight: 500;
        color: #5f6368;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 32px 0 16px 0;
    }
    
    .templates-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }
    
    .template-card {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 1px 2px 0 rgba(60,64,67,.3), 0 1px 3px 1px rgba(60,64,67,.15);
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .template-card:hover {
        box-shadow: 0 1px 3px 0 rgba(60,64,67,.3), 0 4px 8px 3px rgba(60,64,67,.15);
        transform: translateY(-2px);
    }
    
    .template-preview {
        height: 180px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: white;
        position: relative;
    }
    
    .template-preview.blank { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .template-preview.contact { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .template-preview.survey { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .template-preview.registration { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .template-preview.feedback { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .template-preview.quiz { background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); }
    .template-preview.rsvp { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
    .template-preview.order { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); }
    .template-preview.application { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); }
    .template-preview.assessment { background: linear-gradient(135deg, #ff6e7f 0%, #bfe9ff 100%); }
    
    .template-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255,255,255,0.9);
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
        color: #5f6368;
    }
    
    .template-info {
        padding: 20px;
    }
    
    .template-title {
        font-size: 16px;
        font-weight: 500;
        color: #202124;
        margin-bottom: 8px;
    }
    
    .template-description {
        font-size: 14px;
        color: #5f6368;
        line-height: 1.5;
    }
    
    .blank-card {
        border: 2px dashed #dadce0;
        background: #f8f9fa;
    }
    
    .blank-card:hover {
        border-color: #673ab7;
        background: #f3f0f9;
    }
    
    .blank-card .template-preview {
        background: transparent;
        color: #673ab7;
    }
</style>

<div class="templates-container">
    <div class="page-header">
        <h1>Start a new form</h1>
        <p>Choose a template or start from scratch</p>
    </div>

    <!-- Blank Form -->
    <div class="section-title">Start from scratch</div>
    <div class="templates-grid">
        <a href="{{ route('forms.create') }}" class="template-card blank-card">
            <div class="template-preview blank">
                <i class="fas fa-plus"></i>
            </div>
            <div class="template-info">
                <div class="template-title">Blank Form</div>
                <div class="template-description">Start with a blank form and customize it your way</div>
            </div>
        </a>
    </div>

    <!-- Popular Templates -->
    <div class="section-title">Popular Templates</div>
    <div class="templates-grid">
        <a href="{{ route('forms.create.template', 'contact') }}" class="template-card">
            <div class="template-preview contact">
                <i class="fas fa-address-book"></i>
                <span class="template-badge">Popular</span>
            </div>
            <div class="template-info">
                <div class="template-title">Contact Form</div>
                <div class="template-description">Collect contact information from visitors</div>
            </div>
        </a>

        <a href="{{ route('forms.create.template', 'survey') }}" class="template-card">
            <div class="template-preview survey">
                <i class="fas fa-poll"></i>
                <span class="template-badge">Popular</span>
            </div>
            <div class="template-info">
                <div class="template-title">Survey Form</div>
                <div class="template-description">Gather feedback and opinions from your audience</div>
            </div>
        </a>

        <a href="{{ route('forms.create.template', 'registration') }}" class="template-card">
            <div class="template-preview registration">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="template-info">
                <div class="template-title">Event Registration</div>
                <div class="template-description">Register attendees for events and workshops</div>
            </div>
        </a>

        <a href="{{ route('forms.create.template', 'feedback') }}" class="template-card">
            <div class="template-preview feedback">
                <i class="fas fa-comments"></i>
            </div>
            <div class="template-info">
                <div class="template-title">Feedback Form</div>
                <div class="template-description">Collect customer feedback and suggestions</div>
            </div>
        </a>
    </div>

    <!-- Business Templates -->
    <div class="section-title">Business</div>
    <div class="templates-grid">
        <a href="{{ route('forms.create.template', 'application') }}" class="template-card">
            <div class="template-preview application">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="template-info">
                <div class="template-title">Job Application</div>
                <div class="template-description">Accept job applications and resumes</div>
            </div>
        </a>

        <a href="{{ route('forms.create.template', 'order') }}" class="template-card">
            <div class="template-preview order">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="template-info">
                <div class="template-title">Order Form</div>
                <div class="template-description">Take orders for products or services</div>
            </div>
        </a>

        <a href="{{ route('forms.create.template', 'assessment') }}" class="template-card">
            <div class="template-preview assessment">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div class="template-info">
                <div class="template-title">Assessment Form</div>
                <div class="template-description">Evaluate skills and performance</div>
            </div>
        </a>
    </div>

    <!-- Event Templates -->
    <div class="section-title">Events</div>
    <div class="templates-grid">
        <a href="{{ route('forms.create.template', 'rsvp') }}" class="template-card">
            <div class="template-preview rsvp">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="template-info">
                <div class="template-title">RSVP Form</div>
                <div class="template-description">Track event attendance and responses</div>
            </div>
        </a>

        <a href="{{ route('forms.create.template', 'quiz') }}" class="template-card">
            <div class="template-preview quiz">
                <i class="fas fa-question-circle"></i>
            </div>
            <div class="template-info">
                <div class="template-title">Quiz Form</div>
                <div class="template-description">Create quizzes and tests for learning</div>
            </div>
        </a>
    </div>
</div>

@endsection
