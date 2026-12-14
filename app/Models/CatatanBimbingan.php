<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanBimbingan extends Model
{
    use HasFactory;

    protected $table = 'catatan_bimbingan';

    protected $primaryKey = 'id_catatan';

    protected $fillable = [
        'id_pengajuan',
        'tanggal_bimbingan',
        'bab_dibahas',
        'hasil_bimbingan',
        'revisi',
        'hasil_revisi',
        'status_tindak_lanjut',
        'status_verifikasi',
        'hasil_verifikasi'
    ];

    public function pengajuan()
    {
        return $this->belongsTo(
            PengajuanBimbingan::class,
            'id_pengajuan',
            'id_pengajuan'
        );
    }
}
