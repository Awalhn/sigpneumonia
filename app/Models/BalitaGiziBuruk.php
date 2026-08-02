<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BalitaGiziBuruk extends Model
{
    protected $table = 'balita_gizi_buruks';

    protected $fillable = [
        'tahun',
        'puskesmas_id',
        'jumlah_sasaran',
        'total_underweight',
        'persentase_underweight',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'persentase_underweight' => 'float',
    ];

    // ===== RELASI ELOQUENT =====

    /**
     * Relasi ke Model Puskesmas
     */
    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    // ===== LOGIKA MODEL: AGREGASI RATA-RATA PER KECAMATAN =====

    /**
     * Logika Model: Agregasi Persentase Balita Gizi Buruk (Underweight) per Kecamatan
     */
    public static function getAgregasiPerKecamatan($tahun = null)
    {
        $query = self::with('puskesmas');
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        $records = $query->get();

        $kecMap = [];
        foreach ($records as $rec) {
            if ($rec->puskesmas && $rec->puskesmas->kecamatan) {
                $kecName = $rec->puskesmas->kecamatan;
                if (!isset($kecMap[$kecName])) {
                    $kecMap[$kecName] = ['sum' => 0, 'count' => 0];
                }
                $kecMap[$kecName]['sum'] += $rec->persentase_underweight;
                $kecMap[$kecName]['count']++;
            }
        }

        $result = [];
        foreach ($kecMap as $kecName => $val) {
            $result[$kecName] = $val['count'] > 0 ? round($val['sum'] / $val['count'], 1) : 0;
        }

        return $result;
    }
}
