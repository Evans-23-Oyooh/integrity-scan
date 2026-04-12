<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\InternalAPIService;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Internal API Controller
 * 
 * Provides REST API endpoints for all internal services
 * Can be accessed at /api/internal/*
 */
class InternalAPIController extends Controller
{
    private InternalAPIService $apiService;
    
    public function __construct()
    {
        $this->apiService = new InternalAPIService();
    }
    
    /**
     * GET /api/internal/status
     * Get status of all internal APIs
     */
    public function status()
    {
        return response()->json([
            'success' => true,
            'apis' => $this->apiService->getAPIStatus(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
    
    /**
     * POST /api/internal/ai-detection
     * Detect AI-generated text
     */
    public function detectAI(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:10|max:50000',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $result = $this->apiService->detectAI($request->input('text'));
        
        return response()->json($result);
    }
    
    /**
     * POST /api/internal/humanize
     * Humanize AI-generated text
     */
    public function humanize(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:10|max:50000',
            'intensity' => 'sometimes|in:light,moderate,aggressive',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $intensity = $request->input('intensity', 'moderate');
        $result = $this->apiService->humanizeText($request->input('text'), $intensity);
        
        return response()->json($result);
    }
    
    /**
     * POST /api/internal/plagiarism
     * Check for plagiarism
     */
    public function plagiarism(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:10|max:50000',
            'check_database' => 'sometimes|boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $documents = [];
        
        // Check against database documents if requested
        if ($request->input('check_database', true)) {
            $documents = Document::where('user_id', '!=', auth()->id())
                ->orWhereNull('user_id')
                ->get();
        }
        
        $result = $this->apiService->detectPlagiarism($request->input('text'), $documents->toArray());
        
        return response()->json($result);
    }
    
    /**
     * POST /api/internal/shorten-url
     * Shorten a URL
     */
    public function shortenURL(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'url' => 'required|url|max:2048',
            'custom_slug' => 'sometimes|string|min:3|max:50',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $result = $this->apiService->shortenURL(
            $request->input('url'),
            $request->input('custom_slug')
        );
        
        return response()->json($result);
    }
    
    /**
     * GET /api/internal/docs
     * Get API documentation
     */
    public function docs()
    {
        return response()->json([
            'success' => true,
            'version' => '2.0',
            'endpoints' => [
                [
                    'method' => 'GET',
                    'path' => '/api/internal/status',
                    'description' => 'Get status of all internal APIs',
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/internal/ai-detection',
                    'description' => 'Detect AI-generated text',
                    'parameters' => ['text' => 'string (required)'],
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/internal/humanize',
                    'description' => 'Humanize AI-generated text',
                    'parameters' => ['text' => 'string (required)', 'intensity' => 'light|moderate|aggressive'],
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/internal/plagiarism',
                    'description' => 'Check for plagiarism',
                    'parameters' => ['text' => 'string (required)', 'check_database' => 'boolean'],
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/internal/shorten-url',
                    'description' => 'Shorten a URL',
                    'parameters' => ['url' => 'string (required)', 'custom_slug' => 'string (optional)'],
                ],
            ],
        ]);
    }

    /**
     * POST /api/internal/translate
     * Translate text to target language using Gemini API
     */
    public function translate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:1|max:5000',
            'target_lang' => 'required|string|max:10',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first(),
            ], 400);
        }
        
        try {
            $text = $request->input('text');
            $targetLang = $request->input('target_lang');
            
            // Language names mapping
            $langNames = [
                'en' => 'English', 'es' => 'Spanish', 'fr' => 'French', 'de' => 'German',
                'it' => 'Italian', 'pt' => 'Portuguese', 'ja' => 'Japanese', 
                'zh' => 'Chinese (Simplified)', 'zh-TW' => 'Chinese (Traditional)', 
                'ko' => 'Korean', 'ru' => 'Russian', 'ar' => 'Arabic',
                'hi' => 'Hindi', 'nl' => 'Dutch', 'pl' => 'Polish', 
                'tr' => 'Turkish', 'vi' => 'Vietnamese', 'sw' => 'Swahili', 'th' => 'Thai'
            ];
            
            $targetLanguageName = $langNames[$targetLang] ?? $targetLang;
            
            // Use Gemini API for translation
            $geminiApiKey = config('services.gemini.api_key');
            
            if (!$geminiApiKey) {
                return response()->json([
                    'success' => false,
                    'error' => 'Translation service not configured',
                ], 500);
            }
            
            $prompt = "Translate the following text to {$targetLanguageName}. Only provide the translation, no explanations:\n\n{$text}";
            
            $response = \Illuminate\Support\Facades\Http::timeout(30)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key={$geminiApiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 1000,
                    ]
                ]
            );
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $translatedText = trim($data['candidates'][0]['content']['parts'][0]['text']);
                    
                    return response()->json([
                        'success' => true,
                        'translated_text' => $translatedText,
                        'source_text' => $text,
                        'target_lang' => $targetLang,
                        'target_lang_name' => $targetLanguageName,
                    ]);
                }
            }
            
            return response()->json([
                'success' => false,
                'error' => 'Translation failed',
            ], 500);
            
        } catch (\Exception $e) {
            \Log::error('Translation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Translation service error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
