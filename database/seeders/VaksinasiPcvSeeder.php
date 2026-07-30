<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VaksinasiPcv;

class VaksinasiPcvSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengosongkan data agar bersih tanpa dummy data.
     */
    public function run(): void
    {
        VaksinasiPcv::truncate();
    }
}
