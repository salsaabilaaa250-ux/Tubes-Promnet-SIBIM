<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL DATA
        $totalMahasiswa = DB::table('mahasiswa')->count();

        $totalDosen = DB::table('users')
            ->where('role', 'dosen')
            ->count();

        $totalSkripsi = DB::table('skripsi')->count();

        // TOTAL BIMBINGAN
        $totalBimbingan = DB::table('catatan_bimbingan')->count();

        // STATUS PENGAJUAN
        $totalDisetujui = DB::table('pengajuan_bimbingan')
            ->where('status_pengajuan', 'Disetujui')
            ->count();

        $totalMenunggu = DB::table('pengajuan_bimbingan')
            ->where('status_pengajuan', 'Menunggu')
            ->count();

        $totalDitolak = DB::table('pengajuan_bimbingan')
            ->where('status_pengajuan', 'Ditolak')
            ->count();

        // BIMBINGAN TERBARU
        $bimbinganTerbaru = DB::table('catatan_bimbingan')
            ->join(
                'pengajuan_bimbingan',
                'catatan_bimbingan.id_pengajuan',
                '=',
                'pengajuan_bimbingan.id_pengajuan'
            )
            ->join(
                'mahasiswa',
                'pengajuan_bimbingan.id_mahasiswa',
                '=',
                'mahasiswa.id_mahasiswa'
            )
            ->join(
                'users as user_mahasiswa',
                'mahasiswa.id_user',
                '=',
                'user_mahasiswa.id'
            )
            ->join(
                'users as user_dosen',
                'pengajuan_bimbingan.id_dosen',
                '=',
                'user_dosen.id'
            )
            ->select(
                'catatan_bimbingan.*',
                'user_mahasiswa.name as nama_mahasiswa',
                'user_dosen.name as nama_dosen'
            )
            ->orderByDesc('catatan_bimbingan.tanggal_bimbingan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalSkripsi',
            'totalBimbingan',
            'totalDisetujui',
            'totalMenunggu',
            'totalDitolak',
            'bimbinganTerbaru'
        ));
    }
}
