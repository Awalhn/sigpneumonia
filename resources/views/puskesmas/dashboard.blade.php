@extends('layouts.admin')

@section('title', 'Dashboard Petugas Puskesmas')

@section('breadcrumb')
    <div class="breadcrumb">
        Dashboard
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div style="padding: 1rem 0;">
        <h1 style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.5rem;">
            Selamat Datang, {{ $user->name }}
        </h1>
        <p style="color: #64748b; font-size: 1rem; margin-bottom: 1.5rem;">
            Anda login sebagai Petugas <strong>{{ $puskesmas->nama_puskesmas ?? 'Puskesmas' }}</strong> (Kecamatan {{ $puskesmas->kecamatan ?? '-' }}).
        </p>

        <div style="background-color: #f0f9ff; border-left: 4px solid #0284c7; padding: 1.25rem; border-radius: 6px; margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 10px; color: #0369a1; font-weight: 600; font-size: 1.05rem; margin-bottom: 0.5rem;">
                <i class="fas fa-info-circle" style="font-size: 1.2rem;"></i> Informasi Penting
            </div>
            <p style="margin: 0; color: #334155; font-size: 0.95rem; line-height: 1.5;">
                Silakan akses menu <strong>Data Kasus > Kasus Pneumonia pada Balita</strong> untuk menginputkan data capaian bulanan Puskesmas Anda. Seluruh data yang Anda simpan akan langsung terkumpul di sistem rekapitulasi Dinas Kesehatan Kabupaten Jember.
            </p>
        </div>

        <a href="{{ route('puskesmas.kasus_pneumonia') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 0.65rem 1.5rem; text-decoration: none;">
            <i class="fas fa-edit"></i> Input Data Kasus Pneumonia
        </a>
    </div>
</div>
@endsection
