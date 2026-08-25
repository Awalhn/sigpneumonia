@extends('layouts.admin')

@section('title', 'Backup Database - SIG Pneumonia')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Control <span>></span> Backup Database
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <div class="action-left" style="flex: 1;">
            <h3 style="margin: 0; color: #1e293b; font-size: 1.25rem; font-weight: 600;">Log Riwayat Backup</h3>
            <p style="margin: 0.25rem 0 0; color: #64748b; font-size: 0.875rem;">Halaman ini mengelola salinan (backup) database untuk menjaga keamanan data.</p>
        </div>
        <div class="action-right">
            <form action="{{ route('superadmin.backup.run') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengekstrak data sekarang? Proses ini akan membuat file .sql baru.');" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-primary" style="background-color: var(--admin-primary, #0d9488);">
                    <i class="fas fa-download"></i> Tarik Backup Baru
                </button>
            </form>
        </div>
    </div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="35%">Nama File</th>
                    <th width="15%">Ukuran</th>
                    <th width="20%">Tanggal Dibuat</th>
                    <th width="25%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($backups as $index => $backup)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="font-weight: 600; color: #1e293b;">
                            <i class="fas fa-file-code" style="color: #64748b; margin-right: 8px;"></i>
                            {{ $backup['filename'] }}
                        </td>
                        <td><span class="role-badge" style="background-color: #f1f5f9; color: #475569;">{{ $backup['size'] }}</span></td>
                        <td style="color: #475569;">{{ $backup['date'] }}</td>
                        <td>
                            <div style="display: flex; gap: 0.4rem; align-items: center; flex-wrap: wrap;">
                                <a href="{{ route('superadmin.backup.download', $backup['filename']) }}" class="btn-action btn-impersonate btn-download" data-filename="{{ $backup['filename'] }}" title="Unduh File" onclick="markAsDownloaded('{{ $backup['filename'] }}', this)">
                                    <i class="fas fa-cloud-download-alt"></i> Unduh
                                </a>
                                <form action="{{ route('superadmin.backup.destroy', $backup['filename']) }}" method="POST" style="display:inline-block; margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus file backup ini? File tidak dapat dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Hapus Backup">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <p>Belum ada riwayat file backup database yang dibuat.</p>
                            <small>Klik tombol "Tarik Backup Baru" untuk memulai.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('styles')
<style>
.role-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 0.3rem 0.65rem;
    border-radius: 9999px;
    font-size: 0.8rem;
    font-weight: 600;
}
.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0.4rem 0.8rem;
    font-size: 0.825rem;
    font-weight: 600;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    min-width: 82px;
    height: 34px;
    text-align: center;
    box-sizing: border-box;
    transition: all 0.2s ease;
    text-decoration: none;
}
.btn-impersonate {
    background-color: #0284c7;
    color: #ffffff;
}
.btn-impersonate:hover {
    background-color: #0369a1;
}
.btn-delete {
    background-color: #ef4444;
    color: #ffffff;
}
.btn-delete:hover {
    background-color: #dc2626;
}
.alert {
    padding: 1rem;
    margin-bottom: 1rem;
    border-radius: 6px;
}
.alert-success {
    background-color: #d1fae5;
    color: #065f46;
}
.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}
.empty-state {
    text-align: center;
    padding: 3rem 1.5rem;
    color: #64748b;
}
.empty-state i {
    font-size: 3rem;
    color: #cbd5e1;
    margin-bottom: 1rem;
}
.empty-state p {
    margin: 0 0 0.5rem;
    font-weight: 600;
    font-size: 1rem;
    color: #334155;
}
.empty-state small {
    color: #94a3b8;
}
.btn-downloaded {
    background-color: #10b981 !important;
    color: #ffffff !important;
}
.btn-downloaded:hover {
    background-color: #059669 !important;
}
</style>
@endpush

@push('scripts')
<script>
    function markAsDownloaded(filename, element) {
        let downloaded = JSON.parse(localStorage.getItem('downloaded_backups') || '[]');
        if (!downloaded.includes(filename)) {
            downloaded.push(filename);
            localStorage.setItem('downloaded_backups', JSON.stringify(downloaded));
        }
        
        // Update UI seketika
        element.classList.remove('btn-impersonate');
        element.classList.add('btn-downloaded');
        element.innerHTML = '<i class="fas fa-check-double"></i> Diunduh';
        element.title = 'Anda sudah mengunduh file ini';
    }

    document.addEventListener("DOMContentLoaded", function() {
        let downloaded = JSON.parse(localStorage.getItem('downloaded_backups') || '[]');
        document.querySelectorAll('.btn-download').forEach(function(btn) {
            let filename = btn.getAttribute('data-filename');
            if (downloaded.includes(filename)) {
                btn.classList.remove('btn-impersonate');
                btn.classList.add('btn-downloaded');
                btn.innerHTML = '<i class="fas fa-check-double"></i> Diunduh';
                btn.title = 'Anda sudah mengunduh file ini';
            }
        });
    });
</script>
@endpush
@endsection
