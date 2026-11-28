@extends('layouts.admin')

@section('title', 'Pilih Bulan di Tahun ' . $tahun . ' - Puskesmas')

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('puskesmas.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a> <span>></span> {{ $tahun }}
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

    <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 1.5rem;">Pilih Bulan di Tahun {{ $tahun }}</h2>

    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <div class="action-left">
            <a href="{{ route('puskesmas.kasus_pneumonia') }}" class="btn-secondary" style="padding: 0.5rem 1.25rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="action-right">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table" id="bulanTable">
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="28%">Bulan</th>
                    <th width="22%">Status</th>
                    <th width="26%">Deadline Pengisian</th>
                    <th width="16%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bulanList as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 600; color: #0f172a; font-size: 1rem;">{{ $item['bulan_name'] }}</td>
                    <td>
                        @if($item['status'] === 'Lengkap')
                            <span class="status-badge status-lengkap"><i class="fas fa-check-circle"></i> Lengkap</span>
                        @else
                            <span class="status-badge status-belum"><i class="fas fa-exclamation-circle"></i> Belum Lengkap</span>
                        @endif
                    </td>
                    <!-- Status Deadline Pengisian Data -->
                    <td>
                        @if(isset($item['deadline_info']) && $item['deadline_info']['has_deadline'])
                            <div class="deadline-cell-container">
                                <div class="deadline-time-text">
                                    <i class="far fa-clock"></i> {{ $item['deadline_info']['formatted_deadline'] }}
                                </div>
                                <div class="deadline-status-row">
                                    @if($item['deadline_info']['is_unlocked'])
                                        <span class="badge-deadline badge-deadline-unlocked"><i class="fas fa-unlock"></i> Dispensasi Aktif</span>
                                    @elseif($item['deadline_info']['is_locked'])
                                        <span class="badge-deadline badge-deadline-locked"><i class="fas fa-lock"></i> Terkunci (Lewat)</span>
                                    @else
                                        <span class="badge-deadline badge-deadline-active"><i class="fas fa-hourglass-half"></i> Berjalan</span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span style="color: #94a3b8; font-size: 0.85rem; font-style: italic;">Belum Diatur</span>
                        @endif
                    </td>
                    <td>
                        {{-- Kolom Aksi: Tombol Edit/Terkunci beserta Tombol Rekapan (Read-Only) di sebelahnya --}}
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            @if($item['is_verified'])
                                <span class="btn-aksi btn-aksi-locked" title="Data telah diverifikasi dan terkunci" style="cursor: not-allowed;">
                                    <i class="fas fa-lock"></i>
                                    <span>Terkunci</span>
                                </span>
                            @else
                                <a href="{{ route('puskesmas.kasus_pneumonia.edit_bulan', ['tahun' => $tahun, 'bulan' => $item['bulan_num']]) }}" class="btn-aksi btn-aksi-edit" title="Input Data Bulan">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>
                            @endif
                            <a href="{{ route('puskesmas.kasus_pneumonia.rekapan_bulan', ['tahun' => $tahun, 'bulan' => $item['bulan_num']]) }}" class="btn-aksi btn-aksi-cetak" title="Lihat Rekapan Bulan {{ $item['bulan_name'] }}">
                                <i class="fas fa-chart-bar"></i>
                                <span>Rekapan</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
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
        const table = document.getElementById('bulanTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdBulan = trs[i].getElementsByTagName('td')[1];
            const tdStatus = trs[i].getElementsByTagName('td')[2];
            if (tdBulan || tdStatus) {
                const textBulan = tdBulan ? tdBulan.textContent || tdBulan.innerText : '';
                const textStatus = tdStatus ? tdStatus.textContent || tdStatus.innerText : '';
                if (textBulan.toLowerCase().indexOf(filter) > -1 || textStatus.toLowerCase().indexOf(filter) > -1) {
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
.btn-aksi-locked {
    background-color: #64748b; /* Warna latar tombol aksi Terkunci setelah diverifikasi Dinkes (Abu-abu) */
    opacity: 0.8;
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
