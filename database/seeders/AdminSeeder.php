<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminExists = User::where('email', 'admin@labsync.com')->exists();

        if (!$adminExists) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@labsync.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'npm' => null,
                'email_verified_at' => now(),
            ]);

            $this->command->info('✅ Admin: admin@labsync.com / admin123');
        }
    }
}
