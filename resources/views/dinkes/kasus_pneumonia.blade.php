@extends('layouts.admin')

@section('title', 'Kasus Pneumonia pada Balita - Data Kasus')

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> Kasus Pneumonia pada Balita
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
                <i class="fas fa-plus"></i> Tambah
            </button>
        </div>
        <div class="action-right">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table" id="kasusTable">
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="18%">Tahun</th>
                    <th width="26%">Status</th>
                    <th width="28%">Aksi</th>
                    <th width="20%">Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($periodeList as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 700; color: #0f172a; font-size: 1.05rem;">{{ $item['tahun'] }}</td>
                    <td>
                        @if($item['status'] === 'Lengkap')
                            <span class="status-badge status-lengkap"><i class="fas fa-check-circle"></i> Lengkap</span>
                        @else
                            <span class="status-badge status-belum"><i class="fas fa-exclamation-circle"></i> Belum Lengkap</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            <a href="{{ route('dinkes.kasus_pneumonia.bulan', $item['tahun']) }}" class="btn-aksi btn-aksi-edit" title="Pilih Bulan">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>
                            <button type="button" class="btn-aksi btn-aksi-cetak" onclick="window.print()" title="Cetak Data">
                                <i class="fas fa-print"></i>
                                <span>Cetak</span>
                            </button>
                            <button type="button" class="btn-aksi btn-aksi-hapus" onclick="openDeleteModal({{ $item['tahun'] }})" title="Hapus Periode">
                                <i class="fas fa-trash"></i>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </td>
                    <td>
                        <form action="{{ route('dinkes.kasus_pneumonia.verifikasi', $item['tahun']) }}" method="POST" style="margin: 0;">
                            @csrf
                            @if($item['is_verified'])
                                <button type="submit" class="btn-verifikasi verifikasi-verified" title="Klik untuk membatalkan verifikasi">
                                    Verifikasi
                                </button>
                            @else
                                <button type="submit" class="btn-verifikasi verifikasi-unverified" title="Klik untuk melakukan verifikasi">
                                    Verifikasi
                                </button>
                            @endif
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #6b7280; padding: 2rem;">Tidak ada data periode tahun.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    {{-- Modal Tambah Periode Tahun --}}
    <div id="tambahModal" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 420px;">
            <div class="modal-header">
                <h2>Tambah Periode Tahun</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('tambahModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('dinkes.kasus_pneumonia.store_tahun') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tahun">Tahun Periode</label>
                        <select name="tahun" id="tahun" required>
                            <option value="" selected>Pilih Tahun</option>
                            @php $currentYear = date('Y'); @endphp
                            @for($y = $currentYear - 5; $y <= $currentYear + 5; $y++)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('tambahModal').style.display='none'">Batal</button>
                    <button type="submit" class="btn-primary">Lanjutkan & Edit</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus Periode --}}
    <div id="deleteModal" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('deleteModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <p style="margin: 0; color: #374151;">Apakah Anda yakin ingin menghapus seluruh data Kasus Pneumonia pada Balita untuk tahun <strong id="deleteTahunText"></strong>?</p>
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
    document.addEventListener("DOMContentLoaded", function() {
        new TomSelect("#tahun", {
            create: false,
            maxOptions: null,
            controlInput: null
        });
    });

    function openDeleteModal(tahun) {
        document.getElementById('deleteTahunText').textContent = tahun;
        document.getElementById('deleteForm').action = '/dinkes/kasus-pneumonia/' + tahun;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('kasusTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdTahun = trs[i].getElementsByTagName('td')[1];
            const tdStatus = trs[i].getElementsByTagName('td')[2];
            if (tdTahun || tdStatus) {
                const textTahun = tdTahun ? tdTahun.textContent || tdTahun.innerText : '';
                const textStatus = tdStatus ? tdStatus.textContent || tdStatus.innerText : '';
                if (textTahun.toLowerCase().indexOf(filter) > -1 || textStatus.toLowerCase().indexOf(filter) > -1) {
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
.btn-aksi-cetak {
    background-color: #0284c7;
}
.btn-aksi-cetak:hover {
    background-color: #0369a1;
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
    background-color: #fee2e2;
    color: #b91c1c;
}
.btn-verifikasi {
    padding: 0.45rem 1.25rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    color: white;
}
.verifikasi-verified {
    background-color: #10b981;
}
.verifikasi-verified:hover {
    background-color: #059669;
}
.verifikasi-unverified {
    background-color: #ef4444;
}
.verifikasi-unverified:hover {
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
