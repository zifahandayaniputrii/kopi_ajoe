<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
   // Contoh penambahan validasi di Controller Laravel Anda (misal: LoginController)

public function authenticate(Request $request)
{
    $credentials = $request->only('email', 'password');
    $selectedRole = $request->input('role'); // 'admin' atau 'barista'

    // 1. Cek autentikasi user berdasarkan email & password
    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        // 2. Validasi kesesuaian role user di database dengan role yang dipilih di form
        if ($user->role !== $selectedRole) {
            Auth::logout(); // Batalkan sesi login
            
            return back()->withErrors([
                'email' => 'Role yang dipilih tidak sesuai dengan akun ini!',
            ])->withInput();
        }

        // 3. Jika cocok, arahkan sesuai hak akses masing-masing
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } else {
            // TAMBAHKAN BARIS INI UNTUK MENYIMPAN ID KENDARAAN BARISTA KE SESSION
            // (Sesuaikan $user->id_kendaraan dengan nama kolom foreign key kendaraan di tabel users Anda)
            $request->session()->put('id_kendaraan', $user->id_kendaraan);

            return redirect()->intended('/barista/dashboard');
        }
    }

    // Jika email/password salah
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->withInput();
}
}