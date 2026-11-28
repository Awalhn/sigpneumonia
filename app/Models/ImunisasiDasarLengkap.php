<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImunisasiDasarLengkap extends Model
{
    protected $table = 'imunisasi_dasar_lengkaps';

    protected $fillable = [
        'tahun',
        'puskesmas_id',
        'surviving_infant',
        'total_capaian',
        'persentase_idl',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'persentase_idl' => 'float',
    ];

    // ===== RELASI ELOQUENT =====

    /**
     * Relasi ke Model Puskesmas
     */
    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    // ===== LOGIKA MODEL: AGREGASI PER KECAMATAN (WEIGHTED AVERAGE) =====

    /**
     * Logika Model: Agregasi Persentase Imunisasi Dasar Lengkap per Kecamatan
     * Menghitung persentase berbobot berdasarkan Total Capaian dibagi Total Sasaran (Surviving Infant)
     * akumulatif seluruh puskesmas di bawah kecamatan yang sama (selaras dengan Excel & QGIS).
     */
    public static function getAgregasiPerKecamatan($tahun = null, $verifiedOnly = true)
    {
        // 1. Ambil data record IDL sesuai filter tahun
        $query = self::with('puskesmas');
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }
        $records = $query->get();

        // 2. Akumulasi penjumlahan total sasaran & total capaian per kecamatan
        $kecMap = [];
        foreach ($records as $rec) {
            if ($rec->puskesmas && $rec->puskesmas->kecamatan) {
                $kecName = $rec->puskesmas->kecamatan;
                if (!isset($kecMap[$kecName])) {
                    $kecMap[$kecName] = [
                        'sasaran' => 0,
                        'capaian' => 0,
                        'fallback_sum' => 0,
                        'count' => 0,
                    ];
                }
                $kecMap[$kecName]['sasaran'] += ($rec->surviving_infant ?? 0);
                $kecMap[$kecName]['capaian'] += ($rec->total_capaian ?? 0);
                $kecMap[$kecName]['fallback_sum'] += ($rec->persentase_idl ?? 0);
                $kecMap[$kecName]['count']++;
            }
        }

        // 3. Hitung persentase berbobot per kecamatan: (Total Capaian / Total Sasaran) * 100
        $result = [];
        foreach ($kecMap as $kecName => $val) {
            if ($val['sasaran'] > 0) {
                // Rumus Utama: Total Capaian / Total Sasaran * 100 (Contoh: Balung 1.050 / 1.245 * 100 = 84.34%)
                $result[$kecName] = round(($val['capaian'] / $val['sasaran']) * 100, 2);
            } elseif ($val['count'] > 0) {
                // Fallback jika data sasaran kosong: Rata-rata persentase
                $result[$kecName] = round($val['fallback_sum'] / $val['count'], 2);
            } else {
                $result[$kecName] = 0;
            }
        }

        return $result;
    }

    public static function getAgregasiDetailPerKecamatan($tahun = null, $verifiedOnly = true)
    {
        $query = self::with('puskesmas');
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }
        $records = $query->get();

        $kecMap = [];
        foreach ($records as $rec) {
            if ($rec->puskesmas && $rec->puskesmas->kecamatan) {
                $kecName = $rec->puskesmas->kecamatan;
                if (!isset($kecMap[$kecName])) {
                    $kecMap[$kecName] = [
                        'sasaran' => 0,
                        'capaian' => 0,
                        'fallback_sum' => 0,
                        'count' => 0,
                    ];
                }
                $kecMap[$kecName]['sasaran'] += ($rec->surviving_infant ?? 0);
                $kecMap[$kecName]['capaian'] += ($rec->total_capaian ?? 0);
                $kecMap[$kecName]['fallback_sum'] += ($rec->persentase_idl ?? 0);
                $kecMap[$kecName]['count']++;
            }
        }

        $result = [];
        foreach ($kecMap as $kecName => $val) {
            if ($val['sasaran'] > 0) {
                $persentase = round(($val['capaian'] / $val['sasaran']) * 100, 2);
            } elseif ($val['count'] > 0) {
                $persentase = round($val['fallback_sum'] / $val['count'], 2);
            } else {
                $persentase = 0;
            }
            
            $result[$kecName] = [
                'sasaran' => $val['sasaran'],
                'capaian' => $val['capaian'],
                'persentase' => $persentase
            ];
        }

        return $result;
    }

    /**
     * Logika Model: Menghitung nilai rata-rata persentase tahunan untuk ditampilkan di Beranda
     */
    public static function getRataRataTahunan($tahun, $verifiedOnly = true)
    {
        $query = self::where('tahun', $tahun);
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }
        $avg = $query->avg('persentase_idl');
        if ($avg !== null && $avg > 0) {
            return round($avg, 1) . '%';
        }
        return '0%';
    }

    /**
     * Logika Model: Agregasi Persentase Imunisasi Dasar Lengkap per Puskesmas
     */
    public static function getAgregasiPerPuskesmas($tahun = null, $verifiedOnly = true)
    {
        $query = self::query();
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }

        return $query->get()->groupBy('puskesmas_id')->map(function($items) {
            $capaian = $items->sum('total_capaian');
            $sasaran = $items->sum('surviving_infant');
            return $sasaran > 0 ? round(($capaian / $sasaran) * 100, 2) : round($items->avg('persentase_idl'), 2);
        });
    }
    public static function getAgregasiDetailPerPuskesmas($tahun = null, $verifiedOnly = true)
    {
        $query = self::query();
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        if ($verifiedOnly) {
            $query->where('is_verified', true);
        }

        return $query->get()->groupBy('puskesmas_id')->map(function($items) {
            $capaian = $items->sum('total_capaian');
            $sasaran = $items->sum('surviving_infant');
            $persentase = $sasaran > 0 ? round(($capaian / $sasaran) * 100, 2) : round($items->avg('persentase_idl'), 2);
            return [
                'sasaran' => $sasaran,
                'capaian' => $capaian,
                'persentase' => $persentase
            ];
        });
    }

    /**
     * Logika Model: Mengambil data rekapan (Read-Only) Imunisasi Dasar Lengkap untuk 1 Puskesmas pada tahun tertentu
     */
    public static function getRekapanPuskesmasId($tahun, $puskesmasId)
    {
        $pkm = Puskesmas::find($puskesmasId);
        if (!$pkm) return null;

        // Ambil record data IDL untuk puskesmas dan tahun terkait
        $record = self::where('tahun', $tahun)
            ->where('puskesmas_id', $puskesmasId)
            ->first();

        $sasaran = $record?->surviving_infant ?? 0;
        $capaian = $record?->total_capaian ?? 0;
        // Hitung persentase IDL jika sasaran > 0 atau gunakan nilai yang tersimpan
        $persentase = ($sasaran > 0)
            ? round(($capaian / $sasaran) * 100, 2)
            : ($record?->persentase_idl ?? 0);

        return [
            'puskesmas' => $pkm,
            'sasaran' => $sasaran,
            'capaian' => $capaian,
            'persentase' => $persentase,
            'is_verified' => (bool) ($record?->is_verified ?? false),
            'has_data' => ($record && ($record->surviving_infant !== null || $record->total_capaian !== null)),
            'label_sasaran' => 'Surviving Infant (Sasaran)',
            'label_capaian' => 'Total Capaian Imunisasi Dasar Lengkap',
            'label_persentase' => 'Persentase IDL (%)',
        ];
    }
}
