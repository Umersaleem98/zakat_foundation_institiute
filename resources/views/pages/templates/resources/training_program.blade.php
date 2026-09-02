@include('layouts.home.head')

<title>Training Programs | Zakat Foundation Institute</title>

<style>
    /* =========================================================
       ZFI TRAINING PROGRAMS PAGE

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
            linear-gradient(90deg,
                rgba(12, 74, 121, 0.571) 0%,
                rgba(12, 74, 121, 0.82) 48%,
                rgba(12, 74, 121, 0.40) 100%),
            url("{{ asset('templates/images/banners/Professional-Development-Training.jpeg') }}");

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
        max-width: 800px;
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
       TRAINING OVERVIEW
    ========================================================== */

    .zfi-training-overview-content p {
        margin-bottom: 17px;

        color: var(--zfi-text);

        font-size: 15px;
        line-height: 1.9;
    }


    .zfi-training-lead {
        padding-left: 17px;

        color: var(--zfi-dark) !important;

        border-left: 4px solid var(--zfi-secondary);

        font-size: 16px !important;
        font-weight: 500;
    }


    /* =========================================================
       BENEFIT CARDS
    ========================================================== */

    .zfi-benefits {
        margin-top: 28px;
    }


    .zfi-benefit-card {
        height: 100%;

        padding: 20px 18px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 13px;

        box-shadow: 0 7px 22px rgba(12, 74, 121, 0.04);
    }


    .zfi-benefit-icon {
        width: 39px;
        height: 39px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 13px;

        color: var(--zfi-primary);
        background: rgba(130, 178, 149, 0.14);

        border-radius: 10px;

        font-size: 15px;
    }


    .zfi-benefit-card strong {
        display: block;

        margin-bottom: 5px;

        color: var(--zfi-primary);

        font-size: 13px;
        font-weight: 700;
    }


    .zfi-benefit-card p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 11px;
        line-height: 1.6;
    }


    /* =========================================================
       PROFESSIONAL PANEL
    ========================================================== */

    .zfi-professional-panel {
        position: relative;

        padding: 34px 31px;

        overflow: hidden;

        background: var(--zfi-primary);

        border-radius: 20px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-professional-panel::before {
        content: "";

        position: absolute;
        top: -80px;
        right: -80px;

        width: 220px;
        height: 220px;

        background: rgba(130, 178, 149, 0.15);

        border-radius: 50%;
    }


    .zfi-professional-panel-content {
        position: relative;
        z-index: 2;
    }


    .zfi-professional-icon {
        width: 50px;
        height: 50px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 18px;

        color: var(--zfi-secondary);
        background: rgba(255, 255, 255, 0.08);

        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;

        font-size: 19px;
    }


    .zfi-professional-label {
        display: block;

        margin-bottom: 6px;

        color: var(--zfi-secondary);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-professional-panel h3 {
        margin-bottom: 12px;

        color: var(--zfi-white);

        font-size: 27px;
        font-weight: 700;
    }


    .zfi-professional-panel p {
        color: rgba(255, 255, 255, 0.80);

        font-size: 13px;
        line-height: 1.8;
    }


    .zfi-professional-list {
        list-style: none;

        margin: 20px 0 0;
        padding: 0;
    }


    .zfi-professional-list li {
        position: relative;

        margin-bottom: 10px;
        padding-left: 26px;

        color: rgba(255, 255, 255, 0.86);

        font-size: 13px;
        line-height: 1.6;
    }


    .zfi-professional-list li::before {
        content: "✓";

        position: absolute;
        left: 0;

        color: var(--zfi-secondary);

        font-weight: 700;
    }


    /* =========================================================
       TRAINING TOPICS
       3 DESKTOP
       2 TABLET
       1 MOBILE
    ========================================================== */

    .zfi-topic-column {
        display: flex;
    }


    .zfi-topic-card {
        width: 100%;
        height: 100%;

        padding: 26px 23px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 15px;

        box-shadow: 0 8px 25px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-topic-card:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 16px 32px rgba(12, 74, 121, 0.09);
    }


    .zfi-topic-icon {
        width: 43px;
        height: 43px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 17px;

        color: var(--zfi-primary);
        background: rgba(12, 74, 121, 0.07);

        border-radius: 11px;

        font-size: 16px;

        transition:
            color 0.3s ease,
            background-color 0.3s ease;
    }


    .zfi-topic-card:hover .zfi-topic-icon {
        color: var(--zfi-white);
        background: var(--zfi-primary);
    }


    .zfi-topic-card h3 {
        margin: 0 0 9px;

        color: var(--zfi-primary);

        font-size: 18px;
        font-weight: 700;
    }


    .zfi-topic-card p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;
    }


    /* =========================================================
       TRAINING TABS
    ========================================================== */

    .zfi-training-tabs {
        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 18px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-training-tabs-nav {
        display: flex;
        align-items: center;
        gap: 8px;

        padding: 10px;

        background: var(--zfi-light);

        border-bottom: 1px solid var(--zfi-border);
    }


    .zfi-training-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        min-height: 44px;

        padding: 10px 16px;

        color: var(--zfi-text);
        background: transparent;

        border: 1px solid transparent;
        border-radius: 9px;

        font-family: inherit;
        font-size: 11px;
        font-weight: 700;

        cursor: pointer;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-training-tab i {
        color: var(--zfi-secondary);
    }


    .zfi-training-tab-count {
        min-width: 22px;
        height: 22px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 0 5px;

        color: var(--zfi-primary);
        background: rgba(12, 74, 121, 0.08);

        border-radius: 20px;

        font-size: 9px;
    }


    .zfi-training-tab:hover {
        color: var(--zfi-primary);
    }


    .zfi-training-tab.is-active {
        color: var(--zfi-primary);
        background: var(--zfi-white);

        border-color: var(--zfi-border);

        box-shadow: 0 7px 18px rgba(12, 74, 121, 0.06);
    }


    .zfi-training-tab.is-active .zfi-training-tab-count {
        color: var(--zfi-white);
        background: var(--zfi-primary);
    }


    .zfi-training-panel {
        display: none;

        padding: 25px;
    }


    .zfi-training-panel.is-active {
        display: block;
    }


    /* =========================================================
       UPCOMING EMPTY STATE
    ========================================================== */

    .zfi-training-empty {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;

        padding: 32px;

        background: var(--zfi-light);

        border: 1px solid var(--zfi-border);
        border-radius: 15px;
    }


    .zfi-training-empty-icon {
        width: 120px;
        height: 120px;

        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 14px;
    }


    .zfi-training-empty-icon i {
        margin-bottom: 9px;

        color: var(--zfi-secondary);

        font-size: 29px;
    }


    .zfi-training-empty-icon span {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    .zfi-training-empty-content {
        flex: 1;
    }


    .zfi-training-empty-label {
        display: block;

        margin-bottom: 6px;

        color: var(--zfi-accent);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.9px;
        text-transform: uppercase;
    }


    .zfi-training-empty-content h3 {
        margin: 0 0 8px;

        color: var(--zfi-primary);

        font-size: 21px;
        font-weight: 700;
    }


    .zfi-training-empty-content p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;
    }


    /* =========================================================
       TRAINING TABLE
    ========================================================== */

    .zfi-table-responsive {
        width: 100%;

        overflow-x: auto;
    }


    .zfi-training-table {
        width: 100%;
        min-width: 850px;

        margin: 0;

        border-collapse: collapse;
    }


    .zfi-training-table th {
        padding: 16px 15px;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border: 0;

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;

        text-align: left;
    }


    .zfi-training-table td {
        padding: 16px 15px;

        color: var(--zfi-text);

        border-bottom: 1px solid var(--zfi-border);

        font-size: 12px;
        line-height: 1.6;

        vertical-align: middle;
    }


    .zfi-training-table tbody tr:nth-child(even) {
        background: #fafcfd;
    }


    .zfi-training-table tbody tr:hover {
        background: var(--zfi-soft-green);
    }


    .zfi-training-table tbody tr:last-child td {
        border-bottom: 0;
    }


    .zfi-training-title {
        color: var(--zfi-primary);

        font-size: 12px;
        font-weight: 700;
    }


    .zfi-training-date {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        color: var(--zfi-dark);

        font-size: 11px;
        font-weight: 600;
    }


    .zfi-training-date i {
        color: var(--zfi-secondary);
    }


    .zfi-training-time {
        display: block;

        margin-top: 4px;

        color: var(--zfi-text);

        font-size: 10px;
    }


    .zfi-training-format {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 7px 10px;

        color: var(--zfi-primary);
        background: rgba(130, 178, 149, 0.12);

        border: 1px solid rgba(130, 178, 149, 0.30);
        border-radius: 30px;

        font-size: 10px;
        font-weight: 600;
    }


    .zfi-training-format i {
        color: var(--zfi-secondary);
    }


    .zfi-training-register {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 9px 12px;

        color: var(--zfi-white) !important;
        background: var(--zfi-primary);

        border-radius: 7px;

        font-size: 9px;
        font-weight: 700;

        text-decoration: none !important;

        transition:
            background-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-training-register:hover {
        background: var(--zfi-accent);

        transform: translateY(-2px);
    }


    /* =========================================================
       TRAINERS
    ========================================================== */

    .zfi-trainer-column {
        display: flex;
    }


    .zfi-trainer-card {
        width: 100%;
        height: 100%;

        display: flex;
        flex-direction: column;

        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 17px;

        box-shadow: 0 10px 30px rgba(12, 74, 121, 0.06);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-trainer-card:hover {
        transform: translateY(-6px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 20px 40px rgba(12, 74, 121, 0.10);
    }


    .zfi-trainer-image {
        position: relative;

        width: 100%;
        height: 360px;

        overflow: hidden;

        background: #edf3f5;
    }


    .zfi-trainer-image::after {
        content: "";

        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;

        height: 4px;

        background: linear-gradient(90deg,
                var(--zfi-primary),
                var(--zfi-secondary),
                var(--zfi-accent));
    }


    .zfi-trainer-image img {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center top;

        transition: transform 0.5s ease;
    }


    .zfi-trainer-card:hover .zfi-trainer-image img {
        transform: scale(1.04);
    }


    .zfi-trainer-badge {
        position: absolute;
        left: 18px;
        bottom: 18px;
        z-index: 3;

        padding: 7px 11px;

        color: var(--zfi-white);
        background: var(--zfi-accent);

        border-radius: 30px;

        font-size: 8px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }


    .zfi-trainer-content {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 25px 23px;
    }


    .zfi-trainer-role {
        display: block;

        margin-bottom: 7px;

        color: var(--zfi-accent);

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.7px;
        line-height: 1.5;
        text-transform: uppercase;
    }


    .zfi-trainer-content h3 {
        margin: 0 0 10px;

        color: var(--zfi-primary);

        font-size: 21px;
        font-weight: 700;
    }


    .zfi-trainer-content p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;
    }


    .zfi-trainer-expertise {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;

        margin-top: 18px;
    }


    .zfi-trainer-expertise span {
        padding: 6px 9px;

        color: var(--zfi-primary);
        background: var(--zfi-light);

        border: 1px solid var(--zfi-border);
        border-radius: 30px;

        font-size: 8px;
        font-weight: 600;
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
        max-width: 700px;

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

    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-professional-panel {
            margin-top: 35px;
        }


        .zfi-trainer-image {
            height: 400px;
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


        .zfi-training-tabs-nav {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }


        .zfi-training-tab {
            width: 100%;
        }


        .zfi-training-panel {
            padding: 18px;
        }


        .zfi-training-empty {
            align-items: flex-start;
            flex-direction: column;
        }


        .zfi-training-empty-icon {
            width: 100%;
            height: 110px;
        }


        .zfi-trainer-image {
            height: 390px;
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


        .zfi-professional-panel,
        .zfi-topic-card,
        .zfi-training-tabs,
        .zfi-trainer-card {
            border-radius: 14px;
        }


        .zfi-training-tabs-nav {
            grid-template-columns: 1fr;
        }


        .zfi-trainer-image {
            height: 350px;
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

        <section class="zfi-page-header" aria-labelledby="training-page-title">

            <div class="container">

                <div class="zfi-page-header-content">

                    <nav class="zfi-breadcrumb" aria-label="Breadcrumb">

                        <a href="{{ url('/') }}">
                            Home
                        </a>

                        <span class="separator">
                            /
                        </span>

                        <strong>
                            Training Programs
                        </strong>

                    </nav>


                    <h1 id="training-page-title">
                        Training Programs
                    </h1>


                    <p>
                        Accessible, expert-led learning experiences that
                        help educators, nonprofit professionals, and
                        organizational leaders strengthen relevant
                        professional capabilities from anywhere in the world.
                    </p>

                </div>

            </div>

        </section>



        {{-- =========================================================
         TRAINING OVERVIEW
    ========================================================== --}}

        <section class="zfi-section zfi-bg-white" id="training-overview">

            <div class="container">

                <div class="row align-items-start">


                    {{-- LEFT CONTENT --}}

                    <div class="col-lg-7">

                        <div class="zfi-training-overview-content">

                            <span class="zfi-section-label">
                                Our Training Programs
                            </span>


                            <h2 class="zfi-section-title">
                                High-Impact Learning, Wherever You Are
                            </h2>


                            <p class="zfi-training-lead">
                                ZFI training programs bring focused
                                professional learning directly to educators,
                                nonprofit professionals, and organizational
                                leaders without geographical limits.
                            </p>


                            <p>
                                Every program combines expert instruction
                                with interactive learning, practical examples,
                                and opportunities to apply new knowledge.
                                Sessions are designed around current needs in
                                education, humanitarian practice, nonprofit
                                leadership, and organizational development.
                            </p>



                            {{-- BENEFITS --}}

                            <div class="zfi-benefits">

                                <div class="row">


                                    <div class="col-md-4 mb-3">

                                        <div class="zfi-benefit-card">

                                            <div class="zfi-benefit-icon">
                                                <i class="fa fa-laptop"></i>
                                            </div>

                                            <strong>
                                                Accessible Delivery
                                            </strong>

                                            <p>
                                                Learn without geographical barriers.
                                            </p>

                                        </div>

                                    </div>


                                    <div class="col-md-4 mb-3">

                                        <div class="zfi-benefit-card">

                                            <div class="zfi-benefit-icon">
                                                <i class="fa fa-comments"></i>
                                            </div>

                                            <strong>
                                                Interactive Sessions
                                            </strong>

                                            <p>
                                                Engage directly with experts and peers.
                                            </p>

                                        </div>

                                    </div>


                                    <div class="col-md-4 mb-3">

                                        <div class="zfi-benefit-card">

                                            <div class="zfi-benefit-icon">
                                                <i class="fa fa-briefcase"></i>
                                            </div>

                                            <strong>
                                                Practical Application
                                            </strong>

                                            <p>
                                                Apply learning in professional contexts.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- RIGHT PANEL --}}

                    <div class="col-lg-5">

                        <aside class="zfi-professional-panel">

                            <div class="zfi-professional-panel-content">

                                <div class="zfi-professional-icon">

                                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>

                                </div>


                                <span class="zfi-professional-label">
                                    Designed for Professionals
                                </span>


                                <h3>
                                    Learn. Apply. Lead.
                                </h3>


                                <p>
                                    Develop relevant capabilities through
                                    learning experiences shaped by academic
                                    knowledge and real-world practice.
                                </p>


                                <ul class="zfi-professional-list">

                                    <li>
                                        Expert-led instruction
                                    </li>

                                    <li>
                                        Current sector topics
                                    </li>

                                    <li>
                                        Flexible participation
                                    </li>

                                    <li>
                                        Competency-focused development
                                    </li>

                                </ul>

                            </div>

                        </aside>

                    </div>

                </div>

            </div>

        </section>



        {{-- =========================================================
         TRAINING TOPICS
    ========================================================== --}}

        <section class="zfi-section zfi-bg-light">

            <div class="container">

                <div class="zfi-section-heading">

                    <span class="zfi-section-label">
                        Areas of Learning
                    </span>


                    <h2 class="zfi-section-title">
                        Training Topics That Meet Evolving Needs
                    </h2>


                    <p class="zfi-section-description">
                        Programs address relevant educational,
                        humanitarian, organizational, and professional
                        priorities with content designed for practical use.
                    </p>

                </div>



                <div class="row">


                    {{-- LEADERSHIP --}}

                    <div class="col-lg-4 col-md-6 mb-4 zfi-topic-column">

                        <article class="zfi-topic-card">

                            <div class="zfi-topic-icon">
                                <i class="fa fa-users"></i>
                            </div>


                            <h3>
                                Leadership
                            </h3>


                            <p>
                                Strengthen ethical decision-making,
                                team direction, and organizational leadership.
                            </p>

                        </article>

                    </div>



                    {{-- PEDAGOGY --}}

                    <div class="col-lg-4 col-md-6 mb-4 zfi-topic-column">

                        <article class="zfi-topic-card">

                            <div class="zfi-topic-icon">
                                <i class="fa fa-book"></i>
                            </div>


                            <h3>
                                Pedagogy
                            </h3>


                            <p>
                                Develop effective, inclusive, and
                                learner-centered teaching approaches.
                            </p>

                        </article>

                    </div>



                    {{-- CURRICULUM DESIGN --}}

                    <div class="col-lg-4 col-md-6 mb-4 zfi-topic-column">

                        <article class="zfi-topic-card">

                            <div class="zfi-topic-icon">
                                <i class="fa fa-sitemap"></i>
                            </div>


                            <h3>
                                Curriculum Design
                            </h3>


                            <p>
                                Create coherent curricula aligned with
                                learning goals and professional outcomes.
                            </p>

                        </article>

                    </div>



                    {{-- TECHNOLOGY --}}

                    <div class="col-lg-4 col-md-6 mb-4 zfi-topic-column">

                        <article class="zfi-topic-card">

                            <div class="zfi-topic-icon">
                                <i class="fa fa-laptop"></i>
                            </div>


                            <h3>
                                Instructional Technology
                            </h3>


                            <p>
                                Use appropriate learning technologies to
                                improve access, participation, and engagement.
                            </p>

                        </article>

                    </div>



                    {{-- ASSESSMENT --}}

                    <div class="col-lg-4 col-md-6 mb-4 zfi-topic-column">

                        <article class="zfi-topic-card">

                            <div class="zfi-topic-icon">
                                <i class="fa fa-check-square"></i>
                            </div>


                            <h3>
                                Assessment Practices
                            </h3>


                            <p>
                                Design meaningful assessments that measure
                                learning and support continuous improvement.
                            </p>

                        </article>

                    </div>



                    {{-- COMPETENCY --}}

                    <div class="col-lg-4 col-md-6 mb-4 zfi-topic-column">

                        <article class="zfi-topic-card">

                            <div class="zfi-topic-icon">
                                <i class="fa fa-certificate"></i>
                            </div>


                            <h3>
                                Competency Development
                            </h3>


                            <p>
                                Build professional capabilities connected
                                to roles, standards, and evolving sector needs.
                            </p>

                        </article>

                    </div>

                </div>

            </div>

        </section>



        {{-- =========================================================
         UPCOMING / PREVIOUS TRAINING
    ========================================================== --}}

        <section class="zfi-section zfi-bg-white" id="upcoming-trainings">

            <div class="container">

                <div class="zfi-section-heading">

                    <span class="zfi-section-label">
                        Training Schedule
                    </span>


                    <h2 class="zfi-section-title">
                        Upcoming & Previous Trainings
                    </h2>


                    <p class="zfi-section-description">
                        Review upcoming professional-development
                        opportunities or explore previously delivered
                        ZFI training sessions.
                    </p>

                </div>



                <div class="zfi-training-tabs">


                    {{-- TAB NAVIGATION --}}

                    <div class="zfi-training-tabs-nav" role="tablist" aria-label="Training schedules">

                        <button class="zfi-training-tab is-active" id="zfi-upcoming-tab" type="button" role="tab"
                            aria-selected="true" aria-controls="zfi-upcoming-panel"
                            data-training-tab="zfi-upcoming-panel">

                            <i class="fa fa-calendar-plus-o"></i>

                            Upcoming Trainings

                            <span class="zfi-training-tab-count">
                                0
                            </span>

                        </button>


                        <button class="zfi-training-tab" id="zfi-previous-tab" type="button" role="tab"
                            aria-selected="false" aria-controls="zfi-previous-panel"
                            data-training-tab="zfi-previous-panel" tabindex="-1">

                            <i class="fa fa-history"></i>

                            Previous Trainings

                            <span class="zfi-training-tab-count">
                                4
                            </span>

                        </button>

                    </div>



                    {{-- =================================================
                     UPCOMING PANEL
                ================================================== --}}

                    <div class="zfi-training-panel is-active" id="zfi-upcoming-panel" role="tabpanel"
                        aria-labelledby="zfi-upcoming-tab">

                        <div class="zfi-training-empty">


                            <div class="zfi-training-empty-icon">

                                <i class="fa fa-calendar"></i>

                                <span>
                                    Coming Soon
                                </span>

                            </div>


                            <div class="zfi-training-empty-content">

                                <span class="zfi-training-empty-label">
                                    Schedule in Development
                                </span>


                                <h3>
                                    Our Next Training Series Will Be Announced Soon
                                </h3>


                                <p>
                                    We are preparing the next set of
                                    expert-led professional development
                                    sessions. Contact ZFI for information
                                    about future dates or organizational
                                    training opportunities.
                                </p>

                            </div>


                            <a href="{{ url('/contact') }}" class="zfi-button zfi-button-primary">

                                Contact ZFI

                                <i class="fa fa-arrow-right"></i>

                            </a>

                        </div>

                    </div>



                    {{-- =================================================
                     PREVIOUS PANEL
                ================================================== --}}

                    <div class="zfi-training-panel" id="zfi-previous-panel" role="tabpanel"
                        aria-labelledby="zfi-previous-tab" hidden>

                        <div class="zfi-table-responsive">

                            <table class="zfi-training-table">

                                <thead>

                                    <tr>

                                        <th>
                                            #
                                        </th>

                                        <th>
                                            Training Title
                                        </th>

                                        <th>
                                            Date & Time
                                        </th>

                                        <th>
                                            Format
                                        </th>

                                        <th>
                                            Registration
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                    {{-- TRAINING 01 --}}

                                    <tr>

                                        <td>
                                            01
                                        </td>


                                        <td>

                                            <span class="zfi-training-title">
                                                Essentials of Volunteer Coordination
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-date">

                                                <i class="fa fa-calendar-o"></i>

                                                Feb 13–14, 2026

                                            </span>


                                            <span class="zfi-training-time">
                                                9:00 AM–1:00 PM EST
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-format">

                                                <i class="fa fa-video-camera"></i>

                                                Live Online

                                            </span>

                                        </td>


                                        <td>

                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSf8z0ZyG71xjuvzWy2GQajzGpjb151Z-iJPiMRUJi3U-7VOxg/viewform?usp=publish-editor"
                                                target="_blank" rel="noopener noreferrer"
                                                class="zfi-training-register">

                                                View Link

                                                <i class="fa fa-external-link"></i>

                                            </a>

                                        </td>

                                    </tr>



                                    {{-- TRAINING 02 --}}

                                    <tr>

                                        <td>
                                            02
                                        </td>


                                        <td>

                                            <span class="zfi-training-title">
                                                Where Does Muslim Philanthropy Fit?
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-date">

                                                <i class="fa fa-calendar-o"></i>

                                                April 15, 2026

                                            </span>


                                            <span class="zfi-training-time">
                                                10:00 AM EST
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-format">

                                                <i class="fa fa-video-camera"></i>

                                                Live Online

                                            </span>

                                        </td>


                                        <td>

                                            <a href="https://us06web.zoom.us/meeting/register/JKsoSlyySPGEcAvSxbHhIg"
                                                target="_blank" rel="noopener noreferrer"
                                                class="zfi-training-register">

                                                View Link

                                                <i class="fa fa-external-link"></i>

                                            </a>

                                        </td>

                                    </tr>



                                    {{-- TRAINING 03 --}}

                                    <tr>

                                        <td>
                                            03
                                        </td>


                                        <td>

                                            <span class="zfi-training-title">
                                                Philanthropy in Africa
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-date">

                                                <i class="fa fa-calendar-o"></i>

                                                May 6, 2026

                                            </span>


                                            <span class="zfi-training-time">
                                                10:00 AM EST
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-format">

                                                <i class="fa fa-video-camera"></i>

                                                Live Online

                                            </span>

                                        </td>


                                        <td>

                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeK8iM4DEBxkzsI8nEsZGezwpvvylUWdWkVX9IevIr6Ha1DYg/viewform"
                                                target="_blank" rel="noopener noreferrer"
                                                class="zfi-training-register">

                                                View Link

                                                <i class="fa fa-external-link"></i>

                                            </a>

                                        </td>

                                    </tr>



                                    {{-- TRAINING 04 --}}

                                    <tr>

                                        <td>
                                            04
                                        </td>


                                        <td>

                                            <span class="zfi-training-title">
                                                The Humanitarian Reset Agenda
                                                and Muslim Philanthropy
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-date">

                                                <i class="fa fa-calendar-o"></i>

                                                July 14, 2026

                                            </span>


                                            <span class="zfi-training-time">
                                                10:00 AM EST
                                            </span>

                                        </td>


                                        <td>

                                            <span class="zfi-training-format">

                                                <i class="fa fa-globe"></i>

                                                Online

                                            </span>

                                        </td>


                                        <td>

                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeK8iM4DEBxkzsI8nEsZGezwpvvylUWdWkVX9IevIr6Ha1DYg/viewform"
                                                target="_blank" rel="noopener noreferrer"
                                                class="zfi-training-register">

                                                View Link

                                                <i class="fa fa-external-link"></i>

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



        {{-- =========================================================
         TRAINERS
    ========================================================== --}}

        <section class="zfi-section zfi-bg-light">

            <div class="container">

                <div class="zfi-section-heading">

                    <span class="zfi-section-label">
                        Meet Our Trainers
                    </span>


                    <h2 class="zfi-section-title">
                        Expertise Informed by Research & Practice
                    </h2>


                    <p class="zfi-section-description">
                        ZFI trainers combine academic insight with
                        extensive humanitarian, professional, and
                        sector-specific experience.
                    </p>

                </div>



                <div class="row justify-content-center">


                    {{-- TRAINER 01 --}}

                    <div class="col-lg-5 col-md-6 mb-4 zfi-trainer-column">

                        <article class="zfi-trainer-card">

                            <div class="zfi-trainer-image">

                                <img src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/images-3.png"
                                    alt="Selman Kesgin" loading="lazy">


                                <span class="zfi-trainer-badge">
                                    Research & Development
                                </span>

                            </div>


                            <div class="zfi-trainer-content">

                                <span class="zfi-trainer-role">
                                    Director of Research and Professional Development
                                </span>


                                <h3>
                                    Selman Kesgin
                                </h3>


                                <p>
                                    A humanitarian researcher and practitioner
                                    specializing in philanthropy, volunteering,
                                    migration, disasters, and humanitarian action.
                                </p>


                                <div class="zfi-trainer-expertise">

                                    <span>
                                        Migration
                                    </span>

                                    <span>
                                        Humanitarian Action
                                    </span>

                                    <span>
                                        Research
                                    </span>

                                </div>

                            </div>

                        </article>

                    </div>



                    {{-- TRAINER 02 --}}

                    <div class="col-lg-5 col-md-6 mb-4 zfi-trainer-column">

                        <article class="zfi-trainer-card">

                            <div class="zfi-trainer-image">

                                <img src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Dr-Amjad-M-Saleem.png"
                                    alt="Dr. Amjad Saleem" loading="lazy">


                                <span class="zfi-trainer-badge">
                                    Humanitarian Studies
                                </span>

                            </div>


                            <div class="zfi-trainer-content">

                                <span class="zfi-trainer-role">
                                    Assistant Professor, Humanitarian Studies
                                </span>


                                <h3>
                                    Dr. Amjad Saleem
                                </h3>


                                <p>
                                    A humanitarian leader with more than
                                    20 years of experience in peacebuilding,
                                    interfaith dialogue, youth engagement,
                                    education development, and social entrepreneurship.
                                </p>


                                <div class="zfi-trainer-expertise">

                                    <span>
                                        Peacebuilding
                                    </span>

                                    <span>
                                        Leadership
                                    </span>

                                    <span>
                                        Youth Engagement
                                    </span>

                                </div>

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
                            Build Professional Capacity
                        </span>


                        <h2>
                            Bring Focused Learning to Your Organization
                        </h2>


                        <p>
                            Connect with ZFI to discuss future training,
                            customized learning opportunities, and
                            professional-development needs for your team
                            or organization.
                        </p>

                    </div>


                    <a href="{{ url('/contact') }}" class="zfi-button zfi-button-primary">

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


    {{-- =============================================================
     TRAINING TAB FUNCTIONALITY
============================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tabs =
                document.querySelectorAll('.zfi-training-tab');

            const panels =
                document.querySelectorAll('.zfi-training-panel');


            function activateTrainingTab(selectedTab) {

                const targetId =
                    selectedTab.dataset.trainingTab;


                tabs.forEach(function(tab) {

                    const isSelected =
                        tab === selectedTab;


                    tab.classList.toggle(
                        'is-active',
                        isSelected
                    );


                    tab.setAttribute(
                        'aria-selected',
                        isSelected ? 'true' : 'false'
                    );


                    tab.setAttribute(
                        'tabindex',
                        isSelected ? '0' : '-1'
                    );

                });


                panels.forEach(function(panel) {

                    const isSelected =
                        panel.id === targetId;


                    panel.classList.toggle(
                        'is-active',
                        isSelected
                    );


                    panel.hidden = !isSelected;

                });

            }


            tabs.forEach(function(tab, index) {

                tab.addEventListener(
                    'click',
                    function() {

                        activateTrainingTab(tab);

                    }
                );


                tab.addEventListener(
                    'keydown',
                    function(event) {

                        if (
                            event.key !== 'ArrowLeft' &&
                            event.key !== 'ArrowRight'
                        ) {
                            return;
                        }


                        event.preventDefault();


                        const direction =
                            event.key === 'ArrowRight' ?
                            1 :
                            -1;


                        const nextIndex =
                            (
                                index +
                                direction +
                                tabs.length
                            ) % tabs.length;


                        activateTrainingTab(
                            tabs[nextIndex]
                        );


                        tabs[nextIndex].focus();

                    }
                );

            });

        });
    </script>

</body>

</html>
