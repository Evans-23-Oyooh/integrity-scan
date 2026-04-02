<?php

namespace App\Services;

use App\Models\ShortenedUrl;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

/**
 * URL Shortener - Self-hosted URL shortening service
 * 
 * No external APIs required (replaces Bit.ly)
 */
class URLShortener
{
    private int $shortCodeLength = 6;
    private int $maxAttempts = 10;
    
    /**
     * Shorten a URL
     */
    public function shorten(string $longUrl, ?string $customSlug = null): array
    {
        // Validate URL
        $validator = Validator::make(['url' => $longUrl], [
            'url' => 'required|url|max:2048',
        ]);
        
        if ($validator->fails()) {
            throw new \Exception('Invalid URL provided');
        }
        
        // Check if URL already shortened
        $existing = ShortenedUrl::where('long_url', $longUrl)->first();
        if ($existing) {
            return [
                'short_url' => url('/s/' . $existing->short_code),
                'short_code' => $existing->short_code,
                'long_url' => $existing->long_url,
                'clicks' => $existing->clicks,
                'created_at' => $existing->created_at,
                'is_existing' => true,
            ];
        }
        
        // Generate or validate custom slug
        if ($customSlug) {
            $shortCode = $this->validateCustomSlug($customSlug);
        } else {
            $shortCode = $this->generateUniqueShortCode();
        }
        
        // Create shortened URL
        $shortened = ShortenedUrl::create([
            'short_code' => $shortCode,
            'long_url' => $longUrl,
            'user_id' => auth()->id(),
            'clicks' => 0,
            'created_at' => now(),
        ]);
        
        return [
            'short_url' => url('/s/' . $shortened->short_code),
            'short_code' => $shortened->short_code,
            'long_url' => $shortened->long_url,
            'clicks' => 0,
            'created_at' => $shortened->created_at,
            'is_existing' => false,
        ];
    }
    
    /**
     * Expand a short code to original URL
     */
    public function expand(string $shortCode): ?array
    {
        $shortened = ShortenedUrl::where('short_code', $shortCode)->first();
        
        if (!$shortened) {
            return null;
        }
        
        // Increment click counter
        $shortened->increment('clicks');
        $shortened->last_accessed_at = now();
        $shortened->save();
        
        return [
            'short_code' => $shortened->short_code,
            'long_url' => $shortened->long_url,
            'clicks' => $shortened->clicks,
            'created_at' => $shortened->created_at,
            'last_accessed_at' => $shortened->last_accessed_at,
        ];
    }
    
    /**
     * Get statistics for a short code
     */
    public function getStats(string $shortCode): ?array
    {
        $shortened = ShortenedUrl::where('short_code', $shortCode)->first();
        
        if (!$shortened) {
            return null;
        }
        
        return [
            'short_url' => url('/s/' . $shortened->short_code),
            'short_code' => $shortened->short_code,
            'long_url' => $shortened->long_url,
            'clicks' => $shortened->clicks,
            'created_at' => $shortened->created_at,
            'last_accessed_at' => $shortened->last_accessed_at,
            'user_id' => $shortened->user_id,
        ];
    }
    
    /**
     * Get all URLs for current user
     */
    public function getUserUrls(?int $userId = null): array
    {
        $userId = $userId ?? auth()->id();
        
        if (!$userId) {
            return [];
        }
        
        $urls = ShortenedUrl::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return $urls->map(function($url) {
            return [
                'short_url' => url('/s/' . $url->short_code),
                'short_code' => $url->short_code,
                'long_url' => $url->long_url,
                'clicks' => $url->clicks,
                'created_at' => $url->created_at,
                'last_accessed_at' => $url->last_accessed_at,
            ];
        })->toArray();
    }
    
    /**
     * Delete a shortened URL
     */
    public function delete(string $shortCode): bool
    {
        $shortened = ShortenedUrl::where('short_code', $shortCode)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$shortened) {
            return false;
        }
        
        return $shortened->delete();
    }
    
    /**
     * Generate unique short code
     */
    private function generateUniqueShortCode(): string
    {
        $attempts = 0;
        
        do {
            $shortCode = $this->generateShortCode();
            $exists = ShortenedUrl::where('short_code', $shortCode)->exists();
            $attempts++;
            
            if ($attempts >= $this->maxAttempts) {
                // Increase length if too many collisions
                $this->shortCodeLength++;
                $attempts = 0;
            }
        } while ($exists);
        
        return $shortCode;
    }
    
    /**
     * Generate random short code
     */
    private function generateShortCode(): string
    {
        // Use alphanumeric characters (excluding similar looking: 0, O, I, l)
        $characters = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ123456789';
        $shortCode = '';
        
        for ($i = 0; $i < $this->shortCodeLength; $i++) {
            $shortCode .= $characters[random_int(0, strlen($characters) - 1)];
        }
        
        return $shortCode;
    }
    
    /**
     * Validate and sanitize custom slug
     */
    private function validateCustomSlug(string $slug): string
    {
        // Sanitize slug
        $slug = preg_replace('/[^a-zA-Z0-9_-]/', '', $slug);
        
        if (strlen($slug) < 3) {
            throw new \Exception('Custom slug must be at least 3 characters');
        }
        
        if (strlen($slug) > 50) {
            throw new \Exception('Custom slug must be less than 50 characters');
        }
        
        // Check if slug already exists
        if (ShortenedUrl::where('short_code', $slug)->exists()) {
            throw new \Exception('Custom slug already taken');
        }
        
        // Reserved slugs
        $reserved = ['admin', 'api', 'dashboard', 'login', 'register', 'logout', 'home', 'about', 'contact'];
        if (in_array(strtolower($slug), $reserved)) {
            throw new \Exception('This slug is reserved');
        }
        
        return $slug;
    }
    
    /**
     * Clean up old URLs (optional)
     */
    public function cleanupOldUrls(int $daysOld = 365, int $maxClicks = 0): int
    {
        $threshold = now()->subDays($daysOld);
        
        $deleted = ShortenedUrl::where('created_at', '<', $threshold)
            ->where('clicks', '<=', $maxClicks)
            ->delete();
        
        return $deleted;
    }
    
    /**
     * Get global statistics
     */
    public function getGlobalStats(): array
    {
        return [
            'total_urls' => ShortenedUrl::count(),
            'total_clicks' => ShortenedUrl::sum('clicks'),
            'urls_today' => ShortenedUrl::whereDate('created_at', today())->count(),
            'clicks_today' => ShortenedUrl::whereDate('last_accessed_at', today())->sum('clicks'),
            'most_clicked' => ShortenedUrl::orderBy('clicks', 'desc')->take(10)->get()->map(function($url) {
                return [
                    'short_url' => url('/s/' . $url->short_code),
                    'clicks' => $url->clicks,
                    'created_at' => $url->created_at,
                ];
            })->toArray(),
        ];
    }
}
