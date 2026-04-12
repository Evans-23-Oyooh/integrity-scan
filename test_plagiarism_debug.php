<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\RailwayAIService;
use App\Services\WebPlagiarismDetector;
use App\Services\PlagiarismDetector;

echo "Testing Plagiarism Detection Services...\n\n";

// Test 1: RailwayAIService
echo "1. Testing RailwayAIService (AI Detection)...\n";
try {
    $railwayAI = new RailwayAIService();
    $result = $railwayAI->detectAI("This is a test sentence for plagiarism detection.");
    echo "✓ RailwayAIService works!\n";
    echo "Result: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
} catch (Exception $e) {
    echo "✗ RailwayAIService failed: " . $e->getMessage() . "\n\n";
}

// Test 2: WebPlagiarismDetector
echo "2. Testing WebPlagiarismDetector...\n";
try {
    $webDetector = new WebPlagiarismDetector();
    $result = $webDetector->detect("This is a test sentence for plagiarism detection.");
    echo "✓ WebPlagiarismDetector works!\n";
    echo "Result: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
} catch (Exception $e) {
    echo "✗ WebPlagiarismDetector failed: " . $e->getMessage() . "\n\n";
}

// Test 3: PlagiarismDetector
echo "3. Testing PlagiarismDetector...\n";
try {
    $detector = new PlagiarismDetector();
    echo "✓ PlagiarismDetector instantiated!\n\n";
} catch (Exception $e) {
    echo "✗ PlagiarismDetector failed: " . $e->getMessage() . "\n\n";
}

echo "All tests completed!\n";
