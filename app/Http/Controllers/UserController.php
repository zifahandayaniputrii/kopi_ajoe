<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan daftar akun
   public function index()
{
    $users = DB::table('users')
        ->leftJoin('kendaraan', function($join) {
            $join->on(
                DB::raw('users.id_kendaraan COLLATE utf8mb4_unicode_ci'), 
                '=', 
                DB::raw('kendaraan.id_kendaraan COLLATE utf8mb4_unicode_ci')
            );
        })
        ->select(
            'users.*', 
            'kendaraan.nama_kendaraan', 
            'kendaraan.area_monitoring as lokasi_mangkal' // <-- Pastikan 'area_monitoring' ini sesuai dengan nama kolom di database Anda
        )
        ->orderByRaw("CAST(SUBSTRING(users.name, 8) AS UNSIGNED) ASC")
        ->paginate(10);

    $kendaraans = DB::table('kendaraan')
        ->select('id_kendaraan', 'nama_kendaraan', 'area_monitoring')
        ->orderByRaw("CAST(SUBSTRING(id_kendaraan, 3) AS UNSIGNED) ASC")
        ->get();

    return view('admin.users.index', compact('users', 'kendaraans'));
}

    // Menampilkan form tambah akun
    public function create()
    {
        $kendaraans = DB::table('kendaraan')
            ->select('id_kendaraan', 'nama_kendaraan', 'area_monitoring')
            ->orderByRaw("CAST(SUBSTRING(id_kendaraan, 3) AS UNSIGNED) ASC")
            ->get();
            
        return view('admin.users.create', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:users', // Pastikan format email & wajib diisi
    'password' => 'required|string|min:6', // Wajib diisi dan minimal 6 karakter
    'role' => 'required|in:admin,barista',
]);

        $idKendaraan = $request->id_kendaraan;

        // Jika role barista DAN pilihan kendaraan kosong (artinya ingin buat baru otomatis)
        if ($request->role === 'barista' && empty($idKendaraan)) {
            $lastKendaraan = DB::table('kendaraan')
                ->orderByRaw("CAST(SUBSTRING(id_kendaraan, 3) AS UNSIGNED) DESC")
                ->first();
            
            if ($lastKendaraan) {
                $number = intval(substr($lastKendaraan->id_kendaraan, 2)) + 1;
                $idKendaraan = 'KD' . str_pad($number, 3, '0', STR_PAD_LEFT);
            } else {
                $idKendaraan = 'KD001';
            }

            // Simpan data kendaraan baru secara otomatis ke tabel kendaraan dengan status awal 'Offline'
            DB::table('kendaraan')->insert([
                'id_kendaraan' => $idKendaraan,
                'nama_kendaraan' => 'Gerobak ' . $request->name, 
                'area_monitoring' => 'Belum ditentukan',
                'status' => 'Offline',
                'id_admin' => auth()->id(),
            ]);
        }

        // Simpan data user baru ke tabel users
        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'id_kendaraan' => $request->role === 'admin' ? "" : $idKendaraan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // JIKA ROLE BARISTA, ARAHKAN LANGSUNG KE PETA UNTUK SET TITIK KORDINATNYA
        if ($request->role === 'barista') {
            return redirect()->route('admin.peta', ['id_kendaraan' => $idKendaraan])
                             ->with('success', 'Akun Barista & Kendaraan berhasil dibuat! Silakan tentukan titik koordinat di peta.');
        }

        return redirect()->route('admin.users.index')->with('success', 'Akun Admin berhasil ditambahkan!');
    }

    // Menampilkan form edit akun
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $kendaraans = DB::table('kendaraan')
            ->select('id_kendaraan', 'nama_kendaraan', 'area_monitoring')
            ->orderByRaw("CAST(SUBSTRING(id_kendaraan, 3) AS UNSIGNED) ASC")
            ->get();
            
        return view('admin.users.edit', compact('user', 'kendaraans'));
    }

    // Mengupdate data akun
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $id,
            'role'         => 'required|in:admin,barista',
            'id_kendaraan' => 'nullable',
        ]);

        $user->name         = $request->name;
        $user->email        = $request->email;
        $user->role         = $request->role;
        
        // Jika role admin atau id_kendaraan kosong, isi dengan string kosong ("") agar tidak melanggar aturan NOT NULL
        $user->id_kendaraan = ($request->role === 'admin' || empty($request->id_kendaraan)) ? "" : $request->id_kendaraan;

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui!');
    }

    // Menghapus akun
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan saat ini!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dihapus!');
    }
}