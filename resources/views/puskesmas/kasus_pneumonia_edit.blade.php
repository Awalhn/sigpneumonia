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

    @if(isset($deadlineInfo) && $deadlineInfo['has_deadline'])
        @if($deadlineInfo['is_unlocked'])
            <div class="alert alert-success" style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.5rem; background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; border-radius: 8px; padding: 1rem 1.25rem;">
                <i class="fas fa-unlock-alt" style="font-size: 1.5rem;"></i>
                <div>
                    <strong style="font-size: 1rem;">Dispensasi Aktif:</strong> Admin Dinkes telah membuka kembali akses pengisian data ini sampai dengan <strong>{{ $deadlineInfo['formatted_deadline'] }}</strong>.
                </div>
            </div>
        @elseif($deadlineInfo['is_locked'])
            <div class="alert alert-danger" style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.5rem; background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; border-radius: 8px; padding: 1rem 1.25rem;">
                <i class="fas fa-lock" style="font-size: 1.5rem;"></i>
                <div>
                    <strong style="font-size: 1rem;">Akses Pengisian Ditutup (Melewati Deadline):</strong> Batas waktu pengisian data periode ini telah berakhir pada <strong>{{ $deadlineInfo['formatted_deadline'] }}</strong>. Form saat ini dalam mode Hanya-Baca (Read-Only). Jika memerlukan pengisian ulang, silakan hubungi Admin Dinkes.
                </div>
            </div>
        @else
            <div class="alert alert-info" style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.5rem; background-color: #e0f2fe; color: #075985; border: 1px solid #bae6fd; border-radius: 8px; padding: 1rem 1.25rem;">
                <i class="far fa-clock" style="font-size: 1.5rem;"></i>
                <div>
                    <strong style="font-size: 1rem;">Pengingat Deadline:</strong> Batas waktu pengisian data untuk {{ $namaBulan }} {{ $tahun }} adalah <strong>{{ $deadlineInfo['formatted_deadline'] }}</strong>.
                </div>
            </div>
        @endif
    @endif

    <form action="{{ route('puskesmas.kasus_pneumonia.update_bulan', ['tahun' => $tahun, 'bulan' => $bulan]) }}" method="POST">
        @csrf
        @method('PUT')

        <fieldset {{ isset($deadlineInfo) && $deadlineInfo['is_locked'] ? 'disabled="disabled"' : '' }} style="border: none; padding: 0; margin: 0;">

        @php
            $displayPopulasi = ($record && $record->populasi_balita !== null) ? $record->populasi_balita : ($populasiMaster ?? '');
            $displayTarget = ($record && $record->target_penemuan_kasus_pneumonia !== null) ? $record->target_penemuan_kasus_pneumonia : ($targetMaster ?? '');
        @endphp

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 1.75rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Populasi Balita</label>
                <div style="background-color: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; padding: 0.75rem 1rem; font-size: 1rem; font-weight: 600; color: #334155; height: 46px; display: flex; align-items: center;">
                    {{ ($displayPopulasi !== '' && $displayPopulasi !== null) ? number_format((float)$displayPopulasi, 0, ',', '.') : '-' }}
                </div>
                <input type="hidden" name="populasi_balita" id="populasi_balita" value="{{ $displayPopulasi }}">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Target Penemuan Kasus Pneumonia</label>
                <div style="background-color: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; padding: 0.75rem 1rem; font-size: 1rem; font-weight: 600; color: #334155; height: 46px; display: flex; align-items: center;">
                    {{ ($displayTarget !== '' && $displayTarget !== null) ? number_format((float)$displayTarget, 0, ',', '.') : '-' }}
                </div>
                <input type="hidden" name="target_penemuan_kasus_pneumonia" id="target_penemuan_kasus_pneumonia" value="{{ $displayTarget }}">
            </div>
        </div>

        {{-- Section Pneumonia & Pneumonia Berat (Side-by-Side Containers) --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
            {{-- Panel Pneumonia --}}
            <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div style="color: #2563eb; font-weight: 700; font-size: 1.1rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-stethoscope"></i> Pneumonia
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="pneumonia_kurang_1_l" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">&lt; 1 thn (L)</label>
                    <input type="number" min="0" name="pneumonia_kurang_1_l" id="pneumonia_kurang_1_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_kurang_1_l ? $record->pneumonia_kurang_1_l : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="pneumonia_kurang_1_p" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">&lt; 1 thn (P)</label>
                    <input type="number" min="0" name="pneumonia_kurang_1_p" id="pneumonia_kurang_1_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_kurang_1_p ? $record->pneumonia_kurang_1_p : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="pneumonia_1_5_l" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">1 - 5 thn (L)</label>
                    <input type="number" min="0" name="pneumonia_1_5_l" id="pneumonia_1_5_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_1_5_l ? $record->pneumonia_1_5_l : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="pneumonia_1_5_p" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">1 - 5 thn (P)</label>
                    <input type="number" min="0" name="pneumonia_1_5_p" id="pneumonia_1_5_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_1_5_p ? $record->pneumonia_1_5_p : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>
            </div>

            {{-- Panel Pneumonia Berat --}}
            <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div style="color: #dc2626; font-weight: 700; font-size: 1.1rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-procedures"></i> Pneumonia Berat
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="pneumonia_berat_kurang_1_l" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">&lt; 1 thn (L)</label>
                    <input type="number" min="0" name="pneumonia_berat_kurang_1_l" id="pneumonia_berat_kurang_1_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_kurang_1_l ? $record->pneumonia_berat_kurang_1_l : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="pneumonia_berat_kurang_1_p" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">&lt; 1 thn (P)</label>
                    <input type="number" min="0" name="pneumonia_berat_kurang_1_p" id="pneumonia_berat_kurang_1_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_kurang_1_p ? $record->pneumonia_berat_kurang_1_p : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="pneumonia_berat_1_5_l" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">1 - 5 thn (L)</label>
                    <input type="number" min="0" name="pneumonia_berat_1_5_l" id="pneumonia_berat_1_5_l" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_1_5_l ? $record->pneumonia_berat_1_5_l : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="pneumonia_berat_1_5_p" style="font-weight: 600; color: #334155; font-size: 0.95rem; display: block; margin-bottom: 0.4rem;">1 - 5 thn (P)</label>
                    <input type="number" min="0" name="pneumonia_berat_1_5_p" id="pneumonia_berat_1_5_p" class="form-control calc-input" value="{{ $record && $record->pneumonia_berat_1_5_p ? $record->pneumonia_berat_1_5_p : '' }}" style="background-color: #f8fafc; height: 42px; border-radius: 6px; font-size: 0.95rem; border: 1px solid #e2e8f0; width: 100%;">
                </div>
            </div>
        </div>

        {{-- Total Kasus Pneumonia Balita (Readonly Input) --}}
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="displayTotalPneumonia" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Total Kasus Pneumonia Balita</label>
            <input type="text" id="displayTotalPneumonia" readonly class="form-control" value="0" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; font-weight: 700; color: #0f172a; border: 1px solid #e2e8f0; width: 100%;">
        </div>

        <div class="form-group" style="margin-bottom: 2.25rem;">
            <label for="jumlah_kematian" style="font-weight: 700; color: #1e293b; font-size: 1.05rem; display: block; margin-bottom: 0.6rem;">Jumlah Kematian</label>
            <input type="number" min="0" name="jumlah_kematian" id="jumlah_kematian" class="form-control" value="{{ $record && $record->jumlah_kematian ? $record->jumlah_kematian : '' }}" placeholder="" style="background-color: #f8fafc; height: 46px; border-radius: 6px; font-size: 1rem; border: 1px solid #e2e8f0; width: 100%;">
        </div>

        </fieldset>

        {{-- Centered Action Buttons --}}
        <div style="display: flex; justify-content: center; gap: 1rem; margin-top: 1rem;">
            @if(isset($deadlineInfo) && $deadlineInfo['is_locked'])
                <button type="button" disabled class="btn-primary" style="padding: 0.65rem 2.5rem; background-color: #94a3b8; border-color: #94a3b8; font-weight: 600; font-size: 1rem; border-radius: 9999px; cursor: not-allowed;">
                    <i class="fas fa-lock"></i> Terkunci (Lewat Deadline)
                </button>
            @else
                <button type="submit" class="btn-primary" style="padding: 0.65rem 3rem; background-color: #2563eb; border-color: #2563eb; font-weight: 600; font-size: 1rem; border-radius: 9999px; box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);">
                    <i class="fas fa-save"></i> Simpan
                </button>
            @endif
            <a href="{{ route('puskesmas.kasus_pneumonia.bulan', $tahun) }}" class="btn-secondary" style="padding: 0.65rem 3rem; background-color: #e2e8f0; color: #334155; font-weight: 600; font-size: 1rem; text-decoration: none; border-radius: 9999px; display: inline-block;">
                Kembali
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
