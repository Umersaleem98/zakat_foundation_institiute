@include('layouts.home.head')

<title>Professional Doctorate in Humanitarian Leadership | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI PROFESSIONAL DOCTORATE PAGE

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
            url("{{ asset('templates/images/banners/Banner-8.jpg-scaled.jpeg') }}");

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
        max-width: 950px;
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
        max-width: 950px;

        margin: 0 0 15px;

        color: var(--zfi-white);

        font-size: clamp(36px, 5vw, 56px);
        font-weight: 700;
        line-height: 1.1;
    }


    .zfi-page-header p {
        max-width: 760px;

        margin: 0;

        color: rgba(255, 255, 255, 0.88);

        font-size: 17px;
        line-height: 1.7;
    }


    /* =========================================================
       STICKY PROGRAM NAVIGATION
    ========================================================== */

    .zfi-program-nav-wrapper {
        position: sticky;
        top: 0;
        z-index: 100;

        background: rgba(255, 255, 255, 0.97);

        border-bottom: 1px solid var(--zfi-border);

        box-shadow: 0 5px 18px rgba(12, 74, 121, 0.05);

        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }


    .zfi-program-nav {
        display: flex;
        align-items: center;
        gap: 6px;

        margin: 0;
        padding: 10px 0;

        overflow-x: auto;

        scrollbar-width: thin;
    }


    .zfi-program-nav a {
        flex: 0 0 auto;

        padding: 9px 13px;

        color: var(--zfi-text);

        border-radius: 7px;

        font-size: 12px;
        font-weight: 600;

        text-decoration: none;

        transition:
            color 0.3s ease,
            background-color 0.3s ease;
    }


    .zfi-program-nav a:hover {
        color: var(--zfi-primary);
        background: var(--zfi-light);
    }


    /* =========================================================
       COMMON SECTIONS
    ========================================================== */

    .zfi-section {
        padding: 85px 0;

        scroll-margin-top: 80px;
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
       BUTTONS
    ========================================================== */

    .zfi-button {
        min-height: 44px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        padding: 11px 18px;

        border-radius: 8px;

        font-size: 11px;
        font-weight: 700;

        text-decoration: none !important;

        transition:
            transform 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease,
            color 0.3s ease;
    }


    .zfi-button:hover {
        transform: translateY(-2px);
    }


    .zfi-button-primary {
        color: var(--zfi-white) !important;
        background: var(--zfi-primary);

        border: 1px solid var(--zfi-primary);
    }


    .zfi-button-primary:hover {
        color: var(--zfi-white) !important;
        background: var(--zfi-accent);

        border-color: var(--zfi-accent);
    }


    /* =========================================================
       OVERVIEW
    ========================================================== */

    .zfi-overview-content p {
        margin-bottom: 18px;

        color: var(--zfi-text);

        font-size: 15px;
        line-height: 1.9;
    }


    /* =========================================================
       PROGRAM STATS
    ========================================================== */

    .zfi-program-stats {
        margin-top: 30px;
    }


    .zfi-stat-card {
        height: 100%;

        padding: 23px 18px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 14px;

        box-shadow: 0 8px 24px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-stat-card:hover {
        transform: translateY(-4px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 14px 30px rgba(12, 74, 121, 0.09);
    }


    .zfi-stat-value {
        display: block;

        margin-bottom: 7px;

        color: var(--zfi-accent);

        font-size: 29px;
        font-weight: 700;
        line-height: 1;
    }


    .zfi-stat-card span:last-child {
        color: var(--zfi-text);

        font-size: 12px;
        font-weight: 600;
    }


    /* =========================================================
       DOCTORAL FOCUS CARD
    ========================================================== */

    .zfi-focus-card {
        position: relative;

        padding: 34px 31px;

        overflow: hidden;

        background: var(--zfi-primary);

        border-radius: 20px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-focus-card::before {
        content: "";

        position: absolute;
        right: -80px;
        top: -80px;

        width: 220px;
        height: 220px;

        background: rgba(130, 178, 149, 0.15);

        border-radius: 50%;
    }


    .zfi-focus-content {
        position: relative;
        z-index: 2;
    }


    .zfi-focus-label {
        display: inline-block;

        margin-bottom: 15px;

        color: var(--zfi-secondary);

        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-focus-card h3 {
        margin-bottom: 15px;

        color: var(--zfi-white);

        font-size: 25px;
        font-weight: 700;
        line-height: 1.4;
    }


    .zfi-focus-card p {
        color: rgba(255, 255, 255, 0.80);

        font-size: 13px;
        line-height: 1.8;
    }


    .zfi-focus-list {
        list-style: none;

        margin: 20px 0 25px;
        padding: 0;
    }


    .zfi-focus-list li {
        position: relative;

        margin-bottom: 9px;
        padding-left: 26px;

        color: rgba(255, 255, 255, 0.86);

        font-size: 13px;
        line-height: 1.65;
    }


    .zfi-focus-list li::before {
        content: "✓";

        position: absolute;
        left: 0;

        color: var(--zfi-secondary);

        font-weight: 700;
    }


    .zfi-focus-card .zfi-button {
        color: var(--zfi-primary) !important;
        background: var(--zfi-secondary);

        border: 1px solid var(--zfi-secondary);
    }


    .zfi-focus-card .zfi-button:hover {
        background: var(--zfi-white);

        border-color: var(--zfi-white);
    }


    /* =========================================================
       ADMISSIONS
    ========================================================== */

    .zfi-info-card {
        height: 100%;

        padding: 30px 27px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 17px;

        box-shadow: 0 10px 30px rgba(12, 74, 121, 0.05);
    }


    .zfi-info-card h3 {
        margin-bottom: 12px;

        color: var(--zfi-primary);

        font-size: 21px;
        font-weight: 700;
    }


    .zfi-info-card p {
        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.75;
    }


    /* =========================================================
       CHECKLIST
    ========================================================== */

    .zfi-checklist {
        list-style: none;

        margin: 18px 0 0;
        padding: 0;
    }


    .zfi-checklist li {
        position: relative;

        margin-bottom: 11px;
        padding: 14px 15px 14px 45px;

        color: var(--zfi-text);
        background: var(--zfi-light);

        border-radius: 10px;

        font-size: 13px;
        line-height: 1.7;
    }


    .zfi-checklist li:last-child {
        margin-bottom: 0;
    }


    .zfi-checklist li::before {
        content: "✓";

        position: absolute;
        left: 15px;
        top: 15px;

        width: 21px;
        height: 21px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-white);
        background: var(--zfi-secondary);

        border-radius: 50%;

        font-size: 11px;
        font-weight: 700;
    }


    /* =========================================================
       ADMISSION NOTE
    ========================================================== */

    .zfi-admission-note {
        margin-top: 30px;
        padding: 24px 26px;

        color: var(--zfi-text);
        background: var(--zfi-soft-green);

        border: 1px solid rgba(130, 178, 149, 0.30);
        border-left: 5px solid var(--zfi-secondary);
        border-radius: 0 15px 15px 0;

        font-size: 13px;
        line-height: 1.8;
    }


    .zfi-admission-note strong {
        color: var(--zfi-primary);
    }


    /* =========================================================
       WHO SHOULD APPLY
    ========================================================== */

    .zfi-audience-card {
        height: 100%;

        padding: 25px 22px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 15px;

        box-shadow: 0 8px 25px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-audience-card:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 16px 32px rgba(12, 74, 121, 0.09);
    }


    .zfi-audience-number {
        width: 40px;
        height: 40px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 16px;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 10px;

        font-size: 11px;
        font-weight: 700;
    }


    .zfi-audience-card h3 {
        margin: 0;

        color: var(--zfi-primary);

        font-size: 16px;
        font-weight: 700;
        line-height: 1.55;
    }


    /* =========================================================
       TABLES
    ========================================================== */

    .zfi-table-card {
        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 17px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-table-responsive {
        width: 100%;

        overflow-x: auto;
    }


    .zfi-table {
        width: 100%;
        min-width: 720px;

        margin: 0;

        border-collapse: collapse;
    }


    .zfi-table thead {
        background: var(--zfi-primary);
    }


    .zfi-table th {
        padding: 16px 17px;

        color: var(--zfi-white);

        border: 0;

        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;

        vertical-align: middle;
    }


    .zfi-table td {
        padding: 16px 17px;

        color: var(--zfi-text);

        border-bottom: 1px solid var(--zfi-border);

        font-size: 13px;
        line-height: 1.6;

        vertical-align: top;
    }


    .zfi-table tbody tr:nth-child(even) {
        background: #fafcfd;
    }


    .zfi-table tbody tr:hover {
        background: var(--zfi-soft-green);
    }


    .zfi-table tbody tr:last-child td {
        border-bottom: 0;
    }


    .zfi-table td:first-child {
        color: var(--zfi-accent);

        font-weight: 700;
    }


    .zfi-table-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;

        padding: 17px 19px;

        color: var(--zfi-primary);
        background: #f0f5f8;

        border-top: 1px solid var(--zfi-border);

        font-size: 12px;
        font-weight: 700;
    }


    /* =========================================================
       CURRICULUM YEAR TABS
    ========================================================== */

    .zfi-year-tabs {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 9px;

        margin-bottom: 28px;
    }


    .zfi-year-tab {
        min-width: 105px;

        padding: 11px 18px;

        color: var(--zfi-text);
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 8px;

        font-family: inherit;
        font-size: 12px;
        font-weight: 700;

        cursor: pointer;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-year-tab:hover {
        color: var(--zfi-primary);

        border-color: var(--zfi-secondary);

        transform: translateY(-2px);
    }


    .zfi-year-tab.is-active {
        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-color: var(--zfi-primary);
    }


    .zfi-year-panel {
        display: none;
    }


    .zfi-year-panel.is-active {
        display: block;
    }


    /* =========================================================
       ARP / DISSERTATION
    ========================================================== */

    .zfi-arp-card {
        height: 100%;

        padding: 26px 20px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 14px;

        box-shadow: 0 8px 24px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-arp-card:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 16px 32px rgba(12, 74, 121, 0.09);
    }


    .zfi-arp-card strong {
        display: block;

        margin-bottom: 8px;

        color: var(--zfi-primary);

        font-size: 15px;
        font-weight: 700;
        line-height: 1.5;
    }


    .zfi-arp-card span {
        color: var(--zfi-accent);

        font-size: 12px;
        font-weight: 700;
    }


    /* =========================================================
       FINAL CTA
    ========================================================== */

    .zfi-final-application {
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


    .zfi-final-box h2 {
        margin: 0 0 8px;

        color: var(--zfi-primary);

        font-size: clamp(25px, 3vw, 34px);
        font-weight: 700;
    }


    .zfi-final-box p {
        max-width: 700px;

        margin: 0;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.75;
    }


    .zfi-final-box .zfi-button {
        flex-shrink: 0;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-focus-card {
            margin-top: 35px;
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
            font-size: 36px;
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


        .zfi-info-card {
            padding: 25px 21px;
        }


        .zfi-focus-card {
            padding: 28px 23px;
        }


        .zfi-final-application {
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
            font-size: 30px;
        }


        .zfi-breadcrumb {
            font-size: 10px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-stat-card,
        .zfi-audience-card,
        .zfi-info-card,
        .zfi-table-card,
        .zfi-arp-card {
            border-radius: 13px;
        }


        .zfi-year-tab {
            flex: 1 1 100px;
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
        aria-labelledby="doctorate-page-title"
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

                    <a href="{{ url('/programs') }}">
                        Programs
                    </a>

                    <span class="separator">
                        /
                    </span>

                    <strong>
                        Professional Doctorate
                    </strong>

                </nav>


                <h1 id="doctorate-page-title">
                    Professional Doctorate in Humanitarian Leadership
                </h1>


                <p>
                    Transform professional experience and empirical
                    research into practical, evidence-informed solutions
                    for humanitarian leadership and the wider social-good
                    sector.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PROGRAM NAVIGATION
    ========================================================== --}}

    <div class="zfi-program-nav-wrapper">

        <div class="container">

            <nav
                class="zfi-program-nav"
                aria-label="Program page navigation"
            >

                <a href="#overview">
                    Overview
                </a>

                <a href="#admissions">
                    Admissions
                </a>

                <a href="#audience">
                    Who Should Apply
                </a>

                <a href="#timeline">
                    Timeline
                </a>

                <a href="#curriculum">
                    Curriculum
                </a>

                <a href="#arp">
                    ARP
                </a>

            </nav>

        </div>

    </div>



    {{-- =========================================================
         OVERVIEW
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="overview"
    >

        <div class="container">

            <div class="row align-items-start">


                {{-- =============================================
                     OVERVIEW CONTENT
                ============================================== --}}

                <div class="col-lg-7">

                    <div class="zfi-overview-content">

                        <span class="zfi-section-label">
                            Program Structure
                        </span>


                        <h2 class="zfi-section-title">
                            Research That Advances Professional Practice
                        </h2>


                        <p>
                            This 48-credit, three-year doctoral program
                            combines coursework, research, and real-world
                            application.
                        </p>


                        <p>
                            The first two years focus primarily on
                            coursework while students develop their
                            Applied Research Projects (ARP). The third
                            year centers on completing the ARP with
                            guidance from a faculty committee.
                        </p>


                        <p>
                            The program is designed for professionals
                            who want to bring empirical research into
                            the world, connect scholarship with their
                            professional experience, and create
                            practical solutions to humanitarian
                            challenges.
                        </p>



                        {{-- =====================================
                             PROGRAM STATS
                        ====================================== --}}

                        <div class="zfi-program-stats">

                            <div class="row">


                                <div class="col-md-4 mb-3">

                                    <div class="zfi-stat-card">

                                        <span class="zfi-stat-value">
                                            48
                                        </span>

                                        <span>
                                            Total Credits
                                        </span>

                                    </div>

                                </div>


                                <div class="col-md-4 mb-3">

                                    <div class="zfi-stat-card">

                                        <span
                                            class="zfi-stat-value"
                                            style="color: #82B295;"
                                        >
                                            3
                                        </span>

                                        <span>
                                            Years
                                        </span>

                                    </div>

                                </div>


                                <div class="col-md-4 mb-3">

                                    <div class="zfi-stat-card">

                                        <span class="zfi-stat-value">
                                            ARP
                                        </span>

                                        <span>
                                            Applied Research Project
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- =============================================
                     DOCTORAL FOCUS
                ============================================== --}}

                <div class="col-lg-5">

                    <aside class="zfi-focus-card">

                        <div class="zfi-focus-content">

                            <span class="zfi-focus-label">
                                Doctoral Pathway
                            </span>


                            <h3>
                                Join the Future of Humanitarian Leadership
                            </h3>


                            <p>
                                Merge research, professional experience,
                                and applied problem-solving to create
                                meaningful change.
                            </p>


                            <ul class="zfi-focus-list">

                                <li>
                                    Advanced humanitarian scholarship
                                </li>

                                <li>
                                    Research methods and data analysis
                                </li>

                                <li>
                                    Policy and practice translation
                                </li>

                                <li>
                                    Faculty-supported applied research
                                </li>

                            </ul>


                            <a
                                href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=32"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-button"
                            >

                                Apply Now

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </aside>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ADMISSIONS
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="admissions"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Professional Doctorate
                </span>


                <h2 class="zfi-section-title">
                    Admission Requirements
                </h2>


                <p class="zfi-section-description">
                    Applicants should demonstrate graduate-level
                    preparation, leadership experience, and a strong
                    commitment to advancing social good.
                </p>

            </div>



            <div class="row align-items-stretch">


                {{-- ELIGIBILITY --}}

                <div class="col-lg-5 mb-4">

                    <div class="zfi-info-card">

                        <h3>
                            Eligibility
                        </h3>


                        <ul class="zfi-checklist">

                            <li>
                                A bachelor's degree.
                            </li>

                            <li>
                                A graduate degree in any field, such
                                as an MA, MS, MPA, MPP, JD, MBA,
                                MSW, or another doctoral degree.
                            </li>

                            <li>
                                A minimum of five years of demonstrated
                                leadership experience.
                            </li>

                            <li>
                                A record of commitment to advancing
                                social good through professional
                                or personal work.
                            </li>

                            <li>
                                International applicants must
                                demonstrate English proficiency
                                with a passing score.
                            </li>

                        </ul>

                    </div>

                </div>



                {{-- APPLICATION CHECKLIST --}}

                <div class="col-lg-7 mb-4">

                    <div class="zfi-info-card">

                        <h3>
                            Application Checklist
                        </h3>


                        <ul class="zfi-checklist">

                            <li>
                                Academic credentials and transcripts
                                from every college or university attended.
                            </li>

                            <li>
                                Resume or Curriculum Vitae.
                            </li>

                            <li>
                                Personal Statement.
                            </li>

                            <li>
                                Three letters of reference addressing
                                leadership ability and potential for
                                academic success in the DHL.
                            </li>

                            <li>
                                An Applied Research Project proposal
                                showing how empirical research,
                                scholarship, and data will produce
                                actionable insights for philanthropy
                                and nonprofit practice.
                            </li>

                        </ul>


                        <p class="mt-4">
                            International transcripts must be evaluated
                            by WES or ECE. Upload the evaluation in
                            place of the original transcripts.
                        </p>


                        <a
                            href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=32"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="zfi-button zfi-button-primary mt-2"
                        >

                            Start Application

                            <i
                                class="fa fa-arrow-right"
                                aria-hidden="true"
                            ></i>

                        </a>

                    </div>

                </div>

            </div>



            {{-- ENTRANCE EXAM NOTE --}}

            <div class="zfi-admission-note">

                <strong>
                    Entrance examination:
                </strong>

                No GRE or other graduate entrance examination is
                required, although applicants may submit scores if
                they wish. Applicants without a graduate degree may
                consider the ZFI Master of Arts in Humanitarian
                Leadership.

            </div>

        </div>

    </section>



    {{-- =========================================================
         WHO SHOULD APPLY
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="audience"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Ideal Candidates
                </span>


                <h2 class="zfi-section-title">
                    Who Should Apply?
                </h2>


                <p class="zfi-section-description">
                    The program is intended for experienced
                    professionals and change-makers seeking to
                    create measurable impact through applied research.
                </p>

            </div>



            <div class="row">


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-audience-card">

                        <div class="zfi-audience-number">
                            01
                        </div>

                        <h3>
                            Mid- to senior-level professionals
                        </h3>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-audience-card">

                        <div class="zfi-audience-number">
                            02
                        </div>

                        <h3>
                            Humanitarian, development, and
                            social movement practitioners
                        </h3>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-audience-card">

                        <div class="zfi-audience-number">
                            03
                        </div>

                        <h3>
                            Leaders in philanthropy,
                            nonprofits, and foundations
                        </h3>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-audience-card">

                        <div class="zfi-audience-number">
                            04
                        </div>

                        <h3>
                            Policy professionals addressing
                            global social issues
                        </h3>

                    </article>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ADMISSION TIMELINE
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="timeline"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Summer 2026 Admission
                </span>


                <h2 class="zfi-section-title">
                    Admission Timeline
                </h2>


                <p class="zfi-section-description">
                    Professional Doctorate in Humanitarian Leadership
                </p>

            </div>



            <div class="zfi-table-card">

                <div class="zfi-table-responsive">

                    <table class="zfi-table">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>
                                    Milestone / Activity
                                </th>

                                <th>
                                    Date / Deadline
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr>
                                <td>1</td>
                                <td>Admission Applications</td>
                                <td>Open</td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>Application Submission Deadline</td>
                                <td>March 15, 2026 (Sunday)</td>
                            </tr>

                            <tr>
                                <td>3</td>
                                <td>Admission Committee Review & Interviews</td>
                                <td>March 20 – April 10, 2026</td>
                            </tr>

                            <tr>
                                <td>4</td>
                                <td>Issuance of Provisional Admission Offers</td>
                                <td>April 15, 2026 (Wednesday)</td>
                            </tr>

                            <tr>
                                <td>5</td>
                                <td>Commitment Deposit Due</td>
                                <td>April 25, 2026 (Saturday)</td>
                            </tr>

                            <tr>
                                <td>6</td>
                                <td>Issuance of Admission Confirmations</td>
                                <td>May 5, 2026 (Tuesday)</td>
                            </tr>

                            <tr>
                                <td>7</td>
                                <td>Orientation</td>
                                <td>May 15, 2026 (Friday)</td>
                            </tr>

                            <tr>
                                <td>8</td>
                                <td>Summer 2026 Term Commences</td>
                                <td>May 24, 2026 (Sunday) — Tentative</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         CURRICULUM
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="curriculum"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    48-Credit Degree Plan
                </span>


                <h2 class="zfi-section-title">
                    Program Curriculum
                </h2>


                <p class="zfi-section-description">
                    Explore the Professional Doctorate curriculum
                    by academic year.
                </p>

            </div>



            {{-- YEAR TABS --}}

            <div
                class="zfi-year-tabs"
                role="tablist"
                aria-label="Curriculum years"
            >

                <button
                    class="zfi-year-tab is-active"
                    type="button"
                    data-year="zfi-year-1"
                    role="tab"
                    aria-selected="true"
                >
                    Year 1
                </button>


                <button
                    class="zfi-year-tab"
                    type="button"
                    data-year="zfi-year-2"
                    role="tab"
                    aria-selected="false"
                >
                    Year 2
                </button>


                <button
                    class="zfi-year-tab"
                    type="button"
                    data-year="zfi-year-3"
                    role="tab"
                    aria-selected="false"
                >
                    Year 3
                </button>

            </div>



            {{-- =================================================
                 YEAR 1
            ================================================== --}}

            <div
                class="zfi-year-panel is-active"
                id="zfi-year-1"
            >

                <div class="zfi-table-card">

                    <div class="zfi-table-responsive">

                        <table class="zfi-table">

                            <thead>

                                <tr>

                                    <th>#</th>

                                    <th>
                                        Year 1 Course
                                    </th>

                                    <th>
                                        Credits
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td>The Landscape of the Humanitarian Sector</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>Humanitarian Leadership Practices</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>Humanitarian Leadership, Justice, and Ethics</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>History of Humanitarianism</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>5</td>
                                    <td>Research Methods I — Qualitative</td>
                                    <td>3 credits</td>
                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <div class="zfi-table-summary">

                        <span>
                            Year 1 Total
                        </span>

                        <span>
                            15 Credits
                        </span>

                    </div>

                </div>

            </div>



            {{-- =================================================
                 YEAR 2
            ================================================== --}}

            <div
                class="zfi-year-panel"
                id="zfi-year-2"
            >

                <div class="zfi-table-card">

                    <div class="zfi-table-responsive">

                        <table class="zfi-table">

                            <thead>

                                <tr>

                                    <th>#</th>

                                    <th>
                                        Year 2 Course
                                    </th>

                                    <th>
                                        Credits
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td>Waqf Development and Management</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>Grassroots Humanitarian Leadership</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>The Global Humanitarian Sector</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>Islamic Finance and Humanitarianism</td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>5</td>
                                    <td>
                                        Research Methods II — Case Studies
                                        and Institutional Histories
                                    </td>
                                    <td>3 credits</td>
                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <div class="zfi-table-summary">

                        <span>
                            Year 2 Total
                        </span>

                        <span>
                            15 Credits
                        </span>

                    </div>

                </div>

            </div>



            {{-- =================================================
                 YEAR 3
            ================================================== --}}

            <div
                class="zfi-year-panel"
                id="zfi-year-3"
            >

                <div class="zfi-table-card">

                    <div class="zfi-table-responsive">

                        <table class="zfi-table">

                            <thead>

                                <tr>

                                    <th>#</th>

                                    <th>
                                        Year 3 Course
                                    </th>

                                    <th>
                                        Credits
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td>
                                        Research Methods III —
                                        Quantitative and Data Science
                                    </td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>
                                        Humanitarian Leadership and Public Policy
                                    </td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>
                                        Research to Policy/Practice Project I
                                    </td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>
                                        Research to Policy/Practice Project II
                                    </td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>5</td>
                                    <td>
                                        Research to Policy/Practice Project III
                                    </td>
                                    <td>3 credits</td>
                                </tr>

                                <tr>
                                    <td>6</td>
                                    <td>
                                        Research to Policy/Practice Project IV
                                    </td>
                                    <td>3 credits</td>
                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <div class="zfi-table-summary">

                        <span>
                            Year 3 Total
                        </span>

                        <span>
                            18 Credits
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ARP / DISSERTATION
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="arp"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Applied Research Project
                </span>


                <h2 class="zfi-section-title">
                    ARP / Dissertation Requirements
                </h2>


                <p class="zfi-section-description">
                    The final applied research portfolio translates
                    rigorous inquiry into policy and practice outputs
                    that can contribute directly to humanitarian
                    leadership and professional practice.
                </p>

            </div>



            <div class="row justify-content-center">


                <div class="col-lg col-md-4 col-sm-6 mb-4">

                    <article class="zfi-arp-card">

                        <strong>
                            Problem Statement
                        </strong>

                        <span>
                            2,000–2,500 words
                        </span>

                    </article>

                </div>


                <div class="col-lg col-md-4 col-sm-6 mb-4">

                    <article class="zfi-arp-card">

                        <strong>
                            Literature Review
                        </strong>

                        <span>
                            3,000–3,500 words
                        </span>

                    </article>

                </div>


                <div class="col-lg col-md-4 col-sm-6 mb-4">

                    <article class="zfi-arp-card">

                        <strong>
                            Case Study
                        </strong>

                        <span>
                            7,000 words
                        </span>

                    </article>

                </div>


                <div class="col-lg col-md-4 col-sm-6 mb-4">

                    <article class="zfi-arp-card">

                        <strong>
                            Policy Brief
                        </strong>

                        <span>
                            5,000 words
                        </span>

                    </article>

                </div>


                <div class="col-lg col-md-4 col-sm-6 mb-4">

                    <article class="zfi-arp-card">

                        <strong>
                            Practice Brief
                        </strong>

                        <span>
                            5,000 words
                        </span>

                    </article>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FINAL APPLICATION
    ========================================================== --}}

    <section class="zfi-final-application">

        <div class="container">

            <div class="zfi-final-box">

                <div>

                    <span class="zfi-section-label">
                        Professional Doctorate
                    </span>


                    <h2>
                        Start Your Doctoral Journey
                    </h2>


                    <p>
                        Bring research and professional experience
                        together to develop practical, evidence-informed
                        solutions for humanitarian leadership and the
                        wider social-good sector.
                    </p>

                </div>


                <a
                    href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=32"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="zfi-button zfi-button-primary"
                >

                    Apply Now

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
     CURRICULUM TAB FUNCTIONALITY
     Only required JavaScript retained on this page
============================================================= --}}

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const tabs = document.querySelectorAll('.zfi-year-tab');
        const panels = document.querySelectorAll('.zfi-year-panel');


        tabs.forEach(function (tab) {

            tab.addEventListener('click', function () {


                /* Remove active state */

                tabs.forEach(function (currentTab) {

                    currentTab.classList.remove('is-active');

                    currentTab.setAttribute(
                        'aria-selected',
                        'false'
                    );

                });


                panels.forEach(function (panel) {

                    panel.classList.remove('is-active');

                });


                /* Activate clicked tab */

                this.classList.add('is-active');

                this.setAttribute(
                    'aria-selected',
                    'true'
                );


                /* Activate corresponding year */

                const targetPanel = document.getElementById(
                    this.dataset.year
                );


                if (targetPanel) {

                    targetPanel.classList.add('is-active');

                }

            });

        });

    });

</script>

</body>
</html>