<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Puskesmas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;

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

        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'puskesmas_id' => $request->role === 'puskesmas' ? $request->puskesmas_id : null,
        ]);

        // Catat jejak audit penambahan akun user baru
        \App\Models\AuditLog::catat(
            'CREATE',
            'Master User',
            "Menambahkan akun pengguna baru: {$newUser->name} ({$newUser->email}) dengan role {$newUser->role}.",
            null,
            ['name' => $newUser->name, 'email' => $newUser->email, 'role' => $newUser->role]
        );

        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }

    // Update Data User
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $oldData = ['name' => $user->name, 'email' => $user->email, 'role' => $user->role];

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

        // Catat jejak audit pembaruan akun user
        \App\Models\AuditLog::catat(
            'UPDATE',
            'Master User',
            "Memperbarui akun pengguna: {$user->name} ({$user->email}).",
            $oldData,
            ['name' => $user->name, 'email' => $user->email, 'role' => $user->role]
        );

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

        $deletedInfo = ['name' => $user->name, 'email' => $user->email, 'role' => $user->role];
        $user->delete();

        // Catat jejak audit penghapusan akun user
        \App\Models\AuditLog::catat(
            'DELETE',
            'Master User',
            "Menghapus akun pengguna: {$deletedInfo['name']} ({$deletedInfo['email']}).",
            $deletedInfo,
            null
        );

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    // --- FITUR BACKUP DATABASE ---
    
    // Halaman Backup (Log)
    public function backupIndex()
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $files = File::files($backupDir);
        
        $backups = [];
        foreach ($files as $file) {
            if ($file->getExtension() === 'sql') {
                $backups[] = [
                    'filename' => $file->getFilename(),
                    'size' => round($file->getSize() / 1024, 2) . ' KB',
                    'date' => date('Y-m-d H:i:s', $file->getMTime()),
                    'timestamp' => $file->getMTime()
                ];
            }
        }
        
        // Urutkan dari yang terbaru
        usort($backups, function($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        return view('superadmin.backup', compact('backups'));
    }

    // Eksekusi Backup (mysqldump)
    public function runBackup()
    {
        $dbHost = config('database.connections.mysql.host');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbName = config('database.connections.mysql.database');

        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $filename = "backup_sigpneumonia_" . date('Y-m-d_H-i-s') . ".sql";
        $path = $backupDir . '/' . $filename;
        
        // Cek jika ada password
        $passwordPart = $dbPass ? "--password=\"{$dbPass}\"" : "";
        
        // Deteksi lokasi mysqldump (khusus XAMPP Windows atau default PATH)
        $mysqldumpPath = 'mysqldump';
        if (file_exists('C:\xampp\mysql\bin\mysqldump.exe')) {
            $mysqldumpPath = 'C:\xampp\mysql\bin\mysqldump.exe';
        }
        
        $command = "\"{$mysqldumpPath}\" --user=\"{$dbUser}\" {$passwordPart} --host=\"{$dbHost}\" \"{$dbName}\" > \"{$path}\"";
        
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            return redirect()->back()->with('error', 'Proses backup gagal. Pastikan mysqldump tersedia di PATH sistem atau server.');
        }

        // Catat jejak audit pembuatan backup database
        \App\Models\AuditLog::catat(
            'BACKUP',
            'Backup Database',
            "Membuat file cadangan database baru: {$filename}."
        );

        return redirect()->back()->with('success', 'Backup database berhasil dibuat.');
    }

    // Unduh File Backup
    public function downloadBackup($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        if (File::exists($path)) {
            return response()->download($path);
        }
        return redirect()->back()->with('error', 'File backup tidak ditemukan.');
    }

    // Hapus File Backup
    public function deleteBackup($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        if (File::exists($path)) {
            File::delete($path);

            // Catat jejak audit penghapusan file backup database
            \App\Models\AuditLog::catat(
                'DELETE',
                'Backup Database',
                "Menghapus file cadangan database: {$filename}."
            );

            return redirect()->back()->with('success', 'File backup berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'File backup tidak ditemukan.');
    }

    // --- FITUR AUDIT TRAIL (LOG AKTIVITAS SISTEM) ---

    // Halaman Audit Trail Khusus Superadmin (Thin Controller)
    public function auditTrail(Request $request)
    {
        $role = $request->input('role');
        $aksi = $request->input('aksi');
        $search = $request->input('search');

        // Memanggil logika query dan statistik dari Model AuditLog
        $logs = \App\Models\AuditLog::getFilteredLogs($role, $aksi, $search, 25);
        $statistik = \App\Models\AuditLog::getStatistikAudit();

        return view('superadmin.audit_trail', compact('logs', 'statistik', 'role', 'aksi', 'search'));
    }
}
