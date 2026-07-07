<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['super-admin', 'owner', 'cashier', 'warehouse'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $superAdminRole = Role::findByName('super-admin', 'web');
        $permissions = Permission::pluck('name');

        if ($superAdminRole && $permissions->isNotEmpty()) {
            $superAdminRole->syncPermissions($permissions);
        }
    }
}
