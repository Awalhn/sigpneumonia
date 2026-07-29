<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Puskesmas;
use App\Models\Artikel;

class PageController extends Controller
{
    /**
     * Halaman Beranda
     */
    public function beranda()
    {
        $latestArtikels = Artikel::where('is_published', true)->orderBy('tanggal', 'desc')->take(9)->get();

        $data = [
            'tahun' => date('Y'),
            'total_kasus' => 0,
            'latestArtikels' => $latestArtikels,
            'statistik' => [
                ['label' => 'Jumlah Kasus', 'icon' => 'fa-virus'],
                ['label' => 'Cakupan Penemuan Pneumonia', 'icon' => 'fa-magnifying-glass-chart'],
                ['label' => 'Incidence Rate', 'icon' => 'fa-chart-line'],
                ['label' => 'Imunisasi Dasar Lengkap', 'icon' => 'fa-syringe'],
                ['label' => 'Vaksinasi PCV (Pneumococcal Conjugate)', 'icon' => 'fa-shield-virus'],
                ['label' => 'Pemberian ASI Eksklusif', 'icon' => 'fa-baby'],
                ['label' => 'Prevalensi Balita Underweight', 'icon' => 'fa-weight-scale'],
                ['label' => 'Kepadatan Penduduk', 'icon' => 'fa-users'],
            ],
            'prioritas' => [
                ['no' => 1, 'nama' => '-'],
                ['no' => 2, 'nama' => '-'],
                ['no' => 3, 'nama' => '-'],
                ['no' => 4, 'nama' => '-'],
                ['no' => 5, 'nama' => '-'],
                ['no' => 6, 'nama' => '-'],
            ],
        ];

        return view('pages.beranda', $data);
    }

    /**
     * Halaman Pemetaan
     */
    public function pemetaan()
    {
        // Data kecamatan untuk peta choropleth (akan diambil dari database)
        $kecamatan = [];

        // Data cakupan penemuan pneumonia per kecamatan (akan diambil dari database)
        $cakupan = [];

        // Data Puskesmas beserta koordinat dari database
        $puskesmasList = Puskesmas::whereNotNull('latitude')->whereNotNull('longitude')->get();

        return view('pages.pemetaan', [
            'kecamatan' => $kecamatan,
            'cakupan' => $cakupan,
            'puskesmasList' => $puskesmasList,
        ]);
    }

    /**
     * Halaman Grafik
     */
    public function grafik()
    {
        $dataGrafik = [
            'tren_cakupan' => [
                'labels' => [],
                'values' => [],
            ],
        ];

        return view('pages.grafik', ['dataGrafik' => $dataGrafik]);
    }

    /**
     * Halaman Artikel & Berita
     */
    public function artikel()
    {
        $artikels = Artikel::where('is_published', true)->orderBy('tanggal', 'desc')->get();

        return view('pages.artikel', ['artikels' => $artikels]);
    }

    /**
     * Halaman Detail Artikel & Berita
     */
    public function artikelDetail($slug)
    {
        $artikel = Artikel::where('slug', $slug)->where('is_published', true)->firstOrFail();

        // Increment view count
        $artikel->increment('views');

        $relatedArtikels = Artikel::where('is_published', true)
            ->where('id', '!=', $artikel->id)
            ->orderBy('tanggal', 'desc')
            ->take(3)
            ->get();

        return view('pages.artikel_detail', compact('artikel', 'relatedArtikels'));
    }

    /**
     * Halaman Tentang
     */
    public function tentang()
    {
        return view('pages.tentang');
    }

    /**
     * Halaman Login
     */
    public function login()
    {
        return view('pages.login');
    }
}
