{{-- Quick Stats Grid --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-title">Status Laporan Kasus Bulanan ({{ $tahun }})</div>
        <div class="stat-value">{{ $bulanTerisi }} <span style="color: #cbd5e1; font-weight: 400; font-size: 1.5rem;">/ 12 Bulan</span></div>
        <div class="stat-subtitle">
            @php $pctBulan = ($bulanTerisi / 12) * 100; @endphp
            <div class="progress-bar-bg">
                <div style="width: {{ $pctBulan }}%; background: #3b82f6; height: 100%;"></div>
            </div>
            <div style="margin-top: 0.5rem;">{{ 12 - $bulanTerisi }} bulan belum dilaporkan</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fff7ed; color: #f97316;">
            <i class="fas fa-clipboard-check"></i>
        </div>
        <div class="stat-title">Status Laporan Faktor Risiko ({{ $tahun }})</div>
        <div class="stat-value">{{ $risikoTerisi }} <span style="color: #cbd5e1; font-weight: 400; font-size: 1.5rem;">/ 4 Kategori</span></div>
        <div class="stat-subtitle">
            @php $pctRisiko = ($risikoTerisi / 4) * 100; @endphp
            <div class="progress-bar-bg">
                <div style="width: {{ $pctRisiko }}%; background: #f97316; height: 100%;"></div>
            </div>
            <div style="margin-top: 0.5rem;">{{ 4 - $risikoTerisi }} kategori belum dilaporkan</div>
        </div>
    </div>
</div>

{{-- Main Grid --}}
<div class="main-grid">
    
    {{-- Checklist Kasus Bulanan --}}
    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title">
                <i class="fas fa-list-ol" style="color: #3b82f6;"></i> Checklist Kasus Bulanan ({{ $tahun }})
            </h3>
        </div>
        <div class="content-card-body">
            <ul class="status-list">
                @foreach($statusBulan as $bulan => $data)
                <li class="status-item">
                    <div class="status-label">
                        <span style="display: inline-block; width: 24px; color: #94a3b8; font-weight: 400;">{{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}</span>
                        {{ $data['nama'] }}
                    </div>
                    @if($data['terisi'])
                        <span class="status-badge success"><i class="fas fa-check"></i> Selesai</span>
                    @else
                        <a href="{{ route('puskesmas.kasus_pneumonia') }}" class="btn-action-fill"><i class="fas fa-pen"></i> Isi Laporan</a>
                    @endif
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Checklist Faktor Risiko Tahunan --}}
    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title">
                <i class="fas fa-tasks" style="color: #f97316;"></i> Checklist Faktor Risiko Tahunan ({{ $tahun }})
            </h3>
        </div>
        <div class="content-card-body">
            
            @if($risikoTerisi < 4)
            <div class="alert-box alert-warning">
                <strong><i class="fas fa-exclamation-triangle"></i> Perhatian:</strong> Harap lengkapi semua data faktor risiko untuk tahun {{ $tahun }} agar perhitungan skoring prioritas Dinkes dapat berjalan akurat.
            </div>
            @else
            <div class="alert-box alert-success">
                <strong><i class="fas fa-check-circle"></i> Sempurna!</strong> Seluruh data faktor risiko tahun {{ $tahun }} telah terisi. Terima kasih atas laporan Anda.
            </div>
            @endif

            <ul class="status-list">
                <li class="status-item">
                    <div class="status-label">
                        <i class="fas fa-syringe" style="color: #64748b; width: 16px;"></i> Imunisasi Dasar Lengkap
                    </div>
                    @if($statusRisiko['imunisasi'])
                        <span class="status-badge success"><i class="fas fa-check"></i> Selesai</span>
                    @else
                        <a href="{{ route('puskesmas.faktor_risiko', 'imunisasi') }}" class="btn-action-fill"><i class="fas fa-pen"></i> Isi Data</a>
                    @endif
                </li>
                <li class="status-item">
                    <div class="status-label">
                        <i class="fas fa-shield-virus" style="color: #64748b; width: 16px;"></i> Vaksinasi PCV
                    </div>
                    @if($statusRisiko['pcv'])
                        <span class="status-badge success"><i class="fas fa-check"></i> Selesai</span>
                    @else
                        <a href="{{ route('puskesmas.faktor_risiko', 'pcv') }}" class="btn-action-fill"><i class="fas fa-pen"></i> Isi Data</a>
                    @endif
                </li>
                <li class="status-item">
                    <div class="status-label">
                        <i class="fas fa-baby" style="color: #64748b; width: 16px;"></i> ASI Eksklusif
                    </div>
                    @if($statusRisiko['asi'])
                        <span class="status-badge success"><i class="fas fa-check"></i> Selesai</span>
                    @else
                        <a href="{{ route('puskesmas.faktor_risiko', 'asi') }}" class="btn-action-fill"><i class="fas fa-pen"></i> Isi Data</a>
                    @endif
                </li>
                <li class="status-item">
                    <div class="status-label">
                        <i class="fas fa-weight" style="color: #64748b; width: 16px;"></i> Balita Gizi Buruk
                    </div>
                    @if($statusRisiko['gizi'])
                        <span class="status-badge success"><i class="fas fa-check"></i> Selesai</span>
                    @else
                        <a href="{{ route('puskesmas.faktor_risiko', 'gizi_buruk') }}" class="btn-action-fill"><i class="fas fa-pen"></i> Isi Data</a>
                    @endif
                </li>
            </ul>
        </div>
    </div>

</div>
