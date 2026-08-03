@extends('layouts.admin')

@section('title', 'Dashboard Superadmin - SIG Pneumonia')

@section('breadcrumb')
    <div class="breadcrumb">
        Dashboard <span>></span> Superadmin
    </div>
@endsection

@section('content')
@if(session('success'))
    <div style="background-color: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
        <i class="fas fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
    </div>
@endif

<div class="admin-card" style="margin-bottom: 1.5rem; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <div>
            <span style="display: inline-block; padding: 4px 12px; background: rgba(59, 130, 246, 0.2); color: #60a5fa; border-radius: 20px; font-size: 0.75rem; font-weight: 600; margin-bottom: 8px;">
                <i class="fas fa-shield-alt" style="margin-right: 4px;"></i> SUPERADMIN SYSTEM CONTROL
            </span>
            <h2 style="margin: 0 0 8px 0; font-weight: 700; color: #ffffff;">Selamat Datang, {{ auth()->user()->name }}!</h2>
            <p style="color: #94a3b8; margin: 0; max-width: 650px; line-height: 1.5;">
                Anda berada di Panel Sistem Administrator Utama. Dari sini Anda dapat mengelola seluruh akun pengguna, master data fasilitas kesehatan, serta menguji tampilan sistem sebagai akun Dinkes maupun Puskesmas.
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('superadmin.user') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 10px 16px; font-size: 0.875rem;">
                <i class="fas fa-users-cog"></i> Kelola User
            </a>
            <a href="{{ route('dinkes.dashboard') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 10px 16px; font-size: 0.875rem; background-color: #475569;">
                <i class="fas fa-external-link-alt"></i> Panel Dinkes
            </a>
        </div>
    </div>
</div>

{{-- Grid Statistik --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
    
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
