<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);

        Role::firstOrCreate([
            'name' => 'User',
            'guard_name' => 'web'
        ]);

        // Create Admin Account
        $admin = User::firstOrCreate(
            ['email' => 'admin@yummlog.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@12345')
            ]
        );
        $admin->assignRole('Admin');

        // Create Normal User Account
        $user = User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User',
                'password' => Hash::make('12345678')
            ]
        );
        $user->assignRole('User');
    }
}
