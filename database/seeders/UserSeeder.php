<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // User Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@voting.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
            'class' => null,
            'nis' => null,
        ]);

        // User Biasa
        User::create([
            'name' => 'User Demo',
            'email' => 'user@voting.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'status' => 'active',
            'class' => 'XII IPA 1',
            'nis' => '123456',
        ]);

        $this->command->info('Default users created successfully!');
    }
}                               