<?php

// Test QR Code generation

echo "Testing QR Code Generation...\n\n";

// Test 1: cURL availability
echo "1. cURL available: " . (function_exists('curl_init') ? 'YES' : 'NO') . "\n";

// Test 2: file_get_contents enable
echo "2. allow_url_fopen: " . (ini_get('allow_url_fopen') ? 'YES' : 'NO') . "\n\n";

// Test 3: Generate QR Code
$testUrl = 'https://example.com/test';
$qrCodeUrl = 'https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=' . urlencode($testUrl) . '&choe=UTF-8';

echo "3. Testing QR Code generation from: $qrCodeUrl\n\n";

// Try cURL
if (function_exists('curl_init')) {
    echo "Trying cURL...\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $qrCodeUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $qrContent = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    echo "HTTP Code: $httpCode\n";
    if ($curlError) {
        echo "cURL Error: $curlError\n";
    }
    if ($httpCode == 200 && $qrContent) {
        $qrCodeBase64 = base64_encode($qrContent);
        echo "Success! QR Code generated (Base64 length: " . strlen($qrCodeBase64) . ")\n";
        echo "First 100 chars: " . substr($qrCodeBase64, 0, 100) . "...\n\n";
    } else {
        echo "Failed to generate QR Code via cURL\n\n";
    }
} else {
    echo "cURL not available\n\n";
}

// Try file_get_contents
echo "Trying file_get_contents...\n";
$context = stream_context_create([
    'http' => [
        'timeout' => 10,
        'ignore_errors' => true
    ]
]);

$qrContent2 = @file_get_contents($qrCodeUrl, false, $context);
if ($qrContent2) {
    $qrCodeBase64 = base64_encode($qrContent2);
    echo "Success! QR Code generated (Base64 length: " . strlen($qrCodeBase64) . ")\n";
    echo "First 100 chars: " . substr($qrCodeBase64, 0, 100) . "...\n";
} else {
    echo "Failed to generate QR Code via file_get_contents\n";
    echo "Error: " . error_get_last()['message'] ?? 'Unknown error';
}
