@extends('layouts.admin')

@section('title', 'Dashboard Superadmin - SIG Pneumonia')

@section('breadcrumb')
    <div class="breadcrumb">
        Dashboard <span>></span> Superadmin
    </div>
@endsection

@push('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.4);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }
    
    .dashboard-header h1 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }
    
    .dashboard-header p {
        margin: 0;
        font-size: 1.05rem;
        opacity: 0.9;
        max-width: 650px;
        line-height: 1.5;
    }

    .badge-superadmin {
        display: inline-block; 
        padding: 4px 12px; 
        background: rgba(59, 130, 246, 0.2); 
        color: #60a5fa; 
        border-radius: 20px; 
        font-size: 0.75rem; 
        font-weight: 700; 
        margin-bottom: 12px;
        letter-spacing: 0.5px;
    }

    .btn-quick-action {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 0.6rem 1.25rem;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        font-size: 0.9rem;
    }

    .btn-quick-action:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }
</style>
@endpush

@section('content')
@if(session('success'))
    <div style="background-color: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
        <i class="fas fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
    </div>
@endif

<div class="dashboard-header">
    <div>
        <span class="badge-superadmin"><i class="fas fa-shield-alt"></i> SUPERADMIN SYSTEM CONTROL</span>
        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p>Anda berada di Panel Sistem Administrator Utama. Dari sini Anda dapat mengelola seluruh akun pengguna dan master data fasilitas kesehatan.</p>
    </div>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('superadmin.user') }}" class="btn-quick-action">
            <i class="fas fa-users-cog"></i> Kelola Pengguna
        </a>
        <a href="{{ route('superadmin.puskesmas') }}" class="btn-quick-action">
            <i class="fas fa-clinic-medical"></i> Kelola Puskesmas
        </a>
    </div>
</div>

{{-- Grid Statistik --}}
<div class="stat-grid">
    
    {{-- Card Total User --}}
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem; border-left: 4px solid #3b82f6;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #dbeafe; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <div style="font-size: 0.825rem; color: #64748b; font-weight: 500;">Total Akun System</div>
            <div style="font-size: 1.6rem; font-weight: 700; color: #0f172a;">{{ $totalUser }}</div>
        </div>
    </div>
    
    {{-- Card Puskesmas --}}
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem; border-left: 4px solid #10b981;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
            <i class="fas fa-clinic-medical"></i>
        </div>
        <div>
            <div style="font-size: 0.825rem; color: #64748b; font-weight: 500;">Puskesmas Terdaftar</div>
            <div style="font-size: 1.6rem; font-weight: 700; color: #0f172a;">{{ $totalPuskesmas }}</div>
        </div>
    </div>
    
    {{-- Card Dinkes --}}
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem; border-left: 4px solid #8b5cf6;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #ede9fe; color: #7c3aed; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
            <i class="fas fa-building-user"></i>
        </div>
        <div>
            <div style="font-size: 0.825rem; color: #64748b; font-weight: 500;">Akun Dinkes</div>
            <div style="font-size: 1.6rem; font-weight: 700; color: #0f172a;">{{ $totalDinkes }}</div>
        </div>
    </div>
    
    {{-- Card Petugas Puskesmas --}}
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem; border-left: 4px solid #f59e0b;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
            <i class="fas fa-user-nurse"></i>
        </div>
        <div>
            <div style="font-size: 0.825rem; color: #64748b; font-weight: 500;">Petugas Puskesmas</div>
            <div style="font-size: 1.6rem; font-weight: 700; color: #0f172a;">{{ $totalPetugasPuskesmas }}</div>
        </div>
    </div>
    
</div>
@endsection
