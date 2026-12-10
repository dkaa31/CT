<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun admin default
        User::updateOrCreate(
            ['email' => 'admin@restudy.id'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'nim' => null,
                'semester' => null,
                'email' => 'admin@restudy.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $this->command->info('Akun admin dibuat: admin@restudy.id (username: admin) / admin123');
    }
}
