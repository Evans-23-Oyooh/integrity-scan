<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RailwayAIService;
use App\Services\AccuracyTracker;

class TextAnalysisController extends Controller
{
    private RailwayAIService $railwayAI;
    private AccuracyTracker $accuracyTracker;

    public function __construct()
    {
        $this->railwayAI = new RailwayAIService();
        $this->accuracyTracker = new AccuracyTracker();
    }

    /**
     * Sentiment Analysis Page
     */
    public function sentimentIndex()
    {
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('sentiment_analysis');
        return view('features.sentiment-analysis', compact('accuracy'));
    }

    /**
     * Analyze sentiment via AJAX
     */
    public function analyzeSentimentAjax(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:10']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->analyzeSentiment($text);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('sentiment_analysis', $result);
            
            // Add accuracy rating to response
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('sentiment_analysis');

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Analyze sentiment (full page)
     */
    public function analyzeSentiment(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:10']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->analyzeSentiment($text);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('sentiment_analysis', $result);
            
            $accuracy = $this->accuracyTracker->getFeatureAccuracy('sentiment_analysis');

            return view('features.sentiment-result', [
                'text' => $text,
                'sentiment' => $result['sentiment'] ?? 'neutral',
                'confidence' => $result['confidence'] ?? 'Unknown',
                'polarity_score' => $result['polarity_score'] ?? 0,
                'positive_percent' => $result['positive_percent'] ?? 0,
                'negative_percent' => $result['negative_percent'] ?? 0,
                'neutral_percent' => $result['neutral_percent'] ?? 0,
                'dominant_emotion' => $result['dominant_emotion'] ?? 'none',
                'emotion_scores' => $result['emotion_scores'] ?? [],
                'word_count' => str_word_count($text),
                'char_count' => strlen($text),
                'accuracy' => $accuracy,
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Sentiment analysis failed: ' . $e->getMessage());
        }
    }

    /**
     * Text Summarization Page
     */
    public function summaryIndex()
    {
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('text_summary');
        return view('features.text-summary', compact('accuracy'));
    }

    /**
     * Summarize text via AJAX
     */
    public function summarizeAjax(Request $request)
    {
        try {
            $request->validate([
                'text' => 'required|string|min:50',
                'max_length' => 'nullable|integer|min:30|max:500',
                'min_length' => 'nullable|integer|min:10|max:200',
            ]);

            $text = trim($request->input('text'));
            $maxLength = (int) $request->input('max_length', 150);
            $minLength = (int) $request->input('min_length', 40);

            $result = $this->railwayAI->summarizeText($text, $maxLength, $minLength);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('text_summary', $result);
            
            // Add accuracy rating
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('text_summary');

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Summarize text (full page)
     */
    public function summarize(Request $request)
    {
        try {
            $request->validate([
                'text' => 'required|string|min:50',
                'max_length' => 'nullable|integer|min:30|max:500',
                'min_length' => 'nullable|integer|min:10|max:200',
            ]);

            $text = trim($request->input('text'));
            $maxLength = (int) $request->input('max_length', 150);
            $minLength = (int) $request->input('min_length', 40);

            $result = $this->railwayAI->summarizeText($text, $maxLength, $minLength);

            return view('features.summary-result', [
                'original_text' => $text,
                'summary' => $result['summary'] ?? $text,
                'original_length' => $result['original_length'] ?? strlen($text),
                'summary_length' => $result['summary_length'] ?? strlen($result['summary'] ?? ''),
                'compression_ratio' => $result['compression_ratio'] ?? 0,
                'sentences_original' => $result['sentences_original'] ?? 0,
                'sentences_summary' => $result['sentences_summary'] ?? 0,
                'word_count_original' => str_word_count($text),
                'word_count_summary' => str_word_count($result['summary'] ?? ''),
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Text summarization failed: ' . $e->getMessage());
        }
    }

    /**
     * Text Statistics Page
     */
    public function statisticsIndex()
    {
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('text_statistics');
        return view('features.text-statistics', compact('accuracy'));
    }

    /**
     * Get text statistics via AJAX
     */
    public function getStatisticsAjax(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:1']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->getStatistics($text);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('text_statistics', $result);
            
            // Add accuracy rating
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('text_statistics');

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get text statistics (full page)
     */
    public function getStatistics(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:1']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->getStatistics($text);

            return view('features.statistics-result', [
                'text' => $text,
                'statistics' => $result,
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Statistics calculation failed: ' . $e->getMessage());
        }
    }

    /**
     * AI Detection Page
     */
    public function aiDetectionIndex()
    {
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('ai_detection');
        return view('features.ai-detection', compact('accuracy'));
    }

    /**
     * Detect AI-generated text via AJAX
     */
    public function detectAIAjax(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:10']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->detectAI($text);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('ai_detection', $result);
            
            // Add accuracy rating
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('ai_detection');

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Detect AI-generated text (full page)
     */
    public function detectAI(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:10']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->detectAI($text);

            return view('features.ai-detection-result', [
                'text' => $text,
                'ai_score' => $result['ai_score'] ?? 0,
                'is_ai_generated' => $result['is_ai_generated'] ?? false,
                'confidence' => $result['confidence'] ?? 'Unknown',
                'summary' => $result['summary'] ?? 'Unable to analyze',
                'word_count' => str_word_count($text),
                'char_count' => strlen($text),
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'AI detection failed: ' . $e->getMessage());
        }
    }

    /**
     * AI Humanizer Page
     */
    public function humanizeIndex()
    {
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('ai_humanizer');
        return view('features.ai-humanizer', compact('accuracy'));
    }

    /**
     * Humanize AI text via AJAX
     */
    public function humanizeAjax(Request $request)
    {
        try {
            $request->validate([
                'text' => 'required|string|min:10',
                'intensity' => 'nullable|in:light,moderate,aggressive',
            ]);

            $text = trim($request->input('text'));
            $intensity = $request->input('intensity', 'moderate');

            $result = $this->railwayAI->humanizeText($text, $intensity);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('ai_humanizer', $result);
            
            // Add accuracy rating
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('ai_humanizer');

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Humanize AI text (full page)
     */
    public function humanize(Request $request)
    {
        try {
            $request->validate([
                'text' => 'required|string|min:10',
                'intensity' => 'nullable|in:light,moderate,aggressive',
            ]);

            $text = trim($request->input('text'));
            $intensity = $request->input('intensity', 'moderate');

            $result = $this->railwayAI->humanizeText($text, $intensity);

            return view('features.humanizer-result', [
                'original_text' => $text,
                'humanized_text' => $result['humanized'] ?? $text,
                'intensity' => $intensity,
                'word_count_original' => str_word_count($text),
                'word_count_humanized' => str_word_count($result['humanized'] ?? ''),
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Text humanization failed: ' . $e->getMessage());
        }
    }
}
