<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$rekap = \App\Models\RekapitulasiBiaya::find(14);

if ($rekap) {
    echo "=== Testing Date Output ===\n\n";
    echo "Model: " . get_class($rekap) . "\n";
    echo "ID: {$rekap->id}\n";
    echo "finalized_at: " . var_export($rekap->finalized_at, true) . "\n";
    echo "updated_at: " . var_export($rekap->updated_at, true) . "\n\n";
    
    // Test blade rendering
    echo "=== Testing Blade Output ===\n";
    
    $date1 = \Carbon\Carbon::parse($rekap->finalized_at ?? $rekap->updated_at)->locale('id')->translatedFormat('d F Y');
    echo "Tanggal dari Blade: " . $date1 . "\n";
    
    if ($rekap->finalized_at) {
        $date2 = \Carbon\Carbon::parse($rekap->finalized_at)->locale('id')->translatedFormat('d F Y, H:i');
        echo "Difinalisasi: " . $date2 . " WIB\n";
    }
    
} else {
    echo "Dokumen tidak ditemukan!\n";
}
