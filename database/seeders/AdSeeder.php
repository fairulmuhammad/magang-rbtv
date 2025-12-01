<?php

namespace Database\Seeders;

use App\Models\Ad;
use Illuminate\Database\Seeder;

class AdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample ads for testing
        Ad::create([
            'title' => 'Header Ad Sample',
            'image_url' => 'https://via.placeholder.com/728x90/4F46E5/FFFFFF?text=Header+Ad',
            'link_url' => 'https://example.com',
            'position' => 'header',
            'status' => 'active',
        ]);

        Ad::create([
            'title' => 'Sidebar Ad Sample',
            'image_url' => 'https://via.placeholder.com/300x250/10B981/FFFFFF?text=Sidebar+Ad',
            'link_url' => 'https://example.com',
            'position' => 'sidebar',
            'status' => 'active',
        ]);

        Ad::create([
            'title' => 'Footer Ad Sample',
            'image_url' => 'https://via.placeholder.com/728x90/EF4444/FFFFFF?text=Footer+Ad',
            'link_url' => 'https://example.com',
            'position' => 'footer',
            'status' => 'active',
        ]);

        Ad::create([
            'title' => 'Content Ad Sample',
            'image_url' => 'https://via.placeholder.com/600x300/F59E0B/FFFFFF?text=Content+Ad',
            'link_url' => 'https://example.com',
            'position' => 'inline_content',
            'status' => 'active',
        ]);
    }
}
