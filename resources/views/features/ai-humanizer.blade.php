@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <!-- Header -->
        <div style="margin-bottom: 40px;">
            <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
                <i class="fas fa-wand-magic-sparkles"></i> AI Humanizer
            </h1>
            <p style="color: #666; font-size: 16px;">Transform AI-generated text to sound more natural and human-like</p>
        </div>

        <!-- Info Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 12px; padding: 20px; color: white;">
                <i class="fas fa-brain" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; font-size: 16px;">AI Detection</h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Reduces AI probability score</p>
            </div>
            <div style="background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 12px; padding: 20px; color: white;">
                <i class="fas fa-pen-fancy" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; font-size: 16px;">Natural Voice</h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Adds personal touch and contractions</p>
            </div>
            <div style="background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 12px; padding: 20px; color: white;">
                <i class="fas fa-sliders-h" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; font-size: 16px;">Adjustable</h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Light, moderate, or aggressive</p>
            </div>
        </div>

        <!-- Main Form -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <form method="POST" action="{{ route('humanizer.humanize') }}" enctype="multipart/form-data">
                @csrf

                <!-- Input Method Tabs -->
                <div style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #e5e5e5;">
                    <button type="button" onclick="switchTab('text')" id="tab-text" style="padding: 12px 20px; background: none; border: none; border-bottom: 3px solid #667eea; color: #667eea; font-weight: 600; cursor: pointer;">
                        <i class="fas fa-keyboard"></i> Paste Text
                    </button>
                    <button type="button" onclick="switchTab('file')" id="tab-file" style="padding: 12px 20px; background: none; border: none; border-bottom: 3px solid transparent; color: #999; font-weight: 600; cursor: pointer;">
                        <i class="fas fa-file"></i> Upload File
                    </button>
                </div>

                <!-- Text Input -->
                <div id="text-input" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Your Text</label>
                    <textarea name="text" placeholder="Paste your AI-generated text here (minimum 50 characters)..." style="width: 100%; min-height: 200px; padding: 15px; border: 2px solid #e5e5e5; border-radius: 8px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;" required></textarea>
                    <small style="color: #999; display: block; margin-top: 8px;">
                        <span id="char-count">0</span> characters
                    </small>
                </div>

                <!-- File Input -->
                <div id="file-input" style="display: none; margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Upload Document</label>
                    <div style="border: 2px dashed #667eea; border-radius: 8px; padding: 30px; text-align: center; cursor: pointer;" onclick="document.getElementById('file-upload').click();">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 32px; color: #667eea; margin-bottom: 10px; display: block;"></i>
                        <p style="margin: 0 0 5px 0; color: #333; font-weight: 600;">Click to upload or drag and drop</p>
                        <p style="margin: 0; color: #999; font-size: 13px;">TXT, PDF, DOC, DOCX (max 4MB)</p>
                    </div>
                    <input type="file" id="file-upload" name="document" accept=".txt,.pdf,.doc,.docx" style="display: none;" onchange="updateFileName(this)">
                    <small id="file-name" style="color: #999; display: block; margin-top: 8px;"></small>
                </div>

                <!-- Intensity Selection -->
                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 15px; font-weight: 600; color: #333;">Humanization Intensity</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e5e5e5; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
                            <input type="radio" name="intensity" value="light" checked style="margin-right: 10px; cursor: pointer;">
                            <div>
                                <strong style="display: block; color: #333;">Light</strong>
                                <small style="color: #999;">Subtle changes, minimal rewording</small>
                            </div>
                        </label>
                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e5e5e5; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
                            <input type="radio" name="intensity" value="moderate" style="margin-right: 10px; cursor: pointer;">
                            <div>
                                <strong style="display: block; color: #333;">Moderate</strong>
                                <small style="color: #999;">Balanced humanization (recommended)</small>
                            </div>
                        </label>
                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e5e5e5; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
                            <input type="radio" name="intensity" value="aggressive" style="margin-right: 10px; cursor: pointer;">
                            <div>
                                <strong style="display: block; color: #333;">Aggressive</strong>
                                <small style="color: #999;">Significant rewording and restructuring</small>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" style="width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.2s;">
                    <i class="fas fa-wand-magic-sparkles"></i> Humanize Text
                </button>
            </form>
        </div>

        <!-- How It Works -->
        <div style="background: #f8f9fa; border-radius: 12px; padding: 30px;">
            <h3 style="margin-top: 0; color: #333;">How It Works</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div>
                    <div style="background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px;">1</div>
                    <h4 style="margin: 0 0 8px 0; color: #333;">Add Contractions</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Converts formal phrases to conversational contractions (e.g., "do not" → "don't")</p>
                </div>
                <div>
                    <div style="background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px;">2</div>
                    <h4 style="margin: 0 0 8px 0; color: #333;">Personal Voice</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Adds first-person perspective and personal opinions to make it sound authentic</p>
                </div>
                <div>
                    <div style="background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px;">3</div>
                    <h4 style="margin: 0 0 8px 0; color: #333;">Vary Vocabulary</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Replaces repetitive words with synonyms to improve readability</p>
                </div>
                <div>
                    <div style="background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px;">4</div>
                    <h4 style="margin: 0 0 8px 0; color: #333;">Restructure Sentences</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Rearranges sentence structure to avoid predictable patterns</p>
                </div>
                <div>
                    <div style="background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px;">5</div>
                    <h4 style="margin: 0 0 8px 0; color: #333;">Add Emotion</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Incorporates emotional language and expressions for authenticity</p>
                </div>
                <div>
                    <div style="background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px;">6</div>
                    <h4 style="margin: 0 0 8px 0; color: #333;">Compare Results</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">See detailed metrics showing AI probability reduction</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    document.getElementById('text-input').style.display = tab === 'text' ? 'block' : 'none';
    document.getElementById('file-input').style.display = tab === 'file' ? 'block' : 'none';
    document.getElementById('tab-text').style.borderBottomColor = tab === 'text' ? '#667eea' : 'transparent';
    document.getElementById('tab-text').style.color = tab === 'text' ? '#667eea' : '#999';
    document.getElementById('tab-file').style.borderBottomColor = tab === 'file' ? '#667eea' : 'transparent';
    document.getElementById('tab-file').style.color = tab === 'file' ? '#667eea' : '#999';
}

document.querySelector('textarea[name="text"]').addEventListener('input', function() {
    document.getElementById('char-count').textContent = this.value.length;
});

function updateFileName(input) {
    if (input.files && input.files[0]) {
        document.getElementById('file-name').textContent = 'Selected: ' + input.files[0].name;
    }
}
</script>
@endsection
