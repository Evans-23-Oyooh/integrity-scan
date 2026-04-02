<?php

namespace App\Services;

class PlagiarismDetector
{
    private float $minTextLength = 30;

    // ── Public API ────────────────────────────────────────────────────────────

    public function detectPlagiarism(string $text, array $documents = []): float
    {
        if (strlen(trim($text)) < $this->minTextLength || empty($documents)) return 0.0;

        $max = 0.0;
        foreach ($documents as $doc) {
            if (!$doc->content || strlen(trim($doc->content)) < $this->minTextLength) continue;
            $max = max($max, $this->calculateSimilarity($text, $doc->content));
        }
        return $max;
    }

    public function getDetailedAnalysis(string $text, $documents): array
    {
        $results = [];

        foreach ($documents as $doc) {
            if (!$doc->content || strlen(trim($doc->content)) < $this->minTextLength) continue;

            $scores = $this->allScores($text, $doc->content);

            if ($scores['overall'] >= 0.08) {
                $results[] = array_merge($scores, [
                    'document'           => $doc,
                    'overall_similarity' => $scores['overall'],
                    // view-compatibility aliases
                    'ngram_3'            => $scores['ngram3'],
                    'ngram_4'            => $scores['ngram4'],
                    'ngram_5'            => $scores['ngram5'],
                    'sentence'           => $scores['exact_sentence'],
                    'shingle'            => $scores['shingle'],
                    'lcs'                => $scores['lcs'],
                    'word_overlap'       => $scores['word_overlap'],
                    'tfidf'              => $scores['tfidf'],
                    'semantic'           => $scores['semantic'],
                ]);
            }
        }

        usort($results, fn($a, $b) => $b['overall_similarity'] <=> $a['overall_similarity']);
        return $results;
    }

    /**
     * Identify plagiarised sentence spans in $text against all documents.
     * Returns array of ['text', 'start', 'end', 'similarity'].
     */
    public function identifyPlagiarizedSections(string $text, $documents): array
    {
        $sentences = $this->getSentences($text);
        if (empty($sentences)) return [];

        // Build a flat list of all reference sentences across all docs
        $refSentences = [];
        foreach ($documents as $doc) {
            if (!$doc->content) continue;
            foreach ($this->getSentences($doc->content) as $s) {
                $refSentences[] = $this->normaliseSentence($s);
            }
        }
        if (empty($refSentences)) return [];

        $sections = [];
        $cursor   = 0;

        foreach ($sentences as $sentence) {
            $pos = strpos($text, $sentence, $cursor);
            if ($pos === false) $pos = $cursor;

            $norm = $this->normaliseSentence($sentence);
            $best = 0.0;

            if (strlen($norm) >= 15) {
                foreach ($refSentences as $ref) {
                    if (strlen($ref) < 15) continue;

                    // 1. Character-level similarity
                    similar_text($norm, $ref, $charPct);

                    // 2. Word-overlap Jaccard
                    $w1 = array_unique(explode(' ', $norm));
                    $w2 = array_unique(explode(' ', $ref));
                    $inter = count(array_intersect($w1, $w2));
                    $union = count(array_unique(array_merge($w1, $w2)));
                    $jaccard = $union > 0 ? ($inter / $union) * 100 : 0;

                    // 3. 3-gram overlap
                    $ng1 = $this->charNgrams($norm, 3);
                    $ng2 = $this->charNgrams($ref, 3);
                    $ngInter = count(array_intersect($ng1, $ng2));
                    $ngUnion = count(array_unique(array_merge($ng1, $ng2)));
                    $ngramPct = $ngUnion > 0 ? ($ngInter / $ngUnion) * 100 : 0;

                    $score = ($charPct * 0.4) + ($jaccard * 0.35) + ($ngramPct * 0.25);

                    if ($score > $best) $best = $score;
                    if ($best >= 95) break; // can't do better
                }
            }

            if ($best >= 55) {
                $sections[] = [
                    'text'       => $sentence,
                    'start'      => $pos,
                    'end'        => $pos + strlen($sentence),
                    'similarity' => round($best, 1),
                ];
            }

            $cursor = $pos + strlen($sentence);
        }

        return $sections;
    }

    public function getFingerprint(string $text): string
    {
        return hash('sha256', strtolower(trim($text)));
    }

    // ── Master scorer ─────────────────────────────────────────────────────────

    private function allScores(string $t1, string $t2): array
    {
        $exactSentence = $this->exactSentenceMatch($t1, $t2);
        $ngram3        = $this->ngramSimilarity($t1, $t2, 3);
        $ngram4        = $this->ngramSimilarity($t1, $t2, 4);
        $ngram5        = $this->ngramSimilarity($t1, $t2, 5);
        $shingle       = $this->shingleSimilarity($t1, $t2, 8);
        $tfidf         = $this->tfidfSimilarity($t1, $t2);
        $semantic      = $this->semanticSimilarity($t1, $t2);
        $wordOverlap   = $this->wordOverlap($t1, $t2);
        $lcs           = $this->lcsSimilarity($t1, $t2);
        $sliding       = $this->slidingWindowMatch($t1, $t2);

        // Weighted ensemble — exact sentence & sliding window are strongest signals
        $overall = ($exactSentence * 0.28)
                 + ($sliding       * 0.20)
                 + ($shingle       * 0.12)
                 + ($ngram5        * 0.10)
                 + ($ngram4        * 0.08)
                 + ($ngram3        * 0.06)
                 + ($tfidf         * 0.08)
                 + ($lcs           * 0.05)
                 + ($wordOverlap   * 0.02)
                 + ($semantic      * 0.01);

        return compact(
            'overall', 'exactSentence', 'exact_sentence',
            'ngram3', 'ngram4', 'ngram5',
            'shingle', 'tfidf', 'semantic', 'wordOverlap', 'word_overlap',
            'lcs', 'sliding'
        ) + [
            'exact_sentence' => $exactSentence,
            'word_overlap'   => $wordOverlap,
        ];
    }

    private function calculateSimilarity(string $t1, string $t2): float
    {
        return $this->allScores($t1, $t2)['overall'];
    }

    // ── 1. Exact / near-exact sentence match ─────────────────────────────────

    private function exactSentenceMatch(string $text1, string $text2): float
    {
        $s1 = $this->getSentences($text1);
        $s2 = $this->getSentences($text2);
        if (empty($s1) || empty($s2)) return 0.0;

        $norm2 = array_map(fn($s) => $this->normaliseSentence($s), $s2);

        $matched = 0;
        $eligible = 0;
        foreach ($s1 as $raw1) {
            $n1 = $this->normaliseSentence($raw1);
            if (strlen($n1) < 15) continue;
            $eligible++;

            foreach ($norm2 as $n2) {
                if (strlen($n2) < 15) continue;
                if ($n1 === $n2) { $matched++; break; }
                similar_text($n1, $n2, $pct);
                if ($pct >= 85) { $matched++; break; }
            }
        }

        return $eligible > 0 ? $matched / $eligible : 0.0;
    }

    // ── 2. Word n-gram similarity (Dice coefficient — more sensitive than Jaccard) ──

    private function ngramSimilarity(string $text1, string $text2, int $n): float
    {
        $ng1 = $this->getWordNgrams($text1, $n);
        $ng2 = $this->getWordNgrams($text2, $n);
        if (empty($ng1) || empty($ng2)) return 0.0;

        // Dice: 2|A∩B| / (|A|+|B|)  — more sensitive than Jaccard for short overlaps
        $inter = count(array_intersect($ng1, $ng2));
        return (2 * $inter) / (count($ng1) + count($ng2));
    }

    private function getWordNgrams(string $text, int $n): array
    {
        $text  = preg_replace('/[^\w\s]/', '', strtolower($text));
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        // Minimal stop-word removal — keep more words for higher sensitivity
        $stop = ['the','a','an','and','or','but','in','on','at','to','for','of','with','by'];
        $words = array_values(array_filter($words, fn($w) => !in_array($w, $stop) && strlen($w) > 1));

        $ngrams = [];
        for ($i = 0; $i <= count($words) - $n; $i++) {
            $ngrams[] = implode(' ', array_slice($words, $i, $n));
        }
        return $ngrams; // keep duplicates for Dice
    }

    // ── 3. Character shingle similarity ──────────────────────────────────────

    private function shingleSimilarity(string $text1, string $text2, int $k = 8): float
    {
        $sh1 = $this->charNgrams($this->normaliseForShingle($text1), $k);
        $sh2 = $this->charNgrams($this->normaliseForShingle($text2), $k);
        if (empty($sh1) || empty($sh2)) return 0.0;

        $set1 = array_unique($sh1);
        $set2 = array_unique($sh2);
        $inter = count(array_intersect($set1, $set2));
        $union = count(array_unique(array_merge($set1, $set2)));
        return $union > 0 ? $inter / $union : 0.0;
    }

    private function charNgrams(string $text, int $k): array
    {
        $ngrams = [];
        $len = strlen($text);
        for ($i = 0; $i <= $len - $k; $i++) {
            $ngrams[] = substr($text, $i, $k);
        }
        return $ngrams;
    }

    private function normaliseForShingle(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^\w]/', '', $text);
        return $text;
    }

    // ── 4. TF-IDF cosine similarity ───────────────────────────────────────────

    private function tfidfSimilarity(string $text1, string $text2): float
    {
        $tf1 = $this->getTermFreq($text1);
        $tf2 = $this->getTermFreq($text2);
        if (empty($tf1) || empty($tf2)) return 0.0;

        $allTerms = array_unique(array_merge(array_keys($tf1), array_keys($tf2)));

        $idf = [];
        foreach ($allTerms as $term) {
            $df = (isset($tf1[$term]) ? 1 : 0) + (isset($tf2[$term]) ? 1 : 0);
            $idf[$term] = log(3 / ($df + 1)) + 1;
        }

        $vec1 = $vec2 = [];
        foreach ($allTerms as $term) {
            $vec1[$term] = ($tf1[$term] ?? 0) * $idf[$term];
            $vec2[$term] = ($tf2[$term] ?? 0) * $idf[$term];
        }

        $dot  = array_sum(array_map(fn($t) => $vec1[$t] * $vec2[$t], $allTerms));
        $mag1 = sqrt(array_sum(array_map(fn($v) => $v * $v, $vec1)));
        $mag2 = sqrt(array_sum(array_map(fn($v) => $v * $v, $vec2)));

        if ($mag1 == 0 || $mag2 == 0) return 0.0;
        return min($dot / ($mag1 * $mag2), 1.0); // no artificial cap
    }

    private function getTermFreq(string $text): array
    {
        $stop = ['the','a','an','and','or','but','in','on','at','to','for','of','with','by',
                 'is','are','was','were','be','been','have','has','had','do','does','did'];

        $text  = preg_replace('/[^\w\s]/', '', strtolower($text));
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $words = array_filter($words, fn($w) => !in_array($w, $stop) && strlen($w) > 1);

        $freq    = array_count_values($words);
        $maxFreq = max($freq) ?: 1;
        return array_map(fn($f) => $f / $maxFreq, $freq);
    }

    // ── 5. Semantic cosine similarity ─────────────────────────────────────────

    private function semanticSimilarity(string $text1, string $text2): float
    {
        $f1 = $this->getTermFreq($text1);
        $f2 = $this->getTermFreq($text2);
        if (empty($f1) || empty($f2)) return 0.0;

        $common = array_intersect_key($f1, $f2);
        if (empty($common)) return 0.0;

        $dot  = array_sum(array_map(fn($w) => $f1[$w] * $f2[$w], array_keys($common)));
        $mag1 = sqrt(array_sum(array_map(fn($v) => $v * $v, $f1)));
        $mag2 = sqrt(array_sum(array_map(fn($v) => $v * $v, $f2)));

        if ($mag1 == 0 || $mag2 == 0) return 0.0;
        return min($dot / ($mag1 * $mag2), 1.0);
    }

    // ── 6. Word overlap (Jaccard on significant words) ────────────────────────

    private function wordOverlap(string $text1, string $text2): float
    {
        $w1 = $this->getSignificantWords($text1);
        $w2 = $this->getSignificantWords($text2);
        if (empty($w1) || empty($w2)) return 0.0;

        $inter = count(array_intersect($w1, $w2));
        $union = count(array_unique(array_merge($w1, $w2)));
        return $union > 0 ? $inter / $union : 0.0;
    }

    private function getSignificantWords(string $text): array
    {
        $stop = ['the','a','an','and','or','but','in','on','at','to','for','of','with','by',
                 'is','are','was','were','be','been','have','has','had','do','does','did',
                 'will','would','could','should','this','that','these','those','it','its'];

        $text  = preg_replace('/[^\w\s]/', '', strtolower($text));
        $words = array_unique(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));
        return array_values(array_filter($words, fn($w) => !in_array($w, $stop) && strlen($w) > 2));
    }

    // ── 7. LCS-based similarity ───────────────────────────────────────────────

    private function lcsSimilarity(string $text1, string $text2): float
    {
        // Work at word level for speed
        $w1 = $this->tokenise($text1);
        $w2 = $this->tokenise($text2);

        $l1 = count($w1);
        $l2 = count($w2);

        if ($l1 === 0 || $l2 === 0) return 0.0;

        // Cap to avoid O(n²) on very long texts
        $w1 = array_slice($w1, 0, 300);
        $w2 = array_slice($w2, 0, 300);
        $l1 = count($w1);
        $l2 = count($w2);

        $dp = array_fill(0, $l1 + 1, array_fill(0, $l2 + 1, 0));
        for ($i = 1; $i <= $l1; $i++) {
            for ($j = 1; $j <= $l2; $j++) {
                $dp[$i][$j] = $w1[$i-1] === $w2[$j-1]
                    ? $dp[$i-1][$j-1] + 1
                    : max($dp[$i-1][$j], $dp[$i][$j-1]);
            }
        }

        $lcs = $dp[$l1][$l2];
        return (2 * $lcs) / ($l1 + $l2); // Dice on LCS
    }

    // ── 8. Sliding-window phrase match ────────────────────────────────────────
    // Detects copied passages even when surrounded by original text

    private function slidingWindowMatch(string $text1, string $text2, int $windowSize = 6): float
    {
        $w1 = $this->tokenise($text1);
        $w2 = $this->tokenise($text2);

        if (count($w1) < $windowSize || count($w2) < $windowSize) return 0.0;

        // Build hash set of all windows in text2
        $windows2 = [];
        for ($i = 0; $i <= count($w2) - $windowSize; $i++) {
            $windows2[implode(' ', array_slice($w2, $i, $windowSize))] = true;
        }

        $matched = 0;
        $total   = count($w1) - $windowSize + 1;

        for ($i = 0; $i <= count($w1) - $windowSize; $i++) {
            $window = implode(' ', array_slice($w1, $i, $windowSize));
            if (isset($windows2[$window])) $matched++;
        }

        return $total > 0 ? $matched / $total : 0.0;
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function tokenise(string $text): array
    {
        $text = preg_replace('/[^\w\s]/', '', strtolower($text));
        return preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
    }

    public function getSentences(string $text): array
    {
        // Split on sentence-ending punctuation followed by whitespace or end
        $parts = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_filter(array_map('trim', $parts), fn($s) => strlen($s) > 10));
    }

    public function normaliseSentence(string $s): string
    {
        $s = strtolower(trim($s));
        $s = preg_replace('/[^\w\s]/', '', $s);
        $s = preg_replace('/\s+/', ' ', $s);
        return trim($s);
    }
}
