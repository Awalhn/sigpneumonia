@extends('layouts.admin')

@section('title', 'Dashboard - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Dashboard <span>></span> Beranda
    </div>
@endsection

@push('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #0ea5e9, #0284c7); /* Warna latar gradasi Banner Selamat Datang di Dashboard Dinkes (Biru Cerah ke Biru Laut) */
        color: white; /* Warna teks di dalam Banner Selamat Datang Dinkes */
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
</style>
@endpush

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p>Anda berada di panel Administrator Dinas Kesehatan. Berikut adalah ringkasan data kesehatan Kabupaten Jember untuk tahun <strong id="tahunLabel">{{ $tahun }}</strong>.</p>
    </div>
    <div>
        <form id="filterForm" style="display: flex; gap: 0.75rem; align-items: center; background: rgba(255, 255, 255, 0.15); padding: 0.5rem 1rem; border-radius: 99px; border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(4px);">
            <label for="tahun" style="font-weight: 600; color: white; white-space: nowrap; margin: 0;">Tahun:</label>
            <select name="tahun" id="tahun" style="padding: 0.25rem 0.5rem; border-radius: 6px; border: none; background: transparent; color: white; font-weight: 700; min-width: 90px; cursor: pointer; outline: none; font-size: 1rem;">
                @foreach($tahunTersedia as $t)
                    <option value="{{ $t }}" {{ $t == $tahun ? 'selected' : '' }} style="background: white; color: #0f172a;">{{ $t }}</option>
                @endforeach
            </select>
        </form>
    </div>
</div>

<div id="dashboardContentContainer">
    @include('dinkes.partials.dashboard_content')
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    function initCharts(trenDataObj, umurDataObj) {
        const trenCtx = document.getElementById('trenChart');
        const umurCtx = document.getElementById('umurChart');
        if (!trenCtx || !umurCtx) return;

        new Chart(trenCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Kasus Pneumonia',
                    data: trenDataObj,
                    borderColor: '#3b82f6',                  // Warna garis grafik Tren Kasus di Dashboard Dinkes (Biru)
                    backgroundColor: 'rgba(59, 130, 246, 0.1)', // Warna arsiran di bawah garis grafik Tren Kasus (Biru transparan)
                    borderWidth: 2,
                    pointBackgroundColor: '#2563eb',         // Warna titik bulan pada grafik Tren Kasus (Biru tua)
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });

        new Chart(umurCtx.getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Bayi < 1 Th', 'Balita 1-5 Th'],
                datasets: [{
                    data: umurDataObj,
                    // Warna irisan Pie Chart Demografi Pasien di Dashboard Dinkes: [Oranye (#f59e0b), Hijau (#10b981)]
                    backgroundColor: ['#f59e0b', '#10b981'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 20, usePointStyle: true }
                    }
                }
            }
        });
    }

    // Inisialisasi Pertama Kali
    let trenCtxInitial = document.getElementById('trenChart');
    let umurCtxInitial = document.getElementById('umurChart');
    if (trenCtxInitial && umurCtxInitial) {
        initCharts(
            JSON.parse(trenCtxInitial.getAttribute('data-chart') || '[]'),
            JSON.parse(umurCtxInitial.getAttribute('data-chart') || '[]')
        );
    }

    // ===== AJAX LOGIC DENGAN GAYA LOADING PUSKESMAS =====
    const tahunSelect = document.getElementById('tahun');
    if(tahunSelect) {
        tahunSelect.addEventListener('change', function() {
            const tahun = this.value;
            const container = document.getElementById('dashboardContentContainer');
            
            // Ganti angka tahun di label header atas
            document.getElementById('tahunLabel').innerText = tahun;

            // Animasi Loading Spinner (Seragam dengan Dasbor Puskesmas)
            container.innerHTML = '<div style="text-align:center; padding: 3rem; background: white; border-radius: 12px; border: 1px solid #e2e8f0; color: #64748b;"><i class="fas fa-circle-notch fa-spin fa-2x" style="color: #3b82f6; margin-bottom: 1rem;"></i><p style="margin: 0;">Memuat data kelengkapan...</p></div>';

            fetch(`{{ route('dinkes.dashboard') }}?tahun=${tahun}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Terjadi kesalahan');
                return response.text();
            })
            .then(html => {
                // Tampilkan HTML baru
                container.innerHTML = html;
                
                // Ambil data chart yang tersembunyi dari partial untuk merender ulang chart
                let newTrenCtx = document.getElementById('trenChart');
                let newUmurCtx = document.getElementById('umurChart');
                if (newTrenCtx && newUmurCtx) {
                    initCharts(
                        JSON.parse(newTrenCtx.getAttribute('data-chart') || '[]'),
                        JSON.parse(newUmurCtx.getAttribute('data-chart') || '[]')
                    );
                }
            })
            .catch(error => {
                console.error('Error fetching dashboard:', error);
                container.innerHTML = '<div style="background: #fee2e2; color: #991b1b; padding: 1.5rem; border-radius: 8px; border: 1px solid #fca5a5;">Gagal memuat data. Silakan muat ulang halaman.</div>';
            });
        });
    }
});
</script>
@endpush
