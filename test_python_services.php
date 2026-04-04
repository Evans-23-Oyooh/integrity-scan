<?php

/**
 * Python AI Service Verification Script
 * Tests all endpoints to ensure they're working correctly
 */

$baseUrl = 'https://integrityscan-ai-api.onrender.com';
$timeout = 30;

echo "═══════════════════════════════════════════════════════════════\n";
echo "Python AI Service Verification\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

// Test 1: Health Check
echo "1. Testing Health Check...\n";
$response = testEndpoint($baseUrl . '/health', 'GET');
if ($response['success']) {
    echo "   ✅ Health Check: PASSED\n";
    echo "   Status: " . $response['data']['status'] . "\n";
    echo "   Version: " . $response['data']['version'] . "\n";
} else {
    echo "   ❌ Health Check: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

// Test 2: AI Detection
echo "\n2. Testing AI Detection...\n";
$testText = "This is a sample text written by a human. It contains natural language patterns and human-like expressions.";
$response = testEndpoint($baseUrl . '/detect-ai', 'POST', ['text' => $testText]);
if ($response['success']) {
    echo "   ✅ AI Detection: PASSED\n";
    echo "   AI Score: " . $response['data']['ai_score'] . "%\n";
    echo "   Confidence: " . $response['data']['confidence'] . "\n";
} else {
    echo "   ❌ AI Detection: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

// Test 3: Sentiment Analysis
echo "\n3. Testing Sentiment Analysis...\n";
$testText = "I absolutely love this product! It's amazing and works perfectly.";
$response = testEndpoint($baseUrl . '/sentiment', 'POST', ['text' => $testText]);
if ($response['success']) {
    echo "   ✅ Sentiment Analysis: PASSED\n";
    echo "   Sentiment: " . $response['data']['sentiment'] . "\n";
    echo "   Positive: " . $response['data']['positive_percent'] . "%\n";
    echo "   Confidence: " . $response['data']['confidence'] . "\n";
} else {
    echo "   ❌ Sentiment Analysis: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

// Test 4: Text Summarization
echo "\n4. Testing Text Summarization...\n";
$testText = "Artificial intelligence is transforming the world in unprecedented ways. Machine learning algorithms are becoming increasingly sophisticated, enabling computers to learn from data without being explicitly programmed. Natural language processing allows machines to understand and generate human language. Computer vision enables machines to interpret visual information from images and videos. These technologies are being applied across industries, from healthcare to finance, from transportation to entertainment. The impact of AI on society is profound and multifaceted, raising important questions about ethics, privacy, and the future of work.";
$response = testEndpoint($baseUrl . '/summarize', 'POST', [
    'text' => $testText,
    'max_length' => 150,
    'min_length' => 40,
    'summary_type' => 'extractive'
]);
if ($response['success']) {
    echo "   ✅ Text Summarization: PASSED\n";
    echo "   Original Length: " . $response['data']['original_length'] . " chars\n";
    echo "   Summary Length: " . $response['data']['summary_length'] . " chars\n";
    echo "   Compression: " . $response['data']['compression_ratio'] . "%\n";
    echo "   Summary: " . substr($response['data']['summary'], 0, 100) . "...\n";
} else {
    echo "   ❌ Text Summarization: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

// Test 5: Text Statistics
echo "\n5. Testing Text Statistics...\n";
$testText = "The quick brown fox jumps over the lazy dog. This is a sample sentence for testing.";
$response = testEndpoint($baseUrl . '/statistics', 'POST', ['text' => $testText]);
if ($response['success']) {
    echo "   ✅ Text Statistics: PASSED\n";
    echo "   Word Count: " . $response['data']['word_count'] . "\n";
    echo "   Character Count: " . $response['data']['character_count'] . "\n";
    echo "   Sentence Count: " . $response['data']['sentence_count'] . "\n";
    echo "   Readability Level: " . $response['data']['readability_level'] . "\n";
} else {
    echo "   ❌ Text Statistics: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

// Test 6: Plagiarism Detection
echo "\n6. Testing Plagiarism Detection...\n";
$testText = "Artificial intelligence is transforming industries.";
$documents = [
    "Machine learning is a subset of artificial intelligence.",
    "AI is changing how we work and live.",
    "The future of technology is AI-driven."
];
$response = testEndpoint($baseUrl . '/plagiarism', 'POST', [
    'text' => $testText,
    'documents' => $documents
]);
if ($response['success']) {
    echo "   ✅ Plagiarism Detection: PASSED\n";
    echo "   Similarity Score: " . $response['data']['similarity_score'] . "%\n";
    echo "   Matches Found: " . count($response['data']['matches']) . "\n";
} else {
    echo "   ❌ Plagiarism Detection: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

// Test 7: Humanization
echo "\n7. Testing AI Humanizer...\n";
$testText = "It is important to note that artificial intelligence has significant implications for society. Furthermore, the development of machine learning algorithms is accelerating at an unprecedented rate.";
$response = testEndpoint($baseUrl . '/humanize', 'POST', [
    'text' => $testText,
    'intensity' => 'moderate'
]);
if ($response['success']) {
    echo "   ✅ AI Humanizer: PASSED\n";
    echo "   Original: " . substr($testText, 0, 60) . "...\n";
    echo "   Humanized: " . substr($response['data']['humanized'], 0, 60) . "...\n";
} else {
    echo "   ❌ AI Humanizer: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

// Test 8: Paraphrasing
echo "\n8. Testing Paraphrasing...\n";
$testText = "The quick brown fox jumps over the lazy dog.";
$response = testEndpoint($baseUrl . '/paraphrase', 'POST', [
    'text' => $testText,
    'intensity' => 'moderate'
]);
if ($response['success']) {
    echo "   ✅ Paraphrasing: PASSED\n";
    echo "   Original: " . $testText . "\n";
    echo "   Paraphrased: " . $response['data']['paraphrased'] . "\n";
} else {
    echo "   ❌ Paraphrasing: FAILED\n";
    echo "   Error: " . $response['error'] . "\n";
}

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "Verification Complete\n";
echo "═══════════════════════════════════════════════════════════════\n";

/**
 * Helper function to test endpoints
 */
function testEndpoint($url, $method = 'GET', $data = null) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return [
            'success' => false,
            'error' => $error,
            'http_code' => $httpCode
        ];
    }
    
    $data = json_decode($response, true);
    
    if ($httpCode >= 200 && $httpCode < 300) {
        return [
            'success' => true,
            'data' => $data,
            'http_code' => $httpCode
        ];
    } else {
        return [
            'success' => false,
            'error' => $data['detail'] ?? 'Unknown error',
            'http_code' => $httpCode
        ];
    }
}
?>
