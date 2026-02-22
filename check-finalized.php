<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$results = \Illuminate\Support\Facades\DB::table('rekapitulasi_biayas')
    ->where('status', 'Final')
    ->limit(3)
    ->get(['id', 'no_rekap', 'finalized_at', 'updated_at']);

echo "=== Checking Database Values ===\n\n";

foreach($results as $r) {
    echo "ID: {$r->id}\n";
    echo "No Rekap: {$r->no_rekap}\n";
    echo "Finalized At: {$r->finalized_at}\n";
    echo "Updated At: {$r->updated_at}\n";
    echo "---\n";
}

echo "\nDone!\n";
