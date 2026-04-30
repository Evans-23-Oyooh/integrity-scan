<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RailwayAIService;
use App\Services\AccuracyTracker;

class TextAnalysisController extends Controller
{
    private ?RailwayAIService $railwayAI = null;
    private AccuracyTracker $accuracyTracker;

    public function __construct()
    {
        try {
            $this->railwayAI = new RailwayAIService();
        } catch (\Exception $e) {
            \Log::warning('RailwayAIService initialization failed', ['error' => $e->getMessage()]);
            $this->railwayAI = null;
        }
        $this->accuracyTracker = new AccuracyTracker();
    }

    /**
     * Sentiment Analysis Page
     */
    public function sentiment()
    {
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('sentiment_analysis');
        $recentAnalyses = collect();
        return view('features.sentiment-analysis', compact('accuracy', 'recentAnalyses'));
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
    public function analyze(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:10']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->analyzeSentiment($text);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('sentiment_analysis', $result);
            
            $accuracy = $this->accuracyTracker->getFeatureAccuracy('sentiment_analysis');

            // Map API response to view variables with defaults
            $positiveScore = (int) ($result['positive_score'] ?? 0);
            $negativeScore = (int) ($result['negative_score'] ?? 0);
            $data = [
                'text' => $text,
                'accuracy' => $accuracy,
                'word_count' => str_word_count($text),
                'char_count' => strlen($text),
                'total_words' => str_word_count($text),
                'sentiment' => $result['sentiment'] ?? 'neutral',
                'confidence' => (float) ($result['confidence'] ?? 0.5),
                'intensity' => $result['intensity'] ?? 'moderate',
                'polarity_score' => (float) ($result['polarity_score'] ?? 0),
                'positive_percent' => $positiveScore,
                'negative_percent' => $negativeScore,
                'neutral_percent' => 100 - $positiveScore - $negativeScore,
                'subjectivity_score' => (float) ($result['subjectivity_score'] ?? 0.5),
                'context_aware_score' => (float) ($result['context_aware_score'] ?? 0.5),
                'emotion_scores' => $result['emotion_scores'] ?? [
                    'joy' => 0,
                    'sadness' => 0,
                    'anger' => 0,
                    'fear' => 0,
                    'surprise' => 0,
                    'disgust' => 0
                ],
                'dominant_emotion' => $result['dominant_emotion'] ?? 'neutral',
                'positive_words' => $result['positive_words'] ?? [],
                'negative_words' => $result['negative_words'] ?? [],
                'aspects' => $result['aspects'] ?? [],
            ];

            return view('features.sentiment-analysis-result', $data);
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
                'text' => 'required|string|min:100',
                'method' => 'nullable|in:extractive,abstractive',
                'sentences' => 'nullable|integer|min:2|max:7',
            ], [
                'text.min' => 'Text must be at least 100 characters long for summarization.'
            ]);

            $text = trim($request->input('text'));
            $method = $request->input('method', 'extractive');
            $sentences = (int) $request->input('sentences', 3);
            
            // Convert sentences to length parameters
            $maxLength = max(40, $sentences * 50);
            $minLength = max(20, $sentences * 20);

            $result = $this->railwayAI->summarizeText($text, $maxLength, $minLength, $method);
            
            // Check if there was an error
            if ($result['error'] ?? false) {
                return response()->json([
                    'error' => true,
                    'error_message' => $result['error_message'] ?? 'Failed to generate summary',
                    'summary' => null
                ], 500);
            }
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('text_summary', $result);
            
            // Add accuracy rating
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('text_summary');
            $result['method'] = $method;
            $result['sentences_requested'] = $sentences;

            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => true,
                'error_message' => $e->validator->errors()->first(),
                'summary' => null
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'error_message' => 'Summarization failed: ' . $e->getMessage(),
                'summary' => null
            ], 500);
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
                'method' => 'nullable|in:extractive,abstractive',
                'sentences' => 'nullable|integer|min:2|max:7',
            ]);

            $text = trim($request->input('text'));
            $method = $request->input('method', 'extractive');
            $sentences = (int) $request->input('sentences', 3);
            
            // Convert sentences to length parameters
            $maxLength = max(40, $sentences * 50);
            $minLength = max(20, $sentences * 20);

            $result = $this->railwayAI->summarizeText($text, $maxLength, $minLength, $method);
            
            // Check if there was an error
            if ($result['error'] ?? false) {
                return back()->with('error', $result['error_message'] ?? 'Text summarization failed. Please try again.');
            }

            return view('features.text-summary-result', array_merge(
                [
                    'original_text' => $text,
                    'method' => $method,
                    'word_count_original' => str_word_count($text),
                    'word_count_summary' => str_word_count($result['summary'] ?? ''),
                ],
                $result
            ));
        } catch (\Exception $e) {
            return back()->with('error', 'Text summarization failed: ' . $e->getMessage());
        }
    }

    /**
     * Summary page index
     */
    public function summary()
    {
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('text_summary');
        return view('features.text-summary', compact('accuracy'));
    }

    /**
     * Text Statistics Page
     */
    public function statistics()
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
    public function calculate(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:1']);

            $text = trim($request->input('text'));
            $result = $this->railwayAI->getStatistics($text);

            // Map API response to view variables
            $data = [
                'text' => $text,
                'words' => $result['word_count'] ?? 0,
                'characters' => $result['character_count'] ?? 0,
                'characters_no_spaces' => ($result['character_count'] ?? 0) - substr_count($text, ' '),
                'sentences' => $result['sentence_count'] ?? 0,
                'paragraphs' => $result['paragraph_count'] ?? 0,
                'syllables' => $result['syllable_count'] ?? 0,
                'flesch_reading_ease' => round($result['flesch_reading_ease'] ?? 0, 1),
                'flesch_kincaid_grade' => round($result['flesch_kincaid_grade'] ?? 0, 1),
                'gunning_fog' => round(($result['flesch_kincaid_grade'] ?? 0) * 0.4 + 5.89, 1),
                'avg_word_length' => round($result['average_word_length'] ?? 0, 1),
                'avg_sentence_length' => round($result['average_sentence_length'] ?? 0, 1),
                'avg_paragraph_length' => round(($result['word_count'] ?? 0) / max(1, $result['paragraph_count'] ?? 1), 1),
                'unique_words' => $result['unique_words'] ?? 0,
                'lexical_diversity' => round($result['unique_words_percentage'] ?? 0, 1) . '%',
                'complex_words' => 0,
                'reading_time' => ceil(($result['word_count'] ?? 0) / 200),
                'speaking_time' => ceil(($result['word_count'] ?? 0) / 130),
                'longest_word' => 'N/A',
                'shortest_word' => 'N/A',
                'most_common_words' => [],
                'readability_level' => $result['readability_level'] ?? 'Unknown',
            ];

            return view('features.text-statistics-result', $data);
        } catch (\Exception $e) {
            return back()->with('error', 'Statistics calculation failed: ' . $e->getMessage());
        }
    }

    /**
     * AI Detection Page
     */
    public function index()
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
            
            // Try Railway/Render service first
            $result = null;
            if ($this->railwayAI) {
                $result = $this->railwayAI->detectAI($text);
                // If service returned an error, fall back to PHP detector
                if (isset($result['error']) && $result['error']) {
                    $result = null;
                }
            }
            
            // Fallback to PHP-based detector if service unavailable
            if (!$result) {
                $detector = new \App\Services\AIDetector();
                $result = $detector->detectAI($text);
            }
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('ai_detection', $result);
            
            // Add accuracy rating
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('ai_detection');

            return response()->json($result);
        } catch (\Exception $e) {
            \Log::error('AI Detection AJAX error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Detect AI-generated text (full page)
     */
    public function detect(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:10']);

            $text = trim($request->input('text'));
            
            // Try Railway/Render service first
            $result = null;
            if ($this->railwayAI) {
                $result = $this->railwayAI->detectAI($text);
                // If service returned an error, fall back to PHP detector
                if (isset($result['error']) && $result['error']) {
                    $result = null;
                }
            }
            
            // Fallback to PHP-based detector if service unavailable
            if (!$result) {
                $detector = new \App\Services\AIDetector();
                $result = $detector->detectAI($text);
            }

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

            return view('features.ai-humanizer-result', array_merge(
                [
                    'original_text' => $text,
                    'humanized_text' => $result['humanized'] ?? $text,
                    'intensity' => $intensity,
                    'original_word_count' => str_word_count($text),
                    'humanized_word_count' => str_word_count($result['humanized'] ?? ''),
                    'original_char_count' => strlen($text),
                    'humanized_char_count' => strlen($result['humanized'] ?? ''),
                ],
                $result
            ));
        } catch (\Exception $e) {
            return back()->with('error', 'Text humanization failed: ' . $e->getMessage());
        }
    }
}
