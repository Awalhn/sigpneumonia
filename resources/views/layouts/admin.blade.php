<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    {{-- Admin CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    
    @stack('styles')
</head>
<body>

@if(session()->has('impersonator_id'))
    <div style="background-color: #f59e0b; color: #78350f; padding: 10px 20px; display: flex; align-items: center; justify-content: space-between; font-weight: 600; font-size: 0.875rem; border-bottom: 2px solid #d97706; position: sticky; top: 0; z-index: 9999;">
        <div>
            <i class="fas fa-user-ninja" style="margin-right: 8px; font-size: 1.1rem;"></i>
            MODE IMPERSONATE: Anda sedang mengakses sistem sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})
        </div>
        <form action="{{ route('stop_impersonate') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" style="background-color: #78350f; color: #ffffff; border: none; padding: 6px 14px; border-radius: 6px; font-weight: 600; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                <i class="fas fa-undo"></i> Kembalikan Akun Superadmin
            </button>
        </form>
    </div>
@endif

<div class="admin-layout">
    
    {{-- Sidebar --}}
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            @if(auth()->check() && auth()->user()->role === 'superadmin')
                <i class="fas fa-shield-alt" style="margin-right: 6px; color: #60a5fa;"></i> SUPERADMIN SYSTEM
            @elseif(auth()->check() && auth()->user()->role === 'puskesmas')
                PETUGAS PUSKESMAS
            @else
                ADMINISTRATOR SIG
            @endif
        </div>
        
        <div class="sidebar-menu">
            {{-- Dashboard Link --}}
            @if(auth()->check() && auth()->user()->role === 'superadmin')
                <div class="menu-group {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.dashboard') }}" class="menu-title" style="text-decoration: none; color: inherit; display: flex; justify-content: space-between; align-items: center;">
                        <span>Dashboard System</span>
                        <i class="fas fa-home"></i>
                    </a>
                </div>
            @elseif(auth()->check() && auth()->user()->role === 'puskesmas')
                <div class="menu-group {{ request()->routeIs('puskesmas.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('puskesmas.dashboard') }}" class="menu-title" style="text-decoration: none; color: inherit; display: flex; justify-content: space-between; align-items: center;">
                        <span>Dashboard</span>
                        <i class="fas fa-home"></i>
                    </a>
                </div>
            @else
                <div class="menu-group {{ request()->routeIs('dinkes.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dinkes.dashboard') }}" class="menu-title" style="text-decoration: none; color: inherit; display: flex; justify-content: space-between; align-items: center;">
                        <span>Dashboard</span>
                        <i class="fas fa-home"></i>
                    </a>
                </div>
            @endif

            @if(auth()->check() && auth()->user()->role === 'superadmin')
                {{-- Master Data System (SUPERADMIN) --}}
                <div class="menu-group {{ request()->is('superadmin/user*') || request()->is('superadmin/puskesmas*') ? 'active' : '' }}">
                    <div class="menu-title" onclick="toggleMenu(this)">
                        <span>Master Control</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="menu-items">
                        <a href="{{ route('superadmin.user') }}" class="menu-item {{ request()->routeIs('superadmin.user') ? 'active' : '' }}">Kelola User System</a>
                        <a href="{{ route('superadmin.puskesmas') }}" class="menu-item {{ request()->routeIs('superadmin.puskesmas') ? 'active' : '' }}">Data Puskesmas & Koordinat</a>
                    </div>
                </div>

                {{-- Akses Cepat Dinkes (SUPERADMIN) --}}
                <div class="menu-group {{ request()->is('dinkes*') ? 'active' : '' }}">
                    <div class="menu-title" onclick="toggleMenu(this)">
                        <span>Data Kesehatan & Peta</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="menu-items">
                        <a href="{{ route('dinkes.dashboard') }}" class="menu-item {{ request()->routeIs('dinkes.dashboard') ? 'active' : '' }}">Dashboard Dinkes & Peta</a>
                        <a href="{{ route('dinkes.indikator') }}" class="menu-item {{ request()->routeIs('dinkes.indikator') ? 'active' : '' }}">Target Capaian Indikator</a>
                        <a href="{{ route('dinkes.kepadatan') }}" class="menu-item {{ request()->routeIs('dinkes.kepadatan') ? 'active' : '' }}">Kepadatan Penduduk</a>
                        <a href="{{ route('dinkes.artikel') }}" class="menu-item {{ request()->routeIs('dinkes.artikel*') ? 'active' : '' }}">Artikel & Berita</a>
                        <a href="{{ route('dinkes.kasus_pneumonia') }}" class="menu-item {{ request()->routeIs('dinkes.kasus_pneumonia*') ? 'active' : '' }}">Kasus Pneumonia Balita</a>
                        <a href="{{ route('dinkes.faktor_risiko', 'imunisasi') }}" class="menu-item {{ request()->is('dinkes/faktor-risiko*') ? 'active' : '' }}">Data Faktor Risiko</a>
                    </div>
                </div>
            @elseif(auth()->check() && auth()->user()->role === 'dinkes')
                {{-- Master Data (DINKES) --}}
                <div class="menu-group {{ request()->is('dinkes/indikator-tahunan*') || request()->is('dinkes/puskesmas*') || request()->is('dinkes/user*') || request()->is('dinkes/kepadatan-penduduk*') || request()->is('dinkes/artikel*') ? 'active' : '' }}">
                    <div class="menu-title" onclick="toggleMenu(this)">
                        <span>Master Data</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="menu-items">
                        <a href="{{ route('dinkes.indikator') }}" class="menu-item {{ request()->routeIs('dinkes.indikator') ? 'active' : '' }}">Target Capaian Indikator Tahunan</a>
                        <a href="{{ route('dinkes.puskesmas') }}" class="menu-item {{ request()->routeIs('dinkes.puskesmas') ? 'active' : '' }}">Puskesmas</a>
                        <a href="{{ route('dinkes.user') }}" class="menu-item {{ request()->routeIs('dinkes.user') ? 'active' : '' }}">User</a>
                        <a href="{{ route('dinkes.kepadatan') }}" class="menu-item {{ request()->routeIs('dinkes.kepadatan') ? 'active' : '' }}">Kepadatan Penduduk</a>
                        <a href="{{ route('dinkes.artikel') }}" class="menu-item {{ request()->routeIs('dinkes.artikel*') ? 'active' : '' }}">Artikel & Berita</a>
                    </div>
                </div>
            @endif

            @if(auth()->check() && auth()->user()->role !== 'superadmin')
                {{-- Data Kasus --}}
                <div class="menu-group {{ request()->is('dinkes/kasus-pneumonia*') || request()->is('puskesmas/kasus-pneumonia*') ? 'active' : '' }}">
                    <div class="menu-title" onclick="toggleMenu(this)">
                        <span>Data Kasus</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="menu-items">
                        @if(auth()->check() && auth()->user()->role === 'puskesmas')
                            <a href="{{ route('puskesmas.kasus_pneumonia') }}" class="menu-item {{ request()->routeIs('puskesmas.kasus_pneumonia*') ? 'active' : '' }}">Kasus Pneumonia pada Balita</a>
                        @else
                            <a href="{{ route('dinkes.kasus_pneumonia') }}" class="menu-item {{ request()->routeIs('dinkes.kasus_pneumonia*') ? 'active' : '' }}">Kasus Pneumonia pada Balita</a>
                        @endif
                    </div>
                </div>

                {{-- Data Faktor Risiko --}}
                @if(auth()->check() && auth()->user()->role === 'puskesmas')
                    <div class="menu-group {{ request()->is('puskesmas/faktor-risiko*') ? 'active' : '' }}">
                        <div class="menu-title" onclick="toggleMenu(this)">
                            <span>Data Faktor Risiko</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="menu-items">
                            <a href="{{ route('puskesmas.faktor_risiko', 'imunisasi') }}" class="menu-item {{ request()->is('puskesmas/faktor-risiko/imunisasi*') ? 'active' : '' }}">Persentase Imunisasi Dasar Lengkap</a>
                            <a href="{{ route('puskesmas.faktor_risiko', 'pcv') }}" class="menu-item {{ request()->is('puskesmas/faktor-risiko/pcv*') ? 'active' : '' }}">Persentase Vaksinasi PCV</a>
                            <a href="{{ route('puskesmas.faktor_risiko', 'asi') }}" class="menu-item {{ request()->is('puskesmas/faktor-risiko/asi*') ? 'active' : '' }}">Persentase Pemberian ASI Eksklusif</a>
                            <a href="{{ route('puskesmas.faktor_risiko', 'gizi_buruk') }}" class="menu-item {{ request()->is('puskesmas/faktor-risiko/gizi_buruk*') ? 'active' : '' }}">Prevalensi Balita Gizi Buruk (Underweight)</a>
                        </div>
                    </div>
                @elseif(auth()->check() && auth()->user()->role === 'dinkes')
                    <div class="menu-group {{ request()->is('dinkes/faktor-risiko*') ? 'active' : '' }}">
                        <div class="menu-title" onclick="toggleMenu(this)">
                            <span>Data Faktor Risiko</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="menu-items">
                            <a href="{{ route('dinkes.faktor_risiko', 'imunisasi') }}" class="menu-item {{ request()->is('dinkes/faktor-risiko/imunisasi*') ? 'active' : '' }}">Persentase Imunisasi Dasar Lengkap</a>
                            <a href="{{ route('dinkes.faktor_risiko', 'pcv') }}" class="menu-item {{ request()->is('dinkes/faktor-risiko/pcv*') ? 'active' : '' }}">Persentase Vaksinasi PCV</a>
                            <a href="{{ route('dinkes.faktor_risiko', 'asi') }}" class="menu-item {{ request()->is('dinkes/faktor-risiko/asi*') ? 'active' : '' }}">Persentase Pemberian ASI Eksklusif</a>
                            <a href="{{ route('dinkes.faktor_risiko', 'gizi_buruk') }}" class="menu-item {{ request()->is('dinkes/faktor-risiko/gizi_buruk*') ? 'active' : '' }}">Prevalensi Balita Gizi Buruk (Underweight)</a>
                        </div>
                    </div>
                @endif

                @if(auth()->check() && auth()->user()->role === 'dinkes')
                    {{-- Laporan (HANYA DINKES) --}}
                    <div class="menu-group">
                        <div class="menu-title" onclick="toggleMenu(this)">
                            <span>Laporan</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="menu-items">
                            <a href="#" class="menu-item">Kasus Pneumonia pada Balita</a>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </aside>

    {{-- Main Area --}}
    <main class="admin-main">
        
        {{-- Topbar --}}
        <header class="admin-topbar">
            <div class="topbar-left">
                @yield('breadcrumb')
            </div>
            
            <div class="topbar-right">
                <div class="user-profile" style="display: flex; align-items: center; gap: 8px;">
                    <div class="avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span style="font-size: 0.88rem; font-weight: 600; color: #334155;">
                        {{ auth()->user()->name ?? 'User' }}
                        <small style="color: #64748b; font-weight: 400;">({{ ucfirst(auth()->user()->role ?? '') }})</small>
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </header>

        {{-- Content --}}
        <div class="admin-content">
            @yield('content')
        </div>
        
    </main>

</div>

<script>
    function toggleMenu(element) {
        const group = element.parentElement;
        group.classList.toggle('active');
    }
</script>

@stack('scripts')
</body>
</html>
