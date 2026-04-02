<?php

/**
 * HTTPS and Security Headers Configuration
 * 
 * Enforces HTTPS, sets security headers, and configures SSL/TLS settings
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Force HTTPS
    |--------------------------------------------------------------------------
    |
    | Force all requests to use HTTPS in production
    |
    */
    'force_https' => env('FORCE_HTTPS', env('APP_ENV') === 'production'),

    /*
    |--------------------------------------------------------------------------
    | HSTS (HTTP Strict Transport Security)
    |--------------------------------------------------------------------------
    |
    | Tells browsers to always use HTTPS for this domain
    |
    */
    'hsts' => [
        'enabled' => env('HSTS_ENABLED', env('APP_ENV') === 'production'),
        'max_age' => env('HSTS_MAX_AGE', 31536000), // 1 year
        'include_subdomains' => env('HSTS_INCLUDE_SUBDOMAINS', true),
        'preload' => env('HSTS_PRELOAD', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy (CSP)
    |--------------------------------------------------------------------------
    |
    | Prevents XSS attacks by controlling which resources can be loaded
    |
    */
    'csp' => [
        'enabled' => env('CSP_ENABLED', true),
        'report_only' => env('CSP_REPORT_ONLY', false),
        'directives' => [
            'default-src' => ["'self'"],
            'script-src' => ["'self'", "'unsafe-inline'", 'cdn.jsdelivr.net', 'unpkg.com'],
            'style-src' => ["'self'", "'unsafe-inline'", 'cdn.jsdelivr.net', 'fonts.googleapis.com'],
            'img-src' => ["'self'", 'data:', 'https:'],
            'font-src' => ["'self'", 'fonts.gstatic.com', 'data:'],
            'connect-src' => ["'self'", 'api.paystack.co', 'api.elevenlabs.io'],
            'frame-ancestors' => ["'none'"],
            'base-uri' => ["'self'"],
            'form-action' => ["'self'"],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | X-Frame-Options (Clickjacking Protection)
    |--------------------------------------------------------------------------
    |
    | Prevents the site from being embedded in iframes
    |
    */
    'x_frame_options' => env('X_FRAME_OPTIONS', 'DENY'),

    /*
    |--------------------------------------------------------------------------
    | X-Content-Type-Options
    |--------------------------------------------------------------------------
    |
    | Prevents MIME type sniffing
    |
    */
    'x_content_type_options' => env('X_CONTENT_TYPE_OPTIONS', 'nosniff'),

    /*
    |--------------------------------------------------------------------------
    | X-XSS-Protection
    |--------------------------------------------------------------------------
    |
    | Enables XSS protection in older browsers
    |
    */
    'x_xss_protection' => env('X_XSS_PROTECTION', '1; mode=block'),

    /*
    |--------------------------------------------------------------------------
    | Referrer-Policy
    |--------------------------------------------------------------------------
    |
    | Controls how much referrer information is shared
    |
    */
    'referrer_policy' => env('REFERRER_POLICY', 'strict-origin-when-cross-origin'),

    /*
    |--------------------------------------------------------------------------
    | Permissions-Policy (Feature-Policy)
    |--------------------------------------------------------------------------
    |
    | Controls which browser features can be used
    |
    */
    'permissions_policy' => [
        'enabled' => env('PERMISSIONS_POLICY_ENABLED', true),
        'directives' => [
            'geolocation' => [],
            'microphone' => [],
            'camera' => [],
            'payment' => ['self'],
            'usb' => [],
            'magnetometer' => [],
            'gyroscope' => [],
            'accelerometer' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SSL/TLS Configuration
    |--------------------------------------------------------------------------
    |
    | Certificate paths and SSL settings
    |
    */
    'ssl' => [
        'certificate_path' => env('SSL_CERTIFICATE_PATH'),
        'private_key_path' => env('SSL_PRIVATE_KEY_PATH'),
        'ca_bundle_path' => env('SSL_CA_BUNDLE_PATH'),
        'min_tls_version' => env('MIN_TLS_VERSION', 'TLSv1.2'),
    ],

    /*
    |--------------------------------------------------------------------------
    | CORS Configuration
    |--------------------------------------------------------------------------
    |
    | Cross-Origin Resource Sharing settings
    |
    */
    'cors' => [
        'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000')),
        'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
        'exposed_headers' => ['Content-Length', 'X-JSON-Response-Code'],
        'max_age' => 86400,
        'supports_credentials' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Headers
    |--------------------------------------------------------------------------
    |
    | Additional security headers to send with every response
    |
    */
    'headers' => [
        'X-Powered-By' => false, // Remove server identification
        'Server' => false,
        'X-AspNet-Version' => false,
    ],
];
