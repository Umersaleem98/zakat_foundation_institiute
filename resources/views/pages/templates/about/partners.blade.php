@include('layouts.home.head')

<title>Our Partners | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI PARTNERS PAGE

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
            url("{{ asset('templates/images/banners/about-banner.jpg') }}");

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
       COMMON SECTION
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
        max-width: 800px;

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
       PARTNERS INTRO
    ========================================================== */

    .zfi-partners-intro {
        padding: 85px 0 60px;

        background: var(--zfi-white);
    }


    .zfi-partners-intro-content {
        max-width: 850px;

        margin: 0 auto;

        text-align: center;
    }


    .zfi-partners-intro-content p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 16px;
        line-height: 1.9;
    }


    /* =========================================================
       PRIME SPONSOR SECTION
    ========================================================== */

    .zfi-prime-section {
        padding: 25px 0 90px;

        background: var(--zfi-white);
    }


    .zfi-prime-card {
        position: relative;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 24px;

        box-shadow: 0 20px 50px rgba(12, 74, 121, 0.09);
    }


    /* =========================================================
       PRIME SPONSOR LOGO
    ========================================================== */

    .zfi-prime-logo {
        position: relative;

        width: 100%;
        min-height: 470px;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 50px;

        background: var(--zfi-white);

        border-right: 1px solid var(--zfi-border);
    }


    .zfi-prime-logo img {
        width: 100%;
        max-width: 320px;
        max-height: 210px;

        object-fit: contain;

        transition: transform 0.4s ease;
    }


    .zfi-prime-card:hover .zfi-prime-logo img {
        transform: scale(1.035);
    }


    .zfi-prime-badge {
        position: absolute;

        left: 25px;
        bottom: 25px;

        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 9px 15px;

        color: var(--zfi-white);
        background: var(--zfi-accent);

        border-radius: 30px;

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    .zfi-prime-badge i {
        color: var(--zfi-white);
    }


    /* =========================================================
       PRIME SPONSOR CONTENT
    ========================================================== */

    .zfi-prime-content {
        height: 100%;

        display: flex;
        flex-direction: column;
        justify-content: center;

        padding: 50px 45px;
    }


    .zfi-partner-type {
        display: inline-block;

        margin-bottom: 10px;

        color: var(--zfi-accent);

        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }


    .zfi-prime-content h2 {
        margin: 0 0 18px;

        color: var(--zfi-primary);

        font-size: clamp(30px, 4vw, 42px);
        font-weight: 700;
        line-height: 1.2;
    }


    .zfi-prime-lead {
        margin-bottom: 18px;
        padding-left: 17px;

        color: var(--zfi-dark);

        border-left: 4px solid var(--zfi-secondary);

        font-size: 16px;
        font-weight: 500;
        line-height: 1.7;
    }


    .zfi-prime-description {
        margin-bottom: 0;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.85;
    }


    /* =========================================================
       PARTNER STORY / DETAILS
    ========================================================== */

    .zfi-partner-story {
        width: 100%;

        margin-top: 22px;
        padding-top: 17px;

        border-top: 1px solid var(--zfi-border);
    }


    .zfi-partner-story summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;

        color: var(--zfi-primary);

        font-size: 12px;
        font-weight: 700;

        cursor: pointer;
        list-style: none;
    }


    .zfi-partner-story summary::-webkit-details-marker {
        display: none;
    }


    .zfi-partner-story summary i {
        color: var(--zfi-secondary);

        font-size: 11px;

        transition: transform 0.3s ease;
    }


    .zfi-partner-story[open] summary i {
        transform: rotate(180deg);
    }


    .zfi-partner-story-content {
        padding-top: 18px;
    }


    .zfi-partner-story-content p {
        margin-bottom: 12px;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;
    }


    /* =========================================================
       WEBSITE BUTTON
    ========================================================== */

    .zfi-website-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;

        width: fit-content;

        margin-top: 23px;
        padding: 11px 18px;

        color: var(--zfi-white) !important;
        background: var(--zfi-primary);

        border-radius: 8px;

        font-size: 11px;
        font-weight: 700;

        text-decoration: none !important;

        transition:
            background-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-website-button:hover {
        color: var(--zfi-white) !important;
        background: var(--zfi-accent);

        transform: translateY(-3px);
    }


    /* =========================================================
       PARTNER GRID
       DESKTOP = 3
       TABLET  = 2
       MOBILE  = 1
    ========================================================== */

    .zfi-partner-grid .row {
        align-items: stretch;
    }


    .zfi-partner-column {
        display: flex;
    }


    /* =========================================================
       PARTNER CARD
    ========================================================== */

    .zfi-partner-card {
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


    .zfi-partner-card:hover {
        transform: translateY(-7px);

        border-color: rgba(130, 178, 149, 0.70);

        box-shadow: 0 20px 42px rgba(12, 74, 121, 0.12);
    }


    /* =========================================================
       PARTNER LOGO AREA
    ========================================================== */

    .zfi-partner-logo {
        position: relative;

        width: 100%;
        height: 200px;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 30px;

        background: var(--zfi-white);

        border-bottom: 1px solid var(--zfi-border);
    }


    .zfi-partner-logo::after {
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


    .zfi-partner-logo img {
        width: auto;
        max-width: 100%;
        max-height: 125px;

        object-fit: contain;

        transition: transform 0.4s ease;
    }


    .zfi-partner-card:hover .zfi-partner-logo img {
        transform: scale(1.04);
    }


    /* =========================================================
       PARTNER CONTENT
    ========================================================== */

    .zfi-partner-content {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 27px 24px;
    }


    .zfi-card-partner-type {
        display: block;

        margin-bottom: 8px;

        color: var(--zfi-accent);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        line-height: 1.5;
        text-transform: uppercase;
    }


    .zfi-partner-content h3 {
        margin: 0 0 13px;

        color: var(--zfi-primary);

        font-size: 20px;
        font-weight: 700;
        line-height: 1.4;
    }


    .zfi-partner-description {
        margin: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.75;
    }


    .zfi-partner-card .zfi-partner-story {
        margin-top: 20px;
    }


    .zfi-partner-card .zfi-website-button {
        margin-top: auto;
        padding-top: 18px;

        color: var(--zfi-primary) !important;
        background: transparent;

        border-radius: 0;

        font-size: 11px;
    }


    .zfi-partner-card .zfi-website-button:hover {
        color: var(--zfi-accent) !important;
        background: transparent;

        transform: translateX(4px);
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1199.98px) {

        .zfi-prime-logo {
            min-height: 450px;
            padding: 40px;
        }


        .zfi-prime-content {
            padding: 42px 35px;
        }


        .zfi-partner-logo {
            height: 185px;
        }


        .zfi-partner-content {
            padding: 24px 21px;
        }


        .zfi-partner-content h3 {
            font-size: 18px;
        }

    }


    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-partners-intro {
            padding: 70px 0 50px;
        }


        .zfi-prime-section {
            padding-bottom: 70px;
        }


        .zfi-prime-logo {
            min-height: 400px;

            border-right: 0;
            border-bottom: 1px solid var(--zfi-border);
        }


        .zfi-partner-logo {
            height: 200px;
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


        .zfi-partners-intro {
            padding: 60px 0 45px;
        }


        .zfi-section-heading {
            margin-bottom: 35px;
        }


        .zfi-prime-logo {
            min-height: 300px;
        }


        .zfi-prime-content {
            padding: 32px 25px;
        }


        .zfi-partner-logo {
            height: 210px;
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


        .zfi-prime-card,
        .zfi-partner-card {
            border-radius: 14px;
        }


        .zfi-prime-logo {
            min-height: 260px;
            padding: 35px 25px;
        }


        .zfi-prime-logo img {
            max-width: 260px;
            max-height: 160px;
        }


        .zfi-prime-badge {
            left: 18px;
            bottom: 18px;

            font-size: 8px;
        }


        .zfi-prime-content {
            padding: 28px 22px;
        }


        .zfi-partner-logo {
            height: 190px;
        }


        .zfi-partner-content {
            padding: 24px 20px;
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
        aria-labelledby="partners-page-title"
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
                        Our Partners
                    </strong>

                </nav>



                {{-- PAGE TITLE --}}

                <h1 id="partners-page-title">
                    Our Partners
                </h1>


                <p>
                    Building meaningful partnerships that strengthen
                    education, expand opportunity, and advance professional
                    leadership across the Muslim charitable and humanitarian
                    sectors.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PARTNERS INTRODUCTION
    ========================================================== --}}

    <section class="zfi-partners-intro">

        <div class="container">

            <div class="zfi-partners-intro-content">

                <span class="zfi-section-label">
                    Strategic Collaboration
                </span>


                <h2 class="zfi-section-title">
                    Partnerships That Expand Opportunity
                </h2>


                <p>
                    Zakat Foundation Institute works with respected
                    philanthropic, academic, and development organizations
                    that share our commitment to education and meaningful
                    social impact. Through these partnerships, ZFI supports
                    graduate fellowships, advanced education, professional
                    development, and sustainable opportunities for leaders
                    serving Muslim charities and the wider humanitarian sector.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PRIME FUNDING SPONSOR
    ========================================================== --}}

    <section class="zfi-prime-section">

        <div class="container">

            <article class="zfi-prime-card">

                <div class="row no-gutters align-items-stretch">


                    {{-- =========================================
                         SPONSOR LOGO
                    ========================================== --}}

                    <div class="col-lg-5">

                        <div class="zfi-prime-logo">

                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/al_opt_content/IMAGE/www.zfinstitutes.com/wp-content/uploads/2023/07/zfi_usa.jpg.bv.webp"
                                alt="Zakat Foundation of America"
                            >


                            <span class="zfi-prime-badge">

                                <i
                                    class="fa fa-star"
                                    aria-hidden="true"
                                ></i>

                                Prime Funding Sponsor

                            </span>

                        </div>

                    </div>



                    {{-- =========================================
                         SPONSOR CONTENT
                    ========================================== --}}

                    <div class="col-lg-7">

                        <div class="zfi-prime-content">

                            <span class="zfi-partner-type">
                                Funding Sponsor
                            </span>


                            <h2>
                                Zakat Foundation of America
                            </h2>


                            <div class="zfi-prime-lead">
                                One of North America's leading Muslim
                                nonprofit organizations and the founding
                                sponsor of Zakat Foundation Institute.
                            </div>


                            <p class="zfi-prime-description">
                                Zakat Foundation of America generously supports
                                ZFI's annual Graduate Fellowships and provides
                                opportunities for eligible professionals to
                                pursue advanced education, including the MS in
                                Philanthropic Studies at the Indiana University
                                Lilly Family School of Philanthropy.
                            </p>



                            {{-- FULL STORY --}}

                            <details class="zfi-partner-story">

                                <summary>

                                    <span>
                                        Read Full Partner Story
                                    </span>

                                    <i
                                        class="fa fa-chevron-down"
                                        aria-hidden="true"
                                    ></i>

                                </summary>


                                <div class="zfi-partner-story-content">

                                    <p>
                                        Founded in the United States in 2001
                                        by Halil Demir, Zakat Foundation is
                                        inspired by the Muslim charitable
                                        practices of zakat and sadaqah, along
                                        with Islam's principles of stewardship
                                        and service to humanity.
                                    </p>


                                    <p>
                                        The organization provides humanitarian
                                        assistance that addresses urgent needs
                                        while also supporting long-term
                                        development initiatives designed to
                                        strengthen individuals and communities.
                                    </p>


                                    <p>
                                        Guided by peace, dignity, and social
                                        justice, its programs include refugee
                                        support, education, mental health
                                        services, disaster assistance, food
                                        assistance, and humanitarian programs
                                        in the United States and internationally.
                                    </p>

                                </div>

                            </details>



                            {{-- WEBSITE --}}

                            <a
                                href="https://www.zakat.org/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-website-button"
                            >

                                Visit Website

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </div>

                </div>

            </article>

        </div>

    </section>



    {{-- =========================================================
         PARTNER NETWORK
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="partner-network"
    >

        <div class="container">


            {{-- SECTION HEADING --}}

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Our Collaborative Network
                </span>


                <h2 class="zfi-section-title">
                    Education & Development Partners
                </h2>


                <p class="zfi-section-description">
                    Meet the organizations working alongside ZFI to expand
                    academic opportunity, strengthen professional development,
                    support sustainable education, and advance meaningful
                    social impact.
                </p>

            </div>



            {{-- =================================================
                 PARTNER GRID
            ================================================== --}}

            <div class="zfi-partner-grid">

                <div class="row">


                    {{-- =====================================================
                         PARTNER 01
                         INDIANA UNIVERSITY
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-partner-column
                        "
                    >

                        <article class="zfi-partner-card">


                            {{-- LOGO --}}

                            <div class="zfi-partner-logo">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/al_opt_content/IMAGE/www.zfinstitutes.com/wp-content/uploads/2023/07/lilly_family.jpg.bv.webp"
                                    alt="Indiana University Lilly Family School of Philanthropy"
                                    loading="lazy"
                                >

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-partner-content">

                                <span class="zfi-card-partner-type">
                                    Educational Partner
                                </span>


                                <h3>
                                    Indiana University Lilly Family School
                                    of Philanthropy
                                </h3>


                                <p class="zfi-partner-description">
                                    The world's first school dedicated solely
                                    to the study and teaching of philanthropy,
                                    providing an important academic pathway
                                    for ZFI fellows.
                                </p>



                                {{-- STORY --}}

                                <details class="zfi-partner-story">

                                    <summary>

                                        <span>
                                            Read Full Story
                                        </span>

                                        <i
                                            class="fa fa-chevron-down"
                                            aria-hidden="true"
                                        ></i>

                                    </summary>


                                    <div class="zfi-partner-story-content">

                                        <p>
                                            After successfully completing the
                                            ZFI Graduate Fellowship, eligible
                                            students may continue their
                                            education through the flagship MS
                                            in Philanthropic Studies offered
                                            by the Lilly Family School.
                                        </p>


                                        <p>
                                            Established in 2012 and inaugurated
                                            in 2013, the school builds on the
                                            legacy of Indiana University's
                                            Center on Philanthropy, founded
                                            in 1987.
                                        </p>


                                        <p>
                                            Indiana University helped establish
                                            philanthropic studies as an academic
                                            field and developed bachelor's,
                                            master's, and doctoral programs
                                            dedicated to philanthropy.
                                        </p>


                                        <p>
                                            Today, the Lilly Family School
                                            plays a leading role in advancing
                                            philanthropy through education,
                                            research, and professional service
                                            around the world.
                                        </p>

                                    </div>

                                </details>



                                {{-- WEBSITE --}}

                                <a
                                    href="https://philanthropy.iupui.edu/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="zfi-website-button"
                                >

                                    Visit Website

                                    <i
                                        class="fa fa-arrow-right"
                                        aria-hidden="true"
                                    ></i>

                                </a>

                            </div>

                        </article>

                    </div>



                    {{-- =====================================================
                         PARTNER 02
                         NAMA FOUNDATION
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-partner-column
                        "
                    >

                        <article class="zfi-partner-card">


                            {{-- LOGO --}}

                            <div class="zfi-partner-logo">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo-2.png"
                                    alt="NAMA Foundation"
                                    loading="lazy"
                                >

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-partner-content">

                                <span class="zfi-card-partner-type">
                                    Funding Sponsor
                                </span>


                                <h3>
                                    NAMA Foundation
                                </h3>


                                <p class="zfi-partner-description">
                                    An international grant provider supporting
                                    sustainable development, education,
                                    civil-society capacity building, youth
                                    development, and volunteerism.
                                </p>



                                {{-- STORY --}}

                                <details class="zfi-partner-story">

                                    <summary>

                                        <span>
                                            Read Full Story
                                        </span>

                                        <i
                                            class="fa fa-chevron-down"
                                            aria-hidden="true"
                                        ></i>

                                    </summary>


                                    <div class="zfi-partner-story-content">

                                        <p>
                                            NAMA Foundation is a nonprofit
                                            company limited by guarantee,
                                            registered in Malaysia in 2004.
                                            It works to advance sustainable
                                            development through education and
                                            capacity building within civil society.
                                        </p>


                                        <p>
                                            Through strategic programs across
                                            multiple countries, NAMA supports
                                            communities and organizations in
                                            developing sustainable solutions
                                            that improve long-term well-being.
                                        </p>

                                    </div>

                                </details>



                                {{-- WEBSITE --}}

                                <a
                                    href="https://namafoundation.org/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="zfi-website-button"
                                >

                                    Visit Website

                                    <i
                                        class="fa fa-arrow-right"
                                        aria-hidden="true"
                                    ></i>

                                </a>

                            </div>

                        </article>

                    </div>



                    {{-- =====================================================
                         PARTNER 03
                         AFRICA EDUCATION & DEVELOPMENT TRUST
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-partner-column
                        "
                    >

                        <article class="zfi-partner-card">


                            {{-- LOGO --}}

                            <div class="zfi-partner-logo">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo.png"
                                    alt="Africa Education and Development Trust"
                                    loading="lazy"
                                >

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-partner-content">

                                <span class="zfi-card-partner-type">
                                    Educational Partner
                                </span>


                                <h3>
                                    Africa Education & Development Trust
                                </h3>


                                <p class="zfi-partner-description">
                                    A Kenyan nonprofit supporting communities
                                    through innovative and sustainable
                                    education-financing solutions.
                                </p>



                                {{-- STORY --}}

                                <details class="zfi-partner-story">

                                    <summary>

                                        <span>
                                            Read Full Story
                                        </span>

                                        <i
                                            class="fa fa-chevron-down"
                                            aria-hidden="true"
                                        ></i>

                                    </summary>


                                    <div class="zfi-partner-story-content">

                                        <p>
                                            The Africa Education and Development
                                            Trust is registered under Kenya's
                                            Trustees (Perpetual Succession) Act
                                            and provides sustainable education
                                            financing for postgraduate,
                                            undergraduate, and diploma students.
                                        </p>


                                        <p>
                                            Its interest-free study-loan model
                                            operates as a revolving fund,
                                            allowing resources to support
                                            current students while benefiting
                                            future generations.
                                        </p>


                                        <p>
                                            The organization has supported
                                            thousands of beneficiaries across
                                            different levels of education,
                                            demonstrating the potential of
                                            sustainable education financing
                                            to create lasting opportunity.
                                        </p>

                                    </div>

                                </details>



                                {{-- WEBSITE --}}

                                <a
                                    href="https://www.elimishatrust.or.ke/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="zfi-website-button"
                                >

                                    Visit Website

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

        </div>

    </section>

</main>


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

</body>
</html>