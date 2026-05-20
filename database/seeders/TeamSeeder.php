<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Team::create([

            'name' => 'Dr. Ahmad Ali',
            'designation' => 'Professor',
            'description' => 'Experienced faculty member specializing in Computer Science and Artificial Intelligence.',
            'email' => 'ahmad@example.com',
            'phone' => '03001234567',
            'linkedin' => 'https://linkedin.com/in/ahmad',
            'profile_photo' => 'default.jpg',
            'status' => 'faculty',

        ]);


        Team::create([

            'name' => 'Sara Khan',
            'designation' => 'Department Coordinator',
            'description' => 'Responsible for managing departmental operations and student coordination.',
            'email' => 'sara@example.com',
            'phone' => '03111234567',
            'linkedin' => 'https://linkedin.com/in/sara',
            'profile_photo' => 'default.jpg',
            'status' => 'management',

        ]);


        Team::create([

            'name' => 'Dr. Bilal Ahmed',
            'designation' => 'Associate Professor',
            'description' => 'Researcher and lecturer in Software Engineering and Web Technologies.',
            'email' => 'bilal@example.com',
            'phone' => '03211234567',
            'linkedin' => 'https://linkedin.com/in/bilal',
            'profile_photo' => 'default.jpg',
            'status' => 'faculty',

        ]);
    }
}
