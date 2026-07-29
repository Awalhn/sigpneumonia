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
                <h1 class="hero-title scroll-animate-left" style="font-size: clamp(2.2rem, 3.5vw, 4rem); font-weight: 800; margin-bottom: 1.25rem; line-height: 1.2; text-shadow: 2px 2px 8px rgba(0,0,0,0.4);">
                    Sistem Informasi Geografis<br>Pneumonia pada Balita
                </h1>
                <p class="hero-description scroll-animate-left" style="font-size: clamp(1.1rem, 1.5vw, 1.5rem); line-height: 1.6; color: rgba(255,255,255,0.95); text-shadow: 1px 1px 5px rgba(0,0,0,0.5); font-weight: 500;">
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
    .slider-dot.active {
        width: 26px;
        background: #6C7FE8;
    }
</style>
@endpush

    {{-- Artikel & Berita Terkini Section --}}
    @if(isset($latestArtikels) && $latestArtikels->count() > 0)
    <section class="section" style="padding-top: 2.5rem; padding-bottom: 1.25rem;">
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

    {{-- Menu Utama --}}
    <section class="section" style="padding-top: 1.25rem; padding-bottom: 1.25rem;">
        <div class="container">
            <h2 class="section-title scroll-animate" style="color: #1e293b;">Menu Utama</h2>
            <p class="section-subtitle scroll-animate" style="color: #475569;">Temukan Informasi yang Anda Butuhkan</p>

            <div class="scroll-animate" style="background: var(--white); padding: var(--space-6); border-radius: var(--radius-xl); box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid var(--gray-200); max-width: 600px; margin: 0 auto;">
                <div class="menu-grid">
                    <a href="{{ route('pemetaan') }}" class="menu-card custom-card">
                        <div class="menu-card-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <span class="menu-card-label">Pemetaan</span>
                    </a>
                    <a href="{{ route('grafik') }}" class="menu-card custom-card">
                        <div class="menu-card-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <span class="menu-card-label">Grafik</span>
                    </a>
                    <a href="{{ route('artikel') }}" class="menu-card custom-card">
                        <div class="menu-card-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <span class="menu-card-label">Artikel & Berita</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Ringkasan Data --}}
    <section class="section" style="padding-top: 1.25rem; padding-bottom: 3rem; background: var(--gray-50);">
        <div class="container">
            <h2 class="section-title scroll-animate" style="color: #1e293b; margin-bottom: 1.5rem;">Ringkasan Data</h2>

            <div class="scroll-animate" style="background: var(--white); padding: var(--space-6); border-radius: var(--radius-xl); box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid var(--gray-200);">
                
                {{-- Filter --}}
                <div class="ringkasan-header" style="align-items: flex-end; border-bottom: 1px solid var(--gray-100); padding-bottom: 1rem; margin-bottom: 2rem;">
                    <div class="filter-group" style="flex-direction: column; align-items: flex-start; gap: 8px;">
                        <label for="filterTahun" class="filter-label" style="font-weight: 600; color: #475569; font-size: 13px;">Periode</label>
                        <select class="filter-select" id="filterTahun" style="border: 1px solid #a8b4ff; color: #1e293b; padding: 6px 16px; border-radius: 8px; background: white; outline: none; min-width: 120px; font-weight: 600;">
                            <option value="2025" selected>2025</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                        </select>
                    </div>
                    <div class="filter-actions" style="gap: 12px;">
                        <button class="btn custom-btn" id="btnFilter">Filter</button>
                        <button class="btn custom-btn" id="btnReset">Reset</button>
                    </div>
                </div>

                {{-- Statistik Cards --}}
                <div class="stats-grid" style="margin-bottom: 2rem;">
                    @foreach($statistik as $index => $stat)
                    <div class="stat-card custom-card scroll-animate">
                        <div class="stat-icon">
                            <i class="fas {{ $stat['icon'] }}"></i>
                        </div>
                        <span class="stat-label">{{ $stat['label'] }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Total Kasus Banner --}}
                <div class="kasus-banner scroll-animate" style="background: #6C7FE8; border-radius: 8px; margin-bottom: 0; padding: 1.25rem; box-shadow: none;">
                    <span style="font-size: 1.25rem; font-weight: 600;">{{ number_format($total_kasus, 0, ',', '.') }} Kasus</span>
                </div>

            {{-- Daerah Prioritas Intervensi --}}
            <div class="prioritas-section scroll-animate">
                <div class="prioritas-badge" style="display: flex; align-items: center; justify-content: center; margin-top: 3rem; margin-bottom: 3rem;">
                    <div class="prioritas-icon" style="background: #eef0ff; color: #5B6ABF; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <span class="prioritas-title" style="font-weight: 700; color: #334155; font-size: 1.15rem;">Daerah Prioritas Intervensi</span>
                </div>

                <div class="prioritas-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                    @foreach($prioritas as $item)
                    <div class="prioritas-item custom-prioritas-item scroll-animate">
                        <span class="prioritas-number custom-prioritas-number">{{ $item['no'] }}</span>
                        <span style="font-weight: 600; letter-spacing: 0.3px;">{{ $item['nama'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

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

        const animateElementsLeft = document.querySelectorAll('.scroll-animate-left');
        animateElementsLeft.forEach((el, index) => {
            el.classList.add('scroll-hidden-left');
            el.style.transitionDelay = `${index * 150}ms`; 
            observerLeft.observe(el);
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
    });
</script>
@endpush
@endsection
