<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FreeWebSearchService
{
    private string $googleApiKey;
    private string $googleCx;
    private string $bingApiKey;
    private string $serpApiKey;

    public function __construct()
    {
        $this->googleApiKey = env('GOOGLE_SEARCH_API_KEY', '');
        $this->googleCx = env('GOOGLE_SEARCH_CX', '');
        $this->bingApiKey = env('BING_SEARCH_API_KEY', '');
        $this->serpApiKey = env('SERPAPI_API_KEY', '');
    }

    /**
     * Search for plagiarism using available free APIs
     */
    public function searchForPlagiarism(string $text, int $maxResults = 5): array
    {
        $results = [];
        
        // Extract key phrases from text
        $phrases = $this->extractKeyPhrases($text);
        
        if (empty($phrases)) {
            return ['matches' => [], 'sources' => []];
        }

        // Try each API in order of preference
        if (!empty($this->serpApiKey)) {
            $results = $this->searchWithSerpAPI($phrases, $maxResults);
        } elseif (!empty($this->googleApiKey) && !empty($this->googleCx)) {
            $results = $this->searchWithGoogleCustomSearch($phrases, $maxResults);
        } elseif (!empty($this->bingApiKey)) {
            $results = $this->searchWithBingSearch($phrases, $maxResults);
        }

        return $results;
    }

    /**
     * Extract key phrases from text for searching
     */
    private function extractKeyPhrases(string $text): array
    {
        // Split into sentences
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        
        // Get longest sentences (usually most unique)
        usort($sentences, fn($a, $b) => strlen($b) <=> strlen($a));
        
        $phrases = [];
        foreach (array_slice($sentences, 0, 3) as $sentence) {
            $trimmed = trim($sentence);
            if (strlen($trimmed) > 20) {
                $phrases[] = $trimmed;
            }
        }
        
        return $phrases;
    }

    /**
     * Search using SerpAPI (Recommended - easiest)
     */
    private function searchWithSerpAPI(array $phrases, int $maxResults): array
    {
        $matches = [];
        $sources = [];

        foreach ($phrases as $phrase) {
            try {
                $response = Http::timeout(10)->get('https://serpapi.com/search', [
                    'q' => $phrase,
                    'api_key' => $this->serpApiKey,
                    'num' => $maxResults,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['organic_results'])) {
                        foreach ($data['organic_results'] as $result) {
                            $source = [
                                'title' => $result['title'] ?? '',
                                'url' => $result['link'] ?? '',
                                'snippet' => $result['snippet'] ?? '',
                                'similarity' => $this->calculateSimilarity($phrase, $result['snippet'] ?? ''),
                            ];
                            
                            if ($source['similarity'] > 0.5) {
                                $sources[] = $source;
                                $matches[] = [
                                    'phrase' => $phrase,
                                    'source' => $source['title'],
                                    'url' => $source['url'],
                                    'similarity' => round($source['similarity'] * 100, 1),
                                ];
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::warning('SerpAPI search failed: ' . $e->getMessage());
            }
        }

        return [
            'matches' => $matches,
            'sources' => $sources,
            'api_used' => 'SerpAPI'
        ];
    }

    /**
     * Search using Google Custom Search API
     */
    private function searchWithGoogleCustomSearch(array $phrases, int $maxResults): array
    {
        $matches = [];
        $sources = [];

        foreach ($phrases as $phrase) {
            try {
                $response = Http::timeout(10)->get('https://www.googleapis.com/customsearch/v1', [
                    'q' => $phrase,
                    'key' => $this->googleApiKey,
                    'cx' => $this->googleCx,
                    'num' => $maxResults,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['items'])) {
                        foreach ($data['items'] as $item) {
                            $source = [
                                'title' => $item['title'] ?? '',
                                'url' => $item['link'] ?? '',
                                'snippet' => $item['snippet'] ?? '',
                                'similarity' => $this->calculateSimilarity($phrase, $item['snippet'] ?? ''),
                            ];
                            
                            if ($source['similarity'] > 0.5) {
                                $sources[] = $source;
                                $matches[] = [
                                    'phrase' => $phrase,
                                    'source' => $source['title'],
                                    'url' => $source['url'],
                                    'similarity' => round($source['similarity'] * 100, 1),
                                ];
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::warning('Google Custom Search failed: ' . $e->getMessage());
            }
        }

        return [
            'matches' => $matches,
            'sources' => $sources,
            'api_used' => 'Google Custom Search'
        ];
    }

    /**
     * Search using Bing Search API
     */
    private function searchWithBingSearch(array $phrases, int $maxResults): array
    {
        $matches = [];
        $sources = [];

        foreach ($phrases as $phrase) {
            try {
                $response = Http::timeout(10)
                    ->withHeaders(['Ocp-Apim-Subscription-Key' => $this->bingApiKey])
                    ->get('https://api.bing.microsoft.com/v7.0/search', [
                        'q' => $phrase,
                        'count' => $maxResults,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['webPages']['value'])) {
                        foreach ($data['webPages']['value'] as $page) {
                            $source = [
                                'title' => $page['name'] ?? '',
                                'url' => $page['url'] ?? '',
                                'snippet' => $page['snippet'] ?? '',
                                'similarity' => $this->calculateSimilarity($phrase, $page['snippet'] ?? ''),
                            ];
                            
                            if ($source['similarity'] > 0.5) {
                                $sources[] = $source;
                                $matches[] = [
                                    'phrase' => $phrase,
                                    'source' => $source['title'],
                                    'url' => $source['url'],
                                    'similarity' => round($source['similarity'] * 100, 1),
                                ];
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::warning('Bing Search failed: ' . $e->getMessage());
            }
        }

        return [
            'matches' => $matches,
            'sources' => $sources,
            'api_used' => 'Bing Search'
        ];
    }

    /**
     * Calculate similarity between two texts
     */
    private function calculateSimilarity(string $text1, string $text2): float
    {
        $text1 = strtolower($text1);
        $text2 = strtolower($text2);
        
        // Simple word overlap similarity
        $words1 = array_unique(preg_split('/\s+/', $text1, -1, PREG_SPLIT_NO_EMPTY));
        $words2 = array_unique(preg_split('/\s+/', $text2, -1, PREG_SPLIT_NO_EMPTY));
        
        $intersection = count(array_intersect($words1, $words2));
        $union = count(array_unique(array_merge($words1, $words2)));
        
        return $union > 0 ? $intersection / $union : 0;
    }

    /**
     * Check if any API is configured
     */
    public function isAvailable(): bool
    {
        return !empty($this->serpApiKey) || 
               (!empty($this->googleApiKey) && !empty($this->googleCx)) || 
               !empty($this->bingApiKey);
    }
}
