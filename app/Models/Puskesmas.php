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

    /**
     * Logika Model: Mengambil daftar Puskesmas yang memiliki koordinat beserta data kasus untuk keperluan Marker Peta.
     */
    public static function getWithKasusMarkers($tahun, $bulan = null)
    {
        $puskesmasList = self::whereNotNull('latitude')->whereNotNull('longitude')->get();
        $pkmKasusData = \App\Models\KasusPneumonia::getAgregasiPerPuskesmas($tahun, $bulan)->keyBy('puskesmas_id');
        
        foreach ($puskesmasList as $pkm) {
            $kasusObj = $pkmKasusData[$pkm->id] ?? null;
            $pkm->kasus = $kasusObj ? (int)$kasusObj->kasus : 0;
            $pkm->kasus_l = $kasusObj ? (int)$kasusObj->kasus_l : 0;
            $pkm->kasus_p = $kasusObj ? (int)$kasusObj->kasus_p : 0;
            $pkm->kasus_bayi = $kasusObj ? (int)$kasusObj->kasus_bayi : 0;
            $pkm->kasus_balita = $kasusObj ? (int)$kasusObj->kasus_balita : 0;
            $pkm->has_kasus_data = ($pkm->kasus > 0);
        }

        return $puskesmasList;
    }

    /**
     * Logika Model: Mengambil daftar Puskesmas yang memiliki koordinat beserta data cakupan penemuan untuk keperluan Marker Peta.
     */
    public static function getWithCakupanMarkers($tahun)
    {
        $puskesmasList = self::whereNotNull('latitude')->whereNotNull('longitude')->get();
        $pkmCakupanData = \App\Models\KasusPneumonia::getAgregasiPerPuskesmas($tahun, null)->keyBy('puskesmas_id');
        $standarCakupan = \App\Models\IndikatorTahunan::getStandarTahun($tahun);

        foreach ($puskesmasList as $pkmC) {
            $cakupanObj = $pkmCakupanData[$pkmC->id] ?? null;
            $pkmC->kasus = $cakupanObj ? (int)$cakupanObj->kasus : 0;
            $pkmC->target = $cakupanObj ? (int)$cakupanObj->target : 0;
            
            $hasData = ($pkmC->kasus > 0);
            $cakupanVal = ($pkmC->target > 0 && $hasData) ? round(($pkmC->kasus / $pkmC->target) * 100, 1) : 0;
            
            $pkmC->cakupan_penemuan = $cakupanVal;
            $pkmC->standar_target = $standarCakupan;
            $pkmC->memenuhi_standar = ($pkmC->target > 0 && $hasData && $cakupanVal >= $standarCakupan);
            $pkmC->has_kasus_data = $hasData;
        }

        return $puskesmasList;
    }
}
