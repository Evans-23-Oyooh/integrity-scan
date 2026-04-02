@extends('layouts.app')
@section('title', 'Document Converter - IntegrityScan')
@section('content')
<style>
    .tool-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px; }
    .tool-header h1 { margin: 0 0 6px 0; font-size: 20px; font-weight: 700; }
    .tool-header p { margin: 0; opacity: 0.9; font-size: 13px; }
    .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .form-label { font-weight: 600; font-size: 13px; color: #1a1a1a; margin-bottom: 8px; display: block; }
    .form-control { width: 100%; padding: 10px 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; }
    .form-control:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
    .btn-convert { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 13px 32px; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; width: 100%; transition: all 0.2s; }
    .btn-convert:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.35); }
    .btn-convert:disabled { opacity: 0.6; transform: none; cursor: not-allowed; }
    .upload-area { border: 2px dashed #10b981; border-radius: 10px; padding: 32px; text-align: center; background: #f0fdf4; cursor: pointer; transition: all 0.2s; }
    .upload-area:hover { background: #dcfce7; }

    /* Category tabs */
    .cat-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
    .cat-tab { padding: 8px 16px; border-radius: 20px; border: 2px solid #e5e5e5; background: white; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; color: #555; }
    .cat-tab:hover { border-color: #10b981; color: #10b981; }
    .cat-tab.active { border-color: #10b981; background: #10b981; color: white; }

    /* Conversion cards */
    .conv-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .conv-card { border: 2px solid #e5e5e5; border-radius: 10px; padding: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 12px; }
    .conv-card:hover { border-color: #10b981; background: #f0fdf4; }
    .conv-card.selected { border-color: #10b981; background: #f0fdf4; }
    .conv-card .icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .conv-card .title { font-weight: 700; font-size: 12px; color: #1a1a1a; }
    .conv-card .desc { font-size: 11px; color: #888; margin-top: 2px; }

    .cat-panel { display: none; }
    .cat-panel.active { display: block; }

    .selected-badge { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background: #f0fdf4; border-radius: 8px; font-size: 13px; color: #059669; font-weight: 600; margin-bottom: 16px; }
    .info-row { display: flex; align-items: center; gap: 10px; padding: 9px 12px; background: #f9fafb; border-radius: 8px; margin-bottom: 6px; font-size: 12px; color: #555; }
    .info-row i { color: #10b981; width: 16px; }
    .ai-card { border: 2px solid #e5e5e5; border-radius: 10px; padding: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 12px; }
    .ai-card:hover { border-color: #10b981; background: #f0fdf4; }
    @media(max-width:768px) { .conv-grid { grid-template-columns: 1fr; } .layout-grid { grid-template-columns: 1fr !important; } }
</style>

<div style="max-width: 1100px; margin: 0 auto; padding: 20px;">
    <div class="tool-header">
        <h1><i class="fas fa-file-export" style="margin-right: 10px;"></i>Advanced Document Converter</h1>
        <p>9 conversion categories · 17+ format conversions · PDF, Word, Excel, HTML, Markdown, Images & AI tools</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show">{{ session('info') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;" class="layout-grid">

        {{-- LEFT: Category + Conversion picker --}}
        <div>
            <div class="card">
                <div style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px;">Select Category</div>

                <div class="cat-tabs">
                    <button class="cat-tab active" onclick="showCat('text', this)">📄 Text Docs</button>
                    <button class="cat-tab" onclick="showCat('pdf', this)">📕 PDF</button>
                    <button class="cat-tab" onclick="showCat('spreadsheet', this)">📊 Spreadsheet</button>
                    <button class="cat-tab" onclick="showCat('web', this)">🌐 Web / HTML</button>
                    <button class="cat-tab" onclick="showCat('image', this)">🖼️ Image</button>
                    <button class="cat-tab" onclick="showCat('markdown', this)">📝 Markdown</button>
                    <button class="cat-tab" onclick="showCat('ai', this)">🧠 AI Smart</button>
                </div>

                {{-- 1. Text Documents --}}
                <div id="cat-text" class="cat-panel active">
                    <div class="conv-grid">
                        <div class="conv-card selected" onclick="selectConv('docx-to-pdf','DOCX → PDF','.docx','Word document to PDF',this)">
                            <div class="icon" style="background:#d1fae5;color:#059669;"><i class="fas fa-file-word"></i></div>
                            <div><div class="title">DOCX → PDF</div><div class="desc">Word to PDF</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('docx-to-txt','DOCX → TXT','.docx','Extract plain text from Word',this)">
                            <div class="icon" style="background:#f3f4f6;color:#374151;"><i class="fas fa-file-alt"></i></div>
                            <div><div class="title">DOCX → TXT</div><div class="desc">Extract plain text</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('docx-to-html','DOCX → HTML','.docx','Word document to webpage',this)">
                            <div class="icon" style="background:#d1fae5;color:#059669;"><i class="fas fa-file-code"></i></div>
                            <div><div class="title">DOCX → HTML</div><div class="desc">Word to webpage</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('txt-to-docx','TXT → DOCX','.txt','Plain text to Word document',this)">
                            <div class="icon" style="background:#d1fae5;color:#059669;"><i class="fas fa-file-word"></i></div>
                            <div><div class="title">TXT → DOCX</div><div class="desc">Text to Word</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('txt-to-pdf','TXT → PDF','.txt','Plain text to PDF',this)">
                            <div class="icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-file-pdf"></i></div>
                            <div><div class="title">TXT → PDF</div><div class="desc">Text to PDF</div></div>
                        </div>
                    </div>
                </div>

                {{-- 2. PDF --}}
                <div id="cat-pdf" class="cat-panel">
                    <div class="conv-grid">
                        <div class="conv-card" onclick="selectConv('pdf-to-txt','PDF → TXT','.pdf','Extract text from PDF',this)">
                            <div class="icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-file-pdf"></i></div>
                            <div><div class="title">PDF → TXT</div><div class="desc">Extract text content</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('pdf-to-html','PDF → HTML','.pdf','PDF pages to HTML',this)">
                            <div class="icon" style="background:#d1fae5;color:#059669;"><i class="fas fa-file-code"></i></div>
                            <div><div class="title">PDF → HTML</div><div class="desc">PDF to webpage</div></div>
                        </div>
                    </div>
                    <div style="margin-top:12px; padding:12px; background:#fef3c7; border-radius:8px; font-size:12px; color:#92400e;">
                        <i class="fas fa-info-circle"></i> PDF → Word conversion requires the source PDF to have selectable text (not scanned images).
                    </div>
                </div>

                {{-- 3. Spreadsheet --}}
                <div id="cat-spreadsheet" class="cat-panel">
                    <div class="conv-grid">
                        <div class="conv-card" onclick="selectConv('xlsx-to-csv','XLSX → CSV','.xlsx,.xls','Excel to CSV data',this)">
                            <div class="icon" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-file-excel"></i></div>
                            <div><div class="title">XLSX → CSV</div><div class="desc">Excel to CSV</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('xlsx-to-pdf','XLSX → PDF','.xlsx,.xls','Excel spreadsheet to PDF',this)">
                            <div class="icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-file-pdf"></i></div>
                            <div><div class="title">XLSX → PDF</div><div class="desc">Excel to PDF</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('xlsx-to-html','XLSX → HTML','.xlsx,.xls','Excel table to HTML',this)">
                            <div class="icon" style="background:#d1fae5;color:#059669;"><i class="fas fa-table"></i></div>
                            <div><div class="title">XLSX → HTML</div><div class="desc">Excel to HTML table</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('csv-to-xlsx','CSV → XLSX','.csv','CSV data to Excel',this)">
                            <div class="icon" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-file-csv"></i></div>
                            <div><div class="title">CSV → XLSX</div><div class="desc">CSV to Excel</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('csv-to-pdf','CSV → PDF','.csv','CSV data to PDF table',this)">
                            <div class="icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-file-pdf"></i></div>
                            <div><div class="title">CSV → PDF</div><div class="desc">CSV to PDF table</div></div>
                        </div>
                    </div>
                </div>

                {{-- 4. Web / HTML --}}
                <div id="cat-web" class="cat-panel">
                    <div class="conv-grid">
                        <div class="conv-card" onclick="selectConv('html-to-pdf','HTML → PDF','.html,.htm','Webpage to PDF document',this)">
                            <div class="icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-file-pdf"></i></div>
                            <div><div class="title">HTML → PDF</div><div class="desc">Webpage to PDF</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('html-to-txt','HTML → TXT','.html,.htm','Strip HTML tags to plain text',this)">
                            <div class="icon" style="background:#f3f4f6;color:#374151;"><i class="fas fa-file-alt"></i></div>
                            <div><div class="title">HTML → TXT</div><div class="desc">Strip tags to text</div></div>
                        </div>
                    </div>
                </div>

                {{-- 5. Image --}}
                <div id="cat-image" class="cat-panel">
                    <div class="conv-grid">
                        <div class="conv-card" onclick="selectConv('img-to-txt','Image → TXT','.jpg,.jpeg,.png,.gif,.bmp,.webp','Extract metadata & image info',this)">
                            <div class="icon" style="background:#fef3c7;color:#d97706;"><i class="fas fa-image"></i></div>
                            <div><div class="title">Image → TXT</div><div class="desc">Metadata & EXIF extraction</div></div>
                        </div>
                    </div>
                    <div style="margin-top:12px; padding:12px; background:#f0fdf4; border-radius:8px; font-size:12px; color:#166534;">
                        <i class="fas fa-robot"></i> <strong>Full OCR</strong> (reading text inside images) is available via the <a href="{{ route('stt.index') }}" style="color:#059669;">Speech to Text</a> tool for audio, or use the AI Detection tool for document analysis.
                    </div>
                </div>

                {{-- 6. Markdown --}}
                <div id="cat-markdown" class="cat-panel">
                    <div class="conv-grid">
                        <div class="conv-card" onclick="selectConv('md-to-html','Markdown → HTML','.md,.markdown','Markdown to HTML webpage',this)">
                            <div class="icon" style="background:#d1fae5;color:#059669;"><i class="fab fa-markdown"></i></div>
                            <div><div class="title">MD → HTML</div><div class="desc">Markdown to webpage</div></div>
                        </div>
                        <div class="conv-card" onclick="selectConv('md-to-pdf','Markdown → PDF','.md,.markdown','Markdown to PDF document',this)">
                            <div class="icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-file-pdf"></i></div>
                            <div><div class="title">MD → PDF</div><div class="desc">Markdown to PDF</div></div>
                        </div>
                    </div>
                </div>

                {{-- 7. AI Smart --}}
                <div id="cat-ai" class="cat-panel">
                    <p style="font-size:13px; color:#666; margin-bottom:16px;">These use the AI-powered tools already built into IntegrityScan:</p>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <a href="{{ route('text.summary') }}" class="ai-card" style="text-decoration:none; color:inherit;">
                            <div class="icon" style="background:#d1fae5;color:#059669; width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;"><i class="fas fa-compress-alt"></i></div>
                            <div><div class="title" style="font-weight:700;font-size:13px;">Text → Summary</div><div class="desc" style="font-size:12px;color:#888;">AI-powered text summarization</div></div>
                            <i class="fas fa-arrow-right" style="margin-left:auto; color:#10b981;"></i>
                        </a>
                        <a href="{{ route('plagiarism.removal') }}" class="ai-card" style="text-decoration:none; color:inherit;">
                            <div class="icon" style="background:#fef3c7;color:#d97706; width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;"><i class="fas fa-magic"></i></div>
                            <div><div class="title" style="font-weight:700;font-size:13px;">Text → Paraphrased</div><div class="desc" style="font-size:12px;color:#888;">Rewrite & humanize content</div></div>
                            <i class="fas fa-arrow-right" style="margin-left:auto; color:#d97706;"></i>
                        </a>
                        <a href="{{ route('sentiment.analysis') }}" class="ai-card" style="text-decoration:none; color:inherit;">
                            <div class="icon" style="background:#d1fae5;color:#059669; width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;"><i class="fas fa-smile"></i></div>
                            <div><div class="title" style="font-weight:700;font-size:13px;">Text → Sentiment</div><div class="desc" style="font-size:12px;color:#888;">Analyze tone & emotion</div></div>
                            <i class="fas fa-arrow-right" style="margin-left:auto; color:#10b981;"></i>
                        </a>
                        <a href="{{ route('ai.detection') }}" class="ai-card" style="text-decoration:none; color:inherit;">
                            <div class="icon" style="background:#d1fae5;color:#059669; width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;"><i class="fas fa-robot"></i></div>
                            <div><div class="title" style="font-weight:700;font-size:13px;">Text → AI Analysis</div><div class="desc" style="font-size:12px;color:#888;">Detect AI-generated content</div></div>
                            <i class="fas fa-arrow-right" style="margin-left:auto; color:#10b981;"></i>
                        </a>
                        <a href="{{ route('text.tts') }}" class="ai-card" style="text-decoration:none; color:inherit;">
                            <div class="icon" style="background:#d1fae5;color:#059669; width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;"><i class="fas fa-volume-up"></i></div>
                            <div><div class="title" style="font-weight:700;font-size:13px;">Text → Speech</div><div class="desc" style="font-size:12px;color:#888;">Convert text to audio</div></div>
                            <i class="fas fa-arrow-right" style="margin-left:auto; color:#10b981;"></i>
                        </a>
                        <a href="{{ route('stt.index') }}" class="ai-card" style="text-decoration:none; color:inherit;">
                            <div class="icon" style="background:#d1fae5;color:#059669; width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;"><i class="fas fa-microphone"></i></div>
                            <div><div class="title" style="font-weight:700;font-size:13px;">Speech → Text</div><div class="desc" style="font-size:12px;color:#888;">Transcribe audio to text</div></div>
                            <i class="fas fa-arrow-right" style="margin-left:auto; color:#10b981;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Upload + Convert --}}
        <div>
            <div class="card">
                <div style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px;">Upload & Convert</div>

                <div id="selectedBadge" class="selected-badge">
                    <i class="fas fa-file-word"></i> DOCX → PDF
                </div>

                <div class="upload-area" id="uploadArea" onclick="document.getElementById('docInput').click()">
                    <i class="fas fa-file-upload" style="font-size: 32px; color: #10b981; margin-bottom: 10px; display: block;"></i>
                    <div style="font-weight: 600; font-size: 14px; color: #1a1a1a;">Click or drag & drop</div>
                    <div style="font-size: 12px; color: #666; margin-top: 6px;" id="acceptHint">Accepts: .docx files</div>
                </div>
                <input type="file" id="docInput" accept=".docx" style="display:none;">

                <div id="fileInfo" style="display:none; margin-top: 12px; padding: 10px 14px; background: #f0fdf4; border-radius: 8px; font-size: 13px; color: #059669;">
                    <i class="fas fa-check-circle"></i> <span id="fileName"></span>
                </div>

                <button type="button" id="convertBtn" class="btn-convert" style="margin-top: 16px;" onclick="submitConversion()">
                    <i class="fas fa-exchange-alt" style="margin-right: 8px;"></i>Convert Now
                </button>
            </div>

            <div class="card">
                <div style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">How It Works</div>
                <div class="info-row"><i class="fas fa-th-large"></i> Pick a category above</div>
                <div class="info-row"><i class="fas fa-mouse-pointer"></i> Select the conversion type</div>
                <div class="info-row"><i class="fas fa-upload"></i> Upload your file</div>
                <div class="info-row"><i class="fas fa-download"></i> File downloads instantly</div>
                <div style="margin-top: 12px; padding: 12px; background: #f0fdf4; border-radius: 8px; font-size: 12px; color: #166534;">
                    <i class="fas fa-shield-alt"></i> Files are processed in memory and <strong>never stored</strong> on our servers.
                </div>
            </div>

            <div class="card">
                <div style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Supported Formats</div>
                @php
                $badges = [
                    ['PDF','#fee2e2','#dc2626'], ['DOCX','#d1fae5','#059669'], ['TXT','#f3f4f6','#374151'],
                    ['HTML','#d1fae5','#059669'], ['XLSX','#dcfce7','#16a34a'], ['CSV','#dcfce7','#16a34a'],
                    ['Markdown','#fef3c7','#d97706'], ['JPG/PNG','#fef3c7','#d97706'],
                ];
                @endphp
                @foreach($badges as $b)
                    <span style="display:inline-block; background:{{ $b[1] }}; color:{{ $b[2] }}; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; margin:3px;">{{ $b[0] }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>

<form id="hiddenForm" method="POST" action="{{ route('document.convert') }}" enctype="multipart/form-data" style="display:none;">
    @csrf
    <input type="hidden" name="conversion" id="hConversion" value="docx-to-pdf">
    <input type="file" name="document" id="hDocument">
</form>

@section('scripts')
<script>
let selectedConversion = 'docx-to-pdf';
let selectedAccept     = '.docx';

function showCat(cat, btn) {
    document.querySelectorAll('.cat-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
    document.getElementById('cat-' + cat).classList.add('active');
    btn.classList.add('active');
}

function selectConv(value, label, accept, desc, el) {
    document.querySelectorAll('.conv-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    selectedConversion = value;
    selectedAccept     = accept;
    document.getElementById('docInput').accept = accept;
    document.getElementById('acceptHint').textContent = 'Accepts: ' + accept + ' files';
    document.getElementById('selectedBadge').innerHTML = label;
    document.getElementById('docInput').value = '';
    document.getElementById('fileInfo').style.display = 'none';
}

document.getElementById('docInput').addEventListener('change', function() {
    if (!this.files.length) return;
    const file = this.files[0];
    document.getElementById('fileName').textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
    document.getElementById('fileInfo').style.display = 'block';
});

const uploadArea = document.getElementById('uploadArea');
uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.style.background = '#dcfce7'; });
uploadArea.addEventListener('dragleave', () => uploadArea.style.background = '#f0fdf4');
uploadArea.addEventListener('drop', e => {
    e.preventDefault();
    uploadArea.style.background = '#f0fdf4';
    document.getElementById('docInput').files = e.dataTransfer.files;
    document.getElementById('docInput').dispatchEvent(new Event('change'));
});

function submitConversion() {
    const docInput = document.getElementById('docInput');
    if (!docInput.files.length) { alert('Please upload a file first.'); return; }

    const dt = new DataTransfer();
    dt.items.add(docInput.files[0]);
    document.getElementById('hDocument').files = dt.files;
    document.getElementById('hConversion').value = selectedConversion;

    const btn = document.getElementById('convertBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:8px;"></i>Converting...';

    document.getElementById('hiddenForm').submit();

    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-exchange-alt" style="margin-right:8px;"></i>Convert Now';
    }, 6000);
}
</script>
@endsection
@endsection
