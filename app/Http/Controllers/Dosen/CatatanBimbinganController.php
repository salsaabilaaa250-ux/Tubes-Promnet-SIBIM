<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CatatanBimbinganController extends Controller
{
    // Menampilkan catatan bimbingan mahasiswa
    public function index()
    {
        $catatan = DB::table('catatan_bimbingan')
            ->join('pengajuan_bimbingan', 'catatan_bimbingan.id_pengajuan', '=', 'pengajuan_bimbingan.id_pengajuan')
            ->join('mahasiswa', 'pengajuan_bimbingan.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->where('pengajuan_bimbingan.id_dosen', Auth::id())
            ->select(
                'catatan_bimbingan.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi'
            )
            ->orderByDesc('catatan_bimbingan.tanggal_bimbingan')
            ->get();

        return view('Dosen.CatatanBimbingan.Index', compact('catatan'));
    }

    // Memperbarui catatan dan memeriksa hasil revisi
    public function update(Request $request, $id)
    {
        $request->validate([
            'hasil_bimbingan' => 'nullable|string',
            'revisi' => 'nullable|string',
            'status_tindak_lanjut' => 'required|in:Belum Dikerjakan,Sedang Dikerjakan,Selesai',
            'tanggapan_revisi' => 'nullable|string',
            'status_revisi' => 'required|in:Menunggu Pemeriksaan,Perlu Perbaikan,Disetujui',
        ]);

        // Memastikan catatan milik mahasiswa bimbingan dosen yang login
        $data = DB::table('catatan_bimbingan')
            ->join('pengajuan_bimbingan', 'catatan_bimbingan.id_pengajuan', '=', 'pengajuan_bimbingan.id_pengajuan')
            ->where('catatan_bimbingan.id_catatan', $id)
            ->where('pengajuan_bimbingan.id_dosen', Auth::id())
            ->select('catatan_bimbingan.id_catatan')
            ->first();

        if (!$data) {
            abort(404);
        }

        // Menyimpan perubahan
        DB::table('catatan_bimbingan')
            ->where('id_catatan', $id)
            ->update([
                'hasil_bimbingan' => $request->hasil_bimbingan,
                'revisi' => $request->revisi,
                'status_tindak_lanjut' => $request->status_tindak_lanjut,
                'tanggapan_revisi' => $request->tanggapan_revisi,
                'status_revisi' => $request->status_revisi,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('dosen.catatan-bimbingan.index')
            ->with('success', 'Catatan dan pemeriksaan hasil revisi berhasil disimpan!');
    }
}
