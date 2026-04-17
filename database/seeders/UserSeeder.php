<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 🔷 Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@ims.com',
            'role' => 'admin',
            'password' => Hash::make('123456'),
        ]);

        // 🔷 Staff User
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@ims.com',
            'role' => 'staff',
            'password' => Hash::make('123456'),
        ]);
    }
}