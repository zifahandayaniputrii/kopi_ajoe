@extends('layouts.admin')

@section('content')
<!-- Bungkus seluruh halaman menggunakan Alpine.js x-data agar bisa beralih tab secara dinamis -->
<div x-data="{ activeTab: 'dashboard' }" class="container-fluid px-0">

    <!-- 1. TOMBOL SWITCH TAB (Navigasi Ala Barista di Halaman yang Sama) -->
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 shadow-sm border">
        <div class="d-flex align-items-center gap-2">
            <button @click="activeTab = 'dashboard'" 
                :class="activeTab === 'dashboard' ? 'btn-warning text-dark fw-bold shadow-sm' : 'btn-light text-muted'"
                class="btn px-4 py-2 rounded-pill transition-all">
                <i class="bi bi-grid-fill me-2"></i> Dashboard Overview
            </button>
            <button @click="activeTab = 'transaksi'" 
                :class="activeTab === 'transaksi' ? 'btn-warning text-dark fw-bold shadow-sm' : 'btn-light text-muted'"
                class="btn px-4 py-2 rounded-pill transition-all">
                <i class="bi bi-receipt-cutoff me-2"></i> Log Transaksi
            </button>
        </div>

        <div>
            <span class="badge bg-white text-dark shadow-sm px-3 py-2 border rounded-pill">
                <i class="bi bi-calendar-event me-2 text-warning"></i> {{ date('d F Y') }}
            </span>
        </div>
    </div>


    <!-- ========================================== -->
    <!-- TAB 1: KONTEN DASHBOARD OVERVIEW           -->
    <!-- ========================================== -->
    <div x-show="activeTab === 'dashboard'" class="space-y-4">
        <!-- Header Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Dashboard Overview</h3>
                <p class="text-muted small mb-0">Selamat datang kembali, Admin! Berikut ringkasan performa penjualan kopi keliling hari ini.</p>
            </div>
        </div>

        <!-- KARTU STATISTIK -->
        <div class="row g-3 mb-4">
            <!-- Pemasukan Hari Ini -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 position-relative overflow-hidden border-start border-4 border-warning">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase tracking-wider">Pemasukan Hari Ini</span>
                            <h4 class="fw-bold text-dark mb-0 mt-2">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h4>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3 text-warning">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Transaksi -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 position-relative overflow-hidden border-start border-4 border-primary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase tracking-wider">Total Transaksi</span>
                            <h4 class="fw-bold text-dark mb-0 mt-2">{{ $transaksiHariIni }} <span class="fs-6 fw-normal text-muted">Pesanan</span></h4>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gerobak Aktif -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 position-relative overflow-hidden border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase tracking-wider">Gerobak Aktif</span>
                            <h4 class="fw-bold text-dark mb-0 mt-2">{{ $jumlahGerobakAktif }} <span class="fs-6 fw-normal text-muted">Unit</span></h4>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success">
                            <i class="bi bi-truck fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gerobak Offline -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 position-relative overflow-hidden border-start border-4 border-danger">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase tracking-wider">Gerobak Offline</span>
                            <h4 class="fw-bold text-dark mb-0 mt-2">{{ $gerobakOffline }} <span class="fs-6 fw-normal text-muted">Unit</span></h4>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3 text-danger">
                            <i class="bi bi-slash-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRAFIK PERFORMA -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-bar-chart-line-fill text-warning me-2"></i> Performa Penjualan Seluruh Gerobak</h5>
                <span class="text-muted small">Berdasarkan jumlah produk terjual</span>
            </div>
            <hr class="text-muted opacity-25">
            <div style="height: 380px;">
                <canvas id="grafikPenjualan"></canvas>
            </div>
        </div>

        <!-- PETA MONITORING -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-map-fill text-primary me-2"></i> Peta Lokasi Gerobak Aktif</h5>
                <span class="text-muted small">Real-time tracking</span>
            </div>
            <hr class="text-muted opacity-25">
            <div id="map" style="height: 420px;" class="rounded-4 shadow-sm border"></div>
        </div>
    </div>


    <!-- ========================================== -->
    <!-- TAB 2: KONTEN TABEL LOG RIWAYAT TRANSAKSI   -->
    <!-- ========================================== -->
    <div x-show="activeTab === 'transaksi'" style="display: none;" class="space-y-4">
        <!-- Header Title Transaksi -->
        <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
            <h3 class="fw-bold text-dark mb-1">Log Riwayat Transaksi</h3>
            <p class="text-muted small mb-0">Data masuk riwayat penjualan harian dari seluruh armada Kopi Keliling</p>
        </div>

        <!-- Tabel Transaksi -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-light">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-table text-warning me-2"></i> Data Transaksi Terkini</h5>
                <span class="flex h-3 w-3 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-sm">
                    <thead class="table-light text-uppercase fs-7">
                        <tr>
                            <th class="px-4 py-3">ID Penjualan</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Nama Unit</th>
                            <th class="px-4 py-3">Area Monitoring</th>
                            <th class="px-4 py-3">Varian Menu</th>
                            <th class="px-4 py-3 text-end">Harga</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-end">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataTransaksi as $transaksi)
                        <tr>
                            <td class="px-4 py-3 font-monospace fw-semibold text-dark">{{ $transaksi->id_penjualan }}</td>
                            <td class="px-4 py-3 text-muted">{{ date('d-m-Y', strtotime($transaksi->created_at)) }}</td>
                            <td class="px-4 py-3 fw-bold text-dark">{{ $transaksi->nama_kendaraan }}</td>
                            <td class="px-4 py-3 text-muted fst-italic">{{ $transaksi->area_monitoring }}</td>
                            <td class="px-4 py-3">
                                <span class="badge bg-light text-dark border px-2 py-1">{{ $transaksi->nama_produk }}</span>
                            </td>
                            <td class="px-4 py-3 text-end text-secondary">Rp {{ number_format($transaksi->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center fw-bold text-dark">{{ $transaksi->jumlah }}</td>
                            <td class="px-4 py-3 text-end fw-bold text-success">
                                Rp {{ number_format($transaksi->total_pendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted fst-italic">
                                Belum ada data transaksi harian yang tersinkronisasi dari database MySQL.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Transaksi -->
            <div class="p-4 border-top bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                <div class="text-muted small">
                    Menampilkan <span class="fw-semibold">{{ $dataTransaksi->firstItem() ?? 0 }}</span> sampai <span class="fw-semibold">{{ $dataTransaksi->lastItem() ?? 0 }}</span> dari <span class="fw-semibold">{{ $dataTransaksi->total() }}</span> log transaksi.
                </div>
                <div>
                    {{ $dataTransaksi->links() }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Render Chart.js dengan Vertical Bar & Efek Gradien
        const ctx = document.getElementById('grafikPenjualan');
        if(ctx) {
            const canvasCtx = ctx.getContext('2d');
            const gradient = canvasCtx.createLinearGradient(0, 0, 0, 350);
            gradient.addColorStop(0, '#f59e0b'); // Amber terang di atas
            gradient.addColorStop(1, '#b45309'); // Amber gelap di bawah

            new Chart(canvasCtx, {
                type: 'bar',
                data: {
                    labels: {!! $grafikData->pluck('nama_kendaraan')->toJson() !!},
                    datasets: [{
                        label: 'Total Terjual (Porsi)',
                        data: {!! $grafikData->pluck('total_terjual')->toJson() !!},
                        backgroundColor: gradient,
                        borderColor: '#d97706',
                        borderWidth: 1,
                        borderRadius: 8,
                        barPercentage: 0.5
                    }]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleFont: { size: 13 },
                            bodyFont: { size: 12 },
                            padding: 10,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 12, weight: '500' } }
                        },
                        y: {
                            grid: { color: '#f3f4f6' },
                            ticks: { 
                                precision: 0,
                                font: { size: 12 }
                            },
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Render Leaflet Map
        const map = L.map('map').setView([-0.9492, 100.3543], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        
        const gerobak = {!! json_encode($gerobakAktifList) !!};
        gerobak.forEach(g => {
            if(g.latitude && g.longitude) {
                L.marker([g.latitude, g.longitude], {icon: gerobakIcon})
                 .addTo(map)
                 .bindPopup(`
                    <div style="font-family: inherit;">
                        <b style="color: #d97706;">${g.nama_kendaraan}</b><br>
                        <span class="badge bg-success" style="font-size: 10px;">Status: Aktif</span>
                    </div>
                 `);
            }
        });
    });
</script>
@endpush