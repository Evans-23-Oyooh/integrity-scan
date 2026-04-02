<?php

namespace App\Services;

class AIHumanizer
{
    private PythonMLService $ml;
    private PlagiarismRemover $remover;

    public function __construct()
    {
        $this->ml = new PythonMLService();
        $this->remover = new PlagiarismRemover();
    }

    /**
     * Humanize AI-generated text using multiple techniques
     */
    public function humanize(string $text, string $intensity = 'moderate'): string
    {
        $text = trim($text);
        
        if (strlen($text) < 10) {
            return $text;
        }

        // Try ML-based humanization first
        if ($this->ml->isAvailable()) {
            $result = $this->ml->paraphrase($text, $intensity, 'humanize');
            if ($result && !empty($result['paraphrased'])) {
                return $result['paraphrased'];
            }
        }

        // Fallback to multi-technique approach
        $humanized = $text;
        
        // Apply techniques based on intensity
        switch ($intensity) {
            case 'light':
                $humanized = $this->addContractions($humanized);
                $humanized = $this->addPersonalVoice($humanized, 0.3);
                break;
            case 'moderate':
                $humanized = $this->addContractions($humanized);
                $humanized = $this->addPersonalVoice($humanized, 0.5);
                $humanized = $this->varyVocabulary($humanized, 0.4);
                $humanized = $this->restructureSentences($humanized, 0.4);
                break;
            case 'aggressive':
                $humanized = $this->addContractions($humanized);
                $humanized = $this->addPersonalVoice($humanized, 0.7);
                $humanized = $this->varyVocabulary($humanized, 0.7);
                $humanized = $this->restructureSentences($humanized, 0.7);
                $humanized = $this->addEmotionalLanguage($humanized, 0.5);
                break;
        }

        return $humanized;
    }

    /**
     * Add contractions to make text more conversational
     */
    private function addContractions(string $text): string
    {
        $contractionMap = [
            'do not' => "don't",
            'does not' => "doesn't",
            'did not' => "didn't",
            'will not' => "won't",
            'would not' => "wouldn't",
            'could not' => "couldn't",
            'should not' => "shouldn't",
            'cannot' => "can't",
            'can not' => "can't",
            'have not' => "haven't",
            'has not' => "hasn't",
            'had not' => "hadn't",
            'is not' => "isn't",
            'are not' => "aren't",
            'was not' => "wasn't",
            'were not' => "weren't",
            'I am' => "I'm",
            'you are' => "you're",
            'he is' => "he's",
            'she is' => "she's",
            'it is' => "it's",
            'we are' => "we're",
            'they are' => "they're",
            'I will' => "I'll",
            'you will' => "you'll",
            'he will' => "he'll",
            'she will' => "she'll",
            'we will' => "we'll",
            'they will' => "they'll",
            'I have' => "I've",
            'you have' => "you've",
            'we have' => "we've",
            'they have' => "they've",
            'that is' => "that's",
            'there is' => "there's",
            'here is' => "here's",
            'what is' => "what's",
            'who is' => "who's",
        ];

        $text = preg_replace_callback('/\b(' . implode('|', array_map('preg_quote', array_keys($contractionMap))) . ')\b/i', 
            function($matches) use ($contractionMap) {
                $key = strtolower($matches[1]);
                return $contractionMap[$key] ?? $matches[1];
            }, 
            $text
        );

        return $text;
    }

    /**
     * Add personal voice and first-person perspective
     */
    private function addPersonalVoice(string $text, float $probability = 0.5): string
    {
        $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        
        $personalPhrases = [
            'I think',
            'I believe',
            'In my opinion',
            'From my perspective',
            'I found that',
            'I noticed',
            'I realized',
            'To me',
            'I would say',
            'It seems to me',
        ];

        $humanized = [];
        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            
            // Skip if already has personal voice
            if (preg_match('/\b(I|me|my|we|us|our)\b/i', $sentence)) {
                $humanized[] = $sentence;
                continue;
            }

            // Randomly add personal voice
            if (rand(0, 100) / 100 < $probability && strlen($sentence) > 20) {
                $phrase = $personalPhrases[array_rand($personalPhrases)];
                $humanized[] = $phrase . ', ' . lcfirst($sentence);
            } else {
                $humanized[] = $sentence;
            }
        }

        return implode(' ', $humanized);
    }

    /**
     * Vary vocabulary to avoid repetition
     */
    private function varyVocabulary(string $text, float $probability = 0.5): string
    {
        $synonymMap = [
            'important' => ['crucial', 'significant', 'vital', 'key', 'essential'],
            'however' => ['but', 'yet', 'still', 'nonetheless', 'though'],
            'therefore' => ['so', 'thus', 'hence', 'as a result', 'consequently'],
            'furthermore' => ['also', 'additionally', 'plus', 'moreover', 'in addition'],
            'demonstrate' => ['show', 'prove', 'illustrate', 'reveal', 'exhibit'],
            'indicate' => ['suggest', 'imply', 'point to', 'signal', 'hint at'],
            'utilize' => ['use', 'employ', 'apply', 'leverage', 'harness'],
            'facilitate' => ['enable', 'allow', 'help', 'support', 'aid'],
            'implement' => ['carry out', 'execute', 'perform', 'conduct', 'do'],
            'significant' => ['notable', 'considerable', 'substantial', 'marked', 'pronounced'],
            'various' => ['different', 'diverse', 'multiple', 'several', 'assorted'],
            'regarding' => ['about', 'concerning', 'on', 'with respect to', 'as for'],
            'essentially' => ['basically', 'fundamentally', 'at heart', 'in essence', 'really'],
            'ultimately' => ['finally', 'in the end', 'eventually', 'at last', 'in conclusion'],
        ];

        foreach ($synonymMap as $word => $synonyms) {
            $text = preg_replace_callback('/\b' . preg_quote($word) . '\b/i',
                function($matches) use ($synonyms, $probability) {
                    if (rand(0, 100) / 100 < $probability) {
                        return $synonyms[array_rand($synonyms)];
                    }
                    return $matches[0];
                },
                $text
            );
        }

        return $text;
    }

    /**
     * Restructure sentences to vary syntax
     */
    private function restructureSentences(string $text, float $probability = 0.5): string
    {
        $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        
        $restructured = [];
        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            
            if (rand(0, 100) / 100 < $probability && strlen($sentence) > 30) {
                // Try to restructure
                $restructured[] = $this->restructureSentence($sentence);
            } else {
                $restructured[] = $sentence;
            }
        }

        return implode(' ', $restructured);
    }

    /**
     * Restructure a single sentence
     */
    private function restructureSentence(string $sentence): string
    {
        // Remove trailing punctuation
        $punct = '';
        if (preg_match('/[.!?]+$/', $sentence, $m)) {
            $punct = $m[0];
            $sentence = substr($sentence, 0, -strlen($punct));
        }

        // Split on common conjunctions
        $parts = preg_split('/\s+(because|since|although|while|when|if|unless|until|before|after)\s+/i', 
                           $sentence, 2, PREG_SPLIT_DELIM_CAPTURE);

        if (count($parts) >= 3) {
            $conj = strtolower($parts[1]);
            $first = trim($parts[0]);
            $second = trim($parts[2]);

            // Randomly reverse clause order
            if (rand(0, 1)) {
                // Adjust conjunction if needed
                $conjMap = [
                    'because' => 'since',
                    'since' => 'because',
                    'although' => 'though',
                    'while' => 'whereas',
                ];
                $newConj = $conjMap[$conj] ?? $conj;
                return $second . ' ' . $newConj . ' ' . $first . $punct;
            }
        }

        return $sentence . $punct;
    }

    /**
     * Add emotional language and expressions
     */
    private function addEmotionalLanguage(string $text, float $probability = 0.5): string
    {
        $emotionalExpressions = [
            'really' => ['truly', 'genuinely', 'honestly', 'actually'],
            'very' => ['quite', 'rather', 'pretty', 'fairly'],
            'good' => ['great', 'wonderful', 'fantastic', 'excellent'],
            'bad' => ['terrible', 'awful', 'horrible', 'dreadful'],
            'interesting' => ['fascinating', 'intriguing', 'compelling', 'captivating'],
            'important' => ['critical', 'vital', 'essential', 'crucial'],
        ];

        foreach ($emotionalExpressions as $word => $alternatives) {
            $text = preg_replace_callback('/\b' . preg_quote($word) . '\b/i',
                function($matches) use ($alternatives, $probability) {
                    if (rand(0, 100) / 100 < $probability) {
                        return $alternatives[array_rand($alternatives)];
                    }
                    return $matches[0];
                },
                $text
            );
        }

        return $text;
    }

    /**
     * Calculate humanization score (0-100)
     */
    public function calculateHumanizationScore(string $originalText, string $humanizedText): float
    {
        $detector = new AIDetector();
        
        $originalScore = $detector->detectAI($originalText)['ai_score'];
        $humanizedScore = $detector->detectAI($humanizedText)['ai_score'];
        
        // Score is the reduction in AI probability
        $improvement = max(0, $originalScore - $humanizedScore);
        
        return round($improvement, 1);
    }

    /**
     * Get detailed humanization metrics
     */
    public function getMetrics(string $originalText, string $humanizedText): array
    {
        $detector = new AIDetector();
        
        $originalAnalysis = $detector->detectAI($originalText);
        $humanizedAnalysis = $detector->detectAI($humanizedText);
        
        $originalWords = str_word_count($originalText);
        $humanizedWords = str_word_count($humanizedText);
        
        // Count contractions
        $contractions = ["don't", "can't", "won't", "isn't", "aren't", "wasn't", "weren't",
                        "haven't", "hasn't", "hadn't", "wouldn't", "couldn't", "shouldn't",
                        "i'm", "you're", "he's", "she's", "it's", "we're", "they're"];
        
        $originalContractions = 0;
        $humanizedContractions = 0;
        
        foreach ($contractions as $c) {
            $originalContractions += substr_count(strtolower($originalText), $c);
            $humanizedContractions += substr_count(strtolower($humanizedText), $c);
        }
        
        // Count personal pronouns
        $pronouns = ['i ', 'me ', 'my ', 'we ', 'us ', 'our '];
        $originalPronouns = 0;
        $humanizedPronouns = 0;
        
        foreach ($pronouns as $p) {
            $originalPronouns += substr_count(strtolower($originalText), $p);
            $humanizedPronouns += substr_count(strtolower($humanizedText), $p);
        }
        
        return [
            'ai_score_reduction' => round($originalAnalysis['ai_score'] - $humanizedAnalysis['ai_score'], 1),
            'original_ai_score' => $originalAnalysis['ai_score'],
            'humanized_ai_score' => $humanizedAnalysis['ai_score'],
            'contractions_added' => $humanizedContractions - $originalContractions,
            'personal_pronouns_added' => $humanizedPronouns - $originalPronouns,
            'word_count_change' => $humanizedWords - $originalWords,
            'original_confidence' => $originalAnalysis['confidence'],
            'humanized_confidence' => $humanizedAnalysis['confidence'],
        ];
    }
}
