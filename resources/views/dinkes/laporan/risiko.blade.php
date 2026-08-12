@extends('layouts.admin')

@section('title', 'Laporan Faktor Risiko - Dinkes')

@section('breadcrumb')
    <div class="breadcrumb">
        Laporan <span>></span> Faktor Risiko
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 0;">Laporan Faktor Risiko Pneumonia</h2>
            <p style="font-size: 0.875rem; color: #64748b; margin: 0.25rem 0 0 0;">Ringkasan dan detail data faktor risiko kesehatan Kabupaten Jember</p>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" class="btn-primary" style="background-color: #0284c7; padding: 0.6rem 1.5rem; font-weight: 600;" onclick="window.print()" disabled title="Fitur Cetak PDF sedang dalam pengembangan">
                <i class="fas fa-print"></i> Cetak PDF
            </button>
            <button type="button" class="btn-secondary" style="padding: 0.6rem 1.5rem; font-weight: 600; background-color: #e2e8f0; color: #475569; border: none; border-radius: 6px;" disabled title="Fitur Unduh Excel sedang dalam pengembangan">
                <i class="fas fa-file-excel"></i> Unduh Excel
            </button>
        </div>
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('dinkes.laporan.risiko') }}" class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; flex-wrap: wrap; align-items: flex-end;">
        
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
            <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem;">Tampilkan Data</button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="table-scroll-container">
        <table class="admin-table admin-table-rekapan" style="min-width: 1200px;">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 50px;">No</th>
                    <th rowspan="2">Kecamatan</th>
                    @if($tingkatLaporan === 'puskesmas')
                    <th rowspan="2">Puskesmas</th>
                    @endif
                    
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                    <th colspan="3" style="text-align: center;">Imunisasi Dasar Lengkap</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                    <th colspan="3" style="text-align: center;">ASI Eksklusif</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                    <th colspan="3" style="text-align: center;">Vaksinasi PCV</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                    <th colspan="3" style="text-align: center;">Balita Gizi Buruk (Underweight)</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'kepadatan')
                    <th style="text-align: center;" rowspan="2">Kepadatan Penduduk (Jiwa/km²)</th>
                    @endif
                </tr>
                <tr>
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran (Surviving Infant)</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran (Surviving Infant)</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($dataLaporan as $index => $row)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $row['kecamatan'] }}</td>
                        @if($tingkatLaporan === 'puskesmas')
                        <td>{{ $row['puskesmas']->nama_puskesmas }}</td>
                        @endif
                        
                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                        <td style="text-align: right;">{{ number_format($row['imunisasi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['imunisasi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['imunisasi']['persentase'], 1, ',', '') }}%</td>
                        @endif
                        
                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                        <td style="text-align: right;">{{ number_format($row['asi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['asi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['asi']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                        <td style="text-align: right;">{{ number_format($row['pcv']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['pcv']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['pcv']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                        <td style="text-align: right;">{{ number_format($row['gizi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['gizi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['gizi']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'kepadatan')
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['kepadatan']['persentase'], 0, ',', '.') }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $jenisFaktor === 'semua' ? ($tingkatLaporan === 'puskesmas' ? 16 : 15) : ($tingkatLaporan === 'puskesmas' ? 6 : 5) }}" style="text-align: center; padding: 2rem;">Belum ada data faktor risiko untuk tahun ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
@endpush

<div class="admin-card" style="margin-top: 2rem; padding: 0;">
{{-- Container 2: Faktor Risiko --}}
    <div class="chart-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-chart-line" style="color: #5B6ABF; margin-right: 8px;"></i>Grafik Sebaran Faktor Risiko Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1.5rem;">Visualisasi data sebaran faktor risiko pneumonia pada balita di Kabupaten Jember</p>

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
                        <div class="layer-risiko-option active" data-layer="risiko_incidence" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: var(--primary-50); border-left: 3px solid var(--primary-500);">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoIncidence" value="risiko_incidence" checked style="accent-color: var(--primary-500);">
                            <label for="layerRisikoIncidence" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Incidence Rate</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_imunisasi" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoImunisasi" value="risiko_imunisasi" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoImunisasi" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Imunisasi Dasar Lengkap</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_pcv" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoPcv" value="risiko_pcv" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoPcv" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Vaksinasi PCV</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_asi" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoAsi" value="risiko_asi" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoAsi" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Pemberian ASI Eksklusif</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_gizi" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoGizi" value="risiko_gizi" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoGizi" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Balita Gizi Buruk (Underweight)</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_kepadatan" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoKepadatan" value="risiko_kepadatan" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoKepadatan" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kepadatan Penduduk</label>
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

@endsection
