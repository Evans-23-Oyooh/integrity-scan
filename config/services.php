<?php

return [
    'paystack' => [
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
    ],

    'railway' => [
        'base_url' => env('RAILWAY_API_URL', 'http://localhost:8001'),
    ],

    'ai_detection' => [
        'enabled' => true,
        'timeout' => 30,
    ],

    'plagiarism' => [
        'enabled' => true,
        'timeout' => 30,
    ],

    'sentiment' => [
        'enabled' => true,
        'timeout' => 30,
    ],

    'summarization' => [
        'enabled' => true,
        'timeout' => 30,
    ],

    'humanization' => [
        'enabled' => true,
        'timeout' => 30,
    ],

    'paraphrase' => [
        'enabled' => true,
        'timeout' => 30,
    ],
];
