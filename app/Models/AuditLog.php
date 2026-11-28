<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'nama_user',
        'role',
        'aksi',
        'modul',
        'deskripsi',
        'data_lama',
        'data_baru',
        'ip_address',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
    ];

    // ===== RELASI ELOQUENT =====

    /**
     * Relasi ke Model User (Pelaku aktivitas)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ===== ACCESSOR ATTRIBUTES (HELPER TAMPILAN PER RECORD) =====

    /**
     * Accessor: Mendapatkan warna dan ikon badge berdasarkan jenis aksi
     */
    public function getBadgeAksiAttribute()
    {
        // Pemetaan warna latar, warna teks, dan ikon untuk masing-masing jenis aksi audit
        return match (strtoupper($this->aksi)) {
            'LOGIN'       => ['bg' => '#e0f2fe', 'color' => '#0369a1', 'icon' => 'fa-sign-in-alt', 'label' => 'Login'],
            'LOGOUT'      => ['bg' => '#f1f5f9', 'color' => '#475569', 'icon' => 'fa-sign-out-alt', 'label' => 'Logout'],
            'IMPERSONATE' => ['bg' => '#fef3c7', 'color' => '#b45309', 'icon' => 'fa-user-secret', 'label' => 'Impersonate'],
            'CREATE'      => ['bg' => '#dcfce7', 'color' => '#15803d', 'icon' => 'fa-plus-circle', 'label' => 'Tambah Data'],
            'UPDATE'      => ['bg' => '#dbeafe', 'color' => '#1d4ed8', 'icon' => 'fa-edit', 'label' => 'Ubah Data'],
            'VERIFY'      => ['bg' => '#d1fae5', 'color' => '#047857', 'icon' => 'fa-check-double', 'label' => 'Verifikasi'],
            'DEADLINE'    => ['bg' => '#e0e7ff', 'color' => '#4338ca', 'icon' => 'fa-clock', 'label' => 'Deadline'],
            'BACKUP'      => ['bg' => '#f3e8ff', 'color' => '#7e22ce', 'icon' => 'fa-database', 'label' => 'Backup DB'],
            'DELETE'      => ['bg' => '#fee2e2', 'color' => '#b91c1c', 'icon' => 'fa-trash-alt', 'label' => 'Hapus Data'],
            default       => ['bg' => '#f1f5f9', 'color' => '#334155', 'icon' => 'fa-info-circle', 'label' => $this->aksi],
        };
    }

    /**
     * Accessor: Mendapatkan label dan warna badge untuk role pengguna
     */
    public function getBadgeRoleAttribute()
    {
        // Pemetaan warna badge berdasarkan role pengguna
        return match (strtolower($this->role)) {
            'superadmin' => ['bg' => '#ede9fe', 'color' => '#6d28d9', 'label' => 'Superadmin'],
            'dinkes'     => ['bg' => '#e0f2fe', 'color' => '#0284c7', 'label' => 'Admin Dinkes'],
            'puskesmas'  => ['bg' => '#ccfbf1', 'color' => '#0f766e', 'label' => 'Petugas Puskesmas'],
            default      => ['bg' => '#f1f5f9', 'color' => '#475569', 'label' => ucfirst($this->role)],
        };
    }

    // ===== LOGIKA MODEL: PENCATATAN & QUERY AUDIT TRAIL =====

    /**
     * Logika Model: Mencatat aktivitas pengguna ke tabel audit_logs secara aman
     */
    public static function catat(
        string $aksi,
        string $modul,
        string $deskripsi,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        $customUser = null
    ) {
        try {
            // Pastikan tabel audit_logs sudah tersedia di database
            if (!Schema::hasTable('audit_logs')) {
                return null;
            }

            $user = $customUser ?: auth()->user();
            $namaUser = 'Sistem / Guest';
            $role = 'guest';
            $userId = null;

            if ($user) {
                $userId = $user->id;
                $role = $user->role ?? 'user';
                $namaUser = $user->name;

                // Tambahkan keterangan nama Puskesmas jika user adalah petugas puskesmas
                if ($role === 'puskesmas' && $user->puskesmas) {
                    $namaUser .= ' (Puskesmas ' . $user->puskesmas->nama_puskesmas . ')';
                }
                // Tambahkan penanda jika aksi dilakukan dalam mode Impersonate Superadmin
                if (session()->has('impersonator_id')) {
                    $namaUser .= ' [Via Impersonate]';
                }
            }

            return self::create([
                'user_id'    => $userId,
                'nama_user'  => $namaUser,
                'role'       => $role,
                'aksi'       => strtoupper($aksi),
                'modul'      => $modul,
                'deskripsi'  => $deskripsi,
                'data_lama'  => !empty($dataLama) ? $dataLama : null,
                'data_baru'  => !empty($dataBaru) ? $dataBaru : null,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan transaksi utama apabila terjadi kendala pencatatan log
            return null;
        }
    }

    /**
     * Logika Model: Mengambil daftar log audit dengan filter Role, Aksi, dan Kata Kunci
     */
    public static function getFilteredLogs($role = null, $aksi = null, $search = null, $perPage = 25)
    {
        $query = self::orderBy('created_at', 'desc')->orderBy('id', 'desc');

        // Filter berdasarkan role pengguna
        if (!empty($role)) {
            $query->where('role', $role);
        }

        // Filter berdasarkan jenis aksi
        if (!empty($aksi)) {
            $query->where('aksi', strtoupper($aksi));
        }

        // Filter berdasarkan kata kunci pencarian (nama user, modul, atau deskripsi)
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_user', 'like', "%{$search}%")
                  ->orWhere('modul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Logika Model: Menghitung ringkasan statistik kartu KPI pada halaman Audit Trail Superadmin
     */
    public static function getStatistikAudit()
    {
        return [
            'total_log'       => self::count(),
            'hari_ini'        => self::whereDate('created_at', today())->count(),
            'perubahan_data'  => self::whereIn('aksi', ['CREATE', 'UPDATE', 'DELETE'])->count(),
            'verifikasi_lock' => self::whereIn('aksi', ['VERIFY', 'DEADLINE'])->count(),
        ];
    }

    /**
     * Logika Model: Mencatat secara terpisah perubahan angka (UPDATE) dan perubahan status verifikasi (VERIFY)
     * pada form Kasus Pneumonia Bulanan Dinkes dengan rincian spesifik per Puskesmas & kolom.
     */
    public static function catatPerubahanKasusDinkes($tahun, $bulan, $namaBulan, $existingMap, $updatedMap, $puskesmasList)
    {
        $fieldLabels = [
            'pneumonia_kurang_1_l'       => 'Pneumonia <1 thn (L)',
            'pneumonia_kurang_1_p'       => 'Pneumonia <1 thn (P)',
            'pneumonia_1_5_l'            => 'Pneumonia 1-5 thn (L)',
            'pneumonia_1_5_p'            => 'Pneumonia 1-5 thn (P)',
            'pneumonia_berat_kurang_1_l' => 'Pneumonia Berat <1 thn (L)',
            'pneumonia_berat_kurang_1_p' => 'Pneumonia Berat <1 thn (P)',
            'pneumonia_berat_1_5_l'      => 'Pneumonia Berat 1-5 thn (L)',
            'pneumonia_berat_1_5_p'      => 'Pneumonia Berat 1-5 thn (P)',
            'jumlah_kematian'            => 'Jumlah Kematian',
        ];

        $updateDescParts = [];
        $updateOldData = [];
        $updateNewData = [];

        $verifyDescParts = [];
        $verifyOldData = [];
        $verifyNewData = [];

        foreach ($puskesmasList as $pkm) {
            $id = $pkm->id;
            $oldRec = $existingMap[$id] ?? null;
            $newRec = $updatedMap[$id] ?? null;
            if (!$newRec) continue;

            // 1. Cek perubahan angka pada tiap kolom kasus pneumonia
            $pkmChanges = [];
            foreach ($fieldLabels as $field => $label) {
                $oldVal = $oldRec ? $oldRec->$field : null;
                $newVal = $newRec->$field;

                $oldCompare = ($oldVal === null || $oldVal === '') ? null : (int)$oldVal;
                $newCompare = ($newVal === null || $newVal === '') ? null : (int)$newVal;

                if ($oldCompare !== $newCompare) {
                    $oldStr = $oldCompare === null ? 'Kosong' : (string)$oldCompare;
                    $newStr = $newCompare === null ? 'Kosong' : (string)$newCompare;
                    $pkmChanges[] = "{$label}: {$oldStr} → {$newStr}";
                    $updateOldData["{$pkm->nama_puskesmas} - {$label}"] = $oldStr;
                    $updateNewData["{$pkm->nama_puskesmas} - {$label}"] = $newStr;
                }
            }

            if (!empty($pkmChanges)) {
                $oldTot = $oldRec ? (int)$oldRec->total_pneumonia : 0;
                $newTot = (int)$newRec->total_pneumonia;
                if ($oldTot !== $newTot) {
                    $pkmChanges[] = "Total Kasus: {$oldTot} → {$newTot}";
                    $updateOldData["{$pkm->nama_puskesmas} - Total Kasus"] = $oldTot;
                    $updateNewData["{$pkm->nama_puskesmas} - Total Kasus"] = $newTot;
                }
                $updateDescParts[] = "Puskesmas {$pkm->nama_puskesmas} (" . implode(', ', $pkmChanges) . ")";
            }

            // 2. Cek perubahan status verifikasi secara terpisah
            $oldVerif = $oldRec ? (bool)$oldRec->is_verified : false;
            $newVerif = (bool)$newRec->is_verified;

            if ($oldVerif !== $newVerif) {
                $oldVerifStr = $oldVerif ? 'Terverifikasi' : 'Belum Verifikasi';
                $newVerifStr = $newVerif ? 'Terverifikasi' : 'Belum Verifikasi';
                $verifyDescParts[] = "Puskesmas {$pkm->nama_puskesmas} ({$oldVerifStr} → {$newVerifStr})";
                $verifyOldData["Puskesmas {$pkm->nama_puskesmas}"] = $oldVerifStr;
                $verifyNewData["Puskesmas {$pkm->nama_puskesmas}"] = $newVerifStr;
            }
        }

        // Catat log UPDATE jika ada perubahan angka kasus
        if (!empty($updateDescParts)) {
            $ringkasan = count($updateDescParts) <= 3
                ? implode('; ', $updateDescParts)
                : implode('; ', array_slice($updateDescParts, 0, 3)) . ' dan ' . (count($updateDescParts) - 3) . ' Puskesmas lainnya';

            self::catat(
                'UPDATE',
                'Kasus Pneumonia',
                "Admin Dinkes memperbarui data Kasus Pneumonia bulan {$namaBulan} {$tahun} pada {$ringkasan}.",
                $updateOldData,
                $updateNewData
            );
        }

        // Catat log VERIFY secara terpisah jika ada perubahan status verifikasi
        if (!empty($verifyDescParts)) {
            $ringkasanVerif = count($verifyDescParts) <= 3
                ? implode('; ', $verifyDescParts)
                : implode('; ', array_slice($verifyDescParts, 0, 3)) . ' dan ' . (count($verifyDescParts) - 3) . ' Puskesmas lainnya';

            self::catat(
                'VERIFY',
                'Kasus Pneumonia',
                "Admin Dinkes mengubah status verifikasi Kasus Pneumonia bulan {$namaBulan} {$tahun} pada {$ringkasanVerif}.",
                $verifyOldData,
                $verifyNewData
            );
        }
    }

    /**
     * Logika Model: Mencatat secara terpisah perubahan angka (UPDATE) dan perubahan status verifikasi (VERIFY)
     * pada form Faktor Risiko Dinkes (IDL, PCV, ASI, Gizi Buruk) dengan rincian spesifik per Puskesmas.
     */
    public static function catatPerubahanFaktorRisikoDinkes($tipe, $judulFaktor, $tahun, $existingMap, $updatedMap, $puskesmasList)
    {
        // Tentukan nama kolom sesuai tipe faktor risiko
        if ($tipe === 'imunisasi') {
            $fieldMap = [
                'surviving_infant' => 'Surviving Infant',
                'total_capaian'    => 'Total Capaian',
                'persentase_idl'   => 'Persentase IDL (%)',
            ];
        } elseif ($tipe === 'pcv') {
            $fieldMap = [
                'surviving_infant' => 'Surviving Infant',
                'total_capaian'    => 'Total Capaian',
                'persentase_pcv'   => 'Persentase PCV (%)',
            ];
        } elseif ($tipe === 'asi') {
            $fieldMap = [
                'jumlah_sasaran' => 'Jumlah Sasaran',
                'total_capaian'  => 'Bayi ASI Eksklusif',
                'persentase_asi' => 'Persentase ASI (%)',
            ];
        } else {
            $fieldMap = [
                'jumlah_sasaran'     => 'Balita Ditimbang',
                'total_wasting'      => 'Balita Wasting',
                'persentase_wasting' => 'Persentase Wasting (%)',
            ];
        }

        $updateDescParts = [];
        $updateOldData = [];
        $updateNewData = [];

        $verifyDescParts = [];
        $verifyOldData = [];
        $verifyNewData = [];

        foreach ($puskesmasList as $pkm) {
            $id = $pkm->id;
            $oldRec = $existingMap[$id] ?? null;
            $newRec = $updatedMap[$id] ?? null;
            if (!$newRec) continue;

            // 1. Cek perubahan angka pada tiap kolom faktor risiko
            $pkmChanges = [];
            foreach ($fieldMap as $field => $label) {
                $oldVal = $oldRec ? $oldRec->$field : null;
                $newVal = $newRec->$field;

                $isPercent = str_starts_with($field, 'persentase_');
                $oldCompare = ($oldVal === null || $oldVal === '') ? null : ($isPercent ? round((float)$oldVal, 2) : (int)$oldVal);
                $newCompare = ($newVal === null || $newVal === '') ? null : ($isPercent ? round((float)$newVal, 2) : (int)$newVal);

                if ($oldCompare !== $newCompare) {
                    $oldStr = $oldCompare === null ? 'Kosong' : ($isPercent ? $oldCompare . '%' : (string)$oldCompare);
                    $newStr = $newCompare === null ? 'Kosong' : ($isPercent ? $newCompare . '%' : (string)$newCompare);
                    $pkmChanges[] = "{$label}: {$oldStr} → {$newStr}";
                    $updateOldData["{$pkm->nama_puskesmas} - {$label}"] = $oldStr;
                    $updateNewData["{$pkm->nama_puskesmas} - {$label}"] = $newStr;
                }
            }

            if (!empty($pkmChanges)) {
                $updateDescParts[] = "Puskesmas {$pkm->nama_puskesmas} (" . implode(', ', $pkmChanges) . ")";
            }

            // 2. Cek perubahan status verifikasi secara terpisah
            $oldVerif = $oldRec ? (bool)$oldRec->is_verified : false;
            $newVerif = (bool)$newRec->is_verified;

            if ($oldVerif !== $newVerif) {
                $oldVerifStr = $oldVerif ? 'Terverifikasi' : 'Belum Verifikasi';
                $newVerifStr = $newVerif ? 'Terverifikasi' : 'Belum Verifikasi';
                $verifyDescParts[] = "Puskesmas {$pkm->nama_puskesmas} ({$oldVerifStr} → {$newVerifStr})";
                $verifyOldData["Puskesmas {$pkm->nama_puskesmas}"] = $oldVerifStr;
                $verifyNewData["Puskesmas {$pkm->nama_puskesmas}"] = $newVerifStr;
            }
        }

        // Catat log UPDATE jika ada perubahan angka (tanpa mencampur verifikasi)
        if (!empty($updateDescParts)) {
            $ringkasan = count($updateDescParts) <= 3
                ? implode('; ', $updateDescParts)
                : implode('; ', array_slice($updateDescParts, 0, 3)) . ' dan ' . (count($updateDescParts) - 3) . ' Puskesmas lainnya';

            self::catat(
                'UPDATE',
                $judulFaktor,
                "Admin Dinkes memperbarui data {$judulFaktor} tahun {$tahun} pada {$ringkasan}.",
                $updateOldData,
                $updateNewData
            );
        }

        // Catat log VERIFY secara terpisah jika ada perubahan status verifikasi
        if (!empty($verifyDescParts)) {
            $ringkasanVerif = count($verifyDescParts) <= 3
                ? implode('; ', $verifyDescParts)
                : implode('; ', array_slice($verifyDescParts, 0, 3)) . ' dan ' . (count($verifyDescParts) - 3) . ' Puskesmas lainnya';

            self::catat(
                'VERIFY',
                $judulFaktor,
                "Admin Dinkes mengubah status verifikasi {$judulFaktor} tahun {$tahun} pada {$ringkasanVerif}.",
                $verifyOldData,
                $verifyNewData
            );
        }
    }

    /**
     * Logika Model: Mencatat rincian perubahan spesifik (angka lama -> angka baru) saat Puskesmas menginput/mengedit Kasus Pneumonia
     */
    public static function catatPerubahanKasusPuskesmas($puskesmas, $tahun, $namaBulan, $oldRec, $newRec)
    {
        $fieldLabels = [
            'pneumonia_kurang_1_l'       => 'Pneumonia <1 thn (L)',
            'pneumonia_kurang_1_p'       => 'Pneumonia <1 thn (P)',
            'pneumonia_1_5_l'            => 'Pneumonia 1-5 thn (L)',
            'pneumonia_1_5_p'            => 'Pneumonia 1-5 thn (P)',
            'pneumonia_berat_kurang_1_l' => 'Pneumonia Berat <1 thn (L)',
            'pneumonia_berat_kurang_1_p' => 'Pneumonia Berat <1 thn (P)',
            'pneumonia_berat_1_5_l'      => 'Pneumonia Berat 1-5 thn (L)',
            'pneumonia_berat_1_5_p'      => 'Pneumonia Berat 1-5 thn (P)',
            'jumlah_kematian'            => 'Jumlah Kematian',
        ];

        $changes = [];
        $oldData = [];
        $newData = [];

        foreach ($fieldLabels as $field => $label) {
            $oldVal = $oldRec ? $oldRec->$field : null;
            $newVal = $newRec->$field;

            $oldCompare = ($oldVal === null || $oldVal === '') ? null : (int)$oldVal;
            $newCompare = ($newVal === null || $newVal === '') ? null : (int)$newVal;

            if ($oldCompare !== $newCompare) {
                $oldStr = $oldCompare === null ? 'Kosong' : (string)$oldCompare;
                $newStr = $newCompare === null ? 'Kosong' : (string)$newCompare;
                $changes[] = "{$label}: {$oldStr} → {$newStr}";
                $oldData[$label] = $oldStr;
                $newData[$label] = $newStr;
            }
        }

        $oldTot = $oldRec ? (int)$oldRec->total_pneumonia : 0;
        $newTot = (int)$newRec->total_pneumonia;
        if ($oldTot !== $newTot) {
            $changes[] = "Total Kasus: {$oldTot} → {$newTot}";
            $oldData['Total Kasus'] = $oldTot;
            $newData['Total Kasus'] = $newTot;
        }

        $detailText = !empty($changes) ? ' (' . implode(', ', $changes) . ')' : " (Total Kasus: {$newTot})";

        self::catat(
            'UPDATE',
            'Kasus Pneumonia',
            "Puskesmas {$puskesmas->nama_puskesmas} memperbarui data Kasus Pneumonia bulan {$namaBulan} {$tahun}{$detailText}.",
            !empty($oldData) ? $oldData : null,
            !empty($newData) ? $newData : null
        );
    }

    /**
     * Logika Model: Mencatat rincian perubahan spesifik (angka lama -> angka baru) saat Puskesmas menginput/mengedit Faktor Risiko
     */
    public static function catatPerubahanFaktorRisikoPuskesmas($puskesmas, $tipe, $judulFaktor, $tahun, $oldDataRaw, $newDataRaw)
    {
        if ($tipe === 'imunisasi') {
            $fieldMap = ['surviving_infant' => 'Surviving Infant', 'total_capaian' => 'Total Capaian', 'persentase_idl' => 'Persentase IDL (%)'];
        } elseif ($tipe === 'pcv') {
            $fieldMap = ['surviving_infant' => 'Surviving Infant', 'total_capaian' => 'Total Capaian', 'persentase_pcv' => 'Persentase PCV (%)'];
        } elseif ($tipe === 'asi') {
            $fieldMap = ['jumlah_sasaran' => 'Jumlah Sasaran', 'total_capaian' => 'Bayi ASI Eksklusif', 'persentase_asi' => 'Persentase ASI (%)'];
        } else {
            $fieldMap = ['jumlah_sasaran' => 'Balita Ditimbang', 'total_wasting' => 'Balita Wasting', 'persentase_wasting' => 'Persentase Wasting (%)'];
        }

        $changes = [];
        $oldData = [];
        $newData = [];

        foreach ($fieldMap as $field => $label) {
            $oldVal = $oldDataRaw[$field] ?? null;
            $newVal = $newDataRaw[$field] ?? null;

            $isPercent = str_starts_with($field, 'persentase_');
            $oldCompare = ($oldVal === null || $oldVal === '') ? null : ($isPercent ? round((float)$oldVal, 2) : (int)$oldVal);
            $newCompare = ($newVal === null || $newVal === '') ? null : ($isPercent ? round((float)$newVal, 2) : (int)$newVal);

            if ($oldCompare !== $newCompare) {
                $oldStr = $oldCompare === null ? 'Kosong' : ($isPercent ? $oldCompare . '%' : (string)$oldCompare);
                $newStr = $newCompare === null ? 'Kosong' : ($isPercent ? $newCompare . '%' : (string)$newCompare);
                $changes[] = "{$label}: {$oldStr} → {$newStr}";
                $oldData[$label] = $oldStr;
                $newData[$label] = $newStr;
            }
        }

        $detailText = !empty($changes) ? ' (' . implode(', ', $changes) . ')' : '';

        self::catat(
            'UPDATE',
            $judulFaktor,
            "Puskesmas {$puskesmas->nama_puskesmas} memperbarui data {$judulFaktor} tahun {$tahun}{$detailText}.",
            !empty($oldData) ? $oldData : null,
            !empty($newData) ? $newData : null
        );
    }
}
