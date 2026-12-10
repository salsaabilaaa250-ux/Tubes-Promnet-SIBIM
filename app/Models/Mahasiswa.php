<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $primaryKey = 'id_mahasiswa';

    protected $fillable = [
        'id_user',
        'nim',
        'program_studi',
        'angkatan',
        'no_hp',
        'alamat',
        'status_mahasiswa'
    ];

    public function skripsi()
    {
        return $this->hasOne(Skripsi::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}