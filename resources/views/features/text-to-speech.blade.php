@extends('layouts.app')
@section('title', 'Text to Speech - IntegrityScan')
@section('content')

<style>
    .tts-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    .tts-header h1 { margin: 0 0 8px 0; font-size: 20px; font-weight: 700; }
    .tts-header p { margin: 0; opacity: 0.95; font-size: 13px; }
    .form-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .form-group { margin-bottom: 28px; }
    .form-label { display: block; margin-bottom: 12px; font-weight: 600; color: #1a1a1a; font-size: 13px; }
    .form-textarea { width: 100%; padding: 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; min-height: 200px; resize: vertical; font-family: 'Segoe UI', sans-serif; }
    .form-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .form-select { width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; background: white; cursor: pointer; }
    .form-select:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .form-range { width: 100%; height: 6px; border-radius: 3px; background: #e5e5e5; outline: none; }
    .form-range::-webkit-slider-thumb { width: 20px; height: 20px; border-radius: 50%; background: #10b981; cursor: pointer; }
    .form-range::-moz-range-thumb { width: 20px; height: 20px; border-radius: 50%; background: #10b981; cursor: pointer; border: none; }
    .control-btn {
        padding: 14px 28px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s;
        margin-right: 10px;
        margin-bottom: 10px;
    }
    .btn-play { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .btn-play:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3); }
    .btn-pause { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
    .btn-stop { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: white; }
    .btn-download { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; }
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
    .status-box {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 20px;
        display: none;
    }
    .status-box.active { display: block; }
    .status-icon { font-size: 48px; color: #10b981; margin-bottom: 10px; }
    .status-text { font-size: 16px; color: #1a1a1a; font-weight: 600; }
    .range-value { display: inline-block; min-width: 40px; text-align: right; color: #10b981; font-weight: 600; }
    .alert-warning {
        background: #fffbeb;
        border-left: 4px solid #f59e0b;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        color: #92400e;
        font-size: 13px;
    }
</style>

<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div class="tts-header">
        <h1><i class="fas fa-volume-up" style="margin-right: 12px;"></i>Text to Speech</h1>
        <p>Convert your text into natural-sounding speech with customizable voice options</p>
    </div>

    <div class="alert-warning" id="browserWarning" style="display: none;">
        <i class="fas fa-exclamation-triangle"></i> <strong>Browser Not Supported:</strong> Your browser doesn't support the Web Speech API. Please use Chrome, Edge, or Safari.
    </div>

    <div class="form-card">
        <div class="info-box">
            <h4><i class="fas fa-info-circle"></i> Features</h4>
            <ul>
                <li><strong>Multiple Voices:</strong> Choose from various languages and accents</li>
                <li><strong>Speed Control:</strong> Adjust speaking rate from 0.5x to 2x</li>
                <li><strong>Pitch Control:</strong> Modify voice pitch for different effects</li>
                <li><strong>Volume Control:</strong> Set audio output level</li>
                <li><strong>Real-time Playback:</strong> Instant audio generation in your browser</li>
            </ul>
        </div>

        <div class="form-group">
            <label class="form-label">Enter Text to Convert</label>
            <textarea id="textInput" class="form-textarea" placeholder="Type or paste your text here..."></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Select Voice</label>
            <select id="voiceSelect" class="form-select">
                <option value="">Loading voices...</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Speed: <span class="range-value" id="speedValue">1.0</span>x</label>
            <input type="range" id="speedRange" class="form-range" min="0.5" max="2" step="0.1" value="1">
        </div>

        <div class="form-group">
            <label class="form-label">Pitch: <span class="range-value" id="pitchValue">1.0</span></label>
            <input type="range" id="pitchRange" class="form-range" min="0.5" max="2" step="0.1" value="1">
        </div>

        <div class="form-group">
            <label class="form-label">Volume: <span class="range-value" id="volumeValue">100</span>%</label>
            <input type="range" id="volumeRange" class="form-range" min="0" max="100" step="1" value="100">
        </div>

        <div class="status-box" id="statusBox">
            <div class="status-icon" id="statusIcon">
                <i class="fas fa-play-circle"></i>
            </div>
            <div class="status-text" id="statusText">Ready to play</div>
        </div>

        <div style="text-align: center;">
            <button class="control-btn btn-play" id="playBtn" onclick="playText()">
                <i class="fas fa-play"></i> Play
            </button>
            <button class="control-btn btn-pause" id="pauseBtn" onclick="pauseText()" disabled>
                <i class="fas fa-pause"></i> Pause
            </button>
            <button class="control-btn btn-stop" id="stopBtn" onclick="stopText()" disabled>
                <i class="fas fa-stop"></i> Stop
            </button>
            <button class="control-btn btn-download" id="downloadBtn" onclick="downloadAudio()">
                <i class="fas fa-download"></i> Download
            </button>
        </div>
    </div>

    <div class="form-card">
        <h3 style="margin: 0 0 15px 0; font-size: 16px; color: #1a1a1a;">
            <i class="fas fa-lightbulb" style="color: #10b981;"></i> Tips for Best Results
        </h3>
        <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #666; line-height: 1.8;">
            <li>Use proper punctuation for natural pauses and intonation</li>
            <li>Break long texts into shorter paragraphs for better pacing</li>
            <li>Experiment with different voices to find the best match</li>
            <li>Adjust speed for better comprehension or faster playback</li>
            <li>Use headphones for better audio quality</li>
        </ul>
    </div>
</div>

<script>
let synth = window.speechSynthesis;
let utterance = null;
let voices = [];
let audioContext = null;
let audioDestination = null;
let mediaRecorder = null;
let audioChunks = [];

// Check browser support
if (!('speechSynthesis' in window)) {
    document.getElementById('browserWarning').style.display = 'block';
    document.getElementById('playBtn').disabled = true;
}

// Load voices
function loadVoices() {
    voices = synth.getVoices();
    const voiceSelect = document.getElementById('voiceSelect');
    voiceSelect.innerHTML = '';
    
    if (voices.length === 0) {
        voiceSelect.innerHTML = '<option value="">No voices available</option>';
        return;
    }
    
    voices.forEach((voice, index) => {
        const option = document.createElement('option');
        option.value = index;
        option.textContent = `${voice.name} (${voice.lang})`;
        if (voice.default) {
            option.selected = true;
        }
        voiceSelect.appendChild(option);
    });
}

// Load voices on page load and when they change
loadVoices();
if (speechSynthesis.onvoiceschanged !== undefined) {
    speechSynthesis.onvoiceschanged = loadVoices;
}

// Update range values
document.getElementById('speedRange').addEventListener('input', function() {
    document.getElementById('speedValue').textContent = this.value;
});

document.getElementById('pitchRange').addEventListener('input', function() {
    document.getElementById('pitchValue').textContent = this.value;
});

document.getElementById('volumeRange').addEventListener('input', function() {
    document.getElementById('volumeValue').textContent = this.value;
});

function playText() {
    const text = document.getElementById('textInput').value;
    
    if (!text.trim()) {
        alert('Please enter some text to convert to speech.');
        return;
    }
    
    // Stop any ongoing speech
    synth.cancel();
    
    // Create new utterance
    utterance = new SpeechSynthesisUtterance(text);
    
    // Set voice
    const voiceIndex = document.getElementById('voiceSelect').value;
    if (voiceIndex && voices[voiceIndex]) {
        utterance.voice = voices[voiceIndex];
    }
    
    // Set parameters
    utterance.rate = parseFloat(document.getElementById('speedRange').value);
    utterance.pitch = parseFloat(document.getElementById('pitchRange').value);
    utterance.volume = parseFloat(document.getElementById('volumeRange').value) / 100;
    
    // Event handlers
    utterance.onstart = function() {
        document.getElementById('statusBox').classList.add('active');
        document.getElementById('statusIcon').innerHTML = '<i class="fas fa-play-circle"></i>';
        document.getElementById('statusText').textContent = 'Playing...';
        document.getElementById('playBtn').disabled = true;
        document.getElementById('pauseBtn').disabled = false;
        document.getElementById('stopBtn').disabled = false;
    };
    
    utterance.onend = function() {
        document.getElementById('statusIcon').innerHTML = '<i class="fas fa-check-circle"></i>';
        document.getElementById('statusText').textContent = 'Finished';
        document.getElementById('playBtn').disabled = false;
        document.getElementById('pauseBtn').disabled = true;
        document.getElementById('stopBtn').disabled = true;
    };
    
    utterance.onerror = function(event) {
        console.error('Speech synthesis error:', event);
        document.getElementById('statusIcon').innerHTML = '<i class="fas fa-exclamation-circle"></i>';
        document.getElementById('statusText').textContent = 'Error occurred';
        document.getElementById('playBtn').disabled = false;
        document.getElementById('pauseBtn').disabled = true;
        document.getElementById('stopBtn').disabled = true;
    };
    
    // Speak
    synth.speak(utterance);
}

function pauseText() {
    if (synth.speaking && !synth.paused) {
        synth.pause();
        document.getElementById('statusIcon').innerHTML = '<i class="fas fa-pause-circle"></i>';
        document.getElementById('statusText').textContent = 'Paused';
        document.getElementById('pauseBtn').innerHTML = '<i class="fas fa-play"></i> Resume';
        document.getElementById('pauseBtn').onclick = resumeText;
    }
}

function resumeText() {
    if (synth.paused) {
        synth.resume();
        document.getElementById('statusIcon').innerHTML = '<i class="fas fa-play-circle"></i>';
        document.getElementById('statusText').textContent = 'Playing...';
        document.getElementById('pauseBtn').innerHTML = '<i class="fas fa-pause"></i> Pause';
        document.getElementById('pauseBtn').onclick = pauseText;
    }
}

function stopText() {
    synth.cancel();
    document.getElementById('statusBox').classList.remove('active');
    document.getElementById('playBtn').disabled = false;
    document.getElementById('pauseBtn').disabled = true;
    document.getElementById('stopBtn').disabled = true;
    document.getElementById('pauseBtn').innerHTML = '<i class="fas fa-pause"></i> Pause';
    document.getElementById('pauseBtn').onclick = pauseText;
}

function downloadAudio() {
    const text = document.getElementById('textInput').value;
    
    if (!text.trim()) {
        alert('Please enter some text to convert to speech.');
        return;
    }
    
    // Stop any ongoing speech
    synth.cancel();
    
    // Initialize audio context for recording
    audioContext = new (window.AudioContext || window.webkitAudioContext)();
    audioDestination = audioContext.createMediaStreamDestination();
    
    // Create media recorder
    mediaRecorder = new MediaRecorder(audioDestination.stream);
    audioChunks = [];
    
    mediaRecorder.ondataavailable = function(event) {
        audioChunks.push(event.data);
    };
    
    mediaRecorder.onstop = function() {
        const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
        const audioUrl = URL.createObjectURL(audioBlob);
        const a = document.createElement('a');
        a.href = audioUrl;
        a.download = 'text-to-speech-' + Date.now() + '.webm';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(audioUrl);
        
        document.getElementById('downloadBtn').disabled = false;
        document.getElementById('downloadBtn').innerHTML = '<i class="fas fa-download"></i> Download';
    };
    
    // Start recording
    mediaRecorder.start();
    document.getElementById('downloadBtn').disabled = true;
    document.getElementById('downloadBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
    
    // Create utterance
    utterance = new SpeechSynthesisUtterance(text);
    
    // Set voice
    const voiceIndex = document.getElementById('voiceSelect').value;
    if (voiceIndex && voices[voiceIndex]) {
        utterance.voice = voices[voiceIndex];
    }
    
    // Set parameters
    utterance.rate = parseFloat(document.getElementById('speedRange').value);
    utterance.pitch = parseFloat(document.getElementById('pitchRange').value);
    utterance.volume = parseFloat(document.getElementById('volumeRange').value) / 100;
    
    utterance.onend = function() {
        setTimeout(() => {
            mediaRecorder.stop();
        }, 500);
    };
    
    utterance.onerror = function(event) {
        console.error('Speech synthesis error:', event);
        mediaRecorder.stop();
        document.getElementById('downloadBtn').disabled = false;
        document.getElementById('downloadBtn').innerHTML = '<i class="fas fa-download"></i> Download';
        alert('Error generating audio. Please try again.');
    };
    
    // Speak
    synth.speak(utterance);
}
</script>

@endsection
