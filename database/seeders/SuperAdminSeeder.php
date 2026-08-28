<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SUPER_ADMIN_PASSWORD');

        if (! $password || mb_strlen($password) < 12) {
            throw new \RuntimeException(
                'SUPER_ADMIN_PASSWORD must contain at least 12 characters.'
            );
        }

        $user = User::firstOrNew([
            'email' => env(
                'SUPER_ADMIN_EMAIL',
                'admin@gmail.com'
            ),
        ]);

        $user->name = env(
            'SUPER_ADMIN_NAME',
            'Super Admin'
        );

        $user->password = Hash::make($password);
        $user->user_type = UserType::SUPER_ADMIN;
        $user->email_verified_at = now();

        $user->save();
    }
}