<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PollSeeder extends Seeder
{
    public function run()
    {
        $admin = \App\Models\User::where('role', 'admin')->first();

        if (!$admin) {
            return; // Skip jika admin tidak ada
        }

        // Cek apakah polling sudah ada
        $pollExists = \App\Models\Poll::where('title', 'Pemilihan Ketua OSIS 2025-2026')->exists();
        
        if (!$pollExists) {
            // Polling aktif
            $poll1 = \App\Models\Poll::create([
                'title' => 'Pemilihan Ketua OSIS 2025-2026',
                'description' => 'Pemilihan ketua OSIS periode 2025-2026 untuk seluruh siswa',
                'start_date' => Carbon::now()->subDays(2),
                'end_date' => Carbon::now()->addDays(5),
                'status' => 'active',
                'created_by' => $admin->id,
            ]);

            $poll1Options = [
                ['option_text' => 'Andi Pratama', 'category' => 'Kandidat'],
                ['option_text' => 'Siti Rahmawati', 'category' => 'Kandidat'],
                ['option_text' => 'Budi Santoso', 'category' => 'Kandidat'],
            ];

            foreach ($poll1Options as $option) {
                \App\Models\PollOption::create(array_merge($option, ['poll_id' => $poll1->id]));
            }
        }

        $poll2Exists = \App\Models\Poll::where('title', 'Survei Fasilitas Sekolah')->exists();
        
        if (!$poll2Exists) {
            // Polling aktif lainnya
            $poll2 = \App\Models\Poll::create([
                'title' => 'Survei Fasilitas Sekolah',
                'description' => 'Pendapat tentang fasilitas sekolah yang perlu diperbaiki',
                'start_date' => Carbon::now()->subDays(1),
                'end_date' => Carbon::now()->addDays(7),
                'status' => 'active',
                'created_by' => $admin->id,
            ]);

            $poll2Options = [
                ['option_text' => 'Perpustakaan', 'category' => 'Fasilitas'],
                ['option_text' => 'Laboratorium', 'category' => 'Fasilitas'],
                ['option_text' => 'Kantin', 'category' => 'Fasilitas'],
                ['option_text' => 'Lapangan Olahraga', 'category' => 'Fasilitas'],
            ];

            foreach ($poll2Options as $option) {
                \App\Models\PollOption::create(array_merge($option, ['poll_id' => $poll2->id]));
            }
        }

        $poll3Exists = \App\Models\Poll::where('title', 'Pemilihan Warna Seragam')->exists();
        
        if (!$poll3Exists) {
            // Polling selesai
            $poll3 = \App\Models\Poll::create([
                'title' => 'Pemilihan Warna Seragam',
                'description' => 'Pemilihan warna seragam baru untuk tahun ajaran depan',
                'start_date' => Carbon::now()->subDays(10),
                'end_date' => Carbon::now()->subDays(3),
                'status' => 'completed',
                'created_by' => $admin->id,
            ]);

            $poll3Options = [
                ['option_text' => 'Biru Navy', 'category' => 'Warna'],
                ['option_text' => 'Merah Maroon', 'category' => 'Warna'],
                ['option_text' => 'Hijau Army', 'category' => 'Warna'],
            ];

            foreach ($poll3Options as $option) {
                \App\Models\PollOption::create(array_merge($option, ['poll_id' => $poll3->id]));
            }
        }
    }
}