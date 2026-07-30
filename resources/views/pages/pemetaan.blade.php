@extends('layouts.app')

@section('title', 'Pemetaan - SIG Pneumonia pada Balita')

@section('content')
    {{-- Page Header --}}
    <div class="page-header">
        <h1><i class="fas fa-map-marked-alt"></i> Pemetaan Kasus Pneumonia</h1>
        <p>Peta sebaran kasus pneumonia balita per kecamatan di Kabupaten Jember</p>
    </div>

    {{-- ===== PETA 1: Cakupan Penemuan Pneumonia ===== --}}
    <div class="map-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-search-location" style="color: #5B6ABF; margin-right: 8px;"></i>Peta Cakupan Penemuan Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1rem;">Wilayah berdasarkan standar indikator cakupan penemuan pneumonia</p>
                
                {{-- Filter Peta 1 --}}
                <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                    <div>
                        <label for="filterBulanCakupan" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Bulan</label>
                        <select id="filterBulanCakupan" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            <option value="">Semua Bulan</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div>
                        <label for="filterTahunCakupan" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                        <select id="filterTahunCakupan" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>

                <div class="map-container" style="border-radius: 10px; overflow: hidden; border: 1px solid var(--gray-200);">
                    <div id="mapCakupan" style="height: 450px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PETA 2: Jumlah Kasus Pneumonia (Standalone) ===== --}}
    <div class="map-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-viruses" style="color: #e74c3c; margin-right: 8px;"></i>Peta Jumlah Kasus Pneumonia pada Balita
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1rem;">Wilayah berdasarkan jumlah kasus pneumonia per kecamatan (Tinggi, Sedang, Rendah)</p>
                
                {{-- Filter Peta 2 --}}
                <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                    <div>
                        <label for="filterBulanKasus" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Bulan</label>
                        <select id="filterBulanKasus" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            <option value="">Semua Bulan</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div>
                        <label for="filterTahunKasus" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                        <select id="filterTahunKasus" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>

                <div class="map-container" style="border-radius: 10px; overflow: hidden; border: 1px solid var(--gray-200);">
                    <div id="mapKasus" style="height: 450px; width: 100%;"></div>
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
                <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                    <div>
                        <label for="filterTahunIndikator" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                        <select id="filterTahunIndikator" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>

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
                        <label for="layerASI">ASI Eksklusif</label>
                    </div>

                    <hr style="margin: 1rem 0; border: none; border-top: 1px solid var(--gray-200);">

                    <h3 class="map-sidebar-title" style="margin-top: 0.5rem;"><i class="fas fa-list-ol"></i> Peringkat Kasus</h3>

                    <div style="max-height: 250px; overflow-y: auto;">
                        @foreach(collect($kecamatan)->sortByDesc('kasus')->take(10) as $index => $kec)
                        <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0.5rem; border-radius: 6px; margin-bottom: 0.25rem; {{ $index < 3 ? 'background: var(--primary-50);' : '' }}">
                            <span style="width: 22px; height: 22px; border-radius: 50%; background: {{ $index < 3 ? 'var(--primary-500)' : 'var(--gray-200)' }}; color: {{ $index < 3 ? 'white' : 'var(--gray-600)' }}; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; flex-shrink: 0;">
                                {{ $loop->iteration }}
                            </span>
                            <span style="font-size: 12px; font-weight: 500; color: var(--gray-700); flex: 1;">{{ $kec['nama'] }}</span>
                            <span style="font-size: 11px; font-weight: 700; color: var(--primary-500);">{{ $kec['kasus'] }}</span>
                        </div>
                        @endforeach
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
                <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                    <div>
                        <label for="filterTahunPrioritas" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Tahun</label>
                        <select id="filterTahunPrioritas" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>

                <div class="map-container" style="border-radius: 10px; overflow: hidden; border: 1px solid var(--gray-200);">
                    <div id="mapPrioritas" style="height: 450px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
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

    function getCakupanColor(kecName) {
        const data = cakupanData.find(c => c.nama.toLowerCase() === kecName.toLowerCase());
        if (!data || !data.has_data) return '#cbd5e1'; // abu-abu netral jika belum ada data
        return data.memenuhi_standar ? '#2ecc71' : '#e74c3c';
    }

    fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
        .then(r => { if (!r.ok) throw new Error('GeoJSON not found'); return r.json(); })
        .then(data => {
            L.geoJSON(data, {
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
                    const data = cakupanData.find(c => c.nama.toLowerCase() === kecName.toLowerCase());
                    const status = data ? (data.memenuhi_standar ? '✅ Memenuhi Standar' : '❌ Tidak Memenuhi Standar') : 'Belum ada data';
                    const nilai = data ? data.nilai + '%' : '-';

                    layer.bindPopup(`
                        <h4>${kecName}</h4>
                        <div class="popup-stat">
                            <span>Cakupan Penemuan</span>
                            <strong>${nilai}</strong>
                        </div>
                        <div class="popup-stat">
                            <span>Status</span>
                            <strong>${status}</strong>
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
        })
        .catch(err => console.log('GeoJSON Cakupan error:', err.message));

    // Legend for Cakupan map
    const legendCakupan = L.control({ position: 'bottomright' });
    legendCakupan.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        div.innerHTML = `
            <div class="map-legend-title">Keterangan</div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#2ecc71"></span>
                <span>Memenuhi Standar</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#e74c3c"></span>
                <span>Tidak Memenuhi Standar</span>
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
        return div;
    };
    legendCakupan.addTo(mapCakupan);

    // ===== PETA 2: Jumlah Kasus Pneumonia (Standalone) =====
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

    function getColorKasus(kecData) {
        if (!kecData || !kecData.has_data) return '#cbd5e1'; // abu-abu netral jika belum ada data
        return kecData.kasus > 300 ? '#e74c3c' :
               kecData.kasus > 100 ? '#f1c40f' :
                                     '#2ecc71';
    }

    fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
        .then(response => {
            if (!response.ok) throw new Error('GeoJSON not found');
            return response.json();
        })
        .then(data => {
            L.geoJSON(data, {
                style: function(feature) {
                    const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                    const kecData = kecamatanData.find(k => k.nama.toLowerCase() === kecName.toLowerCase());

                    return {
                        fillColor: getColorKasus(kecData),
                        weight: 2,
                        opacity: 1,
                        color: '#000000',
                        fillOpacity: 0.6,
                    };
                },
                onEachFeature: function(feature, layer) {
                    const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                    const kecData = kecamatanData.find(k => k.nama.toLowerCase() === kecName.toLowerCase());

                    layer.bindPopup(`
                        <h4>${kecName}</h4>
                        <div class="popup-stat">
                            <span>Jumlah Kasus</span>
                            <strong>${kecData && kecData.has_data ? kecData.kasus.toLocaleString('id-ID') : 'Belum ada data'}</strong>
                        </div>
                    `);

                    layer.on('mouseover', function() {
                        this.setStyle({ fillOpacity: 0.8, weight: 3, color: '#000000' });
                    });
                    layer.on('mouseout', function() {
                        this.setStyle({ fillOpacity: 0.6, weight: 2, color: '#000000' });
                    });
                }
            }).addTo(mapKasus);
        })
        .catch(err => console.log('GeoJSON Kasus error:', err.message));

    // Legend for Kasus map
    const legendKasus = L.control({ position: 'bottomright' });
    legendKasus.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend');
        div.innerHTML = `
            <div class="map-legend-title">Tingkat Kasus</div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#e74c3c"></span>
                <span>Tinggi</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#f1c40f"></span>
                <span>Sedang</span>
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:#2ecc71"></span>
                <span>Rendah</span>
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
        return div;
    };
    legendKasus.addTo(mapKasus);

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

        let title = 'Incidence Rate';
        let item1 = '<span>Tinggi (> 20)</span>';
        let item2 = '<span>Sedang (10 - 20)</span>';
        let item3 = '<span>Rendah (< 10)</span>';

        if (type === 'imunisasi') {
            title = 'Imunisasi Dasar Lengkap';
            item1 = '<span>Tinggi (≥ 95%)</span>';
            item2 = '<span>Sedang (80% - 94%)</span>';
            item3 = '<span>Rendah (< 80%)</span>';
        } else if (type === 'pcv') {
            title = 'Vaksinasi PCV';
            item1 = '<span>Tinggi (≥ 95%)</span>';
            item2 = '<span>Sedang (80% - 94%)</span>';
            item3 = '<span>Rendah (< 80%)</span>';
        } else if (type === 'asi') {
            title = 'ASI Eksklusif';
            item1 = '<span>Tinggi (≥ 80%)</span>';
            item2 = '<span>Sedang (60% - 79%)</span>';
            item3 = '<span>Rendah (< 60%)</span>';
        }

        let c1 = '#e74c3c', c2 = '#f1c40f', c3 = '#2ecc71';
        if (type !== 'incidence') {
            c1 = '#2ecc71'; c2 = '#f1c40f'; c3 = '#e74c3c';
        }

        div.innerHTML = `
            <div class="map-legend-title">${title}</div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:${c1}"></span>
                ${item1}
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:${c2}"></span>
                ${item2}
            </div>
            <div class="map-legend-item">
                <span class="map-legend-color" style="background:${c3}"></span>
                ${item3}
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

    function getFaktorRisikoColor(kecData, type) {
        if (!kecData || !kecData.has_data) return '#cbd5e1';

        if (type === 'incidence') {
            const val = kecData.incidence_rate || 0;
            return val > 20 ? '#e74c3c' : (val >= 10 ? '#f1c40f' : '#2ecc71');
        } else if (type === 'imunisasi') {
            const val = kecData.imunisasi || 0;
            return val >= 95 ? '#2ecc71' : (val >= 80 ? '#f1c40f' : '#e74c3c');
        } else if (type === 'pcv') {
            const val = kecData.pcv || 0;
            return val >= 95 ? '#2ecc71' : (val >= 80 ? '#f1c40f' : '#e74c3c');
        } else if (type === 'asi') {
            const val = kecData.asi || 0;
            return val >= 80 ? '#2ecc71' : (val >= 60 ? '#f1c40f' : '#e74c3c');
        }
        return '#cbd5e1';
    }

    function renderFaktorRisikoMap() {
        if (!faktorRisikoGeojsonData) return;

        if (geojsonFaktorRisikoLayer) {
            map.removeLayer(geojsonFaktorRisikoLayer);
        }

        geojsonFaktorRisikoLayer = L.geoJSON(faktorRisikoGeojsonData, {
            style: function(feature) {
                const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                const kecData = kecamatanData.find(k => k.nama.toLowerCase() === kecName.toLowerCase());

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
                const kecData = kecamatanData.find(k => k.nama.toLowerCase() === kecName.toLowerCase());

                let labelText = 'Incidence Rate';
                let valText = kecData && kecData.has_data ? kecData.incidence_rate : 'Belum ada data';

                if (currentLayerType === 'imunisasi') {
                    labelText = 'Imunisasi Dasar Lengkap';
                    valText = kecData && kecData.has_data && kecData.imunisasi !== undefined ? kecData.imunisasi + '%' : 'Belum ada data';
                } else if (currentLayerType === 'pcv') {
                    labelText = 'Vaksinasi PCV';
                    valText = kecData && kecData.has_data && kecData.pcv !== undefined ? kecData.pcv + '%' : 'Belum ada data';
                } else if (currentLayerType === 'asi') {
                    labelText = 'ASI Eksklusif';
                    valText = kecData && kecData.has_data && kecData.asi !== undefined ? kecData.asi + '%' : 'Belum ada data';
                }

                layer.bindPopup(`
                    <h4>${kecName}</h4>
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

    // Placeholder data for prioritas, you can fetch this from backend later
    // Default color #cbd5e1 if no data
    function getPrioritasColor(kecName) {
        // Dummy logic for now: all grey since no real prioritas data yet
        return '#cbd5e1'; 
    }

    fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
        .then(response => {
            if (!response.ok) throw new Error('GeoJSON not found');
            return response.json();
        })
        .then(data => {
            L.geoJSON(data, {
                style: function(feature) {
                    const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || '';
                    return {
                        fillColor: getPrioritasColor(kecName),
                        weight: 2,
                        opacity: 1,
                        color: '#000000',
                        fillOpacity: 0.6,
                    };
                },
                onEachFeature: function(feature, layer) {
                    const kecName = feature.properties.NAME_3 || feature.properties.name || feature.properties.NAMOBJ || 'Unknown';
                    
                    layer.bindPopup(`
                        <h4>${kecName}</h4>
                        <div class="popup-stat">
                            <span>Status Prioritas</span>
                            <strong>Belum ada data</strong>
                        </div>
                    `);

                    layer.on('mouseover', function() {
                        this.setStyle({ fillOpacity: 0.8, weight: 3, color: '#000000' });
                    });
                    layer.on('mouseout', function() {
                        this.setStyle({ fillOpacity: 0.6, weight: 2, color: '#000000' });
                    });
                }
            }).addTo(mapPrioritas);
        })
        .catch(err => console.log('GeoJSON Prioritas error:', err.message));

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

    function addPuskesmasMarkersToMap(targetMap) {
        if (!puskesmasList || !puskesmasList.length) return;
        
        puskesmasList.forEach(pusk => {
            if (pusk.latitude && pusk.longitude) {
                const marker = L.marker([parseFloat(pusk.latitude), parseFloat(pusk.longitude)], {
                    icon: createPuskesmasIcon()
                }).addTo(targetMap);

                marker.bindPopup(`
                    <div style="font-family: inherit; padding: 4px;">
                        <h4 style="margin: 0 0 6px 0; font-size: 14px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-hospital" style="color: #0284c7;"></i> Puskesmas ${pusk.nama_puskesmas}
                        </h4>
                        <div style="font-size: 12px; color: #475569; margin-bottom: 4px;">
                            <strong>Kecamatan:</strong> ${pusk.kecamatan}
                        </div>
                        <div style="font-size: 11px; color: #94a3b8;">
                            Lat: ${pusk.latitude}, Lng: ${pusk.longitude}
                        </div>
                    </div>
                `);
            }
        });
    }

    // Tampilkan marker Puskesmas di semua peta
    if (typeof mapCakupan !== 'undefined') addPuskesmasMarkersToMap(mapCakupan);
    if (typeof mapKasus !== 'undefined') addPuskesmasMarkersToMap(mapKasus);
    if (typeof map !== 'undefined') addPuskesmasMarkersToMap(map);
    if (typeof mapPrioritas !== 'undefined') addPuskesmasMarkersToMap(mapPrioritas);
</script>
@endpush
