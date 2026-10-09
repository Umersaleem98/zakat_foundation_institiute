@php
    $navigation = [
        'About Us' => [
            ['Who We Are', 'who.we.are'], ['Chairman’s Message', 'message.from.chairman'],
            ['Management', 'management'], ['Faculty', 'faculty'], ['Partners', 'partners'], ['Alumni', 'alumni.index'],
        ],
        'Programs' => [
            ['All Programs', 'programs.index'], ['Graduate Certificate', 'graducate.certificate'],
            ['Master of Arts', 'master.of.arts'], ['Professional Doctorate', 'doctorate.program'], ['Fellowship', 'fellowship.program'],
        ],
        'Resources' => [
            ['Research & Publications', 'research.publication'], ['Humanitarian Review', 'resources.review'],
            ['Faculty & Student Blogs', 'resources.blogs'], ['Student Stories', 'student-stories.index'],
        ],
        'Trainings' => [['Professional Development', 'professional.training.program'], ['Training Programs', 'training.program']],
        'Work With Us' => [['Careers', 'careers'], ['Volunteer Opportunities', 'volunteer.opportunities'], ['Contact Us', 'contact.us']],
    ];
@endphp
<a class="zfi-skip-link" href="#main-content">Skip to main content</a>
<header class="zfi-site-header">
    <div class="zfi-nav-shell">
        <a class="zfi-brand" href="{{ route('home') }}" aria-label="Zakat Foundation Institute homepage">
            <img src="{{ \App\Support\SiteAsset::url('templates/assets/images/logo/logo-zfi-zfa.png') }}" alt="Zakat Foundation Institute — a project of Zakat Foundation of America" width="400" height="100" decoding="async">
        </a>
        <button class="zfi-menu-toggle" type="button" aria-expanded="false" aria-controls="zfi-site-navigation" aria-label="Open navigation menu">
            <span aria-hidden="true">☰</span><span>Menu</span>
        </button>
        <nav class="zfi-site-navigation" id="zfi-site-navigation" aria-label="Main navigation">
            <a class="zfi-nav-home" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            @foreach($navigation as $label => $items)
                <details class="zfi-nav-group">
                    <summary>{{ $label }}<span aria-hidden="true">⌄</span></summary>
                    <div class="zfi-nav-dropdown">
                        @foreach($items as [$text, $route])
                            <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $text }}</a>
                        @endforeach
                    </div>
                </details>
            @endforeach
            <div class="zfi-nav-tools">
                <a href="{{ route('library') }}">Library</a>
                <a href="{{ route('lms') }}">LMS</a>
            </div>
        </nav>
    </div>
</header>

