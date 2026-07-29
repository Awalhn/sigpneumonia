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

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }
}
