<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MahasiswaBimbinganController extends Controller
{
    public function index()
    {
        // Mengambil data mahasiswa yang dibimbing dosen login
        $mahasiswa = DB::table('pengajuan_bimbingan')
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
                'mahasiswa.id_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'mahasiswa.angkatan',
                'mahasiswa.status_mahasiswa',
                'users.name',
                'users.email'
            )
            ->distinct()
            ->get();

        return view(
            'Dosen.MahasiswaBimbingan.Index',
            compact('mahasiswa')
        );
    }
}
