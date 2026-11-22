<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Tetap (Lynelle)
        User::updateOrCreate(
            ['email' => 'louis@admin.com'],
            [
                'name' => 'Louis',
                'password' => Hash::make('12345'),
                'role' => 'admin',
            ]
        );

        // 2. Akun User Tetap (Jolene)
        User::updateOrCreate(
            ['email' => 'louis@user.com'],
            [
                'name' => 'Louis',
                'password' => Hash::make('12345'),
                'role' => 'user',
            ]
        );

        // 3. Panggil seeder menu kantin
        $this->call([
            MenuSeeder::class,
        ]);
    }
}