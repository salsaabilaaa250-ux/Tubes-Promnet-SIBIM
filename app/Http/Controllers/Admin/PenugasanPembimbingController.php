<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenugasanPembimbingController extends Controller
{
    public function index()
    {
        $penugasan = DB::table('penugasan_pembimbing')
            ->join('mahasiswa', 'penugasan_pembimbing.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users as mahasiswa_user', 'mahasiswa.id_user', '=', 'mahasiswa_user.id')
            ->join('dosen', 'penugasan_pembimbing.id_dosen', '=', 'dosen.id_dosen')
            ->join('users as dosen_user', 'dosen.id_user', '=', 'dosen_user.id')
            ->select(
                'penugasan_pembimbing.*',
                'mahasiswa_user.name as nama_mahasiswa',
                'mahasiswa.nim',
                'dosen_user.name as nama_dosen'
            )
            ->orderByDesc('penugasan_pembimbing.created_at')
            ->get();

        return view('Admin.PenugasanPembimbing.Index', compact('penugasan'));
    }

    public function create()
    {
        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->select('mahasiswa.id_mahasiswa', 'mahasiswa.nim', 'users.name')
            ->orderBy('users.name')
            ->get();

        $dosen = DB::table('dosen')
            ->join('users', 'dosen.id_user', '=', 'users.id')
            ->select('dosen.id_dosen', 'dosen.nip', 'users.name')
            ->orderBy('users.name')
            ->get();

        return view('Admin.PenugasanPembimbing.Create', compact('mahasiswa', 'dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'id_dosen' => 'required|exists:dosen,id_dosen',
            'jenis_pembimbing' => 'required|in:Pembimbing 1,Pembimbing 2',
            'tanggal_penugasan' => 'required|date',
            'status_penugasan' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $sudahAda = DB::table('penugasan_pembimbing')
            ->where('id_mahasiswa', $request->id_mahasiswa)
            ->where('jenis_pembimbing', $request->jenis_pembimbing)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()
                ->withErrors([
                    'jenis_pembimbing' => 'Mahasiswa sudah memiliki penugasan untuk jenis pembimbing ini.'
                ]);
        }

        DB::table('penugasan_pembimbing')->insert([
            'id_mahasiswa' => $request->id_mahasiswa,
            'id_dosen' => $request->id_dosen,
            'jenis_pembimbing' => $request->jenis_pembimbing,
            'tanggal_penugasan' => $request->tanggal_penugasan,
            'status_penugasan' => $request->status_penugasan,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.penugasan-pembimbing.index')
            ->with('success', 'Penugasan pembimbing berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $penugasan = DB::table('penugasan_pembimbing')
            ->join('mahasiswa', 'penugasan_pembimbing.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->join('users as mahasiswa_user', 'mahasiswa.id_user', '=', 'mahasiswa_user.id')
            ->join('dosen', 'penugasan_pembimbing.id_dosen', '=', 'dosen.id_dosen')
            ->join('users as dosen_user', 'dosen.id_user', '=', 'dosen_user.id')
            ->select(
                'penugasan_pembimbing.*',
                'mahasiswa_user.name as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.program_studi',
                'dosen_user.name as nama_dosen',
                'dosen.nip'
            )
            ->where('penugasan_pembimbing.id_penugasan', $id)
            ->first();

        abort_if(!$penugasan, 404);

        return view('Admin.PenugasanPembimbing.Show', compact('penugasan'));
    }

    public function edit(string $id)
    {
        $penugasan = DB::table('penugasan_pembimbing')
            ->where('id_penugasan', $id)
            ->first();

        abort_if(!$penugasan, 404);

        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->select('mahasiswa.id_mahasiswa', 'mahasiswa.nim', 'users.name')
            ->orderBy('users.name')
            ->get();

        $dosen = DB::table('dosen')
            ->join('users', 'dosen.id_user', '=', 'users.id')
            ->select('dosen.id_dosen', 'dosen.nip', 'users.name')
            ->orderBy('users.name')
            ->get();

        return view('Admin.PenugasanPembimbing.Edit', compact('penugasan', 'mahasiswa', 'dosen'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'id_dosen' => 'required|exists:dosen,id_dosen',
            'jenis_pembimbing' => 'required|in:Pembimbing 1,Pembimbing 2',
            'tanggal_penugasan' => 'required|date',
            'status_penugasan' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $sudahAda = DB::table('penugasan_pembimbing')
            ->where('id_mahasiswa', $request->id_mahasiswa)
            ->where('jenis_pembimbing', $request->jenis_pembimbing)
            ->where('id_penugasan', '!=', $id)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()
                ->withErrors([
                    'jenis_pembimbing' => 'Mahasiswa sudah memiliki penugasan untuk jenis pembimbing ini.'
                ]);
        }

        DB::table('penugasan_pembimbing')
            ->where('id_penugasan', $id)
            ->update([
                'id_mahasiswa' => $request->id_mahasiswa,
                'id_dosen' => $request->id_dosen,
                'jenis_pembimbing' => $request->jenis_pembimbing,
                'tanggal_penugasan' => $request->tanggal_penugasan,
                'status_penugasan' => $request->status_penugasan,
                'keterangan' => $request->keterangan,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.penugasan-pembimbing.index')
            ->with('success', 'Penugasan pembimbing berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        DB::table('penugasan_pembimbing')
            ->where('id_penugasan', $id)
            ->delete();

        return redirect()->route('admin.penugasan-pembimbing.index')
            ->with('success', 'Penugasan pembimbing berhasil dihapus!');
    }
}
