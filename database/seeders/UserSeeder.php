<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@artisansweets.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '09123456789',
            'address' => 'Admin Address, Manila'
        ]);

        // Staff User
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@artisansweets.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'phone' => '09123456788',
            'address' => 'Staff Address, Manila'
        ]);

        // Customer User
        User::create([
            'name' => 'Customer User',
            'email' => 'customer@artisansweets.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '09123456787',
            'address' => 'Customer Address, Manila'
        ]);

        $this->command->info('Users created successfully!');
    }
}