<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\CatatanBimbingan;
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

    // Menampilkan catatan bimbingan mahasiswa
    public function index()
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::whereHas('pengajuan', function ($query) use ($mahasiswa) {
            $query->where('id_mahasiswa', $mahasiswa->id_mahasiswa);
        })->with('pengajuan')->latest()->get();

        return view('Mahasiswa.CatatanBimbingan.Index', compact('catatan'));
    }

    // Menampilkan form tambah
    public function create()
    {
        abort(404);
    }

    // Mahasiswa tidak membuat catatan konsultasi dosen
    public function store(Request $request)
    {
        abort(403);
    }

    // Menampilkan detail catatan
    public function show($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::where('id_catatan', $id)
            ->whereHas('pengajuan', function ($query) use ($mahasiswa) {
                $query->where('id_mahasiswa', $mahasiswa->id_mahasiswa);
            })
            ->firstOrFail();

        return view('Mahasiswa.CatatanBimbingan.Show', compact('catatan'));
    }

    // Form edit khusus hasil revisi mahasiswa
    public function edit($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::where('id_catatan', $id)
            ->whereHas('pengajuan', function ($query) use ($mahasiswa) {
                $query->where('id_mahasiswa', $mahasiswa->id_mahasiswa);
            })
            ->firstOrFail();

        return view('Mahasiswa.CatatanBimbingan.Edit', compact('catatan'));
    }

    // Menyimpan hasil revisi mahasiswa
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
            'hasil_revisi' => 'required|string',
        ]);

        $catatan->update([
            'hasil_revisi' => $request->hasil_revisi,
        ]);

        return redirect()
            ->route('mahasiswa.catatan-bimbingan.index')
            ->with('success', 'Hasil revisi berhasil dikirim!');
    }

    // Mahasiswa tidak menghapus catatan bimbingan
    public function destroy($id)
    {
        abort(403);
    }
}
