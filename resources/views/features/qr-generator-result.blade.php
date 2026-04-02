@extends('layouts.app')
@section('title', 'QR Code Generated - IntegrityScan')
@section('content')

<style>
    .result-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 30px; border-radius: 12px; margin-bottom: 28px; text-align: center; }
    .result-header h1 { margin: 0 0 6px 0; font-size: 22px; font-weight: 700; }
    .card { background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .qr-display { background: #f9fafb; padding: 36px; border-radius: 12px; text-align: center; }
    .qr-display img { max-width: 280px; border-radius: 10px; border: 4px solid #10b981; box-shadow: 0 6px 20px rgba(0,0,0,0.12); }
    .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; }
    .detail-box { background: #f9fafb; padding: 16px; border-radius: 8px; border-left: 4px solid #10b981; }
    .detail-label { font-size: 11px; color: #6b7280; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
    .detail-value { font-size: 15px; color: #1a1a1a; font-weight: 600; word-break: break-all; }
    .action-btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 11px 20px; border-radius: 8px; font-weight: 600; font-size: 13px;
        text-decoration: none; border: none; cursor: pointer; transition: all .2s;
    }
    .btn-green  { background: linear-gradient(135deg,#10b981,#059669); color: white; }
    .btn-blue   { background: linear-gradient(135deg,#3b82f6,#2563eb); color: white; }
    .btn-purple { background: linear-gradient(135deg,#8b5cf6,#7c3aed); color: white; }
    .btn-outline{ background: white; color: #10b981; border: 2px solid #10b981; }
    .btn-outline:hover { background: #f0fdf4; }
    .action-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .color-swatch { display: inline-block; width: 20px; height: 20px; border-radius: 4px; border: 1px solid #e5e5e5; vertical-align: middle; margin-right: 6px; }
    .ecc-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #d1fae5; color: #065f46; }
    @media(max-width:600px) { .action-btn { width: 100%; justify-content: center; margin-bottom: 8px; } }
</style>

<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div class="result-header">
        <h1><i class="fas fa-check-circle"></i> QR Code Generated!</h1>
        <p style="margin:0;opacity:.9;">Your customised QR code is ready</p>
    </div>

    <div class="card">
        <div class="qr-display">
            <img src="{{ $qr_code_url }}" alt="Generated QR Code" id="qrImage">
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:24px;">
            <a href="{{ $download_url }}" download="qrcode.{{ $format }}" class="action-btn btn-green">
                <i class="fas fa-download"></i> Download {{ strtoupper($format) }}
            </a>
            <button onclick="copyImage()" class="action-btn btn-blue">
                <i class="fas fa-copy"></i> Copy Image
            </button>
            <button onclick="printQR()" class="action-btn btn-outline">
                <i class="fas fa-print"></i> Print
            </button>
            @if($type === 'url')
            <a href="{{ $formatted_content }}" target="_blank" rel="noopener" class="action-btn btn-purple">
                <i class="fas fa-external-link-alt"></i> Test Link
            </a>
            @endif
        </div>
        <div id="copyMsg" style="text-align:center;color:#10b981;font-size:13px;margin-top:10px;display:none;">
            <i class="fas fa-check"></i> Copied to clipboard!
        </div>
    </div>

    <div class="card">
        <h3 style="margin:0 0 18px;font-size:16px;font-weight:700;">
            <i class="fas fa-info-circle" style="color:#10b981;margin-right:8px;"></i>QR Code Details
        </h3>
        <div class="detail-grid">
            <div class="detail-box">
                <div class="detail-label">Type</div>
                <div class="detail-value">{{ strtoupper($type) }}</div>
            </div>
            <div class="detail-box">
                <div class="detail-label">Size</div>
                <div class="detail-value">{{ $size }}×{{ $size }}px</div>
            </div>
            <div class="detail-box">
                <div class="detail-label">Format</div>
                <div class="detail-value">{{ strtoupper($format) }}</div>
            </div>
            <div class="detail-box">
                <div class="detail-label">Error Correction</div>
                <div class="detail-value">
                    <span class="ecc-badge">{{ $error_correction }}</span>
                    @php $eccNames = ['L'=>'Low 7%','M'=>'Medium 15%','Q'=>'Quartile 25%','H'=>'High 30%']; @endphp
                    <span style="font-size:12px;color:#6b7280;margin-left:4px;">{{ $eccNames[$error_correction] ?? '' }}</span>
                </div>
            </div>
            <div class="detail-box">
                <div class="detail-label">Colors</div>
                <div class="detail-value" style="font-size:13px;">
                    <span class="color-swatch" style="background:#{{ $fg_color }};"></span>#{{ strtoupper($fg_color) }}
                    <span style="color:#9ca3af;margin:0 4px;">on</span>
                    <span class="color-swatch" style="background:#{{ $bg_color }};"></span>#{{ strtoupper($bg_color) }}
                </div>
            </div>
            <div class="detail-box">
                <div class="detail-label">Quiet Zone</div>
                <div class="detail-value">{{ $margin }} module{{ $margin != 1 ? 's' : '' }}</div>
            </div>
            <div class="detail-box" style="grid-column: 1 / -1;">
                <div class="detail-label">Encoded Content</div>
                <div class="detail-value" style="font-size:12px;font-family:monospace;color:#374151;">{{ $formatted_content }}</div>
            </div>
        </div>
    </div>

    <div style="text-align:center;margin-top:8px;">
        <a href="{{ route('qr.generator') }}" class="action-btn btn-green">
            <i class="fas fa-plus"></i> Generate Another
        </a>
        <a href="{{ route('dashboard') }}" class="action-btn btn-outline" style="margin-left:10px;">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>
</div>

<script>
function printQR() {
    const w = window.open('', '_blank');
    w.document.write('<html><head><title>QR Code</title><style>body{text-align:center;padding:60px;font-family:sans-serif;}img{max-width:400px;}p{color:#666;font-size:14px;margin-top:20px;}</style></head><body>');
    w.document.write('<img src="{{ $qr_code_url }}" alt="QR Code">');
    w.document.write('<p>{{ addslashes($formatted_content) }}</p>');
    w.document.write('</body></html>');
    w.document.close();
    w.print();
}

async function copyImage() {
    try {
        const res   = await fetch('{{ $qr_code_url }}');
        const blob  = await res.blob();
        const item  = new ClipboardItem({ 'image/png': blob });
        await navigator.clipboard.write([item]);
        const msg = document.getElementById('copyMsg');
        msg.style.display = 'block';
        setTimeout(() => msg.style.display = 'none', 3000);
    } catch (e) {
        alert('Copy not supported in this browser. Please right-click the image to save.');
    }
}
</script>

@endsection
