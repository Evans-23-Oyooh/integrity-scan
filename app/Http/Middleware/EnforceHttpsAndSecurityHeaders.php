<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceHttpsAndSecurityHeaders
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Force HTTPS redirect
        if (config('security.force_https') && !$request->secure() && !$this->isLocalhost()) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        $response = $next($request);

        // Add security headers
        $this->addSecurityHeaders($response);

        return $response;
    }

    /**
     * Add security headers to response
     */
    private function addSecurityHeaders(Response $response): void
    {
        // HSTS (HTTP Strict Transport Security)
        if (config('security.hsts.enabled')) {
            $hsts = 'max-age=' . config('security.hsts.max_age');
            if (config('security.hsts.include_subdomains')) {
                $hsts .= '; includeSubDomains';
            }
            if (config('security.hsts.preload')) {
                $hsts .= '; preload';
            }
            $response->header('Strict-Transport-Security', $hsts);
        }

        // Content Security Policy
        if (config('security.csp.enabled')) {
            $csp = $this->buildCSP();
            $header = config('security.csp.report_only') 
                ? 'Content-Security-Policy-Report-Only' 
                : 'Content-Security-Policy';
            $response->header($header, $csp);
        }

        // X-Frame-Options (Clickjacking Protection)
        $response->header('X-Frame-Options', config('security.x_frame_options'));

        // X-Content-Type-Options (MIME Sniffing Protection)
        $response->header('X-Content-Type-Options', config('security.x_content_type_options'));

        // X-XSS-Protection
        $response->header('X-XSS-Protection', config('security.x_xss_protection'));

        // Referrer-Policy
        $response->header('Referrer-Policy', config('security.referrer_policy'));

        // Permissions-Policy (Feature-Policy)
        if (config('security.permissions_policy.enabled')) {
            $response->header('Permissions-Policy', $this->buildPermissionsPolicy());
        }

        // Remove server identification headers
        if (config('security.headers.X-Powered-By') === false) {
            $response->headers->remove('X-Powered-By');
        }
        if (config('security.headers.Server') === false) {
            $response->headers->remove('Server');
        }
        if (config('security.headers.X-AspNet-Version') === false) {
            $response->headers->remove('X-AspNet-Version');
        }

        // Additional security headers
        $response->header('X-Content-Type-Options', 'nosniff');
        $response->header('X-Frame-Options', 'DENY');
        $response->header('X-XSS-Protection', '1; mode=block');
    }

    /**
     * Build Content Security Policy header
     */
    private function buildCSP(): string
    {
        $directives = config('security.csp.directives', []);
        $csp = [];

        foreach ($directives as $directive => $sources) {
            if (is_array($sources)) {
                $csp[] = $directive . ' ' . implode(' ', $sources);
            } else {
                $csp[] = $directive . ' ' . $sources;
            }
        }

        return implode('; ', $csp);
    }

    /**
     * Build Permissions-Policy header
     */
    private function buildPermissionsPolicy(): string
    {
        $directives = config('security.permissions_policy.directives', []);
        $policy = [];

        foreach ($directives as $directive => $allowlist) {
            if (empty($allowlist)) {
                $policy[] = $directive . '=()';
            } else {
                $policy[] = $directive . '=(' . implode(' ', $allowlist) . ')';
            }
        }

        return implode(', ', $policy);
    }

    /**
     * Check if request is from localhost
     */
    private function isLocalhost(): bool
    {
        return in_array(request()->getHost(), ['localhost', '127.0.0.1', '::1']);
    }
}
