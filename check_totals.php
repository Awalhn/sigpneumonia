<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$totals = App\Models\KasusPneumonia::where('tahun', 2023)
    ->selectRaw('puskesmas_id, SUM(pneumonia_kurang_1_l) as l1, SUM(pneumonia_kurang_1_p) as p1, SUM(pneumonia_1_5_l) as l5, SUM(pneumonia_1_5_p) as p5, SUM(pneumonia_berat_kurang_1_l) as bl1, SUM(pneumonia_berat_kurang_1_p) as bp1, SUM(pneumonia_berat_1_5_l) as bl5, SUM(pneumonia_berat_1_5_p) as bp5')
    ->groupBy('puskesmas_id')
    ->get()->keyBy('puskesmas_id')->toArray();

echo 'ID 44 (Patrang): ' . implode(', ', array_values($totals[44])) . PHP_EOL;
echo 'ID 45 (Banjar Sengon): ' . implode(', ', array_values($totals[45])) . PHP_EOL;
echo 'ID 49 (Sumbersari): ' . implode(', ', array_values($totals[49])) . PHP_EOL;
echo 'ID 50 (Gladak Pakem): ' . implode(', ', array_values($totals[50])) . PHP_EOL;
