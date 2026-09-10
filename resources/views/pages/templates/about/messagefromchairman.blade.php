@include('layouts.home.head')

<title>Message From Chairman | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI MESSAGE FROM CHAIRMAN PAGE

       Theme:
       Primary   : #0C4A79
       Secondary : #82B295
    ========================================================== */

    :root {
        --zfi-primary: #0C4A79;
        --zfi-primary-dark: #083b61;
        --zfi-secondary: #82B295;
        --zfi-accent: #82B295;
        --zfi-white: #ffffff;
        --zfi-light: #f7f9fb;
        --zfi-soft-green: #f5faf7;
        --zfi-dark: #17222b;
        --zfi-text: #303840;
        --zfi-muted: #77838c;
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

        display: flex;
        align-items: center;

        width: 100%;
        height: 350px;
        min-height: 350px;

        overflow: hidden;

        background-image:
            linear-gradient(
                90deg,
                rgba(12, 74, 121, 0.94) 0%,
                rgba(12, 74, 121, 0.82) 48%,
                rgba(12, 74, 121, 0.42) 100%
            ),
            url("{{ asset('templates/images/banners/our-commitment.jpeg') }}");

        background-position: center;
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
            linear-gradient(
                90deg,
                var(--zfi-secondary),
                var(--zfi-primary),
                var(--zfi-secondary)
            );

        content: "";
    }


    .zfi-page-header .container {
        position: relative;
        z-index: 2;
    }


    .zfi-page-header-content {
        max-width: 780px;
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

        background:
            rgba(255, 255, 255, 0.10);

        border:
            1px solid rgba(255, 255, 255, 0.25);

        border-radius: 30px;

        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);

        font-size: 13px;
        font-weight: 500;
    }


    .zfi-breadcrumb a {
        color:
            rgba(255, 255, 255, 0.90);

        text-decoration: none;

        transition:
            color 0.3s ease;
    }


    .zfi-breadcrumb a:hover {
        color:
            var(--zfi-secondary);
    }


    .zfi-breadcrumb .separator {
        color:
            var(--zfi-secondary);
    }


    .zfi-page-header h1 {
        margin: 0 0 15px;

        color:
            var(--zfi-white);

        font-size:
            clamp(38px, 5vw, 58px);

        font-weight: 700;
        line-height: 1.1;
    }


    .zfi-page-header p {
        max-width: 700px;

        margin: 0;

        color:
            rgba(255, 255, 255, 0.88);

        font-size: 17px;
        line-height: 1.75;
    }


    /* =========================================================
       CHAIRMAN MESSAGE SECTION
    ========================================================== */

    .zfi-leadership-section {
        position: relative;

        padding: 85px 0;

        overflow: hidden;

        background:
            var(--zfi-light);
    }


    /* =========================================================
       TOP THEME LINE
    ========================================================== */

    .zfi-leadership-section::before {
        position: absolute;

        top: 0;
        right: 0;
        left: 0;

        height: 4px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-secondary),
                var(--zfi-primary),
                var(--zfi-accent)
            );

        content: "";
    }


    /* =========================================================
       BACKGROUND DECORATION
    ========================================================== */

    .zfi-leadership-section::after {
        position: absolute;

        top: 115px;
        right: -175px;

        width: 360px;
        height: 360px;

        border:
            1px solid rgba(
                130,
                178,
                149,
                0.10
            );

        border-radius: 50%;

        content: "";

        pointer-events: none;
    }


    /* =========================================================
       SECTION HEADING
    ========================================================== */

    .zfi-leadership-heading {
        position: relative;
        z-index: 2;

        max-width: 780px;

        margin:
            0 auto 42px;

        text-align: center;
    }


    .zfi-leadership-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;

        margin-bottom: 12px;

        color:
            var(--zfi-accent);

        font-size: 11px;
        font-weight: 700;

        letter-spacing: 1.5px;

        text-transform: uppercase;
    }


    


    .zfi-leadership-heading h2 {
        margin:
            0 0 14px;

        color:
            var(--zfi-primary);

        font-size:
            clamp(31px, 4vw, 43px);

        font-weight: 700;

        line-height: 1.2;
    }


    .zfi-leadership-heading p {
        max-width: 690px;

        margin:
            0 auto;

        color:
            var(--zfi-text);

        font-size: 16px;

        line-height: 1.85;
    }


    /* =========================================================
       CONTENT WRAPPER
    ========================================================== */

    .zfi-leadership-content-wrapper {
        position: relative;
        z-index: 2;
    }


    .zfi-leadership-panel {
        display: block;
    }


    /* =========================================================
       IMAGE CARD
    ========================================================== */

    .zfi-leader-image-card {
        position: relative;

        height: 100%;
        min-height: 575px;

        overflow: hidden;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 18px;

        box-shadow:
            0 14px 38px
            rgba(12, 74, 121, 0.08);
    }


    .zfi-leader-image-card::after {
        position: absolute;

        right: 0;
        bottom: 0;
        left: 0;

        z-index: 4;

        height: 5px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-primary),
                var(--zfi-secondary),
                var(--zfi-accent)
            );

        content: "";
    }


    /* =========================================================
       IMAGE
    ========================================================== */

    .zfi-leader-image {
        position: absolute;

        inset: 0;

        display: block;

        width: 100%;
        height: 100%;

        object-fit: cover;
        object-position: center top;

        transition:
            transform 0.45s ease;
    }


    .zfi-leader-image-card:hover
    .zfi-leader-image {
        transform:
            scale(1.025);
    }


    /* =========================================================
       IMAGE GRADIENT
    ========================================================== */

    .zfi-leader-image-card::before {
        position: absolute;

        inset: 0;

        z-index: 2;

        background:
            linear-gradient(
                to top,
                rgba(12, 74, 121, 0.92) 0%,
                rgba(12, 74, 121, 0.42) 28%,
                transparent 58%
            );

        content: "";

        pointer-events: none;
    }


    /* =========================================================
       PERSON INFORMATION
    ========================================================== */

    .zfi-leader-image-info {
        position: absolute;

        right: 24px;
        bottom: 27px;
        left: 24px;

        z-index: 3;
    }


    .zfi-leader-image-info span {
        display: block;

        margin-bottom: 5px;

        color:
            var(--zfi-secondary);

        font-size: 10px;
        font-weight: 700;

        letter-spacing: 1.3px;

        text-transform: uppercase;
    }


    .zfi-leader-image-info h3 {
        margin:
            0 0 4px;

        color:
            var(--zfi-white);

        font-size: 24px;
        font-weight: 700;

        line-height: 1.3;
    }


    .zfi-leader-image-info p {
        margin: 0;

        color:
            rgba(255, 255, 255, 0.78);

        font-size: 13px;
    }


    /* =========================================================
       MESSAGE CARD
    ========================================================== */

    .zfi-leadership-message-card {
        position: relative;

        display: flex;
        flex-direction: column;

        height: 100%;
        min-height: 575px;

        padding:
            36px 35px;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 18px;

        box-shadow:
            0 14px 38px
            rgba(12, 74, 121, 0.06);
    }


    .zfi-leadership-message-card::before {
        position: absolute;

        top: 0;
        left: 34px;

        width: 70px;
        height: 3px;

        background:
            var(--zfi-secondary);

        border-radius:
            0 0 5px 5px;

        content: "";
    }


    /* =========================================================
       MESSAGE BODY
    ========================================================== */

    .zfi-leadership-message-text {
        flex: 1;

        max-height: 440px;

        overflow-y: auto;

        padding-right: 11px;

        color:
            var(--zfi-text);

        font-size: 15px;

        line-height: 1.9;

        scrollbar-width: thin;

        scrollbar-color:
            var(--zfi-secondary)
            var(--zfi-light);
    }


    .zfi-leadership-message-text::-webkit-scrollbar {
        width: 4px;
    }


    .zfi-leadership-message-text::-webkit-scrollbar-track {
        background:
            var(--zfi-light);

        border-radius: 20px;
    }


    .zfi-leadership-message-text::-webkit-scrollbar-thumb {
        background:
            var(--zfi-secondary);

        border-radius: 20px;
    }


    .zfi-leadership-message-text p {
        margin:
            0 0 18px;

        color:
            var(--zfi-text);

        font-size: 15px;

        font-weight: 400;

        line-height: 1.9;

        letter-spacing:
            0.01em;
    }


    .zfi-leadership-message-text p:last-child {
        margin-bottom: 0;
    }


    .zfi-leadership-message-text strong {
        color: #111820;

        font-weight: 700;
    }


    /* =========================================================
       MESSAGE INTRO
    ========================================================== */

    .zfi-message-intro {
        margin-bottom:
            18px !important;

        padding-left: 15px;

        color:
            var(--zfi-primary) !important;

        border-left:
            4px solid var(--zfi-secondary);

        font-size:
            17px !important;

        font-weight: 600;

        line-height:
            1.75 !important;
    }


    /* =========================================================
       MESSAGE FOOTER
    ========================================================== */

    .zfi-leadership-message-footer {
        display: flex;
        align-items: flex-start;

        gap: 11px;

        margin-top: 20px;

        padding-top: 18px;

        border-top:
            1px solid var(--zfi-border);
    }


    .zfi-footer-line {
        flex:
            0 0 4px;

        width: 4px;
        height: 34px;

        border-radius: 20px;

        background:
            var(--zfi-accent);
    }


    .zfi-leadership-message-footer p {
        max-width: 510px;

        margin: 0;

        color:
            var(--zfi-text);

        font-size: 13px;

        font-weight: 500;

        line-height: 1.75;
    }


    /* =========================================================
       CHAIRMAN SIGNATURE
    ========================================================== */

    .zfi-chairman-signature {
        margin-top: 22px;

        padding-top: 20px;

        border-top:
            1px solid var(--zfi-border);
    }


    .zfi-chairman-signature strong {
        display: block;

        margin-bottom: 3px;

        color:
            var(--zfi-primary);

        font-size: 16px;
        font-weight: 700;
    }


    .zfi-chairman-signature span {
        display: block;

        color:
            var(--zfi-muted);

        font-size: 12.5px;

        line-height: 1.65;
    }


    /* =========================================================
       RESPONSIVE - TABLET
    ========================================================== */

    @media (max-width: 991.98px) {

        .zfi-leadership-section {
            padding:
                70px 0;
        }


        .zfi-leader-image-card {
            min-height: 500px;
        }


        .zfi-leadership-message-card {
            min-height: auto;
        }


        .zfi-leadership-message-text {
            max-height: none;

            overflow: visible;

            padding-right: 0;
        }

    }


    /* =========================================================
       RESPONSIVE - MOBILE
    ========================================================== */

    @media (max-width: 767.98px) {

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


        .zfi-leadership-section {
            padding:
                60px 0;
        }


        .zfi-leadership-heading {
            margin-bottom: 28px;
        }


        .zfi-leader-image-card {
            min-height: 430px;
        }


        .zfi-leadership-message-card {
            padding:
                28px 24px;
        }


        .zfi-message-intro {
            font-size:
                15.5px !important;
        }

    }


    /* =========================================================
       SMALL MOBILE
    ========================================================== */

    @media (max-width: 575.98px) {

        .zfi-page-header h1 {
            font-size: 34px;
        }


        .zfi-breadcrumb {
            font-size: 11px;
        }


        .zfi-leadership-heading h2 {
            font-size: 29px;
        }


        .zfi-leadership-heading p {
            font-size: 14px;
        }


        .zfi-leader-image-card,
        .zfi-leadership-message-card {
            border-radius: 14px;
        }


        .zfi-leader-image-card {
            min-height: 390px;
        }


        .zfi-leader-image-info {
            right: 19px;
            bottom: 22px;
            left: 19px;
        }


        .zfi-leader-image-info h3 {
            font-size: 21px;
        }


        .zfi-leadership-message-card {
            padding:
                25px 20px;
        }


        .zfi-leadership-message-text p {
            font-size: 14.5px;

            line-height: 1.85;
        }

    }


    /* =========================================================
       REDUCED MOTION
    ========================================================== */

    @media (prefers-reduced-motion: reduce) {

        .zfi-leader-image {
            transition:
                none !important;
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
        aria-labelledby="chairman-page-title"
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
                        Message From Chairman
                    </strong>

                </nav>



                {{-- PAGE TITLE --}}

                <h1 id="chairman-page-title">
                    Message From Chairman
                </h1>


                <p>
                    A message on education, ethical leadership,
                    humanitarian service, and ZFI's commitment to
                    developing professionals who create meaningful
                    and sustainable impact.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         MESSAGE FROM CHAIRMAN
    ========================================================== --}}

    <section
        class="zfi-leadership-section"
        id="chairman-message"
    >

        <div class="container">


            {{-- =================================================
                 SECTION HEADING
            ================================================== --}}

            <div class="zfi-leadership-heading">


            


                <h2>
                    Message from Chairman
                </h2>


                <p>
                    A reflection on Zakat Foundation Institute's
                    commitment to education, ethical leadership,
                    humanitarian service, and long-term social impact.
                </p>

            </div>



            {{-- =================================================
                 CHAIRMAN CONTENT
            ================================================== --}}

            <div class="zfi-leadership-content-wrapper">


                <article
                    class="zfi-leadership-panel is-active"
                    id="zfi-chairman-message"
                    aria-labelledby="zfi-chairman-name"
                >

                    <div class="row align-items-stretch">


                        {{-- =====================================
                             CHAIRMAN IMAGE
                        ====================================== --}}

                        <div class="col-lg-5 mb-4 mb-lg-0">

                            <div class="zfi-leader-image-card">


                                <img
                                    src="{{ asset('templates/assets/images/team/chairman.jpg.jpeg') }}"
                                    alt="Mr. Halil Demir - Chairman of Zakat Foundation Institute"
                                    class="zfi-leader-image"
                                >



                                <div class="zfi-leader-image-info">

                                    <span>
                                        Chairman
                                    </span>


                                    <h3 id="zfi-chairman-name">
                                        Mr. Halil Demir
                                    </h3>


                                    <p>
                                        Zakat Foundation Institute
                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- =====================================
                             CHAIRMAN MESSAGE
                        ====================================== --}}

                        <div class="col-lg-7">

                            <div class="zfi-leadership-message-card">


                                {{-- MESSAGE BODY --}}

                                <div class="zfi-leadership-message-text">


                                    <p class="zfi-message-intro">

                                        Education is among the most enduring
                                        forms of empowerment.

                                    </p>



                                    <p>

                                        At Zakat Foundation Institute (ZFI),
                                        we believe that meaningful humanitarian
                                        progress begins with leaders who are
                                        intellectually prepared, ethically
                                        grounded, and deeply committed to
                                        service.

                                    </p>



                                    <p>

                                        ZFI was established to respond to a
                                        critical need within the humanitarian
                                        and nonprofit sectors: leadership that
                                        combines academic rigor with moral
                                        clarity and real-world relevance.
                                        Our programs are designed to cultivate
                                        individuals who can think critically,
                                        lead responsibly, and serve communities
                                        with integrity.

                                    </p>



                                    <p>

                                        This mission is made possible through
                                        the continued support of Zakat Foundation
                                        of America (ZFA). By investing in
                                        education, ZFA enables ZFI to develop
                                        programs that strengthen individuals,
                                        institutions, and communities for the
                                        long term.

                                    </p>



                                    <p>

                                        We are grateful to ZFA's donors whose
                                        trust and generosity support this vision.
                                        Their contributions help ensure that
                                        education remains a catalyst for ethical
                                        leadership and sustainable impact
                                        across the globe.

                                    </p>



                                    <p>

                                        As we continue to grow, our responsibility
                                        is not simply to provide academic
                                        instruction, but to cultivate a community
                                        of thoughtful professionals prepared to
                                        address complex humanitarian and social
                                        challenges with knowledge, integrity,
                                        compassion, and purpose.

                                    </p>

                                </div>



                                {{-- =================================
                                     MESSAGE FOOTER
                                ================================== --}}

                                <div class="zfi-leadership-message-footer">

                                    <span
                                        class="zfi-footer-line"
                                        aria-hidden="true"
                                    ></span>


                                    <p>

                                        Advancing education for ethical,
                                        responsible, and sustainable
                                        humanitarian leadership.

                                    </p>

                                </div>



                                {{-- =================================
                                     CHAIRMAN SIGNATURE
                                ================================== --}}

                                <div class="zfi-chairman-signature">

                                    <strong>
                                        Mr. Halil Demir
                                    </strong>


                                    <span>
                                        Chairman
                                    </span>


                                    <span>
                                        Zakat Foundation Institute
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </article>

            </div>

        </div>

    </section>


</main>


@include('layouts.home.bot')

@include('layouts.home.footer')

@include('layouts.home.script')


</body>

</html>