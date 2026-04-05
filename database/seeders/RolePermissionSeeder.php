<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Support\Permissions;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'admin' => [
                'label' => 'Administrator',
                'permissions' => Permissions::all(),
            ],
            'editor' => [
                'label' => 'Editor',
                'permissions' => [
                    Permissions::ARTICLE_VIEW_ANY,
                    Permissions::ARTICLE_VIEW_OWN,
                    Permissions::ARTICLE_CREATE,
                    Permissions::ARTICLE_UPDATE_ANY,
                    Permissions::ARTICLE_UPDATE_OWN,
                    Permissions::ARTICLE_SUBMIT,
                    Permissions::ARTICLE_REVIEW,
                    Permissions::ARTICLE_APPROVE,
                    Permissions::ARTICLE_PUBLISH,
                    Permissions::ARTICLE_ARCHIVE,
                    Permissions::CATEGORY_MANAGE,
                    Permissions::TAG_MANAGE,
                    Permissions::AD_MANAGE,
                    Permissions::AUDIT_VIEW,
                    Permissions::WORKFLOW_MANAGE,
                ],
            ],
            'writer' => [
                'label' => 'Writer',
                'permissions' => [
                    Permissions::ARTICLE_VIEW_OWN,
                    Permissions::ARTICLE_CREATE,
                    Permissions::ARTICLE_UPDATE_OWN,
                    Permissions::ARTICLE_SUBMIT,
                ],
            ],
            'user' => [
                'label' => 'User',
                'permissions' => [
                    Permissions::ARTICLE_VIEW_ANY,
                ],
            ],
        ];

        foreach (Permissions::all() as $permissionName) {
            Permission::query()->updateOrCreate(
                ['name' => $permissionName],
                [
                    'label' => str($permissionName)->replace('.', ' ')->headline(),
                    'group' => str($permissionName)->before('.')->toString(),
                ]
            );
        }

        foreach ($roles as $roleName => $roleConfig) {
            $role = Role::query()->updateOrCreate(
                ['name' => $roleName],
                ['label' => $roleConfig['label']]
            );

            $permissionIds = Permission::query()
                ->whereIn('name', $roleConfig['permissions'])
                ->pluck('id')
                ->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}
