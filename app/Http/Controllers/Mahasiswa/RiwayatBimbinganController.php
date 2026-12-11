<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanBimbingan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatBimbinganController extends Controller
{
    // Mengambil data mahasiswa yang sedang login
    private function mahasiswa()
    {
        return DB::table('mahasiswa')
            ->where('id_user', Auth::id())
            ->first();
    }

    // Menampilkan riwayat bimbingan
    public function index()
    {
        $mahasiswa = $this->mahasiswa();

        abort_if(!$mahasiswa, 403);

        $riwayat = PengajuanBimbingan::where(
            'id_mahasiswa',
            $mahasiswa->id_mahasiswa
        )
        ->with('catatanBimbingan')
        ->latest()
        ->get();

        return view(
            'Mahasiswa.RiwayatBimbingan.Index',
            compact('riwayat')
        );
    }
}
