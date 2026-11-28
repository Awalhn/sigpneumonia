@extends('layouts.admin')

@section('title', 'Kasus Pneumonia pada Balita - Puskesmas')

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

    <div class="admin-actions" style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 1.25rem;">
        <div class="action-right">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table" id="kasusTable">
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="30%">Tahun</th>
                    <th width="40%">Status</th>
                    <th width="20%">Aksi</th>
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
                            <a href="{{ route('puskesmas.kasus_pneumonia.bulan', $item['tahun']) }}" class="btn-aksi btn-aksi-edit" title="Pilih Bulan">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>
                            <a href="{{ route('puskesmas.kasus_pneumonia.rekapan', $item['tahun']) }}" class="btn-aksi btn-aksi-cetak" title="Lihat Rekapan Tahunan">
                                <i class="fas fa-chart-bar"></i>
                                <span>Rekapan</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #6b7280; padding: 2rem;">Belum ada periode tahun yang ditambahkan oleh Admin Dinkes.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
<style>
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
    background-color: #3b82f6; /* Warna latar tombol aksi Edit (Biru) */
}
.btn-aksi-edit:hover {
    background-color: #2563eb; /* Warna latar tombol aksi Edit saat disentuh kursor */
}
.btn-aksi-cetak {
    background-color: #0284c7; /* Warna latar tombol aksi Rekapan (Biru Laut) */
}
.btn-aksi-cetak:hover {
    background-color: #0369a1; /* Warna latar tombol aksi Rekapan saat disentuh kursor */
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
