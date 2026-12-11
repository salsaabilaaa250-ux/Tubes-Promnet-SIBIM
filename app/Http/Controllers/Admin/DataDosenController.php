<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataDosenController extends Controller
{
    public function index()
    {
        $dosen = DB::table('dosen')
            ->join('users', 'dosen.id_user', '=', 'users.id')
            ->select('dosen.*', 'users.name', 'users.email')
            ->orderBy('users.name')
            ->get();

        return view('Admin.Dosen.Index', compact('dosen'));
    }

    public function create()
    {
        return view('Admin.Dosen.Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'nip' => 'required|unique:dosen,nip',
            'program_studi' => 'required|string|max:255',
            'gelar_depan' => 'nullable|string|max:50',
            'gelar_belakang' => 'nullable|string|max:100',
            'jenis_identitas' => 'nullable|in:NIDN,NIDK,NIP,NUP,NIK',
            'jabatan_fungsional' => 'nullable|string|max:100',
            'jabatan_struktural' => 'nullable|string|max:100',
            'pangkat_golongan' => 'nullable|string|max:100',
            'bidang_keahlian' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'jadwal_konsultasi' => 'nullable|string',
            'ruangan' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $idUser = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'dosen',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('dosen')->insert([
                'id_user' => $idUser,
                'nip' => $request->nip,
                'program_studi' => $request->program_studi,
                'gelar_depan' => $request->gelar_depan,
                'gelar_belakang' => $request->gelar_belakang,
                'jenis_identitas' => $request->jenis_identitas,
                'jabatan_fungsional' => $request->jabatan_fungsional,
                'jabatan_struktural' => $request->jabatan_struktural,
                'pangkat_golongan' => $request->pangkat_golongan,
                'bidang_keahlian' => $request->bidang_keahlian,
                'no_hp' => $request->no_hp,
                'jadwal_konsultasi' => $request->jadwal_konsultasi,
                'ruangan' => $request->ruangan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function show($id)
    {
        $dosen = DB::table('dosen')
            ->join('users', 'dosen.id_user', '=', 'users.id')
            ->select('dosen.*', 'users.name', 'users.email')
            ->where('dosen.id_dosen', $id)
            ->first();

        abort_if(!$dosen, 404);

        return view('Admin.Dosen.Show', compact('dosen'));
    }

    public function edit($id)
    {
        $dosen = DB::table('dosen')
            ->join('users', 'dosen.id_user', '=', 'users.id')
            ->select('dosen.*', 'users.name', 'users.email')
            ->where('dosen.id_dosen', $id)
            ->first();

        abort_if(!$dosen, 404);

        return view('Admin.Dosen.Edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $dosen = DB::table('dosen')
            ->where('id_dosen', $id)
            ->first();

        abort_if(!$dosen, 404);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $dosen->id_user,
            'password' => 'nullable|min:8',
            'nip' => 'required|unique:dosen,nip,' . $id . ',id_dosen',
            'program_studi' => 'required|string|max:255',
            'gelar_depan' => 'nullable|string|max:50',
            'gelar_belakang' => 'nullable|string|max:100',
            'jenis_identitas' => 'nullable|in:NIDN,NIDK,NIP,NUP,NIK',
            'jabatan_fungsional' => 'nullable|string|max:100',
            'jabatan_struktural' => 'nullable|string|max:100',
            'pangkat_golongan' => 'nullable|string|max:100',
            'bidang_keahlian' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'jadwal_konsultasi' => 'nullable|string',
            'ruangan' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request, $dosen) {
            $dataUser = [
                'name' => $request->name,
                'email' => $request->email,
                'updated_at' => now(),
            ];

            if ($request->filled('password')) {
                $dataUser['password'] = Hash::make($request->password);
            }

            DB::table('users')
                ->where('id', $dosen->id_user)
                ->update($dataUser);

            DB::table('dosen')
                ->where('id_dosen', $dosen->id_dosen)
                ->update([
                    'nip' => $request->nip,
                    'program_studi' => $request->program_studi,
                    'gelar_depan' => $request->gelar_depan,
                    'gelar_belakang' => $request->gelar_belakang,
                    'jenis_identitas' => $request->jenis_identitas,
                    'jabatan_fungsional' => $request->jabatan_fungsional,
                    'jabatan_struktural' => $request->jabatan_struktural,
                    'pangkat_golongan' => $request->pangkat_golongan,
                    'bidang_keahlian' => $request->bidang_keahlian,
                    'no_hp' => $request->no_hp,
                    'jadwal_konsultasi' => $request->jadwal_konsultasi,
                    'ruangan' => $request->ruangan,
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dosen = DB::table('dosen')
            ->where('id_dosen', $id)
            ->first();

        abort_if(!$dosen, 404);

        $masihMembimbing = DB::table('pengajuan_bimbingan')
            ->where('id_dosen', $dosen->id_user)
            ->exists();

        if ($masihMembimbing) {
            return back()->with('error',
                'Dosen tidak bisa dihapus karena masih memiliki data bimbingan.');
        }

        DB::table('users')
            ->where('id', $dosen->id_user)
            ->delete();

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
