@extends('layouts.app')

@section('title', 'Grafik - SIG Pneumonia pada Balita')

@section('content')
    {{-- Page Header --}}
    <div class="page-header">
        <h1><i class="fas fa-chart-bar"></i> Grafik Statistik</h1>
        <p>Visualisasi data kasus pneumonia pada balita di Kabupaten Jember</p>
    </div>

    <div class="chart-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-chart-line" style="color: #5B6ABF; margin-right: 8px;"></i>Grafik Kasus dan Cakupan Penemuan Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1.5rem;">Visualisasi tren data kasus pneumonia per bulan di Kabupaten Jember</p>

                {{-- Filter --}}
                <div class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                    <div>
                        <label for="filterTahunGrafik" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Periode Tahun</label>
                        <select class="filter-select" name="tahun" id="filterTahunGrafik" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            @foreach($tahunTersedia as $t)
                                <option value="{{ $t }}" {{ $tahunAktif == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" id="btnFilterGrafik" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" id="btnResetGrafik" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; display: inline-flex; align-items: center; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>

                <div class="map-wrapper">
                    {{-- Sidebar Layer --}}
                    <aside class="map-sidebar">
                        <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Kategori Grafik</h3>
                        <div class="layer-kasus-option active" data-layer="tren_kasus" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: var(--primary-50); border-left: 3px solid var(--primary-500);">
                            <input type="radio" name="layerGrafik" id="layerTrenKasus" value="tren_kasus" checked style="accent-color: var(--primary-500);">
                            <label for="layerTrenKasus" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Tren Kasus Bulanan</label>
                        </div>
                        <div class="layer-kasus-option" data-layer="tren_cakupan" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenCakupan" value="tren_cakupan" style="accent-color: var(--primary-500);">
                            <label for="layerTrenCakupan" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Grafik Penemuan Pneumonia pada Balita</label>
                        </div>
                        <div class="layer-kasus-option" data-layer="tren_gender" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenGender" value="tren_gender" style="accent-color: var(--primary-500);">
                            <label for="layerTrenGender" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kasus Berdasarkan Gender per Lokasi</label>
                        </div>
                        <div class="layer-kasus-option" data-layer="tren_gender_bulanan" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenGenderBulanan" value="tren_gender_bulanan" style="accent-color: var(--primary-500);">
                            <label for="layerTrenGenderBulanan" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kasus Berdasarkan Gender per Bulan</label>
                        </div>
                        <div class="layer-kasus-option" data-layer="tren_umur" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenUmur" value="tren_umur" style="accent-color: var(--primary-500);">
                            <label for="layerTrenUmur" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kasus Berdasarkan Kelompok Umur</label>
                        </div>
                        <div class="layer-kasus-option" data-layer="tren_kematian" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerGrafik" id="layerTrenKematian" value="tren_kematian" style="accent-color: var(--primary-500);">
                            <label for="layerTrenKematian" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Grafik Kematian Pneumonia pada Balita</label>
                        </div>
                    </aside>

                    {{-- Chart Container --}}
                    <div class="map-container" style="border-radius: 10px; border: 1px solid var(--gray-200); padding: 1.5rem; background: #f8fafc; min-height: 500px;">
                        
                        {{-- Wrapper Chart 1 (Tren Kasus Bulanan) --}}
                        <div id="wrapperTren" style="position: relative; height: 450px; width: 100%;">
                            <canvas id="chartTrenCakupan"></canvas>
                        </div>

                        {{-- Wrapper Chart 2 (Cakupan per Puskesmas) --}}
                        <div id="wrapperCakupan" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            {{-- Min-width besar agar 50 puskesmas tidak sempit --}}
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartCakupanPuskesmas"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 3 (Gender per Puskesmas) --}}
                        <div id="wrapperGender" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2500px; height: 100%;">
                                <canvas id="chartGenderPuskesmas"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 4 (Gender per Bulan) --}}
                        <div id="wrapperGenderBulanan" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 1000px; height: 100%;">
                                <canvas id="chartGenderBulanan"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 5 (Kelompok Umur - Pie Chart) --}}
                        <div id="wrapperUmur" style="position: relative; height: 460px; width: 100%; display: none; padding-bottom: 10px; display: flex; justify-content: center; align-items: center;">
                            <div style="width: 100%; max-width: 450px; height: 100%;">
                                <canvas id="chartUmur"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 6 (Kematian per Bulan) --}}
                        <div id="wrapperKematian" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 1000px; height: 100%;">
                                <canvas id="chartKematian"></canvas>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Container 2: Faktor Risiko --}}
    <div class="chart-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-exclamation-triangle" style="color: #f59e0b; margin-right: 8px;"></i>Sebaran Faktor Risiko Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1.5rem;">Visualisasi data sebaran faktor risiko pneumonia pada balita di Kabupaten Jember</p>

                {{-- Filter --}}
                <div class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                    <div>
                        <label for="filterTahunFaktorRisiko" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Periode Tahun</label>
                        <select class="filter-select" name="tahun_risiko" id="filterTahunFaktorRisiko" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            @foreach($tahunTersedia as $t)
                                <option value="{{ $t }}" {{ $tahunAktif == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" id="btnFilterFaktorRisiko" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" id="btnResetFaktorRisiko" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; display: inline-flex; align-items: center; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>

                <div class="map-wrapper">
                    {{-- Sidebar Layer --}}
                    <aside class="map-sidebar">
                        <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Kategori Faktor Risiko</h3>
                        <div class="layer-risiko-option active" data-layer="risiko_asi" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: var(--primary-50); border-left: 3px solid var(--primary-500);">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoAsi" value="risiko_asi" checked style="accent-color: var(--primary-500);">
                            <label for="layerRisikoAsi" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Cakupan ASI Eksklusif</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_gizi" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoGizi" value="risiko_gizi" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoGizi" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Balita Gizi Buruk</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_imunisasi" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoImunisasi" value="risiko_imunisasi" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoImunisasi" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Imunisasi Dasar Lengkap</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_pcv" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoPcv" value="risiko_pcv" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoPcv" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Vaksinasi PCV</label>
                        </div>
                        <div class="layer-risiko-option" data-layer="risiko_kepadatan" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerFaktorRisiko" id="layerRisikoKepadatan" value="risiko_kepadatan" style="accent-color: var(--primary-500);">
                            <label for="layerRisikoKepadatan" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Kepadatan Penduduk</label>
                        </div>
                    </aside>

                    {{-- Chart Container --}}
                    <div class="map-container" style="border-radius: 10px; border: 1px solid var(--gray-200); padding: 1.5rem; background: #f8fafc; min-height: 500px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                        
                        {{-- Wrapper Chart 1 (ASI Eksklusif) --}}
                        <div id="wrapperRisikoAsi" style="position: relative; height: 460px; width: 100%; overflow-x: auto; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoAsi"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 2 (Gizi Buruk) --}}
                        <div id="wrapperRisikoGizi" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoGizi"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 3 (Imunisasi) --}}
                        <div id="wrapperRisikoImunisasi" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoImunisasi"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 4 (Vaksinasi PCV) --}}
                        <div id="wrapperRisikoPcv" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px;">
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartRisikoPcv"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 5 (Kepadatan Penduduk) --}}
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
        },
        layout: {
            padding: {
                top: 25,
                right: 20
            }
        }
    };

    // Chart 1: Tren Kasus Bulanan
    const ctxTren = document.getElementById('chartTrenCakupan').getContext('2d');
    let chartTrenInstance = new Chart(ctxTren, {
        type: 'line',
        data: {
            labels: dataGrafik.tren_cakupan.labels,
            datasets: [{
                label: 'Total Kasus Bulanan',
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
                    ctx.fillStyle = '#000000';

                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            ctx.fillText(data, bar.x, bar.y - 15);
                        });
                    });
                }
            },
            scales: {
                ...sharedOptions.scales,
                y: {
                    ...sharedOptions.scales.y,
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 2: Cakupan Penemuan Pneumonia per Puskesmas
    const ctxCakupan = document.getElementById('chartCakupanPuskesmas').getContext('2d');
    
    // Array untuk garis target yang lurus
    const getTargetArray = (len, val) => Array(len).fill(val);

    let chartCakupanInstance = new Chart(ctxCakupan, {
        type: 'line',
        data: {
            labels: dataGrafik.cakupan_puskesmas.labels,
            datasets: [
                {
                    label: 'Cakupan (%)',
                    data: dataGrafik.cakupan_puskesmas.values,
                    borderColor: '#3b82f6', // Biru
                    backgroundColor: 'transparent',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                },
                {
                    label: 'Target',
                    data: getTargetArray(dataGrafik.cakupan_puskesmas.labels.length, dataGrafik.cakupan_puskesmas.standar),
                    borderColor: '#f97316', // Oranye/Merah
                    backgroundColor: 'transparent',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0,
                    pointRadius: 0, // Sembunyikan titik untuk garis target
                    pointHoverRadius: 0,
                }
            ]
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
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#000000';

                    // Hanya tampilkan angka pada dataset pertama (Cakupan)
                    const dataset = this.data.datasets[0];
                    const meta = chartInstance.getDatasetMeta(0);
                    meta.data.forEach(function(bar, index) {
                        const data = dataset.data[index];
                        // Render format dengan koma untuk desimal misal 101,00%
                        const formattedText = parseFloat(data).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
                        ctx.fillText(formattedText, bar.x, bar.y - 12);
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        maxRotation: 45, // Miringkan label sumbu x agar tidak bertumpuk
                        minRotation: 45,
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 3: Kasus per Gender per Puskesmas
    const ctxGender = document.getElementById('chartGenderPuskesmas').getContext('2d');
    
    let chartGenderInstance = new Chart(ctxGender, {
        type: 'bar',
        data: {
            labels: dataGrafik.kasus_gender.labels,
            datasets: [
                {
                    label: 'L',
                    data: dataGrafik.kasus_gender.values_l,
                    backgroundColor: '#3b82f6', // Biru untuk Laki-laki
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'P',
                    data: dataGrafik.kasus_gender.values_p,
                    backgroundColor: '#ec4899', // Merah Muda untuk Perempuan
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                }
            ]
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
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillStyle = '#000000';

                    // Tampilkan angka pada tiap bar
                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            if(data > 0) { // Hanya tampilkan angka jika > 0 agar tidak terlalu ramai
                                ctx.fillText(data, bar.x, bar.y - 2);
                            }
                        });
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        maxRotation: 45,
                        minRotation: 45,
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)', drawOnChartArea: false } // Hilangkan grid vertikal
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 4: Kasus per Gender per Bulan
    const ctxGenderBulanan = document.getElementById('chartGenderBulanan').getContext('2d');
    
    let chartGenderBulananInstance = new Chart(ctxGenderBulanan, {
        type: 'bar',
        data: {
            labels: dataGrafik.tren_gender_bulanan.labels,
            datasets: [
                {
                    label: 'L',
                    data: dataGrafik.tren_gender_bulanan.values_l,
                    backgroundColor: '#3b82f6', // Biru untuk Laki-laki
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'P',
                    data: dataGrafik.tren_gender_bulanan.values_p,
                    backgroundColor: '#ec4899', // Merah Muda untuk Perempuan
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                }
            ]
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
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillStyle = '#000000';

                    // Tampilkan angka pada tiap bar
                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            if(data > 0) { // Hanya tampilkan angka jika > 0 agar tidak terlalu ramai
                                ctx.fillText(data, bar.x, bar.y - 2);
                            }
                        });
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)', drawOnChartArea: false } // Hilangkan grid vertikal
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    // Chart 5: Kasus Berdasarkan Kelompok Umur (Pie Chart)
    const ctxUmur = document.getElementById('chartUmur').getContext('2d');
    
    let chartUmurInstance = new Chart(ctxUmur, {
        type: 'pie',
        data: {
            labels: dataGrafik.kasus_umur.labels,
            datasets: [
                {
                    data: dataGrafik.kasus_umur.values,
                    backgroundColor: [
                        '#8b5cf6', // Ungu untuk Bayi < 1 Tahun
                        '#10b981'  // Hijau untuk Balita 1 - 5 Tahun
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        font: { family: 'Poppins', size: 12 },
                        color: '#64748b',
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed !== null) {
                                label += context.parsed + ' Kasus';
                            }
                            return label;
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    });

    // Chart 6: Kematian Pneumonia per Bulan (Bar Chart)
    const ctxKematian = document.getElementById('chartKematian').getContext('2d');
    
    let chartKematianInstance = new Chart(ctxKematian, {
        type: 'bar',
        data: {
            labels: dataGrafik.tren_kematian.labels,
            datasets: [
                {
                    label: 'Jumlah Kematian',
                    data: dataGrafik.tren_kematian.values,
                    backgroundColor: '#ef4444', // Merah Kematian
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8
                }
            ]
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
                    let fontString = '10px Poppins';
                    if(Chart.helpers && Chart.helpers.fontString) {
                        fontString = Chart.helpers.fontString(10, 'normal', 'Poppins');
                    }
                    ctx.font = fontString;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillStyle = '#000000';

                    // Tampilkan angka pada tiap bar
                    this.data.datasets.forEach(function(dataset, i) {
                        const meta = chartInstance.getDatasetMeta(i);
                        meta.data.forEach(function(bar, index) {
                            const data = dataset.data[index];
                            if(data > 0) { // Hanya tampilkan angka jika > 0
                                ctx.fillText(data, bar.x, bar.y - 2);
                            }
                        });
                    });
                }
            },
            scales: {
                x: {
                    ticks: { 
                        font: { family: 'Poppins', size: 10 }, 
                        color: '#64748b',
                        autoSkip: false // Paksa semua label ditampilkan
                    },
                    grid: { color: 'rgba(0,0,0,0.04)', drawOnChartArea: false } // Hilangkan grid vertikal
                },
                y: {
                    ticks: { 
                        font: { family: 'Poppins', size: 11 }, 
                        color: '#64748b',
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    beginAtZero: true
                }
            }
        }
    });

    // Handle AJAX Filter
    document.getElementById('btnFilterGrafik').addEventListener('click', function() {
        const tahun = document.getElementById('filterTahunGrafik').value;
        const btn = this;
        const icon = btn.querySelector('i');
        
        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin';

        fetch(`{{ route('grafik.api_filter') }}?tahun=${tahun}`)
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    // Update Chart 1
                    chartTrenInstance.data.datasets[0].data = res.data.tren_cakupan.values;
                    chartTrenInstance.update();

                    // Update Chart 2
                    chartCakupanInstance.data.labels = res.data.cakupan_puskesmas.labels;
                    chartCakupanInstance.data.datasets[0].data = res.data.cakupan_puskesmas.values;
                    chartCakupanInstance.data.datasets[1].data = getTargetArray(res.data.cakupan_puskesmas.labels.length, res.data.cakupan_puskesmas.standar);
                    chartCakupanInstance.update();

                    // Update Chart 3
                    chartGenderInstance.data.labels = res.data.kasus_gender.labels;
                    chartGenderInstance.data.datasets[0].data = res.data.kasus_gender.values_l;
                    chartGenderInstance.data.datasets[1].data = res.data.kasus_gender.values_p;
                    chartGenderInstance.update();

                    // Update Chart 4
                    chartGenderBulananInstance.data.labels = res.data.tren_gender_bulanan.labels;
                    chartGenderBulananInstance.data.datasets[0].data = res.data.tren_gender_bulanan.values_l;
                    chartGenderBulananInstance.data.datasets[1].data = res.data.tren_gender_bulanan.values_p;
                    chartGenderBulananInstance.update();

                    // Update Chart 5
                    chartUmurInstance.data.labels = res.data.kasus_umur.labels;
                    chartUmurInstance.data.datasets[0].data = res.data.kasus_umur.values;
                    chartUmurInstance.update();

                    // Update Chart 6
                    chartKematianInstance.data.labels = res.data.tren_kematian.labels;
                    chartKematianInstance.data.datasets[0].data = res.data.tren_kematian.values;
                    chartKematianInstance.update();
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

    // Handle Reset Button
    document.getElementById('btnResetGrafik').addEventListener('click', function() {
        document.getElementById('filterTahunGrafik').value = tahunAktifDefault;
        document.getElementById('btnFilterGrafik').click();
    });

    // Layer switcher logic for Grafik sidebar
    document.querySelectorAll('.layer-kasus-option').forEach(function(option) {
        option.addEventListener('click', function() {
            document.querySelectorAll('.layer-kasus-option').forEach(o => {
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
                const wrapperTren = document.getElementById('wrapperTren');
                const wrapperCakupan = document.getElementById('wrapperCakupan');
                const wrapperGender = document.getElementById('wrapperGender');
                const wrapperGenderBulanan = document.getElementById('wrapperGenderBulanan');
                const wrapperUmur = document.getElementById('wrapperUmur');
                const wrapperKematian = document.getElementById('wrapperKematian');
                
                if (radio.value === 'tren_kasus') {
                    wrapperTren.style.display = 'block';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    chartTrenInstance.reset();
                    chartTrenInstance.update();
                } else if (radio.value === 'tren_cakupan') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'block';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    chartCakupanInstance.reset();
                    chartCakupanInstance.update();
                } else if (radio.value === 'tren_gender') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'block';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    chartGenderInstance.reset();
                    chartGenderInstance.update();
                } else if (radio.value === 'tren_gender_bulanan') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'block';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    chartGenderBulananInstance.reset();
                    chartGenderBulananInstance.update();
                } else if (radio.value === 'tren_umur') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'flex'; // Pakai flex untuk center pie chart
                    wrapperKematian.style.display = 'none';
                    chartUmurInstance.reset();
                    chartUmurInstance.update();
                } else if (radio.value === 'tren_kematian') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'none';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'block';
                    chartKematianInstance.reset();
                    chartKematianInstance.update();
                }
            }
        });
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
                const wrapperRisikoAsi = document.getElementById('wrapperRisikoAsi');
                const wrapperRisikoGizi = document.getElementById('wrapperRisikoGizi');
                const wrapperRisikoImunisasi = document.getElementById('wrapperRisikoImunisasi');
                const wrapperRisikoPcv = document.getElementById('wrapperRisikoPcv');
                const wrapperRisikoKepadatan = document.getElementById('wrapperRisikoKepadatan');
                
                if (radio.value === 'risiko_asi') {
                    wrapperRisikoAsi.style.display = 'block';
                    wrapperRisikoGizi.style.display = 'none';
                    wrapperRisikoImunisasi.style.display = 'none';
                    wrapperRisikoPcv.style.display = 'none';
                    wrapperRisikoKepadatan.style.display = 'none';
                } else if (radio.value === 'risiko_gizi') {
                    wrapperRisikoAsi.style.display = 'none';
                    wrapperRisikoGizi.style.display = 'block';
                    wrapperRisikoImunisasi.style.display = 'none';
                    wrapperRisikoPcv.style.display = 'none';
                    wrapperRisikoKepadatan.style.display = 'none';
                } else if (radio.value === 'risiko_imunisasi') {
                    wrapperRisikoAsi.style.display = 'none';
                    wrapperRisikoGizi.style.display = 'none';
                    wrapperRisikoImunisasi.style.display = 'block';
                    wrapperRisikoPcv.style.display = 'none';
                    wrapperRisikoKepadatan.style.display = 'none';
                } else if (radio.value === 'risiko_pcv') {
                    wrapperRisikoAsi.style.display = 'none';
                    wrapperRisikoGizi.style.display = 'none';
                    wrapperRisikoImunisasi.style.display = 'none';
                    wrapperRisikoPcv.style.display = 'block';
                    wrapperRisikoKepadatan.style.display = 'none';
                } else if (radio.value === 'risiko_kepadatan') {
                    wrapperRisikoAsi.style.display = 'none';
                    wrapperRisikoGizi.style.display = 'none';
                    wrapperRisikoImunisasi.style.display = 'none';
                    wrapperRisikoPcv.style.display = 'none';
                    wrapperRisikoKepadatan.style.display = 'block';
                }
            }
        });
    });
</script>
@endpush
