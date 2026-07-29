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
                <div class="filter-group">
                    <span class="filter-label">Periode</span>
                    <select class="filter-select" id="filterTahunGrafik">
                        <option value="2025" selected>2025</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                    <button class="btn btn-secondary"><i class="fas fa-redo"></i> Reset</button>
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

    // Gradient helper
    function createGradient(ctx, color1, color2) {
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, color1);
        gradient.addColorStop(1, color2);
        return gradient;
    }

    // Chart: Tren Cakupan Penemuan Pneumonia
    const ctxTren = document.getElementById('chartTrenCakupan').getContext('2d');
    
    new Chart(ctxTren, {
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
                    ctx.fillStyle = '#64748b';

                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            // Draw the label to the right of the point
                            ctx.fillText(data, bar.x + 20, bar.y);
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
</script>
@endpush
