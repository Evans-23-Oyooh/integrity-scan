<?php

return [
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
