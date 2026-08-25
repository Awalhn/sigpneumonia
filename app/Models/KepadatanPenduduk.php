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

    public static function getAgregasiDetailPerKecamatan($tahun = null)
    {
        $query = self::query();
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        $records = $query->get();
        
        $result = [];
        foreach ($records as $row) {
            $val = (float)$row->kepadatan_penduduk;
            $detail = [
                'sasaran' => 0,   // tidak ada data jumlah penduduk di tabel
                'capaian' => 0,   // tidak ada data luas di tabel
                'persentase' => $val // nilai kepadatan digunakan sbg persentase/kepadatan akhir
            ];
            $result[$row->kecamatan] = $detail;
            
            $normKey = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $row->kecamatan));
            $result[$normKey] = $detail;
        }
        return $result;
    }

    /**
     * Logika Model: Menghitung nilai rata-rata persentase tahunan untuk ditampilkan di Beranda
     */
    public static function getRataRataTahunan($tahun)
    {
        $avg = self::where('tahun', $tahun)->avg('kepadatan_penduduk');
        if ($avg !== null && $avg > 0) {
            return number_format(round($avg), 0, ',', '.') . ' jiwa/km²';
        }
        return '0 jiwa/km²';
    }
}
