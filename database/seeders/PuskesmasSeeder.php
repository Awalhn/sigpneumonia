<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Puskesmas;

class PuskesmasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Daftar 50 Puskesmas Resmi Kabupaten Jember
     */
    public function run(): void
    {
        $data = [
            // 1. Kencong
            ['kecamatan' => 'Kencong', 'nama_puskesmas' => 'Kencong', 'latitude' => -8.28310000, 'longitude' => 113.37520000],
            ['kecamatan' => 'Kencong', 'nama_puskesmas' => 'Cakru', 'latitude' => -8.32450000, 'longitude' => 113.34210000],

            // 2. Gumukmas
            ['kecamatan' => 'Gumukmas', 'nama_puskesmas' => 'Gumukmas', 'latitude' => -8.31200000, 'longitude' => 113.41100000],
            ['kecamatan' => 'Gumukmas', 'nama_puskesmas' => 'Tembokrejo', 'latitude' => -8.34900000, 'longitude' => 113.42800000],

            // 3. Puger
            ['kecamatan' => 'Puger', 'nama_puskesmas' => 'Puger', 'latitude' => -8.36100000, 'longitude' => 113.48300000],
            ['kecamatan' => 'Puger', 'nama_puskesmas' => 'Kasiyan', 'latitude' => -8.32900000, 'longitude' => 113.50200000],

            // 4. Wuluhan
            ['kecamatan' => 'Wuluhan', 'nama_puskesmas' => 'Wuluhan', 'latitude' => -8.34500000, 'longitude' => 113.55100000],
            ['kecamatan' => 'Wuluhan', 'nama_puskesmas' => 'Lojejer', 'latitude' => -8.37800000, 'longitude' => 113.53900000],

            // 5. Ambulu
            ['kecamatan' => 'Ambulu', 'nama_puskesmas' => 'Ambulu', 'latitude' => -8.34600000, 'longitude' => 113.60600000],
            ['kecamatan' => 'Ambulu', 'nama_puskesmas' => 'Sabrang', 'latitude' => -8.37500000, 'longitude' => 113.62100000],
            ['kecamatan' => 'Ambulu', 'nama_puskesmas' => 'Andongsari', 'latitude' => -8.38900000, 'longitude' => 113.64000000],

            // 6. Tempurejo
            ['kecamatan' => 'Tempurejo', 'nama_puskesmas' => 'Tempurejo', 'latitude' => -8.29700000, 'longitude' => 113.68900000],
            ['kecamatan' => 'Tempurejo', 'nama_puskesmas' => 'Curahnongko', 'latitude' => -8.39800000, 'longitude' => 113.73100000],

            // 7. Silo
            ['kecamatan' => 'Silo', 'nama_puskesmas' => 'Silo 1', 'latitude' => -8.26100000, 'longitude' => 113.84200000],
            ['kecamatan' => 'Silo', 'nama_puskesmas' => 'Silo 2', 'latitude' => -8.23900000, 'longitude' => 113.91000000],

            // 8. Mayang
            ['kecamatan' => 'Mayang', 'nama_puskesmas' => 'Mayang', 'latitude' => -8.20400000, 'longitude' => 113.78500000],

            // 9. Mumbulsari
            ['kecamatan' => 'Mumbulsari', 'nama_puskesmas' => 'Mumbulsari', 'latitude' => -8.25800000, 'longitude' => 113.71200000],

            // 10. Jenggawah
            ['kecamatan' => 'Jenggawah', 'nama_puskesmas' => 'Jenggawah', 'latitude' => -8.26900000, 'longitude' => 113.65100000],
            ['kecamatan' => 'Jenggawah', 'nama_puskesmas' => 'Kemuningsari Kidul', 'latitude' => -8.28900000, 'longitude' => 113.63800000],

            // 11. Ajung
            ['kecamatan' => 'Ajung', 'nama_puskesmas' => 'Ajung', 'latitude' => -8.23200000, 'longitude' => 113.66700000],

            // 12. Rambipuji
            ['kecamatan' => 'Rambipuji', 'nama_puskesmas' => 'Rambipuji', 'latitude' => -8.20100000, 'longitude' => 113.61200000],
            ['kecamatan' => 'Rambipuji', 'nama_puskesmas' => 'Nogosari', 'latitude' => -8.22500000, 'longitude' => 113.58900000],

            // 13. Balung
            ['kecamatan' => 'Balung', 'nama_puskesmas' => 'Balung', 'latitude' => -8.26200000, 'longitude' => 113.54100000],
            ['kecamatan' => 'Balung', 'nama_puskesmas' => 'Karangduren', 'latitude' => -8.24300000, 'longitude' => 113.51800000],

            // 14. Umbulsari
            ['kecamatan' => 'Umbulsari', 'nama_puskesmas' => 'Umbulsari', 'latitude' => -8.24800000, 'longitude' => 113.45600000],
            ['kecamatan' => 'Umbulsari', 'nama_puskesmas' => 'Paleran', 'latitude' => -8.27100000, 'longitude' => 113.44100000],

            // 15. Semboro
            ['kecamatan' => 'Semboro', 'nama_puskesmas' => 'Semboro', 'latitude' => -8.21900000, 'longitude' => 113.43500000],

            // 16. Jombang
            ['kecamatan' => 'Jombang', 'nama_puskesmas' => 'Jombang', 'latitude' => -8.22100000, 'longitude' => 113.35200000],

            // 17. Tanggul
            ['kecamatan' => 'Tanggul', 'nama_puskesmas' => 'Tanggul', 'latitude' => -8.16100000, 'longitude' => 113.45100000],
            ['kecamatan' => 'Tanggul', 'nama_puskesmas' => 'Klatakan', 'latitude' => -8.17900000, 'longitude' => 113.48800000],

            // 18. Sumberbaru
            ['kecamatan' => 'Sumberbaru', 'nama_puskesmas' => 'Sumberbaru', 'latitude' => -8.13200000, 'longitude' => 113.38500000],
            ['kecamatan' => 'Sumberbaru', 'nama_puskesmas' => 'Rowotengah', 'latitude' => -8.16200000, 'longitude' => 113.36100000],

            // 19. Bangsalsari
            ['kecamatan' => 'Bangsalsari', 'nama_puskesmas' => 'Bangsalsari', 'latitude' => -8.17200000, 'longitude' => 113.53100000],
            ['kecamatan' => 'Bangsalsari', 'nama_puskesmas' => 'Sukorejo', 'latitude' => -8.14500000, 'longitude' => 113.55800000],

            // 20. Panti
            ['kecamatan' => 'Panti', 'nama_puskesmas' => 'Panti', 'latitude' => -8.14100000, 'longitude' => 113.62100000],

            // 21. Sukorambi
            ['kecamatan' => 'Sukorambi', 'nama_puskesmas' => 'Sukorambi', 'latitude' => -8.14800000, 'longitude' => 113.66200000],

            // 22. Arjasa
            ['kecamatan' => 'Arjasa', 'nama_puskesmas' => 'Arjasa', 'latitude' => -8.10200000, 'longitude' => 113.73800000],

            // 23. Pakusari
            ['kecamatan' => 'Pakusari', 'nama_puskesmas' => 'Pakusari', 'latitude' => -8.16900000, 'longitude' => 113.76500000],

            // 24. Kalisat
            ['kecamatan' => 'Kalisat', 'nama_puskesmas' => 'Kalisat', 'latitude' => -8.12500000, 'longitude' => 113.80500000],

            // 25. Ledokombo
            ['kecamatan' => 'Ledokombo', 'nama_puskesmas' => 'Ledokombo', 'latitude' => -8.12900000, 'longitude' => 113.86900000],

            // 26. Sumberjambe
            ['kecamatan' => 'Sumberjambe', 'nama_puskesmas' => 'Sumberjambe', 'latitude' => -8.09800000, 'longitude' => 113.89800000],

            // 27. Sukowono
            ['kecamatan' => 'Sukowono', 'nama_puskesmas' => 'Sukowono', 'latitude' => -8.06900000, 'longitude' => 113.82100000],

            // 28. Jelbuk
            ['kecamatan' => 'Jelbuk', 'nama_puskesmas' => 'Jelbuk', 'latitude' => -8.07500000, 'longitude' => 113.74100000],

            // 29. Patrang
            ['kecamatan' => 'Patrang', 'nama_puskesmas' => 'Patrang', 'latitude' => -8.15200000, 'longitude' => 113.70800000],
            ['kecamatan' => 'Patrang', 'nama_puskesmas' => 'Banjarsari', 'latitude' => -8.13800000, 'longitude' => 113.72200000],

            // 30. Kaliwates
            ['kecamatan' => 'Kaliwates', 'nama_puskesmas' => 'Kaliwates', 'latitude' => -8.18100000, 'longitude' => 113.68900000],
            ['kecamatan' => 'Kaliwates', 'nama_puskesmas' => 'Jember Kidul', 'latitude' => -8.17500000, 'longitude' => 113.70200000],
            ['kecamatan' => 'Kaliwates', 'nama_puskesmas' => 'Mangli', 'latitude' => -8.19100000, 'longitude' => 113.66100000],

            // 31. Sumbersari
            ['kecamatan' => 'Sumbersari', 'nama_puskesmas' => 'Sumbersari', 'latitude' => -8.17900000, 'longitude' => 113.72500000],
            ['kecamatan' => 'Sumbersari', 'nama_puskesmas' => 'Gladak Pakem', 'latitude' => -8.19500000, 'longitude' => 113.73900000],
        ];

        foreach ($data as $item) {
            Puskesmas::firstOrCreate(
                ['kecamatan' => $item['kecamatan'], 'nama_puskesmas' => $item['nama_puskesmas']],
                $item
            );
        }
    }
}
