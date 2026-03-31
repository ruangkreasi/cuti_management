<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Budi Waseso',
            'email' => 'admin@it-support.com',
            'nik' => '111111',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // User
        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Ahmad Rizky',
            'email' => 'user@it-support.com',
            'nik' => '222222',
            'role' => 'user',
            'password' => Hash::make('password'),
        ]);
    }
}
