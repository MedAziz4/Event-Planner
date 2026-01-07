<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AeAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'aziz admin',
            'email' => 'aziz@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);


        // Créer quelques utilisateurs de test
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}