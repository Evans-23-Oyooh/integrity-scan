<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SentimentAnalyzer
{
    private PythonMLService $ml;
    private int $minTextLength = 10;

    public function __construct()
    {
        $this->ml = new PythonMLService();
    }

    /**
     * Analyze sentiment with comprehensive metrics
     */
    public function analyze(string $text): array
    {
        $text = trim($text);

        if (strlen($text) < $this->minTextLength) {
            return [
                'sentiment' => 'neutral',
                'positive_percent' => 0,
                'negative_percent' => 0,
                'neutral_percent' => 100,
                'confidence' => 0.5,
                'positive_words' => [],
                'negative_words' => [],
                'total_words' => 0,
                'dominant_emotion' => 'neutral',
                'emotion_scores' => [],
                'polarity_score' => 0,
                'subjectivity_score' => 0,
                'aspects' => [],
                'context_aware_score' => 0,
                'intensity' => 'low',
            ];
        }

        // Try ML-based analysis first
        if ($this->ml->isAvailable()) {
            $result = $this->tryMLAnalysis($text);
            if ($result['success']) {
                return $result['data'];
            }
        }

        // Fallback to PHP-based analysis
        return $this->phpBasedAnalysis($text);
    }

    /**
     * Try ML-based sentiment analysis
     */
    private function tryMLAnalysis(string $text): array
    {
        try {
            $result = $this->ml->analyzeSentiment($text);
            
            if ($result && isset($result['sentiment'])) {
                $analysis = [
                    'sentiment' => $result['sentiment'],
                    'positive_percent' => $result['positive_percent'] ?? 0,
                    'negative_percent' => $result['negative_percent'] ?? 0,
                    'neutral_percent' => $result['neutral_percent'] ?? 0,
                    'confidence' => $result['confidence'] ?? 0.8,
                    'positive_words' => $result['positive_words'] ?? [],
                    'negative_words' => $result['negative_words'] ?? [],
                    'total_words' => str_word_count($text),
                    'dominant_emotion' => $result['dominant_emotion'] ?? 'neutral',
                    'emotion_scores' => $result['emotion_scores'] ?? [],
                    'polarity_score' => $result['polarity_score'] ?? 0,
                    'subjectivity_score' => $result['subjectivity_score'] ?? 0,
                    'aspects' => $result['aspects'] ?? [],
                    'context_aware_score' => $result['context_aware_score'] ?? 0,
                    'intensity' => $this->getIntensity($result['polarity_score'] ?? 0),
                ];

                return ['success' => true, 'data' => $analysis];
            }

            return ['success' => false];

        } catch (\Exception $e) {
            Log::warning('ML sentiment analysis failed', ['error' => $e->getMessage()]);
            return ['success' => false];
        }
    }

    /**
     * PHP-based sentiment analysis with context awareness
     */
    private function phpBasedAnalysis(string $text): array
    {
        $lower = strtolower($text);
        $words = preg_split('/\s+/', $lower, -1, PREG_SPLIT_NO_EMPTY);
        $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $sentences = array_filter(array_map('trim', $sentences));

        // Get sentiment words
        $positiveWords = $this->getPositiveWords();
        $negativeWords = $this->getNegativeWords();
        $intensifiers = $this->getIntensifiers();
        $negations = $this->getNegations();

        // Analyze with context awareness
        $positiveCount = 0;
        $negativeCount = 0;
        $foundPositiveWords = [];
        $foundNegativeWords = [];
        $sentenceScores = [];

        foreach ($sentences as $sentence) {
            $sentenceScore = $this->analyzeSentenceWithContext($sentence, $positiveWords, $negativeWords, $intensifiers, $negations);
            $sentenceScores[] = $sentenceScore;

            // Extract sentiment words
            $sentenceWords = preg_split('/\s+/', strtolower($sentence), -1, PREG_SPLIT_NO_EMPTY);
            foreach ($sentenceWords as $word) {
                $word = preg_replace('/[^a-z]/', '', $word);
                if (in_array($word, $positiveWords)) {
                    $positiveCount++;
                    $foundPositiveWords[] = $word;
                }
                if (in_array($word, $negativeWords)) {
                    $negativeCount++;
                    $foundNegativeWords[] = $word;
                }
            }
        }

        // Calculate percentages
        $totalSentimentWords = $positiveCount + $negativeCount;
        if ($totalSentimentWords === 0) {
            $positivePercent = 0;
            $negativePercent = 0;
            $neutralPercent = 100;
        } else {
            $positivePercent = round(($positiveCount / $totalSentimentWords) * 100, 1);
            $negativePercent = round(($negativeCount / $totalSentimentWords) * 100, 1);
            $neutralPercent = 100 - $positivePercent - $negativePercent;
        }

        // Determine overall sentiment
        $sentiment = $this->determineSentiment($positivePercent, $negativePercent);

        // Calculate polarity and subjectivity
        $polarity = ($positiveCount - $negativeCount) / max($totalSentimentWords, 1);
        $subjectivity = $totalSentimentWords / max(count($words), 1);

        // Detect emotions
        $emotions = $this->detectEmotions($text);

        // Aspect-based sentiment
        $aspects = $this->extractAspectSentiments($text, $positiveWords, $negativeWords);

        // Context-aware score
        $contextScore = $this->calculateContextAwareScore($sentenceScores);

        // Confidence calculation
        $confidence = $this->calculateConfidence($totalSentimentWords, count($words), $contextScore);

        // Intensity
        $intensity = $this->getIntensity(abs($polarity));

        return [
            'sentiment' => $sentiment,
            'positive_percent' => $positivePercent,
            'negative_percent' => $negativePercent,
            'neutral_percent' => $neutralPercent,
            'confidence' => $confidence,
            'positive_words' => array_slice(array_count_values($foundPositiveWords), 0, 10),
            'negative_words' => array_slice(array_count_values($foundNegativeWords), 0, 10),
            'total_words' => count($words),
            'dominant_emotion' => $emotions['dominant'] ?? 'neutral',
            'emotion_scores' => $emotions['scores'] ?? [],
            'polarity_score' => round($polarity, 2),
            'subjectivity_score' => round($subjectivity, 2),
            'aspects' => $aspects,
            'context_aware_score' => round($contextScore, 2),
            'intensity' => $intensity,
        ];
    }

    /**
     * Analyze sentence with context awareness (negations, intensifiers)
     */
    private function analyzeSentenceWithContext(string $sentence, array $positive, array $negative, array $intensifiers, array $negations): float
    {
        $lower = strtolower($sentence);
        $words = preg_split('/\s+/', $lower, -1, PREG_SPLIT_NO_EMPTY);
        $score = 0;

        for ($i = 0; $i < count($words); $i++) {
            $word = preg_replace('/[^a-z]/', '', $words[$i]);
            $wordScore = 0;

            // Check if word is positive or negative
            if (in_array($word, $positive)) {
                $wordScore = 1;
            } elseif (in_array($word, $negative)) {
                $wordScore = -1;
            }

            if ($wordScore !== 0) {
                // Check for negation (flip sentiment)
                if ($i > 0) {
                    $prevWord = preg_replace('/[^a-z]/', '', $words[$i - 1]);
                    if (in_array($prevWord, $negations)) {
                        $wordScore *= -1;
                    }

                    // Check for intensifiers
                    if (in_array($prevWord, $intensifiers)) {
                        $wordScore *= 1.5;
                    }
                }

                $score += $wordScore;
            }
        }

        return $score;
    }

    /**
     * Determine overall sentiment
     */
    private function determineSentiment(float $positive, float $negative): string
    {
        if ($positive > $negative + 10) {
            return 'positive';
        } elseif ($negative > $positive + 10) {
            return 'negative';
        } else {
            return 'neutral';
        }
    }

    /**
     * Detect emotions in text
     */
    private function detectEmotions(string $text): array
    {
        $emotions = [
            'joy' => ['happy', 'joy', 'excited', 'wonderful', 'amazing', 'fantastic', 'great', 'love', 'excellent'],
            'sadness' => ['sad', 'unhappy', 'depressed', 'miserable', 'terrible', 'awful', 'hate', 'horrible'],
            'anger' => ['angry', 'furious', 'mad', 'rage', 'hate', 'disgusted', 'annoyed', 'irritated'],
            'fear' => ['afraid', 'scared', 'terrified', 'worried', 'anxious', 'nervous', 'frightened'],
            'surprise' => ['surprised', 'shocked', 'amazed', 'astonished', 'unexpected', 'wow'],
            'trust' => ['trust', 'believe', 'confident', 'sure', 'certain', 'reliable', 'safe'],
        ];

        $lower = strtolower($text);
        $scores = [];
        $maxScore = 0;
        $dominant = 'neutral';

        foreach ($emotions as $emotion => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                $score += substr_count($lower, $keyword);
            }
            $scores[$emotion] = $score;

            if ($score > $maxScore) {
                $maxScore = $score;
                $dominant = $emotion;
            }
        }

        // Normalize scores
        $total = array_sum($scores);
        if ($total > 0) {
            foreach ($scores as &$score) {
                $score = round(($score / $total) * 100, 1);
            }
        }

        return [
            'dominant' => $maxScore > 0 ? $dominant : 'neutral',
            'scores' => $scores,
        ];
    }

    /**
     * Extract aspect-based sentiment
     */
    private function extractAspectSentiments(string $text, array $positive, array $negative): array
    {
        $aspects = [
            'quality' => ['quality', 'build', 'material', 'durability', 'performance'],
            'price' => ['price', 'cost', 'expensive', 'cheap', 'value', 'affordable'],
            'service' => ['service', 'support', 'customer', 'help', 'staff', 'team'],
            'design' => ['design', 'look', 'appearance', 'style', 'interface', 'layout'],
            'speed' => ['speed', 'fast', 'slow', 'quick', 'performance', 'responsive'],
        ];

        $lower = strtolower($text);
        $aspectSentiments = [];

        foreach ($aspects as $aspect => $keywords) {
            $aspectText = '';
            foreach ($keywords as $keyword) {
                if (strpos($lower, $keyword) !== false) {
                    // Extract surrounding context
                    $pos = strpos($lower, $keyword);
                    $start = max(0, $pos - 50);
                    $end = min(strlen($text), $pos + strlen($keyword) + 50);
                    $aspectText .= substr($text, $start, $end - $start) . ' ';
                }
            }

            if (!empty($aspectText)) {
                $positiveCount = 0;
                $negativeCount = 0;

                foreach ($positive as $word) {
                    $positiveCount += substr_count(strtolower($aspectText), $word);
                }
                foreach ($negative as $word) {
                    $negativeCount += substr_count(strtolower($aspectText), $word);
                }

                if ($positiveCount > 0 || $negativeCount > 0) {
                    $total = $positiveCount + $negativeCount;
                    $sentiment = $positiveCount > $negativeCount ? 'positive' : ($negativeCount > $positiveCount ? 'negative' : 'neutral');
                    
                    $aspectSentiments[$aspect] = [
                        'sentiment' => $sentiment,
                        'positive_count' => $positiveCount,
                        'negative_count' => $negativeCount,
                        'score' => round(($positiveCount - $negativeCount) / $total, 2),
                    ];
                }
            }
        }

        return $aspectSentiments;
    }

    /**
     * Calculate context-aware score
     */
    private function calculateContextAwareScore(array $sentenceScores): float
    {
        if (empty($sentenceScores)) {
            return 0;
        }

        // Weight recent sentences more heavily
        $weightedSum = 0;
        $weightSum = 0;

        foreach ($sentenceScores as $i => $score) {
            $weight = 1 + ($i / count($sentenceScores)); // Later sentences weighted more
            $weightedSum += $score * $weight;
            $weightSum += $weight;
        }

        return $weightSum > 0 ? $weightedSum / $weightSum : 0;
    }

    /**
     * Calculate confidence score
     */
    private function calculateConfidence(int $sentimentWords, int $totalWords, float $contextScore): float
    {
        $wordRatio = $sentimentWords / max($totalWords, 1);
        $contextConfidence = abs($contextScore);

        // Combine metrics
        $confidence = ($wordRatio * 0.5) + ($contextConfidence * 0.5);

        return round(min($confidence, 1.0), 2);
    }

    /**
     * Get intensity level
     */
    private function getIntensity(float $polarity): string
    {
        $abs = abs($polarity);
        if ($abs >= 0.7) {
            return 'very_high';
        } elseif ($abs >= 0.5) {
            return 'high';
        } elseif ($abs >= 0.3) {
            return 'moderate';
        } elseif ($abs >= 0.1) {
            return 'low';
        } else {
            return 'very_low';
        }
    }

    /**
     * Get positive sentiment words
     */
    private function getPositiveWords(): array
    {
        return [
            'good', 'great', 'excellent', 'amazing', 'wonderful', 'fantastic', 'awesome', 'perfect',
            'love', 'like', 'enjoy', 'happy', 'glad', 'pleased', 'satisfied', 'delighted',
            'beautiful', 'lovely', 'gorgeous', 'stunning', 'impressive', 'remarkable',
            'best', 'better', 'superior', 'outstanding', 'brilliant', 'superb',
            'positive', 'beneficial', 'helpful', 'useful', 'valuable', 'important',
            'success', 'successful', 'triumph', 'victory', 'win', 'winning',
            'friendly', 'kind', 'nice', 'pleasant', 'charming', 'delightful',
            'strong', 'powerful', 'effective', 'efficient', 'reliable', 'trustworthy',
            'fast', 'quick', 'smooth', 'easy', 'simple', 'convenient',
            'fresh', 'clean', 'bright', 'clear', 'vibrant', 'energetic',
        ];
    }

    /**
     * Get negative sentiment words
     */
    private function getNegativeWords(): array
    {
        return [
            'bad', 'terrible', 'horrible', 'awful', 'dreadful', 'poor', 'worse', 'worst',
            'hate', 'dislike', 'despise', 'detest', 'abhor', 'loathe',
            'sad', 'unhappy', 'depressed', 'miserable', 'upset', 'angry', 'furious',
            'ugly', 'hideous', 'disgusting', 'repulsive', 'revolting', 'offensive',
            'negative', 'harmful', 'damaging', 'destructive', 'dangerous', 'risky',
            'failure', 'failed', 'fail', 'broken', 'defective', 'faulty',
            'rude', 'mean', 'cruel', 'harsh', 'unkind', 'unfriendly',
            'weak', 'fragile', 'ineffective', 'inefficient', 'unreliable', 'untrustworthy',
            'slow', 'sluggish', 'difficult', 'complicated', 'confusing', 'inconvenient',
            'dirty', 'messy', 'dark', 'gloomy', 'dull', 'boring',
        ];
    }

    /**
     * Get intensifier words
     */
    private function getIntensifiers(): array
    {
        return [
            'very', 'extremely', 'incredibly', 'absolutely', 'totally', 'completely',
            'really', 'so', 'quite', 'rather', 'fairly', 'pretty',
            'much', 'far', 'deeply', 'highly', 'greatly', 'strongly',
        ];
    }

    /**
     * Get negation words
     */
    private function getNegations(): array
    {
        return [
            'not', 'no', 'never', 'neither', 'nobody', 'nothing', 'nowhere',
            'cannot', 'can\'t', 'won\'t', 'wouldn\'t', 'shouldn\'t', 'couldn\'t',
            'isn\'t', 'aren\'t', 'wasn\'t', 'weren\'t', 'haven\'t', 'hasn\'t',
            'don\'t', 'doesn\'t', 'didn\'t', 'none', 'without',
        ];
    }

    /**
     * Get sentiment statistics
     */
    public function getStatistics(string $text, array $analysis): array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $sentences = array_filter(array_map('trim', $sentences));

        return [
            'text_metrics' => [
                'total_words' => $analysis['total_words'],
                'total_sentences' => count($sentences),
                'avg_words_per_sentence' => count($sentences) > 0 ? round($analysis['total_words'] / count($sentences), 1) : 0,
            ],
            'sentiment_metrics' => [
                'positive_percent' => $analysis['positive_percent'],
                'negative_percent' => $analysis['negative_percent'],
                'neutral_percent' => $analysis['neutral_percent'],
                'polarity_score' => $analysis['polarity_score'],
                'subjectivity_score' => $analysis['subjectivity_score'],
            ],
            'emotion_metrics' => [
                'dominant_emotion' => $analysis['dominant_emotion'],
                'emotion_scores' => $analysis['emotion_scores'],
            ],
            'quality_metrics' => [
                'confidence' => $analysis['confidence'],
                'context_aware_score' => $analysis['context_aware_score'],
                'intensity' => $analysis['intensity'],
            ],
        ];
    }
}
