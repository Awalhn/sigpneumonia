@extends('layouts.app')

@section('title', $artikel->judul . ' - SIG Pneumonia pada Balita')

@section('content')
    {{-- Page Header --}}
    <div class="page-header" style="padding: 2.5rem 0 2rem 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #2563eb; color: white; border-radius: 9999px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; margin-bottom: 0.75rem;">
                {{ $artikel->kategori }}
            </span>
            <h1 style="font-size: clamp(1.6rem, 3vw, 2.4rem); font-weight: 800; line-height: 1.3; margin: 0 0 1rem 0; color: white;">
                {{ $artikel->judul }}
            </h1>
            <div style="display: flex; gap: 1.5rem; font-size: 0.9rem; color: #cbd5e1; flex-wrap: wrap; align-items: center;">
                <span><i class="fas fa-calendar-alt" style="margin-right: 6px; color: #60a5fa;"></i> {{ \Carbon\Carbon::parse($artikel->tanggal)->translatedFormat('d F Y') }}</span>
                <span><i class="fas fa-user-edit" style="margin-right: 6px; color: #60a5fa;"></i> {{ $artikel->penulis }}</span>
                <span><i class="fas fa-eye" style="margin-right: 6px; color: #60a5fa;"></i> {{ number_format($artikel->views, 0, ',', '.') }}x dilihat</span>
            </div>
        </div>
    </div>

    <div style="padding: 2.5rem 0 4rem 0; background: #ffffff; min-height: 60vh;">
        <div class="container">
            {{-- Cover Image --}}
            @if($artikel->gambar)
                <div style="margin-bottom: 2.5rem; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.08);">
                    <img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}" style="width: 100%; height: auto; max-height: 480px; object-fit: cover; display: block;">
                </div>
            @endif

            {{-- Summary Box --}}
            @if($artikel->ringkasan)
                <div style="background: #f8fafc; border-left: 4px solid #2563eb; padding: 1.25rem 1.75rem; border-radius: 0 10px 10px 0; margin-bottom: 2.5rem;">
                    <p style="margin: 0; font-size: 1.1rem; line-height: 1.7; color: #1e293b; font-weight: 500; font-style: italic; text-align: justify;">
                        "{{ $artikel->ringkasan }}"
                    </p>
                </div>
            @endif

            {{-- Full Body Content --}}
            <div class="artikel-body-content" style="font-size: 1.1rem; line-height: 1.85; color: #334155; margin-bottom: 3rem; text-align: justify; text-justify: inter-word;">
                @if($artikel->konten)
                    {!! nl2br(e($artikel->konten)) !!}
                @else
                    <p style="color: #64748b;">(Belum ada uraian isi konten tambahan untuk artikel ini.)</p>
                @endif
            </div>

            <div style="border-top: 1px solid #e2e8f0; padding-top: 2rem; margin-bottom: 1rem;">
                <a href="{{ route('artikel') }}" class="btn" style="background: #f1f5f9; color: #1e293b; padding: 0.65rem 1.75rem; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #cbd5e1; transition: all 0.2s;">
                    <i class="fas fa-arrow-left"></i> Kembali ke Artikel & Berita
                </a>
            </div>

            {{-- Related Articles --}}
            @if(isset($relatedArtikels) && $relatedArtikels->count() > 0)
                <div style="margin-top: 4rem;">
                    <h3 style="font-size: 1.4rem; font-weight: 700; color: #0f172a; margin-bottom: 1.5rem;">
                        Artikel & Berita Lainnya
                    </h3>
                    <div class="artikel-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
                        @foreach($relatedArtikels as $rel)
                            <a href="{{ route('artikel.detail', $rel->slug) }}" style="text-decoration: none; color: inherit; display: block;">
                                <article class="artikel-card" style="height: 100%;">
                                    @if($rel->gambar)
                                        <div class="artikel-card-image" style="background-image: url('{{ asset($rel->gambar) }}'); background-size: cover; background-position: center; min-height: 150px;"></div>
                                    @else
                                        <div class="artikel-card-image" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); display: flex; align-items: center; justify-content: center; min-height: 150px;">
                                            <i class="fas fa-newspaper" style="font-size: 2.5rem; color: rgba(255,255,255,0.4);"></i>
                                        </div>
                                    @endif
                                    <div class="artikel-card-body">
                                        <span class="artikel-card-category">{{ $rel->kategori }}</span>
                                        <h4 class="artikel-card-title" style="font-size: 1rem; margin-bottom: 0.5rem;">{{ $rel->judul }}</h4>
                                        <div class="artikel-card-meta" style="font-size: 0.8rem;">
                                            <span><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($rel->tanggal)->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </article>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
