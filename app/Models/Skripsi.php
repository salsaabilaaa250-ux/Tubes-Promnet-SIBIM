<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skripsi extends Model
{
    use HasFactory;

    protected $table = 'skripsi';

    protected $primaryKey = 'id_skripsi';

    protected $fillable = [
        'id_mahasiswa',
        'judul_skripsi',
        'bidang_penelitian',
        'deskripsi',
        'file_proposal',
        'status_verifikasi',
        'tanggal_pengajuan'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}