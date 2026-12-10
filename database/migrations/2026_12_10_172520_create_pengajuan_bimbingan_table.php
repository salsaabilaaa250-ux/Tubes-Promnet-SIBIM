<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_bimbingan', function (Blueprint $table) {
            $table->id('id_pengajuan');

            $table->foreignId('id_mahasiswa')
                ->constrained('mahasiswa', 'id_mahasiswa')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_dosen')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->date('tanggal_pengajuan');
            $table->date('tanggal_bimbingan')->nullable();
            $table->text('topik_bimbingan');
            $table->text('catatan_mahasiswa')->nullable();

            $table->enum('status_pengajuan', [
                'Menunggu',
                'Disetujui',
                'Ditolak',
                'Selesai'
            ])->default('Menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_bimbingan');
    }
};