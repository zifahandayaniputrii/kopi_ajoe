<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gerobak extends Model
{
    protected $table = 'kendaraan'; // Nama tabel di DB
    protected $primaryKey = 'id_kendaraan'; // Primary Key di tabel Anda
    public $incrementing = false; // Set false jika ID bukan auto-increment
    protected $keyType = 'int';
}