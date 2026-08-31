<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndikatorTahunan extends Model
{
    protected $fillable = ['tahun', 'standar'];

    protected $casts = [
        'standar' => 'float',
    ];

    // ===== LOGIKA MODEL: HELPER STANDAR CAKUPAN TAHUNAN =====

    /**
     * Mengambil nilai standar indikator cakupan penemuan untuk tahun tertentu.
     * Jika tahun tidak diisi atau tidak ditemukan, fallback ke tahun terbaru atau default 100%.
     */
    public static function getStandarTahun($tahun = null)
    {
        if ($tahun) {
            // Hanya mencari standar yang TEPAT sama dengan tahun yang diminta
            $record = self::where('tahun', $tahun)->first();
            if ($record && $record->standar !== null) {
                return (float)$record->standar;
            }
            
            // Jika untuk tahun tersebut belum ada, kembalikan 0 (harus input dulu)
            return 0.0;
        }

        // Jika tidak ada parameter tahun sama sekali, ambil tahun terbaru di database
        $latest = self::orderBy('tahun', 'desc')->first();
        if ($latest && $latest->standar !== null) {
            return (float)$latest->standar;
        }

        // Fallback mutlak jika tidak ada data sama sekali
        return 0.0;
    }

    /**
     * Mengambil seluruh data standar cakupan dalam bentuk associative array [tahun => standar]
     */
    public static function getStandarMap()
    {
        return self::pluck('standar', 'tahun')->toArray();
    }
}
