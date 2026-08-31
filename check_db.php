<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = App\Models\KasusPneumonia::where('tahun', 2023)
    ->where(function($q) {
        $q->where('pneumonia_berat_kurang_1_p', '>', 0)
          ->orWhere('pneumonia_berat_1_5_l', '>', 0);
    })
    ->get();

foreach ($rows as $row) {
    echo 'Bulan ' . str_pad($row->bulan, 2, '0', STR_PAD_LEFT) . ', Puskesmas ID ' . str_pad($row->puskesmas_id, 2, '0', STR_PAD_LEFT) . ' -> PB_<1_P: ' . $row->pneumonia_berat_kurang_1_p . ', PB_1-5_L: ' . $row->pneumonia_berat_1_5_l . PHP_EOL;
}
