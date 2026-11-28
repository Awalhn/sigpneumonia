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
     * Logika Model: Mengambil tren kasus bulanan (Jan-Des) untuk tahun tertentu
     */
    public static function getTrenKasusBulanan($tahun, $verifiedOnly = true)
    {
        $query = self::selectRaw('
                bulan, 
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as total_kasus
            ')
            ->where('tahun', $tahun);
            
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }

        $data = $query->groupBy('bulan')
            ->get()
            ->keyBy('bulan');

        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[] = isset($data[$i]) ? (int) $data[$i]->total_kasus : 0;
        }

        return $result;
    }

    /**
     * Logika Model: Mengambil tren kasus gender (L & P) bulanan (Jan-Des) untuk tahun tertentu
     */
    public static function getTrenGenderBulanan($tahun, $verifiedOnly = true)
    {
        $query = self::selectRaw('
                bulan, 
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_1_5_l,0)) as total_l,
                SUM(COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_p,0)) as total_p
            ')
            ->where('tahun', $tahun);
            
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }

        $data = $query->groupBy('bulan')
            ->get()
            ->keyBy('bulan');

        $result = [
            'l' => [],
            'p' => []
        ];
        for ($i = 1; $i <= 12; $i++) {
            $result['l'][] = isset($data[$i]) ? (int) $data[$i]->total_l : 0;
            $result['p'][] = isset($data[$i]) ? (int) $data[$i]->total_p : 0;
        }

        return $result;
    }

    /**
     * Logika Model: Mengambil total kasus berdasarkan kelompok umur untuk tahun tertentu
     */
    public static function getTrenUmurTahunan($tahun, $verifiedOnly = true)
    {
        $query = self::selectRaw('
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0)) as kurang_1,
                SUM(COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as lebih_1
            ')
            ->where('tahun', $tahun);
            
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }

        $data = $query->first();

        return [
            'kurang_1' => $data ? (int) $data->kurang_1 : 0,
            'lebih_1' => $data ? (int) $data->lebih_1 : 0,
        ];
    }

    /**
     * Logika Model: Mengambil tren jumlah kematian pneumonia pada balita bulanan (Jan-Des)
     */
    public static function getTrenKematianBulanan($tahun, $verifiedOnly = true)
    {
        $query = self::selectRaw('
                bulan, 
                SUM(COALESCE(jumlah_kematian, 0)) as total_kematian
            ')
            ->where('tahun', $tahun);
            
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }

        $data = $query->groupBy('bulan')
            ->get()
            ->keyBy('bulan');

        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[] = isset($data[$i]) ? (int) $data[$i]->total_kematian : 0;
        }

        return $result;
    }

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
    public static function getTotalKasusKeseluruhan($tahun = null, $bulan = null, $verifiedOnly = true)
    {
        return self::when($tahun, function ($q, $tahun) {
                return $q->where('tahun', $tahun);
            })
            ->when($bulan, function ($q, $bulan) {
                return $q->where('bulan', $bulan);
            })
            ->when($verifiedOnly, function ($q) {
                return $q->where('is_verified', true);
            })
            ->selectRaw('SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as total')
            ->value('total') ?? 0;
    }

    /**
     * Logika Model: Agregasi Query Kasus Pneumonia per Puskesmas
     * Menghitung total kasus, breakdown gender (L/P), dan breakdown usia (<1 Thn / 1-5 Thn) dari database.
     * Dapat disaring berdasarkan parameter Tahun dan Bulan.
     */
    public static function getAgregasiPerPuskesmas($tahun = null, $bulan = null, $verifiedOnly = true)
    {
        $records = self::with('puskesmas')
            ->when($tahun, function ($q, $tahun) {
                return $q->where('tahun', $tahun);
            })
            ->when($bulan, function ($q, $bulan) {
                return $q->where('bulan', $bulan);
            })
            ->when($verifiedOnly, function ($q) {
                return $q->where('is_verified', true);
            })
            ->selectRaw('puskesmas_id, 
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus,
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_1_5_l,0)) as kasus_l,
                SUM(COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus_p,
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0)) as kasus_bayi,
                SUM(COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus_balita,
                SUM(target_penemuan_kasus_pneumonia) as sum_target,
                MAX(target_penemuan_kasus_pneumonia) as max_target,
                MAX(populasi_balita) as max_populasi,
                SUM(populasi_balita) as sum_populasi')
            ->groupBy('puskesmas_id')
            ->get();

        // Mengambil master data populasi balita & target penemuan jika tahun dipilih
        $populasiMasterMap = $tahun ? PopulasiBalita::getPopulasiBalitaMap($tahun) : [];
        $targetMasterMap = $tahun ? TargetPenemuanKasus::getTargetPenemuanMap($tahun) : [];

        foreach ($records as $item) {
            $pkmId = $item->puskesmas_id;
            
            // Populasi Balita: gunakan MAX dari input transaksi atau fallback ke Master Data
            $item->populasi = $item->max_populasi ?: ($populasiMasterMap[$pkmId] ?? 0);

            // Target Penemuan: karena nilai di tabel adalah target tahunan, gunakan MAX untuk tahunan
            if ($bulan) {
                // Jika filter bulan aktif, targetnya adalah target bulanan (tahunan / 12) atau nilai yang ada
                $item->target = $item->max_target ?: ($targetMasterMap[$pkmId] ? round($targetMasterMap[$pkmId] / 12) : 0);
            } else {
                // Jika tahunan, cukup gunakan MAX target tahunan
                $item->target = $item->max_target ?: ($targetMasterMap[$pkmId] ?? 0);
            }
        }

        return $records;
    }

    /**
     * Logika Model: Agregasi Data Kasus Pneumonia & Cakupan Penemuan per Kecamatan
     * Menggabungkan & menjumlahkan secara akumulatif (+=) data beberapa Puskesmas
     * yang berada di bawah kecamatan yang sama. Dapat disaring berdasarkan Tahun dan Bulan.
     */
    public static function getAgregasiPerKecamatan($tahun = null, $bulan = null, $verifiedOnly = true)
    {
        $kecamatan = [];
        $cakupan = [];

        try {
            // 1. Ambil data agregasi per Puskesmas milik KasusPneumonia (sesuai filter tahun & bulan)
            $kasusData = self::getAgregasiPerPuskesmas($tahun, $bulan, $verifiedOnly);

            // 2. Akumulasi penjumlahan data Kasus Pneumonia per Kecamatan
            $kecMap = [];
            
            // Inisialisasi semua kecamatan dari master Puskesmas agar tidak ada daerah kosong pada peta
            $semuaKecamatan = Puskesmas::select('kecamatan')->distinct()->pluck('kecamatan');
            foreach ($semuaKecamatan as $kecName) {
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

            // Ambil standar target penemuan dari Master Data IndikatorTahunan untuk tahun terkait
            $standarTarget = IndikatorTahunan::getStandarTahun($tahun);

            // 3. Kalkulasi indikator akhir (Cakupan % dan Incidence Rate)
            foreach ($kecMap as $kecName => $val) {
                // Wilayah dianggap memiliki data jika total kasus > 0 (sudah ada input kasus nyata)
                $hasInputData = ($val['kasus'] > 0);
                $cakupanNilai = ($val['target'] > 0 && $hasInputData) ? round(($val['kasus'] / $val['target']) * 100, 1) : 0;
                $irNilai = ($val['populasi'] > 0 && $hasInputData) ? round(($val['kasus'] / $val['populasi']) * 1000, 1) : 0;

                $kecamatan[$kecName] = [
                    'nama' => $kecName,
                    'kasus' => $val['kasus'],
                    'kasus_l' => $val['kasus_l'],
                    'kasus_p' => $val['kasus_p'],
                    'kasus_bayi' => $val['kasus_bayi'],
                    'kasus_balita' => $val['kasus_balita'],
                    'populasi' => $val['populasi'],
                    'incidence_rate' => $irNilai,
                    'has_data' => $hasInputData,
                ];

                $cakupan[$kecName] = [
                    'nama' => $kecName,
                    'nilai' => $cakupanNilai,
                    'standar_target' => $standarTarget,
                    'memenuhi_standar' => ($val['target'] > 0 && $hasInputData && $cakupanNilai >= $standarTarget),
                    'total_target' => $val['target'],
                    'total_kasus' => $val['kasus'],
                    'has_data' => $hasInputData,
                ];
            }
        } catch (\Exception $e) {}

        return [
            'kecamatan' => $kecamatan,
            'cakupan' => $cakupan,
            'standar_target' => $standarTarget ?? 100.0,
        ];
    }

    /**
     * Logika Model: Agregasi Rekapan Tahunan per Puskesmas (Seluruh 12 Bulan dalam 1 Tahun)
     * Menjumlahkan akumulasi seluruh bulan (Januari - Desember) untuk setiap indikator Puskesmas.
     */
    public static function getRekapanTahunanPerPuskesmas($tahun, $bulan = null, $kecamatan = null, $puskesmas_id = null, $verifiedOnly = true)
    {
        // Memuat daftar Puskesmas yang diurutkan berdasarkan kecamatan dan nama puskesmas
        $queryPuskesmas = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc');
        if ($kecamatan) {
            $queryPuskesmas->where('kecamatan', $kecamatan);
        }
        if ($puskesmas_id) {
            $queryPuskesmas->where('id', $puskesmas_id);
        }
        $puskesmasList = $queryPuskesmas->get();

        // Mengambil record KasusPneumonia pada tahun (dan bulan) yang disaring
        $queryRecords = self::where('tahun', $tahun);
        if ($bulan) {
            $queryRecords->where('bulan', $bulan);
        }
        if ($verifiedOnly) {
            $queryRecords->where('is_verified', true);
        }
        $records = $queryRecords->get()->groupBy('puskesmas_id');

        // Memuat acuan populasi balita & target penemuan master data per puskesmas
        $populasiMasterMap = PopulasiBalita::getPopulasiBalitaMap($tahun);
        $targetMasterMap = TargetPenemuanKasus::getTargetPenemuanMap($tahun);

        $rekapan = [];

        foreach ($puskesmasList as $pkm) {
            $pkmRecords = $records->get($pkm->id, collect());

            // Menghitung akumulasi SUM untuk seluruh kolom data 12 bulan (atau fallback ke master data jika kosong)
            // Khusus Target Penemuan dan Populasi, gunakan MAX karena nilainya adalah data master tahunan yang disimpan berulang
            if ($bulan) {
                $target = $pkmRecords->max('target_penemuan_kasus_pneumonia') ?: (isset($targetMasterMap[$pkm->id]) ? round($targetMasterMap[$pkm->id] / 12) : 0);
            } else {
                $target = $pkmRecords->max('target_penemuan_kasus_pneumonia') ?: ($targetMasterMap[$pkm->id] ?? 0);
            }
            $populasi = $pkmRecords->max('populasi_balita') ?: ($populasiMasterMap[$pkm->id] ?? 0);
            
            $p_kurang_1_l = $pkmRecords->sum('pneumonia_kurang_1_l');
            $p_kurang_1_p = $pkmRecords->sum('pneumonia_kurang_1_p');
            $p_1_5_l = $pkmRecords->sum('pneumonia_1_5_l');
            $p_1_5_p = $pkmRecords->sum('pneumonia_1_5_p');

            $pb_kurang_1_l = $pkmRecords->sum('pneumonia_berat_kurang_1_l');
            $pb_kurang_1_p = $pkmRecords->sum('pneumonia_berat_kurang_1_p');
            $pb_1_5_l = $pkmRecords->sum('pneumonia_berat_1_5_l');
            $pb_1_5_p = $pkmRecords->sum('pneumonia_berat_1_5_p');

            $kematian = $pkmRecords->sum('jumlah_kematian');

            // Kalkulasi subtotal per kelompok usia & gender
            $sub_kurang_1_l = $p_kurang_1_l + $pb_kurang_1_l;
            $sub_kurang_1_p = $p_kurang_1_p + $pb_kurang_1_p;
            $sub_1_5_l = $p_1_5_l + $pb_1_5_l;
            $sub_1_5_p = $p_1_5_p + $pb_1_5_p;

            $subtotal_l = $sub_kurang_1_l + $sub_1_5_l;
            $subtotal_p = $sub_kurang_1_p + $sub_1_5_p;

            $totalKasus = $subtotal_l + $subtotal_p;

            // Kalkulasi Indikator Derivatif (Incidence Rate & Cakupan Penemuan SPM)
            $ir = $populasi > 0 ? round(($totalKasus / $populasi) * 1000, 1) : 0;
            $cakupan = $target > 0 ? round(($totalKasus / $target) * 100, 1) : 0;

            $rekapan[] = [
                'puskesmas' => $pkm,
                'target' => $target,
                'populasi' => $populasi,
                'p_kurang_1_l' => $p_kurang_1_l,
                'p_kurang_1_p' => $p_kurang_1_p,
                'p_1_5_l' => $p_1_5_l,
                'p_1_5_p' => $p_1_5_p,
                'pb_kurang_1_l' => $pb_kurang_1_l,
                'pb_kurang_1_p' => $pb_kurang_1_p,
                'pb_1_5_l' => $pb_1_5_l,
                'pb_1_5_p' => $pb_1_5_p,
                'sub_kurang_1_l' => $sub_kurang_1_l,
                'sub_kurang_1_p' => $sub_kurang_1_p,
                'sub_1_5_l' => $sub_1_5_l,
                'sub_1_5_p' => $sub_1_5_p,
                'subtotal_l' => $subtotal_l,
                'subtotal_p' => $subtotal_p,
                'total_kasus' => $totalKasus,
                'kematian' => $kematian,
                'incidence_rate' => $ir,
                'cakupan' => $cakupan,
            ];
        }

        return $rekapan;
    }

    /**
     * Logika Model: Agregasi Rekapan Tahunan Per Kecamatan
     */
    public static function getRekapanTahunanPerKecamatan($tahun, $bulan = null, $verifiedOnly = true)
    {
        // Ambil rekapan per puskesmas
        $rekapanPuskesmas = self::getRekapanTahunanPerPuskesmas($tahun, $bulan, null, null, $verifiedOnly);
        
        $rekapanKecamatan = [];

        foreach ($rekapanPuskesmas as $rekapan) {
            $kecamatan = $rekapan['puskesmas']->kecamatan;
            
            if (!isset($rekapanKecamatan[$kecamatan])) {
                $rekapanKecamatan[$kecamatan] = [
                    'kecamatan' => $kecamatan,
                    'target' => 0,
                    'populasi' => 0,
                    'p_kurang_1_l' => 0,
                    'p_kurang_1_p' => 0,
                    'p_1_5_l' => 0,
                    'p_1_5_p' => 0,
                    'pb_kurang_1_l' => 0,
                    'pb_kurang_1_p' => 0,
                    'pb_1_5_l' => 0,
                    'pb_1_5_p' => 0,
                    'sub_kurang_1_l' => 0,
                    'sub_kurang_1_p' => 0,
                    'sub_1_5_l' => 0,
                    'sub_1_5_p' => 0,
                    'subtotal_l' => 0,
                    'subtotal_p' => 0,
                    'total_kasus' => 0,
                    'kematian' => 0,
                ];
            }

            // Akumulasi sum
            $rekapanKecamatan[$kecamatan]['target'] += $rekapan['target'];
            $rekapanKecamatan[$kecamatan]['populasi'] += $rekapan['populasi'];
            $rekapanKecamatan[$kecamatan]['p_kurang_1_l'] += $rekapan['p_kurang_1_l'];
            $rekapanKecamatan[$kecamatan]['p_kurang_1_p'] += $rekapan['p_kurang_1_p'];
            $rekapanKecamatan[$kecamatan]['p_1_5_l'] += $rekapan['p_1_5_l'];
            $rekapanKecamatan[$kecamatan]['p_1_5_p'] += $rekapan['p_1_5_p'];
            $rekapanKecamatan[$kecamatan]['pb_kurang_1_l'] += $rekapan['pb_kurang_1_l'];
            $rekapanKecamatan[$kecamatan]['pb_kurang_1_p'] += $rekapan['pb_kurang_1_p'];
            $rekapanKecamatan[$kecamatan]['pb_1_5_l'] += $rekapan['pb_1_5_l'];
            $rekapanKecamatan[$kecamatan]['pb_1_5_p'] += $rekapan['pb_1_5_p'];
            $rekapanKecamatan[$kecamatan]['sub_kurang_1_l'] += $rekapan['sub_kurang_1_l'];
            $rekapanKecamatan[$kecamatan]['sub_kurang_1_p'] += $rekapan['sub_kurang_1_p'];
            $rekapanKecamatan[$kecamatan]['sub_1_5_l'] += $rekapan['sub_1_5_l'];
            $rekapanKecamatan[$kecamatan]['sub_1_5_p'] += $rekapan['sub_1_5_p'];
            $rekapanKecamatan[$kecamatan]['subtotal_l'] += $rekapan['subtotal_l'];
            $rekapanKecamatan[$kecamatan]['subtotal_p'] += $rekapan['subtotal_p'];
            $rekapanKecamatan[$kecamatan]['total_kasus'] += $rekapan['total_kasus'];
            $rekapanKecamatan[$kecamatan]['kematian'] += $rekapan['kematian'];
        }

        // Kalkulasi ulang IR dan Cakupan per Kecamatan
        foreach ($rekapanKecamatan as &$rekapan) {
            $populasi = $rekapan['populasi'];
            $target = $rekapan['target'];
            $totalKasus = $rekapan['total_kasus'];
            
            $rekapan['incidence_rate'] = $populasi > 0 ? round(($totalKasus / $populasi) * 1000, 1) : 0;
            $rekapan['cakupan'] = $target > 0 ? round(($totalKasus / $target) * 100, 1) : 0;
        }

        // Return array re-indexed
        return array_values($rekapanKecamatan);
    }

    /**
     * Logika Model: Agregasi Rekapan Tahunan atau Bulanan untuk 1 Puskesmas Spesifik
     */
    public static function getRekapanTahunanPuskesmasId($tahun, $puskesmasId, $verifiedOnly = true, $bulan = null)
    {
        $pkm = Puskesmas::find($puskesmasId);
        if (!$pkm) return null;

        // Filter query berdasarkan tahun, puskesmas, dan opsional bulan tertentu
        $query = self::where('tahun', $tahun)
            ->where('puskesmas_id', $puskesmasId);

        if ($bulan !== null) {
            $query->where('bulan', $bulan);
        }
            
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }
        $pkmRecords = $query->get();

        // Memuat acuan populasi balita & target penemuan master data untuk puskesmas ini
        $populasiMaster = PopulasiBalita::where('tahun', $tahun)->where('puskesmas_id', $puskesmasId)->value('populasi_balita') ?? 0;
        $targetMaster = TargetPenemuanKasus::where('tahun', $tahun)->where('puskesmas_id', $puskesmasId)->value('target_penemuan') ?? 0;

        // Menghitung akumulasi SUM untuk seluruh kolom data 12 bulan (atau fallback ke master data jika kosong)
        // Khusus Target Penemuan dan Populasi, gunakan MAX karena nilainya adalah data master tahunan
        $target = $pkmRecords->max('target_penemuan_kasus_pneumonia') ?: $targetMaster;
        $populasi = $pkmRecords->max('populasi_balita') ?: $populasiMaster;
        
        $p_kurang_1_l = $pkmRecords->sum('pneumonia_kurang_1_l');
        $p_kurang_1_p = $pkmRecords->sum('pneumonia_kurang_1_p');
        $p_1_5_l = $pkmRecords->sum('pneumonia_1_5_l');
        $p_1_5_p = $pkmRecords->sum('pneumonia_1_5_p');

        $pb_kurang_1_l = $pkmRecords->sum('pneumonia_berat_kurang_1_l');
        $pb_kurang_1_p = $pkmRecords->sum('pneumonia_berat_kurang_1_p');
        $pb_1_5_l = $pkmRecords->sum('pneumonia_berat_1_5_l');
        $pb_1_5_p = $pkmRecords->sum('pneumonia_berat_1_5_p');

        $kematian = $pkmRecords->sum('jumlah_kematian');

        // Kalkulasi subtotal per kelompok usia & gender
        $sub_kurang_1_l = $p_kurang_1_l + $pb_kurang_1_l;
        $sub_kurang_1_p = $p_kurang_1_p + $pb_kurang_1_p;
        $sub_1_5_l = $p_1_5_l + $pb_1_5_l;
        $sub_1_5_p = $p_1_5_p + $pb_1_5_p;

        $subtotal_l = $sub_kurang_1_l + $sub_1_5_l;
        $subtotal_p = $sub_kurang_1_p + $sub_1_5_p;

        $totalKasus = $subtotal_l + $subtotal_p;

        // Kalkulasi Indikator Derivatif (Incidence Rate & Cakupan Penemuan SPM)
        $ir = $populasi > 0 ? round(($totalKasus / $populasi) * 1000, 1) : 0;
        $cakupan = $target > 0 ? round(($totalKasus / $target) * 100, 1) : 0;

        return [
            'puskesmas' => $pkm,
            'target' => $target,
            'populasi' => $populasi,
            'p_kurang_1_l' => $p_kurang_1_l,
            'p_kurang_1_p' => $p_kurang_1_p,
            'p_1_5_l' => $p_1_5_l,
            'p_1_5_p' => $p_1_5_p,
            'pb_kurang_1_l' => $pb_kurang_1_l,
            'pb_kurang_1_p' => $pb_kurang_1_p,
            'pb_1_5_l' => $pb_1_5_l,
            'pb_1_5_p' => $pb_1_5_p,
            'sub_kurang_1_l' => $sub_kurang_1_l,
            'sub_kurang_1_p' => $sub_kurang_1_p,
            'sub_1_5_l' => $sub_1_5_l,
            'sub_1_5_p' => $sub_1_5_p,
            'subtotal_l' => $subtotal_l,
            'subtotal_p' => $subtotal_p,
            'total_kasus' => $totalKasus,
            'kematian' => $kematian,
            'incidence_rate' => $ir,
            'cakupan' => $cakupan,
        ];
    }

    /**
     * Logika Model: Mengambil rangkuman data grafik utama yang digunakan bersama oleh Beranda & Laporan
     */
    public static function getGrafikDataUtama($tahun, $verifiedOnly = true)
    {
        $trenBulanan = self::getTrenKasusBulanan($tahun, $verifiedOnly);
        $trenGenderBulanan = self::getTrenGenderBulanan($tahun, $verifiedOnly);
        $trenKematian = self::getTrenKematianBulanan($tahun, $verifiedOnly);
        $trenUmurTahunan = self::getTrenUmurTahunan($tahun, $verifiedOnly);

        $rekapanPuskesmas = self::getRekapanTahunanPerPuskesmas($tahun, null, null, null, $verifiedOnly);
        $labelsCakupan = [];
        $valuesCakupan = [];
        $valuesLaki = [];
        $valuesPerempuan = [];
        $kecamatanCakupan = [];
        $valuesIrPuskesmas = [];

        foreach ($rekapanPuskesmas as $rekapan) {
            $nama = str_replace(['Puskesmas ', 'Puskesmas'], '', $rekapan['puskesmas']->nama_puskesmas);
            $labelsCakupan[] = trim($nama);
            $kecamatanCakupan[] = $rekapan['puskesmas']->kecamatan;
            $valuesCakupan[] = $rekapan['cakupan'];
            $valuesLaki[] = $rekapan['subtotal_l'];
            $valuesPerempuan[] = $rekapan['subtotal_p'];
            $valuesIrPuskesmas[] = $rekapan['incidence_rate'] ?? 0;
        }
        $standarTarget = \App\Models\IndikatorTahunan::getStandarTahun($tahun);

        $rekapanKecamatan = self::getRekapanTahunanPerKecamatan($tahun, null, $verifiedOnly);
        $labelsKecamatan = [];
        $valuesCakupanKec = [];
        $valuesLakiKec = [];
        $valuesPerempuanKec = [];
        $valuesIrKecamatan = [];

        foreach ($rekapanKecamatan as $rekapan) {
            $labelsKecamatan[] = $rekapan['kecamatan'];
            $valuesCakupanKec[] = $rekapan['cakupan'];
            $valuesLakiKec[] = $rekapan['subtotal_l'];
            $valuesPerempuanKec[] = $rekapan['subtotal_p'];
            $valuesIrKecamatan[] = $rekapan['incidence_rate'] ?? 0;
        }

        return [
            'tren_cakupan' => [
                'labels' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'],
                'values' => $trenBulanan,
            ],
            'tren_gender_bulanan' => [
                'labels' => ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'],
                'values_l' => $trenGenderBulanan['l'],
                'values_p' => $trenGenderBulanan['p'],
            ],
            'cakupan_puskesmas' => [
                'labels' => $labelsCakupan,
                'kecamatan' => $kecamatanCakupan,
                'values' => $valuesCakupan,
                'standar' => $standarTarget,
            ],
            'cakupan_kecamatan' => [
                'labels' => $labelsKecamatan,
                'values' => $valuesCakupanKec,
                'standar' => $standarTarget,
            ],
            'kasus_gender' => [
                'labels' => $labelsCakupan,
                'values_l' => $valuesLaki,
                'values_p' => $valuesPerempuan,
            ],
            'kasus_gender_kecamatan' => [
                'labels' => $labelsKecamatan,
                'values_l' => $valuesLakiKec,
                'values_p' => $valuesPerempuanKec,
            ],
            'kasus_umur' => [
                'labels' => ['Bayi < 1 Tahun', 'Balita 1 - 5 Tahun'],
                'values' => [$trenUmurTahunan['kurang_1'], $trenUmurTahunan['lebih_1']]
            ],
            'tren_kematian' => [
                'labels' => ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'],
                'values' => $trenKematian
            ],
            'incidence_rate_puskesmas' => $valuesIrPuskesmas,
            'incidence_rate_kecamatan' => $valuesIrKecamatan,
        ];
    }

    /**
     * Logika Model: Menghitung statistik beranda (total kasus, target, populasi, cakupan, IR)
     */
    public static function getStatistikBeranda($tahun, $verifiedOnly = true)
    {
        $totalKasusCount = self::getTotalKasusKeseluruhan($tahun, null, $verifiedOnly);
        $totalTarget = \App\Models\TargetPenemuanKasus::where('tahun', $tahun)->sum('target_penemuan') ?? 0;
        $totalPopulasi = \App\Models\PopulasiBalita::where('tahun', $tahun)->sum('populasi_balita') ?? 0;

        $cakupanVal = ($totalTarget > 0) ? round(($totalKasusCount / $totalTarget) * 100, 1) . '%' : '0%';
        $irVal = ($totalPopulasi > 0) ? (string)round(($totalKasusCount / $totalPopulasi) * 1000, 1) : '0';

        return [
            'total_kasus' => $totalKasusCount,
            'total_target' => $totalTarget,
            'total_populasi' => $totalPopulasi,
            'cakupan_persen_str' => $cakupanVal,
            'incidence_rate_str' => $irVal,
            'cakupan_persen_val' => ($totalTarget > 0) ? round(($totalKasusCount / $totalTarget) * 100, 1) : 0,
        ];
    }

    /**
     * Logika Model: Menghitung jumlah bulan yang lengkap (semua puskesmas terisi) dalam 1 tahun.
     */
    public static function getCompleteMonthsCountDinkes($tahun, $totalPuskesmas)
    {
        if ($totalPuskesmas == 0) return 0;

        $filledMonths = self::selectRaw('bulan, COUNT(DISTINCT puskesmas_id) as pkm_count')
            ->where('tahun', $tahun)
            ->where(function($q) {
                $q->whereNotNull('pneumonia_kurang_1_l')
                  ->orWhereNotNull('pneumonia_kurang_1_p')
                  ->orWhereNotNull('pneumonia_1_5_l')
                  ->orWhereNotNull('pneumonia_1_5_p')
                  ->orWhereNotNull('pneumonia_berat_kurang_1_l')
                  ->orWhereNotNull('pneumonia_berat_kurang_1_p')
                  ->orWhereNotNull('pneumonia_berat_1_5_l')
                  ->orWhereNotNull('pneumonia_berat_1_5_p')
                  ->orWhereNotNull('jumlah_kematian');
            })
            ->groupBy('bulan')
            ->get();

        $completeMonthsCount = 0;
        foreach ($filledMonths as $fm) {
            if ($fm->pkm_count >= $totalPuskesmas) {
                $completeMonthsCount++;
            }
        }
        return $completeMonthsCount;
    }

    /**
     * Logika Model: Menghitung jumlah bulan yang lengkap untuk 1 puskesmas dalam 1 tahun.
     */
    public static function getCompleteMonthsCountPuskesmas($tahun, $puskesmasId)
    {
        if (!$puskesmasId) return 0;

        return self::where('tahun', $tahun)
            ->where('puskesmas_id', $puskesmasId)
            ->where(function($q) {
                $q->whereNotNull('pneumonia_kurang_1_l')
                  ->orWhereNotNull('pneumonia_kurang_1_p')
                  ->orWhereNotNull('pneumonia_1_5_l')
                  ->orWhereNotNull('pneumonia_1_5_p')
                  ->orWhereNotNull('pneumonia_berat_kurang_1_l')
                  ->orWhereNotNull('pneumonia_berat_kurang_1_p')
                  ->orWhereNotNull('pneumonia_berat_1_5_l')
                  ->orWhereNotNull('pneumonia_berat_1_5_p')
                  ->orWhereNotNull('jumlah_kematian');
            })
            ->distinct('bulan')
            ->count('bulan');
    }
}
