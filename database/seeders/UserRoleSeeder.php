<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleIdByName = Role::query()->pluck('id', 'name')->all();

        User::query()->select(['id', 'role'])->chunkById(100, function ($users) use ($roleIdByName): void {
            foreach ($users as $user) {
                if (!isset($roleIdByName[$user->role])) {
                    continue;
                }

                $user->roles()->syncWithoutDetaching([$roleIdByName[$user->role]]);
            }
        });
    }
}
