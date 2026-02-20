<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached roles/permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | DEFINE MODULES
        |--------------------------------------------------------------------------
        */

        $modules = [
            'users',
            'roles',
            'content',
            'subscriptions',
            'payments',
            'analytics',
            'settings'
        ];

        /*
        |--------------------------------------------------------------------------
        | CREATE PERMISSIONS (CRUD Pattern)
        |--------------------------------------------------------------------------
        */

        foreach ($modules as $module) {
            Permission::firstOrCreate(['name' => "$module.view"]);
            Permission::firstOrCreate(['name' => "$module.create"]);
            Permission::firstOrCreate(['name' => "$module.update"]);
            Permission::firstOrCreate(['name' => "$module.delete"]);
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE ROLES
        |--------------------------------------------------------------------------
        */

        $superAdmin = Role::firstOrCreate(['name' => 'superadmin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $publisher  = Role::firstOrCreate(['name' => 'publisher']);
        $editor     = Role::firstOrCreate(['name' => 'editor']);

        /*
        |--------------------------------------------------------------------------
        | ASSIGN PERMISSIONS
        |--------------------------------------------------------------------------
        */

        // Superadmin → All Permissions
        $superAdmin->syncPermissions(Permission::all());

        // Admin → Everything except roles.delete (example restriction)
        $admin->syncPermissions(
            Permission::where('name', '!=', 'roles.delete')->get()
        );

        // Publisher → Content + Analytics
        $publisher->syncPermissions([
            'content.view',
            'content.create',
            'content.update',
            'analytics.view',
        ]);

        // Editor → Limited Content Access
        $editor->syncPermissions([
            'content.view',
            'content.update',
        ]);
    }
}
