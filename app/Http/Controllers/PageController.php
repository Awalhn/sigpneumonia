<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Puskesmas;
use App\Models\Artikel;
use App\Models\IndikatorTahunan;

class PageController extends Controller
{
    /**
     * Halaman Beranda
     */
    public function beranda()
    {
        $latestArtikels = Artikel::where('is_published', true)->orderBy('tanggal', 'desc')->take(9)->get();

        // Ambil daftar tahun yang tersedia datanya (minimal ada di salah satu tabel/indikator)
        $tahunTersedia = $this->getTahunTersedia();
        
        // Ambil tahun terbaru yang ada datanya, atau tahun berjalan jika kosong
        $tahun = !empty($tahunTersedia) ? max($tahunTersedia) : date('Y');

        // 1. Kasus Pneumonia Data
        $totalKasusCount = 0;
        $totalPenemuan = 0;
        $totalTarget = 0;
        $totalPopulasi = 0;

        try {
            // Memanggil Logika Model: Perhitungan total kasus keseluruhan dari Model KasusPneumonia untuk tahun terbaru
            $totalKasusCount = \App\Models\KasusPneumonia::getTotalKasusKeseluruhan($tahun);
            $totalPenemuan = $totalKasusCount;
            // Ambil total target dan populasi dari master data sesuai tahun terbaru
            $totalTarget = \App\Models\TargetPenemuanKasus::where('tahun', $tahun)->sum('target_penemuan') ?? 0;
            $totalPopulasi = \App\Models\PopulasiBalita::where('tahun', $tahun)->sum('populasi_balita') ?? 0;
        } catch (\Exception $e) {
            $totalKasusCount = 0;
        }

        $cakupanVal = ($totalTarget > 0) ? round(($totalPenemuan / $totalTarget) * 100, 1) . '%' : '0%';
        $irVal = ($totalPopulasi > 0) ? (string)round(($totalPenemuan / $totalPopulasi) * 1000, 1) : '0';

        // 2. Imunisasi Dasar Lengkap
        $idlVal = '0%';
        try {
            $idlAvg = \App\Models\ImunisasiDasarLengkap::where('tahun', $tahun)->avg('persentase_idl');
            if ($idlAvg !== null && $idlAvg > 0) {
                $idlVal = round($idlAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 3. Vaksinasi PCV
        $pcvVal = '0%';
        try {
            $pcvAvg = \App\Models\VaksinasiPcv::where('tahun', $tahun)->avg('persentase_pcv');
            if ($pcvAvg !== null && $pcvAvg > 0) {
                $pcvVal = round($pcvAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 4. ASI Eksklusif
        $asiVal = '0%';
        try {
            $asiAvg = \App\Models\AsiEksklusif::where('tahun', $tahun)->avg('persentase_asi');
            if ($asiAvg !== null && $asiAvg > 0) {
                $asiVal = round($asiAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 5. Kepadatan Penduduk
        $kepadatanVal = '0 jiwa/km²';
        try {
            $kepadatanAvg = \App\Models\KepadatanPenduduk::where('tahun', $tahun)->avg('kepadatan_penduduk');
            if ($kepadatanAvg !== null && $kepadatanAvg > 0) {
                $kepadatanVal = number_format(round($kepadatanAvg), 0, ',', '.') . ' jiwa/km²';
            }
        } catch (\Exception $e) {}

        // 6. Prevalensi Balita Underweight
        $giziBurukVal = '0%';
        try {
            $giziBurukAvg = \App\Models\BalitaGiziBuruk::where('tahun', $tahun)->avg('persentase_underweight');
            if ($giziBurukAvg !== null && $giziBurukAvg > 0) {
                $giziBurukVal = round($giziBurukAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 7. Daerah Prioritas Intervensi Categories
        $prioritasKategori = $this->kalkulasiDaerahPrioritas($tahun);
        $totalPrioritasTinggi = count($prioritasKategori[0]['kecamatan']);

        $data = [
            'tahun' => $tahun,
            'tahunTersedia' => $tahunTersedia,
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
                ['key' => 'balita_underweight', 'label' => 'Prevalensi Balita Underweight', 'value' => $giziBurukVal, 'icon' => 'fa-weight-scale'],
            ],
            'prioritas_kategori' => $prioritasKategori,
        ];

        return view('pages.beranda', $data);
    }

    /**
     * Halaman Pemetaan
     */
    public function pemetaan(Request $request)
    {
        // Parameter filter per peta (Cakupan menggunakan filter tahunan)
        $tahunCakupan = $request->input('tahun_cakupan', $request->input('tahun'));

        $tahunKasus = $request->input('tahun_kasus', $request->input('tahun'));
        $bulanKasus = $request->input('bulan_kasus', $request->input('bulan'));

        $tahunFaktor = $request->input('tahun_faktor', $request->input('tahun'));

        // 1. Ambil daftar tahun unik dari database untuk opsi filter secara otomatis
        $tahunList = \App\Models\KasusPneumonia::getDaftarTahun();
        if ($tahunList->isEmpty()) {
            $tahunList = collect([date('Y')]);
        }

        // Jika filter tahun cakupan tidak ditentukan, default ke tahun terbaru
        if (!$tahunCakupan) {
            $tahunCakupan = $tahunList->first();
        }

        // 2. Memanggil Logika Model KasusPneumonia:
        // Peta Kasus: Sesuai filter tahun & bulan kasus
        $kasusAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahunKasus, $bulanKasus);
        $kecamatan = $kasusAgregasi['kecamatan'] ?? [];

        // Peta Cakupan: Akumulasi tahunan murni per tahun (seluruh bulan)
        $cakupanAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahunCakupan, null);
        $cakupan = array_values($cakupanAgregasi['cakupan'] ?? []);

        // 3. Memanggil Logika Model Indikator Faktor Risiko & Imunisasi Pendukung Masing-Masing
        $idlKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiPerKecamatan($tahunFaktor);
        $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiPerKecamatan($tahunFaktor);
        $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiPerKecamatan($tahunFaktor);
        $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiPerKecamatan($tahunFaktor);
        $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getDataPerKecamatan($tahunFaktor);

        // 4. Menggabungkan nilai indikator pendukung dari masing-masing Model ke data kecamatan
        $prioritasData = \App\Models\PrioritasIntervensi::hitungPrioritas($tahunFaktor)['detail_kecamatan'] ?? [];

        foreach ($kecamatan as $kecName => &$item) {
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kecName));
            $item['imunisasi'] = $idlKecamatan[$kecName] ?? $idlKecamatan[$normKec] ?? 0;
            $item['pcv'] = $pcvKecamatan[$kecName] ?? $pcvKecamatan[$normKec] ?? 0;
            $item['asi'] = $asiKecamatan[$kecName] ?? $asiKecamatan[$normKec] ?? 0;
            $item['gizi_buruk'] = $giziKecamatan[$kecName] ?? $giziKecamatan[$normKec] ?? 0;
            $item['kepadatan'] = isset($kepadatanKecamatan[$kecName]) 
                ? (float)$kepadatanKecamatan[$kecName] 
                : (isset($kepadatanKecamatan[$normKec]) ? (float)$kepadatanKecamatan[$normKec] : 0);
                
            // Inject Skor Prioritas
            if (isset($prioritasData[$kecName])) {
                $item['prioritas'] = $prioritasData[$kecName];
            } else {
                $item['prioritas'] = null; // Fallback jika tidak ada data
            }
        }
        unset($item);

        // Ambil standar indikator untuk tahun cakupan aktif
        $standarCakupan = IndikatorTahunan::getStandarTahun($tahunCakupan);

        // 5. Memanggil Data Lokasi Puskesmas & Menambahkan Data Rincian Kasus Per Puskesmas
        $puskesmasList = Puskesmas::whereNotNull('latitude')->whereNotNull('longitude')->get();
        $pkmKasusData = \App\Models\KasusPneumonia::getAgregasiPerPuskesmas($tahunKasus, $bulanKasus)->keyBy('puskesmas_id');

        foreach ($puskesmasList as $pkm) {
            $kasusObj = $pkmKasusData[$pkm->id] ?? null;
            $kasusVal = $kasusObj ? (int)$kasusObj->kasus : 0;
            $targetVal = $kasusObj ? (int)$kasusObj->target : 0;
            $kasusL = $kasusObj ? (int)$kasusObj->kasus_l : 0;
            $kasusP = $kasusObj ? (int)$kasusObj->kasus_p : 0;
            $kasusBayi = $kasusObj ? (int)$kasusObj->kasus_bayi : 0;
            $kasusBalita = $kasusObj ? (int)$kasusObj->kasus_balita : 0;
            $hasData = ($kasusVal > 0);
            $cakupanVal = ($targetVal > 0 && $hasData) ? round(($kasusVal / $targetVal) * 100, 1) : 0;

            $pkm->kasus = $kasusVal;
            $pkm->target = $targetVal;
            $pkm->kasus_l = $kasusL;
            $pkm->kasus_p = $kasusP;
            $pkm->kasus_bayi = $kasusBayi;
            $pkm->kasus_balita = $kasusBalita;
            $pkm->cakupan_penemuan = $cakupanVal;
            $pkm->standar_target = $standarCakupan;
            $pkm->memenuhi_standar = ($targetVal > 0 && $hasData && $cakupanVal >= $standarCakupan);
            $pkm->has_kasus_data = $hasData;
        }

        // 6. Meneruskan data hasil olahan Model ke View Spasial
        return view('pages.pemetaan', [
            'kecamatan' => array_values($kecamatan),
            'cakupan' => $cakupan,
            'standarCakupan' => $standarCakupan,
            'puskesmasList' => $puskesmasList,
            'tahunList' => $tahunList,
            'tahunCakupan' => $tahunCakupan,
            'tahunKasus' => $tahunKasus,
            'bulanKasus' => $bulanKasus,
            'tahunFaktor' => $tahunFaktor,
        ]);
    }

    /**
     * AJAX API Filter Data Spasial Pemetaan (Tanpa Reload Halaman)
     */
    public function apiFilterData(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        // Ambil standar indikator untuk tahun filter terkait
        $standarCakupan = IndikatorTahunan::getStandarTahun($tahun);

        // 1. Memanggil Logika Model KasusPneumonia per Kecamatan
        $kasusAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahun, $bulan);
        $kecamatan = $kasusAgregasi['kecamatan'] ?? [];
        $cakupan = array_values($kasusAgregasi['cakupan'] ?? []);

        // 2. Memanggil Logika Model Indikator Faktor Risiko
        $idlKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiPerKecamatan($tahun);
        $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiPerKecamatan($tahun);
        $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiPerKecamatan($tahun);
        $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiPerKecamatan($tahun);
        $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getDataPerKecamatan($tahun);

        // 3. Menggabungkan nilai indikator pendukung
        $prioritasData = \App\Models\PrioritasIntervensi::hitungPrioritas($tahun)['detail_kecamatan'] ?? [];

        foreach ($kecamatan as $kecName => &$item) {
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kecName));
            $item['imunisasi'] = $idlKecamatan[$kecName] ?? $idlKecamatan[$normKec] ?? 0;
            $item['pcv'] = $pcvKecamatan[$kecName] ?? $pcvKecamatan[$normKec] ?? 0;
            $item['asi'] = $asiKecamatan[$kecName] ?? $asiKecamatan[$normKec] ?? 0;
            $item['gizi_buruk'] = $giziKecamatan[$kecName] ?? $giziKecamatan[$normKec] ?? 0;
            $item['kepadatan'] = isset($kepadatanKecamatan[$kecName]) 
                ? (float)$kepadatanKecamatan[$kecName] 
                : (isset($kepadatanKecamatan[$normKec]) ? (float)$kepadatanKecamatan[$normKec] : 0);
                
            // Inject Skor Prioritas
            if (isset($prioritasData[$kecName])) {
                $item['prioritas'] = $prioritasData[$kecName];
            } else {
                $item['prioritas'] = null; // Fallback jika tidak ada data
            }
        }
        unset($item);

        // 4. Data Puskesmas & Rincian Kasus
        $puskesmasList = Puskesmas::whereNotNull('latitude')->whereNotNull('longitude')->get();
        $pkmKasusData = \App\Models\KasusPneumonia::getAgregasiPerPuskesmas($tahun, $bulan)->keyBy('puskesmas_id');

        foreach ($puskesmasList as $pkm) {
            $kasusObj = $pkmKasusData[$pkm->id] ?? null;
            $kasusVal = $kasusObj ? (int)$kasusObj->kasus : 0;
            $targetVal = $kasusObj ? (int)$kasusObj->target : 0;
            $kasusL = $kasusObj ? (int)$kasusObj->kasus_l : 0;
            $kasusP = $kasusObj ? (int)$kasusObj->kasus_p : 0;
            $kasusBayi = $kasusObj ? (int)$kasusObj->kasus_bayi : 0;
            $kasusBalita = $kasusObj ? (int)$kasusObj->kasus_balita : 0;
            $hasData = ($kasusVal > 0);
            $cakupanVal = ($targetVal > 0 && $hasData) ? round(($kasusVal / $targetVal) * 100, 1) : 0;

            $pkm->kasus = $kasusVal;
            $pkm->target = $targetVal;
            $pkm->kasus_l = $kasusL;
            $pkm->kasus_p = $kasusP;
            $pkm->kasus_bayi = $kasusBayi;
            $pkm->kasus_balita = $kasusBalita;
            $pkm->cakupan_penemuan = $cakupanVal;
            $pkm->standar_target = $standarCakupan;
            $pkm->memenuhi_standar = ($targetVal > 0 && $hasData && $cakupanVal >= $standarCakupan);
            $pkm->has_kasus_data = $hasData;
        }

        return response()->json([
            'status' => 'success',
            'kecamatan' => array_values($kecamatan),
            'cakupan' => $cakupan,
            'standar_target' => $standarCakupan,
            'puskesmasList' => $puskesmasList,
        ]);
    }

    /**
     * AJAX API Filter Statistik Beranda (Tanpa Reload Halaman)
     */
    public function apiBerandaStatistik(Request $request)
    {
        $tahun = $request->input('tahun');

        // 1. Kasus Pneumonia Data
        $totalKasusCount = 0;
        $totalPenemuan = 0;
        $totalTarget = 0;
        $totalPopulasi = 0;
        
        try {
            $totalKasusCount = \App\Models\KasusPneumonia::getTotalKasusKeseluruhan($tahun);
            $totalPenemuan = $totalKasusCount;
            $totalTarget = \App\Models\TargetPenemuanKasus::where('tahun', $tahun)->sum('target_penemuan') ?? 0;
            $totalPopulasi = \App\Models\PopulasiBalita::where('tahun', $tahun)->sum('populasi_balita') ?? 0;
        } catch (\Exception $e) {
            $totalKasusCount = 0;
        }

        $cakupanVal = ($totalTarget > 0) ? round(($totalPenemuan / $totalTarget) * 100, 1) . '%' : '0%';
        $irVal = ($totalPopulasi > 0) ? (string)round(($totalPenemuan / $totalPopulasi) * 1000, 1) : '0';

        // 2. Imunisasi Dasar Lengkap
        $idlVal = '0%';
        try {
            $idlAvg = \App\Models\ImunisasiDasarLengkap::where('tahun', $tahun)->avg('persentase_idl');
            if ($idlAvg !== null && $idlAvg > 0) {
                $idlVal = round($idlAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 3. Vaksinasi PCV
        $pcvVal = '0%';
        try {
            $pcvAvg = \App\Models\VaksinasiPcv::where('tahun', $tahun)->avg('persentase_pcv');
            if ($pcvAvg !== null && $pcvAvg > 0) {
                $pcvVal = round($pcvAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 4. ASI Eksklusif
        $asiVal = '0%';
        try {
            $asiAvg = \App\Models\AsiEksklusif::where('tahun', $tahun)->avg('persentase_asi');
            if ($asiAvg !== null && $asiAvg > 0) {
                $asiVal = round($asiAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 5. Kepadatan Penduduk
        $kepadatanVal = '0 jiwa/km²';
        try {
            $kepadatanAvg = \App\Models\KepadatanPenduduk::where('tahun', $tahun)->avg('kepadatan_penduduk');
            if ($kepadatanAvg !== null && $kepadatanAvg > 0) {
                $kepadatanVal = number_format(round($kepadatanAvg), 0, ',', '.') . ' jiwa/km²';
            }
        } catch (\Exception $e) {}

        // 6. Prevalensi Balita Underweight
        $giziBurukVal = '0%';
        try {
            $giziBurukAvg = \App\Models\BalitaGiziBuruk::where('tahun', $tahun)->avg('persentase_underweight');
            if ($giziBurukAvg !== null && $giziBurukAvg > 0) {
                $giziBurukVal = round($giziBurukAvg, 1) . '%';
            }
        } catch (\Exception $e) {}

        // 7. Daerah Prioritas Intervensi Categories
        // You can update this logic if prioritas calculation depends on $tahun
        $prioritasKategori = $this->kalkulasiDaerahPrioritas($tahun);
        $totalPrioritasTinggi = count($prioritasKategori[0]['kecamatan']);

        $statistik = [
            'kasus_pneumonia' => number_format($totalKasusCount, 0, ',', '.'),
            'cakupan_penemuan' => $cakupanVal,
            'incidence_rate' => $irVal,
            'imunisasi_dasar' => $idlVal,
            'vaksinasi_pcv' => $pcvVal,
            'asi_eksklusif' => $asiVal,
            'kepadatan_penduduk' => $kepadatanVal,
            'balita_underweight' => $giziBurukVal,
        ];

        return response()->json([
            'status' => 'success',
            'statistik' => $statistik,
            'prioritas_kategori' => $prioritasKategori
        ]);
    }

    /**
     * Halaman Grafik
     */
    public function grafik(Request $request)
    {
        // Ambil daftar tahun yang tersedia
        $tahunTersedia = $this->getTahunTersedia();
        $tahun = $request->input('tahun', !empty($tahunTersedia) ? max($tahunTersedia) : date('Y'));

        // Memanggil Logika Model
        $trenBulanan = \App\Models\KasusPneumonia::getTrenKasusBulanan($tahun);
        $trenGenderBulanan = \App\Models\KasusPneumonia::getTrenGenderBulanan($tahun);
        $trenUmurTahunan = \App\Models\KasusPneumonia::getTrenUmurTahunan($tahun);
        $trenKematian = \App\Models\KasusPneumonia::getTrenKematianBulanan($tahun);

        // Memanggil Logika Model: Cakupan Per Puskesmas
        $rekapanPuskesmas = \App\Models\KasusPneumonia::getRekapanTahunanPerPuskesmas($tahun);
        $labelsCakupan = [];
        $valuesCakupan = [];
        $valuesLaki = [];
        $valuesPerempuan = [];
        $kecamatanCakupan = [];
        $valuesIrPuskesmas = [];

        foreach ($rekapanPuskesmas as $rekapan) {
            // Bersihkan label jika terlalu panjang, misal "Puskesmas Kencong" -> "Kencong"
            $nama = str_replace(['Puskesmas ', 'Puskesmas'], '', $rekapan['puskesmas']->nama_puskesmas);
            $labelsCakupan[] = trim($nama);
            $kecamatanCakupan[] = $rekapan['puskesmas']->kecamatan;
            $valuesCakupan[] = $rekapan['cakupan'];
            $valuesLaki[] = $rekapan['subtotal_l'];
            $valuesPerempuan[] = $rekapan['subtotal_p'];
            $valuesIrPuskesmas[] = $rekapan['incidence_rate'] ?? 0;
        }
        $standarTarget = \App\Models\IndikatorTahunan::getStandarTahun($tahun);
        
        // Memanggil Logika Model: Cakupan Per Kecamatan
        $rekapanKecamatan = \App\Models\KasusPneumonia::getRekapanTahunanPerKecamatan($tahun);
        $labelsKecamatan = [];
        $valuesCakupanKec = [];
        $valuesLakiKec = [];
        $valuesPerempuanKec = [];
        $standarTargetKec = [];
        $valuesIrKecamatan = [];
        
        foreach ($rekapanKecamatan as $rekapan) {
            $labelsKecamatan[] = $rekapan['kecamatan'];
            $valuesCakupanKec[] = $rekapan['cakupan'];
            $valuesLakiKec[] = $rekapan['subtotal_l'];
            $valuesPerempuanKec[] = $rekapan['subtotal_p'];
            $standarTargetKec[] = $standarTarget; // same standard across the board
            $valuesIrKecamatan[] = $rekapan['incidence_rate'] ?? 0;
        }

        // --- Tambahan Data Faktor Risiko ---
        
        // 1. Ambil data mentah dari database
        $dataImunisasi = \App\Models\ImunisasiDasarLengkap::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $dataPcv = \App\Models\VaksinasiPcv::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $dataAsi = \App\Models\AsiEksklusif::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $dataGizi = \App\Models\BalitaGiziBuruk::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getDataPerKecamatan($tahun);

        // Agregasi per kecamatan
        $imunisasiKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiPerKecamatan($tahun);
        $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiPerKecamatan($tahun);
        $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiPerKecamatan($tahun);
        $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiPerKecamatan($tahun);

        // Mapping array untuk grafik
        $valuesImunisasiPuskesmas = [];
        $valuesPcvPuskesmas = [];
        $valuesAsiPuskesmas = [];
        $valuesGiziPuskesmas = [];
        $valuesKepadatanKec = [];

        $valuesImunisasiKec = [];
        $valuesPcvKec = [];
        $valuesAsiKec = [];
        $valuesGiziKec = [];

        $puskesmasList = \App\Models\Puskesmas::orderBy('id')->get();
        foreach ($puskesmasList as $p) {
            $valuesImunisasiPuskesmas[] = isset($dataImunisasi[$p->id]) ? $dataImunisasi[$p->id]->persentase_idl : 0;
            $valuesPcvPuskesmas[] = isset($dataPcv[$p->id]) ? $dataPcv[$p->id]->persentase_pcv : 0;
            $valuesAsiPuskesmas[] = isset($dataAsi[$p->id]) ? $dataAsi[$p->id]->persentase_asi : 0;
            $valuesGiziPuskesmas[] = isset($dataGizi[$p->id]) ? $dataGizi[$p->id]->persentase_underweight : 0;
        }

        foreach ($labelsKecamatan as $kecName) {
            $valuesImunisasiKec[] = $imunisasiKecamatan[$kecName] ?? 0;
            $valuesPcvKec[] = $pcvKecamatan[$kecName] ?? 0;
            $valuesAsiKec[] = $asiKecamatan[$kecName] ?? 0;
            $valuesGiziKec[] = $giziKecamatan[$kecName] ?? 0;
            
            // Kepadatan Penduduk (Toleransi lowercase dan hapus spasi agar aman)
            $normKey = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kecName));
            $valuesKepadatanKec[] = $kepadatanKecamatan[$normKey] ?? 0;
        }

        // --- Tambahan Data Prioritas Intervensi ---
        $hasilPrioritas = \App\Models\PrioritasIntervensi::hitungPrioritas($tahun);
        $detailKecamatan = $hasilPrioritas['detail_kecamatan'];
        
        // Urutkan berdasarkan total skor DESC
        uasort($detailKecamatan, function($a, $b) {
            return $b['total_skor'] <=> $a['total_skor'];
        });

        $prioritasLabels = [];
        $prioritasSkorIr = [];
        $prioritasSkorIdl = [];
        $prioritasSkorPcv = [];
        $prioritasSkorAsi = [];
        $prioritasSkorGizi = [];
        $prioritasSkorKepadatan = [];
        $prioritasTotalSkor = [];

        foreach ($detailKecamatan as $kec => $d) {
            $prioritasLabels[] = $kec;
            $prioritasSkorIr[] = $d['skor_ir'];
            $prioritasSkorIdl[] = $d['skor_idl'];
            $prioritasSkorPcv[] = $d['skor_pcv'];
            $prioritasSkorAsi[] = $d['skor_asi'];
            $prioritasSkorGizi[] = $d['skor_gizi'];
            $prioritasSkorKepadatan[] = $d['skor_kepadatan'];
            $prioritasTotalSkor[] = $d['total_skor'];
        }

        $kategoriStatCount = [
            count($hasilPrioritas['kategori_stat']['Tinggi']),
            count($hasilPrioritas['kategori_stat']['Sedang']),
            count($hasilPrioritas['kategori_stat']['Rendah'])
        ];

        $dataGrafik = [
            'tren_cakupan' => [
                'labels' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'],
                'values' => $trenBulanan,
            ],
            'tren_gender_bulanan' => [
                'labels' => ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'],
                'values_l' => $trenGenderBulanan['l'],
                'values_p' => $trenGenderBulanan['p'],
            ],
            'cakupan_puskesmas' => [
                'labels' => $labelsCakupan,
                'kecamatan' => $kecamatanCakupan,
                'values' => $valuesCakupan,
                'standar' => $standarTarget,
            ],
            'cakupan_kecamatan' => [
                'labels' => $labelsKecamatan,
                'values' => $valuesCakupanKec,
                'standar' => $standarTarget,
            ],
            'kasus_gender' => [
                'labels' => $labelsCakupan,
                'values_l' => $valuesLaki,
                'values_p' => $valuesPerempuan,
            ],
            'kasus_gender_kecamatan' => [
                'labels' => $labelsKecamatan,
                'values_l' => $valuesLakiKec,
                'values_p' => $valuesPerempuanKec,
            ],
            'kasus_umur' => [
                'labels' => ['Bayi < 1 Tahun', 'Balita 1 - 5 Tahun'],
                'values' => [$trenUmurTahunan['kurang_1'], $trenUmurTahunan['lebih_1']]
            ],
            'tren_kematian' => [
                'labels' => ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'],
                'values' => $trenKematian
            ],
            // Data Risiko Puskesmas
            'risiko_incidence_puskesmas' => $valuesIrPuskesmas,
            'risiko_imunisasi_puskesmas' => $valuesImunisasiPuskesmas,
            'risiko_pcv_puskesmas' => $valuesPcvPuskesmas,
            'risiko_asi_puskesmas' => $valuesAsiPuskesmas,
            'risiko_gizi_puskesmas' => $valuesGiziPuskesmas,
            // Data Risiko Kecamatan
            'risiko_incidence_kecamatan' => $valuesIrKecamatan,
            'risiko_imunisasi_kecamatan' => $valuesImunisasiKec,
            'risiko_pcv_kecamatan' => $valuesPcvKec,
            'risiko_asi_kecamatan' => $valuesAsiKec,
            'risiko_gizi_kecamatan' => $valuesGiziKec,
            'risiko_kepadatan_kecamatan' => $valuesKepadatanKec,
            // Data Prioritas Intervensi
            'prioritas_labels' => $prioritasLabels,
            'prioritas_skor_ir' => $prioritasSkorIr,
            'prioritas_skor_idl' => $prioritasSkorIdl,
            'prioritas_skor_pcv' => $prioritasSkorPcv,
            'prioritas_skor_asi' => $prioritasSkorAsi,
            'prioritas_skor_gizi' => $prioritasSkorGizi,
            'prioritas_skor_kepadatan' => $prioritasSkorKepadatan,
            'prioritas_total_skor' => $prioritasTotalSkor,
            'prioritas_kategori_count' => $kategoriStatCount,
        ];

        return view('pages.grafik', [
            'dataGrafik' => $dataGrafik,
            'tahunTersedia' => $tahunTersedia,
            'tahunAktif' => $tahun,
        ]);
    }

    /**
     * AJAX API Filter Grafik (Tanpa Reload Halaman)
     */
    public function apiGrafikFilter(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));

        // Memanggil Logika Model
        $trenBulanan = \App\Models\KasusPneumonia::getTrenKasusBulanan($tahun);
        $trenGenderBulanan = \App\Models\KasusPneumonia::getTrenGenderBulanan($tahun);
        $trenUmurTahunan = \App\Models\KasusPneumonia::getTrenUmurTahunan($tahun);
        $trenKematian = \App\Models\KasusPneumonia::getTrenKematianBulanan($tahun);

        // Memanggil Logika Model: Cakupan Per Puskesmas
        $rekapanPuskesmas = \App\Models\KasusPneumonia::getRekapanTahunanPerPuskesmas($tahun);
        $labelsCakupan = [];
        $valuesCakupan = [];
        $valuesLaki = [];
        $valuesPerempuan = [];
        $kecamatanCakupan = [];

        $valuesIrPuskesmas = [];
        
        foreach ($rekapanPuskesmas as $rekapan) {
            $nama = str_replace(['Puskesmas ', 'Puskesmas'], '', $rekapan['puskesmas']->nama_puskesmas);
            $labelsCakupan[] = trim($nama);
            $kecamatanCakupan[] = $rekapan['puskesmas']->kecamatan;
            $valuesCakupan[] = $rekapan['cakupan'];
            $valuesLaki[] = $rekapan['subtotal_l'];
            $valuesPerempuan[] = $rekapan['subtotal_p'];
            $valuesIrPuskesmas[] = $rekapan['incidence_rate'] ?? 0;
        }
        $standarTarget = \App\Models\IndikatorTahunan::getStandarTahun($tahun);
        
        // Memanggil Logika Model: Cakupan Per Kecamatan
        $rekapanKecamatan = \App\Models\KasusPneumonia::getRekapanTahunanPerKecamatan($tahun);
        $labelsKecamatan = [];
        $valuesCakupanKec = [];
        $valuesLakiKec = [];
        $valuesPerempuanKec = [];
        $standarTargetKec = [];
        
        $valuesIrKecamatan = [];
        
        foreach ($rekapanKecamatan as $rekapan) {
            $labelsKecamatan[] = $rekapan['kecamatan'];
            $valuesCakupanKec[] = $rekapan['cakupan'];
            $valuesLakiKec[] = $rekapan['subtotal_l'];
            $valuesPerempuanKec[] = $rekapan['subtotal_p'];
            $standarTargetKec[] = $standarTarget;
            $valuesIrKecamatan[] = $rekapan['incidence_rate'] ?? 0;
        }

        // --- Tambahan Data Faktor Risiko ---
        $puskesmasList = \App\Models\Puskesmas::orderBy('id')->get();
        $dataImunisasi = \App\Models\ImunisasiDasarLengkap::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $dataPcv = \App\Models\VaksinasiPcv::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $dataAsi = \App\Models\AsiEksklusif::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $dataGizi = \App\Models\BalitaGiziBuruk::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
        $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getDataPerKecamatan($tahun);

        $imunisasiKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiPerKecamatan($tahun);
        $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiPerKecamatan($tahun);
        $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiPerKecamatan($tahun);
        $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiPerKecamatan($tahun);

        $valuesImunisasiPuskesmas = [];
        $valuesPcvPuskesmas = [];
        $valuesAsiPuskesmas = [];
        $valuesGiziPuskesmas = [];

        foreach ($puskesmasList as $p) {
            $valuesImunisasiPuskesmas[] = isset($dataImunisasi[$p->id]) ? $dataImunisasi[$p->id]->persentase_idl : 0;
            $valuesPcvPuskesmas[] = isset($dataPcv[$p->id]) ? $dataPcv[$p->id]->persentase_pcv : 0;
            $valuesAsiPuskesmas[] = isset($dataAsi[$p->id]) ? $dataAsi[$p->id]->persentase_asi : 0;
            $valuesGiziPuskesmas[] = isset($dataGizi[$p->id]) ? $dataGizi[$p->id]->persentase_underweight : 0;
        }

        $valuesImunisasiKec = [];
        $valuesPcvKec = [];
        $valuesAsiKec = [];
        $valuesGiziKec = [];
        $valuesKepadatanKec = [];

        foreach ($labelsKecamatan as $kecName) {
            $valuesImunisasiKec[] = $imunisasiKecamatan[$kecName] ?? 0;
            $valuesPcvKec[] = $pcvKecamatan[$kecName] ?? 0;
            $valuesAsiKec[] = $asiKecamatan[$kecName] ?? 0;
            $valuesGiziKec[] = $giziKecamatan[$kecName] ?? 0;
            $normKey = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kecName));
            $valuesKepadatanKec[] = $kepadatanKecamatan[$normKey] ?? 0;
        }

        // --- Tambahan Data Prioritas Intervensi ---
        $hasilPrioritas = \App\Models\PrioritasIntervensi::hitungPrioritas($tahun);
        $detailKecamatan = $hasilPrioritas['detail_kecamatan'];
        
        uasort($detailKecamatan, function($a, $b) {
            return $b['total_skor'] <=> $a['total_skor'];
        });

        $prioritasLabels = [];
        $prioritasSkorIr = [];
        $prioritasSkorIdl = [];
        $prioritasSkorPcv = [];
        $prioritasSkorAsi = [];
        $prioritasSkorGizi = [];
        $prioritasSkorKepadatan = [];
        $prioritasTotalSkor = [];

        foreach ($detailKecamatan as $kec => $d) {
            $prioritasLabels[] = $kec;
            $prioritasSkorIr[] = $d['skor_ir'];
            $prioritasSkorIdl[] = $d['skor_idl'];
            $prioritasSkorPcv[] = $d['skor_pcv'];
            $prioritasSkorAsi[] = $d['skor_asi'];
            $prioritasSkorGizi[] = $d['skor_gizi'];
            $prioritasSkorKepadatan[] = $d['skor_kepadatan'];
            $prioritasTotalSkor[] = $d['total_skor'];
        }

        $kategoriStatCount = [
            count($hasilPrioritas['kategori_stat']['Tinggi']),
            count($hasilPrioritas['kategori_stat']['Sedang']),
            count($hasilPrioritas['kategori_stat']['Rendah'])
        ];

        return response()->json([
            'status' => 'success',
            'data' => [
                'tren_cakupan' => [
                    'labels' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'],
                    'values' => $trenBulanan,
                ],
                'tren_gender_bulanan' => [
                    'labels' => ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'],
                    'values_l' => $trenGenderBulanan['l'],
                    'values_p' => $trenGenderBulanan['p'],
                ],
                'cakupan_puskesmas' => [
                    'labels' => $labelsCakupan,
                    'kecamatan' => $kecamatanCakupan,
                    'values' => $valuesCakupan,
                    'standar' => $standarTarget,
                ],
                'cakupan_kecamatan' => [
                    'labels' => $labelsKecamatan,
                    'values' => $valuesCakupanKec,
                    'standar' => $standarTarget,
                ],
                'kasus_gender' => [
                    'labels' => $labelsCakupan,
                    'values_l' => $valuesLaki,
                    'values_p' => $valuesPerempuan,
                ],
                'kasus_gender_kecamatan' => [
                    'labels' => $labelsKecamatan,
                    'values_l' => $valuesLakiKec,
                    'values_p' => $valuesPerempuanKec,
                ],
                'kasus_umur' => [
                    'labels' => ['Bayi < 1 Tahun', 'Balita 1 - 5 Tahun'],
                    'values' => [$trenUmurTahunan['kurang_1'], $trenUmurTahunan['lebih_1']]
                ],
                'tren_kematian' => [
                    'labels' => ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'],
                    'values' => $trenKematian
                ],
                // Data Risiko Puskesmas
                'risiko_incidence_puskesmas' => $valuesIrPuskesmas,
                'risiko_imunisasi_puskesmas' => $valuesImunisasiPuskesmas,
                'risiko_pcv_puskesmas' => $valuesPcvPuskesmas,
                'risiko_asi_puskesmas' => $valuesAsiPuskesmas,
                'risiko_gizi_puskesmas' => $valuesGiziPuskesmas,
                // Data Risiko Kecamatan
                'risiko_incidence_kecamatan' => $valuesIrKecamatan,
                'risiko_imunisasi_kecamatan' => $valuesImunisasiKec,
                'risiko_pcv_kecamatan' => $valuesPcvKec,
                'risiko_asi_kecamatan' => $valuesAsiKec,
                'risiko_gizi_kecamatan' => $valuesGiziKec,
                'risiko_kepadatan_kecamatan' => $valuesKepadatanKec,
                // Data Prioritas Intervensi
                'prioritas_labels' => $prioritasLabels,
                'prioritas_skor_ir' => $prioritasSkorIr,
                'prioritas_skor_idl' => $prioritasSkorIdl,
                'prioritas_skor_pcv' => $prioritasSkorPcv,
                'prioritas_skor_asi' => $prioritasSkorAsi,
                'prioritas_skor_gizi' => $prioritasSkorGizi,
                'prioritas_skor_kepadatan' => $prioritasSkorKepadatan,
                'prioritas_total_skor' => $prioritasTotalSkor,
                'prioritas_kategori_count' => $kategoriStatCount,
            ]
        ]);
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
    private function kalkulasiDaerahPrioritas($tahun)
    {
        $hasilPrioritas = \App\Models\PrioritasIntervensi::hitungPrioritas($tahun);
        $stat = $hasilPrioritas['kategori_stat'];

        $prioritasKategori = [
            [
                'tingkat' => 'Tinggi',
                'label' => 'Daerah Prioritas Intervensi Tinggi',
                'badge_color' => '#dc2626',
                'badge_bg' => '#fee2e2',
                'icon' => 'fa-circle-exclamation',
                'kecamatan' => $stat['Tinggi']
            ],
            [
                'tingkat' => 'Sedang',
                'label' => 'Daerah Prioritas Intervensi Sedang',
                'badge_color' => '#d97706',
                'badge_bg' => '#fef3c7',
                'icon' => 'fa-triangle-exclamation',
                'kecamatan' => $stat['Sedang']
            ],
            [
                'tingkat' => 'Rendah',
                'label' => 'Daerah Prioritas Intervensi Rendah',
                'badge_color' => '#059669',
                'badge_bg' => '#d1fae5',
                'icon' => 'fa-circle-check',
                'kecamatan' => $stat['Rendah']
            ],
        ];

        return $prioritasKategori;
    }

    /**
     * Helper Metode: Mencari daftar tahun yang memiliki input data di minimal satu indikator
     */
    private function getTahunTersedia()
    {
        // Get distinct years from each table
        $tahunKasus = \App\Models\KasusPneumonia::select('tahun')->whereNotNull('tahun')->distinct()->pluck('tahun')->toArray();
        $tahunIDL = \App\Models\ImunisasiDasarLengkap::select('tahun')->whereNotNull('tahun')->distinct()->pluck('tahun')->toArray();
        $tahunPCV = \App\Models\VaksinasiPcv::select('tahun')->whereNotNull('tahun')->distinct()->pluck('tahun')->toArray();
        $tahunASI = \App\Models\AsiEksklusif::select('tahun')->whereNotNull('tahun')->distinct()->pluck('tahun')->toArray();
        $tahunKepadatan = \App\Models\KepadatanPenduduk::select('tahun')->whereNotNull('tahun')->distinct()->pluck('tahun')->toArray();

        // Gabungkan seluruh array tahun dan buang duplikatnya (union)
        $tahunTersedia = array_unique(array_merge($tahunKasus, $tahunIDL, $tahunPCV, $tahunASI, $tahunKepadatan));
        
        // Urutkan dari yang terbesar ke terkecil
        rsort($tahunTersedia);

        return $tahunTersedia;
    }
}
