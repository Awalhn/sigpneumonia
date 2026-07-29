<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KepadatanPenduduk;

class KepadatanPendudukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Tidak mengisikan tahun dummy agar tabel Kepadatan Penduduk bersih dari awal.
     */
    public function run(): void
    {
        KepadatanPenduduk::truncate();
    }
}
