<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $idDosen = Auth::id();
        $namaDosen = Auth::user()->name;

        // TOTAL MAHASISWA BIMBINGAN
        $totalMahasiswa = DB::table('pengajuan_bimbingan')
            ->where('id_dosen', $idDosen)
            ->where('status_pengajuan', 'Disetujui')
            ->distinct('id_mahasiswa')
            ->count('id_mahasiswa');

        // PENGAJUAN YANG MENUNGGU VERIFIKASI
        $menungguVerifikasi = DB::table('pengajuan_bimbingan')
            ->where('id_dosen', $idDosen)
            ->where('status_pengajuan', 'Menunggu')
            ->count();

        // PENGAJUAN YANG SUDAH DISETUJUI
        $bimbinganDisetujui = DB::table('pengajuan_bimbingan')
            ->where('id_dosen', $idDosen)
            ->where('status_pengajuan', 'Disetujui')
            ->count();

        // TOTAL CATATAN BIMBINGAN
        $totalCatatan = DB::table('catatan_bimbingan')
            ->join(
                'pengajuan_bimbingan',
                'catatan_bimbingan.id_pengajuan',
                '=',
                'pengajuan_bimbingan.id_pengajuan'
            )
            ->where('pengajuan_bimbingan.id_dosen', $idDosen)
            ->count();

        return view('dosen.dashboard', compact(
            'namaDosen',
            'totalMahasiswa',
            'menungguVerifikasi',
            'bimbinganDisetujui',
            'totalCatatan'
        ));
    }
}
