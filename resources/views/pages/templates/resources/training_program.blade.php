@include('layouts.home.head')
<title>Training Programs | Zakat Foundation Institute</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main>
        <!-- =====================================================
             TRAINING PAGE HEADER
        ====================================================== -->
        <section class="zfi-training-hero" aria-labelledby="training-page-title">
            <div class="zfi-training-hero__pattern" aria-hidden="true"></div>

            <div class="container">
                <nav class="zfi-training-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Training Programs</span>
                </nav>

                <div class="zfi-training-hero__content">
                    <span class="zfi-training-eyebrow zfi-training-eyebrow--light">
                        Professional Development
                    </span>
                    <h1 id="training-page-title">Training Programs</h1>
                    <p>
                        Accessible, expert-led learning experiences that help educators,
                        nonprofit professionals, and organizational leaders strengthen
                        their skills from anywhere in the world.
                    </p>
                    <a href="#training-overview" class="zfi-training-hero__button">
                        Explore Training at ZFI
                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             TRAINING OVERVIEW
        ====================================================== -->
        <section class="zfi-training-overview" id="training-overview">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <div class="zfi-training-overview__copy">
                            <span class="zfi-training-eyebrow">Our Training Programs</span>
                            <h2>High-Impact Learning, Wherever You Are</h2>
                            <p class="zfi-training-overview__lead">
                                ZFI training programs bring focused professional learning
                                directly to educators, nonprofit professionals, and organizational
                                leaders—without geographical limits.
                            </p>
                            <p>
                                Every program combines expert instruction with interactive learning,
                                practical examples, and opportunities to apply new knowledge. Sessions
                                are designed around current needs in education, humanitarian practice,
                                nonprofit leadership, and organizational development.
                            </p>

                            <div class="zfi-training-benefits">
                                <div>
                                    <i class="fa fa-laptop" aria-hidden="true"></i>
                                    <span><strong>Accessible Delivery</strong>Learn without geographical barriers</span>
                                </div>
                                <div>
                                    <i class="fa fa-comments" aria-hidden="true"></i>
                                    <span><strong>Interactive Sessions</strong>Engage with experts and peers</span>
                                </div>
                                <div>
                                    <i class="fa fa-briefcase" aria-hidden="true"></i>
                                    <span><strong>Practical Application</strong>Use learning in professional contexts</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <aside class="zfi-training-overview__panel">
                            <div class="zfi-training-overview__icon">
                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                            </div>
                            <span>Designed for Professionals</span>
                            <h3>Learn. Apply. Lead.</h3>
                            <p>
                                Develop relevant capabilities through learning experiences
                                shaped by academic knowledge and real-world practice.
                            </p>
                            <ul>
                                <li><i class="fa fa-check" aria-hidden="true"></i>Expert-led instruction</li>
                                <li><i class="fa fa-check" aria-hidden="true"></i>Current sector topics</li>
                                <li><i class="fa fa-check" aria-hidden="true"></i>Flexible participation</li>
                                <li><i class="fa fa-check" aria-hidden="true"></i>Competency-focused development</li>
                            </ul>
                        </aside>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             TRAINING TOPICS
        ====================================================== -->
        <section class="zfi-training-topics">
            <div class="container">
                <header class="zfi-training-heading">
                    <span class="zfi-training-eyebrow">Areas of Learning</span>
                    <h2>Training Topics That Meet Evolving Needs</h2>
                    <p>
                        Programs address relevant educational and organizational priorities,
                        with content tailored to professional practice.
                    </p>
                </header>

                <div class="zfi-training-topics__grid">
                    <article class="zfi-topic-card">
                        <span>01</span>
                        <i class="fa fa-users" aria-hidden="true"></i>
                        <h3>Leadership</h3>
                        <p>Strengthen ethical decision-making, team direction, and organizational leadership.</p>
                    </article>

                    <article class="zfi-topic-card">
                        <span>02</span>
                        <i class="fa fa-book" aria-hidden="true"></i>
                        <h3>Pedagogy</h3>
                        <p>Develop effective, inclusive, and learner-centered teaching approaches.</p>
                    </article>

                    <article class="zfi-topic-card">
                        <span>03</span>
                        <i class="fa fa-sitemap" aria-hidden="true"></i>
                        <h3>Curriculum Design</h3>
                        <p>Create coherent curricula aligned with learning goals and professional outcomes.</p>
                    </article>

                    <article class="zfi-topic-card">
                        <span>04</span>
                        <i class="fa fa-laptop" aria-hidden="true"></i>
                        <h3>Instructional Technology</h3>
                        <p>Use appropriate learning technologies to improve access and engagement.</p>
                    </article>

                    <article class="zfi-topic-card">
                        <span>05</span>
                        <i class="fa fa-check-square" aria-hidden="true"></i>
                        <h3>Assessment Practices</h3>
                        <p>Design meaningful assessments that measure learning and guide improvement.</p>
                    </article>

                    <article class="zfi-topic-card">
                        <span>06</span>
                        <i class="fa fa-certificate" aria-hidden="true"></i>
                        <h3>Competency Development</h3>
                        <p>Build professional capabilities connected to roles, standards, and sector needs.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- =====================================================
             UPCOMING TRAININGS
        ====================================================== -->
        <section class="zfi-upcoming-training" id="upcoming-trainings">
            <div class="container">
                <header class="zfi-training-heading">
                    <span class="zfi-training-eyebrow">Upcoming Trainings</span>
                    <h2>New Learning Opportunities Are Coming</h2>
                    <p>
                        Future training dates, delivery formats, and registration
                        information will be announced here.
                    </p>
                </header>

                <div class="zfi-training-tabs">
                    <div class="zfi-training-tabs__nav" role="tablist" aria-label="Training schedules">
                        <button
                            class="zfi-training-tab is-active"
                            id="upcoming-training-tab"
                            type="button"
                            role="tab"
                            aria-selected="true"
                            aria-controls="upcoming-training-panel"
                            data-training-tab="upcoming-training-panel"
                        >
                            <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                            Upcoming Trainings
                            <span>0</span>
                        </button>

                        <button
                            class="zfi-training-tab"
                            id="previous-training-tab"
                            type="button"
                            role="tab"
                            aria-selected="false"
                            aria-controls="previous-training-panel"
                            data-training-tab="previous-training-panel"
                            tabindex="-1"
                        >
                            <i class="fa fa-history" aria-hidden="true"></i>
                            Previous Trainings
                            <span>4</span>
                        </button>
                    </div>

                    <!-- Upcoming tab -->
                    <div
                        class="zfi-training-tab-panel is-active"
                        id="upcoming-training-panel"
                        role="tabpanel"
                        aria-labelledby="upcoming-training-tab"
                    >
                        <div class="zfi-training-empty-state">
                            <div class="zfi-training-empty-state__calendar" aria-hidden="true">
                                <i class="fa fa-calendar"></i>
                                <span>Coming Soon</span>
                            </div>

                            <div class="zfi-training-empty-state__content">
                                <span>Schedule in Development</span>
                                <h3>Our Next Training Series Will Be Announced Soon</h3>
                                <p>
                                    We are preparing the next set of expert-led professional
                                    development sessions. Contact ZFI for information about
                                    future dates or organizational training opportunities.
                                </p>
                            </div>

                            <a href="{{ url('/contact') }}" class="zfi-training-empty-state__button">
                                Contact ZFI
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Previous tab -->
                    <div
                        class="zfi-training-tab-panel"
                        id="previous-training-panel"
                        role="tabpanel"
                        aria-labelledby="previous-training-tab"
                        hidden
                    >
                        <div class="zfi-training-table-wrap">
                            <table class="zfi-training-table">
                                <caption class="sr-only">Previous ZFI training programs</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Training Title</th>
                                        <th scope="col">Date &amp; Time</th>
                                        <th scope="col">Format</th>
                                        <th scope="col">Registration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td data-label="#"><span class="zfi-training-row-number">01</span></td>
                                        <td data-label="Training Title"><strong>Essentials of Volunteer Coordination</strong></td>
                                        <td data-label="Date &amp; Time">
                                            <span class="zfi-training-date"><i class="fa fa-calendar-o" aria-hidden="true"></i>Feb 13–14, 2026</span>
                                            <small>9:00 AM–1:00 PM EST</small>
                                        </td>
                                        <td data-label="Format"><span class="zfi-training-format"><i class="fa fa-video-camera" aria-hidden="true"></i>Live Online</span></td>
                                        <td data-label="Registration">
                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSf8z0ZyG71xjuvzWy2GQajzGpjb151Z-iJPiMRUJi3U-7VOxg/viewform?usp=publish-editor" target="_blank" rel="noopener noreferrer" class="zfi-training-register">
                                                View Link <i class="fa fa-external-link" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td data-label="#"><span class="zfi-training-row-number">02</span></td>
                                        <td data-label="Training Title"><strong>Where Does Muslim Philanthropy Fit?</strong></td>
                                        <td data-label="Date &amp; Time">
                                            <span class="zfi-training-date"><i class="fa fa-calendar-o" aria-hidden="true"></i>April 15, 2026</span>
                                            <small>10:00 AM EST</small>
                                        </td>
                                        <td data-label="Format"><span class="zfi-training-format"><i class="fa fa-video-camera" aria-hidden="true"></i>Live Online</span></td>
                                        <td data-label="Registration">
                                            <a href="https://us06web.zoom.us/meeting/register/JKsoSlyySPGEcAvSxbHhIg" target="_blank" rel="noopener noreferrer" class="zfi-training-register">
                                                View Link <i class="fa fa-external-link" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td data-label="#"><span class="zfi-training-row-number">03</span></td>
                                        <td data-label="Training Title"><strong>Philanthropy in Africa</strong></td>
                                        <td data-label="Date &amp; Time">
                                            <span class="zfi-training-date"><i class="fa fa-calendar-o" aria-hidden="true"></i>May 6, 2026</span>
                                            <small>10:00 AM EST</small>
                                        </td>
                                        <td data-label="Format"><span class="zfi-training-format"><i class="fa fa-video-camera" aria-hidden="true"></i>Live Online</span></td>
                                        <td data-label="Registration">
                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeK8iM4DEBxkzsI8nEsZGezwpvvylUWdWkVX9IevIr6Ha1DYg/viewform" target="_blank" rel="noopener noreferrer" class="zfi-training-register">
                                                View Link <i class="fa fa-external-link" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td data-label="#"><span class="zfi-training-row-number">04</span></td>
                                        <td data-label="Training Title"><strong>The Humanitarian Reset Agenda and Muslim Philanthropy</strong></td>
                                        <td data-label="Date &amp; Time">
                                            <span class="zfi-training-date"><i class="fa fa-calendar-o" aria-hidden="true"></i>July 14, 2026</span>
                                            <small>10:00 AM EST</small>
                                        </td>
                                        <td data-label="Format"><span class="zfi-training-format"><i class="fa fa-globe" aria-hidden="true"></i>Online</span></td>
                                        <td data-label="Registration">
                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeK8iM4DEBxkzsI8nEsZGezwpvvylUWdWkVX9IevIr6Ha1DYg/viewform" target="_blank" rel="noopener noreferrer" class="zfi-training-register">
                                                View Link <i class="fa fa-external-link" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             TRAINERS
        ====================================================== -->
        <section class="zfi-trainers-section">
            <div class="container">
                <header class="zfi-training-heading">
                    <span class="zfi-training-eyebrow">Meet Our Trainers</span>
                    <h2>Expertise Informed by Research and Practice</h2>
                    <p>
                        ZFI trainers combine academic insight with extensive
                        humanitarian and professional experience.
                    </p>
                </header>

                <div class="zfi-trainers-grid">
                    <article class="zfi-trainer-card">
                        <div class="zfi-trainer-card__image">
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/images-3.png"
                                alt="Selman Kesgin, Director of Research and Professional Development"
                                loading="lazy"
                            >
                            <span>Research &amp; Development</span>
                        </div>

                        <div class="zfi-trainer-card__content">
                            <span class="zfi-trainer-card__role">Director of Research and Professional Development</span>
                            <h3>Selman Kesgin</h3>
                            <p>
                                A humanitarian researcher and practitioner specializing in
                                philanthropy, volunteering, migration, disasters, and humanitarian action.
                            </p>
                            <div class="zfi-trainer-card__expertise">
                                <span>Migration</span>
                                <span>Humanitarian Action</span>
                                <span>Research</span>
                            </div>
                        </div>
                    </article>

                    <article class="zfi-trainer-card">
                        <div class="zfi-trainer-card__image">
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr-Amjad-M-Saleem.png"
                                alt="Dr. Amjad Saleem, Assistant Professor of Humanitarian Studies"
                                loading="lazy"
                            >
                            <span>Humanitarian Studies</span>
                        </div>

                        <div class="zfi-trainer-card__content">
                            <span class="zfi-trainer-card__role">Assistant Professor, Humanitarian Studies</span>
                            <h3>Dr. Amjad Saleem</h3>
                            <p>
                                A humanitarian leader with more than 20 years of experience
                                in peacebuilding, interfaith dialogue, youth engagement,
                                education development, and social entrepreneurship.
                            </p>
                            <div class="zfi-trainer-card__expertise">
                                <span>Peacebuilding</span>
                                <span>Leadership</span>
                                <span>Youth Engagement</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- =====================================================
             CTA
        ====================================================== -->
        <section class="zfi-training-cta">
            <div class="container">
                <div class="zfi-training-cta__card">
                    <div>
                        <span class="zfi-training-eyebrow zfi-training-eyebrow--light">Build Professional Capacity</span>
                        <h2>Bring Focused Learning to Your Organization</h2>
                        <p>Connect with ZFI to discuss future training and professional-development needs.</p>
                    </div>
                    <a href="{{ url('/contact') }}">
                        Start a Conversation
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
            --zfi-training-blue: #055296;
            --zfi-training-navy: #10344f;
            --zfi-training-green: #82b295;
            --zfi-training-text: #566b7b;
            --zfi-training-light: #f5f8fa;
            --zfi-training-border: #e2eaf0;
        }

        html { scroll-behavior: smooth; }

        /* Hero */

        .zfi-training-hero {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 350px;
            height: 350px;
            overflow: hidden;
            padding: 50px 0 35px;
            background-image:
                linear-gradient(90deg,rgba(7,38,63,.95),rgba(5,82,150,.79) 55%,rgba(10,48,72,.5)),
                url("https://www.zfinstitutes.com/wp-content/uploads/2026/08/Through-education-leadership-development-and-collaboration-Zakat-Foundation-Institute-is-help-819x1024.jpg");
            background-position: center 42%;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .zfi-training-hero__pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
            background-size: 48px 48px;
            opacity: .45;
            pointer-events: none;
        }

        .zfi-training-hero .container { position: relative; z-index: 1; }

        .zfi-training-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: rgba(255,255,255,.62);
            font: 500 11px/1.4 "Poppins",sans-serif;
        }

        .zfi-training-breadcrumb a { color: rgba(255,255,255,.82); text-decoration: none; }
        .zfi-training-breadcrumb i { font-size: 7px; }

        .zfi-training-hero__content {
            max-width: 720px;
            animation: zfiTrainingHero .85s cubic-bezier(.2,.75,.25,1) both;
        }

        .zfi-training-eyebrow {
            display: inline-block;
            margin-bottom: 9px;
            color: var(--zfi-training-green);
            font: 700 10px/1.4 "Poppins",sans-serif;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .zfi-training-eyebrow--light { color: #b6dcc5; }

        .zfi-training-hero h1 {
            margin: 0 0 10px;
            color: #fff;
            font: 700 clamp(38px,5vw,54px)/1.1 "Poppins",sans-serif;
            letter-spacing: -1.4px;
        }

        .zfi-training-hero__content > p {
            max-width: 660px;
            margin: 0 0 17px;
            color: rgba(255,255,255,.77);
            font: 400 13px/1.65 "Poppins",sans-serif;
        }

        .zfi-training-hero__button,
        .zfi-training-empty-state__button,
        .zfi-training-cta a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-training-green);
            color: var(--zfi-training-navy) !important;
            font: 700 10px/1.4 "Poppins",sans-serif;
            text-decoration: none !important;
            transition: transform .3s ease,background-color .3s ease;
        }

        .zfi-training-hero__button:hover,
        .zfi-training-cta a:hover { background: #fff; transform: translateY(-3px); }

        /* Shared headings */

        .zfi-training-heading {
            max-width: 780px;
            margin: 0 auto 32px;
            text-align: center;
        }

        .zfi-training-heading h2,
        .zfi-training-overview__copy h2 {
            margin: 0 0 12px;
            color: var(--zfi-training-navy);
            font: 700 clamp(28px,3.7vw,40px)/1.25 "Poppins",sans-serif;
            letter-spacing: -.8px;
        }

        .zfi-training-heading p {
            margin: 0;
            color: var(--zfi-training-text);
            font: 400 13.5px/1.75 "Poppins",sans-serif;
        }

        /* Overview */

        .zfi-training-overview { padding: 82px 0; background: #fff; }

        .zfi-training-overview__copy > p {
            margin: 0 0 13px;
            color: var(--zfi-training-text);
            font: 400 13px/1.78 "Poppins",sans-serif;
        }

        .zfi-training-overview__lead {
            padding-left: 15px;
            border-left: 3px solid var(--zfi-training-green);
            color: var(--zfi-training-navy) !important;
            font-size: 14.5px !important;
            font-weight: 500 !important;
        }

        .zfi-training-benefits {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 10px;
            margin-top: 22px;
        }

        .zfi-training-benefits > div {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 13px;
            border: 1px solid var(--zfi-training-border);
            border-radius: 11px;
            background: var(--zfi-training-light);
        }

        .zfi-training-benefits i { margin-top: 2px; color: var(--zfi-training-green); }
        .zfi-training-benefits strong,
        .zfi-training-benefits span { display: block; }
        .zfi-training-benefits strong { margin-bottom: 3px; color: var(--zfi-training-navy); font-size: 9.5px; }
        .zfi-training-benefits span { color: var(--zfi-training-text); font: 400 8.5px/1.5 "Poppins",sans-serif; }

        .zfi-training-overview__panel {
            padding: 31px;
            border-radius: 18px;
            background: linear-gradient(135deg,var(--zfi-training-navy),var(--zfi-training-blue));
            box-shadow: 0 22px 55px rgba(5,82,150,.2);
        }

        .zfi-training-overview__icon {
            display: grid;
            width: 52px;
            height: 52px;
            margin-bottom: 17px;
            place-items: center;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 13px;
            background: rgba(255,255,255,.09);
            color: #b6dcc5;
            font-size: 19px;
        }

        .zfi-training-overview__panel > span { color: #b6dcc5; font: 700 8.5px/1.4 "Poppins",sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        .zfi-training-overview__panel h3 { margin: 5px 0 9px; color: #fff; font: 700 25px/1.3 "Poppins",sans-serif; }
        .zfi-training-overview__panel p { color: rgba(255,255,255,.68); font: 400 11px/1.7 "Poppins",sans-serif; }
        .zfi-training-overview__panel ul { display: grid; gap: 8px; margin: 17px 0 0; padding: 0; list-style: none; }
        .zfi-training-overview__panel li { display: flex; align-items: center; gap: 8px; color: rgba(255,255,255,.78); font: 500 9.5px/1.4 "Poppins",sans-serif; }
        .zfi-training-overview__panel li i { color: var(--zfi-training-green); font-size: 8px; }

        /* Topics */

        .zfi-training-topics {
            padding: 78px 0;
            background:
                linear-gradient(rgba(5,82,150,.02) 1px,transparent 1px),
                linear-gradient(90deg,rgba(5,82,150,.02) 1px,transparent 1px),
                var(--zfi-training-light);
            background-size: 45px 45px;
        }

        .zfi-training-topics__grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 16px;
        }

        .zfi-topic-card {
            position: relative;
            min-height: 190px;
            overflow: hidden;
            padding: 23px;
            border: 1px solid var(--zfi-training-border);
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(16,52,79,.07);
            transition: transform .35s ease,border-color .35s ease,box-shadow .35s ease;
        }

        .zfi-topic-card:hover { border-color: rgba(130,178,149,.55); transform: translateY(-6px); box-shadow: 0 22px 45px rgba(16,52,79,.12); }
        .zfi-topic-card > span { position: absolute; top: 12px; right: 17px; color: rgba(5,82,150,.06); font: 800 48px/1 "Poppins",sans-serif; }
        .zfi-topic-card > i { display: grid; width: 43px; height: 43px; margin-bottom: 17px; place-items: center; border-radius: 11px; background: rgba(5,82,150,.08); color: var(--zfi-training-blue); transition: .3s ease; }
        .zfi-topic-card:hover > i { background: var(--zfi-training-blue); color: #fff; transform: rotate(-6deg); }
        .zfi-topic-card h3 { margin: 0 0 7px; color: var(--zfi-training-navy); font: 700 16px/1.4 "Poppins",sans-serif; }
        .zfi-topic-card p { margin: 0; color: var(--zfi-training-text); font: 400 10.5px/1.65 "Poppins",sans-serif; }

        /* Upcoming */

        .zfi-upcoming-training { padding: 82px 0; background: #fff; }

        .zfi-training-empty-state {
            display: grid;
            grid-template-columns: 155px minmax(0,1fr) auto;
            align-items: center;
            gap: 28px;
            padding: 31px;
            border: 1px solid var(--zfi-training-border);
            border-radius: 18px;
            background: var(--zfi-training-light);
            box-shadow: 0 17px 45px rgba(16,52,79,.08);
        }

        .zfi-training-empty-state__calendar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            min-height: 125px;
            border-radius: 14px;
            background: linear-gradient(135deg,var(--zfi-training-navy),var(--zfi-training-blue));
            color: #fff;
        }

        .zfi-training-empty-state__calendar i { margin-bottom: 10px; color: #b6dcc5; font-size: 29px; }
        .zfi-training-empty-state__calendar span { font: 700 9px/1.4 "Poppins",sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        .zfi-training-empty-state__content > span { color: var(--zfi-training-green); font: 700 8.5px/1.4 "Poppins",sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        .zfi-training-empty-state__content h3 { margin: 5px 0 7px; color: var(--zfi-training-navy); font: 700 20px/1.4 "Poppins",sans-serif; }
        .zfi-training-empty-state__content p { margin: 0; color: var(--zfi-training-text); font: 400 10.5px/1.7 "Poppins",sans-serif; }
        .zfi-training-empty-state__button { background: var(--zfi-training-blue); color: #fff !important; white-space: nowrap; }
        .zfi-training-empty-state__button:hover { background: var(--zfi-training-green); color: var(--zfi-training-navy) !important; transform: translateY(-3px); }

        /* Training schedule tabs */

        .zfi-training-tabs {
            overflow: hidden;
            border: 1px solid var(--zfi-training-border);
            border-radius: 19px;
            background: #fff;
            box-shadow: 0 18px 48px rgba(16,52,79,.09);
        }

        .zfi-training-tabs__nav {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px;
            border-bottom: 1px solid var(--zfi-training-border);
            background: var(--zfi-training-light);
        }

        .zfi-training-tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 45px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            color: var(--zfi-training-text);
            font: 700 10px/1.4 "Poppins",sans-serif;
            cursor: pointer;
            transition: background-color .3s ease,color .3s ease,box-shadow .3s ease;
        }

        .zfi-training-tab > i { color: var(--zfi-training-green); }

        .zfi-training-tab > span {
            display: grid;
            width: 22px;
            height: 22px;
            place-items: center;
            border-radius: 50%;
            background: rgba(5,82,150,.08);
            color: var(--zfi-training-blue);
            font-size: 8px;
        }

        .zfi-training-tab:hover,
        .zfi-training-tab:focus-visible {
            color: var(--zfi-training-blue);
            outline: none;
        }

        .zfi-training-tab.is-active {
            border-color: rgba(5,82,150,.08);
            background: #fff;
            color: var(--zfi-training-blue);
            box-shadow: 0 8px 22px rgba(16,52,79,.08);
        }

        .zfi-training-tab.is-active > span {
            background: var(--zfi-training-blue);
            color: #fff;
        }

        .zfi-training-tab-panel { display: none; padding: 20px; }
        .zfi-training-tab-panel.is-active { display: block; animation: zfiTrainingTab .35s ease both; }
        .zfi-training-tabs .zfi-training-empty-state { border: 0; box-shadow: none; }

        .zfi-training-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--zfi-training-border);
            border-radius: 13px;
            background: #fff;
        }

        .zfi-training-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .zfi-training-table th,
        .zfi-training-table td {
            padding: 16px 14px;
            border-bottom: 1px solid var(--zfi-training-border);
            text-align: left;
            vertical-align: middle;
        }

        .zfi-training-table th {
            background: var(--zfi-training-navy);
            color: #fff;
            font: 700 8.5px/1.4 "Poppins",sans-serif;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .zfi-training-table th:first-child { width: 60px; text-align: center; }
        .zfi-training-table th:nth-child(2) { width: 29%; }
        .zfi-training-table th:nth-child(3) { width: 25%; }
        .zfi-training-table th:nth-child(4) { width: 17%; }
        .zfi-training-table th:last-child { width: 16%; }

        .zfi-training-table tbody tr { transition: background-color .25s ease; }
        .zfi-training-table tbody tr:hover { background: #f8fbfc; }
        .zfi-training-table tbody tr:last-child td { border-bottom: 0; }
        .zfi-training-table td:first-child { text-align: center; }

        .zfi-training-table td strong {
            color: var(--zfi-training-navy);
            font: 700 11px/1.55 "Poppins",sans-serif;
        }

        .zfi-training-row-number {
            display: inline-grid;
            width: 31px;
            height: 31px;
            place-items: center;
            border-radius: 8px;
            background: rgba(5,82,150,.08);
            color: var(--zfi-training-blue);
            font: 700 8.5px/1 "Poppins",sans-serif;
        }

        .zfi-training-date,
        .zfi-training-format {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--zfi-training-navy);
            font: 600 9.5px/1.45 "Poppins",sans-serif;
        }

        .zfi-training-date i,
        .zfi-training-format i { color: var(--zfi-training-green); }

        .zfi-training-table td small {
            display: block;
            margin-top: 3px;
            padding-left: 17px;
            color: var(--zfi-training-text);
            font: 400 8.5px/1.4 "Poppins",sans-serif;
        }

        .zfi-training-format {
            padding: 7px 9px;
            border: 1px solid rgba(130,178,149,.3);
            border-radius: 999px;
            background: rgba(130,178,149,.1);
            color: #527e63;
            white-space: nowrap;
        }

        .zfi-training-register {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 12px;
            border-radius: 8px;
            background: var(--zfi-training-blue);
            color: #fff !important;
            font: 700 8.5px/1.4 "Poppins",sans-serif;
            text-decoration: none !important;
            white-space: nowrap;
            transition: background-color .3s ease,transform .3s ease;
        }

        .zfi-training-register:hover {
            background: var(--zfi-training-green);
            color: var(--zfi-training-navy) !important;
            transform: translateY(-2px);
        }

        .sr-only {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            padding: 0 !important;
            overflow: hidden !important;
            clip: rect(0,0,0,0) !important;
            white-space: nowrap !important;
            border: 0 !important;
        }

        @keyframes zfiTrainingTab {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Trainers */

        .zfi-trainers-section { padding: 82px 0; background: var(--zfi-training-light); }

        .zfi-trainers-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 22px;
            max-width: 980px;
            margin: 0 auto;
        }

        .zfi-trainer-card {
            display: grid;
            grid-template-columns: 205px minmax(0,1fr);
            min-height: 360px;
            overflow: hidden;
            border: 1px solid var(--zfi-training-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 15px 40px rgba(16,52,79,.09);
            transition: transform .35s ease,box-shadow .35s ease;
        }

        .zfi-trainer-card:hover { transform: translateY(-6px); box-shadow: 0 25px 55px rgba(16,52,79,.14); }
        .zfi-trainer-card__image { position: relative; min-height: 360px; overflow: hidden; background: #e9f0f4; }
        .zfi-trainer-card__image img { width: 100%; height: 100%; min-height: 360px; object-fit: cover; object-position: center top; transition: transform .6s ease; }
        .zfi-trainer-card:hover img { transform: scale(1.04); }
        .zfi-trainer-card__image > span { position: absolute; bottom: 16px; left: 14px; padding: 7px 10px; border-radius: 999px; background: rgba(5,82,150,.82); color: #fff; font: 700 7.5px/1.35 "Poppins",sans-serif; text-transform: uppercase; }
        .zfi-trainer-card__content { align-self: center; padding: 24px; }
        .zfi-trainer-card__role { display: block; margin-bottom: 6px; color: var(--zfi-training-green); font: 700 8px/1.4 "Poppins",sans-serif; letter-spacing: .8px; text-transform: uppercase; }
        .zfi-trainer-card h3 { margin: 0 0 9px; color: var(--zfi-training-navy); font: 700 20px/1.35 "Poppins",sans-serif; }
        .zfi-trainer-card p { margin: 0; color: var(--zfi-training-text); font: 400 10.5px/1.7 "Poppins",sans-serif; }
        .zfi-trainer-card__expertise { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
        .zfi-trainer-card__expertise span { padding: 6px 8px; border: 1px solid var(--zfi-training-border); border-radius: 999px; color: var(--zfi-training-blue); font: 600 7.5px/1.3 "Poppins",sans-serif; }

        /* CTA */

        .zfi-training-cta { padding: 70px 0; background: #fff; }
        .zfi-training-cta__card { display: flex; align-items: center; justify-content: space-between; gap: 35px; padding: 34px 38px; border-radius: 19px; background: linear-gradient(125deg,var(--zfi-training-navy),var(--zfi-training-blue)); box-shadow: 0 22px 55px rgba(5,82,150,.19); }
        .zfi-training-cta h2 { margin: 0 0 6px; color: #fff; font: 700 25px/1.3 "Poppins",sans-serif; }
        .zfi-training-cta p { margin: 0; color: rgba(255,255,255,.68); font: 400 11.5px/1.6 "Poppins",sans-serif; }
        .zfi-training-cta a { white-space: nowrap; }

        /* Animation */

        .zfi-training-reveal { opacity: 0; transform: translateY(26px); transition: opacity .7s ease,transform .7s cubic-bezier(.2,.75,.25,1); }
        .zfi-training-reveal.is-visible { opacity: 1; transform: translateY(0); }

        @keyframes zfiTrainingHero {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 1199px) {
            .zfi-trainers-grid { grid-template-columns: 1fr; max-width: 720px; }
        }

        @media (max-width: 991px) {
            .zfi-training-hero { min-height: 320px; height: 320px; padding: 42px 0 30px; }
            .zfi-training-benefits { grid-template-columns: repeat(3,minmax(0,1fr)); }
            .zfi-training-topics__grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .zfi-training-empty-state { grid-template-columns: 130px minmax(0,1fr); }
            .zfi-training-empty-state__button { grid-column: 2; justify-self: start; }
        }

        @media (max-width: 767px) {
            .zfi-training-hero { min-height: 290px; height: 290px; padding: 34px 0 25px; background-position: 60% center; }
            .zfi-training-hero h1 { font-size: 34px; }
            .zfi-training-hero__content > p { font-size: 11.5px; }
            .zfi-training-overview,
            .zfi-training-topics,
            .zfi-upcoming-training,
            .zfi-trainers-section { padding: 62px 0; }
            .zfi-training-cta { padding: 55px 0; }

            .zfi-training-benefits { grid-template-columns: 1fr; }
            .zfi-training-empty-state { grid-template-columns: 1fr; gap: 18px; padding: 23px; }
            .zfi-training-empty-state__calendar { min-height: 115px; }
            .zfi-training-empty-state__button { grid-column: auto; }

            .zfi-training-tabs__nav {
                display: grid;
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .zfi-training-tab {
                width: 100%;
                padding-right: 10px;
                padding-left: 10px;
                font-size: 9px;
            }

            .zfi-training-tab-panel { padding: 14px; }

            .zfi-training-table-wrap {
                overflow: visible;
                border: 0;
                background: transparent;
            }

            .zfi-training-table,
            .zfi-training-table tbody,
            .zfi-training-table tr,
            .zfi-training-table td {
                display: block;
                width: 100%;
                min-width: 0;
            }

            .zfi-training-table thead { display: none; }

            .zfi-training-table tbody {
                display: grid;
                gap: 12px;
            }

            .zfi-training-table tr {
                padding: 15px;
                border: 1px solid var(--zfi-training-border);
                border-radius: 12px;
                background: #fff;
                box-shadow: 0 9px 25px rgba(16,52,79,.06);
            }

            .zfi-training-table td,
            .zfi-training-table td:first-child {
                display: grid;
                grid-template-columns: 105px minmax(0,1fr);
                gap: 12px;
                padding: 9px 0;
                border-bottom: 1px solid var(--zfi-training-border);
                text-align: left;
            }

            .zfi-training-table td::before {
                color: var(--zfi-training-text);
                content: attr(data-label);
                font: 700 8px/1.4 "Poppins",sans-serif;
                letter-spacing: .5px;
                text-transform: uppercase;
            }

            .zfi-training-table td:last-child { border-bottom: 0; }
            .zfi-training-table td small { padding-left: 0; }
            .zfi-training-register { justify-self: start; }

            .zfi-trainer-card { grid-template-columns: 155px minmax(0,1fr); min-height: 310px; }
            .zfi-trainer-card__image,
            .zfi-trainer-card__image img { min-height: 310px; }
            .zfi-training-cta__card { align-items: flex-start; flex-direction: column; padding: 28px 24px; }
        }

        @media (max-width: 520px) {
            .zfi-training-hero { min-height: 280px; height: 280px; }
            .zfi-training-hero h1 { font-size: 30px; }
            .zfi-training-topics__grid { grid-template-columns: 1fr; }

            .zfi-training-tabs__nav { grid-template-columns: 1fr; }
            .zfi-training-table td,
            .zfi-training-table td:first-child { grid-template-columns: 88px minmax(0,1fr); }

            .zfi-trainer-card { grid-template-columns: 1fr; }
            .zfi-trainer-card__image,
            .zfi-trainer-card__image img { min-height: 330px; height: 330px; }
            .zfi-training-empty-state__button,
            .zfi-training-cta a { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .zfi-training-hero__content { animation: none; }
            .zfi-training-reveal,
            .zfi-training-reveal.is-visible { opacity: 1; transform: none; transition: none; }
            .zfi-topic-card,
            .zfi-topic-card > i,
            .zfi-training-tab,
            .zfi-training-tab-panel.is-active,
            .zfi-training-register,
            .zfi-trainer-card,
            .zfi-trainer-card img { transition: none; }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            /* Accessible upcoming / previous training tabs */
            const trainingTabs = Array.from(document.querySelectorAll(".zfi-training-tab"));
            const trainingPanels = Array.from(document.querySelectorAll(".zfi-training-tab-panel"));

            function activateTrainingTab(selectedTab) {
                const selectedPanelId = selectedTab.dataset.trainingTab;

                trainingTabs.forEach(function (tab) {
                    const isSelected = tab === selectedTab;
                    tab.classList.toggle("is-active", isSelected);
                    tab.setAttribute("aria-selected", String(isSelected));
                    tab.setAttribute("tabindex", isSelected ? "0" : "-1");
                });

                trainingPanels.forEach(function (panel) {
                    const isSelected = panel.id === selectedPanelId;
                    panel.classList.toggle("is-active", isSelected);
                    panel.hidden = !isSelected;
                });
            }

            trainingTabs.forEach(function (tab, index) {
                tab.addEventListener("click", function () {
                    activateTrainingTab(tab);
                });

                tab.addEventListener("keydown", function (event) {
                    if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
                    event.preventDefault();

                    const direction = event.key === "ArrowRight" ? 1 : -1;
                    const nextIndex = (index + direction + trainingTabs.length) % trainingTabs.length;
                    activateTrainingTab(trainingTabs[nextIndex]);
                    trainingTabs[nextIndex].focus();
                });
            });

            const revealItems = Array.from(document.querySelectorAll(
                ".zfi-training-overview__copy, .zfi-training-overview__panel, " +
                ".zfi-training-heading, .zfi-topic-card, .zfi-training-empty-state, " +
                ".zfi-trainer-card, .zfi-training-cta__card"
            ));

            revealItems.forEach(function (item) { item.classList.add("zfi-training-reveal"); });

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
        });
    </script>

</body>
