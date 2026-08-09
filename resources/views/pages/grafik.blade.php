@extends('layouts.app')

@section('title', 'Grafik - SIG Pneumonia pada Balita')

@section('content')
    {{-- Page Header --}}
    <div class="page-header">
        <h1><i class="fas fa-chart-bar"></i> Grafik Statistik</h1>
        <p>Visualisasi data kasus pneumonia pada balita di Kabupaten Jember</p>
    </div>

    <div class="chart-page">
        <div class="container">
            {{-- Filter --}}
            <div class="ringkasan-header" style="margin-bottom: 2rem;">
                <div class="filter-form" style="display: flex; gap: 1rem; align-items: center; width: 100%;">
                    <div class="filter-group">
                        <span class="filter-label">Periode</span>
                        <select class="filter-select" name="tahun" id="filterTahunGrafik">
                            @foreach($tahunTersedia as $t)
                                <option value="{{ $t }}" {{ $tahunAktif == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-actions" style="margin-left: auto;">
                        <button type="button" id="btnFilterGrafik" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                        <button type="button" id="btnResetGrafik" class="btn btn-secondary"><i class="fas fa-redo"></i> Reset</button>
                    </div>
                </div>
            </div>

            <div class="chart-grid">
                {{-- Chart: Tren Cakupan --}}
                <div class="chart-card animate-fade-in-up">
                    <h3 class="chart-card-title">
                        <i class="fas fa-chart-line"></i> Tren Cakupan Penemuan Pneumonia pada Balita
                    </h3>
                    <div class="chart-canvas-wrapper" style="height: 500px;">
                        <canvas id="chartTrenCakupan"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const dataGrafik = @json($dataGrafik);
    const tahunAktifDefault = '{{ $tahunAktif }}';

    // Shared chart options
    const sharedOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    font: { family: 'Poppins', size: 12 },
                    color: '#64748b',
                }
            }
        },
        scales: {
            x: {
                ticks: { font: { family: 'Poppins', size: 11 }, color: '#94a3b8' },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            y: {
                ticks: { font: { family: 'Poppins', size: 11 }, color: '#94a3b8' },
                grid: { color: 'rgba(0,0,0,0.04)' }
            }
        }
    };

    // Chart: Tren Cakupan Penemuan Pneumonia
    const ctxTren = document.getElementById('chartTrenCakupan').getContext('2d');
    
    let chartTrenInstance = new Chart(ctxTren, {
        type: 'line',
        data: {
            labels: dataGrafik.tren_cakupan.labels,
            datasets: [{
                label: '0 - <5 th',
                data: dataGrafik.tren_cakupan.values,
                borderColor: '#5B6ABF',
                backgroundColor: 'transparent',
                borderWidth: 2,
                fill: false,
                tension: 0,
                pointBackgroundColor: '#5B6ABF',
                pointBorderColor: '#5B6ABF',
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            ...sharedOptions,
            plugins: {
                ...sharedOptions.plugins,
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            layout: {
                padding: {
                    top: 20,
                    right: 20
                }
            },
            animation: {
                onComplete: function() {
                    const chartInstance = this;
                    const ctx = chartInstance.ctx;
                    // Font styling
                    let fontString = '11px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(11, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#000000'; // Ubah warna font menjadi hitam

                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            // Draw the label di atas titik agar tidak terpotong di tepi kanan
                            ctx.fillText(data, bar.x, bar.y - 15);
                        });
                    });
                }
            },
            scales: {
                ...sharedOptions.scales,
                y: {
                    ...sharedOptions.scales.y,
                    beginAtZero: true,
                    max: 600
                }
            }
        }
    });

    // Handle AJAX Filter
    document.getElementById('btnFilterGrafik').addEventListener('click', function() {
        const tahun = document.getElementById('filterTahunGrafik').value;
        const btn = this;
        const icon = btn.querySelector('i');
        
        // Loading state
        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin';

        fetch(`{{ route('grafik.api_filter') }}?tahun=${tahun}`)
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    // Update chart data
                    chartTrenInstance.data.datasets[0].data = res.data.values;
                    chartTrenInstance.update();
                }
            })
            .catch(err => {
                console.error("Gagal memuat data grafik:", err);
                alert("Terjadi kesalahan saat memuat data grafik.");
            })
            .finally(() => {
                // Reset loading state
                btn.disabled = false;
                icon.className = 'fas fa-filter';
            });
    });

    // Handle Reset Button
    document.getElementById('btnResetGrafik').addEventListener('click', function() {
        document.getElementById('filterTahunGrafik').value = tahunAktifDefault;
        document.getElementById('btnFilterGrafik').click();
    });
</script>
@endpush
