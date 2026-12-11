
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// MAHASISWA
use App\Http\Controllers\Mahasiswa\MahasiswaController;
use App\Http\Controllers\Mahasiswa\SkripsiController;
use App\Http\Controllers\Mahasiswa\PengajuanBimbinganController;
use App\Http\Controllers\Mahasiswa\CatatanBimbinganController;
use App\Http\Controllers\Mahasiswa\RiwayatBimbinganController;
use App\Http\Controllers\Mahasiswa\RekapitulasiController;

// DOSEN
use App\Http\Controllers\Dosen\MahasiswaBimbinganController;
use App\Http\Controllers\Dosen\PengajuanBimbinganController as PengajuanDosenController;
use App\Http\Controllers\Dosen\VerifikasiBimbinganController;
use App\Http\Controllers\Dosen\CatatanBimbinganController as CatatanDosenController;
use App\Http\Controllers\Dosen\RiwayatBimbinganController as RiwayatDosenController;
use App\Http\Controllers\Dosen\RekapitulasiController as RekapitulasiDosenController;

// ADMIN
use App\Http\Controllers\Admin\DataMahasiswaController;
use App\Http\Controllers\Admin\DataDosenController;
use App\Http\Controllers\Admin\DataSkripsiController;
use App\Http\Controllers\Admin\PenugasanPembimbingController;
use App\Http\Controllers\Admin\ManajemenAkunController;
use App\Http\Controllers\Admin\MonitoringBimbinganController;
use App\Http\Controllers\Admin\RekapitulasiController as RekapitulasiAdminController;
use App\Http\Controllers\Admin\InformasiController;


// ========================================
// HALAMAN GUEST
// ========================================

Route::get('/', function () {
    return view('guest.dashboard');
})->name('guest.dashboard');


// ========================================
// LOGIN DAN LOGOUT
// ========================================

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


// ========================================
// FITUR MAHASISWA
// ========================================

Route::middleware('role:mahasiswa')
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', function () {
            return view('mahasiswa.dashboard');
        })->name('dashboard');

        // PROFIL
        Route::get('/profil', [MahasiswaController::class, 'profil'])
            ->name('profil');

        Route::put('/profil', [MahasiswaController::class, 'updateProfil'])
            ->name('profil.update');

        // DATA SKRIPSI
        Route::resource('/skripsi', SkripsiController::class)
            ->names('skripsi');

        // PENGAJUAN BIMBINGAN
        Route::resource('/pengajuan-bimbingan', PengajuanBimbinganController::class)
            ->names('pengajuan-bimbingan');

        // CATATAN BIMBINGAN
        Route::resource('/catatan-bimbingan', CatatanBimbinganController::class)
            ->names('catatan-bimbingan');

        // RIWAYAT BIMBINGAN
        Route::get('/riwayat-bimbingan', [RiwayatBimbinganController::class, 'index'])
            ->name('riwayat-bimbingan.index');

        // REKAPITULASI
        Route::get('/rekapitulasi', [RekapitulasiController::class, 'index'])
            ->name('rekapitulasi.index');
    });


// ========================================
// FITUR DOSEN
// ========================================

Route::middleware('role:dosen')
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', function () {
            return view('dosen.dashboard');
        })->name('dashboard');

        // MAHASISWA BIMBINGAN
        Route::get('/mahasiswa-bimbingan', [MahasiswaBimbinganController::class, 'index'])
            ->name('mahasiswa-bimbingan.index');

        // PENGAJUAN BIMBINGAN
        Route::get('/pengajuan-bimbingan', [PengajuanDosenController::class, 'index'])
            ->name('pengajuan-bimbingan.index');

        // VERIFIKASI BIMBINGAN
        Route::get('/verifikasi-bimbingan', [VerifikasiBimbinganController::class, 'index'])
            ->name('verifikasi-bimbingan.index');

        Route::patch('/verifikasi-bimbingan/{id}', [VerifikasiBimbinganController::class, 'update'])
            ->name('verifikasi-bimbingan.update');

        Route::patch('/verifikasi-bimbingan/{id}/batalkan', [VerifikasiBimbinganController::class, 'batalkan'])
            ->name('verifikasi-bimbingan.batalkan');

        // CATATAN BIMBINGAN
        Route::get('/catatan-bimbingan', [CatatanDosenController::class, 'index'])
            ->name('catatan-bimbingan.index');

        Route::patch('/catatan-bimbingan/{id}', [CatatanDosenController::class, 'update'])
            ->name('catatan-bimbingan.update');

        // RIWAYAT BIMBINGAN
        Route::get('/riwayat-bimbingan', [RiwayatDosenController::class, 'index'])
            ->name('riwayat-bimbingan.index');

        // REKAPITULASI
        Route::get('/rekapitulasi', [RekapitulasiDosenController::class, 'index'])
            ->name('rekapitulasi.index');
    });


// ========================================
// FITUR ADMIN
// ========================================

Route::middleware('role:admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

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
