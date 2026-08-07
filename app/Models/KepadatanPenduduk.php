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

    // ===== LOGIKA MODEL: AMBIL DATA PER KECAMATAN =====

    /**
     * Logika Model: Mengambil data kepadatan penduduk per kecamatan berdasarkan tahun
     * (Data disimpan langsung per kecamatan, sehingga tidak memerlukan agregasi puskesmas)
     */
    public static function getDataPerKecamatan($tahun = null)
    {
        $query = self::query();
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        $records = $query->get();
        $result = [];
        foreach ($records as $row) {
            $val = (float)$row->kepadatan_penduduk;
            $result[$row->kecamatan] = $val;
            
            // Simpan juga versi normalisasi (huruf kecil & tanpa spasi/simbol)
            // agar kompatibel dengan penamaan spasi maupun non-spasi (misal: "Gumuk Mas" vs "Gumukmas")
            $normKey = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $row->kecamatan));
            $result[$normKey] = $val;
        }
        return $result;
    }
}
