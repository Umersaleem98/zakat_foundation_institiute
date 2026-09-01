@include('layouts.home.head')

<title>Alumni | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI ALUMNI PAGE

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
        --zfi-soft-green: #f5faf7;

        --zfi-dark: #17222b;
        --zfi-text: #66717c;
        --zfi-border: #e6ebef;

        --zfi-shadow:
            0 15px 40px rgba(12, 74, 121, 0.07);
    }


    html {
        scroll-behavior: smooth;
    }


    body {
        overflow-x: hidden;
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
                rgba(12, 74, 121, 0.95) 0%,
                rgba(12, 74, 121, 0.82) 48%,
                rgba(12, 74, 121, 0.40) 100%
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
        max-width: 820px;
    }


    /* =========================================================
       BREADCRUMB
    ========================================================== */

    .zfi-breadcrumb {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;

        margin-bottom: 18px;
        padding: 8px 16px;

        color: var(--zfi-white);

        background: rgba(255, 255, 255, 0.10);

        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 30px;

        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);

        font-size: 12px;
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
       COMMON SECTION
    ========================================================== */

    .zfi-section {
        padding: 85px 0;
    }


    .zfi-bg-white {
        background: var(--zfi-white);
    }


    .zfi-bg-light {
        background: var(--zfi-light);
    }


    .zfi-section-heading {
        max-width: 820px;

        margin: 0 auto 45px;

        text-align: center;
    }


    .zfi-section-label {
        display: inline-block;

        margin-bottom: 13px;

        color: var(--zfi-accent);

        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.4px;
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

        font-size: 15px;
        line-height: 1.9;
    }


    /* =========================================================
       BUTTON
    ========================================================== */

    .zfi-button {
        min-height: 44px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        padding: 11px 18px;

        color: var(--zfi-white) !important;
        background: var(--zfi-primary);

        border: 1px solid var(--zfi-primary);
        border-radius: 8px;

        font-size: 11px;
        font-weight: 700;

        text-decoration: none !important;

        transition:
            transform 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-button:hover {
        color: var(--zfi-white) !important;
        background: var(--zfi-accent);

        border-color: var(--zfi-accent);

        transform: translateY(-2px);
    }


    /* =========================================================
       ALUMNI INTRODUCTION
    ========================================================== */

    .zfi-alumni-intro-content p {
        margin-bottom: 18px;

        color: var(--zfi-text);

        font-size: 15px;
        line-height: 1.9;
    }


    .zfi-alumni-intro-highlight {
        padding: 27px 28px;

        background: var(--zfi-soft-green);

        border: 1px solid rgba(130, 178, 149, 0.35);
        border-left: 5px solid var(--zfi-secondary);
        border-radius: 0 15px 15px 0;
    }


    .zfi-alumni-intro-highlight p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.85;
    }


    /* =========================================================
       STATISTICS
    ========================================================== */

    .zfi-alumni-stats {
        margin-top: 30px;
    }


    .zfi-stat-column {
        display: flex;
    }


    .zfi-stat-card {
        width: 100%;
        height: 100%;

        padding: 24px 18px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 14px;

        box-shadow:
            0 8px 24px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-stat-card:hover {
        transform: translateY(-4px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow:
            0 14px 30px rgba(12, 74, 121, 0.08);
    }


    .zfi-stat-value {
        display: block;

        margin-bottom: 7px;

        color: var(--zfi-primary);

        font-size: 30px;
        font-weight: 700;
        line-height: 1;
    }


    .zfi-stat-label {
        color: var(--zfi-text);

        font-size: 11px;
        font-weight: 600;
    }


    /* =========================================================
       DIRECTORY TOOLBAR
    ========================================================== */

    .zfi-alumni-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;

        margin-bottom: 35px;
    }


    /* =========================================================
       COHORT FILTER
    ========================================================== */

    .zfi-alumni-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }


    .zfi-alumni-filter {
        padding: 9px 14px;

        color: var(--zfi-text);
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 30px;

        font-family: inherit;
        font-size: 10px;
        font-weight: 700;

        cursor: pointer;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-alumni-filter:hover {
        color: var(--zfi-primary);

        border-color: var(--zfi-secondary);

        transform: translateY(-2px);
    }


    .zfi-alumni-filter.is-active {
        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-color: var(--zfi-primary);
    }


    /* =========================================================
       SEARCH
    ========================================================== */

    .zfi-alumni-search {
        position: relative;

        width: 100%;
        max-width: 330px;
    }


    .zfi-alumni-search i {
        position: absolute;

        top: 50%;
        left: 15px;

        color: var(--zfi-secondary);

        font-size: 12px;

        transform: translateY(-50%);
    }


    .zfi-alumni-search input {
        width: 100%;
        height: 44px;

        padding: 10px 15px 10px 40px;

        color: var(--zfi-dark);
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 9px;

        font-family: inherit;
        font-size: 12px;

        outline: none;

        transition:
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-alumni-search input::placeholder {
        color: #9ca6ad;
    }


    .zfi-alumni-search input:focus {
        border-color: var(--zfi-secondary);

        box-shadow:
            0 0 0 3px rgba(130, 178, 149, 0.13);
    }


    /* =========================================================
       ALUMNI GRID

       Desktop = 3
       Tablet  = 2
       Mobile  = 1
    ========================================================== */

    .zfi-alumni-row {
        align-items: stretch;
    }


    .zfi-alumni-column {
        display: flex;
    }


    /* =========================================================
       ALUMNI CARD
    ========================================================== */

    .zfi-alumni-card {
        position: relative;

        width: 100%;
        height: 100%;

        display: flex;
        flex-direction: column;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 17px;

        box-shadow:
            0 10px 30px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-alumni-card:hover {
        transform: translateY(-6px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow:
            0 20px 42px rgba(12, 74, 121, 0.11);
    }


    .zfi-alumni-card[hidden] {
        display: none !important;
    }


    /* =========================================================
       ALUMNI CARD HEADER
    ========================================================== */

    .zfi-alumni-card-header {
        position: relative;

        display: flex;
        align-items: center;
        gap: 17px;

        min-height: 135px;

        padding: 24px 22px;

        background: var(--zfi-primary);
    }


    .zfi-alumni-card-header::after {
        content: "";

        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;

        height: 4px;

        background: linear-gradient(
            90deg,
            var(--zfi-secondary),
            var(--zfi-primary),
            var(--zfi-accent)
        );
    }


    /* =========================================================
       ALUMNI IMAGE / INITIALS
    ========================================================== */

    .zfi-alumni-avatar {
        width: 76px;
        height: 76px;

        flex: 0 0 76px;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;

        color: var(--zfi-white);
        background: var(--zfi-secondary);

        border: 3px solid rgba(255, 255, 255, 0.28);
        border-radius: 50%;

        font-size: 20px;
        font-weight: 700;
        letter-spacing: 1px;
    }


    .zfi-alumni-header-content {
        min-width: 0;
    }


    .zfi-alumni-header-content h3 {
        margin: 0 0 5px;

        color: var(--zfi-white);

        font-size: 18px;
        font-weight: 700;
        line-height: 1.4;
    }


    .zfi-alumni-program {
        margin: 0;

        color: rgba(255, 255, 255, 0.76);

        font-size: 10px;
        line-height: 1.5;
    }


    .zfi-alumni-location {
        display: inline-flex;
        align-items: center;
        gap: 5px;

        margin-top: 9px;
        padding: 5px 9px;

        color: var(--zfi-white);
        background: rgba(255, 255, 255, 0.10);

        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 30px;

        font-size: 9px;
        font-weight: 600;
    }


    .zfi-alumni-location i {
        color: var(--zfi-secondary);
    }


    /* =========================================================
       ALUMNI CARD BODY
    ========================================================== */

    .zfi-alumni-card-body {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 23px 22px;
    }


    .zfi-alumni-professional-info {
        margin-bottom: 15px;
    }


    .zfi-alumni-position {
        margin: 0 0 3px;

        color: var(--zfi-primary);

        font-size: 11px;
        font-weight: 700;
        line-height: 1.6;
    }


    .zfi-alumni-company {
        margin: 0;

        color: var(--zfi-text);

        font-size: 10px;
        line-height: 1.6;
    }


    .zfi-alumni-summary {
        display: -webkit-box;

        overflow: hidden;

        margin: 0;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;

        -webkit-box-orient: vertical;
        -webkit-line-clamp: 5;
    }


    /* =========================================================
       FULL STORY
    ========================================================== */

    .zfi-alumni-details {
        margin-top: auto;

        border-top: 1px solid var(--zfi-border);
    }


    .zfi-alumni-details summary {
        position: relative;

        padding: 16px 45px 16px 22px;

        color: var(--zfi-primary);

        font-size: 11px;
        font-weight: 700;

        cursor: pointer;
        list-style: none;
    }


    .zfi-alumni-details summary::-webkit-details-marker {
        display: none;
    }


    .zfi-alumni-details summary::after {
        content: "+";

        position: absolute;
        top: 50%;
        right: 21px;

        width: 27px;
        height: 27px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-primary);
        background: var(--zfi-light);

        border-radius: 50%;

        font-size: 16px;

        transform: translateY(-50%);
    }


    .zfi-alumni-details[open] summary::after {
        content: "−";

        color: var(--zfi-white);
        background: var(--zfi-primary);
    }


    .zfi-alumni-story {
        padding: 0 22px 22px;
    }


    .zfi-alumni-story-title {
        margin-bottom: 10px !important;

        color: var(--zfi-primary) !important;

        font-size: 12px !important;
        font-weight: 700 !important;
    }


    .zfi-alumni-story p {
        margin-bottom: 12px;

        color: var(--zfi-text);

        font-size: 11px;
        line-height: 1.8;
    }


    .zfi-alumni-story p:last-child {
        margin-bottom: 0;
    }


    /* =========================================================
       QUOTE
    ========================================================== */

    .zfi-alumni-quote {
        margin-top: 17px !important;
        padding: 15px 16px;

        color: var(--zfi-dark) !important;
        background: var(--zfi-soft-green);

        border-left: 4px solid var(--zfi-secondary);
        border-radius: 0 9px 9px 0;

        font-style: italic;
    }


    /* =========================================================
       EMPTY SEARCH RESULT
    ========================================================== */

    .zfi-alumni-empty {
        display: none;

        padding: 45px 25px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px dashed var(--zfi-border);
        border-radius: 15px;
    }


    .zfi-alumni-empty.is-visible {
        display: block;
    }


    .zfi-alumni-empty i {
        display: block;

        margin-bottom: 15px;

        color: var(--zfi-secondary);

        font-size: 35px;
    }


    .zfi-alumni-empty h3 {
        margin: 0 0 8px;

        color: var(--zfi-primary);

        font-size: 19px;
        font-weight: 700;
    }


    .zfi-alumni-empty p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 12px;
    }


    /* =========================================================
       FINAL CTA
    ========================================================== */

    .zfi-final-section {
        padding: 65px 0 90px;

        background: var(--zfi-white);
    }


    .zfi-final-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;

        padding: 38px 40px;

        background: var(--zfi-light);

        border: 1px solid var(--zfi-border);
        border-radius: 19px;
    }


    .zfi-final-content {
        max-width: 720px;
    }


    .zfi-final-box h2 {
        margin: 0 0 8px;

        color: var(--zfi-primary);

        font-size: clamp(25px, 3vw, 34px);
        font-weight: 700;
    }


    .zfi-final-box p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.75;
    }


    .zfi-final-box .zfi-button {
        flex-shrink: 0;
    }


    /* =========================================================
       SCREEN READER
    ========================================================== */

    .sr-only {
        position: absolute !important;

        width: 1px !important;
        height: 1px !important;

        padding: 0 !important;
        margin: -1px !important;

        overflow: hidden !important;

        clip: rect(0, 0, 0, 0) !important;

        white-space: nowrap !important;

        border: 0 !important;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-alumni-toolbar {
            align-items: flex-start;
        }


        .zfi-final-box {
            align-items: flex-start;
            flex-direction: column;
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


        .zfi-alumni-toolbar {
            flex-direction: column;
        }


        .zfi-alumni-search {
            max-width: 100%;
        }


        .zfi-final-section {
            padding: 55px 0 70px;
        }


        .zfi-final-box {
            padding: 30px 25px;
        }


        .zfi-final-box .zfi-button {
            width: 100%;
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
            font-size: 10px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-alumni-filter {
            flex: 1 1 auto;

            text-align: center;
        }


        .zfi-alumni-card {
            border-radius: 14px;
        }


        .zfi-alumni-card-header {
            min-height: 125px;

            padding: 21px 18px;
        }


        .zfi-alumni-avatar {
            width: 67px;
            height: 67px;

            flex-basis: 67px;

            font-size: 17px;
        }


        .zfi-alumni-header-content h3 {
            font-size: 16px;
        }


        .zfi-alumni-card-body {
            padding: 21px 18px;
        }


        .zfi-alumni-details summary {
            padding-left: 18px;
        }


        .zfi-alumni-story {
            padding-right: 18px;
            padding-left: 18px;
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
        aria-labelledby="alumni-page-title"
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
                        Alumni
                    </strong>

                </nav>



                {{-- TITLE --}}

                <h1 id="alumni-page-title">
                    Our Alumni
                </h1>


                <p>
                    Meet ZFI fellows applying scholarship,
                    professional leadership, and service to
                    humanitarian and philanthropic work around
                    the world.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ALUMNI INTRODUCTION
    ========================================================== --}}

    <section class="zfi-section zfi-bg-white">

        <div class="container">

            <div class="row align-items-start">


                {{-- LEFT --}}

                <div class="col-lg-5 mb-4 mb-lg-0">

                    <div class="zfi-alumni-intro-content">

                        <span class="zfi-section-label">
                            A Community of Change-Makers
                        </span>


                        <h2 class="zfi-section-title">
                            Leadership Beyond the Classroom
                        </h2>


                        <p>
                            ZFI graduates apply their academic
                            knowledge, professional experience,
                            and commitment to service across
                            diverse communities and institutions.
                        </p>

                    </div>

                </div>



                {{-- RIGHT --}}

                <div class="col-lg-7">

                    <div class="zfi-alumni-intro-highlight">

                        <p>
                            ZFI alumni contribute to humanitarian aid,
                            philanthropy, nonprofit leadership, research,
                            education, healthcare, social justice, and
                            community development across the world.
                            Their stories demonstrate how education
                            rooted in purpose can strengthen organizations
                            and improve lives.
                        </p>

                    </div>



                    {{-- =========================================
                         STATISTICS
                    ========================================== --}}

                    <div class="zfi-alumni-stats">

                        <div class="row">


                            {{-- FEATURED FELLOWS --}}

                            <div class="col-md-4 mb-3 zfi-stat-column">

                                <div class="zfi-stat-card">

                                    <span class="zfi-stat-value">
                                        {{ $alumni->count() }}
                                    </span>


                                    <span class="zfi-stat-label">
                                        Featured Fellows
                                    </span>

                                </div>

                            </div>



                            {{-- LOCATIONS --}}

                            <div class="col-md-4 mb-3 zfi-stat-column">

                                <div class="zfi-stat-card">

                                    <span class="zfi-stat-value">
                                        {{
                                            $alumni
                                                ->pluck('location')
                                                ->filter()
                                                ->unique()
                                                ->count()
                                        }}
                                    </span>


                                    <span class="zfi-stat-label">
                                        Locations Represented
                                    </span>

                                </div>

                            </div>



                            {{-- COHORTS --}}

                            <div class="col-md-4 mb-3 zfi-stat-column">

                                <div class="zfi-stat-card">

                                    <span class="zfi-stat-value">
                                        {{ $graduationYears->count() }}
                                    </span>


                                    <span class="zfi-stat-label">
                                        Featured Cohorts
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ALUMNI DIRECTORY
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        aria-labelledby="alumni-directory-title"
    >

        <div class="container">


            {{-- SECTION HEADING --}}

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Meet the Community
                </span>


                <h2
                    class="zfi-section-title"
                    id="alumni-directory-title"
                >
                    ZFI Fellow Stories
                </h2>


                <p class="zfi-section-description">
                    Explore alumni stories and filter the community
                    by fellowship cohort or search by name, location,
                    program, organization, or professional interest.
                </p>

            </div>



            {{-- =================================================
                 FILTERS + SEARCH
            ================================================== --}}

            <div class="zfi-alumni-toolbar">


                {{-- COHORT FILTERS --}}

                <div
                    class="zfi-alumni-filters"
                    aria-label="Filter alumni by cohort"
                >

                    <button
                        class="zfi-alumni-filter is-active"
                        type="button"
                        data-filter="all"
                    >
                        All Alumni
                    </button>


                    @foreach ($graduationYears as $year)

                        <button
                            class="zfi-alumni-filter"
                            type="button"
                            data-filter="{{ $year }}"
                        >
                            {{ $year }}
                        </button>

                    @endforeach

                </div>



                {{-- SEARCH --}}

                <label class="zfi-alumni-search">

                    <span class="sr-only">
                        Search alumni
                    </span>


                    <i
                        class="fa fa-search"
                        aria-hidden="true"
                    ></i>


                    <input
                        id="alumniSearch"
                        type="search"
                        placeholder="Search alumni..."
                        autocomplete="off"
                    >

                </label>

            </div>



            {{-- =================================================
                 ALUMNI GRID
            ================================================== --}}

            <div
                class="row zfi-alumni-row"
                id="alumniGrid"
            >

                @forelse ($alumni as $item)


                    @php

                        /*
                        |--------------------------------------------------------------------------
                        | Generate initials
                        |--------------------------------------------------------------------------
                        */

                        $initials = collect(
                            preg_split(
                                '/\s+/',
                                trim($item->name)
                            )
                        )
                        ->filter()
                        ->take(2)
                        ->map(
                            fn ($part) =>
                                mb_strtoupper(
                                    mb_substr($part, 0, 1)
                                )
                        )
                        ->implode('');


                        /*
                        |--------------------------------------------------------------------------
                        | Searchable content
                        |--------------------------------------------------------------------------
                        */

                        $searchText = collect([
                            $item->name,
                            $item->location,
                            $item->program,
                            $item->department,
                            $item->job_title,
                            $item->company,
                            $item->graduation_year,
                            $item->story_title,
                            $item->short_description,
                        ])
                        ->filter()
                        ->implode(' ');

                    @endphp



                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-alumni-column
                            alumni-card-wrapper
                        "
                        data-cohort="{{ $item->graduation_year }}"
                        data-search="{{
                            \Illuminate\Support\Str::lower(
                                $searchText
                            )
                        }}"
                    >

                        <article class="zfi-alumni-card">


                            {{-- =====================================
                                 CARD HEADER
                            ====================================== --}}

                            <div class="zfi-alumni-card-header">


                                {{-- AVATAR / IMAGE --}}

                                <span
                                    class="zfi-alumni-avatar"

                                    @if ($item->image)

                                        style="
                                            background-image:
                                                url('{{ asset(
                                                    'templates/images/alumni/' .
                                                    $item->image
                                                ) }}');

                                            background-position: center;
                                            background-size: cover;
                                            background-repeat: no-repeat;
                                        "

                                    @endif

                                    aria-label="{{ $item->name }}"
                                >

                                    @unless ($item->image)

                                        {{ $initials }}

                                    @endunless

                                </span>



                                {{-- BASIC PROFILE --}}

                                <div class="zfi-alumni-header-content">

                                    <h3>
                                        {{ $item->name }}
                                    </h3>


                                    <p class="zfi-alumni-program">

                                        {{
                                            $item->program
                                                ?: 'ZFI Fellow'
                                        }}


                                        @if ($item->graduation_year)

                                            · {{ $item->graduation_year }}

                                        @endif

                                    </p>


                                    @if ($item->location)

                                        <span class="zfi-alumni-location">

                                            <i
                                                class="fa fa-map-marker"
                                                aria-hidden="true"
                                            ></i>

                                            {{ $item->location }}

                                        </span>

                                    @endif

                                </div>

                            </div>



                            {{-- =====================================
                                 CARD CONTENT
                            ====================================== --}}

                            <div class="zfi-alumni-card-body">


                                {{-- PROFESSIONAL INFORMATION --}}

                                @if (
                                    $item->job_title ||
                                    $item->company ||
                                    $item->department
                                )

                                    <div class="zfi-alumni-professional-info">


                                        @if ($item->job_title)

                                            <p class="zfi-alumni-position">
                                                {{ $item->job_title }}
                                            </p>

                                        @elseif ($item->department)

                                            <p class="zfi-alumni-position">
                                                {{ $item->department }}
                                            </p>

                                        @endif



                                        @if ($item->company)

                                            <p class="zfi-alumni-company">

                                                <i
                                                    class="fa fa-building-o mr-1"
                                                    aria-hidden="true"
                                                ></i>

                                                {{ $item->company }}

                                            </p>

                                        @elseif (
                                            $item->department &&
                                            $item->job_title
                                        )

                                            <p class="zfi-alumni-company">
                                                {{ $item->department }}
                                            </p>

                                        @endif

                                    </div>

                                @endif



                                {{-- SHORT DESCRIPTION --}}

                                @if ($item->short_description)

                                    <p class="zfi-alumni-summary">

                                        {{
                                            $item->short_description
                                        }}

                                    </p>

                                @elseif ($item->story)

                                    <p class="zfi-alumni-summary">

                                        {{
                                            \Illuminate\Support\Str::limit(
                                                strip_tags(
                                                    $item->story
                                                ),
                                                210
                                            )
                                        }}

                                    </p>

                                @else

                                    <p class="zfi-alumni-summary">

                                        {{ $item->name }} is part of
                                        the growing ZFI alumni community,
                                        applying knowledge and leadership
                                        through professional and
                                        humanitarian service.

                                    </p>

                                @endif

                            </div>



                            {{-- =====================================
                                 FULL STORY
                            ====================================== --}}

                            @if (
                                $item->story ||
                                $item->story_title ||
                                $item->quote
                            )

                                <details class="zfi-alumni-details">

                                    <summary>
                                        Read Full Story
                                    </summary>


                                    <div class="zfi-alumni-story">


                                        @if ($item->story_title)

                                            <p class="zfi-alumni-story-title">

                                                {{
                                                    $item->story_title
                                                }}

                                            </p>

                                        @endif



                                        @if ($item->story)

                                            <p>

                                                {!!
                                                    nl2br(
                                                        e(
                                                            $item->story
                                                        )
                                                    )
                                                !!}

                                            </p>

                                        @endif



                                        @if ($item->quote)

                                            <p class="zfi-alumni-quote">

                                                “{{ $item->quote }}”

                                            </p>

                                        @endif

                                    </div>

                                </details>

                            @endif

                        </article>

                    </div>


                @empty


                    {{-- =========================================
                         DATABASE EMPTY
                    ========================================== --}}

                    <div class="col-12">

                        <div class="zfi-alumni-empty is-visible">

                            <i
                                class="fa fa-users"
                                aria-hidden="true"
                            ></i>


                            <h3>
                                Alumni Stories Coming Soon
                            </h3>


                            <p>
                                Featured ZFI alumni profiles will
                                be available here soon.
                            </p>

                        </div>

                    </div>


                @endforelse

            </div>



            {{-- =================================================
                 SEARCH EMPTY RESULT
            ================================================== --}}

            @if ($alumni->count() > 0)

                <div
                    class="zfi-alumni-empty"
                    id="alumniEmpty"
                >

                    <i
                        class="fa fa-search"
                        aria-hidden="true"
                    ></i>


                    <h3>
                        No Alumni Found
                    </h3>


                    <p>
                        No alumni match your selected cohort
                        or search criteria.
                    </p>

                </div>

            @endif

        </div>

    </section>



    {{-- =========================================================
         FINAL CTA
    ========================================================== --}}

    <section class="zfi-final-section">

        <div class="container">

            <div class="zfi-final-box">

                <div class="zfi-final-content">

                    <span class="zfi-section-label">
                        Voice of ZFI
                    </span>


                    <h2>
                        Alumni Stories & Success
                    </h2>


                    <p>
                        Our graduates form a global community of
                        researchers, nonprofit professionals, educators,
                        advocates, and humanitarian leaders committed
                        to serving communities and strengthening
                        institutions.
                    </p>

                </div>


                <a
                    href="{{ url('/contact-us') }}"
                    class="zfi-button"
                >

                    Connect With ZFI

                    <i
                        class="fa fa-arrow-right"
                        aria-hidden="true"
                    ></i>

                </a>

            </div>

        </div>

    </section>

</main>


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')


{{-- =============================================================
     ALUMNI FILTER + SEARCH

     Required functionality only.
     Scroll reveal animation has been removed.
============================================================= --}}

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const filters =
                document.querySelectorAll(
                    '.zfi-alumni-filter'
                );


            const search =
                document.getElementById(
                    'alumniSearch'
                );


            const cards =
                Array.from(
                    document.querySelectorAll(
                        '.alumni-card-wrapper'
                    )
                );


            const empty =
                document.getElementById(
                    'alumniEmpty'
                );


            let activeFilter = 'all';



            /* =====================================================
               UPDATE ALUMNI RESULTS
            ====================================================== */

            function updateAlumni() {

                if (!search) {
                    return;
                }


                const query =
                    search
                        .value
                        .trim()
                        .toLowerCase();


                let visibleCount = 0;



                cards.forEach(
                    function (card) {

                        const cardCohort =
                            String(
                                card.dataset.cohort || ''
                            );


                        const searchableContent =
                            String(
                                card.dataset.search || ''
                            ).toLowerCase();



                        /* Cohort filter */

                        const cohortMatch =
                            activeFilter === 'all' ||
                            cardCohort === activeFilter;



                        /* Search */

                        const contentMatch =
                            !query ||
                            searchableContent.includes(
                                query
                            ) ||
                            card
                                .textContent
                                .toLowerCase()
                                .includes(query);



                        /* Final visibility */

                        const shouldShow =
                            cohortMatch &&
                            contentMatch;


                        card.hidden =
                            !shouldShow;


                        if (shouldShow) {
                            visibleCount++;
                        }

                    }
                );



                /* Empty result */

                if (empty) {

                    empty.classList.toggle(
                        'is-visible',
                        visibleCount === 0
                    );

                }

            }



            /* =====================================================
               COHORT FILTER BUTTONS
            ====================================================== */

            filters.forEach(
                function (button) {

                    button.addEventListener(
                        'click',
                        function () {


                            filters.forEach(
                                function (item) {

                                    item.classList.remove(
                                        'is-active'
                                    );

                                }
                            );


                            this.classList.add(
                                'is-active'
                            );


                            activeFilter =
                                String(
                                    this.dataset.filter
                                );


                            updateAlumni();

                        }
                    );

                }
            );



            /* =====================================================
               LIVE SEARCH
            ====================================================== */

            if (search) {

                search.addEventListener(
                    'input',
                    updateAlumni
                );

            }

        }
    );

</script>

</body>
</html>