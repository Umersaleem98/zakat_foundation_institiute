@include('layouts.home.head')
<title>Our Faculty | Zakat Foundation Institute</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main>
        <!-- =====================================================
             FACULTY PAGE HEADER
        ====================================================== -->
        <section class="zfi-faculty-hero" aria-labelledby="faculty-page-title">
            <div class="zfi-faculty-hero__pattern" aria-hidden="true"></div>

            <div class="container">
                <nav class="zfi-faculty-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Faculty</span>
                </nav>

                <div class="zfi-faculty-hero__content">
                    <span class="zfi-faculty-eyebrow zfi-faculty-eyebrow--light">
                        Academic Community
                    </span>
                    <h1 id="faculty-page-title">Meet Our Faculty</h1>
                    <p>
                        Learn from scholars and practitioners whose research,
                        teaching, and field experience connect knowledge with
                        meaningful humanitarian action.
                    </p>
                    <a href="#faculty-members" class="zfi-faculty-hero__button">
                        Explore Faculty Profiles
                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             FACULTY INTRODUCTION
        ====================================================== -->
        <section class="zfi-faculty-intro" id="faculty-members">
            <div class="container">
                <header class="zfi-faculty-heading">
                    <span class="zfi-faculty-eyebrow">Faculty at ZFI</span>
                    <h2>Scholarship Grounded in Service</h2>
                    <p>
                        Our faculty brings interdisciplinary expertise in public policy,
                        governance, philanthropy, religion, migration, peacebuilding,
                        higher education, and humanitarian studies.
                    </p>
                </header>

                <div class="zfi-faculty-strengths" aria-label="Faculty strengths">
                    <div><i class="fa fa-book-open" aria-hidden="true"></i><span>Research-Led Teaching</span></div>
                    <div><i class="fa fa-globe" aria-hidden="true"></i><span>Global Perspective</span></div>
                    <div><i class="fa fa-users" aria-hidden="true"></i><span>Interdisciplinary Expertise</span></div>
                    <div><i class="fa fa-hands-helping" aria-hidden="true"></i><span>Practice With Purpose</span></div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             FACULTY DIRECTORY
        ====================================================== -->
        <section class="zfi-faculty-directory">
            <div class="container">
                <div class="row g-4">
                    <!-- Dr. Zainab Farhat -->
                    <div class="col-xl-6">
                        <article class="zfi-faculty-card">
                            <div class="zfi-faculty-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/female.png"
                                    alt="Dr. Zainab Farhat, Assistant Professor"
                                >
                                <span class="zfi-faculty-card__badge">Public Policy</span>
                            </div>

                            <div class="zfi-faculty-card__content">
                                <span class="zfi-faculty-card__role">Assistant Professor</span>
                                <h3>Dr. Zainab Farhat</h3>
                                <p class="zfi-faculty-card__summary">
                                    A public-policy scholar whose research examines Muslim
                                    communities, social inclusion, and access to education.
                                </p>

                                <details class="zfi-faculty-details">
                                    <summary>
                                        Read Full Profile
                                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                    </summary>
                                    <div>
                                        <p>
                                            Dr. Farhat holds a PhD in Public Policy, Law, and
                                            Governance from the Central University of Rajasthan.
                                            Her research focuses on the ghettoization of the Muslim
                                            community and access to education in Ajmer, Rajasthan, India.
                                        </p>
                                        <p>
                                            Before joining Zakat Foundation Institute, she gained
                                            valuable experience with Lovely Professional University
                                            and the Indiana University Lilly Family School of Philanthropy.
                                        </p>
                                    </div>
                                </details>

                                <a class="zfi-faculty-card__email" href="mailto:zainab.farhat@zfinstitute.com">
                                    <i class="fa fa-envelope" aria-hidden="true"></i>
                                    zainab.farhat@zfinstitute.com
                                </a>
                            </div>
                        </article>
                    </div>

                    <!-- Dr. Malaika Ouacha -->
                    <div class="col-xl-6">
                        <article class="zfi-faculty-card">
                            <div class="zfi-faculty-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Malaika-Ouacha.png"
                                    alt="Dr. Malaika Ouacha, Assistant Professor"
                                    loading="lazy"
                                >
                                <span class="zfi-faculty-card__badge">Faculty</span>
                            </div>

                            <div class="zfi-faculty-card__content">
                                <span class="zfi-faculty-card__role">Assistant Professor</span>
                                <h3>Dr. Malaika Ouacha</h3>
                                <p class="zfi-faculty-card__summary">
                                    Dr. Malaika Ouacha contributes to ZFI's academic community
                                    as an Assistant Professor.
                                </p>

                                <div class="zfi-faculty-card__notice">
                                    <i class="fa fa-info-circle" aria-hidden="true"></i>
                                    <span>Additional faculty profile details will be available soon.</span>
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Dr. Ken Chitwood -->
                    <div class="col-xl-6">
                        <article class="zfi-faculty-card">
                            <div class="zfi-faculty-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Ken-Chitwood-1.png"
                                    alt="Dr. Ken Chitwood, member of the editorial team for ZFI Journals"
                                    loading="lazy"
                                >
                                <span class="zfi-faculty-card__badge">Religion &amp; Global Studies</span>
                            </div>

                            <div class="zfi-faculty-card__content">
                                <span class="zfi-faculty-card__role">Editorial Team Member, ZFI Journals</span>
                                <h3>Dr. Ken Chitwood</h3>
                                <p class="zfi-faculty-card__summary">
                                    A scholar, journalist, and researcher specializing in
                                    religion, global studies, interfaith engagement, and civic life.
                                </p>

                                <details class="zfi-faculty-details">
                                    <summary>
                                        Read Full Profile
                                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                    </summary>
                                    <div>
                                        <p>
                                            Dr. Ken Chitwood is a Habilitation Candidate in the
                                            Department for the Study of Religion at Universität
                                            Bayreuth, Germany, where he explores the intersections
                                            of religion, globality, and everyday life.
                                        </p>
                                        <p>
                                            Beyond academia, he is a prominent journalist specializing
                                            in religion and civic life. He serves as Senior Correspondent
                                            for Interfaith America Magazine, European Correspondent for
                                            Christianity Today, and an Editor at ReligionLink.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>

                    <!-- Dr. Zia Obaid -->
                    <div class="col-xl-6">
                        <article class="zfi-faculty-card">
                            <div class="zfi-faculty-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Zia-Obaid.png"
                                    alt="Dr. Zia Obaid, Faculty"
                                    loading="lazy"
                                >
                                <span class="zfi-faculty-card__badge">Public Administration</span>
                            </div>

                            <div class="zfi-faculty-card__content">
                                <span class="zfi-faculty-card__role">Faculty</span>
                                <h3>Dr. Zia Obaid</h3>
                                <p class="zfi-faculty-card__summary">
                                    An academic leader with expertise in public policy,
                                    development studies, higher education management, and research.
                                </p>

                                <details class="zfi-faculty-details">
                                    <summary>
                                        Read Full Profile
                                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                    </summary>
                                    <div>
                                        <p>
                                            Dr. Obaid leads academic, administrative, and financial
                                            operations. He holds a PhD in Public Administration &amp;
                                            Policy from Florida State University, where he received
                                            the Fulbright Scholarship.
                                        </p>
                                        <p>
                                            He also completed an MPhil in Public Administration at the
                                            University of Bergen, Norway, and an MPA at the University
                                            of Peshawar, Pakistan.
                                        </p>
                                        <p>
                                            His leadership roles include Director of the Office of
                                            Research Innovation &amp; Commercialization at the University
                                            of Peshawar, Adjunct Professor at Florida State University,
                                            and Coordinator of the PhD Program at the Institute of
                                            Management Studies.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>

                    <!-- Dr. Amjad M. Saleem -->
                    <div class="col-xl-6 mx-xl-auto">
                        <article class="zfi-faculty-card">
                            <div class="zfi-faculty-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr-Amjad-M-Saleem.png"
                                    alt="Dr. Amjad M. Saleem, Associate Professor of Humanitarian Studies"
                                    loading="lazy"
                                >
                                <span class="zfi-faculty-card__badge">Humanitarian Studies</span>
                            </div>

                            <div class="zfi-faculty-card__content">
                                <span class="zfi-faculty-card__role">Associate Professor, Humanitarian Studies</span>
                                <h3>Dr. Amjad M. Saleem</h3>
                                <p class="zfi-faculty-card__summary">
                                    A humanitarian leader with more than 20 years of experience
                                    in peacebuilding, interfaith dialogue, and social entrepreneurship.
                                </p>

                                <details class="zfi-faculty-details">
                                    <summary>
                                        Read Full Profile
                                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                    </summary>
                                    <div>
                                        <p>
                                            Dr. Saleem holds a PhD in Ethno-Politics and an MBA in
                                            Management &amp; Marketing. He leads projects in volunteering,
                                            youth engagement, and education development.
                                        </p>
                                        <p>
                                            His work translates organizational strategy into scalable,
                                            youth-led action that supports peacebuilding, dialogue, and
                                            sustainable social impact.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             ACADEMIC CTA
        ====================================================== -->
        <section class="zfi-faculty-cta">
            <div class="container">
                <div class="zfi-faculty-cta__card">
                    <div>
                        <span class="zfi-faculty-eyebrow zfi-faculty-eyebrow--light">Learn With ZFI</span>
                        <h2>Study With Scholars and Practitioners</h2>
                        <p>Explore academic pathways designed for meaningful humanitarian leadership.</p>
                    </div>
                    <a href="{{ url('/programs') }}">
                        Explore Our Programs
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')

    <style>
        :root {
            --zfi-faculty-blue: #055296;
            --zfi-faculty-navy: #10344f;
            --zfi-faculty-green: #82b295;
            --zfi-faculty-text: #566b7b;
            --zfi-faculty-light: #f5f8fa;
            --zfi-faculty-border: #e2eaf0;
        }

        html { scroll-behavior: smooth; }

        /* Page header */

        .zfi-faculty-hero {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 350px;
            height: 350px;
            overflow: hidden;
            padding: 50px 0 35px;
            background-image:
                linear-gradient(90deg,rgba(7,38,63,.95),rgba(5,82,150,.78) 54%,rgba(10,48,72,.5)),
                url("https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Ken-Chitwood-1.png");
            background-position: center 28%;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .zfi-faculty-hero__pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
            background-size: 48px 48px;
            opacity: .45;
            pointer-events: none;
        }

        .zfi-faculty-hero .container { position: relative; z-index: 1; }

        .zfi-faculty-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: rgba(255,255,255,.62);
            font: 500 11px/1.4 "Poppins",sans-serif;
        }

        .zfi-faculty-breadcrumb a { color: rgba(255,255,255,.82); text-decoration: none; }
        .zfi-faculty-breadcrumb i { font-size: 7px; }

        .zfi-faculty-hero__content {
            max-width: 690px;
            animation: zfiFacultyHero .85s cubic-bezier(.2,.75,.25,1) both;
        }

        .zfi-faculty-eyebrow {
            display: inline-block;
            margin-bottom: 9px;
            color: var(--zfi-faculty-green);
            font: 700 10px/1.4 "Poppins",sans-serif;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .zfi-faculty-eyebrow--light { color: #b6dcc5; }

        .zfi-faculty-hero h1 {
            margin: 0 0 10px;
            color: #fff;
            font: 700 clamp(38px,5vw,54px)/1.1 "Poppins",sans-serif;
            letter-spacing: -1.4px;
        }

        .zfi-faculty-hero__content > p {
            max-width: 620px;
            margin: 0 0 17px;
            color: rgba(255,255,255,.77);
            font: 400 13px/1.65 "Poppins",sans-serif;
        }

        .zfi-faculty-hero__button,
        .zfi-faculty-cta a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-faculty-green);
            color: var(--zfi-faculty-navy) !important;
            font: 700 10px/1.4 "Poppins",sans-serif;
            text-decoration: none !important;
            transition: transform .3s ease,background-color .3s ease;
        }

        .zfi-faculty-hero__button:hover,
        .zfi-faculty-cta a:hover { background: #fff; transform: translateY(-3px); }

        /* Introduction */

        .zfi-faculty-intro {
            padding: 72px 0 48px;
            background: #fff;
        }

        .zfi-faculty-heading {
            max-width: 760px;
            margin: 0 auto 32px;
            text-align: center;
        }

        .zfi-faculty-heading h2 {
            margin: 0 0 12px;
            color: var(--zfi-faculty-navy);
            font: 700 clamp(28px,3.7vw,40px)/1.25 "Poppins",sans-serif;
            letter-spacing: -.8px;
        }

        .zfi-faculty-heading p {
            margin: 0;
            color: var(--zfi-faculty-text);
            font: 400 13.5px/1.75 "Poppins",sans-serif;
        }

        .zfi-faculty-strengths {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 12px;
            max-width: 930px;
            margin: 0 auto;
        }

        .zfi-faculty-strengths div {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            border: 1px solid var(--zfi-faculty-border);
            border-radius: 11px;
            background: var(--zfi-faculty-light);
            color: var(--zfi-faculty-navy);
            font: 600 10.5px/1.4 "Poppins",sans-serif;
            transition: transform .3s ease,border-color .3s ease,box-shadow .3s ease;
        }

        .zfi-faculty-strengths div:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-4px);
            box-shadow: 0 13px 28px rgba(16,52,79,.08);
        }

        .zfi-faculty-strengths i { color: var(--zfi-faculty-green); }

        /* Faculty directory */

        .zfi-faculty-directory {
            position: relative;
            padding: 42px 0 82px;
            overflow: hidden;
            background:
                linear-gradient(rgba(5,82,150,.02) 1px,transparent 1px),
                linear-gradient(90deg,rgba(5,82,150,.02) 1px,transparent 1px),
                radial-gradient(circle at 8% 14%,rgba(130,178,149,.13),transparent 25%),
                #fff;
            background-size: 45px 45px,45px 45px,auto,auto;
        }

        .zfi-faculty-card {
            display: grid;
            grid-template-columns: 205px minmax(0,1fr);
            height: 100%;
            min-height: 350px;
            overflow: hidden;
            border: 1px solid var(--zfi-faculty-border);
            border-radius: 19px;
            background: #fff;
            box-shadow: 0 15px 40px rgba(16,52,79,.09);
            transition: transform .35s ease,box-shadow .35s ease,border-color .35s ease;
        }

        .zfi-faculty-card:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-6px);
            box-shadow: 0 25px 55px rgba(16,52,79,.14);
        }

        .zfi-faculty-card__image {
            position: relative;
            min-height: 350px;
            overflow: hidden;
            background: #e9f0f4;
        }

        .zfi-faculty-card__image::after {
            position: absolute;
            inset: auto 0 0;
            height: 5px;
            background: linear-gradient(90deg,var(--zfi-faculty-blue),var(--zfi-faculty-green));
            content: "";
        }

        .zfi-faculty-card__image img {
            width: 100%;
            height: 100%;
            min-height: 350px;
            object-fit: cover;
            object-position: center top;
            transition: transform .65s ease;
        }

        .zfi-faculty-card:hover .zfi-faculty-card__image img { transform: scale(1.04); }

        .zfi-faculty-card__badge {
            position: absolute;
            bottom: 17px;
            left: 15px;
            z-index: 2;
            max-width: calc(100% - 30px);
            padding: 7px 10px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 999px;
            background: rgba(5,82,150,.78);
            color: #fff;
            font: 700 7.5px/1.35 "Poppins",sans-serif;
            letter-spacing: .7px;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
        }

        .zfi-faculty-card__content {
            align-self: center;
            padding: 27px;
        }

        .zfi-faculty-card__role {
            display: block;
            margin-bottom: 6px;
            color: var(--zfi-faculty-green);
            font: 700 8.5px/1.4 "Poppins",sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .zfi-faculty-card h3 {
            margin: 0 0 9px;
            color: var(--zfi-faculty-navy);
            font: 700 20px/1.35 "Poppins",sans-serif;
        }

        .zfi-faculty-card__summary,
        .zfi-faculty-details p {
            margin: 0 0 10px;
            color: var(--zfi-faculty-text);
            font: 400 10.5px/1.7 "Poppins",sans-serif;
        }

        .zfi-faculty-details {
            margin-top: 13px;
            border-top: 1px solid var(--zfi-faculty-border);
        }

        .zfi-faculty-details summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 13px;
            color: var(--zfi-faculty-blue);
            font: 700 9.5px/1.4 "Poppins",sans-serif;
            cursor: pointer;
            list-style: none;
        }

        .zfi-faculty-details summary::-webkit-details-marker { display: none; }
        .zfi-faculty-details summary i { transition: transform .3s ease; }
        .zfi-faculty-details[open] summary i { transform: rotate(180deg); }

        .zfi-faculty-details > div {
            padding-top: 13px;
            animation: zfiFacultyDetails .35s ease both;
        }

        .zfi-faculty-card__email {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            max-width: 100%;
            margin-top: 12px;
            color: var(--zfi-faculty-blue) !important;
            font: 600 9px/1.4 "Poppins",sans-serif;
            overflow-wrap: anywhere;
            text-decoration: none !important;
        }

        .zfi-faculty-card__email:hover { color: var(--zfi-faculty-green) !important; }

        .zfi-faculty-card__notice {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 16px;
            padding: 12px;
            border: 1px solid var(--zfi-faculty-border);
            border-radius: 10px;
            background: var(--zfi-faculty-light);
            color: var(--zfi-faculty-text);
            font: 400 9.5px/1.55 "Poppins",sans-serif;
        }

        .zfi-faculty-card__notice i { margin-top: 2px; color: var(--zfi-faculty-green); }

        /* CTA */

        .zfi-faculty-cta {
            padding: 70px 0;
            background: var(--zfi-faculty-light);
        }

        .zfi-faculty-cta__card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
            padding: 34px 38px;
            overflow: hidden;
            border-radius: 19px;
            background: linear-gradient(125deg,var(--zfi-faculty-navy),var(--zfi-faculty-blue));
            box-shadow: 0 22px 55px rgba(5,82,150,.19);
        }

        .zfi-faculty-cta h2 {
            margin: 0 0 6px;
            color: #fff;
            font: 700 25px/1.3 "Poppins",sans-serif;
        }

        .zfi-faculty-cta p {
            margin: 0;
            color: rgba(255,255,255,.68);
            font: 400 11.5px/1.6 "Poppins",sans-serif;
        }

        .zfi-faculty-cta a { white-space: nowrap; }

        /* Reveal animations */

        .zfi-faculty-reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity .7s ease,transform .7s cubic-bezier(.2,.75,.25,1);
        }

        .zfi-faculty-reveal.is-visible { opacity: 1; transform: translateY(0); }

        @keyframes zfiFacultyHero {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes zfiFacultyDetails {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991px) {
            .zfi-faculty-hero {
                min-height: 320px;
                height: 320px;
                padding: 42px 0 30px;
                background-position: 62% 26%;
            }

            .zfi-faculty-strengths { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }

        @media (max-width: 767px) {
            .zfi-faculty-hero {
                min-height: 290px;
                height: 290px;
                padding: 34px 0 25px;
                background-position: 68% center;
            }

            .zfi-faculty-hero h1 { font-size: 35px; }
            .zfi-faculty-hero__content > p { font-size: 11.5px; }
            .zfi-faculty-intro { padding: 58px 0 38px; }
            .zfi-faculty-directory { padding: 32px 0 62px; }
            .zfi-faculty-cta { padding: 55px 0; }

            .zfi-faculty-card { grid-template-columns: 150px minmax(0,1fr); min-height: 300px; }
            .zfi-faculty-card__image,
            .zfi-faculty-card__image img { min-height: 300px; }
            .zfi-faculty-card__content { padding: 20px; }

            .zfi-faculty-cta__card {
                align-items: flex-start;
                flex-direction: column;
                padding: 28px 24px;
            }
        }

        @media (max-width: 520px) {
            .zfi-faculty-hero {
                min-height: 280px;
                height: 280px;
                background-position: 72% center;
            }

            .zfi-faculty-hero h1 { font-size: 30px; }
            .zfi-faculty-strengths { grid-template-columns: 1fr; }

            .zfi-faculty-card { grid-template-columns: 1fr; }
            .zfi-faculty-card__image,
            .zfi-faculty-card__image img { min-height: 320px; height: 320px; }

            .zfi-faculty-cta a { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .zfi-faculty-hero__content { animation: none; }
            .zfi-faculty-reveal,
            .zfi-faculty-reveal.is-visible { opacity: 1; transform: none; transition: none; }
            .zfi-faculty-details > div { animation: none; }
            .zfi-faculty-card,
            .zfi-faculty-card img,
            .zfi-faculty-strengths div { transition: none; }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const revealItems = Array.from(document.querySelectorAll(
                ".zfi-faculty-heading, .zfi-faculty-strengths, " +
                ".zfi-faculty-card, .zfi-faculty-cta__card"
            ));

            revealItems.forEach(function (item) {
                item.classList.add("zfi-faculty-reveal");
            });

            if (reduceMotion || !("IntersectionObserver" in window)) {
                revealItems.forEach(function (item) { item.classList.add("is-visible"); });
                return;
            }

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                });
            }, { threshold: .1, rootMargin: "0px 0px -35px 0px" });

            revealItems.forEach(function (item) { observer.observe(item); });

            document.querySelectorAll(".zfi-faculty-details").forEach(function (profile) {
                profile.addEventListener("toggle", function () {
                    if (!profile.open) return;
                    document.querySelectorAll(".zfi-faculty-details[open]").forEach(function (other) {
                        if (other !== profile) other.removeAttribute("open");
                    });
                });
            });
        });
    </script>

</body>
