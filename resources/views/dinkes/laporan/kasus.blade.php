@extends('layouts.admin')

@section('title', 'Laporan Kasus & Temuan Pneumonia - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Laporan <span>></span> Kasus & Temuan Pneumonia
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    .map-wrapper { display: flex; flex-wrap: wrap; gap: 1rem; }
    .map-sidebar { width: 250px; background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0; }
    .map-container { flex: 1; min-width: 300px; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; position: relative; }
    .map-sidebar-title { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #f1f5f9; }
    .map-legend { background: white; padding: 10px 14px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); font-size: 0.8rem; line-height: 1.5; color: #475569; }
    .map-legend-title { font-weight: 700; color: #1e293b; margin-bottom: 6px; font-size: 0.85rem; }
    .map-legend-item { display: flex; align-items: center; margin-bottom: 4px; }
    .map-legend-color { width: 14px; height: 14px; border-radius: 3px; margin-right: 8px; display: inline-block; }
    .info.leaflet-control { padding: 10px 14px; background: white; background: rgba(255,255,255,0.95); box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 8px; color: #333; }
    .info h4 { margin: 0 0 5px; color: #1e293b; font-size: 1rem; font-weight: 700; }
    .layer-kasus-option { user-select: none; }
</style>
@endpush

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

    {{-- Filter Form Tabel --}}
    <form method="GET" action="{{ route('dinkes.laporan.kasus') }}" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        <input type="hidden" name="tahun_map" value="{{ $tahunMap }}">
        <input type="hidden" name="bulan_map" value="{{ $bulanMap }}">
        <input type="hidden" name="tahun_cakupan" value="{{ $tahunCakupan }}">
        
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

<div class="admin-card" style="margin-top: 2rem;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Peta Spasial Kasus Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Visualisasi dan pemetaan persebaran penemuan kasus per kecamatan</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-secondary" id="btnDownloadMap" style="padding: 0.6rem 1.5rem; font-weight: 600; background-color: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer; transition: 0.2s;">
                <i class="fas fa-download"></i> Unduh Peta (PNG)
            </button>
        </div>
    </div>

    {{-- Filter Form Peta Kasus --}}
    <form method="GET" action="{{ route('dinkes.laporan.kasus') }}#mapExportContainer" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <input type="hidden" name="bulan" value="{{ $bulan }}">
        <input type="hidden" name="tingkat_laporan" value="{{ $tingkatLaporan }}">
        <input type="hidden" name="tahun_cakupan" value="{{ $tahunCakupan }}">
        
        <div style="flex: 1; min-width: 150px;">
            <label for="bulan_map" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Bulan</label>
            <select name="bulan_map" id="bulan_map" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                <option value="">-- Semua Bulan --</option>
                @php
                    $namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                @endphp
                @foreach($namaBulan as $idx => $nama)
                    <option value="{{ $idx + 1 }}" {{ $bulanMap == ($idx + 1) ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <div style="flex: 1; min-width: 150px;">
            <label for="tahun_map" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun</label>
            <select name="tahun_map" id="tahun_map" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $tahunMap == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem; background-color: #0ea5e9;">Filter Peta</button>
        </div>
    </form>

    {{-- Kontainer Peta Aktual --}}
    <div class="map-wrapper" id="mapExportContainer" style="background: white; border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px;">
        <aside class="map-sidebar">
            <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Layer Peta Kasus</h3>
            <div class="layer-kasus-option active" data-layer="total_kasus" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: var(--primary-50, #f0f9ff); border-left: 3px solid var(--primary-500, #0ea5e9);">
                <input type="radio" name="layerKasus" id="layerTotalKasus" value="total_kasus" checked style="accent-color: #0ea5e9;">
                <label for="layerTotalKasus" style="font-size: 0.875rem; font-weight: 500; color: #334155; cursor: pointer;">Total Kasus Pneumonia</label>
            </div>
            <div class="layer-kasus-option" data-layer="gender" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                <input type="radio" name="layerKasus" id="layerGender" value="gender" style="accent-color: #0ea5e9;">
                <label for="layerGender" style="font-size: 0.875rem; font-weight: 500; color: #334155; cursor: pointer;">Jenis Kelamin (L / P)</label>
            </div>
            <div class="layer-kasus-option" data-layer="usia" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                <input type="radio" name="layerKasus" id="layerUsia" value="usia" style="accent-color: #0ea5e9;">
                <label for="layerUsia" style="font-size: 0.875rem; font-weight: 500; color: #334155; cursor: pointer;">Rentang Usia</label>
            </div>
        </aside>

        <div class="map-container">
            <div id="mapKasus" style="height: 500px; width: 100%;"></div>
        </div>
    </div>
</div>

<div class="admin-card" style="margin-top: 2rem;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Peta Cakupan Penemuan Pneumonia pada Balita</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Visualisasi pencapaian target penemuan kasus berdasarkan standar tahunan</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-secondary" id="btnDownloadMapCakupan" style="padding: 0.6rem 1.5rem; font-weight: 600; background-color: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer; transition: 0.2s;">
                <i class="fas fa-download"></i> Unduh Peta (PNG)
            </button>
        </div>
    </div>

    {{-- Filter Form Peta Cakupan --}}
    <form method="GET" action="{{ route('dinkes.laporan.kasus') }}#mapCakupanExportContainer" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <input type="hidden" name="bulan" value="{{ $bulan }}">
        <input type="hidden" name="tingkat_laporan" value="{{ $tingkatLaporan }}">
        <input type="hidden" name="tahun_map" value="{{ $tahunMap }}">
        <input type="hidden" name="bulan_map" value="{{ $bulanMap }}">
        
        <div style="flex: 1; min-width: 150px; max-width: 250px;">
            <label for="tahun_cakupan" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun</label>
            <select name="tahun_cakupan" id="tahun_cakupan" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $tahunCakupan == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem; background-color: #0ea5e9;">Filter Peta Cakupan</button>
        </div>
    </form>

    {{-- Kontainer Peta Cakupan --}}
    <div class="map-wrapper" id="mapCakupanExportContainer" style="background: white; border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px;">
        <div class="map-container" style="width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; position: relative;">
            <div id="mapCakupan" style="height: 500px; width: 100%;"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    // ===== IMPLEMENTASI JENKS NATURAL BREAKS =====
    function getJenksBreaks(dataArray, k = 3) {
        const values = (dataArray || []).map(v => Number(v)).filter(v => !isNaN(v) && v !== null && v !== undefined && v > 0);
        if (values.length === 0) return [0, 0, 0, 0];
        try {
            const sample = values.slice().sort((a, b) => a - b);
            const n = sample.length;
            const uniqueCount = new Set(sample).size;
            const numClasses = Math.min(k, uniqueCount);
            if (numClasses <= 1) return [sample[0], sample[n - 1], sample[n - 1], sample[n - 1]];

            const matrixOne = Array.from({length: n + 1}, () => new Array(numClasses + 1).fill(0));
            const matrixTwo = Array.from({length: n + 1}, () => new Array(numClasses + 1).fill(0));

            for (let i = 1; i <= numClasses; i++) {
                matrixOne[0][i] = 1; matrixOne[1][i] = 1; matrixTwo[0][i] = 0.0;
                for (let j = 2; j <= n; j++) matrixTwo[j][i] = Number.MAX_VALUE;
            }

            for (let l = 2; l <= n; l++) {
                let s1 = 0.0, s2 = 0.0, w = 0, v = 0.0;
                for (let m = 1; m <= l; m++) {
                    const i3 = l - m + 1;
                    const val = sample[i3 - 1];
                    s2 += val * val; s1 += val; w++;
                    v = s2 - (s1 * s1) / w;
                    const i4 = i3 - 1;
                    if (i4 !== 0) {
                        for (let j = 2; j <= numClasses; j++) {
                            if (matrixTwo[l][j] >= v + matrixTwo[i4][j - 1]) {
                                matrixOne[l][j] = i4;
                                matrixTwo[l][j] = v + matrixTwo[i4][j - 1];
                            }
                        }
                    }
                }
                matrixOne[l][1] = 1; matrixTwo[l][1] = v;
            }

            const classBreaks = new Array(numClasses);
            classBreaks[numClasses - 1] = sample[n - 1];
            let curK = n;
            for (let j = numClasses; j >= 2; j--) {
                const id = matrixOne[curK][j] - 1;
                classBreaks[j - 2] = sample[id];
                curK = matrixOne[curK][j] - 1;
            }

            const breaks = [sample[0], ...classBreaks];
            while (breaks.length < k + 1) breaks.push(breaks[breaks.length - 1]);
            return breaks;
        } catch (e) {
            console.error('Error calculating Jenks breaks:', e);
            const sorted = values.slice().sort((a, b) => a - b);
            return [sorted[0], sorted[sorted.length - 1], sorted[sorted.length - 1], sorted[sorted.length - 1]];
        }
    }

    function normalizeKecName(name) {
        return (name || '').toLowerCase().replace(/[^a-z0-9]/g, '');
    }

    // ===== PETA KASUS =====
    const mapKasus = L.map('mapKasus', { center: [-8.1845, 113.6681], zoom: 11, zoomControl: true, scrollWheelZoom: true });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: 'OSM' }).addTo(mapKasus);

    const kecamatanData = @json($kecamatanData ?? []);
    let currentKasusLayerType = 'total_kasus';
    let geojsonKasusLayer = null;
    let kasusGeojsonData = null;

    const legendKasus = L.control({ position: 'bottomright' });
    legendKasus.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        div.id = 'legendKasusContent';
        return div;
    };
    legendKasus.addTo(mapKasus);

    function updateKasusLegend(type) {
        const div = document.getElementById('legendKasusContent');
        if (!div) return;

        if (type === 'gender') {
            div.innerHTML = `
                <div class="map-legend-title">Jenis Kelamin</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#3b82f6"></span> Laki-Laki (Dominan)</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#ec4899"></span> Perempuan (Dominan)</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#a855f7"></span> Seimbang</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#cbd5e1"></span> Belum ada data</div>
                <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                    <span>Lokasi Puskesmas</span>
                </div>
            `;
        } else if (type === 'usia') {
            div.innerHTML = `
                <div class="map-legend-title">Rentang Usia</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#f97316"></span> Usia &lt; 1 Tahun</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#14b8a6"></span> Usia 1 - &lt;5 Tahun</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#8b5cf6"></span> Seimbang</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#cbd5e1"></span> Belum ada data</div>
                <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                    <span>Lokasi Puskesmas</span>
                </div>
            `;
        } else {
            const allKasusValues = kecamatanData.map(k => k.kasus || 0);
            const breaks = getJenksBreaks(allKasusValues, 3);
            const b0 = Math.round(breaks[0]).toLocaleString('id-ID');
            const b1 = Math.round(breaks[1]).toLocaleString('id-ID');
            const b2 = Math.round(breaks[2]).toLocaleString('id-ID');
            const b3 = Math.round(breaks[3]).toLocaleString('id-ID');

            div.innerHTML = `
                <div class="map-legend-title">Tingkat Kasus (Jenks)</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#e74c3c"></span> Tinggi (&gt; ${b2} - ${b3})</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#f1c40f"></span> Sedang (&gt; ${b1} - ${b2})</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#2ecc71"></span> Rendah (${b0} - ${b1})</div>
                <div class="map-legend-item"><span class="map-legend-color" style="background:#cbd5e1"></span> Belum ada data / 0</div>
                <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                    <span>Lokasi Puskesmas</span>
                </div>
            `;
        }
    }

    function getColorKasus(kecData, type) {
        if (!kecData || !kecData.has_data) return '#cbd5e1';
        if (type === 'gender') {
            const l = kecData.kasus_l || 0; const p = kecData.kasus_p || 0;
            if (l === 0 && p === 0) return '#cbd5e1';
            if (l > p) return '#3b82f6'; if (p > l) return '#ec4899'; return '#a855f7';
        } else if (type === 'usia') {
            const bayi = kecData.kasus_bayi || 0; const balita = kecData.kasus_balita || 0;
            if (bayi === 0 && balita === 0) return '#cbd5e1';
            if (bayi > balita) return '#f97316'; if (balita > bayi) return '#14b8a6'; return '#8b5cf6';
        } else {
            const val = kecData.kasus || 0;
            if (val === 0) return '#cbd5e1';
            const breaks = getJenksBreaks(kecamatanData.map(k => k.kasus || 0), 3);
            if (val <= breaks[1]) return '#2ecc71';
            if (val <= breaks[2]) return '#f1c40f';
            return '#e74c3c';
        }
    }

    function renderKasusMap() {
        if (!kasusGeojsonData) return;
        if (geojsonKasusLayer) mapKasus.removeLayer(geojsonKasusLayer);

        geojsonKasusLayer = L.geoJSON(kasusGeojsonData, {
            style: function(feature) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                const kecData = kecamatanData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));
                return { fillColor: getColorKasus(kecData, currentKasusLayerType), weight: 2, opacity: 1, color: '#000000', fillOpacity: 0.6 };
            },
            onEachFeature: function(feature, layer) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                const kecData = kecamatanData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));
                let popupContent = `<h4 style="margin: 0 0 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px;">${kecName}</h4>`;
                
                if (currentKasusLayerType === 'gender') {
                    const l = kecData && kecData.has_data ? (kecData.kasus_l || 0) : 0;
                    const p = kecData && kecData.has_data ? (kecData.kasus_p || 0) : 0;
                    popupContent += `<div style="display:flex; justify-content:space-between; margin-bottom:4px;"><span>Kasus Laki-Laki:</span> <strong>${l}</strong></div>
                                     <div style="display:flex; justify-content:space-between; margin-bottom:4px;"><span>Kasus Perempuan:</span> <strong>${p}</strong></div>`;
                } else if (currentKasusLayerType === 'usia') {
                    const bayi = kecData && kecData.has_data ? (kecData.kasus_bayi || 0) : 0;
                    const balita = kecData && kecData.has_data ? (kecData.kasus_balita || 0) : 0;
                    popupContent += `<div style="display:flex; justify-content:space-between; margin-bottom:4px;"><span>Bayi (<1 thn):</span> <strong>${bayi}</strong></div>
                                     <div style="display:flex; justify-content:space-between; margin-bottom:4px;"><span>Balita (1-<5 thn):</span> <strong>${balita}</strong></div>`;
                } else {
                    popupContent += `<div style="display:flex; justify-content:space-between; margin-bottom:4px;"><span>Total Kasus:</span> <strong>${kecData && kecData.has_data ? kecData.kasus : 0}</strong></div>`;
                }
                
                layer.bindPopup(popupContent);
                layer.on('mouseover', function() { this.setStyle({ fillOpacity: 0.8, weight: 3 }); });
                layer.on('mouseout', function() { geojsonKasusLayer.resetStyle(this); });
            }
        }).addTo(mapKasus);
        updateKasusLegend(currentKasusLayerType);
    }

    // ===== MARKER PUSKESMAS =====
    const puskesmasList = @json($puskesmasList ?? []);
    let puskesmasLayerGroup = L.layerGroup().addTo(mapKasus);

    const createPuskesmasIcon = () => {
        return L.divIcon({
            className: 'custom-puskesmas-marker',
            html: `<div style="background: #0284c7; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.3); border: 2px solid white; font-size: 12px;"><i class="fas fa-hospital"></i></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
            popupAnchor: [0, -14]
        });
    };

    function renderPuskesmasMarkers() {
        puskesmasLayerGroup.clearLayers();
        if (!puskesmasList || !puskesmasList.length) return;
        
        puskesmasList.forEach(pusk => {
            if (pusk.latitude && pusk.longitude) {
                const marker = L.marker([parseFloat(pusk.latitude), parseFloat(pusk.longitude)], {
                    icon: createPuskesmasIcon()
                });

                let extraContent = '';
                if (pusk.has_kasus_data) {
                    extraContent = `
                        <div style="font-size: 11px; color: #334155; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Total Kasus:</span> <strong>${(pusk.kasus || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Laki-Laki:</span> <strong>${(pusk.kasus_l || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Perempuan:</span> <strong>${(pusk.kasus_p || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Bayi (<1 Thn):</span> <strong>${(pusk.kasus_bayi || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Balita (1-<5 Thn):</span> <strong>${(pusk.kasus_balita || 0).toLocaleString('id-ID')}</strong>
                            </div>
                        </div>
                    `;
                } else {
                    extraContent = `
                        <div style="font-size: 11px; color: #94a3b8; margin-top: 6px; padding-top: 6px; border-top: 1px dashed #cbd5e1; text-align: center;">
                            Belum ada data kasus
                        </div>
                    `;
                }

                marker.bindPopup(`
                    <div style="min-width: 160px;">
                        <h4 style="margin: 0 0 4px 0; font-size: 13px; color: #0284c7; border-bottom: none; padding-bottom: 0;">${pusk.nama_puskesmas}</h4>
                        <div style="font-size: 11px; color: #64748b; margin-bottom: 4px;"><i class="fas fa-map-marker-alt" style="margin-right: 4px;"></i>Kec. ${pusk.kecamatan}</div>
                        ${extraContent}
                    </div>
                `);

                marker.on('mouseover', function (e) { this.openPopup(); });
                puskesmasLayerGroup.addLayer(marker);
            }
        });
    }

    // ===== PETA CAKUPAN PENEMUAN =====
    const mapCakupan = L.map('mapCakupan', { center: [-8.1845, 113.6681], zoom: 11, zoomControl: true, scrollWheelZoom: true });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: 'OSM' }).addTo(mapCakupan);

    const cakupanData = @json($cakupan ?? []);
    const puskesmasCakupanList = @json($puskesmasCakupanList ?? []);
    let currentStandarCakupan = {{ $standarCakupan ?? 100 }};
    let geojsonCakupanLayer = null;

    const legendCakupan = L.control({ position: 'bottomright' });
    legendCakupan.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        div.innerHTML = `
            <div class="map-legend-title">Keterangan Standar (${currentStandarCakupan}%)</div>
            <div class="map-legend-item"><span class="map-legend-color" style="background:#2ecc71"></span> Memenuhi Standar (≥ ${currentStandarCakupan}%)</div>
            <div class="map-legend-item"><span class="map-legend-color" style="background:#e74c3c"></span> Belum Memenuhi (< ${currentStandarCakupan}%)</div>
            <div class="map-legend-item"><span class="map-legend-color" style="background:#cbd5e1"></span> Belum ada data</div>
            <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                <span>Lokasi Puskesmas</span>
            </div>
        `;
        return div;
    };
    legendCakupan.addTo(mapCakupan);

    let puskesmasCakupanLayerGroup = L.layerGroup().addTo(mapCakupan);

    function getCakupanColor(kecName) {
        const data = cakupanData.find(c => normalizeKecName(c.nama) === normalizeKecName(kecName));
        if (!data || !data.has_data) return '#cbd5e1';
        return data.memenuhi_standar ? '#2ecc71' : '#e74c3c';
    }

    function renderCakupanMap() {
        if (!kasusGeojsonData) return;
        if (geojsonCakupanLayer) mapCakupan.removeLayer(geojsonCakupanLayer);

        geojsonCakupanLayer = L.geoJSON(kasusGeojsonData, {
            style: function(feature) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                return { fillColor: getCakupanColor(kecName), weight: 2, opacity: 1, color: '#000000', fillOpacity: 0.6 };
            },
            onEachFeature: function(feature, layer) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                const data = cakupanData.find(c => normalizeKecName(c.nama) === normalizeKecName(kecName));
                const stdVal = currentStandarCakupan;
                
                let statusText = '⚪ Belum ada data';
                let statusColor = '#64748b';
                let nilaiText = '-';

                if (data && data.has_data) {
                    nilaiText = data.nilai + '%';
                    if (data.memenuhi_standar) {
                        statusText = `✅ Memenuhi Standar (≥ ${stdVal}%)`;
                        statusColor = '#16a34a';
                    } else {
                        statusText = `❌ Belum Memenuhi Standar (< ${stdVal}%)`;
                        statusColor = '#dc2626';
                    }
                }

                layer.bindPopup(`
                    <div style="min-width: 160px;">
                        <h4 style="margin: 0 0 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px;">${kecName}</h4>
                        <div class="popup-stat" style="display:flex; justify-content:space-between; margin-bottom:4px; font-size:11px;">
                            <span>Cakupan Penemuan:</span> <strong>${nilaiText}</strong>
                        </div>
                        <div class="popup-stat" style="display:flex; justify-content:space-between; margin-bottom:4px; font-size:11px;">
                            <span>Standar Target:</span> <strong>${stdVal}%</strong>
                        </div>
                        <div class="popup-stat" style="margin-top: 8px; color: ${statusColor}; font-weight: bold; font-size:11px;">
                            ${statusText}
                        </div>
                    </div>
                `);

                layer.on('mouseover', function() { this.setStyle({ fillOpacity: 0.8, weight: 3, color: '#000000' }); });
                layer.on('mouseout', function() { this.setStyle({ fillOpacity: 0.6, weight: 2, color: '#000000' }); });
            }
        }).addTo(mapCakupan);
    }

    function renderPuskesmasMarkersCakupan() {
        puskesmasCakupanLayerGroup.clearLayers();
        if (!puskesmasCakupanList || !puskesmasCakupanList.length) return;
        
        puskesmasCakupanList.forEach(pusk => {
            if (pusk.latitude && pusk.longitude) {
                const marker = L.marker([parseFloat(pusk.latitude), parseFloat(pusk.longitude)], { icon: createPuskesmasIcon() });
                const stdVal = pusk.standar_target || currentStandarCakupan;
                const statusText = pusk.memenuhi_standar ? `Memenuhi Standar (≥ ${stdVal}%)` : `Belum Memenuhi Standar (< ${stdVal}%)`;
                const statusColor = pusk.memenuhi_standar ? '#059669' : '#dc2626';
                
                let extraContent = '';
                if (pusk.has_kasus_data) {
                    extraContent = `
                        <div style="font-size: 11px; color: #334155; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Total Kasus:</span> <strong>${(pusk.kasus || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Target Penemuan:</span> <strong>${(pusk.target || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Cakupan Penemuan:</span> <strong style="color: #0284c7;">${pusk.cakupan_penemuan}%</strong>
                            </div>
                            <div style="margin-top: 6px; color: ${statusColor}; font-weight: 700;">
                                ${statusText}
                            </div>
                        </div>
                    `;
                } else {
                    extraContent = `<div style="font-size: 11px; color: #94a3b8; margin-top: 6px; padding-top: 6px; border-top: 1px dashed #cbd5e1; text-align: center;">Belum ada data kasus</div>`;
                }

                marker.bindPopup(`
                    <div style="min-width: 160px;">
                        <h4 style="margin: 0 0 4px 0; font-size: 13px; color: #0284c7; border-bottom: none; padding-bottom: 0;">${pusk.nama_puskesmas}</h4>
                        <div style="font-size: 11px; color: #64748b; margin-bottom: 4px;"><i class="fas fa-map-marker-alt" style="margin-right: 4px;"></i>Kec. ${pusk.kecamatan}</div>
                        ${extraContent}
                    </div>
                `);

                marker.on('mouseover', function (e) { this.openPopup(); });
                puskesmasCakupanLayerGroup.addLayer(marker);
            }
        });
    }

    fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
        .then(res => res.json())
        .then(data => { 
            kasusGeojsonData = data; 
            renderKasusMap(); 
            renderPuskesmasMarkers();
            renderCakupanMap();
            renderPuskesmasMarkersCakupan();
        });

    document.querySelectorAll('.layer-kasus-option').forEach(opt => {
        opt.addEventListener('click', function() {
            document.querySelectorAll('.layer-kasus-option').forEach(el => {
                el.classList.remove('active');
                el.style.background = 'transparent';
                el.style.borderLeft = 'none';
            });
            this.classList.add('active');
            this.style.background = 'var(--primary-50, #f0f9ff)';
            this.style.borderLeft = '3px solid var(--primary-500, #0ea5e9)';
            this.querySelector('input[type="radio"]').checked = true;
            
            currentKasusLayerType = this.getAttribute('data-layer');
            renderKasusMap();
        });
    });

    // Fitur Download HTML2Canvas
    document.getElementById('btnDownloadMap').addEventListener('click', function() {
        const mapContainer = document.getElementById('mapExportContainer');
        const btn = this;
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        btn.disabled = true;

        // Html2canvas options
        html2canvas(mapContainer, {
            useCORS: true,
            allowTaint: false,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'Peta_Kasus_Pneumonia.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            
            btn.innerHTML = originalText;
            btn.disabled = false;
        }).catch(err => {
            console.error('Error exporting map:', err);
            alert('Terjadi kesalahan saat mengunduh peta. Pastikan koneksi internet Anda stabil.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        }).catch(err => {
            console.error('Error exporting map:', err);
            alert('Terjadi kesalahan saat mengunduh peta. Pastikan koneksi internet Anda stabil.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });

    document.getElementById('btnDownloadMapCakupan').addEventListener('click', function() {
        const mapContainer = document.getElementById('mapCakupanExportContainer');
        const btn = this;
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        btn.disabled = true;

        html2canvas(mapContainer, {
            useCORS: true,
            allowTaint: false,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'Peta_Cakupan_Pneumonia.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            
            btn.innerHTML = originalText;
            btn.disabled = false;
        }).catch(err => {
            console.error('Error exporting map:', err);
            alert('Terjadi kesalahan saat mengunduh peta. Pastikan koneksi internet Anda stabil.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });
</script>
@endpush
