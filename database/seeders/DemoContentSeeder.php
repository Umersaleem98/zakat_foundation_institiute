<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\StudentStory;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Add sample content without changing existing records or creating login accounts. */
class DemoContentSeeder extends Seeder
{
    public static function records(): array
    {
        $teams = [];
        foreach ([
            ['Sample Leader: Noor Ahmed', 'management', 'Academic Programs Lead', 'Curriculum planning and learner support', 'NA'],
            ['Sample Leader: Samir Khan', 'management', 'Community Engagement Lead', 'Partnership coordination and community events', 'SK'],
            ['Sample Leader: Maya Ali', 'management', 'Student Services Lead', 'Admissions enquiries and student experience', 'MA'],
            ['Sample Faculty: Sara Malik', 'faculty', 'Humanitarian Leadership Lecturer', 'Ethical leadership and reflective practice', 'SM'],
            ['Sample Faculty: Adam Rahman', 'faculty', 'Philanthropy Studies Lecturer', 'Community participation and responsible giving', 'AR'],
            ['Sample Faculty: Lina Hassan', 'faculty', 'Research Methods Lecturer', 'Evidence, inquiry, and applied research', 'LH'],
            ['Sample Faculty: Omar Yusuf', 'faculty', 'Professional Practice Lecturer', 'Collaboration, communication, and program delivery', 'OY'],
        ] as $i => [$name, $category, $designation, $focus, $initials]) {
            $teams[] = [
                'name' => $name, 'category' => $category, 'designation' => $designation,
                'bio' => 'Demonstration profile. This fictional person illustrates the '.$category.' section. Focus areas: '.$focus.'. Replace this sample with an approved profile before using the website as an official institute resource.',
                'image' => 'demo-'.strtolower($initials).'.svg',
                'display_order' => 500 + $i, 'is_active' => true,
            ];
        }

        $alumni = [];
        foreach ([
            ['Amina', 'Humanitarian Leadership', 'Graduate Certificate', 'Lahore, Pakistan', 'Planning a community learning project', 'AM'],
            ['Daniel', 'Humanitarian Studies', 'Master of Arts', 'Nairobi, Kenya', 'Connecting research with practice', 'DA'],
            ['Leila', 'Professional Leadership', 'Professional Doctorate', 'Istanbul, Türkiye', 'Asking better questions about leadership', 'LE'],
            ['Yusuf', 'Muslim Philanthropy', 'Fellowship', 'Chicago, United States', 'Learning through collaboration', 'YU'],
            ['Hana', 'Humanitarian Leadership', 'Graduate Certificate', 'London, United Kingdom', 'Building confidence in ethical decision making', 'HA'],
            ['Imran', 'Humanitarian Studies', 'Master of Arts', 'Toronto, Canada', 'Bringing different perspectives together', 'IM'],
        ] as $i => [$name, $department, $program, $location, $title, $initials]) {
            $alumni[] = [
                'name' => 'Sample Alumni: '.$name, 'slug' => 'demo-alumni-'.strtolower($name),
                'image' => 'demo-'.strtolower($initials).'.svg', 'program' => $program,
                'department' => $department, 'graduation_year' => 2025, 'location' => $location,
                'job_title' => 'Sample community practitioner', 'company' => 'Demonstration organization',
                'story_title' => $title,
                'short_description' => 'A fictional alumni example showing how learning can support thoughtful professional practice.',
                'story' => 'Demonstration story: '.$name.' is a fictional learner. This sample illustrates an alumni profile, including a program, location, reflection, and professional interests. The learning journey focuses on applying knowledge, listening to different perspectives, and reflecting on ethical responsibilities. Replace it with an approved alumni account before presenting it as a real testimonial.',
                'quote' => 'Sample reflection: learning begins with listening and grows through practice.',
                'is_featured' => false, 'is_active' => true, 'sort_order' => 500 + $i,
                'published_at' => '2026-01-01 00:00:00',
            ];
        }

        $stories = [];
        foreach ([
            ['Sara', 'Finding a voice through collaborative learning', 'Graduate Certificate', 'SM'],
            ['Adam', 'Connecting classroom questions with community needs', 'Master of Arts', 'AR'],
            ['Lina', 'Learning to lead with evidence and empathy', 'Professional Doctorate', 'LH'],
        ] as $i => [$name, $title, $program, $initials]) {
            $stories[] = [
                'name' => 'Sample Student: '.$name, 'slug' => 'demo-student-'.strtolower($name),
                'program' => $program, 'department' => 'Humanitarian Leadership',
                'graduation_year' => 2025, 'story_title' => $title,
                'short_description' => 'Demonstration content: a fictional student reflection used to show the story section.',
                'story' => 'This is a demonstration story, not a real testimonial. '.$name.' is a fictional learner exploring how education can inform compassionate action. This sample describes discussion, research, and practical reflection without claiming real achievements or outcomes. Replace it with a verified, approved story when preparing the official website.',
                'quote' => 'Sample reflection: thoughtful questions help us connect knowledge with purpose.',
                'media_type' => 'image', 'image' => 'demo-'.strtolower($initials).'.svg',
                'is_featured' => false, 'is_active' => true, 'sort_order' => 500 + $i,
                'published_at' => '2026-01-01 00:00:00',
            ];
        }

        return ['teams' => $teams, 'alumni' => $alumni, 'student_stories' => $stories];
    }

    public function run(): void
    {
        DB::transaction(function () {
            foreach (self::records() as $table => $records) {
                $model = ['teams' => Team::class, 'alumni' => Alumni::class, 'student_stories' => StudentStory::class][$table];
                foreach ($records as $record) {
                    $identity = $table === 'teams'
                        ? ['name' => $record['name'], 'category' => $record['category']]
                        : ['slug' => $record['slug']];
                    $model::firstOrCreate($identity, $record);
                }
            }
        });
    }
}
