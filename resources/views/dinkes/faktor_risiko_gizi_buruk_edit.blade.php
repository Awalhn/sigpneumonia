@extends('layouts.admin')

@section('title', 'Input Data Faktor Risiko - Prevalensi Balita Gizi Buruk (Underweight) ' . $tahun)

@section('breadcrumb')
    <div class="breadcrumb">
        Data Faktor Risiko <span>></span> Prevalensi Balita Gizi Buruk (Underweight) <span>></span> {{ $tahun }}
    </div>
@endsection

@section('content')
<div class="admin-card" style="border-radius: 20px; padding: 2rem;">
    <h1 style="font-size: 1.6rem; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 1.75rem;">
        Input Data Faktor Risiko
    </h1>

    <form action="{{ route('dinkes.faktor_risiko.update', ['gizi_buruk', $tahun]) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn-pill btn-pill-primary">
                    Simpan
                </button>
                <a href="{{ route('dinkes.faktor_risiko', 'gizi_buruk') }}" class="btn-pill btn-pill-secondary">
                    Batal
                </a>
            </div>
            <div>
                <input type="text" id="searchInput" class="search-pill" placeholder="Cari...." onkeyup="filterTable()">
            </div>
        </div>

        <div style="overflow-x: auto; border-radius: 8px; border: 1px solid #e2e8f0;">
            <table class="table-custom" id="giziTable">
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="24%">Puskesmas</th>
                        <th width="20%">Jumlah Sasaran</th>
                        <th width="20%">Total Underweight</th>
                        <th width="18%">Persentase Balita Underweight</th>
                        <th width="12%">Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($puskesmasList as $index => $pkm)
                        @php
                            $rec = $existingRecords[$pkm->id] ?? null;
                            $sasaranVal = $rec ? $rec->jumlah_sasaran : '';
                            $underweightVal = $rec ? $rec->total_underweight : '';
                            $persenVal = ($rec && $rec->persentase_underweight !== null) ? number_format($rec->persentase_underweight, 2, '.', '') . '%' : '';
                        @endphp
                        <tr class="{{ $index % 2 == 1 ? 'row-even' : 'row-odd' }}">
                            <td style="font-weight: 700; color: #0f172a;">{{ $index + 1 }}</td>
                            <td style="font-weight: 700; color: #0f172a; font-size: 1rem;">
                                {{ $pkm->nama_puskesmas }}
                            </td>
                            <td>
                                <input type="number" 
                                       name="jumlah_sasaran[{{ $pkm->id }}]" 
                                       value="{{ $sasaranVal }}" 
                                       class="input-custom sasaran-input" 
                                       data-id="{{ $pkm->id }}"
                                       min="0"
                                       oninput="calculatePercentage({{ $pkm->id }})">
                            </td>
                            <td>
                                <input type="number" 
                                       name="total_underweight[{{ $pkm->id }}]" 
                                       value="{{ $underweightVal }}" 
                                       class="input-custom underweight-input" 
                                       data-id="{{ $pkm->id }}"
                                       min="0"
                                       oninput="calculatePercentage({{ $pkm->id }})">
                            </td>
                            <td id="persen-{{ $pkm->id }}" style="font-weight: 600; color: #1e293b; font-size: 0.95rem;">
                                {{ $persenVal }}
                            </td>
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
                    @endforeach
                </tbody>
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

    function calculatePercentage(id) {
        const sasaranEl = document.querySelector(`input[name="jumlah_sasaran[${id}]"]`);
        const underweightEl = document.querySelector(`input[name="total_underweight[${id}]"]`);
        const persenTd = document.getElementById(`persen-${id}`);

        if (!sasaranEl || !underweightEl || !persenTd) return;

        const sasaran = parseFloat(sasaranEl.value);
        const underweight = parseFloat(underweightEl.value);

        if (!isNaN(sasaran) && sasaran > 0 && !isNaN(underweight)) {
            const pct = ((underweight / sasaran) * 100).toFixed(2);
            persenTd.textContent = pct + '%';
        } else {
            persenTd.textContent = '';
        }
    }

    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('giziTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdPuskesmas = trs[i].getElementsByTagName('td')[1];
            if (tdPuskesmas) {
                const textPuskesmas = tdPuskesmas.textContent || tdPuskesmas.innerText;
                if (textPuskesmas.toLowerCase().indexOf(filter) > -1) {
                    trs[i].style.display = "";
                } else {
                    trs[i].style.display = "none";
                }
            }
        }
    }
</script>
@endpush

@push('styles')
<style>
.btn-pill {
    padding: 0.6rem 2.2rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.95rem;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.btn-pill-primary {
    background-color: #2563eb;
    color: white;
}
.btn-pill-primary:hover {
    background-color: #1d4ed8;
}
.btn-pill-secondary {
    background-color: #e2e8f0;
    color: #1e293b;
}
.btn-pill-secondary:hover {
    background-color: #cbd5e1;
}
.search-pill {
    padding: 0.55rem 1.25rem;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    outline: none;
    width: 220px;
    font-size: 0.9rem;
    color: #334155;
    background-color: white;
}
.search-pill:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
.table-custom {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
}
.table-custom th {
    background-color: #0084ff;
    color: white;
    font-weight: 700;
    padding: 0.85rem 1rem;
    text-align: left;
    font-size: 0.95rem;
    border-bottom: none;
}
.table-custom td {
    padding: 0.6rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.row-even {
    background-color: #f8fafc;
}
.row-odd {
    background-color: #ffffff;
}
.input-custom {
    width: 100%;
    max-width: 170px;
    padding: 0.45rem 0.75rem;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    background-color: #f8fafc;
    font-size: 0.95rem;
    outline: none;
    color: #1e293b;
    box-sizing: border-box;
}
.input-custom:focus {
    background-color: #ffffff;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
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
