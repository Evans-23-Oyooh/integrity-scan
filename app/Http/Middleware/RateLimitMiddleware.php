<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $limit = null): Response
    {
        $key = $this->resolveRequestSignature($request);
        $maxAttempts = $limit ? (int) $limit : $this->getLimit($request);

        if ($this->isWhitelisted($request)) {
            return $next($request);
        }

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            return $this->buildResponse($request, $maxAttempts);
        }

        RateLimiter::hit($key, 60);

        $response = $next($request);

        return $this->addHeaders(
            $response,
            $maxAttempts,
            $this->calculateRemainingAttempts($key, $maxAttempts)
        );
    }

    /**
     * Resolve the request signature for rate limiting
     */
    protected function resolveRequestSignature(Request $request): string
    {
        return sha1(
            $request->method() .
            '|' . $request->getHost() .
            '|' . $request->path() .
            '|' . ($request->user()?->id ?? $request->ip())
        );
    }

    /**
     * Get the rate limit for the request
     */
    protected function getLimit(Request $request): int
    {
        $path = $request->path();
        $config = config('ratelimit');

        // Check authentication endpoints
        if (str_contains($path, 'login')) {
            return $config['auth']['login']['requests'];
        }
        if (str_contains($path, 'register')) {
            return $config['auth']['register']['requests'];
        }

        // Check payment endpoints
        if (str_contains($path, 'payment/initialize')) {
            return $config['payment']['initialize']['requests'];
        }
        if (str_contains($path, 'payment/callback')) {
            return $config['payment']['callback']['requests'];
        }

        // Check API endpoints
        if (str_contains($path, 'plagiarism-check')) {
            return $config['api']['plagiarism_check']['requests'];
        }
        if (str_contains($path, 'ai-detection')) {
            return $config['api']['ai_detection']['requests'];
        }
        if (str_contains($path, 'text-summary') || str_contains($path, 'sentiment-analysis') || str_contains($path, 'text-statistics')) {
            return $config['api']['text_analysis']['requests'];
        }
        if (str_contains($path, 'documents') && $request->isMethod('post')) {
            return $config['api']['document_upload']['requests'];
        }
        if (str_contains($path, 'forms') && $request->isMethod('post')) {
            return $config['api']['form_submission']['requests'];
        }

        // Check admin endpoints
        if (str_contains($path, 'admin/')) {
            if (str_contains($path, 'users') || str_contains($path, 'subscriptions')) {
                return $config['admin']['user_management']['requests'];
            }
            if (str_contains($path, 'settings')) {
                return $config['admin']['settings']['requests'];
            }
        }

        // Default global limit
        return $config['global']['requests'];
    }

    /**
     * Check if request is whitelisted
     */
    protected function isWhitelisted(Request $request): bool
    {
        $config = config('ratelimit');

        // Check IP whitelist
        if (in_array($request->ip(), $config['whitelist']['ips'])) {
            return true;
        }

        // Check user whitelist
        if ($request->user() && in_array($request->user()->id, $config['whitelist']['user_ids'])) {
            return true;
        }

        return false;
    }

    /**
     * Calculate remaining attempts
     */
    protected function calculateRemainingAttempts(string $key, int $maxAttempts): int
    {
        return max(0, $maxAttempts - RateLimiter::attempts($key));
    }

    /**
     * Build rate limit exceeded response
     */
    protected function buildResponse(Request $request, int $maxAttempts): Response
    {
        $config = config('ratelimit');
        $retryAfter = RateLimiter::availableIn($this->resolveRequestSignature($request));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $config['response']['message'],
                'retry_after' => $retryAfter,
            ], $config['response']['status_code']);
        }

        return response()->view('errors.rate-limit', [
            'retry_after' => $retryAfter,
        ], $config['response']['status_code']);
    }

    /**
     * Add rate limit headers to response
     */
    protected function addHeaders(Response $response, int $maxAttempts, int $remaining): Response
    {
        $response->headers->add([
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => $remaining,
            'X-RateLimit-Reset' => now()->addMinute()->timestamp,
        ]);

        return $response;
    }
}
