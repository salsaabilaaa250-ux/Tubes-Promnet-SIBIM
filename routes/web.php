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
use App\Http\Controllers\Dosen\PengajuanBimbinganController as PengajuanDosenController;
use App\Http\Controllers\Dosen\VerifikasiBimbinganController;
use App\Http\Controllers\Dosen\CatatanBimbinganController as CatatanDosenController;
use App\Http\Controllers\Dosen\RiwayatBimbinganController as RiwayatDosenController;
use App\Http\Controllers\Dosen\RekapitulasiController as RekapitulasiDosenController;
use App\Http\Controllers\Admin\DataMahasiswaController;
use App\Http\Controllers\Admin\DataDosenController;
use App\Http\Controllers\Admin\DataSkripsiController;
use App\Http\Controllers\Admin\PenugasanPembimbingController;
use App\Http\Controllers\Admin\ManajemenAkunController;
use App\Http\Controllers\Admin\MonitoringBimbinganController;
use App\Http\Controllers\Admin\RekapitulasiController as RekapitulasiAdminController;
use App\Http\Controllers\Admin\InformasiController;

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

// PENGAJUAN BIMBINGAN DOSEN
Route::get('/dosen/pengajuan-bimbingan', [PengajuanDosenController::class, 'index'])
    ->middleware('role:dosen')
    ->name('dosen.pengajuan-bimbingan.index');


// VERIFIKASI BIMBINGAN
Route::get('/dosen/verifikasi-bimbingan', [VerifikasiBimbinganController::class, 'index'])
    ->middleware('role:dosen')
    ->name('dosen.verifikasi-bimbingan.index');

// UPDATE STATUS VERIFIKASI
Route::patch(
    '/dosen/verifikasi-bimbingan/{id}',
    [VerifikasiBimbinganController::class, 'update']
)
    ->middleware('role:dosen')
    ->name('dosen.verifikasi-bimbingan.update');

// BATALKAN KEPUTUSAN VERIFIKASI
Route::patch(
    '/dosen/verifikasi-bimbingan/{id}/batalkan',
    [VerifikasiBimbinganController::class, 'batalkan']
)
    ->middleware('role:dosen')
    ->name('dosen.verifikasi-bimbingan.batalkan');

// CATATAN BIMBINGAN DOSEN
Route::get('/dosen/catatan-bimbingan', [CatatanDosenController::class, 'index'])
    ->middleware('role:dosen')
    ->name('dosen.catatan-bimbingan.index');

// UPDATE CATATAN REVISI
Route::patch('/dosen/catatan-bimbingan/{id}', [CatatanDosenController::class, 'update'])
    ->middleware('role:dosen')
    ->name('dosen.catatan-bimbingan.update');

// RIWAYAT BIMBINGAN DOSEN
Route::get('/dosen/riwayat-bimbingan', [RiwayatDosenController::class, 'index'])
    ->middleware('role:dosen')
    ->name('dosen.riwayat-bimbingan.index');

// REKAPITULASI DOSEN
Route::get('/dosen/rekapitulasi', [RekapitulasiDosenController::class, 'index'])
    ->middleware('role:dosen')
    ->name('dosen.rekapitulasi.index');

// ========================================
// FITUR ADMIN
// ========================================

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // DATA MAHASISWA
    Route::resource('/mahasiswa', DataMahasiswaController::class)
        ->names('mahasiswa');

    // DATA DOSEN
    Route::resource('/dosen', DataDosenController::class)
        ->names('dosen');

    // DATA SKRIPSI
    Route::resource('/skripsi', DataSkripsiController::class)
        ->names('skripsi');

    // PENUGASAN PEMBIMBING
    Route::resource('/penugasan-pembimbing', PenugasanPembimbingController::class)
        ->names('penugasan-pembimbing');

    // MANAJEMEN AKUN
    Route::resource('/manajemen-akun', ManajemenAkunController::class)
        ->names('manajemen-akun');

    // MONITORING BIMBINGAN
    Route::get('/monitoring-bimbingan', [MonitoringBimbinganController::class, 'index'])
        ->name('monitoring-bimbingan.index');

    // REKAPITULASI
    Route::get('/rekapitulasi', [RekapitulasiAdminController::class, 'index'])
        ->name('rekapitulasi.index');

    // INFORMASI
    Route::resource('/informasi', InformasiController::class)
        ->names('informasi');
});