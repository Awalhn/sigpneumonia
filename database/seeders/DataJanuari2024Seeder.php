<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KasusPneumonia;

class DataJanuari2024Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mapping berdasarkan urutan ID puskesmas yang benar di database (1 sampai 50)
        // Format data: [<1 th L, <1 th P, 1-<5 th L, 1-<5 th P, Berat <1 th L, Berat <1 th P, Berat 1-<5 th L, Berat 1-<5 th P]
        $data = [
            1 => [2, 1, 8, 4, 0, 0, 0, 0], // Kencong
            2 => [0, 0, 1, 3, 0, 0, 0, 0], // Cakru
            3 => [0, 0, 0, 1, 0, 0, 0, 0], // Gumukmas
            4 => [10, 0, 0, 6, 0, 0, 0, 0], // Tembokrejo
            5 => [0, 0, 0, 0, 0, 0, 0, 0], // Puger
            6 => [0, 0, 2, 5, 0, 0, 0, 0], // Kasiyan
            7 => [0, 2, 1, 2, 0, 0, 0, 0], // Wuluhan
            8 => [0, 0, 0, 0, 0, 0, 0, 0], // Lojejer
            9 => [0, 0, 1, 0, 0, 0, 0, 0], // Ambulu
            10 => [0, 0, 0, 2, 0, 0, 0, 0], // Sabrang
            11 => [3, 0, 2, 0, 0, 0, 0, 0], // Andongsari
            12 => [0, 0, 0, 0, 0, 0, 0, 0], // Tempurejo
            13 => [0, 2, 2, 3, 1, 0, 0, 0], // Curahnongko
            14 => [1, 1, 8, 4, 0, 0, 0, 0], // Silo 1
            15 => [1, 0, 0, 1, 0, 0, 0, 0], // Silo 2
            16 => [5, 3, 7, 4, 0, 0, 0, 0], // Mayang
            17 => [2, 2, 7, 0, 0, 0, 0, 0], // Mumbulsari
            18 => [1, 0, 0, 0, 0, 0, 0, 0], // Jenggawah
            19 => [5, 5, 3, 5, 0, 0, 0, 0], // Kemuningsari Kidul
            20 => [3, 0, 1, 2, 0, 0, 0, 0], // Ajung
            21 => [0, 0, 0, 0, 0, 0, 0, 0], // Rambipuji
            22 => [1, 0, 0, 0, 0, 0, 0, 0], // Nogosari
            23 => [1, 1, 3, 4, 0, 0, 0, 0], // Balung
            24 => [0, 0, 0, 1, 0, 0, 0, 0], // Karangduren
            25 => [0, 1, 1, 0, 0, 0, 0, 0], // Umbulsari
            26 => [0, 0, 0, 3, 0, 0, 0, 0], // Paleran
            27 => [0, 0, 1, 0, 0, 0, 0, 0], // Semboro
            28 => [0, 1, 0, 1, 0, 0, 0, 0], // Jombang
            29 => [0, 0, 0, 1, 0, 0, 0, 0], // Tanggul
            30 => [3, 0, 0, 0, 0, 0, 0, 0], // Klatakan
            31 => [0, 0, 1, 2, 0, 0, 0, 0], // Sumberbaru
            32 => [0, 0, 3, 4, 0, 0, 0, 0], // Rowotengah
            33 => [0, 0, 1, 1, 0, 0, 0, 0], // Bangsalsari
            34 => [2, 1, 12, 5, 0, 0, 0, 0], // Sukorejo
            35 => [2, 0, 2, 6, 0, 0, 0, 0], // Panti
            36 => [0, 0, 0, 0, 0, 0, 0, 0], // Sukorambi
            37 => [3, 2, 4, 2, 0, 0, 0, 0], // Arjasa
            38 => [2, 0, 5, 3, 0, 0, 0, 0], // Pakusari
            39 => [0, 0, 2, 1, 0, 0, 0, 0], // Kalisat
            40 => [2, 1, 0, 1, 0, 0, 0, 0], // Ledokombo
            41 => [2, 2, 1, 2, 0, 0, 0, 0], // Sumberjambe
            42 => [0, 0, 0, 0, 0, 0, 0, 0], // Sukowono
            43 => [1, 0, 3, 2, 0, 0, 0, 0], // Jelbuk
            44 => [2, 2, 5, 10, 0, 0, 0, 0], // Patrang
            45 => [3, 1, 2, 0, 0, 0, 0, 1], // Banjarsari (di gambar: BANJAR SENGON)
            46 => [0, 0, 3, 2, 0, 0, 0, 0], // Kaliwates
            47 => [1, 0, 0, 2, 0, 0, 0, 0], // Jember Kidul
            48 => [0, 0, 2, 2, 0, 0, 0, 0], // Mangli
            49 => [4, 5, 3, 6, 0, 0, 1, 0], // Sumbersari
            50 => [0, 2, 1, 1, 0, 0, 0, 0], // Gladak Pakem
        ];

        foreach ($data as $puskesmasId => $values) {
            KasusPneumonia::updateOrCreate(
                [
                    'tahun' => 2024,
                    'bulan' => 1,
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
