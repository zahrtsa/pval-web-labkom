<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lab;

class LabSeeder extends Seeder
{
    public function run(): void
    {
        $labs = [
            ['kode_lab' => 'LAB01', 'nama_lab' => 'Lab Komputer 1', 'lokasi' => 'Gedung A Lt.2'],
            ['kode_lab' => 'LAB02', 'nama_lab' => 'Lab Komputer 2', 'lokasi' => 'Gedung A Lt.3'],
            ['kode_lab' => 'LAB03', 'nama_lab' => 'Lab Multimedia', 'lokasi' => 'Gedung B Lt.1'],
        ];

        foreach ($labs as $lab) {
            Lab::create($lab);
        }

        $this->command->info('✅ 3 Labs created.');
    }
}
