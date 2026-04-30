<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * WebPlagiarismDetector
 *
 * How it works:
 *  1. Split text into sentences
 *  2. For each sentence, search Google Custom Search (or Bing) for exact phrase
 *  3. Fetch the top result pages and extract their text
 *  4. Compare fetched content against the sentence using string similarity
 *  5. Mark sentence as plagiarised if similarity >= threshold
 *
 * Free quotas:
 *  - Google Custom Search: 100 queries/day free
 *  - Bing Search API: 1,000 queries/month free
 *  - Fallback: scrape search result snippets directly (no API key needed)
 */
class WebPlagiarismDetector
{
    private ?string $googleApiKey;
    private ?string $googleCseId;
    private ?string $bingApiKey;
    private int     $timeout = 15;

    public function __construct()
    {
        $this->googleApiKey = config('services.google_search.key')  ?: null;
        $this->googleCseId  = config('services.google_search.cx')   ?: null;
        $this->bingApiKey   = config('services.bing_search.key')     ?: null;
    }

    /**
     * Main entry point.
     * Returns array with overall_score, plagiarised_sentences, total_sentences, flagged_sentences
     */
    public function detect(string $text): array
    {
        // Check if any search API is configured
        if (!$this->googleApiKey && !$this->bingApiKey) {
            Log::warning('Web plagiarism detection skipped - no search API configured');
            return array_merge($this->emptyResult(), [
                'error' => true,
                'error_message' => 'Web plagiarism detection requires a search API key. Please configure GOOGLE_SEARCH_API_KEY, BING_SEARCH_API_KEY, or SERPAPI_API_KEY in your .env file.'
            ]);
        }

        $sentences = $this->splitSentences($text);
        $sentences = array_values(array_filter($sentences, fn($s) => str_word_count($s) >= 6));

        if (empty($sentences)) {
            return $this->emptyResult();
        }

        $plagiarisedSentences = [];
        $checked = 0;
        $maxToCheck = min(count($sentences), 20); // cap at 20 searches to save quota

        // Pick the most unique/long sentences to check (skip very short ones)
        $toCheck = $this->pickSentencesToCheck($sentences, $maxToCheck);

        foreach ($toCheck as $sentence) {
            $result = $this->checkSentence($sentence);
            $checked++;

            if ($result !== null) {
                $plagiarisedSentences[] = $result;
            }

            // Small delay to avoid rate limiting
            if ($checked < count($toCheck)) {
                usleep(200000); // 200ms
            }
        }

        // Calculate overall score based on ratio of plagiarised sentences
        $totalSentences = count($sentences);
        $flagged        = count($plagiarisedSentences);
        $overallScore   = $totalSentences > 0 ? round(($flagged / $totalSentences) * 100) : 0;

        return [
            'overall_score'         => $overallScore,
            'plagiarised_sentences' => $plagiarisedSentences,
            'total_sentences'       => $totalSentences,
            'flagged_sentences'     => $flagged,
        ];
    }

    /**
     * Check a single sentence against the web.
     * Returns null if not plagiarised, or array with text/similarity/source/url.
     */
    private function checkSentence(string $sentence): ?array
    {
        // Cache results to avoid re-checking same sentence
        $cacheKey = 'plag_' . md5($sentence);
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // Build search query — use first 10 words as exact phrase search
        $words    = explode(' ', $sentence);
        $phrase   = implode(' ', array_slice($words, 0, min(10, count($words))));
        $query    = '"' . $phrase . '"';

        $results = $this->searchGoogle($query)
                ?? $this->searchBing($query)
                ?? $this->searchFallback($phrase);

        if (empty($results)) {
            Cache::put($cacheKey, null, 3600);
            return null;
        }

        // Check each result
        foreach ($results as $result) {
            $pageText = $this->fetchPageText($result['url'] ?? '');
            $source   = $result['source'] ?? $result['url'] ?? 'Unknown';

            // Compare sentence against snippet first (fast)
            $snippet = $result['snippet'] ?? '';
            similar_text(
                strtolower($sentence),
                strtolower($snippet),
                $snippetSim
            );

            // Compare against full page text if we got it
            $pageSim = 0;
            if ($pageText) {
                $pageSim = $this->findBestMatch($sentence, $pageText);
            }

            $bestSim = max($snippetSim, $pageSim);

            if ($bestSim >= 55) {
                $found = [
                    'text'       => $sentence,
                    'similarity' => round($bestSim, 1),
                    'source'     => $source,
                    'url'        => $result['url'] ?? '',
                ];
                Cache::put($cacheKey, $found, 3600);
                return $found;
            }
        }

        Cache::put($cacheKey, null, 3600);
        return null;
    }

    /**
     * Find the best similarity between a sentence and any window of the page text.
     */
    private function findBestMatch(string $sentence, string $pageText): float
    {
        $sentNorm = strtolower(trim($sentence));
        $pageNorm = strtolower($pageText);

        // Direct substring check first (fastest)
        if (str_contains($pageNorm, $sentNorm)) {
            return 100.0;
        }

        // Sliding window comparison — compare sentence against chunks of similar length
        $sentLen  = strlen($sentNorm);
        $pageLen  = strlen($pageNorm);
        $best     = 0.0;
        $step     = max(10, (int)($sentLen * 0.5));

        for ($i = 0; $i < $pageLen - $sentLen; $i += $step) {
            $chunk = substr($pageNorm, $i, $sentLen + 50);
            similar_text($sentNorm, $chunk, $pct);
            if ($pct > $best) {
                $best = $pct;
            }
            if ($best >= 90) break;
        }

        return $best;
    }

    /**
     * Google Custom Search API
     * Free: 100 queries/day — get key at https://developers.google.com/custom-search/v1/overview
     * Get CX (Search Engine ID) at https://programmablesearchengine.google.com/
     */
    private function searchGoogle(string $query): ?array
    {
        if (!$this->googleApiKey || !$this->googleCseId) return null;

        try {
            $response = Http::timeout($this->timeout)->get('https://www.googleapis.com/customsearch/v1', [
                'key' => $this->googleApiKey,
                'cx'  => $this->googleCseId,
                'q'   => $query,
                'num' => 5,
            ]);

            if (!$response->successful()) return null;

            $items = $response->json('items') ?? [];
            return array_map(fn($item) => [
                'url'     => $item['link'] ?? '',
                'source'  => $item['displayLink'] ?? parse_url($item['link'] ?? '', PHP_URL_HOST),
                'snippet' => $item['snippet'] ?? '',
                'title'   => $item['title'] ?? '',
            ], $items);

        } catch (\Exception $e) {
            Log::warning('Google Search failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Bing Web Search API
     * Free: 1,000 queries/month — get key at https://azure.microsoft.com/en-us/services/cognitive-services/bing-web-search-api/
     */
    private function searchBing(string $query): ?array
    {
        if (!$this->bingApiKey) return null;

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['Ocp-Apim-Subscription-Key' => $this->bingApiKey])
                ->get('https://api.bing.microsoft.com/v7.0/search', [
                    'q'     => $query,
                    'count' => 5,
                    'responseFilter' => 'Webpages',
                ]);

            if (!$response->successful()) return null;

            $items = $response->json('webPages.value') ?? [];
            return array_map(fn($item) => [
                'url'     => $item['url'] ?? '',
                'source'  => parse_url($item['url'] ?? '', PHP_URL_HOST),
                'snippet' => $item['snippet'] ?? '',
                'title'   => $item['name'] ?? '',
            ], $items);

        } catch (\Exception $e) {
            Log::warning('Bing Search failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Fallback: scrape DuckDuckGo HTML search results (no API key needed).
     * Less reliable but works without any API key.
     */
    private function searchFallback(string $phrase): ?array
    {
        try {
            // Try DuckDuckGo first
            $ddgResults = $this->searchDuckDuckGo($phrase);
            if ($ddgResults) return $ddgResults;

            // Try Wikipedia as fallback
            $wikiResults = $this->searchWikipedia($phrase);
            if ($wikiResults) return $wikiResults;

            return null;
        } catch (\Exception $e) {
            Log::warning('Fallback search failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Search DuckDuckGo HTML (no API key needed)
     */
    private function searchDuckDuckGo(string $phrase): ?array
    {
        try {
            $query    = urlencode('"' . $phrase . '"');
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept'     => 'text/html',
                ])
                ->get("https://html.duckduckgo.com/html/?q={$query}");

            if (!$response->successful()) return null;

            $html    = $response->body();
            $results = [];

            // Extract result URLs and snippets from DDG HTML
            preg_match_all('/<a[^>]+class="result__url"[^>]*href="([^"]+)"[^>]*>([^<]+)<\/a>/i', $html, $urlMatches);
            preg_match_all('/<a[^>]+class="result__snippet"[^>]*>(.*?)<\/a>/is', $html, $snippetMatches);

            $urls     = $urlMatches[1]   ?? [];
            $snippets = $snippetMatches[1] ?? [];

            foreach ($urls as $i => $url) {
                // Decode DDG redirect URL
                if (strpos($url, 'uddg=') !== false) {
                    parse_str(parse_url($url, PHP_URL_QUERY), $params);
                    $url = urldecode($params['uddg'] ?? $url);
                }
                
                $url = trim($url);
                if (!str_starts_with($url, 'http')) {
                    $url = 'https://' . $url;
                }
                $snippet = isset($snippets[$i]) ? strip_tags($snippets[$i]) : '';
                $results[] = [
                    'url'     => $url,
                    'source'  => parse_url($url, PHP_URL_HOST) ?: $url,
                    'snippet' => $snippet,
                ];
                if (count($results) >= 5) break;
            }

            return empty($results) ? null : $results;

        } catch (\Exception $e) {
            Log::warning('DDG search failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Search Wikipedia (no API key needed)
     */
    private function searchWikipedia(string $phrase): ?array
    {
        try {
            $query = urlencode($phrase);
            $response = Http::timeout($this->timeout)
                ->get("https://en.wikipedia.org/w/api.php", [
                    'action' => 'query',
                    'list' => 'search',
                    'srsearch' => $phrase,
                    'format' => 'json',
                    'srlimit' => 5,
                ]);

            if (!$response->successful()) return null;

            $data = $response->json();
            $results = [];

            foreach (($data['query']['search'] ?? []) as $item) {
                $title = $item['title'] ?? '';
                $snippet = strip_tags($item['snippet'] ?? '');
                $url = 'https://en.wikipedia.org/wiki/' . urlencode(str_replace(' ', '_', $title));

                $results[] = [
                    'url' => $url,
                    'source' => 'wikipedia.org',
                    'snippet' => $snippet,
                    'title' => $title,
                ];
            }

            return empty($results) ? null : $results;

        } catch (\Exception $e) {
            Log::warning('Wikipedia search failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Fetch and extract plain text from a URL.
     */
    private function fetchPageText(string $url): ?string
    {
        if (empty($url)) return null;

        // Skip non-HTTP URLs and known binary/media URLs
        if (!str_starts_with($url, 'http')) return null;
        if (preg_match('/\.(pdf|doc|docx|ppt|xls|zip|mp4|mp3|jpg|png|gif)$/i', $url)) return null;

        try {
            $response = Http::timeout(8)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; PlagiarismChecker/1.0)'])
                ->get($url);

            if (!$response->successful()) return null;

            $html = $response->body();

            // Remove scripts, styles, nav, footer
            $html = preg_replace('/<(script|style|nav|footer|header|aside)[^>]*>.*?<\/\1>/is', '', $html);
            // Strip all tags
            $text = strip_tags($html);
            // Normalise whitespace
            $text = preg_replace('/\s+/', ' ', $text);

            return trim(substr($text, 0, 50000)); // cap at 50k chars

        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Pick the most representative sentences to check.
     * Prioritises longer, more unique sentences.
     */
    private function pickSentencesToCheck(array $sentences, int $max): array
    {
        // Sort by word count descending — longer sentences are more unique
        usort($sentences, fn($a, $b) => str_word_count($b) - str_word_count($a));
        return array_slice($sentences, 0, $max);
    }

    private function splitSentences(string $text): array
    {
        $parts = preg_split('/(?<=[.!?])\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_filter(array_map('trim', $parts), fn($s) => strlen($s) > 20));
    }

    private function emptyResult(): array
    {
        return [
            'overall_score'         => 0,
            'plagiarised_sentences' => [],
            'total_sentences'       => 0,
            'flagged_sentences'     => 0,
        ];
    }
}
