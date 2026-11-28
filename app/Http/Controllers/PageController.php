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
        $statKasus = \App\Models\KasusPneumonia::getStatistikBeranda($tahun);
        $totalKasusCount = $statKasus['total_kasus'];
        $cakupanVal = $statKasus['cakupan_persen_str'];
        $irVal = $statKasus['incidence_rate_str'];

        // 2. Imunisasi Dasar Lengkap
        $idlVal = \App\Models\ImunisasiDasarLengkap::getRataRataTahunan($tahun);

        // 3. Vaksinasi PCV
        $pcvVal = \App\Models\VaksinasiPcv::getRataRataTahunan($tahun);

        // 4. ASI Eksklusif
        $asiVal = \App\Models\AsiEksklusif::getRataRataTahunan($tahun);

        // 5. Kepadatan Penduduk
        $kepadatanVal = \App\Models\KepadatanPenduduk::getRataRataTahunan($tahun);

        // 6. Prevalensi Balita Wasting
        $giziBurukVal = \App\Models\BalitaGiziBuruk::getRataRataTahunan($tahun);

        // 7. Daerah Prioritas Intervensi Categories
        $prioritasKategori = $this->kalkulasiDaerahPrioritas($tahun);
        $totalPrioritasTinggi = count($prioritasKategori[0]['kecamatan']);

        // 8. Data Koordinat 50 Puskesmas untuk Fitur Pencarian Puskesmas Terdekat di Beranda Masyarakat
        $puskesmasBeranda = Puskesmas::getDaftarPuskesmasBeranda();
        $kecamatanBeranda = Puskesmas::getDaftarKecamatanBeranda();

        $data = [
            'tahun' => $tahun,
            'tahunTersedia' => $tahunTersedia,
            'total_kasus' => $totalKasusCount,
            'latestArtikels' => $latestArtikels,
            'puskesmasBeranda' => $puskesmasBeranda,
            'kecamatanBeranda' => $kecamatanBeranda,
            'statistik' => [
                ['key' => 'kasus_pneumonia', 'label' => 'Kasus Pneumonia', 'value' => number_format($totalKasusCount, 0, ',', '.'), 'icon' => 'fa-virus'],
                ['key' => 'incidence_rate', 'label' => 'Incidence Rate', 'value' => $irVal, 'icon' => 'fa-chart-line'],
                ['key' => 'imunisasi_dasar', 'label' => 'Imunisasi Dasar Lengkap', 'value' => $idlVal, 'icon' => 'fa-syringe'],
                ['key' => 'vaksinasi_pcv', 'label' => 'Vaksinasi PCV', 'value' => $pcvVal, 'icon' => 'fa-shield-virus'],
                ['key' => 'asi_eksklusif', 'label' => 'Pemberian ASI Eksklusif', 'value' => $asiVal, 'icon' => 'fa-baby'],
                ['key' => 'kepadatan_penduduk', 'label' => 'Kepadatan Penduduk', 'value' => $kepadatanVal, 'icon' => 'fa-users'],
                ['key' => 'balita_wasting', 'label' => 'Prevalensi Balita Wasting', 'value' => $giziBurukVal, 'icon' => 'fa-weight-scale'],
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
        $tahunPrioritas = $request->input('tahun_prioritas', $request->input('tahun'));

        // 1. Ambil daftar tahun unik dari database untuk opsi filter secara otomatis
        $tahunList = \App\Models\KasusPneumonia::getDaftarTahun();
        if ($tahunList->isEmpty()) {
            $tahunList = collect([date('Y')]);
        }

        // Jika filter tahun cakupan tidak ditentukan, default ke tahun terbaru
        if (!$tahunCakupan) {
            $tahunCakupan = $tahunList->first();
        }

        if (!$tahunKasus) {
            $tahunKasus = $tahunList->first();
        }

        if (!$tahunFaktor) {
            $tahunFaktor = $tahunList->first();
        }

        if (!$tahunPrioritas) {
            $tahunPrioritas = $tahunList->first();
        }

        // 2. Memanggil Logika Model KasusPneumonia:
        // Peta Kasus: Sesuai filter tahun & bulan kasus
        $kasusAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahunKasus, $bulanKasus);
        $kecamatan = $kasusAgregasi['kecamatan'] ?? [];

        // Peta Cakupan: Akumulasi tahunan murni per tahun (seluruh bulan)
        $cakupanAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahunCakupan, null);
        $cakupan = array_values($cakupanAgregasi['cakupan'] ?? []);

        // 3. Memanggil Logika Model Indikator Faktor Risiko & Imunisasi Pendukung Masing-Masing
        // Buat agregasi khusus untuk Faktor Risiko menggunakan filter $tahunFaktor
        $faktorAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahunFaktor, null);
        $kecamatanFaktor = $faktorAgregasi['kecamatan'] ?? [];

        $idlKecamatanDetail = \App\Models\ImunisasiDasarLengkap::getAgregasiDetailPerKecamatan($tahunFaktor);
        $idlKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiPerKecamatan($tahunFaktor);
        $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiPerKecamatan($tahunFaktor);
        $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiPerKecamatan($tahunFaktor);
        $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiPerKecamatan($tahunFaktor);
        $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getDataPerKecamatan($tahunFaktor);

        // 4. Menggabungkan nilai indikator pendukung dari masing-masing Model ke data kecamatan
        foreach ($kecamatanFaktor as $kecName => &$item) {
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kecName));
            $item['imunisasi'] = $idlKecamatan[$kecName] ?? $idlKecamatan[$normKec] ?? 0;
            $item['imunisasi_detail'] = $idlKecamatanDetail[$kecName] ?? $idlKecamatanDetail[$normKec] ?? null;
            $item['pcv'] = $pcvKecamatan[$kecName] ?? $pcvKecamatan[$normKec] ?? 0;
            $item['pcv_detail'] = \App\Models\VaksinasiPcv::getAgregasiDetailPerKecamatan($tahunFaktor)[$kecName] ?? \App\Models\VaksinasiPcv::getAgregasiDetailPerKecamatan($tahunFaktor)[$normKec] ?? null;
            $item['asi'] = $asiKecamatan[$kecName] ?? $asiKecamatan[$normKec] ?? 0;
            $item['asi_detail'] = \App\Models\AsiEksklusif::getAgregasiDetailPerKecamatan($tahunFaktor)[$kecName] ?? \App\Models\AsiEksklusif::getAgregasiDetailPerKecamatan($tahunFaktor)[$normKec] ?? null;
            $item['gizi_buruk'] = $giziKecamatan[$kecName] ?? $giziKecamatan[$normKec] ?? 0;
            $item['gizi_buruk_detail'] = \App\Models\BalitaGiziBuruk::getAgregasiDetailPerKecamatan($tahunFaktor)[$kecName] ?? \App\Models\BalitaGiziBuruk::getAgregasiDetailPerKecamatan($tahunFaktor)[$normKec] ?? null;
            $item['kepadatan'] = isset($kepadatanKecamatan[$kecName]) 
                ? (float)$kepadatanKecamatan[$kecName] 
                : (isset($kepadatanKecamatan[$normKec]) ? (float)$kepadatanKecamatan[$normKec] : 0);
        }
        unset($item);

        // --- Data Khusus Peta Prioritas (Peta 4) agar Independen ---
        $prioritasAgregasi = \App\Models\KasusPneumonia::getAgregasiPerKecamatan($tahunPrioritas, null);
        $kecamatanPrioritas = $prioritasAgregasi['kecamatan'] ?? [];
        $idlKecamatanPrioritas = \App\Models\ImunisasiDasarLengkap::getAgregasiPerKecamatan($tahunPrioritas);
        $pcvKecamatanPrioritas = \App\Models\VaksinasiPcv::getAgregasiPerKecamatan($tahunPrioritas);
        $asiKecamatanPrioritas = \App\Models\AsiEksklusif::getAgregasiPerKecamatan($tahunPrioritas);
        $giziKecamatanPrioritas = \App\Models\BalitaGiziBuruk::getAgregasiPerKecamatan($tahunPrioritas);
        $kepadatanKecamatanPrioritas = \App\Models\KepadatanPenduduk::getDataPerKecamatan($tahunPrioritas);
        $prioritasData = \App\Models\PrioritasIntervensi::hitungPrioritas($tahunPrioritas)['detail_kecamatan'] ?? [];

        foreach ($kecamatanPrioritas as $kecName => &$item) {
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kecName));
            $item['imunisasi'] = $idlKecamatanPrioritas[$kecName] ?? $idlKecamatanPrioritas[$normKec] ?? 0;
            $item['pcv'] = $pcvKecamatanPrioritas[$kecName] ?? $pcvKecamatanPrioritas[$normKec] ?? 0;
            $item['asi'] = $asiKecamatanPrioritas[$kecName] ?? $asiKecamatanPrioritas[$normKec] ?? 0;
            $item['gizi_buruk'] = $giziKecamatanPrioritas[$kecName] ?? $giziKecamatanPrioritas[$normKec] ?? 0;
            $item['kepadatan'] = isset($kepadatanKecamatanPrioritas[$kecName]) ? (float)$kepadatanKecamatanPrioritas[$kecName] : (isset($kepadatanKecamatanPrioritas[$normKec]) ? (float)$kepadatanKecamatanPrioritas[$normKec] : 0);
            
            if (isset($prioritasData[$kecName])) {
                $item['prioritas'] = $prioritasData[$kecName];
            } else {
                $item['prioritas'] = null;
            }
        }
        unset($item);

        // Ambil standar indikator untuk tahun cakupan aktif
        $standarCakupan = IndikatorTahunan::getStandarTahun($tahunCakupan);

        // 2. Data Marker Peta Kasus dan Cakupan
        $puskesmasList = \App\Models\Puskesmas::getWithKasusMarkers($tahunKasus, $bulanKasus);
        $puskesmasCakupanList = \App\Models\Puskesmas::getWithCakupanMarkers($tahunCakupan);

        // Inject additional risk factor data (menggunakan tahunFaktor) into marker popups
        $idlPkmDetail = \App\Models\ImunisasiDasarLengkap::getAgregasiDetailPerPuskesmas($tahunFaktor);
        $idlPkm = \App\Models\ImunisasiDasarLengkap::getAgregasiPerPuskesmas($tahunFaktor);
        $pcvPkmDetail = \App\Models\VaksinasiPcv::getAgregasiDetailPerPuskesmas($tahunFaktor);
        $pcvPkm = \App\Models\VaksinasiPcv::getAgregasiPerPuskesmas($tahunFaktor);
        $asiPkmDetail = \App\Models\AsiEksklusif::getAgregasiDetailPerPuskesmas($tahunFaktor);
        $asiPkm = \App\Models\AsiEksklusif::getAgregasiPerPuskesmas($tahunFaktor);
        $giziPkmDetail = \App\Models\BalitaGiziBuruk::getAgregasiDetailPerPuskesmas($tahunFaktor);
        $giziPkm = \App\Models\BalitaGiziBuruk::getAgregasiPerPuskesmas($tahunFaktor);

        foreach ($puskesmasList as $pkm) {
            $pkm->imunisasi = $idlPkm[$pkm->id] ?? null;
            $pkm->imunisasi_detail = $idlPkmDetail[$pkm->id] ?? null;
            $pkm->pcv = $pcvPkm[$pkm->id] ?? null;
            $pkm->pcv_detail = $pcvPkmDetail[$pkm->id] ?? null;
            $pkm->asi = $asiPkm[$pkm->id] ?? null;
            $pkm->asi_detail = $asiPkmDetail[$pkm->id] ?? null;
            $pkm->gizi_buruk = $giziPkm[$pkm->id] ?? null;
            $pkm->gizi_buruk_detail = $giziPkmDetail[$pkm->id] ?? null;            
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $pkm->kecamatan));
            $pkm->kepadatan = isset($kepadatanKecamatan[$pkm->kecamatan]) 
                ? (float)$kepadatanKecamatan[$pkm->kecamatan] 
                : (isset($kepadatanKecamatan[$normKec]) ? (float)$kepadatanKecamatan[$normKec] : null);
                
            // Gunakan $kecamatanFaktor agar sinkron dengan data tahunFaktor
            $pkm->incidence_rate = isset($kecamatanFaktor[$pkm->kecamatan]) 
                ? $kecamatanFaktor[$pkm->kecamatan]['incidence_rate'] ?? null 
                : (isset($kecamatanFaktor[$normKec]) ? $kecamatanFaktor[$normKec]['incidence_rate'] ?? null : null);
        }

        // 6. Meneruskan data hasil olahan Model ke View Spasial
        
        $puskesmasPrioritasList = \App\Models\Puskesmas::getWithKasusMarkers($tahunPrioritas, null);
        $idlPkmPrioritas = \App\Models\ImunisasiDasarLengkap::getAgregasiPerPuskesmas($tahunPrioritas);
        $pcvPkmPrioritas = \App\Models\VaksinasiPcv::getAgregasiPerPuskesmas($tahunPrioritas);
        $asiPkmPrioritas = \App\Models\AsiEksklusif::getAgregasiPerPuskesmas($tahunPrioritas);
        $giziPkmPrioritas = \App\Models\BalitaGiziBuruk::getAgregasiPerPuskesmas($tahunPrioritas);

        foreach ($puskesmasPrioritasList as $pkm) {
            $pkm->imunisasi = $idlPkmPrioritas[$pkm->id] ?? null;
            $pkm->pcv = $pcvPkmPrioritas[$pkm->id] ?? null;
            $pkm->asi = $asiPkmPrioritas[$pkm->id] ?? null;
            $pkm->gizi_buruk = $giziPkmPrioritas[$pkm->id] ?? null;
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $pkm->kecamatan));
            $pkm->incidence_rate = isset($kecamatanPrioritas[$pkm->kecamatan]) 
                ? $kecamatanPrioritas[$pkm->kecamatan]['incidence_rate'] ?? null 
                : (isset($kecamatanPrioritas[$normKec]) ? $kecamatanPrioritas[$normKec]['incidence_rate'] ?? null : null);
        }

        return view('pages.pemetaan', [
            'kecamatan' => array_values($kecamatan),
            'kecamatanFaktor' => array_values($kecamatanFaktor),
            'kecamatanPrioritas' => array_values($kecamatanPrioritas),
            'cakupan' => $cakupan,
            'standarCakupan' => $standarCakupan,
            'puskesmasList' => $puskesmasList,
            'puskesmasCakupanList' => $puskesmasCakupanList,
            'puskesmasPrioritasList' => $puskesmasPrioritasList,
            'tahunList' => $tahunList,
            'tahunCakupan' => $tahunCakupan,
            'tahunKasus' => $tahunKasus,
            'bulanKasus' => $bulanKasus,
            'tahunFaktor' => $tahunFaktor,
            'tahunPrioritas' => $tahunPrioritas,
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
        $idlKecamatanDetail = \App\Models\ImunisasiDasarLengkap::getAgregasiDetailPerKecamatan($tahun);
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
            $item['imunisasi_detail'] = $idlKecamatanDetail[$kecName] ?? $idlKecamatanDetail[$normKec] ?? null;
            $item['pcv'] = $pcvKecamatan[$kecName] ?? $pcvKecamatan[$normKec] ?? 0;
            $item['pcv_detail'] = \App\Models\VaksinasiPcv::getAgregasiDetailPerKecamatan($tahun)[$kecName] ?? \App\Models\VaksinasiPcv::getAgregasiDetailPerKecamatan($tahun)[$normKec] ?? null;
            $item['asi'] = $asiKecamatan[$kecName] ?? $asiKecamatan[$normKec] ?? 0;
            $item['asi_detail'] = \App\Models\AsiEksklusif::getAgregasiDetailPerKecamatan($tahun)[$kecName] ?? \App\Models\AsiEksklusif::getAgregasiDetailPerKecamatan($tahun)[$normKec] ?? null;
            $item['gizi_buruk'] = $giziKecamatan[$kecName] ?? $giziKecamatan[$normKec] ?? 0;
            $item['gizi_buruk_detail'] = \App\Models\BalitaGiziBuruk::getAgregasiDetailPerKecamatan($tahun)[$kecName] ?? \App\Models\BalitaGiziBuruk::getAgregasiDetailPerKecamatan($tahun)[$normKec] ?? null;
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

        // 4. Data Marker Peta Kasus
        $puskesmasList = \App\Models\Puskesmas::getWithKasusMarkers($tahun, $bulan);

        $idlPkmDetail = \App\Models\ImunisasiDasarLengkap::getAgregasiDetailPerPuskesmas($tahun);
        $idlPkm = \App\Models\ImunisasiDasarLengkap::getAgregasiPerPuskesmas($tahun);
        $pcvPkmDetail = \App\Models\VaksinasiPcv::getAgregasiDetailPerPuskesmas($tahun);
        $pcvPkm = \App\Models\VaksinasiPcv::getAgregasiPerPuskesmas($tahun);
        $asiPkmDetail = \App\Models\AsiEksklusif::getAgregasiDetailPerPuskesmas($tahun);
        $asiPkm = \App\Models\AsiEksklusif::getAgregasiPerPuskesmas($tahun);
        $giziPkmDetail = \App\Models\BalitaGiziBuruk::getAgregasiDetailPerPuskesmas($tahun);
        $giziPkm = \App\Models\BalitaGiziBuruk::getAgregasiPerPuskesmas($tahun);

        // Inject additional risk factor data into marker popups
        foreach ($puskesmasList as $pkm) {
            $pkm->imunisasi = $idlPkm[$pkm->id] ?? null;
            $pkm->imunisasi_detail = $idlPkmDetail[$pkm->id] ?? null;
            $pkm->pcv = $pcvPkm[$pkm->id] ?? null;
            $pkm->pcv_detail = $pcvPkmDetail[$pkm->id] ?? null;
            $pkm->asi = $asiPkm[$pkm->id] ?? null;
            $pkm->asi_detail = $asiPkmDetail[$pkm->id] ?? null;
            $pkm->gizi_buruk = $giziPkm[$pkm->id] ?? null;
            $pkm->gizi_buruk_detail = $giziPkmDetail[$pkm->id] ?? null;
            
            $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $pkm->kecamatan));
            $pkm->kepadatan = isset($kepadatanKecamatan[$pkm->kecamatan]) 
                ? (float)$kepadatanKecamatan[$pkm->kecamatan] 
                : (isset($kepadatanKecamatan[$normKec]) ? (float)$kepadatanKecamatan[$normKec] : null);
                
            $pkm->incidence_rate = isset($kecamatan[$pkm->kecamatan]) 
                ? $kecamatan[$pkm->kecamatan]['incidence_rate'] ?? null 
                : (isset($kecamatan[$normKec]) ? $kecamatan[$normKec]['incidence_rate'] ?? null : null);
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
        $statKasus = \App\Models\KasusPneumonia::getStatistikBeranda($tahun);
        $totalKasusCount = $statKasus['total_kasus'];
        $cakupanVal = $statKasus['cakupan_persen_str'];
        $irVal = $statKasus['incidence_rate_str'];

        // 2. Imunisasi Dasar Lengkap
        $idlVal = \App\Models\ImunisasiDasarLengkap::getRataRataTahunan($tahun);

        // 3. Vaksinasi PCV
        $pcvVal = \App\Models\VaksinasiPcv::getRataRataTahunan($tahun);

        // 4. ASI Eksklusif
        $asiVal = \App\Models\AsiEksklusif::getRataRataTahunan($tahun);

        // 5. Kepadatan Penduduk
        $kepadatanVal = \App\Models\KepadatanPenduduk::getRataRataTahunan($tahun);

        // 6. Prevalensi Balita Wasting
        $giziBurukVal = \App\Models\BalitaGiziBuruk::getRataRataTahunan($tahun);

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
            'balita_wasting' => $giziBurukVal,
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

        // Memanggil Logika Model Utama (Grafik Tren Kasus, Gender, Umur, Cakupan)
        $dataGrafikUtama = \App\Models\KasusPneumonia::getGrafikDataUtama($tahun);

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
            $valuesGiziPuskesmas[] = isset($dataGizi[$p->id]) ? $dataGizi[$p->id]->persentase_wasting : 0;
        }

        foreach ($dataGrafikUtama['cakupan_kecamatan']['labels'] as $kecName) {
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

        $dataGrafik = array_merge($dataGrafikUtama, [
            // Data Risiko Puskesmas
            'risiko_incidence_puskesmas' => $dataGrafikUtama['incidence_rate_puskesmas'],
            'risiko_imunisasi_puskesmas' => $valuesImunisasiPuskesmas,
            'risiko_pcv_puskesmas' => $valuesPcvPuskesmas,
            'risiko_asi_puskesmas' => $valuesAsiPuskesmas,
            'risiko_gizi_puskesmas' => $valuesGiziPuskesmas,
            // Data Risiko Kecamatan
            'risiko_incidence_kecamatan' => $dataGrafikUtama['incidence_rate_kecamatan'],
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
        ]);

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

        $dataGrafikUtamaApi = \App\Models\KasusPneumonia::getGrafikDataUtama($tahun);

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
            $valuesGiziPuskesmas[] = isset($dataGizi[$p->id]) ? $dataGizi[$p->id]->persentase_wasting : 0;
        }

        $valuesImunisasiKec = [];
        $valuesPcvKec = [];
        $valuesAsiKec = [];
        $valuesGiziKec = [];
        $valuesKepadatanKec = [];

        foreach ($dataGrafikUtamaApi['cakupan_kecamatan']['labels'] as $kecName) {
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

        $dataGrafik = array_merge($dataGrafikUtamaApi, [
            // Data Risiko Puskesmas
            'risiko_incidence_puskesmas' => $dataGrafikUtamaApi['incidence_rate_puskesmas'],
            'risiko_imunisasi_puskesmas' => $valuesImunisasiPuskesmas,
            'risiko_pcv_puskesmas' => $valuesPcvPuskesmas,
            'risiko_asi_puskesmas' => $valuesAsiPuskesmas,
            'risiko_gizi_puskesmas' => $valuesGiziPuskesmas,
            // Data Risiko Kecamatan
            'risiko_incidence_kecamatan' => $dataGrafikUtamaApi['incidence_rate_kecamatan'],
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
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $dataGrafik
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
