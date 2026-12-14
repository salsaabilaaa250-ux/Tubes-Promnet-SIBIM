<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DataMahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->select('mahasiswa.*', 'users.name', 'users.email')
            ->orderBy('mahasiswa.created_at', 'desc')
            ->get();

        return view('Admin.Mahasiswa.Index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('Admin.Mahasiswa.Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'nim' => 'required|string|max:20|unique:mahasiswa,nim',
            'program_studi' => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:2100',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'status_mahasiswa' => 'required|in:Aktif,Cuti,Nonaktif,Lulus',
        ]);

        DB::transaction(function () use ($request) {
            $idUser = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('mahasiswa')->insert([
                'id_user' => $idUser,
                'nim' => $request->nim,
                'program_studi' => $request->program_studi,
                'angkatan' => $request->angkatan,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'status_mahasiswa' => $request->status_mahasiswa,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->where('mahasiswa.id_mahasiswa', $id)
            ->select('mahasiswa.*', 'users.name', 'users.email')
            ->first();

        abort_if(!$mahasiswa, 404);

        return view('Admin.Mahasiswa.Show', compact('mahasiswa'));
    }

    public function edit(string $id)
    {
        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->where('mahasiswa.id_mahasiswa', $id)
            ->select('mahasiswa.*', 'users.id as user_id', 'users.name', 'users.email')
            ->first();

        abort_if(!$mahasiswa, 404);

        return view('Admin.Mahasiswa.Edit', compact('mahasiswa'));
    }

    public function update(Request $request, string $id)
    {
        $mahasiswa = DB::table('mahasiswa')
            ->where('id_mahasiswa', $id)
            ->first();

        abort_if(!$mahasiswa, 404);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($mahasiswa->id_user),
            ],
            'nim' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mahasiswa', 'nim')->ignore($id, 'id_mahasiswa'),
            ],
            'program_studi' => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:2100',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'status_mahasiswa' => 'required|in:Aktif,Cuti,Nonaktif,Lulus',
            'password' => 'nullable|string|min:8',
        ]);

        DB::transaction(function () use ($request, $mahasiswa) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'updated_at' => now(),
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            DB::table('users')
                ->where('id', $mahasiswa->id_user)
                ->update($userData);

            DB::table('mahasiswa')
                ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->update([
                    'nim' => $request->nim,
                    'program_studi' => $request->program_studi,
                    'angkatan' => $request->angkatan,
                    'no_hp' => $request->no_hp,
                    'alamat' => $request->alamat,
                    'status_mahasiswa' => $request->status_mahasiswa,
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $mahasiswa = DB::table('mahasiswa')
            ->where('id_mahasiswa', $id)
            ->first();

        abort_if(!$mahasiswa, 404);

        // Penghapusan user akan menghapus data mahasiswa
        // dan data turunannya karena cascadeOnDelete.
        DB::table('users')
            ->where('id', $mahasiswa->id_user)
            ->delete();

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
