<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // Menampilkan profil mahasiswa
    public function profil()
    {
        $mahasiswa = DB::table('mahasiswa')
            ->join('users', 'mahasiswa.id_user', '=', 'users.id')
            ->where('mahasiswa.id_user', Auth::id())
            ->first();

        return view('mahasiswa.profil', compact('mahasiswa'));
    }

    // Menyimpan perubahan profil
    public function updateProfil(Request $request)
    {
        $request->validate([
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
        ]);

        DB::table('mahasiswa')
            ->where('id_user', Auth::id())
            ->update([
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'updated_at' => now(),
            ]);

        return redirect()->back()
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
