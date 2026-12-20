<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(10)->create();

        $users = [
            ['name' => 'Administrator', 'email' => 'admin@gmail.com', 'roles' => ['administrator']],
            ['name' => 'Agent', 'email' => 'agent@gmail.com', 'roles' => ['agent']],
            ['name' => 'Customer', 'email' => 'customer@gmail.com', 'roles' => ['agent']],
        ];

        foreach ($users as $userData) {
            $user = User::factory()->create([
                'name' => $userData['name'],
                'email' => $userData['email'],
            ]);

            $user->roles()->sync(
                Role::whereIn('name', $userData['roles'])->pluck('id')
            );
        }
    }
}
