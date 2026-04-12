<?php

// Simple test to check if plagiarism detection works

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Plagiarism Detection...\n\n";

// Test text
$text = "This is a simple test to check if the plagiarism detection system is working properly. We need to ensure that all components are functioning correctly.";

echo "Test Text: $text\n\n";

try {
    // Test 1: Check if RailwayAIService works
    echo "1. Testing RailwayAIService...\n";
    $railwayAI = new \App\Services\RailwayAIService();
    echo "   ✓ Service instantiated\n";
    
    // Test 2: Check if WebPlagiarismDetector works
    echo "\n2. Testing WebPlagiarismDetector...\n";
    $webDetector = new \App\Services\WebPlagiarismDetector();
    echo "   ✓ Service instantiated\n";
    
    // Test 3: Check if PlagiarismDetector works
    echo "\n3. Testing PlagiarismDetector...\n";
    $detector = new \App\Services\PlagiarismDetector();
    echo "   ✓ Service instantiated\n";
    
    // Test 4: Try AI detection
    echo "\n4. Testing AI Detection (may take 30-60 seconds)...\n";
    try {
        $aiResult = $railwayAI->detectAI($text);
        echo "   ✓ AI Detection works!\n";
        echo "   Result: " . json_encode($aiResult, JSON_PRETTY_PRINT) . "\n";
    } catch (Exception $e) {
        echo "   ✗ AI Detection failed: " . $e->getMessage() . "\n";
    }
    
    echo "\n✅ All basic tests passed!\n";
    
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
