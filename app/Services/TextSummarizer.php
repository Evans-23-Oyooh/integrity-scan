<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class TextSummarizer
{
    private PythonMLService $ml;
    private int $minTextLength = 50;

    public function __construct()
    {
        $this->ml = new PythonMLService();
    }

    /**
     * Summarize text with multiple methods
     */
    public function summarize(string $text, int $sentences = 3, string $method = 'extractive'): array
    {
        $text = trim($text);

        if (strlen($text) < $this->minTextLength) {
            return [
                'summary' => $text,
                'original_length' => strlen($text),
                'summary_length' => strlen($text),
                'compression_ratio' => 1.0,
                'sentences_original' => count($this->getSentences($text)),
                'sentences_summary' => count($this->getSentences($text)),
                'method' => $method,
                'quality_score' => 0,
                'keywords' => [],
            ];
        }

        // Try ML-based summarization first
        if ($this->ml->isAvailable()) {
            $result = $this->tryMLSummarization($text, $sentences, $method);
            if ($result['success']) {
                return $result['data'];
            }
        }

        // Fallback to PHP-based methods
        switch ($method) {
            case 'abstractive':
                return $this->abstractiveSummarize($text, $sentences);
            case 'bullet':
                return $this->bulletPointSummarize($text, $sentences);
            case 'extractive':
            default:
                return $this->extractiveSummarize($text, $sentences);
        }
    }

    /**
     * Try ML-based summarization
     */
    private function tryMLSummarization(string $text, int $sentences, string $method): array
    {
        try {
            $maxLen = max(40, $sentences * 50);
            $minLen = max(20, $sentences * 20);
            
            $result = $this->ml->summarize($text, $maxLen, $minLen);
            
            if ($result && !empty($result['summary'])) {
                $summary = $result['summary'];
                $keywords = $this->extractKeywords($text, 5);
                $quality = $this->calculateQualityScore($text, $summary);

                return [
                    'success' => true,
                    'data' => [
                        'summary' => $summary,
                        'original_length' => strlen($text),
                        'summary_length' => strlen($summary),
                        'compression_ratio' => round(strlen($summary) / strlen($text), 2),
                        'sentences_original' => count($this->getSentences($text)),
                        'sentences_summary' => count($this->getSentences($summary)),
                        'method' => 'abstractive_ml',
                        'quality_score' => $quality,
                        'keywords' => $keywords,
                    ],
                ];
            }

            return ['success' => false];

        } catch (\Exception $e) {
            Log::warning('ML summarization failed', ['error' => $e->getMessage()]);
            return ['success' => false];
        }
    }

    /**
     * Extractive summarization - select important sentences
     */
    private function extractiveSummarize(string $text, int $sentenceCount): array
    {
        $sentences = $this->getSentences($text);
        
        if (count($sentences) <= $sentenceCount) {
            $summary = implode(' ', $sentences);
        } else {
            // Score sentences by importance
            $scores = $this->scoreSentences($sentences, $text);
            
            // Get top sentences
            arsort($scores);
            $topSentences = array_slice(array_keys($scores), 0, $sentenceCount);
            
            // Sort by original order
            sort($topSentences);
            $summary = implode(' ', array_map(fn($i) => $sentences[$i], $topSentences));
        }

        $keywords = $this->extractKeywords($text, 5);
        $quality = $this->calculateQualityScore($text, $summary);

        return [
            'summary' => $summary,
            'original_length' => strlen($text),
            'summary_length' => strlen($summary),
            'compression_ratio' => round(strlen($summary) / strlen($text), 2),
            'sentences_original' => count($sentences),
            'sentences_summary' => count($this->getSentences($summary)),
            'method' => 'extractive',
            'quality_score' => $quality,
            'keywords' => $keywords,
        ];
    }

    /**
     * Abstractive summarization - generate new sentences
     */
    private function abstractiveSummarize(string $text, int $sentenceCount): array
    {
        $sentences = $this->getSentences($text);
        $keywords = $this->extractKeywords($text, 10);
        
        // Extract key information
        $keyInfo = $this->extractKeyInformation($text, $sentences);
        
        // Generate summary sentences
        $summaryPoints = [];
        
        // Main topic
        if (!empty($keyInfo['main_topic'])) {
            $summaryPoints[] = $keyInfo['main_topic'];
        }
        
        // Key facts
        foreach (array_slice($keyInfo['key_facts'], 0, $sentenceCount - 1) as $fact) {
            $summaryPoints[] = $fact;
        }
        
        $summary = implode(' ', array_slice($summaryPoints, 0, $sentenceCount));
        $quality = $this->calculateQualityScore($text, $summary);

        return [
            'summary' => $summary,
            'original_length' => strlen($text),
            'summary_length' => strlen($summary),
            'compression_ratio' => round(strlen($summary) / strlen($text), 2),
            'sentences_original' => count($sentences),
            'sentences_summary' => count($this->getSentences($summary)),
            'method' => 'abstractive',
            'quality_score' => $quality,
            'keywords' => $keywords,
        ];
    }

    /**
     * Bullet point summarization
     */
    private function bulletPointSummarize(string $text, int $pointCount): array
    {
        $sentences = $this->getSentences($text);
        $scores = $this->scoreSentences($sentences, $text);
        
        arsort($scores);
        $topSentences = array_slice(array_keys($scores), 0, $pointCount);
        
        $bulletPoints = array_map(fn($i) => '• ' . trim($sentences[$i]), $topSentences);
        $summary = implode("\n", $bulletPoints);
        
        $keywords = $this->extractKeywords($text, 5);
        $quality = $this->calculateQualityScore($text, $summary);

        return [
            'summary' => $summary,
            'original_length' => strlen($text),
            'summary_length' => strlen($summary),
            'compression_ratio' => round(strlen($summary) / strlen($text), 2),
            'sentences_original' => count($sentences),
            'sentences_summary' => $pointCount,
            'method' => 'bullet',
            'quality_score' => $quality,
            'keywords' => $keywords,
        ];
    }

    /**
     * Score sentences by importance
     */
    private function scoreSentences(array $sentences, string $text): array
    {
        $scores = [];
        $words = $this->getWords($text);
        $wordFreq = array_count_values($words);
        
        foreach ($sentences as $i => $sentence) {
            $sentenceWords = $this->getWords($sentence);
            $score = 0;
            
            // Word frequency score
            foreach ($sentenceWords as $word) {
                $score += $wordFreq[$word] ?? 0;
            }
            
            // Length penalty (avoid very short sentences)
            if (count($sentenceWords) < 5) {
                $score *= 0.5;
            }
            
            // Position bonus (first sentences are important)
            if ($i < 2) {
                $score *= 1.2;
            }
            
            // Keyword presence
            $keywords = $this->extractKeywords($text, 10);
            foreach ($keywords as $keyword) {
                if (stripos($sentence, $keyword['word']) !== false) {
                    $score += 5;
                }
            }
            
            $scores[$i] = $score;
        }
        
        return $scores;
    }

    /**
     * Extract key information from text
     */
    private function extractKeyInformation(string $text, array $sentences): array
    {
        $mainTopic = '';
        $keyFacts = [];
        
        // Main topic from first sentence
        if (!empty($sentences)) {
            $mainTopic = $sentences[0];
        }
        
        // Key facts from sentences with important keywords
        $keywords = $this->extractKeywords($text, 10);
        $keywordWords = array_column($keywords, 'word');
        
        foreach ($sentences as $sentence) {
            foreach ($keywordWords as $keyword) {
                if (stripos($sentence, $keyword) !== false && $sentence !== $mainTopic) {
                    $keyFacts[] = $sentence;
                    break;
                }
            }
        }
        
        return [
            'main_topic' => $mainTopic,
            'key_facts' => array_slice($keyFacts, 0, 5),
        ];
    }

    /**
     * Extract keywords from text
     */
    public function extractKeywords(string $text, int $count = 5): array
    {
        $words = $this->getWords($text);
        $wordFreq = array_count_values($words);
        
        // Remove common stop words
        $stopWords = [
            'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by',
            'is', 'are', 'was', 'were', 'be', 'been', 'being', 'have', 'has', 'had', 'do', 'does', 'did',
            'will', 'would', 'could', 'should', 'may', 'might', 'must', 'can', 'this', 'that', 'these', 'those',
            'i', 'you', 'he', 'she', 'it', 'we', 'they', 'what', 'which', 'who', 'when', 'where', 'why', 'how',
        ];
        
        foreach ($stopWords as $stop) {
            unset($wordFreq[$stop]);
        }
        
        // Sort by frequency
        arsort($wordFreq);
        
        // Get top keywords with scores
        $keywords = [];
        foreach (array_slice($wordFreq, 0, $count) as $word => $freq) {
            $keywords[] = [
                'word' => $word,
                'frequency' => $freq,
                'score' => round(($freq / count($words)) * 100, 2),
            ];
        }
        
        return $keywords;
    }

    /**
     * Calculate summary quality score
     */
    public function calculateQualityScore(string $original, string $summary): float
    {
        $score = 0;
        
        // Compression ratio (0.3-0.5 is ideal)
        $ratio = strlen($summary) / strlen($original);
        if ($ratio >= 0.3 && $ratio <= 0.5) {
            $score += 30;
        } elseif ($ratio >= 0.2 && $ratio <= 0.7) {
            $score += 20;
        } else {
            $score += 10;
        }
        
        // Sentence count ratio
        $origSentences = count($this->getSentences($original));
        $summSentences = count($this->getSentences($summary));
        if ($summSentences > 0 && $summSentences < $origSentences) {
            $score += 20;
        }
        
        // Keyword preservation
        $origKeywords = $this->extractKeywords($original, 10);
        $summKeywords = $this->extractKeywords($summary, 10);
        $origKeywordWords = array_column($origKeywords, 'word');
        $summKeywordWords = array_column($summKeywords, 'word');
        $preserved = count(array_intersect($origKeywordWords, $summKeywordWords));
        $score += ($preserved / 10) * 20;
        
        // Readability
        $avgWordLength = strlen($summary) / max(count($this->getWords($summary)), 1);
        if ($avgWordLength >= 4 && $avgWordLength <= 6) {
            $score += 15;
        } else {
            $score += 10;
        }
        
        // Coherence (check for common transitions)
        $transitions = ['however', 'therefore', 'moreover', 'furthermore', 'additionally', 'consequently'];
        $transitionCount = 0;
        foreach ($transitions as $trans) {
            $transitionCount += substr_count(strtolower($summary), $trans);
        }
        if ($transitionCount > 0) {
            $score += 15;
        }
        
        return round(min($score, 100), 1);
    }

    /**
     * Get sentences from text
     */
    private function getSentences(string $text): array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return array_filter(array_map('trim', $sentences), fn($s) => strlen($s) > 5);
    }

    /**
     * Get words from text
     */
    private function getWords(string $text): array
    {
        $text = strtolower(preg_replace('/[^a-z\s]/', '', $text));
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return array_filter($words, fn($w) => strlen($w) > 2);
    }

    /**
     * Multi-document summarization
     */
    public function summarizeMultiple(array $texts, int $sentenceCount = 5): array
    {
        $combinedText = implode(' ', $texts);
        $result = $this->summarize($combinedText, $sentenceCount, 'extractive');
        
        $result['document_count'] = count($texts);
        $result['combined_length'] = strlen($combinedText);
        
        return $result;
    }

    /**
     * Get summary statistics
     */
    public function getStatistics(string $original, string $summary): array
    {
        $origSentences = $this->getSentences($original);
        $summSentences = $this->getSentences($summary);
        $origWords = $this->getWords($original);
        $summWords = $this->getWords($summary);
        
        return [
            'original' => [
                'characters' => strlen($original),
                'words' => count($origWords),
                'sentences' => count($origSentences),
                'avg_word_length' => count($origWords) > 0 ? round(strlen($original) / count($origWords), 1) : 0,
                'avg_sentence_length' => count($origSentences) > 0 ? round(count($origWords) / count($origSentences), 1) : 0,
            ],
            'summary' => [
                'characters' => strlen($summary),
                'words' => count($summWords),
                'sentences' => count($summSentences),
                'avg_word_length' => count($summWords) > 0 ? round(strlen($summary) / count($summWords), 1) : 0,
                'avg_sentence_length' => count($summSentences) > 0 ? round(count($summWords) / count($summSentences), 1) : 0,
            ],
            'reduction' => [
                'character_reduction' => round((1 - strlen($summary) / strlen($original)) * 100, 1),
                'word_reduction' => round((1 - count($summWords) / count($origWords)) * 100, 1),
                'sentence_reduction' => round((1 - count($summSentences) / count($origSentences)) * 100, 1),
            ],
        ];
    }
}
