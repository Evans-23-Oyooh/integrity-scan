<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\SpeechTranscription;
use App\Services\TextToSpeechService;
use App\Services\SpeechToTextService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AudioAPIController extends Controller
{
    private TextToSpeechService $ttsService;
    private SpeechToTextService $sttService;
    
    public function __construct()
    {
        $this->ttsService = new TextToSpeechService();
        $this->sttService = new SpeechToTextService();
    }
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // TEXT-TO-SPEECH APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    /**
     * POST /api/v1/audio/text-to-speech/generate
     * Generate speech from text
     */
    public function generateSpeech(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:1|max:5000',
            'voice' => 'sometimes|string',
            'language' => 'sometimes|string',
            'speed' => 'sometimes|numeric|min:0.5|max:2.0',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $text = $request->input('text');
            $voice = $request->input('voice', 'default');
            $language = $request->input('language', 'en');
            $speed = $request->input('speed', 1.0);
            
            // Generate speech
            $audioPath = $this->ttsService->generate($text, $voice, $language, $speed);
            
            if (!$audioPath) {
                return response()->json(['success' => false, 'error' => 'Speech generation failed'], 500);
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'audio_url' => Storage::disk('public')->url($audioPath),
                    'text' => $text,
                    'voice' => $voice,
                    'language' => $language,
                    'speed' => $speed,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/audio/text-to-speech/{id}
     * Get speech
     */
    public function getSpeech($id)
    {
        // TODO: Implement speech retrieval
        return response()->json(['success' => false, 'error' => 'Not implemented'], 501);
    }
    
    /**
     * GET /api/v1/audio/text-to-speech
     * List all speeches
     */
    public function listSpeech(Request $request)
    {
        // TODO: Implement speech listing
        return response()->json([
            'success' => true,
            'data' => [],
        ]);
    }
    
    /**
     * DELETE /api/v1/audio/text-to-speech/{id}
     * Delete speech
     */
    public function deleteSpeech($id)
    {
        // TODO: Implement speech deletion
        return response()->json(['success' => true, 'message' => 'Speech deleted']);
    }
    
    /**
     * GET /api/v1/audio/text-to-speech/{id}/download
     * Download speech
     */
    public function downloadSpeech($id)
    {
        // TODO: Implement speech download
        return response()->json(['success' => false, 'error' => 'Not implemented'], 501);
    }
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // SPEECH-TO-TEXT APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    /**
     * POST /api/v1/audio/speech-to-text/transcribe
     * Transcribe audio to text
     */
    public function transcribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'audio' => 'required|file|mimes:mp3,wav,m4a,ogg|max:25600',
            'language' => 'sometimes|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $audioFile = $request->file('audio');
            $language = $request->input('language', 'en-US');
            
            // Transcribe audio
            $transcription = $this->sttService->transcribe($audioFile, $language);
            
            if (!$transcription) {
                return response()->json(['success' => false, 'error' => 'Transcription failed'], 500);
            }
            
            // Save to database
            $record = SpeechTranscription::create([
                'user_id' => auth()->id(),
                'audio_file' => $audioFile->store('transcriptions/' . auth()->id()),
                'transcription' => $transcription,
                'language' => $language,
                'duration' => 0, // TODO: Calculate duration
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $record->id,
                    'transcription' => $transcription,
                    'language' => $language,
                    'created_at' => $record->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/audio/speech-to-text/{id}
     * Get transcription
     */
    public function getTranscription($id)
    {
        $transcription = SpeechTranscription::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$transcription) {
            return response()->json(['success' => false, 'error' => 'Transcription not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $transcription->toArray(),
        ]);
    }
    
    /**
     * GET /api/v1/audio/speech-to-text
     * List all transcriptions
     */
    public function listTranscriptions(Request $request)
    {
        $transcriptions = SpeechTranscription::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $transcriptions->items(),
            'pagination' => [
                'total' => $transcriptions->total(),
                'per_page' => $transcriptions->perPage(),
                'current_page' => $transcriptions->currentPage(),
                'last_page' => $transcriptions->lastPage(),
            ],
        ]);
    }
    
    /**
     * PUT /api/v1/audio/speech-to-text/{id}
     * Update transcription
     */
    public function updateTranscription(Request $request, $id)
    {
        $transcription = SpeechTranscription::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$transcription) {
            return response()->json(['success' => false, 'error' => 'Transcription not found'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'transcription' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        $transcription->update(['transcription' => $request->input('transcription')]);
        
        return response()->json([
            'success' => true,
            'data' => $transcription->toArray(),
        ]);
    }
    
    /**
     * DELETE /api/v1/audio/speech-to-text/{id}
     * Delete transcription
     */
    public function deleteTranscription($id)
    {
        $transcription = SpeechTranscription::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$transcription) {
            return response()->json(['success' => false, 'error' => 'Transcription not found'], 404);
        }
        
        Storage::delete($transcription->audio_file);
        $transcription->delete();
        
        return response()->json(['success' => true, 'message' => 'Transcription deleted']);
    }
    
    /**
     * GET /api/v1/audio/speech-to-text/{id}/download
     * Download transcription
     */
    public function downloadTranscription($id)
    {
        $transcription = SpeechTranscription::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$transcription) {
            return response()->json(['success' => false, 'error' => 'Transcription not found'], 404);
        }
        
        return response()->streamDownload(function () use ($transcription) {
            echo $transcription->transcription;
        }, 'transcription.txt');
    }
}
