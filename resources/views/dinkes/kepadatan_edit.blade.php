@extends('layouts.admin')

@section('title', 'Input Kepadatan Penduduk ' . $tahun . ' - Master Data')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Data <span>></span> <a href="{{ route('dinkes.kepadatan') }}" style="color: inherit; text-decoration: underline;">Kepadatan Penduduk</a> <span>></span> Edit {{ $tahun }}
    </div>
@endsection

@section('content')
<div class="admin-card" style="border-radius: 20px; padding: 2rem;">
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
    
    <h1 style="font-size: 1.6rem; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 1.75rem;">
        Input Data Kepadatan Penduduk (Tahun {{ $tahun }})
    </h1>

    <form action="{{ route('dinkes.kepadatan.update', $tahun) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn-pill btn-pill-primary">
                    Simpan
                </button>
                <a href="{{ route('dinkes.kepadatan') }}" class="btn-pill btn-pill-secondary">
                    Batal
                </a>
            </div>
            <div>
                <input type="text" id="searchInput" class="search-pill" placeholder="Cari...." onkeyup="filterTable()">
            </div>
        </div>

        <div style="overflow-x: auto; border-radius: 8px; border: 1px solid #e2e8f0;">
            <table class="table-custom" id="kepadatanTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="70%">Kecamatan</th>
                        <th width="25%">Kepadatan Penduduk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kecamatanList as $index => $kec)
                    @php
                        $val = isset($existingRecords[$kec]) ? $existingRecords[$kec]->kepadatan_penduduk : '';
                    @endphp
                    <tr class="{{ $index % 2 == 1 ? 'row-even' : 'row-odd' }}">
                        <td style="font-weight: 700; color: #0f172a;">{{ $index + 1 }}</td>
                        <td style="font-weight: 600; color: #1e293b;">{{ $kec }}</td>
                        <td>
                            <input type="number" step="any" name="kepadatan[{{ $kec }}]" value="{{ $val }}" class="input-custom" placeholder="Masukkan nilai...">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #6b7280; padding: 2rem;">Tidak ada data kecamatan.</td>
                    </tr>
                    @endforelse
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
        const table = document.getElementById('kepadatanTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdKec = trs[i].getElementsByTagName('td')[1];
            if (tdKec) {
                const textKec = tdKec.textContent || tdKec.innerText || '';
                if (textKec.toLowerCase().indexOf(filter) > -1) {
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
</style>
@endpush
