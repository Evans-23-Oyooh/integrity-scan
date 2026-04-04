<?php

// Test Render Python API Connection

$apiUrl = 'https://integrityscan-ai-api.onrender.com';

echo "Testing Render Python API...\n\n";

// Test 1: Health Check
echo "1. Health Check:\n";
$ch = curl_init("$apiUrl/health");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status: $httpCode\n";
echo "Response: $response\n\n";

// Test 2: Paraphrase
echo "2. Paraphrase Test:\n";
$testText = "This is a simple test sentence to check if the paraphrasing works correctly.";
$data = json_encode([
    'text' => $testText,
    'intensity' => 'moderate'
]);

$ch = curl_init("$apiUrl/paraphrase");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "Status: $httpCode\n";
if ($error) {
    echo "Error: $error\n";
}
echo "Response: $response\n\n";

// Test 3: AI Detection
echo "3. AI Detection Test:\n";
$data = json_encode([
    'text' => $testText
]);

$ch = curl_init("$apiUrl/detect-ai");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status: $httpCode\n";
echo "Response: $response\n\n";

// Test 4: Sentiment Analysis
echo "4. Sentiment Analysis Test:\n";
$data = json_encode([
    'text' => "I love this amazing product! It's fantastic and works perfectly."
]);

$ch = curl_init("$apiUrl/sentiment");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status: $httpCode\n";
echo "Response: $response\n\n";

echo "Test completed!\n";
