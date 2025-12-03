<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminUsers = [
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@voting.com',
                'password' => 'superadmin123',
                'role' => 'admin'
            ],
            [
                'name' => 'Admin Sekolah',
                'email' => 'admin@voting.com', 
                'password' => 'admin123',
                'role' => 'admin'
            ]
        ];

        foreach ($adminUsers as $admin) {
            $user = User::where('email', $admin['email'])->first();
            
            if ($user) {
                $user->update([
                    'password' => Hash::make($admin['password']),
                    'role' => $admin['role'],
                    'status' => 'active'
                ]);
                $this->command->info("Updated admin: {$admin['email']}");
            } else {
                User::create([
                    'name' => $admin['name'],
                    'email' => $admin['email'],
                    'password' => Hash::make($admin['password']),
                    'role' => $admin['role'],
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]);
                $this->command->info("Created admin: {$admin['email']}");
            }
        }
    }
}