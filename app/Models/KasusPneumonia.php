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
     * Logika Model: Mengambil daftar tahun unik yang memiliki data di database secara otomatis
     */
    public static function getDaftarTahun()
    {
        return self::select('tahun')
            ->whereNotNull('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');
    }

    /**
     * Logika Model: Menghitung Total Kasus Keseluruhan di Kabupaten Jember
     */
    public static function getTotalKasusKeseluruhan($tahun = null, $bulan = null)
    {
        return self::when($tahun, function ($q, $tahun) {
                return $q->where('tahun', $tahun);
            })
            ->when($bulan, function ($q, $bulan) {
                return $q->where('bulan', $bulan);
            })
            ->selectRaw('SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as total')
            ->value('total') ?? 0;
    }

    /**
     * Logika Model: Agregasi Query Kasus Pneumonia per Puskesmas
     * Menghitung total kasus, breakdown gender (L/P), dan breakdown usia (<1 Thn / 1-5 Thn) dari database.
     * Dapat disaring berdasarkan parameter Tahun dan Bulan.
     */
    public static function getAgregasiPerPuskesmas($tahun = null, $bulan = null)
    {
        return self::with('puskesmas')
            ->when($tahun, function ($q, $tahun) {
                return $q->where('tahun', $tahun);
            })
            ->when($bulan, function ($q, $bulan) {
                return $q->where('bulan', $bulan);
            })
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
     * Logika Model: Agregasi Data Kasus Pneumonia & Cakupan Penemuan per Kecamatan
     * Menggabungkan & menjumlahkan secara akumulatif (+=) data beberapa Puskesmas
     * yang berada di bawah kecamatan yang sama. Dapat disaring berdasarkan Tahun dan Bulan.
     */
    public static function getAgregasiPerKecamatan($tahun = null, $bulan = null)
    {
        $kecamatan = [];
        $cakupan = [];

        try {
            // 1. Ambil data agregasi per Puskesmas milik KasusPneumonia (sesuai filter tahun & bulan)
            $kasusData = self::getAgregasiPerPuskesmas($tahun, $bulan);

            // 2. Akumulasi penjumlahan data Kasus Pneumonia per Kecamatan
            $kecMap = [];
            foreach ($kasusData as $kd) {
                if ($kd->puskesmas && $kd->puskesmas->kecamatan) {
                    $kecName = $kd->puskesmas->kecamatan;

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
                        ];
                    }

                    // Penjumlahan akumulatif per kecamatan
                    $kecMap[$kecName]['kasus'] += $kd->kasus;
                    $kecMap[$kecName]['kasus_l'] += $kd->kasus_l;
                    $kecMap[$kecName]['kasus_p'] += $kd->kasus_p;
                    $kecMap[$kecName]['kasus_bayi'] += $kd->kasus_bayi;
                    $kecMap[$kecName]['kasus_balita'] += $kd->kasus_balita;
                    $kecMap[$kecName]['target'] += $kd->target;
                    $kecMap[$kecName]['populasi'] += $kd->populasi;
                }
            }

            // 3. Kalkulasi indikator akhir (Cakupan % dan Incidence Rate)
            foreach ($kecMap as $kecName => $val) {
                $cakupanNilai = $val['target'] > 0 ? round(($val['kasus'] / $val['target']) * 100, 1) : 0;
                $irNilai = $val['populasi'] > 0 ? round(($val['kasus'] / $val['populasi']) * 1000, 1) : 0;

                $kecamatan[$kecName] = [
                    'nama' => $kecName,
                    'kasus' => $val['kasus'],
                    'kasus_l' => $val['kasus_l'],
                    'kasus_p' => $val['kasus_p'],
                    'kasus_bayi' => $val['kasus_bayi'],
                    'kasus_balita' => $val['kasus_balita'],
                    'incidence_rate' => $irNilai,
                    'has_data' => true,
                ];

                $cakupan[$kecName] = [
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
