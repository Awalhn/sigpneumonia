        <table class="admin-table admin-table-rekapan" id="prioritasTable" style="min-width: 1000px;">
            <thead>
                <tr>
                    <th style="width: 50px;">No (Rank)</th>
                    <th>Kecamatan</th>
                    <th style="text-align: center;">Skor IR</th>
                    <th style="text-align: center;">Skor Imunisasi</th>
                    <th style="text-align: center;">Skor ASI</th>
                    <th style="text-align: center;">Skor PCV</th>
                    <th style="text-align: center;">Skor Gizi</th>
                    <th style="text-align: center;">Skor Kepadatan</th>
                    <th style="text-align: center; background-color: #e2e8f0;">Total Skor</th>
                    <th style="text-align: center;">Status Kategori</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($dataLaporan['data']) && count($dataLaporan['data']) > 0)
                    @foreach($dataLaporan['data'] as $index => $row)
                        <tr>
                            <td style="text-align: center; font-weight: bold;">{{ $index + 1 }}</td>
                            <td style="font-weight: 600;">{{ $row['nama'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_ir'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_idl'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_asi'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_pcv'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_gizi'] }}</td>
                            <td style="text-align: center;">{{ $row['skor_kepadatan'] }}</td>
                            <td style="text-align: center; font-weight: bold; background-color: #f8fafc; font-size: 1.1rem;">{{ $row['total_skor'] }}</td>
                            <td style="text-align: center;">
                                @if($row['kategori'] === 'Tinggi')
                                    <span style="background-color: #fee2e2; color: #ef4444; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Tinggi (Merah)</span>
                                @elseif($row['kategori'] === 'Sedang')
                                    <span style="background-color: #fef3c7; color: #f59e0b; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Sedang (Kuning)</span>
                                @else
                                    <span style="background-color: #dcfce7; color: #22c55e; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.85rem;">Rendah (Hijau)</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 2rem;">Belum ada data untuk menghasilkan skor prioritas pada tahun ini. Pastikan data kasus dan faktor risiko telah diisi.</td>
                    </tr>
                @endif
            </tbody>
        </table>
