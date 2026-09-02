@include('layouts.home.head')

<title>Who We Are | Zakat Foundation Institute</title>

<style>
    /* =========================================================
       ZFI ABOUT / WHO WE ARE PAGE
       Theme Colors:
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
        --zfi-dark: #17222b;
        --zfi-muted: #66717c;
        --zfi-border: #e8edf1;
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
            linear-gradient(90deg,
                rgba(12, 74, 121, 0.571) 0%,
                rgba(12, 74, 121, 0.82) 48%,
                rgba(12, 74, 121, 0.40) 100%),
            url("{{ asset('templates/images/banners/aboutus.jpeg') }}");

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
        background: linear-gradient(90deg,
                var(--zfi-secondary),
                var(--zfi-primary),
                var(--zfi-accent));
    }

    .zfi-page-header .container {
        position: relative;
        z-index: 2;
    }

    .zfi-page-header-content {
        max-width: 760px;
    }

    .zfi-page-header h1 {
        color: var(--zfi-white);
        font-size: clamp(38px, 5vw, 58px);
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 16px;
    }

    .zfi-page-header p {
        max-width: 690px;
        margin: 0;

        color: rgba(255, 255, 255, 0.90);
        font-size: 17px;
        line-height: 1.7;
    }

    .zfi-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 10px;

        margin-bottom: 18px;
        padding: 8px 16px;

        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 30px;

        color: var(--zfi-white);
        background: rgba(255, 255, 255, 0.10);

        font-size: 13px;
        font-weight: 500;

        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .zfi-breadcrumb .separator {
        color: var(--zfi-secondary);
    }

    /* =========================================================
       GLOBAL SECTION STYLING
    ========================================================== */

    .zfi-section {
        padding: 90px 0;
    }

    .zfi-section-light {
        background: var(--zfi-light);
    }

    .zfi-section-white {
        background: var(--zfi-white);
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
        margin-bottom: 22px;

        color: var(--zfi-primary);

        font-size: clamp(30px, 4vw, 46px);
        font-weight: 700;
        line-height: 1.15;
    }

    .zfi-section-text {
        color: var(--zfi-muted);
        font-size: 16px;
        line-height: 1.9;
    }

    /* =========================================================
       ABOUT SECTION
    ========================================================== */

    .zfi-about-image-wrapper {
        position: relative;
        padding: 0 0 30px 30px;
    }

    .zfi-about-image-shape {
        position: absolute;

        left: 0;
        bottom: 0;

        width: 72%;
        height: 72%;

        border-radius: 24px;

        background: var(--zfi-secondary);
    }

    .zfi-about-image {
        position: relative;
        z-index: 2;

        width: 100%;
        height: 570px;

        display: block;
        object-fit: cover;

        border-radius: 22px;

        box-shadow: 0 20px 45px rgba(12, 74, 121, 0.14);
    }

    .zfi-founded-box {
        position: absolute;
        z-index: 4;

        right: -10px;
        bottom: 62px;

        width: 190px;
        padding: 24px;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 16px;
        border-left: 5px solid var(--zfi-secondary);

        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.16);
    }

    .zfi-founded-box span {
        display: block;

        margin-bottom: 7px;

        color: var(--zfi-secondary);

        font-size: 30px;
        font-weight: 700;
        line-height: 1;
    }

    .zfi-founded-box p {
        margin: 0;

        color: rgba(255, 255, 255, 0.90);

        font-size: 13px;
        line-height: 1.5;
    }

    /* =========================================================
       ACCREDITATION BOX
    ========================================================== */

    .zfi-accreditation-box {
        position: relative;

        margin-top: 27px;
        padding: 24px 25px;

        overflow: hidden;

        background: #f7faf8;

        border: 1px solid rgba(130, 178, 149, 0.35);
        border-left: 5px solid var(--zfi-secondary);
        border-radius: 14px;
    }

    .zfi-accreditation-icon {
        flex: 0 0 46px;

        width: 46px;
        height: 46px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-right: 18px;

        color: var(--zfi-white);
        background: var(--zfi-secondary);

        border-radius: 50%;

        font-size: 18px;
        font-weight: 700;
    }

    .zfi-accreditation-box h5 {
        color: var(--zfi-primary);
        font-weight: 700;
        margin-bottom: 7px;
    }

    .zfi-accreditation-box p {
        margin: 0;

        color: var(--zfi-muted);

        font-size: 14px;
        line-height: 1.7;
    }

    /* =========================================================
       PURPOSE CARDS
    ========================================================== */

    .zfi-purpose-card {
        position: relative;

        height: 100%;
        padding: 34px 30px;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 18px;

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }

    .zfi-purpose-card::before {
        content: "";

        position: absolute;
        left: 0;
        top: 0;

        width: 100%;
        height: 4px;

        background: var(--zfi-primary);
    }

    .zfi-purpose-card:hover {
        transform: translateY(-7px);

        border-color: rgba(130, 178, 149, 0.6);

        box-shadow: 0 20px 40px rgba(12, 74, 121, 0.10);
    }

    .zfi-purpose-icon {
        width: 58px;
        height: 58px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 22px;

        color: var(--zfi-primary);
        background: rgba(130, 178, 149, 0.14);

        border-radius: 14px;

        font-size: 23px;
    }

    .zfi-purpose-card h4 {
        margin-bottom: 15px;

        color: var(--zfi-primary);

        font-size: 20px;
        font-weight: 700;
    }

    .zfi-purpose-card p {
        margin: 0;

        color: var(--zfi-muted);

        font-size: 15px;
        line-height: 1.8;
    }

    /* =========================================================
       FELLOWSHIP SECTION
    ========================================================== */

    .zfi-feature-list {
        list-style: none;
        padding: 0;
        margin: 27px 0 0;
    }

    .zfi-feature-list li {
        position: relative;

        margin-bottom: 17px;
        padding-left: 38px;

        color: var(--zfi-muted);

        line-height: 1.7;
    }

    .zfi-feature-list li::before {
        content: "✓";

        position: absolute;
        left: 0;
        top: 0;

        width: 25px;
        height: 25px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-white);
        background: var(--zfi-secondary);

        border-radius: 50%;

        font-size: 12px;
        font-weight: 700;
    }

    /* =========================================================
       ACADEMIC PARTNERSHIP CARD
    ========================================================== */

    .zfi-partnership-card {
        height: 100%;

        padding: 40px 35px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 20px;

        box-shadow: 0 18px 40px rgba(12, 74, 121, 0.08);
    }

    .zfi-partnership-badge {
        display: inline-block;

        margin-bottom: 20px;
        padding: 8px 15px;

        color: var(--zfi-accent);
        background: rgba(156, 14, 37, 0.08);

        border-radius: 30px;

        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .zfi-partnership-card h3 {
        margin-bottom: 20px;

        color: var(--zfi-primary);

        font-size: 27px;
        font-weight: 700;
        line-height: 1.3;
    }

    .zfi-pathway-item {
        display: flex;
        gap: 18px;

        margin-top: 22px;
        padding-top: 22px;

        border-top: 1px solid var(--zfi-border);
    }

    .zfi-pathway-icon {
        flex: 0 0 45px;

        width: 45px;
        height: 45px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 12px;

        font-weight: 700;
    }

    .zfi-pathway-item h5 {
        margin-bottom: 6px;

        color: var(--zfi-primary);

        font-size: 17px;
        font-weight: 700;
    }

    .zfi-pathway-item p {
        margin: 0;

        color: var(--zfi-muted);

        font-size: 14px;
        line-height: 1.7;
    }

    /* =========================================================
       LEARNING EXPERIENCE
    ========================================================== */

    .zfi-learning-wrapper {
        position: relative;

        padding: 55px;

        overflow: hidden;

        background: var(--zfi-primary);

        border-radius: 24px;
    }

    .zfi-learning-wrapper::after {
        content: "";

        position: absolute;
        right: -100px;
        top: -100px;

        width: 300px;
        height: 300px;

        border-radius: 50%;

        background: rgba(130, 178, 149, 0.12);
    }

    .zfi-learning-content {
        position: relative;
        z-index: 2;
    }

    .zfi-learning-title {
        color: var(--zfi-white);

        font-size: clamp(30px, 4vw, 44px);
        font-weight: 700;
        line-height: 1.18;
    }

    .zfi-learning-description {
        color: rgba(255, 255, 255, 0.82);

        font-size: 16px;
        line-height: 1.8;
    }

    .zfi-learning-card {
        height: 100%;
        padding: 24px;

        background: rgba(255, 255, 255, 0.08);

        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 16px;

        transition: 0.3s ease;
    }

    .zfi-learning-card:hover {
        background: rgba(255, 255, 255, 0.13);
        transform: translateY(-4px);
    }

    .zfi-learning-card h5 {
        color: var(--zfi-secondary);
        font-weight: 700;
        margin-bottom: 9px;
    }

    .zfi-learning-card p {
        margin: 0;

        color: rgba(255, 255, 255, 0.78);

        font-size: 14px;
        line-height: 1.65;
    }

    /* =========================================================
       FACT CARDS
    ========================================================== */

    .zfi-fact-card {
        height: 100%;

        padding: 30px 20px;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 16px;

        transition: 0.3s ease;
    }

    .zfi-fact-card:hover {
        transform: translateY(-5px);

        border-color: var(--zfi-secondary);

        box-shadow: 0 15px 35px rgba(12, 74, 121, 0.08);
    }

    .zfi-fact-value {
        display: block;

        margin-bottom: 10px;

        color: var(--zfi-accent);

        font-size: 31px;
        font-weight: 700;
    }

    .zfi-fact-card strong {
        display: block;

        margin-bottom: 8px;

        color: var(--zfi-primary);
    }

    .zfi-fact-card small {
        color: var(--zfi-muted);
        line-height: 1.6;
    }

    /* =========================================================
       FINAL STATEMENT
    ========================================================== */

    .zfi-final-box {
        position: relative;

        padding: 60px 45px;

        overflow: hidden;

        text-align: center;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 22px;

        box-shadow: 0 18px 45px rgba(12, 74, 121, 0.07);
    }

    .zfi-final-box::before {
        content: "";

        position: absolute;
        left: 50%;
        top: 0;

        width: 90px;
        height: 4px;

        transform: translateX(-50%);

        background: var(--zfi-accent);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 991px) {

        .zfi-section {
            padding: 70px 0;
        }

        .zfi-about-image-wrapper {
            margin-bottom: 55px;
        }

        .zfi-about-image {
            height: 500px;
        }

        .zfi-founded-box {
            right: 5px;
        }

        .zfi-learning-wrapper {
            padding: 40px 30px;
        }
    }

    @media (max-width: 767px) {

        .zfi-page-header {
            height: 350px;
            min-height: 350px;
        }

        .zfi-page-header h1 {
            font-size: 40px;
        }

        .zfi-page-header p {
            font-size: 15px;
        }

        .zfi-about-image-wrapper {
            padding: 0;
        }

        .zfi-about-image-shape {
            display: none;
        }

        .zfi-about-image {
            height: 440px;
        }

        .zfi-founded-box {
            position: relative;

            right: auto;
            bottom: auto;

            width: calc(100% - 40px);

            margin: -45px auto 0;
        }
    }

    @media (max-width: 575px) {

        .zfi-page-header {
            height: 350px;
            min-height: 350px;
        }

        .zfi-page-header h1 {
            font-size: 36px;
        }

        .zfi-section {
            padding: 60px 0;
        }

        .zfi-section-title {
            font-size: 30px;
        }

        .zfi-about-image {
            height: 390px;
        }

        .zfi-learning-wrapper {
            padding: 35px 22px;
            border-radius: 18px;
        }

        .zfi-partnership-card {
            padding: 30px 22px;
        }

        .zfi-final-box {
            padding: 45px 22px;
        }
    }
</style>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')


    {{-- =========================================================
     PAGE HEADER
========================================================= --}}

    <section class="zfi-page-header">

        <div class="container">

            <div class="zfi-page-header-content">

                <div class="zfi-breadcrumb">

                    <span>Home</span>

                    <span class="separator">/</span>

                    <strong>Who We Are</strong>

                </div>

                <h1>
                    Who We Are
                </h1>

                <p>
                    Advancing Muslim philanthropy and humanitarian leadership
                    through specialized education, professional development,
                    research, and meaningful collaboration.
                </p>

            </div>

        </div>

    </section>


    {{-- =========================================================
     ABOUT ZFI
========================================================= --}}

    <section class="zfi-section zfi-section-white">

        <div class="container">

            <div class="row align-items-center">

                {{-- IMAGE --}}
                <div class="col-lg-6">

                    <div class="zfi-about-image-wrapper">

                        <div class="zfi-about-image-shape"></div>

                        <img src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Through-education-leadership-development-and-collaboration-Zakat-Foundation-Institute-is-help-819x1024.jpg"
                            alt="About Zakat Foundation Institute" class="zfi-about-image">

                        <div class="zfi-founded-box">

                            <span>2020</span>

                            <p>
                                Founded to advance professional education
                                within Muslim philanthropy.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- CONTENT --}}
                <div class="col-lg-6 pl-lg-5">



                    <h2 class="zfi-section-title">
                        About Zakat Foundation Institute
                    </h2>

                    <p class="zfi-section-text">
                        Zakat Foundation Institute is dedicated to transforming
                        the landscape of the social good sector through specialized
                        education, professional development, and empowerment.
                    </p>

                    <p class="zfi-section-text">
                        Founded by the
                        <strong style="color: #0C4A79;">
                            Zakat Foundation of America in 2020
                        </strong>,
                        ZFI provides a distinctive and hands-on educational
                        experience for professionals committed to serving Muslim
                        charitable, humanitarian, and development organizations.
                    </p>

                    <p class="zfi-section-text">
                        Through education, leadership development, and collaboration,
                        ZFI helps professionals develop the knowledge and practical
                        capabilities required to strengthen charitable institutions
                        and respond effectively to increasingly complex humanitarian
                        challenges.
                    </p>


                    <div class="zfi-accreditation-box">

                        <div class="d-flex align-items-start">

                            <div class="zfi-accreditation-icon">
                                ✓
                            </div>

                            <div>

                                <h5>
                                    Accredited Education
                                </h5>

                                <p>
                                    ZFI is accredited by the Indiana Board for
                                    Proprietary Education, reflecting our commitment
                                    to academic quality and excellence across our
                                    specialized programs.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
     OUR PURPOSE
========================================================= --}}

    <section class="zfi-section zfi-section-light">

        <div class="container">

            <div class="row">

                <div class="col-lg-8 mx-auto text-center mb-5">



                    <h2 class="zfi-section-title">
                        Building Stronger Leaders for a Stronger Humanitarian Sector
                    </h2>

                    <p class="zfi-section-text mb-0">
                        ZFI connects academic excellence with practical experience,
                        helping professionals develop the knowledge, perspective,
                        and leadership capabilities needed to create meaningful
                        and sustainable impact.
                    </p>

                </div>

            </div>


            <div class="row">

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="zfi-purpose-card">

                        <div class="zfi-purpose-icon">
                            <i class="fa fa-graduation-cap"></i>
                        </div>

                        <h4>
                            Specialized Education
                        </h4>

                        <p>
                            Providing advanced learning in humanitarian,
                            development, philanthropy, and charitable-sector
                            leadership for professionals committed to social good.
                        </p>

                    </div>

                </div>


                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="zfi-purpose-card">

                        <div class="zfi-purpose-icon">
                            <i class="fa fa-users"></i>
                        </div>

                        <h4>
                            Leadership Development
                        </h4>

                        <p>
                            Strengthening strategic thinking, organizational
                            leadership, professional competence, and institutional
                            capacity among emerging and established leaders.
                        </p>

                    </div>

                </div>


                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="zfi-purpose-card">

                        <div class="zfi-purpose-icon">
                            <i class="fa fa-globe"></i>
                        </div>

                        <h4>
                            Global Impact
                        </h4>

                        <p>
                            Preparing professionals and institutions to respond
                            more effectively to humanitarian challenges and create
                            positive impact across communities worldwide.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
     FELLOWSHIP & ACADEMIC PARTNERSHIP
========================================================= --}}

    <section class="zfi-section zfi-section-white">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6 mb-5 mb-lg-0">

                    <span class="zfi-section-label">
                        Graduate Fellowships
                    </span>

                    <h2 class="zfi-section-title">
                        Developing the Next Generation of Philanthropic Leaders
                    </h2>

                    <p class="zfi-section-text">
                        ZFI awards a number of graduate fellowships annually,
                        fully funded by the Zakat Foundation of America, to
                        professionals who have demonstrated a strong commitment
                        to established Muslim charitable organizations.
                    </p>

                    <p class="zfi-section-text">
                        These fellowships combine academic learning with professional
                        development, helping participants strengthen their capacity
                        to lead organizations and communities with knowledge,
                        integrity, and purpose.
                    </p>


                    <ul class="zfi-feature-list">

                        <li>
                            Fully funded graduate fellowship opportunities.
                        </li>

                        <li>
                            Professionally focused academic coursework.
                        </li>

                        <li>
                            Practical learning connected with humanitarian work.
                        </li>

                        <li>
                            Opportunities for continued graduate education.
                        </li>

                    </ul>

                </div>


                <div class="col-lg-5 offset-lg-1">

                    <div class="zfi-partnership-card">

                        <span class="zfi-partnership-badge">
                            Academic Partnership
                        </span>

                        <h3>
                            Indiana University Lilly Family School of Philanthropy
                        </h3>

                        <p class="zfi-section-text">
                            ZFI partners with the Indiana University Lilly Family
                            School of Philanthropy to provide specialized coursework
                            and academic opportunities for professionals dedicated
                            to serving the Muslim charitable sector.
                        </p>


                        <div class="zfi-pathway-item">

                            <div class="zfi-pathway-icon">
                                01
                            </div>

                            <div>

                                <h5>
                                    Specialized Coursework
                                </h5>

                                <p>
                                    Professionally focused education in philanthropy,
                                    humanitarian service, and institutional development.
                                </p>

                            </div>

                        </div>


                        <div class="zfi-pathway-item">

                            <div class="zfi-pathway-icon">
                                02
                            </div>

                            <div>

                                <h5>
                                    Graduate Pathway
                                </h5>

                                <p>
                                    Successful fellowship participants may have
                                    opportunities to continue advanced graduate
                                    study in philanthropic studies.
                                </p>

                            </div>

                        </div>


                        <div class="zfi-pathway-item">

                            <div class="zfi-pathway-icon">
                                03
                            </div>

                            <div>

                                <h5>
                                    Academic Excellence
                                </h5>

                                <p>
                                    Learning connected with one of the world's
                                    leading academic institutions dedicated to
                                    philanthropy.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
     LEARNING EXPERIENCE
========================================================= --}}

    <section class="zfi-section zfi-section-light">

        <div class="container">

            <div class="zfi-learning-wrapper">

                <div class="zfi-learning-content">

                    <div class="row align-items-center">

                        <div class="col-lg-5 mb-5 mb-lg-0">

                            <span class="zfi-section-label" style="color: #82B295;">
                                The ZFI Experience
                            </span>

                            <h2 class="zfi-learning-title mb-4">
                                Flexible Learning.
                                Practical Experience.
                                Global Perspective.
                            </h2>

                            <p class="zfi-learning-description mb-0">
                                Since welcoming its first cohort in Fall 2020,
                                ZFI has brought together fellows from the United
                                States and abroad. Coursework is primarily delivered
                                online, complemented by selected in-person seminars
                                and practical internship experiences.
                            </p>

                        </div>


                        <div class="col-lg-6 offset-lg-1">

                            <div class="row">

                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            Online Learning
                                        </h5>

                                        <p>
                                            Accessible academic delivery designed
                                            around the needs of working professionals.
                                        </p>

                                    </div>

                                </div>


                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            In-Person Seminars
                                        </h5>

                                        <p>
                                            Selected opportunities for direct
                                            academic engagement and collaboration.
                                        </p>

                                    </div>

                                </div>


                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            Practical Internships
                                        </h5>

                                        <p>
                                            Professional experiences connecting
                                            academic learning with practical work.
                                        </p>

                                    </div>

                                </div>


                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            Global Community
                                        </h5>

                                        <p>
                                            Bringing together professionals and
                                            fellows from diverse communities
                                            around the world.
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


    {{-- =========================================================
     AT A GLANCE
========================================================= --}}

    <section class="zfi-section zfi-section-white">

        <div class="container">

            <div class="row">

                <div class="col-lg-8 mx-auto text-center mb-5">

                    <span class="zfi-section-label">
                        ZFI At a Glance
                    </span>

                    <h2 class="zfi-section-title">
                        Education Designed for Meaningful Impact
                    </h2>

                    <p class="zfi-section-text">
                        Our academic approach combines professional education,
                        global perspectives, practical learning, and a strong
                        commitment to advancing Muslim charitable leadership.
                    </p>

                </div>

            </div>


            <div class="row">

                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value">
                            2020
                        </span>

                        <strong>
                            Founded
                        </strong>

                        <small>
                            Established by Zakat Foundation of America
                        </small>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value" style="color: #82B295;">
                            ✓
                        </span>

                        <strong>
                            Accredited
                        </strong>

                        <small>
                            Indiana Board for Proprietary Education
                        </small>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value">
                            Global
                        </span>

                        <strong>
                            Learning Community
                        </strong>

                        <small>
                            Fellows from the United States and abroad
                        </small>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value" style="color: #82B295;">
                            Async
                        </span>

                        <strong>
                            Learning Model
                        </strong>

                        <small>
                            Online learning, seminars, and practical experience
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
     FINAL COMMITMENT
========================================================= --}}

    <section class="zfi-section zfi-section-light">

        <div class="container">

            <div class="row">

                <div class="col-lg-10 mx-auto">

                    <div class="zfi-final-box">

                        <span class="zfi-section-label">
                            Our Commitment
                        </span>

                        <h2 class="zfi-section-title">
                            Where Education Meets Purpose
                        </h2>

                        <p class="zfi-section-text mx-auto mb-4" style="max-width: 850px;">
                            Zakat Foundation Institute prepares thoughtful,
                            capable, and professionally trained leaders who can
                            strengthen Muslim charitable organizations and contribute
                            meaningfully to the global humanitarian sector.
                        </p>

                        <p class="zfi-section-text mx-auto mb-0" style="max-width: 850px;">
                            Through education, professional development,
                            collaboration, and applied learning, ZFI is helping
                            build stronger institutions and professionals equipped
                            to serve communities with knowledge, integrity,
                            and lasting impact.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')

</body>
