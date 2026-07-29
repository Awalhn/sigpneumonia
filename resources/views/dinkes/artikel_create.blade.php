@extends('layouts.admin')

@section('title', 'Tambah Artikel & Berita')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Data <span>></span> <a href="{{ route('dinkes.artikel') }}" style="color: inherit; text-decoration: none;">Artikel & Berita</a> <span>></span> Tambah Artikel & Berita
    </div>
@endsection

@section('content')
<div class="admin-card" style="border-radius: 20px; padding: 2rem;">
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="margin-bottom: 1.75rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">
                Tambah Artikel & Berita Baru
            </h1>
            <p style="color: #64748b; margin: 0.2rem 0 0 0; font-size: 0.875rem;">
                Isi formulir berikut untuk mempublikasikan konten artikel atau berita baru
            </p>
        </div>
        <a href="{{ route('dinkes.artikel') }}" class="btn-pill btn-pill-secondary">
            <i class="fas fa-arrow-left" style="margin-right: 6px;"></i> Kembali
        </a>
    </div>

    <form action="{{ route('dinkes.artikel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group-custom">
            <label for="judul">Judul Artikel / Berita *</label>
            <input type="text" name="judul" id="judul" class="form-control-custom" value="{{ old('judul') }}" required placeholder="Contoh: Pentingnya Vaksinasi PCV untuk Mencegah Pneumonia pada Balita">
        </div>

        <div class="form-group-grid">
            <div class="form-group-custom">
                <label for="kategori">Kategori *</label>
                <select name="kategori" id="kategori" class="form-control-custom" required>
                    <option value="Edukasi" {{ old('kategori') == 'Edukasi' ? 'selected' : '' }}>Edukasi</option>
                    <option value="Berita" {{ old('kategori') == 'Berita' ? 'selected' : '' }}>Berita</option>
                    <option value="Penelitian" {{ old('kategori') == 'Penelitian' ? 'selected' : '' }}>Penelitian</option>
                    <option value="Tips" {{ old('kategori') == 'Tips' ? 'selected' : '' }}>Tips</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="tanggal">Tanggal Publikasi *</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control-custom" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group-custom">
                <label for="penulis">Penulis *</label>
                <input type="text" name="penulis" id="penulis" class="form-control-custom" value="{{ old('penulis', 'Admin Dinkes') }}" required>
            </div>
        </div>

        <div class="form-group-custom">
            <label for="gambar">Gambar Sampul (Opsional)</label>
            <input type="file" name="gambar" id="gambar" accept="image/*" style="display: none;" onchange="updateFileName(this)">
            
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <button type="button" class="btn-pill btn-pill-secondary" style="height: 44px; padding: 0 1.25rem; font-size: 0.9rem; border-radius: 8px; white-space: nowrap; display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box; background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600;" onclick="document.getElementById('gambar').click()">
                    Choose File
                </button>
                <input type="text" id="fileNameDisplay" class="form-control-custom" readonly placeholder="No file chosen" style="flex: 1; height: 44px; background-color: #f8fafc; cursor: pointer;" onclick="document.getElementById('gambar').click()">
                <button type="button" class="btn-pill btn-pill-secondary" style="height: 44px; padding: 0 1.25rem; font-size: 0.9rem; border-radius: 8px; white-space: nowrap; display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box;" onclick="clearFileSelection()">
                    <i class="fas fa-trash-alt" style="margin-right: 6px;"></i> Hapus
                </button>
            </div>
            <small style="color: #64748b; font-size: 0.85rem; margin-top: 0.35rem; display: block;">Format gambar yang didukung: JPG, PNG, WEBP. Maksimal 2MB.</small>
        </div>

        <div class="form-group-custom">
            <label for="ringkasan">Ringkasan Singkat (Penjelasan Singkat) *</label>
            <textarea name="ringkasan" id="ringkasan" class="form-control-custom" rows="3" required placeholder="Tuliskan 2-3 kalimat ringkasan yang akan ditampilkan pada kartu artikel di halaman utama...">{{ old('ringkasan') }}</textarea>
        </div>

        <div class="form-group-custom">
            <label for="konten">Isi Konten Artikel Lengkap</label>
            <textarea name="konten" id="konten" class="form-control-custom" rows="12" placeholder="Tuliskan isi artikel secara lengkap di sini...">{{ old('konten') }}</textarea>
        </div>

        <div class="form-group-custom highlight-box" style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', '1') ? 'checked' : '' }} style="width: 20px; height: 20px; cursor: pointer;">
            <label for="is_published" style="margin: 0; cursor: pointer; font-weight: 600; color: #1e293b;">
                Publikasikan langsung ke Halaman Beranda dan Situs Publik
            </label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem;">
            <a href="{{ route('dinkes.artikel') }}" class="btn-pill btn-pill-secondary">
                Batal
            </a>
            <button type="submit" class="btn-pill btn-pill-primary">
                <i class="fas fa-save" style="margin-right: 6px;"></i> Simpan Artikel
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function updateFileName(input) {
        const display = document.getElementById('fileNameDisplay');
        if (input.files && input.files[0]) {
            display.value = input.files[0].name;
        } else {
            display.value = '';
        }
    }

    function clearFileSelection() {
        const input = document.getElementById('gambar');
        const display = document.getElementById('fileNameDisplay');
        if (input) input.value = '';
        if (display) display.value = '';
    }
</script>
@endpush

@push('styles')
<style>
.form-group-custom {
    margin-bottom: 1.5rem;
}
.form-group-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}
.form-group-grid .form-group-custom {
    margin-bottom: 0;
}
.form-group-custom label {
    display: block;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}
.form-control-custom {
    width: 100%;
    padding: 0.65rem 1rem;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 0.95rem;
    outline: none;
    box-sizing: border-box;
    transition: all 0.2s;
    background-color: white;
}
.form-control-custom:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}
.highlight-box {
    background-color: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
    padding: 1rem 1.25rem;
    margin-top: 0;
    margin-bottom: 1.5rem;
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
