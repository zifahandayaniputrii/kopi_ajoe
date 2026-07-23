

<?php $__env->startSection('content'); ?>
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
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show small fw-bold" role="alert">
            <i class="bi bi-check-circle me-1"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show small fw-bold" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show small fw-bold" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> <?php echo e($errors->first()); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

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
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="ps-4 fw-bold text-secondary"><?php echo e($users->firstItem() + $index); ?></td>
                                <td class="fw-bold text-dark"><?php echo e($u->name); ?></td>
                                <td class="text-muted"><?php echo e($u->email); ?></td>
                                <td>
                                    <span class="badge <?php echo e($u->role === 'admin' ? 'bg-danger' : 'bg-secondary'); ?> text-uppercase px-2.5 py-1.5">
                                        <?php echo e($u->role); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($u->id_kendaraan): ?>
                                        <span class="badge bg-light text-dark border mb-1"><?php echo e($u->id_kendaraan); ?></span><br>
                                        <small class="text-muted fw-semibold">
                                            <?php echo e($u->nama_kendaraan ?? 'Gerobak'); ?> - <?php echo e($u->lokasi_mangkal ?? 'Area belum diatur'); ?>

                                        </small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <!-- Tombol Edit Trigger Modal -->
                                    <button type="button" class="btn btn-warning btn-sm text-white fw-bold px-2 py-1 me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit<?php echo e($u->id); ?>">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="<?php echo e(route('admin.users.destroy', $u->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold px-2 py-1">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- MODAL EDIT AKUN PER ITEM -->
                            <div class="modal fade" id="modalEdit<?php echo e($u->id); ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="fw-bold">Edit Akun Pengguna</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="<?php echo e(route('admin.users.update', $u->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Nama Lengkap</label>
                                                    <input type="text" name="name" value="<?php echo e($u->name); ?>" required class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Email</label>
                                                    <input type="email" name="email" value="<?php echo e($u->email); ?>" required class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Password Baru (Opsional)</label>
                                                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Role / Hak Akses</label>
                                                    <select name="role" class="form-select fw-bold" required>
                                                        <option value="admin" <?php echo e($u->role === 'admin' ? 'selected' : ''); ?>>Admin</option>
                                                        <option value="barista" <?php echo e($u->role === 'barista' ? 'selected' : ''); ?>>Barista</option>
                                                    </select>
                                                </div>
                                                <!-- PILIHAN KENDARAAN DI MODAL EDIT -->
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-uppercase">Hubungkan ke Gerobak / Unit</label>
                                                    <select name="id_kendaraan" class="form-select">
                                                        <option value="">-- Tanpa Kendaraan / Admin --</option>
                                                        <?php $__currentLoopData = $kendaraans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($k->id_kendaraan); ?>" <?php echo e($u->id_kendaraan == $k->id_kendaraan ? 'selected' : ''); ?>>
                                                                <?php echo e($k->id_kendaraan); ?> - <?php echo e($k->nama_kendaraan ?? 'Gerobak'); ?> (<?php echo e($k->area_monitoring ?? 'Area -'); ?>)
                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <div class="d-flex justify-content-center mt-4">
                    <?php echo e($users->links()); ?>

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
            <form action="<?php echo e(route('admin.users.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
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
                            <?php $__currentLoopData = $kendaraans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id_kendaraan); ?>">
                                    <?php echo e($k->id_kendaraan); ?> - <?php echo e($k->nama_kendaraan ?? 'Gerobak'); ?> (<?php echo e($k->area_monitoring ?? 'Area -'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xamppp\htdocs\kopi-ajoe-app\resources\views/admin/users/index.blade.php ENDPATH**/ ?>