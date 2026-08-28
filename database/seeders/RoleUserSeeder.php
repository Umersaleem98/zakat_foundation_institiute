<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'password' => '12345678',
                'user_type' => UserType::SUPER_ADMIN,
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@gmail.com',
                'password' => '12345678',
                'user_type' => UserType::ADMIN,
            ],
            [
                'name' => 'Normal User',
                'email' => 'user@gmail.com',
                'password' => '12345678',
                'user_type' => UserType::USER,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew([
                'email' => $account['email'],
            ]);

            $user->name = $account['name'];
            $user->email = $account['email'];
            $user->password = Hash::make(
                $account['password']
            );
            $user->user_type = $account['user_type'];
            $user->email_verified_at = now();

            $user->save();
        }
    }
}