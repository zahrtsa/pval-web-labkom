<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            LabSeeder::class,
            KomputerSeeder::class,
            MahasiswaSeeder::class,
            JadwalPraktikumSeeder::class,
        ]);
    }
}
