<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIDetector;
use App\Services\PythonMLService;
use App\Services\SecureFileHandler;
use App\Services\AnalysisCache;
use App\Models\AIDetection;

class AIDetectionController extends Controller
{
    private AIDetector $detector;
    private PythonMLService $ml;
    private SecureFileHandler $fileHandler;
    private AnalysisCache $cache;

    public function __construct()
    {
        $this->detector = new AIDetector();
        $this->ml = new PythonMLService();
        $this->fileHandler = new SecureFileHandler();
        $this->cache = new AnalysisCache();
    }

    public function index()
    {
        $recentDetections = AIDetection::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('features.ai-detection', compact('recentDetections'));
    }

    public function detect(Request $request)
    {
        $request->validate([
            'text' => 'required_without:document|nullable|string|min:10',
            'document' => 'required_without:text|nullable|file|mimes:txt,pdf,doc,docx|max:4096'
        ]);

        $text = $request->input('text');
        
        if ($request->hasFile('document')) {
            try {
                $text = $this->fileHandler->validateAndExtractText($request->file('document'));
            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        if (empty(trim($text)) || strlen(trim($text)) < 10) {
            return back()->with('error', 'Text must be at least 10 characters long.');
        }

        // Check cache first
        if ($this->cache->has($text)) {
            $result = $this->cache->get($text);
        } else {
            // Use Python ML model if available, fall back to PHP heuristics
            if ($this->ml->isAvailable()) {
                $mlResult = $this->ml->detectAI($text);
            }

            $result = isset($mlResult) && $mlResult !== null
                ? $mlResult
                : $this->detector->detectAI($text);

            // Normalise: PHP service returns markers array; ML service does not
            $result['markers'] = $result['markers'] ?? [];
            
            // Cache the result
            $this->cache->put($text, $result);
        }

        $detection = AIDetection::create([
            'user_id' => auth()->id(),
            'text' => $text,
            'ai_probability' => $result['ai_score'],
            'is_ai_generated' => $result['is_ai_generated']
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'ai_score'       => $result['ai_score'],
                'is_ai_generated'=> $result['is_ai_generated'],
                'confidence'     => $result['confidence'],
                'markers'        => $result['markers'],
                'summary'        => $result['summary'],
                'word_count'     => str_word_count($text),
                'char_count'     => strlen($text),
                'sentence_count' => count(preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY)),
            ]);
        }

        return view('features.ai-detection-result', [
            'text' => $text,
            'ai_score' => $result['ai_score'],
            'is_ai_generated' => $result['is_ai_generated'],
            'confidence' => $result['confidence'],
            'markers' => $result['markers'],
            'summary' => $result['summary'],
            'word_count' => str_word_count($text),
            'char_count' => strlen($text),
            'sentence_count' => count(preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY)),
            'detection' => $detection
        ]);
    }

    public function recentAjax()
    {
        try {
            $detections = AIDetection::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(fn($detection) => [
                    'id' => $detection->id,
                    'text' => $detection->text,
                    'ai_probability' => $detection->ai_probability,
                    'is_ai_generated' => $detection->is_ai_generated,
                    'created_at' => $detection->created_at->toIso8601String(),
                ]);

            return response()->json(['detections' => $detections]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load recent detections'], 500);
        }
    }
