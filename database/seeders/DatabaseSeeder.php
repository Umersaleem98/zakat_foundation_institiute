<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\AlumniSeeder;
use Database\Seeders\StudentStorySeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RoleUserSeeder::class,
            TeamSeeder::class,
            AlumniSeeder::class,
             StudentStorySeeder::class,
        ]);
    }
}
