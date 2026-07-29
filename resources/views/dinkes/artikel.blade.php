@extends('layouts.admin')

@section('title', 'Artikel & Berita - Master Data')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Data <span>></span> Artikel & Berita
    </div>
@endsection

@section('content')
<div class="admin-card">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <div class="action-left">
            <a href="{{ route('dinkes.artikel.create') }}" class="btn-primary" style="background-color: var(--admin-primary); text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-plus"></i> Tambah Artikel & Berita
            </a>
        </div>
        <div class="action-right">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table" id="artikelTable">
            <thead>
                <tr>
                    <th width="6%">No</th>
                    <th width="28%">Judul</th>
                    <th width="15%">Kategori</th>
                    <th width="15%">Penulis</th>
                    <th width="14%">Tanggal</th>
                    <th width="10%">Status</th>
                    <th width="12%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikels as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 600; color: #0f172a;">{{ $item->judul }}</td>
                    <td>
                        <span class="badge-kategori">{{ $item->kategori }}</span>
                    </td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                    <td>
                        @if($item->is_published)
                            <span class="status-badge status-lengkap"><i class="fas fa-check-circle"></i> Publik</span>
                        @else
                            <span class="status-badge status-belum"><i class="fas fa-eye-slash"></i> Draft</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            <a href="{{ route('dinkes.artikel.edit', $item->id) }}" class="btn-aksi btn-aksi-edit" title="Edit Artikel">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>
                            <button type="button" class="btn-aksi btn-aksi-hapus" onclick="openDeleteModal({{ $item->id }}, '{{ addslashes($item->judul) }}')" title="Hapus Artikel">
                                <i class="fas fa-trash"></i>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #6b7280; padding: 2rem;">Belum ada artikel & berita yang ditambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Hapus --}}
<div id="deleteModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 400px;">
        <div class="modal-header">
            <h2>Konfirmasi Hapus</h2>
            <button type="button" class="btn-close" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <p style="margin: 0; color: #374151;">Apakah Anda yakin ingin menghapus artikel <strong id="deleteJudulText"></strong>?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeDeleteModal()">Batal</button>
            <form id="deleteForm" action="" method="POST" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-primary" style="background-color: #ef4444; border-color: #ef4444;">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDeleteModal(id, judul) {
        document.getElementById('deleteJudulText').textContent = judul;
        document.getElementById('deleteForm').action = '/dinkes/artikel/' + id;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('artikelTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdJudul = trs[i].getElementsByTagName('td')[1];
            const tdKategori = trs[i].getElementsByTagName('td')[2];
            if (tdJudul || tdKategori) {
                const textJudul = tdJudul ? tdJudul.textContent || tdJudul.innerText : '';
                const textKategori = tdKategori ? tdKategori.textContent || tdKategori.innerText : '';
                if (textJudul.toLowerCase().indexOf(filter) > -1 || textKategori.toLowerCase().indexOf(filter) > -1) {
                    trs[i].style.display = "";
                } else {
                    trs[i].style.display = "none";
                }
            }
        }
    }
</script>
@endpush

@push('styles')
<style>
.badge-kategori {
    display: inline-block;
    padding: 0.25rem 0.6rem;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
    background-color: #e0f2fe;
    color: #0369a1;
}
.btn-aksi {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 48px;
    padding: 4px 6px;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 600;
    line-height: 1.2;
    text-decoration: none;
    border: none;
    cursor: pointer;
    color: white;
    transition: all 0.2s;
    box-sizing: border-box;
}
.btn-aksi i {
    font-size: 0.95rem;
    margin-bottom: 2px;
}
.btn-aksi-edit {
    background-color: #3b82f6;
}
.btn-aksi-edit:hover {
    background-color: #2563eb;
}
.btn-aksi-hapus {
    background-color: #ef4444;
}
.btn-aksi-hapus:hover {
    background-color: #dc2626;
}
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0.35rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.85rem;
    font-weight: 700;
}
.status-lengkap {
    background-color: #d1fae5;
    color: #047857;
}
.status-belum {
    background-color: #f3f4f6;
    color: #4b5563;
}
.modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal-content {
    background: white;
    border-radius: 8px;
    width: 100%;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.modal-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.modal-header h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}
.btn-close {
    background: none;
    border: none;
    font-size: 1.25rem;
    cursor: pointer;
    color: #6b7280;
}
.modal-body {
    padding: 1.5rem;
}
.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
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
.alert-danger ul {
    margin: 0;
    padding-left: 1.5rem;
}
</style>
@endpush
