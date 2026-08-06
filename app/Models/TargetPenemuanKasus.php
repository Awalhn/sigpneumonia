<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TargetPenemuanKasus extends Model
{
    protected $table = 'target_penemuan_kasuses';

    protected $fillable = [
        'tahun',
        'puskesmas_id',
        'target_penemuan',
    ];

    /**
     * Relasi Model: Target Penemuan Kasus milik 1 Puskesmas
     */
    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    /**
     * Logika Model: Mengambil pemetaan data target penemuan kasus per Puskesmas pada tahun tertentu.
     * Mengembalikan array key-value [puskesmas_id => target_penemuan].
     */
    public static function getTargetPenemuanMap($tahun)
    {
        // Query mengambil seluruh target penemuan kasus per puskesmas di tahun bersangkutan
        return self::where('tahun', $tahun)
            ->pluck('target_penemuan', 'puskesmas_id')
            ->toArray();
    }
}
