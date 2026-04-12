@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1000px; margin: 0 auto;">

        <!-- Header -->
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px;">
            <h1 style="margin: 0; font-size: 24px; font-weight: 700;">
                <i class="fas fa-microphone" style="margin-right: 10px;"></i>Speech to Text
            </h1>
        </div>

        @if(session('error'))
        <div style="background:#fee2e2; border-left:4px solid #dc2626; color:#991b1b; padding:16px 20px; border-radius:8px; margin-bottom:20px; font-size:13px;">
            <i class="fas fa-exclamation-circle" style="margin-right:8px;"></i> {{ session('error') }}
        </div>
        @endif

        @if(session('success'))
        <div style="background:#d1fae5; border-left:4px solid #10b981; color:#065f46; padding:16px 20px; border-radius:8px; margin-bottom:20px; font-size:13px;">
            <i class="fas fa-check-circle" style="margin-right:8px;"></i> {{ session('success') }}
        </div>
        @endif

        <!-- Main Form -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            
            <!-- Tab Navigation -->
            <div style="display: flex; gap: 10px; margin-bottom: 30px; border-bottom: 2px solid #e5e5e5;">
                <button onclick="switchTab('upload')" id="upload-tab" style="padding: 12px 20px; background: none; border: none; border-bottom: 3px solid #10b981; color: #10b981; font-weight: 600; cursor: pointer; font-size: 14px;">
                    <i class="fas fa-upload" style="margin-right: 8px;"></i>Upload Audio
                </button>
                <button onclick="switchTab('record')" id="record-tab" style="padding: 12px 20px; background: none; border: none; border-bottom: 3px solid transparent; color: #999; font-weight: 600; cursor: pointer; font-size: 14px;">
                    <i class="fas fa-microphone" style="margin-right: 8px;"></i>Record Audio
                </button>
            </div>

            <!-- Upload Tab -->
            <div id="upload-content" style="display: block;">
            <form method="POST" action="{{ route('stt.transcribe') }}" enctype="multipart/form-data">
                @csrf

                <!-- Audio Upload -->
                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 15px; font-weight: 600; color: #333;">Upload Audio File</label>
                    <div style="border: 2px dashed #10b981; border-radius: 8px; padding: 40px; text-align: center; cursor: pointer; transition: all 0.2s; background: #f0fdf4;"
                         onclick="document.getElementById('audio-upload').click();"
                         ondrop="handleDrop(event)"
                         ondragover="event.preventDefault(); this.style.borderColor='#059669'; this.style.background='#dcfce7';"
                         ondragleave="this.style.borderColor='#10b981'; this.style.background='#f0fdf4';">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #10b981; margin-bottom: 15px; display: block;"></i>
                        <p style="margin: 0 0 5px 0; color: #333; font-weight: 600; font-size: 16px;">Click to upload or drag and drop</p>
                        <p style="margin: 0; color: #999; font-size: 13px;">MP3, WAV, OGG, FLAC, AAC, M4A, WebM (max 100MB)</p>
                    </div>
                    <input type="file" id="audio-upload" name="audio" accept="audio/*" style="display: none;" onchange="updateFileName(this)" required>
                    <small id="file-info" style="color: #059669; display: block; margin-top: 8px; font-weight: 600;"></small>
                </div>

                <!-- Language Selection -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Language</label>
                        <select name="language" style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px; outline: none;" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='#e5e5e5'">
                            @foreach($languages as $code => $name)
                                <option value="{{ $code }}" {{ $code === 'en-US' ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="display: flex; align-items: center; margin-top: 32px; cursor: pointer;">
                            <input type="checkbox" name="auto_detect" value="1" style="margin-right: 10px; cursor: pointer; accent-color: #10b981;">
                            <span style="color: #333; font-weight: 500;">Auto-detect language</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" style="width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(16,185,129,0.35)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none'">
                    <i class="fas fa-microphone"></i> Transcribe Audio
                </button>
            </form>
            </div>

            <!-- Record Tab -->
            <div id="record-content" style="display: none;">
                <!-- Recording Status -->
                <div id="recording-status" style="text-align: center; margin-bottom: 30px;">
                    <div style="font-size: 48px; margin-bottom: 15px;">
                        <i class="fas fa-microphone" id="mic-icon" style="color: #10b981;"></i>
                    </div>
                    <p id="status-text" style="margin: 0; color: #666; font-size: 16px; font-weight: 600;">Ready to record</p>
                    <p id="timer" style="margin: 10px 0 0 0; color: #999; font-size: 24px; font-weight: 700; font-family: monospace;">00:00:00</p>
                </div>

                <!-- Language Selection for Recording -->
                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Language</label>
                    <select id="record-language" style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px; outline: none;" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='#e5e5e5'">
                        @foreach($languages as $code => $name)
                            <option value="{{ $code }}" {{ $code === 'en-US' ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Recording Controls -->
                <div style="display: flex; gap: 15px; justify-content: center; margin-bottom: 30px; flex-wrap: wrap;">
                    <button id="start-btn" onclick="startLiveRecording()" style="padding: 12px 24px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s;">
                        <i class="fas fa-play" style="margin-right: 8px;"></i>Start Recording
                    </button>
                    <button id="stop-btn" onclick="stopLiveRecording()" style="padding: 12px 24px; background: #ef4444; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; display: none;">
                        <i class="fas fa-stop" style="margin-right: 8px;"></i>Stop Recording
                    </button>
                </div>

                <!-- Live Transcription Display -->
                <div id="live-transcription-section" style="display: none; margin-bottom: 30px; padding: 20px; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #10b981;">
                    <p style="margin: 0 0 15px 0; color: #333; font-weight: 600;">Live Transcription</p>
                    <div id="live-transcript" style="background: white; padding: 15px; border-radius: 6px; min-height: 100px; color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 15px; border: 2px solid #e5e5e5;">
                        <span style="color: #999; font-style: italic;">Listening...</span>
                    </div>
                    <div id="interim-transcript" style="background: #f3f4f6; padding: 10px; border-radius: 6px; color: #999; font-size: 13px; font-style: italic; margin-bottom: 15px; display: none;"></div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button onclick="copyLiveTranscription()" style="padding: 10px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                            <i class="fas fa-copy" style="margin-right: 6px;"></i>Copy
                        </button>
                        <button onclick="downloadLiveTranscription()" style="padding: 10px 16px; background: #059669; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                            <i class="fas fa-download" style="margin-right: 6px;"></i>Download
                        </button>
                        <button onclick="clearLiveTranscription()" style="padding: 10px 16px; background: #ef4444; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                            <i class="fas fa-trash" style="margin-right: 6px;"></i>Clear
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if($recentTranscriptions->count() > 0)
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Recent Transcriptions</h3>
            <div style="display: grid; gap: 15px;">
                @foreach($recentTranscriptions as $transcription)
                <div style="border: 1px solid #e5e5e5; border-radius: 8px; padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                    <div style="flex: 1;">
                        <p style="margin: 0 0 5px 0; color: #333; font-weight: 600;">{{ $transcription->file_name }}</p>
                        <p style="margin: 0; color: #999; font-size: 13px;">
                            {{ $transcription->word_count }} words • {{ $transcription->formatted_duration }} • {{ $transcription->language }}
                        </p>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('stt.show', $transcription) }}" style="padding: 8px 12px; background: #10b981; color: white; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">View</a>
                        <a href="{{ route('stt.export', $transcription) }}" style="padding: 8px 12px; background: #059669; color: white; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">Export</a>
                    </div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('stt.history') }}" style="display: inline-block; margin-top: 15px; color: #10b981; text-decoration: none; font-weight: 600;">View all transcriptions →</a>
        </div>
        @endif
    </div>
</div>

<script>
function updateFileName(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        document.getElementById('file-info').textContent = `✓ Selected: ${file.name} (${sizeMB} MB)`;
    }
}

function handleDrop(event) {
    event.preventDefault();
    event.stopPropagation();
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('audio-upload').files = files;
        updateFileName(document.getElementById('audio-upload'));
    }
}

function switchTab(tab) {
    const uploadContent = document.getElementById('upload-content');
    const recordContent = document.getElementById('record-content');
    const uploadTab = document.getElementById('upload-tab');
    const recordTab = document.getElementById('record-tab');
    
    if (tab === 'upload') {
        uploadContent.style.display = 'block';
        recordContent.style.display = 'none';
        uploadTab.style.borderBottomColor = '#10b981';
        uploadTab.style.color = '#10b981';
        recordTab.style.borderBottomColor = 'transparent';
        recordTab.style.color = '#999';
    } else {
        uploadContent.style.display = 'none';
        recordContent.style.display = 'block';
        uploadTab.style.borderBottomColor = 'transparent';
        uploadTab.style.color = '#999';
        recordTab.style.borderBottomColor = '#10b981';
        recordTab.style.color = '#10b981';
    }
}

// Live Transcription using Web Speech API
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
let recognition;
let isListening = false;
let finalTranscript = '';
let timerInterval;
let recordingStartTime;
let shouldContinueListening = false;

function initSpeechRecognition() {
    if (!SpeechRecognition) {
        alert('Speech Recognition not supported in this browser.\n\nSupported browsers:\n- Chrome\n- Edge\n- Safari 14.1+\n\nPlease use one of these browsers.');
        return false;
    }
    
    recognition = new SpeechRecognition();
    recognition.continuous = true;
    recognition.interimResults = true;
    recognition.maxAlternatives = 1;
    
    const languageSelect = document.getElementById('record-language');
    const selectedLang = languageSelect.value;
    
    // Map language codes to Web Speech API format
    const langMap = {
        'en-US': 'en-US',
        'en-GB': 'en-GB',
        'es-ES': 'es-ES',
        'es-MX': 'es-MX',
        'fr-FR': 'fr-FR',
        'de-DE': 'de-DE',
        'it-IT': 'it-IT',
        'pt-BR': 'pt-BR',
        'pt-PT': 'pt-PT',
        'ja-JP': 'ja-JP',
        'zh-CN': 'zh-CN',
        'zh-TW': 'zh-TW',
        'ko-KR': 'ko-KR',
        'ru-RU': 'ru-RU',
        'ar-SA': 'ar-SA',
        'hi-IN': 'hi-IN',
        'nl-NL': 'nl-NL',
        'pl-PL': 'pl-PL',
        'tr-TR': 'tr-TR',
        'vi-VN': 'vi-VN'
    };
    
    recognition.lang = langMap[selectedLang] || 'en-US';
    console.log('Speech Recognition Language:', recognition.lang);
    
    recognition.onstart = () => {
        console.log('Speech recognition started');
        isListening = true;
        document.getElementById('live-transcription-section').style.display = 'block';
        if (!finalTranscript.trim()) {
            document.getElementById('live-transcript').innerHTML = '<span style="color: #10b981; font-weight: 600;">🎤 Listening... Speak now!</span>';
        }
        document.getElementById('interim-transcript').style.display = 'none';
    };
    
    recognition.onresult = (event) => {
        console.log('Speech result received:', event);
        let interimTranscript = '';
        
        for (let i = event.resultIndex; i < event.results.length; i++) {
            const transcript = event.results[i][0].transcript;
            const confidence = event.results[i][0].confidence;
            
            console.log('Transcript:', transcript, 'Confidence:', confidence, 'IsFinal:', event.results[i].isFinal);
            
            if (event.results[i].isFinal) {
                finalTranscript += transcript + ' ';
            } else {
                interimTranscript += transcript;
            }
        }
        
        // Display final transcript
        if (finalTranscript.trim()) {
            document.getElementById('live-transcript').innerHTML = finalTranscript.trim();
        } else {
            document.getElementById('live-transcript').innerHTML = '<span style="color: #10b981; font-weight: 600;">🎤 Listening... Speak now!</span>';
        }
        
        // Display interim (temporary) transcript
        if (interimTranscript) {
            document.getElementById('interim-transcript').innerHTML = '<strong>Interim:</strong> <em>' + interimTranscript + '</em>';
            document.getElementById('interim-transcript').style.display = 'block';
        } else {
            document.getElementById('interim-transcript').style.display = 'none';
        }
    };
    
    recognition.onerror = (event) => {
        console.error('Speech recognition error:', event.error);
        let errorMsg = 'Error: ' + event.error;
        
        if (event.error === 'no-speech') {
            errorMsg = '⚠️ No speech detected. Keep speaking...';
            // Don't show error, just keep listening
            if (shouldContinueListening) {
                setTimeout(() => {
                    if (shouldContinueListening && !isListening) {
                        console.log('Restarting recognition after no-speech error');
                        recognition.start();
                    }
                }, 100);
            }
            return;
        } else if (event.error === 'network') {
            errorMsg = '❌ Network error. Please check your internet connection.';
        } else if (event.error === 'not-allowed') {
            errorMsg = '❌ Microphone access denied. Please allow microphone access in browser settings.';
        } else if (event.error === 'audio-capture') {
            errorMsg = '❌ No microphone found. Please connect a microphone.';
        }
        
        if (event.error !== 'no-speech') {
            document.getElementById('live-transcript').innerHTML = '<span style="color: #ef4444;">' + errorMsg + '</span>';
        }
    };
    
    recognition.onend = () => {
        console.log('Speech recognition ended, shouldContinueListening:', shouldContinueListening);
        isListening = false;
        
        // Auto-restart if still recording
        if (shouldContinueListening) {
            console.log('Restarting recognition...');
            setTimeout(() => {
                if (shouldContinueListening) {
                    try {
                        recognition.start();
                    } catch (e) {
                        console.log('Recognition already started');
                    }
                }
            }, 100);
        } else {
            clearInterval(timerInterval);
            document.getElementById('status-text').textContent = 'Recording stopped';
            document.getElementById('mic-icon').style.color = '#10b981';
            document.getElementById('timer').textContent = '00:00:00';
        }
    };
    
    return true;
}

function startLiveRecording() {
    console.log('Starting live recording...');
    if (!initSpeechRecognition()) return;
    
    shouldContinueListening = true;
    finalTranscript = '';
    
    try {
        recognition.start();
        recordingStartTime = Date.now();
        
        document.getElementById('start-btn').style.display = 'none';
        document.getElementById('stop-btn').style.display = 'inline-block';
        document.getElementById('status-text').textContent = 'Recording...';
        document.getElementById('mic-icon').style.color = '#ef4444';
        document.getElementById('record-language').disabled = true;
        
        startTimer();
    } catch (error) {
        console.error('Error starting recognition:', error);
        alert('Error starting speech recognition: ' + error.message);
    }
}

function stopLiveRecording() {
    console.log('Stopping live recording...');
    shouldContinueListening = false;
    
    if (recognition) {
        recognition.stop();
    }
    
    document.getElementById('start-btn').style.display = 'inline-block';
    document.getElementById('stop-btn').style.display = 'none';
    document.getElementById('record-language').disabled = false;
    document.getElementById('interim-transcript').style.display = 'none';
}

function startTimer() {
    timerInterval = setInterval(() => {
        const elapsed = Date.now() - recordingStartTime;
        const seconds = Math.floor(elapsed / 1000);
        const minutes = Math.floor(seconds / 60);
        const hours = Math.floor(minutes / 60);
        
        const displaySeconds = String(seconds % 60).padStart(2, '0');
        const displayMinutes = String(minutes % 60).padStart(2, '0');
        const displayHours = String(hours).padStart(2, '0');
        
        document.getElementById('timer').textContent = `${displayHours}:${displayMinutes}:${displaySeconds}`;
    }, 100);
}

function copyLiveTranscription() {
    if (!finalTranscript.trim()) {
        alert('No transcription to copy yet. Please record some audio first.');
        return;
    }
    navigator.clipboard.writeText(finalTranscript.trim()).then(() => {
        alert('✓ Transcription copied to clipboard!');
    }).catch(() => {
        alert('Failed to copy. Please try again.');
    });
}

function downloadLiveTranscription() {
    if (!finalTranscript.trim()) {
        alert('No transcription to download yet. Please record some audio first.');
        return;
    }
    
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(finalTranscript.trim()));
    element.setAttribute('download', `transcription_${new Date().getTime()}.txt`);
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}

function clearLiveTranscription() {
    finalTranscript = '';
    document.getElementById('live-transcript').innerHTML = '<span style="color: #10b981; font-weight: 600;">🎤 Listening... Speak now!</span>';
    document.getElementById('interim-transcript').innerHTML = '';
    document.getElementById('interim-transcript').style.display = 'none';
}
</script>
@endsection
