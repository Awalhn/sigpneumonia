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

    // ===== RELASI ELOQUENT =====

    /**
     * Relasi ke Model Puskesmas (Setiap record milik 1 Puskesmas)
     */
    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    // ===== ACCESSOR HELPER (LOGIKA KALKULASI TOTAL INDIVIDUAL PER RECORD) =====

    /**
     * Accessor: Total seluruh kasus pneumonia pada record ini
     */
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

    /**
     * Accessor: Total kasus Laki-Laki (usia <1 thn & 1-5 thn + varian berat)
     */
    public function getTotalLakiLakiAttribute()
    {
        return ($this->pneumonia_kurang_1_l ?? 0) + ($this->pneumonia_1_5_l ?? 0) +
               ($this->pneumonia_berat_kurang_1_l ?? 0) + ($this->pneumonia_berat_1_5_l ?? 0);
    }

    /**
     * Accessor: Total kasus Perempuan (usia <1 thn & 1-5 thn + varian berat)
     */
    public function getTotalPerempuanAttribute()
    {
        return ($this->pneumonia_kurang_1_p ?? 0) + ($this->pneumonia_1_5_p ?? 0) +
               ($this->pneumonia_berat_kurang_1_p ?? 0) + ($this->pneumonia_berat_1_5_p ?? 0);
    }

    /**
     * Accessor: Total kasus kelompok Usia <1 Tahun (Bayi)
     */
    public function getTotalBayiAttribute()
    {
        return ($this->pneumonia_kurang_1_l ?? 0) + ($this->pneumonia_kurang_1_p ?? 0) +
               ($this->pneumonia_berat_kurang_1_l ?? 0) + ($this->pneumonia_berat_kurang_1_p ?? 0);
    }

    /**
     * Accessor: Total kasus kelompok Usia 1-<5 Tahun (Balita)
     */
    public function getTotalBalitaAttribute()
    {
        return ($this->pneumonia_1_5_l ?? 0) + ($this->pneumonia_1_5_p ?? 0) +
               ($this->pneumonia_berat_1_5_l ?? 0) + ($this->pneumonia_berat_1_5_p ?? 0);
    }

    // ===== DOMAIN LOGIC / QUERY METHODS (LOGIKA AGREGASI DATABASE UNTUK SPASIAL & STATISTIK) =====

    /**
     * Logika Model: Menghitung Total Kasus Keseluruhan di Kabupaten Jember
     */
    public static function getTotalKasusKeseluruhan()
    {
        return self::selectRaw('SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as total')->value('total') ?? 0;
    }

    /**
     * Logika Model: Agregasi Query Kasus Pneumonia per Puskesmas
     * Menghitung total kasus, breakdown gender (L/P), dan breakdown usia (<1 Thn / 1-5 Thn) dari database.
     */
    public static function getAgregasiPerPuskesmas()
    {
        return self::with('puskesmas')
            ->selectRaw('puskesmas_id, 
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus,
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_1_5_l,0)) as kasus_l,
                SUM(COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus_p,
                SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0)) as kasus_bayi,
                SUM(COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as kasus_balita,
                SUM(target_penemuan_kasus_pneumonia) as target, 
                SUM(populasi_balita) as populasi')
            ->groupBy('puskesmas_id')
            ->get();
    }
}
