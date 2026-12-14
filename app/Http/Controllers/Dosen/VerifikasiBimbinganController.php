<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiBimbinganController extends Controller
{
    // HALAMAN VERIFIKASI BIMBINGAN
    public function index()
    {
        $pengajuan = DB::table('pengajuan_bimbingan')
            ->join('mahasiswa', 'pengajuan_bimbingan.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->where('pengajuan_bimbingan.id_dosen', Auth::id())
            ->select(
                'pengajuan_bimbingan.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi'
            )
            ->orderByDesc('pengajuan_bimbingan.tanggal_pengajuan')
            ->get();

        return view('Dosen.VerifikasiBimbingan.Index', compact('pengajuan'));
    }

    // HALAMAN VERIFIKASI JUDUL SKRIPSI
    public function indexSkripsi()
    {
        $skripsi = DB::table('skripsi')
            ->join('mahasiswa', 'skripsi.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->join('penugasan_pembimbing', 'mahasiswa.id_mahasiswa', '=', 'penugasan_pembimbing.id_mahasiswa')
            ->join('dosen', 'penugasan_pembimbing.id_dosen', '=', 'dosen.id_dosen')
            ->where('dosen.id_user', Auth::id())
            ->select(
                'skripsi.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi'
            )
            ->distinct()
            ->orderByDesc('skripsi.tanggal_pengajuan')
            ->get();

        return view('Dosen.VerifikasiSkripsi.Index', compact('skripsi'));
    }

    // UPDATE STATUS JUDUL SKRIPSI
    public function updateSkripsi(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:Disetujui,Ditolak'
        ]);

        $data = DB::table('skripsi')
            ->join('mahasiswa', 'skripsi.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('penugasan_pembimbing', 'mahasiswa.id_mahasiswa', '=', 'penugasan_pembimbing.id_mahasiswa')
            ->join('dosen', 'penugasan_pembimbing.id_dosen', '=', 'dosen.id_dosen')
            ->where('skripsi.id_skripsi', $id)
            ->where('dosen.id_user', Auth::id())
            ->select('skripsi.id_skripsi')
            ->first();

        if (!$data) {
            abort(404);
        }

        DB::table('skripsi')
            ->where('id_skripsi', $id)
            ->update([
                'status_verifikasi' => $request->status_verifikasi,
                'updated_at' => now()
            ]);

        return redirect()
            ->route('dosen.verifikasi-skripsi.index')
            ->with('success', 'Status judul skripsi berhasil diperbarui.');
    }

    // SETUJUI ATAU TOLAK PENGAJUAN BIMBINGAN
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

        DB::transaction(function () use ($request, $id) {

            DB::table('pengajuan_bimbingan')
                ->where('id_pengajuan', $id)
                ->where('id_dosen', Auth::id())
                ->update([
                    'status_pengajuan' => $request->status_pengajuan,
                    'updated_at' => now()
                ]);

            if ($request->status_pengajuan === 'Disetujui') {

                $sudahAda = DB::table('catatan_bimbingan')
                    ->where('id_pengajuan', $id)
                    ->exists();

                if (!$sudahAda) {
                    DB::table('catatan_bimbingan')->insert([
                        'id_pengajuan' => $id,
                        'tanggal_bimbingan' => now()->toDateString(),
                        'bab_dibahas' => 'Pembahasan Bimbingan',
                        'hasil_bimbingan' => 'Belum diisi oleh dosen pembimbing.',
                        'revisi' => 'Belum ada arahan revisi dari dosen.',
                        'status_tindak_lanjut' => 'Belum Dikerjakan',
                        'hasil_revisi' => null,
                        'status_verifikasi' => 'Menunggu',
                        'hasil_verifikasi' => null,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
        });

        return redirect()
            ->route('dosen.verifikasi-bimbingan.index')
            ->with('success', 'Keputusan pengajuan berhasil disimpan.');
    }

    // BATALKAN KEPUTUSAN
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
            ->with('success', 'Keputusan berhasil dibatalkan.');
    }
}
