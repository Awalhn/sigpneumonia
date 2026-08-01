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
        'penemuan_laki',
        'penemuan_perempuan',
        'populasi_balita',
        'jumlah_kematian',
        'is_verified',
    ];

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }
}
