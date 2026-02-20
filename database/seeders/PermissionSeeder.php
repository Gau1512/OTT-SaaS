<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermissionGroup;
use App\Models\Permission;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [

            'Users' => [
                'users.view',
                'users.create',
                'users.update',
                'users.delete',
            ],

            'Roles' => [
                'roles.view',
                'roles.create',
                'roles.update',
                'roles.delete',
            ],

            'Content' => [
                'content.view',
                'content.create',
                'content.update',
                'content.delete',
                'content.publish',
            ],

            'Subscriptions' => [
                'subscriptions.view',
                'subscriptions.create',
                'subscriptions.update',
                'subscriptions.cancel',
            ],

            'Payments' => [
                'payments.view',
                'payments.refund',
            ],

            'Analytics' => [
                'analytics.view',
                'analytics.export',
            ],

            'Settings' => [
                'settings.view',
                'settings.update',
            ],

            'System' => [
                'system.delete',
                'system.full',
            ],

        ];

        foreach ($modules as $groupName => $permissions) {

      $group = PermissionGroup::updateOrCreate(
    ['slug' => Str::slug($groupName)],
    ['name' => $groupName]
);

            foreach ($permissions as $permissionSlug) {
                Permission::updateOrCreate(
    ['slug' => $permissionSlug],
    [
        'group_id' => $group->id,
        'key_name' => ucfirst(str_replace('.', ' ', $permissionSlug)),
    ]
);
            }
        }
    }
}
