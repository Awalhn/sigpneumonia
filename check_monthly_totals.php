<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$totals = App\Models\KasusPneumonia::where('tahun', 2023)
    ->selectRaw('bulan, SUM(pneumonia_kurang_1_l) as l1, SUM(pneumonia_kurang_1_p) as p1, SUM(pneumonia_1_5_l) as l5, SUM(pneumonia_1_5_p) as p5, SUM(pneumonia_berat_kurang_1_l) as bl1, SUM(pneumonia_berat_kurang_1_p) as bp1, SUM(pneumonia_berat_1_5_l) as bl5, SUM(pneumonia_berat_1_5_p) as bp5')
    ->groupBy('bulan')
    ->orderBy('bulan')
    ->get()->keyBy('bulan')->toArray();

foreach ($totals as $bulan => $data) {
    echo "Bulan " . str_pad($bulan, 2, '0', STR_PAD_LEFT) . " -> " . implode(', ', array_slice(array_values($data), 1)) . PHP_EOL;
}
