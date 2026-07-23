<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Barista - KOPI AJOE</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        /* Styling Sidebar Default (Terbuka) */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: #ffffff;
            color: #333;
            transition: all 0.3s ease;
            border-right: 1px solid #eaeaea;
            min-height: 100vh;
        }
        /* Saat tombol diklik, sidebar bergeser keluar layar (hidden) */
        #sidebar.active {
            margin-left: -260px;
        }
        #content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -260px;
            }
            #sidebar.active {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <!-- SIDEBAR -->
        <nav id="sidebar" class="p-4 shadow-sm">
            <div class="text-center mb-4">
                <img src="{{ asset('img/logo-ajoe.jpeg') }}" class="rounded-circle mb-2 border p-1" width="80" height="80" alt="Logo" style="object-fit: cover;">
                <h6 class="fw-bold mb-0">KOPI AJOE (Barista)</h6>
            </div>

            <ul class="list-unstyled components">
                <li class="mb-2">
                    <a href="{{ route('barista.dashboard') }}" class="text-decoration-none d-block px-3 py-2 rounded {{ Request::routeIs('barista.dashboard') ? 'bg-dark text-white fw-bold shadow-sm' : 'text-dark' }}">
                        <i class="fa fa-gauge me-2"></i> Dashboard
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('barista.peta') }}" class="text-decoration-none d-block px-3 py-2 rounded {{ Request::routeIs('barista.peta') ? 'bg-dark text-white fw-bold shadow-sm' : 'text-dark' }}">
                        <i class="fa fa-map-location-dot me-2"></i> Peta Lokasi
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('barista.riwayat') }}" class="text-decoration-none d-block px-3 py-2 rounded {{ Request::routeIs('barista.riwayat') ? 'bg-dark text-white fw-bold shadow-sm' : 'text-dark' }}">
                        <i class="fa fa-clock-rotate-left me-2"></i> Riwayat Input
                    </a>
                </li>
            </ul>

            <div class="mt-4 pt-4 border-top">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm fw-bold">
                        <i class="fa fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
            </div>
        </nav>

        <!-- KONTEN UTAMA -->
        <div id="content">
            <!-- Top Navbar dengan Tombol Garis Tiga -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded-3 shadow-sm px-4 mb-4">
                <div class="container-fluid p-0">
                    <button type="button" id="sidebarCollapse" class="btn btn-dark btn-sm me-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="navbar-brand mb-0 h6 fw-bold text-secondary">Sistem Monitoring Penjualan Gerobak Kopi</span>
                </div>
            </nav>

            <!-- Bagian Content Utama -->
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS & Script Toggle Sidebar -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarCollapse').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>