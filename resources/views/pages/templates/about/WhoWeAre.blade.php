@include('layouts.home.head')
<title>Who We Are | Zakat Foundation Institute</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main>
        <!-- =====================================================
             PAGE HEADER
        ====================================================== -->
        <section class="zfi-about-hero" aria-labelledby="zfi-about-page-title">
            <div class="zfi-about-hero__pattern" aria-hidden="true"></div>
            <div class="zfi-about-hero__orb zfi-about-hero__orb--one" aria-hidden="true"></div>
            <div class="zfi-about-hero__orb zfi-about-hero__orb--two" aria-hidden="true"></div>

            <div class="container">
                <nav class="zfi-about-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Who We Are</span>
                </nav>

                <div class="zfi-about-hero__content">
                    <span class="zfi-about-eyebrow zfi-about-eyebrow--light">
                        About ZFI
                    </span>

                    <h1 id="zfi-about-page-title">
                        Education With Purpose.<br>
                        <span>Leadership With Impact.</span>
                    </h1>

                    <p>
                        Preparing principled professionals to strengthen Muslim
                        charitable work and advance the global humanitarian sector.
                    </p>

                    <a href="#about-zfi" class="zfi-about-hero__button">
                        Discover Our Story
                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             ABOUT INTRODUCTION
        ====================================================== -->
        <section class="zfi-about-intro" id="about-zfi">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <figure class="zfi-about-image">
                            <div class="zfi-about-image__frame">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Through-education-leadership-development-and-collaboration-Zakat-Foundation-Institute-is-help-819x1024.jpg"
                                    alt="Zakat Foundation Institute advancing education, leadership development, and collaboration"
                                >
                            </div>

                            <figcaption class="zfi-about-image__caption">
                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                                <div>
                                    <strong>Founded in 2020</strong>
                                    <span>By Zakat Foundation of America</span>
                                </div>
                            </figcaption>

                            <span class="zfi-about-image__accent" aria-hidden="true"></span>
                        </figure>
                    </div>

                    <div class="col-lg-7">
                        <div class="zfi-about-copy">
                            <span class="zfi-about-eyebrow">Who We Are</span>
                            <h2>Transforming the Social-Good Sector Through Education</h2>

                            <p class="zfi-about-copy__lead">
                                We are dedicated to transforming the landscape of social-good
                                sectors through specialized education and empowerment.
                            </p>

                            <p>
                                As an independent professional graduate program, Zakat Foundation
                                Institute was founded by Zakat Foundation of America in 2020. ZFI
                                provides a unique, hands-on training experience for people serving
                                the Muslim charitable sector.
                            </p>

                            <p>
                                ZFI is accredited by the Indiana Board for Proprietary Education,
                                supporting excellence and quality across our specialized programs.
                            </p>

                            <div class="zfi-about-highlights">
                                <div class="zfi-about-highlight">
                                    <i class="fa fa-certificate" aria-hidden="true"></i>
                                    <div>
                                        <strong>Accredited Education</strong>
                                        <span>Recognized by the Indiana Board for Proprietary Education</span>
                                    </div>
                                </div>

                                <div class="zfi-about-highlight">
                                    <i class="fa fa-hands-helping" aria-hidden="true"></i>
                                    <div>
                                        <strong>Sector-Focused Learning</strong>
                                        <span>Created for charitable and humanitarian professionals</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             FELLOWSHIP
        ====================================================== -->
        <section class="zfi-fellowship-feature">
            <div class="container">
                <div class="zfi-fellowship-card">
                    <div class="zfi-fellowship-card__icon" aria-hidden="true">
                        <i class="fa fa-award"></i>
                    </div>

                    <div class="zfi-fellowship-card__content">
                        <span class="zfi-about-eyebrow zfi-about-eyebrow--light">
                            Fully Funded Opportunity
                        </span>
                        <h2>Graduate Fellowships for Dedicated Professionals</h2>
                        <p>
                            Each year, ZFI awards a select number of graduate fellowships,
                            fully funded by Zakat Foundation of America, to professionals
                            who have demonstrated a strong commitment to established Muslim
                            charities.
                        </p>
                    </div>

                    <div class="zfi-fellowship-card__pathway">
                        <span class="zfi-fellowship-card__step">01</span>
                        <div>
                            <strong>Complete the ZFI Fellowship</strong>
                            <p>Build specialized knowledge and practical sector experience.</p>
                        </div>

                        <i class="fa fa-arrow-right zfi-fellowship-card__arrow" aria-hidden="true"></i>

                        <span class="zfi-fellowship-card__step">02</span>
                        <div>
                            <strong>Progress to the Flagship MS</strong>
                            <p>
                                Successful fellows may enroll in the fully funded MS in
                                Philanthropic Studies at Indiana University Lilly Family
                                School of Philanthropy.
                            </p>
                        </div>
                    </div>

                    <a href="{{ url('/fellowship') }}" class="zfi-fellowship-card__button">
                        Explore the Fellowship
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             LEARNING EXPERIENCE
        ====================================================== -->
        <section class="zfi-learning-experience">
            <div class="container">
                <div class="zfi-section-heading">
                    <span class="zfi-about-eyebrow">The ZFI Experience</span>
                    <h2>Flexible Learning, Real-World Preparation</h2>
                    <p>
                        A focused graduate experience designed around the needs of
                        working charitable and humanitarian professionals.
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <article class="zfi-experience-card">
                            <span class="zfi-experience-card__number">01</span>
                            <div class="zfi-experience-card__icon">
                                <i class="fa fa-globe" aria-hidden="true"></i>
                            </div>
                            <h3>Global Community</h3>
                            <p>
                                ZFI welcomed its first cohort in Fall 2020, bringing
                                together fellows from the United States and abroad.
                            </p>
                        </article>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <article class="zfi-experience-card">
                            <span class="zfi-experience-card__number">02</span>
                            <div class="zfi-experience-card__icon">
                                <i class="fa fa-laptop" aria-hidden="true"></i>
                            </div>
                            <h3>Primarily Online</h3>
                            <p>
                                Coursework is primarily delivered online, allowing
                                professionals to learn while continuing their service.
                            </p>
                        </article>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        <article class="zfi-experience-card">
                            <span class="zfi-experience-card__number">03</span>
                            <div class="zfi-experience-card__icon">
                                <i class="fa fa-briefcase" aria-hidden="true"></i>
                            </div>
                            <h3>Applied Experience</h3>
                            <p>
                                Limited in-person seminars and internships connect
                                academic learning with meaningful professional practice.
                            </p>
                        </article>
                    </div>
                </div>

                <div class="zfi-learning-cta">
                    <p>
                        Join us at ZFI, where education meets purpose—and together,
                        we shape a brighter future for the world.
                    </p>
                    <a href="{{ url('/programs') }}">
                        Explore Our Programs
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             MISSION AND ACADEMIC PARTNERSHIP
        ====================================================== -->
        <section class="zfi-mission-partnership">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="zfi-mission-copy">
                            <span class="zfi-about-eyebrow">Our Aim</span>
                            <h2>Advancing Humanitarian and Development Leadership</h2>
                            <p>
                                Our aim is to offer advanced degrees in humanitarian and
                                development studies, empowering local charitable-work leaders
                                with specialized knowledge and professional skills.
                            </p>

                            <blockquote>
                                <i class="fa fa-quote-left" aria-hidden="true"></i>
                                <p>
                                    We prepare professionals to respond to urgent systemic
                                    challenges with knowledge, purpose, and principled leadership.
                                </p>
                            </blockquote>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <article class="zfi-academic-partner">
                            <span class="zfi-academic-partner__label">Academic Partnership</span>
                            <div class="zfi-academic-partner__icon">
                                <i class="fa fa-university" aria-hidden="true"></i>
                            </div>
                            <h3>Indiana University Lilly Family School of Philanthropy</h3>
                            <p>
                                ZFI partners with the Indiana University Lilly Family School
                                of Philanthropy to provide specialized coursework to students
                                and professionals with a demonstrated commitment to serving the
                                Muslim charitable sector.
                            </p>
                            <p>
                                The Lilly Family School of Philanthropy is the world's first
                                school dedicated solely to the study and teaching of philanthropy.
                            </p>
                            <a href="{{ url('/partners') }}">
                                View Our Partnerships
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')

    <style>
        :root {
            --zfi-about-blue: #055296;
            --zfi-about-blue-dark: #10344f;
            --zfi-about-green: #82b295;
            --zfi-about-text: #536879;
            --zfi-about-light: #f5f8fa;
            --zfi-about-border: #e3ebf0;
            --zfi-about-white: #ffffff;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Page header */

        .zfi-about-hero {
            position: relative;
            min-height: 510px;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding: 115px 0 85px;
            background: linear-gradient(125deg, #082d4b 0%, #055296 58%, #176a84 100%);
        }

        .zfi-about-hero__pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        .zfi-about-hero__orb {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .zfi-about-hero__orb--one {
            top: -180px;
            right: -90px;
            width: 440px;
            height: 440px;
            border: 85px solid rgba(255,255,255,.045);
        }

        .zfi-about-hero__orb--two {
            bottom: -210px;
            left: 38%;
            width: 380px;
            height: 380px;
            background: rgba(130,178,149,.11);
            filter: blur(2px);
        }

        .zfi-about-hero .container {
            position: relative;
            z-index: 1;
        }

        .zfi-about-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 42px;
            color: rgba(255,255,255,.6);
            font: 500 11px/1.4 "Poppins", sans-serif;
            letter-spacing: .3px;
        }

        .zfi-about-breadcrumb a {
            color: rgba(255,255,255,.78);
            text-decoration: none;
        }

        .zfi-about-breadcrumb a:hover {
            color: #fff;
        }

        .zfi-about-breadcrumb i {
            font-size: 7px;
        }

        .zfi-about-hero__content {
            max-width: 790px;
        }

        .zfi-about-eyebrow {
            display: inline-block;
            margin-bottom: 11px;
            color: var(--zfi-about-green);
            font: 700 10px/1.4 "Poppins", sans-serif;
            letter-spacing: 1.9px;
            text-transform: uppercase;
        }

        .zfi-about-eyebrow--light {
            color: #b6dcc5;
        }

        .zfi-about-hero h1 {
            margin: 0 0 20px;
            color: #fff;
            font: 700 clamp(39px, 5.5vw, 64px)/1.12 "Poppins", sans-serif;
            letter-spacing: -1.8px;
        }

        .zfi-about-hero h1 span {
            color: #aed2bd;
        }

        .zfi-about-hero__content > p {
            max-width: 650px;
            margin: 0 0 28px;
            color: rgba(255,255,255,.75);
            font: 400 16px/1.75 "Poppins", sans-serif;
        }

        .zfi-about-hero__button,
        .zfi-fellowship-card__button,
        .zfi-learning-cta a,
        .zfi-academic-partner a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none !important;
            transition: transform .25s ease, background-color .25s ease, color .25s ease;
        }

        .zfi-about-hero__button {
            padding: 13px 20px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;
            background: var(--zfi-about-green);
            color: var(--zfi-about-blue-dark) !important;
            font: 700 11px/1.4 "Poppins", sans-serif;
        }

        .zfi-about-hero__button:hover {
            background: #fff;
            transform: translateY(-2px);
        }

        /* Introduction */

        .zfi-about-intro {
            padding: 95px 0;
            background: #fff;
        }

        .zfi-about-image {
            position: relative;
            max-width: 455px;
            margin: 0 auto;
            padding: 0 20px 25px 0;
        }

        .zfi-about-image__frame {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            box-shadow: 0 25px 60px rgba(16,52,79,.17);
        }

        .zfi-about-image__frame::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(8,45,75,.28), transparent 45%);
            content: "";
            pointer-events: none;
        }

        .zfi-about-image img {
            display: block;
            width: 100%;
            height: 570px;
            object-fit: cover;
            object-position: center;
        }

        .zfi-about-image__caption {
            position: absolute;
            right: 0;
            bottom: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 255px;
            padding: 17px 19px;
            border: 1px solid rgba(255,255,255,.75);
            border-radius: 13px;
            background: rgba(255,255,255,.93);
            box-shadow: 0 14px 35px rgba(16,52,79,.16);
            backdrop-filter: blur(12px);
        }

        .zfi-about-image__caption > i {
            display: grid;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 10px;
            background: rgba(5,82,150,.08);
            color: var(--zfi-about-blue);
        }

        .zfi-about-image__caption strong,
        .zfi-about-image__caption span {
            display: block;
        }

        .zfi-about-image__caption strong {
            color: var(--zfi-about-blue-dark);
            font: 700 13px/1.4 "Poppins", sans-serif;
        }

        .zfi-about-image__caption span {
            margin-top: 2px;
            color: var(--zfi-about-text);
            font: 400 10px/1.4 "Poppins", sans-serif;
        }

        .zfi-about-image__accent {
            position: absolute;
            right: 0;
            bottom: 4px;
            width: 125px;
            height: 125px;
            border-radius: 18px;
            background: rgba(130,178,149,.17);
            transform: translate(13px, 13px);
            z-index: -1;
        }

        .zfi-about-copy {
            max-width: 690px;
        }

        .zfi-about-copy h2,
        .zfi-fellowship-card h2,
        .zfi-section-heading h2,
        .zfi-mission-copy h2 {
            margin: 0 0 18px;
            color: var(--zfi-about-blue-dark);
            font: 700 clamp(28px, 3.5vw, 40px)/1.25 "Poppins", sans-serif;
            letter-spacing: -.7px;
        }

        .zfi-about-copy > p {
            margin: 0 0 14px;
            color: var(--zfi-about-text);
            font: 400 14px/1.8 "Poppins", sans-serif;
        }

        .zfi-about-copy__lead {
            padding-left: 17px;
            border-left: 3px solid var(--zfi-about-green);
            color: var(--zfi-about-blue-dark) !important;
            font-size: 15.5px !important;
            font-weight: 500 !important;
        }

        .zfi-about-highlights {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 24px;
        }

        .zfi-about-highlight {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 15px;
            border: 1px solid var(--zfi-about-border);
            border-radius: 12px;
            background: var(--zfi-about-light);
        }

        .zfi-about-highlight > i {
            margin-top: 2px;
            color: var(--zfi-about-green);
            font-size: 16px;
        }

        .zfi-about-highlight strong,
        .zfi-about-highlight span {
            display: block;
        }

        .zfi-about-highlight strong {
            margin-bottom: 3px;
            color: var(--zfi-about-blue-dark);
            font: 700 11px/1.4 "Poppins", sans-serif;
        }

        .zfi-about-highlight span {
            color: var(--zfi-about-text);
            font: 400 9.5px/1.55 "Poppins", sans-serif;
        }

        /* Fellowship */

        .zfi-fellowship-feature {
            padding: 0 0 90px;
            background: #fff;
        }

        .zfi-fellowship-card {
            position: relative;
            display: grid;
            grid-template-columns: 66px minmax(230px,.85fr) minmax(380px,1.25fr) auto;
            align-items: center;
            gap: 25px;
            padding: 38px;
            overflow: hidden;
            border-radius: 22px;
            background: linear-gradient(125deg, #10344f, #055296);
            box-shadow: 0 24px 60px rgba(5,82,150,.2);
        }

        .zfi-fellowship-card::after {
            position: absolute;
            top: -120px;
            right: -95px;
            width: 290px;
            height: 290px;
            border: 55px solid rgba(255,255,255,.045);
            border-radius: 50%;
            content: "";
        }

        .zfi-fellowship-card__icon {
            position: relative;
            z-index: 1;
            display: grid;
            width: 66px;
            height: 66px;
            place-items: center;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 16px;
            background: rgba(255,255,255,.09);
            color: #b7dcc5;
            font-size: 24px;
        }

        .zfi-fellowship-card__content,
        .zfi-fellowship-card__pathway,
        .zfi-fellowship-card__button {
            position: relative;
            z-index: 1;
        }

        .zfi-fellowship-card h2 {
            margin-bottom: 10px;
            color: #fff;
            font-size: 24px;
        }

        .zfi-fellowship-card__content p {
            margin: 0;
            color: rgba(255,255,255,.7);
            font: 400 11.5px/1.7 "Poppins", sans-serif;
        }

        .zfi-fellowship-card__pathway {
            display: grid;
            grid-template-columns: 28px minmax(0,1fr) 16px 28px minmax(0,1fr);
            align-items: center;
            gap: 9px;
            padding: 16px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 13px;
            background: rgba(255,255,255,.07);
        }

        .zfi-fellowship-card__step {
            display: grid;
            width: 28px;
            height: 28px;
            place-items: center;
            border-radius: 50%;
            background: var(--zfi-about-green);
            color: var(--zfi-about-blue-dark);
            font: 700 9px/1 "Poppins", sans-serif;
        }

        .zfi-fellowship-card__pathway strong {
            display: block;
            color: #fff;
            font: 600 10px/1.4 "Poppins", sans-serif;
        }

        .zfi-fellowship-card__pathway p {
            margin: 3px 0 0;
            color: rgba(255,255,255,.6);
            font: 400 8.5px/1.45 "Poppins", sans-serif;
        }

        .zfi-fellowship-card__arrow {
            color: rgba(255,255,255,.35);
            font-size: 9px;
        }

        .zfi-fellowship-card__button {
            padding: 11px 15px;
            border-radius: 8px;
            background: var(--zfi-about-green);
            color: var(--zfi-about-blue-dark) !important;
            font: 700 9px/1.4 "Poppins", sans-serif;
            white-space: nowrap;
        }

        .zfi-fellowship-card__button:hover {
            background: #fff;
            transform: translateY(-2px);
        }

        /* Learning experience */

        .zfi-learning-experience {
            padding: 85px 0;
            background:
                radial-gradient(circle at 8% 18%, rgba(130,178,149,.11), transparent 28%),
                var(--zfi-about-light);
        }

        .zfi-section-heading {
            max-width: 720px;
            margin: 0 auto 42px;
            text-align: center;
        }

        .zfi-section-heading h2 {
            margin-bottom: 10px;
        }

        .zfi-section-heading > p {
            margin: 0;
            color: var(--zfi-about-text);
            font: 400 13.5px/1.7 "Poppins", sans-serif;
        }

        .zfi-experience-card {
            position: relative;
            height: 100%;
            min-height: 245px;
            padding: 26px;
            overflow: hidden;
            border: 1px solid var(--zfi-about-border);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 35px rgba(16,52,79,.07);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .zfi-experience-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 45px rgba(16,52,79,.12);
        }

        .zfi-experience-card__number {
            position: absolute;
            top: 13px;
            right: 19px;
            color: rgba(5,82,150,.055);
            font: 800 55px/1 "Poppins", sans-serif;
        }

        .zfi-experience-card__icon {
            display: grid;
            width: 47px;
            height: 47px;
            margin-bottom: 20px;
            place-items: center;
            border-radius: 12px;
            background: rgba(5,82,150,.08);
            color: var(--zfi-about-blue);
            font-size: 17px;
        }

        .zfi-experience-card h3 {
            margin: 0 0 10px;
            color: var(--zfi-about-blue-dark);
            font: 700 18px/1.4 "Poppins", sans-serif;
        }

        .zfi-experience-card p {
            margin: 0;
            color: var(--zfi-about-text);
            font: 400 12px/1.7 "Poppins", sans-serif;
        }

        .zfi-learning-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-top: 27px;
            padding: 18px 21px;
            border: 1px solid rgba(5,82,150,.09);
            border-radius: 13px;
            background: rgba(255,255,255,.75);
        }

        .zfi-learning-cta p {
            margin: 0;
            color: var(--zfi-about-blue-dark);
            font: 500 12px/1.6 "Poppins", sans-serif;
        }

        .zfi-learning-cta a,
        .zfi-academic-partner a {
            color: var(--zfi-about-blue) !important;
            font: 700 10px/1.4 "Poppins", sans-serif;
            white-space: nowrap;
        }

        .zfi-learning-cta a:hover,
        .zfi-academic-partner a:hover {
            color: var(--zfi-about-green) !important;
        }

        /* Mission and partnership */

        .zfi-mission-partnership {
            padding: 90px 0;
            background: #fff;
        }

        .zfi-mission-copy {
            max-width: 580px;
        }

        .zfi-mission-copy > p {
            margin: 0 0 22px;
            color: var(--zfi-about-text);
            font: 400 14px/1.8 "Poppins", sans-serif;
        }

        .zfi-mission-copy blockquote {
            position: relative;
            margin: 0;
            padding: 20px 22px 20px 54px;
            border: 1px solid var(--zfi-about-border);
            border-left: 3px solid var(--zfi-about-green);
            border-radius: 0 12px 12px 0;
            background: var(--zfi-about-light);
        }

        .zfi-mission-copy blockquote i {
            position: absolute;
            top: 22px;
            left: 21px;
            color: var(--zfi-about-green);
        }

        .zfi-mission-copy blockquote p {
            margin: 0;
            color: var(--zfi-about-blue-dark);
            font: 600 12px/1.7 "Poppins", sans-serif;
        }

        .zfi-academic-partner {
            position: relative;
            padding: 34px;
            overflow: hidden;
            border: 1px solid var(--zfi-about-border);
            border-radius: 19px;
            background: var(--zfi-about-light);
            box-shadow: 0 18px 50px rgba(16,52,79,.09);
        }

        .zfi-academic-partner::before {
            position: absolute;
            inset: 0 0 auto;
            height: 4px;
            background: linear-gradient(90deg, var(--zfi-about-blue), var(--zfi-about-green));
            content: "";
        }

        .zfi-academic-partner__label {
            color: var(--zfi-about-green);
            font: 700 9px/1.4 "Poppins", sans-serif;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .zfi-academic-partner__icon {
            display: grid;
            width: 48px;
            height: 48px;
            margin: 13px 0 17px;
            place-items: center;
            border-radius: 12px;
            background: var(--zfi-about-blue);
            color: #fff;
            font-size: 17px;
            box-shadow: 0 9px 22px rgba(5,82,150,.18);
        }

        .zfi-academic-partner h3 {
            margin: 0 0 12px;
            color: var(--zfi-about-blue-dark);
            font: 700 21px/1.4 "Poppins", sans-serif;
        }

        .zfi-academic-partner p {
            margin: 0 0 12px;
            color: var(--zfi-about-text);
            font: 400 12px/1.7 "Poppins", sans-serif;
        }

        .zfi-academic-partner a {
            margin-top: 8px;
        }

        /* Responsive */

        @media (max-width: 1199px) {
            .zfi-fellowship-card {
                grid-template-columns: 58px minmax(220px,.8fr) minmax(330px,1.2fr);
            }

            .zfi-fellowship-card__button {
                grid-column: 2 / -1;
                justify-self: start;
            }
        }

        @media (max-width: 991px) {
            .zfi-about-hero {
                min-height: 450px;
                padding: 100px 0 70px;
            }

            .zfi-about-intro,
            .zfi-learning-experience,
            .zfi-mission-partnership {
                padding: 75px 0;
            }

            .zfi-about-image {
                max-width: 560px;
            }

            .zfi-about-image img {
                height: 610px;
            }

            .zfi-about-copy {
                max-width: none;
            }

            .zfi-fellowship-feature {
                padding-bottom: 75px;
            }

            .zfi-fellowship-card {
                grid-template-columns: 58px minmax(0,1fr);
                gap: 19px;
                padding: 30px;
            }

            .zfi-fellowship-card__pathway,
            .zfi-fellowship-card__button {
                grid-column: 2;
            }

            .zfi-experience-card {
                min-height: 225px;
            }
        }

        @media (max-width: 767px) {
            .zfi-about-hero {
                min-height: 410px;
                padding: 90px 0 60px;
            }

            .zfi-about-breadcrumb {
                margin-bottom: 30px;
            }

            .zfi-about-hero__content > p {
                font-size: 14px;
            }

            .zfi-about-intro,
            .zfi-learning-experience,
            .zfi-mission-partnership {
                padding: 62px 0;
            }

            .zfi-about-image {
                padding-right: 12px;
            }

            .zfi-about-image img {
                height: 500px;
            }

            .zfi-about-highlights {
                grid-template-columns: 1fr;
            }

            .zfi-fellowship-feature {
                padding-bottom: 62px;
            }

            .zfi-fellowship-card {
                display: block;
                padding: 27px 23px;
            }

            .zfi-fellowship-card__icon {
                width: 52px;
                height: 52px;
                margin-bottom: 18px;
                font-size: 19px;
            }

            .zfi-fellowship-card__pathway {
                grid-template-columns: 28px minmax(0,1fr);
                margin-top: 20px;
            }

            .zfi-fellowship-card__arrow {
                display: none;
            }

            .zfi-fellowship-card__button {
                width: 100%;
                margin-top: 18px;
            }

            .zfi-section-heading {
                margin-bottom: 30px;
            }

            .zfi-experience-card {
                min-height: 0;
            }

            .zfi-learning-cta {
                align-items: flex-start;
                flex-direction: column;
            }

            .zfi-academic-partner {
                padding: 27px 23px;
            }
        }

        @media (max-width: 480px) {
            .zfi-about-hero h1 {
                font-size: 36px;
            }

            .zfi-about-image img {
                height: 420px;
            }

            .zfi-about-image__caption {
                right: 4px;
                min-width: 235px;
            }

            .zfi-fellowship-card__pathway {
                padding: 13px;
            }

            .zfi-learning-cta a {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .zfi-about-hero__button,
            .zfi-fellowship-card__button,
            .zfi-experience-card {
                transition: none;
            }
        }

        /* =====================================================
           FINAL VISUAL REFINEMENT + RESPONSIVE IMAGE HERO
        ====================================================== */

        .zfi-about-hero {
            width: 100%;
            min-height: 350px;
            height: 350px;
            padding: 50px 0 35px;
            background-image:
                linear-gradient(90deg, rgba(7,38,63,.92) 0%, rgba(5,82,150,.76) 52%, rgba(10,48,72,.46) 100%),
                url("https://www.zfinstitutes.com/wp-content/uploads/2026/08/Through-education-leadership-development-and-collaboration-Zakat-Foundation-Institute-is-help-819x1024.jpg");
            background-position: center 38%;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .zfi-about-hero__pattern {
            opacity: .42;
        }

        .zfi-about-hero__orb--one {
            top: -240px;
            opacity: .55;
        }

        .zfi-about-hero__orb--two {
            display: none;
        }

        .zfi-about-breadcrumb {
            margin-bottom: 20px;
        }

        .zfi-about-hero h1 {
            margin-bottom: 11px;
            font-size: clamp(34px, 4.2vw, 49px);
            line-height: 1.08;
        }

        .zfi-about-hero__content > p {
            max-width: 610px;
            margin-bottom: 16px;
            font-size: 13px;
            line-height: 1.6;
        }

        .zfi-about-hero__button {
            padding: 10px 16px;
            font-size: 9.5px;
        }

        .zfi-about-hero__content {
            animation: zfiHeroReveal .85s cubic-bezier(.2,.75,.25,1) both;
        }

        .zfi-about-intro {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 92% 15%, rgba(130,178,149,.1), transparent 24%),
                #fff;
        }

        .zfi-about-intro::before {
            position: absolute;
            top: 55px;
            right: -65px;
            width: 180px;
            height: 180px;
            border: 34px solid rgba(5,82,150,.035);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .zfi-about-image__frame {
            transition: transform .5s ease, box-shadow .5s ease;
        }

        .zfi-about-image__frame img {
            transition: transform .75s ease;
        }

        .zfi-about-image:hover .zfi-about-image__frame {
            transform: translateY(-6px);
            box-shadow: 0 34px 70px rgba(16,52,79,.22);
        }

        .zfi-about-image:hover img {
            transform: scale(1.035);
        }

        .zfi-about-highlight {
            position: relative;
            overflow: hidden;
            transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
        }

        .zfi-about-highlight::after {
            position: absolute;
            right: -30px;
            bottom: -35px;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: rgba(130,178,149,.08);
            content: "";
        }

        .zfi-about-highlight:hover {
            border-color: rgba(130,178,149,.5);
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(16,52,79,.09);
        }

        .zfi-fellowship-card {
            isolation: isolate;
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .zfi-fellowship-card::before {
            position: absolute;
            top: 0;
            left: -120%;
            z-index: -1;
            width: 55%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.055), transparent);
            content: "";
            transform: skewX(-18deg);
            transition: left .9s ease;
        }

        .zfi-fellowship-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 32px 72px rgba(5,82,150,.26);
        }

        .zfi-fellowship-card:hover::before {
            left: 140%;
        }

        .zfi-learning-experience {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(rgba(5,82,150,.018) 1px, transparent 1px),
                linear-gradient(90deg, rgba(5,82,150,.018) 1px, transparent 1px),
                radial-gradient(circle at 8% 18%, rgba(130,178,149,.12), transparent 28%),
                var(--zfi-about-light);
            background-size: 44px 44px, 44px 44px, auto, auto;
        }

        .zfi-experience-card::after {
            position: absolute;
            right: -45px;
            bottom: -55px;
            width: 125px;
            height: 125px;
            border: 22px solid rgba(5,82,150,.025);
            border-radius: 50%;
            content: "";
        }

        .zfi-experience-card__icon {
            position: relative;
            z-index: 1;
            transition: transform .35s ease, background-color .35s ease, color .35s ease;
        }

        .zfi-experience-card:hover .zfi-experience-card__icon {
            background: var(--zfi-about-blue);
            color: #fff;
            transform: rotate(-7deg) scale(1.08);
        }

        .zfi-learning-cta {
            box-shadow: 0 10px 30px rgba(16,52,79,.06);
            transition: border-color .3s ease, box-shadow .3s ease;
        }

        .zfi-learning-cta:hover {
            border-color: rgba(130,178,149,.45);
            box-shadow: 0 15px 38px rgba(16,52,79,.1);
        }

        .zfi-mission-partnership {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 88% 76%, rgba(5,82,150,.07), transparent 24%),
                #fff;
        }

        .zfi-academic-partner {
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .zfi-academic-partner:hover {
            transform: translateY(-6px);
            box-shadow: 0 27px 62px rgba(16,52,79,.14);
        }

        .zfi-academic-partner__icon {
            transition: transform .35s ease, background-color .35s ease;
        }

        .zfi-academic-partner:hover .zfi-academic-partner__icon {
            background: var(--zfi-about-green);
            transform: rotate(-6deg);
        }

        /* Scroll reveal animation classes added by JavaScript */

        .zfi-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .7s ease, transform .7s cubic-bezier(.2,.75,.25,1);
        }

        .zfi-reveal.zfi-is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .zfi-reveal-delay-1 {
            transition-delay: .1s;
        }

        .zfi-reveal-delay-2 {
            transition-delay: .2s;
        }

        @keyframes zfiHeroReveal {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 991px) {
            .zfi-about-hero {
                min-height: 320px;
                height: 320px;
                padding: 42px 0 30px;
                background-position: center 35%;
            }

            .zfi-about-breadcrumb {
                margin-bottom: 16px;
            }

            .zfi-about-hero h1 {
                font-size: 39px;
            }
        }

        @media (max-width: 767px) {
            .zfi-about-hero {
                min-height: 290px;
                height: 290px;
                padding: 34px 0 25px;
                background-position: 58% center;
            }

            .zfi-about-hero h1 {
                font-size: 32px;
                letter-spacing: -.8px;
            }

            .zfi-about-hero__content > p {
                max-width: 500px;
                font-size: 11.5px;
            }

            .zfi-about-hero__button {
                padding: 9px 14px;
                font-size: 9px;
            }
        }

        @media (max-width: 480px) {
            .zfi-about-hero {
                min-height: 280px;
                height: 280px;
                background-position: 62% center;
            }

            .zfi-about-hero h1 {
                font-size: 28px;
            }

            .zfi-about-hero__content > p {
                margin-bottom: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .zfi-about-hero__content {
                animation: none;
            }

            .zfi-reveal,
            .zfi-reveal.zfi-is-visible {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .zfi-about-image__frame,
            .zfi-about-image__frame img,
            .zfi-about-highlight,
            .zfi-fellowship-card,
            .zfi-fellowship-card::before,
            .zfi-experience-card__icon,
            .zfi-academic-partner,
            .zfi-academic-partner__icon {
                transition: none;
            }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            const revealGroups = [
                ".zfi-about-image",
                ".zfi-about-copy",
                ".zfi-fellowship-card",
                ".zfi-section-heading",
                ".zfi-experience-card",
                ".zfi-learning-cta",
                ".zfi-mission-copy",
                ".zfi-academic-partner"
            ];

            const revealItems = Array.from(
                document.querySelectorAll(revealGroups.join(","))
            );

            revealItems.forEach(function (item) {
                item.classList.add("zfi-reveal");
            });

            document.querySelectorAll(".zfi-experience-card").forEach(function (card, index) {
                card.classList.add("zfi-reveal-delay-" + Math.min(index, 2));
            });

            if (reduceMotion || !("IntersectionObserver" in window)) {
                revealItems.forEach(function (item) {
                    item.classList.add("zfi-is-visible");
                });
                return;
            }

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add("zfi-is-visible");
                    observer.unobserve(entry.target);
                });
            }, {
                threshold: 0.12,
                rootMargin: "0px 0px -35px 0px"
            });

            revealItems.forEach(function (item) {
                observer.observe(item);
            });
        });
    </script>

</body>
