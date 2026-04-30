<?php

$text = "Artificial intelligence is transforming the way we live and work. Machine learning algorithms can now process vast amounts of data and identify patterns that humans might miss. This technology is being applied in healthcare, finance, transportation, and many other industries. As AI continues to evolve, it raises important questions about ethics, privacy, and the future of human employment. The development of AI systems requires careful consideration of their impact on society.";

$data = [
    'text' => $text,
    'max_length' => 150,
    'min_length' => 40,
    'summary_type' => 'extractive'
];

$ch = curl_init('https://integrity-scan.onrender.com/summarize');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Error: $error\n";
echo "Response: $response\n";
