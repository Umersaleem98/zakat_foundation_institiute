@include('layouts.home.head')

<title>Who We Are | Zakat Foundation Institute</title>

<style>
    /* =========================================================
       ZFI ABOUT / WHO WE ARE PAGE
    ========================================================== */

    :root {
        --zfi-primary: #0C4A79;
        --zfi-secondary: #82B295;
        --zfi-accent: #9C0E25;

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

        display: flex;
        align-items: center;

        width: 100%;
        height: 350px;
        min-height: 350px;

        overflow: hidden;

        background-image:
            linear-gradient(90deg,
                rgba(12, 74, 121, 0.72) 0%,
                rgba(12, 74, 121, 0.82) 48%,
                rgba(12, 74, 121, 0.40) 100%),
            url("{{ asset('templates/images/banners/aboutus.jpeg') }}");

        background-position: right center;
        background-size: cover;
        background-repeat: no-repeat;
    }


    .zfi-page-header::after {
        position: absolute;

        right: 0;
        bottom: 0;
        left: 0;

        height: 5px;

        background:
            linear-gradient(90deg,
                var(--zfi-secondary),
                var(--zfi-primary),
                var(--zfi-accent));

        content: "";
    }


    .zfi-page-header .container {
        position: relative;
        z-index: 2;
    }


    .zfi-page-header-content {
        max-width: 760px;
    }


    .zfi-page-header h1 {
        margin-bottom: 16px;

        color: var(--zfi-white);

        font-size: clamp(38px, 5vw, 58px);
        font-weight: 700;
        line-height: 1.1;
    }


    .zfi-page-header p {
        max-width: 690px;

        margin: 0;

        color: rgba(255, 255, 255, 0.90);

        font-size: 17px;
        line-height: 1.7;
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

        border:
            1px solid rgba(255, 255, 255, 0.25);

        border-radius: 30px;

        color: var(--zfi-white);

        background:
            rgba(255, 255, 255, 0.10);

        font-size: 13px;
        font-weight: 500;

        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }


    .zfi-breadcrumb .separator {
        color: var(--zfi-secondary);
    }


    /* =========================================================
       GLOBAL SECTIONS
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
        display: inline-flex;
        align-items: center;

        gap: 10px;

        margin-bottom: 14px;

        color: var(--zfi-secondary);

        font-size: 12px;
        font-weight: 700;

        letter-spacing: 1.4px;

        text-transform: uppercase;
    }


    .zfi-section-label::before {
        width: 28px;
        height: 2px;

        background: var(--zfi-secondary);

        content: "";
    }


    .zfi-section-title {
        margin-bottom: 22px;

        color: var(--zfi-primary);

        font-size:
            clamp(30px,
                4vw,
                46px);

        font-weight: 700;

        line-height: 1.15;
    }


    .zfi-section-text {
        color: var(--zfi-muted);

        font-size: 16px;

        line-height: 1.9;
    }


    /* =========================================================
       ABOUT
    ========================================================== */

    .zfi-about-image-wrapper {
        position: relative;

        padding:
            0 0 30px 30px;
    }


    .zfi-about-image-shape {
        position: absolute;

        left: 0;
        bottom: 0;

        width: 72%;
        height: 72%;

        border-radius: 24px;

        background:
            var(--zfi-secondary);
    }


    .zfi-about-image {
        position: relative;
        z-index: 2;

        display: block;

        width: 100%;
        height: 570px;

        object-fit: cover;

        border-radius: 22px;

        box-shadow:
            0 20px 45px rgba(12, 74, 121, 0.14);
    }


    /* =========================================================
       FOUNDED BOX
    ========================================================== */

    .zfi-founded-box {
        position: absolute;

        right: -10px;
        bottom: 62px;

        z-index: 4;

        width: 190px;

        padding: 24px;

        color: var(--zfi-white);

        background:
            var(--zfi-primary);

        border-left:
            5px solid var(--zfi-secondary);

        border-radius: 16px;

        box-shadow:
            0 15px 35px rgba(0, 0, 0, 0.16);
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

        color:
            rgba(255, 255, 255, 0.90);

        font-size: 13px;

        line-height: 1.5;
    }


    /* =========================================================
       ACCREDITATION
    ========================================================== */

    .zfi-accreditation-box {
        position: relative;

        margin-top: 27px;

        padding:
            24px 25px;

        overflow: hidden;

        background: #f7faf8;

        border:
            1px solid rgba(130, 178, 149, 0.35);

        border-left:
            5px solid var(--zfi-secondary);

        border-radius: 14px;
    }


    .zfi-accreditation-icon {
        display: flex;

        align-items: center;
        justify-content: center;

        flex: 0 0 46px;

        width: 46px;
        height: 46px;

        margin-right: 18px;

        color: var(--zfi-white);

        background:
            var(--zfi-secondary);

        border-radius: 50%;

        font-size: 18px;
        font-weight: 700;
    }


    .zfi-accreditation-box h5 {
        margin-bottom: 7px;

        color: var(--zfi-primary);

        font-weight: 700;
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

        padding:
            34px 30px;

        overflow: hidden;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 18px;

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-purpose-card::before {
        position: absolute;

        top: 0;
        left: 0;

        width: 100%;
        height: 4px;

        background:
            var(--zfi-primary);

        content: "";
    }


    .zfi-purpose-card::after {
        position: absolute;

        top: -70px;
        right: -70px;

        width: 150px;
        height: 150px;

        border-radius: 50%;

        background:
            rgba(130, 178, 149, 0.06);

        content: "";

        pointer-events: none;
    }


    .zfi-purpose-card:hover {
        transform:
            translateY(-7px);

        border-color:
            rgba(130, 178, 149, 0.6);

        box-shadow:
            0 20px 40px rgba(12, 74, 121, 0.10);
    }


    .zfi-purpose-icon {
        display: flex;

        align-items: center;
        justify-content: center;

        width: 58px;
        height: 58px;

        margin-bottom: 22px;

        color: var(--zfi-primary);

        background:
            rgba(130, 178, 149, 0.14);

        border-radius: 14px;

        font-size: 23px;
    }


    .zfi-purpose-card h4 {
        margin-bottom: 15px;

        color:
            var(--zfi-primary);

        font-size: 20px;

        font-weight: 700;
    }


    .zfi-purpose-card p {
        margin: 0;

        color:
            var(--zfi-muted);

        font-size: 15px;

        line-height: 1.8;
    }


    /* =========================================================
       NEW ACADEMIC PARTNERSHIP SECTION
    ========================================================== */

    .zfi-partnership-wrapper {
        position: relative;

        overflow: hidden;

        padding:
            54px 50px;

        background:
            linear-gradient(135deg,
                #ffffff 0%,
                #f8fbfa 52%,
                #f2f7f4 100%);

        border:
            1px solid var(--zfi-border);

        border-radius: 24px;

        box-shadow:
            0 22px 55px rgba(12, 74, 121, 0.08);
    }


    /* top brand line */

    .zfi-partnership-wrapper::before {
        position: absolute;

        top: 0;
        left: 0;

        width: 100%;
        height: 4px;

        background:
            linear-gradient(90deg,
                var(--zfi-primary),
                var(--zfi-secondary));

        content: "";
    }


    /* decorative circle */

    .zfi-partnership-wrapper::after {
        position: absolute;

        top: -170px;
        right: -150px;

        width: 390px;
        height: 390px;

        border:
            1px solid rgba(130, 178, 149, 0.13);

        border-radius: 50%;

        content: "";

        pointer-events: none;
    }


    .zfi-partnership-content {
        position: relative;

        z-index: 2;
    }


    /* =========================================================
       PARTNERSHIP LEFT
    ========================================================== */

    .zfi-partnership-badge {
        display: inline-flex;

        align-items: center;

        gap: 8px;

        margin-bottom: 18px;

        padding:
            8px 14px;

        color:
            var(--zfi-secondary);

        background:
            rgba(130, 178, 149, 0.09);

        border:
            1px solid rgba(130, 178, 149, 0.25);

        border-radius: 30px;

        font-size: 10px;

        font-weight: 800;

        letter-spacing: 1px;

        text-transform: uppercase;
    }


    .zfi-partnership-badge i {
        font-size: 10px;
    }


    .zfi-partnership-title {
        max-width: 520px;

        margin:
            0 0 20px;

        color:
            var(--zfi-primary);

        font-size:
            clamp(29px,
                3.4vw,
                42px);

        font-weight: 700;

        line-height: 1.2;

        letter-spacing: -0.02em;
    }


    .zfi-partnership-description {
        max-width: 540px;

        margin: 0;

        color:
            var(--zfi-muted);

        font-size: 15px;

        line-height: 1.85;
    }


    /* =========================================================
       INSTITUTION IDENTIFIER
    ========================================================== */

    .zfi-partner-institution {
        display: flex;

        align-items: center;

        gap: 13px;

        margin-top: 30px;

        padding:
            17px 18px;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 13px;
    }


    .zfi-partner-institution-icon {
        display: flex;

        align-items: center;
        justify-content: center;

        flex:
            0 0 46px;

        width: 46px;
        height: 46px;

        color:
            #ffffff;

        background:
            var(--zfi-primary);

        border-radius: 11px;

        font-size: 17px;
    }


    .zfi-partner-institution small {
        display: block;

        margin-bottom: 2px;

        color:
            var(--zfi-secondary);

        font-size: 9px;

        font-weight: 800;

        letter-spacing: .8px;

        text-transform: uppercase;
    }


    .zfi-partner-institution strong {
        display: block;

        color:
            var(--zfi-primary);

        font-size: 12px;

        font-weight: 700;

        line-height: 1.5;
    }


    /* =========================================================
       PARTNERSHIP PATHWAY GRID
    ========================================================== */

    .zfi-partnership-pathways {
        display: grid;

        grid-template-columns: 1fr;

        gap: 13px;
    }


    .zfi-partnership-item {
        position: relative;

        display: grid;

        grid-template-columns:
            54px minmax(0, 1fr);

        gap: 16px;

        align-items: flex-start;

        padding:
            19px 20px;

        overflow: hidden;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 14px;

        transition:
            transform .3s ease,
            border-color .3s ease,
            box-shadow .3s ease;
    }


    .zfi-partnership-item:hover {
        transform:
            translateX(5px);

        border-color:
            rgba(130, 178, 149, .55);

        box-shadow:
            0 12px 30px rgba(12, 74, 121, .07);
    }


    .zfi-partnership-number {
        display: flex;

        align-items: center;
        justify-content: center;

        width: 50px;
        height: 50px;

        color:
            var(--zfi-primary);

        background:
            rgba(130, 178, 149, .15);

        border:
            1px solid rgba(130, 178, 149, .25);

        border-radius: 12px;

        font-size: 12px;

        font-weight: 800;

        transition:
            color .3s ease,
            background .3s ease;
    }


    .zfi-partnership-item:hover .zfi-partnership-number {
        color: #ffffff;

        background:
            var(--zfi-primary);
    }


    .zfi-partnership-item h5 {
        margin:
            0 0 6px;

        color:
            var(--zfi-primary);

        font-size: 16px;

        font-weight: 700;
    }


    .zfi-partnership-item p {
        margin: 0;

        color:
            var(--zfi-muted);

        font-size: 13px;

        line-height: 1.7;
    }


    /* =========================================================
       PARTNERSHIP BOTTOM STATEMENT
    ========================================================== */

    .zfi-partnership-bottom {
        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;

        gap: 12px;

        margin-top: 30px;

        padding-top: 22px;

        border-top:
            1px solid var(--zfi-border);
    }


    .zfi-partnership-bottom-icon {
        display: flex;

        align-items: center;
        justify-content: center;

        flex:
            0 0 37px;

        width: 37px;
        height: 37px;

        color: #ffffff;

        background:
            var(--zfi-secondary);

        border-radius: 50%;

        font-size: 12px;
    }


    .zfi-partnership-bottom p {
        margin: 0;

        color:
            var(--zfi-muted);

        font-size: 12px;

        line-height: 1.6;
    }


    .zfi-partnership-bottom strong {
        color:
            var(--zfi-primary);
    }


    /* =========================================================
       LEARNING EXPERIENCE
    ========================================================== */

    .zfi-learning-wrapper {
        position: relative;

        padding: 55px;

        overflow: hidden;

        background:
            var(--zfi-primary);

        border-radius: 24px;
    }


    .zfi-learning-wrapper::after {
        position: absolute;

        top: -100px;
        right: -100px;

        width: 300px;
        height: 300px;

        border-radius: 50%;

        background:
            rgba(130, 178, 149, 0.12);

        content: "";
    }


    .zfi-learning-content {
        position: relative;

        z-index: 2;
    }


    .zfi-learning-title {
        color:
            var(--zfi-white);

        font-size:
            clamp(30px,
                4vw,
                44px);

        font-weight: 700;

        line-height: 1.18;
    }


    .zfi-learning-description {
        color:
            rgba(255, 255, 255, 0.82);

        font-size: 16px;

        line-height: 1.8;
    }


    .zfi-learning-card {
        height: 100%;

        padding: 24px;

        background:
            rgba(255, 255, 255, 0.08);

        border:
            1px solid rgba(255, 255, 255, 0.15);

        border-radius: 16px;

        transition:
            background .3s ease,
            transform .3s ease;
    }


    .zfi-learning-card:hover {
        transform:
            translateY(-4px);

        background:
            rgba(255, 255, 255, 0.13);
    }


    .zfi-learning-card h5 {
        margin-bottom: 9px;

        color:
            var(--zfi-secondary);

        font-weight: 700;
    }


    .zfi-learning-card p {
        margin: 0;

        color:
            rgba(255, 255, 255, 0.78);

        font-size: 14px;

        line-height: 1.65;
    }


    /* =========================================================
       FACT CARDS
    ========================================================== */

    .zfi-fact-card {
        height: 100%;

        padding:
            30px 20px;

        text-align: center;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 16px;

        transition:
            transform .3s ease,
            border-color .3s ease,
            box-shadow .3s ease;
    }


    .zfi-fact-card:hover {
        transform:
            translateY(-5px);

        border-color:
            var(--zfi-secondary);

        box-shadow:
            0 15px 35px rgba(12, 74, 121, 0.08);
    }


    .zfi-fact-value {
        display: block;

        margin-bottom: 10px;

        color:
            var(--zfi-accent);

        font-size: 31px;

        font-weight: 700;
    }


    .zfi-fact-card strong {
        display: block;

        margin-bottom: 8px;

        color:
            var(--zfi-primary);
    }


    .zfi-fact-card small {
        color:
            var(--zfi-muted);

        line-height: 1.6;
    }


    /* =========================================================
       FINAL STATEMENT
    ========================================================== */

    .zfi-final-box {
        position: relative;

        padding:
            60px 45px;

        overflow: hidden;

        text-align: center;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 22px;

        box-shadow:
            0 18px 45px rgba(12, 74, 121, 0.07);
    }


    .zfi-final-box::before {
        position: absolute;

        top: 0;
        left: 50%;

        width: 90px;
        height: 4px;

        transform:
            translateX(-50%);

        background:
            var(--zfi-secondary);

        content: "";
    }


    /* =========================================================
       TABLET
    ========================================================== */

    @media (max-width: 991px) {

        .zfi-section {
            padding:
                70px 0;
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


        .zfi-partnership-wrapper {
            padding:
                40px 32px;
        }


        .zfi-partnership-intro {
            margin-bottom: 35px;
        }


        .zfi-learning-wrapper {
            padding:
                40px 30px;
        }

    }


    /* =========================================================
       MOBILE
    ========================================================== */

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

            width:
                calc(100% - 40px);

            margin:
                -45px auto 0;
        }


        .zfi-partnership-wrapper {
            padding:
                32px 22px;
        }


        .zfi-partnership-title {
            font-size: 30px;
        }


        .zfi-partnership-description {
            font-size: 14px;
        }


        .zfi-partnership-item {
            grid-template-columns:
                46px minmax(0, 1fr);

            gap: 13px;

            padding:
                17px 15px;
        }


        .zfi-partnership-number {
            width: 44px;
            height: 44px;
        }

    }


    /* =========================================================
       SMALL MOBILE
    ========================================================== */

    @media (max-width: 575px) {

        .zfi-page-header {
            height: 350px;
            min-height: 350px;
        }


        .zfi-page-header h1 {
            font-size: 36px;
        }


        .zfi-section {
            padding:
                60px 0;
        }


        .zfi-section-title {
            font-size: 30px;
        }


        .zfi-about-image {
            height: 390px;
        }


        .zfi-partnership-wrapper {
            padding:
                28px 18px;

            border-radius: 18px;
        }


        .zfi-partnership-title {
            font-size: 27px;
        }


        .zfi-partner-institution {
            align-items: flex-start;

            padding: 14px;
        }


        .zfi-partnership-bottom {
            align-items: flex-start;
        }


        .zfi-learning-wrapper {
            padding:
                35px 22px;

            border-radius: 18px;
        }


        .zfi-final-box {
            padding:
                45px 22px;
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

                    <span>
                        Home
                    </span>

                    <span class="separator">
                        /
                    </span>

                    <strong>
                        About Us
                    </strong>

                </div>


                <h1>
                    About Us
                </h1>


                <p>

                    Advancing Muslim philanthropy and humanitarian
                    leadership through specialized education,
                    professional development, research, and
                    meaningful collaboration.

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

                            <span>
                                2020
                            </span>

                            <p>

                                Founded to advance professional
                                education within Muslim philanthropy.

                            </p>

                        </div>

                    </div>

                </div>



                {{-- CONTENT --}}

                <div class="col-lg-6 pl-lg-5">


                    <h2 class="zfi-section-title">
                        Zakat Foundation Institute
                    </h2>


                    <p class="zfi-section-text">

                        Zakat Foundation Institute is dedicated
                        to transforming the landscape of the social
                        good sector through specialized education,
                        professional development, and empowerment.

                    </p>


                    <p class="zfi-section-text">

                        Founded by the

                        <strong style="color:#0C4A79;">
                            Zakat Foundation of America in 2020
                        </strong>,

                        ZFI provides a distinctive and hands-on
                        educational experience for professionals
                        committed to serving Muslim charitable,
                        humanitarian, and development organizations.

                    </p>


                    <p class="zfi-section-text">

                        Through education, leadership development,
                        and collaboration, ZFI helps professionals
                        develop the knowledge and practical
                        capabilities required to strengthen
                        charitable institutions and respond
                        effectively to increasingly complex
                        humanitarian challenges.

                    </p>



                    {{-- ACCREDITATION --}}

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

                                    ZFI is accredited by the Indiana
                                    Board for Proprietary Education,
                                    reflecting our commitment to
                                    academic quality and excellence
                                    across our specialized programs.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


     {{-- =========================================================
         ZFI AT A GLANCE
    ========================================================= --}}

    <section class="zfi-section zfi-section-white">

        <div class="container">


            <div class="row">

                <div class="col-lg-8 mx-auto text-center mb-5">

                    <span class="zfi-section-label">
                        ZFI At a Glance
                    </span>


                    <h2 class="zfi-section-title">

                        Education Designed for
                        Meaningful Impact

                    </h2>


                    <p class="zfi-section-text">

                        Our academic approach combines
                        professional education, global
                        perspectives, practical learning,
                        and a strong commitment to advancing
                        Muslim charitable leadership.

                    </p>

                </div>

            </div>



            <div class="row">


                {{-- FOUNDED --}}

                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value">
                            2020
                        </span>


                        <strong>
                            Founded
                        </strong>


                        <small>

                            Established by Zakat
                            Foundation of America

                        </small>

                    </div>

                </div>



                {{-- ACCREDITED --}}

                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value" style="color:#82B295;">
                            ✓
                        </span>


                        <strong>
                            Accredited
                        </strong>


                        <small>

                            Indiana Board for
                            Proprietary Education

                        </small>

                    </div>

                </div>



                {{-- GLOBAL --}}

                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value">
                            Global
                        </span>


                        <strong>
                            Learning Community
                        </strong>


                        <small>

                            Fellows from the United
                            States and abroad

                        </small>

                    </div>

                </div>



                {{-- LEARNING MODEL --}}

                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="zfi-fact-card">

                        <span class="zfi-fact-value" style="color:#82B295;">
                            Async
                        </span>


                        <strong>
                            Learning Model
                        </strong>


                        <small>

                            Online learning, seminars,
                            and practical experience

                        </small>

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

                        Building Stronger Leaders for a
                        Stronger Humanitarian Sector

                    </h2>


                    <p class="zfi-section-text mb-0">

                        ZFI connects academic excellence with
                        practical experience, helping professionals
                        develop the knowledge, perspective, and
                        leadership capabilities needed to create
                        meaningful and sustainable impact.

                    </p>

                </div>

            </div>



            <div class="row">


                {{-- SPECIALIZED EDUCATION --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="zfi-purpose-card">

                        <div class="zfi-purpose-icon">

                            <i class="fa fa-graduation-cap"></i>

                        </div>


                        <h4>
                            Specialized Education
                        </h4>


                        <p>

                            Providing advanced learning in
                            humanitarian, development,
                            philanthropy, and charitable-sector
                            leadership for professionals committed
                            to social good.

                        </p>

                    </div>

                </div>



                {{-- LEADERSHIP DEVELOPMENT --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="zfi-purpose-card">

                        <div class="zfi-purpose-icon">

                            <i class="fa fa-users"></i>

                        </div>


                        <h4>
                            Leadership Development
                        </h4>


                        <p>

                            Strengthening strategic thinking,
                            organizational leadership, professional
                            competence, and institutional capacity
                            among emerging and established leaders.

                        </p>

                    </div>

                </div>



                {{-- GLOBAL IMPACT --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="zfi-purpose-card">

                        <div class="zfi-purpose-icon">

                            <i class="fa fa-globe"></i>

                        </div>


                        <h4>
                            Global Impact
                        </h4>


                        <p>

                            Preparing professionals and institutions
                            to respond more effectively to
                            humanitarian challenges and create
                            positive impact across communities
                            worldwide.

                        </p>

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


                        {{-- LEFT CONTENT --}}

                        <div class="col-lg-5 mb-5 mb-lg-0">

                            <span class="zfi-section-label" style="color:#82B295;">
                                The ZFI Experience
                            </span>


                            <h2 class="zfi-learning-title mb-4">

                                Flexible Learning.
                                Practical Experience.
                                Global Perspective.

                            </h2>


                            <p class="zfi-learning-description mb-0">

                                Since welcoming its first cohort in
                                Fall 2020, ZFI has brought together
                                fellows from the United States and
                                abroad. Coursework is primarily
                                delivered online, complemented by
                                selected in-person seminars and
                                practical internship experiences.

                            </p>

                        </div>



                        {{-- RIGHT CARDS --}}

                        <div class="col-lg-6 offset-lg-1">

                            <div class="row">


                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            Online Learning
                                        </h5>


                                        <p>

                                            Accessible academic delivery
                                            designed around the needs of
                                            working professionals.

                                        </p>

                                    </div>

                                </div>



                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            Webinar (Online)
                                        </h5>


                                        <p>

                                            Selected opportunities for
                                            direct academic engagement
                                            and collaboration.

                                        </p>

                                    </div>

                                </div>



                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            Practical Internships
                                        </h5>


                                        <p>

                                            Professional experiences
                                            connecting academic learning
                                            with practical work.

                                        </p>

                                    </div>

                                </div>



                                <div class="col-md-6 mb-4">

                                    <div class="zfi-learning-card">

                                        <h5>
                                            Global Community
                                        </h5>


                                        <p>

                                            Bringing together
                                            professionals and fellows
                                            from diverse communities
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


                        <p class="zfi-section-text mx-auto mb-4" style="max-width:850px;">

                            Zakat Foundation Institute prepares
                            thoughtful, capable, and professionally
                            trained leaders who can strengthen
                            Muslim charitable organizations and
                            contribute meaningfully to the global
                            humanitarian sector.

                        </p>


                        <p class="zfi-section-text mx-auto mb-0" style="max-width:850px;">

                            Through education, professional
                            development, collaboration, and applied
                            learning, ZFI is helping build stronger
                            institutions and professionals equipped
                            to serve communities with knowledge,
                            integrity, and lasting impact.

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
