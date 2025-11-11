<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Politik', 'slug' => 'politik'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
            ['name' => 'Teknologi', 'slug' => 'teknologi'],
            ['name' => 'Budaya', 'slug' => 'budaya'],
            ['name' => 'Ekonomi', 'slug' => 'ekonomi'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
