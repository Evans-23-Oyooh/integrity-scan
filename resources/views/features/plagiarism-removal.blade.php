@extends('layouts.app')
@section('title', 'AI Humanizer - IntegrityScan')
@section('content')

<style>
    .removal-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 22px 28px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 16px rgba(16,185,129,0.2);
    }
    .removal-header h1 { margin: 0 0 3px 0; font-size: 20px; font-weight: 700; }
    .removal-header p { margin: 0; opacity: 0.9; font-size: 12px; }
    .form-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); margin-bottom: 16px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; margin-bottom: 8px; font-weight: 700; color: #111; font-size: 13px; }
    .form-textarea { width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px; min-height: 260px; resize: vertical; font-family: 'Segoe UI', sans-serif; line-height: 1.8; color: #1f2937; }
    .form-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
    .form-textarea::placeholder { color: #c4c4c4; }
    .form-select { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 13px; background: white; cursor: pointer; }
    .form-select:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
    .submit-btn { width: 100%; padding: 13px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 9px; font-weight: 700; cursor: pointer; font-size: 14px; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.35); }
    .info-box {
        background: #f0fdf4;
        border-left: 4px solid #10b981;
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .info-box h4 { font-size: 13px; margin: 0 0 8px 0; color: #065f46; font-weight: 700; }
    .info-box ul { margin: 0; padding-left: 18px; font-size: 13px; color: #374151; }
    .info-box li { margin-bottom: 4px; }
    .tab-container { display: flex; gap: 4px; margin-bottom: 20px; border-bottom: 2px solid #e5e7eb; }
    .tab-btn { padding: 10px 20px; background: none; border: none; color: #6b7280; font-weight: 600; cursor: pointer; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.2s; font-size: 13px; }
    .tab-btn:hover { color: #10b981; }
    .tab-btn.active { color: #10b981; border-bottom-color: #10b981; }
    .upload-area { border: 2px dashed #10b981; border-radius: 10px; padding: 40px 30px; text-align: center; background: #f0fdf4; cursor: pointer; transition: all 0.2s; }
    .upload-area:hover { background: #dcfce7; border-color: #059669; }
    .upload-icon { font-size: 36px; color: #10b981; margin-bottom: 12px; display: block; }
    .upload-title { color: #111; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
    .upload-hint { color: #6b7280; font-size: 12px; margin: 0; }
    .file-success { margin-top: 16px; padding: 12px 14px; background: #dcfce7; border-radius: 8px; display: none; color: #065f46; font-size: 13px; font-weight: 600; }
    .tips-card { background: white; border-radius: 12px; padding: 20px 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); }
    .tips-card h3 { margin: 0 0 12px 0; font-size: 14px; font-weight: 700; color: #111; display: flex; align-items: center; gap: 8px; }
    .tips-card ul { margin: 0; padding-left: 20px; font-size: 13px; color: #6b7280; line-height: 1.9; }
</style>

<div style="width: 100%;">
    <div class="removal-header">
        <div>
            <h1><i class="fas fa-magic" style="margin-right: 9px;"></i>AI Content Humanizer</h1>
            <p>Transform AI-generated text into natural, human-like content</p>
        </div>
        <div style="font-size:12px; opacity:.9; display:flex; align-items:center; gap:6px;">
            <i class="fas fa-circle" style="color:#4ade80; font-size:8px;"></i> AI-powered
        </div>
    </div>

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="form-card">
        <div class="info-box">
            <h4><i class="fas fa-magic" style="margin-right:6px;"></i> How It Works</h4>
            <ul>
                <li><strong>AI Humanizer:</strong> Removes AI detection patterns and makes text sound natural</li>
                <li><strong>Synonym Replacement:</strong> Replaces words with contextual synonyms</li>
                <li><strong>Sentence Restructuring:</strong> Changes sentence structure for variety</li>
                <li><strong>AI Paraphrasing:</strong> Complete intelligent rewrite using AI</li>
                <li><strong>Voice Conversion:</strong> Converts between active and passive voice</li>
            </ul>
        </div>

        <div class="tab-container">
            <button type="button" class="tab-btn active" onclick="switchTab('text')">
                <i class="fas fa-file-alt" style="margin-right: 8px;"></i>Paste Text
            </button>
            <button type="button" class="tab-btn" onclick="switchTab('file')">
                <i class="fas fa-upload" style="margin-right: 8px;"></i>Upload File
            </button>
        </div>

        <form method="POST" action="{{ route('plagiarism.removal') }}" enctype="multipart/form-data" id="removalForm">
            @csrf

            <div id="text" style="display: block;">
                <div class="form-group">
                    <label class="form-label">Enter AI-Generated Text</label>
                    <textarea name="text" id="textDisplay" class="form-textarea" placeholder="Paste your AI-generated text here to humanize it...">{{ request('text', '') }}</textarea>
                </div>
            </div>

            <div id="file" style="display: none;">
                <div class="form-group">
                    <div class="upload-area" id="uploadArea">
                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                        <h5 class="upload-title">Click to upload or drag and drop</h5>
                        <p class="upload-hint">TXT, PDF, DOC, DOCX files (Max 4MB)</p>
                    </div>
                    <input type="file" id="fileInput" name="document" accept=".txt,.pdf,.doc,.docx" style="display:none;">
                    <div id="fileName" class="file-success">
                        <i class="fas fa-check-circle"></i> <span id="fileNameText"></span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Humanization Method</label>
                <select name="method" class="form-select">
                    <option value="humanize" {{ request('text') ? 'selected' : '' }}>AI Humanizer - Remove AI patterns (Recommended)</option>
                    <option value="paraphrase" {{ !request('text') ? 'selected' : '' }}>AI Paraphrasing - Complete rewrite</option>
                    <option value="synonym">Synonym Replacement - Replace words with synonyms</option>
                    <option value="restructure">Sentence Restructuring - Change sentence structure</option>
                    <option value="voice">Voice Conversion - Active/Passive voice change</option>
                    <option value="all">All Methods - Maximum transformation</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Humanization Intensity</label>
                <select name="intensity" class="form-select">
                    <option value="light">Light - Minimal changes</option>
                    <option value="moderate" selected>Moderate - Balanced humanization</option>
                    <option value="aggressive">Aggressive - Maximum transformation</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-magic"></i>Humanize Content
            </button>
        </form>
    </div>

    <div class="tips-card">
        <h3><i class="fas fa-lightbulb" style="color:#10b981;"></i> Tips for Best Results</h3>
        <ul>
            <li>Use <strong>AI Humanizer</strong> for ChatGPT, Gemini, or other AI-generated text</li>
            <li>Use <strong>AI Paraphrasing</strong> for complete content transformation</li>
            <li>Choose <strong>Moderate</strong> intensity for natural-sounding results</li>
            <li>Review the humanized text and make manual adjustments if needed</li>
            <li>Run AI detection check to verify the content passes as human-written</li>
        </ul>
    </div>
</div>

<script>
let currentTab = 'text';

function switchTab(tab) {
    currentTab = tab;
    document.getElementById('text').style.display = tab === 'text' ? 'block' : 'none';
    document.getElementById('file').style.display = tab === 'file' ? 'block' : 'none';
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    event.target.closest('.tab-btn').classList.add('active');
    
    if (tab === 'file') {
        document.getElementById('textDisplay').value = '';
        document.getElementById('textDisplay').removeAttribute('required');
    } else {
        document.getElementById('fileInput').value = '';
        document.getElementById('fileName').style.display = 'none';
        document.getElementById('textDisplay').setAttribute('required', 'required');
    }
}

// Upload area click handler
document.getElementById('uploadArea').addEventListener('click', function() {
    document.getElementById('fileInput').click();
});

// Drag and drop handlers
const uploadArea = document.getElementById('uploadArea');

uploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    e.stopPropagation();
    this.style.background = '#dcfce7';
    this.style.borderColor = '#059669';
});

uploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    e.stopPropagation();
    this.style.background = '#f0fdf4';
    this.style.borderColor = '#10b981';
});

uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    e.stopPropagation();
    this.style.background = '#f0fdf4';
    this.style.borderColor = '#10b981';
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('fileInput').files = files;
        handleFileSelect(files[0]);
    }
});

// File input change handler
document.getElementById('fileInput').addEventListener('change', function() {
    if (this.files.length > 0) {
        handleFileSelect(this.files[0]);
    }
});

function handleFileSelect(file) {
    const maxSize = 4 * 1024 * 1024; // 4MB in bytes
    
    if (file.size > maxSize) {
        alert('File size must not exceed 4MB');
        document.getElementById('fileInput').value = '';
        document.getElementById('fileName').style.display = 'none';
        return;
    }
    
    const allowedExtensions = ['txt', 'pdf', 'doc', 'docx'];
    const fileExtension = file.name.split('.').pop().toLowerCase();
    
    if (!allowedExtensions.includes(fileExtension)) {
        alert('Please upload a valid file (TXT, PDF, DOC, or DOCX)');
        document.getElementById('fileInput').value = '';
        document.getElementById('fileName').style.display = 'none';
        return;
    }
    
    const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
    document.getElementById('fileNameText').textContent = file.name + ' (' + sizeInMB + ' MB)';
    document.getElementById('fileName').style.display = 'block';
}

// Form submission validation
document.getElementById('removalForm').addEventListener('submit', function(e) {
    if (currentTab === 'text') {
        const text = document.getElementById('textDisplay').value.trim();
        if (text.length < 10) {
            e.preventDefault();
            alert('Please enter at least 10 characters of text.');
            return false;
        }
    } else if (currentTab === 'file') {
        const fileInput = document.getElementById('fileInput');
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            alert('Please select a file to upload.');
            return false;
        }
    }
});
</script>

@endsection
