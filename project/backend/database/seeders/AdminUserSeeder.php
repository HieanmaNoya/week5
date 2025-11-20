<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'surname' => 'Library',
            'email' => 'admin@library.ru',
            'password' => Hash::make('Admin123'),
            'role' => 'admin',
            'is_blocked' => false,
        ]);

        User::create([
            'name' => 'TestUser',
            'surname' => 'Library',
            'email' => 'user@library.ru',
            'password' => Hash::make('password'),
            'role' => 'reader',
            'is_blocked' => false,
        ]);
    }
}
