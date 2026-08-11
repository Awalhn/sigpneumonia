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
                    <div class="map-container" style="border-radius: 10px; border: 1px solid var(--gray-200); padding: 1.5rem; background: #f8fafc; min-height: 500px; position: relative;">
                        
                        {{-- Select Agregasi Puskesmas/Kecamatan --}}
                        <div id="filterAgregasiContainer1" style="display: none; position: absolute; top: 0.5rem; left: 0; width: 100%; padding-right: 1.5rem; z-index: 10; pointer-events: none;">
                            <div style="display: flex; justify-content: flex-end; width: 100%; pointer-events: auto;">
                                <select id="selectAgregasi1" style="width: 200px; padding: 0.5rem 1rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; cursor: pointer; background-color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                                    <option value="puskesmas">Puskesmas</option>
                                    <option value="kecamatan">Kecamatan</option>
                                </select>
                            </div>
                        </div>

                        {{-- Wrapper Chart 1 (Tren Kasus Bulanan) --}}
                        <div id="wrapperTren" style="position: relative; height: 450px; width: 100%; margin-top: 1.5rem;">
                            <canvas id="chartTrenCakupan"></canvas>
                        </div>

                        {{-- Wrapper Chart 2 (Cakupan per Puskesmas) --}}
                        <div id="wrapperCakupan" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
                            {{-- Min-width besar agar 50 puskesmas tidak sempit --}}
                            <div style="min-width: 2000px; height: 100%;">
                                <canvas id="chartCakupanPuskesmas"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 3 (Gender per Puskesmas) --}}
                        <div id="wrapperGender" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
                            <div style="min-width: 2500px; height: 100%;">
                                <canvas id="chartGenderPuskesmas"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 4 (Gender per Bulan) --}}
                        <div id="wrapperGenderBulanan" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
                            <div style="min-width: 1000px; height: 100%;">
                                <canvas id="chartGenderBulanan"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 5 (Kelompok Umur - Pie Chart) --}}
                        <div id="wrapperUmur" style="position: relative; height: 460px; width: 100%; display: none; padding-bottom: 10px; justify-content: center; align-items: center; margin-top: 1.5rem;">
                            <div style="width: 100%; max-width: 450px; height: 100%;">
                                <canvas id="chartUmur"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 6 (Kematian per Bulan) --}}
                        <div id="wrapperKematian" style="position: relative; height: 460px; width: 100%; overflow-x: auto; display: none; padding-bottom: 10px; margin-top: 1.5rem;">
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
    {{-- Container 3: Daerah Prioritas Intervensi --}}
    <div class="chart-page" style="margin-bottom: 2rem;">
        <div class="container">
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid var(--gray-200);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                    <i class="fas fa-map-marked-alt" style="color: #059669; margin-right: 8px;"></i>Peringkat Daerah Prioritas Intervensi
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1.5rem;">Visualisasi ranking kecamatan berdasarkan skoring akumulatif dari ke-6 faktor risiko.</p>

                {{-- Filter --}}
                <div class="filter-form" style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: flex-end;">
                    <div>
                        <label for="filterTahunPrioritas" style="font-size: 0.8rem; font-weight: 600; color: var(--gray-600); display: block; margin-bottom: 0.25rem;">Periode Tahun</label>
                        <select class="filter-select" name="tahun_prioritas" id="filterTahunPrioritas" style="padding: 0.4rem 2rem 0.4rem 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 0.85rem; outline: none; background: white;">
                            @foreach($tahunTersedia as $t)
                                <option value="{{ $t }}" {{ $tahunAktif == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" id="btnFilterPrioritas" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: none; background: var(--primary-500); color: white; cursor: pointer; transition: 0.2s;"><i class="fas fa-filter" style="margin-right: 4px;"></i> Filter</button>
                        <button type="button" id="btnResetPrioritas" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 6px; border: 1px solid var(--gray-300); background: white; color: var(--gray-700); cursor: pointer; display: inline-flex; align-items: center; transition: 0.2s;"><i class="fas fa-undo" style="margin-right: 4px;"></i> Reset</button>
                    </div>
                </div>

                <div class="map-wrapper">
                    {{-- Sidebar Layer --}}
                    <aside class="map-sidebar">
                        <h3 class="map-sidebar-title"><i class="fas fa-layer-group"></i> Jenis Grafik</h3>
                        
                        <div class="layer-prioritas-option active" data-layer="prioritas_donut" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s; background: var(--primary-50); border-left: 3px solid var(--primary-500);">
                            <input type="radio" name="layerPrioritas" id="layerPrioritasDonut" value="prioritas_donut" checked style="accent-color: var(--primary-500);">
                            <label for="layerPrioritasDonut" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Ringkasan Kategori Prioritas</label>
                        </div>
                        
                        <div class="layer-prioritas-option" data-layer="prioritas_bar" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 8px; cursor: pointer; margin-bottom: 0.25rem; transition: background 0.2s;">
                            <input type="radio" name="layerPrioritas" id="layerPrioritasBar" value="prioritas_bar" style="accent-color: var(--primary-500);">
                            <label for="layerPrioritasBar" style="font-size: 0.875rem; font-weight: 500; color: var(--gray-700); cursor: pointer; width: 100%;">Rincian Skor Wilayah (Ranking)</label>
                        </div>
                    </aside>

                    {{-- Chart Container --}}
                    <div class="map-container" style="border-radius: 10px; border: 1px solid var(--gray-200); padding: 1.5rem; background: #f8fafc; min-height: 550px; display: flex; flex-direction: column; justify-content: flex-start; align-items: center; position: relative;">
                        
                        {{-- Wrapper Chart 1 (Pie) --}}
                        <div id="wrapperPrioritasDonut" style="position: relative; height: 500px; width: 100%; display: flex; justify-content: center; align-items: center; padding-bottom: 10px;">
                            <div style="width: 100%; max-width: 450px; height: 100%;">
                                <canvas id="chartPrioritasDonut"></canvas>
                            </div>
                        </div>

                        {{-- Wrapper Chart 2 (Stacked Bar) --}}
                        <div id="wrapperPrioritasBar" style="position: relative; height: 600px; width: 100%; display: none; overflow-y: auto; overflow-x: hidden; padding-bottom: 10px;">
                            {{-- Min-height dibuat cukup besar agar setiap kecamatan terlihat --}}
                            <div style="min-height: 800px; width: 100%;">
                                <canvas id="chartPrioritasBar"></canvas>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
    Chart.register(ChartDataLabels);
    Chart.defaults.set('plugins.datalabels', {
        display: false
    });

    let masterDataGrafik = @json($dataGrafik);
    let masterDataRisiko = @json($dataGrafik);
    const tahunAktifDefault = '{{ $tahunAktif }}';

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

    // Chart 1: Tren Kasus Bulanan
    const ctxTren = document.getElementById('chartTrenCakupan').getContext('2d');
    let chartTrenInstance = new Chart(ctxTren, {
        type: 'line',
        data: {
            labels: masterDataGrafik.tren_cakupan.labels,
            datasets: [{
                label: 'Total Kasus Bulanan',
                data: masterDataGrafik.tren_cakupan.values,
                borderColor: '#5B6ABF',
                backgroundColor: '#5B6ABF',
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
            labels: masterDataGrafik.cakupan_puskesmas.labels,
            datasets: [
                {
                    label: 'Cakupan (%)',
                    data: masterDataGrafik.cakupan_puskesmas.values,
                    borderColor: '#3b82f6', // Biru
                    backgroundColor: '#3b82f6',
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
                    data: getTargetArray(masterDataGrafik.cakupan_puskesmas.labels.length, masterDataGrafik.cakupan_puskesmas.standar),
                    borderColor: '#f97316', // Oranye/Merah
                    backgroundColor: '#f97316',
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
            labels: masterDataGrafik.kasus_gender.labels,
            datasets: [
                {
                    label: 'L',
                    data: masterDataGrafik.kasus_gender.values_l,
                    backgroundColor: '#3b82f6', // Biru untuk Laki-laki
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'P',
                    data: masterDataGrafik.kasus_gender.values_p,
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
            labels: masterDataGrafik.tren_gender_bulanan.labels,
            datasets: [
                {
                    label: 'L',
                    data: masterDataGrafik.tren_gender_bulanan.values_l,
                    backgroundColor: '#3b82f6', // Biru untuk Laki-laki
                    borderColor: 'transparent',
                    borderWidth: 0,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'P',
                    data: masterDataGrafik.tren_gender_bulanan.values_p,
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
            labels: masterDataGrafik.kasus_umur.labels,
            datasets: [
                {
                    data: masterDataGrafik.kasus_umur.values,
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
            labels: masterDataGrafik.tren_kematian.labels,
            datasets: [
                {
                    label: 'Jumlah Kematian',
                    data: masterDataGrafik.tren_kematian.values,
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


    // Handle AJAX Filter Kasus & Cakupan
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
                    masterDataGrafik = res.data; // Update master data

                    // Update Chart 1
                    chartTrenInstance.data.datasets[0].data = masterDataGrafik.tren_cakupan.values;
                    chartTrenInstance.update();

                    // Update Chart 4
                    chartGenderBulananInstance.data.labels = masterDataGrafik.tren_gender_bulanan.labels;
                    chartGenderBulananInstance.data.datasets[0].data = masterDataGrafik.tren_gender_bulanan.values_l;
                    chartGenderBulananInstance.data.datasets[1].data = masterDataGrafik.tren_gender_bulanan.values_p;
                    chartGenderBulananInstance.update();

                    // Update Chart 5
                    chartUmurInstance.data.labels = masterDataGrafik.kasus_umur.labels;
                    chartUmurInstance.data.datasets[0].data = masterDataGrafik.kasus_umur.values;
                    chartUmurInstance.update();

                    // Update Chart 6
                    chartKematianInstance.data.labels = masterDataGrafik.tren_kematian.labels;
                    chartKematianInstance.data.datasets[0].data = masterDataGrafik.tren_kematian.values;
                    chartKematianInstance.update();

                    // Update Puskesmas/Kecamatan dependent charts with current dropdown selection
                    applyAgregasiFilter();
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

    document.getElementById('btnResetGrafik').addEventListener('click', function() {
        document.getElementById('filterTahunGrafik').value = tahunAktifDefault;
        document.getElementById('btnFilterGrafik').click();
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
                const filterContainer1 = document.getElementById('filterAgregasiContainer1');
                
                // Hide filter container by default
                filterContainer1.style.display = 'none';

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
                    filterContainer1.style.display = 'block';
                    chartCakupanInstance.reset();
                    chartCakupanInstance.resize();
                    chartCakupanInstance.update();
                } else if (radio.value === 'tren_gender') {
                    wrapperTren.style.display = 'none';
                    wrapperCakupan.style.display = 'none';
                    wrapperGender.style.display = 'block';
                    wrapperGenderBulanan.style.display = 'none';
                    wrapperUmur.style.display = 'none';
                    wrapperKematian.style.display = 'none';
                    filterContainer1.style.display = 'block';
                    chartGenderInstance.reset();
                    chartGenderInstance.resize();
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

    // Agregasi Filter Logic (Dropdown)
    function applyAgregasiFilter() {
        const mode = document.getElementById('selectAgregasi1').value; // 'puskesmas' or 'kecamatan'
        
        // 1. Chart Cakupan
        const cakupanData = mode === 'kecamatan' ? masterDataGrafik.cakupan_kecamatan : masterDataGrafik.cakupan_puskesmas;
        if (cakupanData) {
            chartCakupanInstance.data.labels = cakupanData.labels;
            chartCakupanInstance.data.datasets[0].data = cakupanData.values;
            chartCakupanInstance.data.datasets[1].data = getTargetArray(cakupanData.labels.length, cakupanData.standar);
            chartCakupanInstance.update();
        }

        // 2. Chart Gender per Lokasi
        const genderData = mode === 'kecamatan' ? masterDataGrafik.kasus_gender_kecamatan : masterDataGrafik.kasus_gender;
        if (genderData) {
            chartGenderInstance.data.labels = genderData.labels;
            chartGenderInstance.data.datasets[0].data = genderData.values_l;
            chartGenderInstance.data.datasets[1].data = genderData.values_p;
            chartGenderInstance.update();
        }
    }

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

    document.getElementById('selectAgregasi1').addEventListener('change', function() {
        applyAgregasiFilter();
    });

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

    // --- Container 3: Grafik Prioritas Intervensi ---
    
    // 1. Pie Chart (Ringkasan Prioritas)
    const ctxPrioritasDonut = document.getElementById('chartPrioritasDonut').getContext('2d');
    let chartPrioritasDonutInstance = new Chart(ctxPrioritasDonut, {
        type: 'pie',
        data: {
            labels: ['Tinggi', 'Sedang', 'Rendah'],
            datasets: [{
                data: masterDataGrafik.prioritas_kategori_count,
                backgroundColor: ['#ef4444', '#f59e0b', '#10b981'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    bottom: 20
                }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { 
                        font: { family: 'Poppins', size: 12 },
                        padding: 15,
                        boxWidth: 15
                    }
                },
                datalabels: {
                    display: true,
                    color: '#fff',
                    font: { family: 'Poppins', size: 14, weight: 'bold' },
                    formatter: (value) => {
                        return value > 0 ? value : '';
                    }
                }
            }
        }
    });

    // 2. Stacked Bar Chart (Rincian Skor)
    const ctxPrioritasBar = document.getElementById('chartPrioritasBar').getContext('2d');
    let chartPrioritasBarInstance = new Chart(ctxPrioritasBar, {
        type: 'bar',
        data: {
            labels: masterDataGrafik.prioritas_labels,
            datasets: [
                { label: 'Skor IR', data: masterDataGrafik.prioritas_skor_ir, backgroundColor: '#dc2626' },
                { label: 'Skor Imunisasi', data: masterDataGrafik.prioritas_skor_idl, backgroundColor: '#f97316' },
                { label: 'Skor PCV', data: masterDataGrafik.prioritas_skor_pcv, backgroundColor: '#eab308' },
                { label: 'Skor ASI', data: masterDataGrafik.prioritas_skor_asi, backgroundColor: '#84cc16' },
                { label: 'Skor Gizi', data: masterDataGrafik.prioritas_skor_gizi, backgroundColor: '#06b6d4' },
                { label: 'Skor Kepadatan', data: masterDataGrafik.prioritas_skor_kepadatan, backgroundColor: '#6366f1' }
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
                            total += masterDataGrafik.prioritas_skor_ir[idx];
                            total += masterDataGrafik.prioritas_skor_idl[idx];
                            total += masterDataGrafik.prioritas_skor_pcv[idx];
                            total += masterDataGrafik.prioritas_skor_asi[idx];
                            total += masterDataGrafik.prioritas_skor_gizi[idx];
                            total += masterDataGrafik.prioritas_skor_kepadatan[idx];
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
            this.style.background = 'var(--primary-50)';
            this.style.borderLeft = '3px solid var(--primary-500)';
            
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

    // Handle AJAX Filter Prioritas
    document.getElementById('btnFilterPrioritas').addEventListener('click', function() {
        const tahun = document.getElementById('filterTahunPrioritas').value;
        const btn = this;
        const icon = btn.querySelector('i');
        
        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin';

        fetch(`{{ route('grafik.api_filter') }}?tahun=${tahun}`)
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    masterDataGrafik = res.data; // Update master data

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
            .finally(() => {
                btn.disabled = false;
                icon.className = 'fas fa-filter';
            });
    });

    document.getElementById('btnResetPrioritas').addEventListener('click', function() {
        document.getElementById('filterTahunPrioritas').value = tahunAktifDefault;
        document.getElementById('btnFilterPrioritas').click();
    });

</script>
@endpush
