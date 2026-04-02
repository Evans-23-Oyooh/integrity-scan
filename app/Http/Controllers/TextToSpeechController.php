<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TextToSpeechService;
use Illuminate\Support\Facades\Storage;

class TextToSpeechController extends Controller
{
    private $ttsService;

    public function __construct(TextToSpeechService $ttsService)
    {
        $this->ttsService = $ttsService;
    }

    public function index()
    {
        $voices = $this->ttsService->getMarketingVoices();
        $clonedVoices = $this->ttsService->getClonedVoices();
        return view('features.text-to-speech', compact('voices', 'clonedVoices'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:5000',
            'voice_id' => 'required|string',
            'stability' => 'nullable|numeric|min:0|max:1',
            'similarity_boost' => 'nullable|numeric|min:0|max:1'
        ]);

        $result = $this->ttsService->generateSpeech(
            $request->text,
            $request->voice_id,
            $request->stability ?? 0.5,
            $request->similarity_boost ?? 0.75
        );

        return response()->json($result);
    }

    public function download($filename)
    {
        $path = storage_path('app/public/audio/' . $filename);
        
        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path);
    }

    public function cloneVoice(Request $request)
    {
        $request->validate([
            'voice_name' => 'required|string|max:100',
            'voice_description' => 'required|string|max:500',
            'audio_files.*' => 'required|file|mimes:mp3,wav,m4a|max:10240'
        ]);

        $result = $this->ttsService->cloneVoice(
            $request->voice_name,
            $request->voice_description,
            $request->file('audio_files')
        );

        return response()->json($result);
    }
}
