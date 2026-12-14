<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('mahasiswa')
            ->where('id_user', Auth::id())
            ->first();

        $namaMahasiswa = Auth::user()->name;

        $totalBimbingan = 0;
        $menungguVerifikasi = 0;
        $bimbinganDisetujui = 0;
        $progress = 0;
        $bimbinganTerbaru = collect();

        if ($mahasiswa) {

            // TOTAL CATATAN BIMBINGAN
            $totalBimbingan = DB::table('catatan_bimbingan')
                ->join('pengajuan_bimbingan', 'catatan_bimbingan.id_pengajuan', '=', 'pengajuan_bimbingan.id_pengajuan')
                ->where('pengajuan_bimbingan.id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->count();

            // MENUNGGU VERIFIKASI DOSEN
            $menungguVerifikasi = DB::table('catatan_bimbingan')
                ->join('pengajuan_bimbingan', 'catatan_bimbingan.id_pengajuan', '=', 'pengajuan_bimbingan.id_pengajuan')
                ->where('pengajuan_bimbingan.id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->where('catatan_bimbingan.status_verifikasi', 'Menunggu')
                ->count();

            // BIMBINGAN DISETUJUI
            $bimbinganDisetujui = DB::table('catatan_bimbingan')
                ->join('pengajuan_bimbingan', 'catatan_bimbingan.id_pengajuan', '=', 'pengajuan_bimbingan.id_pengajuan')
                ->where('pengajuan_bimbingan.id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->where('catatan_bimbingan.status_verifikasi', 'Disetujui')
                ->count();

            // PROGRESS BIMBINGAN
            $progress = $totalBimbingan > 0
                ? round(($bimbinganDisetujui / $totalBimbingan) * 100, 2)
                : 0;

            // RIWAYAT BIMBINGAN TERBARU
            $bimbinganTerbaru = DB::table('catatan_bimbingan')
                ->join('pengajuan_bimbingan', 'catatan_bimbingan.id_pengajuan', '=', 'pengajuan_bimbingan.id_pengajuan')
                ->where('pengajuan_bimbingan.id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->orderByDesc('catatan_bimbingan.tanggal_bimbingan')
                ->limit(5)
                ->get();
        }

        return view('mahasiswa.dashboard', compact(
            'namaMahasiswa',
            'totalBimbingan',
            'menungguVerifikasi',
            'bimbinganDisetujui',
            'progress',
            'bimbinganTerbaru'
        ));
    }
}
