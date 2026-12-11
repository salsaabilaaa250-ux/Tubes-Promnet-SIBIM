<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\CatatanBimbingan;
use App\Models\PengajuanBimbingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CatatanBimbinganController extends Controller
{
    // Mengambil data mahasiswa yang sedang login
    private function mahasiswa()
    {
        return DB::table('mahasiswa')
            ->where('id_user', Auth::id())
            ->first();
    }

    // Menampilkan semua catatan bimbingan mahasiswa
    public function index()
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::whereHas('pengajuan', function ($query) use ($mahasiswa) {
            $query->where('id_mahasiswa', $mahasiswa->id_mahasiswa);
        })->with('pengajuan')->latest()->get();

        return view('Mahasiswa.CatatanBimbingan.Index', compact('catatan'));
    }

    // Menampilkan form tambah catatan
    public function create()
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        // Mengambil semua pengajuan milik mahasiswa
        $pengajuan = PengajuanBimbingan::where(
            'id_mahasiswa',
            $mahasiswa->id_mahasiswa
        )->get();

        return view(
            'Mahasiswa.CatatanBimbingan.Create',
            compact('pengajuan')
        );
    }

    // Menyimpan catatan bimbingan
    public function store(Request $request)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $request->validate([
            'id_pengajuan' => 'required|exists:pengajuan_bimbingan,id_pengajuan',
            'tanggal_bimbingan' => 'required|date',
            'bab_dibahas' => 'nullable|string|max:100',
            'hasil_bimbingan' => 'required|string',
            'revisi' => 'nullable|string',
        ]);

        // Memastikan pengajuan benar-benar milik mahasiswa yang login
        $pengajuan = PengajuanBimbingan::where(
            'id_pengajuan',
            $request->id_pengajuan
        )
        ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
        ->firstOrFail();

        CatatanBimbingan::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'tanggal_bimbingan' => $request->tanggal_bimbingan,
            'bab_dibahas' => $request->bab_dibahas,
            'hasil_bimbingan' => $request->hasil_bimbingan,
            'revisi' => $request->revisi,
            'status_tindak_lanjut' => 'Belum Dikerjakan',
        ]);

        return redirect()
            ->route('mahasiswa.catatan-bimbingan.index')
            ->with('success', 'Catatan bimbingan berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::where('id_catatan', $id)
            ->whereHas('pengajuan', function ($query) use ($mahasiswa) {
                $query->where('id_mahasiswa', $mahasiswa->id_mahasiswa);
            })
            ->firstOrFail();

        return view(
            'Mahasiswa.CatatanBimbingan.Edit',
            compact('catatan')
        );
    }

    // Memperbarui catatan
    public function update(Request $request, $id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::where('id_catatan', $id)
            ->whereHas('pengajuan', function ($query) use ($mahasiswa) {
                $query->where('id_mahasiswa', $mahasiswa->id_mahasiswa);
            })
            ->firstOrFail();

        $request->validate([
            'tanggal_bimbingan' => 'required|date',
            'bab_dibahas' => 'nullable|string|max:100',
            'hasil_bimbingan' => 'required|string',
            'revisi' => 'nullable|string',
            'status_tindak_lanjut' => 'required|in:Belum Dikerjakan,Sedang Dikerjakan,Selesai',
        ]);

        $catatan->update($request->only([
            'tanggal_bimbingan',
            'bab_dibahas',
            'hasil_bimbingan',
            'revisi',
            'status_tindak_lanjut',
        ]));

        return redirect()
            ->route('mahasiswa.catatan-bimbingan.index')
            ->with('success', 'Catatan bimbingan berhasil diperbarui!');
    }

    // Menghapus catatan
    public function destroy($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::where('id_catatan', $id)
            ->whereHas('pengajuan', function ($query) use ($mahasiswa) {
                $query->where('id_mahasiswa', $mahasiswa->id_mahasiswa);
            })
            ->firstOrFail();

        $catatan->delete();

        return redirect()
            ->route('mahasiswa.catatan-bimbingan.index')
            ->with('success', 'Catatan bimbingan berhasil dihapus!');
    }
}
