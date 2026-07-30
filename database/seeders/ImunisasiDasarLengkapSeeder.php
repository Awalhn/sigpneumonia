<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ImunisasiDasarLengkap;

class ImunisasiDasarLengkapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengosongkan data agar bersih tanpa dummy data.
     */
    public function run(): void
    {
        ImunisasiDasarLengkap::truncate();
    }
}
