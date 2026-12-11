<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatBimbinganController extends Controller
{
    public function index()
    {
        $riwayat = DB::table('catatan_bimbingan')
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
                'users',
                'mahasiswa.id_user',
                '=',
                'users.id'
            )
            ->where('pengajuan_bimbingan.id_dosen', Auth::id())
            ->select(
                'catatan_bimbingan.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi'
            )
            ->orderByDesc('catatan_bimbingan.tanggal_bimbingan')
            ->get();

        return view(
            'Dosen.RiwayatBimbingan.Index',
            compact('riwayat')
        );
    }
}
