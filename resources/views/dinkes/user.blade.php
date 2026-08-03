@extends('layouts.admin')

@section('title', 'Data User - Master Data')

@section('breadcrumb')
    <div class="breadcrumb">
        Master Data <span>></span> User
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
    
    <div class="admin-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <div class="action-left">
            <button type="button" class="btn-primary" style="background-color: var(--admin-primary);" onclick="document.getElementById('tambahModal').style.display='flex'">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </div>
        <div class="action-right">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari...." onkeyup="filterTable()">
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table" id="userTable">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Nama</th>
                    <th width="22%">Email / Username</th>
                    <th width="14%">Role</th>
                    <th width="15%">Puskesmas</th>
                    <th width="24%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 600; color: #1e293b;">{{ $item->name }}</td>
                    <td style="font-weight: 500; color: #3b82f6;">{{ $item->email }}</td>
                    <td>
                        @if($item->role === 'superadmin')
                            <span class="role-badge role-superadmin"><i class="fas fa-shield-alt"></i> Superadmin</span>
                        @elseif($item->role === 'dinkes')
                            <span class="role-badge role-dinkes"><i class="fas fa-user-shield"></i> Petugas Dinkes</span>
                        @else
                            <span class="role-badge role-puskesmas"><i class="fas fa-hospital-user"></i> Petugas Puskesmas</span>
                        @endif
                    </td>
                    <td>
                        @if($item->role === 'puskesmas' && $item->puskesmas)
                            <span style="font-weight: 600; color: #0f172a;">{{ $item->puskesmas->nama_puskesmas }}</span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.4rem; align-items: center; flex-wrap: wrap;">
                            @if((auth()->user()->isSuperadmin() || session()->has('impersonator_id')) && auth()->id() !== $item->id)
                                <form action="{{ route('impersonate', $item->id) }}" method="POST" style="display: inline; margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-impersonate" title="Login sebagai user ini">
                                        <i class="fas fa-sign-in-alt"></i> Login
                                    </button>
                                </form>
                            @endif
                            <button type="button" class="btn-action btn-edit" onclick="openEditModal({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ addslashes($item->email) }}', '{{ $item->role }}', '{{ $item->puskesmas_id }}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" class="btn-action btn-delete" onclick="openDeleteModal({{ $item->id }})">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #6b7280; padding: 2rem;">Tidak ada data User.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    {{-- Modal Tambah --}}
    <div id="tambahModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Data User</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('tambahModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ request()->is('superadmin*') ? route('superadmin.user.store') : route('dinkes.user.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" required placeholder="Contoh: Petugas Dinkes Jember">
                    </div>
                    <div class="form-group">
                        <label for="email">Email / Username</label>
                        <input type="email" name="email" id="email" class="form-control" required placeholder="Contoh: user@jemberkab.go.id">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required placeholder="Minimal 6 karakter">
                    </div>
                    <div class="form-group">
                        <label for="role">Role Akses</label>
                        <select name="role" id="role" class="form-control" required onchange="togglePuskesmasSelect('tambah')">
                            @if(request()->is('superadmin*') || (auth()->check() && auth()->user()->isSuperadmin()))
                                <option value="superadmin">Superadmin</option>
                            @endif
                            <option value="dinkes">Petugas Dinkes</option>
                            <option value="puskesmas">Petugas Puskesmas</option>
                        </select>
                    </div>
                    <div class="form-group" id="tambahPuskesmasGroup" style="display: none;">
                        <label for="puskesmas_id">Tautkan ke Puskesmas</label>
                        <select name="puskesmas_id" id="puskesmas_id" class="form-control">
                            <option value="" selected disabled>-- Pilih Puskesmas --</option>
                            @foreach($puskesmasList as $pkm)
                                @php
                                    $hasAccount = in_array($pkm->id, $assignedPuskesmasIds ?? []);
                                    $nama = \Illuminate\Support\Str::startsWith($pkm->nama_puskesmas, 'Puskesmas') ? $pkm->nama_puskesmas : 'Puskesmas ' . $pkm->nama_puskesmas;
                                    $location = ($pkm->nama_puskesmas === $pkm->kecamatan || \Illuminate\Support\Str::contains($pkm->nama_puskesmas, $pkm->kecamatan)) ? '' : ' (Kec. ' . $pkm->kecamatan . ')';
                                    $statusText = $hasAccount ? ' [Sudah Ada Akun]' : '';
                                    $displayText = $nama . $location . $statusText;
                                @endphp
                                <option value="{{ $pkm->id }}" {{ $hasAccount ? 'disabled' : '' }}>
                                    {{ $displayText }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('tambahModal').style.display='none'">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="editModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Data User</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('editModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_name">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_email">Email / Username</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_password">Password Baru (Opsional)</label>
                        <input type="password" name="password" id="edit_password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
                    </div>
                    <div class="form-group">
                        <label for="edit_role">Role Akses</label>
                        <select name="role" id="edit_role" class="form-control" required onchange="togglePuskesmasSelect('edit')">
                            @if(request()->is('superadmin*') || (auth()->check() && auth()->user()->isSuperadmin()))
                                <option value="superadmin">Superadmin</option>
                            @endif
                            <option value="dinkes">Petugas Dinkes</option>
                            <option value="puskesmas">Petugas Puskesmas</option>
                        </select>
                    </div>
                    <div class="form-group" id="editPuskesmasGroup" style="display: none;">
                        <label for="edit_puskesmas_id">Tautkan ke Puskesmas</label>
                        <select name="puskesmas_id" id="edit_puskesmas_id" class="form-control">
                            <option value="" selected disabled>-- Pilih Puskesmas --</option>
                            @foreach($puskesmasList as $pkm)
                                @php
                                    $hasAccount = in_array($pkm->id, $assignedPuskesmasIds ?? []);
                                    $nama = \Illuminate\Support\Str::startsWith($pkm->nama_puskesmas, 'Puskesmas') ? $pkm->nama_puskesmas : 'Puskesmas ' . $pkm->nama_puskesmas;
                                    $location = ($pkm->nama_puskesmas === $pkm->kecamatan || \Illuminate\Support\Str::contains($pkm->nama_puskesmas, $pkm->kecamatan)) ? '' : ' (Kec. ' . $pkm->kecamatan . ')';
                                    $statusText = $hasAccount ? ' [Sudah Ada Akun]' : '';
                                    $displayText = $nama . $location . $statusText;
                                @endphp
                                <option value="{{ $pkm->id }}">
                                    {{ $displayText }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('editModal').style.display='none'">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus --}}
    <div id="deleteModal" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button type="button" class="btn-close" onclick="document.getElementById('deleteModal').style.display='none'"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <p style="margin: 0; color: #374151;">Apakah Anda yakin ingin menghapus data user ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="document.getElementById('deleteModal').style.display='none'">Batal</button>
                <form id="deleteForm" action="" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-primary" style="background-color: #ef4444; border-color: #ef4444;">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    var tambahTomSelect, editTomSelect;

    document.addEventListener("DOMContentLoaded", function() {
        tambahTomSelect = new TomSelect("#puskesmas_id", {
            create: false,
            maxOptions: null,
            placeholder: "-- Pilih Puskesmas --",
        });

        editTomSelect = new TomSelect("#edit_puskesmas_id", {
            create: false,
            maxOptions: null,
            placeholder: "-- Pilih Puskesmas --",
        });
    });

    function togglePuskesmasSelect(type) {
        if (type === 'tambah') {
            const role = document.getElementById('role').value;
            const group = document.getElementById('tambahPuskesmasGroup');
            group.style.display = (role === 'puskesmas') ? 'block' : 'none';
        } else {
            const role = document.getElementById('edit_role').value;
            const group = document.getElementById('editPuskesmasGroup');
            group.style.display = (role === 'puskesmas') ? 'block' : 'none';
        }
    }

    function openEditModal(id, name, email, role, puskesmasId) {
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role;
        document.getElementById('edit_password').value = '';
        
        if (editTomSelect) {
            editTomSelect.setValue(puskesmasId || '');
        } else {
            document.getElementById('edit_puskesmas_id').value = puskesmasId || '';
        }

        togglePuskesmasSelect('edit');
        const prefix = "{{ request()->is('superadmin*') ? '/superadmin/user/' : '/dinkes/user/' }}";
        document.getElementById('editForm').action = prefix + id;
        document.getElementById('editModal').style.display = 'flex';
    }

    function openDeleteModal(id) {
        const prefix = "{{ request()->is('superadmin*') ? '/superadmin/user/' : '/dinkes/user/' }}";
        document.getElementById('deleteForm').action = prefix + id;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('userTable');
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const tdName = trs[i].getElementsByTagName('td')[1];
            const tdEmail = trs[i].getElementsByTagName('td')[2];
            const tdRole = trs[i].getElementsByTagName('td')[3];
            const tdPusk = trs[i].getElementsByTagName('td')[4];
            if (tdName || tdEmail || tdRole || tdPusk) {
                const textName = tdName ? tdName.textContent || tdName.innerText : '';
                const textEmail = tdEmail ? tdEmail.textContent || tdEmail.innerText : '';
                const textRole = tdRole ? tdRole.textContent || tdRole.innerText : '';
                const textPusk = tdPusk ? tdPusk.textContent || tdPusk.innerText : '';
                if (textName.toLowerCase().indexOf(filter) > -1 || 
                    textEmail.toLowerCase().indexOf(filter) > -1 || 
                    textRole.toLowerCase().indexOf(filter) > -1 ||
                    textPusk.toLowerCase().indexOf(filter) > -1) {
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
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
.ts-wrapper, .ts-wrapper.form-control {
    width: 100% !important;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    height: auto !important;
}
.ts-dropdown {
    z-index: 2000 !important;
}
.ts-dropdown .ts-dropdown-content {
    max-height: 200px !important;
    overflow-y: auto !important;
}
.ts-control {
    width: 100% !important;
    border: 1px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 0 0.75rem !important;
    font-size: 0.95rem !important;
    box-shadow: none !important;
    height: 42px !important;
    display: flex !important;
    align-items: center !important;
    box-sizing: border-box !important;
    background-color: white !important;
}
.ts-control.focus {
    border-color: var(--admin-primary, #0d9488) !important;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2) !important;
}
.role-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 0.3rem 0.65rem;
    border-radius: 9999px;
    font-size: 0.8rem;
    font-weight: 600;
}
.role-superadmin {
    background-color: #1e293b;
    color: #ffffff;
}
.role-dinkes {
    background-color: #dbeafe;
    color: #1e40af;
}
.role-puskesmas {
    background-color: #dcfce7;
    color: #166534;
}
.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0.4rem 0.8rem;
    font-size: 0.825rem;
    font-weight: 600;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    min-width: 82px;
    height: 34px;
    text-align: center;
    box-sizing: border-box;
    transition: all 0.2s ease;
    text-decoration: none;
}
.btn-impersonate {
    background-color: #0284c7;
    color: #ffffff;
}
.btn-impersonate:hover {
    background-color: #0369a1;
}
.btn-edit {
    background-color: #2563eb;
    color: #ffffff;
}
.btn-edit:hover {
    background-color: #1d4ed8;
}
.btn-delete {
    background-color: #ef4444;
    color: #ffffff;
}
.btn-delete:hover {
    background-color: #dc2626;
}
.modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal-content {
    background: white;
    border-radius: 12px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    overflow: visible;
}
.modal-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.modal-header h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}
.btn-close {
    background: none;
    border: none;
    font-size: 1.25rem;
    cursor: pointer;
    color: #6b7280;
}
.modal-body {
    padding: 1.5rem;
    max-height: 75vh;
    overflow-y: auto;
}
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #374151;
}
.form-control, select.form-control {
    width: 100% !important;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 1rem;
    box-sizing: border-box;
    height: 42px;
    background-color: white;
}
.form-control:focus {
    outline: none;
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2);
}
.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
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
