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

    // Mengambil catatan milik mahasiswa yang sedang login
    private function cariCatatan($id, $mahasiswa)
    {
        return CatatanBimbingan::where('id_catatan', $id)
            ->whereHas('pengajuan', function ($query) use ($mahasiswa) {
                $query->where(
                    'id_mahasiswa',
                    $mahasiswa->id_mahasiswa
                );
            })
            ->with('pengajuan')
            ->firstOrFail();
    }

    // Menampilkan seluruh catatan bimbingan mahasiswa
    public function index()
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = CatatanBimbingan::whereHas('pengajuan', function ($query) use ($mahasiswa) {
            $query->where(
                'id_mahasiswa',
                $mahasiswa->id_mahasiswa
            );
        })
            ->with('pengajuan')
            ->latest()
            ->get();

        return view(
            'Mahasiswa.CatatanBimbingan.Index',
            compact('catatan')
        );
    }

    // Mahasiswa tidak membuat catatan konsultasi dosen
    public function create()
    {
        abort(403);
    }

    public function store(Request $request)
    {
        abort(403);
    }

    // Menampilkan detail catatan bimbingan
    public function show($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = $this->cariCatatan($id, $mahasiswa);

        return view(
            'Mahasiswa.CatatanBimbingan.Show',
            compact('catatan')
        );
    }

    // Menampilkan form pengisian hasil revisi
    public function edit($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = $this->cariCatatan($id, $mahasiswa);

        // Revisi yang sudah disetujui tidak perlu dikirim ulang
        abort_if(
            $catatan->status_verifikasi === 'Disetujui',
            403,
            'Hasil revisi sudah disetujui dosen.'
        );

        return view(
            'Mahasiswa.CatatanBimbingan.Edit',
            compact('catatan')
        );
    }

    // Menyimpan atau mengirim ulang hasil revisi
    public function update(Request $request, $id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $catatan = $this->cariCatatan($id, $mahasiswa);

        abort_if(
            $catatan->status_verifikasi === 'Disetujui',
            403,
            'Hasil revisi sudah disetujui dosen.'
        );

        $request->validate([
            'hasil_revisi' => 'required|string|min:5',
        ], [
            'hasil_revisi.required' => 'Hasil revisi wajib diisi.',
            'hasil_revisi.min' => 'Hasil revisi minimal 5 karakter.',
        ]);

        $catatan->update([
            'hasil_revisi' => $request->hasil_revisi,
            'status_verifikasi' => 'Menunggu',
            'status_tindak_lanjut' => 'Selesai',
        ]);

        return redirect()
            ->route('mahasiswa.catatan-bimbingan.index')
            ->with(
                'success',
                'Hasil revisi berhasil dikirim dan menunggu pemeriksaan dosen!'
            );
    }

    // Mahasiswa tidak menghapus catatan dosen
    public function destroy($id)
    {
        abort(403);
    }
}
