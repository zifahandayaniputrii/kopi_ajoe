<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatInput extends Model
{
    // Ganti 'nama_tabel_riwayat_anda' dengan nama tabel asli di database
    // Contoh: 'riwayat_penjualan', 'input_riwayat', dll
    protected $table = 'penjualan'; 

    protected $guarded = []; // Agar semua field bisa diisi (mass assignment)
}