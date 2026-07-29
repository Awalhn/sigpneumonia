@extends('layouts.admin')

@section('title', 'Edit ' . $title . ' - Tahun ' . $tahun)

@section('breadcrumb')
    <div class="breadcrumb">
        Data Faktor Risiko <span>></span> <a href="{{ route('dinkes.faktor_risiko', $tipe) }}" style="color: inherit; text-decoration: none;">{{ $title }}</a> <span>></span> Edit Tahun {{ $tahun }}
    </div>
@endsection

@section('content')
<div class="admin-card">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="padding: 2rem; text-align: center; background-color: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; margin-bottom: 1.5rem;">
        <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin: 0 auto 1rem auto;">
            <i class="fas fa-file-alt"></i>
        </div>
        <h2 style="font-size: 1.35rem; color: #0f172a; margin-top: 0; margin-bottom: 0.5rem; font-weight: 700;">
            Laman Isian {{ $title }}
        </h2>
        <p style="color: #64748b; font-size: 1rem; max-width: 550px; margin: 0 auto 1.5rem auto; line-height: 1.6;">
            Periode Tahun <strong>{{ $tahun }}</strong> berhasil didaftarkan. Laman isian kolom data ini siap disesuaikan begitu Anda memberikan format datanya.
        </p>
        <a href="{{ route('dinkes.faktor_risiko', $tipe) }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 0.65rem 1.5rem;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Tahun
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
.alert {
    padding: 1rem;
    margin-bottom: 1rem;
    border-radius: 6px;
}
.alert-success {
    background-color: #d1fae5;
    color: #065f46;
}
</style>
@endpush
