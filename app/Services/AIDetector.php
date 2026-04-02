<?php

namespace App\Services;

class AIDetector
{
    private float $aiThreshold  = 0.65;  // raised — only flag when genuinely confident
    private int   $minTextLength = 50;   // need enough text to be meaningful

    public function detectAI(string $text): array
    {
        $text = trim($text);

        if (strlen($text) < $this->minTextLength) {
            return [
                'ai_score'        => 0,
                'is_ai_generated' => false,
                'confidence'      => 'Low',
                'markers'         => [],
                'summary'         => 'Text is too short for reliable analysis.',
            ];
        }

        $markers  = $this->analyzeMarkers($text);
        $aiScore  = $this->calculateScore($markers);
        $wordCount = str_word_count($text);

        // Penalise confidence for short texts
        $confidence = $this->calculateConfidence($aiScore, $wordCount);

        return [
            'ai_score'        => round($aiScore * 100, 1),
            'is_ai_generated' => $aiScore >= $this->aiThreshold,
            'confidence'      => $confidence,
            'markers'         => $markers,
            'summary'         => $this->generateSummary($aiScore, $markers, $wordCount),
        ];
    }

    // ── Marker analysis ───────────────────────────────────────────────────────
    private function analyzeMarkers(string $text): array
    {
        $lower     = strtolower($text);
        $sentences = array_values(array_filter(
            array_map('trim', preg_split('/(?<=[.!?])\s+/', $text)),
            fn($s) => strlen($s) > 5
        ));
        $words     = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $sentCount = max(count($sentences), 1);
        $wordCount = max(count($words), 1);

        $markers = [];

        // 1. Burstiness — humans vary sentence length; AI is uniform
        //    High variance = human, low variance = AI
        if (count($sentences) >= 4) {
            $lengths = array_map(fn($s) => str_word_count($s), $sentences);
            $avg     = array_sum($lengths) / count($lengths);
            $stdDev  = sqrt(array_sum(array_map(fn($l) => ($l - $avg) ** 2, $lengths)) / count($lengths));
            // Normalise: stdDev < 3 = very uniform (AI), > 10 = very varied (human)
            $burstiness = min(max(($stdDev - 3) / 10, 0), 1);
            // Invert: low burstiness = high AI signal
            $markers['burstiness'] = round(1 - $burstiness, 3);
        } else {
            $markers['burstiness'] = 0.3; // not enough data
        }

        // 2. Formal AI transition phrases — weighted by density
        $formalTransitions = [
            'furthermore', 'moreover', 'in addition', 'consequently',
            'therefore', 'thus', 'hence', 'additionally', 'notably',
            'significantly', 'importantly', 'ultimately', 'essentially',
            'nevertheless', 'nonetheless', 'accordingly', 'subsequently',
        ];
        $transCount = 0;
        foreach ($formalTransitions as $t) {
            $transCount += substr_count($lower, $t);
        }
        // More than 1 per 5 sentences is suspicious
        $markers['formal_transitions'] = min($transCount / ($sentCount / 5), 1.0);

        // 3. Generic AI filler phrases
        $genericPhrases = [
            'it is important to note', 'it should be noted',
            'it is worth mentioning', 'it is worth noting',
            'as previously mentioned', 'as stated earlier',
            'it is clear that', 'it is evident that',
            'this demonstrates', 'this illustrates', 'this highlights',
            'in this context', 'in this regard', 'with this in mind',
            'one must consider', 'it can be argued', 'this suggests that',
            'in conclusion', 'to summarize', 'to conclude', 'in summary',
            'overall, ', 'in essence', 'to sum up',
        ];
        $genericCount = 0;
        foreach ($genericPhrases as $p) {
            $genericCount += substr_count($lower, $p);
        }
        $markers['generic_phrases'] = min($genericCount / max($sentCount / 4, 1), 1.0);

        // 4. Lack of contractions — AI writes formally
        $contractions = [
            "don't", "can't", "won't", "isn't", "aren't", "wasn't", "weren't",
            "haven't", "hasn't", "hadn't", "wouldn't", "couldn't", "shouldn't",
            "i'm", "you're", "he's", "she's", "it's", "we're", "they're",
            "i'll", "you'll", "we'll", "they'll", "i've", "you've", "we've",
            "that's", "there's", "here's", "what's", "who's",
        ];
        $contractionCount = 0;
        foreach ($contractions as $c) {
            $contractionCount += substr_count($lower, $c);
        }
        // Humans use ~0.5+ contractions per sentence in casual writing
        $contractionRatio = $contractionCount / $sentCount;
        // Only flag if text is long enough to expect contractions
        if ($wordCount > 80) {
            $markers['lack_of_contractions'] = $contractionRatio < 0.15 ? 0.7 : ($contractionRatio < 0.4 ? 0.4 : 0.1);
        } else {
            $markers['lack_of_contractions'] = 0.2;
        }

        // 5. Emotional authenticity — personal voice signals human writing
        $emotionalSignals = [
            'i think', 'i believe', 'i feel', 'i found', 'i noticed',
            'in my opinion', 'personally', 'to be honest', 'honestly',
            'i was', 'i am', 'i have', 'i had', 'i remember',
            'love', 'hate', 'amazing', 'terrible', 'awesome', 'awful',
            'wow', 'honestly', 'actually', 'literally', 'basically',
        ];
        $emotionalCount = 0;
        foreach ($emotionalSignals as $e) {
            $emotionalCount += substr_count($lower, $e);
        }
        // Invert: emotional signals = human
        $emotionalRatio = $emotionalCount / $sentCount;
        $markers['emotional_authenticity'] = $emotionalRatio > 0.3 ? 0.1 : ($emotionalRatio > 0.1 ? 0.4 : 0.75);

        // 6. Vocabulary predictability — AI uses moderately diverse but predictable vocab
        $wordsLower  = array_map('strtolower', $words);
        $uniqueRatio = count(array_unique($wordsLower)) / $wordCount;
        // Very low diversity (<0.4) = repetitive human; 0.45-0.65 = AI sweet spot; >0.7 = rich human
        if ($uniqueRatio >= 0.45 && $uniqueRatio <= 0.65) {
            $markers['vocabulary_predictability'] = 0.65;
        } elseif ($uniqueRatio > 0.65) {
            $markers['vocabulary_predictability'] = 0.25; // rich vocabulary = likely human
        } else {
            $markers['vocabulary_predictability'] = 0.35;
        }

        // 7. Structural uniformity — AI paragraphs are balanced
        $paragraphs = array_filter(explode("\n\n", $text), fn($p) => strlen(trim($p)) > 20);
        if (count($paragraphs) >= 3) {
            $paraLengths = array_map(fn($p) => str_word_count($p), $paragraphs);
            $paraAvg     = array_sum($paraLengths) / count($paraLengths);
            $paraStdDev  = sqrt(array_sum(array_map(fn($l) => ($l - $paraAvg) ** 2, $paraLengths)) / count($paraLengths));
            $markers['structural_uniformity'] = $paraStdDev < 15 ? 0.7 : 0.3;
        } else {
            $markers['structural_uniformity'] = 0.3;
        }

        return $markers;
    }

    // ── Weighted score ────────────────────────────────────────────────────────
    private function calculateScore(array $markers): float
    {
        $weights = [
            'burstiness'              => 0.28,
            'formal_transitions'      => 0.18,
            'generic_phrases'         => 0.18,
            'emotional_authenticity'  => 0.14,
            'lack_of_contractions'    => 0.10,
            'vocabulary_predictability'=> 0.07,
            'structural_uniformity'   => 0.05,
        ];

        $score = 0.0;
        foreach ($weights as $key => $weight) {
            $score += ($markers[$key] ?? 0) * $weight;
        }

        return min($score, 1.0);
    }

    // ── Confidence — penalise short texts ────────────────────────────────────
    private function calculateConfidence(float $score, int $wordCount): string
    {
        if ($wordCount < 80)  return 'Low';
        if ($wordCount < 150) {
            return $score >= 0.7 ? 'Medium' : 'Low';
        }
        if ($score >= 0.80) return 'Very High';
        if ($score >= 0.65) return 'High';
        if ($score >= 0.45) return 'Medium';
        return 'Low';
    }

    // ── Human-readable summary ────────────────────────────────────────────────
    private function generateSummary(float $score, array $markers, int $wordCount): string
    {
        $pct = round($score * 100, 1);

        if ($wordCount < 80) {
            return "Text is too short ({$wordCount} words) for high-confidence analysis. Result should be treated as indicative only.";
        }

        $topSignals = [];
        if (($markers['burstiness'] ?? 0) > 0.65)
            $topSignals[] = 'uniform sentence length';
        if (($markers['formal_transitions'] ?? 0) > 0.5)
            $topSignals[] = 'heavy use of formal transitions';
        if (($markers['generic_phrases'] ?? 0) > 0.4)
            $topSignals[] = 'generic AI filler phrases';
        if (($markers['emotional_authenticity'] ?? 0) > 0.6)
            $topSignals[] = 'absence of personal voice';
        if (($markers['lack_of_contractions'] ?? 0) > 0.5)
            $topSignals[] = 'lack of contractions';

        $signalStr = !empty($topSignals)
            ? ' Key signals: ' . implode(', ', $topSignals) . '.'
            : '';

        if ($score >= 0.80) {
            return "This text shows strong AI-generation indicators ({$pct}% probability).{$signalStr}";
        } elseif ($score >= 0.65) {
            return "This text likely contains AI-generated content ({$pct}% probability).{$signalStr}";
        } elseif ($score >= 0.45) {
            return "This text shows mixed signals ({$pct}% AI probability). It may be AI-assisted or heavily edited.{$signalStr}";
        } else {
            return "This text appears to be human-written ({$pct}% AI probability). Natural language patterns dominate.";
        }
    }
}
