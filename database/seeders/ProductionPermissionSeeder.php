<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\PermissionGroup;

class ProductionPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // =============================
        // CREATE PERMISSION GROUPS
        // =============================

        $groups = [
            'User Management',
            'Role Management',
            'Content Management',
            'Subscription Management',
            'Payment Management',
            'Analytics',
            'Settings',
            'System'
        ];

        foreach ($groups as $groupName) {
            PermissionGroup::create([
                'name' => $groupName,
                'slug' => strtolower(str_replace(' ', '-', $groupName))
            ]);
        }

        // =============================
        // MODULES
        // =============================

        $modules = [
            'users',
            'roles',
            'contents',
            'subscriptions',
            'payments',
            'analytics',
            'settings'
        ];

        $actions = ['view', 'create', 'update', 'delete'];

        foreach ($modules as $module) {

            $group = PermissionGroup::where('slug', $module . '-management')->first();

            foreach ($actions as $action) {

                Permission::create([
                    'name' => $module . '.' . $action,
                    'group_id' => $group?->id,
                ]);
            }
        }

        // =============================
        // CREATE ROLES
        // =============================

        $superadmin = Role::create([
            'name' => 'superadmin'
        ]);

        $admin = Role::create([
            'name' => 'admin'
        ]);

        $editor = Role::create([
            'name' => 'editor'
        ]);

        // =============================
        // ASSIGN PERMISSIONS
        // =============================

        // Superadmin → all permissions
        $superadmin->givePermissionTo(Permission::all());

        // Admin → everything except system delete
        $admin->givePermissionTo(
            Permission::where('name', '!=', 'system.delete')->get()
        );

        // Editor → content only
        $editor->givePermissionTo([
            'contents.view',
            'contents.create',
            'contents.update'
        ]);
    }
}
