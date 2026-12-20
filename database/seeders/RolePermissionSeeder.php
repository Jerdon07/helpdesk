<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $rolePermissions = [
            'administrator' => [
                'users.view',
                
                'tickets.view',
                'tickets.assign',
            ],

            'agent' => [
                'users.view',

                'tickets.view',
                'tickets.resolve',
                'tickets.message',
            ],

            'customer' => [
                'users.view',

                'tickets.view',
                'tickets.create',
                'tickets.update',
                'tickets.close',
                'tickets.delete',
                'tickets.message',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->firstOrFail();

            $permissionIds = Permission::whereIn('name', $permissions)
                ->pluck('id');

            $role->permissions()->sync($permissionIds);
        }
    }
}
