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

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }
}
