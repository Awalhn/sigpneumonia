@extends('layouts.admin')

@section('title', 'Audit Trail (Log Aktivitas) - SIG Pneumonia')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Control <span>></span> Audit Trail (Log Aktivitas)
    </div>
@endsection

@section('content')
{{-- Baris Kartu Statistik Ringkasan Audit Trail --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
    {{-- Kartu 1: Total Log --}}
    <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #3b82f6;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background-color: #dbeafe; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
            <i class="fas fa-clipboard-list"></i>
        </div>
        <div>
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Total Aktivitas Tercatat</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">{{ number_format($statistik['total_log'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Kartu 2: Aktivitas Hari Ini --}}
    <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #10b981;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background-color: #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div>
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Aktivitas Hari Ini</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">{{ number_format($statistik['hari_ini'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Kartu 3: Perubahan Data --}}
    <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #f59e0b;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
            <i class="fas fa-edit"></i>
        </div>
        <div>
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Perubahan Data (Input/Edit/Hapus)</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">{{ number_format($statistik['perubahan_data'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Kartu 4: Verifikasi & Deadline --}}
    <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #6366f1;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background-color: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
            <i class="fas fa-user-check"></i>
        </div>
        <div>
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Verifikasi & Pengaturan Deadline</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">{{ number_format($statistik['verifikasi_lock'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

{{-- Kartu Tabel Utama Audit Trail --}}
<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
        <div>
            <h3 style="margin: 0; color: #1e293b; font-size: 1.25rem; font-weight: 700;">Riwayat Jejak Aktivitas Pengguna (Audit Trail)</h3>
            <p style="margin: 0.25rem 0 0 0; color: #64748b; font-size: 0.875rem;">
                Memantau seluruh aktivitas login, perubahan data kasus & faktor risiko, verifikasi Dinkes, serta manajemen sistem secara kronologis.
            </p>
        </div>
    </div>

    {{-- Baris Filter Role, Aksi, & Pencarian Kata Kunci --}}
    <form action="{{ route('superadmin.audit_trail') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; margin-bottom: 1.25rem; background-color: #f8fafc; padding: 1rem; border-radius: 10px; border: 1px solid #e2e8f0;">
        {{-- Filter Role --}}
        <div style="min-width: 180px;">
            <select name="role" class="filter-select" onchange="this.form.submit()">
                <option value="">-- Semua Role --</option>
                <option value="superadmin" {{ ($role ?? '') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                <option value="dinkes" {{ ($role ?? '') === 'dinkes' ? 'selected' : '' }}>Admin Dinkes</option>
                <option value="puskesmas" {{ ($role ?? '') === 'puskesmas' ? 'selected' : '' }}>Petugas Puskesmas</option>
            </select>
        </div>

        {{-- Filter Jenis Aksi --}}
        <div style="min-width: 190px;">
            <select name="aksi" class="filter-select" onchange="this.form.submit()">
                <option value="">-- Semua Jenis Aksi --</option>
                <option value="LOGIN" {{ ($aksi ?? '') === 'LOGIN' ? 'selected' : '' }}>Login</option>
                <option value="LOGOUT" {{ ($aksi ?? '') === 'LOGOUT' ? 'selected' : '' }}>Logout</option>
                <option value="IMPERSONATE" {{ ($aksi ?? '') === 'IMPERSONATE' ? 'selected' : '' }}>Impersonate</option>
                <option value="CREATE" {{ ($aksi ?? '') === 'CREATE' ? 'selected' : '' }}>Tambah Data (Create)</option>
                <option value="UPDATE" {{ ($aksi ?? '') === 'UPDATE' ? 'selected' : '' }}>Ubah Data (Update)</option>
                <option value="VERIFY" {{ ($aksi ?? '') === 'VERIFY' ? 'selected' : '' }}>Verifikasi Data</option>
                <option value="DEADLINE" {{ ($aksi ?? '') === 'DEADLINE' ? 'selected' : '' }}>Pengaturan Deadline</option>
                <option value="BACKUP" {{ ($aksi ?? '') === 'BACKUP' ? 'selected' : '' }}>Backup Database</option>
                <option value="DELETE" {{ ($aksi ?? '') === 'DELETE' ? 'selected' : '' }}>Hapus Data (Delete)</option>
            </select>
        </div>

        {{-- Input Pencarian --}}
        <div style="flex: 1; min-width: 220px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="filter-input" placeholder="Cari nama user, puskesmas, modul, atau aktivitas...">
        </div>

        <button type="submit" class="btn-primary" style="background-color: #2563eb; padding: 0.55rem 1.25rem; border-radius: 8px; font-weight: 600;">
            <i class="fas fa-search"></i> Filter
        </button>

        @if(!empty($role) || !empty($aksi) || !empty($search))
            <a href="{{ route('superadmin.audit_trail') }}" class="btn-secondary" style="padding: 0.55rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background-color: #e2e8f0; color: #334155;">
                <i class="fas fa-sync-alt"></i> Reset
            </a>
        @endif
    </form>

    {{-- Tabel Daftar Audit Trail --}}
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Waktu Kejadian</th>
                    <th width="20%">Pengguna & Role</th>
                    <th width="13%">Jenis Aksi</th>
                    <th width="14%">Modul / Menu</th>
                    <th width="23%">Deskripsi Aktivitas</th>
                    <th width="10%" style="text-align: center;">Perubahan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $index => $log)
                    @php
                        $badgeAksi = $log->badge_aksi;
                        $badgeRole = $log->badge_role;
                        $hasDiff = !empty($log->data_lama) || !empty($log->data_baru);
                    @endphp
                    <tr>
                        <td>{{ $logs->firstItem() + $index }}</td>
                        <td style="white-space: nowrap; font-size: 0.85rem; color: #334155;">
                            <div style="font-weight: 700; color: #0f172a;">
                                {{ $log->created_at ? $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') : '-' }}
                            </div>
                            <div style="color: #2563eb; font-size: 0.82rem; font-weight: 600;">
                                <i class="far fa-clock"></i> {{ $log->created_at ? $log->created_at->timezone('Asia/Jakarta')->format('H:i:s') : '-' }} WIB
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">{{ $log->nama_user }}</div>
                            <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                <span style="background-color: {{ $badgeRole['bg'] }}; color: {{ $badgeRole['color'] }}; padding: 2px 8px; border-radius: 9999px; font-size: 0.73rem; font-weight: 700;">
                                    {{ $badgeRole['label'] }}
                                </span>
                                @if($log->ip_address)
                                    <span style="font-size: 0.73rem; color: #94a3b8;" title="Alamat IP">
                                        <i class="fas fa-network-wired"></i> {{ $log->ip_address }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span style="display: inline-flex; align-items: center; gap: 6px; background-color: {{ $badgeAksi['bg'] }}; color: {{ $badgeAksi['color'] }}; padding: 0.35rem 0.75rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 700; white-space: nowrap;">
                                <i class="fas {{ $badgeAksi['icon'] }}"></i>
                                {{ $badgeAksi['label'] }}
                            </span>
                        </td>
                        <td style="font-weight: 600; color: #334155; font-size: 0.9rem;">
                            {{ $log->modul }}
                        </td>
                        <td style="color: #1e293b; font-size: 0.9rem; line-height: 1.45;">
                            {{ $log->deskripsi }}
                        </td>
                        <td style="text-align: center;">
                            @if($hasDiff)
                                <button type="button"
                                        class="btn-detail-audit"
                                        onclick='showAuditDiffModal(@json($log->modul), @json($log->deskripsi), @json($log->data_lama), @json($log->data_baru))'
                                        title="Lihat Rincian Nilai Sebelum & Sesudah">
                                    <i class="fas fa-exchange-alt"></i> Detail
                                </button>
                            @else
                                <span style="color: #cbd5e1; font-size: 0.8rem;">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 3rem 1.5rem; color: #64748b;">
                            <i class="fas fa-history" style="font-size: 2.25rem; color: #cbd5e1; margin-bottom: 0.75rem; display: block;"></i>
                            <strong>Belum ada rekaman aktivitas pada Audit Trail.</strong>
                            <div style="font-size: 0.85rem; margin-top: 4px;">Setiap aktivitas login, input/edit data, dan verifikasi akan otomatis tercatat di halaman ini.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Navigasi Halaman (Pagination) --}}
    @if($logs->hasPages())
        <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
            {{ $logs->links() }}
        </div>
    @endif
</div>

{{-- Modal Pop-up Perbandingan Data Lama vs Data Baru --}}
<div id="auditDiffModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 680px; width: 95%;">
        <div class="modal-header">
            <h2 id="diffModalTitle" style="margin: 0; font-size: 1.15rem; font-weight: 700; color: #0f172a;">Detail Perubahan Data</h2>
            <button type="button" class="btn-close" onclick="closeAuditDiffModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
            <p id="diffModalDesc" style="margin-top: 0; margin-bottom: 1rem; font-size: 0.9rem; color: #475569; background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px; border-left: 4px solid #2563eb;"></p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                {{-- Kolom Nilai Sebelum (Old Value) --}}
                <div style="background-color: #fff1f2; border: 1px solid #fecdd3; border-radius: 8px; padding: 1rem;">
                    <div style="font-weight: 700; color: #be123c; margin-bottom: 0.65rem; font-size: 0.9rem; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-minus-circle"></i> Data Sebelum Diubah (Old)
                    </div>
                    <div id="diffOldContent" style="font-size: 0.85rem; color: #334155;"></div>
                </div>

                {{-- Kolom Nilai Sesudah (New Value) --}}
                <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 1rem;">
                    <div style="font-weight: 700; color: #15803d; margin-bottom: 0.65rem; font-size: 0.9rem; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-plus-circle"></i> Data Sesudah Diubah (New)
                    </div>
                    <div id="diffNewContent" style="font-size: 0.85rem; color: #334155;"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeAuditDiffModal()">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi untuk menampilkan modal perbandingan Data Lama vs Data Baru pada Audit Trail
    function formatAuditJson(obj) {
        if (!obj || Object.keys(obj).length === 0) {
            return '<em style="color: #94a3b8;">Tidak ada data</em>';
        }
        let html = '<table style="width: 100%; border-collapse: collapse;">';
        for (const [key, val] of Object.entries(obj)) {
            const cleanKey = key.replace(/_/g, ' ');
            const displayVal = (val === null || val === '') ? '-' : val;
            html += `
                <tr style="border-bottom: 1px dashed rgba(0,0,0,0.08);">
                    <td style="padding: 4px 0; font-weight: 600; text-transform: capitalize;">${cleanKey}</td>
                    <td style="padding: 4px 0; text-align: right; font-weight: 700;">${displayVal}</td>
                </tr>
            `;
        }
        html += '</table>';
        return html;
    }

    function showAuditDiffModal(modul, deskripsi, dataLama, dataBaru) {
        document.getElementById('diffModalTitle').textContent = 'Rincian Perubahan Data — ' + modul;
        document.getElementById('diffModalDesc').textContent = deskripsi;
        document.getElementById('diffOldContent').innerHTML = formatAuditJson(dataLama);
        document.getElementById('diffNewContent').innerHTML = formatAuditJson(dataBaru);
        document.getElementById('auditDiffModal').style.display = 'flex';
    }

    function closeAuditDiffModal() {
        document.getElementById('auditDiffModal').style.display = 'none';
    }
</script>
@endpush

@push('styles')
<style>
.filter-select, .filter-input {
    width: 100%;
    height: 40px;
    padding: 0 0.85rem;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 0.9rem;
    background-color: #ffffff;
    color: #1e293b;
    outline: none;
    box-sizing: border-box;
}
.filter-select:focus, .filter-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.btn-detail-audit {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background-color: #0284c7; /* Warna latar tombol Detail Perubahan Audit (Biru Laut) */
    color: #ffffff;
    border: none;
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-detail-audit:hover {
    background-color: #0369a1;
}
.modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
.modal-content {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    overflow: hidden;
}
.modal-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.btn-close {
    background: none;
    border: none;
    font-size: 1.2rem;
    color: #64748b;
    cursor: pointer;
}
.modal-body {
    padding: 1.25rem 1.5rem;
}
.modal-footer {
    padding: 0.85rem 1.5rem;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
}
</style>
@endpush
