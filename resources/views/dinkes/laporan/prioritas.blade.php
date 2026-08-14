@extends('layouts.admin')

@section('title', 'Laporan Prioritas Intervensi - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Laporan <span>></span> Prioritas Intervensi
    </div>
@endsection

@section('content')
<div class="admin-card" style="max-width: 100%;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Laporan Peringkat Daerah Prioritas Intervensi</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Ringkasan dan detail data prioritas intervensi kesehatan Kabupaten Jember</p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-secondary" style="padding: 0.6rem 1.5rem; font-weight: 600; background-color: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer;" onclick="exportTableToExcel('prioritasTable', 'Laporan_Prioritas_Intervensi')">
                <i class="fas fa-file-excel"></i> Unduh Excel
            </button>
        </div>
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('dinkes.laporan.prioritas') }}" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 1; min-width: 200px;">
            <label for="tahun" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun Pelaporan</label>
            <select name="tahun" id="tahun" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Tampilkan Data</button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="table-scroll-container">
        <table class="admin-table admin-table-rekapan" id="prioritasTable" style="min-width: 1000px;">
            <thead>
                <tr>
                    <th style="width: 50px;">No (Rank)</th>
                    <th>Kecamatan</th>
                    <th style="text-align: center;">Skor IR</th>
                    <th style="text-align: center;">Skor Imunisasi</th>
                    <th style="text-align: center;">Skor ASI</th>
                    <th style="text-align: center;">Skor PCV</th>
                    <th style="text-align: center;">Skor Gizi</th>
                    <th style="text-align: center;">Skor Kepadatan</th>
                    <th style="text-align: center; background-color: #e2e8f0;">Total Skor</th>
                    <th style="text-align: center;">Status Kategori</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($dataLaporan['data']) && count($dataLaporan['data']) > 0)
                    @foreach($dataLaporan['data'] as $index => $row)
                        <tr>
                            <td style="text-align: center; font-weight: bold;">{{ $index + 1 }}</td>
                            <td style="font-weight: 600;">{{ $row['nama'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_ir'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_idl'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_asi'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_pcv'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_gizi'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_kepadatan'] }}</td>
                            <td style="text-align: center; font-weight: bold; background-color: #f8fafc; font-size: 1.1rem;">{{ $row['total_skor'] }}</td>
                            <td style="text-align: center;">
                                @if($row['kategori'] === 'Tinggi')
                                    <span style="background-color: #fee2e2; color: #ef4444; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Tinggi (Merah)</span>
                                @elseif($row['kategori'] === 'Sedang')
                                    <span style="background-color: #fef3c7; color: #f59e0b; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Sedang (Kuning)</span>
                                @else
                                    <span style="background-color: #dcfce7; color: #22c55e; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Rendah (Hijau)</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 2rem;">Belum ada data untuk menghasilkan skor prioritas pada tahun ini. Pastikan data kasus dan faktor risiko telah diisi.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="admin-card" style="margin-top: 2rem;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem 0;">
                <i class="fas fa-chart-pie" style="color: #059669; margin-right: 8px;"></i>Grafik Daerah Prioritas Intervensi
            </h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0;">Visualisasi ranking kecamatan berdasarkan skoring akumulatif dari ke-6 faktor risiko.</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #ef4444; padding: 0.6rem 1.5rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; color: white; display: inline-flex; align-items: center;" onclick="cetakGrafik()">
                <i class="fas fa-file-pdf" style="margin-right: 4px;"></i> Cetak PDF
            </button>
        </div>
    </div>

    {{-- Filter Grafik Prioritas --}}
    <div class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; max-width: 250px;">
            <label for="filterTahunPrioritasGrafik" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun Grafik</label>
            <select name="tahun_prioritas_grafik" id="filterTahunPrioritasGrafik" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="button" id="btnFilterPrioritasGrafik" class="btn-primary" style="padding: 0.6rem 2rem;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
            <button type="button" id="btnResetPrioritasGrafik" class="btn-secondary" style="padding: 0.6rem 2rem; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
        </div>
    </div>

    <div class="map-wrapper" style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
        {{-- Sidebar Layer --}}
        <aside class="map-sidebar" style="flex: 1; min-width: 250px; max-width: 300px; background: white; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.25rem;">
            <h3 class="map-sidebar-title" style="font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #dbeafe;"><i class="fas fa-layer-group"></i> Jenis Grafik</h3>
            
            <div class="layer-prioritas-option active" data-layer="prioritas_donut" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: #eff6ff; border-left: 3px solid #3b82f6;">
                <input type="radio" name="layerPrioritas" id="layerPrioritasDonut" value="prioritas_donut" checked style="accent-color: #3b82f6;">
                <label for="layerPrioritasDonut" style="font-size: 0.875rem; font-weight: 500; color: #334155; cursor: pointer; width: 100%;">Ringkasan Kategori Prioritas</label>
            </div>
            
            <div class="layer-prioritas-option" data-layer="prioritas_bar" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                <input type="radio" name="layerPrioritas" id="layerPrioritasBar" value="prioritas_bar" style="accent-color: #3b82f6;">
                <label for="layerPrioritasBar" style="font-size: 0.875rem; font-weight: 500; color: #334155; cursor: pointer; width: 100%;">Rincian Skor Wilayah (Ranking)</label>
            </div>
        </aside>

        {{-- Chart Container --}}
        <div class="map-container" style="flex: 3; min-width: 300px; border-radius: 10px; border: 1px solid #e2e8f0; padding: 1.5rem; background: #f8fafc; min-height: 550px; display: flex; flex-direction: column; justify-content: flex-start; align-items: center; position: relative;">
            
            {{-- Wrapper Chart 1 (Pie) --}}
            <div id="wrapperPrioritasDonut" style="position: relative; height: 500px; width: 100%; display: flex; justify-content: center; align-items: center; padding-bottom: 10px;">
                <div style="width: 100%; max-width: 450px; height: 100%;">
                    <canvas id="chartPrioritasDonut"></canvas>
                </div>
            </div>

            {{-- Wrapper Chart 2 (Stacked Bar) --}}
            <div id="wrapperPrioritasBar" style="position: relative; height: 600px; width: 100%; display: none; overflow-y: auto; overflow-x: hidden; padding-bottom: 10px;">
                <div style="min-height: 800px; width: 100%;">
                    <canvas id="chartPrioritasBar"></canvas>
                </div>
            </div>
            
        </div>
    </div>
</div>

<div class="admin-card" style="margin-top: 2rem;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem 0;">
                <i class="fas fa-map-marked-alt" style="color: #e74c3c; margin-right: 8px;"></i>Peta Prioritas Intervensi
            </h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0;">Wilayah berdasarkan tingkat prioritas intervensi penanganan pneumonia pada balita.</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #ef4444; padding: 0.6rem 1.5rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; color: white; display: inline-flex; align-items: center;" onclick="cetakPeta('mapPrioritasExportContainer', 'Peta Daerah Prioritas Intervensi')">
                <i class="fas fa-file-pdf" style="margin-right: 4px;"></i> Cetak PDF
            </button>
        </div>
    </div>

    <form action="{{ route('dinkes.laporan.prioritas') }}" method="GET" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; align-items: flex-end;">
        <div>
            <label for="filterTahunPetaPrioritas" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun Peta</label>
            <select name="tahun" id="filterTahunPetaPrioritas" class="form-input" style="width: 200px; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem; background-color: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
            <a href="{{ route('dinkes.laporan.prioritas') }}" class="btn-secondary" style="padding: 0.6rem 2rem; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; text-decoration: none;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</a>
        </div>
    </form>

    <div class="map-wrapper" id="mapPrioritasExportContainer" style="background: white; border-radius: 12px;">
        <div class="map-container" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
            <div id="mapPrioritas" style="height: 450px; width: 100%;"></div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .map-legend { background: white; padding: 10px; line-height: 1.5; border-radius: 5px; box-shadow: 0 0 15px rgba(0,0,0,0.2); }
        .map-legend-title { font-weight: bold; margin-bottom: 5px; font-size: 13px; }
        .map-legend-item { display: flex; align-items: center; margin-bottom: 3px; font-size: 12px; }
        .map-legend-color { width: 18px; height: 18px; display: inline-block; margin-right: 8px; border: 1px solid rgba(0,0,0,0.2); }
        
        @media print {
            body.print-grafik-only * {
                visibility: hidden;
            }
            body.print-grafik-only .chart-page-inner,
            body.print-grafik-only .chart-page-inner * {
                visibility: visible;
            }
            body.print-grafik-only .chart-page-inner {
                position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 0;
                box-shadow: none !important; border: none !important;
            }
            body.print-grafik-only .admin-actions button,
            body.print-grafik-only .filter-form {
                display: none !important;
            }
            body.print-grafik-only canvas {
                max-width: 100% !important; height: auto !important;
            }

            /* Mode cetak peta paling aman */
            body.print-map-safe-mode .admin-sidebar,
            body.print-map-safe-mode .admin-topbar,
            body.print-map-safe-mode .breadcrumb,
            body.print-map-safe-mode .admin-actions,
            body.print-map-safe-mode .filter-form,
            body.print-map-safe-mode .map-sidebar,
            body.print-map-safe-mode .admin-card-header,
            body.print-map-safe-mode form {
                display: none !important;
            }

            body.print-map-safe-mode .admin-card:not(.print-active-card) {
                display: none !important;
            }

            body.print-map-safe-mode .admin-layout,
            body.print-map-safe-mode .main-content,
            body.print-map-safe-mode .admin-main,
            body.print-map-safe-mode .admin-card,
            body.print-map-safe-mode .map-wrapper,
            body.print-map-safe-mode .map-container {
                display: block !important;
                width: 100% !important; margin: 0 !important; padding: 0 !important;
                border: none !important; box-shadow: none !important; position: static !important;
                background: white !important;
            }

            body.print-map-safe-mode .map-wrapper {
                zoom: 0.65;
                width: 1600px !important; margin: 0 auto !important;
            }

            body.print-map-safe-mode .map-container {
                width: 1600px !important; height: 900px !important; background: white;
            }
            
            body.print-map-safe-mode .map-container > div {
                width: 100% !important; height: 100% !important; overflow: hidden !important;
            }

            body.print-map-safe-mode { overflow: hidden !important; height: 100vh !important; }
            @page { size: landscape; margin: 5mm; }
        }
    </style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
    Chart.register(ChartDataLabels);
    Chart.defaults.set('plugins.datalabels', {
        display: false
    });

    const rawData = @json($dataLaporan['data'] ?? []);
    const statData = @json($dataLaporan['kategori_stat'] ?? []);

    const countTinggi = statData['Tinggi'] ? statData['Tinggi'].length : 0;
    const countSedang = statData['Sedang'] ? statData['Sedang'].length : 0;
    const countRendah = statData['Rendah'] ? statData['Rendah'].length : 0;

    const prioritas_labels = rawData.map(item => item.nama);
    const prioritas_skor_ir = rawData.map(item => item.skor_ir);
    const prioritas_skor_idl = rawData.map(item => item.skor_idl);
    const prioritas_skor_pcv = rawData.map(item => item.skor_pcv);
    const prioritas_skor_asi = rawData.map(item => item.skor_asi);
    const prioritas_skor_gizi = rawData.map(item => item.skor_gizi);
    const prioritas_skor_kepadatan = rawData.map(item => item.skor_kepadatan);

    // 1. Pie Chart (Ringkasan Prioritas)
    const ctxPrioritasDonut = document.getElementById('chartPrioritasDonut').getContext('2d');
    let chartPrioritasDonutInstance = new Chart(ctxPrioritasDonut, {
        type: 'pie',
        data: {
            labels: ['Tinggi', 'Sedang', 'Rendah'],
            datasets: [{
                data: [countTinggi, countSedang, countRendah],
                backgroundColor: ['#ef4444', '#f59e0b', '#10b981'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { bottom: 20 } },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { family: 'Poppins', size: 12 }, padding: 15, boxWidth: 15 }
                },
                datalabels: {
                    display: true,
                    color: '#fff',
                    font: { family: 'Poppins', size: 14, weight: 'bold' },
                    formatter: (value) => { return value > 0 ? value : ''; }
                }
            }
        }
    });

    // 2. Stacked Bar Chart (Rincian Skor)
    const ctxPrioritasBar = document.getElementById('chartPrioritasBar').getContext('2d');
    let chartPrioritasBarInstance = new Chart(ctxPrioritasBar, {
        type: 'bar',
        data: {
            labels: prioritas_labels,
            datasets: [
                { label: 'Skor IR', data: prioritas_skor_ir, backgroundColor: '#dc2626' },
                { label: 'Skor Imunisasi', data: prioritas_skor_idl, backgroundColor: '#f97316' },
                { label: 'Skor PCV', data: prioritas_skor_pcv, backgroundColor: '#eab308' },
                { label: 'Skor ASI', data: prioritas_skor_asi, backgroundColor: '#84cc16' },
                { label: 'Skor Gizi', data: prioritas_skor_gizi, backgroundColor: '#06b6d4' },
                { label: 'Skor Kepadatan', data: prioritas_skor_kepadatan, backgroundColor: '#6366f1' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y', // Horizontal Bar
            scales: {
                x: { stacked: true, grid: { color: 'rgba(0,0,0,0.04)' }, title: { display: true, text: 'Skor' }, max: 18 },
                y: { stacked: true, grid: { display: false }, ticks: { font: { family: 'Poppins', size: 11 } } }
            },
            plugins: {
                legend: { position: 'bottom', labels: { font: { family: 'Poppins', size: 12 } } },
                tooltip: {
                    callbacks: {
                        footer: function(tooltipItems) {
                            let total = 0;
                            const idx = tooltipItems[0].dataIndex;
                            total += prioritas_skor_ir[idx];
                            total += prioritas_skor_idl[idx];
                            total += prioritas_skor_pcv[idx];
                            total += prioritas_skor_asi[idx];
                            total += prioritas_skor_gizi[idx];
                            total += prioritas_skor_kepadatan[idx];
                            return 'Total Skor: ' + total;
                        }
                    }
                },
                datalabels: { display: false }
            }
        }
    });

    // Layer Toggle Prioritas
    const layerPrioritasOptions = document.querySelectorAll('.layer-prioritas-option');
    const wrapperPrioritasDonut = document.getElementById('wrapperPrioritasDonut');
    const wrapperPrioritasBar = document.getElementById('wrapperPrioritasBar');

    layerPrioritasOptions.forEach(option => {
        option.addEventListener('click', function() {
            layerPrioritasOptions.forEach(opt => {
                opt.classList.remove('active');
                opt.style.background = 'transparent';
                opt.style.borderLeft = 'none';
            });
            this.classList.add('active');
            this.style.background = '#eff6ff';
            this.style.borderLeft = '3px solid #3b82f6';
            
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;

            wrapperPrioritasDonut.style.display = 'none';
            wrapperPrioritasBar.style.display = 'none';

            if (radio.value === 'prioritas_donut') {
                wrapperPrioritasDonut.style.display = 'flex';
                chartPrioritasDonutInstance.reset();
                chartPrioritasDonutInstance.resize();
                chartPrioritasDonutInstance.update();
            } else if (radio.value === 'prioritas_bar') {
                wrapperPrioritasBar.style.display = 'block';
                chartPrioritasBarInstance.reset();
                chartPrioritasBarInstance.resize();
                chartPrioritasBarInstance.update();
            }
        });
    });

    // Handle AJAX Filter Grafik Prioritas
    const tahunAktifDefault = '{{ $tahun }}';
    document.getElementById('btnFilterPrioritasGrafik').addEventListener('click', function() {
        const tahun = document.getElementById('filterTahunPrioritasGrafik').value;
        const btn = this;
        const icon = btn.querySelector('i');
        
        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin';

        fetch(`{{ route('grafik.api_filter') }}?tahun=${tahun}`)
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    const masterDataGrafik = res.data; 

                    // Update Doughnut Chart
                    chartPrioritasDonutInstance.data.datasets[0].data = masterDataGrafik.prioritas_kategori_count;
                    chartPrioritasDonutInstance.update();

                    // Update Stacked Bar Chart
                    chartPrioritasBarInstance.data.labels = masterDataGrafik.prioritas_labels;
                    chartPrioritasBarInstance.data.datasets[0].data = masterDataGrafik.prioritas_skor_ir;
                    chartPrioritasBarInstance.data.datasets[1].data = masterDataGrafik.prioritas_skor_idl;
                    chartPrioritasBarInstance.data.datasets[2].data = masterDataGrafik.prioritas_skor_pcv;
                    chartPrioritasBarInstance.data.datasets[3].data = masterDataGrafik.prioritas_skor_asi;
                    chartPrioritasBarInstance.data.datasets[4].data = masterDataGrafik.prioritas_skor_gizi;
                    chartPrioritasBarInstance.data.datasets[5].data = masterDataGrafik.prioritas_skor_kepadatan;
                    chartPrioritasBarInstance.update();
                }
            })
            .catch(err => {
                console.error("Gagal memuat data grafik prioritas:", err);
                alert("Terjadi kesalahan saat memuat data grafik prioritas.");
            })
           // Simulasikan delay karena ini hanya visual form statik
        setTimeout(() => {
            window.location.href = '?tahun=' + tahun;
        }, 500);
    });

    // LEAFLET MAP LOGIC
    let kecamatanData = @json($kecamatanData ?? []);
    let puskesmasList = @json($puskesmasList ?? []);

    const mapPrioritas = L.map('mapPrioritas', {
        center: [-8.1845, 113.6681],
        zoom: 11,
        zoomControl: true,
        scrollWheelZoom: true,
    });
    window.mapPrioritas = mapPrioritas;

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    }).addTo(mapPrioritas);

    function getPrioritasColor(kecData) {
        if (!kecData || !kecData.prioritas) return '#cbd5e1'; 
        const kat = kecData.prioritas.kategori;
        if (kat === 'Tinggi') return '#e74c3c';
        if (kat === 'Sedang') return '#f1c40f';
        if (kat === 'Rendah') return '#2ecc71';
        return '#cbd5e1';
    }

    function normalizeKecName(name) {
        return (name || '').toLowerCase().replace(/[^a-z0-9]/g, '');
    }

    let geojsonPrioritasLayer = null;

    function renderPrioritasMap() {
        if (geojsonPrioritasLayer) {
            mapPrioritas.removeLayer(geojsonPrioritasLayer);
        }

        fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
            .then(response => {
                if (!response.ok) throw new Error('GeoJSON not found');
                return response.json();
            })
            .then(data => {
                geojsonPrioritasLayer = L.geoJSON(data, {
                    style: function(feature) {
                        const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                        let kecData = null;
                        if (typeof kecamatanData !== 'undefined') {
                            kecData = kecamatanData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));
                        }
                        return {
                            fillColor: getPrioritasColor(kecData),
                            weight: 2,
                            opacity: 1,
                            color: '#000000',
                            fillOpacity: 0.6,
                        };
                    },
                    onEachFeature: function(feature, layer) {
                        const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                        let kecData = null;
                        if (typeof kecamatanData !== 'undefined') {
                            kecData = kecamatanData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));
                        }
                        
                        let popupContent = `<h4>${kecName}</h4>`;
                        if (kecData && kecData.prioritas) {
                            const p = kecData.prioritas;
                            let badgeColor = '#cbd5e1';
                            if (p.kategori === 'Tinggi') badgeColor = '#e74c3c';
                            if (p.kategori === 'Sedang') badgeColor = '#f1c40f';
                            if (p.kategori === 'Rendah') badgeColor = '#2ecc71';
    
                            popupContent += `
                            <div style="margin-bottom: 8px;">
                                <span style="background:${badgeColor}; color:white; padding:3px 10px; border-radius:12px; font-size:0.8rem; font-weight:bold;">Prioritas ${p.kategori}</span>
                            </div>
                            <div style="font-size: 0.8rem; line-height: 1.4;">
                                <div style="display:flex; justify-content:space-between;"><span>Skor Incidence:</span> <strong>${p.skor_ir}</strong></div>
                                <div style="display:flex; justify-content:space-between;"><span>Skor Imunisasi:</span> <strong>${p.skor_idl}</strong></div>
                                <div style="display:flex; justify-content:space-between;"><span>Skor Vaksin PCV:</span> <strong>${p.skor_pcv}</strong></div>
                                <div style="display:flex; justify-content:space-between;"><span>Skor ASI Eksklusif:</span> <strong>${p.skor_asi}</strong></div>
                                <div style="display:flex; justify-content:space-between;"><span>Skor Gizi Buruk:</span> <strong>${p.skor_gizi}</strong></div>
                                <div style="display:flex; justify-content:space-between; border-bottom:1px solid #ddd; padding-bottom:4px; margin-bottom:4px;"><span>Skor Kepadatan:</span> <strong>${p.skor_kepadatan}</strong></div>
                                <div style="display:flex; justify-content:space-between; font-weight:bold;"><span>Total Skor:</span> <span>${p.total_skor} / 18</span></div>
                            </div>`;
                        } else {
                            popupContent += `
                            <div class="popup-stat" style="font-size: 0.8rem; color: #64748b; margin-top: 5px;">
                                <span>Status Prioritas:</span>
                                <strong>Belum ada data</strong>
                            </div>`;
                        }
    
                        layer.bindPopup(popupContent);
    
                        layer.on('mouseover', function() {
                            this.setStyle({ fillOpacity: 0.8, weight: 3, color: '#000000' });
                        });
                        layer.on('mouseout', function() {
                            this.setStyle({ fillOpacity: 0.6, weight: 2, color: '#000000' });
                        });
                    }
                }).addTo(mapPrioritas);
                
                // Add Puskesmas layer on top
                if (typeof addPuskesmasMarkersToMap === 'function') {
                    addPuskesmasMarkersToMap();
                }
            })
            .catch(err => console.log('GeoJSON Prioritas error:', err.message));
    }

    renderPrioritasMap();

    const legendPrioritas = L.control({ position: 'bottomright' });
    legendPrioritas.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        div.innerHTML = `
            <div class="map-legend-title">Keterangan</div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#e74c3c"></span>
                <span>Prioritas Intervensi Tinggi</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#f1c40f"></span>
                <span>Prioritas Intervensi Sedang</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#2ecc71"></span>
                <span>Prioritas Intervensi Rendah</span>
            </div>
            <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                <span>Lokasi Puskesmas</span>
            </div>
        `;
        return div;
    };
    legendPrioritas.addTo(mapPrioritas);

    const createPuskesmasIcon = () => {
        return L.divIcon({
            className: 'custom-puskesmas-marker',
            html: `<div style="
                background: #0284c7;
                color: white;
                width: 28px;
                height: 28px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 6px rgba(0,0,0,0.3);
                border: 2px solid white;
                font-size: 12px;
            "><i class="fas fa-hospital"></i></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
            popupAnchor: [0, -14]
        });
    };

    let puskesmasLayerGroup = L.layerGroup().addTo(mapPrioritas);

    function addPuskesmasMarkersToMap() {
        puskesmasLayerGroup.clearLayers();
        if (!puskesmasList || !puskesmasList.length) return;
        
        puskesmasList.forEach(pusk => {
            if (pusk.latitude && pusk.longitude) {
                const marker = L.marker([parseFloat(pusk.latitude), parseFloat(pusk.longitude)], {
                    icon: createPuskesmasIcon()
                });

                let extraContent = '';
                if (pusk.has_kasus_data) {
                    extraContent = `
                        <div style="font-size: 11px; color: #334155; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Total Kasus Pneumonia:</span> <strong style="color: #e74c3c;">\${(pusk.kasus || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Incidence Rate:</span> <strong>\${pusk.incidence_rate != null ? Number(pusk.incidence_rate).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) : '-'}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Imunisasi Lengkap:</span> <strong>\${pusk.imunisasi != null ? Number(pusk.imunisasi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Vaksinasi PCV:</span> <strong>\${pusk.pcv != null ? Number(pusk.pcv).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>ASI Eksklusif:</span> <strong>\${pusk.asi != null ? Number(pusk.asi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Gizi Buruk:</span> <strong>\${pusk.gizi_buruk != null ? Number(pusk.gizi_buruk).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Kepadatan Penduduk:</span> <strong>\${pusk.kepadatan != null ? Math.round(pusk.kepadatan).toLocaleString('id-ID') + ' jiwa/km²' : '-'}</strong>
                            </div>
                        </div>
                    `;
                } else {
                    extraContent = `
                        <div style="font-size: 11px; color: #94a3b8; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                            Belum ada data kasus
                        </div>
                    `;
                }

                marker.bindPopup(`
                    <div style="font-family: inherit; padding: 4px; min-width: 175px;">
                        <h4 style="margin: 0 0 6px 0; font-size: 13px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-hospital" style="color: #0284c7;"></i> Puskesmas \${pusk.nama_puskesmas}
                        </h4>
                        <div style="font-size: 11px; color: #475569; margin-bottom: 4px;">
                            <strong>Kecamatan:</strong> \${pusk.kecamatan}
                        </div>
                        \${extraContent}
                    </div>
                `);

                puskesmasLayerGroup.addLayer(marker);
            }
        });
    }

    // Fitur Cetak Peta ke PDF
    function cetakPeta(containerId, judul) {
        const mapContainer = document.getElementById('mapPrioritas');
        const mapInstance = window.mapPrioritas;
        
        if (!mapContainer || !mapInstance) return;

        const adminCard = mapContainer.closest('.admin-card');
        const mapWrapper = mapContainer.closest('.map-wrapper');
        
        let subJudul = 'Prioritas Intervensi per Kecamatan';
        
        const printTitle = document.createElement('div');
        printTitle.id = 'temp-print-title';
        printTitle.innerHTML = `
            <h2 style="color: #1e293b; margin: 0 0 10px 0; font-size: 32px; font-family: 'Segoe UI', sans-serif; text-align: center;">${judul}</h2>
            <p style="color: #64748b; font-size: 18px; margin: 0 0 15px 0; font-family: 'Segoe UI', sans-serif; text-align: center; font-weight: 500;">${subJudul}</p>
        `;
        mapWrapper.insertBefore(printTitle, mapWrapper.firstChild);

        if (adminCard) adminCard.classList.add('print-active-card');
        document.body.classList.add('print-map-safe-mode');

        const originalWidth = mapContainer.style.width;
        const originalHeight = mapContainer.style.height;
        mapContainer.style.width = '1600px';
        mapContainer.style.height = '900px'; 

        mapInstance.invalidateSize();
        mapInstance.setView([-8.22, 113.6681], 11, {animate: false});
        
        setTimeout(() => {
            window.print();

            if (adminCard) adminCard.classList.remove('print-active-card');
            document.body.classList.remove('print-map-safe-mode');
            if (printTitle.parentNode) printTitle.parentNode.removeChild(printTitle);

            mapContainer.style.width = '300px';
            mapInstance.invalidateSize();

            setTimeout(() => {
                mapContainer.style.width = originalWidth;
                mapContainer.style.height = originalHeight;
                mapInstance.invalidateSize();
                mapInstance.setView([-8.1845, 113.6681], 11, {animate: false});
            }, 50);
        }, 800);
    }

    // Fitur Unduh Excel
    function exportTableToExcel(tableID, filename = ''){
        var tableSelect = document.getElementById(tableID);
        var template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x' + ':ExcelWorkbook><x' + ':ExcelWorksheets><x' + ':ExcelWorksheet><x' + ':Name>Worksheet</x' + ':Name><x' + ':WorksheetOptions><x' + ':DisplayGridlines/></x' + ':WorksheetOptions></x' + ':ExcelWorksheet></x' + ':ExcelWorksheets></x' + ':ExcelWorkbook></xml><![endif]--><meta charset="utf-8"></head><body>' + tableSelect.outerHTML + '</body></html>';
        
        var dataType = 'application/vnd.ms-excel';
        filename = filename ? filename + '.xls' : 'excel_data.xls';
        
        var downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        
        if(navigator.msSaveOrOpenBlob){
            var blob = new Blob(['\ufeff', template], { type: dataType });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            downloadLink.href = 'data:' + dataType + ';base64,' + btoa(unescape(encodeURIComponent(template)));
            downloadLink.download = filename;
            downloadLink.click();
        }
        document.body.removeChild(downloadLink);
    }

    // Fitur Cetak Grafik menggunakan Native Browser Print
    function cetakGrafik() {
        let activeWrapperId = 'wrapperPrioritasDonut';
        if (document.getElementById('wrapperPrioritasBar').style.display !== 'none') activeWrapperId = 'wrapperPrioritasBar';

        const chartContainer = document.getElementById(activeWrapperId);
        const canvas = chartContainer.querySelector('canvas');
        
        if (canvas) {
            const imgData = canvas.toDataURL('image/png', 1.0);
            const printWindow = window.open('', '_blank');
            if (printWindow) {
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Cetak Grafik Prioritas Intervensi</title>
                            <style>
                                @page { size: landscape; margin: 10mm; }
                                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; text-align: center; padding: 20px; }
                                img { max-width: 100%; max-height: 80vh; margin-top: 20px; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; }
                                h2 { color: #1e293b; margin-bottom: 5px; font-size: 24px; }
                                p { color: #64748b; font-size: 14px; margin-top: 0; }
                            </style>
                        </head>
                        <body>
                            <h2>Grafik Prioritas Intervensi Pneumonia</h2>
                            <p>Kabupaten Jember</p>
                            <img src="${imgData}" onload="setTimeout(() => { window.print(); window.close(); }, 500);" />
                        </body>
                    </html>
                `);
                printWindow.document.close();
            } else {
                alert('Pop-up terblokir oleh browser. Izinkan pop-up untuk mencetak grafik.');
            }
        }
    }
</script>
@endpush
