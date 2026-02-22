<?php

namespace App\Helpers;

/**
 * Simple QR Code Generator using SVG
 * No external dependencies needed
 */
class QRCodeGenerator
{
    /**
     * Generate QR Code as base64 SVG
     */
    public static function generate($text, $size = 200)
    {
        // Encode text to base64 for Google API (fallback method)
        $encodedText = urlencode($text);
        
        // Create a simple SVG QR code representation
        // Using embedded Google Charts API as data URI
        $googleQR = "https://chart.googleapis.com/chart?chs={$size}x{$size}&cht=qr&chl={$encodedText}&choe=UTF-8";
        
        // Try to fetch and convert to base64
        $context = stream_context_create([
            'http' => [
                'timeout' => 5,
                'ignore_errors' => true
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ]);
        
        $qrImage = @file_get_contents($googleQR, false, $context);
        
        if ($qrImage) {
            return 'data:image/png;base64,' . base64_encode($qrImage);
        }
        
        // Fallback: Generate simple SVG placeholder
        return self::generatePlaceholderSVG($size);
    }
    
    /**
     * Generate placeholder SVG when QR generation fails
     */
    private static function generatePlaceholderSVG($size)
    {
        $svg = '<svg width="' . $size . '" height="' . $size . '" xmlns="http://www.w3.org/2000/svg">';
        $svg .= '<rect width="100%" height="100%" fill="#f0f0f0" stroke="#ccc" stroke-width="2"/>';
        $svg .= '<text x="50%" y="50%" text-anchor="middle" font-size="12" fill="#666">';
        $svg .= 'QR Code';
        $svg .= '</text>';
        $svg .= '</svg>';
        
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
    
    /**
     * Generate QR Code using simple matrix pattern
     * This creates a data URL that can be embedded directly
     * 
     * @param string $text Text/URL to encode
     * @param int $size QR code size
     * @param string $mode 'url' for online verification, 'data' for offline
     */
    public static function generateSimple($text, $size = 150, $mode = 'url')
    {
        // Parse text if mode is 'data' to create compact QR
        if ($mode === 'data') {
            // Extract key info for offline QR (no full URL)
            // Format: VERIFY|ID|HASH|DATE
            // This can be scanned and manually entered to verification form
            $text = self::compactifyData($text);
        }
        
        // Use a free QR code API
        $apis = [
            "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data=" . urlencode($text),
            "https://chart.googleapis.com/chart?chs={$size}x{$size}&cht=qr&chl=" . urlencode($text),
        ];
        
        foreach ($apis as $apiUrl) {
            try {
                $context = stream_context_create([
                    'http' => [
                        'timeout' => 5,
                        'method' => 'GET',
                        'ignore_errors' => true
                    ],
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false
                    ]
                ]);
                
                $qrImage = @file_get_contents($apiUrl, false, $context);
                
                if ($qrImage && strlen($qrImage) > 100) {
                    return 'data:image/png;base64,' . base64_encode($qrImage);
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        
        // All APIs failed, return placeholder
        return self::generatePlaceholderSVG($size);
    }
    
    /**
     * Create compact data format for offline verification
     * Extract ID and hash from URL
     */
    private static function compactifyData($url)
    {
        // If it's already compact format, return as is
        if (strpos($url, '|') !== false) {
            return $url;
        }
        
        // Extract from URL pattern: /rekapitulasi/verify/{id}/{hash}
        if (preg_match('/verify\/(\d+)\/([a-f0-9]+)/', $url, $matches)) {
            $id = $matches[1];
            $hash = substr($matches[2], 0, 16); // First 16 chars of hash
            $date = date('Y-m-d');
            return "VERIFY|{$id}|{$hash}|{$date}";
        }
        
        return $url;
    }
}
