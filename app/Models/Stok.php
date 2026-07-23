<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    use HasFactory;

    protected $table = 'stok';
    protected $primaryKey = 'id_stok';
    public $incrementing = false;
    protected $keyType = 'string';

    // Tetap aktifkan timestamps agar terisi otomatis
    public $timestamps = true; 

    // Ubah format created_at & updated_at agar hanya mengambil tanggalnya saja (YYYY-MM-DD)
    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];
}