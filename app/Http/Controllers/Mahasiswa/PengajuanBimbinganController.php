<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanBimbingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanBimbinganController extends Controller
{
    // Mengambil data mahasiswa yang sedang login
    private function mahasiswa()
    {
        return DB::table('mahasiswa')
            ->where('id_user', Auth::id())
            ->first();
    }

    // Mengambil daftar akun dosen
    private function dosens()
    {
        return DB::table('users')
            ->where('role', 'dosen')
            ->get();
    }

    // Menampilkan daftar pengajuan
    public function index()
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $pengajuan = PengajuanBimbingan::where(
            'id_mahasiswa',
            $mahasiswa->id_mahasiswa
        )->get();

        $dosens = DB::table('users')->pluck('name', 'id');

        return view(
            'Mahasiswa.PengajuanBimbingan.Index',
            compact('pengajuan', 'dosens')
        );
    }

    // Menampilkan form pengajuan
    public function create()
    {
        $dosens = $this->dosens();

        return view(
            'Mahasiswa.PengajuanBimbingan.Create',
            compact('dosens')
        );
    }

    // Menyimpan pengajuan
    public function store(Request $request)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $request->validate([
            'id_dosen' => 'required|exists:users,id',
            'tanggal_bimbingan' => 'required|date|after_or_equal:today',
            'topik_bimbingan' => 'required|string',
            'catatan_mahasiswa' => 'nullable|string',
        ]);

        // Pastikan akun yang dipilih benar-benar dosen
        $dosen = DB::table('users')
            ->where('id', $request->id_dosen)
            ->where('role', 'dosen')
            ->exists();

        if (!$dosen) {
            return back()->withErrors([
                'id_dosen' => 'Akun yang dipilih bukan dosen.'
            ])->withInput();
        }

        PengajuanBimbingan::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'id_dosen' => $request->id_dosen,
            'tanggal_pengajuan' => now()->toDateString(),
            'tanggal_bimbingan' => $request->tanggal_bimbingan,
            'topik_bimbingan' => $request->topik_bimbingan,
            'catatan_mahasiswa' => $request->catatan_mahasiswa,
            'status_pengajuan' => 'Menunggu',
        ]);

        return redirect()
            ->route('mahasiswa.pengajuan-bimbingan.index')
            ->with('success', 'Pengajuan bimbingan berhasil dikirim!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $pengajuan = PengajuanBimbingan::where('id_pengajuan', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->firstOrFail();

        if ($pengajuan->status_pengajuan != 'Menunggu') {
            return redirect()
                ->route('mahasiswa.pengajuan-bimbingan.index')
                ->with('error', 'Pengajuan yang sudah diproses tidak bisa diedit.');
        }

        $dosens = $this->dosens();

        return view(
            'Mahasiswa.PengajuanBimbingan.Edit',
            compact('pengajuan', 'dosens')
        );
    }

    // Memperbarui pengajuan
    public function update(Request $request, $id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $pengajuan = PengajuanBimbingan::where('id_pengajuan', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->firstOrFail();

        if ($pengajuan->status_pengajuan != 'Menunggu') {
            return redirect()->back()
                ->with('error', 'Pengajuan yang sudah diproses tidak bisa diedit.');
        }

        $request->validate([
            'id_dosen' => 'required|exists:users,id',
            'tanggal_bimbingan' => 'required|date|after_or_equal:today',
            'topik_bimbingan' => 'required|string',
            'catatan_mahasiswa' => 'nullable|string',
        ]);

        $dosen = DB::table('users')
            ->where('id', $request->id_dosen)
            ->where('role', 'dosen')
            ->exists();

        if (!$dosen) {
            return back()->withErrors([
                'id_dosen' => 'Akun yang dipilih bukan dosen.'
            ])->withInput();
        }

        $pengajuan->update([
            'id_dosen' => $request->id_dosen,
            'tanggal_bimbingan' => $request->tanggal_bimbingan,
            'topik_bimbingan' => $request->topik_bimbingan,
            'catatan_mahasiswa' => $request->catatan_mahasiswa,
        ]);

        return redirect()
            ->route('mahasiswa.pengajuan-bimbingan.index')
            ->with('success', 'Pengajuan berhasil diperbarui!');
    }

    // Menghapus pengajuan
    public function destroy($id)
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $pengajuan = PengajuanBimbingan::where('id_pengajuan', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->firstOrFail();

        if ($pengajuan->status_pengajuan != 'Menunggu') {
            return redirect()->back()
                ->with('error', 'Pengajuan yang sudah diproses tidak bisa dihapus.');
        }

        $pengajuan->delete();

        return redirect()
            ->route('mahasiswa.pengajuan-bimbingan.index')
            ->with('success', 'Pengajuan berhasil dihapus!');
    }
}
