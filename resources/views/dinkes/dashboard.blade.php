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

<!-- 1. KPI Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-viruses"></i>
        </div>
        <div>
            <div id="valTotalKasusLabel" style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Total Kasus ({{ $tahun }})</div>
            <div id="valTotalKasus" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ number_format($totalKasus, 0, ',', '.') }}</div>
        </div>
    </div>
    
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-bullseye"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Cakupan Penemuan</div>
            <div id="valCakupan" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ $cakupanPersen }}%</div>
        </div>
    </div>

    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Prioritas Tinggi (Kec)</div>
            <div id="valPrioritas" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ $jmlPrioritasTinggi }}</div>
        </div>
    </div>

    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-clipboard-check"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Status Lapor Bulan Ini</div>
            <div id="valStatusLapor" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ $pkmReported }}/{{ $totalPuskesmas }} <span style="font-size: 0.9rem; font-weight: normal; color: #6b7280;">({{ $persentasePelaporan }}%)</span></div>
        </div>
    </div>
</div>

<!-- 2. Charts -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
    <!-- Line Chart -->
    <div class="admin-card">
        <h3 id="trenTitle" style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Tren Kasus Pneumonia ({{ $tahun }})</h3>
        <div style="height: 300px; width: 100%;">
            <canvas id="trenChart"></canvas>
        </div>
    </div>

    <!-- Donut Chart -->
    <div class="admin-card">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Demografi Pasien</h3>
        <div style="height: 300px; width: 100%; display: flex; justify-content: center;">
            <canvas id="umurChart"></canvas>
        </div>
    </div>
</div>

<!-- 3. Leaderboards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
    <!-- Semua Puskesmas -->
    <div class="admin-card" style="display: flex; flex-direction: column;">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Peringkat Puskesmas (Kasus Tertinggi)</h3>
        <div style="flex-grow: 1; overflow-y: auto; max-height: 350px; padding-right: 0.5rem;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600;">Puskesmas</th>
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600; text-align: right;">Total Kasus</th>
                    </tr>
                </thead>
                <tbody id="tbodyPeringkatKasus">
                    @forelse($peringkatPuskesmas as $pkm)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.75rem 0.5rem; color: #4b5563;">{{ $pkm->puskesmas->nama_puskesmas ?? '-' }}</td>
                            <td style="padding: 0.75rem 0.5rem; color: #dc2626; font-weight: 700; text-align: right;">{{ number_format($pkm->kasus, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="padding: 1rem; text-align: center; color: #6b7280;">Belum ada data kasus</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Cakupan Penemuan Puskesmas -->
    <div class="admin-card" style="display: flex; flex-direction: column;">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Cakupan Penemuan (%)</h3>
        <div style="flex-grow: 1; overflow-y: auto; max-height: 350px; padding-right: 0.5rem;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600;">Puskesmas</th>
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600; text-align: right;">Cakupan</th>
                    </tr>
                </thead>
                <tbody id="tbodyPeringkatCakupan">
                    @forelse($peringkatCakupan as $pkm)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.75rem 0.5rem; color: #4b5563;">{{ $pkm->puskesmas->nama_puskesmas ?? '-' }}</td>
                            <td style="padding: 0.75rem 0.5rem; color: #059669; font-weight: 700; text-align: right;">{{ number_format($pkm->cakupan_persen, 1, ',', '.') }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="padding: 1rem; text-align: center; color: #6b7280;">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Priority Status -->
    <div class="admin-card" style="max-height: 400px; overflow-y: auto;">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Status Prioritas Kecamatan</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600;">Kecamatan</th>
                    <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600; text-align: right;">Status</th>
                </tr>
            </thead>
            <tbody id="tbodyPrioritasKecamatan">
                @forelse($daftarPrioritas as $kec)
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <td style="padding: 0.75rem 0.5rem; color: #374151;">{{ $kec['kecamatan'] }}</td>
                    <td style="padding: 0.75rem 0.5rem; text-align: right;">
                        @if($kec['kategori'] === 'Tinggi')
                            <span style="background: #fee2e2; color: #dc2626; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Tinggi</span>
                        @elseif($kec['kategori'] === 'Sedang')
                            <span style="background: #fef3c7; color: #d97706; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Sedang</span>
                        @else
                            <span style="background: #d1fae5; color: #059669; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Rendah</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="padding: 1rem; text-align: center; color: #9ca3af;">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data Tren Bulanan
    const trenCtx = document.getElementById('trenChart').getContext('2d');
    const trenData = @json($trenBulanan);
    
    let trenChartInstance = new Chart(trenCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Kasus Pneumonia',
                data: trenData,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                pointBackgroundColor: '#2563eb',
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

    // Data Proporsi Usia
    const umurCtx = document.getElementById('umurChart').getContext('2d');
    const umurData = @json($kasusUmur);
    
    let umurChartInstance = new Chart(umurCtx, {
        type: 'pie',
        data: {
            labels: ['Bayi < 1 Th', 'Balita 1-5 Th'],
            datasets: [{
                data: umurData,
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

    // ===== AJAX LOGIC =====
    const tahunSelect = document.getElementById('tahun');
    if(tahunSelect) {
        tahunSelect.addEventListener('change', function() {
            const tahun = this.value;
            
            // Tampilkan state loading sementara (opsional)
            document.getElementById('tahunLabel').innerText = tahun + ' (Loading...)';
            document.getElementById('valTotalKasusLabel').innerText = 'Total Kasus (' + tahun + ')';
            document.getElementById('trenTitle').innerText = 'Tren Kasus Pneumonia (' + tahun + ')';

            fetch(`{{ route('dinkes.api_dashboard') }}?tahun=${tahun}`)
                .then(response => response.json())
                .then(res => {
                    if(res.status === 'success') {
                        // Update labels & KPI
                        document.getElementById('tahunLabel').innerText = res.tahun;
                        document.getElementById('valTotalKasus').innerText = res.totalKasus;
                        document.getElementById('valCakupan').innerText = res.cakupanPersen + '%';
                        document.getElementById('valPrioritas').innerText = res.jmlPrioritasTinggi;
                        document.getElementById('valStatusLapor').innerHTML = `${res.pkmReported}/${res.totalPuskesmas} <span style="font-size: 0.9rem; font-weight: normal; color: #6b7280;">(${res.persentasePelaporan}%)</span>`;

                        // Update Charts
                        trenChartInstance.data.datasets[0].data = res.trenBulanan;
                        trenChartInstance.update();

                        umurChartInstance.data.datasets[0].data = res.kasusUmur;
                        umurChartInstance.update();

                        // Update Peringkat Kasus
                        const tbodyKasus = document.getElementById('tbodyPeringkatKasus');
                        tbodyKasus.innerHTML = '';
                        if(res.peringkatPuskesmas.length > 0) {
                            res.peringkatPuskesmas.forEach(pkm => {
                                tbodyKasus.innerHTML += `<tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.75rem 0.5rem; color: #4b5563;">${pkm.nama}</td>
                                    <td style="padding: 0.75rem 0.5rem; color: #dc2626; font-weight: 700; text-align: right;">${pkm.kasus}</td>
                                </tr>`;
                            });
                        } else {
                            tbodyKasus.innerHTML = `<tr><td colspan="2" style="padding: 1rem; text-align: center; color: #6b7280;">Belum ada data kasus</td></tr>`;
                        }

                        // Update Peringkat Cakupan
                        const tbodyCakupan = document.getElementById('tbodyPeringkatCakupan');
                        tbodyCakupan.innerHTML = '';
                        if(res.peringkatCakupan.length > 0) {
                            res.peringkatCakupan.forEach(pkm => {
                                tbodyCakupan.innerHTML += `<tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.75rem 0.5rem; color: #4b5563;">${pkm.nama}</td>
                                    <td style="padding: 0.75rem 0.5rem; color: #059669; font-weight: 700; text-align: right;">${pkm.cakupan}</td>
                                </tr>`;
                            });
                        } else {
                            tbodyCakupan.innerHTML = `<tr><td colspan="2" style="padding: 1rem; text-align: center; color: #6b7280;">Belum ada data</td></tr>`;
                        }

                        // Update Prioritas Kecamatan
                        const tbodyPrioritas = document.getElementById('tbodyPrioritasKecamatan');
                        tbodyPrioritas.innerHTML = '';
                        if(res.daftarPrioritas.length > 0) {
                            res.daftarPrioritas.forEach(kec => {
                                let badge = '';
                                if(kec.kategori === 'Tinggi') {
                                    badge = `<span style="background: #fee2e2; color: #dc2626; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Tinggi</span>`;
                                } else if(kec.kategori === 'Sedang') {
                                    badge = `<span style="background: #fef3c7; color: #d97706; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Sedang</span>`;
                                } else {
                                    badge = `<span style="background: #d1fae5; color: #059669; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Rendah</span>`;
                                }
                                tbodyPrioritas.innerHTML += `<tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.75rem 0.5rem; color: #374151;">${kec.kecamatan}</td>
                                    <td style="padding: 0.75rem 0.5rem; text-align: right;">${badge}</td>
                                </tr>`;
                            });
                        } else {
                            tbodyPrioritas.innerHTML = `<tr><td colspan="2" style="padding: 1rem; text-align: center; color: #9ca3af;">Belum ada data</td></tr>`;
                        }
                    }
                })
                .catch(err => {
                    console.error('Error fetching dashboard API:', err);
                    document.getElementById('tahunLabel').innerText = tahun + ' (Error)';
                });
        });
    }
});
</script>
@endpush
