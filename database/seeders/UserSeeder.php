<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'super-admin',
        ]);

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Guest User',
            'email' => 'guest@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'guest',
        ]);

        User::create([
            'name' => 'Beneficiary User',
            'email' => 'beneficiary@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'beneficiary',
        ]);
    }
}
