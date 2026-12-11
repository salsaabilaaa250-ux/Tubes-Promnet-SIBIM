
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->renameColumn('nip', 'nomor_identitas');
        });

        Schema::table('dosen', function (Blueprint $table) {
            $table->string('gelar_depan')->nullable();
            $table->string('gelar_belakang')->nullable();
            $table->enum('jenis_identitas', [
                'NIDN', 'NIDK', 'NIP', 'NUP', 'NIK'
            ])->nullable();

            $table->string('jabatan_fungsional')->nullable();
            $table->string('jabatan_struktural')->nullable();
            $table->string('pangkat_golongan')->nullable();
            $table->text('jadwal_konsultasi')->nullable();
            $table->string('ruangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropColumn([
                'gelar_depan',
                'gelar_belakang',
                'jenis_identitas',
                'jabatan_fungsional',
                'jabatan_struktural',
                'pangkat_golongan',
                'jadwal_konsultasi',
                'ruangan',
            ]);
        });

        Schema::table('dosen', function (Blueprint $table) {
            $table->renameColumn('nomor_identitas', 'nip');
        });
    }
};
