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

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }
}
