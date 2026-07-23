<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analitik Performa Gerobak - Kopi Ajoe</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

    <div class="flex-1 p-8">
        <div class="max-w-6xl mx-auto space-y-6">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Visualisasi Performa Bisnis</h1>
                    <p class="text-sm text-gray-500 mt-1">Grafik komparasi pendapatan armada gerobak keliling dan analisis loyalitas varian menu</p>
                </div>
                <a href="/admin/transaksi" class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors flex items-center gap-1.5 shadow-sm">
                    📂 Lihat Log Tabel
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">📊 Perbandingan Omzet Antar Gerobak</h3>
                    <div class="h-96 flex items-center justify-center">
                        <canvas id="chartGerobak"></canvas>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">🍩 Persentase Varian Menu Terlaris</h3>
                    <div class="h-96 flex items-center justify-center">
                        <canvas id="chartMenu"></canvas>
                    </div>
                </div>

            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-rose-700 uppercase tracking-wider mb-3">📉 Bahan Evaluasi: Menu Kurang Laris</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @forelse($menuKurangLaris as $menu)
                    <div class="bg-rose-50/50 border border-rose-100 p-4 rounded-lg flex justify-between items-center">
                        <span class="text-gray-800 font-medium text-sm">{{ $menu->nama_produk }}</span>
                        <span class="bg-rose-100 text-rose-800 text-xs font-bold px-2.5 py-1 rounded">
                            Total Terjual: {{ $menu->total_terjual }} Cup
                        </span>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 italic">Data tidak ditemukan</p>
                    @endforelse
                </div>
            </div>

            <div class="flex justify-start pt-2">
                <a href="/admin/dashboard" class="bg-gray-600 hover:bg-gray-700 text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition-colors flex items-center gap-1.5 shadow-sm">
                    ⬅️ Kembali ke Dashboard Utama
                </a>
            </div>

        </div>
    </div>

    <script>
        const ctxGerobak = document.getElementById('chartGerobak').getContext('2d');
        new Chart(ctxGerobak, {
            type: 'bar',
            data: {
                labels: {!! json_encode($dataGerobak->pluck('nama_kendaraan')) !!},
                datasets: [{
                    label: 'Total Omzet (Rp)',
                    data: {!! json_encode($dataGerobak->pluck('total_omzet')) !!},
                    backgroundColor: 'rgba(245, 158, 11, 0.7)',
                    borderColor: 'rgba(245, 158, 11, 1)',
                    borderWidth: 1.5,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: {
                            autoSkip: false,
                            maxRotation: 45,
                            minRotation: 45
                        }
                    },
                    y: { beginAtZero: true }
                }
            }
        });

        const ctxMenu = document.getElementById('chartMenu').getContext('2d');
        new Chart(ctxMenu, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($menuTerlaris->pluck('nama_produk')) !!},
                datasets: [{
                    data: {!! json_encode($menuTerlaris->pluck('total_terjual')) !!},
                    backgroundColor: [
                        '#059669', '#10B981', '#34D399', '#6EE7B7', '#A7F3D0'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                }
            }
        });
    </script>

</body>
</html>