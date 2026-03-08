<!-- Top Navbar -->
<div class="border-bottom" style="background-color:#81B294">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between p-2">

        <!-- Contact Info (Left) -->
        <div class="d-flex align-items-center text-light">

            <span class="d-flex align-items-center me-3">
                <i class="bi bi-telephone-fill me-2"></i>
                +1 317 223 8973
            </span>

            <span class="d-flex align-items-center">
                <i class="bi bi-envelope-fill me-2"></i>
                Info@zfinstitute.com
            </span>

        </div>

        <!-- Buttons (Right) -->
        <div class="d-flex align-items-center gap-2">

            <a href="{{ url('/login') }}" class="btn btn-success btn-sm">
                LMS
            </a>

            <a href="{{ url('/register') }}" class="btn btn-success btn-sm">
                Library
            </a>

        </div>

    </div>
</div>

<header id="header" class="header sticky-top" style="background-color:#005399;">
    <div class="container-fluid container-xl d-flex align-items-center position-relative" style="background-color:#005399;">

        <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none"> <img src="{{ asset('templates/assets/img/logo/logo.png') }}" alt="Logo" height="45"> </a>

        <!-- Navigation Center -->
        <nav id="navmenu" class="navmenu mx-auto">
            <ul class="d-flex align-items-center justify-content-center list-unstyled mb-0 gap-2">

                <li><a href="{{ route('home') }}" class="active">Home</a></li>

                <li class="dropdown">
                    <a href="#" class="d-flex align-items-center">
                        <span>About</span>
                        <i class="bi bi-chevron-down ms-1 toggle-dropdown"></i>
                    </a>
                    <ul class="dropdown-menu position-absolute">
                        <li><a class="dropdown-item" href="{{ route('about.us') }}">About Us</a></li>
                        <li><a class="dropdown-item" href="{{ route('faculty') }}">Faculty</a></li>
                        {{-- <li><a class="dropdown-item" href="{{ route('management') }}">Management</a></li> --}}
                        <li><a class="dropdown-item" href="academics.html">Our Partners</a></li>
                    </ul>
                </li>

                <li><a href="{{ route('admission') }}">Admissions</a></li>

                <li class="dropdown">
                    <a href="#" class="d-flex align-items-center">
                        <span>Programs</span>
                        <i class="bi bi-chevron-down ms-1 toggle-dropdown"></i>
                    </a>
                    <ul class="dropdown-menu position-absolute">
                        <li><a class="dropdown-item" href="{{ route('graducate.certificate') }}">Graduate Certificate</a></li>
                        <li><a class="dropdown-item" href="{{ route('master-of-arts') }}">Masters of Arts</a></li>
                        <li><a class="dropdown-item" href="{{ route('Professional-Doctorate') }}">Professional Doctorate-DHL</a></li>
                        <li><a class="dropdown-item" href="{{ route('fellowshp') }}">Fellowship</a></li>
                    </ul>
                </li>

                <li><a href="{{ route('research.and.publication') }}">Research & Publication</a></li>

                <li class="dropdown">
                    <a href="#" class="d-flex align-items-center">
                        <span>CMP</span>
                        <i class="bi bi-chevron-down ms-1 toggle-dropdown"></i>
                    </a>
                    <ul class="dropdown-menu position-absolute">
                        <li><a class="dropdown-item" href="{{ route('professional.developement') }}">Professional Development Training</a></li>
                        <li><a class="dropdown-item" href="{{ route('webinar.training') }}">Webinar Training Program</a></li>
                    </ul>
                </li>

                <li><a href="{{ route('alumni') }}">Alumni</a></li>

            </ul>

            <!-- Mobile Toggle -->
            <i class="mobile-nav-toggle d-xl-none bi bi-list ms-3"></i>
        </nav>

    </div>
</header>

