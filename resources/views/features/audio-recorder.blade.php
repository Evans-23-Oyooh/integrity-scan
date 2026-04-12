@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1000px; margin: 0 auto;">

        <!-- Header -->
        <div style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px;">
            <h1 style="margin: 0 0 6px 0; font-size: 20px; font-weight: 700;">
                <i class="fas fa-circle-notch" style="margin-right: 10px;"></i>Audio Recorder
            </h1>
            <p style="margin: 0; opacity: 0.9; font-size: 13px;">Record meetings, lectures, or voice notes and transcribe them</p>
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

        <!-- Recording Interface -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            
            <!-- Recording Status -->
            <div id="recording-status" style="text-align: center; margin-bottom: 30px;">
                <div style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-microphone" id="mic-icon" style="color: #8b5cf6;"></i>
                </div>
                <p id="status-text" style="margin: 0; color: #666; font-size: 16px; font-weight: 600;">Ready to record</p>
                <p id="timer" style="margin: 10px 0 0 0; color: #999; font-size: 24px; font-weight: 700; font-family: monospace;">00:00:00</p>
            </div>

            <!-- Recording Controls -->
            <div style="display: flex; gap: 15px; justify-content: center; margin-bottom: 30px; flex-wrap: wrap;">
                <button id="start-btn" onclick="startRecording()" style="padding: 12px 24px; background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s;">
                    <i class="fas fa-play" style="margin-right: 8px;"></i>Start Recording
                </button>
                <button id="pause-btn" onclick="pauseRecording()" style="padding: 12px 24px; background: #f59e0b; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; display: none;">
                    <i class="fas fa-pause" style="margin-right: 8px;"></i>Pause
                </button>
                <button id="resume-btn" onclick="resumeRecording()" style="padding: 12px 24px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; display: none;">
                    <i class="fas fa-play" style="margin-right: 8px;"></i>Resume
                </button>
                <button id="stop-btn" onclick="stopRecording()" style="padding: 12px 24px; background: #ef4444; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; display: none;">
                    <i class="fas fa-stop" style="margin-right: 8px;"></i>Stop Recording
                </button>
                <button id="cancel-btn" onclick="cancelRecording()" style="padding: 12px 24px; background: #6b7280; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; display: none;">
                    <i class="fas fa-times" style="margin-right: 8px;"></i>Cancel
                </button>
            </div>

            <!-- Audio Playback -->
            <div id="playback-section" style="display: none; margin-bottom: 30px; padding: 20px; background: #f3f4f6; border-radius: 8px;">
                <p style="margin: 0 0 15px 0; color: #333; font-weight: 600;">Playback</p>
                <audio id="audio-playback" controls style="width: 100%; margin-bottom: 15px;"></audio>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <button onclick="downloadRecording()" style="padding: 10px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-download" style="margin-right: 6px;"></i>Download
                    </button>
                    <button onclick="transcribeRecording()" style="padding: 10px 16px; background: #8b5cf6; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-microphone" style="margin-right: 6px;"></i>Transcribe
                    </button>
                    <button onclick="clearRecording()" style="padding: 10px 16px; background: #ef4444; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-trash" style="margin-right: 6px;"></i>Clear
                    </button>
                </div>
            </div>

            <!-- Transcription Result -->
            <div id="transcription-section" style="display: none; margin-bottom: 30px; padding: 20px; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #10b981;">
                <p style="margin: 0 0 15px 0; color: #333; font-weight: 600;">Transcription</p>
                <div id="transcription-result" style="background: white; padding: 15px; border-radius: 6px; min-height: 100px; color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 15px;"></div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <button onclick="copyTranscription()" style="padding: 10px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-copy" style="margin-right: 6px;"></i>Copy
                    </button>
                    <button onclick="downloadTranscription()" style="padding: 10px 16px; background: #059669; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-download" style="margin-right: 6px;"></i>Download
                    </button>
                </div>
            </div>

            <!-- Recording Info -->
            <div id="recording-info" style="display: none; padding: 15px; background: #f3f4f6; border-radius: 8px; font-size: 13px; color: #666;">
                <p style="margin: 0 0 8px 0;"><strong>File Size:</strong> <span id="file-size">0 KB</span></p>
                <p style="margin: 0 0 8px 0;"><strong>Duration:</strong> <span id="duration">0:00</span></p>
                <p style="margin: 0;"><strong>Format:</strong> WAV (16-bit, 16kHz)</p>
            </div>
        </div>

        <!-- Features -->
        <div style="background: #f3f4f6; border-radius: 12px; padding: 30px;">
            <h3 style="margin-top: 0; color: #333;">Features</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #8b5cf6;"><i class="fas fa-circle" style="margin-right: 6px;"></i>Real-time Recording</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Record directly from your microphone in high quality</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #8b5cf6;"><i class="fas fa-pause" style="margin-right: 6px;"></i>Pause & Resume</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Pause recording and resume without losing data</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #8b5cf6;"><i class="fas fa-play" style="margin-right: 6px;"></i>Playback</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Listen to your recording before transcribing</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #8b5cf6;"><i class="fas fa-language" style="margin-right: 6px;"></i>Auto Transcribe</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Automatically convert speech to text</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #8b5cf6;"><i class="fas fa-download" style="margin-right: 6px;"></i>Download</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Save recordings and transcriptions locally</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #8b5cf6;"><i class="fas fa-mobile-alt" style="margin-right: 6px;"></i>Mobile Ready</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Works on desktop, tablet, and mobile devices</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let mediaRecorder;
let audioChunks = [];
let recordingStartTime;
let timerInterval;
let isPaused = false;
let pausedTime = 0;

async function startRecording() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        mediaRecorder = new MediaRecorder(stream);
        audioChunks = [];
        recordingStartTime = Date.now();
        pausedTime = 0;
        isPaused = false;

        mediaRecorder.ondataavailable = (event) => {
            audioChunks.push(event.data);
        };

        mediaRecorder.onstop = () => {
            const audioBlob = new Blob(audioChunks, { type: 'audio/wav' });
            const audioUrl = URL.createObjectURL(audioBlob);
            document.getElementById('audio-playback').src = audioUrl;
            document.getElementById('playback-section').style.display = 'block';
            
            const fileSizeKB = (audioBlob.size / 1024).toFixed(2);
            document.getElementById('file-size').textContent = fileSizeKB + ' KB';
            document.getElementById('recording-info').style.display = 'block';
            
            window.recordingBlob = audioBlob;
        };

        mediaRecorder.start();
        
        document.getElementById('start-btn').style.display = 'none';
        document.getElementById('pause-btn').style.display = 'inline-block';
        document.getElementById('stop-btn').style.display = 'inline-block';
        document.getElementById('cancel-btn').style.display = 'inline-block';
        document.getElementById('status-text').textContent = 'Recording...';
        document.getElementById('mic-icon').style.color = '#ef4444';
        
        startTimer();
    } catch (error) {
        alert('Microphone access denied. Please allow microphone access to record audio.');
        console.error('Error accessing microphone:', error);
    }
}

function pauseRecording() {
    mediaRecorder.pause();
    isPaused = true;
    pausedTime = Date.now() - recordingStartTime;
    clearInterval(timerInterval);
    
    document.getElementById('pause-btn').style.display = 'none';
    document.getElementById('resume-btn').style.display = 'inline-block';
    document.getElementById('status-text').textContent = 'Paused';
    document.getElementById('mic-icon').style.color = '#f59e0b';
}

function resumeRecording() {
    mediaRecorder.resume();
    isPaused = false;
    recordingStartTime = Date.now() - pausedTime;
    
    document.getElementById('resume-btn').style.display = 'none';
    document.getElementById('pause-btn').style.display = 'inline-block';
    document.getElementById('status-text').textContent = 'Recording...';
    document.getElementById('mic-icon').style.color = '#ef4444';
    
    startTimer();
}

function stopRecording() {
    mediaRecorder.stop();
    mediaRecorder.stream.getTracks().forEach(track => track.stop());
    clearInterval(timerInterval);
    
    document.getElementById('start-btn').style.display = 'inline-block';
    document.getElementById('pause-btn').style.display = 'none';
    document.getElementById('resume-btn').style.display = 'none';
    document.getElementById('stop-btn').style.display = 'none';
    document.getElementById('cancel-btn').style.display = 'none';
    document.getElementById('status-text').textContent = 'Recording stopped';
    document.getElementById('mic-icon').style.color = '#8b5cf6';
    document.getElementById('timer').textContent = '00:00:00';
}

function cancelRecording() {
    mediaRecorder.stop();
    mediaRecorder.stream.getTracks().forEach(track => track.stop());
    clearInterval(timerInterval);
    clearRecording();
}

function clearRecording() {
    audioChunks = [];
    document.getElementById('audio-playback').src = '';
    document.getElementById('playback-section').style.display = 'none';
    document.getElementById('transcription-section').style.display = 'none';
    document.getElementById('recording-info').style.display = 'none';
    document.getElementById('start-btn').style.display = 'inline-block';
    document.getElementById('pause-btn').style.display = 'none';
    document.getElementById('resume-btn').style.display = 'none';
    document.getElementById('stop-btn').style.display = 'none';
    document.getElementById('cancel-btn').style.display = 'none';
    document.getElementById('status-text').textContent = 'Ready to record';
    document.getElementById('mic-icon').style.color = '#8b5cf6';
    document.getElementById('timer').textContent = '00:00:00';
}

function startTimer() {
    timerInterval = setInterval(() => {
        const elapsed = isPaused ? pausedTime : (Date.now() - recordingStartTime);
        const seconds = Math.floor(elapsed / 1000);
        const minutes = Math.floor(seconds / 60);
        const hours = Math.floor(minutes / 60);
        
        const displaySeconds = String(seconds % 60).padStart(2, '0');
        const displayMinutes = String(minutes % 60).padStart(2, '0');
        const displayHours = String(hours).padStart(2, '0');
        
        document.getElementById('timer').textContent = `${displayHours}:${displayMinutes}:${displaySeconds}`;
        document.getElementById('duration').textContent = `${displayMinutes}:${displaySeconds}`;
    }, 100);
}

function downloadRecording() {
    if (!window.recordingBlob) return;
    
    const url = URL.createObjectURL(window.recordingBlob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `recording_${new Date().getTime()}.wav`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

function transcribeRecording() {
    if (!window.recordingBlob) return;
    
    const formData = new FormData();
    formData.append('audio', window.recordingBlob, 'recording.wav');
    formData.append('language', 'en-US');
    
    document.getElementById('transcription-result').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Transcribing...';
    document.getElementById('transcription-section').style.display = 'block';
    
    fetch('{{ route("stt.ajax") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('transcription-result').innerHTML = data.transcript;
            window.transcriptionText = data.transcript;
        } else {
            document.getElementById('transcription-result').innerHTML = '<span style="color: #ef4444;">Error: ' + (data.error || 'Transcription failed') + '</span>';
        }
    })
    .catch(error => {
        document.getElementById('transcription-result').innerHTML = '<span style="color: #ef4444;">Error: ' + error.message + '</span>';
    });
}

function copyTranscription() {
    if (!window.transcriptionText) return;
    navigator.clipboard.writeText(window.transcriptionText).then(() => {
        alert('Transcription copied to clipboard!');
    });
}

function downloadTranscription() {
    if (!window.transcriptionText) return;
    
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(window.transcriptionText));
    element.setAttribute('download', `transcription_${new Date().getTime()}.txt`);
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}
</script>
@endsection
