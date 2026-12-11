<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_pembimbing', function (Blueprint $table) {
            $table->id('id_penugasan');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->unsignedBigInteger('id_dosen');
            $table->string('jenis_pembimbing', 50);
            $table->date('tanggal_penugasan');
            $table->string('status_penugasan', 50)->default('Aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_mahasiswa')
                ->references('id_mahasiswa')
                ->on('mahasiswa')
                ->cascadeOnDelete();

            $table->foreign('id_dosen')
                ->references('id_dosen')
                ->on('dosen')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan_pembimbing');
    }
};
