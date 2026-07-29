<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KasusPneumonia;

class KasusPneumoniaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengosongkan data agar bersih tanpa dummy data.
     */
    public function run(): void
    {
        KasusPneumonia::truncate();
    }
}
