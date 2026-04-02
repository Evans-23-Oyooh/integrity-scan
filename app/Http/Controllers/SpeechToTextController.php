<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SpeechToTextService;
use App\Services\SecureFileHandler;
use App\Models\SpeechTranscription;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SpeechToTextController extends Controller
{
    private SpeechToTextService $sttService;
    private SecureFileHandler $fileHandler;

    public function __construct()
    {
        $this->sttService = new SpeechToTextService();
        $this->fileHandler = new SecureFileHandler();
    }

    /**
     * Show speech to text page
     */
    public function index()
    {
        $languages = $this->sttService->getSupportedLanguages();
        $recentTranscriptions = SpeechTranscription::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('features.speech-to-text', compact('languages', 'recentTranscriptions'));
    }

    /**
     * Transcribe audio file
     */
    public function transcribe(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:mp3,wav,ogg,flac,aac,m4a,webm|max:102400',
            'language' => 'required|string|in:' . implode(',', array_keys($this->sttService->getSupportedLanguages())),
            'auto_detect' => 'nullable|boolean',
        ]);

        $audioFile = $request->file('audio');
        $language = $request->input('language', 'en-US');
        $autoDetect = $request->boolean('auto_detect', false);

        try {
            // Validate audio file
            $validation = $this->sttService->validateAudioFile($audioFile->getRealPath());
            if (!$validation['valid']) {
                return back()->with('error', $validation['error']);
            }

            // Get audio duration
            $duration = $this->sttService->getAudioDuration($audioFile->getRealPath());

            // Auto-detect language if requested
            if ($autoDetect) {
                $langDetection = $this->sttService->detectLanguage($audioFile->getRealPath());
                if ($langDetection['success']) {
                    $language = $langDetection['language'];
                }
            }

            // Convert to WAV if needed
            $wavPath = storage_path('app/temp/' . uniqid() . '.wav');
            if (!is_dir(dirname($wavPath))) {
                mkdir(dirname($wavPath), 0755, true);
            }

            $this->sttService->convertToWav($audioFile->getRealPath(), $wavPath);
            $transcriptionPath = file_exists($wavPath) ? $wavPath : $audioFile->getRealPath();

            // Transcribe audio
            $result = $this->sttService->transcribe($transcriptionPath, $language);

            // Clean up temp file
            if (file_exists($wavPath) && $wavPath !== $audioFile->getRealPath()) {
                unlink($wavPath);
            }

            if (!$result['success']) {
                Log::error('Transcription failed', [
                    'user_id' => auth()->id(),
                    'error' => $result['error'] ?? 'Unknown error',
                ]);
                return back()->with('error', 'Speech-to-text requires an API key. Please configure Google Cloud Speech or Azure Speech API in the admin panel under API Configuration.');
            }

            // Get transcript statistics
            $stats = $this->sttService->getTranscriptStats($result['transcript']);

            // Save transcription record
            $transcription = SpeechTranscription::create([
                'user_id' => auth()->id(),
                'transcript' => $result['transcript'],
                'language' => $language,
                'confidence' => $result['confidence'],
                'provider' => $result['provider'] ?? 'unknown',
                'duration' => $duration,
                'word_count' => $stats['word_count'],
                'metadata' => [
                    'file_name' => $audioFile->getClientOriginalName(),
                    'file_size' => $audioFile->getSize(),
                    'mime_type' => $audioFile->getMimeType(),
                    'words' => $result['words'] ?? [],
                ],
            ]);

            Log::info('Audio transcribed successfully', [
                'user_id' => auth()->id(),
                'transcription_id' => $transcription->id,
                'duration' => $duration,
                'word_count' => $stats['word_count'],
                'confidence' => $result['confidence'],
            ]);

            return view('features.speech-to-text-result', [
                'transcript' => $result['transcript'],
                'language' => $language,
                'confidence' => $result['confidence'],
                'provider' => $result['provider'] ?? 'unknown',
                'duration' => $duration,
                'stats' => $stats,
                'words' => $result['words'] ?? [],
                'transcription' => $transcription,
            ]);

        } catch (\Exception $e) {
            Log::error('Transcription exception', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Transcription failed. Please try again.');
        }
    }

    /**
     * Transcribe via AJAX
     */
    public function transcribeAjax(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:mp3,wav,ogg,flac,aac,m4a,webm|max:102400',
            'language' => 'required|string',
        ]);

        try {
            $audioFile = $request->file('audio');
            $language = $request->input('language', 'en-US');

            $result = $this->sttService->transcribe($audioFile->getRealPath(), $language);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'error' => $result['error'] ?? 'Transcription failed',
                ], 400);
            }

            $stats = $this->sttService->getTranscriptStats($result['transcript']);

            return response()->json([
                'success' => true,
                'transcript' => $result['transcript'],
                'confidence' => $result['confidence'],
                'provider' => $result['provider'] ?? 'unknown',
                'stats' => $stats,
                'words' => $result['words'] ?? [],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detect language from audio
     */
    public function detectLanguage(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:mp3,wav,ogg,flac,aac,m4a,webm|max:102400',
        ]);

        try {
            $audioFile = $request->file('audio');
            $result = $this->sttService->detectLanguage($audioFile->getRealPath());

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get supported languages
     */
    public function getLanguages()
    {
        $languages = $this->sttService->getSupportedLanguages();
        
        return response()->json([
            'success' => true,
            'languages' => $languages,
        ]);
    }

    /**
     * Show transcription history
     */
    public function history()
    {
        $transcriptions = SpeechTranscription::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('features.speech-to-text-history', compact('transcriptions'));
    }

    /**
     * Show transcription details
     */
    public function show(SpeechTranscription $transcription)
    {
        if ($transcription->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('features.speech-to-text-detail', compact('transcription'));
    }

    /**
     * Delete transcription
     */
    public function destroy(SpeechTranscription $transcription)
    {
        if ($transcription->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $transcription->delete();

        Log::info('Transcription deleted', [
            'user_id' => auth()->id(),
            'transcription_id' => $transcription->id,
        ]);

        return back()->with('success', 'Transcription deleted successfully.');
    }

    /**
     * Export transcription as text
     */
    public function export(SpeechTranscription $transcription)
    {
        if ($transcription->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $filename = 'transcription_' . $transcription->id . '.txt';
        
        return response($transcription->transcript)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Copy transcription to clipboard (AJAX)
     */
    public function copy(SpeechTranscription $transcription)
    {
        if ($transcription->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'transcript' => $transcription->transcript,
        ]);
    }

    /**
     * Edit transcription
     */
    public function edit(SpeechTranscription $transcription)
    {
        if ($transcription->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('features.speech-to-text-edit', compact('transcription'));
    }

    /**
     * Update transcription
     */
    public function update(Request $request, SpeechTranscription $transcription)
    {
        if ($transcription->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'transcript' => 'required|string|min:10',
        ]);

        $oldTranscript = $transcription->transcript;
        $transcription->update([
            'transcript' => $request->input('transcript'),
            'edited_at' => now(),
        ]);

        Log::info('Transcription edited', [
            'user_id' => auth()->id(),
            'transcription_id' => $transcription->id,
            'old_length' => strlen($oldTranscript),
            'new_length' => strlen($request->input('transcript')),
        ]);

        return back()->with('success', 'Transcription updated successfully.');
    }
}
