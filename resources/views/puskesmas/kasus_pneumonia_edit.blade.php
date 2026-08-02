@extends('layouts.admin')

@section('title', 'Input Kasus Pneumonia - ' . $puskesmas->nama_puskesmas . ' (' . $namaBulan . ' ' . $tahun . ')')

@section('breadcrumb')
    <div class="breadcrumb">
        Data Kasus <span>></span> <a href="{{ route('puskesmas.kasus_pneumonia') }}" style="color: inherit; text-decoration: underline;">Kasus Pneumonia pada Balita</a> <span>></span> <a href="{{ route('puskesmas.kasus_pneumonia.bulan', $tahun) }}" style="color: inherit; text-decoration: underline;">{{ $tahun }}</a> <span>></span> {{ $namaBulan }}
    </div>
@endsection

@section('content')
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
            <input type="number" min="0" name="populasi_balita" id="populasi_balita" class="form-control" value="{{ $record && $record->populasi_balita ? $record->populasi_balita : '' }}" placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
        </div>

        <div class="form-group" style="margin-bottom: 1.75rem;">
            <label for="target_penemuan_kasus_pneumonia" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Target Penemuan Kasus Pneumonia</label>
            <input type="number" min="0" name="target_penemuan_kasus_pneumonia" id="target_penemuan_kasus_pneumonia" class="form-control" value="{{ $record && $record->target_penemuan_kasus_pneumonia ? $record->target_penemuan_kasus_pneumonia : '' }}" placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
        </div>

        {{-- Section Pneumonia & Pneumonia Berat (Side-by-Side Containers) --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
            {{-- Section Pneumonia --}}
            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #0284c7; margin-top: 0; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 6px; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.6rem;">
                    <i class="fas fa-stethoscope"></i> Pneumonia
                </h3>
                
                {{-- < 1 tahun --}}
                <div style="margin-bottom: 1rem;">
                    <label style="font-weight: 600; color: #334155; font-size: 0.9rem; display: block; margin-bottom: 0.4rem;">Pneumonia (&lt; 1 Tahun)</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label for="pneumonia_kurang_1_l" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Laki-laki</label>
                            <input type="number" min="0" name="pneumonia_kurang_1_l" id="pneumonia_kurang_1_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_kurang_1_l ? $record->pneumonia_kurang_1_l : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                        <div>
                            <label for="pneumonia_kurang_1_p" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Perempuan</label>
                            <input type="number" min="0" name="pneumonia_kurang_1_p" id="pneumonia_kurang_1_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_kurang_1_p ? $record->pneumonia_kurang_1_p : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                    </div>
                </div>

                {{-- 1 - < 5 tahun --}}
                <div>
                    <label style="font-weight: 600; color: #334155; font-size: 0.9rem; display: block; margin-bottom: 0.4rem;">Pneumonia (1-&lt;5 Tahun)</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label for="pneumonia_1_5_l" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Laki-laki</label>
                            <input type="number" min="0" name="pneumonia_1_5_l" id="pneumonia_1_5_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_1_5_l ? $record->pneumonia_1_5_l : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                        <div>
                            <label for="pneumonia_1_5_p" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Perempuan</label>
                            <input type="number" min="0" name="pneumonia_1_5_p" id="pneumonia_1_5_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_1_5_p ? $record->pneumonia_1_5_p : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section Pneumonia Berat --}}
            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #dc2626; margin-top: 0; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 6px; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.6rem;">
                    <i class="fas fa-notes-medical"></i> Pneumonia Berat
                </h3>
                
                {{-- < 1 tahun --}}
                <div style="margin-bottom: 1rem;">
                    <label style="font-weight: 600; color: #334155; font-size: 0.9rem; display: block; margin-bottom: 0.4rem;">Pneumonia Berat (&lt; 1 Tahun)</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label for="pneumonia_berat_kurang_1_l" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Laki-laki</label>
                            <input type="number" min="0" name="pneumonia_berat_kurang_1_l" id="pneumonia_berat_kurang_1_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_kurang_1_l ? $record->pneumonia_berat_kurang_1_l : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                        <div>
                            <label for="pneumonia_berat_kurang_1_p" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Perempuan</label>
                            <input type="number" min="0" name="pneumonia_berat_kurang_1_p" id="pneumonia_berat_kurang_1_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_kurang_1_p ? $record->pneumonia_berat_kurang_1_p : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                    </div>
                </div>

                {{-- 1 - < 5 tahun --}}
                <div>
                    <label style="font-weight: 600; color: #334155; font-size: 0.9rem; display: block; margin-bottom: 0.4rem;">Pneumonia Berat (1-&lt;5 Tahun)</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label for="pneumonia_berat_1_5_l" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Laki-laki</label>
                            <input type="number" min="0" name="pneumonia_berat_1_5_l" id="pneumonia_berat_1_5_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_1_5_l ? $record->pneumonia_berat_1_5_l : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                        <div>
                            <label for="pneumonia_berat_1_5_p" style="font-size: 0.825rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Perempuan</label>
                            <input type="number" min="0" name="pneumonia_berat_1_5_p" id="pneumonia_berat_1_5_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_1_5_p ? $record->pneumonia_berat_1_5_p : '' }}" placeholder="" style="background-color: #ffffff; height: 42px; border-radius: 6px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Kasus Pneumonia Balita (Kalkulasi Otomatis) --}}
        <div class="form-group" style="margin-bottom: 1.75rem;">
            <label for="displayTotalPneumonia" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Total Kasus Pneumonia Balita</label>
            <input type="text" id="displayTotalPneumonia" class="form-control" readonly placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%; font-weight: 600; color: #1e293b; cursor: not-allowed;">
        </div>

        <div class="form-group" style="margin-bottom: 2.25rem;">
            <label for="jumlah_kematian" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Jumlah Kematian</label>
            <input type="number" min="0" name="jumlah_kematian" id="jumlah_kematian" class="form-control" value="{{ $record && $record->jumlah_kematian ? $record->jumlah_kematian : '' }}" placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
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
@endsection

@push('scripts')
<script>
    // ===== LOGIKA PERHITUNGAN REAL-TIME TOTAL KASUS PNEUMONIA BALITA FORM PUSKESMAS =====
    document.addEventListener("DOMContentLoaded", function() {
        const calcInputs = document.querySelectorAll('.calc-input');
        const displayTotal = document.getElementById('displayTotalPneumonia');

        // Fungsi kalkulasi real-time penjumlahan seluruh bidang input kasus
        function updateTotal() {
            let sum = 0;
            calcInputs.forEach(input => {
                const val = parseFloat(input.value) || 0;
                sum += val;
            });
            displayTotal.value = sum > 0 ? sum : '';
        }

        // Listener event saat nilai input diubah oleh pengguna
        calcInputs.forEach(input => {
            input.addEventListener('input', updateTotal);
        });

        // Jalankan kalkulasi awal saat halaman dimuat
        updateTotal();
    });
</script>
@endpush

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
