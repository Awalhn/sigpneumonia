<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KasusPneumonia;

class DataSeptember2024Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data berdasarkan urutan ID puskesmas di database (1 sampai 50)
        // Format data: [<1 th L, <1 th P, 1-<5 th L, 1-<5 th P, Berat <1 th L, Berat <1 th P, Berat 1-<5 th L, Berat 1-<5 th P]
        $data = [
            1 => [0, 1, 2, 2, 0, 0, 0, 0], // Kencong
            2 => [0, 1, 2, 1, 0, 0, 0, 0], // Cakru
            3 => [0, 0, 2, 1, 0, 0, 0, 0], // Gumukmas
            4 => [0, 0, 17, 16, 0, 0, 0, 0], // Tembokrejo
            5 => [0, 1, 2, 2, 0, 0, 0, 0], // Puger
            6 => [0, 0, 4, 4, 0, 0, 1, 0], // Kasiyan
            7 => [0, 1, 3, 1, 0, 0, 0, 0], // Wuluhan
            8 => [0, 0, 3, 3, 0, 0, 0, 0], // Lojejer
            9 => [0, 0, 0, 0, 0, 0, 0, 0], // Ambulu
            10 => [1, 1, 7, 11, 0, 0, 0, 0], // Sabrang
            11 => [0, 0, 2, 0, 0, 0, 0, 0], // Andongsari
            12 => [0, 0, 1, 1, 0, 0, 0, 0], // Tempurejo
            13 => [0, 2, 2, 1, 0, 1, 1, 0], // Curahnongko
            14 => [0, 0, 5, 3, 0, 0, 0, 0], // Silo 1
            15 => [0, 0, 0, 0, 0, 0, 0, 0], // Silo 2
            16 => [3, 7, 5, 4, 0, 0, 0, 0], // Mayang
            17 => [4, 2, 2, 4, 0, 0, 0, 0], // Mumbulsari
            18 => [0, 0, 1, 0, 0, 0, 0, 0], // Jenggawah
            19 => [2, 2, 9, 6, 0, 0, 0, 0], // Kemuningsari Kidul
            20 => [2, 3, 1, 2, 0, 0, 0, 0], // Ajung
            21 => [0, 0, 3, 2, 0, 0, 0, 0], // Rambipuji
            22 => [1, 1, 1, 2, 0, 0, 0, 0], // Nogosari
            23 => [1, 1, 4, 2, 0, 0, 0, 0], // Balung
            24 => [1, 0, 4, 2, 0, 0, 0, 0], // Karangduren
            25 => [0, 0, 5, 3, 0, 0, 0, 0], // Umbulsari
            26 => [0, 0, 2, 5, 0, 0, 0, 0], // Paleran
            27 => [0, 0, 1, 0, 0, 0, 0, 0], // Semboro
            28 => [1, 1, 2, 1, 0, 0, 0, 0], // Jombang
            29 => [0, 0, 1, 1, 0, 0, 0, 0], // Tanggul (Baris 31 di Excel)
            30 => [0, 1, 2, 3, 0, 0, 0, 0], // Klatakan (Baris 32 di Excel)
            31 => [1, 0, 1, 2, 0, 0, 0, 0], // Sumberbaru (Baris 29 di Excel)
            32 => [0, 0, 3, 4, 0, 0, 0, 0], // Rowotengah (Baris 30 di Excel)
            33 => [0, 0, 0, 2, 0, 0, 1, 0], // Bangsalsari
            34 => [5, 2, 0, 4, 0, 0, 0, 0], // Sukorejo
            35 => [0, 2, 1, 2, 0, 0, 0, 0], // Panti
            36 => [1, 1, 1, 0, 0, 0, 0, 0], // Sukorambi
            37 => [0, 0, 0, 0, 0, 0, 0, 1], // Arjasa
            38 => [1, 2, 4, 5, 0, 0, 0, 0], // Pakusari
            39 => [0, 0, 1, 0, 0, 0, 0, 0], // Kalisat
            40 => [0, 2, 0, 1, 0, 0, 0, 0], // Ledokombo
            41 => [2, 3, 10, 14, 0, 0, 0, 0], // Sumberjambe
            42 => [0, 0, 1, 2, 0, 0, 0, 0], // Sukowono
            43 => [0, 0, 4, 4, 0, 0, 0, 0], // Jelbuk
            44 => [0, 0, 10, 11, 0, 0, 0, 0], // Patrang (Baris 49 di Excel)
            45 => [3, 1, 3, 3, 0, 0, 0, 0], // Banjarsari / Banjar Sengon (Baris 50 di Excel)
            46 => [2, 0, 5, 2, 0, 0, 0, 0], // Kaliwates (Baris 44 di Excel)
            47 => [0, 0, 0, 1, 0, 0, 0, 0], // Jember Kidul (Baris 46 di Excel)
            48 => [0, 0, 2, 2, 0, 0, 0, 0], // Mangli (Baris 45 di Excel)
            49 => [3, 5, 3, 7, 0, 0, 0, 0], // Sumbersari (Baris 47 di Excel)
            50 => [2, 2, 3, 4, 0, 0, 0, 0], // Gladak Pakem (Baris 48 di Excel)
        ];

        foreach ($data as $puskesmasId => $values) {
            KasusPneumonia::updateOrCreate(
                [
                    'tahun' => 2024,
                    'bulan' => 9, // SEPTEMBER
                    'puskesmas_id' => $puskesmasId,
                ],
                [
                    'pneumonia_kurang_1_l' => $values[0],
                    'pneumonia_kurang_1_p' => $values[1],
                    'pneumonia_1_5_l' => $values[2],
                    'pneumonia_1_5_p' => $values[3],
                    'pneumonia_berat_kurang_1_l' => $values[4],
                    'pneumonia_berat_kurang_1_p' => $values[5],
                    'pneumonia_berat_1_5_l' => $values[6],
                    'pneumonia_berat_1_5_p' => $values[7],
                ]
            );
        }
    }
}
