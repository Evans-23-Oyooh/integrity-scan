@extends('layouts.app')
@section('title', 'Sentiment Analysis - IntegrityScan')
@section('content')

<style>
    .sentiment-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    .sentiment-header h1 { margin: 0 0 8px 0; font-size: 20px; font-weight: 700; }
    .sentiment-header p { margin: 0; opacity: 0.95; font-size: 13px; }
    .form-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .form-group { margin-bottom: 28px; }
    .form-label { display: block; margin-bottom: 12px; font-weight: 600; color: #1a1a1a; font-size: 13px; }
    .form-textarea { width: 100%; padding: 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; min-height: 200px; resize: vertical; font-family: 'Segoe UI', sans-serif; }
    .form-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .submit-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3); }
    .info-box {
        background: #f0fdf4;
        border-left: 4px solid #10b981;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .info-box h4 { font-size: 14px; margin: 0 0 10px 0; color: #1a1a1a; }
    .info-box ul { margin: 0; padding-left: 20px; font-size: 13px; color: #666; }
    .info-box li { margin-bottom: 5px; }
    .tab-container { display: flex; gap: 20px; margin-bottom: 30px; border-bottom: 2px solid #e5e5e5; padding-bottom: 15px; }
    .tab-btn { padding: 12px 24px; background: none; border: none; color: #666; font-weight: 600; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.2s; font-size: 13px; }
    .tab-btn:hover { color: #10b981; }
    .tab-btn.active { color: #10b981; border-bottom-color: #10b981; }
    .upload-area { border: 2px dashed #10b981; border-radius: 10px; padding: 40px 30px; text-align: center; background: #f0fdf4; cursor: pointer; transition: all 0.2s; }
    .upload-area:hover { background: #dcfce7; border-color: #059669; }
    .upload-icon { font-size: 36px; color: #10b981; margin-bottom: 12px; display: block; }
    .upload-title { color: #1a1a1a; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
    .upload-hint { color: #666; font-size: 12px; margin: 0; }
    .file-success { margin-top: 16px; padding: 14px; background: #dcfce7; border-radius: 8px; display: none; color: #065f46; font-size: 14px; }
    .history-table { width: 100%; border-collapse: collapse; }
    .history-table th { background: #f9fafb; padding: 12px; text-align: left; font-size: 12px; color: #666; font-weight: 600; border-bottom: 2px solid #e5e5e5; }
    .history-table td { padding: 12px; border-bottom: 1px solid #f0f0f0; font-size: 13px; }
    .history-table tr:hover { background: #f9fafb; }
    .sentiment-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .sentiment-positive { background: #dcfce7; color: #065f46; }
    .sentiment-negative { background: #fee2e2; color: #991b1b; }
    .sentiment-neutral { background: #f3f4f6; color: #374151; }
</style>

<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div class="sentiment-header">
        <h1><i class="fas fa-smile" style="margin-right: 12px;"></i>Sentiment Analysis</h1>
        <p>Analyze the emotional tone and sentiment of your text</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="form-card">
        <div class="info-box">
            <h4><i class="fas fa-info-circle"></i> What is Sentiment Analysis?</h4>
            <ul>
                <li><strong>Positive:</strong> Text expresses happiness, satisfaction, or approval</li>
                <li><strong>Negative:</strong> Text expresses dissatisfaction, anger, or disapproval</li>
                <li><strong>Neutral:</strong> Text is factual or balanced without strong emotions</li>
                <li><strong>Emotions:</strong> Detects joy, sadness, anger, fear, surprise, and disgust</li>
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

        <form method="POST" action="{{ route('sentiment.analysis') }}" enctype="multipart/form-data" id="sentimentForm">
            @csrf

            <div id="text" style="display: block;">
                <div class="form-group">
                    <label class="form-label">Enter Text to Analyze</label>
                    <textarea name="text" id="textDisplay" class="form-textarea" placeholder="Paste your text here (reviews, feedback, social media posts, etc.)..."></textarea>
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

            <button type="submit" class="submit-btn">
                <i class="fas fa-chart-line" style="margin-right: 8px;"></i>Analyze Sentiment
            </button>
        </form>
    </div>

    @if($recentAnalyses->count() > 0)
    <div class="form-card">
        <h3 style="margin: 0 0 20px 0; font-size: 16px; color: #1a1a1a;">
            <i class="fas fa-history" style="color: #10b981;"></i> Recent Analyses
        </h3>
        <div style="overflow-x: auto;">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Text</th>
                        <th>Sentiment</th>
                        <th>Positive</th>
                        <th>Negative</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAnalyses as $analysis)
                    <tr>
                        <td>{{ Str::limit($analysis->text, 50) }}</td>
                        <td>
                            <span class="sentiment-badge sentiment-{{ $analysis->sentiment }}">
                                {{ ucfirst($analysis->sentiment) }}
                            </span>
                        </td>
                        <td><span style="color: #10b981; font-weight: 600;">{{ $analysis->positive_score }}%</span></td>
                        <td><span style="color: #dc2626; font-weight: 600;">{{ $analysis->negative_score }}%</span></td>
                        <td>{{ $analysis->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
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
    const maxSize = 4 * 1024 * 1024;
    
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
document.getElementById('sentimentForm').addEventListener('submit', function(e) {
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
