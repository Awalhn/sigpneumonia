@extends('layouts.admin')

@section('title', 'Laporan Prioritas Intervensi - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Laporan <span>></span> Prioritas Intervensi
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Laporan Peringkat Daerah Prioritas Intervensi</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Ringkasan dan detail data prioritas intervensi kesehatan Kabupaten Jember</p>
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
    <form method="GET" action="{{ route('dinkes.laporan.prioritas') }}" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 1; min-width: 200px;">
            <label for="tahun" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun Pelaporan</label>
            <select name="tahun" id="tahun" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Tampilkan Data</button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="table-scroll-container">
        <table class="admin-table admin-table-rekapan" style="min-width: 1000px;">
            <thead>
                <tr>
                    <th style="width: 50px;">No (Rank)</th>
                    <th>Kecamatan</th>
                    <th style="text-align: center;">Skor IR</th>
                    <th style="text-align: center;">Skor Imunisasi</th>
                    <th style="text-align: center;">Skor ASI</th>
                    <th style="text-align: center;">Skor PCV</th>
                    <th style="text-align: center;">Skor Gizi</th>
                    <th style="text-align: center;">Skor Kepadatan</th>
                    <th style="text-align: center; background-color: #e2e8f0;">Total Skor</th>
                    <th style="text-align: center;">Status Kategori</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($dataLaporan['data']) && count($dataLaporan['data']) > 0)
                    @foreach($dataLaporan['data'] as $index => $row)
                        <tr>
                            <td style="text-align: center; font-weight: bold;">{{ $index + 1 }}</td>
                            <td style="font-weight: 600;">{{ $row['kecamatan'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_ir'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_idl'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_asi'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_pcv'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_gizi'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_kepadatan'] }}</td>
                            <td style="text-align: center; font-weight: bold; background-color: #f8fafc; font-size: 1.1rem;">{{ $row['total_skor'] }}</td>
                            <td style="text-align: center;">
                                @if($row['kategori'] === 'Tinggi')
                                    <span style="background-color: #fee2e2; color: #ef4444; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Tinggi (Merah)</span>
                                @elseif($row['kategori'] === 'Sedang')
                                    <span style="background-color: #fef3c7; color: #f59e0b; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Sedang (Kuning)</span>
                                @else
                                    <span style="background-color: #dcfce7; color: #22c55e; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Rendah (Hijau)</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 2rem;">Belum ada data untuk menghasilkan skor prioritas pada tahun ini. Pastikan data kasus dan faktor risiko telah diisi.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
