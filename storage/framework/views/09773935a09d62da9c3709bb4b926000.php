

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    
    <!-- HEADER HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Varian Menu & Stok Kopi Ajoe</h3>
            <p class="text-muted small mb-0">Kelola daftar menu, harga jual, foto, dan pantauan distribusi stok di berbagai titik lokasi.</p>
        </div>
        <button type="button" class="btn btn-dark shadow-sm px-4 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
            <i class="bi bi-plus-lg me-2"></i>Tambah Menu Baru
        </button>
    </div>
    
    <!-- NOTIFIKASI BERHASIL -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- CARD PENCARIAN -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <form action="<?php echo e(route('admin.produk')); ?>" method="GET" class="row g-3 align-items-center">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="cari" value="<?php echo e(request('cari')); ?>" class="form-control border-start-0 bg-light rounded-end-3" placeholder="Cari berdasarkan nama varian menu...">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 rounded-3 shadow-sm">Cari</button>
                <a href="<?php echo e(route('admin.produk')); ?>" class="btn btn-light border w-100 rounded-3 text-decoration-none d-flex align-items-center justify-content-center" title="Reset Pencarian">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- TABEL DATA PRODUK -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3" style="width: 5%">ID</th>
                            <th class="py-3" style="width: 12%">Foto</th>
                            <th class="py-3" style="width: 25%">Nama Varian Menu</th>
                            <th class="py-3" style="width: 15%">Harga Jual</th>
                            <th class="py-3" style="width: 28%">Pantauan Distribusi Stok Utama</th>
                            <th class="py-3 text-center" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $produk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 fw-mono text-secondary"><?php echo e($p->id_produk); ?></td>
                            <td>
                                <?php if($p->foto): ?>
                                    <!-- DIPERBAIKI: Menggunakan asset('img/' ...) karena foldernya di public/img -->
                                    <img src="<?php echo e(asset('img/' . $p->foto)); ?>" class="rounded-3 border shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <span class="badge bg-secondary text-light px-2 py-1">Tanpa Foto</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block"><?php echo e($p->nama_produk); ?></span>
                                <?php
                                    $isKopi = stripos($p->nama_produk, 'Kopi') !== false || stripos($p->nama_produk, 'Americano') !== false;
                                    $lencanaKategori = $isKopi ? 'bg-brown text-white' : 'bg-success text-white';
                                    $namaKategori = $isKopi ? 'Kopi' : 'Non Kopi';
                                ?>
                                <span class="badge <?php echo e($lencanaKategori); ?> px-2 py-0.5 mt-1" style="font-size: 10px;"><?php echo e($namaKategori); ?></span>
                            </td>
                            <td class="fw-bold text-emerald-600">
                                Rp <?php echo e(number_format($p->harga, 0, ',', '.')); ?>

                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    <i class="bi bi-info-circle-fill text-primary me-1"></i> 
                                    <?php if(stripos($p->nama_produk, 'Strong') !== false): ?>
                                        Tinggi di area Perkantoran Khatib
                                    <?php elseif(stripos($p->nama_produk, 'Butter') !== false): ?>
                                        Tinggi di UIN Lubuk Lintah & Unand
                                    <?php elseif(stripos($p->nama_produk, 'Soft') !== false): ?>
                                        Tinggi di Depan Basko Air Tawar (UNP)
                                    <?php elseif(stripos($p->nama_produk, 'Berry') !== false): ?>
                                        Banyak diminati di area GOR Agus Salim
                                    <?php elseif(stripos($p->nama_produk, 'Greentea') !== false): ?>
                                        Tinggi di Kampus UPI YPTK
                                    <?php elseif(stripos($p->nama_produk, 'Mangga') !== false): ?>
                                        Tinggi di Simp Masjid Al-Hakim (Taplau)
                                    <?php else: ?>
                                        Merata di seluruh Gerobak Stand
                                    <?php endif; ?>
                                </small>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-3 me-1" data-bs-toggle="modal" data-bs-target="#modalEditProduk<?php echo e($p->id_produk); ?>" title="Edit Menu">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="<?php echo e(route('admin.produk.destroy', $p->id_produk)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus varian menu ini?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Menu">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- MODAL EDIT PRODUK -->
                        <div class="modal fade" id="modalEditProduk<?php echo e($p->id_produk); ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <form action="<?php echo e(route('admin.produk.update', $p->id_produk)); ?>" method="POST" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">Edit Varian Menu</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">Nama Varian Menu</label>
                                                <input type="text" name="nama_produk" value="<?php echo e($p->nama_produk); ?>" class="form-control rounded-3" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">Harga Jual (Rp)</label>
                                                <input type="number" name="harga" value="<?php echo e($p->harga); ?>" class="form-control rounded-3" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">Ganti Foto Menu (Opsional)</label>
                                                <input type="file" name="foto" class="form-control rounded-3" accept="image/*">
                                                <?php if($p->foto): ?>
                                                    <div class="mt-2">
                                                        <small class="text-muted d-block">Foto Saat Ini:</small>
                                                        <!-- DIPERBAIKI: Menggunakan asset('img/' ...) juga di modal -->
                                                        <img src="<?php echo e(asset('img/' . $p->foto)); ?>" class="rounded-3 border mt-1 shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-dark rounded-3 px-4">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- END MODAL EDIT -->

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data varian menu yang tersimpan di database.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- PAGINATION -->
    <div class="mb-5">
        <?php echo e($produk->links()); ?>

    </div>

    <!-- TOMBOL KEMBALI KE DASHBOARD -->
    <div class="flex justify-start mb-4">
        <a href="/admin/dashboard" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

</div>

<!-- MODAL TAMBAH PRODUK -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="<?php echo e(route('admin.produk.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Varian Menu Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Varian Menu</label>
                        <input type="text" name="nama_produk" class="form-control rounded-3" placeholder="Contoh: Kopi Susu Aren" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Harga Jual (Rp)</label>
                        <input type="number" name="harga" class="form-control rounded-3" placeholder="Contoh: 15000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Foto Menu</label>
                        <input type="file" name="foto" class="form-control rounded-3" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-3 px-4">Tambah Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- END MODAL TAMBAH -->

<style>
    .bg-brown { background-color: #6f4e37 !important; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xamppp\htdocs\kopi-ajoe-app\resources\views/admin/daftar_produk.blade.php ENDPATH**/ ?>