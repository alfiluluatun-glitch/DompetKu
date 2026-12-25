<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    use HasFactory;

    // KARENA NAMA TABELNYA TIDAK PAKAI 'S', KITA WAJIB TULIS INI
    protected $table = 'pemasukan';

    // Daftar kolom yang boleh diisi
    protected $fillable = [
        'jenis',
        'status',
        'nominal',
        'catatan',
        'file',
    ];
}