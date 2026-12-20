<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // User
            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            // Ticket
            'tickets.view',
            'tickets.create',
            'tickets.assign',
            'tickets.resolve',
            'tickets.close',
            'tickets.update',
            'tickets.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(
                ['name' => $permission]
            );
        }
    }
}
