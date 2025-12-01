<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user (as documented in README)
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }

        // Create additional admin user with RBTV domain
        if (!User::where('email', 'admin@rbtv.com')->exists()) {
            User::create([
                'name' => 'Admin RBTV',
                'email' => 'admin@rbtv.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }

        // Create editor user
        if (!User::where('email', 'editor@rbtv.com')->exists()) {
            User::create([
                'name' => 'Editor',
                'email' => 'editor@rbtv.com',
                'password' => Hash::make('editor123'),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]);
        }
    }
}
