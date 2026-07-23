<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Gerobak; 
use App\Models\RiwayatInput; 
use App\Models\Stok; 

class BaristaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
    if (!$user) return redirect('/login');

    // CEK APAKAH ID KENDARAAN USER KOSONG?
    if (empty($user->id_kendaraan)) {
        dd("Error: Akun barista ini belum memiliki relasi id_kendaraan di database tabel users!");
    }

    $id_user = trim($user->id_kendaraan);
    // ... sisa kode selanjutnya
        $myGerobak = DB::table('kendaraan')->where('id_kendaraan', $id_user)->first();

        $today = date('Y-m-d');

        // --- FITUR AUTO-RESET STOK HARIAN (50 per menu) ---
        // Cek apakah di tabel 'stok' untuk gerobak ini ada yang tanggal pembaruannya bukan hari ini
        $cekStokHariIni = DB::table('stok')
            ->where('id_kendaraan', $id_user)
            ->whereDate('updated_at', $today)
            ->exists();

        // Jika belum ada data yang ter-update hari ini (artinya ini hari baru), 
        // maka kita reset/set stok semua produk untuk gerobak ini menjadi 50
        if (!$cekStokHariIni) {
            $produksList = DB::table('produk')->get();
            foreach ($produksList as $prod) {
                // Periksa apakah produk ini sudah punya record stok untuk gerobak ini
                $exists = DB::table('stok')
                    ->where('id_kendaraan', $id_user)
                    ->where('id_produk', $prod->id_produk)
                    ->exists();

                if ($exists) {
                    // Update stok jadi 50 dan perbarui waktu ke hari ini
                    DB::table('stok')
                        ->where('id_kendaraan', $id_user)
                        ->where('id_produk', $prod->id_produk)
                        ->update([
                            'jumlah' => 50,
                            'updated_at' => now()
                        ]);
                } else {
                    // Jika belum ada record sama sekali, buat baru dengan jumlah 50
                    DB::table('stok')->insert([
                        'id_stok' => 'ST' . rand(100, 999) . uniqid(),
                        'id_kendaraan' => $id_user,
                        'id_produk' => $prod->id_produk,
                        'jumlah' => 50,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
        }
        // --------------------------------------------------

        // 1. Ambil data produk untuk pilihan dropdown form input
        $produks = DB::table('produk')->get(); 

        // 2. Ambil data sisa stok produk HANYA untuk gerobak ini
        $stoks = DB::table('produk')
            ->leftJoin('stok', function($join) use ($id_user) {
                $join->on('produk.id_produk', '=', 'stok.id_produk')
                     ->where('stok.id_kendaraan', '=', $id_user);
            })
            ->select('produk.id_produk', 'produk.nama_produk', 'stok.jumlah as stok')
            ->get();

        // 3. Hitung total porsi terjual HARI INI khusus untuk gerobak ini
        $totalPorsiTerjual = DB::table('penjualan')
            ->where('id_kendaraan', $id_user)
            ->whereDate('created_at', $today)
            ->sum('jumlah');

        return view('barista.dashboard', compact('myGerobak', 'produks', 'stoks', 'totalPorsiTerjual'));
    }

    public function peta()
    {
        $user = Auth::user();
        if (!$user) return redirect('/login');

        $id_user = trim($user->id_kendaraan);
        $myGerobak = DB::table('kendaraan')->where('id_kendaraan', $id_user)->first();

        if (!$myGerobak) {
            dd("Data kendaraan tidak ditemukan untuk ID: " . $id_user);
        }

        return view('barista.peta', compact('myGerobak'));
    }

    public function updateLokasi(Request $request)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['status' => 'Unauthorized'], 401);

        $id_user = trim($user->id_kendaraan);

        DB::table('kendaraan')
            ->where('id_kendaraan', $id_user)
            ->update([
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'updated_at' => now()
            ]);

        return response()->json(['status' => 'success', 'message' => 'Lokasi berhasil diperbarui']);
    }

    public function updateStok(Request $request) 
    {
        $user = Auth::user();
        if (!$user) return redirect('/login');
        
        $id_user = trim($user->id_kendaraan); 

        // 1. Cek sisa stok produk spesifik pada gerobak ini
        $stokItem = DB::table('stok')
            ->where('id_kendaraan', $id_user)
            ->where('id_produk', $request->id_produk)
            ->first();

        $sisaStok = $stokItem ? $stokItem->jumlah : 0;

        // 2. Validasi stok
        if ($sisaStok <= 0 || $request->jumlah > $sisaStok) {
            return redirect()->back()->with('error', 'Gagal! Stok produk tersebut sudah habis atau tidak mencukupi.');
        }

        // 3. Kurangi stok HANYA pada tabel stok gerobak ini
        DB::table('stok')
            ->where('id_stok', $stokItem->id_stok)
            ->update([
                'jumlah' => $sisaStok - $request->jumlah,
                'updated_at' => now()
            ]);

        // 4. Simpan ke tabel 'penjualan'
        $id_penjualan = 'PJ' . date('YmdHis') . rand(10, 99);

        DB::table('penjualan')->insert([
            'id_penjualan' => $id_penjualan,
            'id_kendaraan' => $id_user, 
            'id_produk'    => $request->id_produk,
            'jumlah'       => $request->jumlah,
           // 'tanggal'      => date('Y-m-d'),
            'created_at'   => now(),
            'updated_at'   => now()
        ]);

        return redirect()->back()->with('success', 'Penjualan berhasil dicatat untuk gerobak ini dan stok diperbarui.');
    }

    public function riwayat(Request $request) 
    {
        $user = Auth::user();
        if (!$user) return redirect('/login');

        $id_user = trim($user->id_kendaraan);
        
        $filterType = $request->input('filter', 'hari');
        $tanggalInput = $request->input('tanggal', date('Y-m-d'));
        $bulanInput = $request->input('bulan', date('Y-m'));
        $tahunInput = $request->input('tahun', date('Y'));

        $query = DB::table('penjualan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->select(
                'produk.nama_produk',
                'produk.harga',
                DB::raw('SUM(penjualan.jumlah) as total_jumlah'),
                DB::raw('SUM(penjualan.jumlah * produk.harga) as total_harga')
            )
            ->where('penjualan.id_kendaraan', $id_user);

        if ($filterType == 'hari') {
            $query->whereDate('penjualan.created_at', $tanggalInput);
        } elseif ($filterType == 'minggu') {
            $query->whereBetween('penjualan.created_at', [
                \Carbon\Carbon::parse($tanggalInput)->startOfWeek(),
                \Carbon\Carbon::parse($tanggalInput)->endOfWeek()
            ]);
        } elseif ($filterType == 'bulan') {
            $query->whereYear('penjualan.created_at', date('Y', strtotime($bulanInput)))
                  ->whereMonth('penjualan.created_at', date('m', strtotime($bulanInput)));
        } elseif ($filterType == 'tahun') {
            $query->whereYear('penjualan.created_at', $tahunInput);
        }

        $riwayat = $query->groupBy('produk.id_produk', 'produk.nama_produk', 'produk.harga')->get();

        $totalSemuaPorsi = $riwayat->sum('total_jumlah');
        $totalSemuaPendapatan = $riwayat->sum('total_harga');

        return view('barista.riwayat', compact('riwayat', 'filterType', 'tanggalInput', 'bulanInput', 'tahunInput', 'totalSemuaPorsi', 'totalSemuaPendapatan'));
    }
}