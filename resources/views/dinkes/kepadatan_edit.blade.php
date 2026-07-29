@extends('layouts.admin')

@section('title', 'Input Kepadatan Penduduk ' . $tahun . ' - Master Data')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Data <span>></span> <a href="{{ route('dinkes.kepadatan') }}" style="color: inherit; text-decoration: underline;">Kepadatan Penduduk</a> <span>></span> Edit {{ $tahun }}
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
    
    <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 1.5rem;">Input Data Faktor Risiko (Tahun {{ $tahun }})</h2>

    <form action="{{ route('dinkes.kepadatan.update', $tahun) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
            <div class="action-left" style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn-primary" style="padding: 0.6rem 1.75rem;">Simpan</button>
                <a href="{{ route('dinkes.kepadatan') }}" class="btn-secondary" style="padding: 0.6rem 1.75rem; text-decoration: none; display: inline-block; text-align: center;">Batal</a>
            </div>

            <div class="action-right">
                <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="admin-table" id="kepadatanTable">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="42%">Kecamatan</th>
                        <th width="50%">Kepadatan Penduduk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kecamatanList as $index => $kec)
                    @php
                        $val = isset($existingRecords[$kec]) ? $existingRecords[$kec]->kepadatan_penduduk : '';
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="font-weight: 600; color: #0f172a;">{{ $kec }}</td>
                        <td>
                            <input type="number" step="any" name="kepadatan[{{ $kec }}]" value="{{ $val }}" class="form-control input-kepadatan" placeholder="Masukkan nilai..." style="background-color: #f8fafc;">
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
.form-control {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.95rem;
    box-sizing: border-box;
    height: 40px;
    transition: all 0.2s;
}
.form-control:focus {
    outline: none;
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    background-color: #ffffff !important;
}
.input-kepadatan {
    border-color: #e2e8f0;
}
.input-kepadatan:hover {
    border-color: #cbd5e1;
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
