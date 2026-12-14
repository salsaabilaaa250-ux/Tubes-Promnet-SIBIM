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

        // Pastikan akun login terhubung dengan data mahasiswa
        abort_if(!$mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        $namaMahasiswa = Auth::user()->name;

        // Mengambil seluruh catatan bimbingan milik mahasiswa
        $catatan = DB::table('catatan_bimbingan')
            ->join(
                'pengajuan_bimbingan',
                'catatan_bimbingan.id_pengajuan',
                '=',
                'pengajuan_bimbingan.id_pengajuan'
            )
            ->where(
                'pengajuan_bimbingan.id_mahasiswa',
                $mahasiswa->id_mahasiswa
            );

        // TOTAL BIMBINGAN
        $totalBimbingan = (clone $catatan)->count();

        // MENUNGGU VERIFIKASI DOSEN
        $menungguVerifikasi = (clone $catatan)
            ->where('catatan_bimbingan.status_verifikasi', 'Menunggu')
            ->whereNotNull('catatan_bimbingan.hasil_revisi')
            ->where('catatan_bimbingan.hasil_revisi', '<>', '')
            ->count();

        // BIMBINGAN DISETUJUI
        $bimbinganDisetujui = (clone $catatan)
            ->where('catatan_bimbingan.status_verifikasi', 'Disetujui')
            ->count();

        // PROGRESS BIMBINGAN
        $progress = $totalBimbingan > 0
            ? round(($bimbinganDisetujui / $totalBimbingan) * 100, 2)
            : 0;

        // RIWAYAT BIMBINGAN TERBARU
        $bimbinganTerbaru = (clone $catatan)
            ->orderByDesc('catatan_bimbingan.tanggal_bimbingan')
            ->limit(5)
            ->select('catatan_bimbingan.*')
            ->get();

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
