@include('layouts.home.head')

<title>Research & Publications | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI RESEARCH & PUBLICATIONS PAGE

       Theme:
       Primary   : #0C4A79
       Secondary : #82B295
       Accent    : #9C0E25
    ========================================================== */

    :root {
        --zfi-primary: #0C4A79;
        --zfi-secondary: #82B295;
        --zfi-accent: #82B295;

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
                rgba(12, 74, 121, 0.571) 0%,
                rgba(12, 74, 121, 0.82) 48%,
                rgba(12, 74, 121, 0.40) 100%
            ),
            url("{{ asset('templates/images/banners/researchandpublications.jpeg') }}");

        background-position: right center;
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
        max-width: 720px;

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


    .zfi-button-outline {
        color: var(--zfi-primary) !important;
        background: var(--zfi-white);

        border: 1px solid var(--zfi-primary);
    }


    .zfi-button-outline:hover {
        color: var(--zfi-white) !important;
        background: var(--zfi-primary);
    }


    /* =========================================================
       RESEARCH INTRODUCTION
    ========================================================== */

    .zfi-research-intro {
        max-width: 850px;

        margin: 0 auto;

        text-align: center;
    }


    .zfi-research-intro p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 16px;
        line-height: 1.9;
    }


    /* =========================================================
       FEATURED JOURNAL
    ========================================================== */

    .zfi-journal-card {
        position: relative;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 22px;

        box-shadow: var(--zfi-shadow);
    }


    /* =========================================================
       JOURNAL COVER
    ========================================================== */

    .zfi-journal-cover {
        position: relative;

        width: 100%;
        height: 100%;
        min-height: 500px;

        overflow: hidden;

        background: var(--zfi-light);
    }


    .zfi-journal-cover::after {
        content: "";

        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;

        height: 5px;

        background: linear-gradient(
            90deg,
            var(--zfi-primary),
            var(--zfi-secondary),
            var(--zfi-accent)
        );
    }


    .zfi-journal-cover img {
        width: 100%;
        height: 100%;
        min-height: 500px;

        display: block;

        object-fit: cover;
        object-position: center;

        transition: transform 0.5s ease;
    }


    .zfi-journal-card:hover .zfi-journal-cover img {
        transform: scale(1.025);
    }


    .zfi-journal-badge {
        position: absolute;

        left: 22px;
        bottom: 23px;
        z-index: 3;

        padding: 8px 14px;

        color: var(--zfi-white);
        background: var(--zfi-accent);

        border-radius: 30px;

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    /* =========================================================
       JOURNAL CONTENT
    ========================================================== */

    .zfi-journal-content {
        height: 100%;

        display: flex;
        flex-direction: column;
        justify-content: center;

        padding: 42px 38px;
    }


    .zfi-journal-content h3 {
        margin: 0 0 17px;

        color: var(--zfi-primary);

        font-size: clamp(27px, 3vw, 36px);
        font-weight: 700;
        line-height: 1.3;
    }


    .zfi-journal-lead {
        margin-bottom: 17px;
        padding-left: 16px;

        color: var(--zfi-dark);

        border-left: 4px solid var(--zfi-secondary);

        font-size: 15px;
        font-weight: 500;
        line-height: 1.75;
    }


    .zfi-journal-description {
        margin-bottom: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.85;
    }


    /* =========================================================
       JOURNAL META
    ========================================================== */

    .zfi-journal-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;

        margin: 23px 0;
    }


    .zfi-journal-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 8px 12px;

        color: var(--zfi-primary);
        background: var(--zfi-light);

        border: 1px solid var(--zfi-border);
        border-radius: 30px;

        font-size: 10px;
        font-weight: 600;
    }


    .zfi-journal-meta-item i {
        color: var(--zfi-secondary);
    }


    /* =========================================================
       JOURNAL ISSUES
    ========================================================== */

    .zfi-journal-issues {
        margin-top: 2px;
    }


    .zfi-journal-issue {
        position: relative;

        height: 100%;

        display: block;

        padding: 17px 42px 17px 17px;

        color: inherit;
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 11px;

        text-decoration: none !important;

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-journal-issue:hover {
        transform: translateY(-3px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 12px 28px rgba(12, 74, 121, 0.07);
    }


    .zfi-journal-issue span {
        display: block;

        margin-bottom: 5px;

        color: var(--zfi-accent);

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    .zfi-journal-issue strong {
        display: block;

        color: var(--zfi-primary);

        font-size: 12px;
        font-weight: 700;
    }


    .zfi-journal-issue i {
        position: absolute;
        top: 50%;
        right: 17px;

        color: var(--zfi-secondary);

        font-size: 11px;

        transform: translateY(-50%);
    }


    /* =========================================================
       JOURNAL CONTRIBUTOR
    ========================================================== */

    .zfi-journal-contributor {
        display: flex;
        align-items: center;
        gap: 16px;

        margin-top: 25px;
        padding-top: 22px;

        border-top: 1px solid var(--zfi-border);
    }


    .zfi-journal-contributor img {
        width: 70px;
        height: 70px;

        flex-shrink: 0;

        object-fit: cover;

        border: 3px solid var(--zfi-light);
        border-radius: 50%;

        box-shadow: 0 8px 20px rgba(12, 74, 121, 0.10);
    }


    .zfi-journal-contributor-label {
        display: block;

        margin-bottom: 3px;

        color: var(--zfi-accent);

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    .zfi-journal-contributor strong {
        display: block;

        margin-bottom: 3px;

        color: var(--zfi-primary);

        font-size: 14px;
        font-weight: 700;
    }


    .zfi-journal-contributor p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 11px;
    }


    /* =========================================================
       PUBLICATION GRID

       DESKTOP = 3
       TABLET  = 2
       MOBILE  = 1
    ========================================================== */

    .zfi-publication-column {
        display: flex;
    }


    .zfi-publication-card {
        position: relative;

        width: 100%;
        height: 100%;

        display: flex;
        flex-direction: column;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 17px;

        box-shadow: 0 10px 30px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-publication-card:hover {
        transform: translateY(-6px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 20px 40px rgba(12, 74, 121, 0.10);
    }


    /* =========================================================
       PUBLICATION IMAGE
    ========================================================== */

    .zfi-publication-image {
        position: relative;

        width: 100%;
        height: 190px;

        flex-shrink: 0;

        overflow: hidden;

        background: #edf3f5;
    }


    .zfi-publication-image::after {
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


    .zfi-publication-image img {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;

        transition: transform 0.5s ease;
    }


    .zfi-publication-card:hover .zfi-publication-image img {
        transform: scale(1.04);
    }


    .zfi-publication-year {
        position: absolute;

        top: 14px;
        right: 14px;
        z-index: 3;

        padding: 7px 11px;

        color: var(--zfi-white);
        background: var(--zfi-accent);

        border-radius: 30px;

        font-size: 9px;
        font-weight: 700;
    }


    /* =========================================================
       PUBLICATION CONTENT
    ========================================================== */

    .zfi-publication-content {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 24px 22px;
    }


    .zfi-publication-authors {
        display: block;

        margin-bottom: 9px;

        color: var(--zfi-accent);

        font-size: 9px;
        font-weight: 700;
        line-height: 1.5;
        letter-spacing: 0.2px;
    }


    .zfi-publication-content h3 {
        margin: 0 0 11px;

        color: var(--zfi-primary);

        font-size: 18px;
        font-weight: 700;
        line-height: 1.45;
    }


    .zfi-publication-content p {
        margin: 0 0 20px;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;
    }


    .zfi-publication-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        width: fit-content;

        margin-top: auto;

        color: var(--zfi-primary) !important;

        font-size: 11px;
        font-weight: 700;

        text-decoration: none !important;

        transition:
            color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-publication-link i {
        color: var(--zfi-secondary);
    }


    .zfi-publication-link:hover {
        color: var(--zfi-accent) !important;

        transform: translateX(3px);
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


    .zfi-final-box h2 {
        margin: 0 0 8px;

        color: var(--zfi-primary);

        font-size: clamp(25px, 3vw, 34px);
        font-weight: 700;
    }


    .zfi-final-box p {
        max-width: 680px;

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

    @media (max-width: 1199.98px) {

        .zfi-journal-cover,
        .zfi-journal-cover img {
            min-height: 470px;
        }


        .zfi-journal-content {
            padding: 35px 30px;
        }


        .zfi-publication-image {
            height: 180px;
        }

    }


    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-journal-cover,
        .zfi-journal-cover img {
            height: 470px;
            min-height: 470px;
        }


        .zfi-journal-content {
            padding: 35px 30px;
        }


        .zfi-publication-image {
            height: 220px;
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


        .zfi-journal-cover,
        .zfi-journal-cover img {
            height: 420px;
            min-height: 420px;
        }


        .zfi-journal-content {
            padding: 30px 24px;
        }


        .zfi-publication-image {
            height: 250px;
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
            font-size: 34px;
        }


        .zfi-breadcrumb {
            font-size: 10px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-journal-card,
        .zfi-publication-card {
            border-radius: 14px;
        }


        .zfi-journal-cover,
        .zfi-journal-cover img {
            height: 360px;
            min-height: 360px;
        }


        .zfi-journal-content {
            padding: 27px 20px;
        }


        .zfi-journal-content h3 {
            font-size: 27px;
        }


        .zfi-journal-issues .col-sm-6 + .col-sm-6 {
            margin-top: 12px;
        }


        .zfi-journal-contributor {
            align-items: flex-start;
        }


        .zfi-journal-contributor img {
            width: 60px;
            height: 60px;
        }


        .zfi-publication-image {
            height: 220px;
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
        aria-labelledby="research-page-title"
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
                        Research & Publications
                    </strong>

                </nav>



                <h1 id="research-page-title">
                    Research & Publications
                </h1>


                <p>
                    Explore ZFI-sponsored journals and research authored
                    by our team across humanitarianism, philanthropy,
                    governance, education, nonprofit leadership,
                    migration, and public affairs.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         RESEARCH INTRODUCTION
    ========================================================== --}}

    <section class="zfi-section zfi-bg-white">

        <div class="container">

            <div class="zfi-research-intro">

                <span class="zfi-section-label">
                    Research at ZFI
                </span>


                <h2 class="zfi-section-title">
                    Scholarship That Informs Humanitarian Practice
                </h2>


                <p>
                    ZFI supports open academic dialogue and
                    interdisciplinary research that helps scholars,
                    practitioners, civil-society leaders, and
                    humanitarian organizations better understand
                    and respond to complex global challenges.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FEATURED JOURNAL
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="published-journals"
    >

        <div class="container">


            {{-- SECTION HEADING --}}

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Our Published Journal
                </span>


                <h2 class="zfi-section-title">
                    Muslim Humanitarianism Review
                </h2>


                <p class="zfi-section-description">
                    An open-access platform advancing scholarly
                    research and dialogue in Muslim humanitarianism,
                    philanthropy, civil society, public affairs,
                    and related fields.
                </p>

            </div>



            {{-- =================================================
                 JOURNAL FEATURE CARD
            ================================================== --}}

            <article class="zfi-journal-card">

                <div class="row no-gutters align-items-stretch">


                    {{-- =========================================
                         JOURNAL COVER
                    ========================================== --}}

                    <div class="col-lg-5">

                        <div class="zfi-journal-cover">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Muslim-Humanitarianism-Review.png"
                                alt="Muslim Humanitarianism Review journal cover"
                                loading="lazy"
                            >


                            <span class="zfi-journal-badge">
                                Open Access Journal
                            </span>

                        </div>

                    </div>



                    {{-- =========================================
                         JOURNAL CONTENT
                    ========================================== --}}

                    <div class="col-lg-7">

                        <div class="zfi-journal-content">

                            <span class="zfi-section-label">
                                Published Twice Annually
                            </span>


                            <h3>
                                Muslim Humanitarianism Review (MHR)
                            </h3>


                            <div class="zfi-journal-lead">
                                MHR fosters scholarly dialogue and
                                advances research in humanitarian
                                affairs, philanthropy, civil society,
                                public affairs, and Muslim humanitarianism.
                            </div>


                            <p class="zfi-journal-description">
                                The peer-reviewed journal is published
                                in September and March and is sponsored
                                by Zakat Foundation Institute. Editorial
                                operations bring together ZFI and the
                                Muslim Philanthropy Initiative at the
                                Indiana University Lilly Family School
                                of Philanthropy, with publication by
                                Indiana University Press.
                            </p>



                            {{-- =====================================
                                 JOURNAL META
                            ====================================== --}}

                            <div class="zfi-journal-meta">

                                <div class="zfi-journal-meta-item">

                                    <i
                                        class="fa fa-check-circle"
                                        aria-hidden="true"
                                    ></i>

                                    Peer Reviewed

                                </div>


                                <div class="zfi-journal-meta-item">

                                    <i
                                        class="fa fa-calendar"
                                        aria-hidden="true"
                                    ></i>

                                    March & September

                                </div>


                                <div class="zfi-journal-meta-item">

                                    <i
                                        class="fa fa-unlock"
                                        aria-hidden="true"
                                    ></i>

                                    Open Access

                                </div>

                            </div>



                            {{-- =====================================
                                 JOURNAL ISSUES
                            ====================================== --}}

                            <div class="zfi-journal-issues">

                                <div class="row">


                                    <div class="col-sm-6">

                                        <a
                                            href="https://scholarworks.iu.edu/iupjournals/index.php/mhr/issue/view/204"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="zfi-journal-issue"
                                        >

                                            <span>
                                                Journal Issue
                                            </span>

                                            <strong>
                                                Explore Issue 204
                                            </strong>

                                            <i
                                                class="fa fa-arrow-right"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    </div>


                                    <div class="col-sm-6">

                                        <a
                                            href="https://scholarworks.iu.edu/iupjournals/index.php/mhr/issue/view/212"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="zfi-journal-issue"
                                        >

                                            <span>
                                                Featured Issue
                                            </span>

                                            <strong>
                                                Explore Issue 212
                                            </strong>

                                            <i
                                                class="fa fa-arrow-right"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    </div>

                                </div>

                            </div>



                            {{-- =====================================
                                 JOURNAL CONTRIBUTOR
                            ====================================== --}}

                            <div class="zfi-journal-contributor">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/Amjad-Mohamed-Saleem.png"
                                    alt="Amjad Mohamed-Saleem"
                                    loading="lazy"
                                >


                                <div>

                                    <span class="zfi-journal-contributor-label">
                                        Journal Contributor
                                    </span>


                                    <strong>
                                        Amjad Mohamed-Saleem
                                    </strong>


                                    <p>
                                        Muslim Humanitarianism Review
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </article>

        </div>

    </section>



    {{-- =========================================================
         TEAM PUBLICATIONS
    ========================================================== --}}

    <section class="zfi-section zfi-bg-white">

        <div class="container">


            {{-- SECTION HEADING --}}

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Selected Scholarship
                </span>


                <h2 class="zfi-section-title">
                    Publications Co-Authored by ZFI Team Members
                </h2>


                <p class="zfi-section-description">
                    Selected research spanning public administration,
                    education, political participation, nonprofit
                    leadership, governance, migration, and
                    organizational development.
                </p>

            </div>



            {{-- =================================================
                 PUBLICATION GRID
            ================================================== --}}

            <div class="row">


                {{-- =====================================================
                     PUBLICATION 01
                ====================================================== --}}

                <div
                    class="
                        col-xl-4
                        col-lg-4
                        col-md-6
                        col-12
                        mb-4
                        zfi-publication-column
                    "
                >

                    <article class="zfi-publication-card">


                        <div class="zfi-publication-image">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-6.jpg"
                                alt="Public administration and ICT research publication"
                                loading="lazy"
                            >


                            <span class="zfi-publication-year">
                                2020
                            </span>

                        </div>


                        <div class="zfi-publication-content">

                            <span class="zfi-publication-authors">
                                Ataee, M. A., & Farhat, Z. (2020)
                            </span>


                            <h3>
                                Role of ICT in Improving Efficiency
                                of Public Administration
                            </h3>


                            <p>
                                A case study of Herat Province,
                                Afghanistan. Journal of Foreign
                                Languages, 8(1), 52–64.
                            </p>


                            <a
                                href="https://jflcc.com/vol-8-no-1-june-2020-abstract-6-jflcc"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-publication-link"
                            >

                                Read Publication

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </article>

                </div>



                {{-- =====================================================
                     PUBLICATION 02
                ====================================================== --}}

                <div
                    class="
                        col-xl-4
                        col-lg-4
                        col-md-6
                        col-12
                        mb-4
                        zfi-publication-column
                    "
                >

                    <article class="zfi-publication-card">


                        <div class="zfi-publication-image">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-5.jpg"
                                alt="Education access and residential segregation research publication"
                                loading="lazy"
                            >


                            <span class="zfi-publication-year">
                                2019
                            </span>

                        </div>


                        <div class="zfi-publication-content">

                            <span class="zfi-publication-authors">
                                Farhat, Z., & Farhat, Z. (2019)
                            </span>


                            <h3>
                                Accessing Education Among Muslims in India
                            </h3>


                            <p>
                                Residential Segregation in Urban
                                Landscape. Think India Journal,
                                22(12), 366–377.
                            </p>


                            <a
                                href="https://thinkindiaquarterly.org/index.php/think-india/article/view/20121"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-publication-link"
                            >

                                Read Publication

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </article>

                </div>



                {{-- =====================================================
                     PUBLICATION 03
                ====================================================== --}}

                <div
                    class="
                        col-xl-4
                        col-lg-4
                        col-md-6
                        col-12
                        mb-4
                        zfi-publication-column
                    "
                >

                    <article class="zfi-publication-card">


                        <div class="zfi-publication-image">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/online-research-publication.jpg"
                                alt="Political participation and gender-gap research publication"
                                loading="lazy"
                            >


                            <span class="zfi-publication-year">
                                2019
                            </span>

                        </div>


                        <div class="zfi-publication-content">

                            <span class="zfi-publication-authors">
                                Farhat, Z. (2019)
                            </span>


                            <h3>
                                The Gender Gap in Political Participation
                            </h3>


                            <p>
                                The Gender Gap in Political Participation
                                in Nagaland Politics: A Question of
                                “Mind-Set”.
                            </p>


                            <a
                                href="https://www.researchgate.net/publication/367559625_The_Gender_Gap_in_the_Political_Participation_in_Nagaland_Politics_A_question_of_Mind-Set"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-publication-link"
                            >

                                Read Publication

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </article>

                </div>



                {{-- =====================================================
                     PUBLICATION 04
                ====================================================== --}}

                <div
                    class="
                        col-xl-4
                        col-lg-4
                        col-md-6
                        col-12
                        mb-4
                        zfi-publication-column
                    "
                >

                    <article class="zfi-publication-card">


                        <div class="zfi-publication-image">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/Best-Online-Journals-for-Research-Publication-in-2025-Free-Paid-Options.jpg"
                                alt="Quality education in urban Rajasthan research publication"
                                loading="lazy"
                            >


                            <span class="zfi-publication-year">
                                2016
                            </span>

                        </div>


                        <div class="zfi-publication-content">

                            <span class="zfi-publication-authors">
                                Farhat, Z., & Sole, N. A. (2016)
                            </span>


                            <h3>
                                Quality Education in Urban Areas
                            </h3>


                            <p>
                                The Status of Rajasthan.
                                International Journal of Research
                                in Social Sciences, 6(6), 104–119.
                            </p>


                            <a
                                href="https://indianjournals.com/article/ijrss-6-6-008"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-publication-link"
                            >

                                Read Publication

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </article>

                </div>



                {{-- =====================================================
                     PUBLICATION 05
                ====================================================== --}}

                <div
                    class="
                        col-xl-4
                        col-lg-4
                        col-md-6
                        col-12
                        mb-4
                        zfi-publication-column
                    "
                >

                    <article class="zfi-publication-card">


                        <div class="zfi-publication-image">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-3.jpg"
                                alt="Bureaucratic leadership research publication"
                                loading="lazy"
                            >


                            <span class="zfi-publication-year">
                                2021
                            </span>

                        </div>


                        <div class="zfi-publication-content">

                            <span class="zfi-publication-authors">
                                Nag, D., & Farhat, Z. (2021)
                            </span>


                            <h3>
                                Bureaucratic Leadership at Ground Level
                            </h3>


                            <p>
                                A case study of Block Development
                                Officers in West Bengal, India.
                                Indian Journal of Public Administration,
                                67(2), 188–200.
                            </p>


                            <a
                                href="https://journals.sagepub.com/doi/abs/10.1177/00195561211025976"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-publication-link"
                            >

                                Read Publication

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </article>

                </div>



                {{-- =====================================================
                     PUBLICATION 06
                ====================================================== --}}

                <div
                    class="
                        col-xl-4
                        col-lg-4
                        col-md-6
                        col-12
                        mb-4
                        zfi-publication-column
                    "
                >

                    <article class="zfi-publication-card">


                        <div class="zfi-publication-image">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-2.jpg"
                                alt="Muslim-American nonprofits and COVID-19 research publication"
                                loading="lazy"
                            >


                            <span class="zfi-publication-year">
                                2021
                            </span>

                        </div>


                        <div class="zfi-publication-content">

                            <span class="zfi-publication-authors">
                                Noor, Z., Wasif, R., Siddiqui, S.,
                                & Khan, S. (2021)
                            </span>


                            <h3>
                                Racialized Minorities, Trust, and Crisis
                            </h3>


                            <p>
                                Muslim-American nonprofits, their
                                leadership, and government relations
                                during COVID-19. Nonprofit Management
                                and Leadership.
                            </p>


                            <a
                                href="https://onlinelibrary.wiley.com/doi/10.1002/nml.21486"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-publication-link"
                            >

                                Read Publication

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </article>

                </div>



                {{-- =====================================================
                     PUBLICATION 07
                ====================================================== --}}

                <div
                    class="
                        col-xl-4
                        col-lg-4
                        col-md-6
                        col-12
                        mb-4
                        zfi-publication-column
                    "
                >

                    <article class="zfi-publication-card">


                        <div class="zfi-publication-image">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-4.jpg"
                                alt="Ethnic organizations and immigrant engineers research publication"
                                loading="lazy"
                            >


                            <span class="zfi-publication-year">
                                2021
                            </span>

                        </div>


                        <div class="zfi-publication-content">

                            <span class="zfi-publication-authors">
                                Sabharwal, M., Varma, R., & Noor, Z. (2021)
                            </span>


                            <h3>
                                Ethnic Organizations and Adaptation
                            </h3>


                            <p>
                                A case study of Indian immigrant
                                engineers in the US. Perspectives on
                                Global Development and Technology,
                                20(4), 317–335.
                            </p>


                            <a
                                href="https://brill.com/view/journals/pgdt/20/4/article-p317_2.xml"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-publication-link"
                            >

                                Read Publication

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </article>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FINAL CTA
    ========================================================== --}}

    <section class="zfi-final-section">

        <div class="container">

            <div class="zfi-final-box">

                <div>

                    <span class="zfi-section-label">
                        Advance Knowledge
                    </span>


                    <h2>
                        Study Humanitarian Leadership at ZFI
                    </h2>


                    <p>
                        Explore academic programs that connect
                        rigorous scholarship, humanitarian research,
                        philanthropy, leadership, and real-world service.
                    </p>

                </div>


                <a
                    href="{{ url('/programs') }}"
                    class="zfi-button zfi-button-primary"
                >

                    Explore Our Programs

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