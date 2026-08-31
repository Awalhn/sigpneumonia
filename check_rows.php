<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$row3 = App\Models\KasusPneumonia::where('tahun', 2023)
    ->where('pneumonia_kurang_1_l', 4)
    ->where('pneumonia_kurang_1_p', 5)
    ->where('pneumonia_1_5_l', 3)
    ->where('pneumonia_1_5_p', 6)
    ->first();
if ($row3) {
    echo 'The correct row [4, 5, 3, 6] was assigned to Bulan ' . $row3->bulan . ', Puskesmas ID ' . $row3->puskesmas_id . PHP_EOL;
}
