<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class MonitoringBimbinganController extends Controller
{
    public function index()
    {
        $monitoring = DB::table('pengajuan_bimbingan')
            ->join('mahasiswa', 'pengajuan_bimbingan.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users as mahasiswa_user', 'mahasiswa.id_user', '=', 'mahasiswa_user.id')
            ->leftJoin('users as dosen_user', 'pengajuan_bimbingan.id_dosen', '=', 'dosen_user.id')
            ->select(
                'pengajuan_bimbingan.*',
                'mahasiswa_user.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'dosen_user.name as nama_dosen'
            )
            ->selectSub(function ($query) {
                $query->from('catatan_bimbingan')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'catatan_bimbingan.id_pengajuan',
                        'pengajuan_bimbingan.id_pengajuan'
                    );
            }, 'jumlah_bimbingan')
            ->orderByDesc('pengajuan_bimbingan.tanggal_pengajuan')
            ->get();

        return view('Admin.MonitoringBimbingan.Index', compact('monitoring'));
    }
}
