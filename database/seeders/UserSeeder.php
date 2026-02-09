<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        //Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        //Adopter
        User::create([
            'name' => 'Budi Suka Kucing',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('budi123'),
            'role' => 'adopter',
        ]);
    }
}