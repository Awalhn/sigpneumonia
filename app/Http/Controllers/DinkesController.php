<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IndikatorTahunan;
use App\Models\Puskesmas;
use App\Models\User;
use App\Models\KepadatanPenduduk;
use App\Models\PopulasiBalita;
use App\Models\TargetPenemuanKasus;
use App\Models\KasusPneumonia;
use App\Models\ImunisasiDasarLengkap;
use App\Models\VaksinasiPcv;
use App\Models\AsiEksklusif;
use App\Models\BalitaGiziBuruk;
use App\Models\Artikel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DinkesController extends Controller
{
    public function index(Request $request)
    {
        $tahunTersedia = \App\Models\KasusPneumonia::getDaftarTahun();
        $tahun = $request->input('tahun', count($tahunTersedia) > 0 ? $tahunTersedia[0] : date('Y'));

        // 1. Top KPI Metrics
        $statKasus = \App\Models\KasusPneumonia::getStatistikBeranda($tahun);
        $totalKasus = $statKasus['total_kasus'];
        $cakupanPersen = $statKasus['cakupan_persen_val'];

        $prioritas = \App\Models\PrioritasIntervensi::hitungPrioritas($tahun);
        $jmlPrioritasTinggi = count($prioritas['kategori_stat']['Tinggi'] ?? []);
        
        $totalPuskesmas = \App\Models\Puskesmas::count();
        $bulanIni = date('n');
        $pkmReported = \App\Models\KasusPneumonia::where('tahun', $tahun)->where('bulan', $bulanIni)->distinct('puskesmas_id')->count('puskesmas_id');
        $persentasePelaporan = $totalPuskesmas > 0 ? round(($pkmReported / $totalPuskesmas) * 100, 1) : 0;

        // 2. Visual Charts (Line & Donut)
        $grafikData = \App\Models\KasusPneumonia::getGrafikDataUtama($tahun);
        $trenBulanan = $grafikData['tren_cakupan']['values'] ?? array_fill(0, 12, 0);
        $kasusUmur = $grafikData['kasus_umur']['values'] ?? [0, 0];

        // 3. Leaderboards
        $rekapanPkm = \App\Models\KasusPneumonia::getAgregasiPerPuskesmas($tahun, null);
        $peringkatPuskesmas = $rekapanPkm->sortByDesc('kasus');
        
        $peringkatCakupan = $rekapanPkm->map(function($item) {
            $item->cakupan_persen = $item->target > 0 ? round(($item->kasus / $item->target) * 100, 1) : 0;
            return $item;
        })->sortByDesc('cakupan_persen');

        $daftarPrioritas = [];
        if (isset($prioritas['detail_kecamatan'])) {
            foreach ($prioritas['detail_kecamatan'] as $kec => $data) {
                $data['kecamatan'] = $kec;
                $daftarPrioritas[] = $data;
            }
            usort($daftarPrioritas, function($a, $b) {
                return $b['total_skor'] <=> $a['total_skor']; // Descending by score
            });
        }

        if ($request->ajax()) {
            return view('dinkes.partials.dashboard_content', compact(
                'tahun', 'totalKasus', 'cakupanPersen', 'jmlPrioritasTinggi',
                'totalPuskesmas', 'pkmReported', 'persentasePelaporan',
                'trenBulanan', 'kasusUmur',
                'peringkatPuskesmas', 'peringkatCakupan', 'daftarPrioritas'
            ));
        }

        return view('dinkes.dashboard', compact(
            'tahun', 'tahunTersedia', 'totalKasus', 'cakupanPersen', 'jmlPrioritasTinggi',
            'totalPuskesmas', 'pkmReported', 'persentasePelaporan',
            'trenBulanan', 'kasusUmur',
            'peringkatPuskesmas', 'peringkatCakupan', 'daftarPrioritas'
        ));
    }

    // ==========================================


    public function indikator()
    {
        $indikatorTahunan = IndikatorTahunan::orderBy('tahun', 'desc')->get();

        return view('dinkes.indikator', compact('indikatorTahunan'));
    }

    public function storeIndikator(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|unique:indikator_tahunans,tahun',
            'standar' => 'required|numeric|min:0|max:100',
        ], [
            'tahun.unique' => 'Data untuk tahun ini sudah ada.',
            'standar.max' => 'Standar maksimal adalah 100%.',
        ]);

        IndikatorTahunan::create([
            'tahun' => $request->tahun,
            'standar' => $request->standar,
        ]);

        // Catat jejak audit penambahan Standar Cakupan
        \App\Models\AuditLog::catat(
            'CREATE',
            'Standar Cakupan',
            "Menambahkan Standar Cakupan Penemuan Pneumonia tahun {$request->tahun} sebesar {$request->standar}%.",
            null,
            ['tahun' => $request->tahun, 'standar' => $request->standar . '%']
        );

        return redirect()->back()->with('success', 'Data standar cakupan penemuan pneumonia pada balita berhasil ditambahkan.');
    }

    public function updateIndikator(Request $request, $id)
    {
        $indikator = IndikatorTahunan::findOrFail($id);
        $oldData = ['tahun' => $indikator->tahun, 'standar' => $indikator->standar . '%'];

        $request->validate([
            'tahun' => 'required|integer|unique:indikator_tahunans,tahun,' . $id,
            'standar' => 'required|numeric|min:0|max:100',
        ], [
            'tahun.unique' => 'Data untuk tahun ini sudah ada.',
            'standar.max' => 'Standar maksimal adalah 100%.',
        ]);

        $indikator->update([
            'tahun' => $request->tahun,
            'standar' => $request->standar,
        ]);

        // Catat jejak audit perubahan Standar Cakupan
        \App\Models\AuditLog::catat(
            'UPDATE',
            'Standar Cakupan',
            "Memperbarui Standar Cakupan Penemuan Pneumonia tahun {$request->tahun} menjadi {$request->standar}%.",
            $oldData,
            ['tahun' => $request->tahun, 'standar' => $request->standar . '%']
        );

        return redirect()->back()->with('success', 'Data standar cakupan penemuan pneumonia pada balita berhasil diperbarui.');
    }

    public function destroyIndikator($id)
    {
        $indikator = IndikatorTahunan::findOrFail($id);
        $oldData = ['tahun' => $indikator->tahun, 'standar' => $indikator->standar . '%'];
        $indikator->delete();

        // Catat jejak audit penghapusan Standar Cakupan
        \App\Models\AuditLog::catat(
            'DELETE',
            'Standar Cakupan',
            "Menghapus Standar Cakupan Penemuan Pneumonia tahun {$oldData['tahun']}.",
            $oldData,
            null
        );

        return redirect()->back()->with('success', 'Data standar cakupan penemuan pneumonia pada balita berhasil dihapus.');
    }

    // Helper untuk mengekstrak 31 Kecamatan dari GeoJSON
    private function getGeojsonKecamatanList()
    {
        $geojsonPath = public_path('misc/kecamatan-jember.geojson');
        $kecamatanList = [];

        if (file_exists($geojsonPath)) {
            $geojson = json_decode(file_get_contents($geojsonPath), true);
            if (isset($geojson['features']) && is_array($geojson['features'])) {
                foreach ($geojson['features'] as $feature) {
                    $props = $feature['properties'] ?? [];
                    $nama = $props['NAME_3'] ?? $props['name'] ?? $props['NAMOBJ'] ?? null;
                    if ($nama) {
                        $kecamatanList[] = trim($nama);
                    }
                }
                $kecamatanList = array_values(array_unique($kecamatanList));
                sort($kecamatanList);
            }
        }

        if (empty($kecamatanList)) {
            $kecamatanList = [
                'Ajung', 'Ambulu', 'Arjasa', 'Balung', 'Bangsalsari', 'Gumukmas', 'Jelbuk', 'Jenggawah',
                'Jombang', 'Kalisat', 'Kaliwates', 'Kencong', 'Ledokombo', 'Mayang', 'Mumbulsari', 'Pakusari',
                'Panti', 'Patrang', 'Puger', 'Rambipuji', 'Semboro', 'Silo', 'Sukorambi', 'Sukowono',
                'Sumberbaru', 'Sumberjambe', 'Sumbersari', 'Tanggul', 'Tempurejo', 'Umbulsari', 'Wuluhan'
            ];
        }

        return $kecamatanList;
    }

    private function getMonthNames()
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
    }

    // Master Data - Puskesmas
    public function puskesmas()
    {
        $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();
        $kecamatanList = $this->getGeojsonKecamatanList();

        return view('dinkes.puskesmas', compact('puskesmasList', 'kecamatanList'));
    }

    public function storePuskesmas(Request $request)
    {
        $request->validate([
            'kecamatan' => 'required|string|max:255',
            'nama_puskesmas' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $pkm = Puskesmas::create([
            'kecamatan' => $request->kecamatan,
            'nama_puskesmas' => $request->nama_puskesmas,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Catat jejak audit penambahan Master Puskesmas
        \App\Models\AuditLog::catat(
            'CREATE',
            'Master Puskesmas',
            "Menambahkan data Puskesmas baru: {$pkm->nama_puskesmas} (Kec. {$pkm->kecamatan}).",
            null,
            ['kecamatan' => $pkm->kecamatan, 'nama_puskesmas' => $pkm->nama_puskesmas, 'latitude' => $pkm->latitude, 'longitude' => $pkm->longitude]
        );

        return redirect()->back()->with('success', 'Data Puskesmas berhasil ditambahkan.');
    }

    public function updatePuskesmas(Request $request, $id)
    {
        $puskesmas = Puskesmas::findOrFail($id);
        $oldData = [
            'kecamatan' => $puskesmas->kecamatan,
            'nama_puskesmas' => $puskesmas->nama_puskesmas,
            'latitude' => $puskesmas->latitude,
            'longitude' => $puskesmas->longitude,
        ];

        $request->validate([
            'kecamatan' => 'required|string|max:255',
            'nama_puskesmas' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $puskesmas->update([
            'kecamatan' => $request->kecamatan,
            'nama_puskesmas' => $request->nama_puskesmas,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Catat jejak audit pembaruan Master Puskesmas
        \App\Models\AuditLog::catat(
            'UPDATE',
            'Master Puskesmas',
            "Memperbarui data Puskesmas {$puskesmas->nama_puskesmas} (Kec. {$puskesmas->kecamatan}).",
            $oldData,
            ['kecamatan' => $puskesmas->kecamatan, 'nama_puskesmas' => $puskesmas->nama_puskesmas, 'latitude' => $puskesmas->latitude, 'longitude' => $puskesmas->longitude]
        );

        return redirect()->back()->with('success', 'Data Puskesmas berhasil diperbarui.');
    }

    public function destroyPuskesmas($id)
    {
        $puskesmas = Puskesmas::findOrFail($id);
        $oldData = ['kecamatan' => $puskesmas->kecamatan, 'nama_puskesmas' => $puskesmas->nama_puskesmas];
        $puskesmas->delete();

        // Catat jejak audit penghapusan Master Puskesmas
        \App\Models\AuditLog::catat(
            'DELETE',
            'Master Puskesmas',
            "Menghapus data Puskesmas {$oldData['nama_puskesmas']} (Kec. {$oldData['kecamatan']}).",
            $oldData,
            null
        );

        return redirect()->back()->with('success', 'Data Puskesmas berhasil dihapus.');
    }

    // Master Data - User
    public function user()
    {
        $users = User::with('puskesmas')->orderedByRoleAndLocation()->get();
        $puskesmasList = Puskesmas::orderBy('nama_puskesmas', 'asc')->get();
        $assignedPuskesmasIds = User::whereNotNull('puskesmas_id')->pluck('puskesmas_id')->toArray();

        return view('dinkes.user', compact('users', 'puskesmasList', 'assignedPuskesmasIds'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:dinkes,puskesmas',
            'puskesmas_id' => [
                'nullable',
                'required_if:role,puskesmas',
                'exists:puskesmases,id',
                Rule::unique('users', 'puskesmas_id')->where(function ($query) {
                    return $query->whereNotNull('puskesmas_id');
                }),
            ],
        ], [
            'email.unique' => 'Email/Username ini sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
            'puskesmas_id.required_if' => 'Puskesmas wajib dipilih untuk role Petugas Puskesmas.',
            'puskesmas_id.unique' => 'Puskesmas ini sudah memiliki akun terdaftar. Setiap Puskesmas hanya boleh memiliki 1 akun.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'puskesmas_id' => $request->role === 'puskesmas' ? $request->puskesmas_id : null,
        ]);

        return redirect()->back()->with('success', 'Data User berhasil ditambahkan.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:dinkes,puskesmas',
            'puskesmas_id' => [
                'nullable',
                'required_if:role,puskesmas',
                'exists:puskesmases,id',
                Rule::unique('users', 'puskesmas_id')->ignore($id)->where(function ($query) {
                    return $query->whereNotNull('puskesmas_id');
                }),
            ],
        ], [
            'email.unique' => 'Email/Username ini sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
            'puskesmas_id.required_if' => 'Puskesmas wajib dipilih untuk role Petugas Puskesmas.',
            'puskesmas_id.unique' => 'Puskesmas ini sudah memiliki akun terdaftar. Setiap Puskesmas hanya boleh memiliki 1 akun.',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'puskesmas_id' => $request->role === 'puskesmas' ? $request->puskesmas_id : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Data User berhasil diperbarui.');
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() == $user->id) {
            return redirect()->back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang digunakan.']);
        }

        $user->delete();

        return redirect()->back()->with('success', 'Data User berhasil dihapus.');
    }

    // Master Data - Kepadatan Penduduk (Tabel Periode Tahun)
    public function kepadatan()
    {
        $kecamatanList = $this->getGeojsonKecamatanList();
        $totalKecamatan = count($kecamatanList);

        $allYears = KepadatanPenduduk::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun')->toArray();

        $periodeList = [];
        foreach ($allYears as $y) {
            $filledCount = KepadatanPenduduk::where('tahun', $y)
                ->whereNotNull('kepadatan_penduduk')
                ->where('kepadatan_penduduk', '!=', '')
                ->count();

            $status = ($filledCount >= $totalKecamatan) ? 'Lengkap' : 'Belum Lengkap';

            $periodeList[] = [
                'tahun' => $y,
                'status' => $status,
                'filled_count' => $filledCount,
                'total_count' => $totalKecamatan,
            ];
        }

        return view('dinkes.kepadatan', compact('periodeList'));
    }

    public function storeTahunKepadatan(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        $tahun = $request->tahun;
        $kecamatanList = $this->getGeojsonKecamatanList();

        foreach ($kecamatanList as $kec) {
            KepadatanPenduduk::firstOrCreate([
                'tahun' => $tahun,
                'kecamatan' => $kec,
            ]);
        }

        // Catat jejak audit penambahan periode tahun Kepadatan Penduduk
        \App\Models\AuditLog::catat(
            'CREATE',
            'Kepadatan Penduduk',
            "Menambahkan periode tahun {$tahun} pada data Kepadatan Penduduk."
        );

        return redirect()->route('dinkes.kepadatan.edit', $tahun)
            ->with('success', "Periode tahun {$tahun} berhasil ditambahkan. Silakan isi data kepadatan penduduk.");
    }

    public function editKepadatan($tahun)
    {
        $kecamatanList = $this->getGeojsonKecamatanList();

        $existingRecords = KepadatanPenduduk::where('tahun', $tahun)
            ->get()
            ->keyBy('kecamatan');

        return view('dinkes.kepadatan_edit', compact('tahun', 'kecamatanList', 'existingRecords'));
    }

    public function updateKepadatan(Request $request, $tahun)
    {
        $request->validate([
            'kepadatan' => 'required|array',
        ]);

        $kepadatanData = $request->kepadatan;
        $existingMap = KepadatanPenduduk::where('tahun', $tahun)->pluck('kepadatan_penduduk', 'kecamatan')->toArray();
        $oldChanged = [];
        $newChanged = [];
        $descParts = [];

        foreach ($kepadatanData as $kecamatan => $val) {
            $newVal = ($val !== null && $val !== '') ? (float)$val : null;
            $oldVal = isset($existingMap[$kecamatan]) && $existingMap[$kecamatan] !== null ? (float)$existingMap[$kecamatan] : null;
            if ($oldVal !== $newVal) {
                $oldStr = $oldVal === null ? 'Kosong' : (string)$oldVal;
                $newStr = $newVal === null ? 'Kosong' : (string)$newVal;
                $oldChanged['Kec. ' . $kecamatan] = $oldStr;
                $newChanged['Kec. ' . $kecamatan] = $newStr;
                $descParts[] = "Kec. {$kecamatan} ({$oldStr} → {$newStr})";
            }

            KepadatanPenduduk::updateOrCreate(
                [
                    'tahun' => $tahun,
                    'kecamatan' => $kecamatan,
                ],
                [
                    'kepadatan_penduduk' => ($val !== null && $val !== '') ? $val : null,
                ]
            );
        }

        // Catat jejak audit pembaruan Kepadatan Penduduk secara spesifik
        if (!empty($descParts)) {
            $ringkasan = count($descParts) <= 3
                ? implode(', ', $descParts)
                : implode(', ', array_slice($descParts, 0, 3)) . ' dan ' . (count($descParts) - 3) . ' Kecamatan lainnya';
            \App\Models\AuditLog::catat(
                'UPDATE',
                'Kepadatan Penduduk',
                "Admin Dinkes memperbarui data Kepadatan Penduduk tahun {$tahun} pada {$ringkasan}.",
                $oldChanged,
                $newChanged
            );
        }

        return redirect()->route('dinkes.kepadatan')
            ->with('success', "Data Kepadatan Penduduk tahun {$tahun} berhasil diperbarui.");
    }

    public function destroyKepadatanTahun($tahun)
    {
        KepadatanPenduduk::where('tahun', $tahun)->delete();

        // Catat jejak audit penghapusan periode tahun Kepadatan Penduduk
        \App\Models\AuditLog::catat(
            'DELETE',
            'Kepadatan Penduduk',
            "Menghapus seluruh data Kepadatan Penduduk periode tahun {$tahun}."
        );

        return redirect()->route('dinkes.kepadatan')
            ->with('success', "Data Kepadatan Penduduk tahun {$tahun} berhasil dihapus.");
    }

    // Master Data - Target Penemuan Kasus Pneumonia per Puskesmas (Tabel Periode Tahunan seperti Faktor Risiko)
    public function targetPenemuanKasus()
    {
        // Menghitung jumlah total Puskesmas terdaftar
        $totalPuskesmas = Puskesmas::count();

        // Query mengambil seluruh daftar tahun yang memiliki data target penemuan kasus
        $allYears = TargetPenemuanKasus::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun')->toArray();

        $periodeList = [];
        foreach ($allYears as $y) {
            // Menghitung jumlah puskesmas yang telah terisi target penemuannya pada tahun bersangkutan
            $filledCount = TargetPenemuanKasus::where('tahun', $y)
                ->whereNotNull('target_penemuan')
                ->where('target_penemuan', '>', 0)
                ->count();

            // Status data dikatakan 'Lengkap' jika seluruh 31 puskesmas sudah terisi
            $status = ($totalPuskesmas > 0 && $filledCount >= $totalPuskesmas) ? 'Lengkap' : 'Belum Lengkap';

            $periodeList[] = [
                'tahun' => $y,
                'status' => $status,
                'filled_count' => $filledCount,
                'total_count' => $totalPuskesmas,
            ];
        }

        return view('dinkes.target_penemuan_kasus', compact('periodeList'));
    }

    public function storeTahunTargetPenemuanKasus(Request $request)
    {
        // Validasi input tahun periode
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        $tahun = $request->tahun;
        $puskesmasList = Puskesmas::all();

        // Inisialisasi record awal target penemuan kasus untuk setiap puskesmas
        foreach ($puskesmasList as $pkm) {
            TargetPenemuanKasus::firstOrCreate([
                'tahun' => $tahun,
                'puskesmas_id' => $pkm->id,
            ]);
        }

        return redirect()->route('dinkes.target_kasus.edit', $tahun)
            ->with('success', "Periode tahun {$tahun} berhasil didaftarkan. Silakan isi data target penemuan kasus per puskesmas.");
    }

    public function editTargetPenemuanKasus($tahun)
    {
        // Mengambil seluruh daftar Puskesmas di Jember terurut kecamatan & nama
        $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();

        // Mengambil data record target penemuan kasus pada tahun terkait
        $existingRecords = TargetPenemuanKasus::where('tahun', $tahun)
            ->get()
            ->keyBy('puskesmas_id');

        return view('dinkes.target_penemuan_kasus_edit', compact('tahun', 'puskesmasList', 'existingRecords'));
    }

    public function updateTargetPenemuanKasus(Request $request, $tahun)
    {
        // Validasi input data target per puskesmas
        $request->validate([
            'target' => 'required|array',
        ]);

        $targetData = $request->target;
        $existingMap = TargetPenemuanKasus::where('tahun', $tahun)->pluck('target_penemuan', 'puskesmas_id')->toArray();
        $pkmNames = Puskesmas::pluck('nama_puskesmas', 'id')->toArray();
        $oldChanged = [];
        $newChanged = [];
        $descParts = [];

        // Simpan / perbarui nilai target penemuan kasus untuk setiap puskesmas
        foreach ($targetData as $puskesmasId => $val) {
            $newVal = ($val !== null && $val !== '') ? (int)$val : null;
            $oldVal = isset($existingMap[$puskesmasId]) && $existingMap[$puskesmasId] !== null ? (int)$existingMap[$puskesmasId] : null;
            if ($oldVal !== $newVal) {
                $namaPkm = $pkmNames[$puskesmasId] ?? "ID {$puskesmasId}";
                $oldStr = $oldVal === null ? 'Kosong' : (string)$oldVal;
                $newStr = $newVal === null ? 'Kosong' : (string)$newVal;
                $oldChanged['Puskesmas ' . $namaPkm] = $oldStr;
                $newChanged['Puskesmas ' . $namaPkm] = $newStr;
                $descParts[] = "Puskesmas {$namaPkm} ({$oldStr} → {$newStr})";
            }

            TargetPenemuanKasus::updateOrCreate(
                [
                    'tahun' => $tahun,
                    'puskesmas_id' => $puskesmasId,
                ],
                [
                    'target_penemuan' => ($val !== null && $val !== '') ? $val : null,
                ]
            );
        }

        // Catat jejak audit pembaruan Target Penemuan Kasus secara spesifik
        if (!empty($descParts)) {
            $ringkasan = count($descParts) <= 3
                ? implode(', ', $descParts)
                : implode(', ', array_slice($descParts, 0, 3)) . ' dan ' . (count($descParts) - 3) . ' Puskesmas lainnya';
            \App\Models\AuditLog::catat(
                'UPDATE',
                'Target Penemuan Kasus',
                "Admin Dinkes memperbarui Target Penemuan Kasus Pneumonia tahun {$tahun} pada {$ringkasan}.",
                $oldChanged,
                $newChanged
            );
        }

        return redirect()->route('dinkes.target_kasus')
            ->with('success', "Data Target Penemuan Kasus Pneumonia tahun {$tahun} berhasil disimpan.");
    }

    public function destroyTargetPenemuanKasusTahun($tahun)
    {
        // Menghapus seluruh record target penemuan kasus untuk tahun terkait
        TargetPenemuanKasus::where('tahun', $tahun)->delete();

        // Catat jejak audit penghapusan Target Penemuan Kasus
        \App\Models\AuditLog::catat(
            'DELETE',
            'Target Penemuan Kasus',
            "Menghapus seluruh data Target Penemuan Kasus Pneumonia periode tahun {$tahun}."
        );

        return redirect()->route('dinkes.target_kasus')
            ->with('success', "Data Target Penemuan Kasus Pneumonia tahun {$tahun} berhasil dihapus.");
    }

    // Master Data - Populasi Balita per Puskesmas (Tabel Periode Tahunan seperti Faktor Risiko)
    public function populasiBalita()
    {
        // Menghitung jumlah total Puskesmas terdaftar
        $totalPuskesmas = Puskesmas::count();

        // Query mengambil seluruh daftar tahun yang memiliki data populasi balita
        $allYears = PopulasiBalita::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun')->toArray();

        $periodeList = [];
        foreach ($allYears as $y) {
            // Menghitung jumlah puskesmas yang telah terisi data populasinya pada tahun bersangkutan
            $filledCount = PopulasiBalita::where('tahun', $y)
                ->whereNotNull('populasi_balita')
                ->where('populasi_balita', '>', 0)
                ->count();

            // Status data dikatakan 'Lengkap' jika seluruh 31 puskesmas sudah terisi
            $status = ($totalPuskesmas > 0 && $filledCount >= $totalPuskesmas) ? 'Lengkap' : 'Belum Lengkap';

            $periodeList[] = [
                'tahun' => $y,
                'status' => $status,
                'filled_count' => $filledCount,
                'total_count' => $totalPuskesmas,
            ];
        }

        return view('dinkes.populasi_balita', compact('periodeList'));
    }

    public function storeTahunPopulasiBalita(Request $request)
    {
        // Validasi input tahun periode
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        $tahun = $request->tahun;
        $puskesmasList = Puskesmas::all();

        // Inisialisasi record awal populasi balita untuk setiap puskesmas
        foreach ($puskesmasList as $pkm) {
            PopulasiBalita::firstOrCreate([
                'tahun' => $tahun,
                'puskesmas_id' => $pkm->id,
            ]);
        }

        return redirect()->route('dinkes.populasi.edit', $tahun)
            ->with('success', "Periode tahun {$tahun} berhasil didaftarkan. Silakan isi data populasi balita per puskesmas.");
    }

    public function editPopulasiBalita($tahun)
    {
        // Mengambil seluruh daftar Puskesmas di Jember terurut kecamatan & nama
        $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();

        // Mengambil data record populasi balita pada tahun terkait
        $existingRecords = PopulasiBalita::where('tahun', $tahun)
            ->get()
            ->keyBy('puskesmas_id');

        return view('dinkes.populasi_balita_edit', compact('tahun', 'puskesmasList', 'existingRecords'));
    }

    public function updatePopulasiBalita(Request $request, $tahun)
    {
        // Validasi input data populasi per puskesmas
        $request->validate([
            'populasi' => 'required|array',
        ]);

        $populasiData = $request->populasi;
        $existingMap = PopulasiBalita::where('tahun', $tahun)->pluck('populasi_balita', 'puskesmas_id')->toArray();
        $pkmNames = Puskesmas::pluck('nama_puskesmas', 'id')->toArray();
        $oldChanged = [];
        $newChanged = [];
        $descParts = [];

        // Simpan / perbarui nilai populasi balita untuk setiap puskesmas
        foreach ($populasiData as $puskesmasId => $val) {
            $newVal = ($val !== null && $val !== '') ? (int)$val : null;
            $oldVal = isset($existingMap[$puskesmasId]) && $existingMap[$puskesmasId] !== null ? (int)$existingMap[$puskesmasId] : null;
            if ($oldVal !== $newVal) {
                $namaPkm = $pkmNames[$puskesmasId] ?? "ID {$puskesmasId}";
                $oldStr = $oldVal === null ? 'Kosong' : (string)$oldVal;
                $newStr = $newVal === null ? 'Kosong' : (string)$newVal;
                $oldChanged['Puskesmas ' . $namaPkm] = $oldStr;
                $newChanged['Puskesmas ' . $namaPkm] = $newStr;
                $descParts[] = "Puskesmas {$namaPkm} ({$oldStr} → {$newStr})";
            }

            PopulasiBalita::updateOrCreate(
                [
                    'tahun' => $tahun,
                    'puskesmas_id' => $puskesmasId,
                ],
                [
                    'populasi_balita' => ($val !== null && $val !== '') ? $val : null,
                ]
            );
        }

        // Catat jejak audit pembaruan Populasi Balita secara spesifik
        if (!empty($descParts)) {
            $ringkasan = count($descParts) <= 3
                ? implode(', ', $descParts)
                : implode(', ', array_slice($descParts, 0, 3)) . ' dan ' . (count($descParts) - 3) . ' Puskesmas lainnya';
            \App\Models\AuditLog::catat(
                'UPDATE',
                'Populasi Balita',
                "Admin Dinkes memperbarui Populasi Balita tahun {$tahun} pada {$ringkasan}.",
                $oldChanged,
                $newChanged
            );
        }

        return redirect()->route('dinkes.populasi')
            ->with('success', "Data Populasi Balita tahun {$tahun} berhasil disimpan.");
    }

    public function destroyPopulasiBalitaTahun($tahun)
    {
        // Menghapus seluruh record populasi balita untuk tahun terkait
        PopulasiBalita::where('tahun', $tahun)->delete();

        // Catat jejak audit penghapusan Populasi Balita
        \App\Models\AuditLog::catat(
            'DELETE',
            'Populasi Balita',
            "Menghapus seluruh data Populasi Balita periode tahun {$tahun}."
        );

        return redirect()->route('dinkes.populasi')
            ->with('success', "Data Populasi Balita tahun {$tahun} berhasil dihapus.");
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Langkah 1: Daftar Tahun)
    public function kasusPneumonia()
    {
        $totalPuskesmas = Puskesmas::count();

        $allYears = KasusPneumonia::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun')->toArray();

        $periodeList = [];
        foreach ($allYears as $y) {
            $completeMonthsCount = KasusPneumonia::getCompleteMonthsCountDinkes($y, $totalPuskesmas);

            // Hitung status kelengkapan data per tahun
            $status = ($completeMonthsCount >= 12) ? 'Lengkap' : 'Belum Lengkap';

            // Hitung jumlah record yang sudah terverifikasi pada tahun ini (12 bulan x jumlah Puskesmas)
            $totalExpectedRecords = $totalPuskesmas * 12;
            $verifiedCount = KasusPneumonia::where('tahun', $y)
                ->where('is_verified', true)
                ->count();

            // Status verifikasi tahun bernilai true jika seluruh 12 bulan dan seluruh Puskesmas sudah terverifikasi
            $isVerified = ($totalExpectedRecords > 0 && $verifiedCount >= $totalExpectedRecords);

            $periodeList[] = [
                'tahun' => $y,
                'status' => $status,
                'is_verified' => $isVerified,
                'complete_months' => $completeMonthsCount,
            ];
        }

        return view('dinkes.kasus_pneumonia', compact('periodeList'));
    }

    public function storeTahunKasusPneumonia(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        $tahun = $request->tahun;
        $puskesmasList = Puskesmas::all();

        for ($b = 1; $b <= 12; $b++) {
            foreach ($puskesmasList as $pkm) {
                KasusPneumonia::firstOrCreate([
                    'tahun' => $tahun,
                    'bulan' => $b,
                    'puskesmas_id' => $pkm->id,
                ]);
            }
        }

        return redirect()->route('dinkes.kasus_pneumonia.bulan', $tahun)
            ->with('success', "Periode tahun {$tahun} berhasil ditambahkan. Silakan pilih bulan untuk mengisi data.");
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Langkah 2: Daftar Bulan per Tahun)
    public function bulanKasusPneumonia($tahun)
    {
        $totalPuskesmas = Puskesmas::count();
        $monthNames = $this->getMonthNames();

        $bulanList = [];
        for ($b = 1; $b <= 12; $b++) {
            $filledCount = KasusPneumonia::where('tahun', $tahun)
                ->where('bulan', $b)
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
                ->count();

            // Hitung status kelengkapan data per Puskesmas
            $status = ($totalPuskesmas > 0 && $filledCount >= $totalPuskesmas) ? 'Lengkap' : 'Belum Lengkap';

            // Hitung jumlah Puskesmas yang sudah terverifikasi pada bulan ini
            $verifiedCount = KasusPneumonia::where('tahun', $tahun)
                ->where('bulan', $b)
                ->where('is_verified', true)
                ->count();

            // Status verifikasi bulan bernilai true jika seluruh Puskesmas sudah terverifikasi
            $isVerified = ($totalPuskesmas > 0 && $verifiedCount >= $totalPuskesmas);

            // Cek status deadline pengisian kasus bulan ini
            $deadlineInfo = \App\Models\PengaturanDeadline::checkDeadlineStatus($tahun, $b, 'kasus');

            $bulanList[] = [
                'bulan_num' => $b,
                'bulan_name' => $monthNames[$b],
                'status' => $status,
                'filled_count' => $filledCount,
                'verified_count' => $verifiedCount,
                'is_verified' => $isVerified,
                'total_count' => $totalPuskesmas,
                'deadline_info' => $deadlineInfo,
            ];
        }

        return view('dinkes.kasus_pneumonia_bulan', compact('tahun', 'bulanList'));
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Rekapan Tahunan Akumulasi 12 Bulan)
    public function rekapanKasusPneumoniaTahun($tahun)
    {
        // Memanggil logika agregasi model KasusPneumonia untuk mendapatkan rekapan 1 tahun penuh (Tampilkan semua data)
        $rekapanData = KasusPneumonia::getRekapanTahunanPerPuskesmas($tahun, null, null, null, false);

        return view('dinkes.kasus_pneumonia_rekapan', compact('tahun', 'rekapanData'));
    }

    // Data Kasus - Kasus Pneumonia pada Balita (Langkah 3: Form Input Puskesmas per Bulan)
    public function editKasusPneumoniaBulan($tahun, $bulan)
    {
        $monthNames = $this->getMonthNames();
        $namaBulan = $monthNames[$bulan] ?? "Bulan {$bulan}";

        $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();

        $existingRecords = KasusPneumonia::where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->get()
            ->keyBy('puskesmas_id');

        // Memuat acuan master data Populasi Balita & Target Penemuan Kasus untuk tahun bersangkutan
        $populasiMasterMap = PopulasiBalita::getPopulasiBalitaMap($tahun);
        $targetMasterMap = TargetPenemuanKasus::getTargetPenemuanMap($tahun);

        return view('dinkes.kasus_pneumonia_edit', compact('tahun', 'bulan', 'namaBulan', 'puskesmasList', 'existingRecords', 'populasiMasterMap', 'targetMasterMap'));
    }

    public function updateKasusPneumoniaBulan(Request $request, $tahun, $bulan)
    {
        $puskesmasList = Puskesmas::all();

        $targetPenemuan = $request->input('target_penemuan_kasus_pneumonia', []);
        $pneumoniaKurang1L = $request->input('pneumonia_kurang_1_l', []);
        $pneumoniaKurang1P = $request->input('pneumonia_kurang_1_p', []);
        $pneumonia15L = $request->input('pneumonia_1_5_l', []);
        $pneumonia15P = $request->input('pneumonia_1_5_p', []);
        $pneumoniaBeratKurang1L = $request->input('pneumonia_berat_kurang_1_l', []);
        $pneumoniaBeratKurang1P = $request->input('pneumonia_berat_kurang_1_p', []);
        $pneumoniaBerat15L = $request->input('pneumonia_berat_1_5_l', []);
        $pneumoniaBerat15P = $request->input('pneumonia_berat_1_5_p', []);
        $populasiBalita = $request->input('populasi_balita', []);
        $jumlahKematian = $request->input('jumlah_kematian', []);

        // Ambil input data status verifikasi per Puskesmas
        $isVerified = $request->input('is_verified', []);

        // Ambil data sebelumnya untuk mencatat rincian perubahan pada Audit Trail
        $existingMap = KasusPneumonia::where('tahun', $tahun)->where('bulan', $bulan)->get()->keyBy('puskesmas_id');
        $updatedMap = [];

        foreach ($puskesmasList as $pkm) {
            $id = $pkm->id;
            $getVal = function($arr, $key) {
                return isset($arr[$key]) && $arr[$key] !== '' ? $arr[$key] : null;
            };

            $updatedMap[$id] = KasusPneumonia::updateOrCreate(
                [
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'puskesmas_id' => $id,
                ],
                [
                    'target_penemuan_kasus_pneumonia' => $getVal($targetPenemuan, $id),
                    'pneumonia_kurang_1_l' => $getVal($pneumoniaKurang1L, $id),
                    'pneumonia_kurang_1_p' => $getVal($pneumoniaKurang1P, $id),
                    'pneumonia_1_5_l' => $getVal($pneumonia15L, $id),
                    'pneumonia_1_5_p' => $getVal($pneumonia15P, $id),
                    'pneumonia_berat_kurang_1_l' => $getVal($pneumoniaBeratKurang1L, $id),
                    'pneumonia_berat_kurang_1_p' => $getVal($pneumoniaBeratKurang1P, $id),
                    'pneumonia_berat_1_5_l' => $getVal($pneumoniaBerat15L, $id),
                    'pneumonia_berat_1_5_p' => $getVal($pneumoniaBerat15P, $id),
                    'populasi_balita' => $getVal($populasiBalita, $id),
                    'jumlah_kematian' => $getVal($jumlahKematian, $id),
                    // Menyimpan status verifikasi individual per record Puskesmas
                    'is_verified' => isset($isVerified[$id]) ? (bool)$isVerified[$id] : false,
                ]
            );
        }

        // Catat jejak audit secara terpisah antara perubahan angka (UPDATE) dan perubahan status verifikasi (VERIFY)
        $namaBulan = $this->getMonthNames()[$bulan] ?? "Bulan {$bulan}";
        \App\Models\AuditLog::catatPerubahanKasusDinkes($tahun, $bulan, $namaBulan, $existingMap, $updatedMap, $puskesmasList);

        return redirect()->route('dinkes.kasus_pneumonia.bulan', $tahun)
            ->with('success', "Data Kasus Pneumonia pada Balita bulan {$this->getMonthNames()[$bulan]} {$tahun} berhasil diperbarui.");
    }

    public function toggleVerifikasiKasusPneumonia($tahun)
    {
        $records = KasusPneumonia::where('tahun', $tahun)->get();
        if ($records->isEmpty()) {
            return redirect()->back()->withErrors(['error' => 'Data tidak ditemukan.']);
        }

        $currentState = $records->first()->is_verified;
        $newState = !$currentState;

        KasusPneumonia::where('tahun', $tahun)->update(['is_verified' => $newState]);

        $statusText = $newState ? 'terverifikasi' : 'batal diverifikasi';

        // Catat jejak audit verifikasi tahunan Kasus Pneumonia oleh Dinkes
        \App\Models\AuditLog::catat(
            'VERIFY',
            'Kasus Pneumonia',
            "Admin Dinkes mengubah status verifikasi Kasus Pneumonia tahun {$tahun} menjadi {$statusText}."
        );

        return redirect()->route('dinkes.kasus_pneumonia')
            ->with('success', "Status verifikasi tahun {$tahun} berhasil diubah menjadi {$statusText}.");
    }

    public function destroyKasusPneumoniaTahun($tahun)
    {
        KasusPneumonia::where('tahun', $tahun)->delete();

        // Catat jejak audit penghapusan periode tahun Kasus Pneumonia
        \App\Models\AuditLog::catat(
            'DELETE',
            'Kasus Pneumonia',
            "Admin Dinkes menghapus seluruh data Kasus Pneumonia periode tahun {$tahun}."
        );

        return redirect()->route('dinkes.kasus_pneumonia')
            ->with('success', "Data Kasus Pneumonia pada Balita tahun {$tahun} berhasil dihapus.");
    }

    // Data Faktor Risiko (Imunisasi, PCV, ASI, Gizi Buruk)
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

    public function faktorRisiko($tipe)
    {
        $title = $this->getFaktorRisikoTitle($tipe);
        $model = $this->getFaktorRisikoModel($tipe);
        $totalPuskesmas = Puskesmas::count();

        $allYears = $model::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun')->toArray();

        $periodeList = [];
        foreach ($allYears as $y) {
            if ($tipe === 'imunisasi' || $tipe === 'pcv') {
                $filledCount = $model::where('tahun', $y)
                    ->where(function($q) {
                        $q->whereNotNull('surviving_infant')
                          ->orWhereNotNull('total_capaian');
                    })
                    ->count();

                $status = ($totalPuskesmas > 0 && $filledCount >= $totalPuskesmas) ? 'Lengkap' : 'Belum Lengkap';
                $verifiedCount = $model::where('tahun', $y)->where('is_verified', true)->count();
                $isVerified = ($totalPuskesmas > 0 && $verifiedCount >= $totalPuskesmas);
            } elseif ($tipe === 'asi') {
                $filledCount = AsiEksklusif::where('tahun', $y)
                    ->where(function($q) {
                        $q->whereNotNull('jumlah_sasaran')
                          ->orWhereNotNull('total_capaian');
                    })
                    ->count();

                $status = ($totalPuskesmas > 0 && $filledCount >= $totalPuskesmas) ? 'Lengkap' : 'Belum Lengkap';
                $verifiedCount = AsiEksklusif::where('tahun', $y)->where('is_verified', true)->count();
                $isVerified = ($totalPuskesmas > 0 && $verifiedCount >= $totalPuskesmas);
            } elseif ($tipe === 'gizi_buruk') {
                $filledCount = BalitaGiziBuruk::where('tahun', $y)
                    ->where(function($q) {
                        $q->whereNotNull('jumlah_sasaran')
                          ->orWhereNotNull('total_wasting');
                    })
                    ->count();

                $status = ($totalPuskesmas > 0 && $filledCount >= $totalPuskesmas) ? 'Lengkap' : 'Belum Lengkap';
                $verifiedCount = BalitaGiziBuruk::where('tahun', $y)->where('is_verified', true)->count();
                $isVerified = ($totalPuskesmas > 0 && $verifiedCount >= $totalPuskesmas);
            } else {
                $item = $model::where('tahun', $y)->first();
                $status = $item->status ?? 'Belum Lengkap';
                $isVerified = $item->is_verified ?? false;
            }

            $periodeList[] = [
                'tahun' => $y,
                'status' => $status,
                'is_verified' => $isVerified,
            ];
        }

        return view('dinkes.faktor_risiko', compact('tipe', 'title', 'periodeList'));
    }

    public function storeTahunFaktorRisiko(Request $request, $tipe)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        $tahun = $request->tahun;
        $model = $this->getFaktorRisikoModel($tipe);

        $existing = $model::where('tahun', $tahun)->first();
        if ($existing) {
            return redirect()->back()->withErrors(['error' => "Periode tahun {$tahun} sudah ada."]);
        }

        if ($tipe === 'imunisasi' || $tipe === 'pcv' || $tipe === 'asi' || $tipe === 'gizi_buruk') {
            $puskesmasList = Puskesmas::all();
            foreach ($puskesmasList as $pkm) {
                $model::firstOrCreate([
                    'tahun' => $tahun,
                    'puskesmas_id' => $pkm->id,
                ]);
            }
        } else {
            $model::create([
                'tahun' => $tahun,
                'status' => 'Belum Lengkap',
                'is_verified' => false,
            ]);
        }

        return redirect()->route('dinkes.faktor_risiko.edit', [$tipe, $tahun])
            ->with('success', "Periode tahun {$tahun} berhasil ditambahkan.");
    }

    public function editFaktorRisiko($tipe, $tahun)
    {
        $title = $this->getFaktorRisikoTitle($tipe);

        if ($tipe === 'imunisasi') {
            $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();

            $existingRecords = ImunisasiDasarLengkap::where('tahun', $tahun)
                ->get()
                ->keyBy('puskesmas_id');

            return view('dinkes.faktor_risiko_imunisasi_edit', compact('tipe', 'title', 'tahun', 'puskesmasList', 'existingRecords'));
        }

        if ($tipe === 'pcv') {
            $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();

            $existingRecords = VaksinasiPcv::where('tahun', $tahun)
                ->get()
                ->keyBy('puskesmas_id');

            return view('dinkes.faktor_risiko_pcv_edit', compact('tipe', 'title', 'tahun', 'puskesmasList', 'existingRecords'));
        }

        if ($tipe === 'asi') {
            $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();

            $existingRecords = AsiEksklusif::where('tahun', $tahun)
                ->get()
                ->keyBy('puskesmas_id');

            return view('dinkes.faktor_risiko_asi_edit', compact('tipe', 'title', 'tahun', 'puskesmasList', 'existingRecords'));
        }

        if ($tipe === 'gizi_buruk') {
            $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();

            $existingRecords = BalitaGiziBuruk::where('tahun', $tahun)
                ->get()
                ->keyBy('puskesmas_id');

            return view('dinkes.faktor_risiko_gizi_buruk_edit', compact('tipe', 'title', 'tahun', 'puskesmasList', 'existingRecords'));
        }

        $model = $this->getFaktorRisikoModel($tipe);
        $record = $model::where('tahun', $tahun)->firstOrFail();

        return view('dinkes.faktor_risiko_edit', compact('tipe', 'title', 'tahun', 'record'));
    }

    public function updateFaktorRisiko(Request $request, $tipe, $tahun)
    {
        $isVerified = $request->input('is_verified', []);

        if ($tipe === 'imunisasi') {
            $puskesmasList = Puskesmas::all();
            $existingMap = ImunisasiDasarLengkap::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $updatedMap = [];
            $surviving = $request->input('surviving_infant', []);
            $capaian = $request->input('total_capaian', []);

            foreach ($puskesmasList as $pkm) {
                $id = $pkm->id;
                $s = isset($surviving[$id]) && $surviving[$id] !== '' ? (int)$surviving[$id] : null;
                $c = isset($capaian[$id]) && $capaian[$id] !== '' ? (int)$capaian[$id] : null;

                $persen = null;
                if ($s !== null && $c !== null && $s > 0) {
                    $persen = round(($c / $s) * 100, 2);
                }

                $updatedMap[$id] = ImunisasiDasarLengkap::updateOrCreate(
                    ['tahun' => $tahun, 'puskesmas_id' => $id],
                    [
                        'surviving_infant' => $s,
                        'total_capaian' => $c,
                        'persentase_idl' => $persen,
                        'is_verified' => isset($isVerified[$id]) ? (bool)$isVerified[$id] : false,
                    ]
                );
            }

            // Catat jejak audit secara terpisah antara perubahan angka (UPDATE) dan perubahan status verifikasi (VERIFY)
            \App\Models\AuditLog::catatPerubahanFaktorRisikoDinkes(
                'imunisasi',
                'Persentase Imunisasi Dasar Lengkap',
                $tahun,
                $existingMap,
                $updatedMap,
                $puskesmasList
            );

            return redirect()->route('dinkes.faktor_risiko', 'imunisasi')
                ->with('success', "Data Persentase Imunisasi Dasar Lengkap tahun {$tahun} berhasil diperbarui.");
        }

        if ($tipe === 'pcv') {
            $puskesmasList = Puskesmas::all();
            $existingMap = VaksinasiPcv::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $updatedMap = [];
            $surviving = $request->input('surviving_infant', []);
            $capaian = $request->input('total_capaian', []);

            foreach ($puskesmasList as $pkm) {
                $id = $pkm->id;
                $s = isset($surviving[$id]) && $surviving[$id] !== '' ? (int)$surviving[$id] : null;
                $c = isset($capaian[$id]) && $capaian[$id] !== '' ? (int)$capaian[$id] : null;

                $persen = null;
                if ($s !== null && $c !== null && $s > 0) {
                    $persen = round(($c / $s) * 100, 2);
                }

                $updatedMap[$id] = VaksinasiPcv::updateOrCreate(
                    ['tahun' => $tahun, 'puskesmas_id' => $id],
                    [
                        'surviving_infant' => $s,
                        'total_capaian' => $c,
                        'persentase_pcv' => $persen,
                        'is_verified' => isset($isVerified[$id]) ? (bool)$isVerified[$id] : false,
                    ]
                );
            }

            // Catat jejak audit secara terpisah antara perubahan angka (UPDATE) dan perubahan status verifikasi (VERIFY)
            \App\Models\AuditLog::catatPerubahanFaktorRisikoDinkes(
                'pcv',
                'Persentase Vaksinasi PCV',
                $tahun,
                $existingMap,
                $updatedMap,
                $puskesmasList
            );

            return redirect()->route('dinkes.faktor_risiko', 'pcv')
                ->with('success', "Data Persentase Vaksinasi PCV tahun {$tahun} berhasil diperbarui.");
        }

        if ($tipe === 'asi') {
            $puskesmasList = Puskesmas::all();
            $existingMap = AsiEksklusif::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $updatedMap = [];
            $sasaran = $request->input('jumlah_sasaran', []);
            $capaian = $request->input('total_capaian', []);

            foreach ($puskesmasList as $pkm) {
                $id = $pkm->id;
                $s = isset($sasaran[$id]) && $sasaran[$id] !== '' ? (int)$sasaran[$id] : null;
                $c = isset($capaian[$id]) && $capaian[$id] !== '' ? (int)$capaian[$id] : null;

                $persen = null;
                if ($s !== null && $c !== null && $s > 0) {
                    $persen = round(($c / $s) * 100, 2);
                }

                $updatedMap[$id] = AsiEksklusif::updateOrCreate(
                    ['tahun' => $tahun, 'puskesmas_id' => $id],
                    [
                        'jumlah_sasaran' => $s,
                        'total_capaian' => $c,
                        'persentase_asi' => $persen,
                        'is_verified' => isset($isVerified[$id]) ? (bool)$isVerified[$id] : false,
                    ]
                );
            }

            // Catat jejak audit secara terpisah antara perubahan angka (UPDATE) dan perubahan status verifikasi (VERIFY)
            \App\Models\AuditLog::catatPerubahanFaktorRisikoDinkes(
                'asi',
                'Persentase Pemberian ASI Eksklusif',
                $tahun,
                $existingMap,
                $updatedMap,
                $puskesmasList
            );

            return redirect()->route('dinkes.faktor_risiko', 'asi')
                ->with('success', "Data Persentase Pemberian ASI Eksklusif tahun {$tahun} berhasil diperbarui.");
        }

        if ($tipe === 'gizi_buruk') {
            $puskesmasList = Puskesmas::all();
            $existingMap = BalitaGiziBuruk::where('tahun', $tahun)->get()->keyBy('puskesmas_id');
            $updatedMap = [];
            $sasaran = $request->input('jumlah_sasaran', []);
            $wasting = $request->input('total_wasting', []);

            foreach ($puskesmasList as $pkm) {
                $id = $pkm->id;
                $s = isset($sasaran[$id]) && $sasaran[$id] !== '' ? (int)$sasaran[$id] : null;
                $u = isset($wasting[$id]) && $wasting[$id] !== '' ? (int)$wasting[$id] : null;

                $persen = null;
                if ($s !== null && $u !== null && $s > 0) {
                    $persen = round(($u / $s) * 100, 2);
                }

                $updatedMap[$id] = BalitaGiziBuruk::updateOrCreate(
                    ['tahun' => $tahun, 'puskesmas_id' => $id],
                    [
                        'jumlah_sasaran' => $s,
                        'total_wasting' => $u,
                        'persentase_wasting' => $persen,
                        'is_verified' => isset($isVerified[$id]) ? (bool)$isVerified[$id] : false,
                    ]
                );
            }

            // Catat jejak audit secara terpisah antara perubahan angka (UPDATE) dan perubahan status verifikasi (VERIFY)
            \App\Models\AuditLog::catatPerubahanFaktorRisikoDinkes(
                'gizi_buruk',
                'Prevalensi Balita Gizi Buruk (Wasting)',
                $tahun,
                $existingMap,
                $updatedMap,
                $puskesmasList
            );

            return redirect()->route('dinkes.faktor_risiko', 'gizi_buruk')
                ->with('success', "Data Prevalensi Balita Gizi Buruk (Underweight) tahun {$tahun} berhasil diperbarui.");
        }

        return redirect()->route('dinkes.faktor_risiko', $tipe)
            ->with('success', "Data tahun {$tahun} berhasil diperbarui.");
    }

    public function toggleVerifikasiFaktorRisiko($tipe, $tahun)
    {
        $model = $this->getFaktorRisikoModel($tipe);

        $record = $model::where('tahun', $tahun)->get();
        if ($record->isEmpty()) {
            return redirect()->back()->withErrors(['error' => 'Data tidak ditemukan.']);
        }

        $currentState = $record->first()->is_verified;
        $newState = !$currentState;

        $model::where('tahun', $tahun)->update(['is_verified' => $newState]);

        $statusText = $newState ? 'terverifikasi' : 'batal diverifikasi';

        // Catat jejak audit verifikasi Faktor Risiko oleh Dinkes
        $judulFaktor = $this->getFaktorRisikoTitle($tipe);
        \App\Models\AuditLog::catat(
            'VERIFY',
            $judulFaktor,
            "Admin Dinkes mengubah status verifikasi {$judulFaktor} tahun {$tahun} menjadi {$statusText}."
        );

        return redirect()->route('dinkes.faktor_risiko', $tipe)
            ->with('success', "Status verifikasi tahun {$tahun} berhasil diubah menjadi {$statusText}.");
    }

    public function destroyFaktorRisikoTahun($tipe, $tahun)
    {
        $model = $this->getFaktorRisikoModel($tipe);
        $model::where('tahun', $tahun)->delete();

        // Catat jejak audit penghapusan periode tahun Faktor Risiko
        $judulFaktor = $this->getFaktorRisikoTitle($tipe);
        \App\Models\AuditLog::catat(
            'DELETE',
            $judulFaktor,
            "Admin Dinkes menghapus seluruh data {$judulFaktor} periode tahun {$tahun}."
        );

        return redirect()->route('dinkes.faktor_risiko', $tipe)
            ->with('success', "Data tahun {$tahun} berhasil dihapus.");
    }

    // Master Data - Artikel & Berita
    public function artikel()
    {
        $artikels = Artikel::orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();

        return view('dinkes.artikel', compact('artikels'));
    }

    public function createArtikel()
    {
        return view('dinkes.artikel_create');
    }

    public function storeArtikel(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'penulis' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'ringkasan' => 'required|string',
            'konten' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $slugBase = Str::slug($request->judul);
        $slug = $slugBase;
        $counter = 1;
        while (Artikel::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $counter;
            $counter++;
        }

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/artikel'), $filename);
            $gambarPath = 'uploads/artikel/' . $filename;
        }

        Artikel::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'kategori' => $request->kategori,
            'penulis' => $request->penulis,
            'tanggal' => $request->tanggal,
            'ringkasan' => $request->ringkasan,
            'konten' => $request->konten,
            'gambar' => $gambarPath,
            'is_published' => $request->has('is_published') ? (bool)$request->is_published : false,
        ]);

        // Catat jejak audit penambahan Artikel & Berita
        \App\Models\AuditLog::catat(
            'CREATE',
            'Artikel & Berita',
            "Menambahkan artikel baru berjudul \"{$request->judul}\" (Kategori: {$request->kategori}).",
            null,
            ['judul' => $request->judul, 'kategori' => $request->kategori, 'penulis' => $request->penulis]
        );

        return redirect()->route('dinkes.artikel')->with('success', 'Artikel & Berita berhasil ditambahkan.');
    }

    public function editArtikel($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('dinkes.artikel_edit', compact('artikel'));
    }

    public function updateArtikel(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);
        $oldArtikel = ['judul' => $artikel->judul, 'kategori' => $artikel->kategori, 'penulis' => $artikel->penulis];

        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'penulis' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'ringkasan' => 'required|string',
            'konten' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $slugBase = Str::slug($request->judul);
        $slug = $slugBase;
        $counter = 1;
        while (Artikel::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $slugBase . '-' . $counter;
            $counter++;
        }

        $data = [
            'judul' => $request->judul,
            'slug' => $slug,
            'kategori' => $request->kategori,
            'penulis' => $request->penulis,
            'tanggal' => $request->tanggal,
            'ringkasan' => $request->ringkasan,
            'konten' => $request->konten,
            'is_published' => $request->has('is_published') ? (bool)$request->is_published : false,
        ];

        if ($request->has('remove_gambar') && $request->remove_gambar) {
            if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
                @unlink(public_path($artikel->gambar));
            }
            $data['gambar'] = null;
        } elseif ($request->hasFile('gambar')) {
            if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
                @unlink(public_path($artikel->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/artikel'), $filename);
            $data['gambar'] = 'uploads/artikel/' . $filename;
        }

        $artikel->update($data);

        // Catat jejak audit pembaruan Artikel & Berita
        \App\Models\AuditLog::catat(
            'UPDATE',
            'Artikel & Berita',
            "Memperbarui artikel berjudul \"{$artikel->judul}\".",
            $oldArtikel,
            ['judul' => $artikel->judul, 'kategori' => $artikel->kategori, 'penulis' => $artikel->penulis]
        );

        return redirect()->route('dinkes.artikel')->with('success', 'Artikel & Berita berhasil diperbarui.');
    }

    public function destroyArtikel($id)
    {
        $artikel = Artikel::findOrFail($id);
        $oldArtikel = ['judul' => $artikel->judul, 'kategori' => $artikel->kategori, 'penulis' => $artikel->penulis];
        $artikel->delete();

        // Catat jejak audit penghapusan Artikel & Berita
        \App\Models\AuditLog::catat(
            'DELETE',
            'Artikel & Berita',
            "Menghapus artikel berjudul \"{$oldArtikel['judul']}\".",
            $oldArtikel,
            null
        );

        return redirect()->route('dinkes.artikel')->with('success', 'Artikel & Berita berhasil dihapus.');
    }

    // ===== FUNGSI PENGATURAN DEADLINE (DINKES) =====
    public function storeDeadline(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'bulan' => 'nullable|integer',
            'tipe' => 'required|string',
            'tanggal_deadline' => 'nullable',
            'action' => 'nullable|string',
        ]);

        if ($request->input('action') === 'reset') {
            \App\Models\PengaturanDeadline::where('tahun', (int)$request->tahun)
                ->where('bulan', $request->filled('bulan') ? (int)$request->bulan : null)
                ->where('tipe', $request->tipe)
                ->delete();

            // Catat jejak audit reset deadline pengisian
            \App\Models\AuditLog::catat(
                'DEADLINE',
                'Deadline Pengisian',
                "Admin Dinkes me-reset (menghapus) batas waktu pengisian data periode bulan {$request->bulan} tahun {$request->tahun}."
            );

            return redirect()->back()->with('success', 'Batas waktu (deadline) berhasil di-reset (dihapus).');
        }

        $request->validate([
            'tanggal_deadline' => 'required|date',
        ]);

        \App\Models\PengaturanDeadline::updateOrCreate(
            [
                'tahun' => (int)$request->tahun,
                'bulan' => $request->filled('bulan') ? (int)$request->bulan : null,
                'tipe' => $request->tipe,
            ],
            [
                'tanggal_deadline' => $request->tanggal_deadline,
                'is_unlocked' => false, // Reset unlock ketika tanggal deadline baru disimpan
            ]
        );

        // Catat jejak audit pengaturan deadline baru
        \App\Models\AuditLog::catat(
            'DEADLINE',
            'Deadline Pengisian',
            "Admin Dinkes mengatur batas waktu (deadline) pengisian data periode bulan {$request->bulan} tahun {$request->tahun} pada {$request->tanggal_deadline}."
        );

        return redirect()->back()->with('success', 'Batas waktu (deadline) pengisian data berhasil diperbarui.');
    }

    public function toggleUnlockDeadline(Request $request)
    {
        $request->validate([
            'record_id' => 'required|integer|exists:pengaturan_deadlines,id',
        ]);

        $dl = \App\Models\PengaturanDeadline::findOrFail($request->record_id);
        $dl->is_unlocked = !$dl->is_unlocked;
        $dl->save();

        $statusText = $dl->is_unlocked ? 'dibuka kembali (dispensasi)' : 'dikunci kembali';

        // Catat jejak audit buka/kunci dispensasi deadline
        \App\Models\AuditLog::catat(
            'DEADLINE',
            'Deadline Pengisian',
            "Admin Dinkes mengubah status akses deadline periode bulan {$dl->bulan} tahun {$dl->tahun} menjadi {$statusText}."
        );

        return redirect()->back()->with('success', "Akses pengisian data berhasil {$statusText}.");
    }
}
