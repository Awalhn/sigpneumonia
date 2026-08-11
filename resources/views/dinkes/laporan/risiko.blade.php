@extends('layouts.admin')

@section('title', 'Laporan Faktor Risiko - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Laporan <span>></span> Faktor Risiko
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Laporan Faktor Risiko Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Ringkasan dan detail data faktor risiko kesehatan Kabupaten Jember</p>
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
    <form method="GET" action="{{ route('dinkes.laporan.risiko') }}" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        
        <div style="flex: 1; min-width: 150px;">
            <label for="tahun" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun Pelaporan</label>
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

        <div style="flex: 1; min-width: 200px;">
            <label for="jenis_faktor" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Jenis Faktor</label>
            <select name="jenis_faktor" id="jenis_faktor" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                <option value="semua" {{ $jenisFaktor == 'semua' ? 'selected' : '' }}>Gabungan (Semua Faktor)</option>
                <option value="imunisasi" {{ $jenisFaktor == 'imunisasi' ? 'selected' : '' }}>Imunisasi Dasar Lengkap</option>
                <option value="asi" {{ $jenisFaktor == 'asi' ? 'selected' : '' }}>ASI Eksklusif</option>
                <option value="pcv" {{ $jenisFaktor == 'pcv' ? 'selected' : '' }}>Vaksinasi PCV</option>
                <option value="gizi" {{ $jenisFaktor == 'gizi' ? 'selected' : '' }}>Balita Gizi Buruk</option>
                <option value="kepadatan" {{ $jenisFaktor == 'kepadatan' ? 'selected' : '' }}>Kepadatan Penduduk</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Tampilkan Data</button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="table-scroll-container">
        <table class="admin-table admin-table-rekapan" style="min-width: 1200px;">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 50px;">No</th>
                    <th rowspan="2">Kecamatan</th>
                    @if($tingkatLaporan === 'puskesmas')
                    <th rowspan="2">Puskesmas</th>
                    @endif
                    
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                    <th colspan="3" style="text-align: center;">Imunisasi Dasar Lengkap</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                    <th colspan="3" style="text-align: center;">ASI Eksklusif</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                    <th colspan="3" style="text-align: center;">Vaksinasi PCV</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                    <th colspan="3" style="text-align: center;">Balita Gizi Buruk (Underweight)</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'kepadatan')
                    <th style="text-align: center;" rowspan="2">Kepadatan Penduduk (Jiwa/km²)</th>
                    @endif
                </tr>
                <tr>
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran (Surviving Infant)</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran (Surviving Infant)</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($dataLaporan as $index => $row)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $row['kecamatan'] }}</td>
                        @if($tingkatLaporan === 'puskesmas')
                        <td>{{ $row['puskesmas']->nama_puskesmas }}</td>
                        @endif
                        
                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                        <td style="text-align: right;">{{ number_format($row['imunisasi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['imunisasi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['imunisasi']['persentase'], 1, ',', '') }}%</td>
                        @endif
                        
                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                        <td style="text-align: right;">{{ number_format($row['asi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['asi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['asi']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                        <td style="text-align: right;">{{ number_format($row['pcv']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['pcv']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['pcv']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                        <td style="text-align: right;">{{ number_format($row['gizi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['gizi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['gizi']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'kepadatan')
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['kepadatan']['persentase'], 0, ',', '.') }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $jenisFaktor === 'semua' ? ($tingkatLaporan === 'puskesmas' ? 16 : 15) : ($tingkatLaporan === 'puskesmas' ? 6 : 5) }}" style="text-align: center; padding: 2rem;">Belum ada data faktor risiko untuk tahun ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
