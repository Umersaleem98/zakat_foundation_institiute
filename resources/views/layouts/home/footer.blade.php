<footer class="zfi-site-footer">
    <div class="container">
        <div class="zfi-footer-cta">
            <div><span class="zfi-eyebrow">Your next step</span><h2>Turn knowledge into meaningful impact.</h2><p>Explore a learning pathway or talk with our team.</p></div>
            <a class="zfi-button zfi-button-light" href="{{ route('contact.us') }}">Get in touch <span aria-hidden="true">↗</span></a>
        </div>
        <div class="zfi-footer-grid">
            <div class="zfi-footer-intro">
                <a class="zfi-footer-logo" href="{{ url('/') }}" aria-label="Zakat Foundation Institute homepage"><img src="{{ \App\Support\SiteAsset::url('templates/assets/images/logo/logo-zfi-zfa.png') }}" alt="Zakat Foundation Institute" width="400" height="100" loading="lazy" decoding="async"></a>
                <p>Education, professional development, and research for humanitarian and philanthropic leadership.</p>
            </div>
            <div><h3>Explore</h3><ul>
                <li><a href="{{ route('who.we.are') }}">Who We Are</a></li>
                <li><a href="{{ route('management') }}">Management</a></li>
                <li><a href="{{ route('faculty') }}">Faculty</a></li>
                <li><a href="{{ route('partners') }}">Partners</a></li>
                <li><a href="{{ route('alumni.index') }}">Alumni</a></li>
                <li><a href="{{ route('student-stories.index') }}">Student Stories</a></li>
            </ul></div>
            <div><h3>Learning</h3><ul>
                <li><a href="{{ route('graducate.certificate') }}">Graduate Certificate</a></li>
                <li><a href="{{ route('master.of.arts') }}">Master of Arts</a></li>
                <li><a href="{{ route('doctorate.program') }}">Professional Doctorate</a></li>
                <li><a href="{{ route('fellowship.program') }}">Fellowship</a></li>
                <li><a href="{{ route('training.program') }}">Training Programs</a></li>
                <li><a href="{{ route('research.publication') }}">Research & Publications</a></li>
            </ul></div>
            <div><h3>Connect</h3><ul>
                <li><a href="mailto:Info@zfinstitute.com">Info@zfinstitute.com</a></li>
                <li><a href="tel:+13172238973">+1 317 223 8973</a></li>
                <li><a href="{{ route('contact.us') }}">Contact & Admissions Enquiries</a></li>
                <li><a href="{{ route('careers') }}">Careers</a></li>
                <li><a href="{{ route('volunteer.opportunities') }}">Volunteer Opportunities</a></li>
                <li><a href="{{ route('library') }}">Library Access</a></li>
                <li><a href="{{ route('lms') }}">Learning Platform</a></li>
            </ul></div>
        </div>
        <div class="zfi-footer-base"><p>© {{ date('Y') }} Zakat Foundation Institute. All rights reserved.</p><a href="{{ config('site.links.official') }}" target="_blank" rel="noopener noreferrer">Official Website ↗</a><a href="{{ route('login') }}">Staff sign in</a><a href="#main-content">Back to top ↑</a></div>
    </div>
</footer>
