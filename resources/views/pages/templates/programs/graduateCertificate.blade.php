@include('layouts.home.head')

<title>Graduate Certificate in Humanitarian Leadership | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI GRADUATE CERTIFICATE PAGE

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
            url("{{ asset('templates/images/banners/Banner-5.jpg-scaled.jpeg') }}");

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
        max-width: 850px;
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
       PAGE TITLE
    ========================================================== */

    .zfi-page-header h1 {
        max-width: 850px;

        margin: 0 0 15px;

        color: var(--zfi-white);

        font-size: clamp(38px, 5vw, 58px);
        font-weight: 700;
        line-height: 1.1;
    }


    .zfi-page-header p {
        max-width: 720px;

        margin: 0;

        color: rgba(255, 255, 255, 0.88);

        font-size: 17px;
        line-height: 1.7;
    }


    /* =========================================================
       PAGE NAVIGATION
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
       COMMON SECTION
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


    .zfi-section-heading {
        max-width: 800px;

        margin: 0 auto 45px;

        text-align: center;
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
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease;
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


    .zfi-button-secondary {
        color: var(--zfi-primary) !important;
        background: var(--zfi-white);

        border: 1px solid var(--zfi-primary);
    }


    .zfi-button-secondary:hover {
        color: var(--zfi-white) !important;
        background: var(--zfi-primary);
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
       LEARNING OUTCOMES
    ========================================================== */

    .zfi-outcomes {
        margin-top: 28px;
    }


    .zfi-outcome-card {
        position: relative;

        height: 100%;

        padding: 25px 23px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 15px;

        box-shadow: 0 8px 25px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-outcome-card:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 16px 32px rgba(12, 74, 121, 0.09);
    }


    .zfi-outcome-number {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 17px;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 50%;

        font-size: 12px;
        font-weight: 700;
    }


    .zfi-outcome-card p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.75;
    }


    /* =========================================================
       CAPSTONE
    ========================================================== */

    .zfi-capstone-card {
        position: relative;

        padding: 34px 31px;

        overflow: hidden;

        background: var(--zfi-primary);

        border-radius: 20px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-capstone-card::before {
        content: "";

        position: absolute;
        right: -80px;
        top: -80px;

        width: 220px;
        height: 220px;

        border-radius: 50%;

        background: rgba(130, 178, 149, 0.15);
    }


    .zfi-capstone-content {
        position: relative;
        z-index: 2;
    }


    .zfi-capstone-label {
        display: inline-block;

        margin-bottom: 15px;

        color: var(--zfi-secondary);

        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-capstone-card h3 {
        margin-bottom: 15px;

        color: var(--zfi-white);

        font-size: 25px;
        font-weight: 700;
    }


    .zfi-capstone-card p {
        color: rgba(255, 255, 255, 0.80);

        font-size: 13px;
        line-height: 1.8;
    }


    .zfi-capstone-card .zfi-button {
        margin-top: 7px;

        color: var(--zfi-primary) !important;
        background: var(--zfi-secondary);

        border-color: var(--zfi-secondary);
    }


    .zfi-capstone-card .zfi-button:hover {
        background: var(--zfi-white);

        border-color: var(--zfi-white);
    }


    /* =========================================================
       ADMISSION CARDS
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


    .zfi-info-card a:not(.zfi-button) {
        color: var(--zfi-primary);

        font-weight: 700;

        text-decoration: none;

        word-break: break-word;
    }


    .zfi-info-card a:not(.zfi-button):hover {
        color: var(--zfi-accent);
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
       STATEMENT OF PURPOSE
    ========================================================== */

    .zfi-sop-box {
        margin-top: 30px;
        padding: 27px 28px;

        background: var(--zfi-soft-green);

        border: 1px solid rgba(130, 178, 149, 0.30);
        border-left: 5px solid var(--zfi-secondary);
        border-radius: 0 15px 15px 0;
    }


    .zfi-sop-box h3 {
        margin-bottom: 10px;

        color: var(--zfi-primary);

        font-size: 20px;
        font-weight: 700;
    }


    .zfi-sop-box p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.8;
    }


    /* =========================================================
       REQUIREMENT CARDS
    ========================================================== */

    .zfi-requirement-card {
        position: relative;

        height: 100%;

        padding: 25px 22px 23px 54px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 14px;

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-requirement-card:hover {
        transform: translateY(-4px);

        border-color: rgba(130, 178, 149, 0.60);

        box-shadow: 0 12px 30px rgba(12, 74, 121, 0.07);
    }


    .zfi-requirement-card::before {
        content: "◆";

        position: absolute;
        left: 20px;
        top: 25px;

        color: var(--zfi-accent);

        font-size: 12px;
    }


    .zfi-requirement-card p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.75;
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
       WARNING / PUBLISHING NOTE
    ========================================================== */

    .zfi-publishing-note {
        margin-top: 18px;
        padding: 17px 19px;

        color: #765622;
        background: #fff9ea;

        border: 1px solid #ead8a8;
        border-radius: 11px;

        font-size: 12px;
        line-height: 1.7;
    }


    .zfi-publishing-note strong {
        color: var(--zfi-accent);
    }


    /* =========================================================
       FELLOWSHIP
    ========================================================== */

    .zfi-fellowship-card {
        position: relative;

        padding: 45px 42px;

        overflow: hidden;

        background: var(--zfi-primary);

        border-radius: 22px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-fellowship-card::after {
        content: "";

        position: absolute;
        right: -80px;
        top: -100px;

        width: 280px;
        height: 280px;

        background: rgba(130, 178, 149, 0.14);

        border-radius: 50%;
    }


    .zfi-fellowship-content {
        position: relative;
        z-index: 2;
    }


    .zfi-fellowship-card .zfi-section-label {
        color: var(--zfi-secondary);
    }


    .zfi-fellowship-card .zfi-section-label::before {
        background: var(--zfi-white);
    }


    .zfi-fellowship-card h2 {
        margin-bottom: 14px;

        color: var(--zfi-white);

        font-size: clamp(30px, 4vw, 42px);
        font-weight: 700;
    }


    .zfi-fellowship-card p {
        margin-bottom: 0;

        color: rgba(255, 255, 255, 0.82);

        font-size: 14px;
        line-height: 1.85;
    }


    .zfi-fellowship-card .zfi-button {
        color: var(--zfi-primary) !important;
        background: var(--zfi-secondary);

        border-color: var(--zfi-secondary);
    }


    .zfi-fellowship-card .zfi-button:hover {
        background: var(--zfi-white);

        border-color: var(--zfi-white);
    }


    /* =========================================================
       FINAL APPLICATION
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


        .zfi-capstone-card {
            margin-top: 35px;
        }


        .zfi-fellowship-card {
            padding: 38px 32px;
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
            font-size: 39px;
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


        .zfi-capstone-card {
            padding: 28px 23px;
        }


        .zfi-fellowship-card {
            padding: 32px 24px;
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
            font-size: 33px;
        }


        .zfi-breadcrumb {
            font-size: 10px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-outcome-card,
        .zfi-requirement-card,
        .zfi-info-card,
        .zfi-table-card {
            border-radius: 13px;
        }


        .zfi-sop-box {
            padding: 22px 20px;
        }


        .zfi-fellowship-card {
            border-radius: 16px;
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
        aria-labelledby="certificate-page-title"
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
                        Graduate Certificate
                    </strong>

                </nav>



                <h1 id="certificate-page-title">
                    Graduate Certificate in Humanitarian Leadership
                </h1>


                <p>
                    Develop the knowledge, ethical grounding, and applied
                    leadership skills required to understand and respond
                    effectively to emerging humanitarian challenges.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PAGE NAVIGATION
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

                <a href="#requirements">
                    Requirements
                </a>

                <a href="#timeline">
                    Timeline
                </a>

                <a href="#curriculum">
                    Curriculum
                </a>

                <a href="#fellowship">
                    Fellowship
                </a>

                <a href="#calendar">
                    Calendar
                </a>

            </nav>

        </div>

    </div>



    {{-- =========================================================
         PROGRAM OVERVIEW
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
                            Program Overview
                        </span>


                        <h2 class="zfi-section-title">
                            Lead With Knowledge, Ethics & Purpose
                        </h2>


                        <p>
                            This course prepares learners to recognize
                            and analyze emerging challenges within the
                            humanitarian field. It explores the ethical
                            and professional principles that guide
                            humanitarian responses to refugee crises.
                        </p>


                        <p>
                            To prepare students for this vision of
                            humanitarian policy, the curriculum prioritizes
                            learning within and across three areas:
                        </p>


                        {{-- =====================================
                             LEARNING OUTCOMES
                        ====================================== --}}

                        <div class="zfi-outcomes">

                            <div class="row">


                                <div class="col-md-12 mb-3">

                                    <article class="zfi-outcome-card">

                                        <div class="zfi-outcome-number">
                                            01
                                        </div>

                                        <p>
                                            Address the significant challenges
                                            posed by population movements and
                                            prepare a new generation of
                                            professionals to manage the
                                            intersections of migration,
                                            displacement, and policy-making.
                                        </p>

                                    </article>

                                </div>


                                <div class="col-md-12 mb-3">

                                    <article class="zfi-outcome-card">

                                        <div class="zfi-outcome-number">
                                            02
                                        </div>

                                        <p>
                                            Build the knowledge and skills
                                            required to understand, respond
                                            to, and positively affect the
                                            lives of people on the move.
                                        </p>

                                    </article>

                                </div>


                                <div class="col-md-12 mb-3">

                                    <article class="zfi-outcome-card">

                                        <div class="zfi-outcome-number">
                                            03
                                        </div>

                                        <p>
                                            Advocate for global change
                                            and human rights in the field
                                            of migration.
                                        </p>

                                    </article>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- =============================================
                     CAPSTONE
                ============================================== --}}

                <div class="col-lg-5">

                    <aside class="zfi-capstone-card">

                        <div class="zfi-capstone-content">

                            <span class="zfi-capstone-label">
                                Applied Learning
                            </span>


                            <h3>
                                Capstone Project
                            </h3>


                            <p>
                                A major component of Humanitarian Leadership
                                is the capstone course, which asks students
                                to apply learning from across the curriculum.
                            </p>


                            <p>
                                Students build on their theoretical preparation,
                                examine organizations addressing a need connected
                                to their cognate area, and benchmark those
                                interventions against the curriculum's concepts,
                                methodologies, and knowledge.
                            </p>


                            <p>
                                The experience also develops the essential
                                ability to network and build effective
                                partnerships.
                            </p>


                            <a
                                href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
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
         ADMISSION REQUIREMENTS
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="admissions"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Graduate Certificate
                </span>


                <h2 class="zfi-section-title">
                    Admission Requirements
                </h2>


                <p class="zfi-section-description">
                    Review the application requirements carefully.
                    Combine the requested materials into one PDF and
                    upload that document with your application.
                </p>

            </div>



            <div class="row align-items-stretch">


                {{-- =============================================
                     ADMISSION CONTACT
                ============================================== --}}

                <div class="col-lg-4 mb-4">

                    <div class="zfi-info-card">

                        <span class="zfi-section-label">
                            Admissions Support
                        </span>


                        <h3>
                            Questions About Admission?
                        </h3>


                        <p>
                            Contact Sheraz Tariq for support with the
                            application requirements and admissions process.
                        </p>


                        <p>
                            <a href="mailto:admissions@zfinstitute.com">
                                <i
                                    class="fa fa-envelope mr-2"
                                    aria-hidden="true"
                                ></i>

                                admissions@zfinstitute.com
                            </a>
                        </p>


                        <a
                            href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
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



                {{-- =============================================
                     APPLICATION CHECKLIST
                ============================================== --}}

                <div class="col-lg-8 mb-4">

                    <div class="zfi-info-card">

                        <h3>
                            Application Checklist
                        </h3>


                        <ul class="zfi-checklist">

                            <li>
                                Personal Statement
                            </li>

                            <li>
                                Resume or Curriculum Vitae
                            </li>

                            <li>
                                Two letters of recommendation: at least one
                                from a former professor or instructor and one
                                from a colleague, supervisor, or other
                                professional reference.
                            </li>

                            <li>
                                Applicants whose native language is not
                                English should pass TOEFL with a score of
                                550 or higher, achieve IELTS 6.5 before the
                                end of Semester I, or take the G513 English
                                course offered at ZFI.
                            </li>

                            <li>
                                Selected applicants will be contacted by
                                the ZFI admissions committee for an oral
                                interview after their materials have been
                                reviewed.
                            </li>

                        </ul>

                    </div>

                </div>

            </div>



            {{-- =============================================
                 STATEMENT OF PURPOSE
            ============================================== --}}

            <div class="zfi-sop-box">

                <h3>
                    Statement of Purpose
                </h3>


                <p>
                    <strong>Length:</strong>
                    approximately 500 words or two double-spaced pages.
                    Describe how an education with the Zakat Foundation
                    Institute will further your professional and personal
                    goals. Your response should reflect ZFI's focus on
                    improving understanding and practice in global aid
                    and development, particularly in relation to regions
                    that are part of the historically Muslim world.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PROGRAM REQUIREMENTS
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="requirements"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Academic Standards
                </span>


                <h2 class="zfi-section-title">
                    Program Requirements & Restrictions
                </h2>


                <p class="zfi-section-description">
                    Students are expected to maintain the academic
                    standards and completion requirements established
                    for the Graduate Certificate program.
                </p>

            </div>



            <div class="row">


                <div class="col-lg-6 mb-4">

                    <div class="zfi-requirement-card">

                        <p>
                            Students must complete 18 credit hours of
                            approved coursework with a minimum cumulative
                            GPA of 3.0.
                        </p>

                    </div>

                </div>


                <div class="col-lg-6 mb-4">

                    <div class="zfi-requirement-card">

                        <p>
                            Failure to meet the completion and GPA
                            requirements results in automatic dismissal
                            from the certificate program.
                        </p>

                    </div>

                </div>


                <div class="col-lg-6 mb-4">

                    <div class="zfi-requirement-card">

                        <p>
                            Transfer credit, course substitutions,
                            and course waivers are not accepted.
                        </p>

                    </div>

                </div>


                <div class="col-lg-6 mb-4">

                    <div class="zfi-requirement-card">

                        <p>
                            Admission to or successful completion of the
                            certificate does not guarantee subsequent
                            admission to a Philanthropic Studies graduate
                            degree program.
                        </p>

                    </div>

                </div>


                <div class="col-lg-6 mb-4">

                    <div class="zfi-requirement-card">

                        <p>
                            Certificate students applying to Philanthropic
                            Studies graduate degree programs must meet all
                            existing admission requirements.
                        </p>

                    </div>

                </div>


                <div class="col-lg-6 mb-4">

                    <div class="zfi-requirement-card">

                        <p>
                            Students must complete the certificate
                            within one year.
                        </p>

                    </div>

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
                    Fall 2026 Admission
                </span>


                <h2 class="zfi-section-title">
                    Admission Timeline
                </h2>


                <p class="zfi-section-description">
                    Graduate Certificate in Humanitarian Leadership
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

                                <td>
                                    Admission Application Opens
                                </td>

                                <td>
                                    April 15, 2026 (Wednesday)
                                </td>

                            </tr>


                            <tr>

                                <td>2</td>

                                <td>
                                    Application Submission Deadline
                                </td>

                                <td>
                                    June 15, 2026 (Monday)
                                </td>

                            </tr>


                            <tr>

                                <td>3</td>

                                <td>
                                    Admission Committee Review & Interviews
                                </td>

                                <td>
                                    June 20 – July 10, 2026
                                </td>

                            </tr>


                            <tr>

                                <td>4</td>

                                <td>
                                    Issuance of Provisional Admission Offers
                                </td>

                                <td>
                                    July 15, 2026 (Wednesday)
                                </td>

                            </tr>


                            <tr>

                                <td>5</td>

                                <td>
                                    Commitment Deposit Due
                                </td>

                                <td>
                                    July 25, 2026 (Saturday)
                                </td>

                            </tr>


                            <tr>

                                <td>6</td>

                                <td>
                                    Issuance of Admission Confirmations
                                </td>

                                <td>
                                    August 5, 2026 (Wednesday)
                                </td>

                            </tr>


                            <tr>

                                <td>7</td>

                                <td>
                                    Orientation
                                </td>

                                <td>
                                    August 20, 2026 (Thursday)
                                </td>

                            </tr>


                            <tr>

                                <td>8</td>

                                <td>
                                    Fall 2026 Term Commences
                                </td>

                                <td>
                                    August 30, 2026 (Sunday) — Tentative
                                </td>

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
                    Course Plan
                </span>


                <h2 class="zfi-section-title">
                    Program Curriculum
                </h2>


                <p class="zfi-section-description">
                    Graduate Certificate in Humanitarian Leadership
                </p>

            </div>



            <div class="zfi-table-card">

                <div class="zfi-table-responsive">

                    <table class="zfi-table">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>
                                    Course Name
                                </th>

                                <th>
                                    Credits
                                </th>

                                <th>
                                    Institution
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr>

                                <td>1</td>

                                <td>
                                    Realizing the Localization Agenda
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    ZFI
                                </td>

                            </tr>


                            <tr>

                                <td>2</td>

                                <td>
                                    Understanding the Global Institutions
                                    of Aid and Development
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    ZFI
                                </td>

                            </tr>


                            <tr>

                                <td>3</td>

                                <td>
                                    Muslim Humanitarianism *
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    Indiana University
                                </td>

                            </tr>


                            <tr>

                                <td>4</td>

                                <td>
                                    Muslim Philanthropy *
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    Indiana University
                                </td>

                            </tr>


                            <tr>

                                <td>5</td>

                                <td>
                                    Muslim Humanitarianism (Capstone) *
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    Indiana University
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <div class="zfi-table-summary">

                    <span>
                        Total Credits (CrH): 15
                    </span>

                    <span>
                        * Indiana University credits are transferred to ZFI
                    </span>

                </div>

            </div>



            <div class="zfi-publishing-note">

                <strong>
                    Publishing check:
                </strong>

                The supplied program requirements state that students
                must complete 18 credit hours, while the curriculum
                listed above totals 15 credit hours. Please confirm
                the official requirement before publishing.

            </div>

        </div>

    </section>



    {{-- =========================================================
         FELLOWSHIP
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="fellowship"
    >

        <div class="container">

            <div class="zfi-fellowship-card">

                <div class="zfi-fellowship-content">

                    <div class="row align-items-center">

                        <div class="col-lg-9 mb-4 mb-lg-0">

                            <span class="zfi-section-label">
                                Graduate Certificate
                            </span>


                            <h2>
                                The ZFI Fellowship
                            </h2>


                            <p>
                                Generously funded by the Zakat Foundation
                                of America and offered in collaboration
                                with the Center on Muslim Philanthropy,
                                the ZFI Fellowship equips students with
                                the knowledge and practical skills to lead
                                meaningful philanthropic initiatives.
                                Participants receive education and applied
                                training designed to help them address
                                global humanitarian challenges effectively.
                            </p>

                        </div>


                        <div class="col-lg-3 text-lg-right">

                            <a
                                href="https://www.zfinstitutes.com/fellowship/"
                                class="zfi-button"
                            >

                                Fellowship Details

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ACADEMIC CALENDAR
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="calendar"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Important Dates
                </span>


                <h2 class="zfi-section-title">
                    Academic Calendar — Fall 2025
                </h2>


                <p class="zfi-section-description">
                    The semester is organized into two eight-week sessions.
                </p>

            </div>



            <div class="zfi-table-card">

                <div class="zfi-table-responsive">

                    <table class="zfi-table">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>
                                    Activity
                                </th>

                                <th>
                                    First 8 Weeks
                                </th>

                                <th>
                                    Second 8 Weeks
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr>

                                <td>1</td>

                                <td>
                                    Orientation(s)
                                </td>

                                <td>
                                    August 29 & 30, 2025
                                </td>

                                <td>
                                    —
                                </td>

                            </tr>


                            <tr>

                                <td>2</td>

                                <td>
                                    First Day of Classes
                                </td>

                                <td>
                                    Sunday, August 31, 2025
                                </td>

                                <td>
                                    Sunday, October 26, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>3</td>

                                <td>
                                    Last Day to Drop Course Without
                                    Grade of “W”
                                </td>

                                <td>
                                    Saturday, September 6, 2025
                                </td>

                                <td>
                                    Saturday, November 1, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>4</td>

                                <td>
                                    Commitment Deposit Deadline
                                </td>

                                <td>
                                    Wednesday, September 10, 2025
                                </td>

                                <td>
                                    Not specified
                                </td>

                            </tr>


                            <tr>

                                <td>5</td>

                                <td>
                                    Student Engagement Feedback Activity
                                </td>

                                <td>
                                    —
                                </td>

                                <td>
                                    November 20–21, 2025,
                                    10:00–11:00 AM EST
                                </td>

                            </tr>


                            <tr>

                                <td>6</td>

                                <td>
                                    Workshop / Webinar Alumni Talk Series
                                </td>

                                <td>
                                    Between September 14 & 20, 2025
                                </td>

                                <td>
                                    Between November 9 & 15, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>7</td>

                                <td>
                                    Last Day of Classes
                                </td>

                                <td>
                                    Saturday, October 25, 2025
                                </td>

                                <td>
                                    Saturday, December 20, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>8</td>

                                <td>
                                    Final Grades Entry Deadline
                                </td>

                                <td>
                                    Wednesday, October 29, 2025
                                </td>

                                <td>
                                    Wednesday, December 24, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>9</td>

                                <td>
                                    Transcripts Available with Official Grades
                                </td>

                                <td>
                                    Saturday, November 1, 2025
                                </td>

                                <td>
                                    Saturday, December 27, 2025
                                </td>

                            </tr>

                        </tbody>

                    </table>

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
                        Graduate Certificate
                    </span>


                    <h2>
                        Take the Next Step in Humanitarian Leadership
                    </h2>


                    <p>
                        Prepare your supporting documents and submit
                        your Graduate Certificate application through
                        the ZFI admissions portal.
                    </p>

                </div>


                <a
                    href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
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

</body>
</html>