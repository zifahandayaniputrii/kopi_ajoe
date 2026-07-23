<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // Halaman khusus untuk Log Tabel Transaksi Mentah
    public function index(Request $request)
{
    $dataTransaksi = DB::table('penjualan')
        ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
        ->join('kendaraan', 'penjualan.id_kendaraan', '=', 'kendaraan.id_kendaraan')
        ->leftJoin('lokasi', 'kendaraan.id_kendaraan', '=', 'lokasi.id_kendaraan')
        ->select(
            'penjualan.id_penjualan', 
            'penjualan.created_at', 
            'kendaraan.nama_kendaraan', 
            'lokasi.area_monitoring', 
            'produk.nama_produk', 
            'produk.harga', 
            'penjualan.jumlah', 
            DB::raw('(produk.harga * penjualan.jumlah) as total_pendapatan')
        )
        ->orderBy('penjualan.created_at', 'desc')
        ->orderBy('penjualan.id_penjualan', 'desc')
        ->paginate(10);

    return view('admin.transaksi', compact('dataTransaksi'));
}

    // Halaman Baru khusus untuk Visualisasi Grafik & Analitik Bisnis
    public function performa()
    {
        // 1. Data Grafik Batang: Komparasi Total Omzet Antar Gerobak Keliling
        $dataGerobak = DB::table('penjualan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->join('kendaraan', 'penjualan.id_kendaraan', '=', 'kendaraan.id_kendaraan')
            ->select(
                'kendaraan.nama_kendaraan',
                DB::raw('SUM(produk.harga * penjualan.jumlah) as total_omzet')
            )
            ->groupBy('kendaraan.id_kendaraan', 'kendaraan.nama_kendaraan')
            ->orderBy('total_omzet', 'desc')
            ->get();

        // 2. Data Grafik Lingkaran: Persentase Menu Terlaris (Top 5)
        $menuTerlaris = DB::table('penjualan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->select('produk.nama_produk', DB::raw('SUM(penjualan.jumlah) as total_terjual'))
            ->groupBy('produk.id_produk', 'produk.nama_produk')
            ->orderBy('total_terjual', 'desc')
            ->take(5)
            ->get();

        // 3. Data Menu Kurang Laris (Bottom 3) sebagai informasi evaluasi
        $menuKurangLaris = DB::table('penjualan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->select('produk.nama_produk', DB::raw('SUM(penjualan.jumlah) as total_terjual'))
            ->groupBy('produk.id_produk', 'produk.nama_produk')
            ->orderBy('total_terjual', 'asc')
            ->take(3)
            ->get();

        return view('admin.performa', compact('dataGerobak', 'menuTerlaris', 'menuKurangLaris'));
    }
}