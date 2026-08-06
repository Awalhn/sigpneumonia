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
            $record = self::where('tahun', $tahun)->first();
            if ($record && $record->standar !== null) {
                return (float)$record->standar;
            }
        }

        // Fallback ke standar tahun terbaru
        $latest = self::orderBy('tahun', 'desc')->first();
        return $latest ? (float)$latest->standar : 100.0;
    }

    /**
     * Mengambil seluruh data standar cakupan dalam bentuk associative array [tahun => standar]
     */
    public static function getStandarMap()
    {
        return self::pluck('standar', 'tahun')->toArray();
    }
}
