@extends('layouts.admin')

@section('title', 'Rekapan ' . $title . ' (Tahun ' . $tahun . ') - Puskesmas')

@section('breadcrumb')
    <div class="breadcrumb">
        Data Faktor Risiko <span>></span> <a href="{{ route('puskesmas.faktor_risiko', $tipe) }}" style="color: inherit; text-decoration: underline;">{{ $title }}</a> <span>></span> Rekapan Tahun {{ $tahun }}
    </div>
@endsection

@section('content')
<div class="admin-card">
    {{-- Header Judul & Tombol Aksi (Cetak & Kembali) --}}
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">
                Rekapan {{ $title }} (Tahun {{ $tahun }})
            </h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">
                Ringkasan data Puskesmas {{ $rekapanData['puskesmas']->nama_puskesmas ?? '' }} Tahun {{ $tahun }} (Mode Hanya-Baca)
            </p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #0284c7; padding: 0.6rem 1.5rem; font-weight: 600;" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
            <a href="{{ route('puskesmas.faktor_risiko', $tipe) }}" class="btn-secondary" style="padding: 0.6rem 1.5rem; text-decoration: none; display: inline-block; font-weight: 600; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Tabel Rekapan Read-Only Faktor Risiko Puskesmas --}}
    @if($rekapanData)
    <div style="overflow-x: auto;">
        <table class="admin-table" style="width: 100%;">
            <thead>
                <tr>
                    <th style="text-align: center; background-color: #0284c7; color: white;">Kecamatan</th>
                    <th style="text-align: center; background-color: #0284c7; color: white;">Puskesmas</th>
                    <th style="text-align: center; background-color: #0284c7; color: white;">{{ $rekapanData['label_sasaran'] }}</th>
                    <th style="text-align: center; background-color: #0284c7; color: white;">{{ $rekapanData['label_capaian'] }}</th>
                    <th style="text-align: center; background-color: #0284c7; color: white;">{{ $rekapanData['label_persentase'] }}</th>
                    <th style="text-align: center; background-color: #0284c7; color: white;">Status Verifikasi Dinkes</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; font-weight: 600;">{{ $rekapanData['puskesmas']->kecamatan }}</td>
                    <td style="text-align: center; font-weight: 700; color: #0f172a;">Puskesmas {{ $rekapanData['puskesmas']->nama_puskesmas }}</td>
                    <td style="text-align: center; font-weight: 600;">
                        {{ $rekapanData['has_data'] ? number_format($rekapanData['sasaran'], 0, ',', '.') : '-' }}
                    </td>
                    <td style="text-align: center; font-weight: 600;">
                        {{ $rekapanData['has_data'] ? number_format($rekapanData['capaian'], 0, ',', '.') : '-' }}
                    </td>
                    <td style="text-align: center; font-weight: 800; color: #0369a1; background-color: #e0f2fe;">
                        {{ $rekapanData['has_data'] ? number_format($rekapanData['persentase'], 2, ',', '.') . '%' : '-' }}
                    </td>
                    <td style="text-align: center;">
                        @if($rekapanData['is_verified'])
                            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 0.35rem 0.75rem; border-radius: 9999px; font-size: 0.85rem; font-weight: 700; background-color: #d1fae5; color: #047857;">
                                <i class="fas fa-check-circle"></i> Terverifikasi
                            </span>
                        @else
                            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 0.35rem 0.75rem; border-radius: 9999px; font-size: 0.85rem; font-weight: 700; background-color: #fee2e2; color: #b91c1c;">
                                <i class="fas fa-exclamation-circle"></i> Belum Verifikasi
                            </span>
                        @endif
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
