<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

$all = \Illuminate\Support\Facades\DB::table('rekapitulasi_biayas')
    ->orderBy('id', 'desc')
    ->limit(5)
    ->get(['id', 'no_rekap', 'status', 'finalized_at']);

echo "ID\tNo Rekap\t\tStatus\tFinalized At\n";
echo "----\t----\t\t----\t----\n";
foreach($all as $r) {
    echo $r->id . "\t" . $r->no_rekap . "\t" . $r->status . "\t" . ($r->finalized_at ?? 'NULL') . "\n";
}
