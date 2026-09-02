@include('layouts.home.head')

<title>ZFI Muslim Philanthropy and Humanitarian Studies Fellowship</title>

<style>

    /* =========================================================
       ZFI FELLOWSHIP PAGE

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
            url("{{ asset('templates/images/banners/fellowship.jpeg') }}");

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
        max-width: 950px;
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
        max-width: 950px;

        margin: 0 0 15px;

        color: var(--zfi-white);

        font-size: clamp(34px, 5vw, 55px);
        font-weight: 700;
        line-height: 1.1;
    }


    .zfi-page-header p {
        max-width: 760px;

        margin: 0;

        color: rgba(255, 255, 255, 0.88);

        font-size: 17px;
        line-height: 1.7;
    }


    /* =========================================================
       STICKY NAVIGATION
    ========================================================== */

    .zfi-program-nav-wrapper {
        position: sticky;
        top: 0;
        z-index: 100;

        background: rgba(255, 255, 255, 0.97);

        border-bottom: 1px solid var(--zfi-border);

        box-shadow: 0 5px 18px rgba(12, 74, 121, 0.05);

        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }


    .zfi-program-nav {
        display: flex;
        align-items: center;
        gap: 6px;

        margin: 0;
        padding: 10px 0;

        overflow-x: auto;

        scrollbar-width: thin;
    }


    .zfi-program-nav a {
        flex: 0 0 auto;

        padding: 9px 13px;

        color: var(--zfi-text);

        border-radius: 7px;

        font-size: 12px;
        font-weight: 600;

        text-decoration: none;

        transition:
            color 0.3s ease,
            background-color 0.3s ease;
    }


    .zfi-program-nav a:hover {
        color: var(--zfi-primary);
        background: var(--zfi-light);
    }


    /* =========================================================
       COMMON SECTION
    ========================================================== */

    .zfi-section {
        padding: 85px 0;

        scroll-margin-top: 80px;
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
            background-color 0.3s ease,
            border-color 0.3s ease,
            color 0.3s ease;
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
       INTRODUCTION
    ========================================================== */

    .zfi-intro-content p {
        margin-bottom: 18px;

        color: var(--zfi-text);

        font-size: 15px;
        line-height: 1.9;
    }


    /* =========================================================
       INTRO CALLOUT
    ========================================================== */

    .zfi-callout-card {
        position: relative;

        padding: 34px 31px;

        overflow: hidden;

        background: var(--zfi-primary);

        border-radius: 20px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-callout-card::before {
        content: "";

        position: absolute;
        right: -80px;
        top: -80px;

        width: 220px;
        height: 220px;

        background: rgba(130, 178, 149, 0.15);

        border-radius: 50%;
    }


    .zfi-callout-content {
        position: relative;
        z-index: 2;
    }


    .zfi-callout-label {
        display: inline-block;

        margin-bottom: 15px;

        color: var(--zfi-secondary);

        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-callout-card h3 {
        margin-bottom: 15px;

        color: var(--zfi-white);

        font-size: 25px;
        font-weight: 700;
        line-height: 1.4;
    }


    .zfi-callout-card p {
        color: rgba(255, 255, 255, 0.82);

        font-size: 13px;
        line-height: 1.8;
    }


    .zfi-callout-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;

        margin-top: 22px;
    }


    .zfi-callout-card .zfi-button-primary {
        color: var(--zfi-primary) !important;
        background: var(--zfi-secondary);

        border-color: var(--zfi-secondary);
    }


    .zfi-callout-card .zfi-button-primary:hover {
        background: var(--zfi-white);

        border-color: var(--zfi-white);
    }


    .zfi-callout-card .zfi-button-outline {
        color: var(--zfi-white) !important;
        background: transparent;

        border-color: rgba(255, 255, 255, 0.45);
    }


    .zfi-callout-card .zfi-button-outline:hover {
        color: var(--zfi-primary) !important;
        background: var(--zfi-white);

        border-color: var(--zfi-white);
    }


    /* =========================================================
       PARTNER CARDS
    ========================================================== */

    .zfi-partner-card {
        height: 100%;

        padding: 25px 22px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 15px;

        box-shadow: 0 8px 25px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-partner-card:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 16px 32px rgba(12, 74, 121, 0.09);
    }


    .zfi-partner-code {
        width: 44px;
        height: 44px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 17px;

        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-radius: 11px;

        font-size: 11px;
        font-weight: 700;
    }


    .zfi-partner-card h3 {
        margin-bottom: 8px;

        color: var(--zfi-primary);

        font-size: 17px;
        font-weight: 700;
        line-height: 1.45;
    }


    .zfi-partner-card p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.7;
    }


    /* =========================================================
       FEATURE CARDS
    ========================================================== */

    .zfi-feature-card {
        height: 100%;

        padding: 26px 22px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 15px;

        box-shadow: 0 8px 25px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-feature-card:hover {
        transform: translateY(-5px);

        border-color: rgba(130, 178, 149, 0.65);

        box-shadow: 0 16px 32px rgba(12, 74, 121, 0.09);
    }


    .zfi-feature-number {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 17px;

        color: var(--zfi-white);
        background: var(--zfi-secondary);

        border-radius: 11px;

        font-size: 11px;
        font-weight: 700;
    }


    .zfi-feature-card h3 {
        margin-bottom: 9px;

        color: var(--zfi-primary);

        font-size: 17px;
        font-weight: 700;
    }


    .zfi-feature-card p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.7;
    }


    /* =========================================================
       PATHWAY TABS
    ========================================================== */

    .zfi-path-tabs {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 9px;

        margin-bottom: 30px;
    }


    .zfi-path-tab {
        padding: 11px 20px;

        color: var(--zfi-text);
        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 8px;

        font-family: inherit;
        font-size: 12px;
        font-weight: 700;

        cursor: pointer;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-path-tab:hover {
        color: var(--zfi-primary);

        border-color: var(--zfi-secondary);

        transform: translateY(-2px);
    }


    .zfi-path-tab.is-active {
        color: var(--zfi-white);
        background: var(--zfi-primary);

        border-color: var(--zfi-primary);
    }


    .zfi-path-panel {
        display: none;
    }


    .zfi-path-panel.is-active {
        display: block;
    }


    /* =========================================================
       INFORMATION PANELS
    ========================================================== */

    .zfi-info-card {
        height: 100%;

        padding: 29px 27px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 17px;

        box-shadow: 0 10px 30px rgba(12, 74, 121, 0.05);
    }


    .zfi-info-card h3 {
        margin-bottom: 11px;

        color: var(--zfi-primary);

        font-size: 20px;
        font-weight: 700;
    }


    .zfi-info-card p {
        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.75;
    }


    /* =========================================================
       CREDENTIALS
    ========================================================== */

    .zfi-credentials {
        margin-top: 18px;
    }


    .zfi-credential {
        margin-bottom: 10px;
        padding: 14px 16px;

        color: var(--zfi-dark);
        background: #f0f5f8;

        border-radius: 10px;

        font-size: 13px;
        font-weight: 600;
        line-height: 1.65;
    }


    .zfi-credential:last-child {
        margin-bottom: 0;
    }


    .zfi-credential strong {
        color: var(--zfi-accent);
    }


    /* =========================================================
       CHECKLIST
    ========================================================== */

    .zfi-checklist {
        list-style: none;

        margin: 17px 0 0;
        padding: 0;
    }


    .zfi-checklist li {
        position: relative;

        margin-bottom: 11px;
        padding: 14px 15px 14px 45px;

        color: var(--zfi-text);
        background: var(--zfi-light);

        border-radius: 10px;

        font-size: 13px;
        line-height: 1.7;
    }


    .zfi-checklist li:last-child {
        margin-bottom: 0;
    }


    .zfi-checklist li::before {
        content: "✓";

        position: absolute;
        left: 15px;
        top: 15px;

        width: 21px;
        height: 21px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-white);
        background: var(--zfi-secondary);

        border-radius: 50%;

        font-size: 11px;
        font-weight: 700;
    }


    /* =========================================================
       TABLES
    ========================================================== */

    .zfi-table-card {
        overflow: hidden;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 17px;

        box-shadow: var(--zfi-shadow);
    }


    .zfi-table-responsive {
        width: 100%;

        overflow-x: auto;
    }


    .zfi-table {
        width: 100%;
        min-width: 850px;

        margin: 0;

        border-collapse: collapse;
    }


    .zfi-table thead {
        background: var(--zfi-primary);
    }


    .zfi-table th {
        padding: 15px 16px;

        color: var(--zfi-white);

        border: 0;

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;

        vertical-align: middle;
    }


    .zfi-table td {
        padding: 15px 16px;

        color: var(--zfi-text);

        border-bottom: 1px solid var(--zfi-border);

        font-size: 12px;
        line-height: 1.6;

        vertical-align: top;
    }


    .zfi-table tbody tr:nth-child(even) {
        background: #fafcfd;
    }


    .zfi-table tbody tr:hover {
        background: var(--zfi-soft-green);
    }


    .zfi-table tbody tr:last-child td {
        border-bottom: 0;
    }


    .zfi-table-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;

        padding: 17px 19px;

        color: var(--zfi-primary);
        background: #f0f5f8;

        border-top: 1px solid var(--zfi-border);

        font-size: 12px;
        font-weight: 700;
    }


    .zfi-table-yes {
        color: var(--zfi-secondary) !important;

        font-weight: 700;
    }


    .zfi-table-no {
        color: #9ba7af !important;
    }


    /* =========================================================
       IMPORTANT NOTICE
    ========================================================== */

    .zfi-important-note {
        margin-top: 18px;
        padding: 16px 18px;

        color: #765622;
        background: #fff9ea;

        border: 1px solid #ead8a8;
        border-radius: 11px;

        font-size: 12px;
        line-height: 1.7;
    }


    .zfi-important-note strong {
        color: var(--zfi-accent);
    }


    /* =========================================================
       FAQ
    ========================================================== */

    .zfi-faq-wrapper {
        max-width: 950px;

        margin: 0 auto;
    }


    .zfi-faq-item {
        overflow: hidden;

        margin-bottom: 13px;

        background: var(--zfi-white);

        border: 1px solid var(--zfi-border);
        border-radius: 13px;

        box-shadow: 0 7px 22px rgba(12, 74, 121, 0.04);
    }


    .zfi-faq-item summary {
        position: relative;

        padding: 19px 55px 19px 21px;

        color: var(--zfi-primary);

        font-size: 14px;
        font-weight: 700;

        cursor: pointer;
        list-style: none;
    }


    .zfi-faq-item summary::-webkit-details-marker {
        display: none;
    }


    .zfi-faq-item summary::after {
        content: "+";

        position: absolute;
        top: 14px;
        right: 18px;

        width: 32px;
        height: 32px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-primary);
        background: var(--zfi-light);

        border-radius: 50%;

        font-size: 18px;
    }


    .zfi-faq-item[open] summary::after {
        content: "−";

        color: var(--zfi-white);
        background: var(--zfi-primary);
    }


    .zfi-faq-answer {
        padding: 0 21px 20px;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.8;
    }


    .zfi-faq-answer a {
        color: var(--zfi-primary);

        font-weight: 700;

        text-decoration: none;
    }


    .zfi-faq-answer a:hover {
        color: var(--zfi-accent);
    }


    /* =========================================================
       FINAL CTA
    ========================================================== */

    .zfi-final-application {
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


        .zfi-callout-card {
            margin-top: 35px;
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
            font-size: 35px;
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


        .zfi-info-card {
            padding: 25px 21px;
        }


        .zfi-callout-card {
            padding: 28px 23px;
        }


        .zfi-path-tabs {
            flex-direction: column;
        }


        .zfi-path-tab {
            width: 100%;
        }


        .zfi-final-application {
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
            font-size: 29px;
        }


        .zfi-breadcrumb {
            font-size: 10px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-partner-card,
        .zfi-feature-card,
        .zfi-info-card,
        .zfi-table-card {
            border-radius: 13px;
        }


        .zfi-callout-actions {
            flex-direction: column;
        }


        .zfi-callout-actions .zfi-button {
            width: 100%;
        }

    }



    /* =========================================================
       READABILITY & LAYOUT ENHANCEMENTS
       Matches the Graduate Certificate, M.A. and Doctorate pages
    ========================================================== */

    :root {
        --zfi-text: #566572;
        --zfi-muted: #74818c;
        --zfi-border: #e4e9ed;
        --zfi-shadow: 0 14px 38px rgba(12, 74, 121, 0.07);
        --zfi-shadow-hover: 0 20px 45px rgba(12, 74, 121, 0.11);
    }

    body {
        color: var(--zfi-text);
        background: var(--zfi-white);
    }

    .zfi-breadcrumb {
        margin-bottom: 20px;
        padding: 9px 17px;
        font-size: 13px;
        line-height: 1.4;
    }

    .zfi-page-header h1 {
        margin-bottom: 17px;
        line-height: 1.13;
        letter-spacing: -0.4px;
    }

    .zfi-page-header p {
        color: rgba(255, 255, 255, 0.90);
        font-size: 17px;
        line-height: 1.8;
    }

    .zfi-program-nav-wrapper {
        top: 76px;
        box-shadow: 0 6px 18px rgba(12, 74, 121, 0.06);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .zfi-program-nav {
        gap: 7px;
        padding: 12px 0;
    }

    .zfi-program-nav a {
        min-height: 40px;
        padding: 9px 15px;
        font-size: 13px;
        line-height: 1.3;
    }

    .zfi-section {
        padding: 88px 0;
        scroll-margin-top: 145px;
    }

    .zfi-section-heading {
        margin-bottom: 48px;
    }

    .zfi-section-label {
        font-size: 13px;
        line-height: 1.4;
        letter-spacing: 1.2px;
    }

    .zfi-section-title {
        font-size: clamp(31px, 4vw, 43px);
        line-height: 1.24;
        letter-spacing: -0.25px;
    }

    .zfi-section-description {
        max-width: 770px;
        margin-left: auto;
        margin-right: auto;
        font-size: 16px;
        line-height: 1.85;
    }

    .zfi-button {
        min-height: 47px;
        padding: 12px 20px;
        font-size: 13px;
        line-height: 1.3;
    }

    .zfi-button-primary:hover {
        box-shadow: 0 10px 24px rgba(156, 14, 37, 0.15);
    }

    .zfi-intro-content {
        max-width: 760px;
    }

    .zfi-intro-content p {
        margin-bottom: 20px;
        font-size: 16px;
        line-height: 1.9;
    }

    .zfi-callout-card {
        position: sticky;
        top: 155px;
        padding: 37px 33px;
        border-radius: 19px;
    }

    .zfi-callout-label {
        margin-bottom: 16px;
        font-size: 12px;
    }

    .zfi-callout-card h3 {
        margin-bottom: 17px;
        font-size: 27px;
        line-height: 1.35;
    }

    .zfi-callout-card p {
        color: rgba(255, 255, 255, 0.85);
        font-size: 14px;
        line-height: 1.85;
    }

    .zfi-callout-actions {
        gap: 11px;
        margin-top: 24px;
    }

    .zfi-partner-card,
    .zfi-feature-card {
        padding: 27px 23px;
    }

    .zfi-partner-card:hover,
    .zfi-feature-card:hover {
        box-shadow: var(--zfi-shadow-hover);
    }

    .zfi-partner-code,
    .zfi-feature-number {
        width: 44px;
        height: 44px;
        font-size: 12px;
    }

    .zfi-partner-card h3,
    .zfi-feature-card h3 {
        margin-bottom: 10px;
        font-size: 19px;
        line-height: 1.45;
    }

    .zfi-partner-card p,
    .zfi-feature-card p {
        font-size: 14px;
        line-height: 1.78;
    }

    .zfi-path-tabs {
        gap: 10px;
        margin-bottom: 32px;
    }

    .zfi-path-tab {
        min-height: 46px;
        padding: 11px 21px;
        font-size: 13px;
    }

    .zfi-path-tab.is-active {
        box-shadow: 0 8px 20px rgba(12, 74, 121, 0.14);
    }

    .zfi-info-card {
        padding: 31px 28px;
        border-radius: 16px;
    }

    .zfi-info-card h3 {
        margin-bottom: 14px;
        font-size: 23px;
        line-height: 1.35;
    }

    .zfi-info-card p {
        margin-bottom: 16px;
        font-size: 15px;
        line-height: 1.8;
    }

    .zfi-credentials {
        margin-top: 20px;
    }

    .zfi-credential {
        margin-bottom: 11px;
        padding: 15px 17px;
        font-size: 14px;
        line-height: 1.7;
    }

    .zfi-checklist {
        margin-top: 19px;
    }

    .zfi-checklist li {
        padding: 14px 16px 14px 48px;
        border: 1px solid #edf1f3;
        font-size: 14px;
        line-height: 1.75;
    }

    .zfi-checklist li::before {
        width: 23px;
        height: 23px;
        font-size: 11px;
    }

    .zfi-table-card {
        border-radius: 16px;
    }

    .zfi-table {
        min-width: 900px;
    }

    .zfi-table th {
        padding: 17px 18px;
        font-size: 13px;
        line-height: 1.5;
        letter-spacing: 0.25px;
    }

    .zfi-table td {
        padding: 18px;
        font-size: 14px;
        line-height: 1.7;
    }

    .zfi-table-summary {
        gap: 12px;
        padding: 18px 20px;
        font-size: 13px;
        line-height: 1.6;
    }

    .zfi-important-note {
        margin-top: 20px;
        padding: 18px 20px;
        font-size: 13px;
        line-height: 1.75;
    }

    .zfi-faq-item {
        margin-bottom: 14px;
    }

    .zfi-faq-item summary {
        padding: 21px 65px 21px 23px;
        font-size: 15px;
        line-height: 1.6;
    }

    .zfi-faq-item summary::after {
        top: 16px;
        right: 19px;
        width: 34px;
        height: 34px;
        font-size: 20px;
    }

    .zfi-faq-answer {
        padding: 0 23px 22px;
        font-size: 14px;
        line-height: 1.85;
    }

    .zfi-final-application {
        padding: 70px 0 90px;
    }

    .zfi-final-box {
        gap: 32px;
        padding: 40px 42px;
        border-radius: 18px;
    }

    .zfi-final-box h2 {
        margin-bottom: 10px;
        font-size: clamp(27px, 3vw, 35px);
        line-height: 1.3;
    }

    .zfi-final-box p {
        font-size: 15px;
        line-height: 1.8;
    }

    @media (max-width: 991.98px) {
        .zfi-section {
            padding: 72px 0;
            scroll-margin-top: 140px;
        }

        .zfi-callout-card {
            position: relative;
            top: auto;
            margin-top: 35px;
        }
    }

    @media (max-width: 767.98px) {
        .zfi-page-header h1 {
            font-size: 35px;
            line-height: 1.18;
        }

        .zfi-page-header p {
            font-size: 15px;
            line-height: 1.75;
        }

        .zfi-breadcrumb {
            font-size: 11px;
        }

        .zfi-program-nav {
            padding: 10px 0;
        }

        .zfi-program-nav a {
            padding: 8px 12px;
            font-size: 12px;
        }

        .zfi-section {
            padding: 62px 0;
        }

        .zfi-section-heading {
            margin-bottom: 37px;
        }

        .zfi-section-description,
        .zfi-intro-content p {
            font-size: 15px;
        }

        .zfi-info-card {
            padding: 27px 23px;
        }

        .zfi-callout-card {
            padding: 30px 25px;
        }

        .zfi-path-tabs {
            flex-direction: column;
        }

        .zfi-path-tab {
            width: 100%;
        }

        .zfi-table th {
            font-size: 12px;
        }

        .zfi-table td {
            font-size: 13px;
        }

        .zfi-final-application {
            padding: 55px 0 70px;
        }

        .zfi-final-box {
            padding: 31px 25px;
        }
    }

    @media (max-width: 575.98px) {
        .zfi-page-header h1 {
            font-size: 29px;
        }

        .zfi-program-nav-wrapper {
            top: 70px;
        }

        .zfi-section {
            scroll-margin-top: 130px;
        }

        .zfi-section-label {
            font-size: 11px;
        }

        .zfi-section-title {
            font-size: 29px;
        }

        .zfi-partner-card,
        .zfi-feature-card,
        .zfi-info-card,
        .zfi-table-card {
            border-radius: 13px;
        }

        .zfi-checklist li {
            font-size: 13px;
        }

        .zfi-callout-actions {
            flex-direction: column;
        }

        .zfi-callout-actions .zfi-button,
        .zfi-final-box .zfi-button {
            width: 100%;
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
        aria-labelledby="fellowship-page-title"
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

                    <a href="{{ url('/programs') }}">
                        Programs
                    </a>

                    <span class="separator">
                        /
                    </span>

                    <strong>
                        Fellowship
                    </strong>

                </nav>


                <h1 id="fellowship-page-title">
                    ZFI Muslim Philanthropy and Humanitarian Studies Fellowship
                </h1>


                <p>
                    A funded academic pathway cultivating ethical,
                    faith-driven leaders prepared to advance Muslim
                    philanthropy and humanitarian service around the world.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PAGE NAVIGATION
    ========================================================== --}}

    <div class="zfi-program-nav-wrapper">

        <div class="container">

            <nav
                class="zfi-program-nav"
                aria-label="Fellowship page navigation"
            >

                <a href="#introduction">
                    Introduction
                </a>

                <a href="#partners">
                    Partners
                </a>

                <a href="#features">
                    Features
                </a>

                <a href="#pathways">
                    Pathways
                </a>

                <a href="#requirements">
                    Requirements
                </a>

                <a href="#faq">
                    FAQ
                </a>

            </nav>

        </div>

    </div>



    {{-- =========================================================
         INTRODUCTION
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="introduction"
    >

        <div class="container">

            <div class="row align-items-start">


                <div class="col-lg-7">

                    <div class="zfi-intro-content">

                        <span class="zfi-section-label">
                            Faith, Scholarship & Service
                        </span>


                        <h2 class="zfi-section-title">
                            Lead With Purpose, Compassion & Integrity
                        </h2>


                        <p>
                            The ZFI Muslim Philanthropy and Humanitarian
                            Studies Fellowship is an academic initiative
                            designed to cultivate ethical, faith-driven
                            leaders who can transform Muslim philanthropy
                            and humanitarian work globally.
                        </p>


                        <p>
                            Fellows engage in a rigorous pathway that
                            combines modern philanthropic studies with
                            Islamic humanitarian principles.
                        </p>


                        <p>
                            Through graduate education, practical leadership
                            training, research, and publication, the fellowship
                            prepares participants to serve humanity with
                            knowledge and compassion.
                        </p>


                        <p>
                            Graduate Certificate candidates may work toward
                            dual certificates, while Master of Arts candidates
                            can progress toward graduate credentials from
                            both ZFI and Indiana University.
                        </p>

                    </div>

                </div>



                <div class="col-lg-5">

                    <aside class="zfi-callout-card">

                        <div class="zfi-callout-content">

                            <span class="zfi-callout-label">
                                Your Journey Begins Here
                            </span>


                            <h3>
                                Join a Global Network of Change-Makers
                            </h3>


                            <p>
                                Build academic expertise, professional
                                capability, and a meaningful scholarly
                                contribution to the future of philanthropy
                                and humanitarian leadership.
                            </p>


                            <div class="zfi-callout-actions">

                                <a
                                    href="{{ url('/admissions') }}"
                                    class="zfi-button zfi-button-primary"
                                >
                                    Apply Through ZFI
                                </a>


                                <a
                                    href="https://philanthropy.indianapolis.iu.edu/institutes/muslim-initiative/fellowships-awards/zfi-fellowship/index.html"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="zfi-button zfi-button-outline"
                                >
                                    View IU Details
                                </a>

                            </div>

                        </div>

                    </aside>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PARTNERS
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="partners"
    >

        <div class="container">

            <div class="zfi-section-heading">

               

                <h2 class="zfi-section-title">
                    Partners Advancing Muslim Philanthropy
                </h2>


                <p class="zfi-section-description">
                    Four institutions contribute funding, scholarship,
                    research leadership, and graduate education to this
                    distinctive fellowship pathway.
                </p>

            </div>



            <div class="row">


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-partner-card">

                        <div class="zfi-partner-code">
                            ZFA
                        </div>


                        <h3>
                            Zakat Foundation of America
                        </h3>


                        <p>
                            Funds the fellowship and advances
                            faith-based humanitarian service globally.
                        </p>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-partner-card">

                        <div class="zfi-partner-code">
                            IU
                        </div>


                        <h3>
                            Indiana University
                        </h3>


                        <p>
                            Home to the Lilly Family School of
                            Philanthropy and its pioneering
                            philanthropy programs.
                        </p>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-partner-card">

                        <div class="zfi-partner-code">
                            MPI
                        </div>


                        <h3>
                            Muslim Philanthropy Initiative
                        </h3>


                        <p>
                            Advances research, thought leadership,
                            and initiatives strengthening Muslim
                            philanthropy.
                        </p>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-partner-card">

                        <div class="zfi-partner-code">
                            ZFI
                        </div>


                        <h3>
                            Zakat Foundation Institute
                        </h3>


                        <p>
                            Advances Islamic scholarship through
                            graduate humanitarian and philanthropic
                            education.
                        </p>

                    </article>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FELLOWSHIP FEATURES
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="features"
    >

        <div class="container">

            <div class="zfi-section-heading">

              


                <h2 class="zfi-section-title">
                    What Makes the Fellowship Distinctive
                </h2>


                <p class="zfi-section-description">
                    A graduate experience combining funded education,
                    multiple academic credentials, global access,
                    research, and professional development.
                </p>

            </div>



            <div class="row">


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-feature-card">

                        <div class="zfi-feature-number">
                            01
                        </div>


                        <h3>
                            Funded Pathway
                        </h3>


                        <p>
                            Approved Indiana University tuition is
                            supported through the collaboration among
                            ZFA, ZFI, and IU.
                        </p>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-feature-card">

                        <div class="zfi-feature-number">
                            02
                        </div>


                        <h3>
                            Multiple Credentials
                        </h3>


                        <p>
                            Pursue complementary graduate credentials
                            in humanitarian leadership and philanthropic
                            studies.
                        </p>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-feature-card">

                        <div class="zfi-feature-number">
                            03
                        </div>


                        <h3>
                            Online Access
                        </h3>


                        <p>
                            Complete coursework online through an
                            asynchronous format designed for a
                            global cohort.
                        </p>

                    </article>

                </div>


                <div class="col-lg-3 col-md-6 mb-4">

                    <article class="zfi-feature-card">

                        <div class="zfi-feature-number">
                            04
                        </div>


                        <h3>
                            Research & Publication
                        </h3>


                        <p>
                            Develop a white paper and book chapter
                            for publication through ZFI.
                        </p>

                    </article>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FELLOWSHIP PATHWAYS
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="pathways"
    >

        <div class="container">

            <div class="zfi-section-heading">

            

                <h2 class="zfi-section-title">
                    Fellowship Pathways
                </h2>


                <p class="zfi-section-description">
                    Review the Graduate Certificate and Master of Arts
                    fellowship pathways separately.
                </p>

            </div>



            {{-- =================================================
                 PATHWAY TABS
            ================================================== --}}

            <div
                class="zfi-path-tabs"
                role="tablist"
                aria-label="Fellowship pathways"
            >

                <button
                    class="zfi-path-tab is-active"
                    type="button"
                    data-path="zfi-certificate-path"
                    role="tab"
                    aria-selected="true"
                >
                    Graduate Certificate Pathway
                </button>


                <button
                    class="zfi-path-tab"
                    type="button"
                    data-path="zfi-masters-path"
                    role="tab"
                    aria-selected="false"
                >
                    Master of Arts Pathway
                </button>

            </div>



            {{-- =================================================
                 CERTIFICATE PATHWAY
            ================================================== --}}

            <div
                class="zfi-path-panel is-active"
                id="zfi-certificate-path"
            >

                <div class="row align-items-stretch mb-4">


                    <div class="col-lg-6 mb-4">

                        <div class="zfi-info-card">

                            <span class="zfi-section-label">
                                Certificate Pathway
                            </span>


                            <h3>
                                Dual Graduate Certificates
                            </h3>


                            <p>
                                Certificate fellows can pursue two
                                complementary credentials through ZFI
                                and Indiana University.
                            </p>


                            <div class="zfi-credentials">

                                <div class="zfi-credential">

                                    <strong>
                                        15 credits:
                                    </strong>

                                    Graduate Certificate in Muslim
                                    Philanthropy and Humanitarian
                                    Studies — ZFI

                                </div>


                                <div class="zfi-credential">

                                    <strong>
                                        12 credits:
                                    </strong>

                                    Graduate Certificate in
                                    Philanthropic Studies —
                                    Indiana University

                                </div>

                            </div>

                        </div>

                    </div>



                    <div class="col-lg-6 mb-4">

                        <div class="zfi-info-card">

                            <h3>
                                Certificate Highlights
                            </h3>


                            <ul class="zfi-checklist">

                                <li>
                                    Dual credential pathway.
                                </li>

                                <li>
                                    100% online, asynchronous learning.
                                </li>

                                <li>
                                    Indiana University tuition support
                                    for approved fellowship courses.
                                </li>

                                <li>
                                    White paper and book chapter contribution.
                                </li>

                                <li>
                                    Pathway toward Master of Arts degrees.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>



                {{-- =============================================
                     CERTIFICATE TABLE
                ============================================== --}}

                <div class="zfi-table-card">

                    <div class="zfi-table-responsive">

                        <table class="zfi-table">

                            <thead>

                                <tr>

                                    <th>Term</th>

                                    <th>Institution</th>

                                    <th>Code</th>

                                    <th>Course</th>

                                    <th>Credits</th>

                                    <th>ZFI Cert.</th>

                                    <th>IU Cert.</th>

                                </tr>

                            </thead>


                            <tbody>

                                <tr>
                                    <td>Fall 1</td>
                                    <td>ZFI</td>
                                    <td>HL501</td>
                                    <td>Realizing the Localization Agenda</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">No</td>
                                </tr>

                                <tr>
                                    <td>Spring 1</td>
                                    <td>ZFI</td>
                                    <td>HL502</td>
                                    <td>
                                        Understanding the Global Institutions
                                        of Aid and Development
                                    </td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">No</td>
                                </tr>

                                <tr>
                                    <td>Summer 1</td>
                                    <td>IU</td>
                                    <td>PHST-P521</td>
                                    <td>Nonprofit and Voluntary Sector</td>
                                    <td>3</td>
                                    <td class="zfi-table-no">No</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>Summer 1</td>
                                    <td>IU</td>
                                    <td>PHST-P558</td>
                                    <td>
                                        Principles and Practices of Fundraising
                                    </td>
                                    <td>3</td>
                                    <td class="zfi-table-no">No</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>Fall 2</td>
                                    <td>IU</td>
                                    <td>PHST-P536</td>
                                    <td>Muslim Philanthropy</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">No</td>
                                </tr>

                                <tr>
                                    <td>Fall 2</td>
                                    <td>IU</td>
                                    <td>PHST-P537</td>
                                    <td>Muslim Humanitarianism</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">No</td>
                                </tr>

                                <tr>
                                    <td>Spring 2</td>
                                    <td>IU</td>
                                    <td>PHST-P532</td>
                                    <td>Applying Ethics in Philanthropy</td>
                                    <td>3</td>
                                    <td class="zfi-table-no">No</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>Spring 2</td>
                                    <td>IU</td>
                                    <td>PHST-P538</td>
                                    <td>
                                        Muslim Philanthropic and Humanitarian
                                        Leadership Capstone
                                    </td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <div class="zfi-table-summary">

                        <span>
                            ZFI Certificate: 15 Credits
                        </span>

                        <span>
                            IU Certificate: 12 Credits
                        </span>

                    </div>

                </div>

            </div>



            {{-- =================================================
                 MASTER OF ARTS PATHWAY
            ================================================== --}}

            <div
                class="zfi-path-panel"
                id="zfi-masters-path"
            >

                <div class="row align-items-stretch mb-4">


                    <div class="col-lg-6 mb-4">

                        <div class="zfi-info-card">

                            <span class="zfi-section-label">
                                Master of Arts Pathway
                            </span>


                            <h3>
                                Graduate Certificates & Master's Degrees
                            </h3>


                            <p>
                                The Master of Arts route builds from
                                the certificate pathway toward advanced
                                degrees in humanitarian leadership and
                                philanthropic studies.
                            </p>


                            <div class="zfi-credentials">

                                <div class="zfi-credential">
                                    Graduate Certificate — ZFI:
                                    <strong>15 credits</strong>
                                </div>

                                <div class="zfi-credential">
                                    M.A. in Humanitarian Leadership — ZFI:
                                    <strong>30 credits</strong>
                                </div>

                                <div class="zfi-credential">
                                    Graduate Certificate — IU:
                                    <strong>12 credits</strong>
                                </div>

                                <div class="zfi-credential">
                                    M.A. in Philanthropic Studies — IU:
                                    <strong>36 credits</strong>
                                </div>

                            </div>

                        </div>

                    </div>



                    <div class="col-lg-6 mb-4">

                        <div class="zfi-info-card">

                            <h3>
                                Master of Arts Highlights
                            </h3>


                            <ul class="zfi-checklist">

                                <li>
                                    Multiple graduate credentials
                                    from ZFI and IU.
                                </li>

                                <li>
                                    Up to approximately three years.
                                </li>

                                <li>
                                    Online, flexible, and globally connected.
                                </li>

                                <li>
                                    IU tuition support for the approved
                                    fellowship pathway.
                                </li>

                                <li>
                                    White paper and book chapter
                                    publication requirement.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>



                {{-- =============================================
                     MASTER TABLE
                ============================================== --}}

                <div class="zfi-table-card">

                    <div class="zfi-table-responsive">

                        <table class="zfi-table">

                            <thead>

                                <tr>

                                    <th>Institution</th>

                                    <th>Term</th>

                                    <th>Code</th>

                                    <th>Course</th>

                                    <th>Credits</th>

                                    <th>ZFI M.A.</th>

                                    <th>IU M.A.</th>

                                </tr>

                            </thead>


                            <tbody>

                                <tr>
                                    <td>ZFI</td>
                                    <td>Fall 1</td>
                                    <td>HL501</td>
                                    <td>Realizing the Localization Agenda</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">—</td>
                                </tr>

                                <tr>
                                    <td>ZFI</td>
                                    <td>Fall 1</td>
                                    <td>HL506</td>
                                    <td>Humanitarian Leadership Writing I</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">—</td>
                                </tr>

                                <tr>
                                    <td>ZFI</td>
                                    <td>Spring 1</td>
                                    <td>HL502</td>
                                    <td>
                                        Understanding the Global Institutions
                                        of Aid and Development
                                    </td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">—</td>
                                </tr>

                                <tr>
                                    <td>ZFI</td>
                                    <td>Spring 1</td>
                                    <td>HL507</td>
                                    <td>Humanitarian Leadership Writing II</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">—</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Summer 1</td>
                                    <td>—</td>
                                    <td>Nonprofit and Voluntary Sector</td>
                                    <td>—</td>
                                    <td class="zfi-table-no">—</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Summer 1</td>
                                    <td>—</td>
                                    <td>
                                        Principles and Practices of Fundraising
                                    </td>
                                    <td>3</td>
                                    <td class="zfi-table-no">—</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Fall 2</td>
                                    <td>HL503</td>
                                    <td>Muslim Philanthropy</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Fall 2</td>
                                    <td>HL505</td>
                                    <td>Muslim Humanitarianism</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Spring 2</td>
                                    <td>—</td>
                                    <td>Ethics and Values in Philanthropy</td>
                                    <td>3</td>
                                    <td class="zfi-table-no">—</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Spring 2</td>
                                    <td>HL504</td>
                                    <td>
                                        Muslim Philanthropic and Humanitarian
                                        Leadership Capstone
                                    </td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>ZFI</td>
                                    <td>Summer 2</td>
                                    <td>HL508</td>
                                    <td>Humanitarian Leadership Portfolio</td>
                                    <td>6</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-no">—</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Fall 3</td>
                                    <td>HL509</td>
                                    <td>Internship</td>
                                    <td>3</td>
                                    <td class="zfi-table-yes">Yes</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Fall 3</td>
                                    <td>—</td>
                                    <td>IU Requirement</td>
                                    <td>3</td>
                                    <td class="zfi-table-no">—</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Spring 3</td>
                                    <td>—</td>
                                    <td>IU Requirement</td>
                                    <td>3</td>
                                    <td class="zfi-table-no">—</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                                <tr>
                                    <td>IU</td>
                                    <td>Summer 3</td>
                                    <td>—</td>
                                    <td>IU Requirement</td>
                                    <td>3</td>
                                    <td class="zfi-table-no">—</td>
                                    <td class="zfi-table-yes">Yes</td>
                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <div class="zfi-table-summary">

                        <span>
                            ZFI: Certificate 15 · M.A. 30 Credits
                        </span>

                        <span>
                            IU: Certificate 12 · M.A. 36 Credits
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         REQUIREMENTS
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="requirements"
    >

        <div class="container">

            <div class="zfi-section-heading">

              


                <h2 class="zfi-section-title">
                    Maintain Your Fellowship
                </h2>


                <p class="zfi-section-description">
                    Admission to ZFI and Indiana University is handled
                    independently, and fellows must remain in good
                    academic and professional standing.
                </p>

            </div>



            <div class="row align-items-stretch">


                <div class="col-lg-6 mb-4">

                    <div class="zfi-info-card">

                        <h3>
                            Eligibility
                        </h3>


                        <ul class="zfi-checklist">

                            <li>
                                Be admitted to the relevant ZFI Graduate
                                Certificate or Master of Arts program.
                            </li>

                            <li>
                                Independently secure admission to the
                                corresponding Indiana University program.
                                Admission to ZFI does not guarantee
                                admission to IU.
                            </li>

                            <li>
                                Demonstrate strong interest in Islam,
                                Muslim philanthropy, nonprofits, or
                                humanitarian work.
                            </li>

                            <li>
                                Students already admitted to an eligible
                                IU program may also apply for the Master
                                of Arts fellowship route.
                            </li>

                        </ul>

                    </div>

                </div>



                <div class="col-lg-6 mb-4">

                    <div class="zfi-info-card">

                        <h3>
                            Continuation Requirements
                        </h3>


                        <ul class="zfi-checklist">

                            <li>
                                Maintain a minimum cumulative GPA of
                                3.0 or the required B+ course standard.
                            </li>

                            <li>
                                Maintain continuity between ZFI and
                                IU admissions.
                            </li>

                            <li>
                                Uphold the professional conduct standards
                                of both institutions.
                            </li>

                            <li>
                                Complete all academic and fellowship
                                participation requirements.
                            </li>

                            <li>
                                Submit an unofficial IU transcript to
                                ZFI at the end of each IU semester.
                            </li>

                        </ul>


                        <div class="zfi-important-note">

                            <strong>
                                Important:
                            </strong>

                            Failure to maintain eligibility may result
                            in discontinuation of fellowship funding.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FAQ
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="faq"
    >

        <div class="container">

            <div class="zfi-section-heading">

             

                <h2 class="zfi-section-title">
                    Frequently Asked Questions
                </h2>

            </div>



            <div class="zfi-faq-wrapper">


                <details class="zfi-faq-item">

                    <summary>
                        How do I apply to ZFI?
                    </summary>

                    <div class="zfi-faq-answer">

                        Review the program requirements and submit
                        your application through the

                        <a href="{{ url('/admissions') }}">
                            ZFI admissions page
                        </a>.

                        Supporting documents should be attached to
                        the online application.

                    </div>

                </details>



                <details class="zfi-faq-item">

                    <summary>
                        Does admission to ZFI guarantee admission to Indiana University?
                    </summary>

                    <div class="zfi-faq-answer">

                        No. Candidates must meet IU's requirements
                        and secure admission independently. ZFI
                        admission does not guarantee IU admission.

                    </div>

                </details>



                <details class="zfi-faq-item">

                    <summary>
                        Can I complete the fellowship online?
                    </summary>

                    <div class="zfi-faq-answer">

                        The published fellowship pathway is designed
                        for online, asynchronous study, making it
                        accessible to students in different locations.

                    </div>

                </details>



                <details class="zfi-faq-item">

                    <summary>
                        What scholarly work do fellows complete?
                    </summary>

                    <div class="zfi-faq-answer">

                        Fellows produce a white paper and a book
                        chapter for publication through ZFI.

                    </div>

                </details>



                <details class="zfi-faq-item">

                    <summary>
                        Where should late supporting documents be sent?
                    </summary>

                    <div class="zfi-faq-answer">

                        If documents are submitted after the application,
                        contact the Admissions Department at

                        <a href="mailto:admissions@zfinstitute.com">
                            admissions@zfinstitute.com
                        </a>.

                        Fellowship questions may also be directed to

                        <a href="mailto:program.manager@zfinstitute.com">
                            program.manager@zfinstitute.com
                        </a>.

                    </div>

                </details>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FINAL CTA
    ========================================================== --}}

    <section class="zfi-final-application">

        <div class="container">

            <div class="zfi-final-box">

                <div>

                    <span class="zfi-section-label">
                        ZFI Fellowship
                    </span>


                    <h2>
                        Join a Global Community of Purpose-Led Leaders
                    </h2>


                    <p>
                        Begin a graduate pathway that connects academic
                        excellence, Islamic humanitarian principles,
                        philanthropy, research, and practical leadership.
                    </p>

                </div>


                <a
                    href="{{ url('/admissions') }}"
                    class="zfi-button zfi-button-primary"
                >

                    View Admissions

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


{{-- =============================================================
     FELLOWSHIP PATHWAY TABS
============================================================= --}}

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const tabs =
            document.querySelectorAll('.zfi-path-tab');

        const panels =
            document.querySelectorAll('.zfi-path-panel');


        tabs.forEach(function (tab) {

            tab.addEventListener('click', function () {


                tabs.forEach(function (currentTab) {

                    currentTab.classList.remove('is-active');

                    currentTab.setAttribute(
                        'aria-selected',
                        'false'
                    );

                });


                panels.forEach(function (panel) {

                    panel.classList.remove('is-active');

                });


                this.classList.add('is-active');

                this.setAttribute(
                    'aria-selected',
                    'true'
                );


                const target =
                    document.getElementById(
                        this.dataset.path
                    );


                if (target) {
                    target.classList.add('is-active');
                }

            });

        });

    });

</script>

</body>
</html>