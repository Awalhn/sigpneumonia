<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Puskesmas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SuperadminController extends Controller
{
    // Halaman Dashboard Superadmin
    public function index()
    {
        // Hitung statistik pengguna & puskesmas
        $totalUser = User::count();
        $totalPuskesmas = Puskesmas::count();
        $totalDinkes = User::where('role', 'dinkes')->count();
        $totalPetugasPuskesmas = User::where('role', 'puskesmas')->count();
        $totalSuperadmin = User::where('role', 'superadmin')->count();

        return view('superadmin.dashboard', compact(
            'totalUser',
            'totalPuskesmas',
            'totalDinkes',
            'totalPetugasPuskesmas',
            'totalSuperadmin'
        ));
    }

    // Halaman Master Data User (Superadmin)
    public function user()
    {
        $users = User::with('puskesmas')->orderedByRoleAndLocation()->get();
        $puskesmasList = Puskesmas::orderBy('nama_puskesmas', 'asc')->get();
        $assignedPuskesmasIds = User::whereNotNull('puskesmas_id')->pluck('puskesmas_id')->toArray();

        return view('superadmin.user', compact('users', 'puskesmasList', 'assignedPuskesmasIds'));
    }

    // Halaman Master Data Puskesmas (Superadmin)
    public function puskesmas()
    {
        $puskesmasList = Puskesmas::orderBy('kecamatan', 'asc')->orderBy('nama_puskesmas', 'asc')->get();
        $kecamatanList = $this->getGeojsonKecamatanList();

        return view('superadmin.puskesmas', compact('puskesmasList', 'kecamatanList'));
    }

    // Helper untuk mengekstrak daftar Kecamatan Jember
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

    // Simpan User Baru
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:superadmin,dinkes,puskesmas',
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

        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }

    // Update Data User
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:superadmin,dinkes,puskesmas',
            'puskesmas_id' => [
                'nullable',
                'required_if:role,puskesmas',
                'exists:puskesmases,id',
                Rule::unique('users', 'puskesmas_id')->ignore($user->id)->where(function ($query) {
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
            $request->validate([
                'password' => 'min:6',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Data user berhasil diperbarui.');
    }

    // Hapus User
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        // Mencegah superadmin menghapus dirinya sendiri jika sedang login
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }
}
