<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            [
                'id' => 1,
                'name' => 'ADMIN',
            ],
        ] as $row) {
            $role = Role::create($row);
            $permissions = Permission::pluck('id')->all();
            $role->syncPermissions($permissions);
        }
    }
}
