<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\TextSummary;
use App\Models\SentimentAnalysis;
use App\Models\TextStatistic;
use App\Services\PythonMLService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TextAnalysisAPIController extends Controller
{
    private PythonMLService $mlService;
    
    public function __construct()
    {
        $this->mlService = new PythonMLService();
    }
    
    /**
     * POST /api/v1/text-analysis/summarize
     * Summarize text
     */
    public function summarize(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:50|max:50000',
            'max_length' => 'sometimes|integer|min:30|max:500',
            'min_length' => 'sometimes|integer|min:10|max:200',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $result = $this->mlService->summarize(
                $request->input('text'),
                $request->input('max_length', 150),
                $request->input('min_length', 40)
            );
            
            if (!$result) {
                return response()->json(['success' => false, 'error' => 'Summarization failed'], 500);
            }
            
            // Save to database
            $summary = TextSummary::create([
                'user_id' => auth()->id(),
                'original_text' => $request->input('text'),
                'summary_text' => $result['summary'],
                'original_length' => $result['original_length'],
                'summary_length' => $result['summary_length'],
                'compression_ratio' => $result['compression_ratio'],
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $summary->id,
                    'summary' => $result['summary'],
                    'original_length' => $result['original_length'],
                    'summary_length' => $result['summary_length'],
                    'compression_ratio' => $result['compression_ratio'],
                    'created_at' => $summary->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/text-analysis/summary/{id}
     * Get specific summary
     */
    public function getSummary($id)
    {
        $summary = TextSummary::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$summary) {
            return response()->json(['success' => false, 'error' => 'Summary not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $summary->id,
                'original_text' => $summary->original_text,
                'summary_text' => $summary->summary_text,
                'original_length' => $summary->original_length,
                'summary_length' => $summary->summary_length,
                'compression_ratio' => $summary->compression_ratio,
                'created_at' => $summary->created_at,
            ],
        ]);
    }
    
    /**
     * GET /api/v1/text-analysis/summaries
     * List all summaries
     */
    public function listSummaries(Request $request)
    {
        $summaries = TextSummary::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $summaries->items(),
            'pagination' => [
                'total' => $summaries->total(),
                'per_page' => $summaries->perPage(),
                'current_page' => $summaries->currentPage(),
                'last_page' => $summaries->lastPage(),
            ],
        ]);
    }
    
    /**
     * DELETE /api/v1/text-analysis/summary/{id}
     * Delete summary
     */
    public function deleteSummary($id)
    {
        $summary = TextSummary::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$summary) {
            return response()->json(['success' => false, 'error' => 'Summary not found'], 404);
        }
        
        $summary->delete();
        
        return response()->json(['success' => true, 'message' => 'Summary deleted']);
    }
    
    /**
     * POST /api/v1/text-analysis/sentiment
     * Analyze sentiment
     */
    public function analyzeSentiment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:5|max:50000',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $result = $this->mlService->analyzeSentiment($request->input('text'));
            
            if (!$result) {
                return response()->json(['success' => false, 'error' => 'Sentiment analysis failed'], 500);
            }
            
            // Save to database
            $sentiment = SentimentAnalysis::create([
                'user_id' => auth()->id(),
                'text' => $request->input('text'),
                'sentiment' => $result['sentiment'],
                'positive_percent' => $result['positive_percent'],
                'negative_percent' => $result['negative_percent'],
                'neutral_percent' => $result['neutral_percent'],
                'confidence' => $result['confidence'],
                'polarity_score' => $result['polarity_score'],
                'subjectivity_score' => $result['subjectivity_score'],
                'dominant_emotion' => $result['dominant_emotion'],
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $sentiment->id,
                    'sentiment' => $result['sentiment'],
                    'positive_percent' => $result['positive_percent'],
                    'negative_percent' => $result['negative_percent'],
                    'neutral_percent' => $result['neutral_percent'],
                    'confidence' => $result['confidence'],
                    'polarity_score' => $result['polarity_score'],
                    'dominant_emotion' => $result['dominant_emotion'],
                    'created_at' => $sentiment->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/text-analysis/sentiment/{id}
     * Get specific sentiment analysis
     */
    public function getSentiment($id)
    {
        $sentiment = SentimentAnalysis::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$sentiment) {
            return response()->json(['success' => false, 'error' => 'Sentiment analysis not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $sentiment->toArray(),
        ]);
    }
    
    /**
     * GET /api/v1/text-analysis/sentiments
     * List all sentiment analyses
     */
    public function listSentiments(Request $request)
    {
        $sentiments = SentimentAnalysis::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $sentiments->items(),
            'pagination' => [
                'total' => $sentiments->total(),
                'per_page' => $sentiments->perPage(),
                'current_page' => $sentiments->currentPage(),
                'last_page' => $sentiments->lastPage(),
            ],
        ]);
    }
    
    /**
     * POST /api/v1/text-analysis/statistics
     * Analyze text statistics
     */
    public function analyzeStatistics(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:10|max:50000',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $text = $request->input('text');
            
            // Calculate statistics
            $words = str_word_count($text);
            $characters = strlen($text);
            $charactersNoSpaces = strlen(str_replace(' ', '', $text));
            $sentences = count(array_filter(preg_split('/[.!?]+/', $text)));
            $paragraphs = count(array_filter(explode("\n\n", $text)));
            $avgWordLength = $words > 0 ? round($charactersNoSpaces / $words, 2) : 0;
            $avgSentenceLength = $sentences > 0 ? round($words / $sentences, 2) : 0;
            $readingTime = ceil($words / 200); // Average reading speed
            
            // Save to database
            $stats = TextStatistic::create([
                'user_id' => auth()->id(),
                'text' => $text,
                'word_count' => $words,
                'character_count' => $characters,
                'character_count_no_spaces' => $charactersNoSpaces,
                'sentence_count' => $sentences,
                'paragraph_count' => $paragraphs,
                'average_word_length' => $avgWordLength,
                'average_sentence_length' => $avgSentenceLength,
                'reading_time_minutes' => $readingTime,
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $stats->id,
                    'word_count' => $words,
                    'character_count' => $characters,
                    'character_count_no_spaces' => $charactersNoSpaces,
                    'sentence_count' => $sentences,
                    'paragraph_count' => $paragraphs,
                    'average_word_length' => $avgWordLength,
                    'average_sentence_length' => $avgSentenceLength,
                    'reading_time_minutes' => $readingTime,
                    'created_at' => $stats->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/text-analysis/statistics/{id}
     * Get specific statistics
     */
    public function getStatistics($id)
    {
        $stats = TextStatistic::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$stats) {
            return response()->json(['success' => false, 'error' => 'Statistics not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $stats->toArray(),
        ]);
    }
    
    /**
     * GET /api/v1/text-analysis/statistics-list
     * List all statistics
     */
    public function listStatistics(Request $request)
    {
        $stats = TextStatistic::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $stats->items(),
            'pagination' => [
                'total' => $stats->total(),
                'per_page' => $stats->perPage(),
                'current_page' => $stats->currentPage(),
                'last_page' => $stats->lastPage(),
            ],
        ]);
    }
}
