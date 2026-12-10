<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skripsi', function (Blueprint $table) {
            $table->id('id_skripsi');

            $table->foreignId('id_mahasiswa')
                ->unique()
                ->constrained('mahasiswa', 'id_mahasiswa')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('judul_skripsi', 255);
            $table->string('bidang_penelitian', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('file_proposal')->nullable();

            $table->enum('status_verifikasi', [
                'Menunggu Verifikasi',
                'Disetujui',
                'Perlu Revisi',
                'Ditolak'
            ])->default('Menunggu Verifikasi');

            $table->date('tanggal_pengajuan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skripsi');
    }
};