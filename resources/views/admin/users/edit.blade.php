@extends('layouts.admin') // Sesuaikan dengan layout admin Anda

@section('content')
<div class="container-fluid p-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-3">Edit Akun Pengguna</h4>
                <p class="text-muted small mb-4">Perbarui informasi akun atau ubah penugasan gerobak barista.</p>

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Pengguna</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Hak Akses (Role)</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="barista" {{ $user->role == 'barista' ? 'selected' : '' }}>Barista</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Tugaskan ke Kendaraan / Gerobak</label>
                        <select name="id_kendaraan" class="form-select">
                            <option value="">-- Pilih Kode Unit / Gerobak --</option>
                            @foreach($kendaraans as $k)
                                <option value="{{ $k->id_kendaraan }}" {{ $user->id_kendaraan == $k->id_kendaraan ? 'selected' : '' }}>
                                    {{ $k->id_kendaraan }} - {{ $k->nama_kendaraan ?? 'Gerobak Kopi' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-dark px-4 fw-bold">Perbarui Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection