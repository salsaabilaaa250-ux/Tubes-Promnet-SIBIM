<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin SIBIM',
                'email' => 'adminSibim@Pilkom.com',
                'password' => Hash::make('adminMantau'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dosen Pembimbing',
                'email' => 'dosenPilkom@Upi.edu',
                'password' => Hash::make('dosenNgebimbing'),
                'role' => 'dosen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mahasiswa Bimbingan',
                'email' => 'mahasiswaBimbinganPilkom@Student.Upi.Edu',
                'password' => Hash::make('mahasiswaDibimbing'),
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
