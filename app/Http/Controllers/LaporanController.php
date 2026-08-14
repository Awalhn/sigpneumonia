<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KasusPneumonia;
use App\Models\KepadatanPenduduk;
use App\Models\Puskesmas;
use App\Models\PrioritasIntervensi;

class LaporanController extends Controller
{
    private function getAvailableYears()
    {
        $years = KasusPneumonia::select('tahun')
                    ->distinct()
                    ->orderBy('tahun', 'desc')
                    ->pluck('tahun')
                    ->toArray();
        return empty($years) ? [date('Y')] : $years;
    }

    public function kasus(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        
        // --- DATA TABEL LAPORAN ---
        $tahun = $request->input('tahun', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $bulan = $request->input('bulan');
        $tingkatLaporan = $request->input('tingkat_laporan', 'puskesmas');
        
        if ($tingkatLaporan === 'kecamatan') {
            $dataLaporan = KasusPneumonia::getRekapanTahunanPerKecamatan($tahun, $bulan);
        } else {
            $dataLaporan = KasusPneumonia::getRekapanTahunanPerPuskesmas($tahun, $bulan);
        }

        // --- DATA PETA SEBARAN (DIPISAH DARI TABEL) ---
        $tahunMap = $request->input('tahun_map', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $bulanMap = $request->input('bulan_map');

        $kasusAgregasi = KasusPneumonia::getAgregasiPerKecamatan($tahunMap, $bulanMap);
        $kecamatanData = array_values($kasusAgregasi['kecamatan'] ?? []);

        // --- DATA PETA CAKUPAN PENEMUAN (DIPISAH) ---
        $tahunCakupan = $request->input('tahun_cakupan', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $cakupanAgregasi = KasusPneumonia::getAgregasiPerKecamatan($tahunCakupan, null); // Cakupan biasanya dihitung tahunan
        $cakupan = array_values($cakupanAgregasi['cakupan'] ?? []);
        $standarCakupan = \App\Models\IndikatorTahunan::getStandarTahun($tahunCakupan);

        // --- DATA PUSKESMAS (MARKER PETA KASUS) ---
        $puskesmasList = \App\Models\Puskesmas::whereNotNull('latitude')->whereNotNull('longitude')->get();
        $pkmKasusData = KasusPneumonia::getAgregasiPerPuskesmas($tahunMap, $bulanMap)->keyBy('puskesmas_id');
        
        // --- DATA PUSKESMAS (MARKER PETA CAKUPAN) ---
        $pkmCakupanData = KasusPneumonia::getAgregasiPerPuskesmas($tahunCakupan, null)->keyBy('puskesmas_id');

        // Proses Marker Kasus
        foreach ($puskesmasList as $pkm) {
            $kasusObj = $pkmKasusData[$pkm->id] ?? null;
            $pkm->kasus = $kasusObj ? (int)$kasusObj->kasus : 0;
            $pkm->kasus_l = $kasusObj ? (int)$kasusObj->kasus_l : 0;
            $pkm->kasus_p = $kasusObj ? (int)$kasusObj->kasus_p : 0;
            $pkm->kasus_bayi = $kasusObj ? (int)$kasusObj->kasus_bayi : 0;
            $pkm->kasus_balita = $kasusObj ? (int)$kasusObj->kasus_balita : 0;
            $pkm->has_kasus_data = ($pkm->kasus > 0);
        }

        // Kloning objek Puskesmas untuk Peta Cakupan (karena filter tahunnya bisa berbeda)
        $puskesmasCakupanList = clone $puskesmasList;
        foreach ($puskesmasCakupanList as $pkmC) {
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
        // --- DATA GRAFIK KASUS DAN CAKUPAN (DIPISAH) ---
        $tahunGrafik = $request->input('tahun_grafik', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $dataGrafik = \App\Models\KasusPneumonia::getGrafikDataUtama($tahunGrafik);

        return view('dinkes.laporan.kasus', compact(
            'tahun', 'bulan', 'tingkatLaporan', 'availableYears', 'dataLaporan', 
            'kecamatanData', 'tahunMap', 'bulanMap', 'puskesmasList',
            'cakupan', 'standarCakupan', 'tahunCakupan', 'puskesmasCakupanList',
            'tahunGrafik', 'dataGrafik'
        ));
    }

    public function apiKasusTable(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahun = $request->input('tahun', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $bulan = $request->input('bulan');
        $tingkatLaporan = $request->input('tingkat_laporan', 'puskesmas');
        
        if ($tingkatLaporan === 'kecamatan') {
            $dataLaporan = KasusPneumonia::getRekapanTahunanPerKecamatan($tahun, $bulan);
        } else {
            $dataLaporan = KasusPneumonia::getRekapanTahunanPerPuskesmas($tahun, $bulan);
        }

        $html = view('dinkes.laporan.partials.table_kasus', compact('dataLaporan', 'tingkatLaporan', 'tahun'))->render();
        return response()->json(['html' => $html]);
    }

    public function apiKasusGrafik(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahunGrafik = $request->input('tahun_grafik', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $dataGrafik = \App\Models\KasusPneumonia::getGrafikDataUtama($tahunGrafik);
        
        return response()->json($dataGrafik);
    }

    public function apiKasusMapSebaran(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahunMap = $request->input('tahun_map', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $bulanMap = $request->input('bulan_map');

        $kasusAgregasi = KasusPneumonia::getAgregasiPerKecamatan($tahunMap, $bulanMap);
        $kecamatanData = array_values($kasusAgregasi['kecamatan'] ?? []);

        $puskesmasList = \App\Models\Puskesmas::whereNotNull('latitude')->whereNotNull('longitude')->get();
        $pkmKasusData = KasusPneumonia::getAgregasiPerPuskesmas($tahunMap, $bulanMap)->keyBy('puskesmas_id');
        
        foreach ($puskesmasList as $pkm) {
            $kasusObj = $pkmKasusData[$pkm->id] ?? null;
            $pkm->kasus = $kasusObj ? (int)$kasusObj->kasus : 0;
            $pkm->kasus_l = $kasusObj ? (int)$kasusObj->kasus_l : 0;
            $pkm->kasus_p = $kasusObj ? (int)$kasusObj->kasus_p : 0;
            $pkm->kasus_bayi = $kasusObj ? (int)$kasusObj->kasus_bayi : 0;
            $pkm->kasus_balita = $kasusObj ? (int)$kasusObj->kasus_balita : 0;
            $pkm->has_kasus_data = ($pkm->kasus > 0);
        }

        return response()->json([
            'kecamatanData' => $kecamatanData,
            'puskesmasList' => $puskesmasList
        ]);
    }

    public function apiKasusMapCakupan(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahunCakupan = $request->input('tahun_cakupan', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        
        $cakupanAgregasi = KasusPneumonia::getAgregasiPerKecamatan($tahunCakupan, null);
        $cakupan = array_values($cakupanAgregasi['cakupan'] ?? []);
        $standarCakupan = \App\Models\IndikatorTahunan::getStandarTahun($tahunCakupan);

        $puskesmasList = \App\Models\Puskesmas::whereNotNull('latitude')->whereNotNull('longitude')->get();
        $pkmCakupanData = KasusPneumonia::getAgregasiPerPuskesmas($tahunCakupan, null)->keyBy('puskesmas_id');

        $puskesmasCakupanList = clone $puskesmasList;
        foreach ($puskesmasCakupanList as $pkmC) {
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

        return response()->json([
            'cakupan' => $cakupan,
            'puskesmasCakupanList' => $puskesmasCakupanList,
            'standarCakupan' => $standarCakupan
        ]);
    }

    public function risiko(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahun = $request->input('tahun', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $tingkatLaporan = $request->input('tingkat_laporan', 'puskesmas');
        $jenisFaktor = $request->input('jenis_faktor', 'semua');

        $dataLaporan = [];

        if ($tingkatLaporan === 'kecamatan') {
            $kecamatanList = \App\Models\Puskesmas::select('kecamatan')->distinct()->orderBy('kecamatan', 'asc')->pluck('kecamatan');
            
            $idlKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiDetailPerKecamatan($tahun);
            $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiDetailPerKecamatan($tahun);
            $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiDetailPerKecamatan($tahun);
            $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiDetailPerKecamatan($tahun);
            $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getAgregasiDetailPerKecamatan($tahun);

            foreach ($kecamatanList as $kec) {
                $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kec));
                
                $dataLaporan[] = [
                    'kecamatan' => $kec,
                    'imunisasi' => $idlKecamatan[$kec] ?? $idlKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'asi' => $asiKecamatan[$kec] ?? $asiKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'pcv' => $pcvKecamatan[$kec] ?? $pcvKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'gizi' => $giziKecamatan[$kec] ?? $giziKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'kepadatan' => $kepadatanKecamatan[$kec] ?? $kepadatanKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                ];
            }
        } else {
            $puskesmasList = \App\Models\Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();
            $idlRecords = \App\Models\ImunisasiDasarLengkap::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $asiRecords = \App\Models\AsiEksklusif::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $pcvRecords = \App\Models\VaksinasiPcv::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $giziRecords = \App\Models\BalitaGiziBuruk::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $kepadatanRecords = \App\Models\KepadatanPenduduk::where('tahun', $tahun)->get()->keyBy('kecamatan');
            
            foreach ($puskesmasList as $pkm) {
                $imunisasi = $idlRecords->get($pkm->id);
                $asi = $asiRecords->get($pkm->id);
                $pcv = $pcvRecords->get($pkm->id);
                $gizi = $giziRecords->get($pkm->id);
                $kepadatan = $kepadatanRecords->get($pkm->kecamatan);

                $dataLaporan[] = [
                    'puskesmas' => $pkm,
                    'kecamatan' => $pkm->kecamatan,
                    'imunisasi' => [
                        'sasaran' => $imunisasi ? $imunisasi->surviving_infant : 0,
                        'capaian' => $imunisasi ? $imunisasi->total_capaian : 0,
                        'persentase' => $imunisasi ? $imunisasi->persentase_idl : 0,
                    ],
                    'asi' => [
                        'sasaran' => $asi ? $asi->jumlah_sasaran : 0,
                        'capaian' => $asi ? $asi->total_capaian : 0,
                        'persentase' => $asi ? $asi->persentase_asi : 0,
                    ],
                    'pcv' => [
                        'sasaran' => $pcv ? $pcv->surviving_infant : 0,
                        'capaian' => $pcv ? $pcv->total_capaian : 0,
                        'persentase' => $pcv ? $pcv->persentase_pcv : 0,
                    ],
                    'gizi' => [
                        'sasaran' => $gizi ? $gizi->jumlah_sasaran : 0,
                        'capaian' => $gizi ? $gizi->total_underweight : 0,
                        'persentase' => $gizi ? $gizi->persentase_underweight : 0,
                    ],
                    'kepadatan' => [
                        'sasaran' => 0,
                        'capaian' => 0,
                        'persentase' => $kepadatan ? (float)$kepadatan->kepadatan_penduduk : 0,
                    ],
                ];
            }
        }

        // Fetch data for the Risk Factor Chart (same as public Grafik page)
        $pageController = app(\App\Http\Controllers\PageController::class);
        $req = new \Illuminate\Http\Request();
        $req->merge(['tahun' => $tahun]);
        $grafikResponse = $pageController->apiGrafikFilter($req);
        $dataRisiko = json_decode($grafikResponse->getContent(), true)['data'] ?? [];

        // Fetch data for the Risk Factor Map (same as public Pemetaan page)
        $pemetaanResponse = $pageController->apiFilterData($req);
        $kecamatanData = json_decode($pemetaanResponse->getContent(), true)['kecamatan'] ?? [];
        $puskesmasList = json_decode($pemetaanResponse->getContent(), true)['puskesmasList'] ?? [];

        return view('dinkes.laporan.risiko', compact('tahun', 'tingkatLaporan', 'jenisFaktor', 'availableYears', 'dataLaporan', 'dataRisiko', 'kecamatanData', 'puskesmasList'));
    }

    public function apiRisikoTable(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahun = $request->input('tahun', count($availableYears) > 0 ? $availableYears[0] : date('Y'));
        $tingkatLaporan = $request->input('tingkat_laporan', 'puskesmas');
        $jenisFaktor = $request->input('jenis_faktor', 'semua');

        $dataLaporan = [];

        if ($tingkatLaporan === 'kecamatan') {
            $kecamatanList = \App\Models\Puskesmas::select('kecamatan')->distinct()->orderBy('kecamatan', 'asc')->pluck('kecamatan');
            
            $idlKecamatan = \App\Models\ImunisasiDasarLengkap::getAgregasiDetailPerKecamatan($tahun);
            $asiKecamatan = \App\Models\AsiEksklusif::getAgregasiDetailPerKecamatan($tahun);
            $pcvKecamatan = \App\Models\VaksinasiPcv::getAgregasiDetailPerKecamatan($tahun);
            $giziKecamatan = \App\Models\BalitaGiziBuruk::getAgregasiDetailPerKecamatan($tahun);
            $kepadatanKecamatan = \App\Models\KepadatanPenduduk::getAgregasiDetailPerKecamatan($tahun);

            foreach ($kecamatanList as $kec) {
                $normKec = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kec));
                
                $dataLaporan[] = [
                    'kecamatan' => $kec,
                    'imunisasi' => $idlKecamatan[$kec] ?? $idlKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'asi' => $asiKecamatan[$kec] ?? $asiKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'pcv' => $pcvKecamatan[$kec] ?? $pcvKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'gizi' => $giziKecamatan[$kec] ?? $giziKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                    'kepadatan' => $kepadatanKecamatan[$kec] ?? $kepadatanKecamatan[$normKec] ?? ['sasaran'=>0, 'capaian'=>0, 'persentase'=>0],
                ];
            }
        } else {
            $puskesmasList = \App\Models\Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();
            $idlRecords = \App\Models\ImunisasiDasarLengkap::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $asiRecords = \App\Models\AsiEksklusif::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $pcvRecords = \App\Models\VaksinasiPcv::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $giziRecords = \App\Models\BalitaGiziBuruk::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $kepadatanRecords = \App\Models\KepadatanPenduduk::where('tahun', $tahun)->get()->keyBy('kecamatan');
            
            foreach ($puskesmasList as $pkm) {
                $imunisasi = $idlRecords->get($pkm->id);
                $asi = $asiRecords->get($pkm->id);
                $pcv = $pcvRecords->get($pkm->id);
                $gizi = $giziRecords->get($pkm->id);
                $kepadatan = $kepadatanRecords->get($pkm->kecamatan);

                $dataLaporan[] = [
                    'puskesmas' => $pkm,
                    'kecamatan' => $pkm->kecamatan,
                    'imunisasi' => [
                        'sasaran' => $imunisasi ? $imunisasi->surviving_infant : 0,
                        'capaian' => $imunisasi ? $imunisasi->total_capaian : 0,
                        'persentase' => $imunisasi ? $imunisasi->persentase_idl : 0,
                    ],
                    'asi' => [
                        'sasaran' => $asi ? $asi->jumlah_sasaran : 0,
                        'capaian' => $asi ? $asi->total_capaian : 0,
                        'persentase' => $asi ? $asi->persentase_asi : 0,
                    ],
                    'pcv' => [
                        'sasaran' => $pcv ? $pcv->surviving_infant : 0,
                        'capaian' => $pcv ? $pcv->total_capaian : 0,
                        'persentase' => $pcv ? $pcv->persentase_pcv : 0,
                    ],
                    'gizi' => [
                        'sasaran' => $gizi ? $gizi->jumlah_sasaran : 0,
                        'capaian' => $gizi ? $gizi->total_underweight : 0,
                        'persentase' => $gizi ? $gizi->persentase_underweight : 0,
                    ],
                    'kepadatan' => [
                        'sasaran' => 0,
                        'capaian' => 0,
                        'persentase' => $kepadatan ? (float)$kepadatan->kepadatan_penduduk : 0,
                    ],
                ];
            }
        }

        return view('dinkes.laporan.partials.table_risiko', compact('tahun', 'tingkatLaporan', 'jenisFaktor', 'dataLaporan'))->render();
    }


    public function prioritas(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahun = $request->input('tahun', count($availableYears) > 0 ? $availableYears[0] : date('Y'));

        $dataPrioritas = PrioritasIntervensi::hitungPrioritas($tahun);
        
        $dataList = [];
        if (isset($dataPrioritas['detail_kecamatan'])) {
            $dataList = array_values($dataPrioritas['detail_kecamatan']);
            usort($dataList, function($a, $b) {
                return $b['total_skor'] <=> $a['total_skor'];
            });
        }
        
        $dataLaporan = [
            'data' => $dataList,
            'kategori_stat' => $dataPrioritas['kategori_stat'] ?? []
        ];

        // Fetch data for the Priority Map
        $pageController = new PageController();
        $req = new \Illuminate\Http\Request();
        $req->merge(['tahun' => $tahun]);
        $pemetaanResponse = $pageController->apiFilterData($req);
        $kecamatanData = json_decode($pemetaanResponse->getContent(), true)['kecamatan'] ?? [];
        $puskesmasList = json_decode($pemetaanResponse->getContent(), true)['puskesmasList'] ?? [];

        return view('dinkes.laporan.prioritas', compact('tahun', 'availableYears', 'dataLaporan', 'kecamatanData', 'puskesmasList'));
    }

    public function apiPrioritasTable(Request $request)
    {
        $availableYears = $this->getAvailableYears();
        $tahun = $request->input('tahun', count($availableYears) > 0 ? $availableYears[0] : date('Y'));

        $dataPrioritas = PrioritasIntervensi::hitungPrioritas($tahun);
        
        $dataList = [];
        if (isset($dataPrioritas['detail_kecamatan'])) {
            $dataList = array_values($dataPrioritas['detail_kecamatan']);
            usort($dataList, function($a, $b) {
                return $b['total_skor'] <=> $a['total_skor'];
            });
        }
        
        $dataLaporan = [
            'data' => $dataList,
            'kategori_stat' => $dataPrioritas['kategori_stat'] ?? []
        ];

        return view('dinkes.laporan.partials.table_prioritas', compact('dataLaporan'))->render();
    }
}
