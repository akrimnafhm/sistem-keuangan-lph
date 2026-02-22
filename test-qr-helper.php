<?php

require __DIR__ . '/vendor/autoload.php';

use App\Helpers\QRCodeGenerator;

echo "Testing QR Code Generator...\n\n";

$testUrl = "https://example.com/verify/123/abc123hash";

echo "Generating QR Code for: $testUrl\n\n";

$qrCode = QRCodeGenerator::generateSimple($testUrl, 150);

echo "Result type: " . (strpos($qrCode, 'data:') === 0 ? 'Data URL' : 'Unknown') . "\n";
echo "Data URL length: " . strlen($qrCode) . " characters\n";
echo "First 100 chars: " . substr($qrCode, 0, 100) . "...\n\n";

if (strpos($qrCode, 'data:image/png;base64,') === 0) {
    echo "✓ QR Code generated successfully as PNG!\n";
    $base64 = substr($qrCode, strlen('data:image/png;base64,'));
    $decoded = base64_decode($base64);
    echo "  Decoded size: " . strlen($decoded) . " bytes\n";
} elseif (strpos($qrCode, 'data:image/svg+xml;base64,') === 0) {
    echo "⚠ Using SVG placeholder (external API failed)\n";
} else {
    echo "✗ Failed to generate QR Code\n";
}

echo "\n\nTo test in browser, save this HTML:\n";
echo "<!DOCTYPE html><html><body>\n";
echo "<h2>QR Code Test</h2>\n";
echo "<img src=\"{$qrCode}\" alt=\"QR Code\" style=\"width:200px;height:200px;border:1px solid #ccc;\">\n";
echo "</body></html>\n";
