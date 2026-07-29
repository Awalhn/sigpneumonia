<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsiEksklusif extends Model
{
    protected $table = 'asi_eksklusifs';

    protected $fillable = [
        'tahun',
        'puskesmas_id',
        'jumlah_sasaran',
        'total_capaian',
        'persentase_asi',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'persentase_asi' => 'float',
    ];

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }
}
