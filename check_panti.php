<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Puskesmas;
use App\Models\KasusPneumonia;

$panti = Puskesmas::where('nama_puskesmas', 'like', '%panti%')->first();

if (!$panti) {
    echo "Puskesmas Panti tidak ditemukan.\n";
    exit;
}

echo "Puskesmas ID: " . $panti->id . " - " . $panti->nama_puskesmas . "\n";

$kasus = KasusPneumonia::where('puskesmas_id', $panti->id)
    ->where('tahun', 2025)
    ->where('pneumonia_berat_kurang_1_l', '>', 0)
    ->orderBy('bulan')
    ->get(['bulan', 'pneumonia_berat_kurang_1_l']);

if ($kasus->isEmpty()) {
    echo "Tidak ada kasus pneumonia berat < 1 th laki-laki di tahun 2025 untuk panti.\n";
} else {
    foreach ($kasus as $k) {
        echo "Bulan " . $k->bulan . ": " . $k->pneumonia_berat_kurang_1_l . " kasus\n";
    }
}
