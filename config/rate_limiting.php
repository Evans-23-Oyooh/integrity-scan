<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Configuration
    |--------------------------------------------------------------------------
    |
    | Define rate limits for different endpoints to prevent abuse.
    |
    */

    'limits' => [
        'ai_detection' => [
            'requests' => 30,
            'minutes' => 1,
            'message' => 'Too many AI detection requests. Please wait before trying again.',
        ],
        'plagiarism_check' => [
            'requests' => 20,
            'minutes' => 1,
            'message' => 'Too many plagiarism checks. Please wait before trying again.',
        ],
        'file_upload' => [
            'requests' => 50,
            'minutes' => 1,
            'message' => 'Too many file uploads. Please wait before trying again.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration for Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Rate limit data is stored in cache. Configure the cache store here.
    |
    */

    'cache_store' => env('RATE_LIMIT_CACHE', 'database'),
];
