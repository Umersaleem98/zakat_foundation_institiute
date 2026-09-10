```blade
@include('layouts.home.head')

<title>Training & Professional Development</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')


    <!-- =========================================================
         TRAINING & PROFESSIONAL DEVELOPMENT PAGE
    ========================================================== -->

    <style>

        /* =========================================================
           THEME VARIABLES
        ========================================================== */

        .zfi-training-page {
            --zfi-primary: #0C4A79;
            --zfi-secondary: #82B295;
            --zfi-accent: #82B295;
            --zfi-dark: #243746;
            --zfi-text: #52616d;
            --zfi-white: #ffffff;
            --zfi-light: #f7f9fb;
            --zfi-soft-green: #f4f9f6;
            --zfi-soft-blue: #f3f7fa;
            --zfi-border: rgba(12, 74, 121, 0.12);

            width: 100%;
            overflow: hidden;
            background: var(--zfi-white);
            color: var(--zfi-text);
        }

        .zfi-training-page,
        .zfi-training-page * {
            box-sizing: border-box;
        }


        /* =========================================================
           PAGE HEADER
        ========================================================== */

        .zfi-training-hero {
            position: relative;
            width: 100%;
            min-height: 380px;

            display: flex;
            align-items: center;

            background:
                linear-gradient(
                    90deg,
                    rgba(12, 74, 121, 0.96) 0%,
                    rgba(12, 74, 121, 0.90) 45%,
                    rgba(12, 74, 121, 0.65) 100%
                ),
                url('{{ asset("templates/images/banners/training-professional-development.jpg") }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .zfi-training-hero::before {
            content: "";
            position: absolute;
            inset: 0;

            background:
                radial-gradient(
                    circle at 85% 20%,
                    rgba(130, 178, 149, 0.28),
                    transparent 32%
                );
        }

        .zfi-training-hero-content {
            position: relative;
            z-index: 2;
            max-width: 790px;
            padding: 80px 0;
        }

        .zfi-training-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;

            padding: 9px 16px;
            margin-bottom: 18px;

            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 50px;

            color: #ffffff;

            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        .zfi-training-hero-badge i {
            color: var(--zfi-secondary);
        }

        .zfi-training-hero h1 {
            margin: 0 0 18px;

            color: #ffffff;

            font-size: clamp(38px, 5vw, 60px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .zfi-training-hero p {
            max-width: 680px;
            margin: 0;

            color: rgba(255, 255, 255, 0.88);

            font-size: 17px;
            line-height: 1.8;
        }


        /* =========================================================
           GLOBAL SECTION
        ========================================================== */

        .zfi-training-section {
            padding: 90px 0;
        }

        .zfi-training-section-light {
            background: var(--zfi-light);
        }

        .zfi-training-section-white {
            background: var(--zfi-white);
        }

        .zfi-section-heading {
            max-width: 780px;
            margin: 0 auto 55px;
            text-align: center;
        }

        .zfi-section-eyebrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            margin-bottom: 13px;

            color: var(--zfi-accent);

            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

       

        .zfi-section-heading h2 {
            margin: 0 0 16px;

            color: var(--zfi-primary);

            font-size: clamp(30px, 4vw, 44px);
            line-height: 1.18;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .zfi-section-heading p {
            margin: 0;

            color: var(--zfi-text);

            font-size: 16px;
            line-height: 1.8;
        }


        /* =========================================================
           INTRODUCTION SECTION
        ========================================================== */

        .zfi-training-intro-card {
            position: relative;
            padding: 45px;

            background: #ffffff;

            border: 1px solid var(--zfi-border);
            border-radius: 24px;

            box-shadow:
                0 20px 55px rgba(12, 74, 121, 0.08);
        }

        .zfi-training-intro-card::before {
            content: "";
            position: absolute;

            top: 0;
            left: 45px;

            width: 90px;
            height: 5px;

            background: linear-gradient(
                90deg,
                var(--zfi-primary),
                var(--zfi-secondary)
            );

            border-radius: 0 0 8px 8px;
        }

        .zfi-training-intro-label {
            display: inline-block;
            margin-bottom: 15px;

            color: var(--zfi-accent);

            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .zfi-training-intro-card h2 {
            margin: 0 0 20px;

            color: var(--zfi-primary);

            font-size: 36px;
            line-height: 1.25;
            font-weight: 800;
        }

        .zfi-training-intro-card p {
            margin: 0;

            color: var(--zfi-text);

            font-size: 16px;
            line-height: 1.9;
        }

        .zfi-training-intro-side {
            height: 100%;

            padding: 36px;

            background:
                linear-gradient(
                    145deg,
                    var(--zfi-primary),
                    #123f63
                );

            border-radius: 24px;

            color: #ffffff;

            box-shadow:
                0 20px 50px rgba(12, 74, 121, 0.18);
        }

        .zfi-training-intro-side-icon {
            width: 65px;
            height: 65px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 24px;

            background: rgba(130, 178, 149, 0.17);
            border: 1px solid rgba(130, 178, 149, 0.4);

            border-radius: 18px;

            color: var(--zfi-secondary);

            font-size: 26px;
        }

        .zfi-training-intro-side h3 {
            margin: 0 0 15px;

            color: #ffffff;

            font-size: 25px;
            line-height: 1.3;
            font-weight: 750;
        }

        .zfi-training-intro-side p {
            margin: 0;

            color: rgba(255, 255, 255, 0.82);

            font-size: 15px;
            line-height: 1.8;
        }


        /* =========================================================
           PROGRAM CARDS
        ========================================================== */

        .zfi-program-card {
            position: relative;

            height: 100%;
            min-height: 470px;

            display: flex;
            flex-direction: column;

            overflow: hidden;

            background: #ffffff;

            border: 1px solid var(--zfi-border);
            border-radius: 24px;

            transition:
                transform 0.35s ease,
                box-shadow 0.35s ease,
                border-color 0.35s ease;

            box-shadow:
                0 12px 35px rgba(12, 74, 121, 0.06);
        }

        .zfi-program-card:hover {
            transform: translateY(-8px);

            border-color: rgba(130, 178, 149, 0.7);

            box-shadow:
                0 24px 55px rgba(12, 74, 121, 0.13);
        }

        .zfi-program-card-top {
            position: relative;

            padding: 35px 34px 26px;

            background: linear-gradient(
                145deg,
                rgba(12, 74, 121, 0.055),
                rgba(130, 178, 149, 0.08)
            );

            border-bottom: 1px solid var(--zfi-border);
        }

        .zfi-program-number {
            position: absolute;

            top: 22px;
            right: 25px;

            color: rgba(12, 74, 121, 0.08);

            font-size: 55px;
            line-height: 1;
            font-weight: 900;
        }

        .zfi-program-icon {
            width: 68px;
            height: 68px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 22px;

            border-radius: 18px;

            background: var(--zfi-primary);

            color: var(--zfi-secondary);

            font-size: 27px;

            box-shadow:
                0 12px 26px rgba(12, 74, 121, 0.18);
        }

        .zfi-program-duration {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            margin-bottom: 13px;
            padding: 7px 12px;

            border-radius: 50px;

            background: rgba(156, 14, 37, 0.08);

            color: var(--zfi-accent);

            font-size: 12px;
            font-weight: 750;
        }

        .zfi-program-card h3 {
            margin: 0;

            color: var(--zfi-primary);

            font-size: 25px;
            line-height: 1.3;
            font-weight: 800;
        }

        .zfi-program-card-body {
            flex: 1;

            display: flex;
            flex-direction: column;

            padding: 30px 34px 34px;
        }

        .zfi-program-card-body > p {
            margin: 0 0 23px;

            color: var(--zfi-text);

            font-size: 15px;
            line-height: 1.8;
        }

        .zfi-program-features {
            list-style: none;
            padding: 0;
            margin: 0 0 28px;
        }

        .zfi-program-features li {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            margin-bottom: 13px;

            color: var(--zfi-dark);

            font-size: 14px;
            line-height: 1.6;
        }

        .zfi-program-features li:last-child {
            margin-bottom: 0;
        }

        .zfi-program-features i {
            flex: 0 0 22px;

            width: 22px;
            height: 22px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-top: 1px;

            border-radius: 50%;

            background: rgba(130, 178, 149, 0.17);

            color: var(--zfi-primary);

            font-size: 10px;
        }

        .zfi-program-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;

            margin-top: auto;

            color: var(--zfi-primary);

            font-size: 14px;
            font-weight: 800;
            text-decoration: none;

            transition:
                gap 0.25s ease,
                color 0.25s ease;
        }

        .zfi-program-link:hover {
            gap: 13px;
            color: var(--zfi-accent);
            text-decoration: none;
        }


        /* =========================================================
           WHY TRAIN WITH ZFI
        ========================================================== */

        .zfi-why-wrapper {
            position: relative;
            overflow: hidden;

            padding: 65px 55px;

            background:
                linear-gradient(
                    140deg,
                    var(--zfi-primary) 0%,
                    #103f62 100%
                );

            border-radius: 28px;
        }

        .zfi-why-wrapper::before {
            content: "";

            position: absolute;
            top: -120px;
            right: -80px;

            width: 320px;
            height: 320px;

            border-radius: 50%;

            background: rgba(130, 178, 149, 0.12);
        }

        .zfi-why-wrapper::after {
            content: "";

            position: absolute;
            bottom: -140px;
            left: -100px;

            width: 290px;
            height: 290px;

            border-radius: 50%;

            border: 50px solid rgba(255, 255, 255, 0.04);
        }

        .zfi-why-content {
            position: relative;
            z-index: 2;
        }

        .zfi-why-content .zfi-section-eyebrow {
            justify-content: flex-start;
            color: var(--zfi-secondary);
        }

        .zfi-why-content .zfi-section-eyebrow::before,
        .zfi-why-content .zfi-section-eyebrow::after {
            display: none;
        }

        .zfi-why-content h2 {
            margin: 0 0 18px;

            color: #ffffff;

            font-size: 38px;
            line-height: 1.2;
            font-weight: 800;
        }

        .zfi-why-content > p {
            max-width: 590px;
            margin: 0;

            color: rgba(255, 255, 255, 0.8);

            font-size: 15px;
            line-height: 1.85;
        }

        .zfi-why-grid {
            position: relative;
            z-index: 2;
        }

        .zfi-why-item {
            height: 100%;
            padding: 25px;

            background: rgba(255, 255, 255, 0.08);

            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 18px;

            backdrop-filter: blur(8px);
        }

        .zfi-why-icon {
            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 15px;

            border-radius: 12px;

            background: rgba(130, 178, 149, 0.16);

            color: var(--zfi-secondary);

            font-size: 18px;
        }

        .zfi-why-item h4 {
            margin: 0 0 8px;

            color: #ffffff;

            font-size: 17px;
            font-weight: 750;
        }

        .zfi-why-item p {
            margin: 0;

            color: rgba(255, 255, 255, 0.7);

            font-size: 13px;
            line-height: 1.7;
        }


        /* =========================================================
           AUDIENCE SECTION
        ========================================================== */

        .zfi-audience-card {
            height: 100%;

            padding: 30px 27px;

            background: #ffffff;

            border: 1px solid var(--zfi-border);
            border-radius: 20px;

            text-align: center;

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;

            box-shadow:
                0 10px 28px rgba(12, 74, 121, 0.05);
        }

        .zfi-audience-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 20px 38px rgba(12, 74, 121, 0.10);
        }

        .zfi-audience-icon {
            width: 62px;
            height: 62px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 18px;

            border-radius: 18px;

            background: var(--zfi-soft-green);

            color: var(--zfi-primary);

            font-size: 23px;
        }

        .zfi-audience-card h4 {
            margin: 0 0 10px;

            color: var(--zfi-primary);

            font-size: 19px;
            font-weight: 750;
        }

        .zfi-audience-card p {
            margin: 0;

            color: var(--zfi-text);

            font-size: 14px;
            line-height: 1.7;
        }


        /* =========================================================
           CTA SECTION
        ========================================================== */

        .zfi-training-cta {
            position: relative;
            overflow: hidden;

            padding: 60px;

            background:
                linear-gradient(
                    135deg,
                    var(--zfi-soft-green),
                    var(--zfi-soft-blue)
                );

            border: 1px solid var(--zfi-border);
            border-radius: 26px;
        }

        .zfi-training-cta::after {
            content: "";

            position: absolute;
            right: -80px;
            top: -80px;

            width: 260px;
            height: 260px;

            border-radius: 50%;

            background: rgba(130, 178, 149, 0.14);
        }

        .zfi-training-cta-content {
            position: relative;
            z-index: 2;
        }

        .zfi-training-cta h2 {
            margin: 0 0 14px;

            color: var(--zfi-primary);

            font-size: 36px;
            font-weight: 800;
        }

        .zfi-training-cta p {
            max-width: 700px;
            margin: 0;

            color: var(--zfi-text);

            font-size: 15px;
            line-height: 1.8;
        }

        .zfi-training-cta-actions {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .zfi-btn-primary,
        .zfi-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            min-height: 48px;
            padding: 12px 22px;

            border-radius: 10px;

            font-size: 14px;
            font-weight: 750;

            text-decoration: none;

            transition: all 0.3s ease;
        }

        .zfi-btn-primary {
            background: var(--zfi-primary);
            border: 1px solid var(--zfi-primary);
            color: #ffffff;
        }

        .zfi-btn-primary:hover {
            background: var(--zfi-accent);
            border-color: var(--zfi-accent);
            color: #ffffff;

            transform: translateY(-2px);
            text-decoration: none;
        }

        .zfi-btn-outline {
            background: transparent;

            border: 1px solid rgba(12, 74, 121, 0.25);

            color: var(--zfi-primary);
        }

        .zfi-btn-outline:hover {
            background: #ffffff;
            border-color: var(--zfi-secondary);

            color: var(--zfi-primary);

            text-decoration: none;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================== */

        @media (max-width: 991px) {

            .zfi-training-section {
                padding: 70px 0;
            }

            .zfi-training-hero {
                min-height: 340px;
            }

            .zfi-training-hero-content {
                padding: 65px 0;
            }

            .zfi-training-intro-card,
            .zfi-training-intro-side {
                padding: 35px;
            }

            .zfi-why-wrapper {
                padding: 50px 35px;
            }

            .zfi-training-cta {
                padding: 45px 35px;
            }

            .zfi-training-cta-actions {
                justify-content: flex-start;
                margin-top: 25px;
            }
        }

        @media (max-width: 767px) {

            .zfi-training-section {
                padding: 55px 0;
            }

            .zfi-training-hero {
                min-height: 330px;
            }

            .zfi-training-hero h1 {
                font-size: 39px;
            }

            .zfi-training-hero p {
                font-size: 15px;
            }

            .zfi-section-heading {
                margin-bottom: 38px;
            }

            .zfi-section-heading h2 {
                font-size: 31px;
            }

            .zfi-training-intro-card {
                padding: 32px 25px;
            }

            .zfi-training-intro-card h2 {
                font-size: 29px;
            }

            .zfi-training-intro-side {
                padding: 30px 25px;
            }

            .zfi-program-card-top,
            .zfi-program-card-body {
                padding-left: 26px;
                padding-right: 26px;
            }

            .zfi-program-card {
                min-height: auto;
            }

            .zfi-why-wrapper {
                padding: 40px 25px;
                border-radius: 22px;
            }

            .zfi-why-content h2 {
                font-size: 31px;
            }

            .zfi-training-cta {
                padding: 38px 25px;
                border-radius: 22px;
            }

            .zfi-training-cta h2 {
                font-size: 30px;
            }

            .zfi-training-cta-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .zfi-btn-primary,
            .zfi-btn-outline {
                width: 100%;
            }
        }

    </style>


    <main class="zfi-training-page">


        <!-- =========================================================
             HERO / PAGE HEADER
        ========================================================== -->

        <section class="zfi-training-hero">

            <div class="container">

                <div class="zfi-training-hero-content">

                    <span class="zfi-training-hero-badge">

                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>

                        Professional Learning

                    </span>

                    <h1>
                        Training &amp;<br>
                        Professional Development
                    </h1>

                    <p>
                        Advancing professional excellence through focused learning
                        experiences designed to strengthen leadership, practical
                        capabilities, and institutional impact.
                    </p>

                </div>

            </div>

        </section>


        <!-- =========================================================
             INTRODUCTION
        ========================================================== -->

        <section class="zfi-training-section zfi-training-section-white">

            <div class="container">

                <div class="row align-items-stretch g-4">

                    <div class="col-lg-8">

                        <div class="zfi-training-intro-card">

                            <span class="zfi-training-intro-label">
                                Professional Development at ZFI
                            </span>

                            <h2>
                                Practical Learning for Professionals,
                                Leaders, and Institutions
                            </h2>

                            <p>
                                Zakat Foundation Institute's Training &amp;
                                Professional Development initiatives are designed
                                to provide accessible, relevant, and practice-oriented
                                learning opportunities for professionals working
                                across nonprofit, philanthropic, humanitarian,
                                charitable, and community-serving organizations.
                                Through concentrated training formats, expert-led
                                sessions, and structured talent development,
                                participants gain knowledge and tools that can be
                                applied directly within their professional environments.
                            </p>

                        </div>

                    </div>


                    <div class="col-lg-4">

                        <div class="zfi-training-intro-side">

                            <div class="zfi-training-intro-side-icon">

                                <i class="fa fa-line-chart" aria-hidden="true"></i>

                            </div>

                            <h3>
                                Develop Skills That Translate Into Impact
                            </h3>

                            <p>
                                Our professional learning experiences connect
                                academic insight with contemporary organizational
                                practice, helping individuals and teams strengthen
                                their capabilities and contribute more effectively
                                to the communities they serve.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- =========================================================
             PROGRAM AREAS
        ========================================================== -->

        <section class="zfi-training-section zfi-training-section-light">

            <div class="container">

                <div class="zfi-section-heading">

                    <span class="zfi-section-eyebrow">
                        Our Learning Formats
                    </span>

                    <h2>
                        Training Designed Around
                        Professional Needs
                    </h2>

                    <p>
                        From intensive executive education to focused masterclasses
                        and long-term talent development, ZFI offers flexible
                        learning formats for different professional goals and
                        organizational contexts.
                    </p>

                </div>


                <div class="row g-4">


                    <!-- =================================================
                         EXECUTIVE EDUCATION PROGRAMS
                    ================================================== -->

                    <div class="col-lg-4 col-md-6">

                        <div class="zfi-program-card">

                            <div class="zfi-program-card-top">


                                <div class="zfi-program-icon">

                                    <i class="fa fa-briefcase" aria-hidden="true"></i>

                                </div>

                                <span class="zfi-program-duration">

                                    <i class="fa fa-clock-o" aria-hidden="true"></i>

                                    1–2 Day Trainings

                                </span>

                                <h3>
                                    Executive Education Programs
                                </h3>

                            </div>


                            <div class="zfi-program-card-body">

                                <p>
                                    Intensive professional training programs
                                    designed for executives, managers, organizational
                                    leaders, and professionals seeking practical
                                    knowledge in focused areas of leadership,
                                    management, philanthropy, and social impact.
                                </p>

                                <ul class="zfi-program-features">

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Focused one- or two-day learning experiences
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Practical frameworks and applied tools
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Expert-led and discussion-oriented sessions
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Suitable for individuals and organizational teams
                                        </span>
                                    </li>

                                </ul>

                                <a href="#" class="zfi-program-link">

                                    Explore Executive Education

                                    <i class="fa fa-long-arrow-right" aria-hidden="true"></i>

                                </a>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         MASTERCLASSES
                    ================================================== -->

                    <div class="col-lg-4 col-md-6">

                        <div class="zfi-program-card">

                            <div class="zfi-program-card-top">

                               

                                <div class="zfi-program-icon">

                                    <i class="fa fa-lightbulb-o" aria-hidden="true"></i>

                                </div>

                                <span class="zfi-program-duration">

                                    <i class="fa fa-clock-o" aria-hidden="true"></i>

                                    1–2 Hour Sessions

                                </span>

                                <h3>
                                    Masterclasses
                                </h3>

                            </div>


                            <div class="zfi-program-card-body">

                                <p>
                                    Concise and engaging sessions led by specialists
                                    and experienced practitioners. Masterclasses
                                    provide concentrated exposure to important
                                    concepts, emerging issues, professional practices,
                                    and sector-specific insights.
                                </p>

                                <ul class="zfi-program-features">

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Short and highly focused learning sessions
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Topics relevant to contemporary professional practice
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Accessible format for busy professionals
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Opportunities for discussion and expert engagement
                                        </span>
                                    </li>

                                </ul>

                                <a href="#" class="zfi-program-link">

                                    Explore Masterclasses

                                    <i class="fa fa-long-arrow-right" aria-hidden="true"></i>

                                </a>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         TALENT DEVELOPMENT PROGRAMS
                    ================================================== -->

                    <div class="col-lg-4 col-md-6">

                        <div class="zfi-program-card">

                            <div class="zfi-program-card-top">

                           

                                <div class="zfi-program-icon">

                                    <i class="fa fa-users" aria-hidden="true"></i>

                                </div>

                                <span class="zfi-program-duration">

                                    <i class="fa fa-star" aria-hidden="true"></i>

                                    Development Pathways

                                </span>

                                <h3>
                                    Talent Development Programs
                                </h3>

                            </div>


                            <div class="zfi-program-card-body">

                                <p>
                                    Structured development initiatives designed
                                    to strengthen professional competencies,
                                    leadership readiness, organizational capability,
                                    and the long-term development of emerging and
                                    established talent.
                                </p>

                                <ul class="zfi-program-features">

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Professional and leadership capability building
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Development for emerging and experienced professionals
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Learning pathways aligned with organizational needs
                                        </span>
                                    </li>

                                    <li>
                                        <i class="fa fa-check" aria-hidden="true"></i>

                                        <span>
                                            Emphasis on sustainable professional growth
                                        </span>
                                    </li>

                                </ul>

                                <a href="#" class="zfi-program-link">

                                    Explore Talent Development

                                    <i class="fa fa-long-arrow-right" aria-hidden="true"></i>

                                </a>

                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </section>


        <!-- =========================================================
             WHY TRAIN WITH ZFI
        ========================================================== -->

        <section class="zfi-training-section zfi-training-section-white">

            <div class="container">

                <div class="zfi-why-wrapper">

                    <div class="row align-items-center g-5">


                        <div class="col-lg-5">

                            <div class="zfi-why-content">

                                <span class="zfi-section-eyebrow">
                                    Why ZFI
                                </span>

                                <h2>
                                    Professional Learning With
                                    Purpose and Relevance
                                </h2>

                                <p>
                                    ZFI's training approach emphasizes relevance,
                                    accessibility, and practical application. Our
                                    programs are designed to support professionals
                                    who want to strengthen their capabilities while
                                    contributing meaningfully to the institutions
                                    and communities they serve.
                                </p>

                            </div>

                        </div>


                        <div class="col-lg-7">

                            <div class="zfi-why-grid">

                                <div class="row g-3">


                                    <div class="col-sm-6">

                                        <div class="zfi-why-item">

                                            <div class="zfi-why-icon">

                                                <i class="fa fa-university" aria-hidden="true"></i>

                                            </div>

                                            <h4>
                                                Expert-Led Learning
                                            </h4>

                                            <p>
                                                Learn from scholars, practitioners,
                                                leaders, and subject-matter specialists.
                                            </p>

                                        </div>

                                    </div>


                                    <div class="col-sm-6">

                                        <div class="zfi-why-item">

                                            <div class="zfi-why-icon">

                                                <i class="fa fa-cogs" aria-hidden="true"></i>

                                            </div>

                                            <h4>
                                                Practical Application
                                            </h4>

                                            <p>
                                                Translate concepts into tools,
                                                decisions, and practices applicable
                                                to real organizational environments.
                                            </p>

                                        </div>

                                    </div>


                                    <div class="col-sm-6">

                                        <div class="zfi-why-item">

                                            <div class="zfi-why-icon">

                                                <i class="fa fa-globe" aria-hidden="true"></i>

                                            </div>

                                            <h4>
                                                Global Perspectives
                                            </h4>

                                            <p>
                                                Engage with professional perspectives
                                                shaped by diverse communities,
                                                institutions, and contexts.
                                            </p>

                                        </div>

                                    </div>


                                    <div class="col-sm-6">

                                        <div class="zfi-why-item">

                                            <div class="zfi-why-icon">

                                                <i class="fa fa-handshake-o" aria-hidden="true"></i>

                                            </div>

                                            <h4>
                                                Mission-Driven Impact
                                            </h4>

                                            <p>
                                                Strengthen the professional capacity
                                                of people working to advance social
                                                and charitable impact.
                                            </p>

                                        </div>

                                    </div>


                                </div>

                            </div>

                        </div>


                    </div>

                </div>

            </div>

        </section>


        <!-- =========================================================
             WHO THESE PROGRAMS ARE FOR
        ========================================================== -->

        <section class="zfi-training-section zfi-training-section-light">

            <div class="container">

                <div class="zfi-section-heading">

                    <span class="zfi-section-eyebrow">
                        Who Can Participate
                    </span>

                    <h2>
                        Designed for Professionals
                        Across the Social Impact Sector
                    </h2>

                    <p>
                        Our training and development opportunities can support
                        individuals at different stages of their professional
                        journey as well as organizations seeking to strengthen
                        institutional capacity.
                    </p>

                </div>


                <div class="row g-4">


                    <div class="col-lg-3 col-md-6">

                        <div class="zfi-audience-card">

                            <div class="zfi-audience-icon">

                                <i class="fa fa-user-circle" aria-hidden="true"></i>

                            </div>

                            <h4>
                                Professionals
                            </h4>

                            <p>
                                Individuals seeking practical knowledge,
                                stronger capabilities, and continued
                                professional development.
                            </p>

                        </div>

                    </div>


                    <div class="col-lg-3 col-md-6">

                        <div class="zfi-audience-card">

                            <div class="zfi-audience-icon">

                                <i class="fa fa-sitemap" aria-hidden="true"></i>

                            </div>

                            <h4>
                                Managers & Leaders
                            </h4>

                            <p>
                                Professionals responsible for teams,
                                programs, strategy, operations, and
                                organizational performance.
                            </p>

                        </div>

                    </div>


                    <div class="col-lg-3 col-md-6">

                        <div class="zfi-audience-card">

                            <div class="zfi-audience-icon">

                                <i class="fa fa-building" aria-hidden="true"></i>

                            </div>

                            <h4>
                                Organizations
                            </h4>

                            <p>
                                Nonprofits, foundations, charities,
                                humanitarian organizations, and
                                community-serving institutions.
                            </p>

                        </div>

                    </div>


                    <div class="col-lg-3 col-md-6">

                        <div class="zfi-audience-card">

                            <div class="zfi-audience-icon">

                                <i class="fa fa-rocket" aria-hidden="true"></i>

                            </div>

                            <h4>
                                Emerging Talent
                            </h4>

                            <p>
                                Early-career professionals preparing
                                for greater responsibility, leadership,
                                and long-term sector engagement.
                            </p>

                        </div>

                    </div>


                </div>

            </div>

        </section>


        <!-- =========================================================
             FINAL CTA
        ========================================================== -->

        <section class="zfi-training-section zfi-training-section-white">

            <div class="container">

                <div class="zfi-training-cta">

                    <div class="row align-items-center">

                        <div class="col-lg-8">

                            <div class="zfi-training-cta-content">

                                <span class="zfi-section-eyebrow"
                                      style="justify-content:flex-start;">

                                    Professional Development

                                </span>

                                <h2>
                                    Build Capacity. Strengthen Leadership.
                                    Expand Impact.
                                </h2>

                                <p>
                                    Explore ZFI's professional learning opportunities
                                    or connect with us to discuss training programs
                                    designed for your team, institution, or professional
                                    development goals.
                                </p>

                            </div>

                        </div>


                        <div class="col-lg-4">

                            <div class="zfi-training-cta-actions">

                                <a href="#"
                                   class="zfi-btn-primary">

                                    Explore Programs

                                    <i class="fa fa-arrow-right" aria-hidden="true"></i>

                                </a>

                                <a href="{{ url('/contact') }}"
                                   class="zfi-btn-outline">

                                    Contact ZFI

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


    </main>


    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')

</body>
```