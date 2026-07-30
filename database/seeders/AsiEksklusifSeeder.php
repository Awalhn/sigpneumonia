<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AsiEksklusif;

class AsiEksklusifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengosongkan data agar bersih tanpa dummy data.
     */
    public function run(): void
    {
        AsiEksklusif::truncate();
    }
}
