<!-- 1. KPI Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-viruses"></i>
        </div>
        <div>
            <div id="valTotalKasusLabel" style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Total Kasus ({{ $tahun }})</div>
            <div id="valTotalKasus" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ number_format($totalKasus, 0, ',', '.') }}</div>
        </div>
    </div>
    
    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-bullseye"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Cakupan Penemuan</div>
            <div id="valCakupan" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ $cakupanPersen }}%</div>
        </div>
    </div>

    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Prioritas Tinggi (Kec)</div>
            <div id="valPrioritas" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ $jmlPrioritasTinggi }}</div>
        </div>
    </div>

    <div class="admin-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-clipboard-check"></i>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Status Lapor Bulan Ini</div>
            <div id="valStatusLapor" style="font-size: 1.5rem; font-weight: 700; color: #111827;">{{ $pkmReported }}/{{ $totalPuskesmas }} <span style="font-size: 0.9rem; font-weight: normal; color: #6b7280;">({{ $persentasePelaporan }}%)</span></div>
        </div>
    </div>
</div>

<!-- 2. Charts -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
    <!-- Line Chart -->
    <div class="admin-card">
        <h3 id="trenTitle" style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Tren Kasus Pneumonia ({{ $tahun }})</h3>
        <div style="height: 300px; width: 100%;">
            <canvas id="trenChart" data-chart='@json($trenBulanan)'></canvas>
        </div>
    </div>

    <!-- Donut Chart -->
    <div class="admin-card">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Demografi Pasien</h3>
        <div style="height: 300px; width: 100%; display: flex; justify-content: center;">
            <canvas id="umurChart" data-chart='@json($kasusUmur)'></canvas>
        </div>
    </div>
</div>

<!-- 3. Leaderboards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
    <!-- Semua Puskesmas -->
    <div class="admin-card" style="display: flex; flex-direction: column;">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Peringkat Puskesmas (Kasus Tertinggi)</h3>
        <div style="flex-grow: 1; overflow-y: auto; max-height: 350px; padding-right: 0.5rem;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600;">Puskesmas</th>
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600; text-align: right;">Total Kasus</th>
                    </tr>
                </thead>
                <tbody id="tbodyPeringkatKasus">
                    @forelse($peringkatPuskesmas as $pkm)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.75rem 0.5rem; color: #4b5563;">{{ $pkm->puskesmas->nama_puskesmas ?? '-' }}</td>
                            <td style="padding: 0.75rem 0.5rem; color: #dc2626; font-weight: 700; text-align: right;">{{ number_format($pkm->kasus, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="padding: 1rem; text-align: center; color: #6b7280;">Belum ada data kasus</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Cakupan Penemuan Puskesmas -->
    <div class="admin-card" style="display: flex; flex-direction: column;">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Cakupan Penemuan (%)</h3>
        <div style="flex-grow: 1; overflow-y: auto; max-height: 350px; padding-right: 0.5rem;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600;">Puskesmas</th>
                        <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600; text-align: right;">Cakupan</th>
                    </tr>
                </thead>
                <tbody id="tbodyPeringkatCakupan">
                    @forelse($peringkatCakupan as $pkm)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.75rem 0.5rem; color: #4b5563;">{{ $pkm->puskesmas->nama_puskesmas ?? '-' }}</td>
                            <td style="padding: 0.75rem 0.5rem; color: #059669; font-weight: 700; text-align: right;">{{ number_format($pkm->cakupan_persen, 1, ',', '.') }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="padding: 1rem; text-align: center; color: #6b7280;">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Priority Status -->
    <div class="admin-card" style="max-height: 400px; overflow-y: auto;">
        <h3 style="margin-top: 0; margin-bottom: 1rem; color: #374151; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 0.5rem;">Status Prioritas Kecamatan</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600;">Kecamatan</th>
                    <th style="padding: 0.75rem 0.5rem; color: #6b7280; font-weight: 600; text-align: right;">Status</th>
                </tr>
            </thead>
            <tbody id="tbodyPrioritasKecamatan">
                @forelse($daftarPrioritas as $kec)
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <td style="padding: 0.75rem 0.5rem; color: #374151;">{{ $kec['kecamatan'] }}</td>
                    <td style="padding: 0.75rem 0.5rem; text-align: right;">
                        @if($kec['kategori'] === 'Tinggi')
                            <span style="background: #fee2e2; color: #dc2626; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Tinggi</span>
                        @elseif($kec['kategori'] === 'Sedang')
                            <span style="background: #fef3c7; color: #d97706; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Sedang</span>
                        @else
                            <span style="background: #d1fae5; color: #059669; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Rendah</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="padding: 1rem; text-align: center; color: #9ca3af;">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

