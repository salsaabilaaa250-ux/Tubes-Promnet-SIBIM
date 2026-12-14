<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RekapitulasiController extends Controller
{
    public function index()
    {
        // Mengambil data mahasiswa yang sedang login
        $mahasiswa = DB::table('mahasiswa')
            ->where('id_user', Auth::id())
            ->first();

        abort_if(!$mahasiswa, 403);

        // Mengambil ID pengajuan milik mahasiswa
        $idPengajuan = DB::table('pengajuan_bimbingan')
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->select('id_pengajuan');

        // Menghitung pengajuan berdasarkan status
        $pengajuan = DB::table('pengajuan_bimbingan')
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa);

        $totalPengajuan = (clone $pengajuan)->count();

        $disetujui = (clone $pengajuan)
            ->where('status_pengajuan', 'Disetujui')
            ->count();

        $menunggu = (clone $pengajuan)
            ->where('status_pengajuan', 'Menunggu')
            ->count();

        $ditolak = (clone $pengajuan)
            ->where('status_pengajuan', 'Ditolak')
            ->count();

        // Menghitung revisi berdasarkan status tindak lanjut
        $selesai = DB::table('catatan_bimbingan')
            ->whereIn('id_pengajuan', $idPengajuan)
            ->where('status_tindak_lanjut', 'Selesai')
            ->count();

        // Menghitung total catatan bimbingan
        $totalCatatan = DB::table('catatan_bimbingan')
            ->whereIn('id_pengajuan', $idPengajuan)
            ->count();

        // Menghitung progres tindak lanjut revisi
        $revisiSelesai = DB::table('catatan_bimbingan')
            ->whereIn('id_pengajuan', $idPengajuan)
            ->where('status_tindak_lanjut', 'Selesai')
            ->count();

        $revisiBelum = DB::table('catatan_bimbingan')
            ->whereIn('id_pengajuan', $idPengajuan)
            ->where('status_tindak_lanjut', 'Belum Dikerjakan')
            ->count();

        $revisiProses = DB::table('catatan_bimbingan')
            ->whereIn('id_pengajuan', $idPengajuan)
            ->where('status_tindak_lanjut', 'Sedang Dikerjakan')
            ->count();

        // Grafik aktivitas pengajuan per bulan
        $dataBulanan = DB::table('pengajuan_bimbingan')
            ->selectRaw('MONTH(tanggal_pengajuan) as bulan, COUNT(*) as total')
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->whereYear('tanggal_pengajuan', date('Y'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar',
            4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep',
            10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $aktivitasBulanan = [];

        foreach ($namaBulan as $nomor => $nama) {
            $aktivitasBulanan[] = [
                'bulan' => $nama,
                'total' => $dataBulanan[$nomor] ?? 0
            ];
        }

        return view('Mahasiswa.Rekapitulasi.Index', compact(
            'totalPengajuan',
            'disetujui',
            'menunggu',
            'ditolak',
            'selesai',
            'totalCatatan',
            'revisiSelesai',
            'revisiBelum',
            'revisiProses',
            'aktivitasBulanan'
        ));
    }
}
