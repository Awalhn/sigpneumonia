@extends('layouts.admin')

@section('title', 'Input Data Kasus Pneumonia pada Balita - ' . $namaBulan . ' ' . $tahun)

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('dinkes.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a> <span>></span> <a href="{{ route('dinkes.kasus_pneumonia.bulan', $tahun) }}" style="color: inherit; text-decoration: underline;">{{ $tahun }}</a> <span>></span> {{ $namaBulan }}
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

    <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 1.5rem;">Input Data Kasus Pneumonia pada Balita</h2>

    <form action="{{ route('dinkes.kasus_pneumonia.update_bulan', ['tahun' => $tahun, 'bulan' => $bulan]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
            <div class="action-left" style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem; font-weight: 600;">Simpan</button>
                <a href="{{ route('dinkes.kasus_pneumonia.bulan', $tahun) }}" class="btn-secondary" style="padding: 0.6rem 2rem; text-decoration: none; display: inline-block; text-align: center; font-weight: 600; background-color: #e2e8f0; color: #475569; border: none;">Batal</a>
            </div>

            <div class="action-right">
                <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="admin-table" id="kasusTable">
                <thead>
                    <tr>
                        <th rowspan="2" width="4%" style="vertical-align: middle; text-align: center;">No</th>
                        <th rowspan="2" width="16%" style="vertical-align: middle;">Puskesmas</th>
                        <th rowspan="2" width="12%" style="vertical-align: middle; text-align: center;">Populasi Balita</th>
                        <th rowspan="2" width="12%" style="vertical-align: middle; text-align: center;">Target Penemuan Kasus Pneumonia</th>
                        <th colspan="2" width="22%" style="text-align: center;">Total Penemuan</th>
                        <th rowspan="2" width="10%" style="vertical-align: middle; text-align: center;">Jumlah Kematian</th>
                        <th rowspan="2" width="12%" style="vertical-align: middle; text-align: center;">Incidence Rate</th>
                        <th rowspan="2" width="12%" style="vertical-align: middle; text-align: center;">Cakupan Penemuan</th>
                    </tr>
                    <tr>
                        <th width="11%" style="text-align: center; background-color: #0284c7; color: white; border-radius: 0;">Laki-laki (L)</th>
                        <th width="11%" style="text-align: center; background-color: #0284c7; color: white; border-radius: 0;">Perempuan (P)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($puskesmasList as $index => $pkm)
                    @php
                        $rec = $existingRecords[$pkm->id] ?? null;
                        $target = $rec ? $rec->target_penemuan_kasus_pneumonia : '';
                        $laki = $rec ? $rec->penemuan_laki : '';
                        $perempuan = $rec ? $rec->penemuan_perempuan : '';
                        $populasi = $rec ? $rec->populasi_balita : '';
                        $kematian = $rec ? $rec->jumlah_kematian : '';
                    @endphp
                    <tr id="row-{{ $pkm->id }}">
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="font-weight: 600; color: #0f172a;">{{ $pkm->nama_puskesmas }}</td>
                        <td>
                            <input type="number" min="0" name="populasi_balita[{{ $pkm->id }}]" value="{{ $populasi }}" class="form-control input-calc populasi-input" data-id="{{ $pkm->id }}" placeholder="" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="target_penemuan_kasus_pneumonia[{{ $pkm->id }}]" value="{{ $target }}" class="form-control input-calc target-input" data-id="{{ $pkm->id }}" placeholder="" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="penemuan_laki[{{ $pkm->id }}]" value="{{ $laki }}" class="form-control input-calc laki-input" data-id="{{ $pkm->id }}" placeholder="" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="penemuan_perempuan[{{ $pkm->id }}]" value="{{ $perempuan }}" class="form-control input-calc perempuan-input" data-id="{{ $pkm->id }}" placeholder="" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="jumlah_kematian[{{ $pkm->id }}]" value="{{ $kematian }}" class="form-control kematian-input" placeholder="">
                        </td>
                        <td style="text-align: center; font-weight: 600; color: #1e293b;" id="ir-{{ $pkm->id }}">-</td>
                        <td style="text-align: center; font-weight: 600; color: #1e293b;" id="cakupan-{{ $pkm->id }}">-</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: #6b7280; padding: 2rem;">Tidak ada data puskesmas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initial calculation on load
        document.querySelectorAll('tr[id^="row-"]').forEach(tr => {
            const id = tr.id.replace('row-', '');
            calculateRow(id);
        });
    });

    function calculateRow(id) {
        const row = document.getElementById('row-' + id);
        if (!row) return;

        const targetVal = parseFloat(row.querySelector('.target-input').value) || 0;
        const lakiVal = parseFloat(row.querySelector('.laki-input').value) || 0;
        const perempuanVal = parseFloat(row.querySelector('.perempuan-input').value) || 0;
        const populasiVal = parseFloat(row.querySelector('.populasi-input').value) || 0;

        const totalPenemuan = lakiVal + perempuanVal;

        // Incidence Rate (IR) = (Total Penemuan / Populasi Balita) * 1000
        const irCell = document.getElementById('ir-' + id);
        if (populasiVal > 0 && (lakiVal > 0 || perempuanVal > 0)) {
            const ir = ((totalPenemuan / populasiVal) * 1000).toFixed(2);
            irCell.textContent = ir;
        } else {
            irCell.textContent = '-';
        }

        // Cakupan Penemuan (%) = (Total Penemuan / Target Penemuan) * 100%
        const cakupanCell = document.getElementById('cakupan-' + id);
        if (targetVal > 0 && (lakiVal > 0 || perempuanVal > 0)) {
            const cakupan = ((totalPenemuan / targetVal) * 100).toFixed(2);
            cakupanCell.textContent = cakupan + '%';
        } else {
            cakupanCell.textContent = '-';
        }
    }

    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('kasusTable');
        const trs = table.querySelectorAll('tbody tr');

        trs.forEach(tr => {
            const tdPkm = tr.getElementsByTagName('td')[1];
            if (tdPkm) {
                const textPkm = tdPkm.textContent || tdPkm.innerText;
                if (textPkm.toLowerCase().indexOf(filter) > -1) {
                    tr.style.display = "";
                } else {
                    tr.style.display = "none";
                }
            }
        });
    }
</script>
@endpush

@push('styles')
<style>
.admin-table {
    border-collapse: collapse !important;
    border-spacing: 0 !important;
}
.admin-table th {
    background-color: #0284c7 !important;
    color: white !important;
    font-size: 0.88rem;
    font-weight: 700;
    padding: 0.75rem 0.5rem;
    border: 1px solid #0369a1 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}
.form-control {
    width: 100%;
    padding: 0.4rem 0.6rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.95rem;
    box-sizing: border-box;
    height: 38px;
    transition: all 0.2s;
    background-color: #f8fafc;
}
.form-control:focus {
    outline: none;
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    background-color: #ffffff !important;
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
