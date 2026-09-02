@include('layouts.home.head')

<title>Contact Us | Zakat Foundation Institute</title>

<style>
    /* =========================================================
       ZFI CONTACT PAGE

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

        --zfi-success: #4f8864;
        --zfi-error: #b54747;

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
            url("{{ asset('templates/images/banners/Contact-Us.jpeg') }}");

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
       COMMON SECTIONS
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
        max-width: 800px;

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
       CONTACT METHODS
    ========================================================== */

    .zfi-contact-methods {
        max-width: 900px;

        margin: 0 auto;
    }


    .zfi-contact-method-column {
        display: flex;
    }


    .zfi-contact-method {
        position: relative;

        width: 100%;
        height: 100%;

        display: flex;
        align-items: center;
        gap: 16px;

        padding: 22px;

        color: inherit;
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 15px;

        box-shadow:
            0 8px 25px rgba(12, 74, 121, 0.05);

        text-decoration: none !important;

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-contact-method:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow:
            0 17px 35px rgba(12, 74, 121, 0.10);
    }


    .zfi-contact-method-icon {
        width: 54px;
        height: 54px;

        flex: 0 0 54px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 12px;

        font-size: 18px;
    }


    .zfi-contact-method-icon.zfi-green {
        color: var(--zfi-primary);
        background: var(--zfi-secondary);
    }


    .zfi-contact-method-content {
        min-width: 0;

        flex: 1;
    }


    .zfi-contact-method-content small {
        display: block;

        margin-bottom: 4px;

        color: var(--zfi-accent);

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    .zfi-contact-method-content strong {
        display: block;

        margin-bottom: 3px;

        color: var(--zfi-primary);

        font-size: 15px;
        font-weight: 700;
        line-height: 1.5;

        overflow-wrap: anywhere;
    }


    .zfi-contact-method-content span {
        display: block;

        color: var(--zfi-text);

        font-size: 10px;
        line-height: 1.5;
    }


    .zfi-contact-method-arrow {
        flex-shrink: 0;

        color: var(--zfi-secondary);

        font-size: 11px;

        transition: transform 0.3s ease;
    }


    .zfi-contact-method:hover .zfi-contact-method-arrow {
        transform: translateX(4px);
    }


    /* =========================================================
       CONTACT FORM AREA
    ========================================================== */

    .zfi-contact-section {
        padding: 85px 0;

        background: var(--zfi-light);

        scroll-margin-top: 80px;
    }


    /* =========================================================
       LEFT GUIDE PANEL
    ========================================================== */

    .zfi-contact-guide {
        position: relative;

        height: 100%;

        padding: 35px 32px;

        overflow: hidden;

        background: var(--zfi-primary);

        border-radius: 20px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-contact-guide::before {
        content: "";

        position: absolute;
        top: -90px;
        right: -90px;

        width: 240px;
        height: 240px;

        background: rgba(130, 178, 149, 0.14);

        border-radius: 50%;
    }


    .zfi-contact-guide-content {
        position: relative;
        z-index: 2;
    }


    .zfi-contact-guide-label {
        display: block;

        margin-bottom: 10px;

        color: var(--zfi-secondary);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-contact-guide h2 {
        margin: 0 0 12px;

        color: var(--zfi-white);

        font-size: 30px;
        font-weight: 700;
        line-height: 1.3;
    }


    .zfi-contact-guide>.zfi-contact-guide-content>p {
        margin: 0;

        color: rgba(255, 255, 255, 0.75);

        font-size: 12px;
        line-height: 1.8;
    }


    /* =========================================================
       HELP ITEMS
    ========================================================== */

    .zfi-contact-help-list {
        display: grid;
        gap: 11px;

        margin-top: 25px;
    }


    .zfi-contact-help-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;

        padding: 14px;

        background: rgba(255, 255, 255, 0.06);

        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 11px;
    }


    .zfi-contact-help-icon {
        width: 33px;
        height: 33px;

        flex: 0 0 33px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-secondary);
        background: rgba(130, 178, 149, 0.13);

        border-radius: 8px;

        font-size: 12px;
    }


    .zfi-contact-help-content strong {
        display: block;

        margin-bottom: 3px;

        color: var(--zfi-white);

        font-size: 10px;
        font-weight: 700;
    }


    .zfi-contact-help-content span {
        display: block;

        color: rgba(255, 255, 255, 0.63);

        font-size: 9px;
        line-height: 1.6;
    }


    /* =========================================================
       PRIVACY NOTE
    ========================================================== */

    .zfi-contact-privacy {
        display: flex;
        align-items: flex-start;
        gap: 9px;

        margin-top: 22px;
        padding-top: 19px;

        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }


    .zfi-contact-privacy i {
        margin-top: 2px;

        color: var(--zfi-secondary);
    }


    .zfi-contact-privacy p {
        margin: 0;

        color: rgba(255, 255, 255, 0.60);

        font-size: 9px;
        line-height: 1.6;
    }


    /* =========================================================
       CONTACT FORM CARD
    ========================================================== */

    .zfi-contact-form-card {
        height: 100%;

        padding: 34px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 20px;

        box-shadow:
            0 15px 42px rgba(12, 74, 121, 0.08);
    }


    .zfi-contact-form-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;

        margin-bottom: 25px;
        padding-bottom: 20px;

        border-bottom: 1px solid var(--zfi-border);
    }


    .zfi-contact-form-heading .zfi-section-label {
        margin-bottom: 8px;
    }


    .zfi-contact-form-heading h2 {
        margin: 0 0 5px;

        color: var(--zfi-primary);

        font-size: 28px;
        font-weight: 700;
        line-height: 1.3;
    }


    .zfi-contact-form-heading p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 10px;
        line-height: 1.5;
    }


    .zfi-contact-form-heading-icon {
        width: 48px;
        height: 48px;

        flex: 0 0 48px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-primary);
        background: rgba(12, 74, 121, 0.07);

        border-radius: 11px;

        font-size: 16px;
    }


    /* =========================================================
       ALERTS
    ========================================================== */

    .zfi-contact-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;

        margin-bottom: 20px;
        padding: 14px 15px;

        border-radius: 10px;

        font-size: 11px;
        line-height: 1.6;
    }


    .zfi-contact-alert i {
        margin-top: 2px;
    }


    .zfi-contact-alert-success {
        color: #3e6c4d;
        background: rgba(130, 178, 149, 0.12);

        border: 1px solid rgba(130, 178, 149, 0.30);
    }


    .zfi-contact-alert-success i {
        color: var(--zfi-success);
    }


    .zfi-contact-alert-error {
        color: #8d3d3d;
        background: rgba(181, 71, 71, 0.06);

        border: 1px solid rgba(181, 71, 71, 0.20);
    }


    .zfi-contact-alert-error i {
        color: var(--zfi-error);
    }


    .zfi-contact-alert-error strong {
        display: block;

        margin-bottom: 4px;
    }


    .zfi-contact-alert-error ul {
        margin: 4px 0 0;
        padding-left: 18px;
    }


    /* =========================================================
       FORM GRID
    ========================================================== */

    .zfi-form-row {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 15px;
    }


    .zfi-form-group {
        margin-bottom: 16px;
    }


    .zfi-form-group label {
        display: block;

        margin-bottom: 7px;

        color: var(--zfi-primary);

        font-size: 10px;
        font-weight: 600;
        line-height: 1.4;
    }


    .zfi-required {
        color: var(--zfi-accent);
    }


    /* =========================================================
       FORM CONTROLS
    ========================================================== */

    .zfi-form-control-wrap {
        position: relative;
    }


    .zfi-form-control-wrap>i {
        position: absolute;

        top: 50%;
        left: 14px;

        z-index: 2;

        color: var(--zfi-secondary);

        font-size: 11px;

        transform: translateY(-50%);

        pointer-events: none;
    }


    .zfi-form-control-textarea>i {
        top: 17px;

        transform: none;
    }


    .zfi-form-control-wrap input,
    .zfi-form-control-wrap select,
    .zfi-form-control-wrap textarea {
        display: block;

        width: 100%;

        color: var(--zfi-dark);
        background: var(--zfi-light);

        border: 1px solid var(--zfi-border);
        border-radius: 9px;

        font-family: inherit;
        font-size: 11px;
        line-height: 1.5;

        outline: none;

        transition:
            border-color 0.25s ease,
            background-color 0.25s ease,
            box-shadow 0.25s ease;
    }


    .zfi-form-control-wrap input,
    .zfi-form-control-wrap select {
        height: 47px;

        padding:
            0 38px 0 39px;
    }


    .zfi-form-control-wrap textarea {
        min-height: 150px;

        padding:
            14px 14px 14px 39px;

        resize: vertical;
    }


    .zfi-form-control-wrap input::placeholder,
    .zfi-form-control-wrap textarea::placeholder {
        color: #97a3ac;
    }


    .zfi-form-control-wrap input:focus,
    .zfi-form-control-wrap select:focus,
    .zfi-form-control-wrap textarea:focus {
        background: var(--zfi-white);

        border-color: var(--zfi-secondary);

        box-shadow:
            0 0 0 3px rgba(130, 178, 149, 0.12);
    }


    /* =========================================================
       SELECT ARROW
    ========================================================== */

    .zfi-form-select select {
        appearance: none;
        -webkit-appearance: none;

        cursor: pointer;
    }


    .zfi-form-select::after {
        content: "";

        position: absolute;
        top: 50%;
        right: 15px;

        border-top: 5px solid var(--zfi-primary);
        border-right: 4px solid transparent;
        border-left: 4px solid transparent;

        transform: translateY(-50%);

        pointer-events: none;
    }


    /* =========================================================
       MESSAGE COUNTER
    ========================================================== */

    .zfi-message-counter {
        margin-top: 6px;

        color: #89959e;

        font-size: 9px;

        text-align: right;
    }


    /* =========================================================
       CONSENT
    ========================================================== */

    .zfi-contact-consent {
        display: flex;
        align-items: flex-start;
        gap: 9px;

        margin: 3px 0 20px;

        color: var(--zfi-text);

        font-size: 10px;
        line-height: 1.6;

        cursor: pointer;
    }


    .zfi-contact-consent input {
        width: 16px;
        height: 16px;

        flex: 0 0 16px;

        margin-top: 1px;

        accent-color: var(--zfi-primary);
    }


    .zfi-contact-consent strong {
        color: var(--zfi-accent);
    }


    /* =========================================================
       SUBMIT BUTTON
    ========================================================== */

    .zfi-contact-submit {
        min-width: 160px;
        min-height: 45px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;

        padding: 11px 19px;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border: 1px solid var(--zfi-primary);
        border-radius: 8px;

        font-family: inherit;
        font-size: 10px;
        font-weight: 700;

        cursor: pointer;

        box-shadow:
            0 10px 24px rgba(12, 74, 121, 0.14);

        transition:
            transform 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-contact-submit:hover {
        color: var(--zfi-white);
        background: var(--zfi-accent);

        border-color: var(--zfi-accent);

        transform: translateY(-2px);
    }


    /* =========================================================
       HONEYPOT
    ========================================================== */

    .zfi-contact-honeypot {
        position: absolute;

        left: -9999px;

        width: 1px;
        height: 1px;

        overflow: hidden;
    }


    /* =========================================================
       QUICK ACCESS
    ========================================================== */

    .zfi-resource-wrapper {
        max-width: 900px;

        margin: 0 auto;
    }


    .zfi-resource-column {
        display: flex;
    }


    .zfi-resource-card {
        width: 100%;
        height: 100%;

        display: flex;
        align-items: center;
        gap: 15px;

        padding: 21px;

        color: inherit;
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 14px;

        box-shadow:
            0 8px 25px rgba(12, 74, 121, 0.05);

        text-decoration: none !important;

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-resource-card:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow:
            0 17px 35px rgba(12, 74, 121, 0.10);
    }


    .zfi-resource-icon {
        width: 52px;
        height: 52px;

        flex: 0 0 52px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 11px;

        font-size: 17px;
    }


    .zfi-resource-icon.zfi-green {
        color: var(--zfi-primary);
        background: var(--zfi-secondary);
    }


    .zfi-resource-content {
        min-width: 0;

        flex: 1;
    }


    .zfi-resource-content small {
        display: block;

        margin-bottom: 4px;

        color: var(--zfi-accent);

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.7px;
        text-transform: uppercase;
    }


    .zfi-resource-content strong {
        display: block;

        color: var(--zfi-primary);

        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
    }


    .zfi-resource-arrow {
        color: var(--zfi-secondary);

        font-size: 11px;

        transition: transform 0.3s ease;
    }


    .zfi-resource-card:hover .zfi-resource-arrow {
        transform: translateX(4px);
    }


    /* =========================================================
       SCREEN READER
    ========================================================== */

    .sr-only {
        position: absolute !important;

        width: 1px !important;
        height: 1px !important;

        padding: 0 !important;
        margin: -1px !important;

        overflow: hidden !important;

        clip: rect(0, 0, 0, 0) !important;

        white-space: nowrap !important;

        border: 0 !important;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 991.98px) {

        .zfi-section,
        .zfi-contact-section {
            padding: 70px 0;
        }


        .zfi-contact-guide {
            margin-bottom: 30px;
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
        .zfi-contact-section {
            padding: 60px 0;
        }


        .zfi-section-heading {
            margin-bottom: 35px;
        }


        .zfi-form-row {
            grid-template-columns: 1fr;

            gap: 0;
        }


        .zfi-contact-form-card {
            padding: 28px 22px;
        }


        .zfi-contact-guide {
            padding: 30px 25px;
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
            font-size: 10px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-contact-method {
            padding: 18px;
        }


        .zfi-contact-method-icon {
            width: 46px;
            height: 46px;

            flex-basis: 46px;

            font-size: 15px;
        }


        .zfi-contact-method-content strong {
            font-size: 13px;
        }


        .zfi-contact-guide,
        .zfi-contact-form-card {
            border-radius: 15px;
        }


        .zfi-contact-guide h2 {
            font-size: 25px;
        }


        .zfi-contact-form-heading h2 {
            font-size: 24px;
        }


        .zfi-contact-form-heading-icon {
            display: none;
        }


        .zfi-contact-submit {
            width: 100%;
        }


        .zfi-resource-card {
            padding: 18px;
        }


        .zfi-resource-icon {
            width: 46px;
            height: 46px;

            flex-basis: 46px;
        }


        .zfi-resource-content strong {
            font-size: 12px;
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

        <section class="zfi-page-header" aria-labelledby="contact-page-title">

            <div class="container">

                <div class="zfi-page-header-content">


                    {{-- BREADCRUMB --}}

                    <nav class="zfi-breadcrumb" aria-label="Breadcrumb">

                        <a href="{{ url('/') }}">
                            Home
                        </a>

                        <span class="separator">
                            /
                        </span>

                        <strong>
                            Contact Us
                        </strong>

                    </nav>



                    {{-- TITLE --}}

                    <h1 id="contact-page-title">
                        Contact Us
                    </h1>


                    <p>
                        Have a question about admissions, academic
                        programs, fellowships, professional training,
                        research, or partnerships? Connect with our team
                        and we will help direct your inquiry.
                    </p>

                </div>

            </div>

        </section>



        {{-- =========================================================
         CONTACT INFORMATION
    ========================================================== --}}

        <section class="zfi-section zfi-bg-white">

            <div class="container">


                <div class="zfi-section-heading">

                    <span class="zfi-section-label">
                        We Are Here to Help
                    </span>


                    <h2 class="zfi-section-title">
                        Start a Conversation With ZFI
                    </h2>


                    <p class="zfi-section-description">
                        Contact our team directly or complete the
                        inquiry form below so your message can be
                        directed to the appropriate area.
                    </p>

                </div>



                <div class="zfi-contact-methods">

                    <div class="row">


                        {{-- =================================================
                         PHONE
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-contact-method-column
                        ">

                            <a href="tel:+13172238973" class="zfi-contact-method">

                                <span class="zfi-contact-method-icon">

                                    <i class="fa fa-phone" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-contact-method-content">

                                    <small>
                                        Call ZFI
                                    </small>


                                    <strong>
                                        +1 317 223 8973
                                    </strong>


                                    <span>
                                        Speak directly with our team
                                    </span>

                                </span>


                                <i class="
                                    fa
                                    fa-arrow-right
                                    zfi-contact-method-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>



                        {{-- =================================================
                         EMAIL
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-contact-method-column
                        ">

                            <a href="mailto:Info@zfinstitute.com" class="zfi-contact-method">

                                <span
                                    class="
                                    zfi-contact-method-icon
                                    zfi-green
                                ">

                                    <i class="fa fa-envelope" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-contact-method-content">

                                    <small>
                                        Email ZFI
                                    </small>


                                    <strong>
                                        Info@zfinstitute.com
                                    </strong>


                                    <span>
                                        Send us a direct email
                                    </span>

                                </span>


                                <i class="
                                    fa
                                    fa-arrow-right
                                    zfi-contact-method-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- =========================================================
         CONTACT FORM
    ========================================================== --}}

        <section class="zfi-contact-section" id="contact-form">

            <div class="container">

                <div class="row align-items-stretch">


                    {{-- =================================================
                     LEFT INFORMATION PANEL
                ================================================== --}}

                    <div class="col-lg-5 mb-4 mb-lg-0">

                        <aside class="zfi-contact-guide">

                            <div class="zfi-contact-guide-content">

                                <span class="zfi-contact-guide-label">
                                    How Can We Help?
                                </span>


                                <h2>
                                    Tell Us What You Need
                                </h2>


                                <p>
                                    Share a few details and select the
                                    category that best matches your inquiry.
                                    This helps our team provide a more
                                    relevant response.
                                </p>



                                {{-- =====================================
                                 HELP AREAS
                            ====================================== --}}

                                <div class="zfi-contact-help-list">


                                    {{-- PROGRAMS --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-graduation-cap" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Programs & Admissions
                                            </strong>


                                            <span>
                                                Questions about applying,
                                                requirements, or academic
                                                pathways.
                                            </span>

                                        </div>

                                    </div>



                                    {{-- FELLOWSHIP --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-certificate" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Fellowship Opportunities
                                            </strong>


                                            <span>
                                                Information about funded
                                                study opportunities and
                                                eligibility.
                                            </span>

                                        </div>

                                    </div>



                                    {{-- TRAINING --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-users" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Training & Partnerships
                                            </strong>


                                            <span>
                                                Professional development
                                                and institutional collaboration.
                                            </span>

                                        </div>

                                    </div>



                                    {{-- RESEARCH --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-book" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Research & Publications
                                            </strong>


                                            <span>
                                                Journal, research, publication,
                                                and scholarly inquiries.
                                            </span>

                                        </div>

                                    </div>

                                </div>



                                {{-- =====================================
                                 PRIVACY NOTE
                            ====================================== --}}

                                <div class="zfi-contact-privacy">

                                    <i class="fa fa-shield" aria-hidden="true"></i>


                                    <p>
                                        Your information will only be used
                                        to respond to your inquiry.
                                    </p>

                                </div>

                            </div>

                        </aside>

                    </div>



                    {{-- =================================================
                     CONTACT FORM
                ================================================== --}}

                    <div class="col-lg-7">

                        <div class="zfi-contact-form-card">


                            {{-- =========================================
                             FORM HEADING
                        ========================================== --}}

                            <div class="zfi-contact-form-heading">

                                <div>

                                    <span class="zfi-section-label">
                                        Contact Form
                                    </span>


                                    <h2>
                                        Send Us a Message
                                    </h2>


                                    <p>
                                        Fields marked with an asterisk (*)
                                        are required.
                                    </p>

                                </div>


                                <span class="zfi-contact-form-heading-icon" aria-hidden="true">

                                    <i class="fa fa-paper-plane"></i>

                                </span>

                            </div>



                            {{-- =========================================
                             SUCCESS MESSAGE
                        ========================================== --}}

                            @if (session('success'))
                                <div class="
                                    zfi-contact-alert
                                    zfi-contact-alert-success
                                "
                                    role="status">

                                    <i class="fa fa-check-circle" aria-hidden="true"></i>


                                    <span>
                                        {{ session('success') }}
                                    </span>

                                </div>
                            @endif



                            {{-- =========================================
                             VALIDATION ERRORS
                        ========================================== --}}

                            @if ($errors->any())

                                <div class="
                                    zfi-contact-alert
                                    zfi-contact-alert-error
                                "
                                    role="alert">

                                    <i class="fa fa-exclamation-circle" aria-hidden="true"></i>


                                    <div>

                                        <strong>
                                            Please review the following:
                                        </strong>


                                        <ul>

                                            @foreach ($errors->all() as $error)
                                                <li>
                                                    {{ $error }}
                                                </li>
                                            @endforeach

                                        </ul>

                                    </div>

                                </div>

                            @endif



                            {{-- =========================================
                             FORM
                        ========================================== --}}

                            <form action="{{ route('contact.submit') }}" method="POST" class="zfi-contact-form">

                                @csrf


                                {{-- =========================================================
         HONEYPOT
    ========================================================== --}}

                                <div class="zfi-contact-honeypot" aria-hidden="true">

                                    <label for="website">
                                        Website
                                    </label>

                                    <input id="website" name="website" type="text" tabindex="-1"
                                        autocomplete="off">

                                </div>


                                {{-- =========================================================
         NAME + EMAIL
    ========================================================== --}}

                                <div class="zfi-form-row">

                                    <div class="zfi-form-group">

                                        <label for="full_name">

                                            Full Name

                                            <span class="zfi-required">
                                                *
                                            </span>

                                        </label>


                                        <div class="zfi-form-control-wrap">

                                            <i class="fa fa-user" aria-hidden="true"></i>


                                            <input id="full_name" name="full_name" type="text"
                                                value="{{ old('full_name') }}" placeholder="Enter your full name"
                                                autocomplete="name" maxlength="150" required>

                                        </div>

                                    </div>


                                    <div class="zfi-form-group">

                                        <label for="email">

                                            Email Address

                                            <span class="zfi-required">
                                                *
                                            </span>

                                        </label>


                                        <div class="zfi-form-control-wrap">

                                            <i class="fa fa-envelope" aria-hidden="true"></i>


                                            <input id="email" name="email" type="email"
                                                value="{{ old('email') }}" placeholder="name@example.com"
                                                autocomplete="email" maxlength="255" required>

                                        </div>

                                    </div>

                                </div>


                                {{-- =========================================================
         PHONE + INQUIRY TYPE
    ========================================================== --}}

                                <div class="zfi-form-row">

                                    <div class="zfi-form-group">

                                        <label for="phone">
                                            Phone Number
                                        </label>


                                        <div class="zfi-form-control-wrap">

                                            <i class="fa fa-phone" aria-hidden="true"></i>


                                            <input id="phone" name="phone" type="tel"
                                                value="{{ old('phone') }}" placeholder="Include country code"
                                                autocomplete="tel" maxlength="50">

                                        </div>

                                    </div>


                                    <div class="zfi-form-group">

                                        <label for="inquiry_type">

                                            Inquiry Type

                                            <span class="zfi-required">
                                                *
                                            </span>

                                        </label>


                                        <div
                                            class="
                    zfi-form-control-wrap
                    zfi-form-select
                ">

                                            <i class="fa fa-list" aria-hidden="true"></i>


                                            <select id="inquiry_type" name="inquiry_type" required>

                                                <option value="" disabled
                                                    {{ old('inquiry_type') ? '' : 'selected' }}>
                                                    Select an inquiry type
                                                </option>


                                                <option value="admissions"
                                                    {{ old('inquiry_type') === 'admissions' ? 'selected' : '' }}>
                                                    Admissions
                                                </option>


                                                <option value="programs"
                                                    {{ old('inquiry_type') === 'programs' ? 'selected' : '' }}>
                                                    Academic Programs
                                                </option>


                                                <option value="fellowship"
                                                    {{ old('inquiry_type') === 'fellowship' ? 'selected' : '' }}>
                                                    Fellowship
                                                </option>


                                                <option value="training"
                                                    {{ old('inquiry_type') === 'training' ? 'selected' : '' }}>
                                                    Training Programs
                                                </option>


                                                <option value="research"
                                                    {{ old('inquiry_type') === 'research' ? 'selected' : '' }}>
                                                    Research & Publications
                                                </option>


                                                <option value="partnership"
                                                    {{ old('inquiry_type') === 'partnership' ? 'selected' : '' }}>
                                                    Partnership
                                                </option>


                                                <option value="technical"
                                                    {{ old('inquiry_type') === 'technical' ? 'selected' : '' }}>
                                                    Technical Support
                                                </option>


                                                <option value="other"
                                                    {{ old('inquiry_type') === 'other' ? 'selected' : '' }}>
                                                    Other
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                </div>


                                {{-- =========================================================
         SUBJECT
    ========================================================== --}}

                                <div class="zfi-form-group">

                                    <label for="subject">

                                        Subject

                                        <span class="zfi-required">
                                            *
                                        </span>

                                    </label>


                                    <div class="zfi-form-control-wrap">

                                        <i class="fa fa-pencil" aria-hidden="true"></i>


                                        <input id="subject" name="subject" type="text"
                                            value="{{ old('subject') }}" placeholder="Briefly describe your inquiry"
                                            maxlength="255" required>

                                    </div>

                                </div>


                                {{-- =========================================================
         MESSAGE
    ========================================================== --}}

                                <div class="zfi-form-group">

                                    <label for="message">

                                        Message

                                        <span class="zfi-required">
                                            *
                                        </span>

                                    </label>


                                    <div
                                        class="
                zfi-form-control-wrap
                zfi-form-control-textarea
            ">

                                        <i class="fa fa-comment" aria-hidden="true"></i>


                                        <textarea id="message" name="message" rows="6" maxlength="2000" placeholder="How can we help you?"
                                            required>{{ old('message') }}</textarea>

                                    </div>


                                    <div class="zfi-message-counter" aria-live="polite">

                                        <span id="zfi-message-count">
                                            0
                                        </span>

                                        /2000 characters

                                    </div>

                                </div>


                                {{-- =========================================================
         CONSENT
    ========================================================== --}}

                                <label class="zfi-contact-consent">

                                    <input name="consent" type="checkbox" value="1"
                                        {{ old('consent') ? 'checked' : '' }} required>

                                    <span>

                                        I consent to ZFI using this information
                                        to respond to my inquiry.

                                        <strong>
                                            *
                                        </strong>

                                    </span>

                                </label>


                                {{-- =========================================================
         SUBMIT
    ========================================================== --}}

                                <button class="zfi-contact-submit" type="submit">

                                    <span>
                                        Send Message
                                    </span>

                                    <i class="fa fa-paper-plane" aria-hidden="true"></i>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- =========================================================
         QUICK ACCESS
    ========================================================== --}}

        <section class="zfi-section zfi-bg-white">

            <div class="container">


                <div class="zfi-section-heading">

                    <span class="zfi-section-label">
                        Quick Access
                    </span>


                    <h2 class="zfi-section-title">
                        Already Part of the ZFI Community?
                    </h2>


                    <p class="zfi-section-description">
                        Access ZFI learning and academic research
                        resources directly.
                    </p>

                </div>



                <div class="zfi-resource-wrapper">

                    <div class="row">


                        {{-- =================================================
                         LMS
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-resource-column
                        ">

                            <a href="https://zfinstitute.populiweb.com/" target="_blank" rel="noopener noreferrer"
                                class="zfi-resource-card">

                                <span class="zfi-resource-icon">

                                    <i class="fa fa-laptop" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-resource-content">

                                    <small>
                                        Student & Faculty Access
                                    </small>


                                    <strong>
                                        Learning Management System
                                    </strong>

                                </span>


                                <i class="
                                    fa
                                    fa-external-link
                                    zfi-resource-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>



                        {{-- =================================================
                         LIBRARY
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-resource-column
                        ">

                            <a href="https://dtl2.libguides.com/home" target="_blank" rel="noopener noreferrer"
                                class="zfi-resource-card">

                                <span
                                    class="
                                    zfi-resource-icon
                                    zfi-green
                                ">

                                    <i class="fa fa-book" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-resource-content">

                                    <small>
                                        Academic Resources
                                    </small>


                                    <strong>
                                        Digital Library
                                    </strong>

                                </span>


                                <i class="
                                    fa
                                    fa-external-link
                                    zfi-resource-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>


    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')


    {{-- =============================================================
     MESSAGE CHARACTER COUNTER

     Only functional JavaScript required for this page.
     Scroll reveal animations removed.
============================================================= --}}

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const message =
                    document.getElementById(
                        'message'
                    );


                const counter =
                    document.getElementById(
                        'zfi-message-count'
                    );


                if (
                    message &&
                    counter
                ) {

                    function updateMessageCount() {

                        counter.textContent =
                            String(
                                message.value.length
                            );

                    }


                    message.addEventListener(
                        'input',
                        updateMessageCount
                    );


                    updateMessageCount();

                }

            }
        );
    </script>

</body>

</html>
