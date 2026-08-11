@extends('layouts.admin')

@section('title', 'Laporan Kasus & Temuan Pneumonia - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Laporan <span>></span> Kasus & Temuan Pneumonia
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Laporan Kasus & Temuan Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Ringkasan dan detail data kasus kesehatan Kabupaten Jember</p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #0284c7; padding: 0.6rem 1.5rem; font-weight: 600;" onclick="window.print()" disabled title="Fitur Cetak PDF sedang dalam pengembangan">
                <i class="fas fa-print"></i> Cetak PDF
            </button>
            <button type="button" class="btn-secondary" style="padding: 0.6rem 1.5rem; font-weight: 600; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px;" disabled title="Fitur Unduh Excel sedang dalam pengembangan">
                <i class="fas fa-file-excel"></i> Unduh Excel
            </button>
        </div>
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('dinkes.laporan.kasus') }}" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        
        <div style="flex: 1; min-width: 150px;">
            <label for="bulan" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Bulan</label>
            <select name="bulan" id="bulan" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                <option value="">-- Semua Bulan --</option>
                @php
                    $namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                @endphp
                @foreach($namaBulan as $idx => $nama)
                    <option value="{{ $idx + 1 }}" {{ $bulan == ($idx + 1) ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <div style="flex: 1; min-width: 150px;">
            <label for="tahun" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun</label>
            <select name="tahun" id="tahun" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <div style="flex: 1; min-width: 150px;">
            <label for="tingkat_laporan" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tingkat Laporan</label>
            <select name="tingkat_laporan" id="tingkat_laporan" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                <option value="puskesmas" {{ $tingkatLaporan == 'puskesmas' ? 'selected' : '' }}>Per Puskesmas</option>
                <option value="kecamatan" {{ $tingkatLaporan == 'kecamatan' ? 'selected' : '' }}>Per Kecamatan</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Filter Data</button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="table-scroll-container">
        <table class="admin-table admin-table-rekapan" id="kasusTable" style="min-width: 2100px;">
            <thead>
                <tr>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 40px;">No</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; min-width: 140px;">Kecamatan</th>
                    @if($tingkatLaporan === 'puskesmas')
                    <th rowspan="4" style="vertical-align: middle; text-align: center; min-width: 150px;">Puskesmas</th>
                    @endif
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
                @forelse($dataLaporan as $index => $row)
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
                        <td style="font-weight: 600;">{{ $tingkatLaporan === 'kecamatan' ? $row['kecamatan'] : $row['puskesmas']->kecamatan }}</td>
                        @if($tingkatLaporan === 'puskesmas')
                        <td style="font-weight: 600;">{{ $row['puskesmas']->nama_puskesmas }}</td>
                        @endif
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
                        <td colspan="23" style="text-align: center; padding: 2rem;">Belum ada data kasus untuk tahun ini.</td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($dataLaporan) > 0)
                @php
                    $totalIR = $tPop > 0 ? round(($tTotal / $tPop) * 1000, 1) : 0;
                    $totalCakupan = $tTgt > 0 ? round(($tTotal / $tTgt) * 100, 1) : 0;
                @endphp
                <tfoot>
                    <tr style="background-color: #f8fafc; font-weight: 700; border-top: 2px solid #cbd5e1;">
                        <td colspan="{{ $tingkatLaporan === 'puskesmas' ? 3 : 2 }}" style="text-align: center;">TOTAL KABUPATEN JEMBER</td>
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


