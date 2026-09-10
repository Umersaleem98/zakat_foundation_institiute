@include('layouts.home.head')

<title>Alumni | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI ALUMNI PAGE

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
        --zfi-text: #566572;
        --zfi-muted: #7b8790;
        --zfi-border: #e3e9ed;

        --zfi-shadow:
            0 14px 40px rgba(12, 74, 121, 0.08);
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
            url("{{ asset('templates/images/banners/Alumni.jpeg') }}");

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
        max-width: 820px;
    }


    /* =========================================================
       BREADCRUMB
    ========================================================== */

    .zfi-breadcrumb {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;

        gap: 9px;

        margin-bottom: 19px;
        padding: 9px 17px;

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
            rgba(255, 255, 255, 0.92);

        text-decoration: none;
    }


    .zfi-breadcrumb a:hover {
        color: var(--zfi-secondary);
    }


    .zfi-breadcrumb .separator {
        color: var(--zfi-secondary);
    }


    /* =========================================================
       HEADER TEXT
    ========================================================== */

    .zfi-page-header h1 {
        margin: 0 0 16px;

        color: var(--zfi-white);

        font-size:
            clamp(40px, 5vw, 58px);

        font-weight: 700;
        line-height: 1.12;

        letter-spacing: -0.4px;
    }


    .zfi-page-header p {
        max-width: 720px;

        margin: 0;

        color:
            rgba(255, 255, 255, 0.90);

        font-size: 17px;
        line-height: 1.8;
    }


    /* =========================================================
       COMMON SECTION
    ========================================================== */

    .zfi-section {
        padding: 88px 0;
    }


    .zfi-bg-white {
        background: var(--zfi-white);
    }


    .zfi-bg-light {
        background: var(--zfi-light);
    }


    /* =========================================================
       SECTION LABEL
    ========================================================== */

    .zfi-section-label {
        display: inline-block;

        margin-bottom: 13px;

        color: var(--zfi-accent);

        font-size: 13px;
        font-weight: 700;

        letter-spacing: 1.25px;

        text-transform: uppercase;
    }


    /* =========================================================
       SECTION TITLE
    ========================================================== */

    .zfi-section-title {
        margin: 0 0 18px;

        color: var(--zfi-primary);

        font-size:
            clamp(31px, 4vw, 44px);

        font-weight: 700;
        line-height: 1.23;

        letter-spacing: -0.25px;
    }


    .zfi-section-description {
        max-width: 760px;

        margin: 0;

        color: var(--zfi-text);

        font-size: 16px;
        line-height: 1.85;
    }


    /* =========================================================
       BUTTON
    ========================================================== */

    .zfi-button {
        min-height: 47px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 9px;

        padding: 12px 20px;

        color: var(--zfi-white) !important;

        background: var(--zfi-primary);

        border:
            1px solid var(--zfi-primary);

        border-radius: 8px;

        font-size: 13px;
        font-weight: 700;

        text-decoration: none !important;

        transition:
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-button:hover {
        color: var(--zfi-white) !important;

        background: var(--zfi-secondary);

        border-color: var(--zfi-secondary);

        transform: translateY(-2px);
    }


    .zfi-button-outline {
        color: var(--zfi-primary) !important;

        background: transparent;

        border-color:
            rgba(12, 74, 121, 0.28);
    }


    .zfi-button-outline:hover {
        color: var(--zfi-white) !important;

        background: var(--zfi-primary);

        border-color: var(--zfi-primary);
    }


    /* =========================================================
       INTRODUCTION
    ========================================================== */

    .zfi-alumni-intro {
        padding: 80px 0;
    }


    .zfi-alumni-intro-main {
        max-width: 560px;
    }


    .zfi-alumni-intro-main p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 16px;
        line-height: 1.9;
    }


    .zfi-alumni-intro-copy {
        padding-left: 35px;

        border-left:
            3px solid var(--zfi-secondary);
    }


    .zfi-alumni-intro-copy p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 15px;
        line-height: 1.9;
    }


    /* =========================================================
       STATISTICS
    ========================================================== */

    .zfi-alumni-stats {
        display: grid;

        grid-template-columns:
            repeat(3, minmax(0, 1fr));

        margin-top: 35px;

        border-top:
            1px solid var(--zfi-border);

        border-bottom:
            1px solid var(--zfi-border);
    }


    .zfi-stat {
        position: relative;

        padding: 24px 15px;

        text-align: center;
    }


    .zfi-stat:not(:last-child)::after {
        content: "";

        position: absolute;

        top: 22%;
        right: 0;
        bottom: 22%;

        width: 1px;

        background: var(--zfi-border);
    }


    .zfi-stat strong {
        display: block;

        margin-bottom: 6px;

        color: var(--zfi-primary);

        font-size: 31px;
        font-weight: 700;
        line-height: 1;
    }


    .zfi-stat span {
        color: var(--zfi-text);

        font-size: 13px;
        font-weight: 600;
    }


    /* =========================================================
       NEW - ALUMNI SUCCESS STORIES OVERVIEW
    ========================================================== */

    .zfi-success-overview {
        position: relative;

        padding: 90px 0;

        overflow: hidden;

        background: var(--zfi-light);
    }


    .zfi-success-overview::before {
        content: "";

        position: absolute;

        top: -130px;
        right: -130px;

        width: 320px;
        height: 320px;

        border:
            1px solid rgba(130, 178, 149, 0.13);

        border-radius: 50%;
    }


    .zfi-success-heading {
        max-width: 800px;

        margin:
            0 auto 45px;

        text-align: center;
    }


    .zfi-success-heading .zfi-section-description {
        margin:
            0 auto;
    }


    .zfi-success-grid .row {
        align-items: stretch;
    }


    .zfi-success-column {
        display: flex;
    }


    .zfi-success-card {
        position: relative;

        width: 100%;
        height: 100%;

        padding: 32px 28px;

        overflow: hidden;

        background: var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 16px;

        box-shadow:
            0 10px 30px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-success-card:hover {
        transform:
            translateY(-6px);

        border-color:
            rgba(130, 178, 149, 0.65);

        box-shadow:
            0 18px 40px rgba(12, 74, 121, 0.10);
    }


    .zfi-success-card::after {
        content: "";

        position: absolute;

        right: 28px;
        bottom: 0;
        left: 28px;

        height: 4px;

        background:
            var(--zfi-secondary);

        transform:
            scaleX(0);

        transform-origin: left;

        transition:
            transform 0.3s ease;
    }


    .zfi-success-card:hover::after {
        transform:
            scaleX(1);
    }


    .zfi-success-icon {
        width: 54px;
        height: 54px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 20px;

        color: var(--zfi-primary);

        background:
            var(--zfi-soft-green);

        border:
            1px solid rgba(130, 178, 149, 0.25);

        border-radius: 13px;

        font-size: 18px;

        transition:
            background-color 0.3s ease,
            color 0.3s ease;
    }


    .zfi-success-card:hover
    .zfi-success-icon {
        color: var(--zfi-white);

        background:
            var(--zfi-primary);
    }


    .zfi-success-card h3 {
        margin:
            0 0 11px;

        color:
            var(--zfi-primary);

        font-size: 20px;
        font-weight: 700;
        line-height: 1.4;
    }


    .zfi-success-card p {
        margin: 0;

        color:
            var(--zfi-text);

        font-size: 13.5px;
        line-height: 1.8;
    }


    /* =========================================================
       NEW - ALUMNI PORTAL
    ========================================================== */

    .zfi-alumni-portal-section {
        padding:
            90px 0;

        background:
            var(--zfi-white);
    }


    .zfi-alumni-portal {
        position: relative;

        overflow: hidden;

        padding:
            55px;

        background:
            var(--zfi-primary);

        border-radius: 22px;

        box-shadow:
            0 20px 48px rgba(12, 74, 121, 0.17);
    }


    .zfi-alumni-portal::before {
        content: "";

        position: absolute;

        top: -120px;
        right: -100px;

        width: 310px;
        height: 310px;

        border:
            1px solid rgba(255, 255, 255, 0.10);

        border-radius: 50%;
    }


    .zfi-alumni-portal::after {
        content: "";

        position: absolute;

        right: 0;
        bottom: 0;
        left: 0;

        height: 5px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-secondary),
                rgba(255, 255, 255, 0.35),
                var(--zfi-secondary)
            );
    }


    .zfi-alumni-portal-content,
    .zfi-alumni-portal-features {
        position: relative;
        z-index: 2;
    }


    .zfi-portal-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        margin-bottom: 12px;

        color:
            var(--zfi-secondary);

        font-size: 11px;
        font-weight: 700;

        letter-spacing: 1.3px;

        text-transform: uppercase;
    }


    .zfi-alumni-portal-content h2 {
        margin:
            0 0 17px;

        color:
            var(--zfi-white);

        font-size:
            clamp(30px, 4vw, 42px);

        font-weight: 700;
        line-height: 1.25;
    }


    .zfi-alumni-portal-content p {
        max-width: 620px;

        margin:
            0 0 25px;

        color:
            rgba(255, 255, 255, 0.76);

        font-size: 15px;
        line-height: 1.85;
    }


    .zfi-portal-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;

        padding:
            13px 20px;

        color:
            var(--zfi-primary) !important;

        background:
            var(--zfi-secondary);

        border:
            1px solid var(--zfi-secondary);

        border-radius: 8px;

        font-size: 12px;
        font-weight: 700;

        text-decoration:
            none !important;

        transition:
            background-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-portal-button:hover {
        color:
            var(--zfi-primary) !important;

        background:
            var(--zfi-white);

        transform:
            translateY(-2px);
    }


    .zfi-alumni-portal-features {
        display: grid;

        gap: 14px;
    }


    .zfi-portal-feature {
        display: grid;

        grid-template-columns:
            42px minmax(0, 1fr);

        align-items: center;

        gap: 13px;

        padding:
            15px 0;

        border-bottom:
            1px solid rgba(255, 255, 255, 0.13);
    }


    .zfi-portal-feature:last-child {
        border-bottom: 0;
    }


    .zfi-portal-feature-icon {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-secondary);

        border-radius: 10px;

        font-size: 14px;
    }


    .zfi-portal-feature h4 {
        margin:
            0 0 3px;

        color:
            var(--zfi-white);

        font-size: 15px;
        font-weight: 700;
    }


    .zfi-portal-feature p {
        margin: 0;

        color:
            rgba(255, 255, 255, 0.66);

        font-size: 12px;
        line-height: 1.65;
    }


    /* =========================================================
       NEW - VIRTUAL MEETUPS & WEBINARS
    ========================================================== */

    .zfi-alumni-events {
        padding:
            90px 0;

        background:
            var(--zfi-light);
    }


    .zfi-alumni-events-heading {
        max-width: 800px;

        margin:
            0 auto 45px;

        text-align: center;
    }


    .zfi-alumni-events-heading
    .zfi-section-description {
        margin:
            0 auto;
    }


    .zfi-event-column {
        display: flex;
    }


    .zfi-event-card {
        width: 100%;
        height: 100%;

        padding:
            30px 27px;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 16px;

        box-shadow:
            0 10px 30px rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-event-card:hover {
        transform:
            translateY(-5px);

        box-shadow:
            0 18px 38px rgba(12, 74, 121, 0.10);
    }


    .zfi-event-icon {
        width: 52px;
        height: 52px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 18px;

        color:
            var(--zfi-white);

        background:
            var(--zfi-primary);

        border-radius: 12px;

        font-size: 17px;
    }


    .zfi-event-card h3 {
        margin:
            0 0 10px;

        color:
            var(--zfi-primary);

        font-size: 20px;
        font-weight: 700;
    }


    .zfi-event-card p {
        margin:
            0 0 16px;

        color:
            var(--zfi-text);

        font-size: 13.5px;
        line-height: 1.8;
    }


    .zfi-event-meta {
        display: flex;
        align-items: center;
        gap: 7px;

        color:
            var(--zfi-muted);

        font-size: 11px;
        font-weight: 600;
    }


    .zfi-event-meta i {
        color:
            var(--zfi-secondary);
    }


    /* =========================================================
       NEW - OPPORTUNITIES & NETWORKING
    ========================================================== */

    .zfi-opportunities-section {
        padding:
            90px 0;

        background:
            var(--zfi-white);
    }


    .zfi-opportunities-wrapper {
        display: grid;

        grid-template-columns:
            minmax(0, 0.9fr)
            minmax(0, 1.1fr);

        gap: 55px;

        align-items: center;
    }


    .zfi-opportunities-intro {
        max-width: 520px;
    }


    .zfi-opportunities-intro p {
        margin:
            0 0 24px;

        color:
            var(--zfi-text);

        font-size: 15px;
        line-height: 1.85;
    }


    .zfi-opportunities-list {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 16px;
    }


    .zfi-opportunity-item {
        position: relative;

        padding:
            25px 22px;

        background:
            var(--zfi-light);

        border:
            1px solid var(--zfi-border);

        border-radius: 14px;

        transition:
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-opportunity-item:hover {
        transform:
            translateY(-4px);

        background:
            var(--zfi-soft-green);

        border-color:
            rgba(130, 178, 149, 0.55);
    }


    .zfi-opportunity-item i {
        display: block;

        margin-bottom: 14px;

        color:
            var(--zfi-primary);

        font-size: 20px;
    }


    .zfi-opportunity-item h4 {
        margin:
            0 0 8px;

        color:
            var(--zfi-primary);

        font-size: 16px;
        font-weight: 700;
    }


    .zfi-opportunity-item p {
        margin: 0;

        color:
            var(--zfi-text);

        font-size: 12.5px;
        line-height: 1.7;
    }


    /* =========================================================
       STORIES SECTION
    ========================================================== */

    .zfi-alumni-stories {
        position: relative;

        overflow: hidden;

        padding: 90px 0 95px;

        background: var(--zfi-light);
    }


    .zfi-alumni-stories::before {
        content: "";

        position: absolute;

        top: 0;
        left: 0;

        width: 100%;
        height: 4px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-primary),
                var(--zfi-secondary),
                var(--zfi-accent)
            );
    }


    /* =========================================================
       STORIES HEADER
    ========================================================== */

    .zfi-stories-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;

        gap: 30px;

        margin-bottom: 45px;
    }


    .zfi-stories-header-content {
        max-width: 720px;
    }


    .zfi-stories-header-content
    .zfi-section-description {
        max-width: 660px;
    }


    /* =========================================================
       SLIDE COUNTER
    ========================================================== */

    .zfi-slider-counter {
        flex: 0 0 auto;

        display: flex;
        align-items: baseline;

        gap: 7px;

        color: var(--zfi-muted);
    }


    .zfi-slider-counter-current {
        color: var(--zfi-primary);

        font-size: 32px;
        font-weight: 700;
    }


    .zfi-slider-counter-separator {
        color: var(--zfi-secondary);

        font-size: 17px;
    }


    .zfi-slider-counter-total {
        font-size: 14px;
        font-weight: 600;
    }


    /* =========================================================
       SLIDER
    ========================================================== */

    .zfi-alumni-slider {
        position: relative;

        width: 100%;

        outline: none;
    }


    .zfi-alumni-slider-viewport {
        width: 100%;

        overflow: hidden;
    }


    .zfi-alumni-slider-track {
        display: flex;

        width: 100%;

        transition:
            transform 0.65s
            cubic-bezier(0.22, 1, 0.36, 1);

        will-change: transform;
    }


    .zfi-alumni-slide {
        width: 100%;
        min-width: 100%;

        flex: 0 0 100%;
    }


    /* =========================================================
       SPOTLIGHT
    ========================================================== */

    .zfi-alumni-spotlight {
        display: grid;

        grid-template-columns:
            310px
            260px
            minmax(0, 1fr);

        align-items: stretch;

        min-height: 500px;

        background: var(--zfi-white);

        border-top:
            1px solid var(--zfi-border);

        border-bottom:
            1px solid var(--zfi-border);
    }


    /* =========================================================
       IMAGE COLUMN
    ========================================================== */

    .zfi-alumni-photo-column {
        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 42px 30px;

        background: #eef3f5;
    }


    .zfi-alumni-photo-column::after {
        content: "";

        position: absolute;

        top: 0;
        right: 0;
        bottom: 0;

        width: 1px;

        background:
            var(--zfi-border);
    }


    .zfi-alumni-photo {
        position: relative;

        width: 250px;
        height: 320px;

        overflow: hidden;

        background:
            linear-gradient(
                145deg,
                #dfe8ec,
                #f2f5f6
            );

        border-radius: 10px;

        box-shadow:
            0 14px 35px
            rgba(12, 74, 121, 0.11);
    }


    .zfi-alumni-photo img {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center top;
    }


    .zfi-alumni-photo-placeholder {
        width: 100%;
        height: 100%;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-white);

        background:
            linear-gradient(
                145deg,
                var(--zfi-primary),
                #183f5e
            );

        font-size: 52px;
        font-weight: 700;

        letter-spacing: 3px;
    }


    .zfi-alumni-cohort {
        position: absolute;

        right: 16px;
        bottom: 25px;

        padding: 8px 12px;

        color: var(--zfi-white);

        background: var(--zfi-accent);

        font-size: 10px;
        font-weight: 700;

        letter-spacing: 0.6px;

        text-transform: uppercase;
    }


    /* =========================================================
       PROFILE COLUMN
    ========================================================== */

    .zfi-alumni-profile-column {
        display: flex;
        flex-direction: column;
        justify-content: center;

        min-width: 0;

        padding: 42px 30px;

        border-right:
            1px solid var(--zfi-border);
    }


    .zfi-alumni-story-number {
        display: block;

        margin-bottom: 14px;

        color: var(--zfi-accent);

        font-size: 11px;
        font-weight: 700;

        letter-spacing: 1.15px;

        text-transform: uppercase;
    }


    .zfi-alumni-name {
        margin: 0 0 12px;

        color: var(--zfi-primary);

        font-size: 28px;
        font-weight: 700;
        line-height: 1.25;

        letter-spacing: -0.3px;
    }


    .zfi-alumni-job {
        margin: 0 0 5px;

        color: var(--zfi-dark);

        font-size: 15px;
        font-weight: 700;
        line-height: 1.5;
    }


    .zfi-alumni-company {
        margin: 0 0 23px;

        color: var(--zfi-text);

        font-size: 13px;
        line-height: 1.6;
    }


    .zfi-alumni-company i {
        margin-right: 6px;

        color: var(--zfi-secondary);
    }


    .zfi-alumni-profile-info {
        display: grid;

        gap: 14px;

        margin-top: 4px;
    }


    .zfi-alumni-profile-item {
        display: grid;

        grid-template-columns:
            28px minmax(0, 1fr);

        gap: 9px;

        align-items: start;
    }


    .zfi-alumni-profile-icon {
        width: 28px;
        height: 28px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-primary);

        background:
            var(--zfi-soft-green);

        border-radius: 6px;

        font-size: 9px;
    }


    .zfi-alumni-profile-text {
        min-width: 0;
    }


    .zfi-alumni-profile-text span {
        display: block;

        margin-bottom: 2px;

        color: var(--zfi-muted);

        font-size: 9px;
        font-weight: 700;

        letter-spacing: 0.55px;

        text-transform: uppercase;
    }


    .zfi-alumni-profile-text strong {
        display: block;

        color: var(--zfi-dark);

        font-size: 12px;
        font-weight: 600;
        line-height: 1.55;

        overflow-wrap: anywhere;
    }


    /* =========================================================
       STORY COLUMN
    ========================================================== */

    .zfi-alumni-story-column {
        position: relative;

        min-width: 0;

        display: flex;
        flex-direction: column;

        padding: 42px 42px 38px;
    }


    .zfi-alumni-story-column::before {
        content: "“";

        position: absolute;

        top: 18px;
        right: 35px;

        color:
            rgba(12, 74, 121, 0.07);

        font-family:
            Georgia, serif;

        font-size: 105px;
        line-height: 1;
    }


    .zfi-alumni-story-label {
        position: relative;
        z-index: 2;

        display: inline-flex;
        align-items: center;

        gap: 9px;

        margin-bottom: 10px;

        color: var(--zfi-accent);

        font-size: 11px;
        font-weight: 700;

        letter-spacing: 1px;

        text-transform: uppercase;
    }


    .zfi-alumni-story-title {
        position: relative;
        z-index: 2;

        max-width: 650px;

        margin: 0 0 14px;

        color: var(--zfi-primary);

        font-size:
            clamp(21px, 2.4vw, 29px);

        font-weight: 700;
        line-height: 1.35;
    }


    .zfi-alumni-story-lead {
        position: relative;
        z-index: 2;

        max-width: 680px;

        margin: 0 0 17px;

        color: var(--zfi-dark);

        font-size: 15px;
        font-weight: 500;
        line-height: 1.8;
    }


    .zfi-alumni-story-scroll {
        position: relative;
        z-index: 2;

        max-height: 220px;

        padding-right: 13px;

        overflow-y: auto;

        scrollbar-width: thin;

        scrollbar-color:
            var(--zfi-secondary)
            transparent;
    }


    .zfi-alumni-story-scroll::-webkit-scrollbar {
        width: 5px;
    }


    .zfi-alumni-story-scroll::-webkit-scrollbar-track {
        background: transparent;
    }


    .zfi-alumni-story-scroll::-webkit-scrollbar-thumb {
        background: var(--zfi-secondary);

        border-radius: 20px;
    }


    .zfi-alumni-story-scroll p {
        margin: 0 0 14px;

        color: var(--zfi-text);

        font-size: 14px;
        line-height: 1.88;
    }


    .zfi-alumni-story-scroll p:last-child {
        margin-bottom: 0;
    }


    .zfi-alumni-quote {
        position: relative;
        z-index: 2;

        margin:
            auto 0 0;

        padding:
            17px 18px 17px 20px;

        color: var(--zfi-dark);

        background:
            var(--zfi-soft-green);

        border-left:
            3px solid var(--zfi-secondary);

        font-size: 13px;
        font-style: italic;
        line-height: 1.75;
    }


    /* =========================================================
       SLIDER NAVIGATION
    ========================================================== */

    .zfi-slider-navigation {
        display: grid;

        grid-template-columns:
            auto minmax(120px, 1fr) auto;

        align-items: center;

        gap: 22px;

        margin-top: 28px;
    }


    .zfi-slider-arrows {
        display: flex;
        align-items: center;

        gap: 8px;
    }


    .zfi-slider-arrow {
        width: 45px;
        height: 45px;

        flex: 0 0 45px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color: var(--zfi-primary);

        background: var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 7px;

        cursor: pointer;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease;
    }


    .zfi-slider-arrow:hover {
        color: var(--zfi-white);

        background: var(--zfi-primary);

        border-color: var(--zfi-primary);
    }


    .zfi-slider-arrow:disabled {
        opacity: 0.35;

        cursor: default;
    }


    .zfi-slider-progress {
        position: relative;

        width: 100%;
        height: 3px;

        overflow: hidden;

        background: #dce3e7;
    }


    .zfi-slider-progress-bar {
        width: 0;
        height: 100%;

        background:
            linear-gradient(
                90deg,
                var(--zfi-secondary),
                var(--zfi-primary)
            );

        transition:
            width 0.45s ease;
    }


    .zfi-slider-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;

        gap: 15px;
    }


    .zfi-slider-dots {
        display: flex;
        align-items: center;

        gap: 6px;
    }


    .zfi-slider-dot {
        width: 8px;
        height: 8px;

        padding: 0;

        background: #c6d0d6;

        border: 0;
        border-radius: 50%;

        cursor: pointer;

        transition:
            width 0.3s ease,
            background-color 0.3s ease,
            border-radius 0.3s ease;
    }


    .zfi-slider-dot.is-active {
        width: 25px;

        background: var(--zfi-primary);

        border-radius: 20px;
    }


    .zfi-slider-pause {
        min-height: 38px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 7px;

        padding: 8px 12px;

        color: var(--zfi-text);

        background: transparent;

        border:
            1px solid var(--zfi-border);

        border-radius: 7px;

        font-size: 10px;
        font-weight: 700;

        cursor: pointer;
    }


    .zfi-slider-pause:hover {
        color: var(--zfi-primary);

        border-color: var(--zfi-secondary);
    }


    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .zfi-alumni-empty {
        padding: 60px 25px;

        text-align: center;

        background: var(--zfi-white);

        border-top:
            1px solid var(--zfi-border);

        border-bottom:
            1px solid var(--zfi-border);
    }


    .zfi-alumni-empty i {
        display: block;

        margin-bottom: 16px;

        color: var(--zfi-secondary);

        font-size: 40px;
    }


    .zfi-alumni-empty h3 {
        margin: 0 0 8px;

        color: var(--zfi-primary);

        font-size: 22px;
        font-weight: 700;
    }


    .zfi-alumni-empty p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 14px;
    }


    /* =========================================================
       FINAL CTA
    ========================================================== */

    .zfi-final-section {
        padding: 70px 0 90px;

        background: var(--zfi-white);
    }


    .zfi-final-layout {
        display: grid;

        grid-template-columns:
            minmax(0, 1fr) auto;

        align-items: center;

        gap: 40px;

        padding:
            0 0 34px;

        border-bottom:
            1px solid var(--zfi-border);
    }


    .zfi-final-content {
        max-width: 720px;
    }


    .zfi-final-content h2 {
        margin: 0 0 10px;

        color: var(--zfi-primary);

        font-size:
            clamp(27px, 3vw, 35px);

        font-weight: 700;
        line-height: 1.3;
    }


    .zfi-final-content p {
        margin: 0;

        color: var(--zfi-text);

        font-size: 15px;
        line-height: 1.8;
    }


    /* =========================================================
       RESPONSIVE - LARGE TABLET
    ========================================================== */

    @media (max-width: 1199.98px) {

        .zfi-alumni-spotlight {
            grid-template-columns:
                270px
                230px
                minmax(0, 1fr);
        }


        .zfi-alumni-photo-column {
            padding:
                35px 25px;
        }


        .zfi-alumni-photo {
            width: 215px;
            height: 290px;
        }


        .zfi-alumni-profile-column {
            padding:
                35px 24px;
        }


        .zfi-alumni-story-column {
            padding:
                35px 30px;
        }


        .zfi-alumni-portal {
            padding: 45px;
        }

    }


    /* =========================================================
       TABLET
    ========================================================== */

    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 72px 0;
        }


        .zfi-alumni-intro {
            padding: 70px 0;
        }


        .zfi-alumni-intro-copy {
            padding-left: 25px;
        }


        .zfi-stories-header {
            align-items: flex-start;
        }


        .zfi-alumni-spotlight {
            grid-template-columns:
                280px minmax(0, 1fr);

            min-height: auto;
        }


        .zfi-alumni-photo-column {
            grid-column: 1;
            grid-row: 1;

            min-height: 390px;
        }


        .zfi-alumni-profile-column {
            grid-column: 2;
            grid-row: 1;

            min-height: 390px;

            border-right: 0;
        }


        .zfi-alumni-story-column {
            grid-column:
                1 / -1;

            grid-row: 2;

            min-height: 410px;

            border-top:
                1px solid var(--zfi-border);
        }


        .zfi-alumni-story-scroll {
            max-height: 210px;
        }


        .zfi-opportunities-wrapper {
            grid-template-columns:
                1fr;

            gap: 35px;
        }


        .zfi-opportunities-intro {
            max-width: 700px;
        }

    }


    /* =========================================================
       MOBILE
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


        .zfi-section,
        .zfi-alumni-stories,
        .zfi-success-overview,
        .zfi-alumni-portal-section,
        .zfi-alumni-events,
        .zfi-opportunities-section {
            padding:
                62px 0;
        }


        .zfi-alumni-intro-copy {
            margin-top: 25px;
            padding-left: 20px;
        }


        .zfi-alumni-intro-main p,
        .zfi-alumni-intro-copy p {
            font-size: 15px;
        }


        .zfi-alumni-stats {
            grid-template-columns:
                1fr;
        }


        .zfi-stat:not(:last-child)::after {
            top: auto;
            right: 15%;
            bottom: 0;
            left: 15%;

            width: auto;
            height: 1px;
        }


        .zfi-stories-header {
            align-items: flex-start;

            flex-direction: column;

            gap: 13px;
        }


        .zfi-alumni-spotlight {
            display: block;

            min-height: auto;
        }


        .zfi-alumni-photo-column {
            min-height: auto;

            padding:
                30px 20px;

            border-bottom:
                1px solid var(--zfi-border);
        }


        .zfi-alumni-photo-column::after {
            display: none;
        }


        .zfi-alumni-photo {
            width: 210px;
            height: 270px;

            margin: 0 auto;
        }


        .zfi-alumni-cohort {
            right:
                calc(50% - 125px);

            bottom: 38px;
        }


        .zfi-alumni-profile-column {
            min-height: auto;

            padding:
                28px 24px;

            border-right: 0;

            border-bottom:
                1px solid var(--zfi-border);
        }


        .zfi-alumni-name {
            font-size: 26px;
        }


        .zfi-alumni-profile-info {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }


        .zfi-alumni-story-column {
            min-height: auto;

            padding:
                30px 24px;
        }


        .zfi-alumni-story-title {
            font-size: 23px;
        }


        .zfi-alumni-story-scroll {
            max-height: 260px;
        }


        .zfi-alumni-story-scroll p {
            font-size: 14px;
        }


        .zfi-alumni-quote {
            margin-top: 22px;
        }


        .zfi-slider-navigation {
            grid-template-columns:
                auto 1fr;

            gap: 15px;
        }


        .zfi-slider-progress {
            grid-column:
                1 / -1;

            grid-row: 1;
        }


        .zfi-slider-arrows {
            grid-column: 1;
            grid-row: 2;
        }


        .zfi-slider-right {
            grid-column: 2;
            grid-row: 2;
        }


        .zfi-slider-dots {
            display: none;
        }


        .zfi-alumni-portal {
            padding:
                35px 27px;

            border-radius: 17px;
        }


        .zfi-alumni-portal-features {
            margin-top: 35px;
        }


        .zfi-opportunities-list {
            grid-template-columns:
                1fr;
        }


        .zfi-final-section {
            padding:
                55px 0 70px;
        }


        .zfi-final-layout {
            grid-template-columns:
                1fr;

            gap: 25px;
        }


        .zfi-final-layout
        .zfi-button {
            width: 100%;
        }

    }


    /* =========================================================
       SMALL MOBILE
    ========================================================== */

    @media (max-width: 575.98px) {

        .zfi-page-header h1 {
            font-size: 35px;
        }


        .zfi-breadcrumb {
            font-size: 10px;
        }


        .zfi-section-title {
            font-size: 29px;
        }


        .zfi-alumni-photo {
            width: 185px;
            height: 240px;
        }


        .zfi-alumni-cohort {
            right:
                calc(50% - 112px);

            font-size: 9px;
        }


        .zfi-alumni-profile-column,
        .zfi-alumni-story-column {
            padding-right: 19px;
            padding-left: 19px;
        }


        .zfi-alumni-profile-info {
            grid-template-columns:
                1fr;
        }


        .zfi-alumni-name {
            font-size: 24px;
        }


        .zfi-alumni-story-title {
            font-size: 21px;
        }


        .zfi-slider-arrow {
            width: 42px;
            height: 42px;

            flex-basis: 42px;
        }


        .zfi-slider-pause span {
            display: none;
        }


        .zfi-success-card,
        .zfi-event-card,
        .zfi-opportunity-item {
            padding:
                25px 20px;
        }


        .zfi-alumni-portal {
            padding:
                30px 21px;
        }


        .zfi-alumni-portal-content h2 {
            font-size: 29px;
        }

    }


    /* =========================================================
       REDUCED MOTION
    ========================================================== */

    @media (prefers-reduced-motion: reduce) {

        .zfi-alumni-slider-track,
        .zfi-slider-progress-bar,
        .zfi-success-card,
        .zfi-event-card,
        .zfi-opportunity-item {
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
        aria-labelledby="alumni-page-title"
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
                        Alumni
                    </strong>

                </nav>


                <h1 id="alumni-page-title">
                    Our Alumni
                </h1>


                <p>
                    Meet ZFI fellows applying scholarship,
                    professional leadership, and service to
                    humanitarian and philanthropic work around
                    the world.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         INTRODUCTION / ABOUT OUR ALUMNI
    ========================================================== --}}

    <section class="zfi-alumni-intro zfi-bg-white">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-5">

                    <div class="zfi-alumni-intro-main">

                        <span class="zfi-section-label">
                            A Community of Change-Makers
                        </span>


                        <h2 class="zfi-section-title">
                            Leadership Beyond the Classroom
                        </h2>


                        <p>
                            ZFI graduates apply their academic
                            knowledge, professional experience,
                            and commitment to service across
                            diverse communities and institutions.
                        </p>

                    </div>

                </div>


                <div class="col-lg-7">

                    <div class="zfi-alumni-intro-copy">

                        <p>
                            ZFI alumni contribute to humanitarian aid,
                            philanthropy, nonprofit leadership, research,
                            education, healthcare, social justice, and
                            community development across the world.
                            Their stories demonstrate how education
                            rooted in purpose can strengthen organizations
                            and improve lives.
                        </p>

                    </div>


                    <div class="zfi-alumni-stats">

                        <div class="zfi-stat">

                            <strong>
                                {{ $alumni->count() }}
                            </strong>

                            <span>
                                Featured Fellows
                            </span>

                        </div>


                        <div class="zfi-stat">

                            <strong>
                                {{
                                    $alumni
                                        ->pluck('location')
                                        ->filter()
                                        ->unique()
                                        ->count()
                                }}
                            </strong>

                            <span>
                                Locations Represented
                            </span>

                        </div>


                        <div class="zfi-stat">

                            <strong>
                                {{ $graduationYears->count() }}
                            </strong>

                            <span>
                                Featured Cohorts
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         NEW SECTION
         OUR ALUMNI SUCCESS STORIES
    ========================================================== --}}

    <section class="zfi-success-overview">

        <div class="container">

            <div class="zfi-success-heading">

                <span class="zfi-section-label">
                    Our Alumni
                </span>


                <h2 class="zfi-section-title">
                    Success Stories That Inspire
                </h2>


                <p class="zfi-section-description">
                    Our alumni carry the ZFI mission into
                    institutions and communities around the world.
                    Their professional journeys demonstrate how
                    education, ethical leadership, and service can
                    create meaningful and lasting impact.
                </p>

            </div>


            <div class="zfi-success-grid">

                <div class="row g-4">

                    <div class="col-lg-4 col-md-6 zfi-success-column">

                        <article class="zfi-success-card">

                            <div class="zfi-success-icon">
                                <i
                                    class="fa fa-globe"
                                    aria-hidden="true"
                                ></i>
                            </div>


                            <h3>
                                Global Leadership
                            </h3>


                            <p>
                                ZFI alumni contribute to humanitarian,
                                philanthropic, academic, and nonprofit
                                organizations across diverse regions,
                                bringing purpose-driven leadership into
                                their professional work.
                            </p>

                        </article>

                    </div>


                    <div class="col-lg-4 col-md-6 zfi-success-column">

                        <article class="zfi-success-card">

                            <div class="zfi-success-icon">
                                <i
                                    class="fa fa-users"
                                    aria-hidden="true"
                                ></i>
                            </div>


                            <h3>
                                Community Impact
                            </h3>


                            <p>
                                Alumni apply their knowledge to strengthen
                                communities, improve institutions, expand
                                access to opportunity, and respond to
                                complex social and humanitarian needs.
                            </p>

                        </article>

                    </div>


                    <div class="col-lg-4 col-md-6 zfi-success-column">

                        <article class="zfi-success-card">

                            <div class="zfi-success-icon">
                                <i
                                    class="fa fa-lightbulb-o"
                                    aria-hidden="true"
                                ></i>
                            </div>


                            <h3>
                                Knowledge in Action
                            </h3>


                            <p>
                                The ZFI alumni experience extends beyond
                                academic achievement by encouraging
                                graduates to translate learning into
                                responsible practice, innovation, and
                                meaningful service.
                            </p>

                        </article>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ALUMNI STORIES SLIDER
    ========================================================== --}}

    <section
        class="zfi-alumni-stories"
        aria-labelledby="zfi-alumni-stories-title"
    >

        <div class="container">

            <div class="zfi-stories-header">

                <div class="zfi-stories-header-content">

                    <span class="zfi-section-label">
                        Voices of ZFI
                    </span>


                    <h2
                        class="zfi-section-title"
                        id="zfi-alumni-stories-title"
                    >
                        Alumni Stories
                    </h2>


                    <p class="zfi-section-description">
                        Explore the professional journeys and personal
                        experiences of ZFI fellows making meaningful
                        contributions across communities and institutions.
                    </p>

                </div>


                @if ($alumni->count() > 0)

                    <div
                        class="zfi-slider-counter"
                        aria-live="polite"
                    >

                        <span
                            class="zfi-slider-counter-current"
                            id="zfiAlumniCurrent"
                        >
                            01
                        </span>


                        <span class="zfi-slider-counter-separator">
                            /
                        </span>


                        <span
                            class="zfi-slider-counter-total"
                            id="zfiAlumniTotal"
                        >
                            {{
                                str_pad(
                                    $alumni->count(),
                                    2,
                                    '0',
                                    STR_PAD_LEFT
                                )
                            }}
                        </span>

                    </div>

                @endif

            </div>



            @if ($alumni->count() > 0)

                <div
                    class="zfi-alumni-slider"
                    id="zfiAlumniSlider"
                    tabindex="0"
                    aria-roledescription="carousel"
                    aria-label="ZFI alumni stories"
                >

                    <div
                        class="zfi-alumni-slider-viewport"
                        id="zfiAlumniViewport"
                    >

                        <div
                            class="zfi-alumni-slider-track"
                            id="zfiAlumniTrack"
                        >

                            @foreach ($alumni as $index => $item)

                                @php

                                    $initials = collect(
                                        preg_split(
                                            '/\s+/',
                                            trim($item->name)
                                        )
                                    )
                                        ->filter()
                                        ->take(2)
                                        ->map(
                                            fn ($part) =>
                                                mb_strtoupper(
                                                    mb_substr(
                                                        $part,
                                                        0,
                                                        1
                                                    )
                                                )
                                        )
                                        ->implode('');


                                    $slideNumber = str_pad(
                                        $index + 1,
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    );

                                @endphp


                                <article
                                    class="zfi-alumni-slide"
                                    data-zfi-alumni-slide
                                    aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                                    aria-label="Alumni story {{ $index + 1 }} of {{ $alumni->count() }}"
                                >

                                    <div class="zfi-alumni-spotlight">


                                        {{-- IMAGE COLUMN --}}

                                        <div class="zfi-alumni-photo-column">

                                            <div class="zfi-alumni-photo">

                                                @if ($item->image)

                                                    <img
                                                        src="{{
                                                            asset(
                                                                'templates/images/alumni/' .
                                                                $item->image
                                                            )
                                                        }}"
                                                        alt="{{ $item->name }}"
                                                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                                    >

                                                @else

                                                    <div
                                                        class="zfi-alumni-photo-placeholder"
                                                        aria-label="{{ $item->name }}"
                                                    >
                                                        {{ $initials }}
                                                    </div>

                                                @endif

                                            </div>


                                            @if ($item->graduation_year)

                                                <span class="zfi-alumni-cohort">

                                                    Cohort
                                                    {{ $item->graduation_year }}

                                                </span>

                                            @elseif ($item->program)

                                                <span class="zfi-alumni-cohort">
                                                    ZFI Alumni
                                                </span>

                                            @endif

                                        </div>



                                        {{-- PROFILE COLUMN --}}

                                        <div class="zfi-alumni-profile-column">

                                            <span class="zfi-alumni-story-number">

                                                Alumni
                                                {{ $slideNumber }}

                                            </span>


                                            <h3 class="zfi-alumni-name">
                                                {{ $item->name }}
                                            </h3>


                                            @if ($item->job_title)

                                                <p class="zfi-alumni-job">
                                                    {{ $item->job_title }}
                                                </p>

                                            @elseif ($item->department)

                                                <p class="zfi-alumni-job">
                                                    {{ $item->department }}
                                                </p>

                                            @endif


                                            @if ($item->company)

                                                <p class="zfi-alumni-company">

                                                    <i
                                                        class="fa fa-building-o"
                                                        aria-hidden="true"
                                                    ></i>

                                                    {{ $item->company }}

                                                </p>

                                            @elseif (
                                                $item->department &&
                                                $item->job_title
                                            )

                                                <p class="zfi-alumni-company">
                                                    {{ $item->department }}
                                                </p>

                                            @endif



                                            <div class="zfi-alumni-profile-info">

                                                @if ($item->program)

                                                    <div class="zfi-alumni-profile-item">

                                                        <span class="zfi-alumni-profile-icon">

                                                            <i
                                                                class="fa fa-graduation-cap"
                                                                aria-hidden="true"
                                                            ></i>

                                                        </span>


                                                        <div class="zfi-alumni-profile-text">

                                                            <span>
                                                                Program
                                                            </span>

                                                            <strong>
                                                                {{ $item->program }}
                                                            </strong>

                                                        </div>

                                                    </div>

                                                @endif


                                                @if ($item->graduation_year)

                                                    <div class="zfi-alumni-profile-item">

                                                        <span class="zfi-alumni-profile-icon">

                                                            <i
                                                                class="fa fa-calendar"
                                                                aria-hidden="true"
                                                            ></i>

                                                        </span>


                                                        <div class="zfi-alumni-profile-text">

                                                            <span>
                                                                Cohort
                                                            </span>

                                                            <strong>
                                                                {{ $item->graduation_year }}
                                                            </strong>

                                                        </div>

                                                    </div>

                                                @endif


                                                @if ($item->location)

                                                    <div class="zfi-alumni-profile-item">

                                                        <span class="zfi-alumni-profile-icon">

                                                            <i
                                                                class="fa fa-map-marker"
                                                                aria-hidden="true"
                                                            ></i>

                                                        </span>


                                                        <div class="zfi-alumni-profile-text">

                                                            <span>
                                                                Location
                                                            </span>

                                                            <strong>
                                                                {{ $item->location }}
                                                            </strong>

                                                        </div>

                                                    </div>

                                                @endif


                                                @if (
                                                    $item->department &&
                                                    !$item->job_title
                                                )

                                                    <div class="zfi-alumni-profile-item">

                                                        <span class="zfi-alumni-profile-icon">

                                                            <i
                                                                class="fa fa-university"
                                                                aria-hidden="true"
                                                            ></i>

                                                        </span>


                                                        <div class="zfi-alumni-profile-text">

                                                            <span>
                                                                Department
                                                            </span>

                                                            <strong>
                                                                {{ $item->department }}
                                                            </strong>

                                                        </div>

                                                    </div>

                                                @endif

                                            </div>

                                        </div>



                                        {{-- STORY COLUMN --}}

                                        <div class="zfi-alumni-story-column">

                                            <span class="zfi-alumni-story-label">
                                                Alumni Experience
                                            </span>


                                            @if ($item->story_title)

                                                <h4 class="zfi-alumni-story-title">
                                                    {{ $item->story_title }}
                                                </h4>

                                            @else

                                                <h4 class="zfi-alumni-story-title">

                                                    The Journey of
                                                    {{ $item->name }}

                                                </h4>

                                            @endif


                                            @if ($item->short_description)

                                                <p class="zfi-alumni-story-lead">
                                                    {{ $item->short_description }}
                                                </p>

                                            @elseif (!$item->story)

                                                <p class="zfi-alumni-story-lead">

                                                    {{ $item->name }}
                                                    is part of the growing
                                                    ZFI alumni community,
                                                    applying education,
                                                    leadership, and service
                                                    through professional and
                                                    humanitarian work.

                                                </p>

                                            @endif


                                            @if ($item->story)

                                                <div class="zfi-alumni-story-scroll">

                                                    <p>
                                                        {!!
                                                            nl2br(
                                                                e(
                                                                    $item->story
                                                                )
                                                            )
                                                        !!}
                                                    </p>

                                                </div>

                                            @elseif ($item->short_description)

                                                <div class="zfi-alumni-story-scroll">

                                                    <p>
                                                        {{ $item->short_description }}
                                                    </p>

                                                </div>

                                            @endif


                                            @if ($item->quote)

                                                <blockquote class="zfi-alumni-quote">

                                                    “{{ $item->quote }}”

                                                </blockquote>

                                            @endif

                                        </div>

                                    </div>

                                </article>

                            @endforeach

                        </div>

                    </div>



                    {{-- SLIDER NAVIGATION --}}

                    <div class="zfi-slider-navigation">

                        <div class="zfi-slider-arrows">

                            <button
                                type="button"
                                class="zfi-slider-arrow"
                                id="zfiAlumniPrevious"
                                aria-label="Previous alumni story"
                            >

                                <i
                                    class="fa fa-arrow-left"
                                    aria-hidden="true"
                                ></i>

                            </button>


                            <button
                                type="button"
                                class="zfi-slider-arrow"
                                id="zfiAlumniNext"
                                aria-label="Next alumni story"
                            >

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </button>

                        </div>


                        <div
                            class="zfi-slider-progress"
                            aria-hidden="true"
                        >

                            <div
                                class="zfi-slider-progress-bar"
                                id="zfiAlumniProgress"
                            ></div>

                        </div>


                        <div class="zfi-slider-right">

                            <div
                                class="zfi-slider-dots"
                                id="zfiAlumniDots"
                            >

                                @foreach ($alumni as $index => $item)

                                    <button
                                        type="button"
                                        class="
                                            zfi-slider-dot
                                            {{ $index === 0 ? 'is-active' : '' }}
                                        "
                                        data-zfi-alumni-dot="{{ $index }}"
                                        aria-label="View {{ $item->name }} story"
                                        aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                    ></button>

                                @endforeach

                            </div>


                            @if ($alumni->count() > 1)

                                <button
                                    type="button"
                                    class="zfi-slider-pause"
                                    id="zfiAlumniPause"
                                    aria-label="Pause alumni slider"
                                >

                                    <i
                                        class="fa fa-pause"
                                        aria-hidden="true"
                                    ></i>

                                    <span>
                                        Pause
                                    </span>

                                </button>

                            @endif

                        </div>

                    </div>

                </div>

            @else

                <div class="zfi-alumni-empty">

                    <i
                        class="fa fa-users"
                        aria-hidden="true"
                    ></i>


                    <h3>
                        Alumni Stories Coming Soon
                    </h3>


                    <p>
                        Featured ZFI alumni profiles and success
                        stories will be available here soon.
                    </p>

                </div>

            @endif

        </div>

    </section>



    {{-- =========================================================
         NEW SECTION
         DEDICATED ALUMNI PORTAL
    ========================================================== --}}

    <section class="zfi-alumni-portal-section">

        <div class="container">

            <div class="zfi-alumni-portal">

                <div class="row align-items-center">

                    <div class="col-lg-6 mb-5 mb-lg-0">

                        <div class="zfi-alumni-portal-content">

                            <span class="zfi-portal-label">

                                <i
                                    class="fa fa-user-circle"
                                    aria-hidden="true"
                                ></i>

                                Alumni Community
                            </span>


                            <h2>
                                Dedicated Alumni Portal
                            </h2>


                            <p>
                                The ZFI Alumni Portal is designed to keep
                                graduates connected beyond the classroom.
                                Alumni can access community resources,
                                engage with fellow graduates, discover
                                professional opportunities, and remain
                                connected with the Institute.
                            </p>


                            <a
                                href="{{ url('/alumni/login') }}"
                                class="zfi-portal-button"
                            >

                                Alumni Portal Login

                                <i
                                    class="fa fa-sign-in"
                                    aria-hidden="true"
                                ></i>

                            </a>

                        </div>

                    </div>


                    <div class="col-lg-5 offset-lg-1">

                        <div class="zfi-alumni-portal-features">

                            <div class="zfi-portal-feature">

                                <div class="zfi-portal-feature-icon">

                                    <i
                                        class="fa fa-users"
                                        aria-hidden="true"
                                    ></i>

                                </div>


                                <div>

                                    <h4>
                                        Community Directory
                                    </h4>

                                    <p>
                                        Connect with fellow alumni,
                                        classmates, professionals,
                                        and members of the ZFI network.
                                    </p>

                                </div>

                            </div>


                            <div class="zfi-portal-feature">

                                <div class="zfi-portal-feature-icon">

                                    <i
                                        class="fa fa-calendar"
                                        aria-hidden="true"
                                    ></i>

                                </div>


                                <div>

                                    <h4>
                                        Alumni Events
                                    </h4>

                                    <p>
                                        Stay informed about upcoming
                                        webinars, community meetings,
                                        and professional gatherings.
                                    </p>

                                </div>

                            </div>


                            <div class="zfi-portal-feature">

                                <div class="zfi-portal-feature-icon">

                                    <i
                                        class="fa fa-briefcase"
                                        aria-hidden="true"
                                    ></i>

                                </div>


                                <div>

                                    <h4>
                                        Career Opportunities
                                    </h4>

                                    <p>
                                        Discover opportunities shared
                                        through the ZFI community and
                                        partner organizations.
                                    </p>

                                </div>

                            </div>


                            <div class="zfi-portal-feature">

                                <div class="zfi-portal-feature-icon">

                                    <i
                                        class="fa fa-comments"
                                        aria-hidden="true"
                                    ></i>

                                </div>


                                <div>

                                    <h4>
                                        Community Engagement
                                    </h4>

                                    <p>
                                        Participate in discussions,
                                        alumni initiatives, collaboration,
                                        and knowledge exchange.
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
         NEW SECTION
         VIRTUAL MEETUPS & WEBINARS
    ========================================================== --}}

    <section class="zfi-alumni-events">

        <div class="container">

            <div class="zfi-alumni-events-heading">

                <span class="zfi-section-label">
                    Stay Connected
                </span>


                <h2 class="zfi-section-title">
                    Virtual Meetups & Webinars
                </h2>


                <p class="zfi-section-description">
                    ZFI continues to support alumni through
                    opportunities to reconnect, exchange knowledge,
                    hear from experts, and engage with emerging
                    ideas across humanitarian and social impact fields.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-lg-4 col-md-6 zfi-event-column">

                    <article class="zfi-event-card">

                        <div class="zfi-event-icon">

                            <i
                                class="fa fa-video-camera"
                                aria-hidden="true"
                            ></i>

                        </div>


                        <h3>
                            Virtual Alumni Meetups
                        </h3>


                        <p>
                            Regular online gatherings give alumni
                            opportunities to reconnect, share experiences,
                            discuss professional challenges, and build
                            relationships across cohorts and regions.
                        </p>


                        <div class="zfi-event-meta">

                            <i
                                class="fa fa-globe"
                                aria-hidden="true"
                            ></i>

                            Open to ZFI Alumni Community

                        </div>

                    </article>

                </div>


                <div class="col-lg-4 col-md-6 zfi-event-column">

                    <article class="zfi-event-card">

                        <div class="zfi-event-icon">

                            <i
                                class="fa fa-microphone"
                                aria-hidden="true"
                            ></i>

                        </div>


                        <h3>
                            Expert Webinars
                        </h3>


                        <p>
                            Alumni can participate in webinars featuring
                            scholars, practitioners, nonprofit leaders,
                            and humanitarian professionals discussing
                            current issues and emerging practices.
                        </p>


                        <div class="zfi-event-meta">

                            <i
                                class="fa fa-graduation-cap"
                                aria-hidden="true"
                            ></i>

                            Professional Learning

                        </div>

                    </article>

                </div>


                <div class="col-lg-4 col-md-6 zfi-event-column">

                    <article class="zfi-event-card">

                        <div class="zfi-event-icon">

                            <i
                                class="fa fa-comments-o"
                                aria-hidden="true"
                            ></i>

                        </div>


                        <h3>
                            Alumni Conversations
                        </h3>


                        <p>
                            Interactive conversations provide a space
                            for alumni to exchange perspectives, share
                            lessons from the field, and learn from the
                            professional journeys of fellow graduates.
                        </p>


                        <div class="zfi-event-meta">

                            <i
                                class="fa fa-users"
                                aria-hidden="true"
                            ></i>

                            Peer-to-Peer Engagement

                        </div>

                    </article>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         NEW SECTION
         EXCLUSIVE OPPORTUNITIES & NETWORKING
    ========================================================== --}}

    <section class="zfi-opportunities-section">

        <div class="container">

            <div class="zfi-opportunities-wrapper">


                <div class="zfi-opportunities-intro">

                    <span class="zfi-section-label">
                        Alumni Benefits
                    </span>


                    <h2 class="zfi-section-title">
                        Exclusive Opportunities & Networking
                    </h2>


                    <p>
                        The ZFI alumni network is more than a graduate
                        community. It is a professional ecosystem where
                        alumni can discover opportunities, exchange
                        expertise, strengthen relationships, and build
                        collaborations that extend across institutions,
                        sectors, and regions.
                    </p>


                    <a
                        href="{{ url('/contact-us') }}"
                        class="zfi-button zfi-button-outline"
                    >

                        Connect With Alumni Network

                        <i
                            class="fa fa-arrow-right"
                            aria-hidden="true"
                        ></i>

                    </a>

                </div>



                <div class="zfi-opportunities-list">

                    <article class="zfi-opportunity-item">

                        <i
                            class="fa fa-briefcase"
                            aria-hidden="true"
                        ></i>


                        <h4>
                            Career Opportunities
                        </h4>


                        <p>
                            Access relevant professional,
                            research, nonprofit, and
                            humanitarian opportunities.
                        </p>

                    </article>


                    <article class="zfi-opportunity-item">

                        <i
                            class="fa fa-handshake-o"
                            aria-hidden="true"
                        ></i>


                        <h4>
                            Professional Networking
                        </h4>


                        <p>
                            Build relationships with alumni,
                            faculty, practitioners, and
                            institutional partners.
                        </p>

                    </article>


                    <article class="zfi-opportunity-item">

                        <i
                            class="fa fa-users"
                            aria-hidden="true"
                        ></i>


                        <h4>
                            Alumni Collaboration
                        </h4>


                        <p>
                            Connect around research,
                            community initiatives, projects,
                            and shared professional interests.
                        </p>

                    </article>


                    <article class="zfi-opportunity-item">

                        <i
                            class="fa fa-star"
                            aria-hidden="true"
                        ></i>


                        <h4>
                            Exclusive Invitations
                        </h4>


                        <p>
                            Receive invitations to selected
                            ZFI events, webinars, discussions,
                            and professional activities.
                        </p>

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

            <div class="zfi-final-layout">

                <div class="zfi-final-content">

                    <span class="zfi-section-label">
                        Voice of ZFI
                    </span>


                    <h2>
                        Alumni Stories & Success
                    </h2>


                    <p>
                        Our graduates form a global community of
                        researchers, nonprofit professionals, educators,
                        advocates, and humanitarian leaders committed
                        to serving communities and strengthening
                        institutions.
                    </p>

                </div>


                <a
                    href="{{ url('/contact-us') }}"
                    class="zfi-button"
                >

                    Connect With ZFI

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
     ALUMNI SLIDER JAVASCRIPT
============================================================= --}}

@if ($alumni->count() > 0)

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const slider =
                document.getElementById(
                    'zfiAlumniSlider'
                );


            const viewport =
                document.getElementById(
                    'zfiAlumniViewport'
                );


            const track =
                document.getElementById(
                    'zfiAlumniTrack'
                );


            const slides =
                Array.from(
                    document.querySelectorAll(
                        '[data-zfi-alumni-slide]'
                    )
                );


            const dots =
                Array.from(
                    document.querySelectorAll(
                        '[data-zfi-alumni-dot]'
                    )
                );


            const previousButton =
                document.getElementById(
                    'zfiAlumniPrevious'
                );


            const nextButton =
                document.getElementById(
                    'zfiAlumniNext'
                );


            const pauseButton =
                document.getElementById(
                    'zfiAlumniPause'
                );


            const counter =
                document.getElementById(
                    'zfiAlumniCurrent'
                );


            const progress =
                document.getElementById(
                    'zfiAlumniProgress'
                );


            if (
                !slider ||
                !viewport ||
                !track ||
                !slides.length
            ) {
                return;
            }


            const totalSlides =
                slides.length;


            const autoPlayDelay =
                9000;


            let currentIndex =
                0;


            let timer =
                null;


            let manuallyPaused =
                false;


            let touchStartX =
                0;


            let touchEndX =
                0;


            function formatNumber(number) {

                return String(number)
                    .padStart(
                        2,
                        '0'
                    );

            }


            function updateCounter() {

                if (!counter) {
                    return;
                }


                counter.textContent =
                    formatNumber(
                        currentIndex + 1
                    );

            }


            function updateProgress() {

                if (!progress) {
                    return;
                }


                const percentage =
                    (
                        (currentIndex + 1) /
                        totalSlides
                    ) * 100;


                progress.style.width =
                    percentage + '%';

            }


            function updateSlides() {

                slides.forEach(
                    function (
                        slide,
                        index
                    ) {

                        slide.setAttribute(
                            'aria-hidden',
                            index === currentIndex
                                ? 'false'
                                : 'true'
                        );

                    }
                );


                dots.forEach(
                    function (
                        dot,
                        index
                    ) {

                        const active =
                            index === currentIndex;


                        dot.classList.toggle(
                            'is-active',
                            active
                        );


                        dot.setAttribute(
                            'aria-current',
                            active
                                ? 'true'
                                : 'false'
                        );

                    }
                );

            }


            function resetStoryScroll() {

                const currentSlide =
                    slides[currentIndex];


                if (!currentSlide) {
                    return;
                }


                const storyArea =
                    currentSlide.querySelector(
                        '.zfi-alumni-story-scroll'
                    );


                if (storyArea) {

                    storyArea.scrollTop =
                        0;

                }

            }


            function goToSlide(
                index,
                restart = true
            ) {

                if (index < 0) {

                    currentIndex =
                        totalSlides - 1;

                }
                else if (
                    index >= totalSlides
                ) {

                    currentIndex =
                        0;

                }
                else {

                    currentIndex =
                        index;

                }


                track.style.transform =
                    'translate3d(' +
                    (
                        currentIndex *
                        -100
                    ) +
                    '%, 0, 0)';


                updateCounter();

                updateProgress();

                updateSlides();

                resetStoryScroll();


                if (
                    restart &&
                    !manuallyPaused
                ) {

                    restartAutoPlay();

                }

            }


            function nextSlide(
                restart = true
            ) {

                if (
                    totalSlides <= 1
                ) {
                    return;
                }


                goToSlide(
                    currentIndex + 1,
                    restart
                );

            }


            function previousSlide() {

                if (
                    totalSlides <= 1
                ) {
                    return;
                }


                goToSlide(
                    currentIndex - 1
                );

            }


            function startAutoPlay() {

                if (
                    totalSlides <= 1 ||
                    manuallyPaused
                ) {
                    return;
                }


                stopAutoPlay();


                timer =
                    window.setInterval(
                        function () {

                            nextSlide(
                                false
                            );

                        },
                        autoPlayDelay
                    );

            }


            function stopAutoPlay() {

                if (!timer) {
                    return;
                }


                window.clearInterval(
                    timer
                );


                timer =
                    null;

            }


            function restartAutoPlay() {

                stopAutoPlay();

                startAutoPlay();

            }


            if (previousButton) {

                previousButton.addEventListener(
                    'click',
                    previousSlide
                );

            }


            if (nextButton) {

                nextButton.addEventListener(
                    'click',
                    function () {

                        nextSlide();

                    }
                );

            }


            dots.forEach(
                function (dot) {

                    dot.addEventListener(
                        'click',
                        function () {

                            const index =
                                Number(
                                    this.dataset
                                        .zfiAlumniDot
                                );


                            if (
                                Number.isInteger(
                                    index
                                )
                            ) {

                                goToSlide(
                                    index
                                );

                            }

                        }
                    );

                }
            );


            function updatePauseButton() {

                if (!pauseButton) {
                    return;
                }


                const icon =
                    pauseButton.querySelector(
                        'i'
                    );


                const text =
                    pauseButton.querySelector(
                        'span'
                    );


                if (manuallyPaused) {

                    pauseButton.setAttribute(
                        'aria-label',
                        'Play alumni slider'
                    );


                    if (icon) {

                        icon.className =
                            'fa fa-play';

                    }


                    if (text) {

                        text.textContent =
                            'Play';

                    }

                }
                else {

                    pauseButton.setAttribute(
                        'aria-label',
                        'Pause alumni slider'
                    );


                    if (icon) {

                        icon.className =
                            'fa fa-pause';

                    }


                    if (text) {

                        text.textContent =
                            'Pause';

                    }

                }

            }


            if (pauseButton) {

                pauseButton.addEventListener(
                    'click',
                    function () {

                        manuallyPaused =
                            !manuallyPaused;


                        if (manuallyPaused) {

                            stopAutoPlay();

                        }
                        else {

                            startAutoPlay();

                        }


                        updatePauseButton();

                    }
                );

            }


            slider.addEventListener(
                'keydown',
                function (event) {

                    if (
                        event.key ===
                        'ArrowRight'
                    ) {

                        event.preventDefault();

                        nextSlide();

                    }


                    if (
                        event.key ===
                        'ArrowLeft'
                    ) {

                        event.preventDefault();

                        previousSlide();

                    }

                }
            );


            slider.addEventListener(
                'mouseenter',
                function () {

                    if (
                        !manuallyPaused
                    ) {

                        stopAutoPlay();

                    }

                }
            );


            slider.addEventListener(
                'mouseleave',
                function () {

                    if (
                        !manuallyPaused
                    ) {

                        startAutoPlay();

                    }

                }
            );


            slider.addEventListener(
                'focusin',
                function () {

                    if (
                        !manuallyPaused
                    ) {

                        stopAutoPlay();

                    }

                }
            );


            slider.addEventListener(
                'focusout',
                function (event) {

                    if (
                        !manuallyPaused &&
                        !slider.contains(
                            event.relatedTarget
                        )
                    ) {

                        startAutoPlay();

                    }

                }
            );


            viewport.addEventListener(
                'touchstart',
                function (event) {

                    if (
                        !event.touches ||
                        !event.touches.length
                    ) {
                        return;
                    }


                    touchStartX =
                        event.touches[0]
                            .clientX;


                    touchEndX =
                        touchStartX;

                },
                {
                    passive: true
                }
            );


            viewport.addEventListener(
                'touchmove',
                function (event) {

                    if (
                        !event.touches ||
                        !event.touches.length
                    ) {
                        return;
                    }


                    touchEndX =
                        event.touches[0]
                            .clientX;

                },
                {
                    passive: true
                }
            );


            viewport.addEventListener(
                'touchend',
                function () {

                    const distance =
                        touchEndX -
                        touchStartX;


                    const minimumDistance =
                        55;


                    if (
                        Math.abs(distance) <
                        minimumDistance
                    ) {
                        return;
                    }


                    if (distance < 0) {

                        nextSlide();

                    }
                    else {

                        previousSlide();

                    }

                },
                {
                    passive: true
                }
            );


            document.addEventListener(
                'visibilitychange',
                function () {

                    if (
                        document.hidden
                    ) {

                        stopAutoPlay();

                    }
                    else if (
                        !manuallyPaused
                    ) {

                        startAutoPlay();

                    }

                }
            );


            if (
                totalSlides === 1
            ) {

                if (previousButton) {

                    previousButton.disabled =
                        true;

                }


                if (nextButton) {

                    nextButton.disabled =
                        true;

                }


                stopAutoPlay();

            }


            const reduceMotion =
                window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                );


            if (
                reduceMotion.matches
            ) {

                manuallyPaused =
                    true;


                stopAutoPlay();

            }


            goToSlide(
                0,
                false
            );


            updatePauseButton();


            if (
                !manuallyPaused
            ) {

                startAutoPlay();

            }

        }
    );

</script>

@endif


</body>
</html>