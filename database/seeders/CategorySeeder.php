<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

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
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']]
            );
        }
    }
}
