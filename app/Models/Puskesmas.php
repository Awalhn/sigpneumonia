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
        $standarCakupan = \App\Models\IndikatorTahunan::getStandarTahun($tahun);
        
        foreach ($puskesmasList as $pkm) {
            $kasusObj = $pkmKasusData[$pkm->id] ?? null;
            $pkm->kasus = $kasusObj ? (int)$kasusObj->kasus : 0;
            $pkm->kasus_l = $kasusObj ? (int)$kasusObj->kasus_l : 0;
            $pkm->kasus_p = $kasusObj ? (int)$kasusObj->kasus_p : 0;
            $pkm->kasus_bayi = $kasusObj ? (int)$kasusObj->kasus_bayi : 0;
            $pkm->kasus_balita = $kasusObj ? (int)$kasusObj->kasus_balita : 0;
            $pkm->populasi = $kasusObj ? (int)$kasusObj->populasi : 0;
            $pkm->has_kasus_data = ($pkm->kasus > 0);

            // Tambahkan metrik cakupan agar popup peta 2 tidak undefined
            $pkm->target = $kasusObj ? (int)$kasusObj->target : 0;
            $cakupanVal = ($pkm->target > 0 && $pkm->has_kasus_data) ? round(($pkm->kasus / $pkm->target) * 100, 1) : 0;
            $pkm->cakupan_penemuan = $cakupanVal;
            $pkm->standar_target = $standarCakupan;
            $pkm->memenuhi_standar = ($pkm->target > 0 && $pkm->has_kasus_data && $cakupanVal >= $standarCakupan);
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

    /**
     * Logika Model: Mengambil daftar seluruh Puskesmas beserta koordinatnya untuk fitur Pencarian Puskesmas Terdekat di Beranda Masyarakat
     */
    public static function getDaftarPuskesmasBeranda()
    {
        return self::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('kecamatan', 'asc')
            ->orderBy('nama_puskesmas', 'asc')
            ->get(['id', 'nama_puskesmas', 'kecamatan', 'latitude', 'longitude']);
    }

    /**
     * Logika Model: Mengambil daftar kecamatan unik untuk opsi filter lokasi cepat di Beranda Masyarakat
     */
    public static function getDaftarKecamatanBeranda()
    {
        return self::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('kecamatan')
            ->distinct()
            ->orderBy('kecamatan', 'asc')
            ->pluck('kecamatan')
            ->toArray();
    }
}
