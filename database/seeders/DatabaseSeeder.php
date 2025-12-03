<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Cek apakah admin sudah ada
        User::updateOrCreate(
            ['email' => 'admin@voting.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Data User/Siswa - hanya buat jika belum ada
        $users = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@student.sch.id',
                'password' => Hash::make('student123'),
                'role' => 'user',
                'status' => 'active',
                'class' => 'XII IPA 1',
                'nis' => '2023001',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@student.sch.id',
                'password' => Hash::make('student123'),
                'role' => 'user',
                'status' => 'active',
                'class' => 'XII IPA 2',
                'nis' => '2023002',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@student.sch.id',
                'password' => Hash::make('student123'),
                'role' => 'user',
                'status' => 'active',
                'class' => 'XII IPS 1',
                'nis' => '2023003',
            ],
            [
                'name' => 'Maya Sari',
                'email' => 'maya.sari@student.sch.id',
                'password' => Hash::make('student123'),
                'role' => 'user',
                'status' => 'inactive',
                'class' => 'XI IPA 1',
                'nis' => '2023004',
            ],
            [
                'name' => 'Rizki Pratama',
                'email' => 'rizki.pratama@student.sch.id',
                'password' => Hash::make('student123'),
                'role' => 'user',
                'status' => 'active',
                'class' => 'XI IPS 2',
                'nis' => '2023005',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(['email' => $userData['email']], $userData);
        }

        $this->call(PollSeeder::class);
    }
}