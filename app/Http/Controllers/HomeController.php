<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
{
    $gerobaks = DB::table('kendaraan')->get();

    // PERBAIKAN: Join tabel stok dengan produk agar nama_produk dan harga ikut terbawa
    $stokData = DB::table('stok')
        ->join('produk', 'stok.id_produk', '=', 'produk.id_produk') // Sesuaikan 'id_produk' jika primary key di tabel produk berbeda
        ->select('stok.*', 'produk.nama_produk', 'produk.harga')
        ->get();
    
    return view('home', compact('gerobaks', 'stokData'));
}
}