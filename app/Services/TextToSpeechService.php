<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class TextToSpeechService
{
    private $apiKey;
    private $baseUrl = 'https://api.elevenlabs.io/v1';

    public function __construct()
    {
        $this->apiKey = env('ELEVENLABS_API_KEY');
    }

    public function getMarketingVoices()
    {
        if (!$this->apiKey || $this->apiKey === 'your_elevenlabs_api_key_here') {
            return $this->getDefaultVoices();
        }

        try {
            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey
            ])->get($this->baseUrl . '/voices');

            if ($response->successful()) {
                return $response->json()['voices'];
            }
        } catch (\Exception $e) {
            \Log::error('ElevenLabs API error: ' . $e->getMessage());
        }

        return $this->getDefaultVoices();
    }

    public function getDefaultVoices()
    {
        return [
            ['voice_id' => 'EXAVITQu4vr4xnSDxMaL', 'name' => 'Sarah - Professional Female', 'category' => 'marketing'],
            ['voice_id' => 'VR6AewLTigWG4xSOukaG', 'name' => 'Arnold - Deep Male', 'category' => 'marketing'],
            ['voice_id' => 'pNInz6obpgDQGcFmaJgB', 'name' => 'Adam - Energetic Male', 'category' => 'marketing'],
            ['voice_id' => 'ThT5KcBeYPX3keUQqHPh', 'name' => 'Dorothy - Warm Female', 'category' => 'marketing'],
            ['voice_id' => 'IKne3meq5aSn9XLyUdCD', 'name' => 'Charlie - Friendly Male', 'category' => 'marketing'],
            ['voice_id' => 'XB0fDUnXU5powFXDhCwa', 'name' => 'Charlotte - British Female', 'category' => 'marketing'],
            ['voice_id' => 'iP95p4xoKVk53GoZ742B', 'name' => 'Chris - American Male', 'category' => 'marketing'],
            ['voice_id' => 'onwK4e9ZLuTAKqWW03F9', 'name' => 'Daniel - Narrator Male', 'category' => 'marketing'],
        ];
    }

    public function generateSpeech($text, $voiceId, $stability = 0.5, $similarityBoost = 0.75)
    {
        if (!$this->apiKey || $this->apiKey === 'your_elevenlabs_api_key_here') {
            return ['success' => false, 'error' => 'API key not configured'];
        }

        try {
            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey,
                'Content-Type' => 'application/json'
            ])->post($this->baseUrl . "/text-to-speech/{$voiceId}", [
                'text' => $text,
                'model_id' => 'eleven_monolingual_v1',
                'voice_settings' => [
                    'stability' => $stability,
                    'similarity_boost' => $similarityBoost
                ]
            ]);

            if ($response->successful()) {
                $filename = 'tts_' . time() . '_' . uniqid() . '.mp3';
                Storage::disk('public')->put('audio/' . $filename, $response->body());
                
                return [
                    'success' => true,
                    'filename' => $filename,
                    'url' => asset('storage/audio/' . $filename)
                ];
            }

            return ['success' => false, 'error' => 'API request failed'];
        } catch (\Exception $e) {
            \Log::error('TTS generation error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function cloneVoice($name, $description, $audioFiles)
    {
        if (!$this->apiKey || $this->apiKey === 'your_elevenlabs_api_key_here') {
            return ['success' => false, 'error' => 'API key not configured'];
        }

        try {
            $multipart = [
                ['name' => 'name', 'contents' => $name],
                ['name' => 'description', 'contents' => $description],
            ];

            foreach ($audioFiles as $index => $file) {
                $multipart[] = [
                    'name' => 'files',
                    'contents' => fopen($file->getRealPath(), 'r'),
                    'filename' => $file->getClientOriginalName()
                ];
            }

            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey
            ])->asMultipart()->post($this->baseUrl . '/voices/add', $multipart);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'voice_id' => $response->json()['voice_id'],
                    'message' => 'Voice cloned successfully'
                ];
            }

            return ['success' => false, 'error' => 'Voice cloning failed'];
        } catch (\Exception $e) {
            \Log::error('Voice cloning error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getClonedVoices()
    {
        if (!$this->apiKey || $this->apiKey === 'your_elevenlabs_api_key_here') {
            return [];
        }

        try {
            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey
            ])->get($this->baseUrl . '/voices');

            if ($response->successful()) {
                $voices = $response->json()['voices'];
                return array_filter($voices, function($voice) {
                    return $voice['category'] === 'cloned';
                });
            }
        } catch (\Exception $e) {
            \Log::error('Get cloned voices error: ' . $e->getMessage());
        }

        return [];
    }
}
