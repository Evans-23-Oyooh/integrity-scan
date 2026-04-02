<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\AIDetection;
use App\Models\PlagiarismCheck;
use App\Models\TextSummary;
use App\Models\SentimentAnalysis;
use App\Models\TextStatistic;
use App\Models\Document;
use App\Models\ShortenedUrl;
use App\Models\SpeechTranscription;
use Illuminate\Http\Request;

class AnalyticsAPIController extends Controller
{
    /**
     * GET /api/v1/analytics/dashboard
     * Get dashboard analytics
     */
    public function dashboard()
    {
        $userId = auth()->id();
        
        return response()->json([
            'success' => true,
            'data' => [
                'ai_detections' => AIDetection::where('user_id', $userId)->count(),
                'plagiarism_checks' => PlagiarismCheck::where('user_id', $userId)->count(),
                'text_summaries' => TextSummary::where('user_id', $userId)->count(),
                'sentiment_analyses' => SentimentAnalysis::where('user_id', $userId)->count(),
                'documents' => Document::where('user_id', $userId)->count(),
                'shortened_urls' => ShortenedUrl::where('user_id', $userId)->count(),
                'transcriptions' => SpeechTranscription::where('user_id', $userId)->count(),
                'today' => [
                    'ai_detections' => AIDetection::where('user_id', $userId)
                        ->whereDate('created_at', today())
                        ->count(),
                    'plagiarism_checks' => PlagiarismCheck::where('user_id', $userId)
                        ->whereDate('created_at', today())
                        ->count(),
                ],
            ],
        ]);
    }
    
    /**
     * GET /api/v1/analytics/usage
     * Get usage analytics
     */
    public function usage(Request $request)
    {
        $days = $request->input('days', 30);
        $userId = auth()->id();
        
        $aiDetections = AIDetection::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->count();
        
        $plagiarismChecks = PlagiarismCheck::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->count();
        
        $summaries = TextSummary::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->count();
        
        $sentiments = SentimentAnalysis::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'period_days' => $days,
                'ai_detections' => $aiDetections,
                'plagiarism_checks' => $plagiarismChecks,
                'text_summaries' => $summaries,
                'sentiment_analyses' => $sentiments,
                'total_operations' => $aiDetections + $plagiarismChecks + $summaries + $sentiments,
            ],
        ]);
    }
    
    /**
     * GET /api/v1/analytics/documents
     * Get document analytics
     */
    public function documents(Request $request)
    {
        $userId = auth()->id();
        
        $documents = Document::where('user_id', $userId)->get();
        
        $totalSize = $documents->sum('file_size');
        $byType = $documents->groupBy('mime_type')->map->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_documents' => $documents->count(),
                'total_size_bytes' => $totalSize,
                'total_size_mb' => round($totalSize / (1024 * 1024), 2),
                'by_type' => $byType,
                'recent' => $documents->sortByDesc('created_at')->take(5)->values(),
            ],
        ]);
    }
    
    /**
     * GET /api/v1/analytics/features
     * Get feature usage analytics
     */
    public function features(Request $request)
    {
        $days = $request->input('days', 30);
        $userId = auth()->id();
        
        return response()->json([
            'success' => true,
            'data' => [
                'ai_detection' => [
                    'total_uses' => AIDetection::where('user_id', $userId)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->count(),
                    'average_score' => round(AIDetection::where('user_id', $userId)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->avg('ai_score'), 2),
                ],
                'plagiarism_check' => [
                    'total_uses' => PlagiarismCheck::where('user_id', $userId)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->count(),
                    'average_score' => round(PlagiarismCheck::where('user_id', $userId)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->avg('plagiarism_score'), 2),
                ],
                'text_summary' => [
                    'total_uses' => TextSummary::where('user_id', $userId)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->count(),
                    'average_compression' => round(TextSummary::where('user_id', $userId)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->avg('compression_ratio'), 2),
                ],
                'sentiment_analysis' => [
                    'total_uses' => SentimentAnalysis::where('user_id', $userId)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->count(),
                ],
            ],
        ]);
    }
    
    /**
     * GET /api/v1/analytics/export
     * Export analytics data
     */
    public function export(Request $request)
    {
        $format = $request->input('format', 'json');
        $userId = auth()->id();
        
        $data = [
            'ai_detections' => AIDetection::where('user_id', $userId)->get(),
            'plagiarism_checks' => PlagiarismCheck::where('user_id', $userId)->get(),
            'text_summaries' => TextSummary::where('user_id', $userId)->get(),
            'sentiment_analyses' => SentimentAnalysis::where('user_id', $userId)->get(),
            'documents' => Document::where('user_id', $userId)->get(),
        ];
        
        if ($format === 'csv') {
            // TODO: Implement CSV export
            return response()->json(['success' => false, 'error' => 'CSV export not yet implemented'], 501);
        }
        
        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
