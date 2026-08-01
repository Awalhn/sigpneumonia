@extends('layouts.admin')

@section('title', 'Input Kasus Pneumonia - ' . $puskesmas->nama_puskesmas . ' (' . $namaBulan . ' ' . $tahun . ')')

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('puskesmas.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a> <span>></span> <a href="{{ route('puskesmas.kasus_pneumonia.bulan', $tahun) }}" style="color: inherit; text-decoration: underline;">{{ $tahun }}</a> <span>></span> {{ $namaBulan }}
    </div>
@endsection

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    
    {{-- Banner Blue Header Bar --}}
    <div style="background-color: #0ea5e9; color: white; padding: 1.1rem 1.5rem; border-top-left-radius: 8px; border-top-right-radius: 8px; font-weight: 700; font-size: 1.25rem; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        Kasus Pneumonia pada Balita
    </div>

    {{-- Form Input Card Body --}}
    <div class="admin-card" style="border-top-left-radius: 0; border-top-right-radius: 0; padding: 2.5rem 2rem;">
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

        <form action="{{ route('puskesmas.kasus_pneumonia.update_bulan', ['tahun' => $tahun, 'bulan' => $bulan]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group" style="margin-bottom: 1.75rem;">
                <label for="populasi_balita" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Populasi Balita</label>
                <input type="number" min="0" name="populasi_balita" id="populasi_balita" class="form-control" value="{{ $record ? $record->populasi_balita : '' }}" placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
            </div>

            <div class="form-group" style="margin-bottom: 1.75rem;">
                <label for="target_penemuan_kasus_pneumonia" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Target Penemuan Kasus Pneumonia</label>
                <input type="number" min="0" name="target_penemuan_kasus_pneumonia" id="target_penemuan_kasus_pneumonia" class="form-control" value="{{ $record ? $record->target_penemuan_kasus_pneumonia : '' }}" placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
            </div>

            <div class="form-group" style="margin-bottom: 1.75rem;">
                <label style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Total Penemuan Kasus</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label for="penemuan_laki" style="font-weight: 600; color: #475569; font-size: 0.9rem; display: block; margin-bottom: 0.35rem;">Laki-laki (L)</label>
                        <input type="number" min="0" name="penemuan_laki" id="penemuan_laki" class="form-control" value="{{ $record ? $record->penemuan_laki : '' }}" placeholder="Jumlah Laki-laki" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
                    </div>
                    <div>
                        <label for="penemuan_perempuan" style="font-weight: 600; color: #475569; font-size: 0.9rem; display: block; margin-bottom: 0.35rem;">Perempuan (P)</label>
                        <input type="number" min="0" name="penemuan_perempuan" id="penemuan_perempuan" class="form-control" value="{{ $record ? $record->penemuan_perempuan : '' }}" placeholder="Jumlah Perempuan" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 2.25rem;">
                <label for="jumlah_kematian" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Jumlah Kematian</label>
                <input type="number" min="0" name="jumlah_kematian" id="jumlah_kematian" class="form-control" value="{{ $record ? $record->jumlah_kematian : '' }}" placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
            </div>

            {{-- Centered Action Buttons --}}
            <div style="display: flex; justify-content: center; gap: 1rem; margin-top: 1rem;">
                <button type="submit" class="btn-primary" style="padding: 0.65rem 3rem; background-color: #2563eb; border-color: #2563eb; font-weight: 600; font-size: 1rem; border-radius: 9999px; box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);">
                    Simpan
                </button>
                <a href="{{ route('puskesmas.kasus_pneumonia.bulan', $tahun) }}" class="btn-secondary" style="padding: 0.65rem 3rem; background-color: #e2e8f0; color: #334155; font-weight: 600; font-size: 1rem; text-decoration: none; border-radius: 9999px; display: inline-block;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-control:focus {
    outline: none;
    border-color: #0284c7 !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15) !important;
    background-color: #ffffff !important;
}
.alert {
    padding: 1rem;
    margin-bottom: 1.5rem;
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
