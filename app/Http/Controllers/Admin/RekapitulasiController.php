<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class RekapitulasiController extends Controller
{
    public function index()
    {
        // Total data
        $totalMahasiswa = DB::table('mahasiswa')->count();
        $totalDosen = DB::table('dosen')->count();
        $totalSkripsi = DB::table('skripsi')->count();
        $totalPengajuan = DB::table('pengajuan_bimbingan')->count();
        $totalCatatan = DB::table('catatan_bimbingan')->count();

        // Rekap status skripsi
        $rekapSkripsi = DB::table('skripsi')
            ->select('status_verifikasi', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_verifikasi')
            ->get();

        // Rekap status pengajuan bimbingan
        $rekapBimbingan = DB::table('pengajuan_bimbingan')
            ->select('status_pengajuan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_pengajuan')
            ->get();

        return view('Admin.Rekapitulasi.Index', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalSkripsi',
            'totalPengajuan',
            'totalCatatan',
            'rekapSkripsi',
            'rekapBimbingan'
        ));
    }
}
