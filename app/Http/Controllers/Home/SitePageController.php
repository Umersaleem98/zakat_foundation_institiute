<?php
namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;

class SitePageController extends Controller
{
    private function page(string $title, string $eyebrow, string $intro, array $cards, string $notice, ?string $destination = null, string $action = 'Contact our team')
    {
        return view('pages.templates.information', compact('title', 'eyebrow', 'intro', 'cards', 'notice', 'destination', 'action'));
    }
    public function careers()
    {
        return $this->page('Work with purpose.', 'Careers', 'Explore how your skills could support education, research, and humanitarian leadership.', [
            ['Academic & research', 'Contribute teaching, research, or program development expertise.'],
            ['Student experience', 'Support learning, admissions, and community engagement.'],
            ['Operations & communications', 'Help connect people, systems, and ideas.'],
        ], 'No vacancies are advertised on this demonstration website. Contact the team for confirmed opportunities.');
    }
    public function volunteer()
    {
        return $this->page('Put your skills into service.', 'Volunteer opportunities', 'Find ways to contribute your time and experience to a learning community.', [
            ['Share your expertise', 'Express interest in mentoring or contributing practical knowledge.'],
            ['Support community events', 'Ask about opportunities to help with events and learner engagement.'],
            ['Contribute creative skills', 'Discuss writing, communications, or technical contributions.'],
        ], 'These are illustrative areas of involvement, not confirmed openings. Contact the team to discuss availability.');
    }
    public function library()
    {
        return $this->page('Knowledge for your next question.', 'Library', 'Explore the library portal for research guides and learning resources.', [
            ['Research guides', 'Use subject guides to begin and organize your research.'],
            ['Learning resources', 'Find materials that support coursework and professional development.'],
            ['Access support', 'Ask the institute about eligibility and login requirements.'],
        ], 'The library is provided through an external portal. Some resources may require institutional access.', 'https://dtl2.libguides.com/home', 'Open library portal');
    }
    public function lms()
    {
        return $this->page('Your learning, in one place.', 'Learning platform', 'Access the institute’s external student platform for your learning journey.', [
            ['Course access', 'Sign in with the credentials provided by your institute.'],
            ['Student services', 'Use your account to access available student services.'],
            ['Need assistance?', 'Contact the institute if you need help accessing your account.'],
        ], 'This website does not collect learning-platform credentials. Continue to the external portal to sign in.', 'https://zfinstitute.populiweb.com/', 'Open learning platform');
    }
    public function review()
    {
        return $this->page('Ideas that inform humanitarian practice.', 'Humanitarian review', 'Explore themes connecting philanthropy, research, and humanitarian leadership.', [
            ['Ethics & responsibility', 'Consider the principles that guide thoughtful humanitarian action.'],
            ['Philanthropy & communities', 'Explore questions about giving, participation, and community needs.'],
            ['Research & practice', 'Connect academic inquiry with professional experience.'],
        ], 'This is a demonstration resource overview. No journal issues or articles are published here.', route('research.publication'), 'Explore research & publications');
    }
    public function blogs()
    {
        return $this->page('Perspectives from a learning community.', 'Faculty & student blogs', 'Discover the types of ideas learners and educators can share through this space.', [
            ['Learning reflections', 'Reflect on how knowledge shapes professional judgment.'],
            ['Practice & experience', 'Share lessons from service, teamwork, and community engagement.'],
            ['Questions for the future', 'Explore new challenges facing the humanitarian sector.'],
        ], 'These are sample editorial themes. No authored blog posts have been published on this demonstration page.', route('student-stories.index'), 'Explore student stories');
    }
}
