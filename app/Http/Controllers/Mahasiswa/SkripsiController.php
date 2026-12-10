<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Skripsi;
use App\Models\Mahasiswa;

class SkripsiController extends Controller
{
    // MENAMPILKAN DATA SKRIPSI
    public function index()
    {
        $mahasiswa = Mahasiswa::where('id_user', Auth::id())
            ->firstOrFail();

        $skripsi = Skripsi::where(
            'id_mahasiswa',
            $mahasiswa->id_mahasiswa
        )->first();

        return view('Mahasiswa.Skripsi.Index', compact('skripsi'));
    }

    // FORM TAMBAH SKRIPSI
    public function create()
    {
        $mahasiswa = Mahasiswa::where('id_user', Auth::id())
            ->firstOrFail();

        $skripsi = Skripsi::where(
            'id_mahasiswa',
            $mahasiswa->id_mahasiswa
        )->first();

        if ($skripsi) {
            return redirect()
                ->route('mahasiswa.skripsi.index')
                ->with('error', 'Data skripsi sudah tersedia.');
        }

        return view('Mahasiswa.Skripsi.Create');
    }

    // MENYIMPAN DATA SKRIPSI
    public function store(Request $request)
    {
        $mahasiswa = Mahasiswa::where('id_user', Auth::id())
            ->firstOrFail();

        $request->validate([
            'judul_skripsi' => 'required|string|max:255',
            'bidang_penelitian' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'file_proposal' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = null;

        if ($request->hasFile('file_proposal')) {
            $file = $request->file('file_proposal')
                ->store('proposal', 'public');
        }

        Skripsi::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'judul_skripsi' => $request->judul_skripsi,
            'bidang_penelitian' => $request->bidang_penelitian,
            'deskripsi' => $request->deskripsi,
            'file_proposal' => $file,
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        return redirect()
            ->route('mahasiswa.skripsi.index')
            ->with('success', 'Data skripsi berhasil diajukan.');
    }

    // FORM EDIT SKRIPSI
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::where('id_user', Auth::id())
            ->firstOrFail();

        $skripsi = Skripsi::where('id_skripsi', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->firstOrFail();

        if ($skripsi->status_verifikasi == 'Disetujui') {
            return redirect()
                ->route('mahasiswa.skripsi.index')
                ->with('error', 'Data yang sudah disetujui tidak dapat diedit.');
        }

        return view('Mahasiswa.Skripsi.Edit', compact('skripsi'));
    }

    // MEMPERBARUI DATA SKRIPSI
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::where('id_user', Auth::id())
            ->firstOrFail();

        $skripsi = Skripsi::where('id_skripsi', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->firstOrFail();

        if ($skripsi->status_verifikasi == 'Disetujui') {
            return redirect()
                ->route('mahasiswa.skripsi.index')
                ->with('error', 'Data yang sudah disetujui tidak dapat diedit.');
        }

        $request->validate([
            'judul_skripsi' => 'required|string|max:255',
            'bidang_penelitian' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'file_proposal' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($request->hasFile('file_proposal')) {
            if ($skripsi->file_proposal) {
                Storage::disk('public')->delete($skripsi->file_proposal);
            }

            $skripsi->file_proposal = $request->file('file_proposal')
                ->store('proposal', 'public');
        }

        $skripsi->judul_skripsi = $request->judul_skripsi;
        $skripsi->bidang_penelitian = $request->bidang_penelitian;
        $skripsi->deskripsi = $request->deskripsi;

        $skripsi->status_verifikasi = 'Menunggu Verifikasi';
        $skripsi->tanggal_pengajuan = now()->toDateString();

        $skripsi->save();

        return redirect()
            ->route('mahasiswa.skripsi.index')
            ->with('success', 'Data skripsi berhasil diperbarui.');
    }

    // MENGHAPUS DATA SKRIPSI
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::where('id_user', Auth::id())
            ->firstOrFail();

        $skripsi = Skripsi::where('id_skripsi', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->firstOrFail();

        if ($skripsi->status_verifikasi == 'Disetujui') {
            return redirect()
                ->route('mahasiswa.skripsi.index')
                ->with('error', 'Data yang sudah disetujui tidak dapat dihapus.');
        }

        if ($skripsi->file_proposal) {
            Storage::disk('public')->delete($skripsi->file_proposal);
        }

        $skripsi->delete();

        return redirect()
            ->route('mahasiswa.skripsi.index')
            ->with('success', 'Data skripsi berhasil dihapus.');
    }
}
