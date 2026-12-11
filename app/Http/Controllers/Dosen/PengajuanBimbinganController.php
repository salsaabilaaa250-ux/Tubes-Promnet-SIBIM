<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanBimbinganController extends Controller
{
    // Menampilkan pengajuan bimbingan yang ditujukan kepada dosen login
    public function index()
    {
        $pengajuan = DB::table('pengajuan_bimbingan')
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
            ->where(
                'pengajuan_bimbingan.id_dosen',
                Auth::id()
            )
            ->select(
                'pengajuan_bimbingan.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi'
            )
            ->orderByDesc('pengajuan_bimbingan.tanggal_pengajuan')
            ->get();

        return view(
            'Dosen.PengajuanBimbingan.Index',
            compact('pengajuan')
        );
    }
}
