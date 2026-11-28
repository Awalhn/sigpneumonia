<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KasusPneumonia;
use App\Models\Puskesmas;
use App\Models\PopulasiBalita;
use App\Models\TargetPenemuanKasus;
use App\Models\ImunisasiDasarLengkap;
use App\Models\VaksinasiPcv;
use App\Models\AsiEksklusif;
use App\Models\BalitaGiziBuruk;

class PuskesmasController extends Controller
{
    private function getMonthNames()
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
    }

    private function getFaktorRisikoTitle($tipe)
    {
        $titles = [
            'imunisasi' => 'Persentase Imunisasi Dasar Lengkap',
            'pcv' => 'Persentase Vaksinasi PCV',
            'asi' => 'Persentase Pemberian ASI Eksklusif',
            'gizi_buruk' => 'Prevalensi Balita Gizi Buruk (Wasting)',
        ];

        return $titles[$tipe] ?? 'Data Faktor Risiko';
    }

    private function getFaktorRisikoModel($tipe)
    {
        switch ($tipe) {
            case 'imunisasi':
                return ImunisasiDasarLengkap::class;
            case 'pcv':
                return VaksinasiPcv::class;
            case 'asi':
                return AsiEksklusif::class;
            case 'gizi_buruk':
                return BalitaGiziBuruk::class;
            default:
                abort(404);
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $puskesmas = $user->puskesmas;

        // Dapatkan daftar tahun unik yang ada di database untuk dropdown filter
        $availableYears = KasusPneumonia::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun')->toArray();
        if (empty($availableYears)) {
            $availableYears = [date('Y')];
        }

        $tahun = $request->input('tahun', $availableYears[0]);

        // 1. Status Pengisian Kasus Bulanan
        $recordsTahunIni = KasusPneumonia::where('puskesmas_id', $puskesmas->id)
            ->where('tahun', $tahun)
            ->get()
            ->keyBy('bulan');
            
        $statusBulan = [];
        $bulanTerisi = 0;
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        for ($i = 1; $i <= 12; $i++) {
            $isFilled = isset($recordsTahunIni[$i]);
            $statusBulan[$i] = [
                'nama' => $namaBulan[$i],
                'terisi' => $isFilled
            ];
            if ($isFilled) $bulanTerisi++;
        }

        // 2. Status Pengisian Faktor Risiko
        $statusRisiko = [
            'imunisasi' => ImunisasiDasarLengkap::where('puskesmas_id', $puskesmas->id)->where('tahun', $tahun)->exists(),
            'pcv' => VaksinasiPcv::where('puskesmas_id', $puskesmas->id)->where('tahun', $tahun)->exists(),
            'asi' => AsiEksklusif::where('puskesmas_id', $puskesmas->id)->where('tahun', $tahun)->exists(),
            'gizi' => BalitaGiziBuruk::where('puskesmas_id', $puskesmas->id)->where('tahun', $tahun)->exists(),
        ];
        $risikoTerisi = count(array_filter($statusRisiko));

        if ($request->ajax()) {
            return view('puskesmas.partials.dashboard_content', compact(
                'user', 'puskesmas', 'tahun', 'availableYears', 'statusBulan', 'bulanTerisi',
                'statusRisiko', 'risikoTerisi'
            ))->render();
        }

        return view('puskesmas.dashboard', compact(
            'user', 'puskesmas', 'tahun', 'availableYears', 'statusBulan', 'bulanTerisi',
            'statusRisiko', 'risikoTerisi'
        ));
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Tingkat 1: Daftar Tahun)
    public function kasusPneumonia()
    {
        $user = auth()->user();
        $puskesmasId = $user->puskesmas_id;

        $allYears = KasusPneumonia::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun')->toArray();

        $periodeList = [];
        foreach ($allYears as $y) {
            $completeMonthsCount = KasusPneumonia::getCompleteMonthsCountPuskesmas($y, $puskesmasId);

            $status = ($completeMonthsCount >= 12) ? 'Lengkap' : 'Belum Lengkap';
            $isVerified = KasusPneumonia::where('tahun', $y)->where('is_verified', true)->exists();

            $periodeList[] = [
                'tahun' => $y,
                'status' => $status,
                'is_verified' => $isVerified,
                'complete_months' => $completeMonthsCount,
            ];
        }

        return view('puskesmas.kasus_pneumonia', compact('periodeList'));
    }

    public function storeTahunKasusPneumonia(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        $tahun = $request->tahun;
        $user = auth()->user();
        $puskesmasId = $user->puskesmas_id;

        if ($puskesmasId) {
            for ($b = 1; $b <= 12; $b++) {
                KasusPneumonia::firstOrCreate([
                    'tahun' => $tahun,
                    'bulan' => $b,
                    'puskesmas_id' => $puskesmasId,
                ]);
            }
        }

        return redirect()->route('puskesmas.kasus_pneumonia.bulan', $tahun)
            ->with('success', "Periode tahun {$tahun} berhasil ditambahkan. Silakan pilih bulan untuk menginput data.");
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Tingkat 2: Daftar Bulan)
    public function bulanKasusPneumonia($tahun)
    {
        $user = auth()->user();
        $puskesmasId = $user->puskesmas_id;
        $monthNames = $this->getMonthNames();

        $bulanList = [];
        for ($b = 1; $b <= 12; $b++) {
            $isFilled = false;
            $isVerified = false;
            if ($puskesmasId) {
                $record = KasusPneumonia::where('tahun', $tahun)
                    ->where('bulan', $b)
                    ->where('puskesmas_id', $puskesmasId)
                    ->where(function($q) {
                        $q->whereNotNull('pneumonia_kurang_1_l')
                          ->orWhereNotNull('pneumonia_kurang_1_p')
                          ->orWhereNotNull('pneumonia_1_5_l')
                          ->orWhereNotNull('pneumonia_1_5_p')
                          ->orWhereNotNull('pneumonia_berat_kurang_1_l')
                          ->orWhereNotNull('pneumonia_berat_kurang_1_p')
                          ->orWhereNotNull('pneumonia_berat_1_5_l')
                          ->orWhereNotNull('pneumonia_berat_1_5_p')
                          ->orWhereNotNull('jumlah_kematian');
                    })
                    ->first();
                if ($record) {
                    $isFilled = true;
                    $isVerified = $record->is_verified;
                }
            }

            // Cek status deadline pengisian kasus bulan ini untuk Puskesmas
            $deadlineInfo = \App\Models\PengaturanDeadline::checkDeadlineStatus($tahun, $b, 'kasus');

            $bulanList[] = [
                'bulan_num' => $b,
                'bulan_name' => $monthNames[$b],
                'status' => $isFilled ? 'Lengkap' : 'Belum Lengkap',
                'is_verified' => $isVerified,
                'deadline_info' => $deadlineInfo,
            ];
        }

        return view('puskesmas.kasus_pneumonia_bulan', compact('tahun', 'bulanList'));
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Rekapan Tahunan Akumulasi 12 Bulan)
    public function rekapanKasusPneumoniaTahun($tahun)
    {
        $user = auth()->user();
        $puskesmasId = $user->puskesmas_id;

        // Memanggil logika agregasi model KasusPneumonia untuk 1 Puskesmas spesifik (Sertakan semua data, baik verified maupun pending)
        $rekapanData = KasusPneumonia::getRekapanTahunanPuskesmasId($tahun, $puskesmasId, false);

        return view('puskesmas.kasus_pneumonia_rekapan', compact('tahun', 'rekapanData'));
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Rekapan Bulanan Read-Only untuk 1 Bulan Spesifik)
    public function rekapanKasusPneumoniaBulan($tahun, $bulan)
    {
        $user = auth()->user();
        $puskesmasId = $user->puskesmas_id;
        $monthNames = $this->getMonthNames();
        $namaBulan = $monthNames[$bulan] ?? "Bulan {$bulan}";

        // Memanggil logika agregasi model KasusPneumonia untuk 1 Puskesmas pada bulan terkait (Read-Only)
        $rekapanData = KasusPneumonia::getRekapanTahunanPuskesmasId($tahun, $puskesmasId, false, $bulan);

        return view('puskesmas.kasus_pneumonia_rekapan', compact('tahun', 'bulan', 'namaBulan', 'rekapanData'));
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Tingkat 3: Form Input Vertikal Khusus Puskesmas)
    public function editKasusPneumoniaBulan($tahun, $bulan)
    {
        $user = auth()->user();
        $puskesmas = $user->puskesmas;

        if (!$puskesmas) {
            return redirect()->back()->withErrors(['error' => 'Akun Anda belum terhubung dengan data Puskesmas.']);
        }

        $monthNames = $this->getMonthNames();
        $namaBulan = $monthNames[$bulan] ?? "Bulan {$bulan}";

        $record = KasusPneumonia::where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->where('puskesmas_id', $puskesmas->id)
            ->first();

        // Cek status deadline pengisian kasus bulan ini
        $deadlineInfo = \App\Models\PengaturanDeadline::checkDeadlineStatus($tahun, $bulan, 'kasus');

        // Memuat acuan master data Populasi Balita & Target Penemuan Kasus untuk Puskesmas ini pada tahun bersangkutan
        $populasiMaster = PopulasiBalita::where('tahun', $tahun)
            ->where('puskesmas_id', $puskesmas->id)
            ->value('populasi_balita');

        $targetMaster = TargetPenemuanKasus::where('tahun', $tahun)
            ->where('puskesmas_id', $puskesmas->id)
            ->value('target_penemuan');

        // Skenario 2: Blokir Akses Edit Jika Sudah Diverifikasi
        if ($record && $record->is_verified) {
            return redirect()->route('puskesmas.kasus_pneumonia.bulan', $tahun)
                ->withErrors(['error' => 'Data untuk bulan ini telah diverifikasi oleh Dinkes dan terkunci (tidak dapat diubah).']);
        }

        return view('puskesmas.kasus_pneumonia_edit', compact('tahun', 'bulan', 'namaBulan', 'puskesmas', 'record', 'deadlineInfo', 'populasiMaster', 'targetMaster'));
    }

    public function updateKasusPneumoniaBulan(Request $request, $tahun, $bulan)
    {
        $user = auth()->user();
        $puskesmas = $user->puskesmas;

        if (!$puskesmas) {
            return redirect()->back()->withErrors(['error' => 'Akun Anda belum terhubung dengan data Puskesmas.']);
        }

        // Cek apakah pengisian data sudah melewati deadline dan terkunci
        $deadlineInfo = \App\Models\PengaturanDeadline::checkDeadlineStatus($tahun, $bulan, 'kasus');
        if ($deadlineInfo['is_locked']) {
            return redirect()->back()->withErrors(['error' => 'Akses pengisian data untuk periode ini telah ditutup karena melewati batas waktu (deadline). Silakan hubungi Admin Dinkes.']);
        }

        // Skenario 2: Blokir Update Jika Sudah Diverifikasi
        $existingRecord = KasusPneumonia::where('tahun', $tahun)->where('bulan', $bulan)->where('puskesmas_id', $puskesmas->id)->first();
        if ($existingRecord && $existingRecord->is_verified) {
            abort(403, 'Aksi ditolak. Data telah diverifikasi dan terkunci.');
        }

        $request->validate([
            'target_penemuan_kasus_pneumonia' => 'nullable|integer|min:0',
            'pneumonia_kurang_1_l' => 'required|integer|min:0',
            'pneumonia_kurang_1_p' => 'required|integer|min:0',
            'pneumonia_1_5_l' => 'required|integer|min:0',
            'pneumonia_1_5_p' => 'required|integer|min:0',
            'pneumonia_berat_kurang_1_l' => 'required|integer|min:0',
            'pneumonia_berat_kurang_1_p' => 'required|integer|min:0',
            'pneumonia_berat_1_5_l' => 'required|integer|min:0',
            'pneumonia_berat_1_5_p' => 'required|integer|min:0',
            'populasi_balita' => 'nullable|integer|min:0',
            'jumlah_kematian' => 'required|integer|min:0',
        ]);

        $updatedRecord = KasusPneumonia::updateOrCreate(
            [
                'tahun' => $tahun,
                'bulan' => $bulan,
                'puskesmas_id' => $puskesmas->id,
            ],
            [
                'target_penemuan_kasus_pneumonia' => $request->filled('target_penemuan_kasus_pneumonia') ? $request->target_penemuan_kasus_pneumonia : null,
                'pneumonia_kurang_1_l' => $request->filled('pneumonia_kurang_1_l') ? $request->pneumonia_kurang_1_l : null,
                'pneumonia_kurang_1_p' => $request->filled('pneumonia_kurang_1_p') ? $request->pneumonia_kurang_1_p : null,
                'pneumonia_1_5_l' => $request->filled('pneumonia_1_5_l') ? $request->pneumonia_1_5_l : null,
                'pneumonia_1_5_p' => $request->filled('pneumonia_1_5_p') ? $request->pneumonia_1_5_p : null,
                'pneumonia_berat_kurang_1_l' => $request->filled('pneumonia_berat_kurang_1_l') ? $request->pneumonia_berat_kurang_1_l : null,
                'pneumonia_berat_kurang_1_p' => $request->filled('pneumonia_berat_kurang_1_p') ? $request->pneumonia_berat_kurang_1_p : null,
                'pneumonia_berat_1_5_l' => $request->filled('pneumonia_berat_1_5_l') ? $request->pneumonia_berat_1_5_l : null,
                'pneumonia_berat_1_5_p' => $request->filled('pneumonia_berat_1_5_p') ? $request->pneumonia_berat_1_5_p : null,
                'populasi_balita' => $request->filled('populasi_balita') ? $request->populasi_balita : null,
                'jumlah_kematian' => $request->filled('jumlah_kematian') ? $request->jumlah_kematian : null,
            ]
        );

        // Catat jejak audit input/update Kasus Pneumonia oleh Puskesmas secara spesifik
        $namaBulan = $this->getMonthNames()[$bulan] ?? "Bulan {$bulan}";
        \App\Models\AuditLog::catatPerubahanKasusPuskesmas($puskesmas, $tahun, $namaBulan, $existingRecord, $updatedRecord);

        return redirect()->route('puskesmas.kasus_pneumonia.bulan', $tahun)
            ->with('success', "Data Kasus Pneumonia pada Balita bulan {$this->getMonthNames()[$bulan]} {$tahun} berhasil diperbarui.");
    }

    // Data Faktor Risiko (Puskesmas Scoped)
    public function faktorRisiko($tipe)
    {
        $title = $this->getFaktorRisikoTitle($tipe);
        $model = $this->getFaktorRisikoModel($tipe);
        $user = auth()->user();
        $puskesmasId = $user->puskesmas_id;

        $allYears = $model::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun')->toArray();

        $periodeList = [];
        foreach ($allYears as $y) {
            $isFilled = false;
            $isVerified = false;
            if ($puskesmasId) {
                if ($tipe === 'imunisasi' || $tipe === 'pcv') {
                    $record = $model::where('tahun', $y)
                        ->where('puskesmas_id', $puskesmasId)
                        ->where(function($q) {
                            $q->whereNotNull('surviving_infant')
                              ->orWhereNotNull('total_capaian');
                        })
                        ->first();
                    if ($record) {
                        $isFilled = true;
                        $isVerified = $record->is_verified;
                    }
                } else if ($tipe === 'asi') {
                    $recordAsi = AsiEksklusif::where('tahun', $y)
                        ->where('puskesmas_id', $puskesmasId)
                        ->where(function($q) {
                            $q->whereNotNull('jumlah_sasaran')
                              ->orWhereNotNull('total_capaian');
                        })
                        ->first();
                    if ($recordAsi) {
                        $isFilled = true;
                        $isVerified = $recordAsi->is_verified;
                    }
                } else if ($tipe === 'gizi_buruk') {
                    $recordGizi = BalitaGiziBuruk::where('tahun', $y)
                        ->where('puskesmas_id', $puskesmasId)
                        ->where(function($q) {
                            $q->whereNotNull('jumlah_sasaran')
                              ->orWhereNotNull('total_wasting');
                        })
                        ->first();
                    if ($recordGizi) {
                        $isFilled = true;
                        $isVerified = $recordGizi->is_verified;
                    }
                }
            }

            $periodeList[] = [
                'tahun' => $y,
                'status' => $isFilled ? 'Lengkap' : 'Belum Lengkap',
                'is_verified' => $isVerified,
            ];
        }

        return view('puskesmas.faktor_risiko', compact('tipe', 'title', 'periodeList'));
    }

    // Data Faktor Risiko (Rekapan Tahunan Read-Only untuk 1 Puskesmas Spesifik)
    public function rekapanFaktorRisiko($tipe, $tahun)
    {
        $user = auth()->user();
        $puskesmasId = $user->puskesmas_id;
        $title = $this->getFaktorRisikoTitle($tipe);
        $model = $this->getFaktorRisikoModel($tipe);

        // Memanggil logika model faktor risiko terkait untuk menampilkan rekapan read-only Puskesmas
        $rekapanData = $model::getRekapanPuskesmasId($tahun, $puskesmasId);

        return view('puskesmas.faktor_risiko_rekapan', compact('tipe', 'title', 'tahun', 'rekapanData'));
    }

    public function editFaktorRisiko($tipe, $tahun)
    {
        $user = auth()->user();
        $puskesmas = $user->puskesmas;

        if (!$puskesmas) {
            return redirect()->back()->withErrors(['error' => 'Akun Anda belum terhubung dengan data Puskesmas.']);
        }

        $title = $this->getFaktorRisikoTitle($tipe);
        $model = $this->getFaktorRisikoModel($tipe);

        $record = $model::firstOrCreate([
            'tahun' => $tahun,
            'puskesmas_id' => $puskesmas->id,
        ]);

        // Skenario 2: Blokir Akses Edit Jika Sudah Diverifikasi
        if ($record && $record->is_verified) {
            return redirect()->route('puskesmas.faktor_risiko', $tipe)
                ->withErrors(['error' => 'Data untuk periode ini telah diverifikasi oleh Dinkes dan terkunci (tidak dapat diubah).']);
        }

        return view('puskesmas.faktor_risiko_edit', compact('tipe', 'title', 'tahun', 'puskesmas', 'record'));
    }

    public function updateFaktorRisiko(Request $request, $tipe, $tahun)
    {
        $user = auth()->user();
        $puskesmas = $user->puskesmas;

        if (!$puskesmas) {
            return redirect()->back()->withErrors(['error' => 'Akun Anda belum terhubung dengan data Puskesmas.']);
        }

        $model = $this->getFaktorRisikoModel($tipe);

        // Skenario 2: Blokir Update Jika Sudah Diverifikasi
        $existingRecord = $model::where('tahun', $tahun)->where('puskesmas_id', $puskesmas->id)->first();
        if ($existingRecord && $existingRecord->is_verified) {
            abort(403, 'Aksi ditolak. Data telah diverifikasi dan terkunci.');
        }

        // Simpan nilai lama untuk dicatat pada Audit Trail sebelum diperbarui
        $oldFaktorData = $existingRecord ? $existingRecord->only([
            'surviving_infant', 'jumlah_sasaran', 'total_capaian', 'total_wasting',
            'persentase_idl', 'persentase_pcv', 'persentase_asi', 'persentase_wasting'
        ]) : null;
        $newFaktorData = [];

        if ($tipe === 'imunisasi' || $tipe === 'pcv') {
            $s = $request->filled('surviving_infant') ? (int)$request->surviving_infant : null;
            $c = $request->filled('total_capaian') ? (int)$request->total_capaian : null;
            $persen = ($s !== null && $c !== null && $s > 0) ? round(($c / $s) * 100, 2) : null;

            $data = [
                'surviving_infant' => $s,
                'total_capaian' => $c,
            ];
            if ($tipe === 'imunisasi') {
                $data['persentase_idl'] = $persen;
            } else {
                $data['persentase_pcv'] = $persen;
            }
            $newFaktorData = $data;

            $model::updateOrCreate(
                ['tahun' => $tahun, 'puskesmas_id' => $puskesmas->id],
                $data
            );
        } else if ($tipe === 'asi') {
            $s = $request->filled('jumlah_sasaran') ? (int)$request->jumlah_sasaran : null;
            $c = $request->filled('total_capaian') ? (int)$request->total_capaian : null;
            $persen = ($s !== null && $c !== null && $s > 0) ? round(($c / $s) * 100, 2) : null;

            $newFaktorData = [
                'jumlah_sasaran' => $s,
                'total_capaian' => $c,
                'persentase_asi' => $persen,
            ];

            AsiEksklusif::updateOrCreate(
                ['tahun' => $tahun, 'puskesmas_id' => $puskesmas->id],
                $newFaktorData
            );
        } else if ($tipe === 'gizi_buruk') {
            $s = $request->filled('jumlah_sasaran') ? (int)$request->jumlah_sasaran : null;
            $u = $request->filled('total_wasting') ? (int)$request->total_wasting : null;
            $persen = ($s !== null && $u !== null && $s > 0) ? round(($u / $s) * 100, 2) : null;

            $newFaktorData = [
                'jumlah_sasaran' => $s,
                'total_wasting' => $u,
                'persentase_wasting' => $persen,
            ];

            BalitaGiziBuruk::updateOrCreate(
                ['tahun' => $tahun, 'puskesmas_id' => $puskesmas->id],
                $newFaktorData
            );
        }

        // Catat jejak audit input/update Faktor Risiko oleh Puskesmas secara spesifik
        $judulFaktor = $this->getFaktorRisikoTitle($tipe);
        \App\Models\AuditLog::catatPerubahanFaktorRisikoPuskesmas(
            $puskesmas,
            $tipe,
            $judulFaktor,
            $tahun,
            $oldFaktorData ?? [],
            $newFaktorData
        );

        return redirect()->route('puskesmas.faktor_risiko', $tipe)
            ->with('success', "Data {$this->getFaktorRisikoTitle($tipe)} tahun {$tahun} berhasil disimpan.");
    }
}
