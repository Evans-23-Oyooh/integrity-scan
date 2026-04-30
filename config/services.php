<?php

return [
    'paystack' => [
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
    ],

    'railway' => [
        'base_url' => env('PYTHON_SERVICE_BASE', env('RAILWAY_API_URL', 'http://localhost:8001')),
    ],

    'ai_detection' => [
        'enabled' => true,
        'timeout' => 90, // Increased for Render wake-up time
    ],

    'plagiarism' => [
        'enabled' => true,
        'timeout' => 90,
    ],

    'sentiment' => [
        'enabled' => true,
        'timeout' => 90,
    ],

    'summarization' => [
        'enabled' => true,
        'timeout' => 90,
    ],

    'humanization' => [
        'enabled' => true,
        'timeout' => 90,
    ],

    'paraphrase' => [
        'enabled' => true,
        'timeout' => 90,
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback'),
    ],

    'google_search' => [
        'key' => env('GOOGLE_SEARCH_API_KEY'),
        'cx' => env('GOOGLE_SEARCH_CX'),
    ],

    'bing_search' => [
        'key' => env('BING_SEARCH_API_KEY'),
    ],
];
