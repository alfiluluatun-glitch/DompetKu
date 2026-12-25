
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JenisTransaksiController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\WishlistController;

// Halaman Dashboard
Route::get('/', function () {
    return view('dashboard');
});

// Halaman Register
Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/post-register', [AuthController::class, 'register']);

// Halaman Jenis Transaksi
Route::get('/jenis', [JenisTransaksiController::class, 'index']);
Route::post('/add-jenis', [JenisTransaksiController::class, 'addJenisTransaksi']);

Route::get('/jenis/edit/{id}', [JenisTransaksiController::class, 'editJenisTransaksiPage']);
Route::put('/edit-jenis/{id}', [JenisTransaksiController::class, 'editJenisTransaksi']);
Route::delete('/delete-jenis/{id}', [JenisTransaksiController::class, 'deleteJenisTransaksi']);


// ==========================
// HALAMAN PEMASUKAN
// ==========================

Route::get('/pemasukan', [PemasukanController::class, 'index']);
Route::post('/pemasukan', [PemasukanController::class, 'store']);

// Edit dan Hapus Pemasukan
Route::get('/pemasukan/edit/{id}', [PemasukanController::class, 'edit']);
Route::put('/edit-pemasukan/{id}', [PemasukanController::class, 'update']);
Route::delete('/delete-pemasukan/{id}', [TransaksiController::class, 'deletePemasukan']);


// ==========================
// HALAMAN PENGELUARAN
// ==========================

Route::resource('pengeluaran', PengeluaranController::class)
    ->except(['show']);

    Route::get('/cetakpemasukan', [TransaksiController::class,
'cetakPdfPemasukan']);

Route::get('/wishlist', [WishlistController::class, 'index']);
Route::post('/upload-excel', [WishlistController::class, 'upload']);

Route::get('/cetakpengeluaran', [TransaksiController::class, 'cetakPdfPengeluaran']);