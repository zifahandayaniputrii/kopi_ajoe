

<?php $__env->startSection('content'); ?>
<div class="container-fluid p-4">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        
        <!-- HEADER & FILTER LENGKAP -->
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Riwayat & Rekapitulasi Penjualan</h5>
                <p class="text-muted small mb-0">Filter laporan berdasarkan harian, mingguan, bulanan, atau tahunan</p>
            </div>

            <!-- FORM FILTER MULTI-OPSI -->
            <form method="GET" action="<?php echo e(route('barista.riwayat')); ?>" class="row g-2 align-items-center">
                <div class="col-auto">
                    <select name="filter" id="filterType" class="form-select form-select-sm fw-bold" onchange="toggleFilterInput(this.value)">
                        <option value="hari" <?php echo e(($filterType ?? '') == 'hari' ? 'selected' : ''); ?>>Harian</option>
                        <option value="minggu" <?php echo e(($filterType ?? '') == 'minggu' ? 'selected' : ''); ?>>Mingguan</option>
                        <option value="bulan" <?php echo e(($filterType ?? '') == 'bulan' ? 'selected' : ''); ?>>Bulanan</option>
                        <option value="tahun" <?php echo e(($filterType ?? '') == 'tahun' ? 'selected' : ''); ?>>Tahunan</option>
                    </select>
                </div>

                <!-- Input Harian / Mingguan -->
                <div class="col-auto input-filter-group" id="groupTanggal" style="display: <?php echo e(in_array(($filterType ?? 'hari'), ['hari', 'minggu']) ? 'block' : 'none'); ?>;">
                    <input type="date" name="tanggal" value="<?php echo e($tanggalInput ?? date('Y-m-d')); ?>" class="form-control form-control-sm fw-bold">
                </div>

                <!-- Input Bulanan -->
                <div class="col-auto input-filter-group" id="groupBulan" style="display: <?php echo e(($filterType ?? '') == 'bulan' ? 'block' : 'none'); ?>;">
                    <input type="month" name="bulan" value="<?php echo e($bulanInput ?? date('Y-m')); ?>" class="form-control form-control-sm fw-bold">
                </div>

                <!-- Input Tahunan -->
                <div class="col-auto input-filter-group" id="groupTahun" style="display: <?php echo e(($filterType ?? '') == 'tahun' ? 'block' : 'none'); ?>;">
                    <select name="tahun" class="form-select form-select-sm fw-bold">
                        <?php for($i = date('Y'); $i >= date('Y') - 3; $i--): ?>
                            <option value="<?php echo e($i); ?>" <?php echo e(($tahunInput ?? date('Y')) == $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-dark btn-sm fw-bold px-3">Tampilkan</button>
                    <a href="<?php echo e(route('barista.riwayat')); ?>" class="btn btn-light btn-sm text-secondary">Reset</a>
                </div>
            </form>
        </div>

        <?php if($riwayat->count() > 0): ?>
        <!-- KARTU RINGKASAN UTAMA (TOTAL KESELURUHAN) -->
        <div class="alert alert-dark text-white rounded-4 p-4 mb-4 shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <span class="badge bg-warning text-dark mb-1 fw-bold">REKAPITULASI TOTAL KESELURUHAN</span>
                <h4 class="fw-bold mb-0">Total Terjual: <?php echo e($totalSemuaPorsi); ?> Porsi</h4>
            </div>
            <div class="text-md-end mt-2 mt-md-0">
                <span class="small text-light d-block">Pendapatan Keseluruhan:</span>
                <h3 class="fw-bold text-success mb-0" style="color: #2ecc71 !important;">Rp <?php echo e(number_format($totalSemuaPendapatan, 0, ',', '.')); ?></h3>
            </div>
        </div>
        <?php endif; ?>

        <!-- TAMPILAN CARD GRID PER MENU DENGAN WARNA SESUAI TEMA -->
        <h6 class="fw-bold text-secondary mb-3">Rincian Per Menu:</h6>
        <div class="row g-3">
            <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $namaLower = strtolower($data->nama_produk);
                
                if (str_contains($namaLower, 'mangga')) {
                    $customStyle = 'background-color: #f39c12; color: #fff;'; 
                } elseif (str_contains($namaLower, 'greentea') || str_contains($namaLower, 'matcha')) {
                    $customStyle = 'background-color: #27ae60; color: #fff;'; 
                } elseif (str_contains($namaLower, 'chocolate') || str_contains($namaLower, 'cokelat')) {
                    $customStyle = 'background-color: #6e2c00; color: #fff;'; 
                } elseif (str_contains($namaLower, 'butter')) {
                    $customStyle = 'background-color: #d4ac0d; color: #fff;'; 
                } elseif (str_contains($namaLower, 'soft')) {
                    $customStyle = 'background-color: #a04000; color: #fff;'; 
                } elseif (str_contains($namaLower, 'strong')) {
                    $customStyle = 'background-color: #212529; color: #fff;'; 
                } elseif (str_contains($namaLower, 'americano') || str_contains($namaLower, 'berry')) {
                    $customStyle = 'background-color: #900C3F; color: #fff;'; 
                } else {
                    $customStyle = 'background-color: #34495e; color: #fff;'; 
                }
            ?>

            <div class="col-md-4 col-sm-6">
                <div class="p-3 border rounded-3 bg-white shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge text-uppercase small px-2 py-1 shadow-sm" style="<?php echo e($customStyle); ?>">
                                <?php echo e($data->nama_produk); ?>

                            </span>
                            <span class="text-muted small">Rp <?php echo e(number_format($data->harga, 0, ',', '.')); ?> / porsi</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-1">
                            <?php echo e($data->total_jumlah); ?> <span class="fs-6 text-muted fw-normal">Porsi</span>
                        </h3>
                    </div>
                    <div class="border-top pt-2 mt-2 d-flex justify-content-between align-items-center">
                        <span class="small text-secondary fw-bold">Total Pendapatan:</span>
                        <span class="fw-bold text-success">Rp <?php echo e(number_format($data->total_harga, 0, ',', '.')); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted mb-0">Tidak ada riwayat input penjualan pada periode tersebut.</p>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function toggleFilterInput(val) {
        document.getElementById('groupTanggal').style.display = (val === 'hari' || val === 'minggu') ? 'block' : 'none';
        document.getElementById('groupBulan').style.display = (val === 'bulan') ? 'block' : 'none';
        document.getElementById('groupTahun').style.display = (val === 'tahun') ? 'block' : 'none';
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.barista', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xamppp\htdocs\kopi-ajoe-app\resources\views/barista/riwayat.blade.php ENDPATH**/ ?>