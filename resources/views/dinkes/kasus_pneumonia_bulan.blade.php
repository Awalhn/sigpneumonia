@extends('layouts.admin')

@section('title', 'Pilih Bulan di Tahun ' . $tahun . ' - Data Kasus')

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('dinkes.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a> <span>></span> {{ $tahun }}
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
            <a href="{{ route('dinkes.kasus_pneumonia') }}" class="btn-secondary" style="padding: 0.5rem 1.25rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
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
                    <th width="6%">No</th>
                    <th width="18%">Bulan</th>
                    <th width="18%">Status Data</th>
                    <th width="18%">Status Verifikasi</th>
                    <th width="22%">Deadline Pengisian</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bulanList as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 600; color: #0f172a; font-size: 1rem;">{{ $item['bulan_name'] }}</td>
                    <!-- Status Data Input -->
                    <td>
                        @if($item['status'] === 'Lengkap')
                            <span class="status-badge status-lengkap"><i class="fas fa-check-circle"></i> Lengkap</span>
                        @else
                            <span class="status-badge status-belum"><i class="fas fa-exclamation-circle"></i> Belum Lengkap</span>
                        @endif
                    </td>
                    <!-- Status Verifikasi per Bulan -->
                    <td>
                        @if($item['is_verified'])
                            <span class="status-badge status-lengkap"><i class="fas fa-check-circle"></i> Terverifikasi</span>
                        @else
                            <span class="status-badge status-belum"><i class="fas fa-exclamation-circle"></i> Belum Verifikasi</span>
                        @endif
                    </td>
                    <!-- Deadline Pengisian Data -->
                    <td>
                        @if($item['deadline_info']['has_deadline'])
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <div style="font-size: 0.85rem; font-weight: 600; color: #334155;">
                                    <i class="far fa-clock" style="color: #6366f1;"></i> {{ $item['deadline_info']['formatted_deadline'] }}
                                </div>
                                <div>
                                    @if($item['deadline_info']['is_unlocked'])
                                        <span class="badge-deadline-unlocked"><i class="fas fa-unlock"></i> Dispensasi Aktif</span>
                                    @elseif($item['deadline_info']['is_locked'])
                                        <span class="badge-deadline-locked"><i class="fas fa-lock"></i> Terkunci (Lewat)</span>
                                    @else
                                        <span class="badge-deadline-active"><i class="fas fa-hourglass-half"></i> Berjalan</span>
                                    @endif

                                    @if($item['deadline_info']['is_expired'] && $item['deadline_info']['record_id'])
                                        <form action="{{ route('dinkes.deadline.toggle_unlock') }}" method="POST" style="display: inline; margin-left: 6px;">
                                            @csrf
                                            <input type="hidden" name="record_id" value="{{ $item['deadline_info']['record_id'] }}">
                                            <button type="submit" class="btn-toggle-unlock" title="{{ $item['deadline_info']['is_unlocked'] ? 'Kunci Kembali' : 'Buka Kunci Dispensasi' }}">
                                                <i class="fas {{ $item['deadline_info']['is_unlocked'] ? 'fa-lock' : 'fa-unlock' }}"></i>
                                                {{ $item['deadline_info']['is_unlocked'] ? 'Kunci' : 'Dispensasi' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span style="color: #94a3b8; font-size: 0.85rem; font-style: italic;">Belum Diatur</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.4rem; align-items: center;">
                            <a href="{{ route('dinkes.kasus_pneumonia.edit_bulan', ['tahun' => $tahun, 'bulan' => $item['bulan_num']]) }}" class="btn-aksi btn-aksi-edit" title="Edit Data Bulan">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>
                            <button type="button" class="btn-aksi btn-aksi-deadline" onclick="openDeadlineModal({{ $tahun }}, {{ $item['bulan_num'] }}, '{{ $item['bulan_name'] }}', 'kasus', '{{ $item['deadline_info']['deadline_date'] ? $item['deadline_info']['deadline_date']->format('Y-m-d\TH:i') : '' }}')" title="Atur Deadline">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Deadline</span>
                            </button>
                            <button type="button" class="btn-aksi btn-aksi-cetak" onclick="window.print()" title="Cetak Data Bulan">
                                <i class="fas fa-print"></i>
                                <span>Cetak</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Atur Deadline --}}
<div id="deadlineModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 420px; min-height: 280px;">
        <div class="modal-header">
            <h2>Atur Batas Waktu (Deadline)</h2>
            <button type="button" class="btn-close" onclick="document.getElementById('deadlineModal').style.display='none'"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('dinkes.deadline.store') }}" method="POST" onsubmit="return prepareDeadlineSubmit(event);">
            @csrf
            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <input type="hidden" name="bulan" id="deadline_bulan">
            <input type="hidden" name="tipe" id="deadline_tipe" value="kasus">
            <input type="hidden" name="tanggal_deadline" id="tanggal_deadline">

            <div class="modal-body">
                <p style="font-size: 0.9rem; color: #475569; margin-top: 0; margin-bottom: 1.25rem;">
                    Tentukan batas tanggal & jam akhir pengisian data Kasus Pneumonia untuk <strong id="deadline_title_text"></strong> {{ $tahun }}:
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="input_deadline_tanggal" style="font-weight: 600; font-size: 0.9rem; color: #334155; display: block; margin-bottom: 0.4rem;">
                            <i class="far fa-calendar-alt" style="color: #6366f1;"></i> Tanggal Batas
                        </label>
                        <input type="date" id="input_deadline_tanggal" class="form-control" required style="width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="input_deadline_jam" style="font-weight: 600; font-size: 0.9rem; color: #334155; display: block; margin-bottom: 0.4rem;">
                            <i class="far fa-clock" style="color: #6366f1;"></i> Jam Batas
                        </label>
                        <input type="time" id="input_deadline_jam" class="form-control" required value="23:59" style="width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <button type="submit" name="action" value="reset" id="btn_reset_deadline" class="btn-secondary" style="background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; font-weight: 600; display: none;">
                        Reset Deadline
                    </button>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('deadlineModal').style.display='none'">Batal</button>
                    <button type="submit" name="action" value="save" class="btn-primary">Simpan Deadline</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDeadlineModal(tahun, bulan, bulanName, tipe, currentDate) {
        document.getElementById('deadline_bulan').value = bulan;
        document.getElementById('deadline_tipe').value = tipe;
        document.getElementById('deadline_title_text').textContent = 'Bulan ' + bulanName;

        const btnReset = document.getElementById('btn_reset_deadline');
        if (currentDate) {
            const parts = currentDate.split('T');
            document.getElementById('input_deadline_tanggal').value = parts[0] || '';
            document.getElementById('input_deadline_jam').value = parts[1] || '23:59';
            if (btnReset) btnReset.style.display = 'inline-flex';
        } else {
            document.getElementById('input_deadline_tanggal').value = '';
            document.getElementById('input_deadline_jam').value = '23:59';
            if (btnReset) btnReset.style.display = 'none';
        }
        document.getElementById('deadlineModal').style.display = 'flex';
    }

    function prepareDeadlineSubmit(e) {
        const submitter = e && e.submitter ? e.submitter.value : '';
        if (submitter === 'reset') {
            document.getElementById('input_deadline_tanggal').removeAttribute('required');
            document.getElementById('input_deadline_jam').removeAttribute('required');
            return true;
        }
        document.getElementById('input_deadline_tanggal').setAttribute('required', 'required');
        const t = document.getElementById('input_deadline_tanggal').value;
        const j = document.getElementById('input_deadline_jam').value || '23:59';
        if (t) {
            document.getElementById('tanggal_deadline').value = t + ' ' + j;
        }
        return true;
    }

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
    background-color: #3b82f6;
}
.btn-aksi-edit:hover {
    background-color: #2563eb;
}
.btn-aksi-deadline {
    background-color: #8b5cf6 !important;
}
.btn-aksi-deadline:hover {
    background-color: #7c3aed !important;
}
.btn-aksi-cetak {
    background-color: #0284c7;
}
.btn-aksi-cetak:hover {
    background-color: #0369a1;
}
.badge-deadline-active {
    background-color: #e0e7ff;
    color: #3730a3;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    display: inline-block;
}
.badge-deadline-locked {
    background-color: #fee2e2;
    color: #991b1b;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    display: inline-block;
}
.badge-deadline-unlocked {
    background-color: #dcfce7;
    color: #166534;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    display: inline-block;
}
.btn-toggle-unlock {
    background-color: #6366f1;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 2px 8px;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s;
}
.btn-toggle-unlock:hover {
    background-color: #4f46e5;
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
.btn-primary {
    background: #0d9488;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
}
.btn-primary:hover {
    background: #0f766e;
}
.btn-secondary {
    background: #e5e7eb;
    color: #374151;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
}
.btn-secondary:hover {
    background: #d1d5db;
}
</style>
@endpush
