<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [

            /*
            |--------------------------------------------------------------------------
            | MANAGEMENT TEAM
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'Dr. İbrahim Özdemir',
                'slug' => Str::slug('Dr. İbrahim Özdemir'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Executive Director',
                'department' => 'Executive Leadership',
                'qualification' => 'Professor of Philosophy',
                'specialization' => 'Environmental Ethics, Islamic Thought, Intercultural Dialogue, Sustainability, Religion and Society',
                'experience' => null,
                'email' => null,
                'phone' => null,

                'bio' => 'Prof. Dr. İbrahim Özdemir is a distinguished philosopher, author, and internationally recognized scholar in environmental ethics, Islamic thought, and intercultural dialogue. He currently serves as the Executive Director of the Zakat Foundation Institute and is a Professor of Philosophy at Üsküdar University, Istanbul.

He previously served as the Founding President of Hasan Kalyoncu University and Dean of the Faculty of Humanities and Social Sciences. Widely regarded as one of Turkey\'s leading Islamic environmental thinkers, his research focuses on ethics, sustainability, religion, and society.

Prof. Dr. İbrahim Özdemir has authored several influential books and has held visiting academic appointments at Harvard University, Hartford Seminary, and Åbo Akademi University. Through his scholarship and leadership, he continues to promote ethical responsibility, social development, and meaningful dialogue across cultures and communities.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 1,
                'is_active' => true,
            ],

            [
                'name' => 'Abdullah Erol Aydin',
                'slug' => Str::slug('Abdullah Erol Aydin'),
                'category' => Team::CATEGORY_MANAGEMENT,

                // Required by database - cannot be NULL
                'designation' => 'Senior Leadership',

                'department' => 'Leadership and Humanitarian Development',
                'qualification' => 'Industrial Engineering and Management',

                'specialization' => 'Business Development, Defense Industry, Humanitarian Initiatives, Supply Chain Management, Strategic Planning and Organizational Leadership',

                'experience' => 25,
                'email' => null,
                'phone' => null,

                'bio' => 'Abdullah Erol Aydin is a distinguished leader with over 25 years of experience across business development, the defense industry, and humanitarian initiatives. With a strong background in industrial engineering and management, he has successfully led strategic partnerships, global expansion projects, and large-scale operational initiatives.

Currently serving with Zakat Foundation of America (ZFA), Abdullah is dedicated to advancing global humanitarian efforts, disaster relief, and sustainable development programs. His expertise spans supply chain management, strategic planning, and organizational leadership, enabling impactful collaborations across nonprofits, governmental agencies, and international institutions.

Throughout his career, he has worked on transformational projects in diverse sectors, driving innovation and efficiency in both corporate and nonprofit landscapes. His commitment to bridging gaps between industry and humanitarian work reflects his vision for a more sustainable and equitable world.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 2,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Aisha Azhar',
                'slug' => Str::slug('Dr. Aisha Azhar'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Dean of Academics',
                'department' => 'Academics',

                'qualification' => 'PhD and Master\'s in Public Administration, Florida State University',

                'specialization' => 'Public Administration, Environmental Behavior, Disaster Management, Governance and Research',

                'experience' => 19,
                'email' => null,
                'phone' => null,

                'bio' => 'Dr. Aisha Azhar, with over 19 years of experience, is the Director and Associate Professor at the School of Governance and Society, University of Management & Technology, Lahore, Pakistan. A Fulbright Scholar, she holds a PhD and Master\'s in Public Administration from Florida State University. Her extensive experience includes roles at various universities and research institutions, focusing on public administration, environmental behavior, and disaster management. She has published widely and received numerous grants and awards for her work.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 3,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Mehnaz Gul',
                'slug' => Str::slug('Dr. Mehnaz Gul'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Director of Graduate Programs',
                'department' => 'Graduate Programs',

                'qualification' => 'PhD in Communication, Florida State University; MPhil in Public Administration, University of Bergen, Norway',

                'specialization' => 'Communication, Qualitative Research Methods, Management, Leadership and Academic Program Development',

                'experience' => 20,
                'email' => null,
                'phone' => null,

                'bio' => 'Dr. Mehnaz Gul, with over 20 years of experience, is the Chairperson of the Department of Journalism & Mass Communication and a prominent leader at the Institute of Management Studies, University of Peshawar. She excels in qualitative research methods, management, and leadership, and has led numerous seminars and symposiums.

As the former BBA Program Coordinator and current R&D Coordinator, she has demonstrated exceptional leadership in managing academic programs and fostering student development. Dr. Gul earned her PhD in Communication from Florida State University and an MPhil in Public Administration from the University of Bergen, Norway.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 4,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Selman Kesgin',
                'slug' => Str::slug('Dr. Selman Kesgin'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Director Research and Professional Development',
                'department' => 'Research and Professional Development',

                'qualification' => 'PhD in Migration Studies; Degrees in Education Studies and Political Science',

                'specialization' => 'Philanthropy, Volunteering, Migration, Disaster Settings and Humanitarian Action',

                'experience' => 10,
                'email' => null,
                'phone' => null,

                'bio' => 'Dr. Selman Kesgin is a dedicated humanitarian with over a decade of experience, specializing in migration and disaster settings. He holds degrees in Education Studies and Political Science and a PhD in Migration Studies.

His academic journey includes working at research institutions such as Gazi University in Türkiye, the University of Public Service in Hungary, and Oxford University in the UK.

His research areas cover philanthropy, volunteering, migration, and humanitarian action. Selman\'s practical experience spans diverse regions including Kenya, Colombia, Suriname, Syria, and Bosnia.

He has worked as the Research Partnerships Coordinator at the Turkish Red Crescent, Deputy Editor at the TRC Journal of Humanitarian Action, and Deputy Editor of Muslim Humanitarian Review.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 5,
                'is_active' => true,
            ],

            [
                'name' => 'Sheraz Tariq',
                'slug' => Str::slug('Sheraz Tariq'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Director Admissions & Student Services',
                'department' => 'Admissions and Student Services',

                'qualification' => 'MBA with certifications in Student Life Cycle Management',

                'specialization' => 'Admissions, Financial Aid, Student Services, Donor Relations, International Student Affairs and Academic Administration',

                'experience' => null,
                'email' => null,
                'phone' => null,

                'bio' => 'Mr. Sheraz Tariq\'s career is marked by his leadership in admissions, financial aid, and student services at a globally recognized university in Pakistan. With an MBA and multiple certifications in student life cycle management, he has made significant contributions to policy-making and operational improvements.

His expertise extends to managing donor relations, international student affairs, and coordinating with accreditation bodies to maintain high institutional standards.

Key achievements include spearheading one of Pakistan\'s largest financial aid programs at the National University of Sciences and Technology (NUST), efficiently managing graduation ceremonies, enhancing the accuracy of student records through meticulous verifications, and streamlining administrative processes through automation.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 6,
                'is_active' => true,
            ],

            [
                'name' => 'Shahper Ahsan',
                'slug' => Str::slug('Shahper Ahsan'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Director of Operations',
                'department' => 'Operations',

                'qualification' => 'MPhil in Human Resource Management; MBA',

                'specialization' => 'Business Development, Education Management, Student Engagement, Strategic Planning and Organizational Development',

                'experience' => 14,
                'email' => null,
                'phone' => null,

                'bio' => 'Ms. Shahper Ahsan is a seasoned professional with over 14 years of experience in business development, education management, and student engagement across Pakistan and UK higher education sectors.

She has spearheaded initiatives to boost student participation, including career counselling, placement drives, and academic support services, while fostering collaborations with academic and industry partners.

Her work has significantly contributed to organisational development, streamlining processes and driving institutional growth.

With an MPhil in HRM and an MBA, Ms. Shahper has a strong grasp of both local and international education systems. Her expertise in communication, coordination, learning technologies, and strategic planning has been key in optimising student engagement and leading organisational improvements that benefit both students and institutions.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 7,
                'is_active' => true,
            ],

            [
                'name' => 'Zeenat Farhat',
                'slug' => Str::slug('Zeenat Farhat'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Project Manager',
                'department' => 'Project Management',

                'qualification' => 'Bachelor of Honors in Political Science, Government College of Ajmer; Master of Political Science, Sophia\'s Girls\' College, Ajmer',

                'specialization' => 'Project Management, Political Science, Social Media Management, Content Creation and Education',

                'experience' => null,
                'email' => null,
                'phone' => null,

                'bio' => 'Ms. Zeenat Farhat holds a Bachelor of Honors in Political Science from the Government College of Ajmer, India (MDS University), and a Master of Political Science degree from Sophia\'s Girls\' College in Ajmer, India.

She has experience as a Social Media Manager and Content Creator for renowned brands in India. Additionally, Ms. Zeenat has worked as an Assistant Professor in the Department of Political Science at Sophia\'s Girls\' College.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 8,
                'is_active' => true,
            ],

            [
                'name' => 'Usman Saqib',
                'slug' => Str::slug('Usman Saqib'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Graphic Designer',
                'department' => 'Creative and Design',
                'qualification' => null,

                'specialization' => 'Graphic Design, Video Editing, Adobe Photoshop, Adobe Illustrator, Canva and Filmora X',

                'experience' => 8,
                'email' => 'usman.saqib@zfinstitute.com',
                'phone' => null,

                'bio' => 'Usman Saqib is a seasoned graphic designer and video editor with over 8 years of experience in the creative industry. His expertise lies in producing impactful visual designs and compelling video content.

Having worked extensively in the educational sector, Usman has a strong background in creating engaging material for educational institutions. He is proficient in Adobe Photoshop, Illustrator, Canva, and Filmora X, and excels in translating complex ideas into visually appealing and effective media.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 9,
                'is_active' => true,
            ],

            [
                'name' => 'Umer Saleem',
                'slug' => Str::slug('Umer Saleem'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Web Developer',
                'department' => 'Information Technology',
                'qualification' => 'Software Engineer',

                'specialization' => 'Laravel, PHP, React, WordPress, MySQL, MongoDB, Firebase, API Development, Authentication Systems and Web Application Development',

                'experience' => null,
                'email' => 'umer.saleem@zfinstitute.com',
                'phone' => null,

                'bio' => 'Umer Saleem is a Software Engineer with professional experience in Laravel, PHP, React, WordPress, and modern web technologies.

He has worked with organizations such as NUST (RIC – University Advancement Office), Zakat Foundation Institute (USA – Remote), Glowlogix Tech, DS Legend Singapore (Remote), and Swam Technology.

His expertise includes developing university portals, API-driven systems, authentication modules, and database-centric applications using MySQL, MongoDB, and Firebase. He focuses on writing clean, maintainable code and building systems that are scalable, secure, and user-friendly.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 10,
                'is_active' => true,
            ],

            [
                'name' => 'S. Asad',
                'slug' => Str::slug('S. Asad'),
                'category' => Team::CATEGORY_MANAGEMENT,
                'designation' => 'Coordinator - Social Media and Grants',
                'department' => 'Social Media and Grants',
                'qualification' => null,
                'specialization' => 'Social Media and Grants Coordination',
                'experience' => null,

                'email' => 'Asad.fahim@zfinstitue.com',

                'phone' => null,
                'bio' => null,
                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 11,
                'is_active' => true,
            ],


            /*
            |--------------------------------------------------------------------------
            | FACULTY
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'Dr. Zainab Farhat',
                'slug' => Str::slug('Dr. Zainab Farhat'),
                'category' => Team::CATEGORY_FACULTY,
                'designation' => 'Assistant Professor',
                'department' => 'Faculty',

                'qualification' => 'PhD in Public Policy, Law, and Governance, Central University of Rajasthan',

                'specialization' => 'Public Policy, Law and Governance, Muslim Communities, Ghettoization, Education Access and Philanthropy',

                'experience' => null,
                'email' => 'zainab.farhat@zfinstitute.com',
                'phone' => null,

                'bio' => 'Dr. Zainab Farhat holds a PhD in Public Policy, Law, and Governance from the Central University of Rajasthan. Her research focuses on the ghettoization of the Muslim community and access to education in Ajmer, Rajasthan, India.

Prior to joining the Zakat Foundation Institute, she gained valuable academic and research experience through her work with Lovely Professional University and the Indiana University Lilly Family School of Philanthropy.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 1,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Malaika Ouacha',
                'slug' => Str::slug('Dr. Malaika Ouacha'),
                'category' => Team::CATEGORY_FACULTY,
                'designation' => 'Assistant Professor',
                'department' => 'Faculty',
                'qualification' => null,
                'specialization' => null,
                'experience' => null,

                'email' => 'mahmudul.haq@zfinstitute.com',

                'phone' => null,
                'bio' => null,
                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 2,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Ken Chitwood',
                'slug' => Str::slug('Dr. Ken Chitwood'),
                'category' => Team::CATEGORY_FACULTY,

                'designation' => 'Member of Editorial Team for ZFI Journals',

                'department' => 'Research and Editorial',

                'qualification' => 'Habilitation Candidate, Department for the Study of Religion, Universität Bayreuth, Germany',

                'specialization' => 'Religion, Global Studies, Interfaith Engagement, Journalism, Civic Life and Globality',

                'experience' => null,

                'email' => 'mahmudul.haq@zfinstitute.com',

                'phone' => null,

                'bio' => 'Dr. Ken Chitwood is a distinguished scholar, journalist, and researcher with extensive expertise in religion, global studies, and interfaith engagement.

He is currently a Habilitation Candidate at the Department for the Study of Religion at Universität Bayreuth in Germany, where he explores the intersections of religion, globality, and everyday life.

Beyond academia, Ken is a prominent journalist specializing in religion and civic life. He serves as a Senior Correspondent for Interfaith America Magazine, a European Correspondent for Christianity Today, and an Editor at ReligionLink.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 3,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Zia Obaid',
                'slug' => Str::slug('Dr. Zia Obaid'),
                'category' => Team::CATEGORY_FACULTY,
                'designation' => 'Faculty',
                'department' => 'Faculty',

                'qualification' => 'PhD in Public Administration & Policy, Florida State University; MPhil in Public Administration, University of Bergen; Master\'s in Public Administration, University of Peshawar',

                'specialization' => 'Public Administration, Public Policy, Development Studies, Higher Education Management, Research Leadership and Academic Administration',

                'experience' => null,

                'email' => 'mahmudul.haq@zfinstitute.com',

                'phone' => null,

                'bio' => 'Dr. Zia Obaid leads academic, administrative, and financial operations. His expertise spans policy research, development studies, and higher education management, making him a key figure in academic leadership.

He holds a PhD in Public Administration & Policy from Florida State University, USA, where he was awarded the prestigious Fulbright Scholarship.

He also completed an MPhil in Public Administration from the University of Bergen, Norway, and holds a Master\'s in Public Administration from the University of Peshawar, Pakistan.

Throughout his career, Dr. Obaid has held various leadership roles, including Director of the Office of Research Innovation & Commercialization (ORIC) at the University of Peshawar and Adjunct Professor at Florida State University, USA.

He has also served as Coordinator for the PhD Program at the Institute of Management Studies, contributing to academic quality and research excellence.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 4,
                'is_active' => true,
            ],

            [
                'name' => 'Dr. Amjad M. Saleem',
                'slug' => Str::slug('Dr. Amjad M. Saleem'),
                'category' => Team::CATEGORY_FACULTY,

                'designation' => 'Associate Professor - Humanitarian Studies',

                'department' => 'Humanitarian Studies',

                'qualification' => 'PhD in Ethno-Politics; MBA in Management & Marketing',

                'specialization' => 'Humanitarian Studies, Peacebuilding, Interfaith Dialogue, Social Entrepreneurship, Volunteering, Youth Engagement and Education Development',

                'experience' => 20,
                'email' => null,
                'phone' => null,

                'bio' => 'Dr. Amjad M. Saleem is a humanitarian leader with more than 20 years of experience across peacebuilding, interfaith dialogue, social entrepreneurship, volunteering, youth engagement, and education development.

He holds a PhD in Ethno-Politics and an MBA in Management & Marketing.

His work focuses on translating strategy into scalable, youth-led action while developing initiatives that strengthen community engagement, education, dialogue, and humanitarian development.',

                'image' => null,
                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'website_url' => null,
                'display_order' => 5,
                'is_active' => true,
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | INSERT / UPDATE
        |--------------------------------------------------------------------------
        */

        foreach ($teams as $team) {
            Team::updateOrCreate(
                [
                    'slug' => $team['slug'],
                ],
                $team
            );
        }
    }
}