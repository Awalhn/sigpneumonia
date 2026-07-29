<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaksinasiPcv extends Model
{
    protected $table = 'vaksinasi_pcvs';

    protected $fillable = [
        'tahun',
        'puskesmas_id',
        'surviving_infant',
        'total_capaian',
        'persentase_pcv',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'persentase_pcv' => 'float',
    ];

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }
}
