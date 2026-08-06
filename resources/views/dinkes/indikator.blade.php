@extends('layouts.admin')

@section('title', 'Standar Cakupan Penemuan Pneumonia pada Balita')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Data <span>></span> Standar Cakupan Penemuan Pneumonia pada Balita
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
    
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="action-left">
            <button type="button" class="btn-primary" style="background-color: var(--admin-primary);" onclick="document.getElementById('tambahModal').style.display='flex'"><i class="fas fa-plus"></i> Tambah</button>
        </div>
        <div class="action-right">
            <input type="text" class="search-input" placeholder="Cari....">
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Tahun</th>
                    <th>Standar Cakupan Penemuan Pneumonia pada Balita</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($indikatorTahunan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 600;">{{ $item['tahun'] }}</td>
                    <td>{{ $item['standar'] }}%</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <button type="button" class="btn-primary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem;" onclick="openEditModal({{ $item['id'] }}, '{{ $item['tahun'] }}', '{{ $item['standar'] }}')"><i class="fas fa-edit"></i> Edit</button>
                            <button type="button" class="btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem; background-color: #ef4444; color: white; border-color: #ef4444;" onclick="openDeleteModal({{ $item['id'] }})"><i class="fas fa-trash"></i> Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #6b7280;">Tidak ada data.</td>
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
                <h2>Tambah Standar Cakupan Penemuan Pneumonia pada Balita</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('tambahModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('dinkes.indikator.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tahun">Tahun</label>
                        <select name="tahun" id="tahun" required>
                            <option value="" selected>Pilih Tahun</option>
                            @php $currentYear = date('Y'); @endphp
                            @for($y = $currentYear - 5; $y <= $currentYear + 5; $y++)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="standar">Standar Cakupan Penemuan Pneumonia pada Balita (%)</label>
                        <input type="number" step="any" name="standar" id="standar" class="form-control" min="0" max="100" required placeholder="Contoh: 15.5">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('tambahModal').style.display='none'">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="editModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Standar Cakupan Penemuan Pneumonia pada Balita</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('editModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_tahun">Tahun</label>
                        <select name="tahun" id="edit_tahun" required>
                            <option value="" selected>Pilih Tahun</option>
                            @php $currentYear = date('Y'); @endphp
                            @for($y = $currentYear - 5; $y <= $currentYear + 5; $y++)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_standar">Standar Cakupan Penemuan Pneumonia pada Balita (%)</label>
                        <input type="number" step="any" name="standar" id="edit_standar" class="form-control" min="0" max="100" required placeholder="Contoh: 15.5">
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
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('deleteModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <p style="margin: 0; color: #374151;">Apakah Anda yakin ingin menghapus data standar cakupan penemuan pneumonia pada balita ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="document.getElementById('deleteModal').style.display='none'">Batal</button>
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
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    var editTahunSelect;
    document.addEventListener("DOMContentLoaded", function() {
        new TomSelect("#tahun", {
            create: false,
            maxOptions: null,
            controlInput: null
        });
        
        editTahunSelect = new TomSelect("#edit_tahun", {
            create: false,
            maxOptions: null,
            controlInput: null
        });
    });

    function openEditModal(id, tahun, standar) {
        if (editTahunSelect) {
            editTahunSelect.setValue(tahun);
        } else {
            document.getElementById('edit_tahun').value = tahun;
        }
        document.getElementById('edit_standar').value = standar;
        document.getElementById('editForm').action = '/dinkes/standar-cakupan/' + id;
        document.getElementById('editModal').style.display = 'flex';
    }

    function openDeleteModal(id) {
        document.getElementById('deleteForm').action = '/dinkes/standar-cakupan/' + id;
        document.getElementById('deleteModal').style.display = 'flex';
    }
</script>
@endpush

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
#tambahModal .modal-content, #editModal .modal-content {
    min-height: 320px !important;
}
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
    max-height: 135px !important;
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
.form-control, select.form-control {
    width: 100% !important;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 1rem;
    box-sizing: border-box;
    height: 42px;
    background-color: white;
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
