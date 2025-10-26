<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lab;
use App\Models\Komputer;

class KomputerSeeder extends Seeder
{
    public function run(): void
    {
        $labs = Lab::all();

        if ($labs->isEmpty()) {
            $this->command->warn('⚠️  No labs found.');
            return;
        }

        $total = 0;
        foreach ($labs as $lab) {
            for ($i = 1; $i <= 20; $i++) {
                Komputer::create([
                    'lab_id' => $lab->id,
                    'nomor_komputer' => 'PC-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'status' => 'aktif',
                ]);
                $total++;
            }
        }

        $this->command->info("✅ {$total} Komputers created.");
    }
}
