@extends('layouts.admin')

@section('title', 'Input Data Target Penemuan Kasus Pneumonia ' . $tahun)

@section('breadcrumb')
    <div class="breadcrumb">
        Master Data <span>></span> <a href="{{ route('dinkes.target_kasus') }}" style="color: inherit; text-decoration: none;">Target Penemuan Kasus Pneumonia</a> <span>></span> {{ $tahun }}
    </div>
@endsection

@section('content')
<div class="admin-card" style="border-radius: 20px; padding: 2rem;">
    <h1 style="font-size: 1.6rem; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 1.75rem;">
        Input Data Target Penemuan Kasus Pneumonia
    </h1>

    <form action="{{ route('dinkes.target_kasus.update', $tahun) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn-pill btn-pill-primary">
                    Simpan
                </button>
                <a href="{{ route('dinkes.target_kasus') }}" class="btn-pill btn-pill-secondary">
                    Batal
                </a>
            </div>
            <div>
                <input type="text" id="searchInput" class="search-pill" placeholder="Cari...." onkeyup="filterTable()">
            </div>
        </div>

        <div style="overflow-x: auto; border-radius: 8px; border: 1px solid #e2e8f0;">
            <table class="table-custom" id="targetKasusTable">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="28%">Kecamatan</th>
                        <th width="34%">Puskesmas</th>
                        <th width="30%">Target Penemuan Kasus Pneumonia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($puskesmasList as $index => $pkm)
                        @php
                            $rec = $existingRecords[$pkm->id] ?? null;
                            $targetVal = ($rec && $rec->target_penemuan !== null) ? $rec->target_penemuan : '';
                        @endphp
                        <tr class="{{ $index % 2 == 1 ? 'row-even' : 'row-odd' }}">
                            <td style="font-weight: 700; color: #0f172a;">{{ $index + 1 }}</td>
                            <td style="font-weight: 600; color: #1e293b;">
                                {{ $pkm->kecamatan }}
                            </td>
                            <td style="font-weight: 700; color: #0f172a; font-size: 1rem;">
                                {{ $pkm->nama_puskesmas }}
                            </td>
                            <td>
                                <input type="number" 
                                       name="target[{{ $pkm->id }}]" 
                                       value="{{ $targetVal }}" 
                                       class="input-custom" 
                                       min="0"
                                       placeholder="0">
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
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('targetKasusTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdKecamatan = trs[i].getElementsByTagName('td')[1];
            const tdPuskesmas = trs[i].getElementsByTagName('td')[2];
            if (tdKecamatan || tdPuskesmas) {
                const textKec = tdKecamatan ? tdKecamatan.textContent || tdKecamatan.innerText : '';
                const textPkm = tdPuskesmas ? tdPuskesmas.textContent || tdPuskesmas.innerText : '';
                if (textKec.toLowerCase().indexOf(filter) > -1 || textPkm.toLowerCase().indexOf(filter) > -1) {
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
    max-width: 220px;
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
</style>
@endpush
