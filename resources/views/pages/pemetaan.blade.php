@extends('layouts.app')

@section('title', 'Pemetaan - SIG Pneumonia pada Balita')

@section('content')
    {{-- Page Header --}}
    <div class="page-header">
        <h1><i class="fas fa-map-marked-alt"></i> Pemetaan Kasus Pneumonia</h1>
        <p>Peta sebaran kasus pneumonia balita per kecamatan di Kabupaten Jember</p>
    </div>

    {{-- ===== PETA 1: Jumlah Kasus Pneumonia ===== --}}
    <div class="map-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-viruses" style="color: #e74c3c; margin-right: 8px;"></i>Peta Sebaran Kasus Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1rem;">Wilayah berdasarkan total kasus, dominasi gender, dan kelompok usia per kecamatan</p>
                
                {{-- Filter Peta Kasus --}}
                <form action="{{ route('pemetaan') }}" method="GET" class="map-filter-form">
                    @foreach(request()->except(['bulan_kasus', 'tahun_kasus']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                        <div>
                            <label for="filterBulanKasus" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Bulan</label>
                            <select id="filterBulanKasus" name="bulan_kasus" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                                <option value="">Semua Bulan</option>
                                <option value="1" {{ ($bulanKasus == '1') ? 'selected' : '' }}>Januari</option>
                                <option value="2" {{ ($bulanKasus == '2') ? 'selected' : '' }}>Februari</option>
                                <option value="3" {{ ($bulanKasus == '3') ? 'selected' : '' }}>Maret</option>
                                <option value="4" {{ ($bulanKasus == '4') ? 'selected' : '' }}>April</option>
                                <option value="5" {{ ($bulanKasus == '5') ? 'selected' : '' }}>Mei</option>
                                <option value="6" {{ ($bulanKasus == '6') ? 'selected' : '' }}>Juni</option>
                                <option value="7" {{ ($bulanKasus == '7') ? 'selected' : '' }}>Juli</option>
                                <option value="8" {{ ($bulanKasus == '8') ? 'selected' : '' }}>Agustus</option>
                                <option value="9" {{ ($bulanKasus == '9') ? 'selected' : '' }}>September</option>
                                <option value="10" {{ ($bulanKasus == '10') ? 'selected' : '' }}>Oktober</option>
                                <option value="11" {{ ($bulanKasus == '11') ? 'selected' : '' }}>November</option>
                                <option value="12" {{ ($bulanKasus == '12') ? 'selected' : '' }}>Desember</option>
                            </select>
                        </div>
                        <div>
                            <label for="filterTahunKasus" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                            <select id="filterTahunKasus" name="tahun_kasus" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                                <option value="">Semua Tahun</option>
                                @foreach($tahunList as $t)
                                    <option value="{{ $t }}" {{ ($tahunKasus == $t) ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button type="submit" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                            <a href="{{ route('pemetaan') }}" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</a>
                        </div>
                    </div>
                </form>

                <div class="map-wrapper">
                    {{-- Sidebar Layer --}}
                    <aside class="map-sidebar">
                        <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Layer Peta Kasus</h3>
                        <div class="layer-kasus-option active" data-layer="total_kasus" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: var(--primary-50); border-left: 3px solid var(--primary-500);">
                            <input type="radio" name="layerKasus" id="layerTotalKasus" value="total_kasus" checked style="accent-color: var(--primary-500);">
                            <label for="layerTotalKasus" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer;">Total Kasus Pneumonia</label>
                        </div>
                        <div class="layer-kasus-option" data-layer="gender" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerKasus" id="layerGender" value="gender" style="accent-color: var(--primary-500);">
                            <label for="layerGender" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer;">Jenis Kelamin (L / P)</label>
                        </div>
                        <div class="layer-kasus-option" data-layer="usia" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerKasus" id="layerUsia" value="usia" style="accent-color: var(--primary-500);">
                            <label for="layerUsia" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer;">Rentang Usia</label>
                        </div>
                    </aside>

                    {{-- Map Container --}}
                    <div class="map-container" style="border-radius: 10px; overflow: hidden; border: 1px solid var(--gray-200);">
                        <div id="mapKasus" style="height: 600px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PETA 2: Cakupan Penemuan Pneumonia ===== --}}
    <div class="map-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-search-location" style="color: #5B6ABF; margin-right: 8px;"></i>Peta Cakupan Penemuan Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1rem;">Wilayah berdasarkan standar indikator cakupan penemuan pneumonia</p>
                
                {{-- Filter Peta Cakupan (Hanya per Tahun) --}}
                <form action="{{ route('pemetaan') }}" method="GET" class="map-filter-form">
                    @foreach(request()->except(['tahun_cakupan']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                        <div>
                            <label for="filterTahunCakupan" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                            <select id="filterTahunCakupan" name="tahun_cakupan" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                                @foreach($tahunList as $t)
                                    <option value="{{ $t }}" {{ ($tahunCakupan == $t) ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button type="submit" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                            <a href="{{ route('pemetaan') }}" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</a>
                        </div>
                    </div>
                </form>

                <div class="map-container" style="border-radius: 10px; overflow: hidden; border: 1px solid var(--gray-200);">
                    <div id="mapCakupan" style="height: 450px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PETA 3: Indikator Kesehatan Lainnya ===== --}}
    <div class="map-page">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-map-marked-alt" style="color: #5B6ABF; margin-right: 8px;"></i>Peta Sebaran Faktor Risiko Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1rem;">Wilayah berdasarkan indikator pendukung lainnya per kecamatan</p>
                
                {{-- Filter Peta 3 --}}
                <form action="{{ route('pemetaan') }}" method="GET" class="map-filter-form">
                    @foreach(request()->except(['tahun_faktor']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                        <div>
                            <label for="filterTahunIndikator" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                            <select id="filterTahunIndikator" name="tahun_faktor" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                                <option value="">Semua Tahun</option>
                                @foreach($tahunList as $t)
                                    <option value="{{ $t }}" {{ ($tahunFaktor == $t) ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button type="submit" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                            <a href="{{ route('pemetaan') }}" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</a>
                        </div>
                    </div>
                </form>

            <div class="map-wrapper">
                {{-- Sidebar --}}
                <aside class="map-sidebar">
                    <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Layer Peta</h3>
                    <div class="layer-option active" data-layer="incidence">
                        <input type="radio" name="layer" id="layerIncidence" value="incidence" checked>
                        <label for="layerIncidence">Incidence Rate</label>
                    </div>
                    <div class="layer-option" data-layer="imunisasi">
                        <input type="radio" name="layer" id="layerImunisasi" value="imunisasi">
                        <label for="layerImunisasi">Imunisasi Dasar Lengkap</label>
                    </div>
                    <div class="layer-option" data-layer="pcv">
                        <input type="radio" name="layer" id="layerPCV" value="pcv">
                        <label for="layerPCV">Vaksinasi PCV</label>
                    </div>
                    <div class="layer-option" data-layer="asi">
                        <input type="radio" name="layer" id="layerASI" value="asi">
                        <label for="layerASI">Pemberian ASI Eksklusif</label>
                    </div>
                    <div class="layer-option" data-layer="gizi_buruk">
                        <input type="radio" name="layer" id="layerGiziBuruk" value="gizi_buruk">
                        <label for="layerGiziBuruk">Balita Gizi Buruk (Underweight)</label>
                    </div>
                    <div class="layer-option" data-layer="kepadatan">
                        <input type="radio" name="layer" id="layerKepadatan" value="kepadatan">
                        <label for="layerKepadatan">Kepadatan Penduduk</label>
                    </div>
                </aside>

                {{-- Map Container --}}
                <div class="map-container">
                    <div id="map"></div>
                </div>
            </div>
            </div>
        </div>
    </div>
    {{-- ===== PETA 4: Prioritas Intervensi ===== --}}
    <div class="map-page" style="margin-top: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-exclamation-triangle" style="color: #e74c3c; margin-right: 8px;"></i>Peta Prioritas Intervensi
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1rem;">Wilayah berdasarkan tingkat prioritas intervensi penanganan pneumonia pada balita</p>
                
                {{-- Filter Peta 4 --}}
                <form action="{{ route('pemetaan') }}" method="GET" class="map-filter-form">
                    @foreach(request()->except(['tahun_prioritas']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                        <div>
                            <label for="filterTahunPrioritas" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                            <select id="filterTahunPrioritas" name="tahun_prioritas" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                                <option value="">Semua Tahun</option>
                                @foreach($tahunList as $t)
                                    <option value="{{ $t }}" {{ ($tahunPrioritas == $t) ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button type="submit" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                            <a href="{{ route('pemetaan') }}" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</a>
                        </div>
                    </div>
                </form>

                <div class="map-container" style="border-radius: 10px; overflow: hidden; border: 1px solid var(--gray-200);">
                    <div id="mapPrioritas" style="height: 450px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
                curK = matrixOne[curK][j] - 1; // Dikembalikan ke versi awal (-1) sesuai instruksi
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

    // ===== PETA 1: Cakupan Penemuan Pneumonia =====
    const mapCakupan = L.map('mapCakupan', {
        center: [-8.1845, 113.6681],
        zoom: 11,
        zoomControl: true,
        scrollWheelZoom: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    }).addTo(mapCakupan);

    // Data cakupan dari controller
    const cakupanData = @json($cakupan ?? []);
    let currentStandarCakupan = {{ $standarCakupan ?? 100 }};
    let cakupanGeojsonData = null;
    let geojsonCakupanLayer = null;

    function getCakupanColor(kecName) {
        const data = cakupanData.find(c => normalizeKecName(c.nama) === normalizeKecName(kecName));
        // Jika belum ada data/input kasus (has_data === false) -> Abu-abu
        if (!data || !data.has_data) return '#cbd5e1';
        return data.memenuhi_standar ? '#2ecc71' : '#e74c3c';
    }

    function renderCakupanMap() {
        if (!cakupanGeojsonData) return;
        if (geojsonCakupanLayer) {
            mapCakupan.removeLayer(geojsonCakupanLayer);
        }
        geojsonCakupanLayer = L.geoJSON(cakupanGeojsonData, {
            style: function(feature) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                return {
                    fillColor: getCakupanColor(kecName),
                    weight: 2,
                    opacity: 1,
                    color: '#000000',
                    fillOpacity: 0.6,
                };
            },
            onEachFeature: function(feature, layer) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                const data = cakupanData.find(c => normalizeKecName(c.nama) === normalizeKecName(kecName));
                const stdVal = (data && data.standar_target !== undefined) ? data.standar_target : currentStandarCakupan;
                
                let statusText = '⚪ Belum ada data';
                let statusColor = '#64748b';
                let nilaiText = '-';

                if (data && data.has_data) {
                    nilaiText = data.nilai + '%';
                    if (data.memenuhi_standar) {
                        statusText = `✅ Memenuhi Standar (≥ ${stdVal}%)`;
                        statusColor = '#16a34a';
                    } else {
                        statusText = `❌ Belum Memenuhi Standar (< ${stdVal}%)`;
                        statusColor = '#dc2626';
                    }
                }

                layer.bindPopup(`
                    <h4>${kecName}</h4>
                    <div class="popup-stat">
                        <span>Cakupan Penemuan</span>
                        <strong>${nilaiText}</strong>
                    </div>
                    <div class="popup-stat">
                        <span>Standar Target</span>
                        <strong>${stdVal}%</strong>
                    </div>
                    <div class="popup-stat">
                        <span>Status Capaian</span>
                        <strong style="color: ${statusColor}">${statusText}</strong>
                    </div>
                `);

                layer.on('mouseover', function() {
                    this.setStyle({ fillOpacity: 0.8, weight: 3, color: '#000000' });
                });
                layer.on('mouseout', function() {
                    this.setStyle({ fillOpacity: 0.6, weight: 2, color: '#000000' });
                });
            }
        }).addTo(mapCakupan);

        updateLegendCakupan();
    }

    fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
        .then(r => { if (!r.ok) throw new Error('GeoJSON not found'); return r.json(); })
        .then(data => {
            cakupanGeojsonData = data;
            renderCakupanMap();
        })
        .catch(err => console.log('GeoJSON Cakupan error:', err.message));

    // Legend for Cakupan map
    const legendCakupan = L.control({ position: 'bottomright' });
    legendCakupan.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        return div;
    };
    legendCakupan.addTo(mapCakupan);

    function updateLegendCakupan() {
        const legendDiv = document.querySelector('#mapCakupan .map-legend');
        if (legendDiv) {
            const stdVal = currentStandarCakupan;
            legendDiv.innerHTML = `
                <div class="map-legend-title">Keterangan Standar (${stdVal}%)</div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#2ecc71"></span>
                    <span>Memenuhi Standar (≥ ${stdVal}%)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#e74c3c"></span>
                    <span>Belum Memenuhi (< ${stdVal}%)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#cbd5e1"></span>
                    <span>Belum ada data</span>
                </div>
                <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                    <span>Lokasi Puskesmas</span>
                </div>
            `;
        }
    }

    // ===== PETA 2: Jumlah Kasus Pneumonia =====
    const mapKasus = L.map('mapKasus', {
        center: [-8.1845, 113.6681],
        zoom: 11,
        zoomControl: true,
        scrollWheelZoom: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    }).addTo(mapKasus);

    const kecamatanData = @json($kecamatan);
    const kecamatanFaktorData = @json($kecamatanFaktor ?? []);
    const kecamatanPrioritasData = @json($kecamatanPrioritas ?? []);
    const puskesmasPrioritasList = @json($puskesmasPrioritasList ?? []);
    let currentKasusLayerType = 'total_kasus';
    let geojsonKasusLayer = null;
    let kasusGeojsonData = null;

    // Legend control for Map 2
    const legendKasus = L.control({ position: 'bottomright' });
    legendKasus.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        div.id = 'legendKasusContent';
        return div;
    };
    legendKasus.addTo(mapKasus);

    // ===== UPDATE KETERANGAN LEGENDA PETA KASUS SESUAI LAYER (Total, Gender, Usia) =====
    function updateKasusLegend(type) {
        const div = document.getElementById('legendKasusContent');
        if (!div) return;

        if (type === 'gender') {
            div.innerHTML = `
                <div class="map-legend-title">Jenis Kelamin</div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#3b82f6"></span>
                    <span>Laki-Laki (Dominan)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#ec4899"></span>
                    <span>Perempuan (Dominan)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#a855f7"></span>
                    <span>Seimbang (Sama Banyak)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#cbd5e1"></span>
                    <span>Belum ada data</span>
                </div>
                <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                    <span>Lokasi Puskesmas</span>
                </div>
            `;
        } else if (type === 'usia') {
            div.innerHTML = `
                <div class="map-legend-title">Rentang Usia</div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#f97316"></span>
                    <span>Usia &lt; 1 Tahun (Bayi)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#14b8a6"></span>
                    <span>Usia 1 - &lt;5 Tahun (Balita)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#8b5cf6"></span>
                    <span>Seimbang (Sama Banyak)</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#cbd5e1"></span>
                    <span>Belum ada data</span>
                </div>
                <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                    <span>Lokasi Puskesmas</span>
                </div>
            `;
        } else {
            const allKasusValues = kecamatanData.map(k => k.kasus || 0);
            const breaks = getJenksBreaks(allKasusValues, 3);
            const b0 = Math.round(breaks[0]).toLocaleString('id-ID');
            const b1 = Math.round(breaks[1]).toLocaleString('id-ID');
            const b2 = Math.round(breaks[2]).toLocaleString('id-ID');
            const b3 = Math.round(breaks[3]).toLocaleString('id-ID');

            div.innerHTML = `
                <div class="map-legend-title">Tingkat Total Kasus (Jenks)</div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#e74c3c"></span>
                    <span>Tinggi (&gt; ${b2} s/d ${b3})</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#f1c40f"></span>
                    <span>Sedang (&gt; ${b1} s/d ${b2})</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#2ecc71"></span>
                    <span>Rendah (${b0} s/d ${b1})</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background:#cbd5e1"></span>
                    <span>Belum ada data / 0</span>
                </div>
                <div class="map-legend-item" style="margin-top: 6px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
                    <span>Lokasi Puskesmas</span>
                </div>
            `;
        }
    }

    // ===== LOGIKA DEDIKASI PEWARNAAN LAYER PETA KASUS (Total, Gender, Usia) =====
    function getColorKasus(kecData, type) {
        if (!kecData || !kecData.has_data) return '#cbd5e1'; // Grey jika belum ada data

        // --- LAYER 2: LOGIKA PEWARNAAN JENIS KELAMIN (Laki-Laki vs Perempuan) ---
        if (type === 'gender') {
            const l = kecData.kasus_l || 0;
            const p = kecData.kasus_p || 0;
            if (l === 0 && p === 0) return '#cbd5e1'; // Abu-abu jika kasus 0
            if (l > p) return '#3b82f6';              // Biru: Laki-Laki Lebih Banyak
            if (p > l) return '#ec4899';              // Pink/Merah Muda: Perempuan Lebih Banyak
            return '#a855f7';                         // Ungu: Jumlah Sama Banyak (Seimbang)
        } 
        // --- LAYER 3: LOGIKA PEWARNAAN RENTANG USIA (<1 Thn Bayi vs 1-5 Thn Balita) ---
        else if (type === 'usia') {
            const bayi = kecData.kasus_bayi || 0;
            const balita = kecData.kasus_balita || 0;
            if (bayi === 0 && balita === 0) return '#cbd5e1'; // Abu-abu jika kasus 0
            if (bayi > balita) return '#f97316';               // Oranye: Usia <1 Tahun (Bayi) Lebih Banyak
            if (balita > bayi) return '#14b8a6';               // Teal: Usia 1-<5 Tahun (Balita) Lebih Banyak
            return '#8b5cf6';                                  // Ungu: Jumlah Sama Banyak (Seimbang)
        } 
        // --- LAYER 1: LOGIKA TOTAL KASUS PNEUMONIA (KLASIFIKASI JENKS NATURAL BREAKS) ---
        else {
            const val = kecData.kasus || 0;
            if (val === 0) return '#cbd5e1';

            const allKasusValues = kecamatanData.map(k => k.kasus || 0);
            const breaks = getJenksBreaks(allKasusValues, 3);

            if (val <= breaks[1]) return '#2ecc71'; // Hijau: Rendah
            if (val <= breaks[2]) return '#f1c40f'; // Kuning: Sedang
            return '#e74c3c';                       // Merah: Tinggi
        }
    }

    // ===== PROSES RENDER LEAFLET GEOJSON LAYER PETA KASUS & POPUP DINAMIS =====
    function renderKasusMap() {
        if (!kasusGeojsonData) return;

        if (geojsonKasusLayer) {
            mapKasus.removeLayer(geojsonKasusLayer);
        }

        geojsonKasusLayer = L.geoJSON(kasusGeojsonData, {
            // Logika Pewarnaan Polygon Kecamatan
            style: function(feature) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                const kecData = kecamatanData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));

                return {
                    fillColor: getColorKasus(kecData, currentKasusLayerType),
                    weight: 2,
                    opacity: 1,
                    color: '#000000',
                    fillOpacity: 0.6,
                };
            },
            // Logika Penyusunan Pop-up Detail Informasi Per Kecamatan
            onEachFeature: function(feature, layer) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                const kecData = kecamatanData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));

                let popupContent = `<h4>${kecName}</h4>`;

                // --- POPUP UNTUK LAYER JENIS KELAMIN ---
                if (currentKasusLayerType === 'gender') {
                    const l = kecData && kecData.has_data ? (kecData.kasus_l || 0) : 0;
                    const p = kecData && kecData.has_data ? (kecData.kasus_p || 0) : 0;
                    let domText = 'Belum Ada Data';
                    if (kecData && kecData.has_data && (l > 0 || p > 0)) {
                        if (l > p) domText = 'Laki-Laki Lebih Banyak';
                        else if (p > l) domText = 'Perempuan Lebih Banyak';
                        else domText = 'Jumlah Sama Banyak';
                    }
                    popupContent += `
                        <div class="popup-stat">
                            <span>Jenis Kelamin</span>
                            <strong>${domText}</strong>
                        </div>
                        <div class="popup-stat">
                            <span>Kasus Laki-Laki</span>
                            <strong>${kecData && kecData.has_data ? l.toLocaleString('id-ID') : '-'}</strong>
                        </div>
                        <div class="popup-stat">
                            <span>Kasus Perempuan</span>
                            <strong>${kecData && kecData.has_data ? p.toLocaleString('id-ID') : '-'}</strong>
                        </div>
                    `;
                } 
                // --- POPUP UNTUK LAYER RENTANG USIA ---
                else if (currentKasusLayerType === 'usia') {
                    const bayi = kecData && kecData.has_data ? (kecData.kasus_bayi || 0) : 0;
                    const balita = kecData && kecData.has_data ? (kecData.kasus_balita || 0) : 0;
                    let domText = 'Belum Ada Data';
                    if (kecData && kecData.has_data && (bayi > 0 || balita > 0)) {
                        if (bayi > balita) domText = 'Usia <1 Tahun (Bayi) Lebih Banyak';
                        else if (balita > bayi) domText = 'Usia 1-<5 Tahun (Balita) Lebih Banyak';
                        else domText = 'Jumlah Sama Banyak';
                    }
                    popupContent += `
                        <div class="popup-stat">
                            <span>Rentang Usia</span>
                            <strong>${domText}</strong>
                        </div>
                        <div class="popup-stat">
                            <span>Usia &lt;1 Tahun (Bayi)</span>
                            <strong>${kecData && kecData.has_data ? bayi.toLocaleString('id-ID') : '-'}</strong>
                        </div>
                        <div class="popup-stat">
                            <span>Usia 1-&lt;5 Tahun (Balita)</span>
                            <strong>${kecData && kecData.has_data ? balita.toLocaleString('id-ID') : '-'}</strong>
                        </div>
                    `;
                } 
                // --- POPUP UNTUK LAYER TOTAL KASUS ---
                else {
                    popupContent += `
                        <div class="popup-stat">
                            <span>Total Kasus Pneumonia&nbsp;</span>
                            <strong>${kecData && kecData.has_data ? kecData.kasus.toLocaleString('id-ID') : 'Belum ada data'}</strong>
                        </div>
                    `;
                }

                layer.bindPopup(popupContent);

                layer.on('mouseover', function() {
                    this.setStyle({ fillOpacity: 0.8, weight: 3, color: '#000000' });
                });
                layer.on('mouseout', function() {
                    this.setStyle({ fillOpacity: 0.6, weight: 2, color: '#000000' });
                });
            }
        }).addTo(mapKasus);

        updateKasusLegend(currentKasusLayerType);
        setTimeout(() => { mapKasus.invalidateSize(); }, 200);
    }

    fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
        .then(response => {
            if (!response.ok) throw new Error('GeoJSON not found');
            return response.json();
        })
        .then(data => {
            kasusGeojsonData = data;
            renderKasusMap();
        })
        .catch(err => console.log('GeoJSON Kasus error:', err.message));

    // Layer switcher logic for Kasus map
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
                currentKasusLayerType = radio.value;
                renderKasusMap();
            }
        });
    });

    // ===== PETA 3: Indikator Faktor Risiko =====
    const map = L.map('map', {
        center: [-8.1845, 113.6681],
        zoom: 11,
        zoomControl: true,
        scrollWheelZoom: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    }).addTo(map);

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
    legendFaktorRisiko.addTo(map);

    function updateFaktorRisikoLegend(type) {
        const div = document.getElementById('legendFaktorRisikoContent');
        if (!div) return;

        let title = 'Incidence Rate (Jenks)';
        let unit = ' per 1.000';
        let valuesArray = kecamatanFaktorData.map(k => k.incidence_rate || 0);

        if (type === 'imunisasi') {
            title = 'Imunisasi Dasar Lengkap (Jenks)';
            unit = '%';
            valuesArray = kecamatanFaktorData.map(k => k.imunisasi || 0);
        } else if (type === 'pcv') {
            title = 'Vaksinasi PCV (Jenks)';
            unit = '%';
            valuesArray = kecamatanFaktorData.map(k => k.pcv || 0);
        } else if (type === 'asi') {
            title = 'Pemberian ASI Eksklusif (Jenks)';
            unit = '%';
            valuesArray = kecamatanFaktorData.map(k => k.asi || 0);
        } else if (type === 'gizi_buruk') {
            title = 'Balita Gizi Buruk (Jenks)';
            unit = '%';
            valuesArray = kecamatanFaktorData.map(k => k.gizi_buruk || 0);
        } else if (type === 'kepadatan') {
            title = 'Kepadatan Penduduk (Jenks)';
            unit = ' jiwa/km²';
            valuesArray = kecamatanFaktorData.map(k => k.kepadatan || 0);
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
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: #0284c7; color: white; font-size: 9px; margin-right: 6px;"><i class="fas fa-hospital"></i></span>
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
            valuesArray = kecamatanFaktorData.map(k => k.imunisasi || 0);
            val = kecData.imunisasi || 0;
        } else if (type === 'pcv') {
            valuesArray = kecamatanFaktorData.map(k => k.pcv || 0);
            val = kecData.pcv || 0;
        } else if (type === 'asi') {
            valuesArray = kecamatanFaktorData.map(k => k.asi || 0);
            val = kecData.asi || 0;
        } else if (type === 'gizi_buruk') {
            valuesArray = kecamatanFaktorData.map(k => k.gizi_buruk || 0);
            val = kecData.gizi_buruk || 0;
        } else if (type === 'kepadatan') {
            valuesArray = kecamatanFaktorData.map(k => k.kepadatan || 0);
            val = kecData.kepadatan || 0;
        } else {
            valuesArray = kecamatanFaktorData.map(k => k.incidence_rate || 0);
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
            map.removeLayer(geojsonFaktorRisikoLayer);
        }

        geojsonFaktorRisikoLayer = L.geoJSON(faktorRisikoGeojsonData, {
            style: function(feature) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                const kecData = kecamatanFaktorData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));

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
                const kecData = kecamatanFaktorData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));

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
                    labelText = 'Persentase Capaian IDL'; // Changed label for clarity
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
                    <h4>${kecName}</h4>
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
        }).addTo(map);

        updateFaktorRisikoLegend(currentLayerType);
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
    document.querySelectorAll('.layer-option').forEach(function(option) {
        option.addEventListener('click', function() {
            document.querySelectorAll('.layer-option').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
                currentLayerType = radio.value;
                renderFaktorRisikoMap();
                if (typeof addPuskesmasMarkersToMap === 'function') {
                    addPuskesmasMarkersToMap(puskesmasLayerGroups.default, 'faktor');
                }
            }
        });
    });
    // ===== PETA 4: Prioritas Intervensi =====
    const mapPrioritas = L.map('mapPrioritas', {
        center: [-8.1845, 113.6681],
        zoom: 11,
        zoomControl: true,
        scrollWheelZoom: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    }).addTo(mapPrioritas);

    // Implementasi pewarnaan prioritas
    function getPrioritasColor(kecData) {
        if (!kecData || !kecData.prioritas) return '#cbd5e1'; 
        const kat = kecData.prioritas.kategori;
        if (kat === 'Tinggi') return '#e74c3c'; // Merah
        if (kat === 'Sedang') return '#f1c40f'; // Kuning
        if (kat === 'Rendah') return '#2ecc71'; // Hijau
        return '#cbd5e1';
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
                        if (typeof kecamatanPrioritasData !== 'undefined') {
                            kecData = kecamatanPrioritasData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));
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
                        if (typeof kecamatanPrioritasData !== 'undefined') {
                            kecData = kecamatanPrioritasData.find(k => normalizeKecName(k.nama) === normalizeKecName(kecName));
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
                            <div class="popup-stat">
                                <span>Status Prioritas</span>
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
                    addPuskesmasMarkersToMap(puskesmasLayerGroups.prioritas, 'prioritas');
                }
            })
            .catch(err => console.log('GeoJSON Prioritas error:', err.message));
    }

    renderPrioritasMap();

    // Legend for Prioritas map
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

    // ===== DATA & MARKER PUSKESMAS =====
    const puskesmasList = @json($puskesmasList ?? []);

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

    const puskesmasLayerGroups = {
        cakupan: typeof mapCakupan !== 'undefined' ? L.layerGroup().addTo(mapCakupan) : null,
        kasus: typeof mapKasus !== 'undefined' ? L.layerGroup().addTo(mapKasus) : null,
        default: typeof map !== 'undefined' ? L.layerGroup().addTo(map) : null,
        prioritas: typeof mapPrioritas !== 'undefined' ? L.layerGroup().addTo(mapPrioritas) : null
    };

    function addPuskesmasMarkersToMap(targetGroup, mapType) {
        if (!targetGroup) return;
        targetGroup.clearLayers();
        
        let listToUse = puskesmasList;
        if (mapType === 'prioritas' && typeof puskesmasPrioritasList !== 'undefined') {
            listToUse = puskesmasPrioritasList;
        } else if (mapType === 'cakupan' && typeof puskesmasCakupanList !== 'undefined') {
            listToUse = puskesmasCakupanList;
        }
        
        if (!listToUse || !listToUse.length) return;
        
        listToUse.forEach(pusk => {
            if (pusk.latitude && pusk.longitude) {
                const marker = L.marker([parseFloat(pusk.latitude), parseFloat(pusk.longitude)], {
                    icon: createPuskesmasIcon()
                });

                let extraContent = '';
                if (pusk.has_kasus_data) {
                    if (mapType === 'cakupan') {
                        // Pop-up khusus Peta 1 (Cakupan Penemuan)
                        const stdVal = pusk.standar_target || currentStandarCakupan;
                        const statusText = pusk.memenuhi_standar ? `Memenuhi Standar (≥ ${stdVal}%)` : `Belum Memenuhi Standar (< ${stdVal}%)`;
                        const statusColor = pusk.memenuhi_standar ? '#059669' : '#dc2626';
                        extraContent = `
                            <div style="font-size: 11px; color: #334155; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Total Kasus:</span> <strong>${(pusk.kasus || 0).toLocaleString('id-ID')}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Target Penemuan:</span> <strong>${(pusk.target || 0).toLocaleString('id-ID')}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Cakupan Penemuan:</span> <strong style="color: #0284c7;">${pusk.cakupan_penemuan}%</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Standar Acuan:</span> <strong>${stdVal}%</strong>
                                </div>
                                <div style="margin-top: 4px; color: ${statusColor}; font-weight: 700;">
                                    ${statusText}
                                </div>
                            </div>
                        `;
                    } else if (mapType === 'kasus') {
                        // Pop-up khusus Peta 2 (Sebaran Kasus Pneumonia per Puskesmas)
                        extraContent = `
                            <div style="font-size: 11px; color: #334155; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px; font-weight: 700; color: #0284c7;">
                                    <span>Total Kasus Pneumonia:</span> <span>${(pusk.kasus || 0).toLocaleString('id-ID')}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Kasus Laki-Laki:</span> <strong>${(pusk.kasus_l || 0).toLocaleString('id-ID')}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Kasus Perempuan:</span> <strong>${(pusk.kasus_p || 0).toLocaleString('id-ID')}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Usia &lt;1 Thn (Bayi):</span> <strong>${(pusk.kasus_bayi || 0).toLocaleString('id-ID')}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Usia 1-&lt;5 Thn (Balita):</span> <strong>${(pusk.kasus_balita || 0).toLocaleString('id-ID')}</strong>
                                </div>
                            </div>
                        `;
                    } else if (mapType === 'faktor') {
                        // Pop-up dinamis mengikuti currentLayerType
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
                    } else if (mapType === 'prioritas' || mapType === 'default') {
                        // Pop-up standar Peta 4
                        extraContent = `
                            <div style="font-size: 11px; color: #334155; margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Total Kasus Pneumonia:</span> <strong style="color: #e74c3c;">${(pusk.kasus || 0).toLocaleString('id-ID')}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Incidence Rate:</span> <strong>${pusk.incidence_rate != null ? Number(pusk.incidence_rate).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) : '-'}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Imunisasi Lengkap:</span> <strong>${pusk.imunisasi != null ? Number(pusk.imunisasi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Vaksinasi PCV:</span> <strong>${pusk.pcv != null ? Number(pusk.pcv).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>ASI Eksklusif:</span> <strong>${pusk.asi != null ? Number(pusk.asi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Gizi Buruk:</span> <strong>${pusk.gizi_buruk != null ? Number(pusk.gizi_buruk).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%' : '-'}</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span>Kepadatan Penduduk:</span> <strong>${pusk.kepadatan != null ? Math.round(pusk.kepadatan).toLocaleString('id-ID') + ' jiwa/km²' : '-'}</strong>
                                </div>
                            </div>
                        `;
                    }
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
                            <i class="fas fa-hospital" style="color: #0284c7;"></i> Puskesmas ${pusk.nama_puskesmas}
                        </h4>
                        <div style="font-size: 11px; color: #475569; margin-bottom: 4px;">
                            <strong>Kecamatan:</strong> ${pusk.kecamatan}
                        </div>
                        ${extraContent}
                    </div>
                `);

                targetGroup.addLayer(marker);
            }
        });
    }

    // Render Marker Puskesmas Pertama Kali
    addPuskesmasMarkersToMap(puskesmasLayerGroups.cakupan, 'cakupan');
    addPuskesmasMarkersToMap(puskesmasLayerGroups.kasus, 'kasus');
    addPuskesmasMarkersToMap(puskesmasLayerGroups.default, 'faktor');
    addPuskesmasMarkersToMap(puskesmasLayerGroups.prioritas, 'prioritas');

    // ===== AJAX REAL-TIME FILTER LOGIC TERPISAH (TANPA REFRESH HALAMAN) =====
    document.querySelectorAll('.map-filter-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Identifikasi peta mana yang memicu filter
            const hasTahunKasus = this.querySelector('select[name="tahun_kasus"]') !== null;
            const hasTahunCakupan = this.querySelector('select[name="tahun_cakupan"]') !== null;
            const hasTahunFaktor = this.querySelector('select[name="tahun_faktor"]') !== null;
            const hasTahunPrioritas = this.querySelector('select[name="tahun_prioritas"]') !== null;

            const bulanSelect = this.querySelector('select[name="bulan_kasus"]');
            const tahunSelect = this.querySelector('select[name="tahun_cakupan"], select[name="tahun_kasus"], select[name="tahun_faktor"], select[name="tahun_prioritas"]');

            const bulan = bulanSelect ? bulanSelect.value : '';
            const tahun = tahunSelect ? tahunSelect.value : '';

            // Feedback Visual Tombol Loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const origHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 4px;"></i> Memuat...';
            }

            const params = new URLSearchParams();
            if (tahun) params.append('tahun', tahun);
            if (bulan) params.append('bulan', bulan);

            fetch(`{{ route('pemetaan.api_filter') }}?${params.toString()}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(res => {
                    if (res.status === 'success') {
                        
                        // Update HANYA peta yang filternya ditekan
                        if (hasTahunCakupan) {
                            if (res.standar_target !== undefined) {
                                currentStandarCakupan = res.standar_target;
                            }
                            cakupanData.length = 0;
                            res.cakupan.forEach(c => cakupanData.push(c));
                            if (typeof renderCakupanMap === 'function') renderCakupanMap();
                            addPuskesmasMarkersToMap(puskesmasLayerGroups.cakupan, 'cakupan');
                        }

                        if (hasTahunKasus) {
                            kecamatanData.length = 0;
                            res.kecamatan.forEach(k => kecamatanData.push(k));
                            
                            puskesmasList.length = 0;
                            res.puskesmasList.forEach(p => puskesmasList.push(p));

                            if (typeof renderKasusMap === 'function') renderKasusMap();
                            addPuskesmasMarkersToMap(puskesmasLayerGroups.kasus, 'kasus');
                        }

                        if (hasTahunFaktor) {
                            kecamatanFaktorData.length = 0;
                            res.kecamatan.forEach(k => kecamatanFaktorData.push(k));
                            
                            // Also update puskesmas list for markers
                            puskesmasList.length = 0;
                            res.puskesmasList.forEach(p => puskesmasList.push(p));

                            if (typeof renderFaktorRisikoMap === 'function') renderFaktorRisikoMap();
                            
                            
                            addPuskesmasMarkersToMap(puskesmasLayerGroups.default, 'faktor');
                            
                        }

                        if (hasTahunPrioritas) {
                            kecamatanPrioritasData.length = 0;
                            res.kecamatan.forEach(k => kecamatanPrioritasData.push(k));
                            
                            puskesmasPrioritasList.length = 0;
                            res.puskesmasList.forEach(p => puskesmasPrioritasList.push(p));

                            if (typeof renderPrioritasMap === 'function') renderPrioritasMap();
                            addPuskesmasMarkersToMap(puskesmasLayerGroups.prioritas, 'prioritas');
                        }

                    }
                })
                .catch(err => console.error('Filter AJAX error:', err))
                .finally(() => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = origHtml;
                    }
                });
        });
    });

    // AJAX Reset Handler
    document.querySelectorAll('.map-filter-form a').forEach(resetLink => {
        resetLink.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            if (!form) return;

            form.querySelectorAll('select').forEach(select => {
                const emptyOption = select.querySelector('option[value=""]');
                if (emptyOption) {
                    select.value = '';
                } else if (select.options.length > 0) {
                    select.selectedIndex = 0;
                }
            });

            form.dispatchEvent(new Event('submit', { cancelable: true }));
        });
    });

</script>
@endpush
