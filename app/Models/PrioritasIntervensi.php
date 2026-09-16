<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrioritasIntervensi extends Model
{
    /**
     * Implementasi algoritma Jenks Natural Breaks (K=3) di PHP
     * Diadopsi dari QGIS/JS agar hasilnya 100% identik
     */
    public static function getJenksBreaks(array $dataArray, $k = 3)
    {
        $values = [];
        foreach ($dataArray as $v) {
            $val = (float) $v;
            // Hanya proses nilai valid > 0
            if (!is_nan($val) && $val !== null && $val > 0) {
                $values[] = $val;
            }
        }

        if (count($values) === 0) {
            return [0, 0, 0, 0];
        }

        try {
            $sample = $values;
            sort($sample); // Ascending
            
            $n = count($sample);
            $uniqueCount = count(array_unique($sample));
            $numClasses = min($k, $uniqueCount);

            if ($numClasses <= 1) {
                return [$sample[0], $sample[$n - 1], $sample[$n - 1], $sample[$n - 1]];
            }

            // Inisialisasi matriks
            $matrixOne = array_fill(0, $n + 1, array_fill(0, $numClasses + 1, 0));
            $matrixTwo = array_fill(0, $n + 1, array_fill(0, $numClasses + 1, 0));

            for ($i = 1; $i <= $numClasses; $i++) {
                $matrixOne[0][$i] = 1;
                $matrixOne[1][$i] = 1;
                $matrixTwo[0][$i] = 0;
                for ($j = 2; $j <= $n; $j++) {
                    $matrixTwo[$j][$i] = PHP_FLOAT_MAX;
                }
            }

            $v = 0.0;
            for ($l = 2; $l <= $n; $l++) {
                $s1 = 0.0;
                $s2 = 0.0;
                $w = 0;
                for ($m = 1; $m <= $l; $m++) {
                    $i3 = $l - $m + 1;
                    $val = $sample[$i3 - 1];

                    $s2 += $val * $val;
                    $s1 += $val;
                    $w++;

                    $v = $s2 - ($s1 * $s1) / $w;
                    $i4 = $i3 - 1;

                    if ($i4 !== 0) {
                        for ($j = 2; $j <= $numClasses; $j++) {
                            if ($matrixTwo[$l][$j] >= $v + $matrixTwo[$i4][$j - 1]) {
                                $matrixOne[$l][$j] = $i4;
                                $matrixTwo[$l][$j] = $v + $matrixTwo[$i4][$j - 1];
                            }
                        }
                    }
                }
                $matrixOne[$l][1] = 1;
                $matrixTwo[$l][1] = $v;
            }

            $kClasses = [];
            $kClasses[] = $sample[$n - 1]; // MAX Value
            $countNum = $numClasses;
            $countIndex = $n;

            while ($countNum >= 2) {
                $id = $matrixOne[$countIndex][$countNum] - 1;
                $kClasses[] = $sample[$id];
                $countIndex = $matrixOne[$countIndex][$countNum] - 1; // Disamakan dengan logika JS (-1) agar break sama
                $countNum--;
            }

            $kClasses[] = $sample[0]; // MIN Value
            $kClasses = array_reverse($kClasses);
            
            // Kadang Jenks breaks menghasilkan array kurang dari 4 elemen jika unik terbatas
            // Pastikan kita mengembalikan format standard 4 batas [min, b1, b2, max]
            while (count($kClasses) < 4) {
                array_unshift($kClasses, 0);
            }
            
            return $kClasses;
            
        } catch (\Exception $e) {
            return [0, 0, 0, 0];
        }
    }

    /**
     * Hitung Kelas Prioritas (Skoring & Klasifikasi)
     */
    public static function hitungPrioritas($tahun)
    {
        // 1. Ambil Data Seluruh 6 Variabel per Kecamatan
        $kasusAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahun, null);
        $kecamatanList = $kasusAgregasi['kecamatan'] ?? []; 
        
        $idlKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiPerKecamatan($tahun);
        $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiPerKecamatan($tahun);
        $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiPerKecamatan($tahun);
        $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiPerKecamatan($tahun);
        $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getDataPerKecamatan($tahun);

        // 2. Gabungkan dalam satu struktur & Siapkan Array untuk Jenks
        $arrIR = [];
        $arrIDL = [];
        $arrPCV = [];
        $arrASI = [];
        $arrGizi = [];
        $arrKepadatan = [];
        
        $dataGabungan = [];

        foreach ($kecamatanList as $kecName => $item) {
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kecName));
            
            $ir = (float) ($item['incidence_rate'] ?? 0);
            $idl = (float) ($idlKecamatan[$kecName] ?? $idlKecamatan[$normKec] ?? 0);
            $pcv = (float) ($pcvKecamatan[$kecName] ?? $pcvKecamatan[$normKec] ?? 0);
            $asi = (float) ($asiKecamatan[$kecName] ?? $asiKecamatan[$normKec] ?? 0);
            $gizi = (float) ($giziKecamatan[$kecName] ?? $giziKecamatan[$normKec] ?? 0);
            
            $kepadatan = isset($kepadatanKecamatan[$kecName]) 
                ? (float)$kepadatanKecamatan[$kecName] 
                : (isset($kepadatanKecamatan[$normKec]) ? (float)$kepadatanKecamatan[$normKec] : 0);

            if ($ir > 0) $arrIR[] = $ir;
            if ($idl > 0) $arrIDL[] = $idl;
            if ($pcv > 0) $arrPCV[] = $pcv;
            if ($asi > 0) $arrASI[] = $asi;
            if ($gizi > 0) $arrGizi[] = $gizi;
            if ($kepadatan > 0) $arrKepadatan[] = $kepadatan;

            $dataGabungan[$kecName] = [
                'nama' => $kecName,
                'ir' => $ir,
                'idl' => $idl,
                'pcv' => $pcv,
                'asi' => $asi,
                'gizi' => $gizi,
                'kepadatan' => $kepadatan,
                // Array skor awal
                'skor_ir' => 1,
                'skor_idl' => 1,
                'skor_pcv' => 1,
                'skor_asi' => 1,
                'skor_gizi' => 1,
                'skor_kepadatan' => 1,
                'total_skor' => 6,
                'kategori' => 'Rendah'
            ];
        }

        // 3. Cari batas Jenks untuk masing-masing variabel
        $breaksIR = self::getJenksBreaks($arrIR);
        $breaksIDL = self::getJenksBreaks($arrIDL);
        $breaksPCV = self::getJenksBreaks($arrPCV);
        $breaksASI = self::getJenksBreaks($arrASI);
        $breaksGizi = self::getJenksBreaks($arrGizi);
        $breaksKepadatan = self::getJenksBreaks($arrKepadatan);

        // Fungsi helper konversi skor Jenks
        $getSkorBuruk = function($val, $breaks) {
            // Variabel "Buruk" (IR, Gizi, Kepadatan): Tinggi = Buruk = Skor 3
            if ($val <= $breaks[1]) return 1;
            if ($val <= $breaks[2]) return 2;
            return 3;
        };
        
        $getSkorBaik = function($val, $breaks) {
            // Variabel "Baik" (IDL, PCV, ASI): Tinggi = Baik = Skor 1
            if ($val <= $breaks[1]) return 3; // Rendah -> Buruk
            if ($val <= $breaks[2]) return 2; // Sedang
            return 1; // Tinggi -> Baik
        };

        // 4. Kalkulasi Skor Tiap Kecamatan
        $kategoriStat = [
            'Tinggi' => [],
            'Sedang' => [],
            'Rendah' => []
        ];

        foreach ($dataGabungan as $kec => &$d) {
            $d['skor_ir'] = $getSkorBuruk($d['ir'], $breaksIR);
            $d['skor_idl'] = $getSkorBaik($d['idl'], $breaksIDL);
            $d['skor_pcv'] = $getSkorBaik($d['pcv'], $breaksPCV);
            $d['skor_asi'] = $getSkorBaik($d['asi'], $breaksASI);
            $d['skor_gizi'] = $getSkorBuruk($d['gizi'], $breaksGizi);
            $d['skor_kepadatan'] = $getSkorBuruk($d['kepadatan'], $breaksKepadatan);

            $d['total_skor'] = $d['skor_ir'] + $d['skor_idl'] + $d['skor_pcv'] + $d['skor_asi'] + $d['skor_gizi'] + $d['skor_kepadatan'];

            // 5. Klasifikasi Kategori (Equal Interval formasi 4-4-5: Tinggi 14-18, Sedang 10-13, Rendah 6-9)
            if ($d['total_skor'] > 13) {
                $d['kategori'] = 'Tinggi';
                $kategoriStat['Tinggi'][] = $kec;
            } elseif ($d['total_skor'] > 9) {
                $d['kategori'] = 'Sedang';
                $kategoriStat['Sedang'][] = $kec;
            } else {
                $d['kategori'] = 'Rendah';
                $kategoriStat['Rendah'][] = $kec;
            }
        }
        unset($d); // break reference

        return [
            'detail_kecamatan' => $dataGabungan,
            'kategori_stat' => $kategoriStat
        ];
    }
}
