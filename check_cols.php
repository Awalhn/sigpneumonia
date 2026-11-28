<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$fields = [
    'pneumonia_kurang_1_l', 'pneumonia_kurang_1_p',
    'pneumonia_1_5_l', 'pneumonia_1_5_p',
    'pneumonia_berat_kurang_1_l', 'pneumonia_berat_kurang_1_p',
    'pneumonia_berat_1_5_l', 'pneumonia_berat_1_5_p'
];

foreach ([2023, 2024, 2025] as $year) {
    echo "Tahun $year:\n";
    foreach ($fields as $field) {
        $sum = DB::table('kasus_pneumonias')->where('tahun', $year)->sum($field);
        echo "  $field: $sum\n";
    }
}
