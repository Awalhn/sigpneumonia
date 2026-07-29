@extends('layouts.admin')

@section('title', 'Dashboard - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Dashboard <span>></span> Beranda
    </div>
@endsection

@section('content')
<div class="admin-card" style="margin-bottom: 1.5rem;">
    <h2 style="color: var(--admin-primary); margin-top: 0;">Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p style="color: #6b7280; margin-bottom: 0;">Anda berada di panel Administrator Dinas Kesehatan. Silakan gunakan menu di samping untuk mengelola data master, kasus, faktor risiko, dan melihat laporan.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #dbeafe; color: var(--admin-primary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-hospital"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Total Puskesmas</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: #111827;">50</div>
        </div>
    </div>
    
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Kasus Bulan Ini</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: #111827;">124</div>
        </div>
    </div>
</div>
@endsection
