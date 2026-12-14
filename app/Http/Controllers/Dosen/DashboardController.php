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

        // QUERY PENGAJUAN BIMBINGAN MILIK DOSEN
        $queryPengajuan = DB::table('pengajuan_bimbingan')
            ->where('id_dosen', $idDosen);

        // TOTAL MAHASISWA BIMBINGAN
        $totalMahasiswa = (clone $queryPengajuan)
            ->where('status_pengajuan', 'Disetujui')
            ->distinct()
            ->count('id_mahasiswa');

        // PENGAJUAN YANG MENUNGGU PERSETUJUAN DOSEN
        $menungguVerifikasi = (clone $queryPengajuan)
            ->where('status_pengajuan', 'Menunggu')
            ->count();

        // PENGAJUAN BIMBINGAN YANG DISETUJUI
        $bimbinganDisetujui = (clone $queryPengajuan)
            ->where('status_pengajuan', 'Disetujui')
            ->count();

        // TOTAL CATATAN BIMBINGAN YANG SUDAH DIBUAT
        $totalCatatan = DB::table('catatan_bimbingan')
            ->join(
                'pengajuan_bimbingan',
                'catatan_bimbingan.id_pengajuan',
                '=',
                'pengajuan_bimbingan.id_pengajuan'
            )
            ->where('pengajuan_bimbingan.id_dosen', $idDosen)
            ->count();

        // ANTREAN PENGAJUAN BIMBINGAN TERBARU
        $pengajuanTerbaru = DB::table('pengajuan_bimbingan')
            ->join(
                'mahasiswa',
                'pengajuan_bimbingan.id_mahasiswa',
                '=',
                'mahasiswa.id_mahasiswa'
            )
            ->join(
                'users',
                'mahasiswa.id_user',
                '=',
                'users.id'
            )
            ->where('pengajuan_bimbingan.id_dosen', $idDosen)
            ->select(
                'pengajuan_bimbingan.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim'
            )
            ->orderByDesc('pengajuan_bimbingan.tanggal_pengajuan')
            ->limit(5)
            ->get();

        return view('dosen.dashboard', compact(
            'namaDosen',
            'totalMahasiswa',
            'menungguVerifikasi',
            'bimbinganDisetujui',
            'totalCatatan',
            'pengajuanTerbaru'
        ));
    }
}
