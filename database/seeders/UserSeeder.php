<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@jobfinder.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Pelamar',
            'email' => 'pelamar@jobfinder.com',
            'password' => Hash::make('pelamar123'),
            'role' => 'pelamar'
        ]);
    }
}
