@include('layouts.home.head')

<title>Our Faculty | Zakat Foundation Institute</title>

<style>

/* =========================================================
   ZFI FACULTY PAGE
========================================================= */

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

body.zfi-faculty-modal-open {
    overflow: hidden;
}


/* =========================================================
   PAGE HEADER
========================================================= */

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
            rgba(12, 74, 121, 0.72) 0%,
            rgba(12, 74, 121, 0.82) 48%,
            rgba(12, 74, 121, 0.40) 100%
        ),
        url("{{ asset('templates/images/banners/Our-Faculty.jpeg') }}");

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
            var(--zfi-secondary)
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
========================================================= */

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
========================================================= */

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
========================================================= */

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

    color: var(--zfi-secondary);

    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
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
   FACULTY GRID
========================================================= */

.zfi-faculty-grid .row {
    align-items: stretch;
}

.zfi-faculty-column {
    display: flex;
}


/* =========================================================
   FACULTY CARD
========================================================= */

.zfi-faculty-card {
    position: relative;

    width: 100%;
    height: 100%;

    display: flex;
    flex-direction: column;

    overflow: hidden;

    background: var(--zfi-white);

    border: 1px solid var(--zfi-border);
    border-radius: 16px;

    box-shadow:
        0 9px 28px rgba(12, 74, 121, 0.05);

    transition:
        transform 0.3s ease,
        border-color 0.3s ease,
        box-shadow 0.3s ease;
}

.zfi-faculty-card:hover {
    transform: translateY(-6px);

    border-color: rgba(130, 178, 149, 0.65);

    box-shadow:
        0 18px 38px rgba(12, 74, 121, 0.10);
}


/* =========================================================
   FACULTY IMAGE
========================================================= */

.zfi-faculty-image-wrapper {
    position: relative;

    width: 100%;
    height: 315px;

    flex-shrink: 0;

    overflow: hidden;

    background: #edf3f5;
}

.zfi-faculty-image-wrapper::after {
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
            var(--zfi-secondary)
        );
}

.zfi-faculty-image {
    width: 100%;
    height: 100%;

    display: block;

    object-fit: cover;
    object-position: center top;

    transition: transform 0.5s ease;
}

.zfi-faculty-card:hover .zfi-faculty-image {
    transform: scale(1.04);
}


/* =========================================================
   IMAGE PLACEHOLDER
========================================================= */

.zfi-faculty-placeholder {
    width: 100%;
    height: 315px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: var(--zfi-secondary);

    background: #edf3f5;

    font-size: 65px;
}


/* =========================================================
   VIEW ICON
========================================================= */

.zfi-faculty-view-icon {
    position: absolute;

    top: 14px;
    right: 14px;
    z-index: 3;

    width: 38px;
    height: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: var(--zfi-primary);

    background: rgba(255, 255, 255, 0.95);

    border: 1px solid var(--zfi-border);
    border-radius: 50%;

    box-shadow:
        0 7px 18px rgba(12, 74, 121, 0.10);

    font-size: 11px;
}


/* =========================================================
   FACULTY CONTENT
========================================================= */

.zfi-faculty-content {
    display: flex;
    flex-direction: column;

    flex: 1;

    padding: 22px 20px;
}

.zfi-faculty-role {
    display: block;

    margin-bottom: 6px;

    color: var(--zfi-secondary);

    font-size: 9px;
    font-weight: 700;
    line-height: 1.5;
    letter-spacing: 0.9px;
    text-transform: uppercase;
}

.zfi-faculty-content h3 {
    margin: 0 0 10px;

    color: var(--zfi-primary);

    font-size: 19px;
    font-weight: 700;
    line-height: 1.4;
}

.zfi-faculty-summary {
    margin: 0;

    color: var(--zfi-text);

    font-size: 11px;
    line-height: 1.75;
}


/* =========================================================
   CARD CONTACT INFO
========================================================= */

.zfi-faculty-card-meta {
    display: grid;

    gap: 7px;

    margin-top: 14px;
}

.zfi-faculty-card-meta-item {
    display: flex;
    align-items: flex-start;
    gap: 8px;

    color: var(--zfi-text);

    font-size: 9px;
    line-height: 1.5;
}

.zfi-faculty-card-meta-item i {
    width: 16px;

    margin-top: 2px;

    color: var(--zfi-secondary);

    text-align: center;
}

.zfi-faculty-card-meta-item span {
    min-width: 0;

    overflow-wrap: anywhere;
}


/* =========================================================
   VIEW PROFILE BUTTON
========================================================= */

.zfi-faculty-card-footer {
    margin-top: auto;
    padding-top: 17px;
}

.zfi-faculty-card-footer::before {
    content: "";

    display: block;

    width: 100%;
    height: 1px;

    margin-bottom: 15px;

    background: var(--zfi-border);
}

.zfi-view-profile-button {
    width: 100%;
    min-height: 42px;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 10px 17px;

    color: var(--zfi-white);

    background: var(--zfi-primary);

    border: 1px solid var(--zfi-primary);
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
    color: var(--zfi-white);

    background: var(--zfi-secondary);
    border-color: var(--zfi-secondary);

    transform: translateY(-2px);
}

.zfi-view-profile-button i {
    font-size: 8px;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.zfi-faculty-empty {
    padding: 55px 25px;

    text-align: center;

    background: var(--zfi-white);

    border: 1px solid var(--zfi-border);
    border-radius: 16px;
}

.zfi-faculty-empty i {
    display: block;

    margin-bottom: 17px;

    color: var(--zfi-secondary);

    font-size: 48px;
}

.zfi-faculty-empty h3 {
    margin: 0 0 8px;

    color: var(--zfi-primary);

    font-size: 22px;
    font-weight: 700;
}

.zfi-faculty-empty p {
    margin: 0;

    color: var(--zfi-text);

    font-size: 13px;
}


/* =========================================================
   FACULTY PROFILE MODAL
========================================================= */

.zfi-faculty-modal {
    position: fixed;

    inset: 0;
    z-index: 999999;

    display: none;

    align-items: center;
    justify-content: center;

    padding: 20px;
}

.zfi-faculty-modal.is-open {
    display: flex;
}


/* =========================================================
   BACKDROP
========================================================= */

.zfi-faculty-modal-backdrop {
    position: absolute;

    inset: 0;

    background: rgba(12, 31, 45, 0.78);

    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}


/* =========================================================
   MODAL PANEL
========================================================= */

.zfi-faculty-modal-panel {
    position: relative;
    z-index: 2;

    width: 100%;
    max-width: 1050px;

    max-height: calc(100vh - 40px);

    display: flex;
    flex-direction: column;

    overflow: hidden;

    background: var(--zfi-white);

    border-radius: 18px;

    box-shadow:
        0 30px 80px rgba(0, 0, 0, 0.28);

    outline: none;
}

.zfi-faculty-modal-panel::after {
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
            var(--zfi-primary)
        );
}


/* =========================================================
   MODAL TOOLBAR
========================================================= */

.zfi-modal-toolbar {
    min-height: 64px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;

    flex-shrink: 0;

    padding: 11px 16px 11px 22px;

    background: var(--zfi-white);

    border-bottom: 1px solid var(--zfi-border);
}

.zfi-modal-toolbar-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.zfi-modal-toolbar-icon {
    width: 34px;
    height: 34px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: var(--zfi-primary);

    background: var(--zfi-soft-green);

    border-radius: 8px;

    font-size: 11px;
}

.zfi-modal-toolbar-text span {
    display: block;

    color: var(--zfi-secondary);

    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.zfi-modal-toolbar-text strong {
    display: block;

    margin-top: 2px;

    color: var(--zfi-primary);

    font-size: 13px;
    font-weight: 700;
}

.zfi-modal-close {
    width: 40px;
    height: 40px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    color: var(--zfi-primary);

    background: var(--zfi-light);

    border: 1px solid var(--zfi-border);
    border-radius: 50%;

    cursor: pointer;

    transition:
        color 0.3s ease,
        background-color 0.3s ease,
        transform 0.3s ease;
}

.zfi-modal-close:hover {
    color: var(--zfi-white);

    background: var(--zfi-secondary);

    transform: rotate(90deg);
}


/* =========================================================
   MODAL SCROLL AREA
========================================================= */

.zfi-modal-scroll {
    flex: 1;

    min-height: 0;

    overflow-y: auto;
}

.zfi-modal-scroll::-webkit-scrollbar {
    width: 6px;
}

.zfi-modal-scroll::-webkit-scrollbar-track {
    background: var(--zfi-light);
}

.zfi-modal-scroll::-webkit-scrollbar-thumb {
    background: var(--zfi-secondary);

    border-radius: 20px;
}


/* =========================================================
   PROFILE HERO
========================================================= */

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

    border-bottom: 1px solid var(--zfi-border);
}

.zfi-modal-hero::before {
    content: "";

    position: absolute;

    left: 0;
    top: 0;
    bottom: 0;

    width: 5px;

    background: var(--zfi-primary);
}


/* =========================================================
   FACULTY PHOTO
========================================================= */

.zfi-modal-photo {
    width: 220px;
    height: 250px;

    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;

    color: var(--zfi-secondary);

    background: #edf3f5;

    border: 1px solid var(--zfi-border);
    border-radius: 13px;

    box-shadow:
        0 9px 25px rgba(12, 74, 121, 0.08);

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
   HERO CONTENT
========================================================= */

.zfi-modal-hero-content {
    min-width: 0;

    display: flex;
    flex-direction: column;
    justify-content: center;
}

.zfi-modal-role {
    display: inline-flex;

    width: fit-content;

    margin-bottom: 9px;
    padding: 6px 11px;

    color: var(--zfi-primary);

    background: rgba(130, 178, 149, 0.12);

    border: 1px solid rgba(130, 178, 149, 0.25);
    border-radius: 30px;

    font-size: 8px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
}

.zfi-modal-hero-content h2 {
    margin: 0 0 11px;

    color: var(--zfi-primary);

    font-size: clamp(27px, 3vw, 38px);

    font-weight: 700;
    line-height: 1.2;
}

.zfi-modal-intro {
    max-width: 650px;

    margin: 0;

    color: var(--zfi-text);

    font-size: 12px;
    line-height: 1.8;
}


/* =========================================================
   HERO ACTIONS
========================================================= */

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

    color: var(--zfi-primary) !important;

    background: var(--zfi-white);

    border: 1px solid var(--zfi-border);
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
    color: var(--zfi-white) !important;

    background: var(--zfi-primary);

    border-color: var(--zfi-primary);

    transform: translateY(-2px);
}

.zfi-modal-action-primary {
    color: var(--zfi-white) !important;

    background: var(--zfi-primary);

    border-color: var(--zfi-primary);
}

.zfi-modal-action-primary:hover {
    background: var(--zfi-secondary);

    border-color: var(--zfi-secondary);
}


/* =========================================================
   MAIN MODAL CONTENT
========================================================= */

.zfi-modal-content-layout {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr) 310px;

    gap: 28px;

    padding: 30px;
}


/* =========================================================
   BIOGRAPHY
========================================================= */

.zfi-modal-main {
    min-width: 0;
}

.zfi-modal-section-heading {
    display: flex;
    align-items: center;
    gap: 10px;

    margin-bottom: 16px;
}

.zfi-modal-section-icon {
    width: 36px;
    height: 36px;

    flex: 0 0 36px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: var(--zfi-primary);

    background: var(--zfi-soft-green);

    border-radius: 8px;

    font-size: 11px;
}

.zfi-modal-section-heading h3 {
    margin: 0;

    color: var(--zfi-primary);

    font-size: 18px;
    font-weight: 700;
}

.zfi-modal-section-heading span {
    display: block;

    margin-top: 2px;

    color: var(--zfi-text);

    font-size: 9px;
}

.zfi-modal-bio {
    color: var(--zfi-text);

    font-size: 12.5px;
    line-height: 1.95;
}

.zfi-modal-bio p {
    margin-bottom: 14px;
}

.zfi-modal-bio p:last-child {
    margin-bottom: 0;
}


/* =========================================================
   SIDEBAR
========================================================= */

.zfi-modal-sidebar {
    min-width: 0;
}

.zfi-modal-sidebar-card {
    margin-bottom: 15px;
    padding: 18px;

    background: var(--zfi-light);

    border: 1px solid var(--zfi-border);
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

    color: var(--zfi-primary);

    border-bottom: 1px solid var(--zfi-border);

    font-size: 11px;
    font-weight: 700;
}

.zfi-modal-sidebar-title i {
    color: var(--zfi-secondary);
}


/* =========================================================
   DETAIL ITEM
========================================================= */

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

    color: var(--zfi-primary);

    background: var(--zfi-white);

    border: 1px solid var(--zfi-border);
    border-radius: 7px;

    font-size: 9px;
}

.zfi-profile-detail-content {
    min-width: 0;
}

.zfi-profile-detail-content span {
    display: block;

    margin-bottom: 2px;

    color: var(--zfi-secondary);

    font-size: 7px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
}

.zfi-profile-detail-content strong {
    display: block;

    color: var(--zfi-dark);

    font-size: 9.5px;
    font-weight: 600;
    line-height: 1.55;

    overflow-wrap: anywhere;
}

.zfi-profile-detail-content a {
    color: var(--zfi-primary);

    text-decoration: none;
}

.zfi-profile-detail-content a:hover {
    color: var(--zfi-secondary);
}


/* =========================================================
   SOCIAL LINKS
========================================================= */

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

    color: var(--zfi-primary);

    background: var(--zfi-white);

    border: 1px solid var(--zfi-border);
    border-radius: 50%;

    text-decoration: none;

    transition:
        color 0.3s ease,
        background-color 0.3s ease,
        transform 0.3s ease;
}

.zfi-modal-socials a:hover {
    color: var(--zfi-white);

    background: var(--zfi-primary);

    transform: translateY(-2px);
}


/* =========================================================
   MODAL FOOTER
========================================================= */

.zfi-modal-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;

    padding: 15px 30px 19px;

    background: var(--zfi-white);

    border-top: 1px solid var(--zfi-border);
}

.zfi-modal-footer-note {
    display: flex;
    align-items: center;
    gap: 8px;

    color: var(--zfi-text);

    font-size: 9px;
    line-height: 1.5;
}

.zfi-modal-footer-note i {
    color: var(--zfi-secondary);
}

.zfi-modal-footer-close {
    min-height: 38px;

    padding: 8px 14px;

    color: var(--zfi-primary);

    background: var(--zfi-white);

    border: 1px solid var(--zfi-border);
    border-radius: 7px;

    font-size: 9px;
    font-weight: 700;

    cursor: pointer;

    transition:
        color 0.3s ease,
        background-color 0.3s ease;
}

.zfi-modal-footer-close:hover {
    color: var(--zfi-white);

    background: var(--zfi-primary);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1199.98px) {

    .zfi-faculty-image-wrapper,
    .zfi-faculty-placeholder {
        height: 295px;
    }

}

@media (max-width: 991.98px) {

    .zfi-section {
        padding: 70px 0;
    }

    .zfi-faculty-image-wrapper,
    .zfi-faculty-placeholder {
        height: 360px;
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
        grid-template-columns: 1fr;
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

    .zfi-faculty-image-wrapper,
    .zfi-faculty-placeholder {
        height: 410px;
    }

    .zfi-faculty-modal {
        align-items: flex-start;

        padding: 10px;
    }

    .zfi-faculty-modal-panel {
        max-height: calc(100vh - 20px);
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

    .zfi-faculty-card {
        border-radius: 14px;
    }

    .zfi-faculty-image-wrapper,
    .zfi-faculty-placeholder {
        height: 365px;
    }

    .zfi-faculty-content {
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
        aria-labelledby="faculty-page-title"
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
                        Our Faculty
                    </strong>

                </nav>


                <h1 id="faculty-page-title">
                    Our Faculty
                </h1>


                <p>
                    Learn from accomplished scholars, educators,
                    and practitioners whose academic expertise and
                    professional experience connect knowledge with
                    meaningful humanitarian and philanthropic impact.
                </p>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FACULTY DIRECTORY
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="faculty-members"
    >

        <div class="container">

            <div class="zfi-section-heading">

                <span class="zfi-section-label">
                    Academic Faculty
                </span>


                <h2 class="zfi-section-title">
                    Meet Our Faculty
                </h2>


                <p class="zfi-section-description">
                    Meet the scholars and practitioners contributing
                    to teaching, research, academic development,
                    and professional learning at Zakat Foundation
                    Institute.
                </p>

            </div>


            <div class="zfi-faculty-grid">

                <div class="row">

                    @forelse ($facultyTeams as $faculty)

                        <div
                            class="
                                col-xl-4
                                col-lg-4
                                col-md-6
                                col-12
                                mb-4
                                zfi-faculty-column
                            "
                        >

                            <article class="zfi-faculty-card">


                                {{-- FACULTY IMAGE --}}

                                <div class="zfi-faculty-image-wrapper">

                                    @if ($faculty->image)

                                        <img
                                            src="{{ asset('templates/images/teams/' . $faculty->image) }}"
                                            alt="{{ $faculty->name }}"
                                            class="zfi-faculty-image"
                                            loading="lazy"
                                        >

                                    @else

                                        <div class="zfi-faculty-placeholder">

                                            <i
                                                class="fa fa-user"
                                                aria-hidden="true"
                                            ></i>

                                        </div>

                                    @endif


                                    <span
                                        class="zfi-faculty-view-icon"
                                        aria-hidden="true"
                                    >

                                        <i class="fa fa-eye"></i>

                                    </span>

                                </div>


                                {{-- FACULTY CONTENT --}}

                                <div class="zfi-faculty-content">

                                    @if ($faculty->designation)

                                        <span class="zfi-faculty-role">
                                            {{ $faculty->designation }}
                                        </span>

                                    @endif


                                    <h3>
                                        {{ $faculty->name }}
                                    </h3>


                                    @if ($faculty->bio)

                                        <p class="zfi-faculty-summary">

                                            {{
                                                \Illuminate\Support\Str::limit(
                                                    strip_tags($faculty->bio),
                                                    160
                                                )
                                            }}

                                        </p>

                                    @else

                                        <p class="zfi-faculty-summary">
                                            {{ $faculty->name }}
                                            contributes to ZFI's academic
                                            community through teaching,
                                            research, scholarship, and
                                            professional development.
                                        </p>

                                    @endif


                                    {{-- OPTIONAL CONTACT INFO --}}

                                    @if ($faculty->email || $faculty->phone)

                                        <div class="zfi-faculty-card-meta">

                                            @if ($faculty->email)

                                                <div class="zfi-faculty-card-meta-item">

                                                    <i
                                                        class="fa fa-envelope"
                                                        aria-hidden="true"
                                                    ></i>

                                                    <span>
                                                        {{ $faculty->email }}
                                                    </span>

                                                </div>

                                            @endif


                                            @if ($faculty->phone)

                                                <div class="zfi-faculty-card-meta-item">

                                                    <i
                                                        class="fa fa-phone"
                                                        aria-hidden="true"
                                                    ></i>

                                                    <span>
                                                        {{ $faculty->phone }}
                                                    </span>

                                                </div>

                                            @endif

                                        </div>

                                    @endif


                                    {{-- VIEW PROFILE --}}

                                    <div class="zfi-faculty-card-footer">

                                        <button
                                            type="button"
                                            class="zfi-view-profile-button"
                                            data-faculty-open
                                            data-faculty-modal="zfi-faculty-modal-{{ $faculty->id }}"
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

                    @empty

                        <div class="col-12">

                            <div class="zfi-faculty-empty">

                                <i
                                    class="fa fa-users"
                                    aria-hidden="true"
                                ></i>


                                <h3>
                                    Faculty Profiles Coming Soon
                                </h3>


                                <p>
                                    Our faculty information will be
                                    available soon.
                                </p>

                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </section>

</main>



{{-- =============================================================
     FACULTY PROFILE MODALS
============================================================= --}}

@foreach ($facultyTeams as $faculty)

    <div
        class="zfi-faculty-modal"
        id="zfi-faculty-modal-{{ $faculty->id }}"
        aria-hidden="true"
    >

        {{-- BACKDROP --}}

        <div
            class="zfi-faculty-modal-backdrop"
            data-faculty-close
        ></div>


        <div
            class="zfi-faculty-modal-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="zfi-faculty-name-{{ $faculty->id }}"
            tabindex="-1"
        >


            {{-- =================================================
                 TOOLBAR
            ================================================== --}}

            <div class="zfi-modal-toolbar">

                <div class="zfi-modal-toolbar-title">

                    <span class="zfi-modal-toolbar-icon">

                        <i
                            class="fa fa-graduation-cap"
                            aria-hidden="true"
                        ></i>

                    </span>


                    <div class="zfi-modal-toolbar-text">

                        <span>
                            ZFI Academic Faculty
                        </span>

                        <strong>
                            Faculty Profile
                        </strong>

                    </div>

                </div>


                <button
                    type="button"
                    class="zfi-modal-close"
                    data-faculty-close
                    aria-label="Close faculty profile"
                >

                    <i
                        class="fa fa-times"
                        aria-hidden="true"
                    ></i>

                </button>

            </div>



            {{-- =================================================
                 SCROLLABLE AREA
            ================================================== --}}

            <div class="zfi-modal-scroll">


                {{-- =================================================
                     PROFILE HERO
                ================================================== --}}

                <section class="zfi-modal-hero">


                    {{-- PHOTO --}}

                    <div class="zfi-modal-photo">

                        @if ($faculty->image)

                            <img
                                src="{{ asset('templates/images/teams/' . $faculty->image) }}"
                                alt="{{ $faculty->name }}"
                            >

                        @else

                            <i
                                class="fa fa-user"
                                aria-hidden="true"
                            ></i>

                        @endif

                    </div>


                    {{-- PROFILE IDENTITY --}}

                    <div class="zfi-modal-hero-content">

                        @if ($faculty->designation)

                            <span class="zfi-modal-role">
                                {{ $faculty->designation }}
                            </span>

                        @endif


                        <h2
                            id="zfi-faculty-name-{{ $faculty->id }}"
                        >
                            {{ $faculty->name }}
                        </h2>


                        @if ($faculty->bio)

                            <p class="zfi-modal-intro">

                                {{
                                    \Illuminate\Support\Str::limit(
                                        strip_tags($faculty->bio),
                                        230
                                    )
                                }}

                            </p>

                        @endif


                        {{-- ACTIONS --}}

                        @if ($faculty->email || $faculty->phone)

                            <div class="zfi-modal-actions">

                                @if ($faculty->email)

                                    <a
                                        href="mailto:{{ $faculty->email }}"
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


                                @if ($faculty->phone)

                                    <a
                                        href="tel:{{ $faculty->phone }}"
                                        class="zfi-modal-action"
                                    >

                                        <i
                                            class="fa fa-phone"
                                            aria-hidden="true"
                                        ></i>

                                        Call

                                    </a>

                                @endif

                            </div>

                        @endif

                    </div>

                </section>



                {{-- =================================================
                     PROFILE CONTENT
                ================================================== --}}

                <div class="zfi-modal-content-layout">


                    {{-- BIOGRAPHY --}}

                    <div class="zfi-modal-main">

                        <div class="zfi-modal-section-heading">

                            <span class="zfi-modal-section-icon">

                                <i
                                    class="fa fa-user"
                                    aria-hidden="true"
                                ></i>

                            </span>


                            <div>

                                <h3>
                                    About {{ $faculty->name }}
                                </h3>

                                <span>
                                    Academic and professional biography
                                </span>

                            </div>

                        </div>


                        @if ($faculty->bio)

                            <div class="zfi-modal-bio">

                                {!! nl2br(e($faculty->bio)) !!}

                            </div>

                        @else

                            <div class="zfi-modal-bio">

                                <p>
                                    Additional faculty biography
                                    information will be available soon.
                                </p>

                            </div>

                        @endif

                    </div>



                    {{-- =================================================
                         SIDEBAR
                    ================================================== --}}

                    <aside class="zfi-modal-sidebar">


                        {{-- ACADEMIC PROFILE --}}

                        @if ($faculty->designation)

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-university"
                                        aria-hidden="true"
                                    ></i>

                                    Academic Profile

                                </div>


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
                                            {{ $faculty->designation }}
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- CONTACT INFORMATION --}}

                        @if ($faculty->email || $faculty->phone)

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-address-card"
                                        aria-hidden="true"
                                    ></i>

                                    Contact Information

                                </div>


                                @if ($faculty->email)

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

                                                <a
                                                    href="mailto:{{ $faculty->email }}"
                                                >
                                                    {{ $faculty->email }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif


                                @if ($faculty->phone)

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

                                                <a
                                                    href="tel:{{ $faculty->phone }}"
                                                >
                                                    {{ $faculty->phone }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        @endif



                        {{-- PROFESSIONAL NETWORKS --}}

                        @if (
                            $faculty->linkedin_url ||
                            $faculty->facebook_url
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

                                    @if ($faculty->linkedin_url)

                                        <a
                                            href="{{ $faculty->linkedin_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="{{ $faculty->name }} LinkedIn"
                                            title="LinkedIn"
                                        >

                                            <i
                                                class="fab fa-linkedin-in"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    @endif


                                    @if ($faculty->facebook_url)

                                        <a
                                            href="{{ $faculty->facebook_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="{{ $faculty->name }} Facebook"
                                            title="Facebook"
                                        >

                                            <i
                                                class="fab fa-facebook-f"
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
                     MODAL FOOTER
                ================================================== --}}

                <div class="zfi-modal-footer">

                    <div class="zfi-modal-footer-note">

                        <i
                            class="fa fa-graduation-cap"
                            aria-hidden="true"
                        ></i>

                        <span>
                            Zakat Foundation Institute
                            Academic Faculty Directory
                        </span>

                    </div>


                    <button
                        type="button"
                        class="zfi-modal-footer-close"
                        data-faculty-close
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
     FACULTY PROFILE MODAL JAVASCRIPT
============================================================= --}}

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        let activeModal = null;
        let previousFocusedElement = null;


        /*
        |--------------------------------------------------------------------------
        | OPEN FACULTY MODAL
        |--------------------------------------------------------------------------
        */

        function openFacultyModal(modalId) {

            if (!modalId) {
                return;
            }

            const modal =
                document.getElementById(modalId);

            if (!modal) {
                return;
            }

            previousFocusedElement =
                document.activeElement;

            activeModal = modal;

            modal.classList.add(
                'is-open'
            );

            modal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.classList.add(
                'zfi-faculty-modal-open'
            );


            /*
            |--------------------------------------------------------------------------
            | RESET SCROLL
            |--------------------------------------------------------------------------
            */

            const scrollArea =
                modal.querySelector(
                    '.zfi-modal-scroll'
                );

            if (scrollArea) {
                scrollArea.scrollTop = 0;
            }


            /*
            |--------------------------------------------------------------------------
            | FOCUS MODAL
            |--------------------------------------------------------------------------
            */

            const panel =
                modal.querySelector(
                    '.zfi-faculty-modal-panel'
                );

            if (panel) {

                window.setTimeout(
                    function () {
                        panel.focus();
                    },
                    30
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | CLOSE FACULTY MODAL
        |--------------------------------------------------------------------------
        */

        function closeFacultyModal(modal) {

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
                'zfi-faculty-modal-open'
            );

            activeModal = null;


            if (
                previousFocusedElement &&
                typeof previousFocusedElement.focus === 'function'
            ) {

                previousFocusedElement.focus();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | CLICK EVENTS
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'click',
            function (event) {


                /*
                |--------------------------------------------------------------------------
                | OPEN
                |--------------------------------------------------------------------------
                */

                const openButton =
                    event.target.closest(
                        '[data-faculty-open]'
                    );

                if (openButton) {

                    event.preventDefault();

                    openFacultyModal(
                        openButton.dataset.facultyModal
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | CLOSE
                |--------------------------------------------------------------------------
                */

                const closeButton =
                    event.target.closest(
                        '[data-faculty-close]'
                    );

                if (closeButton) {

                    const modal =
                        closeButton.closest(
                            '.zfi-faculty-modal'
                        );

                    closeFacultyModal(
                        modal
                    );

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | KEYBOARD EVENTS
        |--------------------------------------------------------------------------
        */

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

                    closeFacultyModal(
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

                    } else if (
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