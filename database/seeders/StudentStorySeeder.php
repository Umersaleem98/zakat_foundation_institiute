<?php

namespace Database\Seeders;

use App\Models\StudentStory;
use Illuminate\Database\Seeder;

class StudentStorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Student Story 01
        |--------------------------------------------------------------------------
        */

        StudentStory::updateOrCreate(
            [
                'slug' => 'ayesha-khan-community-impact',
            ],
            [
                'name' => 'Ayesha Khan',

                'email' => 'ayesha.khan@example.com',

                'program' => 'Graduate Certificate Program',

                'department' => 'Zakat & Philanthropy Studies',

                'graduation_year' => 2025,

                'job_title' => 'Program Coordinator',

                'company' => 'Community Development Foundation',

                'location' => 'Chicago, Illinois',

                'story_title' =>
                    'Turning Knowledge Into Meaningful Community Impact',

                'short_description' =>
                    'Ayesha shares how her experience at ZFI strengthened her confidence, expanded her perspective, and inspired her to contribute more meaningfully to her community.',

                'story' =>
                    'My experience at ZFI gave me a deeper understanding of how education, ethical leadership, and community service can work together. The program encouraged me to think critically about the challenges facing communities and equipped me with practical tools to create meaningful impact. Through engaging discussions, experienced faculty, and collaborative learning, I gained confidence in my ability to contribute professionally and personally.',

                'quote' =>
                    'ZFI helped me connect knowledge with meaningful service.',

                'media_type' => 'image',

                'image' =>
                    'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=900&q=85',

                'video' => null,

                'video_url' => null,

                'social_post_url' => null,

                'professional_url' => null,

                'is_featured' => true,

                'is_active' => true,

                'sort_order' => 1,

                'published_at' => now()->subDays(30),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Student Story 02
        |--------------------------------------------------------------------------
        */

        StudentStory::updateOrCreate(
            [
                'slug' => 'omar-siddiqui-purpose-driven-leadership',
            ],
            [
                'name' => 'Omar Siddiqui',

                'email' => 'omar.siddiqui@example.com',

                'program' => 'Professional Development Program',

                'department' => 'Professional Education',

                'graduation_year' => 2025,

                'job_title' => 'Project Manager',

                'company' => 'Social Impact Network',

                'location' => 'Houston, Texas',

                'story_title' =>
                    'Developing Skills for Purpose-Driven Leadership',

                'short_description' =>
                    'Omar reflects on the practical learning, mentorship, and professional development opportunities that helped shape his leadership journey.',

                'story' =>
                    'The Professional Development Program provided an excellent balance between academic learning and practical application. I learned how to communicate more effectively, manage responsibilities, and approach leadership with a stronger sense of purpose. The instructors encouraged us to connect professional excellence with ethical responsibility.',

                'quote' =>
                    'Leadership becomes meaningful when professional excellence is connected with purpose.',

                'media_type' => 'image',

                'image' =>
                    'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=85',

                'video' => null,

                'video_url' => null,

                'social_post_url' => null,

                'professional_url' => null,

                'is_featured' => false,

                'is_active' => true,

                'sort_order' => 2,

                'published_at' => now()->subDays(25),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Student Story 03
        |--------------------------------------------------------------------------
        */

        StudentStory::updateOrCreate(
            [
                'slug' => 'fatima-rahman-transformative-learning',
            ],
            [
                'name' => 'Fatima Rahman',

                'email' => 'fatima.rahman@example.com',

                'program' => 'Zakat & Philanthropy Studies',

                'department' => 'Islamic Philanthropy',

                'graduation_year' => 2024,

                'job_title' => 'Research Associate',

                'company' => 'Philanthropy Research Center',

                'location' => 'New York, New York',

                'story_title' =>
                    'Building Confidence Through Transformative Learning',

                'short_description' =>
                    'Fatima describes how engaging classroom experiences and meaningful discussions helped her translate academic learning into practical action.',

                'story' =>
                    'Studying at ZFI helped me understand philanthropy from both an academic and practical perspective. Classroom discussions challenged my assumptions and encouraged me to examine social issues more carefully. I now feel better prepared to contribute to research and community development initiatives.',

                'quote' =>
                    'The learning environment encouraged me to ask better questions and pursue meaningful solutions.',

                'media_type' => 'video',

                'image' =>
                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=900&q=85',

                'video' => null,

                /*
                 * Direct MP4 used for dummy/testing purposes.
                 */
                'video_url' =>
                    'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',

                'social_post_url' => null,

                'professional_url' => null,

                'is_featured' => true,

                'is_active' => true,

                'sort_order' => 3,

                'published_at' => now()->subDays(20),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Student Story 04
        |--------------------------------------------------------------------------
        */

        StudentStory::updateOrCreate(
            [
                'slug' => 'ahmed-malik-new-perspective',
            ],
            [
                'name' => 'Ahmed Malik',

                'email' => 'ahmed.malik@example.com',

                'program' => 'Executive Education',

                'department' => 'Executive Education',

                'graduation_year' => 2025,

                'job_title' => 'Operations Manager',

                'company' => 'Global Relief Initiative',

                'location' => 'Washington, D.C.',

                'story_title' =>
                    'A Learning Experience That Changed My Perspective',

                'short_description' =>
                    'Ahmed highlights the value of interdisciplinary learning and explains how the ZFI experience encouraged him to think differently about service and leadership.',

                'story' =>
                    'The Executive Education experience helped me evaluate leadership from a broader perspective. Instead of focusing only on organizational outcomes, I began thinking more carefully about people, values, and long-term social impact. The program was concise, relevant, and immediately applicable to my work.',

                'quote' =>
                    'ZFI changed the way I think about leadership and responsibility.',

                'media_type' => 'image',

                'image' =>
                    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=900&q=85',

                'video' => null,

                'video_url' => null,

                'social_post_url' => null,

                'professional_url' => null,

                'is_featured' => false,

                'is_active' => true,

                'sort_order' => 4,

                'published_at' => now()->subDays(15),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Student Story 05
        |--------------------------------------------------------------------------
        */

        StudentStory::updateOrCreate(
            [
                'slug' => 'maryam-ali-emerging-professional',
            ],
            [
                'name' => 'Maryam Ali',

                'email' => 'maryam.ali@example.com',

                'program' => 'Talent Development Program',

                'department' => 'Professional Development',

                'graduation_year' => 2026,

                'job_title' => 'Program Associate',

                'company' => 'Education & Development Network',

                'location' => 'Detroit, Michigan',

                'story_title' =>
                    'From Student to Emerging Professional',

                'short_description' =>
                    'Maryam shares her journey of professional growth and how ZFI helped her strengthen the communication, collaboration, and leadership skills needed for her career.',

                'story' =>
                    'The Talent Development Program gave me the opportunity to work on practical skills that are often difficult to develop through traditional academic learning alone. I became more confident in communication, teamwork, and professional decision-making. These skills have already helped me in the workplace.',

                'quote' =>
                    'The program helped me become more confident as both a learner and a professional.',

                'media_type' => 'video',

                'image' =>
                    'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=900&q=85',

                'video' => null,

                'video_url' =>
                    'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',

                'social_post_url' => null,

                'professional_url' => null,

                'is_featured' => false,

                'is_active' => true,

                'sort_order' => 5,

                'published_at' => now()->subDays(10),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Student Story 06
        |--------------------------------------------------------------------------
        */

        StudentStory::updateOrCreate(
            [
                'slug' => 'ibrahim-hassan-real-world-purpose',
            ],
            [
                'name' => 'Ibrahim Hassan',

                'email' => 'ibrahim.hassan@example.com',

                'program' => 'Masterclass Series',

                'department' => 'Professional Education',

                'graduation_year' => 2026,

                'job_title' => 'Community Outreach Officer',

                'company' => 'Civic Engagement Foundation',

                'location' => 'Dallas, Texas',

                'story_title' =>
                    'Connecting Education With Real-World Purpose',

                'short_description' =>
                    'Ibrahim explains how ZFI provided an environment where academic knowledge, professional experience, and social responsibility could come together.',

                'story' =>
                    'The Masterclass Series provided focused learning that was easy to connect with real professional challenges. Each session offered practical insights while also encouraging us to reflect on the larger purpose behind our work. That combination made the learning experience especially valuable.',

                'quote' =>
                    'Education becomes powerful when it connects directly with real-world purpose.',

                'media_type' => 'image',

                'image' =>
                    'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=900&q=85',

                'video' => null,

                'video_url' => null,

                'social_post_url' => null,

                'professional_url' => null,

                'is_featured' => false,

                'is_active' => true,

                'sort_order' => 6,

                'published_at' => now()->subDays(5),
            ]
        );
    }
}