<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RekapitulasiController extends Controller
{
    public function index()
    {
        $idDosen = Auth::id();

        // Total mahasiswa bimbingan
        $totalMahasiswa = DB::table('pengajuan_bimbingan')
            ->where('id_dosen', $idDosen)
            ->distinct()
            ->count('id_mahasiswa');

        // Total seluruh catatan bimbingan
        $totalBimbingan = DB::table('catatan_bimbingan')
            ->join(
                'pengajuan_bimbingan',
                'catatan_bimbingan.id_pengajuan',
                '=',
                'pengajuan_bimbingan.id_pengajuan'
            )
            ->where('pengajuan_bimbingan.id_dosen', $idDosen)
            ->count('catatan_bimbingan.id_catatan');

        // Rekap status tindak lanjut
        $statusBimbingan = DB::table('catatan_bimbingan')
            ->join(
                'pengajuan_bimbingan',
                'catatan_bimbingan.id_pengajuan',
                '=',
                'pengajuan_bimbingan.id_pengajuan'
            )
            ->where('pengajuan_bimbingan.id_dosen', $idDosen)
            ->select('catatan_bimbingan.status_tindak_lanjut')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('catatan_bimbingan.status_tindak_lanjut')
            ->pluck('jumlah', 'status_tindak_lanjut');

        $belumDikerjakan = $statusBimbingan['Belum Dikerjakan'] ?? 0;
        $sedangDikerjakan = $statusBimbingan['Sedang Dikerjakan'] ?? 0;
        $selesai = $statusBimbingan['Selesai'] ?? 0;

        // Rekap perkembangan setiap mahasiswa
        $rekapitulasi = DB::table('pengajuan_bimbingan')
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
            ->leftJoin(
                'catatan_bimbingan',
                'pengajuan_bimbingan.id_pengajuan',
                '=',
                'catatan_bimbingan.id_pengajuan'
            )
            ->where('pengajuan_bimbingan.id_dosen', $idDosen)
            ->select(
                'mahasiswa.id_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'mahasiswa.angkatan',
                'users.name',
                DB::raw('COUNT(catatan_bimbingan.id_catatan) as total_bimbingan'),
                DB::raw('MAX(catatan_bimbingan.tanggal_bimbingan) as bimbingan_terakhir'),
                DB::raw("SUM(CASE WHEN catatan_bimbingan.status_tindak_lanjut = 'Belum Dikerjakan' THEN 1 ELSE 0 END) as belum_dikerjakan"),
                DB::raw("SUM(CASE WHEN catatan_bimbingan.status_tindak_lanjut = 'Sedang Dikerjakan' THEN 1 ELSE 0 END) as sedang_dikerjakan"),
                DB::raw("SUM(CASE WHEN catatan_bimbingan.status_tindak_lanjut = 'Selesai' THEN 1 ELSE 0 END) as selesai")
            )
            ->groupBy(
                'mahasiswa.id_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'mahasiswa.angkatan',
                'users.name'
            )
            ->orderBy('users.name')
            ->get();

        return view('Dosen.Rekapitulasi.Index', compact(
            'totalMahasiswa',
            'totalBimbingan',
            'belumDikerjakan',
            'sedangDikerjakan',
            'selesai',
            'rekapitulasi'
        ));
    }
}
