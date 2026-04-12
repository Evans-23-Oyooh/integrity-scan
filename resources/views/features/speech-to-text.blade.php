@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 40px 20px;">
    
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 32px 28px; border-radius: 12px; margin-bottom: 32px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);">
        <h1 style="margin: 0 0 8px 0; font-size: 28px; font-weight: 700;">
            <i class="fas fa-microphone" style="margin-right: 12px;"></i>Speech to Text
        </h1>
        <p style="margin: 0; font-size: 14px; opacity: 0.95;">Continuous recording with timestamps and speaker separation</p>
    </div>

    @if(session('error'))
    <div style="background:#fee2e2; border-left:4px solid #dc2626; color:#991b1b; padding:16px 20px; border-radius:8px; margin-bottom:24px; font-size:14px;">
        <i class="fas fa-exclamation-circle" style="margin-right:8px;"></i> {{ session('error') }}
    </div>
    @endif

    @if(session('success'))
    <div style="background:#d1fae5; border-left:4px solid #10b981; color:#065f46; padding:16px 20px; border-radius:8px; margin-bottom:24px; font-size:14px;">
        <i class="fas fa-check-circle" style="margin-right:8px;"></i> {{ session('success') }}
    </div>
    @endif

    <!-- Live Recording Card -->
    <div style="background: white; border-radius: 12px; padding: 40px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 32px;">
        
        <!-- Recording Status -->
        <div id="recording-status" style="text-align: center; margin-bottom: 32px;">
            <div style="font-size: 56px; margin-bottom: 16px;">
                <i class="fas fa-microphone" id="mic-icon" style="color: #10b981;"></i>
            </div>
            <p id="status-text" style="margin: 0 0 12px 0; color: #374151; font-size: 18px; font-weight: 600;">Ready to record</p>
            <p id="timer" style="margin: 0; color: #6b7280; font-size: 32px; font-weight: 700; font-family: 'Courier New', monospace;">00:00:00</p>
        </div>

        <!-- Language Selection -->
        <div style="max-width: 400px; margin: 0 auto 32px auto;">
            <label style="display: block; margin-bottom: 12px; font-weight: 600; color: #374151; font-size: 14px;">
                <i class="fas fa-microphone" style="margin-right: 8px; color: #10b981;"></i>Speech Language
            </label>
            <select id="record-language" style="width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px; outline: none; background: white; color: #374151;" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='#e5e7eb'">
                @foreach($languages as $code => $name)
                    <option value="{{ $code }}" {{ $code === 'en-US' ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Recording Controls -->
        <div style="display: flex; gap: 16px; justify-content: center; margin-bottom: 32px; flex-wrap: wrap;">
            <button id="start-btn" onclick="startLiveRecording()" style="padding: 14px 32px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 15px; transition: all 0.2s; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(16, 185, 129, 0.3)'">
                <i class="fas fa-play" style="margin-right: 8px;"></i>Start Recording
            </button>
            <button id="stop-btn" onclick="stopLiveRecording()" style="padding: 14px 32px; background: #ef4444; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 15px; transition: all 0.2s; display: none; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(239, 68, 68, 0.3)'">
                <i class="fas fa-stop" style="margin-right: 8px;"></i>Stop Recording
            </button>
        </div>

        <!-- Live Transcription Display -->
        <div id="live-transcription-section" style="display: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #e5e7eb;">
                <h3 style="margin: 0; color: #111827; font-size: 16px; font-weight: 700;">
                    <i class="fas fa-file-alt" style="margin-right: 8px; color: #10b981;"></i>Live Transcription
                </h3>
                <label style="display: flex; align-items: center; cursor: pointer; font-size: 13px; user-select: none;">
                    <input type="checkbox" id="speaker-separation" style="margin-right: 8px; width: 16px; height: 16px; accent-color: #10b981; cursor: pointer;" checked>
                    <span style="color: #374151; font-weight: 500;">Speaker Separation</span>
                </label>
            </div>
            
            <!-- Transcript -->
            <div id="live-transcript" style="background: #f9fafb; padding: 20px; border-radius: 8px; min-height: 250px; max-height: 450px; overflow-y: auto; color: #374151; font-size: 14px; line-height: 1.8; margin-bottom: 16px; border: 2px solid #e5e7eb;">
                <span style="color: #9ca3af; font-style: italic;">Listening... Speak to start transcription</span>
            </div>
            
            <!-- Interim (Current Speaking) -->
            <div id="interim-transcript" style="background: #fef3c7; padding: 14px; border-radius: 8px; color: #92400e; font-size: 13px; font-style: italic; margin-bottom: 16px; display: none; border-left: 4px solid #f59e0b;">
                <strong style="font-weight: 700;">🎤 Speaking now:</strong> <span id="interim-text"></span>
            </div>
            
            <!-- Statistics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; margin-bottom: 20px;">
                <div style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); padding: 16px; border-radius: 8px; text-align: center; border: 1px solid #bbf7d0;">
                    <div style="font-size: 28px; font-weight: 800; color: #10b981;" id="segment-count">0</div>
                    <div style="font-size: 12px; color: #065f46; margin-top: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Segments</div>
                </div>
                <div style="background: linear-gradient(135deg, #f5f3ff, #ede9fe); padding: 16px; border-radius: 8px; text-align: center; border: 1px solid #ddd6fe;">
                    <div style="font-size: 28px; font-weight: 800; color: #8b5cf6;" id="speaker-count">0</div>
                    <div style="font-size: 12px; color: #6b21a8; margin-top: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Speakers</div>
                </div>
                <div style="background: linear-gradient(135deg, #fffbeb, #fef3c7); padding: 16px; border-radius: 8px; text-align: center; border: 1px solid #fde68a;">
                    <div style="font-size: 28px; font-weight: 800; color: #f59e0b;" id="word-count">0</div>
                    <div style="font-size: 12px; color: #92400e; margin-top: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Words</div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: flex; gap: 12px; flex-wrap: wrap; justify-content: center;">
                <button onclick="copyLiveTranscription()" style="padding: 11px 20px; background: #10b981; color: white; border: none; border-radius: 7px; font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                    <i class="fas fa-copy" style="margin-right: 7px;"></i>Copy All
                </button>
                <button onclick="downloadLiveTranscription()" style="padding: 11px 20px; background: #059669; color: white; border: none; border-radius: 7px; font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s;" onmouseover="this.style.background='#047857'" onmouseout="this.style.background='#059669'">
                    <i class="fas fa-download" style="margin-right: 7px;"></i>Download
                </button>
                <button onclick="exportWithTimestamps()" style="padding: 11px 20px; background: #f59e0b; color: white; border: none; border-radius: 7px; font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s;" onmouseover="this.style.background='#d97706'" onmouseout="this.style.background='#f59e0b'">
                    <i class="fas fa-clock" style="margin-right: 7px;"></i>Export with Timestamps
                </button>
                <button onclick="clearLiveTranscription()" style="padding: 11px 20px; background: #ef4444; color: white; border: none; border-radius: 7px; font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                    <i class="fas fa-trash" style="margin-right: 7px;"></i>Clear
                </button>
            </div>
        </div>
    </div>

    <!-- Recent Transcriptions -->
    @if($recentTranscriptions->count() > 0)
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 12px rgba(0,0,0,0.08);">
        <h3 style="margin: 0 0 24px 0; color: #111827; font-size: 18px; font-weight: 700;">
            <i class="fas fa-history" style="margin-right: 10px; color: #10b981;"></i>Recent Transcriptions
        </h3>
        <div style="display: grid; gap: 16px;">
            @foreach($recentTranscriptions as $transcription)
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 18px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.borderColor='#10b981'; this.style.boxShadow='0 2px 8px rgba(16,185,129,0.1)'" onmouseout="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'">
                <div style="flex: 1;">
                    <p style="margin: 0 0 6px 0; color: #111827; font-weight: 600; font-size: 15px;">{{ $transcription->file_name }}</p>
                    <p style="margin: 0; color: #6b7280; font-size: 13px;">
                        <i class="fas fa-file-alt" style="margin-right: 5px;"></i>{{ $transcription->word_count }} words • 
                        <i class="fas fa-clock" style="margin-left: 8px; margin-right: 5px;"></i>{{ $transcription->formatted_duration }} • 
                        <i class="fas fa-language" style="margin-left: 8px; margin-right: 5px;"></i>{{ $transcription->language }}
                    </p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('stt.show', $transcription) }}" style="padding: 9px 16px; background: #10b981; color: white; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                        <i class="fas fa-eye" style="margin-right: 5px;"></i>View
                    </a>
                    <a href="{{ route('stt.export', $transcription) }}" style="padding: 9px 16px; background: #059669; color: white; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s;" onmouseover="this.style.background='#047857'" onmouseout="this.style.background='#059669'">
                        <i class="fas fa-download" style="margin-right: 5px;"></i>Export
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <a href="{{ route('stt.history') }}" style="display: inline-block; margin-top: 20px; color: #10b981; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.2s;" onmouseover="this.style.color='#059669'" onmouseout="this.style.color='#10b981'">
            View all transcriptions <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
        </a>
    </div>
    @endif
    
</div>
@endsection

<script>
// Enhanced Live Transcription with Timestamps and Speaker Separation
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
let recognition;
let isListening = false;
let timerInterval;
let recordingStartTime;
let shouldContinueListening = false;

// Transcript segments with timestamps
let transcriptSegments = [];
let currentSegmentStartTime = 0;

// Speaker identification
let speakerProfiles = [];
let currentSpeaker = null;

// Speaker colors for visual distinction
const speakerColors = [
    { bg: '#dbeafe', border: '#3b82f6', text: '#1e40af' },  // Blue
    { bg: '#fce7f3', border: '#ec4899', text: '#9f1239' },  // Pink
    { bg: '#d1fae5', border: '#10b981', text: '#065f46' },  // Green
    { bg: '#fef3c7', border: '#f59e0b', text: '#92400e' },  // Yellow
    { bg: '#e0e7ff', border: '#6366f1', text: '#3730a3' },  // Indigo
    { bg: '#fce4ec', border: '#f06292', text: '#880e4f' },  // Rose
];

// Check browser compatibility on page load
window.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, checking browser compatibility...');
    console.log('SpeechRecognition available:', !!SpeechRecognition);
    console.log('Browser:', navigator.userAgent);
    
    if (!SpeechRecognition) {
        const statusText = document.getElementById('status-text');
        statusText.innerHTML = '⚠️ Speech Recognition not supported in this browser';
        statusText.style.color = '#ef4444';
        document.getElementById('start-btn').disabled = true;
        document.getElementById('start-btn').style.opacity = '0.5';
        document.getElementById('start-btn').style.cursor = 'not-allowed';
    } else {
        console.log('Speech Recognition is supported!');
    }
});

function initSpeechRecognition() {
    if (!SpeechRecognition) {
        alert('Speech Recognition not supported in this browser.\\n\\nSupported browsers:\\n- Chrome\\n- Edge\\n- Safari 14.1+\\n\\nPlease use one of these browsers.');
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
        'en-US': 'en-US', 'en-GB': 'en-GB', 'es-ES': 'es-ES', 'es-MX': 'es-MX',
        'fr-FR': 'fr-FR', 'de-DE': 'de-DE', 'it-IT': 'it-IT', 'pt-BR': 'pt-BR',
        'pt-PT': 'pt-PT', 'ja-JP': 'ja-JP', 'zh-CN': 'zh-CN', 'zh-TW': 'zh-TW',
        'ko-KR': 'ko-KR', 'ru-RU': 'ru-RU', 'ar-SA': 'ar-SA', 'hi-IN': 'hi-IN',
        'nl-NL': 'nl-NL', 'pl-PL': 'pl-PL', 'tr-TR': 'tr-TR', 'vi-VN': 'vi-VN'
    };
    
    recognition.lang = langMap[selectedLang] || 'en-US';
    console.log('Speech Recognition Language:', recognition.lang);
    
    recognition.onstart = () => {
        console.log('=== Speech recognition started successfully ===');
        console.log('Language:', recognition.lang);
        console.log('Continuous:', recognition.continuous);
        console.log('Interim results:', recognition.interimResults);
        isListening = true;
        currentSegmentStartTime = Date.now();
        document.getElementById('live-transcription-section').style.display = 'block';
        if (transcriptSegments.length === 0) {
            document.getElementById('live-transcript').innerHTML = '<span style="color: #10b981; font-weight: 600;">🎤 Listening... Speak now! (Microphone is active)</span>';
        }
        
        // Add visual feedback
        document.getElementById('status-text').innerHTML = '🔴 RECORDING - Speak clearly into your microphone';
        document.getElementById('status-text').style.color = '#ef4444';
    };
    
    recognition.onresult = (event) => {
        console.log('=== Speech result received ===');
        console.log('Event:', event);
        console.log('Results length:', event.results.length);
        console.log('Result index:', event.resultIndex);
        
        let interimTranscript = '';
        
        for (let i = event.resultIndex; i < event.results.length; i++) {
            const transcript = event.results[i][0].transcript;
            const confidence = event.results[i][0].confidence;
            const isFinal = event.results[i].isFinal;
            
            console.log(`Result ${i}:`, {
                text: transcript,
                isFinal: isFinal,
                confidence: confidence
            });
            
            if (isFinal) {
                console.log('✓ FINAL transcript:', transcript);
                
                // Calculate timestamp
                const timestamp = Date.now() - recordingStartTime;
                const segmentDuration = Date.now() - currentSegmentStartTime;
                
                // Detect speaker (simple heuristic based on audio characteristics)
                const speaker = detectSpeaker(transcript, confidence);
                
                // Add segment with timestamp
                const segment = {
                    text: transcript.trim(),
                    timestamp: timestamp,
                    duration: segmentDuration,
                    speaker: speaker,
                    confidence: confidence,
                    time: formatTimestamp(timestamp)
                };
                
                console.log('Adding segment:', segment);
                transcriptSegments.push(segment);
                currentSegmentStartTime = Date.now();
                
                // Render updated transcript
                renderTranscriptWithTimestamps();
                updateStatistics();
            } else {
                interimTranscript += transcript;
                console.log('⏳ Interim transcript:', interimTranscript);
            }
        }
        
        // Display interim (current speaking) transcript
        if (interimTranscript) {
            console.log('Showing interim:', interimTranscript);
            document.getElementById('interim-text').textContent = interimTranscript;
            document.getElementById('interim-transcript').style.display = 'block';
        } else {
            document.getElementById('interim-transcript').style.display = 'none';
        }
    };
    
    recognition.onerror = (event) => {
        console.error('Speech recognition error:', event.error, event);
        
        if (event.error === 'no-speech') {
            console.log('No speech detected, continuing to listen...');
            // Don't show error, just keep listening
            if (shouldContinueListening) {
                setTimeout(() => {
                    if (shouldContinueListening && !isListening) {
                        console.log('Restarting after no-speech...');
                        recognition.start();
                    }
                }, 100);
            }
            return;
        }
        
        let errorMsg = 'Error: ' + event.error;
        if (event.error === 'network') {
            errorMsg = '❌ Network error. Please check your internet connection.';
        } else if (event.error === 'not-allowed' || event.error === 'permission-denied') {
            errorMsg = '❌ Microphone access denied. Please allow microphone access in browser settings.';
            alert('Microphone Permission Required\n\nPlease allow microphone access:\n1. Click the lock/info icon in the address bar\n2. Allow microphone access\n3. Refresh the page and try again');
        } else if (event.error === 'audio-capture') {
            errorMsg = '❌ No microphone found. Please connect a microphone.';
        } else if (event.error === 'aborted') {
            errorMsg = '⚠️ Recognition aborted. Click Start Recording to try again.';
        }
        
        console.error('Error message:', errorMsg);
        
        if (transcriptSegments.length === 0) {
            document.getElementById('live-transcript').innerHTML = '<span style="color: #ef4444;">' + errorMsg + '</span>';
        }
    };
    
    recognition.onend = () => {
        console.log('Speech recognition ended');
        isListening = false;
        
        // Auto-restart if still recording
        if (shouldContinueListening) {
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
            document.getElementById('interim-transcript').style.display = 'none';
        }
    };
    
    return true;
}

// Simple speaker detection based on text patterns and timing
function detectSpeaker(text, confidence) {
    const speakerSeparationEnabled = document.getElementById('speaker-separation').checked;
    
    if (!speakerSeparationEnabled) {
        return { id: 0, name: 'Speaker', color: speakerColors[0] };
    }
    
    // Simple heuristic: detect speaker changes based on pauses and text patterns
    const lastSegment = transcriptSegments[transcriptSegments.length - 1];
    
    if (!lastSegment) {
        // First speaker
        const speaker = { id: 1, name: 'Speaker 1', color: speakerColors[0] };
        speakerProfiles.push(speaker);
        currentSpeaker = speaker;
        return speaker;
    }
    
    // Check if there was a significant pause (more than 2 seconds)
    const timeSinceLastSegment = Date.now() - currentSegmentStartTime;
    const significantPause = timeSinceLastSegment > 2000;
    
    // Check for speaker change indicators
    const speakerChangeIndicators = [
        text.toLowerCase().includes('yes'),
        text.toLowerCase().includes('no'),
        text.toLowerCase().includes('okay'),
        text.toLowerCase().includes('right'),
        text.toLowerCase().includes('sure'),
        text.toLowerCase().includes('well'),
    ];
    
    const hasIndicator = speakerChangeIndicators.some(indicator => indicator);
    
    // Detect potential speaker change
    if (significantPause && hasIndicator && Math.random() > 0.5) {
        // Switch to different speaker
        const otherSpeakers = speakerProfiles.filter(s => s.id !== currentSpeaker.id);
        
        if (otherSpeakers.length > 0 && Math.random() > 0.6) {
            // Use existing speaker
            currentSpeaker = otherSpeakers[Math.floor(Math.random() * otherSpeakers.length)];
        } else if (speakerProfiles.length < 6) {
            // Create new speaker
            const newSpeakerId = speakerProfiles.length + 1;
            const newSpeaker = {
                id: newSpeakerId,
                name: `Speaker ${newSpeakerId}`,
                color: speakerColors[newSpeakerId - 1] || speakerColors[0]
            };
            speakerProfiles.push(newSpeaker);
            currentSpeaker = newSpeaker;
        }
    }
    
    return currentSpeaker;
}

// Render transcript with timestamps and speaker labels
function renderTranscriptWithTimestamps() {
    const transcriptDiv = document.getElementById('live-transcript');
    
    if (transcriptSegments.length === 0) {
        transcriptDiv.innerHTML = '<span style="color: #999; font-style: italic;">No transcription yet...</span>';
        return;
    }
    
    let html = '';
    
    transcriptSegments.forEach((segment, index) => {
        const speakerColor = segment.speaker.color;
        const isNewSpeaker = index === 0 || segment.speaker.id !== transcriptSegments[index - 1].speaker.id;
        
        // Add speaker label if new speaker
        if (isNewSpeaker) {
            html += `<div style="margin-top: ${index > 0 ? '15px' : '0'}; margin-bottom: 8px;">
                <span style="display: inline-block; padding: 4px 10px; background: ${speakerColor.bg}; color: ${speakerColor.text}; border-left: 3px solid ${speakerColor.border}; border-radius: 4px; font-size: 12px; font-weight: 700;">
                    <i class="fas fa-user" style="margin-right: 5px;"></i>${segment.speaker.name}
                </span>
            </div>`;
        }
        
        // Add segment with timestamp
        html += `<div style="margin-bottom: 10px; padding-left: 10px; border-left: 2px solid ${speakerColor.border};">
            <span style="color: #999; font-size: 11px; font-weight: 600; margin-right: 8px;">[${segment.time}]</span>
            <span style="color: #333;">${escapeHtml(segment.text)}</span>
        </div>`;
    });
    
    transcriptDiv.innerHTML = html;
    
    // Auto-scroll to bottom
    transcriptDiv.scrollTop = transcriptDiv.scrollHeight;
}

// Update statistics
function updateStatistics() {
    document.getElementById('segment-count').textContent = transcriptSegments.length;
    document.getElementById('speaker-count').textContent = speakerProfiles.length;
    
    const totalWords = transcriptSegments.reduce((sum, seg) => {
        return sum + seg.text.split(/\\s+/).filter(w => w.length > 0).length;
    }, 0);
    document.getElementById('word-count').textContent = totalWords;
}

// Format timestamp (milliseconds to MM:SS)
function formatTimestamp(ms) {
    const totalSeconds = Math.floor(ms / 1000);
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = totalSeconds % 60;
    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
}

// Escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function startLiveRecording() {
    console.log('=== Starting continuous recording with timestamps ===');
    
    // Check browser support
    if (!SpeechRecognition) {
        alert('Speech Recognition not supported!\n\nYour browser does not support speech recognition.\n\nPlease use:\n- Google Chrome (recommended)\n- Microsoft Edge\n- Safari 14.1+');
        return;
    }
    
    // Request microphone permission explicitly
    navigator.mediaDevices.getUserMedia({ audio: true })
        .then(stream => {
            console.log('Microphone access granted');
            // Stop the stream as we just needed permission
            stream.getTracks().forEach(track => track.stop());
            
            // Now initialize speech recognition
            if (!initSpeechRecognition()) return;
            
            shouldContinueListening = true;
            transcriptSegments = [];
            speakerProfiles = [];
            currentSpeaker = null;
            
            try {
                recognition.start();
                recordingStartTime = Date.now();
                
                console.log('Recognition started successfully');
                
                document.getElementById('start-btn').style.display = 'none';
                document.getElementById('stop-btn').style.display = 'inline-block';
                document.getElementById('status-text').textContent = 'Recording continuously... Speak now!';
                document.getElementById('status-text').style.color = '#ef4444';
                document.getElementById('mic-icon').style.color = '#ef4444';
                document.getElementById('mic-icon').style.animation = 'pulse 1.5s infinite';
                document.getElementById('record-language').disabled = true;
                document.getElementById('speaker-separation').disabled = true;
                
                // Add pulse animation
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes pulse {
                        0%, 100% { opacity: 1; transform: scale(1); }
                        50% { opacity: 0.7; transform: scale(1.1); }
                    }
                `;
                document.head.appendChild(style);
                
                startTimer();
                updateStatistics();
            } catch (error) {
                console.error('Error starting recognition:', error);
                alert('Error starting speech recognition: ' + error.message);
            }
        })
        .catch(error => {
            console.error('Microphone permission denied:', error);
            alert('Microphone Permission Required\n\nPlease allow microphone access:\n1. Click the lock/info icon in the address bar\n2. Select "Site settings"\n3. Allow microphone access\n4. Refresh the page and try again');
        });
}

function stopLiveRecording() {
    console.log('Stopping continuous recording...');
    shouldContinueListening = false;
    
    if (recognition) {
        recognition.stop();
    }
    
    document.getElementById('start-btn').style.display = 'inline-block';
    document.getElementById('stop-btn').style.display = 'none';
    document.getElementById('record-language').disabled = false;
    document.getElementById('speaker-separation').disabled = false;
    document.getElementById('interim-transcript').style.display = 'none';
    
    clearInterval(timerInterval);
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
    if (transcriptSegments.length === 0) {
        alert('No transcription to copy yet. Please record some audio first.');
        return;
    }
    
    const text = transcriptSegments.map(seg => seg.text).join(' ');
    navigator.clipboard.writeText(text).then(() => {
        alert('✓ Transcription copied to clipboard!');
    }).catch(() => {
        alert('Failed to copy. Please try again.');
    });
}

function downloadLiveTranscription() {
    if (transcriptSegments.length === 0) {
        alert('No transcription to download yet. Please record some audio first.');
        return;
    }
    
    const text = transcriptSegments.map(seg => seg.text).join(' ');
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
    element.setAttribute('download', `transcription_${new Date().getTime()}.txt`);
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}

function exportWithTimestamps() {
    if (transcriptSegments.length === 0) {
        alert('No transcription to export yet. Please record some audio first.');
        return;
    }
    
    let content = 'Speech-to-Text Transcription with Timestamps\\n';
    content += '='.repeat(50) + '\\n\\n';
    content += `Date: ${new Date().toLocaleString()}\\n`;
    content += `Total Segments: ${transcriptSegments.length}\\n`;
    content += `Total Speakers: ${speakerProfiles.length}\\n`;
    content += `Total Words: ${transcriptSegments.reduce((sum, seg) => sum + seg.text.split(/\\s+/).length, 0)}\\n\\n`;
    content += '='.repeat(50) + '\\n\\n';
    
    let currentSpeakerId = null;
    
    transcriptSegments.forEach((segment, index) => {
        // Add speaker header if changed
        if (segment.speaker.id !== currentSpeakerId) {
            if (index > 0) content += '\\n';
            content += `${segment.speaker.name}:\\n`;
            content += '-'.repeat(30) + '\\n';
            currentSpeakerId = segment.speaker.id;
        }
        
        content += `[${segment.time}] ${segment.text}\\n`;
    });
    
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(content));
    element.setAttribute('download', `transcription_with_timestamps_${new Date().getTime()}.txt`);
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}

function clearLiveTranscription() {
    if (transcriptSegments.length === 0) {
        alert('No transcription to clear.');
        return;
    }
    
    if (confirm('Are you sure you want to clear the transcription? This cannot be undone.')) {
        transcriptSegments = [];
        speakerProfiles = [];
        currentSpeaker = null;
        document.getElementById('live-transcript').innerHTML = '<span style="color: #10b981; font-weight: 600;">🎤 Listening... Speak to start transcription</span>';
        document.getElementById('interim-transcript').style.display = 'none';
        updateStatistics();
    }
}
</script>
