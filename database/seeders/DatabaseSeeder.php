<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo content is additive and never creates accounts or changes passwords.
        if (config('site.demo')) {
            $this->call(DemoContentSeeder::class);
        }
    }
}
