<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');

        $totalOmzet = DB::table('penjualan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->whereDate('penjualan.created_at', $today)
            ->sum(DB::raw('penjualan.jumlah * produk.harga'));

        $transaksiHariIni = DB::table('penjualan')
            ->whereDate('created_at', $today)
            ->count();

        $jumlahGerobakAktif = DB::table('kendaraan')->where('status', 'aktif')->count();
        $gerobakOffline = DB::table('kendaraan')->where('status', 'offline')->count();

        $gerobakAktifList = DB::table('kendaraan')->where('status', 'aktif')->get();

        $grafikData = DB::table('penjualan')
            ->join('kendaraan', 'penjualan.id_kendaraan', '=', 'kendaraan.id_kendaraan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->select('kendaraan.nama_kendaraan', DB::raw('SUM(penjualan.jumlah) as total_terjual'))
            ->whereDate('penjualan.created_at', $today)
            ->groupBy('kendaraan.id_kendaraan', 'kendaraan.nama_kendaraan')
            ->get();

        $dataTransaksi = DB::table('penjualan')
            ->join('kendaraan', 'penjualan.id_kendaraan', '=', 'kendaraan.id_kendaraan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->select(
                'penjualan.id_penjualan',
                'penjualan.created_at',
                'kendaraan.nama_kendaraan',
                'kendaraan.area_monitoring',
                'produk.nama_produk',
                'produk.harga',
                'penjualan.jumlah',
                DB::raw('(penjualan.jumlah * produk.harga) as total_pendapatan')
            )
            ->orderBy('penjualan.created_at', 'asc')
            ->paginate(10);

        return view('admin.dashboard', compact(
            'totalOmzet', 
            'transaksiHariIni', 
            'jumlahGerobakAktif', 
            'gerobakOffline', 
            'gerobakAktifList', 
            'grafikData',
            'dataTransaksi'
        ));
    }

    public function peta(Request $request)
{
    $gerobak = DB::table('kendaraan')
    ->leftJoin('penjualan', function($join) {
        $join->on('kendaraan.id_kendaraan', '=', 'penjualan.id_kendaraan')
             ->whereDate('penjualan.created_at', Carbon::today());
    })
    ->select(
        'kendaraan.id_kendaraan', 
        'kendaraan.nama_kendaraan', 
        'kendaraan.latitude', 
        'kendaraan.longitude', 
        'kendaraan.status', 
        'kendaraan.area_monitoring',
        DB::raw('SUM(penjualan.jumlah) as total_terjual')
    )
    ->groupBy(
        'kendaraan.id_kendaraan', 
        'kendaraan.nama_kendaraan', 
        'kendaraan.latitude', 
        'kendaraan.longitude', 
        'kendaraan.status', 
        'kendaraan.area_monitoring'
    )
    ->get();
    
    // Tangkap target kendaraan jika dialihkan dari menu tambah akun barista
    $targetKendaraan = null;
    if ($request->has('id_kendaraan')) {
        $targetKendaraan = DB::table('kendaraan')->where('id_kendaraan', $request->id_kendaraan)->first();
    }
    
    return view('admin.peta', compact('gerobak', 'targetKendaraan'));
}

    public function daftarGerobak() 
    {
        $gerobak = DB::table('kendaraan')->get();
        return view('admin.daftar_gerobak', compact('gerobak'));
    }

    public function daftarProduk(Request $request)
    {
        $query = DB::table('produk');

        // Fitur Pencarian Nama Produk
        if ($request->has('cari') && $request->cari != '') {
            $query->where('nama_produk', 'like', '%' . $request->cari . '%');
        }

        // Ambil data produk dengan urutan dari PR01 (Ascending)
        $produk = $query->orderBy('id_produk', 'asc')->paginate(10)->appends($request->all());

        // Cari lokasi terlaris secara otomatis menggunakan tabel 'penjualan' dan 'kendaraan'
        foreach ($produk as $p) {
            $lokasiTerlaris = DB::table('penjualan')
                ->join('kendaraan', 'penjualan.id_kendaraan', '=', 'kendaraan.id_kendaraan') // Sesuaikan foreign key jika berbeda
                ->where('penjualan.id_produk', $p->id_produk)
                ->select('kendaraan.area_monitoring', DB::raw('SUM(penjualan.jumlah) as total_terjual')) // Sesuaikan nama kolom jumlah jika misal 'qty'
                ->groupBy('kendaraan.id_kendaraan', 'kendaraan.area_monitoring')
                ->orderBy('total_terjual', 'desc')
                ->first();

            if ($lokasiTerlaris) {
                $p->pantauan_lokasi = "Tinggi di area " . $lokasiTerlaris->area_monitoring . " (" . $lokasiTerlaris->total_terjual . " terjual)";
            } else {
                $p->pantauan_lokasi = "Merata di seluruh Gerobak Stand";
            }
        }

        return view('admin.produk', compact('produk'));
    }

    public function storeProduk(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 1. Generate ID Otomatis (Contoh: PR01, PR02, dst)
        $produkTerakhir = DB::table('produk')->orderBy('id_produk', 'desc')->first();
        
        if ($produkTerakhir) {
            // Mengambil angka dari ID terakhir (misal "PR05" diambil angka "5")
            $urutan = (int) substr($produkTerakhir->id_produk, 2) + 1;
        } else {
            // Jika tabel masih kosong, mulai dari 1
            $urutan = 1;
        }

        // Format menjadi PR01, PR02, dst (dengan 2 digit angka)
        $idBaru = 'PR' . str_pad($urutan, 2, '0', STR_PAD_LEFT);

        // 2. Upload Foto jika ada
        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $namaFoto);
        }

        // 3. Simpan ke Database beserta id_produk yang sudah di-generate
        DB::table('produk')->insert([
            'id_produk'   => $idBaru,
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'foto'        => $namaFoto,
        ]);

        return redirect()->route('admin.produk')->with('success', 'Produk dan foto berhasil ditambahkan!');
    }

    public function updateProduk(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Ambil data produk berdasarkan ID
        $produk = DB::table('produk')->where('id_produk', $id)->first();

        // Siapkan variabel untuk nama foto (defaultnya pakai foto yang sudah ada di database)
        $namaFoto = $produk->foto;

        // Cek apakah user mengunggah foto baru saat edit
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFotoBaru = time() . '_' . $file->getClientOriginalName();
            
            // Pindahkan foto baru ke folder public/img
            $file->move(public_path('img'), $namaFotoBaru);

            // Hapus foto lama jika ada dan bukan file default (opsional, agar bersih)
            if ($produk->foto && file_exists(public_path('img/' . $produk->foto))) {
                @unlink(public_path('img/' . $produk->foto));
            }

            // Perbarui variabel namaFoto dengan yang baru
            $namaFoto = $namaFotoBaru;
        }

        // Update data ke database
        DB::table('produk')->where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'foto'        => $namaFoto,
        ]);

        return redirect()->route('admin.produk')->with('success', 'Varian menu berhasil diperbarui!');
    }

    public function destroyProduk($id)
    {
        $produk = DB::table('produk')->where('id_produk', $id)->first();
        
        if ($produk && $produk->foto) {
            if (file_exists(public_path('img/' . $produk->foto))) {
                unlink(public_path('img/' . $produk->foto));
            }
        }

        DB::table('produk')->where('id_produk', $id)->delete();

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil dihapus!');
    }

    public function home() 
    {
        $gerobaks = DB::table('kendaraan')->get();
        $stokData = DB::table('produk')->get();
        
        return view('home', compact('gerobaks', 'stokData'));
    }

    public function transaksi(Request $request)
    {
        $query = DB::table('penjualan')
            ->join('kendaraan', 'penjualan.id_kendaraan', '=', 'kendaraan.id_kendaraan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id_produk')
            ->select(
                'penjualan.id_penjualan',
                'penjualan.created_at',
                'kendaraan.nama_kendaraan',
                'kendaraan.area_monitoring',
                'produk.nama_produk',
                'produk.harga',
                'penjualan.jumlah',
                DB::raw('(penjualan.jumlah * produk.harga) as total_pendapatan')
            );

        // Filter berdasarkan rentang tanggal jika diisi
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('penjualan.created_at', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_selesai . ' 23:59:59'
            ]);
        }

        // Jika tombol Download Excel diklik
        if ($request->has('export') && $request->export == 'excel') {
            $dataExport = $query->orderBy('penjualan.created_at', 'acs')->get();
            
            $fileName = 'laporan-transaksi-' . date('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                "Content-type"        => "text/csv; charset=utf-8",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function() use ($dataExport) {
                $file = fopen('php://output', 'w');
                
                // Tambahkan BOM agar karakter terbaca benar di Excel
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                // Header Kolom File Excel
                fputcsv($file, ['ID Penjualan', 'Tanggal', 'Nama Unit', 'Area Monitoring', 'Varian Menu', 'Harga', 'Jumlah', 'Total Pendapatan']);

                // Isi Data Baris
                foreach ($dataExport as $row) {
                    fputcsv($file, [
                        $row->id_penjualan,
                        $row->created_at,
                        $row->nama_kendaraan,
                        $row->area_monitoring,
                        $row->nama_produk,
                        $row->harga,
                        $row->jumlah,
                        $row->total_pendapatan
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // Tampilan data biasa dengan pagination
        $dataTransaksi = $query->orderBy('penjualan.created_at', 'asc')->paginate(10)->appends($request->all());

        return view('admin.transaksi', compact('dataTransaksi'));
    }

    
    public function storeGerobak(Request $request)
{
    $request->validate([
        'nama_kendaraan' => 'required|string|max:255',
        'area_monitoring' => 'required|string|max:255',
        'latitude'       => 'required|numeric',
        'longitude'      => 'required|numeric',
        'status'         => 'required|in:aktif,offline',
    ]);

    // Generate ID Kendaraan otomatis (misal: KRD01, KRD02, dst)
    $terakhir = DB::table('kendaraan')->orderBy('id_kendaraan', 'desc')->first();
    $urutan = $terakhir ? (int) substr($terakhir->id_kendaraan, 3) + 1 : 1;
    $idBaru = 'KRD' . str_pad($urutan, 2, '0', STR_PAD_LEFT);

    DB::table('kendaraan')->insert([
        'id_kendaraan'    => $idBaru,
        'id_admin'        => auth()->id(), // <-- TAMBAHKAN BARIS INI (Mengambil ID admin yang sedang login)
        'nama_kendaraan'  => $request->nama_kendaraan,
        'area_monitoring' => $request->area_monitoring,
        'latitude'        => $request->latitude,
        'longitude'       => $request->longitude,
        'status'          => $request->status,
    ]);

    return redirect()->route('admin.peta')->with('success', 'Titik lokasi armada/barista berhasil ditambahkan!');
}
}