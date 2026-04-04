@extends('layouts.app')
@section('title', 'Text Statistics - IntegrityScan')
@section('content')

<style>
    .stats-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    .stats-header h1 { margin: 0 0 8px 0; font-size: 20px; font-weight: 700; }
    .stats-header p { margin: 0; opacity: 0.95; font-size: 13px; }
    .form-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .form-group { margin-bottom: 28px; }
    .form-label { display: block; margin-bottom: 12px; font-weight: 600; color: #1a1a1a; font-size: 13px; }
    .form-textarea { width: 100%; padding: 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; min-height: 250px; resize: vertical; font-family: 'Segoe UI', sans-serif; }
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
</style>

<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div class="stats-header">
        <h1><i class="fas fa-chart-line" style="margin-right: 12px;"></i>Text Statistics</h1>
        <p>Comprehensive analysis of your text including readability scores and metrics</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="form-card">
        <div class="info-box">
            <h4><i class="fas fa-info-circle"></i> What You'll Get</h4>
            <ul>
                <li><strong>Basic Metrics:</strong> Word count, character count, sentences, paragraphs</li>
                <li><strong>Readability Scores:</strong> Flesch Reading Ease, Flesch-Kincaid Grade, Gunning Fog</li>
                <li><strong>Advanced Analysis:</strong> Lexical diversity, syllable count, complex words</li>
                <li><strong>Time Estimates:</strong> Reading time and speaking time</li>
                <li><strong>Word Analysis:</strong> Most common words, longest/shortest words</li>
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

        <form method="POST" action="{{ route('text.statistics') }}" enctype="multipart/form-data">
            @csrf

            <div id="text" style="display: block;">
                <div class="form-group">
                    <label class="form-label">Enter Text to Analyze</label>
                    <textarea name="text" id="textDisplay" class="form-textarea" placeholder="Paste your text here for comprehensive statistical analysis..."></textarea>
                </div>
            </div>

            <div id="file" style="display: none;">
                <div class="form-group">
                    <div class="upload-area" onclick="document.getElementById('fileInput').click();">
                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                        <h5 class="upload-title">Click to upload document</h5>
                        <p class="upload-hint">TXT or PDF (Max 4MB)</p>
                    </div>
                    <input type="file" id="fileInput" name="document" accept=".txt,.pdf" style="display:none;">
                    <div id="fileName" class="file-success">
                        <i class="fas fa-check-circle"></i> <span id="fileNameText"></span>
                    </div>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-calculator" style="margin-right: 8px;"></i>Calculate Statistics
            </button>
        </form>
    </div>

    @if(isset($recentStats) && $recentStats->count() > 0)
    <div class="form-card">
        <h3 style="margin: 0 0 20px 0; font-size: 16px; color: #1a1a1a;">
            <i class="fas fa-history" style="color: #10b981;"></i> Recent Analyses
        </h3>
        <div style="overflow-x: auto;">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Text</th>
                        <th>Words</th>
                        <th>Sentences</th>
                        <th>Reading Time</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentStats as $stat)
                    <tr>
                        <td>{{ Str::limit($stat->text, 50) }}</td>
                        <td><span style="color: #10b981; font-weight: 600;">{{ number_format($stat->word_count) }}</span></td>
                        <td>{{ $stat->sentence_count }}</td>
                        <td>{{ $stat->reading_time }} min</td>
                        <td>{{ $stat->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<script>
function switchTab(tab) {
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

document.getElementById('fileInput').addEventListener('change', function() {
    if (this.files.length > 0) {
        const file = this.files[0];
        const maxSize = 4 * 1024 * 1024;
        
        if (file.size > maxSize) {
            alert('File size must not exceed 4MB');
            this.value = '';
            document.getElementById('fileName').style.display = 'none';
            return;
        }
        
        const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        document.getElementById('fileNameText').textContent = file.name + ' (' + sizeInMB + ' MB)';
        document.getElementById('fileName').style.display = 'block';
    }
});
</script>

@endsection
