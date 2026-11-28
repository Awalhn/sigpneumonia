@extends('layouts.admin')

@section('title', (isset($namaBulan) ? 'Rekapan Bulan ' . $namaBulan . ' ' . $tahun : 'Rekapan Tahunan ' . $tahun) . ' Kasus Pneumonia pada Balita - Puskesmas')

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('puskesmas.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a>
        @if(isset($namaBulan))
            <span>></span> <a href="{{ route('puskesmas.kasus_pneumonia.bulan', $tahun) }}" style="color: inherit; text-decoration: underline;">{{ $tahun }}</a>
            <span>></span> Rekapan {{ $namaBulan }}
        @else
            <span>></span> Rekapan Tahunan {{ $tahun }}
        @endif
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">
                @if(isset($namaBulan))
                    Rekapan Kasus Pneumonia pada Balita (Bulan {{ $namaBulan }} {{ $tahun }})
                @else
                    Rekapan Tahunan Kasus Pneumonia pada Balita (Tahun {{ $tahun }})
                @endif
            </h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">
                @if(isset($namaBulan))
                    Data penemuan kasus Puskesmas {{ $rekapanData['puskesmas']->nama_puskesmas ?? '' }} pada bulan {{ $namaBulan }} {{ $tahun }} (Mode Hanya-Baca)
                @else
                    Akumulasi total penemuan kasus Puskesmas {{ $rekapanData['puskesmas']->nama_puskesmas ?? '' }} dari Januari s/d Desember {{ $tahun }}
                @endif
            </p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #0284c7; padding: 0.6rem 1.5rem; font-weight: 600;" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
            <a href="{{ isset($namaBulan) ? route('puskesmas.kasus_pneumonia.bulan', $tahun) : route('puskesmas.kasus_pneumonia') }}" class="btn-secondary" style="padding: 0.6rem 1.5rem; text-decoration: none; display: inline-block; font-weight: 600; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if($rekapanData)
    <div class="table-scroll-container">
        <table class="admin-table admin-table-rekapan" id="kasusTable" style="min-width: 1900px;">
            <thead>
                <tr>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; min-width: 140px;">Kecamatan</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; min-width: 160px;">Puskesmas</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 110px;">Populasi Balita</th>
                    <th rowspan="4" style="vertical-align: middle; text-align: center; width: 130px;">Target Penemuan Kasus Pneumonia</th>
                    <th colspan="15" style="text-align: center; background-color: #0284c7; color: white;">
                        Total Penemuan (0-59 bln) {{ isset($namaBulan) ? $namaBulan . ' ' . $tahun : 'akumulasi ' . $tahun }}
                    </th>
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
                <tr>
                    <td style="font-weight: 600;">{{ $rekapanData['puskesmas']->kecamatan }}</td>
                    <td style="font-weight: 700; color: #0f172a;">Puskesmas {{ $rekapanData['puskesmas']->nama_puskesmas }}</td>
                    <td style="text-align: right;">{{ number_format($rekapanData['populasi'], 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 600;">{{ number_format($rekapanData['target'], 0, ',', '.') }}</td>

                    <td style="text-align: right;">{{ number_format($rekapanData['p_kurang_1_l'], 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($rekapanData['p_kurang_1_p'], 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($rekapanData['p_1_5_l'], 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($rekapanData['p_1_5_p'], 0, ',', '.') }}</td>

                    <td style="text-align: right;">{{ number_format($rekapanData['pb_kurang_1_l'], 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($rekapanData['pb_kurang_1_p'], 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($rekapanData['pb_1_5_l'], 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($rekapanData['pb_1_5_p'], 0, ',', '.') }}</td>

                    <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($rekapanData['sub_kurang_1_l'], 0, ',', '.') }}</td>
                    <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($rekapanData['sub_kurang_1_p'], 0, ',', '.') }}</td>
                    <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($rekapanData['sub_1_5_l'], 0, ',', '.') }}</td>
                    <td style="text-align: right; background-color: #f1f5f9; font-weight: 600;">{{ number_format($rekapanData['sub_1_5_p'], 0, ',', '.') }}</td>
                    <td style="text-align: right; background-color: #e2e8f0; font-weight: 700;">{{ number_format($rekapanData['subtotal_l'], 0, ',', '.') }}</td>
                    <td style="text-align: right; background-color: #e2e8f0; font-weight: 700;">{{ number_format($rekapanData['subtotal_p'], 0, ',', '.') }}</td>

                    <td style="text-align: right; background-color: #e0f2fe; font-weight: 800; color: #0369a1;">{{ number_format($rekapanData['total_kasus'], 0, ',', '.') }}</td>
                    <td style="text-align: right; color: #dc2626; font-weight: 600;">{{ number_format($rekapanData['kematian'], 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 600;">{{ number_format($rekapanData['incidence_rate'], 1, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 700; color: {{ $rekapanData['cakupan'] >= 100 ? '#16a34a' : '#dc2626' }};">
                        {{ number_format($rekapanData['cakupan'], 1, ',', '.') }}%
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
        <div style="text-align: center; color: #6b7280; padding: 2rem;">Belum ada data rekapan untuk tahun {{ $tahun }}.</div>
    @endif
</div>
@endsection
