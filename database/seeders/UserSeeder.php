<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'role' => 'superadmin'
            ],
            [
                'name' => 'Manager Toko',
                'email' => 'manager@gmail.com',
                'role' => 'manager'
            ],
            [
                'name' => 'Volunteer 1',
                'email' => 'volunteer@gmail.com',
                'role' => 'volunteer'
            ],
            [
                'name' => 'Budi Adopter',
                'email' => 'budi@gmail.com',
                'role' => 'adopter'
            ],
        ];

        foreach ($users as $u) {
            $user = User::create([
                'name' => $u['name'],
                'email' => $u['email'],
                'password' => Hash::make('password123'),
            ]);
            $user->assignRole($u['role']);
        }
    }
}