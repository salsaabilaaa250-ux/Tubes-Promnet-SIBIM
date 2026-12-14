<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('catatan_bimbingan', function (Blueprint $table) {
            if (!Schema::hasColumn('catatan_bimbingan', 'hasil_revisi')) {
                $table->text('hasil_revisi')->nullable();
            }

            if (!Schema::hasColumn('catatan_bimbingan', 'status_verifikasi')) {
                $table->enum('status_verifikasi', [
                    'Menunggu',
                    'Disetujui',
                    'Perlu Revisi'
                ])->default('Menunggu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('catatan_bimbingan', function (Blueprint $table) {
            $table->dropColumn([
                'hasil_revisi',
                'status_verifikasi'
            ]);
        });
    }
};
