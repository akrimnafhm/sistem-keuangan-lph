<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\RekapitulasiBiaya;
use Barryvdh\DomPDF\Facade\Pdf;

$rekap = RekapitulasiBiaya::with([
    'pelakuUsaha.city.province',
    'details.auditor'
])->find(14);

if (!$rekap) {
    echo "Dokumen tidak ditemukan!\n";
    exit;
}

echo "=== Testing PDF Generation ===\n\n";
echo "Rekap ID: {$rekap->id}\n";
echo "finalized_at value: {$rekap->finalized_at}\n";
echo "status: {$rekap->status}\n\n";

// Test render view to see what data is being sent
$view = view('rekapitulasi.pdf', [
    'rekap' => $rekap,
    'unit_cost_persen' => 0,
    'qrCodeDataUrl' => null,
    'qrModeLabel' => 'Test'
]);

// Check if view contains finalized_at
$html = $view->render();
if (strpos($html, '21 Februari 2026') !== false) {
    echo "✓ View contains correct date (21 Februari 2026)\n";
} else {
    echo "✗ View does NOT contain correct date\n";
}

if (strpos($html, $rekap->finalized_at) !== false) {
    echo "✓ View contains finalized_at value\n";
} else {
    echo "✗ View does NOT contain finalized_at\n";
}

// Check for alternative date
if (strpos($html, '2026') !== false) {
    echo "✓ View contains year 2026\n";
}

echo "\nDone!\n";
