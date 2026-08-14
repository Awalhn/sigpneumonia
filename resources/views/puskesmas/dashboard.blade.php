@extends('layouts.admin')

@section('title', 'Dashboard Petugas Puskesmas')

@section('breadcrumb')
    <div class="breadcrumb">
        Dashboard Data Compliance
    </div>
@endsection

@push('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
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
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-title {
        color: #64748b;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        color: #0f172a;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .stat-subtitle {
        color: #94a3b8;
        font-size: 0.85rem;
        margin-top: 0.75rem;
    }

    .progress-bar-bg {
        width: 100%;
        background: #e2e8f0;
        height: 8px;
        border-radius: 4px;
        overflow: hidden;
    }

    .main-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 992px) {
        .main-grid {
            grid-template-columns: 1fr;
        }
    }

    .content-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .content-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .content-card-title {
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .content-card-body {
        padding: 0;
    }

    .status-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .status-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
    }
    
    .status-item:hover {
        background-color: #f8fafc;
    }

    .status-item:last-child {
        border-bottom: none;
    }

    .status-label {
        font-weight: 600;
        color: #334155;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-badge.success {
        background: #dcfce7;
        color: #166534;
    }

    .status-badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .btn-action-fill {
        background: #ef4444;
        color: white;
        border: none;
        padding: 0.4rem 1rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }
    
    .btn-action-fill:hover {
        background: #dc2626;
    }
    
    .alert-box {
        margin: 1.5rem;
        padding: 1rem;
        border-radius: 8px;
        font-size: 0.9rem;
    }
    
    .alert-warning {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }
    
    .alert-success {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }
</style>
@endpush

@section('content')

{{-- Welcome Banner & Filter --}}
<div class="dashboard-header">
    <div>
        <h1>Selamat Datang, {{ $user->name }}</h1>
        <p>Anda login sebagai Petugas <strong>{{ $puskesmas->nama_puskesmas ?? 'Puskesmas' }}</strong> (Kecamatan {{ $puskesmas->kecamatan ?? '-' }})</p>
    </div>
    <div>
        <form id="filterForm" style="display: flex; gap: 0.75rem; align-items: center; background: rgba(255, 255, 255, 0.15); padding: 0.5rem 1rem; border-radius: 99px; border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(4px);">
            <label for="tahun" style="font-weight: 600; color: white; white-space: nowrap; margin: 0;">Tahun:</label>
            <select name="tahun" id="tahun" style="padding: 0.25rem 0.5rem; border-radius: 6px; border: none; background: transparent; color: white; font-weight: 700; min-width: 90px; cursor: pointer; outline: none; font-size: 1rem;">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }} style="background: white; color: #0f172a;">{{ $y }}</option>
                @endforeach
            </select>
        </form>
    </div>
</div>

<div id="dashboardContentContainer">
    @include('puskesmas.partials.dashboard_content')
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('tahun').addEventListener('change', function() {
        const tahun = this.value;
        const container = document.getElementById('dashboardContentContainer');
        const url = `{{ route('puskesmas.dashboard') }}?tahun=${tahun}`;
        
        container.innerHTML = '<div style="text-align:center; padding: 3rem; background: white; border-radius: 12px; border: 1px solid #e2e8f0; color: #64748b;"><i class="fas fa-circle-notch fa-spin fa-2x" style="color: #3b82f6; margin-bottom: 1rem;"></i><p style="margin: 0;">Memuat data kelengkapan...</p></div>';
        
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Terjadi kesalahan');
            return response.text();
        })
        .then(html => {
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Error fetching dashboard:', error);
            container.innerHTML = '<div style="background: #fee2e2; color: #991b1b; padding: 1.5rem; border-radius: 8px; border: 1px solid #fca5a5;">Gagal memuat data. Silakan muat ulang halaman.</div>';
        });
    });
</script>
@endpush


