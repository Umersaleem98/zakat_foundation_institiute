<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teamMembers = [

            /*
            |--------------------------------------------------------------------------
            | Management Members
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'Prof. Dr. Ibrahim Ozdemir',
                'slug' => 'prof-dr-ibrahim-ozdemir',
                'category' => 'management',
                'designation' => 'Executive Director',
                'department' => 'Executive Leadership',
                'qualification' => 'PhD in Philosophy',
                'specialization' => 'Environmental Ethics, Islamic Thought, Academic Leadership',
                'experience' => 25,
                'email' => 'ibrahim.ozdemir@zfinstitute.com',
                'phone' => '+92 300 1000001',
                'bio' => 'Prof. Dr. Ibrahim Ozdemir is a distinguished philosopher, author and internationally recognized scholar. His academic work focuses on environmental ethics, Islamic thought, sustainability and intercultural dialogue. He has held several senior academic and leadership positions.',
                'image' => 'Dr.-Ibrahim-Ozdemir.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 1,
                'is_active' => true,
            ],

            [
                'name' => 'Abdullah Erol Aydin',
                'slug' => 'abdullah-erol-aydin',
                'category' => 'management',
                'designation' => 'Advisor to Executive Director',
                'department' => 'Executive Leadership',
                'qualification' => 'Industrial Engineering and Management',
                'specialization' => 'Strategic Planning, Business Development, Humanitarian Initiatives',
                'experience' => 25,
                'email' => 'abdullah.aydin@zfinstitute.com',
                'phone' => '+92 300 1000002',
                'bio' => 'Abdullah Erol Aydin is an experienced leader with expertise in business development, strategic partnerships and humanitarian initiatives. He has managed global expansion projects and large-scale operational programs.',
                'image' => 'Abdullah-Erol-Aydin.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 2,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Aisha Azhar',
                'slug' => 'dr-aisha-azhar',
                'category' => 'management',
                'designation' => 'Dean of Academics',
                'department' => 'Academic Affairs',
                'qualification' => 'PhD in Public Administration',
                'specialization' => 'Governance, Public Administration, Research',
                'experience' => 19,
                'email' => 'aisha.azhar@zfinstitute.com',
                'phone' => '+92 300 1000003',
                'bio' => 'Dr. Aisha Azhar is a Fulbright Scholar and accomplished academic with extensive experience in governance, public administration and research. She has taught and conducted research at several academic institutions.',
                'image' => 'Dr.-Aisha-Azhar.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 3,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Mehnaz Gul',
                'slug' => 'dr-mehnaz-gul',
                'category' => 'management',
                'designation' => 'Director of Graduate Programs',
                'department' => 'Graduate Programs',
                'qualification' => 'PhD in Communication',
                'specialization' => 'Communication, Management, Qualitative Research',
                'experience' => 20,
                'email' => 'mehnaz.gul@zfinstitute.com',
                'phone' => '+92 300 1000004',
                'bio' => 'Dr. Mehnaz Gul is an academic leader with experience in communication, management, qualitative research and academic program leadership. She has contributed to student development and academic program management.',
                'image' => 'Dr.-Mehnaz-Gul.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 4,
                'is_active' => true,
            ],

            [
                'name' => 'Sheraz Tariq',
                'slug' => 'sheraz-tariq',
                'category' => 'management',
                'designation' => 'Director of Admissions and Student Services',
                'department' => 'Admissions and Student Services',
                'qualification' => 'MBA',
                'specialization' => 'Admissions, Financial Aid, Student Services',
                'experience' => 15,
                'email' => 'sheraz.tariq@zfinstitute.com',
                'phone' => '+92 300 1000005',
                'bio' => 'Sheraz Tariq is an experienced leader in admissions, financial aid, student services and institutional policy. He has managed major student-support initiatives and administrative improvement projects.',
                'image' => 'Sheraz-Tariq.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 5,
                'is_active' => true,
            ],

            /*
            |--------------------------------------------------------------------------
            | Faculty Members
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'Dr. Zainab Farhat',
                'slug' => 'dr-zainab-farhat',
                'category' => 'faculty',
                'designation' => 'Assistant Professor',
                'department' => 'Public Policy',
                'qualification' => 'PhD in Public Policy, Law and Governance',
                'specialization' => 'Public Policy, Social Inclusion, Education',
                'experience' => 8,
                'email' => 'zainab.farhat@zfinstitute.com',
                'phone' => '+92 300 2000001',
                'bio' => 'Dr. Zainab Farhat is a public-policy scholar whose research examines Muslim communities, social inclusion and access to education. Her academic interests include public policy, law, governance and educational development.',
                'image' => 'female.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 1,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Malaika Ouacha',
                'slug' => 'dr-malaika-ouacha',
                'category' => 'faculty',
                'designation' => 'Assistant Professor',
                'department' => 'Humanitarian Studies',
                'qualification' => 'PhD',
                'specialization' => 'Humanitarian Studies, Development, Education',
                'experience' => 7,
                'email' => 'malaika.ouacha@zfinstitute.com',
                'phone' => '+92 300 2000002',
                'bio' => 'Dr. Malaika Ouacha contributes to the academic community through teaching, research and student development. Her work focuses on humanitarian studies, education and sustainable development.',
                'image' => 'Dr.-Malaika-Ouacha.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 2,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Ken Chitwood',
                'slug' => 'dr-ken-chitwood',
                'category' => 'faculty',
                'designation' => 'Editorial Team Member, ZFI Journals',
                'department' => 'Religion and Global Studies',
                'qualification' => 'PhD in Religion',
                'specialization' => 'Religion, Global Studies, Interfaith Engagement',
                'experience' => 12,
                'email' => 'ken.chitwood@zfinstitute.com',
                'phone' => '+92 300 2000003',
                'bio' => 'Dr. Ken Chitwood is a scholar, journalist and researcher specializing in religion, global studies, interfaith engagement and civic life. His work explores the relationship between religion, globality and everyday life.',
                'image' => 'Dr.-Ken-Chitwood-1.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 3,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Zia Obaid',
                'slug' => 'dr-zia-obaid',
                'category' => 'faculty',
                'designation' => 'Professor',
                'department' => 'Public Administration',
                'qualification' => 'PhD in Public Administration and Policy',
                'specialization' => 'Public Policy, Development Studies, Higher Education',
                'experience' => 18,
                'email' => 'zia.obaid@zfinstitute.com',
                'phone' => '+92 300 2000004',
                'bio' => 'Dr. Zia Obaid is an academic leader with expertise in public policy, development studies, higher education management and research. He has held several senior academic and administrative positions.',
                'image' => 'Dr.-Zia-Obaid.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 4,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Amjad M. Saleem',
                'slug' => 'dr-amjad-m-saleem',
                'category' => 'faculty',
                'designation' => 'Associate Professor',
                'department' => 'Humanitarian Studies',
                'qualification' => 'PhD in Ethno-Politics and MBA',
                'specialization' => 'Peacebuilding, Interfaith Dialogue, Social Entrepreneurship',
                'experience' => 20,
                'email' => 'amjad.saleem@zfinstitute.com',
                'phone' => '+92 300 2000005',
                'bio' => 'Dr. Amjad M. Saleem is a humanitarian leader with extensive experience in peacebuilding, interfaith dialogue and social entrepreneurship. His work supports youth engagement, volunteering and sustainable social impact.',
                'image' => 'Dr-Amjad-M-Saleem.png',
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($teamMembers as $member) {
            Team::updateOrCreate(
                [
                    'slug' => $member['slug'],
                ],
                $member
            );
        }
    }
}