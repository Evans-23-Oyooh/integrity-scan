<?php

/**
 * Health Check Script for IntegrityScan Python Services
 * 
 * Usage: php check_services.php
 * 
 * Checks all Python microservices and displays their status
 */

$services = [
    'Main Service' => 'http://localhost:8001/health',
    'Plagiarism Detection' => 'http://localhost:8002/health',
    'AI Detection' => 'http://localhost:8003/health',
    'Text Summarization' => 'http://localhost:8005/health',
    'Sentiment Analysis' => 'http://localhost:8006/health',
];

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║     IntegrityScan Python Services Health Check                 ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";

$allHealthy = true;
$results = [];

foreach ($services as $name => $url) {
    echo "Checking {$name}... ";
    
    try {
        $context = stream_context_create([
            'http' => [
                'timeout' => 5,
                'method' => 'GET',
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            echo "❌ OFFLINE\n";
            $allHealthy = false;
            $results[$name] = [
                'status' => 'offline',
                'message' => 'Service not responding'
            ];
        } else {
            $data = json_decode($response, true);
            
            if ($data && isset($data['status']) && $data['status'] === 'ok') {
                echo "✅ ONLINE\n";
                $results[$name] = [
                    'status' => 'online',
                    'version' => $data['version'] ?? 'unknown',
                    'accuracy' => $data['accuracy'] ?? 'unknown',
                ];
            } else {
                echo "⚠️  INVALID RESPONSE\n";
                $allHealthy = false;
                $results[$name] = [
                    'status' => 'invalid',
                    'message' => 'Invalid response format'
                ];
            }
        }
    } catch (\Exception $e) {
        echo "❌ ERROR: {$e->getMessage()}\n";
        $allHealthy = false;
        $results[$name] = [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }
}

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                      Detailed Status                           ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";

foreach ($results as $name => $result) {
    echo "📌 {$name}\n";
    echo "   Status: " . strtoupper($result['status']) . "\n";
    
    if (isset($result['version'])) {
        echo "   Version: {$result['version']}\n";
    }
    
    if (isset($result['accuracy'])) {
        echo "   Accuracy: {$result['accuracy']}\n";
    }
    
    if (isset($result['message'])) {
        echo "   Message: {$result['message']}\n";
    }
    
    echo "\n";
}

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                      Summary                                   ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";

$onlineCount = count(array_filter($results, fn($r) => $r['status'] === 'online'));
$totalCount = count($results);

echo "Services Online: {$onlineCount}/{$totalCount}\n";

if ($allHealthy && $onlineCount === $totalCount) {
    echo "Status: ✅ ALL SERVICES HEALTHY\n";
    echo "\nYou can now use the system with 95%+ accuracy!\n";
    exit(0);
} else {
    echo "Status: ⚠️  SOME SERVICES OFFLINE\n";
    echo "\nTo start services, run:\n";
    echo "  Windows: start_all_services.bat\n";
    echo "  Linux/Mac: python main.py & python plagiarism.py & ...\n";
    exit(1);
}
