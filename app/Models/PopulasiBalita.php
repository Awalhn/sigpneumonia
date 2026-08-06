<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopulasiBalita extends Model
{
    protected $table = 'populasi_balitas';

    protected $fillable = [
        'tahun',
        'puskesmas_id',
        'populasi_balita',
    ];

    /**
     * Relasi Model: Populasi Balita milik 1 Puskesmas
     */
    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    /**
     * Logika Model: Mengambil pemetaan data populasi balita per Puskesmas pada tahun tertentu.
     * Mengembalikan array key-value [puskesmas_id => populasi_balita].
     */
    public static function getPopulasiBalitaMap($tahun)
    {
        // // Query mengambil seluruh data populasi balita per puskesmas di tahun bersangkutan
        return self::where('tahun', $tahun)
            ->pluck('populasi_balita', 'puskesmas_id')
            ->toArray();
    }
}
