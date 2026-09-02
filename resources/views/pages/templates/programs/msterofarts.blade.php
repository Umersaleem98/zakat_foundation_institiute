@include('layouts.home.head')

<title>Master of Arts in Humanitarian Leadership | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI MASTER OF ARTS PAGE
       PROFESSIONAL READABLE VERSION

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
        --zfi-text: #566572;
        --zfi-muted: #74818c;
        --zfi-border: #e4e9ed;

        --zfi-shadow:
            0 14px 38px rgba(12, 74, 121, 0.07);

        --zfi-shadow-hover:
            0 20px 45px rgba(12, 74, 121, 0.11);
    }


    html {
        scroll-behavior: smooth;
    }


    body {
        overflow-x: hidden;

        color: var(--zfi-text);

        background: var(--zfi-white);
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
            url("{{ asset('templates/images/banners/masterofarts.jpeg') }}");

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

        background:
            linear-gradient(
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
        max-width: 900px;
    }


    /* =========================================================
       BREADCRUMB
    ========================================================== */

    .zfi-breadcrumb {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;

        gap: 9px;

        margin-bottom: 20px;
        padding: 9px 17px;

        color: var(--zfi-white);

        background:
            rgba(255, 255, 255, 0.11);

        border:
            1px solid rgba(255, 255, 255, 0.27);

        border-radius: 30px;

        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);

        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
    }


    .zfi-breadcrumb a {
        color:
            rgba(255, 255, 255, 0.92);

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


    /* =========================================================
       HEADER CONTENT
    ========================================================== */

    .zfi-page-header h1 {
        max-width: 900px;

        margin: 0 0 17px;

        color:
            var(--zfi-white);

        font-size:
            clamp(38px, 5vw, 56px);

        font-weight: 700;
        line-height: 1.13;

        letter-spacing: -0.4px;
    }


    .zfi-page-header p {
        max-width: 760px;

        margin: 0;

        color:
            rgba(255, 255, 255, 0.90);

        font-size: 17px;
        line-height: 1.8;
    }


    /* =========================================================
       STICKY PROGRAM NAVIGATION
    ========================================================== */

    .zfi-program-nav-wrapper {
        position: sticky;

        top: 76px;

        z-index: 100;

        background:
            rgba(255, 255, 255, 0.97);

        border-bottom:
            1px solid var(--zfi-border);

        box-shadow:
            0 6px 18px rgba(12, 74, 121, 0.06);

        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }


    .zfi-program-nav {
        display: flex;
        align-items: center;

        gap: 7px;

        margin: 0;
        padding: 12px 0;

        overflow-x: auto;

        scrollbar-width: thin;
    }


    .zfi-program-nav::-webkit-scrollbar {
        height: 4px;
    }


    .zfi-program-nav::-webkit-scrollbar-thumb {
        background:
            var(--zfi-secondary);

        border-radius: 20px;
    }


    .zfi-program-nav a {
        flex: 0 0 auto;

        min-height: 40px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 9px 15px;

        color:
            var(--zfi-text);

        border-radius: 7px;

        font-size: 13px;
        font-weight: 600;
        line-height: 1.3;

        text-decoration: none;

        transition:
            color 0.3s ease,
            background-color 0.3s ease;
    }


    .zfi-program-nav a:hover {
        color:
            var(--zfi-primary);

        background:
            var(--zfi-soft-green);
    }


    /* =========================================================
       COMMON SECTION
    ========================================================== */

    .zfi-section {
        padding: 88px 0;

        scroll-margin-top: 145px;
    }


    .zfi-bg-white {
        background:
            var(--zfi-white);
    }


    .zfi-bg-light {
        background:
            var(--zfi-light);
    }


    .zfi-section-heading {
        max-width: 820px;

        margin: 0 auto 48px;

        text-align: center;
    }


    /* =========================================================
       SECTION LABEL
    ========================================================== */

    .zfi-section-label {
        display: inline-block;

        margin-bottom: 13px;

        color:
            var(--zfi-accent);

        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;

        letter-spacing: 1.2px;

        text-transform: uppercase;
    }


    .zfi-section-label::before {
        content: "";

        display: inline-block;

        width: 28px;
        height: 2px;

        margin-right: 10px;

        vertical-align: middle;

        background:
            var(--zfi-secondary);
    }


    /* =========================================================
       SECTION TITLE
    ========================================================== */

    .zfi-section-title {
        margin: 0 0 18px;

        color:
            var(--zfi-primary);

        font-size:
            clamp(31px, 4vw, 43px);

        font-weight: 700;
        line-height: 1.24;

        letter-spacing: -0.25px;
    }


    /* =========================================================
       SECTION DESCRIPTION
    ========================================================== */

    .zfi-section-description {
        max-width: 760px;

        margin: 0 auto;

        color:
            var(--zfi-text);

        font-size: 16px;
        line-height: 1.85;
    }


    /* =========================================================
       BUTTONS
    ========================================================== */

    .zfi-button {
        min-height: 47px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 9px;

        padding: 12px 20px;

        border-radius: 8px;

        font-size: 13px;
        font-weight: 700;
        line-height: 1.3;

        text-decoration: none !important;

        transition:
            transform 0.3s ease,
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-button:hover {
        transform:
            translateY(-2px);
    }


    .zfi-button-primary {
        color:
            var(--zfi-white) !important;

        background:
            var(--zfi-primary);

        border:
            1px solid var(--zfi-primary);
    }


    .zfi-button-primary:hover {
        color:
            var(--zfi-white) !important;

        background:
            var(--zfi-accent);

        border-color:
            var(--zfi-accent);

        box-shadow:
            0 10px 24px rgba(156, 14, 37, 0.15);
    }


    .zfi-button-outline {
        color:
            var(--zfi-primary) !important;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-primary);
    }


    .zfi-button-outline:hover {
        color:
            var(--zfi-white) !important;

        background:
            var(--zfi-primary);
    }


    /* =========================================================
       OVERVIEW
    ========================================================== */

    .zfi-overview-content {
        max-width: 760px;
    }


    .zfi-overview-content p {
        margin: 0 0 20px;

        color:
            var(--zfi-text);

        font-size: 16px;
        line-height: 1.9;
    }


    .zfi-overview-content p:last-child {
        margin-bottom: 0;
    }


    /* =========================================================
       HUMANITARIAN PRINCIPLES
    ========================================================== */

    .zfi-principles {
        margin-top: 32px;
    }


    .zfi-principles .row {
        align-items: stretch;
    }


    .zfi-principle-column {
        display: flex;
    }


    .zfi-principle-card {
        position: relative;

        width: 100%;
        height: 100%;

        padding: 23px 21px;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 14px;

        box-shadow:
            0 8px 24px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-principle-card:hover {
        transform:
            translateY(-4px);

        border-color:
            rgba(130, 178, 149, 0.65);

        box-shadow:
            var(--zfi-shadow-hover);
    }


    .zfi-principle-number {
        display: block;

        margin-bottom: 8px;

        color:
            var(--zfi-accent);

        font-size: 11px;
        font-weight: 700;

        letter-spacing: 1px;

        text-transform: uppercase;
    }


    .zfi-principle-card strong {
        display: block;

        color:
            var(--zfi-primary);

        font-size: 19px;
        font-weight: 700;
        line-height: 1.4;
    }


    /* =========================================================
       PROGRAM FOCUS
    ========================================================== */

    .zfi-focus-card {
        position: sticky;

        top: 155px;

        padding: 37px 33px;

        overflow: hidden;

        background:
            var(--zfi-primary);

        border-radius: 19px;

        box-shadow:
            var(--zfi-shadow);
    }


    .zfi-focus-card::before {
        content: "";

        position: absolute;

        right: -90px;
        top: -90px;

        width: 240px;
        height: 240px;

        border-radius: 50%;

        background:
            rgba(130, 178, 149, 0.14);
    }


    .zfi-focus-content {
        position: relative;
        z-index: 2;
    }


    .zfi-focus-label {
        display: inline-block;

        margin-bottom: 16px;

        color:
            var(--zfi-secondary);

        font-size: 12px;
        font-weight: 700;

        letter-spacing: 1px;

        text-transform: uppercase;
    }


    .zfi-focus-card h3 {
        margin: 0 0 17px;

        color:
            var(--zfi-white);

        font-size: 27px;
        font-weight: 700;
        line-height: 1.3;
    }


    .zfi-focus-card p {
        margin-bottom: 18px;

        color:
            rgba(255, 255, 255, 0.85);

        font-size: 14px;
        line-height: 1.85;
    }


    /* =========================================================
       PROGRAM FOCUS LIST
    ========================================================== */

    .zfi-focus-list {
        list-style: none;

        margin: 22px 0 26px;
        padding: 0;
    }


    .zfi-focus-list li {
        position: relative;

        margin-bottom: 12px;

        padding-left: 28px;

        color:
            rgba(255, 255, 255, 0.88);

        font-size: 14px;
        line-height: 1.7;
    }


    .zfi-focus-list li:last-child {
        margin-bottom: 0;
    }


    .zfi-focus-list li::before {
        content: "✓";

        position: absolute;

        left: 0;
        top: 0;

        color:
            var(--zfi-secondary);

        font-size: 14px;
        font-weight: 700;
    }


    .zfi-focus-card
    .zfi-button {
        color:
            var(--zfi-primary) !important;

        background:
            var(--zfi-secondary);

        border-color:
            var(--zfi-secondary);
    }


    .zfi-focus-card
    .zfi-button:hover {
        background:
            var(--zfi-white);

        border-color:
            var(--zfi-white);
    }


    /* =========================================================
       INFORMATION CARDS
    ========================================================== */

    .zfi-info-card {
        height: 100%;

        padding: 31px 28px;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 16px;

        box-shadow:
            0 10px 30px rgba(12, 74, 121, 0.05);
    }


    .zfi-info-card h3 {
        margin: 0 0 14px;

        color:
            var(--zfi-primary);

        font-size: 23px;
        font-weight: 700;
        line-height: 1.35;
    }


    .zfi-info-card p {
        margin-bottom: 16px;

        color:
            var(--zfi-text);

        font-size: 15px;
        line-height: 1.8;
    }


    .zfi-info-card p:last-child {
        margin-bottom: 0;
    }


    .zfi-info-card
    a:not(.zfi-button) {
        color:
            var(--zfi-primary);

        font-weight: 700;

        text-decoration: none;

        word-break: break-word;
    }


    .zfi-info-card
    a:not(.zfi-button):hover {
        color:
            var(--zfi-accent);
    }


    /* =========================================================
       APPLICATION CHECKLIST
    ========================================================== */

    .zfi-checklist {
        list-style: none;

        margin: 19px 0 0;
        padding: 0;
    }


    .zfi-checklist li {
        position: relative;

        margin-bottom: 11px;

        padding:
            14px 16px 14px 48px;

        color:
            var(--zfi-text);

        background:
            var(--zfi-light);

        border:
            1px solid #edf1f3;

        border-radius: 10px;

        font-size: 14px;
        line-height: 1.75;
    }


    .zfi-checklist li:last-child {
        margin-bottom: 0;
    }


    .zfi-checklist li::before {
        content: "✓";

        position: absolute;

        left: 15px;
        top: 15px;

        width: 23px;
        height: 23px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-white);

        background:
            var(--zfi-secondary);

        border-radius: 50%;

        font-size: 11px;
        font-weight: 700;
    }


    /* =========================================================
       STATEMENT OF PURPOSE
    ========================================================== */

    .zfi-sop-box {
        margin-top: 31px;

        padding: 28px 30px;

        background:
            var(--zfi-soft-green);

        border:
            1px solid rgba(130, 178, 149, 0.30);

        border-left:
            5px solid var(--zfi-secondary);

        border-radius:
            0 15px 15px 0;
    }


    .zfi-sop-box h3 {
        margin: 0 0 12px;

        color:
            var(--zfi-primary);

        font-size: 22px;
        font-weight: 700;
    }


    .zfi-sop-box p {
        max-width: 960px;

        margin: 0;

        color:
            var(--zfi-text);

        font-size: 15px;
        line-height: 1.85;
    }


    /* =========================================================
       TABLE CARD
    ========================================================== */

    .zfi-table-card {
        overflow: hidden;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 16px;

        box-shadow:
            var(--zfi-shadow);
    }


    .zfi-table-responsive {
        width: 100%;

        overflow-x: auto;
    }


    /* =========================================================
       TABLE
    ========================================================== */

    .zfi-table {
        width: 100%;
        min-width: 760px;

        margin: 0;

        border-collapse: collapse;
    }


    .zfi-table thead {
        background:
            var(--zfi-primary);
    }


    .zfi-table th {
        padding: 17px 18px;

        color:
            var(--zfi-white);

        border: 0;

        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;

        letter-spacing: 0.25px;

        text-transform: uppercase;

        vertical-align: middle;
    }


    .zfi-table td {
        padding: 18px;

        color:
            var(--zfi-text);

        border-bottom:
            1px solid var(--zfi-border);

        font-size: 14px;
        line-height: 1.7;

        vertical-align: top;
    }


    .zfi-table
    tbody
    tr:nth-child(even) {
        background:
            #fafcfd;
    }


    .zfi-table
    tbody
    tr:hover {
        background:
            var(--zfi-soft-green);
    }


    .zfi-table
    tbody
    tr:last-child
    td {
        border-bottom: 0;
    }


    .zfi-table
    td:first-child {
        width: 65px;

        color:
            var(--zfi-accent);

        font-weight: 700;
    }


    /* =========================================================
       TABLE SUMMARY
    ========================================================== */

    .zfi-table-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;

        flex-wrap: wrap;

        gap: 12px;

        padding: 18px 20px;

        color:
            var(--zfi-primary);

        background:
            #f0f5f8;

        border-top:
            1px solid var(--zfi-border);

        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
    }


    /* =========================================================
       FELLOWSHIP
    ========================================================== */

    .zfi-fellowship-card {
        position: relative;

        padding: 46px 43px;

        overflow: hidden;

        background:
            var(--zfi-primary);

        border-radius: 20px;

        box-shadow:
            var(--zfi-shadow);
    }


    .zfi-fellowship-card::after {
        content: "";

        position: absolute;

        right: -85px;
        top: -100px;

        width: 285px;
        height: 285px;

        background:
            rgba(130, 178, 149, 0.14);

        border-radius: 50%;
    }


    .zfi-fellowship-content {
        position: relative;
        z-index: 2;
    }


    .zfi-fellowship-card
    .zfi-section-label {
        color:
            var(--zfi-secondary);
    }


    .zfi-fellowship-card
    .zfi-section-label::before {
        background:
            var(--zfi-white);
    }


    .zfi-fellowship-card h2 {
        margin: 0 0 17px;

        color:
            var(--zfi-white);

        font-size:
            clamp(30px, 4vw, 42px);

        font-weight: 700;
        line-height: 1.25;
    }


    .zfi-fellowship-card p {
        max-width: 780px;

        margin: 0;

        color:
            rgba(255, 255, 255, 0.86);

        font-size: 15px;
        line-height: 1.9;
    }


    .zfi-fellowship-card
    .zfi-button {
        color:
            var(--zfi-primary) !important;

        background:
            var(--zfi-secondary);

        border-color:
            var(--zfi-secondary);
    }


    .zfi-fellowship-card
    .zfi-button:hover {
        background:
            var(--zfi-white);

        border-color:
            var(--zfi-white);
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

        margin-bottom: 14px;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 13px;

        box-shadow:
            0 7px 22px rgba(12, 74, 121, 0.04);

        transition:
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-faq-item:hover {
        border-color:
            rgba(130, 178, 149, 0.55);

        box-shadow:
            0 10px 28px rgba(12, 74, 121, 0.07);
    }


    .zfi-faq-item summary {
        position: relative;

        padding:
            21px 65px 21px 23px;

        color:
            var(--zfi-primary);

        font-size: 15px;
        font-weight: 700;
        line-height: 1.6;

        cursor: pointer;

        list-style: none;
    }


    .zfi-faq-item
    summary::-webkit-details-marker {
        display: none;
    }


    .zfi-faq-item
    summary::after {
        content: "+";

        position: absolute;

        top: 16px;
        right: 19px;

        width: 34px;
        height: 34px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-light);

        border:
            1px solid var(--zfi-border);

        border-radius: 50%;

        font-size: 20px;
        font-weight: 500;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-faq-item[open]
    summary::after {
        content: "−";

        color:
            var(--zfi-white);

        background:
            var(--zfi-primary);

        border-color:
            var(--zfi-primary);
    }


    .zfi-faq-answer {
        padding:
            0 23px 22px;

        color:
            var(--zfi-text);

        font-size: 14px;
        line-height: 1.85;
    }


    /* =========================================================
       FINAL APPLICATION CTA
    ========================================================== */

    .zfi-final-application {
        padding:
            70px 0 90px;

        background:
            var(--zfi-white);
    }


    .zfi-final-box {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 32px;

        padding: 40px 42px;

        background:
            var(--zfi-light);

        border:
            1px solid var(--zfi-border);

        border-radius: 18px;
    }


    .zfi-final-box
    .zfi-section-label {
        margin-bottom: 9px;
    }


    .zfi-final-box h2 {
        max-width: 680px;

        margin: 0 0 10px;

        color:
            var(--zfi-primary);

        font-size:
            clamp(27px, 3vw, 35px);

        font-weight: 700;
        line-height: 1.3;
    }


    .zfi-final-box p {
        max-width: 700px;

        margin: 0;

        color:
            var(--zfi-text);

        font-size: 15px;
        line-height: 1.8;
    }


    .zfi-final-box
    .zfi-button {
        flex-shrink: 0;
    }


    /* =========================================================
       TABLET
    ========================================================== */

    @media (max-width: 991.98px) {

        .zfi-program-nav-wrapper {
            top: 76px;
        }


        .zfi-section {
            padding:
                72px 0;

            scroll-margin-top:
                140px;
        }


        .zfi-focus-card {
            position: relative;

            top: auto;

            margin-top: 35px;
        }


        .zfi-fellowship-card {
            padding:
                39px 32px;
        }


        .zfi-final-box {
            align-items: flex-start;

            flex-direction: column;
        }

    }


    /* =========================================================
       MOBILE
    ========================================================== */

    @media (max-width: 767.98px) {

        .zfi-page-header {
            width: 100%;
            height: 350px;
            min-height: 350px;
        }


        .zfi-page-header h1 {
            font-size: 38px;
        }


        .zfi-page-header p {
            font-size: 15px;
            line-height: 1.75;
        }


        .zfi-breadcrumb {
            font-size: 11px;
        }


        .zfi-program-nav {
            padding:
                10px 0;
        }


        .zfi-program-nav a {
            padding:
                8px 12px;

            font-size: 12px;
        }


        .zfi-section {
            padding:
                62px 0;
        }


        .zfi-section-heading {
            margin-bottom: 37px;
        }


        .zfi-section-description,
        .zfi-overview-content p {
            font-size: 15px;
        }


        .zfi-info-card {
            padding:
                27px 23px;
        }


        .zfi-focus-card {
            padding:
                30px 25px;
        }


        .zfi-fellowship-card {
            padding:
                34px 25px;
        }


        .zfi-final-application {
            padding:
                55px 0 70px;
        }


        .zfi-final-box {
            padding:
                31px 25px;
        }


        .zfi-final-box
        .zfi-button {
            width: 100%;
        }


        .zfi-table th {
            font-size: 12px;
        }


        .zfi-table td {
            font-size: 13px;
        }


        .zfi-faq-item summary {
            font-size: 14px;
        }


        .zfi-faq-answer {
            font-size: 13px;
        }

    }


    /* =========================================================
       SMALL MOBILE
    ========================================================== */

    @media (max-width: 575.98px) {

        .zfi-page-header {
            height: 350px;
            min-height: 350px;
        }


        .zfi-page-header h1 {
            font-size: 32px;
            line-height: 1.18;
        }


        .zfi-page-header p {
            font-size: 14px;
        }


        .zfi-breadcrumb {
            font-size: 10px;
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


        .zfi-principle-card,
        .zfi-info-card,
        .zfi-table-card {
            border-radius: 13px;
        }


        .zfi-checklist li {
            font-size: 13px;
        }


        .zfi-sop-box {
            padding:
                23px 20px;
        }


        .zfi-sop-box p {
            font-size: 14px;
        }


        .zfi-fellowship-card {
            border-radius: 16px;
        }


        .zfi-fellowship-card p {
            font-size: 14px;
        }


        .zfi-faq-item summary {
            padding:
                19px 60px 19px 19px;
        }


        .zfi-faq-answer {
            padding:
                0 19px 20px;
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
        aria-labelledby="master-page-title"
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


                    <a href="{{ url('/programs') }}">
                        Programs
                    </a>


                    <span class="separator">
                        /
                    </span>


                    <strong>
                        Master of Arts
                    </strong>

                </nav>



                <h1 id="master-page-title">
                    Master of Arts in Humanitarian Leadership
                </h1>


                <p>
                    Prepare for principled leadership in complex
                    humanitarian settings through rigorous academic
                    study, applied research, ethical decision-making,
                    and practical experience.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PROGRAM NAVIGATION
    ========================================================== --}}

    <div class="zfi-program-nav-wrapper">

        <div class="container">

            <nav
                class="zfi-program-nav"
                aria-label="Program page navigation"
            >

                <a href="#overview">
                    Overview
                </a>


                <a href="#admissions">
                    Admissions
                </a>


                <a href="#timeline">
                    Timeline
                </a>


                <a href="#curriculum">
                    Curriculum
                </a>


                <a href="#fellowship">
                    Fellowship
                </a>


                <a href="#faq">
                    FAQ
                </a>


                <a href="#calendar">
                    Calendar
                </a>

            </nav>

        </div>

    </div>



    {{-- =========================================================
         PROGRAM OVERVIEW
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="overview"
    >

        <div class="container">

            <div class="row align-items-start">


                {{-- =============================================
                     OVERVIEW CONTENT
                ============================================== --}}

                <div class="col-lg-7">

                    <div class="zfi-overview-content">

                   


                        <h2 class="zfi-section-title">
                            Leadership for Humanitarian Action
                        </h2>


                        <p>
                            The Master of Arts in Humanitarian Leadership
                            equips students with the skills and knowledge
                            needed for leadership roles in humanitarian
                            organizations and initiatives.
                        </p>


                        <p>
                            The program emphasizes the understanding and
                            application of the core humanitarian principles
                            of humanity, neutrality, impartiality, and
                            independence.
                        </p>


                        <p>
                            Students examine the social, political, and
                            economic factors that influence humanitarian
                            contexts while developing cultural sensitivity
                            and effective communication skills for diverse
                            settings.
                        </p>


                        <p>
                            Collaboration with local communities and an
                            understanding of their specific needs are
                            integral to the curriculum. Research
                            methodologies enable students to analyze data
                            and trends in humanitarian crises.
                        </p>


                        <p>
                            A concluding project or practical experience
                            gives students the opportunity to apply their
                            learning in a real-world context.
                        </p>



                        {{-- =====================================
                             HUMANITARIAN PRINCIPLES
                        ====================================== --}}


                    </div>

                </div>



                {{-- =============================================
                     PROGRAM FOCUS
                ============================================== --}}

                <div class="col-lg-5">

                    <aside class="zfi-focus-card">

                        <div class="zfi-focus-content">

                            <span class="zfi-focus-label">
                                Program Focus
                            </span>


                            <h3>
                                From Scholarship to Practice
                            </h3>


                            <p>
                                The program develops graduates who can
                                interpret complex humanitarian environments
                                and lead with ethical clarity.
                            </p>


                            <ul class="zfi-focus-list">

                                <li>
                                    Humanitarian principles and ethics
                                </li>


                                <li>
                                    Social, political, and economic analysis
                                </li>


                                <li>
                                    Community-centered collaboration
                                </li>


                                <li>
                                    Research and practical application
                                </li>

                            </ul>


                            <a
                                href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-button"
                            >

                                Apply Now

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </aside>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ADMISSION REQUIREMENTS
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="admissions"
    >

        <div class="container">


            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Application Information
                </span>


                <h2 class="zfi-section-title">
                    Admission Requirements
                </h2>


                <p class="zfi-section-description">
                    Applications are accepted throughout the year.
                    New students may begin their studies in August,
                    January, or May.
                </p>

            </div>



            <div class="row align-items-stretch">


                {{-- =============================================
                     ACADEMIC ELIGIBILITY
                ============================================== --}}

                <div class="col-lg-4 mb-4">

                    <div class="zfi-info-card">

                        <span class="zfi-section-label">
                            Eligibility
                        </span>


                        <h3>
                            Academic Eligibility
                        </h3>


                        <p>
                            A bachelor's degree from an accredited college
                            or university is required, normally with a
                            minimum overall GPA of 3.0 on a 4.0 scale and
                            a minimum 3.0 GPA in the applicant's major field.
                        </p>


                        <p>
                            Applicants below a 3.0 GPA may still be
                            considered based on the strength of the
                            remaining application.
                        </p>


                        <p>

                            Questions:
                            <br>

                            <a href="mailto:admissions@zfinstitute.com">
                                admissions@zfinstitute.com
                            </a>

                        </p>


                        <a
                            href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="zfi-button zfi-button-primary mt-2"
                        >

                            Start Application

                            <i
                                class="fa fa-arrow-right"
                                aria-hidden="true"
                            ></i>

                        </a>

                    </div>

                </div>



                {{-- =============================================
                     APPLICATION CHECKLIST
                ============================================== --}}

                <div class="col-lg-8 mb-4">

                    <div class="zfi-info-card">

                        <h3>
                            Application Checklist
                        </h3>


                        <ul class="zfi-checklist">

                            <li>
                                Completed online application with
                                supporting documents.
                            </li>


                            <li>
                                Statement of Purpose of approximately
                                500 words or two double-spaced pages.
                            </li>


                            <li>
                                Resume or Curriculum Vitae.
                            </li>


                            <li>
                                Two letters of recommendation: one from
                                a former professor or instructor and
                                one from a colleague, supervisor, or
                                other professional reference.
                            </li>


                            <li>
                                Selected applicants will be contacted
                                by the ZFI admissions committee for an
                                oral interview.
                            </li>


                            <li>
                                Admission remains conditional until all
                                requirements have been met. Readmission
                                is limited to one time and depends on
                                available space.
                            </li>

                        </ul>

                    </div>

                </div>

            </div>



            {{-- =============================================
                 STATEMENT OF PURPOSE
            ============================================== --}}

            <div class="zfi-sop-box">

                <h3>
                    Statement of Purpose
                </h3>


                <p>
                    Describe how your education with Zakat Foundation
                    Institute will further your professional and personal
                    goals. Your response should reflect ZFI's commitment
                    to understanding and improving the global aid and
                    development sector, especially in relation to
                    historically Muslim regions and the practice of
                    developmental and humanitarian studies.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ADMISSION TIMELINE
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="timeline"
    >

        <div class="container">


            <div class="zfi-section-heading">

                


                <h2 class="zfi-section-title">
                    Dates to Remember
                </h2>


                <p class="zfi-section-description">
                    Master of Arts in Humanitarian Leadership
                </p>

            </div>



            <div class="zfi-table-card">

                <div class="zfi-table-responsive">

                    <table class="zfi-table">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Milestone / Activity
                                </th>

                                <th>
                                    Date / Deadline
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr>

                                <td>
                                    1
                                </td>

                                <td>
                                    Admission Application Opens
                                </td>

                                <td>
                                    April 15, 2026 (Wednesday)
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    2
                                </td>

                                <td>
                                    Application Submission Deadline
                                </td>

                                <td>
                                    June 30, 2026 (Tuesday)
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    3
                                </td>

                                <td>
                                    Admission Committee Review & Interviews
                                </td>

                                <td>
                                    July 1–10, 2026
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    4
                                </td>

                                <td>
                                    Issuance of Provisional Admission Offers
                                </td>

                                <td>
                                    July 15, 2026 (Wednesday)
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    5
                                </td>

                                <td>
                                    Commitment Deposit Due
                                </td>

                                <td>
                                    July 25, 2026 (Saturday)
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    6
                                </td>

                                <td>
                                    Issuance of Admission Confirmations
                                </td>

                                <td>
                                    August 5, 2026 (Wednesday)
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    7
                                </td>

                                <td>
                                    Orientation
                                </td>

                                <td>
                                    August 20, 2026 (Thursday)
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    8
                                </td>

                                <td>
                                    Fall 2026 Term Commences
                                </td>

                                <td>
                                    August 30, 2026 (Sunday) — Tentative
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         PROGRAM CURRICULUM
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="curriculum"
    >

        <div class="container">


            <div class="zfi-section-heading">


                <h2 class="zfi-section-title">
                    Program Courses
                </h2>


                <p class="zfi-section-description">
                    A 30-credit curriculum combining ZFI coursework,
                    Indiana University coursework, applied writing,
                    a capstone, internship, and leadership portfolio.
                </p>

            </div>



            <div class="zfi-table-card">

                <div class="zfi-table-responsive">

                    <table class="zfi-table">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Course Name
                                </th>

                                <th>
                                    Credits
                                </th>

                                <th>
                                    Institution
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr>

                                <td>
                                    1
                                </td>

                                <td>
                                    Realizing the Localization Agenda
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    ZFI
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    2
                                </td>

                                <td>
                                    Understanding the Global Institutions
                                    of Aid and Development
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    ZFI
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    3
                                </td>

                                <td>
                                    Humanitarian Leadership Writing I
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    ZFI
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    4
                                </td>

                                <td>
                                    Humanitarian Leadership Writing II
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    ZFI
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    5
                                </td>

                                <td>
                                    Muslim Humanitarianism *
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    Indiana University
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    6
                                </td>

                                <td>
                                    Muslim Philanthropy *
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    Indiana University
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    7
                                </td>

                                <td>
                                    Muslim Humanitarianism (Capstone) *
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    Indiana University
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    8
                                </td>

                                <td>
                                    Internship at Indiana University *
                                </td>

                                <td>
                                    3 credits
                                </td>

                                <td>
                                    Indiana University
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    9
                                </td>

                                <td>
                                    Muslim Humanitarianism Leadership Portfolio
                                </td>

                                <td>
                                    6 credits
                                </td>

                                <td>
                                    ZFI
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>



                <div class="zfi-table-summary">

                    <span>
                        Total Credits (CrH): 30
                    </span>


                    <span>
                        * Indiana University credits are transferred to ZFI
                    </span>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FELLOWSHIP
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="fellowship"
    >

        <div class="container">

            <div class="zfi-fellowship-card">

                <div class="zfi-fellowship-content">

                    <div class="row align-items-center">


                        <div
                            class="
                                col-lg-9
                                mb-4
                                mb-lg-0
                            "
                        >

                            <span class="zfi-section-label">
                                Master of Arts
                            </span>


                            <h2>
                                The ZFI Fellowship
                            </h2>


                            <p>
                                Generously funded by the Zakat Foundation
                                of America and offered in collaboration
                                with the Center on Muslim Philanthropy,
                                the ZFI Fellowship prepares students to
                                lead impactful philanthropic initiatives
                                through advanced education and practical
                                training.
                            </p>

                        </div>



                        <div class="col-lg-3">

                            <a
                                href="https://www.zfinstitutes.com/fellowship/"
                                class="zfi-button"
                            >

                                Fellowship Details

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


                <p class="zfi-section-description">
                    Review common questions about admission,
                    documentation, English proficiency, degree
                    planning, and academic progression.
                </p>

            </div>



            <div class="zfi-faq-wrapper">


                {{-- FAQ 01 --}}

                <details class="zfi-faq-item">

                    <summary>
                        How can I apply for admission to ZFI?
                    </summary>


                    <div class="zfi-faq-answer">

                        Complete the online application and attach
                        soft copies of the required supporting documents.
                        Documents submitted later may be emailed to
                        admissions@zfinstitute.com.

                    </div>

                </details>



                {{-- FAQ 02 --}}

                <details class="zfi-faq-item">

                    <summary>
                        What is an official academic document?
                    </summary>


                    <div class="zfi-faq-answer">

                        An official transcript, examination result,
                        or degree certificate is an academic record
                        issued by the original college, university,
                        examining board, or secondary school in its
                        standard official language and format.

                    </div>

                </details>



                {{-- FAQ 03 --}}

                <details class="zfi-faq-item">

                    <summary>
                        Is conditional admission available without English proficiency?
                    </summary>


                    <div class="zfi-faq-answer">

                        Yes. A conditionally admitted student must
                        demonstrate the required level of English
                        proficiency before the beginning of the
                        second semester.

                    </div>

                </details>



                {{-- FAQ 04 --}}

                <details class="zfi-faq-item">

                    <summary>
                        Can the degree plan change?
                    </summary>


                    <div class="zfi-faq-answer">

                        Minor changes may be made to course order,
                        and optional classes may be added, but the
                        core courses are expected to remain the same.

                    </div>

                </details>



                {{-- FAQ 05 --}}

                <details class="zfi-faq-item">

                    <summary>
                        What happens if a student is not selected for admission to Indiana University?
                    </summary>


                    <div class="zfi-faq-answer">

                        ZFI states that it will provide the courses
                        originally planned for Indiana University,
                        allowing students to complete the M.A. in
                        Humanitarian Leadership through ZFI.

                    </div>

                </details>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ACADEMIC CALENDAR
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-white"
        id="calendar"
    >

        <div class="container">


            <div class="zfi-section-heading">

              


                <h2 class="zfi-section-title">
                    Academic Calendar — Fall 2025
                </h2>


                <p class="zfi-section-description">
                    The semester is organized into two
                    eight-week sessions.
                </p>

            </div>



            <div class="zfi-table-card">

                <div class="zfi-table-responsive">

                    <table class="zfi-table">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Activity
                                </th>

                                <th>
                                    First 8 Weeks
                                </th>

                                <th>
                                    Second 8 Weeks
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr>

                                <td>
                                    1
                                </td>

                                <td>
                                    Orientation(s)
                                </td>

                                <td>
                                    August 29 & 30, 2025
                                </td>

                                <td>
                                    —
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    2
                                </td>

                                <td>
                                    First Day of Classes
                                </td>

                                <td>
                                    Sunday, August 31, 2025
                                </td>

                                <td>
                                    Sunday, October 26, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    3
                                </td>

                                <td>
                                    Last Day to Drop Without Grade of “W”
                                </td>

                                <td>
                                    Saturday, September 6, 2025
                                </td>

                                <td>
                                    Saturday, November 1, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    4
                                </td>

                                <td>
                                    Commitment Deposit Deadline
                                </td>

                                <td>
                                    Wednesday, September 10, 2025
                                </td>

                                <td>
                                    Not specified
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    5
                                </td>

                                <td>
                                    Student Engagement Feedback Activity
                                </td>

                                <td>
                                    —
                                </td>

                                <td>
                                    November 20–21, 2025,
                                    10:00–11:00 AM EST
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    6
                                </td>

                                <td>
                                    Workshop / Webinar Alumni Talk Series
                                </td>

                                <td>
                                    Between September 14 & 20, 2025
                                </td>

                                <td>
                                    Between November 9 & 15, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    7
                                </td>

                                <td>
                                    Last Day of Classes
                                </td>

                                <td>
                                    Saturday, October 25, 2025
                                </td>

                                <td>
                                    Saturday, December 20, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    8
                                </td>

                                <td>
                                    Final Grades Entry Deadline
                                </td>

                                <td>
                                    Wednesday, October 29, 2025
                                </td>

                                <td>
                                    Wednesday, December 24, 2025
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    9
                                </td>

                                <td>
                                    Transcripts Available with Official Grades
                                </td>

                                <td>
                                    Saturday, November 1, 2025
                                </td>

                                <td>
                                    Saturday, December 27, 2025
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FINAL APPLICATION CTA
    ========================================================== --}}

    <section class="zfi-final-application">

        <div class="container">

            <div class="zfi-final-box">


                <div>

                    <span class="zfi-section-label">
                        Master of Arts
                    </span>


                    <h2>
                        Advance Your Humanitarian Leadership Journey
                    </h2>


                    <p>
                        Prepare your supporting documents and begin
                        your Master of Arts in Humanitarian Leadership
                        application through the ZFI admissions portal.
                    </p>

                </div>



                <a
                    href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="zfi-button zfi-button-primary"
                >

                    Apply Now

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