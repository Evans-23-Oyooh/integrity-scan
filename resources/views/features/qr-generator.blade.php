@extends('layouts.app')
@section('title', 'QR Code Generator - IntegrityScan')
@section('content')

<style>
    .qr-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 30px 24px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 12px rgba(16,185,129,0.15); }
    .qr-header h1 { margin: 0 0 6px 0; font-size: 22px; font-weight: 700; }
    .qr-header p  { margin: 0; opacity: .9; font-size: 13px; }
    .card { background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 24px; }
    .form-label { display: block; margin-bottom: 8px; font-weight: 600; color: #1a1a1a; font-size: 13px; }
    .form-input, .form-select, .form-textarea {
        width: 100%; padding: 11px 14px; border: 1px solid #e5e5e5; border-radius: 8px;
        font-size: 13px; font-family: inherit; background: white; transition: border .2s;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
    }
    .form-textarea { min-height: 90px; resize: vertical; }
    .form-group { margin-bottom: 20px; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

    /* Type selector */
    .type-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); gap: 10px; margin-bottom: 4px; }
    .type-card {
        padding: 14px 8px; border-radius: 10px; text-align: center; cursor: pointer;
        border: 2px solid #e5e5e5; transition: all .2s; background: #f9fafb;
    }
    .type-card:hover { border-color: #10b981; background: #f0fdf4; }
    .type-card.active { border-color: #10b981; background: #f0fdf4; }
    .type-card i { font-size: 22px; color: #10b981; display: block; margin-bottom: 6px; }
    .type-card .lbl { font-size: 11px; font-weight: 600; color: #374151; }

    /* Live preview */
    .preview-box {
        position: sticky; top: 20px; background: #f9fafb; border-radius: 12px;
        padding: 24px; text-align: center; border: 2px dashed #e5e5e5;
    }
    .preview-box img { max-width: 220px; border-radius: 8px; border: 3px solid #10b981; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .preview-label { font-size: 12px; color: #6b7280; margin-bottom: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }

    /* Color picker */
    .color-row { display: flex; align-items: center; gap: 10px; }
    .color-row input[type=color] { width: 44px; height: 38px; border: 1px solid #e5e5e5; border-radius: 6px; cursor: pointer; padding: 2px; }
    .color-row input[type=text] { flex: 1; }

    /* ECC badges */
    .ecc-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
    .ecc-card {
        padding: 10px 6px; border-radius: 8px; text-align: center; cursor: pointer;
        border: 2px solid #e5e5e5; transition: all .2s; background: #f9fafb;
    }
    .ecc-card:hover { border-color: #10b981; }
    .ecc-card.active { border-color: #10b981; background: #f0fdf4; }
    .ecc-card .ecc-level { font-size: 18px; font-weight: 700; color: #10b981; }
    .ecc-card .ecc-name  { font-size: 10px; color: #6b7280; margin-top: 2px; }
    .ecc-card .ecc-pct   { font-size: 10px; color: #9ca3af; }

    .submit-btn {
        width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;
        font-size: 15px; transition: all .2s; margin-top: 8px;
    }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.3); }

    .dynamic-fields { display: none; }
    .dynamic-fields.active { display: block; }

    .layout { display: grid; grid-template-columns: 1fr 280px; gap: 24px; align-items: start; }
    @media(max-width: 900px) { .layout { grid-template-columns: 1fr; } .preview-box { position: static; } .grid-2,.grid-3 { grid-template-columns: 1fr; } }
    @media(max-width: 600px) { .type-grid { grid-template-columns: repeat(4, 1fr); } }
</style>

<div style="max-width: 1100px; margin: 0 auto; padding: 20px;">
    <div class="qr-header">
        <h1><i class="fas fa-qrcode" style="margin-right:10px;"></i>Advanced QR Code Generator</h1>
        <p>Create fully customised QR codes with colors, error correction, and live preview</p>
    </div>

    @if($errors->any())
    <div style="background:#fef2f2;color:#991b1b;padding:14px 18px;border-radius:8px;margin-bottom:20px;border-left:4px solid #dc2626;">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
    @endif

    <div class="layout">
        {{-- ── Left: Form ── --}}
        <div>
            <form method="POST" action="{{ route('qr.generator') }}" id="qrForm">
                @csrf

                {{-- Type selector --}}
                <div class="card">
                    <div class="form-label" style="margin-bottom:14px;">QR Code Type</div>
                    <div class="type-grid">
                        @foreach([
                            ['url','fa-link','URL'],
                            ['text','fa-font','Text'],
                            ['email','fa-envelope','Email'],
                            ['phone','fa-phone','Phone'],
                            ['sms','fa-comment-sms','SMS'],
                            ['wifi','fa-wifi','WiFi'],
                            ['vcard','fa-address-card','vCard'],
                            ['location','fa-map-marker-alt','Location'],
                            ['mpesa','fa-mobile-alt','M-Pesa'],
                            ['whatsapp','fa-whatsapp fab','WhatsApp'],
                            ['instagram','fa-instagram fab','Instagram'],
                            ['twitter','fa-twitter fab','Twitter'],
                        ] as [$val, $icon, $label])
                        <div class="type-card {{ $val === 'url' ? 'active' : '' }}" onclick="selectType('{{ $val }}', this)">
                            <i class="{{ str_contains($icon,'fab') ? 'fab fa-'.explode(' ',$icon)[0] : 'fas fa-'.$icon }}"></i>
                            <div class="lbl">{{ $label }}</div>
                        </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="type" id="typeInput" value="url">
                </div>

                {{-- Single hidden content field — populated by JS on submit --}}
                <input type="hidden" name="content" id="masterContent">

                {{-- Dynamic content fields --}}
                <div class="card">
                    <div id="url-fields" class="dynamic-fields active">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-link" style="color:#10b981;margin-right:6px;"></i>Website URL</label>
                            <input type="text" class="form-input content-input" placeholder="https://example.com" id="url-content">
                        </div>
                    </div>

                    <div id="text-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-font" style="color:#10b981;margin-right:6px;"></i>Text Content</label>
                            <textarea class="form-textarea content-input" placeholder="Enter your text here..." id="text-content"></textarea>
                        </div>
                    </div>

                    <div id="email-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-input content-input" placeholder="email@example.com" id="email-content">
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Subject (optional)</label>
                                <input type="text" name="email_subject" class="form-input" placeholder="Subject line">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Body (optional)</label>
                                <input type="text" name="email_body" class="form-input" placeholder="Message body">
                            </div>
                        </div>
                    </div>

                    <div id="phone-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-input content-input" placeholder="+254712345678" id="phone-content">
                        </div>
                    </div>

                    <div id="sms-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-input content-input" placeholder="+254712345678" id="sms-content">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pre-filled Message (optional)</label>
                            <textarea name="sms_message" class="form-textarea" placeholder="Message text..."></textarea>
                        </div>
                    </div>

                    <div id="wifi-fields" class="dynamic-fields">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Network Name (SSID)</label>
                                <input type="text" name="wifi_ssid" class="form-input" placeholder="MyWiFiNetwork" id="wifi-ssid">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Password</label>
                                <input type="text" name="wifi_password" class="form-input" placeholder="WiFi password">
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Security Type</label>
                                <select name="wifi_security" class="form-select">
                                    <option value="WPA">WPA/WPA2</option>
                                    <option value="WEP">WEP</option>
                                    <option value="nopass">None (Open)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hidden Network?</label>
                                <select name="wifi_hidden" class="form-select">
                                    <option value="false">No</option>
                                    <option value="true">Yes</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="vcard-fields" class="dynamic-fields">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="vcard_name" class="form-input" placeholder="John Doe" id="vcard-name">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Job Title</label>
                                <input type="text" name="vcard_title" class="form-input" placeholder="Software Engineer">
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="vcard_phone" class="form-input" placeholder="+254712345678">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="vcard_email" class="form-input" placeholder="john@example.com">
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Organisation</label>
                                <input type="text" name="vcard_organization" class="form-input" placeholder="Company Name">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Website</label>
                                <input type="text" name="vcard_website" class="form-input" placeholder="https://example.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <input type="text" name="vcard_address" class="form-input" placeholder="123 Main St, Nairobi">
                        </div>
                    </div>

                    <div id="location-fields" class="dynamic-fields">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Latitude</label>
                                <input type="text" name="lat" class="form-input content-input" placeholder="-1.286389" id="location-content">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Longitude</label>
                                <input type="text" name="lng" class="form-input" placeholder="36.817223" id="location-lng">
                            </div>
                        </div>
                    </div>

                    <div id="whatsapp-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label">WhatsApp Number (with country code, no +)</label>
                            <input type="tel" class="form-input content-input" placeholder="254712345678" id="whatsapp-content">
                        </div>
                    </div>

                    <div id="instagram-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label">Instagram Username</label>
                            <input type="text" class="form-input content-input" placeholder="username (without @)" id="instagram-content">
                        </div>
                    </div>

                    <div id="twitter-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label">Twitter/X Username</label>
                            <input type="text" class="form-input content-input" placeholder="username (without @)" id="twitter-content">
                        </div>
                    </div>

                    <div id="mpesa-fields" class="dynamic-fields">
                        <div class="form-group">
                            <label class="form-label">M-Pesa Business Number (Till/Paybill)</label>
                            <input type="text" class="form-input content-input" placeholder="123456" id="mpesa-till" maxlength="6">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Amount (KES) - Optional</label>
                            <input type="number" class="form-input" placeholder="1000" id="mpesa-amount" min="1" max="999999">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Reference/Description - Optional</label>
                            <input type="text" class="form-input" placeholder="Payment for services" id="mpesa-ref" maxlength="20">
                        </div>
                        <div style="background:#f0fdf4;border-left:4px solid #10b981;padding:12px;border-radius:6px;font-size:12px;color:#065f46;">
                            <strong>How it works:</strong> When scanned, users will see the M-Pesa till/paybill number and can enter the amount and PIN to complete payment.
                        </div>
                    </div>
                </div>

                {{-- Customisation --}}
                <div class="card">
                    <div style="font-weight:700;font-size:15px;margin-bottom:20px;color:#1a1a1a;">
                        <i class="fas fa-palette" style="color:#10b981;margin-right:8px;"></i>Customisation
                    </div>

                    {{-- Colors --}}
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">QR Color (Foreground)</label>
                            <div class="color-row">
                                <input type="color" id="fgColorPicker" value="#000000" oninput="syncColor('fg', this.value)">
                                <input type="text" name="fg_color" id="fgColorHex" class="form-input" value="000000" maxlength="6" placeholder="000000" oninput="syncColorFromHex('fg', this.value)">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Background Color</label>
                            <div class="color-row">
                                <input type="color" id="bgColorPicker" value="#ffffff" oninput="syncColor('bg', this.value)">
                                <input type="text" name="bg_color" id="bgColorHex" class="form-input" value="ffffff" maxlength="6" placeholder="ffffff" oninput="syncColorFromHex('bg', this.value)">
                            </div>
                        </div>
                    </div>

                    {{-- Size & Margin --}}
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Size</label>
                            <select name="size" id="sizeSelect" class="form-select" onchange="updatePreview()">
                                <option value="150">Small (150×150)</option>
                                <option value="300" selected>Medium (300×300)</option>
                                <option value="500">Large (500×500)</option>
                                <option value="800">Extra Large (800×800)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quiet Zone (Margin)</label>
                            <select name="margin" id="marginSelect" class="form-select" onchange="updatePreview()">
                                <option value="0">None</option>
                                <option value="1" selected>Small (1)</option>
                                <option value="2">Medium (2)</option>
                                <option value="4">Large (4)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Format --}}
                    <div class="form-group">
                        <label class="form-label">Output Format</label>
                        <div class="grid-3">
                            @foreach([['png','PNG Image','fa-image'],['svg','SVG Vector','fa-bezier-curve'],['eps','EPS Print','fa-print']] as [$val,$label,$icon])
                            <label style="display:flex;align-items:center;gap:8px;padding:10px 14px;border:2px solid #e5e5e5;border-radius:8px;cursor:pointer;font-size:13px;font-weight:600;transition:all .2s;" class="format-label">
                                <input type="radio" name="format" value="{{ $val }}" {{ $val==='png'?'checked':'' }} style="accent-color:#10b981;" onchange="updatePreview()">
                                <i class="fas {{ $icon }}" style="color:#10b981;"></i> {{ $label }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Error Correction --}}
                    <div class="form-group">
                        <label class="form-label">Error Correction Level
                            <span style="font-weight:400;color:#6b7280;font-size:12px;"> — Higher = more damage resistant but denser QR</span>
                        </label>
                        <div class="ecc-grid">
                            @foreach([['L','Low','7%'],['M','Medium','15%'],['Q','Quartile','25%'],['H','High','30%']] as [$val,$name,$pct])
                            <div class="ecc-card {{ $val==='M'?'active':'' }}" onclick="selectEcc('{{ $val }}', this)">
                                <div class="ecc-level">{{ $val }}</div>
                                <div class="ecc-name">{{ $name }}</div>
                                <div class="ecc-pct">{{ $pct }} recovery</div>
                            </div>
                            @endforeach
                        </div>
                        <input type="hidden" name="error_correction" id="eccInput" value="M">
                    </div>

                    {{-- Color presets --}}
                    <div class="form-group">
                        <label class="form-label">Color Presets</label>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;">
                            @foreach([
                                ['000000','ffffff','Classic'],
                                ['1d4ed8','ffffff','Blue'],
                                ['dc2626','ffffff','Red'],
                                ['059669','ffffff','Green'],
                                ['7c3aed','ffffff','Purple'],
                                ['d97706','ffffff','Amber'],
                                ['0f172a','f8fafc','Dark'],
                                ['ffffff','000000','Inverted'],
                            ] as [$fg,$bg,$name])
                            <button type="button" onclick="applyPreset('{{ $fg }}','{{ $bg }}')"
                                style="padding:6px 12px;border-radius:6px;border:2px solid #e5e5e5;cursor:pointer;font-size:12px;font-weight:600;background:#{{ $bg }};color:#{{ $fg }};transition:all .2s;"
                                onmouseover="this.style.borderColor='#10b981'" onmouseout="this.style.borderColor='#e5e5e5'">
                                {{ $name }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-qrcode" style="margin-right:8px;"></i>Generate QR Code
                </button>
            </form>
        </div>

        {{-- ── Right: Live Preview ── --}}
        <div>
            <div class="preview-box">
                <div class="preview-label"><i class="fas fa-eye" style="margin-right:4px;"></i>Live Preview</div>
                <img id="previewImg" src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=https://integrityscan.com&color=000000&bgcolor=ffffff&ecc=M&margin=1" alt="QR Preview">
                <div style="margin-top:12px;font-size:12px;color:#9ca3af;">Updates as you type</div>
            </div>
        </div>
    </div>
</div>

<script>
let previewTimer = null;
let currentType  = 'url';

// Refresh CSRF token every 5 minutes
setInterval(function() {
    fetch('{{ route("csrf-token") }}')
        .then(response => response.json())
        .then(data => {
            document.querySelector('input[name="_token"]').value = data.token;
        })
        .catch(err => console.error('CSRF refresh failed:', err));
}, 5 * 60 * 1000);

function selectType(type, el) {
    currentType = type;
    document.querySelectorAll('.type-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('typeInput').value = type;
    document.querySelectorAll('.dynamic-fields').forEach(f => f.classList.remove('active'));
    const fields = document.getElementById(type + '-fields');
    if (fields) fields.classList.add('active');
    updatePreview();
}

function selectEcc(val, el) {
    document.querySelectorAll('.ecc-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('eccInput').value = val;
    updatePreview();
}

function syncColor(type, hex) {
    hex = hex.replace('#', '');
    if (type === 'fg') document.getElementById('fgColorHex').value = hex;
    else               document.getElementById('bgColorHex').value = hex;
    updatePreview();
}

function syncColorFromHex(type, hex) {
    hex = hex.replace('#', '');
    if (hex.length === 6) {
        if (type === 'fg') document.getElementById('fgColorPicker').value = '#' + hex;
        else               document.getElementById('bgColorPicker').value = '#' + hex;
        updatePreview();
    }
}

function applyPreset(fg, bg) {
    document.getElementById('fgColorPicker').value = '#' + fg;
    document.getElementById('bgColorPicker').value = '#' + bg;
    document.getElementById('fgColorHex').value = fg;
    document.getElementById('bgColorHex').value = bg;
    updatePreview();
}

// Get the visible content value for the current type
function getActiveContent() {
    switch (currentType) {
        case 'wifi':
            return document.getElementById('wifi-ssid')?.value.trim() || 'wifi';
        case 'vcard':
            return document.getElementById('vcard-name')?.value.trim() || 'vcard';
        case 'location': {
            const lat = document.getElementById('location-content')?.value.trim();
            const lng = document.getElementById('location-lng')?.value.trim();
            return (lat && lng) ? lat + ',' + lng : (lat || 'location');
        }
        case 'mpesa': {
            const till = document.getElementById('mpesa-till')?.value.trim();
            const amount = document.getElementById('mpesa-amount')?.value.trim();
            const ref = document.getElementById('mpesa-ref')?.value.trim();
            if (!till) return 'mpesa';
            let mpesaCode = till;
            if (amount) mpesaCode += '|' + amount;
            if (ref) mpesaCode += '|' + ref;
            return mpesaCode;
        }
        default: {
            const el = document.querySelector('#' + currentType + '-fields .content-input');
            return el ? el.value.trim() : '';
        }
    }
}

// Populate masterContent hidden field before submit
document.getElementById('qrForm').addEventListener('submit', function(e) {
    const type = currentType;
    let value  = '';

    switch (type) {
        case 'wifi':
            value = document.getElementById('wifi-ssid')?.value.trim() || 'wifi';
            break;
        case 'vcard':
            value = document.getElementById('vcard-name')?.value.trim() || 'vcard';
            break;
        case 'location': {
            const lat = document.getElementById('location-content')?.value.trim();
            const lng = document.getElementById('location-lng')?.value.trim();
            value = (lat && lng) ? lat + ',' + lng : lat || '';
            break;
        }
        case 'mpesa': {
            const till = document.getElementById('mpesa-till')?.value.trim();
            if (!till) {
                e.preventDefault();
                alert('Please enter M-Pesa till/paybill number.');
                return;
            }
            const amount = document.getElementById('mpesa-amount')?.value.trim();
            const ref = document.getElementById('mpesa-ref')?.value.trim();
            value = till;
            if (amount) value += '|' + amount;
            if (ref) value += '|' + ref;
            break;
        }
        default: {
            const el = document.querySelector('#' + type + '-fields .content-input');
            value = el ? el.value.trim() : '';
        }
    }

    if (!value) {
        e.preventDefault();
        alert('Please fill in the required field for the selected QR type.');
        return;
    }

    document.getElementById('masterContent').value = value;
});

function updatePreview() {
    clearTimeout(previewTimer);
    previewTimer = setTimeout(() => {
        const content = getActiveContent() || 'https://integrityscan.com';
        const fg      = document.getElementById('fgColorHex').value || '000000';
        const bg      = document.getElementById('bgColorHex').value || 'ffffff';
        const ecc     = document.getElementById('eccInput').value || 'M';
        const margin  = document.getElementById('marginSelect').value || '1';

        const params = new URLSearchParams({
            size: '220x220', data: content,
            color: fg, bgcolor: bg,
            ecc: ecc, margin: margin, format: 'png',
        });
        document.getElementById('previewImg').src =
            'https://api.qrserver.com/v1/create-qr-code/?' + params.toString();
    }, 600);
}

// Attach input listeners
document.querySelectorAll('.form-input, .form-textarea, .form-select').forEach(el => {
    el.addEventListener('input', updatePreview);
    el.addEventListener('change', updatePreview);
});
</script>

@endsection
