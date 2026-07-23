<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrackingController extends Controller
{

public function index()
{
    // Menggabungkan tabel stok dengan tabel produk
    $stokData = \App\Models\Stok::join('produk', 'stok.id_produk', '=', 'produk.id_produk')
        ->select(
            'stok.*', 
            'produk.nama_produk', 
            'produk.harga'
        )
        ->get();
        
    $gerobaks = \App\Models\Gerobak::all();

    return view('home', compact('stokData', 'gerobaks'));
}

    public function getLokasiTerkini()
{
    $sekarang = \Carbon\Carbon::now();
    $data = \DB::table('kendaraan')->get();
    
    $data = $data->map(function ($item) use ($sekarang) {
        // 1. Cek apakah ada koordinat yang valid (tidak null dan tidak 0)
        $adaKoordinat = (!empty($item->latitude) && $item->latitude != 0 && !empty($item->longitude) && $item->longitude != 0);

        // 2. Cek apakah data baru saja diupdate (kurang dari 60 detik)
        $terakhirUpdate = $item->updated_at ? \Carbon\Carbon::parse($item->updated_at) : \Carbon\Carbon::create(2000, 1, 1);
        $kurangDariSatuMenit = $terakhirUpdate->diffInSeconds($sekarang) < 60;

        // Gerobak hanya aktif jika PUNYA koordinat DAN data terupdate < 60 detik
        $item->is_active = $adaKoordinat && $kurangDariSatuMenit;
        
        return $item;
    });

    return response()->json($data);
}

    public function update(Request $request) 
    {
        $id = $request->input('id');
        $lat = $request->input('lat');
        $lng = $request->input('lng');

        // Update koordinat dan updated_at akan terisi otomatis oleh database
        $affected = DB::table('kendaraan')
            ->where('id_kendaraan', $id)
            ->update([
                'latitude' => $lat,
                'longitude' => $lng,
                'updated_at' => now() 
            ]);

        return response()->json(['status' => $affected > 0 ? 'success' : 'failed']);
    }

    public function showTracker()
{
    // Pastikan kamu punya file view di resources/views/barista/tracker.blade.php
    // Jika belum punya, ganti 'barista.tracker' dengan nama view yang sesuai
    return view('barista.tracker'); 
}
}
