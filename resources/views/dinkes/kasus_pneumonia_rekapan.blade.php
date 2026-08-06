@extends('layouts.admin')

@section('title', 'Rekapan Tahunan Kasus Pneumonia pada Balita - ' . $tahun)

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('dinkes.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a> <span>></span> Rekapan Tahunan {{ $tahun }}
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Rekapan Tahunan Kasus Pneumonia pada Balita (Tahun {{ $tahun }})</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Akumulasi total penemuan kasus dari bulan Januari s/d Desember {{ $tahun }} per Puskesmas</p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #0284c7; padding: 0.6rem 1.5rem; font-weight: 600;" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
            <a href="{{ route('dinkes.kasus_pneumonia') }}" class="btn-secondary" style="padding: 0.6rem 1.5rem; text-decoration: none; display: inline-block; font-weight: 600; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="admin-actions" style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
        <input type="text" id="searchInput" class="search-input" placeholder="Cari Puskesmas / Kecamatan...." onkeyup="filterTable()">
    </div>

    <div class="table-scroll-container">
        <table class="admin-table admin-table-rekapan" id="kasusTable" style="min-width: 2100px;">
            <thead>
                <tr>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 40px;">No</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; min-width: 140px;">Kecamatan</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; min-width: 150px;">Puskesmas</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 110px;">Populasi Balita</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 130px;">Target Penemuan Kasus Pneumonia</th>
                    <th colspan="15" style="text-align: center; background-color: #0284c7; color: white;">Total Penemuan (0-59 bln) akumulasi {{ $tahun }}</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 90px;">Jumlah Kematian</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 100px;">Incidence Rate (per 1.000)</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 110px;">Cakupan Penemuan (%)</th>
                </tr>
                <tr>
                    <th colspan="4" style="text-align: center; background-color: #0284c7; color: white;">Pneumonia</th>
                    <th colspan="4" style="text-align: center; background-color: #0284c7; color: white;">Pneumonia Berat</th>
                    <th colspan="6" style="text-align: center; background-color: #0284c7; color: white;">Jumlah</th>
                    <th rowspan="3" style="vertical-align: middle; text-align: center; background-color: #0284c7; color: white; width: 95px;">Total Pneumonia</th>
                </tr>
                <tr>
                    <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">&lt; 1 th</th>
                    <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">1-&lt;5 th</th>
                    <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">&lt; 1 th</th>
                    <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">1-&lt;5 th</th>
                    <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">&lt; 1 th</th>
                    <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">1-&lt;5 th</th>
                    <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">Sub Total</th>
                </tr>
                <tr>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">L</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">P</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">L</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">P</th>
                    
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">L</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">P</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">L</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">P</th>
                    
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">L</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">P</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">L</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">P</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">L</th>
                    <th style="text-align: center; background-color: #0284c7; color: white; width: 68px;">P</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $tPop = 0; $tTgt = 0;
                    $tP1L = 0; $tP1P = 0; $tP5L = 0; $tP5P = 0;
                    $tPB1L = 0; $tPB1P = 0; $tPB5L = 0; $tPB5P = 0;
                    $tSub1L = 0; $tSub1P = 0; $tSub5L = 0; $tSub5P = 0;
                    $tSubL = 0; $tSubP = 0; $tTotal = 0; $tMati = 0;
                @endphp
                @forelse($rekapanData as $index => $row)
                    @php
                        $tPop += $row['populasi'];
                        $tTgt += $row['target'];
                        $tP1L += $row['p_kurang_1_l'];
                        $tP1P += $row['p_kurang_1_p'];
                        $tP5L += $row['p_1_5_l'];
                        $tP5P += $row['p_1_5_p'];
                        $tPB1L += $row['pb_kurang_1_l'];
                        $tPB1P += $row['pb_kurang_1_p'];
                        $tPB5L += $row['pb_1_5_l'];
                        $tPB5P += $row['pb_1_5_p'];
                        $tSub1L += $row['sub_kurang_1_l'];
                        $tSub1P += $row['sub_kurang_1_p'];
                        $tSub5L += $row['sub_1_5_l'];
                        $tSub5P += $row['sub_1_5_p'];
                        $tSubL += $row['subtotal_l'];
                        $tSubP += $row['subtotal_p'];
                        $tTotal += $row['total_kasus'];
                        $tMati += $row['kematian'];
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="font-weight: 600;">{{ $row['puskesmas']->kecamatan }}</td>
                        <td style="font-weight: 600;">{{ $row['puskesmas']->nama_puskesmas }}</td>
                        <td style="text-align: right;">{{ number_format($row['populasi'], 0, ',', '.') }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ number_format($row['target'], 0, ',', '.') }}</td>

                        <td style="text-align: right;">{{ number_format($row['p_kurang_1_l'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['p_kurang_1_p'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['p_1_5_l'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['p_1_5_p'], 0, ',', '.') }}</td>

                        <td style="text-align: right;">{{ number_format($row['pb_kurang_1_l'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['pb_kurang_1_p'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['pb_1_5_l'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['pb_1_5_p'], 0, ',', '.') }}</td>

                        <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($row['sub_kurang_1_l'], 0, ',', '.') }}</td>
                        <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($row['sub_kurang_1_p'], 0, ',', '.') }}</td>
                        <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($row['sub_1_5_l'], 0, ',', '.') }}</td>
                        <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($row['sub_1_5_p'], 0, ',', '.') }}</td>
                        <td style="text-align: right; background-color: #e2e8f0; font-weight: 700;">{{ number_format($row['subtotal_l'], 0, ',', '.') }}</td>
                        <td style="text-align: right; background-color: #e2e8f0; font-weight: 700;">{{ number_format($row['subtotal_p'], 0, ',', '.') }}</td>

                        <td style="text-align: right; background-color: #e0f2fe; font-weight: 800; color: #0369a1;">{{ number_format($row['total_kasus'], 0, ',', '.') }}</td>
                        <td style="text-align: right; color: #dc2626; font-weight: 600;">{{ number_format($row['kematian'], 0, ',', '.') }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ number_format($row['incidence_rate'], 1, ',', '.') }}</td>
                        <td style="text-align: right; font-weight: 700; color: {{ $row['cakupan'] >= 100 ? '#16a34a' : '#dc2626' }};">
                            {{ number_format($row['cakupan'], 1, ',', '.') }}%
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="23" style="text-align: center; color: #6b7280; padding: 2rem;">Belum ada data rekapan untuk tahun {{ $tahun }}.</td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($rekapanData) > 0)
                @php
                    $totalIR = $tPop > 0 ? round(($tTotal / $tPop) * 1000, 1) : 0;
                    $totalCakupan = $tTgt > 0 ? round(($tTotal / $tTgt) * 100, 1) : 0;
                @endphp
                <tfoot>
                    <tr style="background-color: #f8fafc; font-weight: 700; border-top: 2px solid #cbd5e1;">
                        <td colspan="3" style="text-align: center;">TOTAL KABUPATEN JEMBER</td>
                        <td style="text-align: right;">{{ number_format($tPop, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tTgt, 0, ',', '.') }}</td>

                        <td style="text-align: right;">{{ number_format($tP1L, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tP1P, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tP5L, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tP5P, 0, ',', '.') }}</td>

                        <td style="text-align: right;">{{ number_format($tPB1L, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tPB1P, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tPB5L, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tPB5P, 0, ',', '.') }}</td>

                        <td style="text-align: right;">{{ number_format($tSub1L, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tSub1P, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tSub5L, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tSub5P, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tSubL, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($tSubP, 0, ',', '.') }}</td>

                        <td style="text-align: right; background-color: #0284c7; color: white;">{{ number_format($tTotal, 0, ',', '.') }}</td>
                        <td style="text-align: right; color: #dc2626;">{{ number_format($tMati, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($totalIR, 1, ',', '.') }}</td>
                        <td style="text-align: right; color: {{ $totalCakupan >= 100 ? '#16a34a' : '#dc2626' }};">
                            {{ number_format($totalCakupan, 1, ',', '.') }}%
                        </td>
                    </tr>
                </tfoot>
            @endif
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
        const trs = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        for (let i = 0; i < trs.length; i++) {
            const tdKec = trs[i].getElementsByTagName('td')[1];
            const tdPuskesmas = trs[i].getElementsByTagName('td')[2];
            if (tdKec || tdPuskesmas) {
                const txtKec = tdKec ? (tdKec.textContent || tdKec.innerText) : '';
                const txtPkm = tdPuskesmas ? (tdPuskesmas.textContent || tdPuskesmas.innerText) : '';
                const combined = (txtKec + ' ' + txtPkm).toLowerCase();
                trs[i].style.display = (combined.indexOf(filter) > -1) ? '' : 'none';
            }
        }
    }
</script>
@endpush
