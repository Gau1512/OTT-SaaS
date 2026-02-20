<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'superadmin',
                'slug' => 'superadmin',
                'level' => 100,
            ],
            [
                'name' => 'subsuperadmin',
                'slug' => 'subsuperadmin',
                'level' => 80,
            ],
            [
                'name' => 'admin',
                'slug' => 'admin',
                'level' => 50,
            ],
            [
                'name' => 'editor',
                'slug' => 'editor',
                'level' => 30,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
