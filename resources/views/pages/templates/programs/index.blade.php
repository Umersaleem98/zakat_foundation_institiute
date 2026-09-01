@include('layouts.home.head')

<title>Academic Programs | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI ACADEMIC PROGRAMS PAGE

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
            url("{{ asset('templates/images/banners/Banner-1.jpg-scaled.jpeg') }}");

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
       COMMON SECTION STYLE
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
        max-width: 820px;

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
       PROGRAM INTRODUCTION
    ========================================================== */

    .zfi-program-intro {
        padding: 85px 0;

        background: var(--zfi-white);
    }


    .zfi-program-intro-content {
        max-width: 900px;

        margin: 0 auto;

        text-align: center;
    }


    .zfi-program-intro-content p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 16px;
        line-height: 1.9;
    }


    .zfi-program-intro-content strong {
        color: var(--zfi-primary);
    }


    /* =========================================================
       INTRO HIGHLIGHT
    ========================================================== */

    .zfi-intro-highlight {
        max-width: 920px;

        margin: 35px auto 0;
        padding: 24px 28px;

        background: #f7faf8;

        border: 1px solid rgba(130, 178, 149, 0.35);
        border-left: 5px solid var(--zfi-secondary);
        border-radius: 14px;

        text-align: left;
    }


    .zfi-intro-highlight p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.8;
    }


    /* =========================================================
       PROGRAM GRID

       DESKTOP = 3
       TABLET  = 2
       MOBILE  = 1
    ========================================================== */

    .zfi-program-grid .row {
        align-items: stretch;
    }


    .zfi-program-column {
        display: flex;
    }


    /* =========================================================
       PROGRAM CARD
    ========================================================== */

    .zfi-program-card {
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


    .zfi-program-card:hover {
        transform: translateY(-7px);

        border-color: rgba(130, 178, 149, 0.70);

        box-shadow: 0 20px 42px rgba(12, 74, 121, 0.12);
    }


    /* =========================================================
       PROGRAM IMAGE
    ========================================================== */

    .zfi-program-image-wrapper {
        position: relative;

        width: 100%;
        height: 245px;

        flex-shrink: 0;

        overflow: hidden;

        background: #edf3f5;
    }


    .zfi-program-image-wrapper::after {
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


    .zfi-program-image {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center;

        transition: transform 0.5s ease;
    }


    .zfi-program-card:hover .zfi-program-image {
        transform: scale(1.04);
    }


    /* =========================================================
       PROGRAM BADGE
    ========================================================== */

    .zfi-program-badge {
        position: absolute;

        left: 18px;
        bottom: 18px;
        z-index: 3;

        padding: 7px 13px;

        color: var(--zfi-white);
        background: var(--zfi-accent);

        border-radius: 30px;

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    /* =========================================================
       PROGRAM CARD CONTENT
    ========================================================== */

    .zfi-program-content {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 27px 24px 25px;
    }


    .zfi-program-type {
        display: block;

        margin-bottom: 8px;

        color: var(--zfi-accent);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-program-content h3 {
        margin: 0 0 14px;

        color: var(--zfi-primary);

        font-size: 21px;
        font-weight: 700;
        line-height: 1.4;
    }


    .zfi-program-description {
        margin: 0 0 25px;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.8;
    }


    /* =========================================================
       PROGRAM ACTIONS
    ========================================================== */

    .zfi-program-actions {
        display: flex;
        align-items: center;
        gap: 10px;

        margin-top: auto;
    }


    .zfi-program-button {
        min-height: 43px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        padding: 10px 15px;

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


    .zfi-program-button:hover {
        transform: translateY(-2px);
    }


    /* APPLY */

    .zfi-program-button-primary {
        color: var(--zfi-white) !important;
        background: var(--zfi-primary);

        border: 1px solid var(--zfi-primary);
    }


    .zfi-program-button-primary:hover {
        color: var(--zfi-white) !important;
        background: var(--zfi-accent);

        border-color: var(--zfi-accent);
    }


    /* LEARN MORE */

    .zfi-program-button-outline {
        color: var(--zfi-primary) !important;
        background: var(--zfi-white);

        border: 1px solid var(--zfi-primary);
    }


    .zfi-program-button-outline:hover {
        color: var(--zfi-white) !important;
        background: var(--zfi-primary);
    }


    /* =========================================================
       SMALL PROGRAM FOOTER
    ========================================================== */

    .zfi-program-note {
        padding: 55px 0;

        background: var(--zfi-white);
    }


    .zfi-program-note-box {
        max-width: 920px;

        margin: 0 auto;
        padding: 32px 35px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 18px;

        box-shadow: 0 12px 32px rgba(12, 74, 121, 0.06);
    }


    .zfi-program-note-box h3 {
        margin: 0 0 10px;

        color: var(--zfi-primary);

        font-size: 22px;
        font-weight: 700;
    }


    .zfi-program-note-box p {
        max-width: 720px;

        margin: 0 auto;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.8;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1199.98px) {

        .zfi-program-image-wrapper {
            height: 225px;
        }


        .zfi-program-content {
            padding: 24px 21px;
        }


        .zfi-program-content h3 {
            font-size: 19px;
        }

    }


    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-program-intro {
            padding: 70px 0;
        }


        .zfi-program-image-wrapper {
            height: 270px;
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


        .zfi-program-intro {
            padding: 60px 0;
        }


        .zfi-section-heading {
            margin-bottom: 35px;
        }


        .zfi-program-image-wrapper {
            height: 300px;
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


        .zfi-program-card {
            border-radius: 14px;
        }


        .zfi-program-image-wrapper {
            height: 240px;
        }


        .zfi-program-content {
            padding: 24px 20px;
        }


        .zfi-program-actions {
            flex-direction: column;
        }


        .zfi-program-button {
            width: 100%;
        }


        .zfi-intro-highlight {
            padding: 22px 20px;
        }


        .zfi-program-note-box {
            padding: 28px 22px;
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
        aria-labelledby="programs-page-title"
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
                        Academic Programs
                    </strong>

                </nav>



                {{-- TITLE --}}

                <h1 id="programs-page-title">
                    Academic Programs
                </h1>


                <p>
                    Graduate pathways designed to prepare thoughtful,
                    capable, and professionally equipped leaders for
                    humanitarian, philanthropic, and development service.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         INTRODUCTION
    ========================================================== --}}

    <section class="zfi-program-intro">

        <div class="container">

            <div class="zfi-program-intro-content">

                <span class="zfi-section-label">
                    Education With Purpose
                </span>


                <h2 class="zfi-section-title">
                    Preparing Leaders for Complex Global Challenges
                </h2>


                <p>
                    <strong>Zakat Foundation Institute</strong>
                    prepares the next generation of humanitarian and
                    philanthropic leaders to address the complex aid,
                    development, and social-impact challenges of the
                    21st century.
                </p>


                <div class="zfi-intro-highlight">

                    <p>
                        Our graduate learning experience brings together
                        applied researchers, seasoned practitioners, and
                        accomplished scholars to create a strong balance
                        between academic rigor and practical application.
                        ZFI also contributes to thought leadership and
                        public education on humanitarian aid, philanthropy,
                        development, and issues affecting Muslim societies.
                    </p>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ACADEMIC PROGRAMS
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">


            {{-- SECTION HEADING --}}

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Explore Your Pathway
                </span>


                <h2 class="zfi-section-title">
                    Our Academic Programs
                </h2>


                <p class="zfi-section-description">
                    Choose the graduate pathway that best aligns with your
                    academic interests, professional experience, and
                    leadership goals.
                </p>

            </div>



            {{-- =================================================
                 PROGRAM GRID
            ================================================== --}}

            <div class="zfi-program-grid">

                <div class="row">


                    {{-- =====================================================
                         PROGRAM 01
                         GRADUATE CERTIFICATE
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-program-column
                        "
                    >

                        <article class="zfi-program-card">


                            {{-- IMAGE --}}

                            <div class="zfi-program-image-wrapper">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/pic-13.jpg-1024x745.jpeg"
                                    alt="Graduate Certificate in Humanitarian Leadership"
                                    class="zfi-program-image"
                                    loading="lazy"
                                >


                                <span class="zfi-program-badge">
                                    Certificate
                                </span>

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-program-content">

                                <span class="zfi-program-type">
                                    Graduate Program
                                </span>


                                <h3>
                                    Graduate Certificate in Humanitarian Leadership
                                </h3>


                                <p class="zfi-program-description">
                                    A focused graduate pathway for professionals
                                    seeking to strengthen practical knowledge,
                                    strategic thinking, and leadership capacity
                                    within humanitarian service.
                                </p>



                                {{-- ACTIONS --}}

                                <div class="zfi-program-actions">

                                    <a
                                        href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-primary
                                        "
                                    >

                                        Apply Now

                                        <i
                                            class="fa fa-arrow-right"
                                            aria-hidden="true"
                                        ></i>

                                    </a>


                                    <a
                                        href="https://www.zfinstitutes.com/program-graduate-certificate/"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-outline
                                        "
                                    >
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>



                    {{-- =====================================================
                         PROGRAM 02
                         MASTER OF ARTS
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-program-column
                        "
                    >

                        <article class="zfi-program-card">


                            {{-- IMAGE --}}

                            <div class="zfi-program-image-wrapper">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/05/Doctorate-in-Humanitarian-Leadership-1024x683.webp"
                                    alt="Master of Arts in Humanitarian Leadership"
                                    class="zfi-program-image"
                                    loading="lazy"
                                >


                                <span class="zfi-program-badge">
                                    Master's
                                </span>

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-program-content">

                                <span class="zfi-program-type">
                                    Graduate Program
                                </span>


                                <h3>
                                    Master of Arts in Humanitarian Leadership
                                </h3>


                                <p class="zfi-program-description">
                                    An advanced graduate pathway connecting
                                    rigorous academic study with the complex
                                    realities of humanitarian leadership,
                                    institutional development, and professional
                                    practice.
                                </p>



                                {{-- ACTIONS --}}

                                <div class="zfi-program-actions">

                                    <a
                                        href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-primary
                                        "
                                    >

                                        Apply Now

                                        <i
                                            class="fa fa-arrow-right"
                                            aria-hidden="true"
                                        ></i>

                                    </a>


                                    <a
                                        href="https://www.zfinstitutes.com/programs-masters-of-arts/"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-outline
                                        "
                                    >
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>



                    {{-- =====================================================
                         PROGRAM 03
                         DOCTORATE
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-program-column
                        "
                    >

                        <article class="zfi-program-card">


                            {{-- IMAGE --}}

                            <div class="zfi-program-image-wrapper">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/05/ZFI-press-release-3-22-21-1024x576.webp"
                                    alt="Doctorate in Humanitarian Leadership"
                                    class="zfi-program-image"
                                    loading="lazy"
                                >


                                <span class="zfi-program-badge">
                                    Doctorate
                                </span>

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-program-content">

                                <span class="zfi-program-type">
                                    Doctoral Program
                                </span>


                                <h3>
                                    Doctorate in Humanitarian Leadership
                                </h3>


                                <p class="zfi-program-description">
                                    A doctoral pathway for experienced
                                    professionals seeking to deepen
                                    research-informed leadership and contribute
                                    meaningful scholarship to humanitarian
                                    practice and institutional development.
                                </p>



                                {{-- ACTIONS --}}

                                <div class="zfi-program-actions">

                                    <a
                                        href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=32"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-primary
                                        "
                                    >

                                        Apply Now

                                        <i
                                            class="fa fa-arrow-right"
                                            aria-hidden="true"
                                        ></i>

                                    </a>


                                    <a
                                        href="https://www.zfinstitutes.com/program-phd-2/"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-outline
                                        "
                                    >
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         SIMPLE CLOSING NOTE
    ========================================================== --}}

    <section class="zfi-program-note">

        <div class="container">

            <div class="zfi-program-note-box">

                <span class="zfi-section-label">
                    Find Your Path
                </span>


                <h3>
                    Education Designed for Purposeful Leadership
                </h3>


                <p>
                    Each ZFI program is designed to combine academic
                    knowledge, professional practice, and leadership
                    development so graduates are better prepared to serve
                    organizations, communities, and the wider humanitarian
                    sector.
                </p>

            </div>

        </div>

    </section>

</main>


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

</body>
</html>