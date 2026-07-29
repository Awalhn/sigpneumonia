<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puskesmas extends Model
{
    use HasFactory;

    protected $table = 'puskesmases';

    protected $fillable = [
        'kecamatan',
        'nama_puskesmas',
        'latitude',
        'longitude',
    ];
}
