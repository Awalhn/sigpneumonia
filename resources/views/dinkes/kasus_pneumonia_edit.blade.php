@extends('layouts.admin')

@section('title', 'Input Data Kasus Pneumonia pada Balita - ' . $namaBulan . ' ' . $tahun)

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('dinkes.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a> <span>></span> <a href="{{ route('dinkes.kasus_pneumonia.bulan', $tahun) }}" style="color: inherit; text-decoration: underline;">{{ $tahun }}</a> <span>></span> {{ $namaBulan }}
    </div>
@endsection

@section('content')
<div class="admin-card">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 1.5rem;">Input Data Kasus Pneumonia pada Balita</h2>

    <form action="{{ route('dinkes.kasus_pneumonia.update_bulan', ['tahun' => $tahun, 'bulan' => $bulan]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
            <div class="action-left" style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn-primary" style="padding: 0.6rem 2rem; font-weight: 600;">Simpan</button>
                <a href="{{ route('dinkes.kasus_pneumonia.bulan', $tahun) }}" class="btn-secondary" style="padding: 0.6rem 2rem; text-decoration: none; display: inline-block; text-align: center; font-weight: 600; background-color: #e2e8f0; color: #475569; border: none;">Batal</a>
            </div>

            <div class="action-right">
                <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
            </div>
        </div>

        <div class="table-scroll-container">
            <table class="admin-table" id="kasusTable" style="min-width: 2100px;">
                <thead>
                    <tr>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; width: 40px;">No</th>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; min-width: 150px;">Puskesmas</th>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; width: 110px;">Populasi Balita</th>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; width: 130px;">Target Penemuan Kasus Pneumonia</th>
                        <th colspan="15" style="text-align: center; background-color: #0284c7; color: white;">Total Penemuan (0-59 bln)</th>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; width: 90px;">Jumlah Kematian</th>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; width: 100px;">Incidence Rate</th>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; width: 100px;">Cakupan Penemuan</th>
                        <th rowspan="4" style="vertical-align: middle; text-align: center; width: 120px;">Verifikasi</th>
                    </tr>
                    <tr>
                        <th colspan="4" style="text-align: center; background-color: #0284c7; color: white;">Pneumonia</th>
                        <th colspan="4" style="text-align: center; background-color: #0284c7; color: white;">Pneumonia Berat</th>
                        <th colspan="6" style="text-align: center; background-color: #0284c7; color: white;">Jumlah</th>
                        <th rowspan="3" style="vertical-align: middle; text-align: center; background-color: #0284c7; color: white; width: 95px;">Total Pneumonia</th>
                    </tr>
                    <tr>
                        <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">&lt; 1 th</th>
                        <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">1-&lt;5 th</th>
                        <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">&lt; 1 th</th>
                        <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">1-&lt;5 th</th>
                        <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">&lt; 1 th</th>
                        <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">1-&lt;5 th</th>
                        <th colspan="2" style="text-align: center; background-color: #0284c7; color: white;">Sub Total</th>
                    </tr>
                    <tr>
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">L</th>
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">P</th>
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">L</th>
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">P</th>
                        
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">L</th>
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">P</th>
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">L</th>
                        <th style="text-align: center; background-color: #0369a1; color: white; min-width: 68px; width: 68px;">P</th>
                        
                        <th style="text-align: center; background-color: #0284c7; color: white; min-width: 68px; width: 68px;">L</th>
                        <th style="text-align: center; background-color: #0284c7; color: white; min-width: 68px; width: 68px;">P</th>
                        <th style="text-align: center; background-color: #0284c7; color: white; min-width: 68px; width: 68px;">L</th>
                        <th style="text-align: center; background-color: #0284c7; color: white; min-width: 68px; width: 68px;">P</th>
                        <th style="text-align: center; background-color: #0284c7; color: white; min-width: 68px; width: 68px;">L</th>
                        <th style="text-align: center; background-color: #0284c7; color: white; min-width: 68px; width: 68px;">P</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($puskesmasList as $index => $pkm)
                    @php
                        $rec = $existingRecords[$pkm->id] ?? null;
                        $popVal = ($rec && $rec->populasi_balita !== null) ? $rec->populasi_balita : ($populasiMasterMap[$pkm->id] ?? '');
                        $targetVal = ($rec && $rec->target_penemuan_kasus_pneumonia !== null) ? $rec->target_penemuan_kasus_pneumonia : ($targetMasterMap[$pkm->id] ?? '');
                    @endphp
                    <tr id="row-{{ $pkm->id }}">
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="font-weight: 600; color: #0f172a;">{{ $pkm->nama_puskesmas }}</td>
                        <td style="text-align: center; font-weight: 600; background-color: #f1f5f9; color: #334155;">
                            {{ ($popVal !== '' && $popVal !== null) ? number_format((float)$popVal, 0, ',', '.') : '-' }}
                            <input type="hidden" name="populasi_balita[{{ $pkm->id }}]" value="{{ $popVal }}" class="populasi-input" data-id="{{ $pkm->id }}">
                        </td>
                        <td style="text-align: center; font-weight: 600; background-color: #f1f5f9; color: #334155;">
                            {{ ($targetVal !== '' && $targetVal !== null) ? number_format((float)$targetVal, 0, ',', '.') : '-' }}
                            <input type="hidden" name="target_penemuan_kasus_pneumonia[{{ $pkm->id }}]" value="{{ $targetVal }}" class="target-input" data-id="{{ $pkm->id }}">
                        </td>
                        
                        <!-- Pneumonia -->
                        <td>
                            <input type="number" min="0" name="pneumonia_kurang_1_l[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_kurang_1_l) ? $rec->pneumonia_kurang_1_l : '' }}" class="form-control input-calc p-k1-l" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="pneumonia_kurang_1_p[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_kurang_1_p) ? $rec->pneumonia_kurang_1_p : '' }}" class="form-control input-calc p-k1-p" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="pneumonia_1_5_l[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_1_5_l) ? $rec->pneumonia_1_5_l : '' }}" class="form-control input-calc p-15-l" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="pneumonia_1_5_p[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_1_5_p) ? $rec->pneumonia_1_5_p : '' }}" class="form-control input-calc p-15-p" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>

                        <!-- Pneumonia Berat -->
                        <td>
                            <input type="number" min="0" name="pneumonia_berat_kurang_1_l[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_berat_kurang_1_l) ? $rec->pneumonia_berat_kurang_1_l : '' }}" class="form-control input-calc pb-k1-l" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="pneumonia_berat_kurang_1_p[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_berat_kurang_1_p) ? $rec->pneumonia_berat_kurang_1_p : '' }}" class="form-control input-calc pb-k1-p" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="pneumonia_berat_1_5_l[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_berat_1_5_l) ? $rec->pneumonia_berat_1_5_l : '' }}" class="form-control input-calc pb-15-l" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>
                        <td>
                            <input type="number" min="0" name="pneumonia_berat_1_5_p[{{ $pkm->id }}]" value="{{ ($rec && $rec->pneumonia_berat_1_5_p) ? $rec->pneumonia_berat_1_5_p : '' }}" class="form-control input-calc pb-15-p" data-id="{{ $pkm->id }}" oninput="calculateRow({{ $pkm->id }})">
                        </td>

                        <!-- Jumlah < 1th (L, P) -->
                        <td style="text-align: center; font-weight: 600; background-color: #f1f5f9;" id="j-k1-l-{{ $pkm->id }}">-</td>
                        <td style="text-align: center; font-weight: 600; background-color: #f1f5f9;" id="j-k1-p-{{ $pkm->id }}">-</td>
                        
                        <!-- Jumlah 1-<5th (L, P) -->
                        <td style="text-align: center; font-weight: 600; background-color: #f1f5f9;" id="j-15-l-{{ $pkm->id }}">-</td>
                        <td style="text-align: center; font-weight: 600; background-color: #f1f5f9;" id="j-15-p-{{ $pkm->id }}">-</td>

                        <!-- Sub Total (L, P) -->
                        <td style="text-align: center; font-weight: 700; background-color: #e2e8f0;" id="sub-l-{{ $pkm->id }}">-</td>
                        <td style="text-align: center; font-weight: 700; background-color: #e2e8f0;" id="sub-p-{{ $pkm->id }}">-</td>

                        <!-- Total Pneumonia -->
                        <td style="text-align: center; font-weight: 800; background-color: #fef08a; color: #854d0e;" id="tot-pneu-{{ $pkm->id }}">-</td>

                        <!-- Jumlah Kematian -->
                        <td>
                            <input type="number" min="0" name="jumlah_kematian[{{ $pkm->id }}]" value="{{ ($rec && $rec->jumlah_kematian) ? $rec->jumlah_kematian : '' }}" class="form-control kematian-input" oninput="calculateGrandTotal()">
                        </td>

                        <!-- IR & Cakupan -->
                        <td style="text-align: center; font-weight: 600; color: #1e293b;" id="ir-{{ $pkm->id }}">-</td>
                        <td style="text-align: center; font-weight: 600; color: #1e293b;" id="cakupan-{{ $pkm->id }}">-</td>

                        <!-- Tombol Verifikasi per Puskesmas -->
                        <td style="text-align: center; vertical-align: middle;">
                            <input type="hidden" name="is_verified[{{ $pkm->id }}]" id="is-verified-input-{{ $pkm->id }}" value="{{ ($rec && $rec->is_verified) ? '1' : '0' }}">
                            <button type="button" 
                                    id="btn-verifikasi-{{ $pkm->id }}" 
                                    class="btn-verifikasi {{ ($rec && $rec->is_verified) ? 'verifikasi-verified' : 'verifikasi-unverified' }}" 
                                    onclick="toggleRowVerification({{ $pkm->id }})"
                                    title="Klik untuk mengubah status verifikasi Puskesmas">
                                {{ ($rec && $rec->is_verified) ? 'Terverifikasi' : 'Belum Verifikasi' }}
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="23" style="text-align: center; color: #6b7280; padding: 2rem;">Tidak ada data puskesmas.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot id="tfoot-total">
                    <tr style="background-color: #f8fafc; font-weight: bold; border-top: 2px solid #cbd5e1;">
                        <td colspan="2" style="text-align: right; padding: 0.75rem 1rem;">Total Keseluruhan</td>
                        <td style="text-align: center; background-color: #f1f5f9; color: #334155; padding: 0.75rem 0.5rem;" id="grand-populasi">-</td>
                        <td style="text-align: center; background-color: #f1f5f9; color: #334155; padding: 0.75rem 0.5rem;" id="grand-target">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-p-k1-l">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-p-k1-p">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-p-15-l">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-p-15-p">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-pb-k1-l">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-pb-k1-p">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-pb-15-l">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-pb-15-p">-</td>
                        <td style="text-align: center; background-color: #f1f5f9; padding: 0.75rem 0.5rem;" id="grand-j-k1-l">-</td>
                        <td style="text-align: center; background-color: #f1f5f9; padding: 0.75rem 0.5rem;" id="grand-j-k1-p">-</td>
                        <td style="text-align: center; background-color: #f1f5f9; padding: 0.75rem 0.5rem;" id="grand-j-15-l">-</td>
                        <td style="text-align: center; background-color: #f1f5f9; padding: 0.75rem 0.5rem;" id="grand-j-15-p">-</td>
                        <td style="text-align: center; background-color: #e2e8f0; padding: 0.75rem 0.5rem;" id="grand-sub-l">-</td>
                        <td style="text-align: center; background-color: #e2e8f0; padding: 0.75rem 0.5rem;" id="grand-sub-p">-</td>
                        <td style="text-align: center; background-color: #fef08a; color: #854d0e; padding: 0.75rem 0.5rem;" id="grand-tot-pneu">-</td>
                        <td style="text-align: center; padding: 0.75rem 0.5rem;" id="grand-kematian">-</td>
                        <td style="text-align: center; color: #1e293b; padding: 0.75rem 0.5rem;" id="grand-ir">-</td>
                        <td style="text-align: center; color: #1e293b; padding: 0.75rem 0.5rem;" id="grand-cakupan">-</td>
                        <td style="background-color: #f8fafc;"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // ===== FUNGSI TOGGLE STATUS VERIFIKASI PER PUSKESMAS =====
    function toggleRowVerification(id) {
        const input = document.getElementById('is-verified-input-' + id);
        const btn = document.getElementById('btn-verifikasi-' + id);
        if (!input || !btn) return;

        if (input.value === '1') {
            input.value = '0';
            btn.classList.remove('verifikasi-verified');
            btn.classList.add('verifikasi-unverified');
            btn.textContent = 'Belum Verifikasi';
        } else {
            input.value = '1';
            btn.classList.remove('verifikasi-unverified');
            btn.classList.add('verifikasi-verified');
            btn.textContent = 'Terverifikasi';
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Initial calculation on load
        document.querySelectorAll('tr[id^="row-"]').forEach(tr => {
            const id = tr.id.replace('row-', '');
            calculateRow(id, true);
        });
        calculateGrandTotal();
    });

    // ===== LOGIKA PERHITUNGAN REAL-TIME TOTAL KESELURUHAN =====
    function calculateGrandTotal() {
        let grandPopulasi = 0, grandTarget = 0;
        let grandPK1L = 0, grandPK1P = 0, grandP15L = 0, grandP15P = 0;
        let grandPbK1L = 0, grandPbK1P = 0, grandPb15L = 0, grandPb15P = 0;
        let grandKematian = 0;

        document.querySelectorAll('tr[id^="row-"]').forEach(tr => {
            const getVal = (selector) => {
                const el = tr.querySelector(selector);
                return el ? (parseFloat(el.value) || 0) : 0;
            };

            grandPopulasi += getVal('.populasi-input');
            grandTarget += getVal('.target-input');
            
            grandPK1L += getVal('.p-k1-l');
            grandPK1P += getVal('.p-k1-p');
            grandP15L += getVal('.p-15-l');
            grandP15P += getVal('.p-15-p');
            
            grandPbK1L += getVal('.pb-k1-l');
            grandPbK1P += getVal('.pb-k1-p');
            grandPb15L += getVal('.pb-15-l');
            grandPb15P += getVal('.pb-15-p');

            grandKematian += getVal('.kematian-input');
        });

        const grandJK1L = grandPK1L + grandPbK1L;
        const grandJK1P = grandPK1P + grandPbK1P;
        const grandJ15L = grandP15L + grandPb15L;
        const grandJ15P = grandP15P + grandPb15P;

        const grandSubL = grandJK1L + grandJ15L;
        const grandSubP = grandJK1P + grandJ15P;
        const grandTotPneu = grandSubL + grandSubP;

        // Tampilkan data populasi dan target jika > 0, bisa menggunakan toLocaleString agar format titik
        document.getElementById('grand-populasi').textContent = grandPopulasi > 0 ? grandPopulasi.toLocaleString('id-ID') : '-';
        document.getElementById('grand-target').textContent = grandTarget > 0 ? grandTarget.toLocaleString('id-ID') : '-';
        
        const setText = (id, val) => {
            document.getElementById(id).textContent = val > 0 ? val : '-';
        };

        setText('grand-p-k1-l', grandPK1L);
        setText('grand-p-k1-p', grandPK1P);
        setText('grand-p-15-l', grandP15L);
        setText('grand-p-15-p', grandP15P);
        
        setText('grand-pb-k1-l', grandPbK1L);
        setText('grand-pb-k1-p', grandPbK1P);
        setText('grand-pb-15-l', grandPb15L);
        setText('grand-pb-15-p', grandPb15P);

        setText('grand-j-k1-l', grandJK1L);
        setText('grand-j-k1-p', grandJK1P);
        setText('grand-j-15-l', grandJ15L);
        setText('grand-j-15-p', grandJ15P);

        setText('grand-sub-l', grandSubL);
        setText('grand-sub-p', grandSubP);
        setText('grand-tot-pneu', grandTotPneu);
        setText('grand-kematian', grandKematian);

        const irCell = document.getElementById('grand-ir');
        if (grandPopulasi > 0 && grandTotPneu > 0) {
            irCell.textContent = ((grandTotPneu / grandPopulasi) * 1000).toFixed(2);
        } else {
            irCell.textContent = '-';
        }

        const cakupanCell = document.getElementById('grand-cakupan');
        if (grandTarget > 0 && grandTotPneu > 0) {
            cakupanCell.textContent = ((grandTotPneu / grandTarget) * 100).toFixed(2) + '%';
        } else {
            cakupanCell.textContent = '-';
        }
    }

    // ===== LOGIKA PERHITUNGAN REAL-TIME FORM INPUT KASUS PNEUMONIA =====
    function calculateRow(id, skipGrandTotal = false) {
        const row = document.getElementById('row-' + id);
        if (!row) return;

        // Helper fungsi untuk mengambil nilai input numerik (default 0 jika kosong)
        const getVal = (selector) => {
            const el = row.querySelector(selector);
            return el ? (parseFloat(el.value) || 0) : 0;
        };

        // 1. Ambil nilai input Kasus Pneumonia Non-Berat (Usia <1 thn & 1-5 thn L/P)
        const pk1L = getVal('.p-k1-l');
        const pk1P = getVal('.p-k1-p');
        const p15L = getVal('.p-15-l');
        const p15P = getVal('.p-15-p');

        // 2. Ambil nilai input Kasus Pneumonia Berat (Usia <1 thn & 1-5 thn L/P)
        const pbk1L = getVal('.pb-k1-l');
        const pbk1P = getVal('.pb-k1-p');
        const pb15L = getVal('.pb-15-l');
        const pb15P = getVal('.pb-15-p');

        // 3. Ambil data populasi balita & target penemuan
        const populasiVal = getVal('.populasi-input');
        const targetVal = getVal('.target-input');

        // 4. Logika Kalkulasi Jumlah Kasus per Kelompok Usia (Non-Berat + Berat)
        const jK1L = pk1L + pbk1L; // Total Usia <1 thn Laki-Laki
        const jK1P = pk1P + pbk1P; // Total Usia <1 thn Perempuan
        const j15L = p15L + pb15L; // Total Usia 1-5 thn Laki-Laki
        const j15P = p15P + pb15P; // Total Usia 1-5 thn Perempuan

        // 5. Logika Kalkulasi Sub Total Gender & Total Pneumonia (Kolom Kuning)
        const subL = jK1L + j15L;           // Sub Total Laki-Laki
        const subP = jK1P + j15P;           // Sub Total Perempuan
        const totalPneumonia = subL + subP; // Total Seluruh Pneumonia

        const isHasData = pk1L > 0 || pk1P > 0 || p15L > 0 || p15P > 0 || pbk1L > 0 || pbk1P > 0 || pb15L > 0 || pb15P > 0;

        // 6. Update tampilan sel tabel per kelompok usia & gender
        document.getElementById('j-k1-l-' + id).textContent = isHasData || jK1L > 0 ? jK1L : '-';
        document.getElementById('j-k1-p-' + id).textContent = isHasData || jK1P > 0 ? jK1P : '-';
        document.getElementById('j-15-l-' + id).textContent = isHasData || j15L > 0 ? j15L : '-';
        document.getElementById('j-15-p-' + id).textContent = isHasData || j15P > 0 ? j15P : '-';

        // 7. Update tampilan sel Sub Total & Total Pneumonia di tabel
        document.getElementById('sub-l-' + id).textContent = isHasData || subL > 0 ? subL : '-';
        document.getElementById('sub-p-' + id).textContent = isHasData || subP > 0 ? subP : '-';
        document.getElementById('tot-pneu-' + id).textContent = isHasData || totalPneumonia > 0 ? totalPneumonia : '-';

        // 8. Logika Perhitungan Real-time Incidence Rate (IR = (Total Kasus / Populasi) * 1000)
        const irCell = document.getElementById('ir-' + id);
        if (populasiVal > 0 && totalPneumonia > 0) {
            irCell.textContent = ((totalPneumonia / populasiVal) * 1000).toFixed(2);
        } else {
            irCell.textContent = '-';
        }

        // 9. Logika Perhitungan Real-time Cakupan Penemuan (%) = (Total Kasus / Target) * 100%
        const cakupanCell = document.getElementById('cakupan-' + id);
        if (targetVal > 0 && totalPneumonia > 0) {
            cakupanCell.textContent = ((totalPneumonia / targetVal) * 100).toFixed(2) + '%';
        } else {
            cakupanCell.textContent = '-';
        }

        if (!skipGrandTotal) {
            calculateGrandTotal();
        }
    }

    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('kasusTable');
        const trs = table.querySelectorAll('tbody tr');

        trs.forEach(tr => {
            const tdPkm = tr.getElementsByTagName('td')[1];
            if (tdPkm) {
                const textPkm = tdPkm.textContent || tdPkm.innerText;
                if (textPkm.toLowerCase().indexOf(filter) > -1) {
                    tr.style.display = "";
                } else {
                    tr.style.display = "none";
                }
            }
        });
    }
</script>
@endpush

@push('styles')
<style>
.table-scroll-container {
    direction: rtl;
    overflow-x: auto;
    overflow-y: auto;
    max-height: 70vh;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}
.table-scroll-container > table {
    direction: ltr;
}
.admin-table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    width: 100%;
}
.admin-table thead {
    position: sticky;
    top: 0;
    z-index: 20;
}
.admin-table th {
    background-color: #0284c7 !important;
    color: white !important;
    font-size: 0.88rem;
    font-weight: 700;
    padding: 0.75rem 0.5rem;
    border: none !important;
    box-shadow: inset 0 0 0 1px #0369a1 !important;
    background-clip: padding-box !important;
    border-radius: 0 !important;
}
/* Sembunyikan panah spinner pada input number di tabel */
.admin-table input[type=number]::-webkit-outer-spin-button,
.admin-table input[type=number]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.admin-table input[type=number] {
    -moz-appearance: textfield;
}

.admin-table .form-control {
    width: 100%;
    padding: 0.35rem 0.25rem !important;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.95rem;
    font-weight: 600;
    text-align: center !important;
    box-sizing: border-box;
    height: 38px;
    transition: all 0.2s;
    background-color: #f8fafc;
}
.form-control:focus {
    outline: none;
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    background-color: #ffffff !important;
}
.alert {
    padding: 1rem;
    margin-bottom: 1rem;
    border-radius: 6px;
}
.alert-success {
    background-color: #d1fae5;
    color: #065f46;
}
.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}
.alert-danger ul {
    margin: 0;
    padding-left: 1.5rem;
}

/* Style Tombol Verifikasi per Puskesmas */
.btn-verifikasi {
    padding: 0.4rem 0.85rem;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    color: white;
    white-space: nowrap;
}
.verifikasi-verified {
    background-color: #10b981;
}
.verifikasi-verified:hover {
    background-color: #059669;
}
.verifikasi-unverified {
    background-color: #ef4444;
}
.verifikasi-unverified:hover {
    background-color: #dc2626;
}
</style>
@endpush
