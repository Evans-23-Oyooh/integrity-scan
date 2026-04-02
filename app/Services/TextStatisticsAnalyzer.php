<?php

namespace App\Services;

class TextStatisticsAnalyzer
{
    public function analyze($text)
    {
        $words = $this->getWords($text);
        $sentences = $this->getSentences($text);
        $paragraphs = $this->getParagraphs($text);
        $characters = strlen($text);
        $charactersNoSpaces = strlen(preg_replace('/\s+/', '', $text));
        
        $wordCount = count($words);
        $sentenceCount = count($sentences);
        $paragraphCount = count($paragraphs);
        
        $avgWordLength = $wordCount > 0 ? round(array_sum(array_map('strlen', $words)) / $wordCount, 2) : 0;
        $avgSentenceLength = $sentenceCount > 0 ? round($wordCount / $sentenceCount, 2) : 0;
        $avgParagraphLength = $paragraphCount > 0 ? round($sentenceCount / $paragraphCount, 2) : 0;
        
        $uniqueWords = count(array_unique(array_map('strtolower', $words)));
        $lexicalDiversity = $wordCount > 0 ? round($uniqueWords / $wordCount, 4) : 0;
        
        $syllableCount = $this->countSyllables($words);
        $complexWords = $this->countComplexWords($words);
        
        $fleschReadingEase = $this->calculateFleschReadingEase($wordCount, $sentenceCount, $syllableCount);
        $fleschKincaidGrade = $this->calculateFleschKincaidGrade($wordCount, $sentenceCount, $syllableCount);
        $gunningFog = $this->calculateGunningFog($wordCount, $sentenceCount, $complexWords);
        
        $readingTime = $this->calculateReadingTime($wordCount);
        $speakingTime = $this->calculateSpeakingTime($wordCount);
        
        $longestWord = $this->getLongestWord($words);
        $shortestWord = $this->getShortestWord($words);
        $mostCommonWords = $this->getMostCommonWords($words, 10);
        
        return [
            'characters' => $characters,
            'characters_no_spaces' => $charactersNoSpaces,
            'words' => $wordCount,
            'sentences' => $sentenceCount,
            'paragraphs' => $paragraphCount,
            'avg_word_length' => $avgWordLength,
            'avg_sentence_length' => $avgSentenceLength,
            'avg_paragraph_length' => $avgParagraphLength,
            'unique_words' => $uniqueWords,
            'lexical_diversity' => $lexicalDiversity,
            'syllables' => $syllableCount,
            'complex_words' => $complexWords,
            'flesch_reading_ease' => $fleschReadingEase,
            'flesch_kincaid_grade' => $fleschKincaidGrade,
            'gunning_fog' => $gunningFog,
            'reading_time' => $readingTime,
            'speaking_time' => $speakingTime,
            'longest_word' => $longestWord,
            'shortest_word' => $shortestWord,
            'most_common_words' => $mostCommonWords,
            'readability_level' => $this->getReadabilityLevel($fleschReadingEase)
        ];
    }

    private function getWords($text)
    {
        $text = preg_replace('/[^a-zA-Z0-9\s\'-]/', '', $text);
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        return array_filter($words, function($word) {
            return strlen($word) > 0;
        });
    }

    private function getSentences($text)
    {
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        return array_filter(array_map('trim', $sentences), function($s) {
            return strlen($s) > 0;
        });
    }

    private function getParagraphs($text)
    {
        $paragraphs = preg_split('/\n\s*\n/', $text, -1, PREG_SPLIT_NO_EMPTY);
        return array_filter(array_map('trim', $paragraphs), function($p) {
            return strlen($p) > 0;
        });
    }

    private function countSyllables($words)
    {
        $totalSyllables = 0;
        foreach ($words as $word) {
            $totalSyllables += $this->syllablesInWord($word);
        }
        return $totalSyllables;
    }

    private function syllablesInWord($word)
    {
        $word = strtolower($word);
        $word = preg_replace('/[^a-z]/', '', $word);
        
        if (strlen($word) <= 3) return 1;
        
        $word = preg_replace('/(?:[^laeiouy]es|ed|[^laeiouy]e)$/', '', $word);
        $word = preg_replace('/^y/', '', $word);
        
        $syllables = preg_match_all('/[aeiouy]{1,2}/', $word);
        
        return max(1, $syllables);
    }

    private function countComplexWords($words)
    {
        $complexCount = 0;
        foreach ($words as $word) {
            if ($this->syllablesInWord($word) >= 3) {
                $complexCount++;
            }
        }
        return $complexCount;
    }

    private function calculateFleschReadingEase($words, $sentences, $syllables)
    {
        if ($words == 0 || $sentences == 0) return 0;
        
        $score = 206.835 - 1.015 * ($words / $sentences) - 84.6 * ($syllables / $words);
        return round(max(0, min(100, $score)), 2);
    }

    private function calculateFleschKincaidGrade($words, $sentences, $syllables)
    {
        if ($words == 0 || $sentences == 0) return 0;
        
        $grade = 0.39 * ($words / $sentences) + 11.8 * ($syllables / $words) - 15.59;
        return round(max(0, $grade), 2);
    }

    private function calculateGunningFog($words, $sentences, $complexWords)
    {
        if ($words == 0 || $sentences == 0) return 0;
        
        $fog = 0.4 * (($words / $sentences) + 100 * ($complexWords / $words));
        return round(max(0, $fog), 2);
    }

    private function calculateReadingTime($words)
    {
        $wordsPerMinute = 200;
        $minutes = ceil($words / $wordsPerMinute);
        return $minutes;
    }

    private function calculateSpeakingTime($words)
    {
        $wordsPerMinute = 130;
        $minutes = ceil($words / $wordsPerMinute);
        return $minutes;
    }

    private function getLongestWord($words)
    {
        if (empty($words)) return '';
        
        $longest = '';
        foreach ($words as $word) {
            if (strlen($word) > strlen($longest)) {
                $longest = $word;
            }
        }
        return $longest;
    }

    private function getShortestWord($words)
    {
        if (empty($words)) return '';
        
        $shortest = $words[0];
        foreach ($words as $word) {
            if (strlen($word) < strlen($shortest)) {
                $shortest = $word;
            }
        }
        return $shortest;
    }

    private function getMostCommonWords($words, $limit = 10)
    {
        $stopWords = ['the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for',
                     'of', 'with', 'by', 'from', 'as', 'is', 'was', 'are', 'were', 'be',
                     'been', 'being', 'have', 'has', 'had', 'do', 'does', 'did', 'will',
                     'would', 'should', 'could', 'may', 'might', 'can', 'this', 'that',
                     'these', 'those', 'i', 'you', 'he', 'she', 'it', 'we', 'they'];
        
        $wordsLower = array_map('strtolower', $words);
        $wordsFiltered = array_filter($wordsLower, function($word) use ($stopWords) {
            return !in_array($word, $stopWords) && strlen($word) > 2;
        });
        
        $frequency = array_count_values($wordsFiltered);
        arsort($frequency);
        
        return array_slice($frequency, 0, $limit, true);
    }

    private function getReadabilityLevel($fleschScore)
    {
        if ($fleschScore >= 90) return 'Very Easy (5th grade)';
        if ($fleschScore >= 80) return 'Easy (6th grade)';
        if ($fleschScore >= 70) return 'Fairly Easy (7th grade)';
        if ($fleschScore >= 60) return 'Standard (8th-9th grade)';
        if ($fleschScore >= 50) return 'Fairly Difficult (10th-12th grade)';
        if ($fleschScore >= 30) return 'Difficult (College)';
        return 'Very Difficult (College Graduate)';
    }
}
