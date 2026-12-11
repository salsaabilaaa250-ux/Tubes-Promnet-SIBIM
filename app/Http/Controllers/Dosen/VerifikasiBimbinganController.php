<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiBimbinganController extends Controller
{
    // Menampilkan daftar pengajuan bimbingan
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
            ->where('pengajuan_bimbingan.id_dosen', Auth::id())
            ->select(
                'pengajuan_bimbingan.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi'
            )
            ->orderByDesc('pengajuan_bimbingan.tanggal_pengajuan')
            ->get();

        return view(
            'Dosen.VerifikasiBimbingan.Index',
            compact('pengajuan')
        );
    }

    // Menyetujui atau menolak pengajuan
    public function update(Request $request, $id)
    {
        $request->validate([
            'status_pengajuan' => 'required|in:Disetujui,Ditolak'
        ]);

        $data = DB::table('pengajuan_bimbingan')
            ->where('id_pengajuan', $id)
            ->where('id_dosen', Auth::id())
            ->where('status_pengajuan', 'Menunggu')
            ->first();

        if (!$data) {
            abort(404);
        }

        DB::table('pengajuan_bimbingan')
            ->where('id_pengajuan', $id)
            ->where('id_dosen', Auth::id())
            ->update([
                'status_pengajuan' => $request->status_pengajuan,
                'updated_at' => now()
            ]);

        return redirect()
            ->route('dosen.verifikasi-bimbingan.index')
            ->with('success', 'Keputusan pengajuan berhasil disimpan.');
    }

    // Membatalkan keputusan dan mengembalikan status ke Menunggu
    public function batalkan($id)
    {
        $data = DB::table('pengajuan_bimbingan')
            ->where('id_pengajuan', $id)
            ->where('id_dosen', Auth::id())
            ->whereIn('status_pengajuan', ['Disetujui', 'Ditolak'])
            ->first();

        if (!$data) {
            abort(404);
        }

        DB::table('pengajuan_bimbingan')
            ->where('id_pengajuan', $id)
            ->where('id_dosen', Auth::id())
            ->update([
                'status_pengajuan' => 'Menunggu',
                'updated_at' => now()
            ]);

        return redirect()
            ->route('dosen.verifikasi-bimbingan.index')
            ->with('success', 'Keputusan berhasil dibatalkan. Pengajuan kembali menunggu verifikasi.');
    }
}
