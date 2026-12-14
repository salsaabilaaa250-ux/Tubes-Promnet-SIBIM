
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('catatan_bimbingan', function (Blueprint $table) {
            $table->text('tanggapan_revisi')->nullable();
            $table->string('status_revisi')->default('Menunggu Pemeriksaan');
        });
    }

    public function down(): void
    {
        Schema::table('catatan_bimbingan', function (Blueprint $table) {
            $table->dropColumn(['tanggapan_revisi', 'status_revisi']);
        });
    }
};
