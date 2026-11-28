<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Geografis Pneumonia pada Balita - Kabupaten Jember. Memetakan, memantau, dan mempercepat penanganan kasus pneumonia balita berbasis data spasial.">
    <meta name="keywords" content="SIG, Pneumonia, Balita, Kabupaten Jember, Pemetaan, Kesehatan">
    <meta name="author" content="Dinas Kesehatan Kabupaten Jember">
    <title>@yield('title', 'SIG Pneumonia pada Balita - Kabupaten Jember')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Font Awesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    {{-- App CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    @if(!request()->is('login'))
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="{{ route('beranda') }}" class="navbar-brand">
                <img src="{{ asset('images/logo-dinkes.png') }}" alt="Logo Dinkes Jember" onerror="this.style.background='var(--primary-500)';this.style.display='flex';">
                <div class="navbar-brand-text">
                    <div class="navbar-brand-title">Dinas Kesehatan Kabupaten Jember</div>
                    <div class="navbar-brand-subtitle">Sistem Informasi Geografis Pneumonia pada Balita</div>
                </div>
            </a>

            <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="navbar-nav" id="navbarNav">
                <li><a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('pemetaan') }}" class="nav-link {{ request()->routeIs('pemetaan') ? 'active' : '' }}">Pemetaan</a></li>
                <li><a href="{{ route('grafik') }}" class="nav-link {{ request()->routeIs('grafik') ? 'active' : '' }}">Grafik</a></li>
                <li><a href="{{ route('artikel') }}" class="nav-link {{ request()->routeIs('artikel') ? 'active' : '' }}">Artikel & Berita</a></li>
                <li><a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a></li>
                @auth
                    <li>
                        {{-- Warna latar tombol Dashboard di Navbar saat sudah login (--primary-600) --}}
                        <a href="{{ auth()->user()->role === 'dinkes' ? route('dinkes.dashboard') : route('puskesmas.dashboard') }}" class="btn-login" style="background-color: var(--primary-600);">
                            <i class="fas fa-columns"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            {{-- Warna latar tombol Logout di Navbar saat sudah login (--danger / Merah) --}}
                            <button type="submit" class="btn-login" style="background-color: var(--danger); color: white; border: none; cursor: pointer;">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li>
                        {{-- Warna latar tombol Login di Navbar pengunjung (#3b82f6 / Biru) --}}
                        <a href="{{ route('login') }}" style="background-color: #3b82f6; color: white; border: none; padding: 0.5rem 1.25rem; border-radius: 6px; font-weight: 600; text-decoration: none; display: inline-block; font-size: 0.9rem; transition: background-color 0.2s; box-shadow: none;">
                            Login
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @if(!request()->is('login'))
    <footer class="footer">
        <div class="container">
            <div class="footer-col">
                <h4 class="footer-title">Hubungi Kami</h4>
                <div class="footer-contact">
                    <p class="footer-text" style="font-weight: 600; color: var(--white); margin-bottom: 0.75rem;">
                        Dinas Kesehatan Kabupaten Jember
                    </p>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Jl. Srikoyo, Krajan, Bintoro, Kec. Patrang, Kabupaten Jember, Jawa Timur 68111</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>dinas.kesehatan@jemberkab.go.id</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone"></i>
                        <span>(0331) 426624</span>
                    </div>
                </div>
            </div>

            <div class="footer-col">
                <h4 class="footer-title">Tautan Terkait</h4>
                <div class="footer-links">
                    <a href="https://www.kemkes.go.id" target="_blank" rel="noopener">
                        <i class="fas fa-external-link-alt"></i> Kementerian Kesehatan RI
                    </a>
                    <a href="https://dinkes.jemberkab.go.id" target="_blank" rel="noopener">
                        <i class="fas fa-external-link-alt"></i> Dinas Kesehatan Kabupaten Jember
                    </a>
                    <a href="https://jemberkab.go.id" target="_blank" rel="noopener">
                        <i class="fas fa-external-link-alt"></i> Pemerintah Kabupaten Jember
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h4 class="footer-title">Ikuti Kami</h4>
                <div class="footer-social">
                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Dinas Kesehatan Kabupaten Jember. All rights reserved.</p>
        </div>
    </footer>
    @endif

    {{-- Leaflet JS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- Navbar Scroll & Toggle Script --}}
    <script>
        // Sticky navbar shadow on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (navbar) {
                navbar.classList.toggle('scrolled', window.scrollY > 10);
            }
        });

        // Mobile menu toggle
        const navbarToggle = document.getElementById('navbarToggle');
        const navbarNav = document.getElementById('navbarNav');
        if (navbarToggle && navbarNav) {
            navbarToggle.addEventListener('click', function() {
                navbarNav.classList.toggle('active');
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
