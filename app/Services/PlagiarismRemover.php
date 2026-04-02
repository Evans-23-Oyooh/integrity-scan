<?php

namespace App\Services;

class PlagiarismRemover
{
    private array $synonyms = [
        'important'   => ['significant', 'key', 'critical', 'essential', 'vital'],
        'show'        => ['reveal', 'display', 'demonstrate', 'highlight', 'present'],
        'use'         => ['apply', 'employ', 'utilise', 'leverage', 'adopt'],
        'make'        => ['create', 'build', 'produce', 'develop', 'form'],
        'get'         => ['obtain', 'gain', 'acquire', 'receive', 'secure'],
        'help'        => ['assist', 'support', 'aid', 'enable', 'facilitate'],
        'change'      => ['alter', 'modify', 'adjust', 'shift', 'transform'],
        'increase'    => ['grow', 'rise', 'expand', 'boost', 'improve'],
        'decrease'    => ['drop', 'fall', 'reduce', 'shrink', 'lower'],
        'big'         => ['large', 'major', 'substantial', 'significant', 'considerable'],
        'small'       => ['minor', 'limited', 'modest', 'slight', 'minimal'],
        'good'        => ['great', 'strong', 'solid', 'positive', 'effective'],
        'bad'         => ['poor', 'weak', 'harmful', 'negative', 'problematic'],
        'many'        => ['numerous', 'several', 'various', 'multiple', 'a range of'],
        'different'   => ['distinct', 'varied', 'diverse', 'alternative', 'separate'],
        'new'         => ['recent', 'modern', 'fresh', 'novel', 'current'],
        'old'         => ['existing', 'traditional', 'established', 'prior', 'previous'],
        'fast'        => ['quick', 'rapid', 'swift', 'speedy', 'prompt'],
        'slow'        => ['gradual', 'steady', 'measured', 'unhurried', 'deliberate'],
        'start'       => ['begin', 'launch', 'initiate', 'kick off', 'open'],
        'end'         => ['finish', 'close', 'complete', 'wrap up', 'conclude'],
        'think'       => ['believe', 'feel', 'consider', 'reckon', 'suppose'],
        'know'        => ['understand', 'recognise', 'realise', 'grasp', 'see'],
        'find'        => ['discover', 'identify', 'spot', 'detect', 'uncover'],
        'give'        => ['offer', 'provide', 'supply', 'hand over', 'deliver'],
        'need'        => ['require', 'want', 'call for', 'demand', 'depend on'],
        'say'         => ['state', 'note', 'mention', 'point out', 'explain'],
        'try'         => ['attempt', 'aim', 'seek', 'work to', 'strive'],
        'keep'        => ['maintain', 'hold', 'retain', 'preserve', 'sustain'],
        'allow'       => ['let', 'permit', 'enable', 'give', 'support'],
        'provide'     => ['offer', 'give', 'supply', 'deliver', 'bring'],
        'include'     => ['cover', 'involve', 'contain', 'feature', 'encompass'],
        'create'      => ['build', 'develop', 'produce', 'generate', 'design'],
        'lead'        => ['guide', 'drive', 'head', 'direct', 'steer'],
        'understand'  => ['grasp', 'see', 'recognise', 'appreciate', 'follow'],
        'suggest'     => ['propose', 'recommend', 'hint', 'indicate', 'imply'],
        'require'     => ['need', 'call for', 'demand', 'depend on', 'involve'],
        'report'      => ['note', 'record', 'document', 'describe', 'outline'],
        'decide'      => ['choose', 'opt', 'resolve', 'settle on', 'pick'],
        'believe'     => ['think', 'feel', 'hold', 'consider', 'reckon'],
        'however'     => ['but', 'yet', 'still', 'even so', 'that said'],
        'therefore'   => ['so', 'as a result', 'because of this', 'for this reason', 'thus'],
        'furthermore' => ['also', 'plus', 'on top of that', 'what\'s more', 'and'],
        'moreover'    => ['also', 'besides', 'in addition', 'plus', 'and'],
        'additionally'=> ['also', 'plus', 'as well', 'on top of that', 'and'],
        'consequently'=> ['so', 'as a result', 'because of this', 'this means', 'therefore'],
        'significant' => ['notable', 'major', 'key', 'important', 'considerable'],
        'various'     => ['different', 'several', 'a range of', 'multiple', 'diverse'],
        'ensure'      => ['make sure', 'guarantee', 'confirm', 'check', 'verify'],
        'obtain'      => ['get', 'gain', 'acquire', 'secure', 'receive'],
        'utilise'     => ['use', 'apply', 'employ', 'make use of', 'work with'],
        'demonstrate' => ['show', 'prove', 'reveal', 'illustrate', 'highlight'],
        'implement'   => ['put in place', 'apply', 'use', 'carry out', 'roll out'],
        'achieve'     => ['reach', 'hit', 'attain', 'accomplish', 'deliver'],
        'improve'     => ['boost', 'enhance', 'strengthen', 'upgrade', 'better'],
        'develop'     => ['build', 'create', 'grow', 'expand', 'advance'],
        'establish'   => ['set up', 'create', 'build', 'form', 'found'],
        'identify'    => ['spot', 'find', 'pinpoint', 'detect', 'recognise'],
        'consider'    => ['think about', 'look at', 'weigh up', 'examine', 'review'],
        'approach'    => ['method', 'way', 'strategy', 'technique', 'angle'],
        'process'     => ['method', 'procedure', 'system', 'approach', 'workflow'],
        'impact'      => ['effect', 'influence', 'result', 'outcome', 'consequence'],
        'challenge'   => ['difficulty', 'problem', 'issue', 'hurdle', 'obstacle'],
        'opportunity' => ['chance', 'opening', 'possibility', 'prospect', 'option'],
        'effective'   => ['successful', 'useful', 'powerful', 'strong', 'capable'],
        'efficient'   => ['productive', 'streamlined', 'fast', 'capable', 'smooth'],
        'specific'    => ['particular', 'exact', 'precise', 'defined', 'clear'],
        'current'     => ['present', 'existing', 'today\'s', 'modern', 'recent'],
        'primary'     => ['main', 'key', 'chief', 'leading', 'top'],
        'additional'  => ['extra', 'more', 'further', 'added', 'other'],
        'overall'     => ['in general', 'broadly', 'on the whole', 'generally', 'across the board'],
    ];

    public function removePlagiarism(string $text, string $method = 'paraphrase', string $intensity = 'moderate'): string
    {
        return match ($method) {
            'synonym'     => $this->synonymReplacement($text, $intensity),
            'restructure' => $this->sentenceRestructure($text, $intensity),
            'voice'       => $this->voiceConversion($text),
            'all'         => $this->voiceConversion(
                                $this->sentenceRestructure(
                                    $this->synonymReplacement($text, $intensity),
                                    $intensity
                                )
                             ),
            default       => $this->synonymReplacement(
                                $this->sentenceRestructure($text, $intensity),
                                $intensity
                             ),
        };
    }

    // ── Synonym replacement ───────────────────────────────────────────────────
    private function synonymReplacement(string $text, string $intensity): string
    {
        $rate = match ($intensity) {
            'light'      => 0.30,
            'aggressive' => 0.75,
            default      => 0.55,
        };

        $words = explode(' ', $text);

        foreach ($words as $i => $word) {
            $clean = strtolower(preg_replace('/[^a-zA-Z]/', '', $word));

            if (!isset($this->synonyms[$clean])) continue;
            if ((mt_rand(1, 100) / 100) > $rate) continue;

            $replacement = $this->synonyms[$clean][array_rand($this->synonyms[$clean])];

            // Preserve capitalisation
            if (ctype_upper($word[0] ?? '')) {
                $replacement = ucfirst($replacement);
            }

            // Preserve trailing punctuation
            $punct = preg_replace('/[a-zA-Z\s]/', '', $word);
            $words[$i] = $replacement . $punct;
        }

        return implode(' ', $words);
    }

    // ── Sentence restructure ──────────────────────────────────────────────────
    private function sentenceRestructure(string $text, string $intensity): string
    {
        $sentences = preg_split('/([.!?]+)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        $result    = [];

        for ($i = 0; $i < count($sentences); $i += 2) {
            $sentence  = trim($sentences[$i] ?? '');
            $delimiter = $sentences[$i + 1] ?? '.';

            if (empty($sentence)) continue;

            $shouldRestructure = match ($intensity) {
                'light'      => mt_rand(0, 3) === 0,
                'aggressive' => true,
                default      => (bool) mt_rand(0, 1),
            };

            if ($shouldRestructure) {
                $sentence = $this->restructureSentence($sentence);
            }

            $result[] = $sentence . $delimiter;
        }

        return implode(' ', $result);
    }

    private function restructureSentence(string $sentence): string
    {
        $words = explode(' ', trim($sentence));

        // Split long sentences at conjunctions
        if (count($words) > 18) {
            $conjunctions = ['and', 'but', 'so', 'because', 'although', 'while', 'since', 'when'];
            for ($i = 8; $i < count($words) - 4; $i++) {
                if (in_array(strtolower($words[$i]), $conjunctions)) {
                    $part1 = implode(' ', array_slice($words, 0, $i));
                    $part2 = ucfirst(implode(' ', array_slice($words, $i + 1)));
                    return $part1 . '. ' . $part2;
                }
            }
        }

        // Rearrange clauses split by comma
        $parts = preg_split('/(,\s+)/', $sentence, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (count($parts) >= 5) {
            // Move last clause to front
            $lastClause = array_pop($parts);
            array_pop($parts); // remove trailing comma
            return ucfirst(trim($lastClause)) . ', ' . lcfirst(trim(implode('', $parts)));
        }

        return $sentence;
    }

    // ── Voice conversion ──────────────────────────────────────────────────────
    private function voiceConversion(string $text): string
    {
        $sentences = preg_split('/([.!?]+)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        $result    = [];

        for ($i = 0; $i < count($sentences); $i += 2) {
            $sentence  = trim($sentences[$i] ?? '');
            $delimiter = $sentences[$i + 1] ?? '.';

            if (empty($sentence)) continue;

            if (preg_match('/\b(is|are|was|were|be|been|being)\s+\w+ed\b/i', $sentence)) {
                // Passive → active: "was written by John" → "John wrote"
                $sentence = preg_replace('/\b(is|are|was|were)\s+(\w+ed)\s+by\s+(\w+)/i', '$3 $2', $sentence);
            }

            $result[] = $sentence . $delimiter;
        }

        return implode(' ', $result);
    }

    // ── Improvement calculation ───────────────────────────────────────────────
    public function calculateImprovement(string $originalText, string $rewrittenText, $documents): array
    {
        $detector = new PlagiarismDetector();

        $docs = is_array($documents) ? $documents : $documents->all();

        $originalScore = $detector->detectPlagiarism($originalText, $docs);
        $newScore      = $detector->detectPlagiarism($rewrittenText, $docs);

        return [
            'original_score'         => round($originalScore * 100, 2),
            'new_score'              => round($newScore * 100, 2),
            'improvement'            => round(($originalScore - $newScore) * 100, 2),
            'improvement_percentage' => $originalScore > 0
                ? round((($originalScore - $newScore) / $originalScore) * 100, 2)
                : 0,
        ];
    }

    // ── Word-level diff: returns tokens with change markers ───────────────────
    public function computeDiff(string $original, string $rewritten): array
    {
        $origWords = preg_split('/\b/', $original);
        $newWords  = preg_split('/\b/', $rewritten);

        // LCS-based diff
        $m = count($origWords);
        $n = count($newWords);

        // Build LCS table (chunked to avoid memory issues on large texts)
        $lcs = array_fill(0, $m + 1, array_fill(0, $n + 1, 0));
        for ($i = 1; $i <= $m; $i++) {
            for ($j = 1; $j <= $n; $j++) {
                if ($origWords[$i - 1] === $newWords[$j - 1]) {
                    $lcs[$i][$j] = $lcs[$i - 1][$j - 1] + 1;
                } else {
                    $lcs[$i][$j] = max($lcs[$i - 1][$j], $lcs[$i][$j - 1]);
                }
            }
        }

        // Backtrack
        $origDiff = [];
        $newDiff  = [];
        $i = $m; $j = $n;
        while ($i > 0 || $j > 0) {
            if ($i > 0 && $j > 0 && $origWords[$i - 1] === $newWords[$j - 1]) {
                array_unshift($origDiff, ['text' => $origWords[$i - 1], 'type' => 'same']);
                array_unshift($newDiff,  ['text' => $newWords[$j - 1],  'type' => 'same']);
                $i--; $j--;
            } elseif ($j > 0 && ($i === 0 || $lcs[$i][$j - 1] >= $lcs[$i - 1][$j])) {
                array_unshift($newDiff, ['text' => $newWords[$j - 1], 'type' => 'added']);
                $j--;
            } else {
                array_unshift($origDiff, ['text' => $origWords[$i - 1], 'type' => 'removed']);
                $i--;
            }
        }

        return ['original' => $origDiff, 'rewritten' => $newDiff];
    }
}
