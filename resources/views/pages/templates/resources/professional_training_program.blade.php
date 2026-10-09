```blade
@include('layouts.home.head', ['pageStyle' => 'pages-templates-resources-professional_training_program.css'])

<title>Training & Professional Development</title>



</head>
<body class="zfi-site">

    @include('layouts.home.header')
    


    <!-- =========================================================
         TRAINING & PROFESSIONAL DEVELOPMENT PAGE
    ========================================================== -->

    


    <main id="main-content" class="zfi-training-page">


        <!-- =========================================================
             HERO / PAGE HEADER
        ========================================================== -->

        @include('layouts.home.page-header', ['page' => 'resources-professional_training_program'])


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

                                <a href="{{ route('training.program') }}#upcoming-trainings" class="zfi-program-link">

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

                                <a href="{{ route('training.program') }}#upcoming-trainings" class="zfi-program-link">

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

                                <a href="{{ route('training.program') }}#upcoming-trainings" class="zfi-program-link">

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

                                <span class="zfi-section-eyebrow zfi-u-07e09bd"
                                     >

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

                                <a href="{{ route('training.program') }}"
                                   class="zfi-btn-primary">

                                    Explore Programs

                                    <i class="fa fa-arrow-right" aria-hidden="true"></i>

                                </a>

                                <a href="{{ route('contact.us') }}"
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