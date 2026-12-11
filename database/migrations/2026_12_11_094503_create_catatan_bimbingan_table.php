<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_bimbingan', function (Blueprint $table) {
            $table->id('id_catatan');

            $table->unsignedBigInteger('id_pengajuan');

            $table->foreign('id_pengajuan')
                ->references('id_pengajuan')
                ->on('pengajuan_bimbingan')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->date('tanggal_bimbingan');
            $table->string('bab_dibahas', 100)->nullable();
            $table->text('hasil_bimbingan');
            $table->text('revisi')->nullable();
            $table->enum('status_tindak_lanjut', [
                'Belum Dikerjakan',
                'Sedang Dikerjakan',
                'Selesai'
            ])->default('Belum Dikerjakan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_bimbingan');
    }
};
