@extends('layouts.app')

@section('title', 'Artikel & Berita - SIG Pneumonia pada Balita')

@section('content')
    {{-- Page Header --}}
    <div class="page-header">
        <h1><i class="fas fa-newspaper"></i> Artikel & Berita</h1>
        <p>Informasi terkini seputar pneumonia pada balita di Kabupaten Jember</p>
    </div>

    <div class="artikel-page">
        <div class="container">
            {{-- Search & Filter --}}
            <div class="ringkasan-header" style="margin-bottom: 2rem;">
                <div class="filter-group">
                    <div style="position: relative;">
                        <input type="text" placeholder="Cari artikel..."
                               style="padding: 0.5rem 1rem 0.5rem 2.5rem; border: 2px solid var(--gray-200); border-radius: var(--radius-lg); font-family: var(--font-primary); font-size: 0.875rem; width: 300px; outline: none; transition: border-color 0.15s ease;"
                               onfocus="this.style.borderColor='var(--primary-400)'"
                               onblur="this.style.borderColor='var(--gray-200)'">
                        <i class="fas fa-search" style="position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); color: var(--gray-400);"></i>
                    </div>
                </div>
                <div class="filter-group">
                    <select class="filter-select">
                        <option value="">Semua Kategori</option>
                        <option value="edukasi">Edukasi</option>
                        <option value="berita">Berita</option>
                        <option value="penelitian">Penelitian</option>
                        <option value="tips">Tips</option>
                    </select>
                </div>
            </div>

            {{-- Artikel Grid --}}
            <div class="artikel-grid">
                @forelse($artikels as $index => $artikel)
                <a href="{{ route('artikel.detail', $artikel->slug) }}" style="text-decoration: none; color: inherit; display: block;">
                    <article class="artikel-card animate-fade-in-up animation-delay-{{ ($index % 3) + 1 }}" style="height: 100%; transition: transform 0.25s ease, box-shadow 0.25s ease; cursor: pointer;">
                        @if($artikel->gambar)
                            <div class="artikel-card-image" style="background-image: url('{{ asset($artikel->gambar) }}'); background-size: cover; background-position: center; min-height: 180px;"></div>
                        @else
                            <div class="artikel-card-image" style="background: linear-gradient(135deg, hsl({{ 230 + ($index * 15) }}, 60%, 65%), hsl({{ 240 + ($index * 15) }}, 70%, 80%)); display: flex; align-items: center; justify-content: center; min-height: 180px;">
                                <i class="fas {{ $artikel->kategori === 'Edukasi' ? 'fa-book-medical' : ($artikel->kategori === 'Berita' ? 'fa-bullhorn' : ($artikel->kategori === 'Penelitian' ? 'fa-flask' : 'fa-lightbulb')) }}"
                                   style="font-size: 3rem; color: rgba(255,255,255,0.4);"></i>
                            </div>
                        @endif
                        <div class="artikel-card-body">
                            <span class="artikel-card-category">{{ $artikel->kategori }}</span>
                            <h3 class="artikel-card-title" style="color: #0f172a;">{{ $artikel->judul }}</h3>
                            <p class="artikel-card-excerpt" style="color: #475569;">{{ $artikel->ringkasan }}</p>
                            <div class="artikel-card-meta">
                                <span><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($artikel->tanggal)->translatedFormat('d M Y') }}</span>
                                <span><i class="fas fa-user"></i> {{ $artikel->penulis }}</span>
                            </div>
                            <div style="margin-top: 1rem; font-size: 0.875rem; font-weight: 700; color: #2563eb; display: flex; align-items: center; gap: 6px;">
                                <span>Baca Selengkapnya</span>
                                <i class="fas fa-arrow-right" style="font-size: 0.8rem;"></i>
                            </div>
                        </div>
                    </article>
                </a>
                @empty
                <div style="grid-column: 1 / -1; text-align: center; color: var(--gray-500); padding: 3rem 0;">
                    <i class="fas fa-newspaper" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                    <p>Belum ada artikel & berita yang dipublikasikan.</p>
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div style="display: flex; justify-content: center; margin-top: 2.5rem; gap: 0.5rem;">
                <button class="btn btn-primary" style="width: 36px; height: 36px; padding: 0; border-radius: var(--radius-md); font-size: 0.875rem;">1</button>
                <button class="btn btn-secondary" style="width: 36px; height: 36px; padding: 0; border-radius: var(--radius-md); font-size: 0.875rem;">2</button>
                <button class="btn btn-secondary" style="width: 36px; height: 36px; padding: 0; border-radius: var(--radius-md); font-size: 0.875rem;">3</button>
                <button class="btn btn-secondary" style="width: 36px; height: 36px; padding: 0; border-radius: var(--radius-md); font-size: 0.875rem;"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
@endsection
