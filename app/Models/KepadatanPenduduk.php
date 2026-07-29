<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KepadatanPenduduk extends Model
{
    use HasFactory;

    protected $table = 'kepadatan_penduduks';

    protected $fillable = [
        'tahun',
        'kecamatan',
        'kepadatan_penduduk',
    ];
}
