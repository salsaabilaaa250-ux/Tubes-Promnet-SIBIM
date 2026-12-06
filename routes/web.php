<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClubController;

// HALAMAN GUEST
Route::get('/', function () {
    return view('guest.dashboard');
});

// DASHBOARD ADMIN
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

// DASHBOARD MAHASISWA
Route::get('/mahasiswa/dashboard', function () {
    return view('mahasiswa.dashboard');
});

// DASHBOARD DOSEN
Route::get('/dosen/dashboard', function () {
    return view('dosen.dashboard');
});