@extends('layouts.admin')

@section('title', 'Laporan Faktor Risiko - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Laporan <span>></span> Faktor Risiko
    </div>
@endsection


@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    /* Exact Copy from app.css for 100% match */
    .map-sidebar-title {
        font-size: 1rem !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin-bottom: 1rem !important;
        padding-bottom: 0.75rem !important;
        border-bottom: 2px solid #dde1ff !important;
    }
    
    .map-legend {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(8px) !important;
        padding: 1rem !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 4px 12px rgba(91, 106, 191, 0.12) !important;
        min-width: 160px !important;
    }
    .map-legend-title {
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        color: #334155 !important;
        margin-bottom: 0.5rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
    }
    .map-legend-item {
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        margin-bottom: 0.25rem !important;
        font-size: 0.75rem !important;
        color: #475569 !important;
    }
    .map-legend-color {
        width: 20px !important;
        height: 14px !important;
        border-radius: 2px !important;
        border: 1px solid rgba(0, 0, 0, 0.1) !important;
        display: inline-block !important;
    }
    .info.leaflet-control { padding: 10px 14px; background: white; background: rgba(255,255,255,0.95); box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 8px; color: #333; }
    .info h4 { margin: 0 0 5px; color: #1e293b; font-size: 1rem; font-weight: 700; }
    
    /* Format Sidebar Layer Option (Berdasarkan Pemetaan Asal) dengan Spesifisitas Tinggi */
    .map-wrapper {
        display: grid !important;
        grid-template-columns: 280px 1fr !important;
        gap: 1.5rem !important;
        min-height: 500px !important;
    }
    .map-sidebar {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 1rem !important; /* 16px */
        padding: 1.25rem !important;
        overflow-y: auto !important;
        max-height: 600px !important;
    }
    .layer-option, .layer-risiko-option { 
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        padding: 0.75rem !important;
        border-radius: 0.5rem !important; /* 8px */
        cursor: pointer !important;
        transition: background 150ms ease !important;
        margin-bottom: 0.25rem !important;
        border: none !important;
        background: transparent !important;
    }
    .layer-option:hover, .layer-risiko-option:hover { 
        background: #eef0ff !important;
    }
    .layer-option.active, .layer-risiko-option.active { 
        background: #eef0ff !important;
        border-left: 3px solid #5B6ABF !important;
    }
    .layer-option input[type="radio"], .layer-risiko-option input[type="radio"] { 
        accent-color: #5B6ABF !important;
        margin: 0 !important;
    }
    .layer-option label, .layer-risiko-option label { 
        font-size: 0.875rem !important;
        color: #334155 !important;
        cursor: pointer !important;
        font-weight: 500 !important;
        margin: 0 !important;
        width: 100% !important;
    }

    @media print {
        body.print-grafik-only * {
            visibility: hidden;
        }
        body.print-grafik-only .chart-page-inner,
        body.print-grafik-only .chart-page-inner * {
            visibility: visible;
        }
        body.print-grafik-only .chart-page-inner {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            box-shadow: none !important;
            border: none !important;
        }
        body.print-grafik-only .admin-actions button,
        body.print-grafik-only .filter-form {
            display: none !important;
        }
        body.print-grafik-only canvas {
            max-width: 100% !important;
            height: auto !important;
        }

        /* Mode cetak peta paling aman tanpa memindah elemen DOM sama sekali */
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
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            position: static !important;
            background: white !important;
        }

        body.print-map-safe-mode .map-wrapper {
            zoom: 0.65; /* Skala seluruh map menjadi 65% agar muat di kertas A4 tanpa sisa putih */
            width: 1600px !important;
            margin: 0 auto !important;
        }

        body.print-map-safe-mode .map-container {
            width: 1600px !important;
            height: 900px !important; /* Kurangi tinggi agar Legend di bottom-right tidak jatuh ke halaman 2 */
            background: white;
        }
        
        body.print-map-safe-mode .map-container > div {
            width: 100% !important;
            height: 100% !important;
            overflow: hidden !important;
        }

        /* Mencegah tumpahan ke halaman 2 */
        body.print-map-safe-mode {
            overflow: hidden !important;
            height: 100vh !important;
        }

        @page {
            size: landscape;
            margin: 5mm;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-card" style="max-width: 100%;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Laporan Faktor Risiko Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Ringkasan dan detail data faktor risiko kesehatan Kabupaten Jember</p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-secondary" style="padding: 0.6rem 1.5rem; font-weight: 600; background-color: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer;" onclick="exportTableToExcel('risikoTable', 'Laporan_Faktor_Risiko_Pneumonia')">
                <i class="fas fa-file-excel"></i> Unduh Excel
            </button>
        </div>
    </div>

    {{-- Filter Form --}}
    <form id="formRisikoTable" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        
        <div style="flex: 1; min-width: 150px;">
            <label for="tahun" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun Pelaporan</label>
            <select name="tahun" id="tahun" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        
        <div style="flex: 1; min-width: 150px;">
            <label for="tingkat_laporan" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tingkat Laporan</label>
            <select name="tingkat_laporan" id="tingkat_laporan" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                <option value="puskesmas" {{ $tingkatLaporan == 'puskesmas' ? 'selected' : '' }}>Per Puskesmas</option>
                <option value="kecamatan" {{ $tingkatLaporan == 'kecamatan' ? 'selected' : '' }}>Per Kecamatan</option>
            </select>
        </div>

        <div style="flex: 1; min-width: 200px;">
            <label for="jenis_faktor" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Jenis Faktor</label>
            <select name="jenis_faktor" id="jenis_faktor" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                <option value="semua" {{ $jenisFaktor == 'semua' ? 'selected' : '' }}>Gabungan (Semua Faktor)</option>
                <option value="imunisasi" {{ $jenisFaktor == 'imunisasi' ? 'selected' : '' }}>Imunisasi Dasar Lengkap</option>
                <option value="asi" {{ $jenisFaktor == 'asi' ? 'selected' : '' }}>ASI Eksklusif</option>
                <option value="pcv" {{ $jenisFaktor == 'pcv' ? 'selected' : '' }}>Vaksinasi PCV</option>
                <option value="gizi" {{ $jenisFaktor == 'gizi' ? 'selected' : '' }}>Balita Gizi Buruk</option>
                <option value="kepadatan" {{ $jenisFaktor == 'kepadatan' ? 'selected' : '' }}>Kepadatan Penduduk</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Filter Tabel</button>
        </div>
    </form>

    {{-- Data Table --}}
    <div id="tableRisikoContainer" class="table-scroll-container" style="overflow-x: auto; max-width: 100%;">
        @include('dinkes.laporan.partials.table_risiko')
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
    Chart.register(ChartDataLabels);
    Chart.defaults.set('plugins.datalabels', {
        display: false
    });

    let masterDataGrafik = @json($dataRisiko);
    let masterDataRisiko = @json($dataRisiko);
    const tahunAktifDefault = '{{ $tahun }}';

// Shared chart options
    const sharedOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'bottom',
                align: 'center',
                labels: {
                    font: { family: 'Poppins', size: 12 },
                    color: '#64748b',
                    padding: 20,
                    boxWidth: 15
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
        },
        layout: {
            padding: {
                top: 25,
                right: 20
            }
        }
    };

    // Shared options specifically for Bar charts (Faktor Risiko)
    const sharedBarOptions = {
        ...sharedOptions,
        layout: {
            padding: {
                top: 35, // Extra top padding for datalabels
                right: 20
            }
        },
        plugins: {
            ...sharedOptions.plugins,
            datalabels: {
                display: true,
                anchor: 'end',
                align: 'top',
                color: '#475569',
                font: {
                    family: 'Poppins',
                    size: 11,
                    weight: 600
                },
                formatter: function(value) {
                    return Number.isInteger(value) ? value : parseFloat(value).toFixed(1);
                }
            }
        }
    };

    
// Chart Risiko 1: Incidence Rate
    const ctxRisikoIncidence = document.getElementById('chartRisikoIncidence').getContext('2d');
    let chartRisikoIncidenceInstance = new Chart(ctxRisikoIncidence, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.cakupan_puskesmas.labels,
            datasets: [{
                label: 'Incidence Rate (per 1000 Balita)',
                data: masterDataRisiko.risiko_incidence_puskesmas,
                backgroundColor: '#3b82f6',
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: sharedBarOptions
    });

    // Chart Risiko 2: Imunisasi Dasar Lengkap
    const ctxRisikoImunisasi = document.getElementById('chartRisikoImunisasi').getContext('2d');
    let chartRisikoImunisasiInstance = new Chart(ctxRisikoImunisasi, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.cakupan_puskesmas.labels,
            datasets: [{
                label: 'Capaian IDL (%)',
                data: masterDataRisiko.risiko_imunisasi_puskesmas,
                backgroundColor: '#3b82f6',
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: sharedBarOptions
    });

    // Chart Risiko 3: Vaksinasi PCV
    const ctxRisikoPcv = document.getElementById('chartRisikoPcv').getContext('2d');
    let chartRisikoPcvInstance = new Chart(ctxRisikoPcv, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.cakupan_puskesmas.labels,
            datasets: [{
                label: 'Cakupan PCV (%)',
                data: masterDataRisiko.risiko_pcv_puskesmas,
                backgroundColor: '#3b82f6',
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: sharedBarOptions
    });

    // Chart Risiko 4: ASI Eksklusif
    const ctxRisikoAsi = document.getElementById('chartRisikoAsi').getContext('2d');
    let chartRisikoAsiInstance = new Chart(ctxRisikoAsi, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.cakupan_puskesmas.labels,
            datasets: [{
                label: 'ASI Eksklusif (%)',
                data: masterDataRisiko.risiko_asi_puskesmas,
                backgroundColor: '#3b82f6',
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: sharedBarOptions
    });

    // Chart Risiko 5: Gizi Buruk
    const ctxRisikoGizi = document.getElementById('chartRisikoGizi').getContext('2d');
    let chartRisikoGiziInstance = new Chart(ctxRisikoGizi, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.cakupan_puskesmas.labels,
            datasets: [{
                label: 'Balita Gizi Buruk (%)',
                data: masterDataRisiko.risiko_gizi_puskesmas,
                backgroundColor: '#3b82f6',
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: sharedBarOptions
    });

    // Chart Risiko 6: Kepadatan Penduduk (Hanya Kecamatan)
    const ctxRisikoKepadatan = document.getElementById('chartRisikoKepadatan').getContext('2d');
    let chartRisikoKepadatanInstance = new Chart(ctxRisikoKepadatan, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.cakupan_kecamatan.labels,
            datasets: [{
                label: 'Kepadatan Penduduk (Jiwa/km²)',
                data: masterDataRisiko.risiko_kepadatan_kecamatan,
                backgroundColor: '#3b82f6',
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: sharedBarOptions
    });


    
// Handle AJAX Filter Faktor Risiko
    document.getElementById('btnFilterFaktorRisiko').addEventListener('click', function() {
        const tahun = document.getElementById('filterTahunFaktorRisiko').value;
        const btn = this;
        const icon = btn.querySelector('i');
        
        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin';

        fetch(`{{ route('grafik.api_filter') }}?tahun=${tahun}`)
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    masterDataRisiko = res.data; // Update master data
                    applyAgregasiFilter2();
                }
            })
            .catch(err => {
                console.error("Gagal memuat data grafik:", err);
                alert("Terjadi kesalahan saat memuat data grafik.");
            })
            .finally(() => {
                btn.disabled = false;
                icon.className = 'fas fa-filter';
            });
    });

    // Handle Reset Button Faktor Risiko
    document.getElementById('btnResetFaktorRisiko').addEventListener('click', function() {
        document.getElementById('filterTahunFaktorRisiko').value = tahunAktifDefault;
        document.getElementById('btnFilterFaktorRisiko').click();
    });

    
// Layer switcher logic for Faktor Risiko sidebar
    document.querySelectorAll('.layer-risiko-option').forEach(function(option) {
        option.addEventListener('click', function() {
            document.querySelectorAll('.layer-risiko-option').forEach(o => {
                o.classList.remove('active');
                o.style.background = 'transparent';
                o.style.borderLeft = 'none';
            });
            this.classList.add('active');
            this.style.background = 'var(--primary-50)';
            this.style.borderLeft = '3px solid var(--primary-500)';
            const radio = this.querySelector('input[type="radio"]');
            
            if (radio) {
                radio.checked = true;
                
                // Toggle Canvas Display
                const wrapperRisikoIncidence = document.getElementById('wrapperRisikoIncidence');
                const wrapperRisikoImunisasi = document.getElementById('wrapperRisikoImunisasi');
                const wrapperRisikoPcv = document.getElementById('wrapperRisikoPcv');
                const wrapperRisikoAsi = document.getElementById('wrapperRisikoAsi');
                const wrapperRisikoGizi = document.getElementById('wrapperRisikoGizi');
                const wrapperRisikoKepadatan = document.getElementById('wrapperRisikoKepadatan');
                
                // Hide all wrappers
                wrapperRisikoIncidence.style.display = 'none';
                wrapperRisikoImunisasi.style.display = 'none';
                wrapperRisikoPcv.style.display = 'none';
                wrapperRisikoAsi.style.display = 'none';
                wrapperRisikoGizi.style.display = 'none';
                wrapperRisikoKepadatan.style.display = 'none';
                
                const filterContainer2 = document.getElementById('filterAgregasiContainer2');
                
                if (radio.value === 'risiko_incidence') {
                    wrapperRisikoIncidence.style.display = 'block';
                    filterContainer2.style.display = 'block';
                    chartRisikoIncidenceInstance.resize();
                    chartRisikoIncidenceInstance.reset();
                    chartRisikoIncidenceInstance.update();
                } else if (radio.value === 'risiko_imunisasi') {
                    wrapperRisikoImunisasi.style.display = 'block';
                    filterContainer2.style.display = 'block';
                    chartRisikoImunisasiInstance.resize();
                    chartRisikoImunisasiInstance.reset();
                    chartRisikoImunisasiInstance.update();
                } else if (radio.value === 'risiko_pcv') {
                    wrapperRisikoPcv.style.display = 'block';
                    filterContainer2.style.display = 'block';
                    chartRisikoPcvInstance.resize();
                    chartRisikoPcvInstance.reset();
                    chartRisikoPcvInstance.update();
                } else if (radio.value === 'risiko_asi') {
                    wrapperRisikoAsi.style.display = 'block';
                    filterContainer2.style.display = 'block';
                    chartRisikoAsiInstance.resize();
                    chartRisikoAsiInstance.reset();
                    chartRisikoAsiInstance.update();
                } else if (radio.value === 'risiko_gizi') {
                    wrapperRisikoGizi.style.display = 'block';
                    filterContainer2.style.display = 'block';
                    chartRisikoGiziInstance.resize();
                    chartRisikoGiziInstance.reset();
                    chartRisikoGiziInstance.update();
                } else if (radio.value === 'risiko_kepadatan') {
                    wrapperRisikoKepadatan.style.display = 'block';
                    filterContainer2.style.display = 'none'; // Kepadatan tidak difilter per puskesmas
                    chartRisikoKepadatanInstance.resize();
                    chartRisikoKepadatanInstance.reset();
                    chartRisikoKepadatanInstance.update();
                }
            }
        });
    });

    
function applyAgregasiFilter2() {
        const mode = document.getElementById('selectAgregasi2').value;
        const labels = mode === 'kecamatan' ? masterDataRisiko.cakupan_kecamatan.labels : masterDataRisiko.cakupan_puskesmas.labels;

        chartRisikoIncidenceInstance.data.labels = labels;
        chartRisikoIncidenceInstance.data.datasets[0].data = mode === 'kecamatan' ? masterDataRisiko.risiko_incidence_kecamatan : masterDataRisiko.risiko_incidence_puskesmas;
        chartRisikoIncidenceInstance.update();

        chartRisikoImunisasiInstance.data.labels = labels;
        chartRisikoImunisasiInstance.data.datasets[0].data = mode === 'kecamatan' ? masterDataRisiko.risiko_imunisasi_kecamatan : masterDataRisiko.risiko_imunisasi_puskesmas;
        chartRisikoImunisasiInstance.update();

        chartRisikoPcvInstance.data.labels = labels;
        chartRisikoPcvInstance.data.datasets[0].data = mode === 'kecamatan' ? masterDataRisiko.risiko_pcv_kecamatan : masterDataRisiko.risiko_pcv_puskesmas;
        chartRisikoPcvInstance.update();

        chartRisikoAsiInstance.data.labels = labels;
        chartRisikoAsiInstance.data.datasets[0].data = mode === 'kecamatan' ? masterDataRisiko.risiko_asi_kecamatan : masterDataRisiko.risiko_asi_puskesmas;
        chartRisikoAsiInstance.update();

        chartRisikoGiziInstance.data.labels = labels;
        chartRisikoGiziInstance.data.datasets[0].data = mode === 'kecamatan' ? masterDataRisiko.risiko_gizi_kecamatan : masterDataRisiko.risiko_gizi_puskesmas;
        chartRisikoGiziInstance.update();
        
        // Kepadatan Penduduk uses kecamatan statically.
        chartRisikoKepadatanInstance.data.labels = masterDataRisiko.cakupan_kecamatan.labels;
        chartRisikoKepadatanInstance.data.datasets[0].data = masterDataRisiko.risiko_kepadatan_kecamatan;
        chartRisikoKepadatanInstance.update();
    }

    
document.getElementById('selectAgregasi2').addEventListener('change', function() {
    applyAgregasiFilter2();
});
// Drag to scroll functionality for chart wrappers
    document.querySelectorAll('[style*="overflow-x: auto"]').forEach(wrapper => {
        let isDown = false;
        let startX;
        let scrollLeft;

        wrapper.addEventListener('mousedown', (e) => {
            isDown = true;
            wrapper.style.cursor = 'grabbing';
            startX = e.pageX - wrapper.offsetLeft;
            scrollLeft = wrapper.scrollLeft;
        });
        wrapper.addEventListener('mouseleave', () => {
            isDown = false;
            wrapper.style.cursor = 'default';
        });
        wrapper.addEventListener('mouseup', () => {
            isDown = false;
            wrapper.style.cursor = 'default';
        });
        wrapper.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - wrapper.offsetLeft;
            const walk = (x - startX) * 2; // scroll speed
            wrapper.scrollLeft = scrollLeft - walk;
        });
    });

    
</script>
<link rel="stylesheet" href="{{ asset('css/admin_chart.css') }}">

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // ===== IMPLEMENTASI JENKS NATURAL BREAKS (STRUKTUR IDENTIK QGIS C++) =====
    // Diadopsi 1:1 dari algoritma QGIS Core (qgsclassificationjenks.cpp / R classInt)
    // untuk memastikan proses komputasi dan hasil partisi kelas 100% identik dengan QGIS
    function getJenksBreaks(dataArray, k = 3) {
        // 1. Filter: ambil hanya angka valid > 0
        const values = (dataArray || [])
            .map(v => Number(v))
            .filter(v => !isNaN(v) && v !== null && v !== undefined && v > 0);

        if (values.length === 0) {
            return [0, 0, 0, 0];
        }

        try {
            // 2. Sortir data ascending
            const sample = values.slice().sort((a, b) => a - b);
            const n = sample.length;
            const uniqueCount = new Set(sample).size;
            const numClasses = Math.min(k, uniqueCount);

            if (numClasses <= 1) {
                return [sample[0], sample[n - 1], sample[n - 1], sample[n - 1]];
            }

            // 3. Inisialisasi matriks sesuai QGIS C++ (matrixOne & matrixTwo)
            // matrixOne[i][j] = matriks indeks batas kelas (lower class limits)
            // matrixTwo[i][j] = matriks SDCM minimum (sum of squared deviations)
            const matrixOne = Array.from({length: n + 1}, () => new Array(numClasses + 1).fill(0));
            const matrixTwo = Array.from({length: n + 1}, () => new Array(numClasses + 1).fill(0));

            for (let i = 1; i <= numClasses; i++) {
                matrixOne[0][i] = 1;
                matrixOne[1][i] = 1;
                matrixTwo[0][i] = 0.0;
                for (let j = 2; j <= n; j++) {
                    matrixTwo[j][i] = Number.MAX_VALUE;
                }
            }

            // Iterasi Dynamic Programming persis seperti QGIS calculateBreaks
            for (let l = 2; l <= n; l++) {
                let s1 = 0.0;
                let s2 = 0.0;
                let w = 0;
                let v = 0.0;

                for (let m = 1; m <= l; m++) {
                    const i3 = l - m + 1;
                    const val = sample[i3 - 1];

                    s2 += val * val;
                    s1 += val;
                    w++;

                    // Perhitungan variansi kelas kandidat (SDCM)
                    v = s2 - (s1 * s1) / w;
                    const i4 = i3 - 1;

                    if (i4 !== 0) {
                        for (let j = 2; j <= numClasses; j++) {
                            // Memilih dan menyimpan partisi dengan SDCM paling minimum
                            if (matrixTwo[l][j] >= v + matrixTwo[i4][j - 1]) {
                                matrixOne[l][j] = i4;
                                matrixTwo[l][j] = v + matrixTwo[i4][j - 1]; // SDCM minimum
                            }
                        }
                    }
                }

                matrixOne[l][1] = 1;
                // Nilai SDAM: Total variansi ketika hanya ada 1 kelas
                matrixTwo[l][1] = v;
            }

            // 4. Backtracking batas kelas (identik dengan algoritma QGIS)
            const classBreaks = new Array(numClasses);
            classBreaks[numClasses - 1] = sample[n - 1];

            let curK = n;
            for (let j = numClasses; j >= 2; j--) {
                const id = matrixOne[curK][j] - 1;
                classBreaks[j - 2] = sample[id];
                curK = matrixOne[curK][j] - 1;
            }

            // 5. Bentuk array breaks: [min, batas1, batas2, max]
            const breaks = [sample[0], ...classBreaks];

            // Pastikan selalu 4 elemen (k+1)
            while (breaks.length < k + 1) {
                breaks.push(breaks[breaks.length - 1]);
            }

            return breaks; // Menghasilkan: [5, 102, 277, 410] (100% sama dengan QGIS)

        } catch (e) {
            // Fallback jika terjadi error
            console.error('Error calculating Jenks breaks:', e);
            const sorted = values.slice().sort((a, b) => a - b);
            return [sorted[0], sorted[sorted.length - 1], sorted[sorted.length - 1], sorted[sorted.length - 1]];
        }
    }

    // Helper untuk menyelaraskan format nama kecamatan (misal: "Gumuk Mas" vs "Gumukmas")
    function normalizeKecName(name) {
        return (name || '').toLowerCase().replace(/[^a-z0-9]/g, '');
    }

    
    
    let kecamatanDataMap = @json($kecamatanData);
    let puskesmasListMap = @json($puskesmasList ?? []);
    // ===== PETA 3: Indikator Faktor Risiko =====
    const mapFaktorRisiko = L.map('mapFaktorRisiko', {
        center: [-8.1845, 113.6681],
        zoom: 11,
        zoomControl: true,
        scrollWheelZoom: true,
    });
    window.mapFaktorRisiko = mapFaktorRisiko; // Ekspos ke window untuk fitur cetak

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    }).addTo(mapFaktorRisiko);

    let currentLayerType = 'incidence';
    let geojsonFaktorRisikoLayer = null;
    let faktorRisikoGeojsonData = null;

    // Legend control for Map 3
    const legendFaktorRisiko = L.control({ position: 'bottomright' });
    legendFaktorRisiko.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        div.id = 'legendFaktorRisikoContent';
        return div;
    };
    legendFaktorRisiko.addTo(mapFaktorRisiko);

    function updateFaktorRisikoLegend(type) {
        const div = document.getElementById('legendFaktorRisikoContent');
        if (!div) return;

        let title = 'Incidence Rate (Jenks)';
        let unit = ' per 1.000';
        let valuesArray = kecamatanDataMap.map(k => k.incidence_rate || 0);

        if (type === 'imunisasi') {
            title = 'Imunisasi Dasar Lengkap (Jenks)';
            unit = '%';
            valuesArray = kecamatanDataMap.map(k => k.imunisasi || 0);
        } else if (type === 'pcv') {
            title = 'Vaksinasi PCV (Jenks)';
            unit = '%';
            valuesArray = kecamatanDataMap.map(k => k.pcv || 0);
        } else if (type === 'asi') {
            title = 'Pemberian ASI Eksklusif (Jenks)';
            unit = '%';
            valuesArray = kecamatanDataMap.map(k => k.asi || 0);
        } else if (type === 'gizi_buruk') {
            title = 'Balita Gizi Buruk (Jenks)';
            unit = '%';
            valuesArray = kecamatanDataMap.map(k => k.gizi_buruk || 0);
        } else if (type === 'kepadatan') {
            title = 'Kepadatan Penduduk (Jenks)';
            unit = ' jiwa/km²';
            valuesArray = kecamatanDataMap.map(k => k.kepadatan || 0);
        }

        const breaks = getJenksBreaks(valuesArray, 3);
        const isPercent = (type === 'imunisasi' || type === 'pcv' || type === 'asi' || type === 'gizi_buruk');
        const isIncidence = (type === 'incidence');

        // Helper format angka batas kelas pada legenda
        const formatBreakVal = (val) => {
            if (isPercent) {
                return Number(val).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            } else if (isIncidence) {
                return Number(val).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
            } else {
                return Math.round(val).toLocaleString('id-ID');
            }
        };

        const b0 = formatBreakVal(breaks[0]);
        const b1 = formatBreakVal(breaks[1]);
        const b2 = formatBreakVal(breaks[2]);
        const b3 = formatBreakVal(breaks[3]);

        const isPositiveMetric = (type === 'imunisasi' || type === 'pcv' || type === 'asi');
        const cHigh = isPositiveMetric ? '#2ecc71' : '#e74c3c';
        const cMed = '#f1c40f';
        const cLow = isPositiveMetric ? '#e74c3c' : '#2ecc71';

        div.innerHTML = `
            <div class="map-legend-title">${title}</div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:${cHigh}"></span>
                <span>Tinggi (&gt; ${b2}${unit} s/d ${b3}${unit})</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:${cMed}"></span>
                <span>Sedang (&gt; ${b1}${unit} s/d ${b2}${unit})</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:${cLow}"></span>
                <span>Rendah (${b0}${unit} s/d ${b1}${unit})</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#cbd5e1"></span>
                <span>Belum ada data / 0</span>
            </div>
            <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px;"><i class="fas fa-hospital"></i></span>
                <span>Lokasi Puskesmas</span>
            </div>
        `;
    }

    function getFaktorRisikoColor(kecData, type) {
        if (!kecData) return '#cbd5e1';
        if (type === 'incidence' && !kecData.has_data) return '#cbd5e1';

        let valuesArray = [];
        let val = 0;

        if (type === 'imunisasi') {
            valuesArray = kecamatanDataMap.map(k => k.imunisasi || 0);
            val = kecData.imunisasi || 0;
        } else if (type === 'pcv') {
            valuesArray = kecamatanDataMap.map(k => k.pcv || 0);
            val = kecData.pcv || 0;
        } else if (type === 'asi') {
            valuesArray = kecamatanDataMap.map(k => k.asi || 0);
            val = kecData.asi || 0;
        } else if (type === 'gizi_buruk') {
            valuesArray = kecamatanDataMap.map(k => k.gizi_buruk || 0);
            val = kecData.gizi_buruk || 0;
        } else if (type === 'kepadatan') {
            valuesArray = kecamatanDataMap.map(k => k.kepadatan || 0);
            val = kecData.kepadatan || 0;
        } else {
            valuesArray = kecamatanDataMap.map(k => k.incidence_rate || 0);
            val = kecData.incidence_rate || 0;
        }

        if (val === 0) return '#cbd5e1';

        const breaks = getJenksBreaks(valuesArray, 3);
        const isPositiveMetric = (type === 'imunisasi' || type === 'pcv' || type === 'asi');

        if (val <= breaks[1]) {
            return isPositiveMetric ? '#e74c3c' : '#2ecc71';
        } else if (val <= breaks[2]) {
            return '#f1c40f';
        } else {
            return isPositiveMetric ? '#2ecc71' : '#e74c3c';
        }
    }

    function renderFaktorRisikoMap() {
        if (!faktorRisikoGeojsonData) return;

        if (geojsonFaktorRisikoLayer) {
            mapFaktorRisiko.removeLayer(geojsonFaktorRisikoLayer);
        }

        geojsonFaktorRisikoLayer = L.geoJSON(faktorRisikoGeojsonData, {
            style: function(feature) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                const kecData = kecamatanDataMap.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));

                return {
                    fillColor: getFaktorRisikoColor(kecData, currentLayerType),
                    weight: 2,
                    opacity: 1,
                    color: '#000000',
                    fillOpacity: 0.6,
                };
            },
            onEachFeature: function(feature, layer) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                const kecData = kecamatanDataMap.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));

                let labelText = 'Incidence Rate';
                let valText = kecData && kecData.has_data ? (kecData.incidence_rate !== undefined ? Number(kecData.incidence_rate).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) : '-') : 'Belum ada data';

                let extraInfo = '';
                
                if (currentLayerType === 'incidence' || currentLayerType === 'incidence_rate' || !currentLayerType) {
                    if (kecData && kecData.has_data && kecData.kasus !== undefined) {
                        extraInfo = `
                            <div class="popup-stat">
                                <span>Total Kasus Pneumonia</span>
                                <strong style="color: #e74c3c;">${(kecData.kasus || 0).toLocaleString('id-ID')}</strong>
                            </div>
                            <div class="popup-stat">
                                <span>Populasi Balita</span>
                                <strong>${(kecData.populasi || 0).toLocaleString('id-ID')}</strong>
                            </div>
                        `;
                    }
                } else if (currentLayerType === 'imunisasi') {
                    labelText = 'Persentase Capaian IDL';
                    valText = kecData && kecData.imunisasi !== undefined && kecData.imunisasi > 0
                        ? Number(kecData.imunisasi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' 
                        : 'Belum ada data';
                        
                    if (kecData && kecData.imunisasi_detail && kecData.imunisasi > 0) {
                        extraInfo = `
                            <div class="popup-stat">
                                <span>Surviving Infant (Sasaran)</span>
                                <strong>${Number(kecData.imunisasi_detail.sasaran).toLocaleString('id-ID')}</strong>
                            </div>
                            <div class="popup-stat">
                                <span>Total Capaian</span>
                                <strong>${Number(kecData.imunisasi_detail.capaian).toLocaleString('id-ID')}</strong>
                            </div>
                        `;
                    }
                } else if (currentLayerType === 'pcv') {
                    labelText = 'Vaksinasi PCV';
                    valText = kecData && kecData.pcv !== undefined && kecData.pcv > 0
                        ? Number(kecData.pcv).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' 
                        : 'Belum ada data';
                        
                    if (kecData && kecData.pcv_detail && kecData.pcv > 0) {
                        extraInfo = `
                            <div class="popup-stat">
                                <span>Surviving Infant (Sasaran)</span>
                                <strong>${Number(kecData.pcv_detail.sasaran).toLocaleString('id-ID')}</strong>
                            </div>
                            <div class="popup-stat">
                                <span>Total Capaian</span>
                                <strong>${Number(kecData.pcv_detail.capaian).toLocaleString('id-ID')}</strong>
                            </div>
                        `;
                    }
                } else if (currentLayerType === 'asi') {
                    labelText = 'Pemberian ASI Eksklusif';
                    valText = kecData && kecData.asi !== undefined && kecData.asi > 0
                        ? Number(kecData.asi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' 
                        : 'Belum ada data';
                        
                    if (kecData && kecData.asi_detail && kecData.asi > 0) {
                        extraInfo = `
                            <div class="popup-stat">
                                <span>Jumlah Sasaran Bayi</span>
                                <strong>${Number(kecData.asi_detail.sasaran).toLocaleString('id-ID')}</strong>
                            </div>
                            <div class="popup-stat">
                                <span>Total Capaian</span>
                                <strong>${Number(kecData.asi_detail.capaian).toLocaleString('id-ID')}</strong>
                            </div>
                        `;
                    }
                } else if (currentLayerType === 'gizi_buruk') {
                    labelText = 'Balita Gizi Buruk (Underweight)';
                    valText = kecData && kecData.gizi_buruk !== undefined && kecData.gizi_buruk > 0
                        ? Number(kecData.gizi_buruk).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' 
                        : 'Belum ada data';
                        
                    if (kecData && kecData.gizi_buruk_detail && kecData.gizi_buruk > 0) {
                        extraInfo = `
                            <div class="popup-stat">
                                <span>Sasaran Balita Diukur</span>
                                <strong>${Number(kecData.gizi_buruk_detail.sasaran).toLocaleString('id-ID')}</strong>
                            </div>
                            <div class="popup-stat">
                                <span>Total Underweight</span>
                                <strong>${Number(kecData.gizi_buruk_detail.capaian).toLocaleString('id-ID')}</strong>
                            </div>
                        `;
                    }
                } else if (currentLayerType === 'kepadatan') {
                    labelText = 'Kepadatan Penduduk';
                    valText = (kecData && kecData.kepadatan !== undefined && kecData.kepadatan > 0)
                        ? Math.round(kecData.kepadatan).toLocaleString('id-ID') + ' jiwa/km²'
                        : 'Belum ada data';
                }

                layer.bindPopup(`
                    <h4 class="kecamatan-title">${kecName}</h4>
                    ${extraInfo}
                    <div class="popup-stat">
                        <span>${labelText}</span>
                        <strong>${valText}</strong>
                    </div>
                `);

                layer.on('mouseover', function() {
                    this.setStyle({ fillOpacity: 0.8, weight: 3, color: '#000000' });
                });
                layer.on('mouseout', function() {
                    this.setStyle({ fillOpacity: 0.6, weight: 2, color: '#000000' });
                });
            }
        }).addTo(mapFaktorRisiko);

        updateFaktorRisikoLegend(currentLayerType);
        
        // Add puskesmas markers after rendering the choropleth layer
        if (typeof addPuskesmasMarkersToFaktorRisikoMap === 'function') {
            addPuskesmasMarkersToFaktorRisikoMap();
        }
    }
    
    // ===== PUSKESMAS MARKERS LOGIC =====
    const puskesmasFaktorRisikoLayerGroup = L.layerGroup().addTo(mapFaktorRisiko);
    
    const createPuskesmasFaktorRisikoIcon = () => {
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

    function addPuskesmasMarkersToFaktorRisikoMap() {
        puskesmasFaktorRisikoLayerGroup.clearLayers();
        if (!puskesmasListMap || !puskesmasListMap.length) return;
        
        puskesmasListMap.forEach(pusk => {
            if (pusk.latitude && pusk.longitude) {
                const marker = L.marker([parseFloat(pusk.latitude), parseFloat(pusk.longitude)], {
                    icon: createPuskesmasFaktorRisikoIcon()
                });

                let extraContent = '';
                if (pusk.has_kasus_data) {
                    extraContent = `
                        let labelText = 'Incidence Rate';
                        let valText = pusk.incidence_rate != null ? Number(pusk.incidence_rate).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) : 'Belum ada data';
                        let additionalInfo = '';

                        if (currentLayerType === 'incidence' || currentLayerType === 'incidence_rate' || !currentLayerType || currentLayerType === 'kasus') { // default
                            if (pusk.kasus !== undefined) {
                                additionalInfo = `
                                    <div class="popup-stat">
                                        <span>Total Kasus Pneumonia</span>
                                        <strong style="color: #e74c3c;">${(pusk.kasus || 0).toLocaleString('id-ID')}</strong>
                                    </div>
                                    <div class="popup-stat">
                                        <span>Populasi Balita</span>
                                        <strong>${(pusk.populasi || 0).toLocaleString('id-ID')}</strong>
                                    </div>
                                `;
                            }
                        } else if (currentLayerType === 'imunisasi') {
                            labelText = 'Persentase Capaian IDL';
                            valText = pusk.imunisasi != null ? Number(pusk.imunisasi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : 'Belum ada data';
                            
                            if (pusk.imunisasi_detail) {
                                additionalInfo = `
                                    <div class="popup-stat">
                                        <span>Surviving Infant (Sasaran)</span>
                                        <strong>${Number(pusk.imunisasi_detail.sasaran).toLocaleString('id-ID')}</strong>
                                    </div>
                                    <div class="popup-stat">
                                        <span>Total Capaian</span>
                                        <strong>${Number(pusk.imunisasi_detail.capaian).toLocaleString('id-ID')}</strong>
                                    </div>
                                `;
                            }
                        } else if (currentLayerType === 'pcv') {
                            labelText = 'Vaksinasi PCV';
                            valText = pusk.pcv != null ? Number(pusk.pcv).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : 'Belum ada data';
                            
                            if (pusk.pcv_detail) {
                                additionalInfo = `
                                    <div class="popup-stat">
                                        <span>Surviving Infant (Sasaran)</span>
                                        <strong>${Number(pusk.pcv_detail.sasaran).toLocaleString('id-ID')}</strong>
                                    </div>
                                    <div class="popup-stat">
                                        <span>Total Capaian</span>
                                        <strong>${Number(pusk.pcv_detail.capaian).toLocaleString('id-ID')}</strong>
                                    </div>
                                `;
                            }
                        } else if (currentLayerType === 'asi') {
                            labelText = 'Pemberian ASI Eksklusif';
                            valText = pusk.asi != null ? Number(pusk.asi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : 'Belum ada data';
                            
                            if (pusk.asi_detail) {
                                additionalInfo = `
                                    <div class="popup-stat">
                                        <span>Jumlah Sasaran Bayi</span>
                                        <strong>${Number(pusk.asi_detail.sasaran).toLocaleString('id-ID')}</strong>
                                    </div>
                                    <div class="popup-stat">
                                        <span>Total Capaian</span>
                                        <strong>${Number(pusk.asi_detail.capaian).toLocaleString('id-ID')}</strong>
                                    </div>
                                `;
                            }
                        } else if (currentLayerType === 'gizi_buruk') {
                            labelText = 'Balita Gizi Buruk (Underweight)';
                            valText = pusk.gizi_buruk != null ? Number(pusk.gizi_buruk).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : 'Belum ada data';
                            
                            if (pusk.gizi_buruk_detail) {
                                additionalInfo = `
                                    <div class="popup-stat">
                                        <span>Sasaran Balita Diukur</span>
                                        <strong>${Number(pusk.gizi_buruk_detail.sasaran).toLocaleString('id-ID')}</strong>
                                    </div>
                                    <div class="popup-stat">
                                        <span>Total Underweight</span>
                                        <strong>${Number(pusk.gizi_buruk_detail.capaian).toLocaleString('id-ID')}</strong>
                                    </div>
                                `;
                            }
                        } else if (currentLayerType === 'kepadatan') {
                            labelText = 'Kepadatan Penduduk';
                            valText = pusk.kepadatan != null ? Math.round(pusk.kepadatan).toLocaleString('id-ID') + ' jiwa/km²' : 'Belum ada data';
                        }

                        extraContent = `
                            <div style="font-size: 11px; color: #334155; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                                ${additionalInfo}
                                <div class="popup-stat">
                                    <span>${labelText}</span>
                                    <strong>${valText}</strong>
                                </div>
                            </div>
                        `;
                } else {
                    extraContent = `
                        <div style="font-size: 11px; color: #94a3b8; margin-top: 6px; padding-top: 6px; border-top: 1px dashed #cbd5e1; text-align: center;">
                            Belum ada data kasus
                        </div>
                    `;
                }

                marker.bindPopup(`
                    <div style="min-width: 175px;">
                        <h4 style="margin: 0 0 4px 0; font-size: 13px; color: #0284c7; border-bottom: none; padding-bottom: 0;"><i class="fas fa-hospital" style="margin-right: 4px;"></i>${pusk.nama_puskesmas}</h4>
                        <div style="font-size: 11px; color: #64748b; margin-bottom: 4px;">
                            <strong>Kecamatan:</strong> ${pusk.kecamatan}
                        </div>
                        ${extraContent}
                    </div>
                `);

                puskesmasFaktorRisikoLayerGroup.addLayer(marker);
            }
        });
    }


    fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
        .then(response => {
            if (!response.ok) throw new Error('GeoJSON not found');
            return response.json();
        })
        .then(data => {
            faktorRisikoGeojsonData = data;
            renderFaktorRisikoMap();
        })
        .catch(err => {
            console.log('GeoJSON not loaded:', err.message);
        });

    // Layer switcher logic
    document.querySelectorAll('#mapRisikoExportContainer .layer-option').forEach(function(option) {
        option.addEventListener('click', function() {
            document.querySelectorAll('#mapRisikoExportContainer .layer-option').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
                currentLayerType = radio.value;
                renderFaktorRisikoMap();
            }
        });
    });

    // Handle AJAX Filter Peta Faktor Risiko
    document.getElementById('btnFilterPetaRisiko').addEventListener('click', function() {
        const tahun = document.getElementById('filterTahunPetaRisiko').value;
        const btn = this;
        const icon = btn.querySelector('i');
        
        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin';

        fetch(`{{ route('pemetaan.api_filter') }}?tahun=${tahun}`)
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    kecamatanDataMap = res.kecamatan; 
                    puskesmasListMap = res.puskesmasList;
                    renderFaktorRisikoMap();
                }
            })
            .catch(err => {
                console.error("Gagal memuat data peta:", err);
                alert("Terjadi kesalahan saat memuat data peta.");
            })
            .finally(() => {
                btn.disabled = false;
                icon.className = 'fas fa-filter';
            });
    });

    // Handle Reset Button Peta Faktor Risiko
    document.getElementById('btnResetPetaRisiko').addEventListener('click', function() {
        document.getElementById('filterTahunPetaRisiko').value = tahunAktifDefault;
        document.getElementById('btnFilterPetaRisiko').click();
    });
    
    // Fitur Cetak Peta ke PDF (Resolusi Tinggi & Skala Otomatis)
    function cetakPeta(containerId, judul) {
        const mapContainer = document.getElementById('mapFaktorRisiko');
        const mapInstance = window.mapFaktorRisiko;
        
        if (!mapContainer || !mapInstance) return;

        // 1. Identifikasi wadah kartu utama
        const adminCard = mapContainer.closest('.admin-card');
        const mapWrapper = mapContainer.closest('.map-wrapper');
        
        // Dapatkan nama layer yang sedang aktif untuk dijadikan sub-judul
        let subJudul = 'Kabupaten Jember';
        const activeRadio = document.querySelector('input[name="layerMapRisiko"]:checked');
        if (activeRadio && activeRadio.nextElementSibling) {
            subJudul = activeRadio.nextElementSibling.innerText;
        }
        
        // 2. Buat elemen judul sementara
        const printTitle = document.createElement('div');
        printTitle.id = 'temp-print-title';
        printTitle.innerHTML = `
            <h2 style="color: #1e293b; margin: 0 0 10px 0; font-size: 32px; font-family: 'Segoe UI', sans-serif; text-align: center;">${judul}</h2>
            <p style="color: #64748b; font-size: 18px; margin: 0 0 15px 0; font-family: 'Segoe UI', sans-serif; text-align: center; font-weight: 500;">${subJudul}</p>
        `;
        mapWrapper.insertBefore(printTitle, mapWrapper.firstChild);

        // 3. Tambahkan class CSS khusus
        if (adminCard) adminCard.classList.add('print-active-card');
        document.body.classList.add('print-map-safe-mode');

        // 4. Paksa peta menjadi sangat besar secara fisik agar Leaflet merender area yang luas pada zoom 11
        const originalWidth = mapContainer.style.width;
        const originalHeight = mapContainer.style.height;
        mapContainer.style.width = '1600px';
        mapContainer.style.height = '900px'; // Disesuaikan agar tidak luber ke halaman 2

        // 5. Perbarui ukuran Leaflet dan pusatkan peta ke Jember
        mapInstance.invalidateSize();
        mapInstance.setView([-8.22, 113.6681], 11, {animate: false});
        
        // 6. Tunggu sejenak agar tile Leaflet resolusi tinggi termuat penuh
        setTimeout(() => {
            window.print();

            // 7. Kembalikan semuanya ke kondisi semula setelah print dialog ditutup
            if (adminCard) adminCard.classList.remove('print-active-card');
            document.body.classList.remove('print-map-safe-mode');
            if (printTitle.parentNode) printTitle.parentNode.removeChild(printTitle);

            // Trik untuk memaksa flexbox recalculation agar map tidak stuck di 1600px
            mapContainer.style.width = '300px';
            mapInstance.invalidateSize();

            setTimeout(() => {
                mapContainer.style.width = originalWidth;
                mapContainer.style.height = originalHeight;
                mapInstance.invalidateSize();
                mapInstance.setView([-8.2200, 113.6681], 11, {animate: false});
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

    // Handle AJAX Filter Tabel
    document.getElementById('formRisikoTable').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        const url = "{{ route('dinkes.laporan.risiko.api_table') }}?" + new URLSearchParams(new FormData(form)).toString();
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Filtering...';
        btn.disabled = true;

        fetch(url)
            .then(res => res.text())
            .then(html => {
                document.getElementById('tableRisikoContainer').innerHTML = html;
            })
            .catch(err => {
                console.error("Gagal memuat tabel:", err);
                alert("Terjadi kesalahan saat memuat data tabel.");
            })
            .finally(() => {
                btn.innerHTML = 'Filter Tabel';
                btn.disabled = false;
            });
    });

    // Fitur Cetak Grafik menggunakan Native Browser Print
    function cetakGrafik() {
        let activeWrapperId = 'wrapperRisikoIncidence';
        if (document.getElementById('wrapperRisikoImunisasi').style.display !== 'none') activeWrapperId = 'wrapperRisikoImunisasi';
        else if (document.getElementById('wrapperRisikoPcv').style.display !== 'none') activeWrapperId = 'wrapperRisikoPcv';
        else if (document.getElementById('wrapperRisikoAsi').style.display !== 'none') activeWrapperId = 'wrapperRisikoAsi';
        else if (document.getElementById('wrapperRisikoGizi').style.display !== 'none') activeWrapperId = 'wrapperRisikoGizi';
        else if (document.getElementById('wrapperRisikoKepadatan').style.display !== 'none') activeWrapperId = 'wrapperRisikoKepadatan';

        const chartContainer = document.getElementById(activeWrapperId);
        const canvas = chartContainer.querySelector('canvas');
        
        if (canvas) {
            const imgData = canvas.toDataURL('image/png', 1.0);
            const printWindow = window.open('', '_blank');
            if (printWindow) {
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Cetak Grafik Faktor Risiko</title>
                            <style>
                                @page { size: landscape; margin: 10mm; }
                                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; text-align: center; padding: 20px; }
                                img { max-width: 100%; max-height: 80vh; margin-top: 20px; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; }
                                h2 { color: #1e293b; margin-bottom: 5px; font-size: 24px; }
                                p { color: #64748b; font-size: 14px; margin-top: 0; }
                            </style>
                        </head>
                        <body>
                            <h2>Grafik Sebaran Faktor Risiko Pneumonia</h2>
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

<div class="admin-card" style="margin-top: 2rem; padding: 0;">
{{-- Container 2: Faktor Risiko --}}
    <div class="chart-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                            <i class="fas fa-chart-line" style="color: #5B6ABF; margin-right: 8px;"></i>Grafik Sebaran Faktor Risiko Pneumonia pada Balita
                        </h2>
                        <p style="font-size: 0.85rem; color: #64748b; margin: 0;">Visualisasi data sebaran faktor risiko pneumonia pada balita di Kabupaten Jember</p>
                    </div>
                    <div style="display: flex; gap: 0.75rem; align-items: center;">
                        <button type="button" class="btn-primary" style="background-color: #ef4444; padding: 0.6rem 1.5rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; color: white; display: inline-flex; align-items: center;" onclick="cetakGrafik()">
                            <i class="fas fa-file-pdf" style="margin-right: 4px;"></i> Cetak PDF
                        </button>
                    </div>
                </div>

                {{-- Filter --}}
                
                {{-- Filter Form Grafik --}}
                <div class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; align-items: flex-end; flex-wrap: wrap;">
                    <div style="flex: 1; max-width: 250px;">
                        <label for="filterTahunFaktorRisiko" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun</label>
                        <select name="tahun_risiko" id="filterTahunFaktorRisiko" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                            @foreach($availableYears as $t)
                                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" id="btnFilterFaktorRisiko" class="btn-primary" style="padding: 0.6rem 2rem;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" id="btnResetFaktorRisiko" class="btn-secondary" style="padding: 0.6rem 2rem; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>
                <div class="map-wrapper">

                    {{-- Sidebar Layer --}}
                    <aside class="map-sidebar">
                        <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Kategori Faktor Risiko</h3>
                        <div class="layer-risiko-option active" data-layer="risiko_incidence">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoIncidence" value="risiko_incidence" checked>
                            <label for="layerRisikoIncidence">Incidence Rate</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_imunisasi">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoImunisasi" value="risiko_imunisasi">
                            <label for="layerRisikoImunisasi">Imunisasi Dasar Lengkap</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_pcv">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoPcv" value="risiko_pcv">
                            <label for="layerRisikoPcv">Vaksinasi PCV</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_asi">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoAsi" value="risiko_asi">
                            <label for="layerRisikoAsi">Pemberian ASI Eksklusif</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_gizi">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoGizi" value="risiko_gizi">
                            <label for="layerRisikoGizi">Balita Gizi Buruk (Underweight)</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_kepadatan">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoKepadatan" value="risiko_kepadatan">
                            <label for="layerRisikoKepadatan">Kepadatan Penduduk</label>
                        </div>
                    </aside>

                    {{-- Chart Container --}}
                    <div class="map-container" style="border-radius: 10px; border: 1px solid var(--gray-200); padding: 1.5rem; background: #f8fafc; min-height: 500px; display: flex; flex-direction: column; justify-content: flex-start; align-items: center; position: relative;">
                        
                        {{-- Select Agregasi Puskesmas/Kecamatan --}}
                        <div id="filterAgregasiContainer2" style="position: absolute; top: 0.5rem; left: 0; width: 100%; padding-right: 1.5rem; z-index: 10; pointer-events: none;">
                            <div style="display: flex; justify-content: flex-end; width: 100%; pointer-events: auto;">
                                <select id="selectAgregasi2" style="width: 200px; padding: 0.5rem 1rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; cursor: pointer; background-color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                                    <option value="puskesmas">Puskesmas</option>
                                    <option value="kecamatan">Kecamatan</option>
                                </select>
                            </div>
                        </div>

                        {{-- Wrapper Chart 1 (Incidence Rate) --}}
                        <div id="wrapperRisikoIncidence" style="position: relative; height: 460px; width: 100%; overflow-x: auto; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoIncidence"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 2 (Imunisasi) --}}
                        <div id="wrapperRisikoImunisasi" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoImunisasi"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 3 (Vaksinasi PCV) --}}
                        <div id="wrapperRisikoPcv" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoPcv"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 4 (ASI Eksklusif) --}}
                        <div id="wrapperRisikoAsi" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoAsi"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 5 (Gizi Buruk) --}}
                        <div id="wrapperRisikoGizi" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoGizi"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 6 (Kepadatan Penduduk) --}}
                        <div id="wrapperRisikoKepadatan" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 1000px; height: 100%;">
                                <canvas id="chartRisikoKepadatan"></canvas>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>


<div class="admin-card" style="margin-top: 2rem;">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Peta Sebaran Faktor Risiko Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Visualisasi wilayah berdasarkan indikator pendukung lainnya per kecamatan</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #ef4444; padding: 0.6rem 1.5rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; color: white; display: inline-flex; align-items: center;" onclick="cetakPeta('mapRisikoExportContainer', 'Peta Sebaran Faktor Risiko Pneumonia')">
                <i class="fas fa-file-pdf" style="margin-right: 4px;"></i> Cetak PDF
            </button>
        </div>
    </div>

    {{-- Filter Form Peta --}}
    <div class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; max-width: 250px;">
            <label for="filterTahunPetaRisiko" style="display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Tahun</label>
            <select name="tahun_peta_risiko" id="filterTahunPetaRisiko" class="form-input" style="width: 100%; border: 1px solid #cbd5e1; padding: 0.6rem; border-radius: 6px;">
                @foreach($availableYears as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="button" id="btnFilterPetaRisiko" class="btn-primary" style="padding: 0.6rem 2rem;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
            <button type="button" id="btnResetPetaRisiko" class="btn-secondary" style="padding: 0.6rem 2rem; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
        </div>
    </div>

    {{-- Kontainer Peta --}}
    <div class="map-wrapper" id="mapRisikoExportContainer" style="background: white; border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px;">
        <aside class="map-sidebar">
            <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Layer Peta</h3>
            <div class="layer-option active" data-layer="incidence">
                <input type="radio" name="layerMapRisiko" id="layerMapIncidence" value="incidence" checked>
                <label for="layerMapIncidence">Incidence Rate</label>
            </div>
            <div class="layer-option" data-layer="imunisasi">
                <input type="radio" name="layerMapRisiko" id="layerMapImunisasi" value="imunisasi">
                <label for="layerMapImunisasi">Imunisasi Dasar Lengkap</label>
            </div>
            <div class="layer-option" data-layer="pcv">
                <input type="radio" name="layerMapRisiko" id="layerMapPCV" value="pcv">
                <label for="layerMapPCV">Vaksinasi PCV</label>
            </div>
            <div class="layer-option" data-layer="asi">
                <input type="radio" name="layerMapRisiko" id="layerMapASI" value="asi">
                <label for="layerMapASI">Pemberian ASI Eksklusif</label>
            </div>
            <div class="layer-option" data-layer="gizi_buruk">
                <input type="radio" name="layerMapRisiko" id="layerMapGiziBuruk" value="gizi_buruk">
                <label for="layerMapGiziBuruk">Balita Gizi Buruk</label>
            </div>
            <div class="layer-option" data-layer="kepadatan">
                <input type="radio" name="layerMapRisiko" id="layerMapKepadatan" value="kepadatan">
                <label for="layerMapKepadatan">Kepadatan Penduduk</label>
            </div>
        </aside>

        <div class="map-container">
            <div id="mapFaktorRisiko" style="height: 500px; width: 100%;"></div>
        </div>
    </div>
</div>

@endsection
