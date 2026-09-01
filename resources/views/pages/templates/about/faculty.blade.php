@include('layouts.home.head')

<title>Our Faculty | Zakat Foundation Institute</title>

<style>
    /* =========================================================
       ZFI FACULTY PAGE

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


    /* =========================================================
       BREADCRUMB
    ========================================================== */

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


    /* =========================================================
       HEADER CONTENT
    ========================================================== */

    .zfi-page-header h1 {
        margin: 0 0 15px;

        color: var(--zfi-white);

        font-size: clamp(38px, 5vw, 58px);
        font-weight: 700;
        line-height: 1.1;
    }


    .zfi-page-header p {
        max-width: 700px;

        margin: 0;

        color: rgba(255, 255, 255, 0.88);

        font-size: 17px;
        line-height: 1.7;
    }


    /* =========================================================
       GENERAL SECTIONS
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
        max-width: 800px;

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
        margin: 0 0 18px;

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
       FACULTY INTRODUCTION
    ========================================================== */

    .zfi-faculty-intro {
        padding: 85px 0 65px;

        background: var(--zfi-white);
    }


    .zfi-faculty-intro-content {
        max-width: 850px;

        margin: 0 auto;

        text-align: center;
    }


    .zfi-faculty-intro-content p {
        margin-bottom: 0;

        color: var(--zfi-text);

        font-size: 16px;
        line-height: 1.9;
    }


    /* =========================================================
       FACULTY GRID
       DESKTOP = 3
       TABLET  = 2
       MOBILE  = 1
    ========================================================== */

    .zfi-faculty-grid .row {
        align-items: stretch;
    }


    .zfi-faculty-column {
        display: flex;
    }


    /* =========================================================
       FACULTY CARD
    ========================================================== */

    .zfi-faculty-card {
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


    .zfi-faculty-card:hover {
        transform: translateY(-7px);

        border-color: rgba(130, 178, 149, 0.70);

        box-shadow: 0 20px 42px rgba(12, 74, 121, 0.12);
    }


    /* =========================================================
       FACULTY IMAGE
    ========================================================== */

    .zfi-faculty-image-wrapper {
        position: relative;

        width: 100%;
        height: 330px;

        flex-shrink: 0;

        overflow: hidden;

        background: #edf3f5;
    }


    .zfi-faculty-image-wrapper::after {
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


    .zfi-faculty-image {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center top;

        transition: transform 0.5s ease;
    }


    .zfi-faculty-card:hover .zfi-faculty-image {
        transform: scale(1.04);
    }


    /* =========================================================
       IMAGE PLACEHOLDER
    ========================================================== */

    .zfi-faculty-placeholder {
        width: 100%;
        height: 330px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-secondary);
        background: #edf3f5;

        font-size: 75px;
    }


    /* =========================================================
       OPTIONAL FACULTY BADGE
    ========================================================== */

    .zfi-faculty-badge {
        position: absolute;

        left: 18px;
        bottom: 18px;
        z-index: 3;

        max-width: calc(100% - 36px);

        padding: 7px 12px;

        overflow: hidden;

        color: var(--zfi-white);
        background: rgba(12, 74, 121, 0.92);

        border-radius: 30px;

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.7px;
        line-height: 1.4;

        text-overflow: ellipsis;
        text-transform: uppercase;
        white-space: nowrap;
    }


    /* =========================================================
       FACULTY CARD CONTENT
    ========================================================== */

    .zfi-faculty-content {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 26px 23px;
    }


    .zfi-faculty-role {
        display: block;

        margin-bottom: 7px;

        color: var(--zfi-accent);

        font-size: 10px;
        font-weight: 700;
        line-height: 1.5;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-faculty-content h3 {
        margin: 0 0 12px;

        color: var(--zfi-primary);

        font-size: 21px;
        font-weight: 700;
        line-height: 1.35;
    }


    .zfi-faculty-summary {
        margin-bottom: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.75;
    }


    /* =========================================================
       EMAIL
    ========================================================== */

    .zfi-faculty-email {
        display: inline-flex;
        align-items: flex-start;
        gap: 8px;

        width: fit-content;
        max-width: 100%;

        margin-top: 15px;

        color: var(--zfi-primary);

        font-size: 12px;
        font-weight: 600;
        line-height: 1.6;

        text-decoration: none;

        word-break: break-word;
    }


    .zfi-faculty-email i {
        margin-top: 3px;

        color: var(--zfi-secondary);
    }


    .zfi-faculty-email:hover {
        color: var(--zfi-accent);

        text-decoration: none;
    }


    /* =========================================================
       FULL PROFILE DETAILS
    ========================================================== */

    .zfi-faculty-details {
        width: 100%;

        margin-top: auto;
        padding-top: 18px;

        border-top: 1px solid var(--zfi-border);
    }


    .zfi-faculty-details summary {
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


    .zfi-faculty-details summary::-webkit-details-marker {
        display: none;
    }


    .zfi-faculty-details summary i {
        color: var(--zfi-secondary);

        font-size: 11px;

        transition: transform 0.3s ease;
    }


    .zfi-faculty-details[open] summary i {
        transform: rotate(180deg);
    }


    .zfi-faculty-details-content {
        padding-top: 18px;
    }


    .zfi-faculty-details-content p,
    .zfi-faculty-full-bio {
        margin-bottom: 11px;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;
    }


    .zfi-faculty-details-content strong {
        color: var(--zfi-primary);
    }


    .zfi-faculty-details-content a {
        color: var(--zfi-primary);

        text-decoration: none;

        word-break: break-word;
    }


    .zfi-faculty-details-content a:hover {
        color: var(--zfi-accent);
    }


    /* =========================================================
       SOCIAL LINKS
    ========================================================== */

    .zfi-faculty-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;

        margin-top: 18px;
    }


    .zfi-faculty-socials a {
        width: 37px;
        height: 37px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-primary);
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 50%;

        text-decoration: none;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-faculty-socials a:hover {
        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-color: var(--zfi-primary);

        transform: translateY(-3px);
    }


    /* =========================================================
       PROFILE NOTICE
    ========================================================== */

    .zfi-profile-notice {
        display: flex;
        align-items: flex-start;
        gap: 9px;

        margin-top: auto;
        padding-top: 18px;

        color: var(--zfi-text);

        border-top: 1px solid var(--zfi-border);

        font-size: 11px;
        line-height: 1.6;
    }


    .zfi-profile-notice i {
        margin-top: 3px;

        color: var(--zfi-secondary);
    }


    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .zfi-faculty-empty {
        padding: 65px 25px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 18px;
    }


    .zfi-faculty-empty i {
        display: block;

        margin-bottom: 20px;

        color: var(--zfi-secondary);

        font-size: 58px;
    }


    .zfi-faculty-empty h3 {
        margin-bottom: 10px;

        color: var(--zfi-primary);

        font-size: 25px;
        font-weight: 700;
    }


    .zfi-faculty-empty p {
        margin-bottom: 0;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.7;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1199.98px) {

        .zfi-faculty-image-wrapper,
        .zfi-faculty-placeholder {
            height: 310px;
        }


        .zfi-faculty-content {
            padding: 24px 21px;
        }


        .zfi-faculty-content h3 {
            font-size: 19px;
        }

    }


    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-faculty-intro {
            padding: 70px 0 55px;
        }


        .zfi-faculty-image-wrapper,
        .zfi-faculty-placeholder {
            height: 370px;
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


        .zfi-faculty-intro {
            padding: 60px 0 45px;
        }


        .zfi-section-heading {
            margin-bottom: 35px;
        }


        .zfi-faculty-image-wrapper,
        .zfi-faculty-placeholder {
            height: 420px;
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


        .zfi-faculty-card {
            border-radius: 14px;
        }


        .zfi-faculty-image-wrapper,
        .zfi-faculty-placeholder {
            height: 370px;
        }


        .zfi-faculty-content {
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
        aria-labelledby="faculty-page-title"
    >

        <div class="container">

            <div class="zfi-page-header-content">


                {{-- BREADCRUMB --}}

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
                        Our Faculty
                    </strong>

                </nav>



                {{-- PAGE TITLE --}}

                <h1 id="faculty-page-title">
                    Our Faculty
                </h1>


                <p>
                    Learn from accomplished scholars, educators, and
                    practitioners whose academic expertise and professional
                    experience connect knowledge with meaningful humanitarian
                    and philanthropic impact.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FACULTY INTRODUCTION
    ========================================================== --}}

    <section class="zfi-faculty-intro">

        <div class="container">

            <div class="zfi-faculty-intro-content">

                <span class="zfi-section-label">
                    Faculty at ZFI
                </span>


                <h2 class="zfi-section-title">
                    Scholarship Grounded in Service
                </h2>


                <p>
                    Our faculty brings together interdisciplinary expertise
                    across philanthropy, humanitarian studies, public policy,
                    governance, religion, migration, peacebuilding, higher
                    education, and related fields. Through teaching, research,
                    and professional practice, they help students connect
                    academic knowledge with the challenges facing communities
                    and institutions around the world.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FACULTY DIRECTORY
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="faculty-members"
    >

        <div class="container">


            {{-- SECTION HEADING --}}

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Our Academic Team
                </span>


                <h2 class="zfi-section-title">
                    Meet Our Faculty
                </h2>


                <p class="zfi-section-description">
                    Meet the scholars and practitioners contributing to
                    teaching, research, academic development, and the
                    professional learning experience at Zakat Foundation
                    Institute.
                </p>

            </div>



            {{-- =================================================
                 FACULTY GRID
            ================================================== --}}

            <div class="zfi-faculty-grid">

                <div class="row">


                    @forelse ($facultyTeams as $faculty)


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
                                zfi-faculty-column
                            "
                        >

                            <article class="zfi-faculty-card">


                                {{-- =================================
                                     FACULTY IMAGE
                                ================================== --}}

                                <div class="zfi-faculty-image-wrapper">


                                    @if ($faculty->image)

                                        <img
                                            src="{{ asset('template/images/teams/' . $faculty->image) }}"
                                            alt="{{ $faculty->name }}"
                                            class="zfi-faculty-image"
                                            loading="lazy"
                                        >

                                    @else

                                        <div class="zfi-faculty-placeholder">

                                            <i
                                                class="fa fa-user"
                                                aria-hidden="true"
                                            ></i>

                                        </div>

                                    @endif



                                    {{-- SPECIALIZATION BADGE --}}

                                    @if ($faculty->specialization)

                                        <span class="zfi-faculty-badge">

                                            {{ \Illuminate\Support\Str::limit(
                                                $faculty->specialization,
                                                45
                                            ) }}

                                        </span>

                                    @elseif ($faculty->department)

                                        <span class="zfi-faculty-badge">
                                            {{ $faculty->department }}
                                        </span>

                                    @endif

                                </div>



                                {{-- =================================
                                     FACULTY CONTENT
                                ================================== --}}

                                <div class="zfi-faculty-content">


                                    {{-- DESIGNATION --}}

                                    @if ($faculty->designation)

                                        <span class="zfi-faculty-role">
                                            {{ $faculty->designation }}
                                        </span>

                                    @endif



                                    {{-- NAME --}}

                                    <h3>
                                        {{ $faculty->name }}
                                    </h3>



                                    {{-- =================================
                                         SHORT PROFILE
                                    ================================== --}}

                                    @if ($faculty->specialization)

                                        <p class="zfi-faculty-summary">

                                            {{ \Illuminate\Support\Str::limit(
                                                $faculty->specialization,
                                                120
                                            ) }}

                                        </p>


                                    @elseif ($faculty->bio)

                                        <p class="zfi-faculty-summary">

                                            {{ \Illuminate\Support\Str::limit(
                                                strip_tags($faculty->bio),
                                                120
                                            ) }}

                                        </p>


                                    @elseif ($faculty->qualification)

                                        <p class="zfi-faculty-summary">

                                            {{ \Illuminate\Support\Str::limit(
                                                $faculty->qualification,
                                                120
                                            ) }}

                                        </p>


                                    @else

                                        <p class="zfi-faculty-summary">

                                            {{ $faculty->name }} contributes
                                            to ZFI's academic community
                                            @if ($faculty->designation)
                                                as {{ $faculty->designation }}.
                                            @else
                                                through teaching and academic development.
                                            @endif

                                        </p>

                                    @endif



                                    {{-- =================================
                                         EMAIL
                                    ================================== --}}

                                    @if ($faculty->email)

                                        <a
                                            href="mailto:{{ $faculty->email }}"
                                            class="zfi-faculty-email"
                                        >

                                            <i
                                                class="fa fa-envelope"
                                                aria-hidden="true"
                                            ></i>

                                            <span>
                                                {{ $faculty->email }}
                                            </span>

                                        </a>

                                    @endif



                                    {{-- =================================
                                         FULL PROFILE
                                    ================================== --}}

                                    @if (
                                        $faculty->bio ||
                                        $faculty->qualification ||
                                        $faculty->specialization ||
                                        $faculty->experience ||
                                        $faculty->department ||
                                        $faculty->phone ||
                                        $faculty->linkedin_url ||
                                        $faculty->facebook_url ||
                                        $faculty->twitter_url ||
                                        $faculty->website_url
                                    )

                                        <details class="zfi-faculty-details">


                                            {{-- PROFILE BUTTON --}}

                                            <summary>

                                                <span>
                                                    Read Full Profile
                                                </span>

                                                <i
                                                    class="fa fa-chevron-down"
                                                    aria-hidden="true"
                                                ></i>

                                            </summary>



                                            {{-- PROFILE CONTENT --}}

                                            <div class="zfi-faculty-details-content">


                                                {{-- BIO --}}

                                                @if ($faculty->bio)

                                                    <div class="zfi-faculty-full-bio">

                                                        {!! nl2br(e($faculty->bio)) !!}

                                                    </div>

                                                @endif



                                                {{-- QUALIFICATION --}}

                                                @if ($faculty->qualification)

                                                    <p>

                                                        <strong>
                                                            Qualification:
                                                        </strong>

                                                        {{ $faculty->qualification }}

                                                    </p>

                                                @endif



                                                {{-- SPECIALIZATION --}}

                                                @if ($faculty->specialization)

                                                    <p>

                                                        <strong>
                                                            Specialization:
                                                        </strong>

                                                        {{ $faculty->specialization }}

                                                    </p>

                                                @endif



                                                {{-- EXPERIENCE --}}

                                                @if ($faculty->experience)

                                                    <p>

                                                        <strong>
                                                            Experience:
                                                        </strong>

                                                        {{ $faculty->experience }}

                                                        {{ \Illuminate\Support\Str::plural(
                                                            'year',
                                                            $faculty->experience
                                                        ) }}

                                                    </p>

                                                @endif



                                                {{-- DEPARTMENT --}}

                                                @if ($faculty->department)

                                                    <p>

                                                        <strong>
                                                            Department:
                                                        </strong>

                                                        {{ $faculty->department }}

                                                    </p>

                                                @endif



                                                {{-- PHONE --}}

                                                @if ($faculty->phone)

                                                    <p>

                                                        <strong>
                                                            Phone:
                                                        </strong>

                                                        <a
                                                            href="tel:{{ $faculty->phone }}"
                                                        >
                                                            {{ $faculty->phone }}
                                                        </a>

                                                    </p>

                                                @endif



                                                {{-- =================================
                                                     SOCIAL LINKS
                                                ================================== --}}

                                                @if (
                                                    $faculty->linkedin_url ||
                                                    $faculty->facebook_url ||
                                                    $faculty->twitter_url ||
                                                    $faculty->website_url
                                                )

                                                    <div class="zfi-faculty-socials">


                                                        {{-- LINKEDIN --}}

                                                        @if ($faculty->linkedin_url)

                                                            <a
                                                                href="{{ $faculty->linkedin_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="{{ $faculty->name }} on LinkedIn"
                                                            >

                                                                <i class="fab fa-linkedin-in"></i>

                                                            </a>

                                                        @endif



                                                        {{-- FACEBOOK --}}

                                                        @if ($faculty->facebook_url)

                                                            <a
                                                                href="{{ $faculty->facebook_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="{{ $faculty->name }} on Facebook"
                                                            >

                                                                <i class="fab fa-facebook-f"></i>

                                                            </a>

                                                        @endif



                                                        {{-- TWITTER / X --}}

                                                        @if ($faculty->twitter_url)

                                                            <a
                                                                href="{{ $faculty->twitter_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="{{ $faculty->name }} on X"
                                                            >

                                                                <i class="fab fa-twitter"></i>

                                                            </a>

                                                        @endif



                                                        {{-- WEBSITE --}}

                                                        @if ($faculty->website_url)

                                                            <a
                                                                href="{{ $faculty->website_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="{{ $faculty->name }} website"
                                                            >

                                                                <i class="fa fa-globe"></i>

                                                            </a>

                                                        @endif

                                                    </div>

                                                @endif

                                            </div>

                                        </details>


                                    @else

                                        <div class="zfi-profile-notice">

                                            <i
                                                class="fa fa-info-circle"
                                                aria-hidden="true"
                                            ></i>

                                            <span>
                                                Additional faculty profile
                                                information will be available soon.
                                            </span>

                                        </div>

                                    @endif

                                </div>

                            </article>

                        </div>


                    @empty


                        {{-- =========================================
                             EMPTY STATE
                        ========================================== --}}

                        <div class="col-12">

                            <div class="zfi-faculty-empty">

                                <i
                                    class="fa fa-users"
                                    aria-hidden="true"
                                ></i>

                                <h3>
                                    Faculty Profiles Coming Soon
                                </h3>

                                <p>
                                    Our faculty information will be
                                    available soon.
                                </p>

                            </div>

                        </div>


                    @endforelse

                </div>

            </div>

        </div>

    </section>

</main>


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

</body>
</html>