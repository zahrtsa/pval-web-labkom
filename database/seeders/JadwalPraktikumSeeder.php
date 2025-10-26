<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalPraktikumSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jadwal_praktikums')->insert([
            [
                'lab_id' => 1,
                'mata_kuliah' => 'Pemrograman Berbasis Web',
                'kelas' => 'A',
                'dosen' => 'Dr. Syaiful Sudiro, M.Kom',
                'tanggal' => now()->toDateString(),
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lab_id' => 1,
                'mata_kuliah' => 'Pemrograman Berbasis Web',
                'kelas' => 'B',
                'dosen' => 'Dr. Syaiful Sudiro, M.Kom',
                'tanggal' => now()->toDateString(),
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '12:00:00',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
