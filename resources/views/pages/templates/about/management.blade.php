@include('layouts.home.head')
<title>Our Management | Zakat Foundation Institute</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main>
        <!-- =====================================================
             MANAGEMENT PAGE HEADER
        ====================================================== -->
        <section class="zfi-management-hero" aria-labelledby="management-page-title">
            <div class="zfi-management-hero__pattern" aria-hidden="true"></div>

            <div class="container">
                <nav class="zfi-management-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Our Management</span>
                </nav>

                <div class="zfi-management-hero__content">
                    <span class="zfi-management-eyebrow zfi-management-eyebrow--light">
                        Leadership at ZFI
                    </span>
                    <h1 id="management-page-title">Our Management</h1>
                    <p>
                        Meet the accomplished academic and professional leaders guiding
                        ZFI's mission, programs, research, and student experience.
                    </p>
                    <a href="#management-team" class="zfi-management-hero__button">
                        Meet Our Leadership
                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             SECTION INTRODUCTION
        ====================================================== -->
        <section class="zfi-management-intro" id="management-team">
            <div class="container">
                <header class="zfi-management-heading">
                    <span class="zfi-management-eyebrow">Leadership With Purpose</span>
                    <h2>Experience That Strengthens Our Mission</h2>
                    <p>
                        Our management team brings together expertise in philosophy,
                        humanitarian action, academic leadership, research, admissions,
                        student services, and institutional operations.
                    </p>
                </header>

                <div class="zfi-management-values" aria-label="Management strengths">
                    <div><i class="fa fa-university" aria-hidden="true"></i><span>Academic Excellence</span></div>
                    <div><i class="fa fa-globe" aria-hidden="true"></i><span>Global Experience</span></div>
                    <div><i class="fa fa-hands-helping" aria-hidden="true"></i><span>Humanitarian Purpose</span></div>
                    <div><i class="fa fa-lightbulb" aria-hidden="true"></i><span>Strategic Leadership</span></div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             FEATURED EXECUTIVE DIRECTOR
        ====================================================== -->
        <section class="zfi-featured-leader">
            <div class="container">
                <article class="zfi-featured-leader__card">
                    <div class="zfi-featured-leader__image">
                        <img
                            src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Ibrahim-Ozdemir.png"
                            alt="Prof. Dr. İbrahim Özdemir, Executive Director"
                        >
                        <span>Executive Leadership</span>
                    </div>

                    <div class="zfi-featured-leader__content">
                        <span class="zfi-management-eyebrow">Executive Director</span>
                        <h2>Prof. Dr. İbrahim Özdemir</h2>
                        <p class="zfi-featured-leader__lead">
                            A distinguished philosopher, author, and internationally recognized
                            scholar in environmental ethics, Islamic thought, and intercultural dialogue.
                        </p>
                        <p>
                            Prof. Dr. İbrahim Özdemir serves as Executive Director of the Zakat
                            Foundation Institute and Professor of Philosophy at Üsküdar University,
                            Istanbul. He previously served as Founding President of Hasan Kalyoncu
                            University and Dean of the Faculty of Humanities and Social Sciences.
                        </p>
                        <p>
                            Widely regarded as one of Turkey's leading Islamic environmental thinkers,
                            his research focuses on ethics, sustainability, religion, and society.
                            He has authored influential books and held visiting academic appointments
                            at Harvard University, Hartford Seminary, and Åbo Akademi University.
                        </p>

                        <div class="zfi-featured-leader__expertise">
                            <span>Environmental Ethics</span>
                            <span>Islamic Thought</span>
                            <span>Intercultural Dialogue</span>
                            <span>Academic Leadership</span>
                        </div>

                        <blockquote>
                            Through scholarship and leadership, he continues to promote ethical
                            responsibility, social development, and meaningful dialogue across
                            cultures and communities.
                        </blockquote>
                    </div>
                </article>
            </div>
        </section>

        <!-- =====================================================
             MANAGEMENT PROFILES
        ====================================================== -->
        <section class="zfi-management-profiles">
            <div class="container">
                <div class="zfi-management-profiles__heading">
                    <span class="zfi-management-eyebrow">Management Team</span>
                    <h2>Leaders Across Every Area of ZFI</h2>
                    <p>Select “Read Full Profile” to explore each leader's complete experience.</p>
                </div>

                <div class="row g-4">
                    <!-- Abdullah Erol Aydin -->
                    <div class="col-xl-6">
                        <article class="zfi-profile-card">
                            <div class="zfi-profile-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Abdullah-Erol-Aydin.png"
                                    alt="Abdullah Erol Aydin, Advisor to Executive Director"
                                    loading="lazy"
                                >
                            </div>
                            <div class="zfi-profile-card__content">
                                <span class="zfi-profile-card__role">Advisor to Executive Director</span>
                                <h3>Abdullah Erol Aydin</h3>
                                <p>
                                    A distinguished leader with more than 25 years of experience
                                    across business development, defense, and humanitarian initiatives.
                                </p>
                                <details class="zfi-profile-details">
                                    <summary>Read Full Profile <i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                                    <div>
                                        <p>
                                            With a strong background in industrial engineering and
                                            management, Abdullah has led strategic partnerships, global
                                            expansion projects, and large-scale operational initiatives.
                                        </p>
                                        <p>
                                            Currently serving with Zakat Foundation of America, he advances
                                            global humanitarian efforts, disaster relief, and sustainable
                                            development. His expertise includes supply chain management,
                                            strategic planning, and organizational leadership across nonprofits,
                                            government agencies, and international institutions.
                                        </p>
                                        <p>
                                            His commitment to connecting industry and humanitarian work reflects
                                            his vision for a more sustainable and equitable world.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>

                    <!-- Dr. Aisha Azhar -->
                    <div class="col-xl-6">
                        <article class="zfi-profile-card">
                            <div class="zfi-profile-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Aisha-Azhar.png"
                                    alt="Dr. Aisha Azhar, Dean of Academics"
                                    loading="lazy"
                                >
                            </div>
                            <div class="zfi-profile-card__content">
                                <span class="zfi-profile-card__role">Dean of Academics</span>
                                <h3>Dr. Aisha Azhar</h3>
                                <p>
                                    A Fulbright Scholar and accomplished academic with more than
                                    19 years of experience in governance, public administration,
                                    and research.
                                </p>
                                <details class="zfi-profile-details">
                                    <summary>Read Full Profile <i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                                    <div>
                                        <p>
                                            Dr. Aisha Azhar is Director and Associate Professor at the
                                            School of Governance and Society, University of Management &amp;
                                            Technology, Lahore, Pakistan.
                                        </p>
                                        <p>
                                            She holds a PhD and Master's in Public Administration from
                                            Florida State University. Her work across universities and
                                            research institutions focuses on public administration,
                                            environmental behavior, and disaster management. She has
                                            published widely and received numerous grants and awards.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>

                    <!-- Dr. Mehnaz Gul -->
                    <div class="col-xl-6">
                        <article class="zfi-profile-card">
                            <div class="zfi-profile-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Mehnaz-Gul.png"
                                    alt="Dr. Mehnaz Gul, Director of Graduate Programs"
                                    loading="lazy"
                                >
                            </div>
                            <div class="zfi-profile-card__content">
                                <span class="zfi-profile-card__role">Director of Graduate Programs</span>
                                <h3>Dr. Mehnaz Gul</h3>
                                <p>
                                    An academic leader with more than 20 years of experience in
                                    communication, management, qualitative research, and program leadership.
                                </p>
                                <details class="zfi-profile-details">
                                    <summary>Read Full Profile <i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                                    <div>
                                        <p>
                                            Dr. Mehnaz Gul is Chairperson of the Department of Journalism
                                            &amp; Mass Communication and a prominent leader at the Institute
                                            of Management Studies, University of Peshawar.
                                        </p>
                                        <p>
                                            As former BBA Program Coordinator and current R&amp;D Coordinator,
                                            she has demonstrated exceptional leadership in academic program
                                            management and student development. She earned her PhD in
                                            Communication from Florida State University and an MPhil in Public
                                            Administration from the University of Bergen, Norway.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>

                    <!-- Dr. Selman Kesgin -->
                    <div class="col-xl-6">
                        <article class="zfi-profile-card">
                            <div class="zfi-profile-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/images-3.png"
                                    alt="Dr. Selman Kesgin, Director of Research and Professional Development"
                                    loading="lazy"
                                >
                            </div>
                            <div class="zfi-profile-card__content">
                                <span class="zfi-profile-card__role">Director, Research &amp; Professional Development</span>
                                <h3>Dr. Selman Kesgin</h3>
                                <p>
                                    A humanitarian researcher with more than a decade of experience,
                                    specializing in migration, philanthropy, disasters, and humanitarian action.
                                </p>
                                <details class="zfi-profile-details">
                                    <summary>Read Full Profile <i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                                    <div>
                                        <p>
                                            Dr. Selman holds degrees in Education Studies and Political Science
                                            and a PhD in Migration Studies. His academic work includes Gazi
                                            University, the University of Public Service in Hungary, and Oxford
                                            University in the United Kingdom.
                                        </p>
                                        <p>
                                            His practical experience spans Kenya, Colombia, Suriname, Syria,
                                            and Bosnia. He served as Research Partnerships Coordinator at the
                                            Turkish Red Crescent, Deputy Editor of the TRC Journal of Humanitarian
                                            Action, and Deputy Editor of Muslim Humanitarian Review.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>

                    <!-- Sheraz Tariq -->
                    <div class="col-xl-6">
                        <article class="zfi-profile-card">
                            <div class="zfi-profile-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Sheraz-Tariq.png"
                                    alt="Sheraz Tariq, Director of Admissions and Student Services"
                                    loading="lazy"
                                >
                            </div>
                            <div class="zfi-profile-card__content">
                                <span class="zfi-profile-card__role">Director, Admissions &amp; Student Services</span>
                                <h3>Sheraz Tariq</h3>
                                <p>
                                    An experienced leader in admissions, financial aid, student
                                    services, institutional policy, and operational improvement.
                                </p>
                                <details class="zfi-profile-details">
                                    <summary>Read Full Profile <i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                                    <div>
                                        <p>
                                            Mr. Tariq holds an MBA and multiple certifications in student
                                            life-cycle management. His expertise includes donor relations,
                                            international student affairs, and coordination with accreditation
                                            bodies to maintain high institutional standards.
                                        </p>
                                        <p>
                                            His achievements include spearheading one of Pakistan's largest
                                            financial aid programs at NUST, managing graduation ceremonies,
                                            improving student-record accuracy, and streamlining administrative
                                            processes through automation.
                                        </p>
                                    </div>
                                </details>
                            </div>
                        </article>
                    </div>

                    <!-- Shahper Ahsan -->
                    <div class="col-xl-6">
                        <article class="zfi-profile-card">
                            <div class="zfi-profile-card__image">
                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/female.png"
                                    alt="Shahper Ahsan, Director of Operations"
                                    loading="lazy"
                                >
                            </div>
                            <div class="zfi-profile-card__content">
                                <span class="zfi-profile-card__role">Director of Operations</span>
                                <h3>Shahper Ahsan</h3>
                                <p>
                                    A seasoned professional with more than 14 years of experience
                                    in business development, education management, and student engagement.
                                </p>
                                <details class="zfi-profile-details">
                                    <summary>Read Full Profile <i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                                    <div>
                                        <p>
                                            Ms. Shahper Ahsan has worked across Pakistan and United Kingdom
                                            higher-education sectors. She has led career counseling, placement,
                                            academic support, and student-participation initiatives while building
                                            relationships with academic and industry partners.
                                        </p>
                                        <p>
                                            With an MPhil in HRM and an MBA, she brings strong knowledge of local
                                            and international education systems. Her expertise in communication,
                                            coordination, learning technologies, and strategic planning supports
                                            institutional growth and effective student engagement.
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
             CLOSING CTA
        ====================================================== -->
        <section class="zfi-management-cta">
            <div class="container">
                <div class="zfi-management-cta__card">
                    <div>
                        <span class="zfi-management-eyebrow zfi-management-eyebrow--light">Discover ZFI</span>
                        <h2>Leadership Dedicated to Education and Service</h2>
                        <p>Explore the programs and opportunities our management team helps make possible.</p>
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
            --zfi-management-blue: #055296;
            --zfi-management-navy: #10344f;
            --zfi-management-green: #82b295;
            --zfi-management-text: #566b7b;
            --zfi-management-light: #f5f8fa;
            --zfi-management-border: #e2eaf0;
        }

        html { scroll-behavior: smooth; }

        /* Hero */

        .zfi-management-hero {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 350px;
            height: 350px;
            overflow: hidden;
            padding: 50px 0 35px;
            background-image:
                linear-gradient(90deg, rgba(7,38,63,.94), rgba(5,82,150,.76) 55%, rgba(10,48,72,.48)),
                url("https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr.-Ibrahim-Ozdemir.png");
            background-position: center 29%;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .zfi-management-hero__pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
            background-size: 48px 48px;
            opacity: .45;
            pointer-events: none;
        }

        .zfi-management-hero .container {
            position: relative;
            z-index: 1;
        }

        .zfi-management-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: rgba(255,255,255,.62);
            font: 500 11px/1.4 "Poppins", sans-serif;
        }

        .zfi-management-breadcrumb a {
            color: rgba(255,255,255,.82);
            text-decoration: none;
        }

        .zfi-management-breadcrumb i { font-size: 7px; }

        .zfi-management-hero__content {
            max-width: 690px;
            animation: zfiManagementHero .85s cubic-bezier(.2,.75,.25,1) both;
        }

        .zfi-management-eyebrow {
            display: inline-block;
            margin-bottom: 9px;
            color: var(--zfi-management-green);
            font: 700 10px/1.4 "Poppins", sans-serif;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .zfi-management-eyebrow--light { color: #b6dcc5; }

        .zfi-management-hero h1 {
            margin: 0 0 10px;
            color: #fff;
            font: 700 clamp(38px,5vw,54px)/1.1 "Poppins", sans-serif;
            letter-spacing: -1.4px;
        }

        .zfi-management-hero__content > p {
            max-width: 610px;
            margin: 0 0 17px;
            color: rgba(255,255,255,.76);
            font: 400 13px/1.65 "Poppins", sans-serif;
        }

        .zfi-management-hero__button,
        .zfi-management-cta a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-management-green);
            color: var(--zfi-management-navy) !important;
            font: 700 10px/1.4 "Poppins", sans-serif;
            text-decoration: none !important;
            transition: transform .3s ease, background-color .3s ease;
        }

        .zfi-management-hero__button:hover,
        .zfi-management-cta a:hover {
            background: #fff;
            transform: translateY(-3px);
        }

        /* Introduction */

        .zfi-management-intro {
            padding: 72px 0 35px;
            background: #fff;
        }

        .zfi-management-heading,
        .zfi-management-profiles__heading {
            max-width: 750px;
            margin: 0 auto 32px;
            text-align: center;
        }

        .zfi-management-heading h2,
        .zfi-management-profiles__heading h2,
        .zfi-featured-leader__content h2 {
            margin: 0 0 12px;
            color: var(--zfi-management-navy);
            font: 700 clamp(28px,3.7vw,40px)/1.25 "Poppins", sans-serif;
            letter-spacing: -.8px;
        }

        .zfi-management-heading p,
        .zfi-management-profiles__heading p {
            margin: 0;
            color: var(--zfi-management-text);
            font: 400 13.5px/1.75 "Poppins", sans-serif;
        }

        .zfi-management-values {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 12px;
            max-width: 920px;
            margin: 0 auto;
        }

        .zfi-management-values div {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            border: 1px solid var(--zfi-management-border);
            border-radius: 11px;
            background: var(--zfi-management-light);
            color: var(--zfi-management-navy);
            font: 600 10.5px/1.4 "Poppins", sans-serif;
            transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
        }

        .zfi-management-values div:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-4px);
            box-shadow: 0 13px 28px rgba(16,52,79,.08);
        }

        .zfi-management-values i { color: var(--zfi-management-green); }

        /* Featured leader */

        .zfi-featured-leader {
            padding: 45px 0 80px;
            background: #fff;
        }

        .zfi-featured-leader__card {
            display: grid;
            grid-template-columns: minmax(320px,.82fr) minmax(0,1.18fr);
            min-height: 570px;
            overflow: hidden;
            border: 1px solid var(--zfi-management-border);
            border-radius: 24px;
            background: var(--zfi-management-light);
            box-shadow: 0 25px 65px rgba(16,52,79,.13);
        }

        .zfi-featured-leader__image {
            position: relative;
            min-height: 570px;
            overflow: hidden;
            background: var(--zfi-management-navy);
        }

        .zfi-featured-leader__image::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,rgba(8,40,63,.7),transparent 55%);
            content: "";
        }

        .zfi-featured-leader__image img {
            width: 100%;
            height: 100%;
            min-height: 570px;
            object-fit: cover;
            object-position: center top;
            transition: transform .7s ease;
        }

        .zfi-featured-leader__card:hover .zfi-featured-leader__image img {
            transform: scale(1.035);
        }

        .zfi-featured-leader__image > span {
            position: absolute;
            bottom: 25px;
            left: 25px;
            z-index: 2;
            padding: 8px 13px;
            border: 1px solid rgba(255,255,255,.24);
            border-radius: 999px;
            background: rgba(5,82,150,.55);
            color: #fff;
            font: 700 9px/1.4 "Poppins", sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            backdrop-filter: blur(10px);
        }

        .zfi-featured-leader__content {
            padding: 48px;
        }

        .zfi-featured-leader__content > p {
            margin: 0 0 13px;
            color: var(--zfi-management-text);
            font: 400 12.5px/1.75 "Poppins", sans-serif;
        }

        .zfi-featured-leader__lead {
            padding-left: 15px;
            border-left: 3px solid var(--zfi-management-green);
            color: var(--zfi-management-navy) !important;
            font-size: 14px !important;
            font-weight: 500 !important;
        }

        .zfi-featured-leader__expertise {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin: 20px 0;
        }

        .zfi-featured-leader__expertise span {
            padding: 7px 10px;
            border: 1px solid rgba(5,82,150,.1);
            border-radius: 999px;
            background: #fff;
            color: var(--zfi-management-blue);
            font: 600 8.5px/1.3 "Poppins", sans-serif;
        }

        .zfi-featured-leader blockquote {
            margin: 0;
            padding: 15px 18px;
            border: 1px solid var(--zfi-management-border);
            border-radius: 11px;
            background: #fff;
            color: var(--zfi-management-navy);
            font: 500 10.5px/1.65 "Poppins", sans-serif;
        }

        /* Profile grid */

        .zfi-management-profiles {
            position: relative;
            padding: 82px 0;
            overflow: hidden;
            background:
                linear-gradient(rgba(5,82,150,.02) 1px,transparent 1px),
                linear-gradient(90deg,rgba(5,82,150,.02) 1px,transparent 1px),
                radial-gradient(circle at 8% 15%,rgba(130,178,149,.13),transparent 25%),
                var(--zfi-management-light);
            background-size: 45px 45px,45px 45px,auto,auto;
        }

        .zfi-profile-card {
            display: grid;
            grid-template-columns: 190px minmax(0,1fr);
            height: 100%;
            min-height: 330px;
            overflow: hidden;
            border: 1px solid var(--zfi-management-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 14px 38px rgba(16,52,79,.08);
            transition: transform .35s ease,box-shadow .35s ease,border-color .35s ease;
        }

        .zfi-profile-card:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-6px);
            box-shadow: 0 24px 52px rgba(16,52,79,.13);
        }

        .zfi-profile-card__image {
            position: relative;
            min-height: 330px;
            overflow: hidden;
            background: #eaf0f4;
        }

        .zfi-profile-card__image::after {
            position: absolute;
            inset: auto 0 0;
            height: 5px;
            background: linear-gradient(90deg,var(--zfi-management-blue),var(--zfi-management-green));
            content: "";
        }

        .zfi-profile-card__image img {
            width: 100%;
            height: 100%;
            min-height: 330px;
            object-fit: cover;
            object-position: center top;
            transition: transform .6s ease;
        }

        .zfi-profile-card:hover .zfi-profile-card__image img { transform: scale(1.04); }

        .zfi-profile-card__content {
            align-self: center;
            padding: 25px;
        }

        .zfi-profile-card__role {
            display: block;
            margin-bottom: 6px;
            color: var(--zfi-management-green);
            font: 700 8.5px/1.4 "Poppins",sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .zfi-profile-card h3 {
            margin: 0 0 9px;
            color: var(--zfi-management-navy);
            font: 700 19px/1.35 "Poppins",sans-serif;
        }

        .zfi-profile-card__content > p,
        .zfi-profile-details p {
            margin: 0 0 10px;
            color: var(--zfi-management-text);
            font: 400 10.5px/1.7 "Poppins",sans-serif;
        }

        .zfi-profile-details {
            margin-top: 13px;
            border-top: 1px solid var(--zfi-management-border);
        }

        .zfi-profile-details summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 13px;
            color: var(--zfi-management-blue);
            font: 700 9.5px/1.4 "Poppins",sans-serif;
            cursor: pointer;
            list-style: none;
        }

        .zfi-profile-details summary::-webkit-details-marker { display: none; }

        .zfi-profile-details summary i { transition: transform .3s ease; }
        .zfi-profile-details[open] summary i { transform: rotate(180deg); }

        .zfi-profile-details > div {
            padding-top: 13px;
            animation: zfiProfileOpen .35s ease both;
        }

        /* CTA */

        .zfi-management-cta {
            padding: 70px 0;
            background: #fff;
        }

        .zfi-management-cta__card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
            padding: 34px 38px;
            overflow: hidden;
            border-radius: 19px;
            background: linear-gradient(125deg,var(--zfi-management-navy),var(--zfi-management-blue));
            box-shadow: 0 22px 55px rgba(5,82,150,.19);
        }

        .zfi-management-cta h2 {
            margin: 0 0 6px;
            color: #fff;
            font: 700 25px/1.3 "Poppins",sans-serif;
        }

        .zfi-management-cta p {
            margin: 0;
            color: rgba(255,255,255,.68);
            font: 400 11.5px/1.6 "Poppins",sans-serif;
        }

        .zfi-management-cta a { white-space: nowrap; }

        /* Reveal animations */

        .zfi-management-reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity .7s ease,transform .7s cubic-bezier(.2,.75,.25,1);
        }

        .zfi-management-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes zfiManagementHero {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes zfiProfileOpen {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991px) {
            .zfi-management-hero {
                min-height: 320px;
                height: 320px;
                padding: 42px 0 30px;
                background-position: 60% 25%;
            }

            .zfi-management-values { grid-template-columns: repeat(2,minmax(0,1fr)); }

            .zfi-featured-leader__card { grid-template-columns: 1fr; }

            .zfi-featured-leader__image,
            .zfi-featured-leader__image img { min-height: 540px; height: 540px; }

            .zfi-featured-leader__content { padding: 37px; }
        }

        @media (max-width: 767px) {
            .zfi-management-hero {
                min-height: 290px;
                height: 290px;
                padding: 34px 0 25px;
                background-position: 67% center;
            }

            .zfi-management-hero h1 { font-size: 35px; }
            .zfi-management-hero__content > p { font-size: 11.5px; }

            .zfi-management-intro { padding: 58px 0 28px; }
            .zfi-featured-leader { padding: 35px 0 62px; }
            .zfi-management-profiles { padding: 62px 0; }
            .zfi-management-cta { padding: 55px 0; }

            .zfi-management-values { grid-template-columns: 1fr 1fr; }

            .zfi-featured-leader__image,
            .zfi-featured-leader__image img { min-height: 460px; height: 460px; }

            .zfi-featured-leader__content { padding: 27px 23px; }

            .zfi-profile-card { grid-template-columns: 145px minmax(0,1fr); min-height: 290px; }
            .zfi-profile-card__image,
            .zfi-profile-card__image img { min-height: 290px; }
            .zfi-profile-card__content { padding: 20px; }

            .zfi-management-cta__card {
                align-items: flex-start;
                flex-direction: column;
                padding: 28px 24px;
            }
        }

        @media (max-width: 520px) {
            .zfi-management-hero {
                min-height: 280px;
                height: 280px;
                background-position: 72% center;
            }

            .zfi-management-hero h1 { font-size: 30px; }

            .zfi-management-values { grid-template-columns: 1fr; }

            .zfi-featured-leader__image,
            .zfi-featured-leader__image img { min-height: 390px; height: 390px; }

            .zfi-profile-card { grid-template-columns: 1fr; }
            .zfi-profile-card__image,
            .zfi-profile-card__image img { min-height: 320px; height: 320px; }

            .zfi-management-cta a { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .zfi-management-hero__content { animation: none; }
            .zfi-management-reveal,
            .zfi-management-reveal.is-visible { opacity: 1; transform: none; transition: none; }
            .zfi-profile-details > div { animation: none; }
            .zfi-profile-card,
            .zfi-profile-card img,
            .zfi-featured-leader__image img,
            .zfi-management-values div { transition: none; }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const revealItems = Array.from(document.querySelectorAll(
                ".zfi-management-heading, .zfi-management-values, " +
                ".zfi-featured-leader__card, .zfi-management-profiles__heading, " +
                ".zfi-profile-card, .zfi-management-cta__card"
            ));

            revealItems.forEach(function (item) {
                item.classList.add("zfi-management-reveal");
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

            document.querySelectorAll(".zfi-profile-details").forEach(function (profile) {
                profile.addEventListener("toggle", function () {
                    if (!profile.open) return;
                    document.querySelectorAll(".zfi-profile-details[open]").forEach(function (other) {
                        if (other !== profile) other.removeAttribute("open");
                    });
                });
            });
        });
    </script>

</body>
