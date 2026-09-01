@include('layouts.home.head')

<title>Our Management | Zakat Foundation Institute</title>

<style>
    /* =========================================================
       ZFI MANAGEMENT PAGE
       Theme:
       Primary   : #0C4A79
       Secondary : #82B295
       Accent    : #9C0E25
    ========================================================== */

    :root {
        --zfi-primary: #0C4A79;
        --zfi-secondary: #82B295;
        --zfi-accent: #9C0E25;

        --zfi-white: #ffffff;
        --zfi-light: #f7f9fb;
        --zfi-dark: #17222b;
        --zfi-text: #66717c;
        --zfi-border: #e6ebef;
    }

    html {
        scroll-behavior: smooth;
    }


    /* =========================================================
       PAGE HEADER
    ========================================================== */

    .zfi-page-header {
        position: relative;

        width: 100%;
        height: 350px;
        min-height: 350px;

        display: flex;
        align-items: center;

        overflow: hidden;

        background-image:
            linear-gradient(
                90deg,
                rgba(12, 74, 121, 0.94) 0%,
                rgba(12, 74, 121, 0.80) 45%,
                rgba(12, 74, 121, 0.38) 100%
            ),
            url("{{ asset('templates/images/banners/about-banner.jpg') }}");

        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
    }


    .zfi-page-header::after {
        content: "";

        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;

        height: 5px;

        background: linear-gradient(
            90deg,
            var(--zfi-secondary),
            var(--zfi-primary),
            var(--zfi-accent)
        );
    }


    .zfi-page-header .container {
        position: relative;
        z-index: 2;
    }


    .zfi-page-header-content {
        max-width: 760px;
    }


    .zfi-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 10px;

        margin-bottom: 18px;
        padding: 8px 16px;

        color: var(--zfi-white);

        background: rgba(255, 255, 255, 0.10);

        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 30px;

        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);

        font-size: 13px;
        font-weight: 500;
    }


    .zfi-breadcrumb a {
        color: rgba(255, 255, 255, 0.90);
        text-decoration: none;

        transition: color 0.3s ease;
    }


    .zfi-breadcrumb a:hover {
        color: var(--zfi-secondary);
    }


    .zfi-breadcrumb .separator {
        color: var(--zfi-secondary);
    }


    .zfi-page-header h1 {
        margin-bottom: 15px;

        color: var(--zfi-white);

        font-size: clamp(38px, 5vw, 58px);
        font-weight: 700;
        line-height: 1.1;
    }


    .zfi-page-header p {
        max-width: 680px;

        margin: 0;

        color: rgba(255, 255, 255, 0.88);

        font-size: 17px;
        line-height: 1.7;
    }


    /* =========================================================
       COMMON SECTION STYLING
    ========================================================== */

    .zfi-section {
        padding: 90px 0;
    }


    .zfi-bg-white {
        background: var(--zfi-white);
    }


    .zfi-bg-light {
        background: var(--zfi-light);
    }


    .zfi-section-heading {
        max-width: 780px;

        margin: 0 auto 50px;

        text-align: center;
    }


    .zfi-section-label {
        display: inline-block;

        margin-bottom: 14px;

        color: var(--zfi-accent);

        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }


    .zfi-section-label::before {
        content: "";

        display: inline-block;

        width: 28px;
        height: 2px;

        margin-right: 10px;

        vertical-align: middle;

        background: var(--zfi-secondary);
    }


    .zfi-section-title {
        margin-bottom: 18px;

        color: var(--zfi-primary);

        font-size: clamp(30px, 4vw, 44px);
        font-weight: 700;
        line-height: 1.2;
    }


    .zfi-section-description {
        margin: 0;

        color: var(--zfi-text);

        font-size: 16px;
        line-height: 1.85;
    }


    /* =========================================================
       FEATURED LEADER
    ========================================================== */

    .zfi-featured-card {
        position: relative;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 22px;

        box-shadow: 0 18px 45px rgba(12, 74, 121, 0.08);
    }


    .zfi-featured-image-wrapper {
        position: relative;

        width: 100%;
        height: 100%;
        min-height: 540px;

        overflow: hidden;

        background: var(--zfi-light);
    }


    .zfi-featured-image-wrapper::after {
        content: "";

        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;

        height: 5px;

        background: linear-gradient(
            90deg,
            var(--zfi-primary),
            var(--zfi-secondary),
            var(--zfi-accent)
        );
    }


    .zfi-featured-image {
        width: 100%;
        height: 100%;
        min-height: 540px;

        display: block;

        object-fit: cover;
        object-position: center top;

        transition: transform 0.5s ease;
    }


    .zfi-featured-card:hover .zfi-featured-image {
        transform: scale(1.025);
    }


    .zfi-image-placeholder {
        width: 100%;
        min-height: 540px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-secondary);
        background: #edf3f5;

        font-size: 100px;
    }


    .zfi-featured-badge {
        position: absolute;
        left: 25px;
        bottom: 25px;
        z-index: 3;

        padding: 9px 16px;

        color: var(--zfi-white);
        background: var(--zfi-accent);

        border-radius: 30px;

        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-featured-content {
        padding: 50px 45px;
    }


    .zfi-leader-designation {
        display: inline-block;

        margin-bottom: 12px;

        color: var(--zfi-accent);

        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }


    .zfi-featured-content h2 {
        margin-bottom: 15px;

        color: var(--zfi-primary);

        font-size: clamp(30px, 4vw, 42px);
        font-weight: 700;
        line-height: 1.2;
    }


    .zfi-featured-subtitle {
        margin-bottom: 20px;
        padding-left: 17px;

        color: var(--zfi-dark);

        border-left: 4px solid var(--zfi-secondary);

        font-size: 16px;
        font-weight: 500;
        line-height: 1.7;
    }


    .zfi-featured-bio {
        color: var(--zfi-text);

        font-size: 15px;
        line-height: 1.85;
    }


    /* =========================================================
       FEATURED LEADER INFORMATION
    ========================================================== */

    .zfi-leader-meta {
        margin-top: 25px;
        padding: 20px;

        background: var(--zfi-light);

        border: 1px solid var(--zfi-border);
        border-radius: 14px;
    }


    .zfi-meta-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;

        padding: 9px 0;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.6;
    }


    .zfi-meta-item i {
        width: 22px;

        margin-top: 4px;

        color: var(--zfi-secondary);

        text-align: center;
    }


    .zfi-meta-item strong {
        color: var(--zfi-primary);
    }


    /* =========================================================
       SOCIAL LINKS
    ========================================================== */

    .zfi-social-links {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;

        margin-top: 22px;
    }


    .zfi-social-links a {
        width: 38px;
        height: 38px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-primary);
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 50%;

        text-decoration: none;

        transition: all 0.3s ease;
    }


    .zfi-social-links a:hover {
        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-color: var(--zfi-primary);

        transform: translateY(-3px);
    }


    /* =========================================================
       MANAGEMENT TEAM GRID
       DESKTOP = 3 CARDS
       TABLET  = 2 CARDS
       MOBILE  = 1 CARD
    ========================================================== */

    .zfi-management-grid .row {
        align-items: stretch;
    }


    .zfi-management-grid .zfi-team-column {
        display: flex;
    }


    .zfi-team-card {
        position: relative;

        width: 100%;
        height: 100%;

        display: flex;
        flex-direction: column;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 18px;

        box-shadow: 0 10px 30px rgba(12, 74, 121, 0.06);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-team-card:hover {
        transform: translateY(-7px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 20px 40px rgba(12, 74, 121, 0.11);
    }


    /* =========================================================
       MANAGEMENT IMAGE
    ========================================================== */

    .zfi-team-image-wrapper {
        position: relative;

        width: 100%;
        height: 320px;

        flex-shrink: 0;

        overflow: hidden;

        background: #edf3f5;
    }


    .zfi-team-image-wrapper::after {
        content: "";

        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;

        height: 4px;

        background: linear-gradient(
            90deg,
            var(--zfi-primary),
            var(--zfi-secondary),
            var(--zfi-accent)
        );
    }


    .zfi-team-image {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center top;

        transition: transform 0.5s ease;
    }


    .zfi-team-card:hover .zfi-team-image {
        transform: scale(1.04);
    }


    .zfi-team-image-placeholder {
        width: 100%;
        height: 320px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-secondary);

        font-size: 70px;
    }


    /* =========================================================
       MANAGEMENT CONTENT
    ========================================================== */

    .zfi-team-content {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 25px 23px;
    }


    .zfi-team-role {
        display: block;

        margin-bottom: 7px;

        color: var(--zfi-accent);

        font-size: 10px;
        font-weight: 700;
        line-height: 1.5;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-team-content h3 {
        margin: 0 0 11px;

        color: var(--zfi-primary);

        font-size: 20px;
        font-weight: 700;
        line-height: 1.35;
    }


    .zfi-team-summary {
        margin-bottom: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.75;
    }


    /* =========================================================
       READ FULL PROFILE
    ========================================================== */

    .zfi-profile-details {
        width: 100%;

        margin-top: auto;
        padding-top: 18px;

        border-top: 1px solid var(--zfi-border);
    }


    .zfi-profile-details summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;

        color: var(--zfi-primary);

        font-size: 12px;
        font-weight: 700;

        cursor: pointer;
        list-style: none;
    }


    .zfi-profile-details summary::-webkit-details-marker {
        display: none;
    }


    .zfi-profile-details summary i {
        color: var(--zfi-secondary);

        font-size: 11px;

        transition: transform 0.3s ease;
    }


    .zfi-profile-details[open] summary i {
        transform: rotate(180deg);
    }


    .zfi-profile-details-content {
        padding-top: 18px;
    }


    .zfi-profile-details-content p,
    .zfi-profile-full-bio {
        margin-bottom: 11px;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.7;
    }


    .zfi-profile-details-content strong {
        color: var(--zfi-primary);
    }


    .zfi-profile-details-content a {
        color: var(--zfi-primary);
        text-decoration: none;

        word-break: break-word;
    }


    .zfi-profile-details-content a:hover {
        color: var(--zfi-accent);
    }


    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .zfi-empty-state {
        padding: 60px 25px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 18px;
    }


    .zfi-empty-state i {
        display: block;

        margin-bottom: 20px;

        color: var(--zfi-secondary);

        font-size: 55px;
    }


    .zfi-empty-state h3 {
        margin-bottom: 10px;

        color: var(--zfi-primary);

        font-size: 24px;
        font-weight: 700;
    }


    .zfi-empty-state p {
        margin-bottom: 0;

        color: var(--zfi-text);
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1199.98px) {

        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 300px;
        }


        .zfi-team-content {
            padding: 23px 20px;
        }


        .zfi-team-content h3 {
            font-size: 19px;
        }
    }


    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-featured-image-wrapper,
        .zfi-featured-image,
        .zfi-image-placeholder {
            min-height: 470px;
            height: 470px;
        }


        .zfi-featured-content {
            padding: 38px 32px;
        }


        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 350px;
        }
    }


    @media (max-width: 767.98px) {

        .zfi-page-header {
            width: 100%;
            height: 350px;
            min-height: 350px;
        }


        .zfi-page-header h1 {
            font-size: 40px;
        }


        .zfi-page-header p {
            font-size: 15px;
        }


        .zfi-section {
            padding: 60px 0;
        }


        .zfi-section-heading {
            margin-bottom: 35px;
        }


        .zfi-featured-image-wrapper,
        .zfi-featured-image,
        .zfi-image-placeholder {
            min-height: 420px;
            height: 420px;
        }


        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 400px;
        }
    }


    @media (max-width: 575.98px) {

        .zfi-page-header {
            height: 350px;
            min-height: 350px;
        }


        .zfi-page-header h1 {
            font-size: 35px;
        }


        .zfi-breadcrumb {
            font-size: 11px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-featured-card,
        .zfi-team-card {
            border-radius: 14px;
        }


        .zfi-featured-image-wrapper,
        .zfi-featured-image,
        .zfi-image-placeholder {
            min-height: 380px;
            height: 380px;
        }


        .zfi-featured-content {
            padding: 30px 22px;
        }


        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 370px;
        }


        .zfi-team-content {
            padding: 24px 20px;
        }
    }

</style>


<body>

@include('layouts.home.header')
@include('layouts.home.preloader')


<main>

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <section
        class="zfi-page-header"
        aria-labelledby="management-page-title"
    >

        <div class="container">

            <div class="zfi-page-header-content">

                <nav
                    class="zfi-breadcrumb"
                    aria-label="Breadcrumb"
                >

                    <a href="{{ url('/') }}">
                        Home
                    </a>

                    <span class="separator">
                        /
                    </span>

                    <strong>
                        Our Management
                    </strong>

                </nav>


                <h1 id="management-page-title">
                    Our Management
                </h1>


                <p>
                    Meet the academic and professional leaders guiding
                    Zakat Foundation Institute through education,
                    research, institutional development, and service.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         LEADERSHIP INTRODUCTION
    ========================================================== --}}

    <section class="zfi-section zfi-bg-white">

        <div class="container">

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Leadership at ZFI
                </span>


                <h2 class="zfi-section-title">
                    Leadership With Purpose
                </h2>


                <p class="zfi-section-description">
                    ZFI's leadership brings together academic expertise,
                    professional experience, and a commitment to strengthening
                    education and the humanitarian sector. Our management team
                    supports the Institute's academic direction, student
                    experience, research, and institutional development.
                </p>

            </div>



            {{-- =================================================
                 FEATURED LEADER
            ================================================== --}}

            @if ($featuredLeader)

                <article class="zfi-featured-card">

                    <div class="row no-gutters align-items-stretch">


                        {{-- IMAGE --}}

                        <div class="col-lg-5">

                            <div class="zfi-featured-image-wrapper">

                                @if ($featuredLeader->image)

                                    <img
                                        src="{{ asset('template/images/teams/' . $featuredLeader->image) }}"
                                        alt="{{ $featuredLeader->name }}"
                                        class="zfi-featured-image"
                                    >

                                @else

                                    <div class="zfi-image-placeholder">

                                        <i
                                            class="fa fa-user"
                                            aria-hidden="true"
                                        ></i>

                                    </div>

                                @endif


                                <span class="zfi-featured-badge">
                                    Executive Leadership
                                </span>

                            </div>

                        </div>



                        {{-- CONTENT --}}

                        <div class="col-lg-7">

                            <div class="zfi-featured-content">


                                @if ($featuredLeader->designation)

                                    <span class="zfi-leader-designation">
                                        {{ $featuredLeader->designation }}
                                    </span>

                                @endif


                                <h2>
                                    {{ $featuredLeader->name }}
                                </h2>



                                @if ($featuredLeader->specialization)

                                    <div class="zfi-featured-subtitle">
                                        {{ $featuredLeader->specialization }}
                                    </div>

                                @elseif ($featuredLeader->qualification)

                                    <div class="zfi-featured-subtitle">
                                        {{ $featuredLeader->qualification }}
                                    </div>

                                @endif



                                @if ($featuredLeader->bio)

                                    <div class="zfi-featured-bio">
                                        {!! nl2br(e($featuredLeader->bio)) !!}
                                    </div>

                                @endif



                                {{-- LEADER INFORMATION --}}

                                @if (
                                    $featuredLeader->qualification ||
                                    $featuredLeader->experience ||
                                    $featuredLeader->department
                                )

                                    <div class="zfi-leader-meta">


                                        @if ($featuredLeader->qualification)

                                            <div class="zfi-meta-item">

                                                <i
                                                    class="fa fa-graduation-cap"
                                                    aria-hidden="true"
                                                ></i>

                                                <div>

                                                    <strong>
                                                        Qualification:
                                                    </strong>

                                                    {{ $featuredLeader->qualification }}

                                                </div>

                                            </div>

                                        @endif



                                        @if ($featuredLeader->experience)

                                            <div class="zfi-meta-item">

                                                <i
                                                    class="fa fa-briefcase"
                                                    aria-hidden="true"
                                                ></i>

                                                <div>

                                                    <strong>
                                                        Experience:
                                                    </strong>

                                                    {{ $featuredLeader->experience }}

                                                    {{ \Illuminate\Support\Str::plural(
                                                        'year',
                                                        $featuredLeader->experience
                                                    ) }}

                                                </div>

                                            </div>

                                        @endif



                                        @if ($featuredLeader->department)

                                            <div class="zfi-meta-item">

                                                <i
                                                    class="fa fa-building"
                                                    aria-hidden="true"
                                                ></i>

                                                <div>

                                                    <strong>
                                                        Department:
                                                    </strong>

                                                    {{ $featuredLeader->department }}

                                                </div>

                                            </div>

                                        @endif

                                    </div>

                                @endif



                                {{-- SOCIAL LINKS --}}

                                @if (
                                    $featuredLeader->email ||
                                    $featuredLeader->phone ||
                                    $featuredLeader->linkedin_url ||
                                    $featuredLeader->facebook_url ||
                                    $featuredLeader->twitter_url ||
                                    $featuredLeader->website_url
                                )

                                    <div class="zfi-social-links">


                                        @if ($featuredLeader->email)

                                            <a
                                                href="mailto:{{ $featuredLeader->email }}"
                                                aria-label="Email {{ $featuredLeader->name }}"
                                            >
                                                <i class="fa fa-envelope"></i>
                                            </a>

                                        @endif



                                        @if ($featuredLeader->phone)

                                            <a
                                                href="tel:{{ $featuredLeader->phone }}"
                                                aria-label="Call {{ $featuredLeader->name }}"
                                            >
                                                <i class="fa fa-phone"></i>
                                            </a>

                                        @endif



                                        @if ($featuredLeader->linkedin_url)

                                            <a
                                                href="{{ $featuredLeader->linkedin_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                aria-label="LinkedIn"
                                            >
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>

                                        @endif



                                        @if ($featuredLeader->facebook_url)

                                            <a
                                                href="{{ $featuredLeader->facebook_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                aria-label="Facebook"
                                            >
                                                <i class="fab fa-facebook-f"></i>
                                            </a>

                                        @endif



                                        @if ($featuredLeader->twitter_url)

                                            <a
                                                href="{{ $featuredLeader->twitter_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                aria-label="X / Twitter"
                                            >
                                                <i class="fab fa-twitter"></i>
                                            </a>

                                        @endif



                                        @if ($featuredLeader->website_url)

                                            <a
                                                href="{{ $featuredLeader->website_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                aria-label="Website"
                                            >
                                                <i class="fa fa-globe"></i>
                                            </a>

                                        @endif

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                </article>

            @endif

        </div>

    </section>



    {{-- =========================================================
         MANAGEMENT TEAM
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Management Team
                </span>


                <h2 class="zfi-section-title">
                    Meet Our Leadership Team
                </h2>


                <p class="zfi-section-description">
                    Meet the professionals responsible for supporting ZFI's
                    academic programs, administration, research, student
                    services, and institutional operations.
                </p>

            </div>



            @if ($managementMembers->isNotEmpty())

                <div class="zfi-management-grid">

                    <div class="row">


                        @foreach ($managementMembers as $member)

                            {{-- =========================================
                                 3 CARDS DESKTOP
                                 2 CARDS TABLET
                                 1 CARD MOBILE
                            ========================================== --}}

                            <div
                                class="
                                    col-xl-4
                                    col-lg-4
                                    col-md-6
                                    col-12
                                    mb-4
                                    zfi-team-column
                                "
                            >

                                <article class="zfi-team-card">


                                    {{-- MEMBER IMAGE --}}

                                    <div class="zfi-team-image-wrapper">

                                        @if ($member->image)

                                            <img
                                                src="{{ asset('template/images/teams/' . $member->image) }}"
                                                alt="{{ $member->name }}"
                                                class="zfi-team-image"
                                                loading="lazy"
                                            >

                                        @else

                                            <div class="zfi-team-image-placeholder">

                                                <i
                                                    class="fa fa-user"
                                                    aria-hidden="true"
                                                ></i>

                                            </div>

                                        @endif

                                    </div>



                                    {{-- MEMBER CONTENT --}}

                                    <div class="zfi-team-content">


                                        @if ($member->designation)

                                            <span class="zfi-team-role">
                                                {{ $member->designation }}
                                            </span>

                                        @endif


                                        <h3>
                                            {{ $member->name }}
                                        </h3>



                                        {{-- SHORT PROFILE --}}

                                        @if ($member->specialization)

                                            <p class="zfi-team-summary">

                                                {{ \Illuminate\Support\Str::limit(
                                                    $member->specialization,
                                                    120
                                                ) }}

                                            </p>

                                        @elseif ($member->bio)

                                            <p class="zfi-team-summary">

                                                {{ \Illuminate\Support\Str::limit(
                                                    strip_tags($member->bio),
                                                    120
                                                ) }}

                                            </p>

                                        @elseif ($member->qualification)

                                            <p class="zfi-team-summary">
                                                {{ $member->qualification }}
                                            </p>

                                        @endif



                                        {{-- FULL PROFILE --}}

                                        @if (
                                            $member->bio ||
                                            $member->qualification ||
                                            $member->experience ||
                                            $member->department ||
                                            $member->email ||
                                            $member->phone ||
                                            $member->linkedin_url ||
                                            $member->facebook_url ||
                                            $member->twitter_url ||
                                            $member->website_url
                                        )

                                            <details class="zfi-profile-details">

                                                <summary>

                                                    <span>
                                                        Read Full Profile
                                                    </span>

                                                    <i
                                                        class="fa fa-chevron-down"
                                                        aria-hidden="true"
                                                    ></i>

                                                </summary>


                                                <div class="zfi-profile-details-content">



                                                    @if ($member->bio)

                                                        <div class="zfi-profile-full-bio">

                                                            {!! nl2br(e($member->bio)) !!}

                                                        </div>

                                                    @endif



                                                    @if ($member->qualification)

                                                        <p>

                                                            <strong>
                                                                Qualification:
                                                            </strong>

                                                            {{ $member->qualification }}

                                                        </p>

                                                    @endif



                                                    @if ($member->experience)

                                                        <p>

                                                            <strong>
                                                                Experience:
                                                            </strong>

                                                            {{ $member->experience }}

                                                            {{ \Illuminate\Support\Str::plural(
                                                                'year',
                                                                $member->experience
                                                            ) }}

                                                        </p>

                                                    @endif



                                                    @if ($member->department)

                                                        <p>

                                                            <strong>
                                                                Department:
                                                            </strong>

                                                            {{ $member->department }}

                                                        </p>

                                                    @endif



                                                    @if ($member->email)

                                                        <p>

                                                            <strong>
                                                                Email:
                                                            </strong>

                                                            <a
                                                                href="mailto:{{ $member->email }}"
                                                            >
                                                                {{ $member->email }}
                                                            </a>

                                                        </p>

                                                    @endif



                                                    @if ($member->phone)

                                                        <p>

                                                            <strong>
                                                                Phone:
                                                            </strong>

                                                            <a
                                                                href="tel:{{ $member->phone }}"
                                                            >
                                                                {{ $member->phone }}
                                                            </a>

                                                        </p>

                                                    @endif



                                                    {{-- SOCIAL LINKS --}}

                                                    @if (
                                                        $member->linkedin_url ||
                                                        $member->facebook_url ||
                                                        $member->twitter_url ||
                                                        $member->website_url
                                                    )

                                                        <div class="zfi-social-links">


                                                            @if ($member->linkedin_url)

                                                                <a
                                                                    href="{{ $member->linkedin_url }}"
                                                                    target="_blank"
                                                                    rel="noopener noreferrer"
                                                                    aria-label="LinkedIn"
                                                                >
                                                                    <i class="fab fa-linkedin-in"></i>
                                                                </a>

                                                            @endif



                                                            @if ($member->facebook_url)

                                                                <a
                                                                    href="{{ $member->facebook_url }}"
                                                                    target="_blank"
                                                                    rel="noopener noreferrer"
                                                                    aria-label="Facebook"
                                                                >
                                                                    <i class="fab fa-facebook-f"></i>
                                                                </a>

                                                            @endif



                                                            @if ($member->twitter_url)

                                                                <a
                                                                    href="{{ $member->twitter_url }}"
                                                                    target="_blank"
                                                                    rel="noopener noreferrer"
                                                                    aria-label="X / Twitter"
                                                                >
                                                                    <i class="fab fa-twitter"></i>
                                                                </a>

                                                            @endif



                                                            @if ($member->website_url)

                                                                <a
                                                                    href="{{ $member->website_url }}"
                                                                    target="_blank"
                                                                    rel="noopener noreferrer"
                                                                    aria-label="Website"
                                                                >
                                                                    <i class="fa fa-globe"></i>
                                                                </a>

                                                            @endif

                                                        </div>

                                                    @endif

                                                </div>

                                            </details>

                                        @endif

                                    </div>

                                </article>

                            </div>

                        @endforeach

                    </div>

                </div>


            @elseif (!$featuredLeader)

                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="zfi-empty-state">

                    <i
                        class="fa fa-users"
                        aria-hidden="true"
                    ></i>

                    <h3>
                        Management Profiles Coming Soon
                    </h3>

                    <p>
                        Our management team information will be available soon.
                    </p>

                </div>

            @endif

        </div>

    </section>

</main>


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

</body>
</html>