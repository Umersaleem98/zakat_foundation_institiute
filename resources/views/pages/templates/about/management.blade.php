@include('layouts.home.head')

<title>Our Management | Zakat Foundation Institute</title>

<style>

    /* =========================================================
       ZFI MANAGEMENT PAGE
       PROFESSIONAL EXECUTIVE PROFILE MODAL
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


    body.zfi-profile-modal-open {
        overflow: hidden;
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
            url("{{ asset('templates/images/banners/Our-Managemtnt.jpeg') }}");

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
        max-width: 760px;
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

        background:
            rgba(255, 255, 255, 0.10);

        border:
            1px solid rgba(255, 255, 255, 0.25);

        border-radius: 30px;

        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);

        font-size: 12px;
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


    /* =========================================================
       HEADER TEXT
    ========================================================== */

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
        max-width: 680px;

        margin: 0;

        color:
            rgba(255, 255, 255, 0.88);

        font-size: 17px;
        line-height: 1.7;
    }


    /* =========================================================
       SECTIONS
    ========================================================== */

    .zfi-section {
        padding: 85px 0;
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
        max-width: 800px;

        margin: 0 auto 45px;

        text-align: center;
    }


    .zfi-section-label {
        display: inline-block;

        margin-bottom: 13px;

        color:
            var(--zfi-accent);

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

        background:
            var(--zfi-secondary);
    }


    .zfi-section-title {
        margin: 0 0 18px;

        color:
            var(--zfi-primary);

        font-size:
            clamp(30px, 4vw, 44px);

        font-weight: 700;
        line-height: 1.2;
    }


    .zfi-section-description {
        margin: 0;

        color:
            var(--zfi-text);

        font-size: 15px;
        line-height: 1.9;
    }


    /* =========================================================
       FEATURED LEADER
    ========================================================== */

    .zfi-featured-card {
        position: relative;

        overflow: hidden;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 20px;

        box-shadow:
            var(--zfi-shadow);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-featured-card:hover {
        transform:
            translateY(-4px);

        border-color:
            rgba(130, 178, 149, 0.60);

        box-shadow:
            0 22px 48px
            rgba(12, 74, 121, 0.11);
    }


    /* =========================================================
       FEATURED IMAGE
    ========================================================== */

    .zfi-featured-image-wrapper {
        position: relative;

        width: 100%;
        height: 100%;
        min-height: 510px;

        overflow: hidden;

        background:
            #edf3f5;
    }


    .zfi-featured-image-wrapper::after {
        content: "";

        position: absolute;

        left: 0;
        right: 0;
        bottom: 0;

        height: 5px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-primary),
                var(--zfi-secondary),
                var(--zfi-accent)
            );
    }


    .zfi-featured-image {
        width: 100%;
        height: 100%;
        min-height: 510px;

        display: block;

        object-fit: cover;
        object-position: center top;

        transition:
            transform 0.5s ease;
    }


    .zfi-featured-card:hover
    .zfi-featured-image {
        transform:
            scale(1.025);
    }


    .zfi-image-placeholder {
        width: 100%;
        min-height: 510px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-secondary);

        background:
            #edf3f5;

        font-size: 85px;
    }


    .zfi-featured-badge {
        position: absolute;

        left: 22px;
        bottom: 22px;
        z-index: 3;

        padding: 8px 14px;

        color:
            var(--zfi-white);

        background:
            var(--zfi-accent);

        border-radius: 30px;

        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    /* =========================================================
       FEATURED CONTENT
    ========================================================== */

    .zfi-featured-content {
        height: 100%;

        display: flex;
        flex-direction: column;
        justify-content: center;

        padding: 42px 40px;
    }


    .zfi-leader-designation {
        display: block;

        margin-bottom: 8px;

        color:
            var(--zfi-accent);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.1px;
        text-transform: uppercase;
    }


    .zfi-featured-content h2 {
        margin: 0 0 13px;

        color:
            var(--zfi-primary);

        font-size:
            clamp(29px, 4vw, 40px);

        font-weight: 700;
        line-height: 1.25;
    }


    .zfi-featured-subtitle {
        margin-bottom: 18px;

        padding-left: 15px;

        color:
            var(--zfi-dark);

        border-left:
            4px solid var(--zfi-secondary);

        font-size: 14px;
        line-height: 1.7;
    }


    .zfi-featured-bio {
        margin: 0;

        color:
            var(--zfi-text);

        font-size: 13px;
        line-height: 1.8;
    }


    /* =========================================================
       QUICK INFO
    ========================================================== */

    .zfi-leader-meta {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 9px;

        margin-top: 20px;
    }


    .zfi-meta-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;

        padding: 11px;

        color:
            var(--zfi-text);

        background:
            var(--zfi-light);

        border:
            1px solid var(--zfi-border);

        border-radius: 9px;

        font-size: 10px;
        line-height: 1.55;
    }


    .zfi-meta-item i {
        width: 18px;

        margin-top: 3px;

        color:
            var(--zfi-secondary);

        text-align: center;
    }


    .zfi-meta-item strong {
        display: block;

        margin-bottom: 2px;

        color:
            var(--zfi-primary);
    }


    /* =========================================================
       VIEW PROFILE BUTTON
    ========================================================== */

    .zfi-view-profile-button {
        width: fit-content;
        min-height: 42px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        margin-top: 21px;
        padding: 10px 17px;

        color:
            var(--zfi-white);

        background:
            var(--zfi-primary);

        border:
            1px solid var(--zfi-primary);

        border-radius: 8px;

        font-family: inherit;
        font-size: 10px;
        font-weight: 700;

        cursor: pointer;

        transition:
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-view-profile-button:hover {
        color:
            var(--zfi-white);

        background:
            var(--zfi-accent);

        border-color:
            var(--zfi-accent);

        transform:
            translateY(-2px);
    }


    .zfi-view-profile-button i {
        font-size: 8px;
    }


    /* =========================================================
       MANAGEMENT GRID
    ========================================================== */

    .zfi-management-grid .row {
        align-items: stretch;
    }


    .zfi-team-column {
        display: flex;
    }


    /* =========================================================
       TEAM CARD
    ========================================================== */

    .zfi-team-card {
        position: relative;

        width: 100%;
        height: 100%;

        display: flex;
        flex-direction: column;

        overflow: hidden;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 16px;

        box-shadow:
            0 9px 28px
            rgba(12, 74, 121, 0.05);

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .zfi-team-card:hover {
        transform:
            translateY(-6px);

        border-color:
            rgba(130, 178, 149, 0.65);

        box-shadow:
            0 18px 38px
            rgba(12, 74, 121, 0.10);
    }


    /* =========================================================
       TEAM IMAGE
    ========================================================== */

    .zfi-team-image-wrapper {
        position: relative;

        width: 100%;
        height: 310px;

        flex-shrink: 0;

        overflow: hidden;

        background:
            #edf3f5;
    }


    .zfi-team-image-wrapper::after {
        content: "";

        position: absolute;

        left: 0;
        right: 0;
        bottom: 0;

        height: 4px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-primary),
                var(--zfi-secondary),
                var(--zfi-accent)
            );
    }


    .zfi-team-image {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center top;

        transition:
            transform 0.5s ease;
    }


    .zfi-team-card:hover
    .zfi-team-image {
        transform:
            scale(1.04);
    }


    .zfi-team-image-placeholder {
        width: 100%;
        height: 310px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-secondary);

        background:
            #edf3f5;

        font-size: 65px;
    }


    /* =========================================================
       VIEW ICON
    ========================================================== */

    .zfi-card-view-icon {
        position: absolute;

        top: 14px;
        right: 14px;
        z-index: 3;

        width: 38px;
        height: 38px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            rgba(255, 255, 255, 0.95);

        border:
            1px solid rgba(255, 255, 255, 0.80);

        border-radius: 50%;

        box-shadow:
            0 7px 18px
            rgba(12, 74, 121, 0.12);

        font-size: 11px;
    }


    /* =========================================================
       TEAM CONTENT
    ========================================================== */

    .zfi-team-content {
        display: flex;
        flex-direction: column;

        flex: 1;

        padding: 22px 20px;
    }


    .zfi-team-role {
        display: block;

        margin-bottom: 6px;

        color:
            var(--zfi-accent);

        font-size: 9px;
        font-weight: 700;
        line-height: 1.5;
        letter-spacing: 0.9px;
        text-transform: uppercase;
    }


    .zfi-team-content h3 {
        margin: 0 0 10px;

        color:
            var(--zfi-primary);

        font-size: 19px;
        font-weight: 700;
        line-height: 1.4;
    }


    .zfi-team-summary {
        margin: 0;

        color:
            var(--zfi-text);

        font-size: 11px;
        line-height: 1.75;
    }


    .zfi-team-footer {
        margin-top: auto;
        padding-top: 17px;
    }


    .zfi-team-footer::before {
        content: "";

        display: block;

        width: 100%;
        height: 1px;

        margin-bottom: 15px;

        background:
            var(--zfi-border);
    }


    .zfi-team-footer
    .zfi-view-profile-button {
        width: 100%;

        margin: 0;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .zfi-empty-state {
        padding: 55px 25px;

        text-align: center;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 16px;
    }


    .zfi-empty-state i {
        display: block;

        margin-bottom: 17px;

        color:
            var(--zfi-secondary);

        font-size: 48px;
    }


    .zfi-empty-state h3 {
        margin: 0 0 8px;

        color:
            var(--zfi-primary);

        font-size: 22px;
        font-weight: 700;
    }


    .zfi-empty-state p {
        margin: 0;

        color:
            var(--zfi-text);

        font-size: 13px;
    }


    /* =========================================================
       =========================================================
       PROFESSIONAL PROFILE MODAL
       =========================================================
    ========================================================== */

    .zfi-profile-modal {
        position: fixed;

        inset: 0;
        z-index: 999999;

        display: none;

        align-items: center;
        justify-content: center;

        padding: 20px;
    }


    .zfi-profile-modal.is-open {
        display: flex;
    }


    /* =========================================================
       BACKDROP
    ========================================================== */

    .zfi-profile-modal-backdrop {
        position: absolute;

        inset: 0;

        background:
            rgba(12, 31, 45, 0.78);

        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
    }


    /* =========================================================
       MODAL PANEL
    ========================================================== */

    .zfi-profile-modal-panel {
        position: relative;
        z-index: 2;

        width: 100%;
        max-width: 1120px;

        max-height:
            calc(100vh - 40px);

        display: flex;
        flex-direction: column;

        overflow: hidden;

        background:
            var(--zfi-white);

        border-radius: 18px;

        box-shadow:
            0 30px 80px
            rgba(0, 0, 0, 0.28);

        outline: none;
    }


    .zfi-profile-modal-panel::after {
        content: "";

        position: absolute;

        left: 0;
        right: 0;
        bottom: 0;

        height: 4px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-secondary),
                var(--zfi-primary),
                var(--zfi-accent)
            );
    }


    /* =========================================================
       MODAL TOOLBAR
    ========================================================== */

    .zfi-modal-toolbar {
        min-height: 64px;

        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;

        flex-shrink: 0;

        padding: 11px 16px 11px 22px;

        background:
            var(--zfi-white);

        border-bottom:
            1px solid var(--zfi-border);
    }


    .zfi-modal-toolbar-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }


    .zfi-modal-toolbar-icon {
        width: 34px;
        height: 34px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-soft-green);

        border-radius: 8px;

        font-size: 11px;
    }


    .zfi-modal-toolbar-text span {
        display: block;

        color:
            var(--zfi-accent);

        font-size: 8px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }


    .zfi-modal-toolbar-text strong {
        display: block;

        margin-top: 2px;

        color:
            var(--zfi-primary);

        font-size: 13px;
        font-weight: 700;
    }


    .zfi-modal-close {
        width: 40px;
        height: 40px;

        flex-shrink: 0;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-light);

        border:
            1px solid var(--zfi-border);

        border-radius: 50%;

        cursor: pointer;

        transition:
            color 0.25s ease,
            background-color 0.25s ease,
            transform 0.25s ease;
    }


    .zfi-modal-close:hover {
        color:
            var(--zfi-white);

        background:
            var(--zfi-accent);

        transform:
            rotate(90deg);
    }


    /* =========================================================
       MODAL SCROLLABLE BODY
    ========================================================== */

    .zfi-modal-scroll {
        overflow-y: auto;

        flex: 1;

        min-height: 0;
    }


    .zfi-modal-scroll::-webkit-scrollbar {
        width: 6px;
    }


    .zfi-modal-scroll::-webkit-scrollbar-track {
        background:
            var(--zfi-light);
    }


    .zfi-modal-scroll::-webkit-scrollbar-thumb {
        background:
            var(--zfi-secondary);

        border-radius: 20px;
    }


    /* =========================================================
       PROFILE HERO
    ========================================================== */

    .zfi-modal-hero {
        position: relative;

        display: grid;

        grid-template-columns:
            220px minmax(0, 1fr);

        gap: 30px;

        padding: 30px;

        background:
            linear-gradient(
                135deg,
                #f8fafc 0%,
                #f5faf7 100%
            );

        border-bottom:
            1px solid var(--zfi-border);
    }


    .zfi-modal-hero::before {
        content: "";

        position: absolute;

        left: 0;
        top: 0;
        bottom: 0;

        width: 5px;

        background:
            var(--zfi-primary);
    }


    /* =========================================================
       MODAL PHOTO
    ========================================================== */

    .zfi-modal-photo {
        width: 220px;
        height: 250px;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;

        color:
            var(--zfi-secondary);

        background:
            #edf3f5;

        border:
            1px solid var(--zfi-border);

        border-radius: 13px;

        box-shadow:
            0 9px 25px
            rgba(12, 74, 121, 0.08);

        font-size: 55px;
    }


    .zfi-modal-photo img {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center top;
    }


    /* =========================================================
       PROFILE HERO CONTENT
    ========================================================== */

    .zfi-modal-hero-content {
        min-width: 0;

        display: flex;
        flex-direction: column;
        justify-content: center;
    }


    .zfi-modal-role {
        display: inline-flex;

        width: fit-content;

        margin-bottom: 7px;
        padding: 5px 9px;

        color:
            var(--zfi-accent);

        background:
            rgba(156, 14, 37, 0.06);

        border:
            1px solid rgba(156, 14, 37, 0.10);

        border-radius: 30px;

        font-size: 8px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }


    .zfi-modal-hero-content h2 {
        margin: 0 0 9px;

        color:
            var(--zfi-primary);

        font-size:
            clamp(27px, 3vw, 38px);

        font-weight: 700;
        line-height: 1.2;
    }


    .zfi-modal-hero-specialization {
        max-width: 650px;

        margin: 0;

        color:
            var(--zfi-text);

        font-size: 12px;
        line-height: 1.75;
    }


    /* =========================================================
       HERO QUICK FACTS
    ========================================================== */

    .zfi-modal-quick-facts {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;

        margin-top: 17px;
    }


    .zfi-modal-quick-fact {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 7px 10px;

        color:
            var(--zfi-dark);

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 7px;

        font-size: 9px;
        line-height: 1.4;
    }


    .zfi-modal-quick-fact i {
        color:
            var(--zfi-secondary);
    }


    /* =========================================================
       HERO ACTIONS
    ========================================================== */

    .zfi-modal-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;

        margin-top: 18px;
    }


    .zfi-modal-action {
        min-height: 38px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        padding: 8px 12px;

        color:
            var(--zfi-primary) !important;

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 7px;

        font-size: 9px;
        font-weight: 700;

        text-decoration: none !important;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            border-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-modal-action:hover {
        color:
            var(--zfi-white) !important;

        background:
            var(--zfi-primary);

        border-color:
            var(--zfi-primary);

        transform:
            translateY(-2px);
    }


    .zfi-modal-action-primary {
        color:
            var(--zfi-white) !important;

        background:
            var(--zfi-primary);

        border-color:
            var(--zfi-primary);
    }


    .zfi-modal-action-primary:hover {
        background:
            var(--zfi-accent);

        border-color:
            var(--zfi-accent);
    }


    /* =========================================================
       MODAL CONTENT AREA
    ========================================================== */

    .zfi-modal-content-layout {
        display: grid;

        grid-template-columns:
            minmax(0, 1fr) 330px;

        gap: 28px;

        padding: 30px;
    }


    /* =========================================================
       ABOUT
    ========================================================== */

    .zfi-modal-main-content {
        min-width: 0;
    }


    .zfi-modal-content-heading {
        display: flex;
        align-items: center;
        gap: 10px;

        margin-bottom: 16px;
    }


    .zfi-modal-content-heading-icon {
        width: 36px;
        height: 36px;

        flex: 0 0 36px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-soft-green);

        border-radius: 8px;

        font-size: 11px;
    }


    .zfi-modal-content-heading h3 {
        margin: 0;

        color:
            var(--zfi-primary);

        font-size: 18px;
        font-weight: 700;
    }


    .zfi-modal-content-heading span {
        display: block;

        margin-top: 2px;

        color:
            var(--zfi-text);

        font-size: 9px;
    }


    .zfi-modal-bio {
        color:
            var(--zfi-text);

        font-size: 12.5px;
        line-height: 1.9;
    }


    .zfi-modal-bio p {
        margin-bottom: 14px;
    }


    .zfi-modal-bio p:last-child {
        margin-bottom: 0;
    }


    /* =========================================================
       SIDEBAR
    ========================================================== */

    .zfi-modal-sidebar {
        min-width: 0;
    }


    .zfi-modal-sidebar-card {
        margin-bottom: 15px;
        padding: 18px;

        background:
            var(--zfi-light);

        border:
            1px solid var(--zfi-border);

        border-radius: 11px;
    }


    .zfi-modal-sidebar-card:last-child {
        margin-bottom: 0;
    }


    .zfi-modal-sidebar-title {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 13px;
        padding-bottom: 10px;

        color:
            var(--zfi-primary);

        border-bottom:
            1px solid var(--zfi-border);

        font-size: 11px;
        font-weight: 700;
    }


    .zfi-modal-sidebar-title i {
        color:
            var(--zfi-secondary);
    }


    /* =========================================================
       DETAIL ITEMS
    ========================================================== */

    .zfi-profile-detail {
        display: flex;
        align-items: flex-start;
        gap: 10px;

        margin-bottom: 13px;
    }


    .zfi-profile-detail:last-child {
        margin-bottom: 0;
    }


    .zfi-profile-detail-icon {
        width: 30px;
        height: 30px;

        flex: 0 0 30px;

        display: flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 7px;

        font-size: 9px;
    }


    .zfi-profile-detail-content {
        min-width: 0;
    }


    .zfi-profile-detail-content span {
        display: block;

        margin-bottom: 2px;

        color:
            var(--zfi-accent);

        font-size: 7px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }


    .zfi-profile-detail-content strong {
        display: block;

        color:
            var(--zfi-dark);

        font-size: 9.5px;
        font-weight: 600;
        line-height: 1.55;

        overflow-wrap: anywhere;
    }


    .zfi-profile-detail-content a {
        color:
            var(--zfi-primary);

        text-decoration: none;
    }


    .zfi-profile-detail-content a:hover {
        color:
            var(--zfi-accent);
    }


    /* =========================================================
       SOCIAL LINKS
    ========================================================== */

    .zfi-modal-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }


    .zfi-modal-socials a {
        width: 37px;
        height: 37px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 50%;

        text-decoration: none;

        transition:
            color 0.3s ease,
            background-color 0.3s ease,
            transform 0.3s ease;
    }


    .zfi-modal-socials a:hover {
        color:
            var(--zfi-white);

        background:
            var(--zfi-primary);

        transform:
            translateY(-2px);
    }


    /* =========================================================
       MODAL FOOTER
    ========================================================== */

    .zfi-modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;

        padding: 15px 30px 19px;

        background:
            var(--zfi-white);

        border-top:
            1px solid var(--zfi-border);
    }


    .zfi-modal-footer-note {
        display: flex;
        align-items: center;
        gap: 8px;

        color:
            var(--zfi-text);

        font-size: 9px;
        line-height: 1.5;
    }


    .zfi-modal-footer-note i {
        color:
            var(--zfi-secondary);
    }


    .zfi-modal-footer-close {
        min-height: 38px;

        padding: 8px 14px;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-white);

        border:
            1px solid var(--zfi-border);

        border-radius: 7px;

        font-size: 9px;
        font-weight: 700;

        cursor: pointer;

        transition:
            color 0.3s ease,
            background-color 0.3s ease;
    }


    .zfi-modal-footer-close:hover {
        color:
            var(--zfi-white);

        background:
            var(--zfi-primary);
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1199.98px) {

        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 290px;
        }


        .zfi-modal-content-layout {
            grid-template-columns:
                minmax(0, 1fr) 300px;
        }

    }


    @media (max-width: 991.98px) {

        .zfi-section {
            padding: 70px 0;
        }


        .zfi-featured-image-wrapper,
        .zfi-featured-image,
        .zfi-image-placeholder {
            min-height: 450px;
            height: 450px;
        }


        .zfi-featured-content {
            padding: 34px 30px;
        }


        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 350px;
        }


        .zfi-modal-hero {
            grid-template-columns:
                190px minmax(0, 1fr);

            gap: 24px;

            padding: 25px;
        }


        .zfi-modal-photo {
            width: 190px;
            height: 225px;
        }


        .zfi-modal-content-layout {
            grid-template-columns:
                1fr;
        }


        .zfi-modal-sidebar {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 15px;
        }


        .zfi-modal-sidebar-card {
            margin-bottom: 0;
        }

    }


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


        .zfi-section {
            padding: 60px 0;
        }


        .zfi-section-heading {
            margin-bottom: 35px;
        }


        .zfi-featured-image-wrapper,
        .zfi-featured-image,
        .zfi-image-placeholder {
            min-height: 420px;
            height: 420px;
        }


        .zfi-leader-meta {
            grid-template-columns: 1fr;
        }


        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 400px;
        }


        .zfi-profile-modal {
            align-items: flex-start;

            padding: 10px;
        }


        .zfi-profile-modal-panel {
            max-height:
                calc(100vh - 20px);
        }


        .zfi-modal-hero {
            grid-template-columns: 1fr;

            gap: 20px;
        }


        .zfi-modal-photo {
            width: 180px;
            height: 210px;

            margin: 0 auto;
        }


        .zfi-modal-hero-content {
            text-align: center;

            align-items: center;
        }


        .zfi-modal-quick-facts,
        .zfi-modal-actions {
            justify-content: center;
        }


        .zfi-modal-sidebar {
            grid-template-columns: 1fr;
        }


        .zfi-modal-content-layout {
            padding: 24px 20px;
        }


        .zfi-modal-footer {
            align-items: flex-start;
            flex-direction: column;

            padding-right: 20px;
            padding-left: 20px;
        }


        .zfi-modal-footer-close {
            width: 100%;
        }

    }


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


        .zfi-featured-card,
        .zfi-team-card {
            border-radius: 14px;
        }


        .zfi-featured-image-wrapper,
        .zfi-featured-image,
        .zfi-image-placeholder {
            min-height: 370px;
            height: 370px;
        }


        .zfi-featured-content {
            padding: 27px 20px;
        }


        .zfi-team-image-wrapper,
        .zfi-team-image-placeholder {
            height: 365px;
        }


        .zfi-team-content {
            padding: 21px 18px;
        }


        .zfi-modal-toolbar {
            min-height: 58px;

            padding-left: 14px;
        }


        .zfi-modal-toolbar-icon {
            display: none;
        }


        .zfi-modal-toolbar-text strong {
            font-size: 11px;
        }


        .zfi-modal-hero {
            padding: 22px 17px;
        }


        .zfi-modal-photo {
            width: 150px;
            height: 180px;
        }


        .zfi-modal-hero-content h2 {
            font-size: 25px;
        }


        .zfi-modal-hero-specialization {
            font-size: 11px;
        }


        .zfi-modal-actions {
            width: 100%;
        }


        .zfi-modal-action {
            flex: 1 1 auto;
        }


        .zfi-modal-content-layout {
            padding: 22px 16px;
        }


        .zfi-modal-sidebar-card {
            padding: 16px;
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
        aria-labelledby="management-page-title"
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
                        Our Management
                    </strong>

                </nav>


                <h1 id="management-page-title">
                    Our Management
                </h1>


                <p>
                    Meet the academic and professional leaders guiding
                    Zakat Foundation Institute through education,
                    research, institutional development, and service.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FEATURED LEADERSHIP
    ========================================================== --}}

    <section class="zfi-section zfi-bg-white">

        <div class="container">

            <div class="zfi-section-heading">

              


                <h2 class="zfi-section-title">
                    Leadership With Purpose
                </h2>


                <p class="zfi-section-description">
                    Our leadership combines academic expertise,
                    professional experience, and a commitment to
                    strengthening education, humanitarian service,
                    research, and institutional development.
                </p>

            </div>



            @if ($featuredLeader)

                <article class="zfi-featured-card">

                    <div class="row no-gutters align-items-stretch">


                        {{-- IMAGE --}}

                        <div class="col-lg-5">

                            <div class="zfi-featured-image-wrapper">

                                @if ($featuredLeader->image)

                                    <img
                                        src="{{ asset('template/images/teams/' . $featuredLeader->image) }}"
                                        alt="{{ $featuredLeader->name }}"
                                        class="zfi-featured-image"
                                    >

                                @else

                                    <div class="zfi-image-placeholder">

                                        <i
                                            class="fa fa-user"
                                            aria-hidden="true"
                                        ></i>

                                    </div>

                                @endif


                               

                            </div>

                        </div>



                        {{-- CONTENT --}}

                        <div class="col-lg-7">

                            <div class="zfi-featured-content">


                                @if ($featuredLeader->designation)

                                    <span class="zfi-leader-designation">
                                        {{ $featuredLeader->designation }}
                                    </span>

                                @endif


                                <h2>
                                    {{ $featuredLeader->name }}
                                </h2>



                                @if ($featuredLeader->specialization)

                                    <div class="zfi-featured-subtitle">
                                        {{ $featuredLeader->specialization }}
                                    </div>

                                @elseif ($featuredLeader->qualification)

                                    <div class="zfi-featured-subtitle">
                                        {{ $featuredLeader->qualification }}
                                    </div>

                                @endif



                                @if ($featuredLeader->bio)

                                    <p class="zfi-featured-bio">

                                        {{
                                            \Illuminate\Support\Str::limit(
                                                strip_tags($featuredLeader->bio),
                                                390
                                            )
                                        }}

                                    </p>

                                @endif



                                @if (
                                    $featuredLeader->qualification ||
                                    $featuredLeader->experience ||
                                    $featuredLeader->department
                                )

                                    <div class="zfi-leader-meta">


                                        @if ($featuredLeader->qualification)

                                            <div class="zfi-meta-item">

                                                <i
                                                    class="fa fa-graduation-cap"
                                                    aria-hidden="true"
                                                ></i>

                                                <div>

                                                    <strong>
                                                        Qualification
                                                    </strong>

                                                    {{
                                                        \Illuminate\Support\Str::limit(
                                                            $featuredLeader->qualification,
                                                            80
                                                        )
                                                    }}

                                                </div>

                                            </div>

                                        @endif



                                        @if ($featuredLeader->experience)

                                            <div class="zfi-meta-item">

                                                <i
                                                    class="fa fa-briefcase"
                                                    aria-hidden="true"
                                                ></i>

                                                <div>

                                                    <strong>
                                                        Experience
                                                    </strong>

                                                    {{ $featuredLeader->experience }}

                                                    {{
                                                        \Illuminate\Support\Str::plural(
                                                            'year',
                                                            $featuredLeader->experience
                                                        )
                                                    }}

                                                </div>

                                            </div>

                                        @endif



                                        @if ($featuredLeader->department)

                                            <div class="zfi-meta-item">

                                                <i
                                                    class="fa fa-building"
                                                    aria-hidden="true"
                                                ></i>

                                                <div>

                                                    <strong>
                                                        Department
                                                    </strong>

                                                    {{ $featuredLeader->department }}

                                                </div>

                                            </div>

                                        @endif

                                    </div>

                                @endif



                                <button
                                    type="button"
                                    class="zfi-view-profile-button"
                                    data-profile-open
                                    data-profile-modal="zfi-profile-modal-{{ $featuredLeader->id }}"
                                >

                                    View Full Profile

                                    <i
                                        class="fa fa-arrow-right"
                                        aria-hidden="true"
                                    ></i>

                                </button>

                            </div>

                        </div>

                    </div>

                </article>

            @endif

        </div>

    </section>



    {{-- =========================================================
         MANAGEMENT TEAM
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Management Team
                </span>


                <h2 class="zfi-section-title">
                    Meet Our Leadership Team
                </h2>


                <p class="zfi-section-description">
                    Meet the professionals supporting ZFI's academic
                    programs, administration, research, student services,
                    professional development, and institutional operations.
                </p>

            </div>



            @if ($managementMembers->isNotEmpty())

                <div class="zfi-management-grid">

                    <div class="row">


                        @foreach ($managementMembers as $member)

                            <div
                                class="
                                    col-xl-4
                                    col-lg-4
                                    col-md-6
                                    col-12
                                    mb-4
                                    zfi-team-column
                                "
                            >

                                <article class="zfi-team-card">


                                    {{-- IMAGE --}}

                                    <div class="zfi-team-image-wrapper">

                                        @if ($member->image)

                                            <img
                                                src="{{ asset('template/images/teams/' . $member->image) }}"
                                                alt="{{ $member->name }}"
                                                class="zfi-team-image"
                                                loading="lazy"
                                            >

                                        @else

                                            <div class="zfi-team-image-placeholder">

                                                <i
                                                    class="fa fa-user"
                                                    aria-hidden="true"
                                                ></i>

                                            </div>

                                        @endif


                                        <span
                                            class="zfi-card-view-icon"
                                            aria-hidden="true"
                                        >

                                            <i class="fa fa-eye"></i>

                                        </span>

                                    </div>



                                    {{-- CONTENT --}}

                                    <div class="zfi-team-content">


                                        @if ($member->designation)

                                            <span class="zfi-team-role">
                                                {{ $member->designation }}
                                            </span>

                                        @endif


                                        <h3>
                                            {{ $member->name }}
                                        </h3>



                                        @if ($member->specialization)

                                            <p class="zfi-team-summary">

                                                {{
                                                    \Illuminate\Support\Str::limit(
                                                        $member->specialization,
                                                        145
                                                    )
                                                }}

                                            </p>

                                        @elseif ($member->bio)

                                            <p class="zfi-team-summary">

                                                {{
                                                    \Illuminate\Support\Str::limit(
                                                        strip_tags($member->bio),
                                                        145
                                                    )
                                                }}

                                            </p>

                                        @elseif ($member->qualification)

                                            <p class="zfi-team-summary">

                                                {{
                                                    \Illuminate\Support\Str::limit(
                                                        $member->qualification,
                                                        145
                                                    )
                                                }}

                                            </p>

                                        @endif



                                        <div class="zfi-team-footer">

                                            <button
                                                type="button"
                                                class="zfi-view-profile-button"
                                                data-profile-open
                                                data-profile-modal="zfi-profile-modal-{{ $member->id }}"
                                            >

                                                View Profile

                                                <i
                                                    class="fa fa-arrow-right"
                                                    aria-hidden="true"
                                                ></i>

                                            </button>

                                        </div>

                                    </div>

                                </article>

                            </div>

                        @endforeach

                    </div>

                </div>


            @elseif (!$featuredLeader)

                <div class="zfi-empty-state">

                    <i
                        class="fa fa-users"
                        aria-hidden="true"
                    ></i>


                    <h3>
                        Management Profiles Coming Soon
                    </h3>


                    <p>
                        Our management team information will
                        be available soon.
                    </p>

                </div>

            @endif

        </div>

    </section>

</main>



{{-- =============================================================
     BUILD COMPLETE PROFILE COLLECTION
============================================================= --}}

@php

    $zfiProfileMembers = collect();

    if ($featuredLeader) {

        $zfiProfileMembers->push(
            $featuredLeader
        );

    }


    if (isset($managementMembers)) {

        $zfiProfileMembers =
            $zfiProfileMembers->concat(
                $managementMembers
            );

    }


    $zfiProfileMembers =
        $zfiProfileMembers
            ->unique('id')
            ->values();

@endphp



{{-- =============================================================
     PROFESSIONAL PROFILE MODALS
============================================================= --}}

@foreach ($zfiProfileMembers as $profile)

    <div
        class="zfi-profile-modal"
        id="zfi-profile-modal-{{ $profile->id }}"
        aria-hidden="true"
    >

        {{-- BACKDROP --}}

        <div
            class="zfi-profile-modal-backdrop"
            data-profile-close
        ></div>



        {{-- =====================================================
             MODAL PANEL
        ====================================================== --}}

        <div
            class="zfi-profile-modal-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="zfi-profile-name-{{ $profile->id }}"
            tabindex="-1"
        >


            {{-- =================================================
                 TOOLBAR
            ================================================== --}}

            <div class="zfi-modal-toolbar">

                <div class="zfi-modal-toolbar-title">

                    <span class="zfi-modal-toolbar-icon">

                        <i
                            class="fa fa-user"
                            aria-hidden="true"
                        ></i>

                    </span>


                    <div class="zfi-modal-toolbar-text">

                        <span>
                            Leadership Directory
                        </span>

                        <strong>
                            Professional Profile
                        </strong>

                    </div>

                </div>


                <button
                    type="button"
                    class="zfi-modal-close"
                    data-profile-close
                    aria-label="Close profile"
                >

                    <i
                        class="fa fa-times"
                        aria-hidden="true"
                    ></i>

                </button>

            </div>



            {{-- =================================================
                 SCROLLABLE CONTENT
            ================================================== --}}

            <div class="zfi-modal-scroll">


                {{-- =================================================
                     PROFILE HERO
                ================================================== --}}

                <section class="zfi-modal-hero">


                    {{-- PHOTO --}}

                    <div class="zfi-modal-photo">

                        @if ($profile->image)

                            <img
                                src="{{ asset('template/images/teams/' . $profile->image) }}"
                                {{-- alt="{{ $profile->name }}" --}}
                            >

                        @else

                            <i
                                class="fa fa-user"
                                aria-hidden="true"
                            ></i>

                        @endif

                    </div>



                    {{-- IDENTITY --}}

                    <div class="zfi-modal-hero-content">


                        @if ($profile->designation)

                            <span class="zfi-modal-role">
                                {{ $profile->designation }}
                            </span>

                        @endif


                        <h2
                            id="zfi-profile-name-{{ $profile->id }}"
                        >
                            {{ $profile->name }}
                        </h2>



                        @if ($profile->specialization)

                            <p class="zfi-modal-hero-specialization">
                                {{ $profile->specialization }}
                            </p>

                        @elseif ($profile->qualification)

                            <p class="zfi-modal-hero-specialization">
                                {{ $profile->qualification }}
                            </p>

                        @endif



                        {{-- QUICK FACTS --}}

                        @if (
                            $profile->department ||
                            $profile->experience
                        )

                            <div class="zfi-modal-quick-facts">


                                @if ($profile->department)

                                    <span class="zfi-modal-quick-fact">

                                        <i
                                            class="fa fa-building"
                                            aria-hidden="true"
                                        ></i>

                                        {{ $profile->department }}

                                    </span>

                                @endif



                                @if ($profile->experience)

                                    <span class="zfi-modal-quick-fact">

                                        <i
                                            class="fa fa-briefcase"
                                            aria-hidden="true"
                                        ></i>

                                        {{ $profile->experience }}

                                        {{
                                            \Illuminate\Support\Str::plural(
                                                'year',
                                                $profile->experience
                                            )
                                        }}

                                        experience

                                    </span>

                                @endif

                            </div>

                        @endif



                        {{-- ACTIONS --}}

                        @if (
                            $profile->email ||
                            $profile->phone ||
                            $profile->website_url
                        )

                            <div class="zfi-modal-actions">


                                @if ($profile->email)

                                    <a
                                        href="mailto:{{ $profile->email }}"
                                        class="
                                            zfi-modal-action
                                            zfi-modal-action-primary
                                        "
                                    >

                                        <i
                                            class="fa fa-envelope"
                                            aria-hidden="true"
                                        ></i>

                                        Email

                                    </a>

                                @endif



                                @if ($profile->phone)

                                    <a
                                        href="tel:{{ $profile->phone }}"
                                        class="zfi-modal-action"
                                    >

                                        <i
                                            class="fa fa-phone"
                                            aria-hidden="true"
                                        ></i>

                                        Call

                                    </a>

                                @endif



                                @if ($profile->website_url)

                                    <a
                                        href="{{ $profile->website_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="zfi-modal-action"
                                    >

                                        <i
                                            class="fa fa-globe"
                                            aria-hidden="true"
                                        ></i>

                                        Website

                                    </a>

                                @endif

                            </div>

                        @endif

                    </div>

                </section>



                {{-- =================================================
                     MAIN PROFILE CONTENT
                ================================================== --}}

                <div class="zfi-modal-content-layout">


                    {{-- =================================================
                         BIOGRAPHY
                    ================================================== --}}

                    <div class="zfi-modal-main-content">

                        <div class="zfi-modal-content-heading">

                            <span class="zfi-modal-content-heading-icon">

                                <i
                                    class="fa fa-user"
                                    aria-hidden="true"
                                ></i>

                            </span>


                            <div>

                                <h3>
                                    About {{ $profile->name }}
                                </h3>

                                <span>
                                    Professional biography and background
                                </span>

                            </div>

                        </div>



                        @if ($profile->bio)

                            <div class="zfi-modal-bio">

                                {!!
                                    nl2br(
                                        e($profile->bio)
                                    )
                                !!}

                            </div>

                        @elseif ($profile->specialization)

                            <div class="zfi-modal-bio">

                                <p>
                                    {{ $profile->specialization }}
                                </p>

                            </div>

                        @elseif ($profile->qualification)

                            <div class="zfi-modal-bio">

                                <p>
                                    {{ $profile->qualification }}
                                </p>

                            </div>

                        @else

                            <div class="zfi-modal-bio">

                                <p>
                                    Additional professional biography
                                    information will be available soon.
                                </p>

                            </div>

                        @endif

                    </div>



                    {{-- =================================================
                         SIDEBAR
                    ================================================== --}}

                    <aside class="zfi-modal-sidebar">


                        {{-- =============================================
                             PROFESSIONAL DETAILS
                        ============================================== --}}

                        @if (
                            $profile->designation ||
                            $profile->department ||
                            $profile->qualification ||
                            $profile->experience ||
                            $profile->specialization
                        )

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-briefcase"
                                        aria-hidden="true"
                                    ></i>

                                    Professional Details

                                </div>



                                @if ($profile->designation)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-id-badge"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Designation
                                            </span>

                                            <strong>
                                                {{ $profile->designation }}
                                            </strong>

                                        </div>

                                    </div>

                                @endif



                                @if ($profile->department)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-building"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Department
                                            </span>

                                            <strong>
                                                {{ $profile->department }}
                                            </strong>

                                        </div>

                                    </div>

                                @endif



                                @if ($profile->qualification)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-graduation-cap"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Qualification
                                            </span>

                                            <strong>
                                                {{ $profile->qualification }}
                                            </strong>

                                        </div>

                                    </div>

                                @endif



                                @if ($profile->experience)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-briefcase"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Experience
                                            </span>

                                            <strong>

                                                {{ $profile->experience }}

                                                {{
                                                    \Illuminate\Support\Str::plural(
                                                        'year',
                                                        $profile->experience
                                                    )
                                                }}

                                            </strong>

                                        </div>

                                    </div>

                                @endif



                                @if ($profile->specialization)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-star"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Specialization
                                            </span>

                                            <strong>
                                                {{ $profile->specialization }}
                                            </strong>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        @endif



                        {{-- =============================================
                             CONTACT DETAILS
                        ============================================== --}}

                        @if (
                            $profile->email ||
                            $profile->phone ||
                            $profile->website_url
                        )

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-address-card"
                                        aria-hidden="true"
                                    ></i>

                                    Contact Information

                                </div>



                                @if ($profile->email)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-envelope"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Email
                                            </span>

                                            <strong>

                                                <a href="mailto:{{ $profile->email }}">
                                                    {{ $profile->email }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif



                                @if ($profile->phone)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-phone"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Phone
                                            </span>

                                            <strong>

                                                <a href="tel:{{ $profile->phone }}">
                                                    {{ $profile->phone }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif



                                @if ($profile->website_url)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-globe"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Website
                                            </span>

                                            <strong>

                                                <a
                                                    href="{{ $profile->website_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    Visit Website
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        @endif



                        {{-- =============================================
                             SOCIAL NETWORKS
                        ============================================== --}}

                        @if (
                            $profile->linkedin_url ||
                            $profile->facebook_url ||
                            $profile->twitter_url
                        )

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-share-alt"
                                        aria-hidden="true"
                                    ></i>

                                    Professional Networks

                                </div>


                                <div class="zfi-modal-socials">


                                    @if ($profile->linkedin_url)

                                        <a
                                            href="{{ $profile->linkedin_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="LinkedIn"
                                            title="LinkedIn"
                                        >

                                            <i
                                                class="fab fa-linkedin-in"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    @endif



                                    @if ($profile->facebook_url)

                                        <a
                                            href="{{ $profile->facebook_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Facebook"
                                            title="Facebook"
                                        >

                                            <i
                                                class="fab fa-facebook-f"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    @endif



                                    @if ($profile->twitter_url)

                                        <a
                                            href="{{ $profile->twitter_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="X / Twitter"
                                            title="X / Twitter"
                                        >

                                            <i
                                                class="fab fa-twitter"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    @endif

                                </div>

                            </div>

                        @endif

                    </aside>

                </div>



                {{-- =================================================
                     FOOTER
                ================================================== --}}

                <div class="zfi-modal-footer">

                    <div class="zfi-modal-footer-note">

                        <i
                            class="fa fa-info-circle"
                            aria-hidden="true"
                        ></i>

                        <span>
                            Zakat Foundation Institute
                            Leadership & Management Directory
                        </span>

                    </div>


                    <button
                        type="button"
                        class="zfi-modal-footer-close"
                        data-profile-close
                    >
                        Close Profile
                    </button>

                </div>

            </div>

        </div>

    </div>

@endforeach


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')



{{-- =============================================================
     PROFILE MODAL JAVASCRIPT
============================================================= --}}

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            let activeModal = null;

            let previousFocusedElement = null;



            /* =====================================================
               OPEN MODAL
            ====================================================== */

            function openProfileModal(modalId) {

                if (!modalId) {
                    return;
                }


                const modal =
                    document.getElementById(
                        modalId
                    );


                if (!modal) {
                    return;
                }


                previousFocusedElement =
                    document.activeElement;


                activeModal =
                    modal;


                modal.classList.add(
                    'is-open'
                );


                modal.setAttribute(
                    'aria-hidden',
                    'false'
                );


                document.body.classList.add(
                    'zfi-profile-modal-open'
                );


                const panel =
                    modal.querySelector(
                        '.zfi-profile-modal-panel'
                    );


                if (panel) {

                    /*
                    |--------------------------------------------------------------------------
                    | Reset scroll when opening another profile
                    |--------------------------------------------------------------------------
                    */

                    const scrollArea =
                        modal.querySelector(
                            '.zfi-modal-scroll'
                        );


                    if (scrollArea) {
                        scrollArea.scrollTop = 0;
                    }


                    window.setTimeout(
                        function () {

                            panel.focus();

                        },
                        30
                    );

                }

            }



            /* =====================================================
               CLOSE MODAL
            ====================================================== */

            function closeProfileModal(modal) {

                if (!modal) {
                    return;
                }


                modal.classList.remove(
                    'is-open'
                );


                modal.setAttribute(
                    'aria-hidden',
                    'true'
                );


                document.body.classList.remove(
                    'zfi-profile-modal-open'
                );


                activeModal = null;


                if (
                    previousFocusedElement &&
                    typeof previousFocusedElement.focus
                    === 'function'
                ) {

                    previousFocusedElement.focus();

                }

            }



            /* =====================================================
               CLICK EVENTS
            ====================================================== */

            document.addEventListener(
                'click',
                function (event) {


                    /*
                    |--------------------------------------------------------------------------
                    | Open profile
                    |--------------------------------------------------------------------------
                    */

                    const openButton =
                        event.target.closest(
                            '[data-profile-open]'
                        );


                    if (openButton) {

                        event.preventDefault();


                        openProfileModal(
                            openButton.dataset.profileModal
                        );


                        return;

                    }



                    /*
                    |--------------------------------------------------------------------------
                    | Close profile
                    |--------------------------------------------------------------------------
                    */

                    const closeButton =
                        event.target.closest(
                            '[data-profile-close]'
                        );


                    if (closeButton) {

                        const modal =
                            closeButton.closest(
                                '.zfi-profile-modal'
                            );


                        closeProfileModal(
                            modal
                        );

                    }

                }
            );



            /* =====================================================
               KEYBOARD
            ====================================================== */

            document.addEventListener(
                'keydown',
                function (event) {


                    /*
                    |--------------------------------------------------------------------------
                    | ESCAPE
                    |--------------------------------------------------------------------------
                    */

                    if (
                        event.key === 'Escape' &&
                        activeModal
                    ) {

                        event.preventDefault();


                        closeProfileModal(
                            activeModal
                        );


                        return;

                    }



                    /*
                    |--------------------------------------------------------------------------
                    | FOCUS TRAP
                    |--------------------------------------------------------------------------
                    */

                    if (
                        event.key === 'Tab' &&
                        activeModal
                    ) {

                        const focusable =
                            Array.from(
                                activeModal.querySelectorAll(
                                    `
                                    a[href],
                                    button:not([disabled]),
                                    [tabindex]:not([tabindex="-1"])
                                    `
                                )
                            ).filter(
                                function (element) {

                                    return (
                                        element.offsetWidth > 0 ||
                                        element.offsetHeight > 0
                                    );

                                }
                            );


                        if (!focusable.length) {
                            return;
                        }


                        const first =
                            focusable[0];


                        const last =
                            focusable[
                                focusable.length - 1
                            ];


                        if (
                            event.shiftKey &&
                            document.activeElement === first
                        ) {

                            event.preventDefault();

                            last.focus();

                        }


                        else if (
                            !event.shiftKey &&
                            document.activeElement === last
                        ) {

                            event.preventDefault();

                            first.focus();

                        }

                    }

                }
            );

        }
    );

</script>

</body>
</html>