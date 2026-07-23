<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopi Ajoe - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        /* Sidebar Styles */
        #sidebar { transition: all 0.3s; width: 280px; flex-shrink: 0; }
        #sidebar.hidden { width: 0; padding: 0 !important; overflow: hidden; }
        .nav-link { cursor: pointer; }
    </style>
</head>
<body class="bg-gray-100">

    <div class="d-flex w-100" style="min-height: 100vh;">
        <div id="sidebar" class="d-flex flex-column p-3 bg-white border-end shadow-sm">
            <div class="d-flex justify-content-end">
                <button id="hideSidebarBtn" class="btn btn-sm btn-outline-secondary border-0"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="d-flex flex-column align-items-center w-100 my-3 border-bottom pb-3">
                <img src="<?php echo e(asset('img/logo-ajoe.jpeg')); ?>" class="rounded-circle border" style="width: 80px; height: 80px; object-fit: cover;">
                <div class="fw-bold mt-2">KOPI AJOE</div>
            </div>

            <!-- Daftar Menu Sidebar -->
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item mb-2"><a href="/admin/dashboard" class="nav-link <?php echo e(Request::is('admin/dashboard') ? 'active bg-dark' : 'text-dark'); ?>"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                <li class="nav-item mb-2"><a href="/admin/gerobak" class="nav-link <?php echo e(Request::is('admin/gerobak*') ? 'active bg-dark' : 'text-dark'); ?>"><i class="bi bi-truck me-2"></i> Data Gerobak</a></li>
                <li class="nav-item mb-2"><a href="/admin/produk" class="nav-link <?php echo e(Request::is('admin/produk*') ? 'active bg-dark' : 'text-dark'); ?>"><i class="bi bi-box-seam me-2"></i> Data Produk</a></li>
                <li class="nav-item mb-2"><a href="/admin/transaksi" class="nav-link <?php echo e(Request::is('admin/transaksi*') ? 'active bg-dark' : 'text-dark'); ?>"><i class="bi bi-cash-stack me-2"></i> Transaksi</a></li>
                <li class="nav-item mb-2"><a href="/admin/peta" class="nav-link <?php echo e(Request::is('admin/peta') ? 'active bg-dark' : 'text-dark'); ?>"><i class="bi bi-geo-alt me-2"></i> Peta Lokasi</a></li>
                
                <!-- MENU MANAJEMEN AKUN YANG BENAR -->
                <li class="nav-item mb-2">
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link <?php echo e(Request::is('admin/users*') ? 'active bg-dark' : 'text-dark'); ?>">
                        <i class="bi bi-people me-2"></i> Manajemen Akun
                    </a>
                </li>
            </ul>

            <div class="mt-auto border-top pt-3">
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger w-100 shadow-sm"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                </form>
            </div>
        </div>

        <div class="flex-grow-1 p-4" style="overflow-y: auto; max-height: 100vh;">
            <button id="showSidebarBtn" class="btn btn-dark mb-3" style="display: none;"><i class="bi bi-list"></i> Buka Menu</button>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const sidebar = document.getElementById('sidebar');
        const hideBtn = document.getElementById('hideSidebarBtn');
        const showBtn = document.getElementById('showSidebarBtn');

        // Fungsi Toggle
        hideBtn.addEventListener('click', () => {
            sidebar.classList.add('hidden');
            showBtn.style.display = 'block';
            localStorage.setItem('sidebarState', 'hidden');
        });

        showBtn.addEventListener('click', () => {
            sidebar.classList.remove('hidden');
            showBtn.style.display = 'none';
            localStorage.setItem('sidebarState', 'visible');
        });

        // Cek state terakhir
        if (localStorage.getItem('sidebarState') === 'hidden') {
            sidebar.classList.add('hidden');
            showBtn.style.display = 'block';
        }

        const gerobakIcon = L.icon({
            iconUrl: '<?php echo e(asset("img/gerobak.png")); ?>',
            iconSize: [45, 45],
            iconAnchor: [22, 45],
            popupAnchor: [0, -45]
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xamppp\htdocs\kopi-ajoe-app\resources\views/layouts/admin.blade.php ENDPATH**/ ?>