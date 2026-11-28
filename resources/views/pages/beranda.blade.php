@extends('layouts.app')

@section('title', 'Beranda - SIG Pneumonia pada Balita')

@section('content')
    {{-- Hero Section --}}
    <section class="hero-banner" style="position: relative; width: 100%; overflow: hidden;">
        <img src="{{ asset('images/banner.png') }}" alt="Banner SIG Pneumonia" style="width: 100%; height: auto; min-height: 350px; object-fit: cover; display: block;">
        
        {{-- Text Overlay --}}
        {{-- Text Overlay --}}
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; padding-left: clamp(1rem, 8vw, 6rem);">
            <div class="hero-content" style="max-width: clamp(500px, 55vw, 800px); text-align: left;">
                <h1 class="hero-title animate-banner-left" style="font-size: clamp(2.2rem, 3.5vw, 4rem); font-weight: 800; margin-bottom: 1.25rem; line-height: 1.2; text-shadow: 2px 2px 8px rgba(0,0,0,0.4);">
                    Sistem Informasi Geografis<br>Pneumonia pada Balita
                </h1>
                <p class="hero-description animate-banner-left" style="font-size: clamp(1.1rem, 1.5vw, 1.5rem); line-height: 1.6; color: rgba(255,255,255,0.95); text-shadow: 1px 1px 5px rgba(0,0,0,0.5); font-weight: 500;">
                    Sistem Informasi Geografis terpadu untuk memetakan, memantau, 
                    dan mempercepat penanganan kasus pneumonia balita berbasis data 
                    spasial di wilayah Kabupaten Jember
                </p>
            </div>
        </div>
    </section>

    {{-- Menu Utama --}}
@push('styles')
<style>
    /* ===== ANIMASI EFEK MUNCL DARI KIRI PADA TEKS BANNER ===== */
    .animate-banner-left {
        opacity: 0;
        transform: translateX(-90px);
        transition: opacity 1.1s cubic-bezier(0.16, 1, 0.3, 1), transform 1.1s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }
    .hero-title.animate-banner-left {
        transition-delay: 0.15s;
    }
    .hero-description.animate-banner-left {
        transition-delay: 0.38s;
    }
    .animate-banner-left.show-animate {
        opacity: 1;
        transform: translateX(0);
    }

    .custom-card {
        background: #6C7FE8 !important;
        border: none !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05) !important;
        width: 140px !important;
        height: 130px !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease !important;
        padding: 1rem 0.5rem !important;
        text-align: center;
        text-decoration: none;
    }
    .custom-card:hover {
        transform: translateY(-8px) scale(1.03) !important;
        box-shadow: 0 12px 24px rgba(108, 127, 232, 0.4) !important;
        background: #5B6ABF !important;
        cursor: pointer;
    }
    .custom-card .menu-card-icon, .custom-card .stat-icon {
        background: white !important;
        color: #6C7FE8 !important;
        width: 44px !important;
        height: 44px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.25rem !important;
        margin-bottom: 8px !important;
        transition: transform 0.3s ease !important;
    }
    .custom-card:hover .menu-card-icon, .custom-card:hover .stat-icon {
        transform: rotate(10deg) scale(1.1) !important;
        color: #5B6ABF !important;
    }
    .custom-card .menu-card-label, .custom-card .stat-label {
        color: white !important;
        font-weight: 500 !important;
        font-size: 12px !important;
        line-height: 1.3 !important;
    }
    
    /* Elegant Subtle Gradient Button */
    .custom-btn {
        background: linear-gradient(135deg, #7B8DE8 0%, #5B6ABF 100%) !important;
        color: white !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 8px 24px !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        box-shadow: 0 2px 8px rgba(91, 106, 191, 0.25) !important;
        transition: all 0.3s ease !important;
        cursor: pointer;
    }
    .custom-btn:hover {
        background: linear-gradient(135deg, #8A9CF2 0%, #6C7FE8 100%) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 14px rgba(91, 106, 191, 0.35) !important;
    }
    .custom-btn:active {
        transform: translateY(0) !important;
        box-shadow: 0 2px 4px rgba(91, 106, 191, 0.2) !important;
    }
    
    /* Daerah Prioritas Item Style */
    .custom-prioritas-item {
        background: #6C7FE8 !important;
        border-radius: 12px !important;
        padding: 12px 20px !important;
        color: white !important;
        display: flex !important;
        align-items: center !important;
        gap: 16px !important;
        box-shadow: none !important;
        border: none !important;
        transition: transform 0.2s ease !important;
    }
    .custom-prioritas-item:hover {
        transform: translateX(4px) !important;
        background: #5B6ABF !important;
    }
    .custom-prioritas-number {
        background: white !important;
        color: #6C7FE8 !important;
        width: 32px !important;
        height: 32px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-weight: bold !important;
        font-size: 14px !important;
        box-shadow: none !important;
    }

    /* Minimalist Scroll Animation */
    .scroll-hidden {
        opacity: 0 !important;
        transform: translateY(32px) !important;
        transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1) !important;
        will-change: opacity, transform;
    }
    .scroll-visible {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }
    
    /* Scroll Animation (From Left) */
    .scroll-hidden-left {
        opacity: 0;
        transform: translateX(-40px);
        transition: opacity 0.8s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    }
    .scroll-visible-left {
        opacity: 1;
        transform: translateX(0);
    }

    /* Artikel Carousel Slider Styling */
    .artikel-slider-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
        padding: 0.5rem 0.25rem 1rem 0.25rem;
    }
    .artikel-slider-track {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        gap: 1.5rem;
    }
    .artikel-slide {
        flex: 0 0 calc(33.333% - 1rem);
        min-width: 0;
        box-sizing: border-box;
    }
    @media (max-width: 992px) {
        .artikel-slide {
            flex: 0 0 calc(50% - 0.75rem);
        }
    }
    @media (max-width: 640px) {
        .artikel-slide {
            flex: 0 0 100%;
        }
    }
    .slider-nav-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: white;
        border: 1px solid #cbd5e1;
        color: #4f5aa8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        transition: all 0.25s ease;
    }
    .slider-nav-btn:hover {
        background: #5B6ABF;
        color: white;
        border-color: #5B6ABF;
        transform: scale(1.08);
        box-shadow: 0 4px 12px rgba(91, 106, 191, 0.3);
    }
    .slider-nav-btn:active {
        transform: scale(0.95);
    }
    .artikel-slider-dots {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 1.25rem;
    }
    .slider-dot {
        width: 10px;
        height: 10px;
        border-radius: 9999px;
        background: #cbd5e1;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    /* Merged Dashboard Styling (Light / Adaptive Background) */
    .merged-dashboard-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2.25rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .merged-nav-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }
    @media (max-width: 768px) {
        .merged-nav-grid {
            grid-template-columns: 1fr;
        }
    }
    .merged-nav-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.85rem 1rem;
        border-radius: 14px;
        color: #ffffff !important;
        text-decoration: none !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    }
    .merged-nav-card:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.15);
    }
    .merged-nav-card.nav-blue {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }
    .merged-nav-card.nav-purple {
        background: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%);
    }
    .merged-nav-card.nav-cyan {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    }
    .merged-nav-icon {
        font-size: 1.75rem;
        margin-bottom: 0.6rem;
    }
    .merged-nav-title {
        font-size: 1.2rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .merged-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 2rem 0;
    }

    .merged-stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .merged-stat-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
    }
    .merged-stat-subtitle {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0.25rem 0 0 0;
    }
    .merged-filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        padding: 6px 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 0.875rem;
        color: #334155;
    }
    .merged-filter-select {
        background: transparent;
        color: #0f172a;
        border: none;
        outline: none;
        font-weight: 600;
        cursor: pointer;
    }
    .merged-filter-select option {
        background: #ffffff;
        color: #0f172a;
    }

    .merged-stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .merged-stat-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        cursor: default;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.3s ease, background-color 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 105px;
    }
    .merged-stat-card:hover {
        background: #ffffff;
        border-color: #6C7FE8;
        transform: translateY(-5px);
        box-shadow: 0 10px 24px rgba(108, 127, 232, 0.15);
    }
    .merged-stat-card-label {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 0.75rem;
        transition: color 0.3s ease;
    }
    .merged-stat-card:hover .merged-stat-card-label {
        color: #4f5aa8;
    }
    .merged-stat-card-val {
        font-size: 1.85rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.5px;
        transition: color 0.3s ease;
    }
    .merged-stat-card:hover .merged-stat-card-val {
        color: #5B6ABF;
    }

    .merged-prioritas-box {
        background: #f8fafc;
        border-radius: 14px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    .merged-prioritas-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.15rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
    }
    .merged-prioritas-categories {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.25rem;
    }
    .prioritas-cat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .prioritas-cat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .prioritas-cat-header {
        padding: 12px 16px;
        font-weight: 700;
        font-size: 0.925rem;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    .prioritas-cat-list {
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .merged-prioritas-item {
        background: #f8fafc;
        border-radius: 8px;
        padding: 9px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #334155;
        border: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }
    .merged-prioritas-item:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        transform: translateX(4px);
    }
    .merged-prioritas-num {
        color: #ffffff;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 700;
        flex-shrink: 0;
    }
</style>
@endpush

    {{-- Combined Menu Utama & Lokasi Puskesmas Terdekat Section --}}
    <section class="section" style="padding-top: 1.5rem; padding-bottom: 2rem;">
        <div class="container" style="max-width: 96%;">
            <div class="merged-dashboard-card scroll-animate">

                {{-- Menu Utama Header --}}
                <div class="merged-stat-header scroll-animate" style="margin-bottom: 1.5rem;">
                    <div>
                        <h3 class="merged-stat-title">Menu Utama</h3>
                        <p class="merged-stat-subtitle">Temukan informasi dan fitur utama yang Anda butuhkan</p>
                    </div>
                </div>

                {{-- Top 3 Main Navigation Buttons --}}
                <div class="merged-nav-grid">
                    <a href="{{ route('pemetaan') }}" class="merged-nav-card nav-blue scroll-animate">
                        <div class="merged-nav-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <span class="merged-nav-title">Pemetaan</span>
                    </a>
                    <a href="{{ route('grafik') }}" class="merged-nav-card nav-purple scroll-animate">
                        <div class="merged-nav-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <span class="merged-nav-title">Grafik</span>
                    </a>
                    <a href="{{ route('artikel') }}" class="merged-nav-card nav-cyan scroll-animate">
                        <div class="merged-nav-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <span class="merged-nav-title">Artikel</span>
                    </a>
                </div>

                {{-- Divider line --}}
                <div class="merged-divider scroll-animate"></div>

                {{-- ===== FITUR PENCARIAN LOKASI PUSKESMAS TERDEKAT DARI LOKASI ANDA ===== --}}
                <div class="merged-stat-header scroll-animate" style="margin-bottom: 1rem;">
                    <div>
                        <h3 class="merged-stat-title" style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-hospital-user" style="color: #2563eb;"></i>
                            <span>Lokasi Puskesmas Terdekat dari Lokasi Anda</span>
                        </h3>
                        <p class="merged-stat-subtitle">
                            Temukan fasilitas kesehatan Puskesmas terdekat di Kabupaten Jember untuk pemeriksaan dini gejala pneumonia pada balita
                        </p>
                    </div>

                    {{-- Kontrol Deteksi GPS & Pilih Kecamatan --}}
                    <div style="display: flex; flex-wrap: wrap; gap: 0.65rem; align-items: center;">
                        <button type="button" id="btnDeteksiGps" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #ffffff; border: none; border-radius: 10px; padding: 0.6rem 1.15rem; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25); transition: all 0.2s;">
                            <i class="fas fa-location-crosshairs"></i> Deteksi Lokasi Saya (GPS)
                        </button>

                        <div class="merged-filter-group" style="padding: 6px 12px;">
                            <i class="fas fa-map-pin" style="color: #2563eb;"></i>
                            <select id="selectKecamatanTerdekat" class="merged-filter-select" title="Pilih Kecamatan Lokasi Anda">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach($kecamatanBeranda ?? [] as $kec)
                                    <option value="{{ $kec }}">Kec. {{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="button" id="btnResetLokasi" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 10px; padding: 0.55rem 0.95rem; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;" title="Reset Peta">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                </div>

                {{-- Banner Petunjuk Interaktif --}}
                <div id="infoLokasiBanner" class="scroll-animate" style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 0.75rem 1rem; border-radius: 10px; font-size: 0.85rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-info-circle" style="font-size: 1.1rem; color: #2563eb; flex-shrink: 0;"></i>
                    <span id="infoLokasiText">
                        Klik tombol <strong>Deteksi Lokasi Saya (GPS)</strong>, pilih <strong>Kecamatan</strong>, atau <strong>klik titik mana saja pada peta</strong> untuk menentukan lokasi rumah Anda dan melihat Puskesmas terdekat.
                    </span>
                </div>

                {{-- Grid 2 Kolom: Daftar Puskesmas Terdekat & Peta Interaktif --}}
                <style>
                    .nearest-pkm-grid {
                        display: grid;
                        grid-template-columns: 340px 1fr;
                        gap: 1.25rem;
                        align-items: stretch;
                    }
                    @media (max-width: 900px) {
                        .nearest-pkm-grid {
                            grid-template-columns: 1fr;
                        }
                    }
                </style>
                <div class="nearest-pkm-grid">
                    {{-- Kolom Kiri: Daftar 5 Puskesmas Terdekat --}}
                    <div class="scroll-animate" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1.15rem; display: flex; flex-direction: column; max-height: 480px;">
                        <div style="font-weight: 700; font-size: 0.95rem; color: #0f172a; margin-bottom: 0.85rem; padding-bottom: 0.65rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fas fa-list-ol" style="color: #2563eb; margin-right: 6px;"></i>Daftar Puskesmas Terdekat</span>
                            <span id="badgeJumlahPuskesmas" style="background: #e0f2fe; color: #0369a1; font-size: 0.75rem; padding: 2px 8px; border-radius: 9999px; font-weight: 700;">5 Terdekat</span>
                        </div>
                        <div id="nearestPuskesmasList" style="overflow-y: auto; display: flex; flex-direction: column; gap: 0.75rem; padding-right: 4px; flex: 1;">
                            {{-- Diisi secara dinamis oleh JavaScript --}}
                        </div>
                    </div>

                    {{-- Kolom Kanan: Peta Interaktif Leaflet --}}
                    <div class="scroll-animate" style="border-radius: 14px; overflow: hidden; border: 1px solid #cbd5e1; min-height: 460px; position: relative; grid-column: span 1;">
                        <div id="mapPuskesmasTerdekat" style="width: 100%; height: 480px; z-index: 1;"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Artikel & Berita Terkini Section --}}
    @if(isset($latestArtikels) && $latestArtikels->count() > 0)
    <section class="section" style="padding-top: 1rem; padding-bottom: 3.5rem;">
        <div class="container" style="max-width: 96%;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h2 class="section-title scroll-animate" style="color: #1e293b; text-align: left; margin: 0;">Artikel & Berita Terkini</h2>
                    <p class="section-subtitle scroll-animate" style="color: #475569; text-align: left; margin: 0.25rem 0 0 0;">Edukasi dan Informasi Terkini Seputar Pneumonia Balita</p>
                </div>
                <div style="display: flex; align-items: center; gap: 0.85rem;">
                    @if($latestArtikels->count() > 3)
                    <div style="display: flex; gap: 0.4rem;">
                        <button type="button" class="slider-nav-btn" id="btnPrevArtikel" title="Artikel Sebelumnya">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" class="slider-nav-btn" id="btnNextArtikel" title="Artikel Selanjutnya">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    @endif
                    <a href="{{ route('artikel') }}" class="btn custom-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        Lihat Semua Artikel <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Slider Wrapper --}}
            <div class="artikel-slider-wrapper" id="artikelSliderWrapper">
                <div class="artikel-slider-track" id="artikelSliderTrack">
                    @foreach($latestArtikels as $index => $art)
                    <div class="artikel-slide">
                        <a href="{{ route('artikel.detail', $art->slug) }}" style="text-decoration: none; color: inherit; display: block; height: 100%;">
                            <article class="artikel-card scroll-animate" style="height: 100%; cursor: pointer;">
                                @if($art->gambar)
                                    <div class="artikel-card-image" style="background-image: url('{{ asset($art->gambar) }}'); background-size: cover; background-position: center; min-height: 180px;"></div>
                                @else
                                    <div class="artikel-card-image" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); display: flex; align-items: center; justify-content: center; min-height: 180px;">
                                        <i class="fas fa-newspaper" style="font-size: 3rem; color: rgba(255,255,255,0.4);"></i>
                                    </div>
                                @endif
                                <div class="artikel-card-body">
                                    <span class="artikel-card-category">{{ $art->kategori }}</span>
                                    <h3 class="artikel-card-title" style="color: #0f172a; font-size: 1.1rem; line-height: 1.4;">{{ $art->judul }}</h3>
                                    <p class="artikel-card-excerpt" style="color: #475569;">{{ Str::limit($art->ringkasan, 110) }}</p>
                                    <div class="artikel-card-meta">
                                        <span><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($art->tanggal)->translatedFormat('d M Y') }}</span>
                                        <span><i class="fas fa-user"></i> {{ $art->penulis }}</span>
                                    </div>
                                    <div style="margin-top: 1rem; font-size: 0.875rem; font-weight: 700; color: #2563eb; display: flex; align-items: center; gap: 6px;">
                                        <span>Baca Selengkapnya</span>
                                        <i class="fas fa-arrow-right" style="font-size: 0.8rem;"></i>
                                    </div>
                                </div>
                            </article>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Slider Dots --}}
            @if($latestArtikels->count() > 3)
            <div class="artikel-slider-dots" id="artikelSliderDots"></div>
            @endif
        </div>
    </section>
    @endif

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Scroll Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('scroll-visible');
                } else {
                    entry.target.classList.remove('scroll-visible');
                }
            });
        }, { threshold: 0.08, rootMargin: "0px 0px -40px 0px" });

        const observerLeft = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('scroll-visible-left');
                } else {
                    entry.target.classList.remove('scroll-visible-left');
                }
            });
        }, { threshold: 0.1, rootMargin: "0px" });

        const animateElements = document.querySelectorAll('.scroll-animate');
        animateElements.forEach((el, index) => {
            el.classList.add('scroll-hidden');
            el.style.transitionDelay = `${(index % 5) * 60}ms`; 
            observer.observe(el);
        });

        // Artikel Auto-Slider Controller
        const track = document.getElementById('artikelSliderTrack');
        const wrapper = document.getElementById('artikelSliderWrapper');
        const btnPrev = document.getElementById('btnPrevArtikel');
        const btnNext = document.getElementById('btnNextArtikel');
        const dotsContainer = document.getElementById('artikelSliderDots');

        if (track && wrapper) {
            const slides = track.querySelectorAll('.artikel-slide');
            const totalSlides = slides.length;
            let currentIndex = 0;
            let autoSlideTimer = null;

            function getVisibleSlidesCount() {
                if (window.innerWidth <= 640) return 1;
                if (window.innerWidth <= 992) return 2;
                return 3;
            }

            function getMaxIndex() {
                const visible = getVisibleSlidesCount();
                return Math.max(0, totalSlides - visible);
            }

            function renderDots() {
                if (!dotsContainer) return;
                dotsContainer.innerHTML = '';
                const maxIdx = getMaxIndex();
                if (maxIdx <= 0) return;

                for (let i = 0; i <= maxIdx; i++) {
                    const dot = document.createElement('div');
                    dot.className = 'slider-dot' + (i === currentIndex ? ' active' : '');
                    dot.addEventListener('click', () => goToSlide(i));
                    dotsContainer.appendChild(dot);
                }
            }

            function updateSlider() {
                const maxIdx = getMaxIndex();
                if (currentIndex > maxIdx) currentIndex = maxIdx;
                if (currentIndex < 0) currentIndex = 0;

                const slide = slides[0];
                if (!slide) return;
                const slideWidth = slide.getBoundingClientRect().width;
                const gap = 24; // 1.5rem gap
                const translateX = currentIndex * (slideWidth + gap);

                track.style.transform = `translateX(-${translateX}px)`;

                if (dotsContainer) {
                    const dots = dotsContainer.querySelectorAll('.slider-dot');
                    dots.forEach((dot, idx) => {
                        dot.classList.toggle('active', idx === currentIndex);
                    });
                }
            }

            function goToSlide(index) {
                currentIndex = index;
                const maxIdx = getMaxIndex();
                if (currentIndex > maxIdx) currentIndex = 0;
                if (currentIndex < 0) currentIndex = maxIdx;
                updateSlider();
            }

            function nextSlide() {
                const maxIdx = getMaxIndex();
                if (currentIndex >= maxIdx) {
                    currentIndex = 0;
                } else {
                    currentIndex++;
                }
                updateSlider();
            }

            function prevSlide() {
                const maxIdx = getMaxIndex();
                if (currentIndex <= 0) {
                    currentIndex = maxIdx;
                } else {
                    currentIndex--;
                }
                updateSlider();
            }

            function startAutoSlide() {
                stopAutoSlide();
                if (totalSlides > getVisibleSlidesCount()) {
                    autoSlideTimer = setInterval(nextSlide, 5000);
                }
            }

            function stopAutoSlide() {
                if (autoSlideTimer) {
                    clearInterval(autoSlideTimer);
                    autoSlideTimer = null;
                }
            }

            function resetAutoSlide() {
                stopAutoSlide();
                startAutoSlide();
            }

            if (btnPrev) btnPrev.addEventListener('click', () => { prevSlide(); resetAutoSlide(); });
            if (btnNext) btnNext.addEventListener('click', () => { nextSlide(); resetAutoSlide(); });

            wrapper.addEventListener('mouseenter', stopAutoSlide);
            wrapper.addEventListener('mouseleave', startAutoSlide);

            window.addEventListener('resize', () => {
                renderDots();
                updateSlider();
            });

            renderDots();
            updateSlider();
            startAutoSlide();
        }

        // ===== LOGIKA INTERSECTION OBSERVER ANIMASI BANNER DARI KIRI =====
        const animatedEls = document.querySelectorAll('.animate-banner-left');
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show-animate');
                    } else {
                        entry.target.classList.remove('show-animate');
                    }
                });
            }, {
                threshold: 0.15
            });

            animatedEls.forEach(el => observer.observe(el));
        } else {
            animatedEls.forEach(el => el.classList.add('show-animate'));
        }

        // ===== LOGIKA PETA & PENCARIAN LOKASI PUSKESMAS TERDEKAT (HAVERSINE FORMULA) =====
        const puskesmasBerandaData = @json($puskesmasBeranda ?? []);
        const mapEl = document.getElementById('mapPuskesmasTerdekat');

        if (mapEl && typeof L !== 'undefined') {
            // Titik tengah default: Kabupaten Jember (Alun-Alun Jember)
            const defaultCenter = [-8.1724, 113.7007];
            const mapTerdekat = L.map('mapPuskesmasTerdekat', {
                center: defaultCenter,
                zoom: 11,
                zoomControl: true,
                scrollWheelZoom: true
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 18
            }).addTo(mapTerdekat);

            // Muat batas administrasi Kecamatan Jember sebagai layer referensi tipis
            fetch('{{ asset("misc/kecamatan-jember.geojson") }}')
                .then(res => res.ok ? res.json() : null)
                .then(geojson => {
                    if (geojson) {
                        L.geoJSON(geojson, {
                            style: {
                                fillColor: '#3b82f6',
                                fillOpacity: 0.05,
                                color: '#64748b',
                                weight: 1,
                                dashArray: '3'
                            },
                            interactive: false
                        }).addTo(mapTerdekat);
                    }
                })
                .catch(() => {});

            // Variabel penyimpan marker pengguna, marker puskesmas, dan garis rute
            let userMarker = null;
            let userCircle = null;
            let routeLine = null;
            let userLat = defaultCenter[0];
            let userLng = defaultCenter[1];
            const pkmMarkersMap = {};

            // Rumus Haversine untuk menghitung jarak permukaan bumi dalam satuan Kilometer (km)
            function hitungJarakHaversine(lat1, lon1, lat2, lon2) {
                const R = 6371; // Radius bumi dalam km
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLon = (lon2 - lon1) * Math.PI / 180;
                const a =
                    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                return R * c;
            }

            // Pembuat ikon marker Puskesmas (Hijau untuk Terdekat #1, Biru untuk lainnya)
            function createPkmMarkerIcon(isNearest = false) {
                const bgColor = isNearest ? '#16a34a' : '#0284c7'; // Hijau jika terdekat #1, Biru jika lainnya
                const size = isNearest ? 34 : 28;
                return L.divIcon({
                    className: 'custom-pkm-beranda-marker',
                    html: `<div style="
                        background: ${bgColor};
                        color: #ffffff;
                        width: ${size}px;
                        height: ${size}px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        box-shadow: 0 3px 8px rgba(0,0,0,0.3);
                        border: 2px solid #ffffff;
                        font-size: ${isNearest ? '15px' : '12px'};
                    "><i class="fas fa-hospital"></i></div>`,
                    iconSize: [size, size],
                    iconAnchor: [size / 2, size / 2],
                    popupAnchor: [0, -(size / 2)]
                });
            }

            // Pembuat ikon marker Lokasi Anda (Pin Merah Menyala)
            function createUserMarkerIcon() {
                return L.divIcon({
                    className: 'custom-user-beranda-marker',
                    html: `<div style="
                        background: #ef4444;
                        color: #ffffff;
                        width: 36px;
                        height: 36px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        box-shadow: 0 0 0 6px rgba(239, 68, 68, 0.25), 0 4px 10px rgba(0,0,0,0.3);
                        border: 2.5px solid #ffffff;
                        font-size: 16px;
                    "><i class="fas fa-street-view"></i></div>`,
                    iconSize: [36, 36],
                    iconAnchor: [18, 18],
                    popupAnchor: [0, -18]
                });
            }

            // Render seluruh 50 marker Puskesmas ke peta
            puskesmasBerandaData.forEach(pkm => {
                const lat = parseFloat(pkm.latitude);
                const lng = parseFloat(pkm.longitude);
                if (!isNaN(lat) && !isNaN(lng)) {
                    const marker = L.marker([lat, lng], {
                        icon: createPkmMarkerIcon(false)
                    }).addTo(mapTerdekat);
                    pkmMarkersMap[pkm.id] = marker;
                }
            });

            // Fungsi utama memperbarui titik lokasi pengguna & mengurutkan Puskesmas terdekat
            function updateNearestPuskesmas(lat, lng, labelSumber = 'Titik Pilihan di Peta', zoomToNearest = true) {
                userLat = lat;
                userLng = lng;

                // 1. Pasang atau pindahkan marker Lokasi Anda
                if (!userMarker) {
                    userMarker = L.marker([lat, lng], {
                        icon: createUserMarkerIcon(),
                        draggable: true
                    }).addTo(mapTerdekat);

                    // Jika pin lokasi digeser manual oleh pengguna
                    userMarker.on('dragend', function(e) {
                        const pos = e.target.getLatLng();
                        updateNearestPuskesmas(pos.lat, pos.lng, 'Pin Lokasi yang Digeser', false);
                    });
                } else {
                    userMarker.setLatLng([lat, lng]);
                }

                userMarker.bindPopup(`
                    <div style="text-align: center; font-family: inherit; padding: 2px;">
                        <strong style="color: #dc2626; font-size: 0.9rem;"><i class="fas fa-map-marker-alt"></i> Lokasi Anda</strong>
                        <div style="font-size: 0.78rem; color: #475569; margin-top: 2px;">${labelSumber}</div>
                    </div>
                `);

                // Lingkaran radius di sekitar pengguna
                if (userCircle) {
                    mapTerdekat.removeLayer(userCircle);
                }
                userCircle = L.circle([lat, lng], {
                    radius: 1500,
                    color: '#ef4444',
                    fillColor: '#fca5a5',
                    fillOpacity: 0.15,
                    weight: 1
                }).addTo(mapTerdekat);

                // 2. Hitung jarak ke seluruh 50 Puskesmas dan urutkan dari yang terdekat
                const sortedList = puskesmasBerandaData.map(pkm => {
                    const pLat = parseFloat(pkm.latitude);
                    const pLng = parseFloat(pkm.longitude);
                    const jarakKm = hitungJarakHaversine(lat, lng, pLat, pLng);
                    return {
                        ...pkm,
                        lat: pLat,
                        lng: pLng,
                        jarak: jarakKm
                    };
                }).sort((a, b) => a.jarak - b.jarak);

                const nearestOne = sortedList[0];

                // 3. Perbarui ikon & popup seluruh marker Puskesmas
                sortedList.forEach((pkm, idx) => {
                    const marker = pkmMarkersMap[pkm.id];
                    if (marker) {
                        const isFirst = (idx === 0);
                        marker.setIcon(createPkmMarkerIcon(isFirst));
                        const jarakFormatted = pkm.jarak.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        const gmapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${lat},${lng}&destination=${pkm.lat},${pkm.lng}&travelmode=driving`;

                        marker.bindPopup(`
                            <div style="font-family: inherit; min-width: 190px; padding: 2px;">
                                ${isFirst ? '<div style="background:#dcfce7; color:#15803d; font-size:10px; font-weight:800; padding:2px 8px; border-radius:9999px; display:inline-block; margin-bottom:5px;">★ PUSKESMAS TERDEKAT #1</div>' : ''}
                                <h4 style="margin: 0 0 4px 0; font-size: 0.95rem; font-weight: 700; color: #0f172a;">
                                    Puskesmas ${pkm.nama_puskesmas}
                                </h4>
                                <div style="font-size: 0.8rem; color: #475569; margin-bottom: 4px;">
                                    <strong>Kecamatan:</strong> ${pkm.kecamatan}
                                </div>
                                <div style="font-size: 0.85rem; color: #0284c7; font-weight: 700;">
                                    <i class="fas fa-route"></i> Jarak: ± ${jarakFormatted} km
                                </div>
                            </div>
                        `);
                    }
                });

                // 4. Gambar garis penghubung putus-putus ke Puskesmas Terdekat #1
                if (routeLine) {
                    mapTerdekat.removeLayer(routeLine);
                }
                if (nearestOne) {
                    routeLine = L.polyline([[lat, lng], [nearestOne.lat, nearestOne.lng]], {
                        color: '#16a34a',
                        weight: 3,
                        dashArray: '8, 8',
                        opacity: 0.85
                    }).addTo(mapTerdekat);

                    if (zoomToNearest) {
                        const bounds = L.latLngBounds([[lat, lng], [nearestOne.lat, nearestOne.lng]]);
                        mapTerdekat.fitBounds(bounds, { padding: [55, 55], maxZoom: 14 });
                    }
                }

                // 5. Render 5 Puskesmas Terdekat di Panel Kiri
                const listContainer = document.getElementById('nearestPuskesmasList');
                if (listContainer) {
                    const topFive = sortedList.slice(0, 5);
                    listContainer.innerHTML = topFive.map((pkm, idx) => {
                        const isFirst = (idx === 0);
                        const jarakStr = pkm.jarak.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                        return `
                            <div style="background: ${isFirst ? '#f0fdf4' : '#ffffff'}; border: 1.5px solid ${isFirst ? '#86efac' : '#e2e8f0'}; border-radius: 10px; padding: 0.85rem; transition: all 0.2s;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                    <span style="font-size: 0.72rem; font-weight: 800; padding: 2px 8px; border-radius: 9999px; background: ${isFirst ? '#16a34a' : '#e2e8f0'}; color: ${isFirst ? '#ffffff' : '#475569'};">
                                        #${idx + 1} ${isFirst ? 'TERDEKAT' : ''}
                                    </span>
                                    <span style="font-size: 0.85rem; font-weight: 800; color: ${isFirst ? '#15803d' : '#0284c7'};">
                                        <i class="fas fa-location-arrow" style="font-size: 0.75rem;"></i> ${jarakStr} km
                                    </span>
                                </div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">
                                    Puskesmas ${pkm.nama_puskesmas}
                                </div>
                                <div style="font-size: 0.8rem; color: #64748b; margin-bottom: 0.65rem;">
                                    Kecamatan ${pkm.kecamatan}
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="button" onclick="fokusKePuskesmas(${pkm.id})" style="width: 100%; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px; font-size: 0.78rem; font-weight: 600; cursor: pointer;">
                                        <i class="fas fa-eye"></i> Lihat di Peta
                                    </button>
                                </div>
                            </div>
                        `;
                    }).join('');
                }

                // 6. Perbarui teks info banner
                const infoText = document.getElementById('infoLokasiText');
                if (infoText && nearestOne) {
                    const jarakTerdekatStr = nearestOne.jarak.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    infoText.innerHTML = `Lokasi aktif: <strong>${labelSumber}</strong> — Puskesmas terdekat dari posisi Anda adalah <strong>Puskesmas ${nearestOne.nama_puskesmas}</strong> (Kec. ${nearestOne.kecamatan}) dengan jarak sekitar <strong>${jarakTerdekatStr} km</strong>.`;
                }
            }

            // Fungsi global untuk tombol "Lihat di Peta" pada kartu Puskesmas
            window.fokusKePuskesmas = function(puskesmasId) {
                const marker = pkmMarkersMap[puskesmasId];
                if (marker) {
                    mapTerdekat.setView(marker.getLatLng(), 15, { animate: true });
                    marker.openPopup();
                }
            };

            // Event: Klik di mana saja pada peta untuk memindahkan lokasi pengguna
            mapTerdekat.on('click', function(e) {
                updateNearestPuskesmas(e.latlng.lat, e.latlng.lng, 'Titik Pilihan pada Peta', false);
            });

            // Event: Tombol Deteksi Lokasi Saya (GPS Browser dengan Multi-Sample High Accuracy Calibration)
            const btnGps = document.getElementById('btnDeteksiGps');
            let gpsWatchId = null;
            if (btnGps) {
                btnGps.addEventListener('click', function() {
                    if (!navigator.geolocation) {
                        alert('Browser Anda tidak mendukung fitur Geolocation GPS. Silakan pilih Kecamatan atau klik titik lokasi Anda langsung pada peta.');
                        return;
                    }

                    // Hentikan pemantauan sebelumnya jika masih aktif
                    if (gpsWatchId !== null) {
                        navigator.geolocation.clearWatch(gpsWatchId);
                        gpsWatchId = null;
                    }

                    const origHtml = btnGps.innerHTML;
                    btnGps.disabled = true;
                    btnGps.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengkalibrasi GPS...';

                    let bestPosition = null;
                    let sampleCount = 0;

                    function finalizeGpsPosition() {
                        if (gpsWatchId !== null) {
                            navigator.geolocation.clearWatch(gpsWatchId);
                            gpsWatchId = null;
                        }
                        btnGps.disabled = false;
                        btnGps.innerHTML = origHtml;

                        if (bestPosition) {
                            const accMeters = Math.round(bestPosition.coords.accuracy || 0);
                            const labelGps = accMeters > 1000
                                ? `Estimasi Jaringan Wi-Fi/Provider (Akurasi ±${(accMeters / 1000).toFixed(1)} km — Geser pin merah atau klik peta jika posisi kurang pas)`
                                : `Lokasi GPS Perangkat Anda (Akurasi ±${accMeters} m)`;
                            updateNearestPuskesmas(bestPosition.coords.latitude, bestPosition.coords.longitude, labelGps, true);
                        }
                    }

                    // Gunakan watchPosition selama maks 4 detik untuk menyaring sampel koordinat dengan radius error terkecil
                    const calibrationTimer = setTimeout(finalizeGpsPosition, 4000);

                    gpsWatchId = navigator.geolocation.watchPosition(
                        function(pos) {
                            sampleCount++;
                            // Simpan koordinat jika ini sampel pertama atau memiliki akurasi lebih tajam (error meter lebih kecil)
                            if (!bestPosition || pos.coords.accuracy < bestPosition.coords.accuracy) {
                                bestPosition = pos;
                                const accNow = Math.round(pos.coords.accuracy || 0);
                                updateNearestPuskesmas(pos.coords.latitude, pos.coords.longitude, `Mengkalibrasi GPS... (Akurasi ±${accNow} m)`, true);
                            }

                            // Jika akurasi sudah sangat tajam (<= 40 meter) atau sudah 4 sampel terbaik, selesai lebih cepat
                            if (pos.coords.accuracy <= 40 || sampleCount >= 4) {
                                clearTimeout(calibrationTimer);
                                finalizeGpsPosition();
                            }
                        },
                        function() {
                            clearTimeout(calibrationTimer);
                            if (bestPosition) {
                                finalizeGpsPosition();
                            } else {
                                if (gpsWatchId !== null) {
                                    navigator.geolocation.clearWatch(gpsWatchId);
                                    gpsWatchId = null;
                                }
                                btnGps.disabled = false;
                                btnGps.innerHTML = origHtml;
                                alert('Izin lokasi GPS tidak diaktifkan atau sinyal tidak terjangkau. Silakan pilih Kecamatan atau klik titik rumah Anda langsung pada peta.');
                            }
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                });
            }

            // Event: Pencarian Nama Desa / Kelurahan / Jalan / Tempat di Kabupaten Jember (OpenStreetMap Nominatim Geocoding)
            const inputCariAlamat = document.getElementById('inputCariAlamat');
            const btnCariAlamat = document.getElementById('btnCariAlamat');
            const dropdownAlamat = document.getElementById('hasilCariAlamatDropdown');

            function jalankanPencarianAlamat() {
                if (!inputCariAlamat || !dropdownAlamat) return;
                const q = inputCariAlamat.value.trim();
                if (!q) return;

                dropdownAlamat.style.display = 'block';
                dropdownAlamat.innerHTML = '<div style="padding: 10px 12px; font-size: 0.82rem; color: #64748b;"><i class="fas fa-spinner fa-spin"></i> Mencari lokasi di Kabupaten Jember...</div>';

                // Batasi pencarian di sekitar Kabupaten Jember
                const queryJember = encodeURIComponent(q + ', Jember, Jawa Timur');
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${queryJember}&limit=6&countrycodes=id`)
                    .then(r => r.json())
                    .then(results => {
                        if (!results || results.length === 0) {
                            dropdownAlamat.innerHTML = '<div style="padding: 10px 12px; font-size: 0.82rem; color: #dc2626;">Lokasi tidak ditemukan. Coba ketik nama desa atau kecamatan di Jember, atau klik langsung pada peta.</div>';
                            return;
                        }

                        dropdownAlamat.innerHTML = results.map(item => {
                            const safeName = (item.display_name || '').replace(/'/g, "\\'");
                            return `
                                <div onclick="pilihHasilAlamat(${item.lat}, ${item.lon}, '${safeName}')" style="padding: 8px 12px; border-bottom: 1px solid #f1f5f9; cursor: pointer; font-size: 0.82rem; color: #1e293b; transition: background 0.15s;" onmouseover="this.style.background='#eff6ff'" onmouseout="this.style.background='#ffffff'">
                                    <i class="fas fa-map-marker-alt" style="color: #ef4444; margin-right: 6px;"></i>
                                    <strong>${(item.display_name || '').split(',')[0]}</strong>
                                    <div style="font-size: 0.74rem; color: #64748b; margin-top: 2px;">${item.display_name}</div>
                                </div>
                            `;
                        }).join('');
                    })
                    .catch(() => {
                        dropdownAlamat.innerHTML = '<div style="padding: 10px 12px; font-size: 0.82rem; color: #dc2626;">Gagal menghubungi layanan pencarian alamat. Silakan pilih Kecamatan atau klik titik lokasi langsung pada peta.</div>';
                    });
            }

            window.pilihHasilAlamat = function(lat, lon, displayName) {
                if (dropdownAlamat) dropdownAlamat.style.display = 'none';
                const shortName = displayName.split(',').slice(0, 2).join(', ');
                if (inputCariAlamat) inputCariAlamat.value = shortName;
                updateNearestPuskesmas(parseFloat(lat), parseFloat(lon), `Hasil Pencarian: ${shortName}`, true);
            };

            if (btnCariAlamat) {
                btnCariAlamat.addEventListener('click', jalankanPencarianAlamat);
            }
            if (inputCariAlamat) {
                inputCariAlamat.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        jalankanPencarianAlamat();
                    }
                });
            }
            document.addEventListener('click', function(e) {
                if (dropdownAlamat && inputCariAlamat && btnCariAlamat) {
                    if (!dropdownAlamat.contains(e.target) && e.target !== inputCariAlamat && e.target !== btnCariAlamat) {
                        dropdownAlamat.style.display = 'none';
                    }
                }
            });

            // Event: Dropdown Pilih Kecamatan
            const selectKec = document.getElementById('selectKecamatanTerdekat');
            if (selectKec) {
                selectKec.addEventListener('change', function() {
                    const kecVal = this.value;
                    if (!kecVal) return;

                    const pkmInKec = puskesmasBerandaData.filter(p => p.kecamatan.toLowerCase() === kecVal.toLowerCase());
                    if (pkmInKec.length > 0) {
                        const avgLat = pkmInKec.reduce((s, p) => s + parseFloat(p.latitude), 0) / pkmInKec.length;
                        const avgLng = pkmInKec.reduce((s, p) => s + parseFloat(p.longitude), 0) / pkmInKec.length;
                        updateNearestPuskesmas(avgLat, avgLng, `Pusat Wilayah Kec. ${kecVal}`, true);
                    }
                });
            }

            // Event: Tombol Reset Lokasi
            const btnReset = document.getElementById('btnResetLokasi');
            if (btnReset) {
                btnReset.addEventListener('click', function() {
                    if (selectKec) selectKec.value = '';
                    updateNearestPuskesmas(defaultCenter[0], defaultCenter[1], 'Pusat Kota Jember (Default)', false);
                    mapTerdekat.setView(defaultCenter, 11, { animate: true });
                });
            }

            // Inisialisasi awal pada Pusat Kota Jember
            updateNearestPuskesmas(defaultCenter[0], defaultCenter[1], 'Pusat Kota Jember (Klik peta atau tombol GPS untuk menyesuaikan)', false);
        }
    });
</script>
@endpush
@endsection
