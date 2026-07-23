<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Inputan
        $request->validate([
            'id_produk' => 'required',
            'jumlah' => 'required|integer|min:1'
        ]);

        // 2. Ambil data kendaraan milik barista yang sedang login
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }
        $id_kendaraan = $user->id_kendaraan;

        // 3. Cek apakah stoknya masih cukup di tabel stok
        $stokProduk = DB::table('stok')
            ->where('id_kendaraan', $id_kendaraan)
            ->where('id_produk', $request->id_produk)
            ->first();

        if (!$stokProduk || $stokProduk->jumlah < $request->jumlah) {
            return back()->with('error', 'Gagal! Stok tidak mencukupi untuk jumlah yang diinput.');
        }

        // 4. Buat ID Penjualan otomatis berbasis waktu
        $id_penjualan = 'PJ' . date('YmdHis') . rand(10, 99);

        // 5. Masukkan data ke tabel riwayat penjualan (termasuk kolom 'tanggal')
        DB::table('penjualan')->insert([
            'id_penjualan' => $id_penjualan,
            'id_kendaraan' => $id_kendaraan,
            'id_produk' => $request->id_produk,
            'jumlah' => $request->jumlah,
            'tanggal' => date('Y-m-d'), // Ditambahkan untuk mengisi kolom tanggal
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Kurangi jumlah stok di tabel stok secara otomatis
        DB::table('stok')
            ->where('id_kendaraan', $id_kendaraan)
            ->where('id_produk', $request->id_produk)
            ->decrement('jumlah', $request->jumlah);

        // 7. Kembalikan ke halaman dashboard dengan pesan sukses
        return back()->with('success', 'Penjualan berhasil disimpan dan stok otomatis berkurang!');
    }
}