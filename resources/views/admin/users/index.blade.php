@extends('layouts.admin')

@section('content')
<div class="container-fluid px-0">
    <!-- Header & Tombol Tambah -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-black text-dark mb-1">Manajemen Akun Pengguna</h2>
            <p class="text-muted small mb-0">Kelola data akun Admin dan Barista Kopi Ajoe</p>
        </div>
        <button type="button" class="btn btn-dark fw-bold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Akun Baru
        </button>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small fw-bold" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show small fw-bold" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small fw-bold" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel Data Akun -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase fs-7 text-secondary">
                        <tr>
                            <th class="py-3 ps-4">No</th>
                            <th class="py-3">Nama</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Role / Hak Akses</th>
                            <th class="py-3">ID Kendaraan & Area Monitoring</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @foreach($users as $index => $u)
                            <tr>
                                <td class="ps-4 fw-bold text-secondary">{{ $users->firstItem() + $index }}</td>
                                <td class="fw-bold text-dark">{{ $u->name }}</td>
                                <td class="text-muted">{{ $u->email }}</td>
                                <td>
                                    <span class="badge {{ $u->role === 'admin' ? 'bg-danger' : 'bg-secondary' }} text-uppercase px-2.5 py-1.5">
                                        {{ $u->role }}
                                    </span>
                                </td>
                                <td>
                                    @if($u->id_kendaraan)
                                        <span class="badge bg-light text-dark border mb-1">{{ $u->id_kendaraan }}</span><br>
                                        <small class="text-muted fw-semibold">
                                            {{ $u->nama_kendaraan ?? 'Gerobak' }} - {{ $u->lokasi_mangkal ?? 'Area belum diatur' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <!-- Tombol Edit Trigger Modal -->
                                    <button type="button" class="btn btn-warning btn-sm text-white fw-bold px-2 py-1 me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit{{ $u->id }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold px-2 py-1">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- MODAL EDIT AKUN PER ITEM -->
                            <div class="modal fade" id="modalEdit{{ $u->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="fw-bold">Edit Akun Pengguna</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.users.update', $u->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Nama Lengkap</label>
                                                    <input type="text" name="name" value="{{ $u->name }}" required class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Email</label>
                                                    <input type="email" name="email" value="{{ $u->email }}" required class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Password Baru (Opsional)</label>
                                                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Role / Hak Akses</label>
                                                    <select name="role" class="form-select fw-bold" required>
                                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                                        <option value="barista" {{ $u->role === 'barista' ? 'selected' : '' }}>Barista</option>
                                                    </select>
                                                </div>
                                                <!-- PILIHAN KENDARAAN DI MODAL EDIT -->
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Hubungkan ke Gerobak / Unit</label>
                                                    <select name="id_kendaraan" class="form-select">
                                                        <option value="">-- Tanpa Kendaraan / Admin --</option>
                                                        @foreach($kendaraans as $k)
                                                            <option value="{{ $k->id_kendaraan }}" {{ $u->id_kendaraan == $k->id_kendaraan ? 'selected' : '' }}>
                                                                {{ $k->id_kendaraan }} - {{ $k->nama_kendaraan ?? 'Gerobak' }} ({{ $k->area_monitoring ?? 'Area -' }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-dark fw-bold">Perbarui</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH AKUN -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Tambah Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Nama Lengkap</label>
                        <input type="text" name="name" required class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="emailTambah" class="form-control" placeholder="contoh@kopiajoe.com" required>
                        <div class="form-text small text-muted">Format email wajib diisi dengan benar (mengandung '@').</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="passwordTambah" class="form-control" placeholder="Minimal 6 karakter" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordTambah">
                                <i class="bi bi-eye" id="toggleIconTambah"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Role / Hak Akses</label>
                        <select name="role" class="form-select fw-bold" required>
                            <option value="admin">Admin</option>
                            <option value="barista">Barista</option>
                        </select>
                    </div>
                    <!-- PILIHAN KENDARAAN DI MODAL TAMBAH -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Hubungkan ke Gerobak / Unit (Opsional)</label>
                        <select name="id_kendaraan" class="form-select">
                            <option value="">-- Otomatis Buat Gerobak & ID Baru (Khusus Barista) --</option>
                            @foreach($kendaraans as $k)
                                <option value="{{ $k->id_kendaraan }}">
                                    {{ $k->id_kendaraan }} - {{ $k->nama_kendaraan ?? 'Gerobak' }} ({{ $k->area_monitoring ?? 'Area -' }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 11px;">Biarkan kosong jika ingin membuat gerobak & ID baru otomatis, atau pilih jika ingin menggunakan gerobak yang sudah ada.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script untuk Toggle Show/Hide Password -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleBtn = document.getElementById('togglePasswordTambah');
        const passwordInput = document.getElementById('passwordTambah');
        const toggleIcon = document.getElementById('toggleIconTambah');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                toggleIcon.classList.toggle('bi-eye');
                toggleIcon.classList.toggle('bi-eye-slash');
            });
        }
    });
</script>
@endsection