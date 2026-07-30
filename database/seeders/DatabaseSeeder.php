<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PuskesmasSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(KepadatanPendudukSeeder::class);
        $this->call(KasusPneumoniaSeeder::class);
        $this->call(ImunisasiDasarLengkapSeeder::class);
        $this->call(VaksinasiPcvSeeder::class);
        $this->call(AsiEksklusifSeeder::class);
        $this->call(BalitaGiziBurukSeeder::class);
    }
}
