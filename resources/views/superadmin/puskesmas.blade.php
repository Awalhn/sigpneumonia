@extends('layouts.admin')

@section('title', 'Data Puskesmas - Master Control Superadmin')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Control <span>></span> Puskesmas & Koordinat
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
            <button type="button" class="btn-primary" style="background-color: var(--admin-primary);" onclick="document.getElementById('tambahModal').style.display='flex'">
                <i class="fas fa-plus"></i> Tambah Puskesmas
            </button>
        </div>
        <div class="action-right">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari Puskesmas / Kecamatan...." onkeyup="filterTable()">
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table" id="puskesmasTable">
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="30%">Kecamatan</th>
                    <th>Nama Puskesmas</th>
                    <th width="20%">Koordinat (Lat / Lng)</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($puskesmasList as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 600; color: #1e293b;">{{ $item->kecamatan }}</td>
                    <td style="font-weight: 600; color: #0f172a;">{{ $item->nama_puskesmas }}</td>
                    <td style="font-size: 0.85rem; color: #475569;">
                        @if($item->latitude && $item->longitude)
                            <span class="badge badge-info"><i class="fas fa-map-marker-alt"></i> {{ $item->latitude }}, {{ $item->longitude }}</span>
                        @else
                            <span style="color: #94a3b8;">- Belum diatur -</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.4rem; align-items: center;">
                            <button type="button" class="btn-action btn-edit" onclick="openEditModal({{ $item->id }}, '{{ addslashes($item->kecamatan) }}', '{{ addslashes($item->nama_puskesmas) }}', '{{ $item->latitude }}', '{{ $item->longitude }}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" class="btn-action btn-delete" onclick="openDeleteModal({{ $item->id }}, '{{ addslashes($item->nama_puskesmas) }}')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #6b7280; padding: 2rem;">Tidak ada data Puskesmas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    {{-- Modal Tambah --}}
    <div id="tambahModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Data Puskesmas</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('tambahModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('superadmin.puskesmas.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kecamatan">Kecamatan</label>
                        <select name="kecamatan" id="kecamatan" required>
                            <option value="" selected>Pilih Kecamatan</option>
                            @foreach($kecamatanList as $kec)
                                <option value="{{ $kec }}">{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama_puskesmas">Nama Puskesmas</label>
                        <input type="text" name="nama_puskesmas" id="nama_puskesmas" class="form-control" required placeholder="Contoh: Puskesmas Kencong">
                    </div>
                    <div class="form-group" style="display: flex; gap: 1rem;">
                        <div style="flex: 1;">
                            <label for="latitude">Latitude (Opsional)</label>
                            <input type="number" step="any" name="latitude" id="latitude" class="form-control" placeholder="-8.2831">
                        </div>
                        <div style="flex: 1;">
                            <label for="longitude">Longitude (Opsional)</label>
                            <input type="number" step="any" name="longitude" id="longitude" class="form-control" placeholder="113.3752">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('tambahModal').style.display='none'">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="editModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Data Puskesmas</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('editModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_kecamatan">Kecamatan</label>
                        <select name="kecamatan" id="edit_kecamatan" required>
                            <option value="" selected>Pilih Kecamatan</option>
                            @foreach($kecamatanList as $kec)
                                <option value="{{ $kec }}">{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_nama_puskesmas">Nama Puskesmas</label>
                        <input type="text" name="nama_puskesmas" id="edit_nama_puskesmas" class="form-control" required>
                    </div>
                    <div class="form-group" style="display: flex; gap: 1rem;">
                        <div style="flex: 1;">
                            <label for="edit_latitude">Latitude (Opsional)</label>
                            <input type="number" step="any" name="latitude" id="edit_latitude" class="form-control">
                        </div>
                        <div style="flex: 1;">
                            <label for="edit_longitude">Longitude (Opsional)</label>
                            <input type="number" step="any" name="longitude" id="edit_longitude" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('editModal').style.display='none'">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus --}}
    <div id="deleteModal" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 480px;">
            <div class="modal-header">
                <h2 style="color: #dc2626; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus Data
                </h2>
                <button type="button" class="btn-close" onclick="document.getElementById('deleteModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 0.85rem; color: #1e293b; font-size: 0.95rem;">
                    Apakah Anda yakin ingin menghapus data <strong id="deletePuskesmasNama">Puskesmas ini</strong>?
                </p>
                <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 0.85rem 1rem; border-radius: 6px; color: #991b1b; font-size: 0.875rem; line-height: 1.5;">
                    <i class="fas fa-exclamation-circle" style="margin-right: 4px;"></i>
                    <strong>Peringatan:</strong> Menghapus data Puskesmas ini akan secara otomatis menghapus <strong>seluruh data yang berelasi</strong> dengannya (termasuk akun petugas puskesmas, data kasus pneumonia bulanan, dan data faktor risiko). Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="document.getElementById('deleteModal').style.display='none'">Batal</button>
                <form id="deleteForm" action="" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-primary" style="background-color: #ef4444; border-color: #ef4444;">Ya, Hapus Semua Data</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    var editKecamatanSelect;
    document.addEventListener("DOMContentLoaded", function() {
        new TomSelect("#kecamatan", {
            create: false,
            maxOptions: null,
            controlInput: null
        });
        
        editKecamatanSelect = new TomSelect("#edit_kecamatan", {
            create: false,
            maxOptions: null,
            controlInput: null
        });
    });

    function openEditModal(id, kecamatan, nama, lat, lng) {
        if (editKecamatanSelect) {
            editKecamatanSelect.setValue(kecamatan);
        } else {
            document.getElementById('edit_kecamatan').value = kecamatan;
        }
        document.getElementById('edit_nama_puskesmas').value = nama;
        document.getElementById('edit_latitude').value = lat || '';
        document.getElementById('edit_longitude').value = lng || '';
        document.getElementById('editForm').action = '/superadmin/puskesmas/' + id;
        document.getElementById('editModal').style.display = 'flex';
    }

    function openDeleteModal(id, nama) {
        document.getElementById('deletePuskesmasNama').textContent = nama ? nama : 'Puskesmas ini';
        document.getElementById('deleteForm').action = '/superadmin/puskesmas/' + id;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('puskesmasTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdKec = trs[i].getElementsByTagName('td')[1];
            const tdPusk = trs[i].getElementsByTagName('td')[2];
            if (tdKec || tdPusk) {
                const textKec = tdKec ? tdKec.textContent || tdKec.innerText : '';
                const textPusk = tdPusk ? tdPusk.textContent || tdPusk.innerText : '';
                if (textKec.toLowerCase().indexOf(filter) > -1 || textPusk.toLowerCase().indexOf(filter) > -1) {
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
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
.ts-wrapper, .ts-wrapper.form-control {
    width: 100% !important;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    height: auto !important;
}
.ts-dropdown {
    z-index: 1050 !important;
}
.ts-dropdown .ts-dropdown-content {
    max-height: 180px !important;
    overflow-y: auto !important;
}
.ts-control {
    width: 100% !important;
    border: 1px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 0 0.75rem !important;
    font-size: 1rem !important;
    box-shadow: none !important;
    height: 42px !important;
    display: flex !important;
    align-items: center !important;
    box-sizing: border-box !important;
    background-color: white !important;
}
.ts-control.focus {
    border-color: var(--admin-primary) !important;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2) !important;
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
.btn-edit {
    background-color: #2563eb;
    color: #ffffff;
}
.btn-edit:hover {
    background-color: #1d4ed8;
}
.btn-delete {
    background-color: #ef4444;
    color: #ffffff;
}
.btn-delete:hover {
    background-color: #dc2626;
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
    max-width: 500px;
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
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #374151;
}
.form-control {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 1rem;
    box-sizing: border-box;
    height: 42px;
}
.form-control:focus {
    outline: none;
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2);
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
