<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Pemilihan OSIS', 'color' => '#3498db'],
            ['name' => 'Pemilihan Ketua', 'color' => '#e74c3c'],
            ['name' => 'Survei Umum', 'color' => '#2ecc71'],
            ['name' => 'Pemilihan Sekolah', 'color' => '#f39c12'],
            ['name' => 'Polling Cepat', 'color' => '#9b59b6'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}