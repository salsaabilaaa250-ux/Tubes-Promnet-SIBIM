<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DataSkripsiController extends Controller
{
    // MENAMPILKAN DATA SKRIPSI
    public function index()
    {
        $skripsi = DB::table('skripsi')
            ->join('mahasiswa', 'skripsi.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->select(
                'skripsi.*',
                'users.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi'
            )
            ->orderByDesc('skripsi.created_at')
            ->get();

        return view('Admin.Skripsi.Index', compact('skripsi'));
    }

    // FORM TAMBAH SKRIPSI
    public function create()
    {
        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->select(
                'mahasiswa.id_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'users.name'
            )
            ->orderBy('users.name')
            ->get();

        return view('Admin.Skripsi.Create', compact('mahasiswa'));
    }

    // SIMPAN DATA SKRIPSI
    public function store(Request $request)
    {
        $request->validate([
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'judul_skripsi' => 'required|string|max:255',
            'bidang_penelitian' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_proposal' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'tanggal_pengajuan' => 'required|date',
        ]);

        $file = null;

        if ($request->hasFile('file_proposal')) {
            $file = $request->file('file_proposal')->store('proposal', 'public');
        }

        DB::table('skripsi')->insert([
            'id_mahasiswa' => $request->id_mahasiswa,
            'judul_skripsi' => $request->judul_skripsi,
            'bidang_penelitian' => $request->bidang_penelitian,
            'deskripsi' => $request->deskripsi,
            'file_proposal' => $file,
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.skripsi.index')
            ->with('success', 'Data skripsi berhasil ditambahkan!');
    }

    // DETAIL SKRIPSI
    public function show(string $id)
    {
        $skripsi = DB::table('skripsi')
            ->join('mahasiswa', 'skripsi.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->select(
                'skripsi.*',
                'users.name as nama_mahasiswa',
                'users.email',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'mahasiswa.angkatan'
            )
            ->where('skripsi.id_skripsi', $id)
            ->first();

        abort_if(!$skripsi, 404);

        return view('Admin.Skripsi.Show', compact('skripsi'));
    }

    // FORM EDIT SKRIPSI
    public function edit(string $id)
    {
        $skripsi = DB::table('skripsi')
            ->where('id_skripsi', $id)
            ->first();

        abort_if(!$skripsi, 404);

        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->select(
                'mahasiswa.id_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'users.name'
            )
            ->orderBy('users.name')
            ->get();

        return view('Admin.Skripsi.Edit', compact('skripsi', 'mahasiswa'));
    }

    // UPDATE DATA SKRIPSI
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'judul_skripsi' => 'required|string|max:255',
            'bidang_penelitian' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_proposal' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'status_verifikasi' => 'required|in:Menunggu Verifikasi,Disetujui,Ditolak',
            'tanggal_pengajuan' => 'required|date',
        ]);

        $skripsi = DB::table('skripsi')
            ->where('id_skripsi', $id)
            ->first();

        abort_if(!$skripsi, 404);

        $file = $skripsi->file_proposal;

        if ($request->hasFile('file_proposal')) {
            if ($file) {
                Storage::disk('public')->delete($file);
            }

            $file = $request->file('file_proposal')->store('proposal', 'public');
        }

        DB::table('skripsi')
            ->where('id_skripsi', $id)
            ->update([
                'id_mahasiswa' => $request->id_mahasiswa,
                'judul_skripsi' => $request->judul_skripsi,
                'bidang_penelitian' => $request->bidang_penelitian,
                'deskripsi' => $request->deskripsi,
                'file_proposal' => $file,
                'status_verifikasi' => $request->status_verifikasi,
                'tanggal_pengajuan' => $request->tanggal_pengajuan,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.skripsi.index')
            ->with('success', 'Data skripsi berhasil diperbarui!');
    }

    // HAPUS DATA SKRIPSI
    public function destroy(string $id)
    {
        $skripsi = DB::table('skripsi')
            ->where('id_skripsi', $id)
            ->first();

        abort_if(!$skripsi, 404);

        if ($skripsi->file_proposal) {
            Storage::disk('public')->delete($skripsi->file_proposal);
        }

        DB::table('skripsi')
            ->where('id_skripsi', $id)
            ->delete();

        return redirect()->route('admin.skripsi.index')
            ->with('success', 'Data skripsi berhasil dihapus!');
    }
}
