<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswas = [
            ['npm' => '2024010001', 'nama' => 'Budi Santoso', 'jurusan' => 'Teknik Informatika'],
            ['npm' => '2024010002', 'nama' => 'Siti Aminah', 'jurusan' => 'Teknik Informatika'],
            ['npm' => '2024010003', 'nama' => 'Andi Wijaya', 'jurusan' => 'Teknik Informatika'],
            ['npm' => '2024010004', 'nama' => 'Dewi Lestari', 'jurusan' => 'Teknik Informatika'],
            ['npm' => '2024010005', 'nama' => 'Rudi Hartono', 'jurusan' => 'Sistem Informasi'],
        ];

        foreach ($mahasiswas as $mhs) {
            Mahasiswa::create($mhs);

            User::create([
                'name' => $mhs['nama'],
                'email' => $mhs['npm'] . '@student.labsync.com',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'npm' => $mhs['npm'],
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('✅ 5 Mahasiswas created. Password: password123');
    }
}
