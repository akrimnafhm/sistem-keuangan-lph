<!DOCTYPE html>
<html>
<head>
    <title>QR Code Test</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            padding: 50px;
            text-align: center;
        }
        .qr-container {
            margin: 30px auto;
            padding: 20px;
            border: 2px solid #ddd;
            display: inline-block;
        }
        img {
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
    <h1>QR Code Generation Test</h1>
    
    <div class="qr-container">
        <h3>QR Code Result:</h3>
        @if(isset($qrCodeDataUrl) && $qrCodeDataUrl)
            <img src="{{ $qrCodeDataUrl }}" alt="QR Code" style="width: 200px; height: 200px;">
            <p style="color: green;">✓ QR Code generated successfully!</p>
            <p style="font-size: 12px; color: #666;">Data URL length: {{ strlen($qrCodeDataUrl) }} chars</p>
        @else
            <p style="color: red;">✗ QR Code generation failed</p>
        @endif
    </div>
    
    <div style="margin-top: 30px;">
        <a href="{{ route('rekapitulasi.index') }}" style="padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px;">Back to Rekapitulasi</a>
    </div>
</body>
</html>
