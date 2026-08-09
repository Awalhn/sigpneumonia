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
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .scroll-visible {
        opacity: 1;
        transform: translateY(0);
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

    {{-- Combined Menu Utama & Statistik Terkini Section --}}
    <section class="section" style="padding-top: 1.5rem; padding-bottom: 2rem;">
        <div class="container">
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

                {{-- Statistik Terkini Header & Filter --}}
                <div class="merged-stat-header scroll-animate">
                    <div>
                        <h3 class="merged-stat-title">Statistik Terkini</h3>
                        <p class="merged-stat-subtitle">Ringkasan indikator data kesehatan balita Kabupaten Jember</p>
                    </div>
                    <div class="merged-filter-group">
                        <label for="filterTahun">Periode:</label>
                        <select id="filterTahun" class="merged-filter-select">
                            @forelse($tahunTersedia ?? [] as $thn)
                                <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                            @empty
                                <option value="{{ date('Y') }}" selected>{{ date('Y') }}</option>
                            @endforelse
                        </select>
                    </div>
                </div>

                {{-- Statistik Cards Grid --}}
                <div class="merged-stat-grid">
                    @foreach($statistik as $index => $stat)
                    <div class="merged-stat-card scroll-animate" data-key="{{ $stat['key'] ?? '' }}">
                        <div class="merged-stat-card-label">{{ $stat['label'] }}</div>
                        <div class="merged-stat-card-val">{{ $stat['value'] }}</div>
                    </div>
                    @endforeach
                </div>

                {{-- Priority Districts section --}}
                <div class="merged-prioritas-box scroll-animate">
                    <div class="merged-prioritas-title">
                        <i class="fas fa-layer-group" style="color: #5B6ABF;"></i>
                        <span>Daerah Prioritas Intervensi</span>
                    </div>

                    @if(isset($prioritas_kategori))
                    <div class="merged-prioritas-categories" id="prioritasKategoriContainer">
                        @foreach($prioritas_kategori as $kat)
                        <div class="prioritas-cat-card scroll-animate">
                            <div class="prioritas-cat-header" style="background: {{ $kat['badge_bg'] }}; color: {{ $kat['badge_color'] }};">
                                <i class="fas {{ $kat['icon'] }}"></i>
                                <span>{{ $kat['label'] }}</span>
                            </div>
                            <div class="prioritas-cat-list">
                                @forelse($kat['kecamatan'] as $idx => $kec)
                                <div class="merged-prioritas-item">
                                    <span class="merged-prioritas-num" style="background: {{ $kat['badge_color'] }};">{{ $idx + 1 }}</span>
                                    <span>{{ $kec }}</span>
                                </div>
                                @empty
                                <div style="color: #94a3b8; font-size: 0.85rem; font-style: italic; padding: 6px 4px;">Belum ada data</div>
                                @endforelse
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    {{-- Artikel & Berita Terkini Section --}}
    @if(isset($latestArtikels) && $latestArtikels->count() > 0)
    <section class="section" style="padding-top: 1rem; padding-bottom: 3.5rem;">
        <div class="container">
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
        }, { threshold: 0.15, rootMargin: "0px 0px -20px 0px" });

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
            el.style.transitionDelay = `${(index % 8) * 40}ms`; 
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

        // ===== LOGIKA AJAX FILTER TAHUN STATISTIK BERANDA =====
        const filterTahun = document.getElementById('filterTahun');
        if (filterTahun) {
            filterTahun.addEventListener('change', function() {
                const tahunSelected = this.value;
                
                // Optional: Tampilkan indikator loading (bisa buat opacity menurun sementara)
                const statGrid = document.querySelector('.merged-stat-grid');
                if(statGrid) statGrid.style.opacity = '0.5';

                fetch(`{{ route('beranda.api_statistik') }}?tahun=${tahunSelected}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            // Update nilai masing-masing kartu statistik
                            for (const key in data.statistik) {
                                const card = document.querySelector(`.merged-stat-card[data-key="${key}"] .merged-stat-card-val`);
                                if (card) {
                                    card.textContent = data.statistik[key];
                                }
                            }

                            // Update Prioritas Intervensi List jika diperlukan
                            const prioritasContainer = document.getElementById('prioritasKategoriContainer');
                            if(prioritasContainer && data.prioritas_kategori) {
                                let htmlPrioritas = '';
                                data.prioritas_kategori.forEach(kat => {
                                    let itemsHtml = '';
                                    if(kat.kecamatan && kat.kecamatan.length > 0) {
                                        kat.kecamatan.forEach((kec, idx) => {
                                            itemsHtml += `
                                            <div class="merged-prioritas-item">
                                                <span class="merged-prioritas-num" style="background: ${kat.badge_color};">${idx + 1}</span>
                                                <span>${kec}</span>
                                            </div>`;
                                        });
                                    } else {
                                        itemsHtml = '<div style="color: #94a3b8; font-size: 0.85rem; font-style: italic; padding: 6px 4px;">Belum ada data</div>';
                                    }

                                    htmlPrioritas += `
                                    <div class="prioritas-cat-card">
                                        <div class="prioritas-cat-header" style="background: ${kat.badge_bg}; color: ${kat.badge_color};">
                                            <i class="fas ${kat.icon}"></i>
                                            <span>${kat.label}</span>
                                        </div>
                                        <div class="prioritas-cat-list">
                                            ${itemsHtml}
                                        </div>
                                    </div>`;
                                });
                                prioritasContainer.innerHTML = htmlPrioritas;
                            }
                        }
                    })
                    .catch(error => console.error('Error fetching data:', error))
                    .finally(() => {
                        if(statGrid) statGrid.style.opacity = '1';
                    });
            });
        }
    });
</script>
@endpush
@endsection
