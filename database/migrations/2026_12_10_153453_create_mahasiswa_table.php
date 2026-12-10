<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id('id_mahasiswa');

            // Relasi ke tabel users
            $table->foreignId('id_user')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('nim', 20)->unique();
            $table->string('program_studi', 100);
            $table->year('angkatan');
            $table->string('no_hp', 15)->nullable();
            $table->text('alamat')->nullable();

            $table->enum('status_mahasiswa', [
                'Aktif',
                'Cuti',
                'Nonaktif',
                'Lulus'
            ])->default('Aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
