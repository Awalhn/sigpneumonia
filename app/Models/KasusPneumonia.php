<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasusPneumonia extends Model
{
    use HasFactory;

    protected $table = 'kasus_pneumonias';

    protected $fillable = [
        'tahun',
        'bulan',
        'puskesmas_id',
        'target_penemuan_kasus_pneumonia',
        'pneumonia_kurang_1_l',
        'pneumonia_kurang_1_p',
        'pneumonia_1_5_l',
        'pneumonia_1_5_p',
        'pneumonia_berat_kurang_1_l',
        'pneumonia_berat_kurang_1_p',
        'pneumonia_berat_1_5_l',
        'pneumonia_berat_1_5_p',
        'populasi_balita',
        'jumlah_kematian',
        'is_verified',
    ];

    // ===== RELASI ELOQUENT =====

    /**
     * Relasi ke Model Puskesmas (Setiap record milik 1 Puskesmas)
     */
    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    // ===== ACCESSOR HELPER (LOGIKA KALKULASI TOTAL INDIVIDUAL PER RECORD) =====

    /**
     * Accessor: Total seluruh kasus pneumonia pada record ini
     */
    public function getTotalPneumoniaAttribute()
    {
        return ($this->pneumonia_kurang_1_l ?? 0) +
               ($this->pneumonia_kurang_1_p ?? 0) +
               ($this->pneumonia_1_5_l ?? 0) +
               ($this->pneumonia_1_5_p ?? 0) +
               ($this->pneumonia_berat_kurang_1_l ?? 0) +
               ($this->pneumonia_berat_kurang_1_p ?? 0) +
               ($this->pneumonia_berat_1_5_l ?? 0) +
               ($this->pneumonia_berat_1_5_p ?? 0);
    }

    /**
     * Accessor: Total kasus Laki-Laki (usia <1 thn & 1-5 thn + varian berat)
     */
    public function getTotalLakiLakiAttribute()
    {
        return ($this->pneumonia_kurang_1_l ?? 0) + ($this->pneumonia_1_5_l ?? 0) +
               ($this->pneumonia_berat_kurang_1_l ?? 0) + ($this->pneumonia_berat_1_5_l ?? 0);
    }

    /**
     * Accessor: Total kasus Perempuan (usia <1 thn & 1-5 thn + varian berat)
     */
    public function getTotalPerempuanAttribute()
    {
        return ($this->pneumonia_kurang_1_p ?? 0) + ($this->pneumonia_1_5_p ?? 0) +
               ($this->pneumonia_berat_kurang_1_p ?? 0) + ($this->pneumonia_berat_1_5_p ?? 0);
    }

    /**
     * Accessor: Total kasus kelompok Usia <1 Tahun (Bayi)
     */
    public function getTotalBayiAttribute()
    {
        return ($this->pneumonia_kurang_1_l ?? 0) + ($this->pneumonia_kurang_1_p ?? 0) +
               ($this->pneumonia_berat_kurang_1_l ?? 0) + ($this->pneumonia_berat_kurang_1_p ?? 0);
    }

    /**
     * Accessor: Total kasus kelompok Usia 1-<5 Tahun (Balita)
     */
    public function getTotalBalitaAttribute()
    {
        return ($this->pneumonia_1_5_l ?? 0) + ($this->pneumonia_1_5_p ?? 0) +
               ($this->pneumonia_berat_1_5_l ?? 0) + ($this->pneumonia_berat_1_5_p ?? 0);
    }

    // ===== DOMAIN LOGIC / QUERY METHODS (LOGIKA AGREGASI DATABASE UNTUK SPASIAL & STATISTIK) =====

    /**
     * Logika Model: Menghitung Total Kasus Keseluruhan di Kabupaten Jember
     */
    public static function getTotalKasusKeseluruhan()
    {
        return self::selectRaw('SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as total')->value('total') ?? 0;
    }

    /**
     * Logika Model: Agregasi Query Kasus Pneumonia per Puskesmas
     * Menghitung total kasus, breakdown gender (L/P), dan breakdown usia (<1 Thn / 1-5 Thn) dari database.
     */
    public static function getAgregasiPerPuskesmas()
    {
        return self::with('puskesmas')
            ->selectRaw('puskesmas_id, 
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus,
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_1_5_l,0)) as kasus_l,
                SUM(COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus_p,
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0)) as kasus_bayi,
                SUM(COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus_balita,
                SUM(target_penemuan_kasus_pneumonia) as target, 
                SUM(populasi_balita) as populasi')
            ->groupBy('puskesmas_id')
            ->get();
    }

    /**
     * Logika Model: Agregasi Data Kasus & Indikator Kesehatan per Kecamatan
     * Menggabungkan & menjumlahkan secara akumulatif (+=) data beberapa Puskesmas
     * yang berada di bawah kecamatan yang sama untuk kebutuhan visualisasi spasial peta.
     */
    public static function getAgregasiPerKecamatan()
    {
        $kecamatan = [];
        $cakupan = [];

        try {
            // 1. Ambil data agregasi per Puskesmas dari database
            $kasusData = self::getAgregasiPerPuskesmas();

            // 2. Ambil data faktor risiko & imunisasi pendukung
            $idlData = ImunisasiDasarLengkap::with('puskesmas')->get()->keyBy('puskesmas_id');
            $pcvData = VaksinasiPcv::with('puskesmas')->get()->keyBy('puskesmas_id');
            $asiData = AsiEksklusif::with('puskesmas')->get()->keyBy('puskesmas_id');
            $giziData = BalitaGiziBuruk::with('puskesmas')->get()->keyBy('puskesmas_id');

            // 3. Akumulasi penjumlahan data per Kecamatan
            $kecMap = [];
            foreach ($kasusData as $kd) {
                if ($kd->puskesmas && $kd->puskesmas->kecamatan) {
                    $kecName = $kd->puskesmas->kecamatan;
                    $pkmId = $kd->puskesmas_id;

                    if (!isset($kecMap[$kecName])) {
                        $kecMap[$kecName] = [
                            'nama' => $kecName,
                            'kasus' => 0,
                            'kasus_l' => 0,
                            'kasus_p' => 0,
                            'kasus_bayi' => 0,
                            'kasus_balita' => 0,
                            'target' => 0,
                            'populasi' => 0,
                            'imunisasi_sum' => 0, 'imunisasi_count' => 0,
                            'pcv_sum' => 0, 'pcv_count' => 0,
                            'asi_sum' => 0, 'asi_count' => 0,
                            'gizi_sum' => 0, 'gizi_count' => 0,
                        ];
                    }

                    // Penjumlahan akumulatif per kecamatan (Puskesmas 1 + Puskesmas 2 + dst)
                    $kecMap[$kecName]['kasus'] += $kd->kasus;
                    $kecMap[$kecName]['kasus_l'] += $kd->kasus_l;
                    $kecMap[$kecName]['kasus_p'] += $kd->kasus_p;
                    $kecMap[$kecName]['kasus_bayi'] += $kd->kasus_bayi;
                    $kecMap[$kecName]['kasus_balita'] += $kd->kasus_balita;
                    $kecMap[$kecName]['target'] += $kd->target;
                    $kecMap[$kecName]['populasi'] += $kd->populasi;

                    if (isset($idlData[$pkmId])) {
                        $kecMap[$kecName]['imunisasi_sum'] += $idlData[$pkmId]->persentase_idl;
                        $kecMap[$kecName]['imunisasi_count']++;
                    }
                    if (isset($pcvData[$pkmId])) {
                        $kecMap[$kecName]['pcv_sum'] += $pcvData[$pkmId]->persentase_pcv;
                        $kecMap[$kecName]['pcv_count']++;
                    }
                    if (isset($asiData[$pkmId])) {
                        $kecMap[$kecName]['asi_sum'] += $asiData[$pkmId]->persentase_asi;
                        $kecMap[$kecName]['asi_count']++;
                    }
                    if (isset($giziData[$pkmId])) {
                        $kecMap[$kecName]['gizi_sum'] += $giziData[$pkmId]->persentase_underweight;
                        $kecMap[$kecName]['gizi_count']++;
                    }
                }
            }

            // 4. Perhitungan rata-rata & kalkulasi indikator akhir
            foreach ($kecMap as $kecName => $val) {
                $cakupanNilai = $val['target'] > 0 ? round(($val['kasus'] / $val['target']) * 100, 1) : 0;
                $irNilai = $val['populasi'] > 0 ? round(($val['kasus'] / $val['populasi']) * 1000, 1) : 0;

                $imunisasiVal = $val['imunisasi_count'] > 0 ? round($val['imunisasi_sum'] / $val['imunisasi_count'], 1) : 0;
                $pcvVal = $val['pcv_count'] > 0 ? round($val['pcv_sum'] / $val['pcv_count'], 1) : 0;
                $asiVal = $val['asi_count'] > 0 ? round($val['asi_sum'] / $val['asi_count'], 1) : 0;
                $giziVal = $val['gizi_count'] > 0 ? round($val['gizi_sum'] / $val['gizi_count'], 1) : 0;

                $kecamatan[] = [
                    'nama' => $kecName,
                    'kasus' => $val['kasus'],
                    'kasus_l' => $val['kasus_l'],
                    'kasus_p' => $val['kasus_p'],
                    'kasus_bayi' => $val['kasus_bayi'],
                    'kasus_balita' => $val['kasus_balita'],
                    'incidence_rate' => $irNilai,
                    'imunisasi' => $imunisasiVal,
                    'pcv' => $pcvVal,
                    'asi' => $asiVal,
                    'gizi_buruk' => $giziVal,
                    'has_data' => true,
                ];

                $cakupan[] = [
                    'nama' => $kecName,
                    'nilai' => $cakupanNilai,
                    'memenuhi_standar' => ($cakupanNilai >= 100),
                    'total_target' => $val['target'],
                    'has_data' => true,
                ];
            }
        } catch (\Exception $e) {}

        return [
            'kecamatan' => $kecamatan,
            'cakupan' => $cakupan,
        ];
    }
}
