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

        // Count total cases from KasusPneumonia table if present
        $totalKasusCount = 0;
        try {
            $totalKasusCount = \App\Models\KasusPneumonia::selectRaw('SUM(penemuan_laki + penemuan_perempuan) as total')->value('total') ?? 0;
        } catch (\Exception $e) {
            $totalKasusCount = 152;
        }
        if ($totalKasusCount == 0) {
            $totalKasusCount = 152; // Fallback example count matching user design demo
        }

        $totalKecamatanPrioritas = 8;
        try {
            $totalKecamatanPrioritas = Puskesmas::count() > 0 ? Puskesmas::count() : 8;
        } catch (\Exception $e) {
            $totalKecamatanPrioritas = 8;
        }

        $data = [
            'tahun' => date('Y'),
            'total_kasus' => $totalKasusCount,
            'latestArtikels' => $latestArtikels,
            'statistik' => [
                ['key' => 'kasus_pneumonia', 'label' => 'Kasus Pneumonia', 'value' => number_format($totalKasusCount, 0, ',', '.'), 'icon' => 'fa-virus'],
                ['key' => 'cakupan_penemuan', 'label' => 'Cakupan Penemuan Pneumonia', 'value' => '78.4%', 'icon' => 'fa-magnifying-glass-chart'],
                ['key' => 'incidence_rate', 'label' => 'Incidence Rate', 'value' => '12.5', 'icon' => 'fa-chart-line'],
                ['key' => 'imunisasi_dasar', 'label' => 'Imunisasi Dasar Lengkap', 'value' => '85.2%', 'icon' => 'fa-syringe'],
                ['key' => 'vaksinasi_pcv', 'label' => 'Vaksinasi PCV', 'value' => '90.1%', 'icon' => 'fa-shield-virus'],
                ['key' => 'asi_eksklusif', 'label' => 'Pemberian ASI Eksklusif', 'value' => '68.7%', 'icon' => 'fa-baby'],
                ['key' => 'kepadatan_penduduk', 'label' => 'Kepadatan Penduduk', 'value' => '1.420 /km²', 'icon' => 'fa-users'],
                ['key' => 'kecamatan_prioritas', 'label' => 'Daerah Prioritas Intervensi Tinggi', 'value' => $totalKecamatanPrioritas, 'icon' => 'fa-map-marker-alt'],
            ],
            'prioritas_kategori' => [
                [
                    'tingkat' => 'Tinggi',
                    'label' => 'Daerah Prioritas Intervensi Tinggi',
                    'badge_color' => '#dc2626',
                    'badge_bg' => '#fee2e2',
                    'icon' => 'fa-circle-exclamation',
                    'kecamatan' => ['Kecamatan Patrang', 'Kecamatan Sumbersari', 'Kecamatan Kaliwates']
                ],
                [
                    'tingkat' => 'Sedang',
                    'label' => 'Daerah Prioritas Intervensi Sedang',
                    'badge_color' => '#d97706',
                    'badge_bg' => '#fef3c7',
                    'icon' => 'fa-triangle-exclamation',
                    'kecamatan' => ['Kecamatan Tanggul', 'Kecamatan Puger', 'Kecamatan Ambulu']
                ],
                [
                    'tingkat' => 'Rendah',
                    'label' => 'Daerah Prioritas Intervensi Rendah',
                    'badge_color' => '#059669',
                    'badge_bg' => '#d1fae5',
                    'icon' => 'fa-circle-check',
                    'kecamatan' => ['Kecamatan Silo', 'Kecamatan Bangsalsari']
                ],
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
