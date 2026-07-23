@extends('layouts.admin') // Sesuaikan dengan layout admin Anda

@section('content')
<div class="container-fluid p-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-3">Tambah Akun Pengguna Baru</h4>
                <p class="text-muted small mb-4">Tambahkan akun barista atau admin, serta hubungkan barista ke unit gerobaknya.</p>

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Pengguna</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Alma / Dina" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Email (untuk Login)</label>
                        <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Hak Akses (Role)</label>
                        <select name="role" class="form-select" id="roleSelect" required>
                            <option value="" disabled selected>-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="barista">Barista</option>
                        </select>
                    </div>

                    <!-- Pilihan Kendaraan / Gerobak (Khusus Barista) -->
                    <div class="mb-4" id="kendaraanSection">
                        <label class="form-label fw-bold small">Tugaskan ke Kendaraan / Gerobak</label>
                        <select name="id_kendaraan" class="form-select">
                            <option value="">-- Pilih Kode Unit / Gerobak --</option>
                            @foreach($kendaraans as $k)
                                <option value="{{ $k->id_kendaraan }}">
                                    {{ $k->id_kendaraan }} - {{ $k->nama_kendaraan ?? 'Gerobak Kopi' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Pilih unit gerobak yang sama jika akun ini adalah partner (shift) dari gerobak tersebut.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-dark px-4 fw-bold">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection