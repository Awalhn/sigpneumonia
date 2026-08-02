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

        // 1. Kasus Pneumonia Data
        $totalKasusCount = 0;
        $totalPenemuan = 0;
        $totalTarget = 0;
        $totalPopulasi = 0;
        try {
            $totalKasusCount = \App\Models\KasusPneumonia::selectRaw('SUM(COALESCE(pneumonia_kurang_1_l,0) + COALESCE(pneumonia_kurang_1_p,0) + COALESCE(pneumonia_1_5_l,0) + COALESCE(pneumonia_1_5_p,0) + COALESCE(pneumonia_berat_kurang_1_l,0) + COALESCE(pneumonia_berat_kurang_1_p,0) + COALESCE(pneumonia_berat_1_5_l,0) + COALESCE(pneumonia_berat_1_5_p,0)) as total')->value('total') ?? 0;
            $totalPenemuan = $totalKasusCount;
            $totalTarget = \App\Models\KasusPneumonia::sum('target_penemuan_kasus_pneumonia') ?? 0;
            $totalPopulasi = \App\Models\KasusPneumonia::sum('populasi_balita') ?? 0;
        } catch (\Exception $e) {
            $totalKasusCount = 0;
        }

        $cakupanVal = ($totalTarget > 0) ? round(($totalPenemuan / $totalTarget) * 100, 1) . '%' : '0%';
        $irVal = ($totalPopulasi > 0) ? (string)round(($totalPenemuan / $totalPopulasi) * 1000, 1) : '0';

        // 2. Imunisasi Dasar Lengkap
        $idlVal = '0%';
        try {
            $idlAvg = \App\Models\ImunisasiDasarLengkap::avg('persentase_idl');
            if ($idlAvg !== null && $idlAvg > 0) {
                $idlVal = round($idlAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 3. Vaksinasi PCV
        $pcvVal = '0%';
        try {
            $pcvAvg = \App\Models\VaksinasiPcv::avg('persentase_pcv');
            if ($pcvAvg !== null && $pcvAvg > 0) {
                $pcvVal = round($pcvAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 4. ASI Eksklusif
        $asiVal = '0%';
        try {
            $asiAvg = \App\Models\AsiEksklusif::avg('persentase_asi');
            if ($asiAvg !== null && $asiAvg > 0) {
                $asiVal = round($asiAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 5. Kepadatan Penduduk
        $kepadatanVal = '0 /km²';
        try {
            $kepadatanAvg = \App\Models\KepadatanPenduduk::avg('kepadatan_penduduk');
            if ($kepadatanAvg !== null && $kepadatanAvg > 0) {
                $kepadatanVal = number_format(round($kepadatanAvg), 0, ',', '.') . ' /km²';
            }
        } catch (\Exception $e) {}

        // 6. Daerah Prioritas Intervensi Categories
        $prioritasKategori = $this->kalkulasiDaerahPrioritas();
        $totalPrioritasTinggi = count($prioritasKategori[0]['kecamatan']);

        $data = [
            'tahun' => date('Y'),
            'total_kasus' => $totalKasusCount,
            'latestArtikels' => $latestArtikels,
            'statistik' => [
                ['key' => 'kasus_pneumonia', 'label' => 'Kasus Pneumonia', 'value' => number_format($totalKasusCount, 0, ',', '.'), 'icon' => 'fa-virus'],
                ['key' => 'cakupan_penemuan', 'label' => 'Cakupan Penemuan Pneumonia', 'value' => $cakupanVal, 'icon' => 'fa-magnifying-glass-chart'],
                ['key' => 'incidence_rate', 'label' => 'Incidence Rate', 'value' => $irVal, 'icon' => 'fa-chart-line'],
                ['key' => 'imunisasi_dasar', 'label' => 'Imunisasi Dasar Lengkap', 'value' => $idlVal, 'icon' => 'fa-syringe'],
                ['key' => 'vaksinasi_pcv', 'label' => 'Vaksinasi PCV', 'value' => $pcvVal, 'icon' => 'fa-shield-virus'],
                ['key' => 'asi_eksklusif', 'label' => 'Pemberian ASI Eksklusif', 'value' => $asiVal, 'icon' => 'fa-baby'],
                ['key' => 'kepadatan_penduduk', 'label' => 'Kepadatan Penduduk', 'value' => $kepadatanVal, 'icon' => 'fa-users'],
                ['key' => 'kecamatan_prioritas', 'label' => 'Daerah Prioritas Intervensi Tinggi', 'value' => $totalPrioritasTinggi, 'icon' => 'fa-map-marker-alt'],
            ],
            'prioritas_kategori' => $prioritasKategori,
        ];

        return view('pages.beranda', $data);
    }

    /**
     * Halaman Pemetaan
     */
    public function pemetaan()
    {
        $kecamatan = [];
        $cakupan = [];

        try {
            // Logika Query Data Kasus Pneumonia:
            // 1. kasus       : Total seluruh kasus (L + P, usia <1 thn & 1-5 thn, termasuk kasus berat)
            // 2. kasus_l     : Total kasus Laki-Laki (usia <1 thn & 1-5 thn + varian berat)
            // 3. kasus_p     : Total kasus Perempuan (usia <1 thn & 1-5 thn + varian berat)
            // 4. kasus_bayi  : Total kasus kelompok Usia <1 Tahun (Bayi) (L + P + varian berat)
            // 5. kasus_balita: Total kasus kelompok Usia 1-<5 Tahun (Balita) (L + P + varian berat)
            $kasusData = \App\Models\KasusPneumonia::with('puskesmas')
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

            // Ambil data faktor risiko & imunisasi pendukung (dikunci berdasarkan puskesmas_id)
            $idlData = \App\Models\ImunisasiDasarLengkap::with('puskesmas')->get()->keyBy('puskesmas_id');
            $pcvData = \App\Models\VaksinasiPcv::with('puskesmas')->get()->keyBy('puskesmas_id');
            $asiData = \App\Models\AsiEksklusif::with('puskesmas')->get()->keyBy('puskesmas_id');
            $giziData = \App\Models\BalitaGiziBuruk::with('puskesmas')->get()->keyBy('puskesmas_id');

            // ===== LOGIKA AGREGASI: PENGELOMPOKAN & PENJUMLAHAN PER KECAMATAN =====
            // Karena 1 kecamatan bisa memiliki lebih dari 1 Puskesmas (misal: Kencong punya Puskesmas Kencong & Cakru),
            // seluruh data Puskesmas di bawah kecamatan yang sama akan diakumulasikan (+=).
            $kecMap = [];
            foreach ($kasusData as $kd) {
                if ($kd->puskesmas && $kd->puskesmas->kecamatan) {
                    $kecName = $kd->puskesmas->kecamatan; // Nama Kecamatan (contoh: 'Kencong')
                    $pkmId = $kd->puskesmas_id;

                    // Inisialisasi wadah data kecamatan jika belum ada
                    if (!isset($kecMap[$kecName])) {
                        $kecMap[$kecName] = [
                            'nama' => $kecName,
                            'kasus' => 0,
                            'kasus_l' => 0,
                            'kasus_p' => 0,
                            'kasus_bayi' => 0,
                            'kasus_balita' => 0,
                            'target' => 0,
                            'populasi' => 0,
                            'imunisasi_sum' => 0, 'imunisasi_count' => 0,
                            'pcv_sum' => 0, 'pcv_count' => 0,
                            'asi_sum' => 0, 'asi_count' => 0,
                            'gizi_sum' => 0, 'gizi_count' => 0,
                        ];
                    }

                    // Akumulasi penjumlahan kasus per kecamatan (Puskesmas 1 + Puskesmas 2 + dst)
                    $kecMap[$kecName]['kasus'] += $kd->kasus;
                    $kecMap[$kecName]['kasus_l'] += $kd->kasus_l;
                    $kecMap[$kecName]['kasus_p'] += $kd->kasus_p;
                    $kecMap[$kecName]['kasus_bayi'] += $kd->kasus_bayi;
                    $kecMap[$kecName]['kasus_balita'] += $kd->kasus_balita;
                    $kecMap[$kecName]['target'] += $kd->target;
                    $kecMap[$kecName]['populasi'] += $kd->populasi;

                    // Akumulasi indikator kesehatan lainnya per puskesmas
                    if (isset($idlData[$pkmId])) {
                        $kecMap[$kecName]['imunisasi_sum'] += $idlData[$pkmId]->persentase_idl;
                        $kecMap[$kecName]['imunisasi_count']++;
                    }
                    if (isset($pcvData[$pkmId])) {
                        $kecMap[$kecName]['pcv_sum'] += $pcvData[$pkmId]->persentase_pcv;
                        $kecMap[$kecName]['pcv_count']++;
                    }
                    if (isset($asiData[$pkmId])) {
                        $kecMap[$kecName]['asi_sum'] += $asiData[$pkmId]->persentase_asi;
                        $kecMap[$kecName]['asi_count']++;
                    }
                    if (isset($giziData[$pkmId])) {
                        $kecMap[$kecName]['gizi_sum'] += $giziData[$pkmId]->persentase_underweight;
                        $kecMap[$kecName]['gizi_count']++;
                    }
                }
            }

            // ===== LOGIKA KALKULASI RATA-RATA & PENYUSUNAN ARRAY AKHIR UNTUK VIEW =====
            foreach ($kecMap as $kecName => $val) {
                $cakupanNilai = $val['target'] > 0 ? round(($val['kasus'] / $val['target']) * 100, 1) : 0;
                $irNilai = $val['populasi'] > 0 ? round(($val['kasus'] / $val['populasi']) * 1000, 1) : 0;

                $imunisasiVal = $val['imunisasi_count'] > 0 ? round($val['imunisasi_sum'] / $val['imunisasi_count'], 1) : 0;
                $pcvVal = $val['pcv_count'] > 0 ? round($val['pcv_sum'] / $val['pcv_count'], 1) : 0;
                $asiVal = $val['asi_count'] > 0 ? round($val['asi_sum'] / $val['asi_count'], 1) : 0;
                $giziVal = $val['gizi_count'] > 0 ? round($val['gizi_sum'] / $val['gizi_count'], 1) : 0;

                // Data per kecamatan yang dikirim ke Leaflet JavaScript
                $kecamatan[] = [
                    'nama' => $kecName,
                    'kasus' => $val['kasus'],
                    'kasus_l' => $val['kasus_l'],
                    'kasus_p' => $val['kasus_p'],
                    'kasus_bayi' => $val['kasus_bayi'],
                    'kasus_balita' => $val['kasus_balita'],
                    'incidence_rate' => $irNilai,
                    'imunisasi' => $imunisasiVal,
                    'pcv' => $pcvVal,
                    'asi' => $asiVal,
                    'gizi_buruk' => $giziVal,
                    'has_data' => true,
                ];

                $cakupan[] = [
                    'nama' => $kecName,
                    'nilai' => $cakupanNilai,
                    'memenuhi_standar' => ($cakupanNilai >= 100),
                    'total_target' => $val['target'],
                    'has_data' => true,
                ];
            }
        } catch (\Exception $e) {}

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

    /**
     * Helper Metode Kalkulasi Daerah Prioritas Intervensi
     * (Tempat terstruktur untuk menerapkan metode kalkulasi khusus sesuai kebutuhan analisis pengguna).
     */
    private function kalkulasiDaerahPrioritas()
    {
        $prioritasKategori = [
            [
                'tingkat' => 'Tinggi',
                'label' => 'Daerah Prioritas Intervensi Tinggi',
                'badge_color' => '#dc2626',
                'badge_bg' => '#fee2e2',
                'icon' => 'fa-circle-exclamation',
                'kecamatan' => [] // Kosong secara default; diisi sesuai metode kalkulasi pengguna
            ],
            [
                'tingkat' => 'Sedang',
                'label' => 'Daerah Prioritas Intervensi Sedang',
                'badge_color' => '#d97706',
                'badge_bg' => '#fef3c7',
                'icon' => 'fa-triangle-exclamation',
                'kecamatan' => [] // Kosong secara default; diisi sesuai metode kalkulasi pengguna
            ],
            [
                'tingkat' => 'Rendah',
                'label' => 'Daerah Prioritas Intervensi Rendah',
                'badge_color' => '#059669',
                'badge_bg' => '#d1fae5',
                'icon' => 'fa-circle-check',
                'kecamatan' => [] // Kosong secara default; diisi sesuai metode kalkulasi pengguna
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | PLACEHOLDER LOGIKA KALKULASI PENGGUNA
        |--------------------------------------------------------------------------
        | Silakan masukkan algoritma / rumus kalkulasi penentuan daerah prioritas
        | (misalnya: TOPSIS, SAW, K-Means, Spasial Risiko, AHP, dsb.) di sini.
        |
        | Contoh Hasil Akhir:
        | $prioritasKategori[0]['kecamatan'] = ['Kecamatan Kencong', 'Kecamatan Puger'];
        | $prioritasKategori[1]['kecamatan'] = ['Kecamatan Balung', 'Kecamatan Wuluhan'];
        | $prioritasKategori[2]['kecamatan'] = ['Kecamatan Pakusari', 'Kecamatan Kalisat'];
        */

        return $prioritasKategori;
    }
}
