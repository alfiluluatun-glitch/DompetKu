<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI: Agar Laravel membaca tabel 'pemasukan'
    protected $table = 'pemasukan';
    
    // Pastikan primary key-nya sesuai
    protected $primaryKey = 'id';

    // Izinkan semua kolom diisi
    protected $guarded = [];
}