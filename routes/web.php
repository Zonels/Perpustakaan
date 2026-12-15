<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengarangController;
use App\Http\Controllers\DetilPinjamController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $jumlah_buku = DB::table('bukus')->count();
    $jumlah_anggota = DB::table('mahasiswas')->count();

    return view('selamat', compact('jumlah_buku', 'jumlah_anggota'));
});

//mahasiswa
Route::get('/mhs', [App\Http\Controllers\MahasiswaController:: class,'index']);
Route::get('/mhs/tambah', [App\Http\Controllers\MahasiswaController:: class,'munculformtambah']);
Route::get('/mhs/tambah/proses',  [App\Http\Controllers\MahasiswaController:: class,'store']);
Route::get('/mhs/edit/{nim}', [App\Http\Controllers\MahasiswaController::class, 'edit']);
Route::get('/mhs/update/{nim}', [App\Http\Controllers\MahasiswaController::class, 'update']);
Route::get('/mhs/delete/{nim}', [App\Http\Controllers\MahasiswaController::class, 'destroy']);

//prodi
Route::get('/prodi', [App\Http\Controllers\ProdiController::class, 'index']);
Route::post('/prodi/tambah', [App\Http\Controllers\ProdiController::class, 'store']);
Route::get('/edit/{kode_prodi}', [App\Http\Controllers\ProdiController::class, 'edit'])->name('edit-prodi');
Route::post('/prodi/edit-prodi', [App\Http\Controllers\ProdiController::class, 'update'])->name('edit-proses');
Route::delete('/delete/{kode_prodi}', [App\Http\Controllers\ProdiController::class, 'destroy'])->name('delete');

//buku
Route::get('/buku', [App\Http\Controllers\BukuController::class, 'index']);
Route::post('/buku/tambah', [App\Http\Controllers\BukuController::class, 'store']);
Route::get('/buku/edit/{id}', [App\Http\Controllers\BukuController::class, 'edit']);
Route::post('/buku/update', [App\Http\Controllers\BukuController::class, 'update']);
Route::delete('/buku/delete/{id}', [App\Http\Controllers\BukuController::class, 'destroy']);

//pengarang
Route::get('/pengarang', [PengarangController::class, 'index']);
Route::get('/pengarang/tambah', [PengarangController::class, 'create']);
Route::post('/pengarang/store', [PengarangController::class, 'store']);
Route::get('/pengarang/edit/{id}', [PengarangController::class, 'edit']);
Route::post('/pengarang/update/{id}', [PengarangController::class, 'update']);
Route::delete('/pengarang/delete/{id}', [PengarangController::class, 'destroy']);

//pinjam




// Peminjaman
Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::post('/peminjaman/autocomplete', [PeminjamanController::class, 'aksiAutoComplete'])->name('peminjam.cari');
Route::post('/peminjaman/buku/autocomplete', [PeminjamanController::class, 'getDataBuku'])->name('peminjam.buku');
Route::post('/peminjaman/tambah', [PeminjamanController::class, 'store'])->name('peminjam.tambah');

// Pengembalian
Route::get('/kembali', [PeminjamanController::class, 'indexKembali'])->name('kembali.index');
Route::get('/kembali/{nim}', [PeminjamanController::class, 'show'])->name('kembali.nim');
Route::post('/kembali/tambah', [PeminjamanController::class, 'showKembali'])->name('kembali.tambah');

//pengembalian
// Route::get('/pengembalian', [PengembalianController::class, 'index']);
// Route::get('/pengembalian/{id}', [PengembalianController::class, 'show']);
// Route::post('/pengembalian/{id}', [PengembalianController::class, 'proses']);


//detil
Route::get('/daftar-peminjaman', [App\Http\Controllers\DetilPinjamController::class, 'index']);
Route::get('/daftar-peminjaman/{id}', [App\Http\Controllers\DetilPinjamController::class, 'show']);
// Route::delete('/daftar-peminjaman/{id}', [DetilPinjamController::class, 'destroy']);


// Route::get('/mhs/about', function () {
//     return view ('contoh.about');
// });

// Route::get('/mhs/show', function () {
//     return view ('contoh.tampil_data');
// });