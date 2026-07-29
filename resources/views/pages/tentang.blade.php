@extends('layouts.app')

@section('title', 'Tentang - SIG Pneumonia pada Balita')

@section('content')
    {{-- Tentang Hero --}}
    <div class="tentang-page">
        <div class="container">
            <div class="tentang-hero">
                <h1>Tentang Sistem</h1>
                <p>
                    Sistem Informasi Geografis Pneumonia pada Balita merupakan platform berbasis web
                    yang dikembangkan untuk mendukung pengambilan keputusan dalam penanganan kasus
                    pneumonia balita di Kabupaten Jember.
                </p>
            </div>

            <div class="tentang-content">
                {{-- Latar Belakang --}}
                <div class="tentang-card animate-fade-in-up">
                    <h3><i class="fas fa-info-circle"></i> Latar Belakang</h3>
                    <p>
                        Pneumonia merupakan salah satu penyebab utama kematian pada balita di Indonesia.
                        Kabupaten Jember, sebagai salah satu kabupaten dengan populasi besar di Jawa Timur,
                        menghadapi tantangan dalam memetakan dan menangani penyebaran kasus pneumonia pada balita.
                    </p>
                    <br>
                    <p>
                        Sistem Informasi Geografis (SIG) ini dikembangkan untuk membantu Dinas Kesehatan
                        Kabupaten Jember dalam memvisualisasikan data kasus, mengidentifikasi daerah rawan,
                        dan merencanakan intervensi secara lebih efektif dan tepat sasaran.
                    </p>
                </div>

                {{-- Tujuan --}}
                <div class="tentang-card animate-fade-in-up animation-delay-1">
                    <h3><i class="fas fa-bullseye"></i> Tujuan Sistem</h3>
                    <ul>
                        <li>Memetakan sebaran kasus pneumonia balita di setiap kecamatan Kabupaten Jember</li>
                        <li>Menyediakan data dan visualisasi yang akurat untuk pengambilan keputusan</li>
                        <li>Mengidentifikasi daerah prioritas intervensi berdasarkan data spasial</li>
                        <li>Memudahkan pemantauan tren kasus pneumonia secara berkala</li>
                        <li>Mendukung program pencegahan dan penanganan pneumonia yang lebih efektif</li>
                    </ul>
                </div>

                {{-- Fitur --}}
                <div class="tentang-card animate-fade-in-up animation-delay-2">
                    <h3><i class="fas fa-cogs"></i> Fitur Utama</h3>
                    <ul>
                        <li><strong>Pemetaan Interaktif</strong> — Peta choropleth sebaran kasus per kecamatan menggunakan Leaflet.js</li>
                        <li><strong>Dashboard Statistik</strong> — Ringkasan data kasus dan indikator kesehatan</li>
                        <li><strong>Grafik & Visualisasi</strong> — Grafik tren, perbandingan, dan distribusi kasus</li>
                        <li><strong>Multi-Layer Analisis</strong> — Analisis berdasarkan berbagai indikator (IR, imunisasi, dll.)</li>
                        <li><strong>Prioritas Intervensi</strong> — Identifikasi otomatis daerah prioritas penanganan</li>
                    </ul>
                </div>

                {{-- Sumber Data --}}
                <div class="tentang-card animate-fade-in-up animation-delay-3">
                    <h3><i class="fas fa-database"></i> Sumber Data</h3>
                    <p>
                        Data yang digunakan dalam sistem ini bersumber dari:
                    </p>
                    <ul>
                        <li>Laporan bulanan Puskesmas di Kabupaten Jember</li>
                        <li>Profil Kesehatan Kabupaten Jember</li>
                        <li>Badan Pusat Statistik (BPS) Kabupaten Jember</li>
                        <li>Dinas Kesehatan Provinsi Jawa Timur</li>
                        <li>Kementerian Kesehatan Republik Indonesia</li>
                    </ul>
                </div>
            </div>

            {{-- Pengembang --}}
            <div style="margin-top: 3rem;">
                <div class="tentang-card animate-fade-in-up" style="text-align: center;">
                    <h3 style="justify-content: center;"><i class="fas fa-users"></i> Pengembang</h3>
                    <p style="max-width: 600px; margin: 0 auto;">
                        Sistem ini dikembangkan oleh tim pengembang bekerja sama dengan
                        Dinas Kesehatan Kabupaten Jember sebagai upaya pemanfaatan teknologi
                        informasi dalam peningkatan kualitas layanan kesehatan masyarakat.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
