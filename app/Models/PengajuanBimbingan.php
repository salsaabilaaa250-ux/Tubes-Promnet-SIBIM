<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanBimbingan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_bimbingan';
    protected $primaryKey = 'id_pengajuan';

    protected $fillable = [
        'id_mahasiswa',
        'id_dosen',
        'tanggal_pengajuan',
        'tanggal_bimbingan',
        'topik_bimbingan',
        'catatan_mahasiswa',
        'status_pengajuan'
    ];

    // Relasi ke catatan bimbingan
    public function catatanBimbingan()
    {
        return $this->hasMany(
            CatatanBimbingan::class,
            'id_pengajuan',
            'id_pengajuan'
        );
    }
}
