        <table class="admin-table admin-table-rekapan" id="risikoTable" style="min-width: 1200px;">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 50px;">No</th>
                    <th rowspan="2">Kecamatan</th>
                    @if($tingkatLaporan === 'puskesmas')
                    <th rowspan="2">Puskesmas</th>
                    @endif
                    
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                    <th colspan="3" style="text-align: center;">Imunisasi Dasar Lengkap</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                    <th colspan="3" style="text-align: center;">ASI Eksklusif</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                    <th colspan="3" style="text-align: center;">Vaksinasi PCV</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                    <th colspan="3" style="text-align: center;">Balita Gizi Buruk (Underweight)</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'kepadatan')
                    <th style="text-align: center;" rowspan="2">Kepadatan Penduduk (Jiwa/km²)</th>
                    @endif
                </tr>
                <tr>
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran (Surviving Infant)</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran (Surviving Infant)</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                    @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                    <th style="text-align: center; font-size: 0.8rem;">Sasaran</th>
                    <th style="text-align: center; font-size: 0.8rem;">Capaian</th>
                    <th style="text-align: center; font-size: 0.8rem;">%</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($dataLaporan as $index => $row)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $row['kecamatan'] }}</td>
                        @if($tingkatLaporan === 'puskesmas')
                        <td>{{ $row['puskesmas']->nama_puskesmas }}</td>
                        @endif
                        
                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'imunisasi')
                        <td style="text-align: right;">{{ number_format($row['imunisasi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['imunisasi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['imunisasi']['persentase'], 1, ',', '') }}%</td>
                        @endif
                        
                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'asi')
                        <td style="text-align: right;">{{ number_format($row['asi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['asi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['asi']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'pcv')
                        <td style="text-align: right;">{{ number_format($row['pcv']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['pcv']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['pcv']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'gizi')
                        <td style="text-align: right;">{{ number_format($row['gizi']['sasaran'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($row['gizi']['capaian'], 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['gizi']['persentase'], 1, ',', '') }}%</td>
                        @endif

                        @if($jenisFaktor === 'semua' || $jenisFaktor === 'kepadatan')
                        <td style="text-align: center; font-weight: bold;">{{ number_format($row['kepadatan']['persentase'], 0, ',', '.') }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $jenisFaktor === 'semua' ? ($tingkatLaporan === 'puskesmas' ? 16 : 15) : ($tingkatLaporan === 'puskesmas' ? 6 : 5) }}" style="text-align: center; padding: 2rem;">Belum ada data faktor risiko untuk tahun ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
