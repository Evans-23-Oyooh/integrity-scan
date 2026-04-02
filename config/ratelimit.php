<?php

/**
 * Rate Limiting Configuration
 * 
 * Defines rate limits for different endpoints and user types
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "cache", "database"
    |
    */
    'driver' => env('RATE_LIMIT_DRIVER', 'cache'),

    /*
    |--------------------------------------------------------------------------
    | Global Rate Limits
    |--------------------------------------------------------------------------
    |
    | Default rate limits for all endpoints
    |
    */
    'global' => [
        'requests' => env('RATE_LIMIT_GLOBAL_REQUESTS', 60),
        'minutes' => env('RATE_LIMIT_GLOBAL_MINUTES', 1),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Endpoints
    |--------------------------------------------------------------------------
    |
    | Rate limits for login, register, password reset
    |
    */
    'auth' => [
        'login' => [
            'requests' => env('RATE_LIMIT_LOGIN_REQUESTS', 5),
            'minutes' => env('RATE_LIMIT_LOGIN_MINUTES', 15),
        ],
        'register' => [
            'requests' => env('RATE_LIMIT_REGISTER_REQUESTS', 3),
            'minutes' => env('RATE_LIMIT_REGISTER_MINUTES', 60),
        ],
        'password_reset' => [
            'requests' => env('RATE_LIMIT_PASSWORD_RESET_REQUESTS', 3),
            'minutes' => env('RATE_LIMIT_PASSWORD_RESET_MINUTES', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Endpoints
    |--------------------------------------------------------------------------
    |
    | Rate limits for payment processing
    |
    */
    'payment' => [
        'initialize' => [
            'requests' => env('RATE_LIMIT_PAYMENT_INIT_REQUESTS', 10),
            'minutes' => env('RATE_LIMIT_PAYMENT_INIT_MINUTES', 60),
        ],
        'callback' => [
            'requests' => env('RATE_LIMIT_PAYMENT_CALLBACK_REQUESTS', 100),
            'minutes' => env('RATE_LIMIT_PAYMENT_CALLBACK_MINUTES', 1),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API Endpoints
    |--------------------------------------------------------------------------
    |
    | Rate limits for API operations
    |
    */
    'api' => [
        'plagiarism_check' => [
            'requests' => env('RATE_LIMIT_PLAGIARISM_REQUESTS', 20),
            'minutes' => env('RATE_LIMIT_PLAGIARISM_MINUTES', 60),
        ],
        'ai_detection' => [
            'requests' => env('RATE_LIMIT_AI_DETECTION_REQUESTS', 30),
            'minutes' => env('RATE_LIMIT_AI_DETECTION_MINUTES', 60),
        ],
        'text_analysis' => [
            'requests' => env('RATE_LIMIT_TEXT_ANALYSIS_REQUESTS', 50),
            'minutes' => env('RATE_LIMIT_TEXT_ANALYSIS_MINUTES', 60),
        ],
        'document_upload' => [
            'requests' => env('RATE_LIMIT_DOCUMENT_UPLOAD_REQUESTS', 10),
            'minutes' => env('RATE_LIMIT_DOCUMENT_UPLOAD_MINUTES', 60),
        ],
        'form_submission' => [
            'requests' => env('RATE_LIMIT_FORM_SUBMISSION_REQUESTS', 100),
            'minutes' => env('RATE_LIMIT_FORM_SUBMISSION_MINUTES', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Endpoints
    |--------------------------------------------------------------------------
    |
    | Rate limits for admin operations
    |
    */
    'admin' => [
        'user_management' => [
            'requests' => env('RATE_LIMIT_ADMIN_USER_REQUESTS', 100),
            'minutes' => env('RATE_LIMIT_ADMIN_USER_MINUTES', 60),
        ],
        'settings' => [
            'requests' => env('RATE_LIMIT_ADMIN_SETTINGS_REQUESTS', 50),
            'minutes' => env('RATE_LIMIT_ADMIN_SETTINGS_MINUTES', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Whitelist
    |--------------------------------------------------------------------------
    |
    | IPs or users to exclude from rate limiting
    |
    */
    'whitelist' => [
        'ips' => explode(',', env('RATE_LIMIT_WHITELIST_IPS', '')),
        'user_ids' => explode(',', env('RATE_LIMIT_WHITELIST_USERS', '')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Response Configuration
    |--------------------------------------------------------------------------
    |
    | How to respond when rate limit is exceeded
    |
    */
    'response' => [
        'status_code' => 429,
        'message' => 'Too many requests. Please try again later.',
        'retry_after_header' => true,
    ],
];
