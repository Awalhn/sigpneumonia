@extends('layouts.admin')

@section('title', 'Edit ' . $title . ' - Tahun ' . $tahun)

@section('breadcrumb')
    <div class="breadcrumb">
        Data Faktor Risiko <span>></span> <a href="{{ route('puskesmas.faktor_risiko', $tipe) }}" style="color: inherit; text-decoration: none;">{{ $title }}</a> <span>></span> Edit Tahun {{ $tahun }}
    </div>
@endsection

@section('content')
<div class="admin-card" style="padding: 2.5rem 2rem;">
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

    <div style="margin-bottom: 1.75rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem;">
        <h2 style="font-size: 1.4rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.35rem;">
            Input {{ $title }}
        </h2>
        <p style="color: #64748b; margin: 0; font-size: 0.95rem;">
            Petugas Puskesmas <strong>{{ $puskesmas->nama_puskesmas }}</strong> (Tahun {{ $tahun }})
        </p>
    </div>

    <form action="{{ route('puskesmas.faktor_risiko.update', [$tipe, $tahun]) }}" method="POST">
        @csrf
        @method('PUT')

        @if($tipe === 'imunisasi' || $tipe === 'pcv')
            @php
                $survivingVal = $record->surviving_infant ?? '';
                $capaianVal = $record->total_capaian ?? '';
                $persenAttr = ($tipe === 'imunisasi') ? $record->persentase_idl : $record->persentase_pcv;
                $persenVal = ($persenAttr !== null) ? number_format($persenAttr, 2, '.', '') . '%' : '-';
                $labelPersen = ($tipe === 'imunisasi') ? 'Persentase IDL' : 'Persentase PCV';
            @endphp

            <div class="form-group-custom">
                <label for="surviving_infant">Surviving Infant</label>
                <input type="number" name="surviving_infant" id="input1" value="{{ $survivingVal }}" class="form-control-custom" min="0" oninput="calculatePercentage()" placeholder="Masukkan jumlah surviving infant">
            </div>

            <div class="form-group-custom">
                <label for="total_capaian">Total Capaian</label>
                <input type="number" name="total_capaian" id="input2" value="{{ $capaianVal }}" class="form-control-custom" min="0" oninput="calculatePercentage()" placeholder="Masukkan total capaian">
            </div>

            <div class="form-group-custom" style="background-color: #f8fafc; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                <label>{{ $labelPersen }}</label>
                <div id="persenDisplay" style="font-size: 1.35rem; font-weight: 700; color: #2563eb;">
                    {{ $persenVal }}
                </div>
            </div>

        @elseif($tipe === 'asi')
            @php
                $sasaranVal = $record->jumlah_sasaran ?? '';
                $capaianVal = $record->total_capaian ?? '';
                $persenVal = ($record->persentase_asi !== null) ? number_format($record->persentase_asi, 2, '.', '') . '%' : '-';
            @endphp

            <div class="form-group-custom">
                <label for="jumlah_sasaran">Jumlah Sasaran ASI Eksklusif</label>
                <input type="number" name="jumlah_sasaran" id="input1" value="{{ $sasaranVal }}" class="form-control-custom" min="0" oninput="calculatePercentage()" placeholder="Masukkan jumlah sasaran">
            </div>

            <div class="form-group-custom">
                <label for="total_capaian">Bayi Diberi ASI Eksklusif</label>
                <input type="number" name="total_capaian" id="input2" value="{{ $capaianVal }}" class="form-control-custom" min="0" oninput="calculatePercentage()" placeholder="Masukkan jumlah bayi diberi ASI eksklusif">
            </div>

            <div class="form-group-custom" style="background-color: #f8fafc; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                <label>Persentase ASI Eksklusif</label>
                <div id="persenDisplay" style="font-size: 1.35rem; font-weight: 700; color: #2563eb;">
                    {{ $persenVal }}
                </div>
            </div>

        @elseif($tipe === 'gizi_buruk')
            @php
                $sasaranVal = $record->jumlah_sasaran ?? '';
                $underweightVal = $record->total_underweight ?? '';
                $persenVal = ($record->persentase_underweight !== null) ? number_format($record->persentase_underweight, 2, '.', '') . '%' : '-';
            @endphp

            <div class="form-group-custom">
                <label for="jumlah_sasaran">Jumlah Balita Ditimbang</label>
                <input type="number" name="jumlah_sasaran" id="input1" value="{{ $sasaranVal }}" class="form-control-custom" min="0" oninput="calculatePercentage()" placeholder="Masukkan jumlah balita ditimbang">
            </div>

            <div class="form-group-custom">
                <label for="total_underweight">Balita Underweight (Gizi Buruk/Kurang)</label>
                <input type="number" name="total_underweight" id="input2" value="{{ $underweightVal }}" class="form-control-custom" min="0" oninput="calculatePercentage()" placeholder="Masukkan jumlah balita underweight">
            </div>

            <div class="form-group-custom" style="background-color: #f8fafc; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                <label>Persentase Balita Underweight</label>
                <div id="persenDisplay" style="font-size: 1.35rem; font-weight: 700; color: #2563eb;">
                    {{ $persenVal }}
                </div>
            </div>
        @endif

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem;">
            <a href="{{ route('puskesmas.faktor_risiko', $tipe) }}" class="btn-pill btn-pill-secondary">
                Batal
            </a>
            <button type="submit" class="btn-pill btn-pill-primary">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function calculatePercentage() {
        const val1 = parseFloat(document.getElementById('input1').value);
        const val2 = parseFloat(document.getElementById('input2').value);
        const display = document.getElementById('persenDisplay');

        if (!isNaN(val1) && val1 > 0 && !isNaN(val2)) {
            const pct = ((val2 / val1) * 100).toFixed(2);
            display.textContent = pct + '%';
        } else {
            display.textContent = '-';
        }
    }
</script>
@endpush

@push('styles')
<style>
.form-group-custom {
    margin-bottom: 1.25rem;
}
.form-group-custom label {
    display: block;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.4rem;
    font-size: 0.95rem;
}
.form-control-custom {
    width: 100%;
    padding: 0.65rem 1rem;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 1rem;
    outline: none;
    box-sizing: border-box;
    transition: all 0.2s;
}
.form-control-custom:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}
.highlight-box {
    background-color: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 8px;
    padding: 1rem;
    margin-top: 1.5rem;
}
.btn-pill {
    padding: 0.65rem 1.75rem;
    border-radius: 8px;
    font-weight: 600;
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
    color: #334155;
}
.btn-pill-secondary:hover {
    background-color: #cbd5e1;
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
