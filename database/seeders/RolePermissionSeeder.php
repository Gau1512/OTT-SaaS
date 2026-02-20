<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = Role::where('name', 'superadmin')->first();
        $subsuperadmin = Role::where('name', 'subsuperadmin')->first();
        $admin = Role::where('name', 'admin')->first();

        $allPermissions = Permission::all();

        // ✅ Superadmin gets everything
        $superadmin->permissions()->sync($allPermissions->pluck('id'));

        // ✅ Subsuperadmin gets everything except system.delete
        $subPermissions = Permission::where('slug', '!=', 'system.delete')->get();
        $subsuperadmin->permissions()->sync($subPermissions->pluck('id'));

        // ✅ Admin limited permissions
        $adminPermissions = Permission::whereNotIn('slug', [
            'system.delete',
            'system.full',
            'roles.delete'
        ])->get();

        $admin->permissions()->sync($adminPermissions->pluck('id'));
    }
}

