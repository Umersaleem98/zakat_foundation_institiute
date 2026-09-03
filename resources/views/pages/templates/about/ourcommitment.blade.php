@include('layouts.home.head')

<title>Our Commitment | Zakat Foundation Institute</title>

<style>
    /* =========================================================
       ZFI OUR COMMITMENT PAGE

       Theme:
       Primary   : #0C4A79
       Secondary : #82B295
       Accent    : #82B295
    ========================================================== */

    :root {
        --zfi-primary: #0C4A79;
        --zfi-primary-dark: #083b61;
        --zfi-secondary: #82B295;
        --zfi-accent: #82B295;
        --zfi-white: #ffffff;
        --zfi-light: #f7f9fb;
        --zfi-soft-green: #f3f8f5;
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
                rgba(12, 74, 121, 0.92) 0%,
                rgba(12, 74, 121, 0.80) 48%,
                rgba(12, 74, 121, 0.40) 100%
            ),
            url("{{ asset('templates/images/banners/our-commitment.jpeg') }}");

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
        position: relative;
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
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        color: var(--zfi-accent);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .zfi-section-label::before {
        content: "";
        width: 28px;
        height: 2px;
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
       INTRO SECTION
    ========================================================== */

    .zfi-commitment-intro {
        padding: 85px 0;
        background: var(--zfi-white);
    }

    .zfi-intro-card {
        position: relative;
        overflow: hidden;
        padding: 50px;
        background: var(--zfi-white);
        border: 1px solid var(--zfi-border);
        border-radius: 24px;
        box-shadow: 0 18px 48px rgba(12, 74, 121, 0.07);
    }

    .zfi-intro-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 5px;
        background: linear-gradient(
            to bottom,
            var(--zfi-primary),
            var(--zfi-secondary)
        );
    }

    .zfi-intro-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: var(--zfi-secondary);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .zfi-intro-eyebrow i {
        color: var(--zfi-secondary);
    }

    .zfi-intro-card h2 {
        margin: 0 0 20px;
        color: var(--zfi-primary);
        font-size: clamp(30px, 4vw, 43px);
        font-weight: 700;
        line-height: 1.25;
    }

    .zfi-intro-card p {
        margin: 0;
        color: var(--zfi-text);
        font-size: 15px;
        line-height: 1.9;
    }

    .zfi-intro-highlight {
        height: 100%;
        padding: 35px;
        background: var(--zfi-soft-green);
        border: 1px solid rgba(130, 178, 149, 0.24);
        border-radius: 18px;
    }

    .zfi-intro-highlight-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        color: var(--zfi-white);
        background: var(--zfi-primary);
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(12, 74, 121, 0.16);
    }

    .zfi-intro-highlight-icon i {
        color: var(--zfi-white);
        font-size: 18px;
    }

    .zfi-intro-highlight h4 {
        margin: 0 0 12px;
        color: var(--zfi-primary);
        font-size: 20px;
        font-weight: 700;
    }

    .zfi-intro-highlight p {
        color: var(--zfi-text);
        font-size: 14px;
        line-height: 1.8;
    }

    /* =========================================================
       COMMITMENT PILLARS
    ========================================================== */

    .zfi-commitment-grid .row {
        align-items: stretch;
    }

    .zfi-commitment-column {
        display: flex;
    }

    .zfi-commitment-card {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 32px 28px;
        overflow: hidden;
        background: var(--zfi-white);
        border: 1px solid var(--zfi-border);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(12, 74, 121, 0.055);
        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }

    .zfi-commitment-card:hover {
        transform: translateY(-7px);
        border-color: rgba(130, 178, 149, 0.70);
        box-shadow: 0 20px 42px rgba(12, 74, 121, 0.11);
    }

    .zfi-commitment-card::after {
        content: "";
        position: absolute;
        left: 28px;
        right: 28px;
        bottom: 0;
        height: 4px;
        border-radius: 4px 4px 0 0;
        background: var(--zfi-secondary);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
    }

    .zfi-commitment-card:hover::after {
        transform: scaleX(1);
    }

    .zfi-commitment-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        color: var(--zfi-primary);
        background: rgba(130, 178, 149, 0.13);
        border: 1px solid rgba(130, 178, 149, 0.28);
        border-radius: 14px;
        transition:
            color 0.3s ease,
            background-color 0.3s ease;
    }

    .zfi-commitment-icon i {
        color: inherit;
        font-size: 18px;
    }

    .zfi-commitment-card:hover .zfi-commitment-icon {
        color: var(--zfi-white);
        background: var(--zfi-primary);
    }

    .zfi-commitment-card h3 {
        margin: 0 0 13px;
        color: var(--zfi-primary);
        font-size: 20px;
        font-weight: 700;
        line-height: 1.4;
    }

    .zfi-commitment-card p {
        margin: 0;
        color: var(--zfi-text);
        font-size: 13px;
        line-height: 1.8;
    }

    /* =========================================================
       ETHICS & ACCOUNTABILITY
    ========================================================== */

    .zfi-principles-wrapper {
        position: relative;
        overflow: hidden;
        padding: 55px;
        background: var(--zfi-primary);
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(12, 74, 121, 0.16);
    }

    .zfi-principles-wrapper::before {
        content: "";
        position: absolute;
        top: -160px;
        right: -120px;
        width: 360px;
        height: 360px;
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 50%;
    }

    .zfi-principles-wrapper::after {
        content: "";
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        height: 5px;
        background: linear-gradient(
            90deg,
            var(--zfi-secondary),
            rgba(255, 255, 255, 0.45),
            var(--zfi-secondary)
        );
    }

    .zfi-principles-intro,
    .zfi-principles-list {
        position: relative;
        z-index: 2;
    }

    .zfi-principles-intro .zfi-section-label {
        color: var(--zfi-secondary);
    }

    .zfi-principles-intro h2 {
        margin: 0 0 18px;
        color: var(--zfi-white);
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 700;
        line-height: 1.2;
    }

    .zfi-principles-intro p {
        margin: 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 15px;
        line-height: 1.85;
    }

    .zfi-principle-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 20px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.13);
    }

    .zfi-principle-item:first-child {
        padding-top: 0;
    }

    .zfi-principle-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .zfi-principle-check {
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--zfi-primary);
        background: var(--zfi-secondary);
        border-radius: 10px;
    }

    .zfi-principle-check i {
        color: var(--zfi-primary);
        font-size: 13px;
    }

    .zfi-principle-item h5 {
        margin: 0 0 5px;
        color: var(--zfi-white);
        font-size: 16px;
        font-weight: 700;
    }

    .zfi-principle-item p {
        margin: 0;
        color: rgba(255, 255, 255, 0.68);
        font-size: 12.5px;
        line-height: 1.7;
    }

    /* =========================================================
       HOW WE PUT COMMITMENT INTO PRACTICE
    ========================================================== */

    .zfi-practice-wrapper {
        position: relative;
    }

    .zfi-practice-item {
        position: relative;
        display: grid;
        grid-template-columns: 68px minmax(0, 1fr);
        gap: 22px;
        padding: 27px 0;
        border-bottom: 1px solid var(--zfi-border);
    }

    .zfi-practice-item:first-child {
        padding-top: 0;
    }

    .zfi-practice-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .zfi-practice-number {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--zfi-primary);
        background: var(--zfi-soft-green);
        border: 1px solid rgba(130, 178, 149, 0.32);
        border-radius: 14px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.6px;
    }

    .zfi-practice-item h4 {
        margin: 0 0 8px;
        color: var(--zfi-primary);
        font-size: 19px;
        font-weight: 700;
    }

    .zfi-practice-item p {
        margin: 0;
        color: var(--zfi-text);
        font-size: 13.5px;
        line-height: 1.8;
    }

    .zfi-practice-side-card {
        position: sticky;
        top: 120px;
        padding: 35px;
        background: var(--zfi-white);
        border: 1px solid var(--zfi-border);
        border-radius: 18px;
        box-shadow: 0 14px 38px rgba(12, 74, 121, 0.06);
    }

    .zfi-practice-side-card .icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        color: var(--zfi-white);
        background: var(--zfi-primary);
        border-radius: 13px;
    }

    .zfi-practice-side-card .icon i {
        color: var(--zfi-white);
        font-size: 17px;
    }

    .zfi-practice-side-card h3 {
        margin: 0 0 14px;
        color: var(--zfi-primary);
        font-size: 24px;
        font-weight: 700;
        line-height: 1.35;
    }

    .zfi-practice-side-card p {
        margin: 0;
        color: var(--zfi-text);
        font-size: 13.5px;
        line-height: 1.8;
    }

    /* =========================================================
       IMPACT STATEMENT
    ========================================================== */

    .zfi-impact-statement {
        position: relative;
        overflow: hidden;
        padding: 55px;
        background:
            linear-gradient(
                135deg,
                rgba(130, 178, 149, 0.13),
                rgba(12, 74, 121, 0.04)
            ),
            var(--zfi-white);
        border: 1px solid rgba(130, 178, 149, 0.28);
        border-radius: 24px;
    }

    .zfi-impact-statement::before {
        content: "\201C";
        position: absolute;
        top: -10px;
        right: 35px;
        color: rgba(12, 74, 121, 0.05);
        font-family: Georgia, serif;
        font-size: 180px;
        line-height: 1;
        pointer-events: none;
    }

    .zfi-impact-statement-content {
        position: relative;
        z-index: 2;
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
    }

    .zfi-impact-statement-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--zfi-white);
        background: var(--zfi-primary);
        border-radius: 50%;
    }

    .zfi-impact-statement-icon i {
        color: var(--zfi-white);
        font-size: 18px;
    }

    .zfi-impact-statement h2 {
        margin: 0 0 18px;
        color: var(--zfi-primary);
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 700;
        line-height: 1.25;
    }

    .zfi-impact-statement p {
        margin: 0;
        color: var(--zfi-text);
        font-size: 15px;
        line-height: 1.9;
    }

    /* =========================================================
       FINAL CTA
    ========================================================== */

    .zfi-commitment-cta {
        position: relative;
        overflow: hidden;
        padding: 55px;
        background: var(--zfi-primary);
        border-radius: 24px;
        box-shadow: 0 18px 48px rgba(12, 74, 121, 0.16);
    }

    .zfi-commitment-cta::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -100px;
        width: 280px;
        height: 280px;
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 50%;
    }

    .zfi-commitment-cta-content {
        position: relative;
        z-index: 2;
    }

    .zfi-commitment-cta h2 {
        margin: 0 0 12px;
        color: var(--zfi-white);
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 700;
        line-height: 1.25;
    }

    .zfi-commitment-cta p {
        max-width: 720px;
        margin: 0;
        color: rgba(255, 255, 255, 0.75);
        font-size: 14px;
        line-height: 1.8;
    }

    .zfi-cta-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 21px;
        color: var(--zfi-primary) !important;
        background: var(--zfi-secondary);
        border: 1px solid var(--zfi-secondary);
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        transition:
            transform 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease;
    }

    .zfi-cta-button i {
        color: var(--zfi-primary);
    }

    .zfi-cta-button:hover {
        color: var(--zfi-primary) !important;
        background: var(--zfi-white);
        border-color: var(--zfi-white);
        transform: translateY(-3px);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1199.98px) {
        .zfi-intro-card,
        .zfi-principles-wrapper,
        .zfi-impact-statement,
        .zfi-commitment-cta {
            padding: 45px;
        }
    }

    @media (max-width: 991.98px) {
        .zfi-section {
            padding: 70px 0;
        }

        .zfi-commitment-intro {
            padding: 70px 0;
        }

        .zfi-practice-side-card {
            position: relative;
            top: auto;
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

        .zfi-section,
        .zfi-commitment-intro {
            padding: 60px 0;
        }

        .zfi-section-heading {
            margin-bottom: 35px;
        }

        .zfi-intro-card,
        .zfi-principles-wrapper,
        .zfi-impact-statement,
        .zfi-commitment-cta {
            padding: 35px 28px;
            border-radius: 18px;
        }

        .zfi-intro-highlight {
            padding: 28px;
        }

        .zfi-practice-item {
            grid-template-columns: 56px minmax(0, 1fr);
            gap: 17px;
        }

        .zfi-practice-number {
            width: 50px;
            height: 50px;
        }

        .zfi-commitment-cta {
            text-align: center;
        }

        .zfi-commitment-cta p {
            margin-left: auto;
            margin-right: auto;
        }
    }

    @media (max-width: 575.98px) {
        .zfi-page-header h1 {
            font-size: 35px;
        }

        .zfi-breadcrumb {
            font-size: 11px;
        }

        .zfi-section-title {
            font-size: 29px;
        }

        .zfi-intro-card,
        .zfi-principles-wrapper,
        .zfi-impact-statement,
        .zfi-commitment-cta {
            padding: 30px 20px;
            border-radius: 14px;
        }

        .zfi-intro-card h2 {
            font-size: 29px;
        }

        .zfi-commitment-card {
            padding: 27px 22px;
            border-radius: 14px;
        }

        .zfi-commitment-card h3 {
            font-size: 18px;
        }

        .zfi-principle-item {
            gap: 12px;
        }

        .zfi-practice-item {
            grid-template-columns: 46px minmax(0, 1fr);
            gap: 14px;
            padding: 22px 0;
        }

        .zfi-practice-number {
            width: 44px;
            height: 44px;
            font-size: 10px;
        }

        .zfi-practice-item h4 {
            font-size: 17px;
        }

        .zfi-practice-side-card {
            padding: 28px 22px;
            border-radius: 14px;
        }

        .zfi-impact-statement::before {
            right: 5px;
            font-size: 130px;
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
        aria-labelledby="commitment-page-title"
    >
        <div class="container">

            <div class="zfi-page-header-content">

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
                        Our Commitment
                    </strong>
                </nav>

                <h1 id="commitment-page-title">
                    Our Commitment
                </h1>

                <p>
                    Building an educational institution grounded in
                    integrity, academic excellence, meaningful service,
                    responsible leadership, and lasting social impact.
                </p>

            </div>

        </div>
    </section>


    {{-- =========================================================
         INTRODUCTION
    ========================================================== --}}

    <section class="zfi-commitment-intro">

        <div class="container">

            <div class="zfi-intro-card">

                <div class="row align-items-center">

                    <div class="col-lg-7 mb-4 mb-lg-0">

                        <span class="zfi-intro-eyebrow">
                            <i class="fa fa-shield" aria-hidden="true"></i>
                            Our Promise
                        </span>

                        <h2>
                            Education Guided by Purpose,
                            Responsibility, and Service
                        </h2>

                        <p>
                            At Zakat Foundation Institute, our commitment
                            extends beyond academic instruction. We seek to
                            cultivate ethical leaders, strengthen institutions,
                            and prepare professionals to serve communities with
                            knowledge, compassion, accountability, and integrity.
                            Every aspect of our work is guided by the belief that
                            education should create meaningful and sustainable
                            benefit for society.
                        </p>

                    </div>


                    <div class="col-lg-4 offset-lg-1">

                        <div class="zfi-intro-highlight">

                            <div class="zfi-intro-highlight-icon">
                                <i class="fa fa-heart" aria-hidden="true"></i>
                            </div>

                            <h4>
                                Purpose at the Center
                            </h4>

                            <p>
                                We connect learning with service so that
                                knowledge is not only acquired, but applied
                                responsibly to strengthen people,
                                organizations, and communities.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         COMMITMENT PILLARS
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    What We Stand For
                </span>

                <h2 class="zfi-section-title">
                    The Principles That Guide Our Work
                </h2>

                <p class="zfi-section-description">
                    Our commitments shape how we teach, collaborate,
                    lead, and serve. They provide a clear foundation
                    for the academic and professional environment we
                    seek to build at ZFI.
                </p>

            </div>


            <div class="zfi-commitment-grid">

                <div class="row">

                    {{-- CARD 01 --}}
                    <div class="col-lg-4 col-md-6 col-12 mb-4 zfi-commitment-column">

                        <article class="zfi-commitment-card">

                            <div class="zfi-commitment-icon">
                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                            </div>

                            <h3>
                                Academic Excellence
                            </h3>

                            <p>
                                We are committed to rigorous, relevant, and
                                professionally meaningful education that
                                strengthens knowledge, critical thinking,
                                leadership capacity, and practical skills.
                            </p>

                        </article>

                    </div>


                    {{-- CARD 02 --}}
                    <div class="col-lg-4 col-md-6 col-12 mb-4 zfi-commitment-column">

                        <article class="zfi-commitment-card">

                            <div class="zfi-commitment-icon">
                                <i class="fa fa-balance-scale" aria-hidden="true"></i>
                            </div>

                            <h3>
                                Ethical Leadership
                            </h3>

                            <p>
                                We promote leadership rooted in integrity,
                                responsibility, sound judgment, and respect
                                for the dignity of the people and communities
                                our graduates serve.
                            </p>

                        </article>

                    </div>


                    {{-- CARD 03 --}}
                    <div class="col-lg-4 col-md-6 col-12 mb-4 zfi-commitment-column">

                        <article class="zfi-commitment-card">

                            <div class="zfi-commitment-icon">
                                <i class="fa fa-users" aria-hidden="true"></i>
                            </div>

                            <h3>
                                Inclusive Learning
                            </h3>

                            <p>
                                We value respectful dialogue, diverse
                                perspectives, collaborative learning, and
                                educational spaces where participants can
                                contribute, grow, and learn from one another.
                            </p>

                        </article>

                    </div>


                    {{-- CARD 04 --}}
                    <div class="col-lg-4 col-md-6 col-12 mb-4 zfi-commitment-column">

                        <article class="zfi-commitment-card">

                            <div class="zfi-commitment-icon">
                                <i class="fa fa-handshake-o" aria-hidden="true"></i>
                            </div>

                            <h3>
                                Meaningful Partnership
                            </h3>

                            <p>
                                We work with academic, humanitarian, and
                                philanthropic institutions to create stronger
                                pathways for education, research, professional
                                development, and service.
                            </p>

                        </article>

                    </div>


                    {{-- CARD 05 --}}
                    <div class="col-lg-4 col-md-6 col-12 mb-4 zfi-commitment-column">

                        <article class="zfi-commitment-card">

                            <div class="zfi-commitment-icon">
                                <i class="fa fa-globe" aria-hidden="true"></i>
                            </div>

                            <h3>
                                Social Responsibility
                            </h3>

                            <p>
                                We encourage learners and professionals to
                                understand the wider social consequences of
                                their work and to apply their knowledge in
                                ways that strengthen communities.
                            </p>

                        </article>

                    </div>


                    {{-- CARD 06 --}}
                    <div class="col-lg-4 col-md-6 col-12 mb-4 zfi-commitment-column">

                        <article class="zfi-commitment-card">

                            <div class="zfi-commitment-icon">
                                <i class="fa fa-line-chart" aria-hidden="true"></i>
                            </div>

                            <h3>
                                Sustainable Impact
                            </h3>

                            <p>
                                We focus on long-term institutional and
                                community benefit by connecting education,
                                professional development, ethical leadership,
                                and practical service.
                            </p>

                        </article>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         ETHICS & ACCOUNTABILITY
    ========================================================== --}}

    <section class="zfi-section zfi-bg-white">

        <div class="container">

            <div class="zfi-principles-wrapper">

                <div class="row align-items-center">

                    <div class="col-lg-5 mb-5 mb-lg-0">

                        <div class="zfi-principles-intro">

                            <span class="zfi-section-label">
                                Integrity in Practice
                            </span>

                            <h2>
                                Our Commitment to Ethics
                                and Accountability
                            </h2>

                            <p>
                                Trust is essential to education, leadership,
                                philanthropy, and humanitarian service. We
                                therefore seek to uphold clear standards of
                                integrity and professional responsibility
                                throughout our academic and institutional work.
                            </p>

                        </div>

                    </div>


                    <div class="col-lg-6 offset-lg-1">

                        <div class="zfi-principles-list">

                            <div class="zfi-principle-item">

                                <div class="zfi-principle-check">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                </div>

                                <div>
                                    <h5>
                                        Responsible Decision-Making
                                    </h5>

                                    <p>
                                        Encouraging thoughtful choices that
                                        consider ethics, impact, and the
                                        responsibilities of leadership.
                                    </p>
                                </div>

                            </div>


                            <div class="zfi-principle-item">

                                <div class="zfi-principle-check">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                </div>

                                <div>
                                    <h5>
                                        Respect and Professional Conduct
                                    </h5>

                                    <p>
                                        Promoting professionalism, mutual
                                        respect, dignity, fairness, and
                                        constructive engagement.
                                    </p>
                                </div>

                            </div>


                            <div class="zfi-principle-item">

                                <div class="zfi-principle-check">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                </div>

                                <div>
                                    <h5>
                                        Accountability to Our Mission
                                    </h5>

                                    <p>
                                        Keeping education, leadership
                                        development, service, and social
                                        impact at the center of our work.
                                    </p>
                                </div>

                            </div>


                            <div class="zfi-principle-item">

                                <div class="zfi-principle-check">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                </div>

                                <div>
                                    <h5>
                                        Continuous Improvement
                                    </h5>

                                    <p>
                                        Learning from experience, feedback,
                                        scholarship, and collaboration to
                                        strengthen our programs and practices.
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         COMMITMENT IN PRACTICE
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    From Principles to Practice
                </span>

                <h2 class="zfi-section-title">
                    How We Put Our Commitment Into Action
                </h2>

                <p class="zfi-section-description">
                    Our commitment is reflected in the way we design
                    education, engage with partners, support learners,
                    and connect academic development with service.
                </p>

            </div>


            <div class="row">

                <div class="col-lg-7 mb-5 mb-lg-0">

                    <div class="zfi-practice-wrapper">

                        <div class="zfi-practice-item">

                            <div class="zfi-practice-number">
                                01
                            </div>

                            <div>
                                <h4>
                                    Relevant Learning
                                </h4>

                                <p>
                                    We connect academic knowledge with
                                    practical challenges facing nonprofit,
                                    philanthropic, humanitarian, and
                                    community-serving organizations.
                                </p>
                            </div>

                        </div>


                        <div class="zfi-practice-item">

                            <div class="zfi-practice-number">
                                02
                            </div>

                            <div>
                                <h4>
                                    Professional Development
                                </h4>

                                <p>
                                    We support the growth of professionals
                                    through structured learning,
                                    collaboration, reflection, and exposure
                                    to experienced scholars and practitioners.
                                </p>
                            </div>

                        </div>


                        <div class="zfi-practice-item">

                            <div class="zfi-practice-number">
                                03
                            </div>

                            <div>
                                <h4>
                                    Collaborative Partnerships
                                </h4>

                                <p>
                                    We build relationships with institutions
                                    that strengthen educational quality,
                                    expand opportunity, and support the
                                    development of future leaders.
                                </p>
                            </div>

                        </div>


                        <div class="zfi-practice-item">

                            <div class="zfi-practice-number">
                                04
                            </div>

                            <div>
                                <h4>
                                    Service-Oriented Leadership
                                </h4>

                                <p>
                                    We encourage leaders to see knowledge,
                                    professional expertise, and institutional
                                    influence as responsibilities that should
                                    ultimately serve people and communities.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-lg-4 offset-lg-1">

                    <div class="zfi-practice-side-card">

                        <div class="icon">
                            <i class="fa fa-compass" aria-hidden="true"></i>
                        </div>

                        <h3>
                            A Long-Term View of Leadership
                        </h3>

                        <p>
                            ZFI seeks to develop professionals who can
                            contribute beyond a single program or role.
                            Our goal is to strengthen the knowledge,
                            judgment, character, and professional capacity
                            required for sustained leadership and
                            responsible service.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         IMPACT STATEMENT
    ========================================================== --}}

    <section class="zfi-section zfi-bg-white">

        <div class="container">

            <div class="zfi-impact-statement">

                <div class="zfi-impact-statement-content">

                    <div class="zfi-impact-statement-icon">
                        <i class="fa fa-lightbulb-o" aria-hidden="true"></i>
                    </div>

                    <h2>
                        Knowledge Should Lead to Meaningful Impact
                    </h2>

                    <p>
                        Our commitment is to create an educational
                        environment where knowledge strengthens character,
                        professional expertise strengthens institutions,
                        and leadership contributes to the well-being of
                        communities. Through education and collaboration,
                        we aim to help prepare professionals capable of
                        creating thoughtful, ethical, and sustainable
                        social impact.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         FINAL CTA
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">

            <div class="zfi-commitment-cta">

                <div class="row align-items-center">

                    <div class="col-lg-8 mb-4 mb-lg-0">

                        <div class="zfi-commitment-cta-content">

                            <h2>
                                Learn, Lead, and Serve with Purpose
                            </h2>

                            <p>
                                Discover how Zakat Foundation Institute
                                combines education, ethical leadership,
                                professional development, and collaboration
                                to prepare individuals for meaningful service.
                            </p>

                        </div>

                    </div>


                    <div class="col-lg-4 text-lg-right">

                        <div class="zfi-commitment-cta-content">

                            <a
                                href="{{ url('/programs') }}"
                                class="zfi-cta-button"
                            >
                                Explore Our Programs

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>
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
</html>
