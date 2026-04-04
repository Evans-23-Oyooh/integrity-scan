<?php

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$apiUrl = $_ENV['RAILWAY_API_URL'] ?? 'http://localhost:8001';

echo "Testing Python API at: $apiUrl\n\n";

// Test 1: Health Check
echo "1. Health Check...\n";
$ch = curl_init("$apiUrl/health");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    echo "✓ Health check passed\n";
    echo "Response: $response\n\n";
} else {
    echo "✗ Health check failed (HTTP $httpCode)\n\n";
    exit(1);
}

// Test 2: Paraphrase
echo "2. Testing Paraphrase...\n";
$text = "African movements refer to organized efforts by Africans to bring about political, social, economic, or cultural change.";
$data = json_encode(['text' => $text, 'intensity' => 'moderate']);

$ch = curl_init("$apiUrl/paraphrase");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 120);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $result = json_decode($response, true);
    if (isset($result['paraphrased'])) {
        echo "✓ Paraphrase successful\n";
        echo "Original: $text\n";
        echo "Paraphrased: {$result['paraphrased']}\n\n";
    } else {
        echo "✗ Paraphrase failed - no 'paraphrased' field\n";
        echo "Response: $response\n\n";
    }
} else {
    echo "✗ Paraphrase failed (HTTP $httpCode)\n";
    echo "Response: $response\n\n";
}

// Test 3: Humanize
echo "3. Testing Humanize...\n";
$ch = curl_init("$apiUrl/humanize");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 120);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $result = json_decode($response, true);
    if (isset($result['humanized'])) {
        echo "✓ Humanize successful\n";
        echo "Original: $text\n";
        echo "Humanized: {$result['humanized']}\n\n";
    } else {
        echo "✗ Humanize failed - no 'humanized' field\n";
        echo "Response: $response\n\n";
    }
} else {
    echo "✗ Humanize failed (HTTP $httpCode)\n";
    echo "Response: $response\n\n";
}

echo "All tests completed!\n";
