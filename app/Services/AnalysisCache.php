<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class AnalysisCache
{
    private const CACHE_TTL = 86400 * 30; // 30 days
    private const CACHE_PREFIX = 'analysis:';

    public function getKey(string $text): string
    {
        return self::CACHE_PREFIX . hash('sha256', $text);
    }

    public function get(string $text): ?array
    {
        $key = $this->getKey($text);
        return Cache::get($key);
    }

    public function put(string $text, array $result): void
    {
        $key = $this->getKey($text);
        Cache::put($key, $result, self::CACHE_TTL);
    }

    public function has(string $text): bool
    {
        return Cache::has($this->getKey($text));
    }

    public function forget(string $text): void
    {
        Cache::forget($this->getKey($text));
    }
}
