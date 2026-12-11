<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Mahasiswa\MahasiswaController;
use App\Http\Controllers\Mahasiswa\SkripsiController;
use App\Http\Controllers\Mahasiswa\PengajuanBimbinganController;
use App\Http\Controllers\Mahasiswa\CatatanBimbinganController;
use App\Http\Controllers\Mahasiswa\RiwayatBimbinganController;
use App\Http\Controllers\Mahasiswa\RekapitulasiController;
use App\Http\Controllers\Dosen\MahasiswaBimbinganController;

// HALAMAN GUEST
Route::get('/', function () {
    return view('guest.dashboard');
});

// LOGIN
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

// LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// DASHBOARD ADMIN
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('role:admin');

// DASHBOARD MAHASISWA
Route::get('/mahasiswa/dashboard', function () {
    return view('mahasiswa.dashboard');
})->middleware('role:mahasiswa');

// PROFIL MAHASISWA
Route::get('/mahasiswa/profil', [MahasiswaController::class, 'profil'])
    ->middleware('role:mahasiswa')
    ->name('mahasiswa.profil');

Route::put('/mahasiswa/profil', [MahasiswaController::class, 'updateProfil'])
    ->middleware('role:mahasiswa')
    ->name('mahasiswa.profil.update');

// DATA SKRIPSI MAHASISWA
Route::middleware('role:mahasiswa')->group(function () {
    Route::resource('/mahasiswa/skripsi', SkripsiController::class)
        ->names('mahasiswa.skripsi');
});

//pengajuan
Route::resource('/mahasiswa/pengajuan-bimbingan', PengajuanBimbinganController::class)
    ->names('mahasiswa.pengajuan-bimbingan');

//catatan bimbingan
Route::resource('/mahasiswa/catatan-bimbingan', CatatanBimbinganController::class)
    ->names('mahasiswa.catatan-bimbingan');

//riwayat bimbingan
Route::get('/mahasiswa/riwayat-bimbingan', [RiwayatBimbinganController::class, 'index'])
    ->name('mahasiswa.riwayat-bimbingan.index');

//rekapitulasi
Route::get('/mahasiswa/rekapitulasi', [RekapitulasiController::class, 'index'])
    ->name('mahasiswa.rekapitulasi.index');

// DASHBOARD DOSEN
Route::get('/dosen/dashboard', function () {
    return view('dosen.dashboard');
})->middleware('role:dosen');

//mahasiswa bimbingan
Route::get('/dosen/mahasiswa-bimbingan', [MahasiswaBimbinganController::class, 'index'])
    ->name('dosen.mahasiswa-bimbingan.index');
