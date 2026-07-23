

<?php $__env->startSection('content'); ?>
<div class="container-fluid p-0 p-md-2">
    
    <!-- HEADER & TOTAL PENJUALAN -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard Barista</h4>
            <p class="text-muted small mb-0">Kelola input penjualan harian Anda.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <!-- Kartu Total Penjualan -->
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-4 border-dark px-4 py-2">
                <p class="text-muted small mb-0 fw-bold">TOTAL TERJUAL HARI INI</p>
                <h4 class="fw-bold text-dark mb-0"><?php echo e($totalPorsiTerjual ?? 0); ?> <span class="fs-6 fw-normal text-muted">Porsi</span></h4>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- KOLOM KIRI: FORM INPUT PENJUALAN -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3 text-dark">☕ Form Input Penjualan</h5>
                
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show small" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('barista.updateStok')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Pilih Menu</label>
                        <select name="id_produk" class="form-select fw-bold py-2" required>
                            <option value="" disabled selected>-- Pilih Menu Kopi --</option>
                            <?php $__currentLoopData = $stoks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $sisa = $item->stok ?? 0; ?>
                                <option value="<?php echo e($item->id_produk); ?>" <?php echo e($sisa <= 0 ? 'disabled' : ''); ?>>
                                    <?php echo e($item->nama_produk); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Jumlah Porsi</label>
                        <input type="number" name="jumlah" class="form-control fw-bold py-2" min="1" placeholder="Masukkan angka..." required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 fw-bold py-2 shadow-sm">
                        Simpan Penjualan
                    </button>
                </form>
            </div>
        </div>

        <!-- KOLOM KANAN: STATUS SISA STOK -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3 text-dark">📦 Sisa Stok Gerobak</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-2">Menu</th>
                                <th class="text-center py-2">Sisa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $stoks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-bold small py-3"><?php echo e($stok->nama_produk); ?></td>
                                <td class="text-center py-3">
                                    <?php $sisaStok = $stok->stok ?? 0; ?>
                                    <?php if($sisaStok > 10): ?>
                                        <span class="badge bg-success px-2 py-1"><?php echo e($sisaStok); ?></span>
                                    <?php elseif($sisaStok > 0): ?>
                                        <span class="badge bg-warning text-dark px-2 py-1"><?php echo e($sisaStok); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-danger px-2 py-1">Habis</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4 small">Belum ada data stok.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.barista', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xamppp\htdocs\kopi-ajoe-app\resources\views/barista/dashboard.blade.php ENDPATH**/ ?>