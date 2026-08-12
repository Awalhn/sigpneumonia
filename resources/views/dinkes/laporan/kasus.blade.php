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
    
    @media print {
        body.print-grafik-only * {
            visibility: hidden;
        }
        body.print-grafik-only .chart-page-inner,
        body.print-grafik-only .chart-page-inner * {
            visibility: visible;
        }
        body.print-grafik-only .chart-page-inner {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            box-shadow: none !important;
            border: none !important;
        }
        body.print-grafik-only .admin-actions button,
        body.print-grafik-only .filter-form {
            display: none !important;
        }
        body.print-grafik-only canvas {
            max-width: 100% !important;
            height: auto !important;
        }

        /* Mode cetak peta paling aman tanpa memindah elemen DOM sama sekali */
        body.print-map-safe-mode .admin-sidebar,
        body.print-map-safe-mode .admin-topbar,
        body.print-map-safe-mode .breadcrumb,
        body.print-map-safe-mode .admin-actions,
        body.print-map-safe-mode .filter-form,
        body.print-map-safe-mode .map-sidebar,
        body.print-map-safe-mode .admin-card-header,
        body.print-map-safe-mode form {
            display: none !important;
        }

        body.print-map-safe-mode .admin-card:not(.print-active-card) {
            display: none !important;
        }

        body.print-map-safe-mode .admin-layout,
        body.print-map-safe-mode .main-content,
        body.print-map-safe-mode .admin-main,
        body.print-map-safe-mode .admin-card,
        body.print-map-safe-mode .map-wrapper,
        body.print-map-safe-mode .map-container {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            position: static !important;
            background: white !important;
        }

        body.print-map-safe-mode .map-wrapper {
            zoom: 0.65; /* Skala seluruh map menjadi 65% agar muat di kertas A4 tanpa sisa putih */
            width: 1600px !important;
            margin: 0 auto !important;
        }

        body.print-map-safe-mode .map-container {
            width: 1600px !important;
            height: 900px !important; /* Kurangi tinggi agar Legend di bottom-right tidak jatuh ke halaman 2 */
            background: white;
        }
        
        body.print-map-safe-mode .map-container > div {
            width: 100% !important;
            height: 100% !important;
            overflow: hidden !important;
        }

        /* Mencegah tumpahan ke halaman 2 */
        body.print-map-safe-mode {
            overflow: hidden !important;
            height: 100vh !important;
        }

        @page {
            size: landscape;
            margin: 5mm;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-card" style="max-width: 100%;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Laporan Kasus & Temuan Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Ringkasan dan detail data kasus kesehatan Kabupaten Jember</p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-secondary" style="padding: 0.6rem 1.5rem; font-weight: 600; background-color: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer;" onclick="exportTableToExcel('kasusTable', 'Laporan_Kasus_Pneumonia')">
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
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Filter</button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="table-scroll-container" style="overflow-x: auto; max-width: 100%;">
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


<div class="admin-card" style="margin-top: 2rem; padding: 0;">
<div class="chart-page-inner" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                            <i class="fas fa-chart-line" style="color: #5B6ABF; margin-right: 8px;"></i>Grafik Kasus dan Cakupan Penemuan Pneumonia pada Balita
                        </h2>
                        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 0;">Visualisasi tren data kasus pneumonia per bulan di Kabupaten Jember</p>
                    </div>
                    <div style="display: flex; gap: 0.75rem; align-items: center;">
                        <button type="button" class="btn-primary" style="background-color: #ef4444; padding: 0.5rem 1.2rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; color: white;" onclick="cetakGrafik()">
                            <i class="fas fa-print"></i> Cetak PDF
                        </button>
                    </div>
                </div>

                
                {{-- Filter Form Grafik --}}
                <form method="GET" action="{{ route('dinkes.laporan.kasus') }}" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; align-items: flex-end; flex-wrap: wrap;">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tingkat_laporan" value="{{ $tingkatLaporan }}">
                    <input type="hidden" name="tahun_map" value="{{ $tahunMap }}">
                    <input type="hidden" name="bulan_map" value="{{ $bulanMap }}">
                    <input type="hidden" name="tahun_cakupan" value="{{ $tahunCakupan }}">
                    
                    <div style="flex: 1; max-width: 250px;">
                        <label for="tahun_grafik" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun</label>
                        <select name="tahun_grafik" id="tahun_grafik" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                            @foreach($availableYears as $y)
                                <option value="{{ $y }}" {{ $tahunGrafik == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Filter</button>
                    </div>
                </form>
<div class="map-wrapper">
                    {{-- Sidebar Layer --}}
                    <aside class="map-sidebar">
                        <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Kategori Grafik</h3>
                        <div class="layer-grafik-option active" data-layer="tren_kasus" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: var(--primary-50); border-left: 3px solid var(--primary-500);">
                            <input type="radio" name="layerGrafik" id="layerTrenKasus" value="tren_kasus" checked style="accent-color: var(--primary-500);">
                            <label for="layerTrenKasus" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Tren Kasus Bulanan</label>
                        </div>
                        <div class="layer-grafik-option" data-layer="tren_cakupan" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenCakupan" value="tren_cakupan" style="accent-color: var(--primary-500);">
                            <label for="layerTrenCakupan" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Grafik Penemuan Pneumonia pada Balita</label>
                        </div>
                        <div class="layer-grafik-option" data-layer="tren_gender" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenGender" value="tren_gender" style="accent-color: var(--primary-500);">
                            <label for="layerTrenGender" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kasus Berdasarkan Gender per Lokasi</label>
                        </div>
                        <div class="layer-grafik-option" data-layer="tren_gender_bulanan" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenGenderBulanan" value="tren_gender_bulanan" style="accent-color: var(--primary-500);">
                            <label for="layerTrenGenderBulanan" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kasus Berdasarkan Gender per Bulan</label>
                        </div>
                        <div class="layer-grafik-option" data-layer="tren_umur" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenUmur" value="tren_umur" style="accent-color: var(--primary-500);">
                            <label for="layerTrenUmur" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kasus Berdasarkan Kelompok Umur</label>
                        </div>
                        <div class="layer-grafik-option" data-layer="tren_kematian" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenKematian" value="tren_kematian" style="accent-color: var(--primary-500);">
                            <label for="layerTrenKematian" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Grafik Kematian Pneumonia pada Balita</label>
                        </div>
                    </aside>

                    {{-- Chart Container --}}
                    <div class="map-container" style="border-radius: 10px; border: 1px solid var(--gray-200); padding: 1.5rem; background: #f8fafc; min-height: 500px; position: relative;">
                        
                        {{-- Select Agregasi Puskesmas/Kecamatan --}}
                        <div id="filterAgregasiContainer1" style="display: none; position: absolute; top: 0.5rem; left: 0; width: 100%; padding-right: 1.5rem; z-index: 10; pointer-events: none;">
                            <div style="display: flex; justify-content: flex-end; width: 100%; pointer-events: auto;">
                                <select id="selectAgregasi1" style="width: 200px; padding: 0.5rem 1rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; cursor: pointer; background-color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                                    <option value="puskesmas">Puskesmas</option>
                                    <option value="kecamatan">Kecamatan</option>
                                </select>
                            </div>
                        </div>

                        {{-- Wrapper Chart 1 (Tren Kasus Bulanan) --}}
                        <div id="wrapperTren" style="position: relative; height: 450px; width: 100%; margin-top: 1.5rem;">
                            <canvas id="chartTrenCakupan"></canvas>
                        </div>

                        {{-- Wrapper Chart 2 (Cakupan per Puskesmas) --}}
                        <div id="wrapperCakupan" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
                            {{-- Min-width besar agar 50 puskesmas tidak sempit --}}
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartCakupanPuskesmas"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 3 (Gender per Puskesmas) --}}
                        <div id="wrapperGender" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
                            <div style="min-width: 2500px; height: 100%;">
                                <canvas id="chartGenderPuskesmas"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 4 (Gender per Bulan) --}}
                        <div id="wrapperGenderBulanan" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
                            <div style="min-width: 1000px; height: 100%;">
                                <canvas id="chartGenderBulanan"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 5 (Kelompok Umur - Pie Chart) --}}
                        <div id="wrapperUmur" style="position: relative; height: 460px; width: 100%; display: none; padding-bottom: 10px; justify-content: center; align-items: center; margin-top: 1.5rem;">
                            <div style="width: 100%; max-width: 450px; height: 100%;">
                                <canvas id="chartUmur"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 6 (Kematian per Bulan) --}}
                        <div id="wrapperKematian" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
                            <div style="min-width: 1000px; height: 100%;">
                                <canvas id="chartKematian"></canvas>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>


<div class="admin-card" style="margin-top: 2rem; max-width: 100%;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Peta Spasial Kasus Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Visualisasi dan pemetaan persebaran penemuan kasus per kecamatan</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #ef4444; padding: 0.6rem 1.5rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; color: white;" onclick="cetakPeta('mapExportContainer', 'Peta Spasial Kasus Pneumonia')">
                <i class="fas fa-print"></i> Cetak PDF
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
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem; background-color: #0ea5e9;">Filter</button>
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

<div class="admin-card" style="margin-top: 2rem; max-width: 100%;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Peta Cakupan Penemuan Pneumonia pada Balita</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Visualisasi pencapaian target penemuan kasus berdasarkan standar tahunan</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #ef4444; padding: 0.6rem 1.5rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; color: white;" onclick="cetakPeta('mapCakupanExportContainer', 'Peta Cakupan Penemuan Pneumonia pada Balita')">
                <i class="fas fa-print"></i> Cetak PDF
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
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem; background-color: #0ea5e9;">Filter</button>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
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

        Chart.register(ChartDataLabels);
    Chart.defaults.set('plugins.datalabels', { display: false });
    // ===== CHART GRAFIK KASUS =====
    let masterDataGrafik = @json($dataGrafik);
    let masterDataRisiko = @json($dataGrafik);
    const tahunAktifDefault = '{{ $tahunGrafik }}';

    // Shared chart options
    const sharedOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'bottom',
                align: 'center',
                labels: {
                    font: { family: 'Poppins', size: 12 },
                    color: '#64748b',
                    padding: 20,
                    boxWidth: 15
                }
            }
        },
        scales: {
            x: {
                ticks: { font: { family: 'Poppins', size: 11 }, color: '#94a3b8' },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            y: {
                ticks: { font: { family: 'Poppins', size: 11 }, color: '#94a3b8' },
                grid: { color: 'rgba(0,0,0,0.04)' }
            }
        },
        layout: {
            padding: {
                top: 25,
                right: 20
            }
        }
    };

    // Shared options specifically for Bar charts (Faktor Risiko)
    const sharedBarOptions = {
        ...sharedOptions,
        layout: {
            padding: {
                top: 35, // Extra top padding for datalabels
                right: 20
            }
        },
        plugins: {
            ...sharedOptions.plugins,
            datalabels: {
                display: true,
                anchor: 'end',
                align: 'top',
                color: '#475569',
                font: {
                    family: 'Poppins',
                    size: 11,
                    weight: 600
                },
                formatter: function(value) {
                    return Number.isInteger(value) ? value : parseFloat(value).toFixed(1);
                }
            }
        }
    };

    // Chart 1: Tren Kasus Bulanan
    const ctxTren = document.getElementById('chartTrenCakupan').getContext('2d');
    let chartTrenInstance = new Chart(ctxTren, {
        type: 'line',
        data: {
            labels: masterDataGrafik.tren_cakupan.labels,
            datasets: [{
                label: 'Total Kasus Bulanan',
                data: masterDataGrafik.tren_cakupan.values,
                borderColor: '#5B6ABF',
                backgroundColor: '#5B6ABF',
                borderWidth: 2,
                fill: false,
                tension: 0,
                pointBackgroundColor: '#5B6ABF',
                pointBorderColor: '#5B6ABF',
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            ...sharedOptions,
            plugins: {
                ...sharedOptions.plugins,
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            animation: {
                onComplete: function() {
                    const chartInstance = this;
                    const ctx = chartInstance.ctx;
                    // Font styling
                    let fontString = '11px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(11, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#000000';

                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            ctx.fillText(data, bar.x, bar.y - 15);
                        });
                    });
                }
            },
            scales: {
                ...sharedOptions.scales,
                y: {
                    ...sharedOptions.scales.y,
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 2: Cakupan Penemuan Pneumonia per Puskesmas
    const ctxCakupan = document.getElementById('chartCakupanPuskesmas').getContext('2d');
    
    // Array untuk garis target yang lurus
    const getTargetArray = (len, val) => Array(len).fill(val);

    let chartCakupanInstance = new Chart(ctxCakupan, {
        type: 'line',
        data: {
            labels: masterDataGrafik.cakupan_puskesmas.labels,
            datasets: [
                {
                    label: 'Cakupan (%)',
                    data: masterDataGrafik.cakupan_puskesmas.values,
                    borderColor: '#3b82f6', // Biru
                    backgroundColor: '#3b82f6',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                },
                {
                    label: 'Target',
                    data: getTargetArray(masterDataGrafik.cakupan_puskesmas.labels.length, masterDataGrafik.cakupan_puskesmas.standar),
                    borderColor: '#f97316', // Oranye/Merah
                    backgroundColor: '#f97316',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0,
                    pointRadius: 0, // Sembunyikan titik untuk garis target
                    pointHoverRadius: 0,
                }
            ]
        },
        options: {
            ...sharedOptions,
            plugins: {
                ...sharedOptions.plugins,
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            animation: {
                onComplete: function() {
                    const chartInstance = this;
                    const ctx = chartInstance.ctx;
                    // Font styling
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#000000';

                    // Hanya tampilkan angka pada dataset pertama (Cakupan)
                    const dataset = this.data.datasets[0];
                    const meta = chartInstance.getDatasetMeta(0);
                    meta.data.forEach(function(bar, index) {
                        const data = dataset.data[index];
                        // Render format dengan koma untuk desimal misal 101,00%
                        const formattedText = parseFloat(data).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
                        ctx.fillText(formattedText, bar.x, bar.y - 12);
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        maxRotation: 45, // Miringkan label sumbu x agar tidak bertumpuk
                        minRotation: 45,
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 3: Kasus per Gender per Puskesmas
    const ctxGender = document.getElementById('chartGenderPuskesmas').getContext('2d');
    
    let chartGenderInstance = new Chart(ctxGender, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.kasus_gender.labels,
            datasets: [
                {
                    label: 'L',
                    data: masterDataGrafik.kasus_gender.values_l,
                    backgroundColor: '#3b82f6', // Biru untuk Laki-laki
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'P',
                    data: masterDataGrafik.kasus_gender.values_p,
                    backgroundColor: '#ec4899', // Merah Muda untuk Perempuan
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: {
            ...sharedOptions,
            plugins: {
                ...sharedOptions.plugins,
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            animation: {
                onComplete: function() {
                    const chartInstance = this;
                    const ctx = chartInstance.ctx;
                    // Font styling
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillStyle = '#000000';

                    // Tampilkan angka pada tiap bar
                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            if(data > 0) { // Hanya tampilkan angka jika > 0 agar tidak terlalu ramai
                                ctx.fillText(data, bar.x, bar.y - 2);
                            }
                        });
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        maxRotation: 45,
                        minRotation: 45,
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)', drawOnChartArea: false } // Hilangkan grid vertikal
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 4: Kasus per Gender per Bulan
    const ctxGenderBulanan = document.getElementById('chartGenderBulanan').getContext('2d');
    
    let chartGenderBulananInstance = new Chart(ctxGenderBulanan, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.tren_gender_bulanan.labels,
            datasets: [
                {
                    label: 'L',
                    data: masterDataGrafik.tren_gender_bulanan.values_l,
                    backgroundColor: '#3b82f6', // Biru untuk Laki-laki
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'P',
                    data: masterDataGrafik.tren_gender_bulanan.values_p,
                    backgroundColor: '#ec4899', // Merah Muda untuk Perempuan
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: {
            ...sharedOptions,
            plugins: {
                ...sharedOptions.plugins,
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            animation: {
                onComplete: function() {
                    const chartInstance = this;
                    const ctx = chartInstance.ctx;
                    // Font styling
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillStyle = '#000000';

                    // Tampilkan angka pada tiap bar
                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            if(data > 0) { // Hanya tampilkan angka jika > 0 agar tidak terlalu ramai
                                ctx.fillText(data, bar.x, bar.y - 2);
                            }
                        });
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)', drawOnChartArea: false } // Hilangkan grid vertikal
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 5: Kasus Berdasarkan Kelompok Umur (Pie Chart)
    const ctxUmur = document.getElementById('chartUmur').getContext('2d');
    
    let chartUmurInstance = new Chart(ctxUmur, {
        type: 'pie',
        data: {
            labels: masterDataGrafik.kasus_umur.labels,
            datasets: [
                {
                    data: masterDataGrafik.kasus_umur.values,
                    backgroundColor: [
                        '#8b5cf6', // Ungu untuk Bayi < 1 Tahun
                        '#10b981'  // Hijau untuk Balita 1 - 5 Tahun
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        font: { family: 'Poppins', size: 12 },
                        color: '#64748b',
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed !== null) {
                                label += context.parsed + ' Kasus';
                            }
                            return label;
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    });

    // Chart 6: Kematian Pneumonia per Bulan (Bar Chart)
    const ctxKematian = document.getElementById('chartKematian').getContext('2d');
    
    let chartKematianInstance = new Chart(ctxKematian, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.tren_kematian.labels,
            datasets: [
                {
                    label: 'Jumlah Kematian',
                    data: masterDataGrafik.tren_kematian.values,
                    backgroundColor: '#ef4444', // Merah Kematian
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: {
            ...sharedOptions,
            plugins: {
                ...sharedOptions.plugins,
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            animation: {
                onComplete: function() {
                    const chartInstance = this;
                    const ctx = chartInstance.ctx;
                    // Font styling
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillStyle = '#000000';

                    // Tampilkan angka pada tiap bar
                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            if(data > 0) { // Hanya tampilkan angka jika > 0
                                ctx.fillText(data, bar.x, bar.y - 2);
                            }
                        });
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)', drawOnChartArea: false } // Hilangkan grid vertikal
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    
    
    
// Layer switcher logic for Grafik sidebar
    document.querySelectorAll('.layer-grafik-option').forEach(function(option) {
        option.addEventListener('click', function() {
            document.querySelectorAll('.layer-grafik-option').forEach(o => {
                o.classList.remove('active');
                o.style.background = 'transparent';
                o.style.borderLeft = 'none';
            });
            this.classList.add('active');
            this.style.background = 'var(--primary-50)';
            this.style.borderLeft = '3px solid var(--primary-500)';
            const radio = this.querySelector('input[type="radio"]');
            
            if (radio) {
                radio.checked = true;
                
                // Toggle Canvas Display
                const wrapperTren = document.getElementById('wrapperTren');
                const wrapperCakupan = document.getElementById('wrapperCakupan');
                const wrapperGender = document.getElementById('wrapperGender');
                const wrapperGenderBulanan = document.getElementById('wrapperGenderBulanan');
                const wrapperUmur = document.getElementById('wrapperUmur');
                const wrapperKematian = document.getElementById('wrapperKematian');
                const filterContainer1 = document.getElementById('filterAgregasiContainer1');
                
                // Hide filter container by default
                filterContainer1.style.display = 'none';

                if (radio.value === 'tren_kasus') {
                    wrapperTren.style.display = 'block';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    chartTrenInstance.reset();
                    chartTrenInstance.update();
                } else if (radio.value === 'tren_cakupan') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'block';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    filterContainer1.style.display = 'block';
                    chartCakupanInstance.reset();
                    chartCakupanInstance.resize();
                    chartCakupanInstance.update();
                } else if (radio.value === 'tren_gender') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'block';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    filterContainer1.style.display = 'block';
                    chartGenderInstance.reset();
                    chartGenderInstance.resize();
                    chartGenderInstance.update();
                } else if (radio.value === 'tren_gender_bulanan') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'block';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    chartGenderBulananInstance.reset();
                    chartGenderBulananInstance.update();
                } else if (radio.value === 'tren_umur') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'flex'; // Pakai flex untuk center pie chart
                    wrapperKematian.style.display = 'none';
                    chartUmurInstance.reset();
                    chartUmurInstance.update();
                } else if (radio.value === 'tren_kematian') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'block';
                    chartKematianInstance.reset();
                    chartKematianInstance.update();
                }
            }
        });
    });

    
// Agregasi Filter Logic (Dropdown)
    function applyAgregasiFilter() {
        const mode = document.getElementById('selectAgregasi1').value; // 'puskesmas' or 'kecamatan'
        
        // 1. Chart Cakupan
        const cakupanData = mode === 'kecamatan' ? masterDataGrafik.cakupan_kecamatan : masterDataGrafik.cakupan_puskesmas;
        if (cakupanData) {
            chartCakupanInstance.data.labels = cakupanData.labels;
            chartCakupanInstance.data.datasets[0].data = cakupanData.values;
            chartCakupanInstance.data.datasets[1].data = getTargetArray(cakupanData.labels.length, cakupanData.standar);
            chartCakupanInstance.update();
        }

        // 2. Chart Gender per Lokasi
        const genderData = mode === 'kecamatan' ? masterDataGrafik.kasus_gender_kecamatan : masterDataGrafik.kasus_gender;
        if (genderData) {
            chartGenderInstance.data.labels = genderData.labels;
            chartGenderInstance.data.datasets[0].data = genderData.values_l;
            chartGenderInstance.data.datasets[1].data = genderData.values_p;
            chartGenderInstance.update();
        }
    }

    

    document.getElementById('selectAgregasi1').addEventListener('change', function() {
        applyAgregasiFilter();
    });
    
    // Drag to scroll functionality for chart wrappers
    document.querySelectorAll('[style*="overflow-x: auto"]').forEach(wrapper => {
        let isDown = false;
        let startX;
        let scrollLeft;

        wrapper.addEventListener('mousedown', (e) => {
            isDown = true;
            wrapper.style.cursor = 'grabbing';
            startX = e.pageX - wrapper.offsetLeft;
            scrollLeft = wrapper.scrollLeft;
        });
        wrapper.addEventListener('mouseleave', () => {
            isDown = false;
            wrapper.style.cursor = 'default';
        });
        wrapper.addEventListener('mouseup', () => {
            isDown = false;
            wrapper.style.cursor = 'default';
        });
        wrapper.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - wrapper.offsetLeft;
            const walk = (x - startX) * 2; // scroll speed
            wrapper.scrollLeft = scrollLeft - walk;
        });
    });
    
// ===== PETA KASUS =====
    const mapKasus = L.map('mapKasus', { center: [-8.1845, 113.6681], zoom: 11, zoomControl: true, scrollWheelZoom: true });
    window.mapKasus = mapKasus; // Ekspos ke window agar bisa diakses oleh fungsi cetak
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

    // ===== PETA CAKUPAN PENEMUAN PNEUMONIA =====
    const mapCakupan = L.map('mapCakupan', { center: [-8.1845, 113.6681], zoom: 11, zoomControl: true, scrollWheelZoom: true });
    window.mapCakupan = mapCakupan; // Ekspos ke window agar bisa diakses oleh fungsi cetak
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
        }).catch(err => {
            console.error('Error exporting map:', err);
            alert('Terjadi kesalahan saat mengunduh peta. Pastikan koneksi internet Anda stabil.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });

    function exportTableToExcel(tableID, filename = ''){
        var tableSelect = document.getElementById(tableID);
        
        var template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x' + ':ExcelWorkbook><x' + ':ExcelWorksheets><x' + ':ExcelWorksheet><x' + ':Name>Worksheet</x' + ':Name><x' + ':WorksheetOptions><x' + ':DisplayGridlines/></x' + ':WorksheetOptions></x' + ':ExcelWorksheet></x' + ':ExcelWorksheets></x' + ':ExcelWorkbook></xml><![endif]--><meta charset="utf-8"></head><body>' + tableSelect.outerHTML + '</body></html>';
        
        var dataType = 'application/vnd.ms-excel';
        filename = filename ? filename + '.xls' : 'excel_data.xls';
        
        var downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        
        if(navigator.msSaveOrOpenBlob){
            var blob = new Blob(['\ufeff', template], {
                type: dataType
            });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            downloadLink.href = 'data:' + dataType + ';base64,' + btoa(unescape(encodeURIComponent(template)));
            downloadLink.download = filename;
            downloadLink.click();
        }
        document.body.removeChild(downloadLink);
    }
</script>
<script>
    // Fitur Cetak Grafik menggunakan Native Browser Print
    function cetakGrafik() {
        let activeWrapperId = 'wrapperTren';
        if (document.getElementById('wrapperCakupan').style.display !== 'none') activeWrapperId = 'wrapperCakupan';
        else if (document.getElementById('wrapperGender').style.display !== 'none') activeWrapperId = 'wrapperGender';
        else if (document.getElementById('wrapperGenderBulanan').style.display !== 'none') activeWrapperId = 'wrapperGenderBulanan';
        else if (document.getElementById('wrapperUmur').style.display !== 'none') activeWrapperId = 'wrapperUmur';
        else if (document.getElementById('wrapperKematian').style.display !== 'none') activeWrapperId = 'wrapperKematian';

        const chartContainer = document.getElementById(activeWrapperId);
        const canvas = chartContainer.querySelector('canvas');
        
        if (canvas) {
            // Ambil gambar dari canvas
            const imgData = canvas.toDataURL('image/png', 1.0);
            
            // Buka tab baru untuk print
            const printWindow = window.open('', '_blank');
            if (printWindow) {
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Cetak Grafik Pneumonia</title>
                            <style>
                                @page { size: landscape; margin: 10mm; }
                                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; text-align: center; padding: 20px; }
                                img { max-width: 100%; max-height: 80vh; margin-top: 20px; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; }
                                h2 { color: #1e293b; margin-bottom: 5px; font-size: 24px; }
                                p { color: #64748b; font-size: 14px; margin-top: 0; }
                            </style>
                        </head>
                        <body>
                            <h2>Grafik Kasus dan Cakupan Penemuan Pneumonia</h2>
                            <p>Kabupaten Jember</p>
                            <img src="${imgData}" onload="setTimeout(() => { window.print(); window.close(); }, 500);" />
                        </body>
                    </html>
                `);
                printWindow.document.close();
            } else {
                alert('Pop-up terblokir oleh browser. Izinkan pop-up untuk mencetak grafik.');
            }
        }
    }

    // Fitur Cetak Peta ke PDF (Resolusi Tinggi & Skala Otomatis)
    function cetakPeta(containerId, judul) {
        const isKasus = containerId === 'mapExportContainer';
        const mapName = isKasus ? 'mapKasus' : 'mapCakupan';
        const mapContainer = document.getElementById(mapName);
        const mapInstance = window[mapName];
        
        if (!mapContainer || !mapInstance) return;

        // 1. Identifikasi wadah kartu utama
        const adminCard = mapContainer.closest('.admin-card');
        const mapWrapper = mapContainer.closest('.map-wrapper');
        
        // Dapatkan nama layer yang sedang aktif untuk dijadikan sub-judul
        let subJudul = 'Kabupaten Jember';
        if (isKasus) {
            const activeRadio = document.querySelector('input[name="layerKasus"]:checked');
            if (activeRadio && activeRadio.nextElementSibling) {
                subJudul = activeRadio.nextElementSibling.innerText;
            }
        } else {
            const activeCakupanRadio = document.querySelector('input[name="layerCakupan"]:checked');
            if (activeCakupanRadio && activeCakupanRadio.nextElementSibling) {
                subJudul = activeCakupanRadio.nextElementSibling.innerText;
            }
        }
        
        // 2. Buat elemen judul sementara
        const printTitle = document.createElement('div');
        printTitle.id = 'temp-print-title';
        printTitle.innerHTML = `
            <h2 style="color: #1e293b; margin: 0 0 10px 0; font-size: 32px; font-family: 'Segoe UI', sans-serif; text-align: center;">${judul}</h2>
            <p style="color: #64748b; font-size: 18px; margin: 0 0 15px 0; font-family: 'Segoe UI', sans-serif; text-align: center; font-weight: 500;">${subJudul}</p>
        `;
        mapWrapper.insertBefore(printTitle, mapWrapper.firstChild);

        // 3. Tambahkan class CSS khusus
        if (adminCard) adminCard.classList.add('print-active-card');
        document.body.classList.add('print-map-safe-mode');

        // 4. Paksa peta menjadi sangat besar secara fisik agar Leaflet merender area yang luas pada zoom 11
        const originalWidth = mapContainer.style.width;
        const originalHeight = mapContainer.style.height;
        mapContainer.style.width = '1600px';
        mapContainer.style.height = '900px'; // Disesuaikan agar tidak luber ke halaman 2

        // 5. Perbarui ukuran Leaflet dan pusatkan peta ke Jember
        mapInstance.invalidateSize();
        mapInstance.setView([-8.22, 113.6681], 11, {animate: false});
        
        // 6. Tunggu sejenak agar tile Leaflet resolusi tinggi termuat penuh
        setTimeout(() => {
            window.print();

            // 7. Kembalikan semuanya ke kondisi semula setelah print dialog ditutup
            if (adminCard) adminCard.classList.remove('print-active-card');
            document.body.classList.remove('print-map-safe-mode');
            if (printTitle.parentNode) printTitle.parentNode.removeChild(printTitle);

            // Trik untuk memaksa flexbox recalculation agar map tidak stuck di 1600px
            mapContainer.style.width = '300px';
            mapInstance.invalidateSize();

            setTimeout(() => {
                mapContainer.style.width = originalWidth;
                mapContainer.style.height = originalHeight;
                mapInstance.invalidateSize();
                if (isKasus) {
                    mapInstance.setView([-8.1845, 113.6681], 11, {animate: false});
                }
            }, 50);

        }, 800);
    }
</script>
@endpush
