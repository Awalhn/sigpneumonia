<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikels';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'penulis',
        'tanggal',
        'ringkasan',
        'konten',
        'gambar',
        'is_published',
        'views',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'tanggal' => 'date',
    ];
}
