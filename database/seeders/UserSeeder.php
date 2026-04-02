<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Role
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $itRole = Role::firstOrCreate(['name' => 'IT Support']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        // Permission (optional)
        Permission::firstOrCreate(['name' => 'create ticket']);
        Permission::firstOrCreate(['name' => 'assign ticket']);
        Permission::firstOrCreate(['name' => 'close ticket']);

        // User Admin
        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'sgm.itcentre@gmail.com'],
            [
                'name' => 'Admin IT',
                'password' => bcrypt('admin123'),
            ]
        );
        $admin->assignRole($adminRole);

        // IT Support
        $it = \App\Models\User::firstOrCreate(
            ['email' => 'it@mail.com'],
            [
                'name' => 'IT Support',
                'password' => bcrypt('password'),
            ]
        );
        $it->assignRole($itRole);

        // User biasa
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'user@mail.com'],
            [
                'name' => 'User Biasa',
                'password' => bcrypt('password'),
            ]
        );
        $user->assignRole($userRole);
    }
}
