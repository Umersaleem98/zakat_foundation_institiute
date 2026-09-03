<!-- =========================================================
     ZFI PROFESSIONAL RESPONSIVE HEADER
     DESKTOP = HOVER
     MOBILE  = CLICK / TAP
========================================================= -->

<style>

    /* =========================================================
       HEADER THEME
    ========================================================== */

    .header-area {
        --zfi-primary: #0C4A79;
        --zfi-secondary: #82B295;
        --zfi-accent: #9C0E25;
        --zfi-dark: #243746;
        --zfi-text: #465866;
        --zfi-white: #ffffff;
        --zfi-light: #f7f9fb;
        --zfi-soft-green: #f5faf7;
        --zfi-border: rgba(12, 74, 121, 0.10);

        position: relative;

        z-index: 1100;

        width: 100%;
        height: 88px;

        background:
            rgba(255, 255, 255, 0.98);

        border-bottom:
            1px solid var(--zfi-border);

        box-shadow:
            0 6px 25px rgba(12, 74, 121, 0.07);

        transition:
            height 0.3s ease,
            background-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .header-area.header-sticky {
        position: sticky;
        top: 0;
    }


    .header-area.is-scrolled {
        height: 76px;

        background:
            rgba(255, 255, 255, 0.97);

        box-shadow:
            0 10px 35px rgba(12, 74, 121, 0.13);

        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }


    .header-area .container,
    .header-area .row,
    .header-area .col-12 {
        height: 100%;
    }


    /* =========================================================
       MAIN NAVIGATION
    ========================================================== */

    .header-area .main-nav {
        position: relative;

        width: 100%;
        height: 100%;

        display: flex;
        align-items: center;
        justify-content: space-between;
    }


    /* =========================================================
       LOGO
    ========================================================== */

    .header-area .main-nav .logo {
        width: auto;
        max-width: 250px;
        height: 100%;

        flex: 0 0 auto;

        display: flex;
        align-items: center;

        margin: 0;
        padding: 7px 0;

        text-decoration: none;
    }


    .header-area .main-nav .logo img {
        display: block;

        width: auto;
        max-width: 100%;
        height: 65px;

        object-fit: contain;
        object-position: left center;

        transition:
            height 0.3s ease;
    }


    .header-area.is-scrolled
    .main-nav
    .logo img {
        height: 56px;
    }


    /* =========================================================
       MAIN DESKTOP MENU
    ========================================================== */

    .header-area .main-nav > .nav {
        display: flex;
        align-items: center;
        justify-content: flex-end;

        gap: 4px;

        margin: 0 0 0 auto;
        padding: 0;

        list-style: none;
    }


    .header-area .main-nav > .nav > li {
        position: relative;

        margin: 0;
        padding: 0;
    }


    .header-area .main-nav > .nav > li > a {
        position: relative;

        min-height: 44px;

        display: flex;
        align-items: center;
        gap: 7px;

        padding: 10px 14px;

        color:
            var(--zfi-dark);

        border-radius: 8px;

        font-family:
            "Poppins", sans-serif;

        font-size: 13px;
        font-weight: 500;
        line-height: 1;

        text-decoration: none;
        white-space: nowrap;

        transition:
            color 0.3s ease,
            background-color 0.3s ease;
    }


    .header-area
    .main-nav
    > .nav
    > li
    > a:hover,

    .header-area
    .main-nav
    > .nav
    > li:hover
    > a,

    .header-area
    .main-nav
    > .nav
    > li
    > a.active {

        color:
            var(--zfi-primary);

        background:
            rgba(12, 74, 121, 0.07);
    }


    /* =========================================================
       MAIN MENU ACTIVE / HOVER UNDERLINE
    ========================================================== */

    .header-area
    .main-nav
    > .nav
    > li
    > a::after {

        content: "";

        position: absolute;

        left: 14px;
        right: 14px;
        bottom: 5px;

        height: 2px;

        background:
            var(--zfi-secondary);

        border-radius: 10px;

        transform:
            scaleX(0);

        transform-origin:
            right;

        transition:
            transform 0.3s ease;
    }


    .header-area
    .main-nav
    > .nav
    > li:hover
    > a::after,

    .header-area
    .main-nav
    > .nav
    > li
    > a:hover::after,

    .header-area
    .main-nav
    > .nav
    > li
    > a.active::after {

        transform:
            scaleX(1);

        transform-origin:
            left;
    }


    /* =========================================================
       DROPDOWN ARROW
    ========================================================== */

    .header-area .submenu-arrow {
        width: 7px;
        height: 7px;

        flex: 0 0 7px;

        margin-top: -4px;
        margin-left: 2px;

        border-right:
            1.5px solid var(--zfi-primary);

        border-bottom:
            1.5px solid var(--zfi-primary);

        transform:
            rotate(45deg);

        transition:
            transform 0.25s ease,
            margin-top 0.25s ease;
    }


    /* Main dropdown arrow on desktop hover */

    @media (min-width: 992px) {

        .header-area
        .main-nav
        .has-sub:hover
        > .submenu-toggle
        > .submenu-arrow,

        .header-area
        .main-nav
        .has-sub:focus-within
        > .submenu-toggle
        > .submenu-arrow {

            margin-top: 3px;

            transform:
                rotate(225deg);
        }

    }


    /* =========================================================
       FIRST LEVEL DROPDOWN
       IMPORTANT:
       top: 100% eliminates hover gap
    ========================================================== */

    .header-area
    .main-nav
    .sub-menu {

        position: absolute;

        top: 100%;
        left: 0;

        z-index: 150;

        width: 270px;

        display: block;

        margin: 0;
        padding: 10px;

        visibility: hidden;

        opacity: 0;

        pointer-events: none;

        background:
            rgba(255, 255, 255, 0.99);

        border:
            1px solid var(--zfi-border);

        border-radius: 14px;

        box-shadow:
            0 18px 50px
            rgba(12, 74, 121, 0.16);

        list-style: none;

        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);

        transition:
            opacity 0.22s ease,
            visibility 0.22s ease;
    }


    /* =========================================================
       DROPDOWN POINTER
    ========================================================== */

    .header-area
    .main-nav
    > .nav
    > .has-sub
    > .sub-menu::before {

        content: "";

        position: absolute;

        top: -6px;
        left: 28px;

        width: 12px;
        height: 12px;

        background:
            var(--zfi-white);

        border-top:
            1px solid var(--zfi-border);

        border-left:
            1px solid var(--zfi-border);

        transform:
            rotate(45deg);
    }


    /* =========================================================
       DESKTOP DROPDOWN OPEN
       HOVER ONLY
    ========================================================== */

    @media (min-width: 992px) {

        .header-area
        .main-nav
        .has-sub:hover
        > .sub-menu,

        .header-area
        .main-nav
        .has-sub:focus-within
        > .sub-menu {

            visibility:
                visible;

            opacity:
                1;

            pointer-events:
                auto;
        }

    }


    /* =========================================================
       DROPDOWN LIST ITEMS
    ========================================================== */

    .header-area
    .main-nav
    .sub-menu
    > li {

        position: relative;

        width: 100%;

        margin: 0;
        padding: 0;
    }


    .header-area
    .main-nav
    .sub-menu
    li
    a {

        position: relative;

        width: 100%;
        min-height: 42px;

        display: flex;
        align-items: center;
        gap: 8px;

        padding:
            10px 12px 10px 28px;

        color:
            var(--zfi-text);

        border-radius: 8px;

        font-family:
            "Poppins", sans-serif;

        font-size: 12px;
        font-weight: 500;
        line-height: 1.45;

        text-decoration: none;

        transition:
            color 0.25s ease,
            background-color 0.25s ease,
            padding-left 0.25s ease;
    }


    /* =========================================================
       GREEN DOT
    ========================================================== */

    .header-area
    .main-nav
    .sub-menu
    li
    > a::before {

        content: "";

        position: absolute;

        left: 13px;

        width: 6px;
        height: 6px;

        background:
            var(--zfi-secondary);

        border-radius: 50%;

        transition:
            background-color 0.3s ease,
            transform 0.3s ease;
    }


    .header-area
    .main-nav
    .sub-menu
    li:hover
    > a,

    .header-area
    .main-nav
    .sub-menu
    li
    > a:hover {

        padding-left:
            33px;

        color:
            var(--zfi-primary);

        background:
            rgba(12, 74, 121, 0.06);
    }


    .header-area
    .main-nav
    .sub-menu
    li:hover
    > a::before,

    .header-area
    .main-nav
    .sub-menu
    li
    > a:hover::before {

        background:
            var(--zfi-primary);

        transform:
            scale(1.25);
    }


    /* =========================================================
       ACADEMIC PROGRAMS NESTED MENU
    ========================================================== */

    .header-area
    .main-nav
    .sub-menu
    .has-sub {

        position:
            relative;
    }


    .header-area
    .main-nav
    .sub-menu
    .has-sub
    > .submenu-toggle {

        justify-content:
            space-between;

        padding-right:
            13px;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-soft-green);

        font-weight:
            600;
    }


    /* =========================================================
       NESTED DROPDOWN ARROW
    ========================================================== */

    .header-area
    .main-nav
    .sub-menu
    .has-sub
    > .submenu-toggle
    .submenu-arrow {

        margin-top:
            0;

        margin-left:
            auto;

        transform:
            rotate(-45deg);
    }


    @media (min-width: 992px) {

        .header-area
        .main-nav
        .sub-menu
        .has-sub:hover
        > .submenu-toggle
        .submenu-arrow {

            margin-top:
                0;

            transform:
                rotate(135deg);
        }

    }


    /* =========================================================
       SECOND LEVEL DROPDOWN

       IMPORTANT:
       left: 100% means no mouse gap
    ========================================================== */

    .header-area
    .main-nav
    .sub-menu
    .sub-menu {

        top: -10px;

        left: 100%;

        z-index: 200;

        width: 325px;

        margin: 0;

        visibility: hidden;

        opacity: 0;

        pointer-events: none;
    }


    /* No pointer on nested menu */

    .header-area
    .main-nav
    .sub-menu
    .sub-menu::before {

        display:
            none;
    }


    /* =========================================================
       DESKTOP NESTED MENU HOVER
    ========================================================== */

    @media (min-width: 992px) {

        .header-area
        .main-nav
        .sub-menu
        .has-sub:hover
        > .sub-menu,

        .header-area
        .main-nav
        .sub-menu
        .has-sub:focus-within
        > .sub-menu {

            visibility:
                visible;

            opacity:
                1;

            pointer-events:
                auto;
        }

    }


    /* =========================================================
       ACADEMIC PROGRAM MENU ITEMS
    ========================================================== */

    .header-area
    .main-nav
    .academic-program-menu
    li
    a {

        min-height:
            58px;

        align-items:
            flex-start;

        padding:
            10px 12px 10px 28px;
    }


    .header-area
    .main-nav
    .academic-program-menu
    li
    a::before {

        display:
            none;
    }


    .header-area
    .main-nav
    .academic-program-menu
    li
    a:hover,

    .header-area
    .main-nav
    .academic-program-menu
    li:hover
    > a {

        padding-left:
            28px;
    }


    /* =========================================================
       ACADEMIC PROGRAM ICON
    ========================================================== */

    .zfi-program-menu-icon {
        width: 32px;
        height: 32px;

        flex:
            0 0 32px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-left:
            -14px;

        color:
            var(--zfi-primary);

        background:
            var(--zfi-soft-green);

        border:
            1px solid rgba(130, 178, 149, 0.25);

        border-radius:
            8px;

        font-size:
            10px;

        transition:
            color 0.25s ease,
            background-color 0.25s ease;
    }


    .header-area
    .academic-program-menu
    li:hover
    .zfi-program-menu-icon {

        color:
            var(--zfi-white);

        background:
            var(--zfi-primary);
    }


    .zfi-program-menu-text {
        min-width: 0;
    }


    .zfi-program-menu-text strong {
        display: block;

        color:
            var(--zfi-primary);

        font-size: 11px;
        font-weight: 600;
        line-height: 1.35;
    }


    .zfi-program-menu-text small {
        display: block;

        margin-top: 3px;

        color:
            #7b8994;

        font-size: 8px;
        font-weight: 400;
        line-height: 1.45;
    }


    /* =========================================================
       LIBRARY / LMS
    ========================================================== */

    .header-area
    .main-nav
    > .nav
    > li.nav-action
    > a {

        margin-left:
            4px;

        padding:
            12px 16px;

        color:
            var(--zfi-white);

        background:
            var(--zfi-primary);

        border:
            1px solid var(--zfi-primary);

        border-radius:
            30px;

        font-weight:
            600;
    }


    .header-area
    .main-nav
    > .nav
    > li.nav-action
    > a::after {

        display:
            none;
    }


    .header-area
    .main-nav
    > .nav
    > li.nav-action:hover
    > a,

    .header-area
    .main-nav
    > .nav
    > li.nav-action
    > a:hover {

        color:
            var(--zfi-white);

        background:
            var(--zfi-secondary);

        border-color:
            var(--zfi-secondary);
    }


    /* =========================================================
       MOBILE MENU TRIGGER
    ========================================================== */

    .header-area .menu-trigger {
        position: relative;

        width: 44px;
        height: 38px;

        display: none;

        flex:
            0 0 44px;

        margin-left:
            auto;

        cursor:
            pointer;

        text-decoration:
            none;
    }


    .header-area .menu-trigger span,
    .header-area .menu-trigger span::before,
    .header-area .menu-trigger span::after {

        position:
            absolute;

        left:
            8px;

        width:
            28px;

        height:
            2px;

        background:
            var(--zfi-primary);

        border-radius:
            5px;

        content:
            "";

        transition:
            top 0.3s ease,
            transform 0.3s ease,
            opacity 0.3s ease;
    }


    .header-area
    .menu-trigger
    span {

        top:
            18px;

        overflow:
            visible;

        color:
            transparent;

        font-size:
            0;
    }


    .header-area
    .menu-trigger
    span::before {

        top:
            -8px;

        left:
            0;
    }


    .header-area
    .menu-trigger
    span::after {

        top:
            8px;

        left:
            0;
    }


    .header-area
    .menu-trigger.is-active
    span {

        background:
            transparent;
    }


    .header-area
    .menu-trigger.is-active
    span::before {

        top:
            0;

        transform:
            rotate(45deg);
    }


    .header-area
    .menu-trigger.is-active
    span::after {

        top:
            0;

        transform:
            rotate(-45deg);
    }


    /* =========================================================
       MEDIUM DESKTOP
    ========================================================== */

    @media
    (min-width: 992px)
    and
    (max-width: 1199px) {

        .header-area
        .main-nav
        .logo {

            max-width:
                195px;
        }


        .header-area
        .main-nav
        .logo img {

            height:
                56px;
        }


        .header-area
        .main-nav
        > .nav {

            gap:
                0;
        }


        .header-area
        .main-nav
        > .nav
        > li
        > a {

            padding-right:
                8px;

            padding-left:
                8px;

            font-size:
                10.5px;
        }


        .header-area
        .main-nav
        > .nav
        > li.nav-action
        > a {

            margin-left:
                2px;

            padding-right:
                10px;

            padding-left:
                10px;

            font-size:
                10px;
        }


        .header-area
        .main-nav
        .sub-menu {

            width:
                245px;
        }


        .header-area
        .main-nav
        .sub-menu
        .sub-menu {

            width:
                290px;
        }

    }


    /* =========================================================
       TABLET + MOBILE
       CLICK / TAP MODE
    ========================================================== */

    @media (max-width: 991px) {

        .header-area,
        .header-area.is-scrolled {

            height:
                76px;
        }


        .header-area
        .main-nav
        .logo {

            max-width:
                205px;

            padding:
                7px 0;
        }


        .header-area
        .main-nav
        .logo img,

        .header-area.is-scrolled
        .main-nav
        .logo img {

            height:
                58px;
        }


        .header-area
        .menu-trigger {

            display:
                block;
        }


        /* =====================================================
           MOBILE MAIN NAV
        ====================================================== */

        .header-area
        .main-nav
        > .nav {

            position:
                absolute;

            top:
                76px;

            right:
                0;

            left:
                0;

            z-index:
                999;

            display:
                none;

            max-height:
                calc(100vh - 76px);

            margin:
                0;

            padding:
                13px;

            overflow-y:
                auto;

            background:
                rgba(255, 255, 255, 0.99);

            border:
                1px solid var(--zfi-border);

            border-top:
                3px solid var(--zfi-secondary);

            border-radius:
                0 0 15px 15px;

            box-shadow:
                0 20px 45px rgba(12, 74, 121, 0.18);

            backdrop-filter:
                blur(18px);

            -webkit-backdrop-filter:
                blur(18px);
        }


        .header-area
        .main-nav
        > .nav.mobile-menu-open {

            display:
                block;

            animation:
                zfiMobileMenuOpen 0.3s ease;
        }


        .header-area
        .main-nav
        > .nav
        > li {

            display:
                block;

            width:
                100%;

            border-bottom:
                1px solid rgba(12, 74, 121, 0.08);
        }


        .header-area
        .main-nav
        > .nav
        > li:last-child {

            border-bottom:
                0;
        }


        .header-area
        .main-nav
        > .nav
        > li
        > a {

            width:
                100%;

            min-height:
                49px;

            justify-content:
                space-between;

            padding:
                13px 15px;

            font-size:
                13px;
        }


        .header-area
        .main-nav
        > .nav
        > li
        > a::after {

            display:
                none;
        }


        /* =====================================================
           MOBILE DROPDOWN RESET
        ====================================================== */

        .header-area
        .main-nav
        .sub-menu {

            position:
                static;

            width:
                100%;

            display:
                none;

            margin:
                0 0 10px;

            padding:
                5px 5px 5px 15px;

            visibility:
                visible;

            opacity:
                1;

            pointer-events:
                auto;

            background:
                rgba(12, 74, 121, 0.035);

            border:
                0;

            border-left:
                3px solid var(--zfi-secondary);

            border-radius:
                0 8px 8px 0;

            box-shadow:
                none;

            backdrop-filter:
                none;

            -webkit-backdrop-filter:
                none;

            transition:
                none;
        }


        .header-area
        .main-nav
        .sub-menu::before {

            display:
                none !important;
        }


        /* IMPORTANT:
           No hover dropdown behavior on touch screens */

        .header-area
        .main-nav
        .has-sub:hover
        > .sub-menu,

        .header-area
        .main-nav
        .has-sub:focus-within
        > .sub-menu {

            display:
                none;
        }


        /* Only click-created class opens mobile dropdown */

        .header-area
        .main-nav
        .has-sub.submenu-open
        > .sub-menu {

            display:
                block;

            animation:
                zfiDropdownOpen 0.25s ease;
        }


        /* =====================================================
           MOBILE ARROW
        ====================================================== */

        .header-area
        .has-sub
        > .submenu-toggle
        > .submenu-arrow {

            margin-top:
                -4px;

            transform:
                rotate(45deg);
        }


        .header-area
        .has-sub.submenu-open
        > .submenu-toggle
        > .submenu-arrow {

            margin-top:
                3px;

            transform:
                rotate(225deg);
        }


        /* =====================================================
           MOBILE SUBMENU LINKS
        ====================================================== */

        .header-area
        .main-nav
        .sub-menu
        li
        a {

            min-height:
                42px;

            padding:
                10px 12px 10px 27px;

            font-size:
                12px;
        }


        /* =====================================================
           MOBILE ACADEMIC PROGRAMS
        ====================================================== */

        .header-area
        .main-nav
        .sub-menu
        .has-sub
        > .submenu-toggle {

            justify-content:
                space-between;

            padding-right:
                13px;

            background:
                rgba(130, 178, 149, 0.09);
        }


        .header-area
        .main-nav
        .sub-menu
        .has-sub
        > .submenu-toggle
        .submenu-arrow {

            margin-left:
                auto;

            margin-top:
                -4px;

            transform:
                rotate(45deg);
        }


        .header-area
        .main-nav
        .sub-menu
        .has-sub.submenu-open
        > .submenu-toggle
        .submenu-arrow {

            margin-top:
                3px;

            transform:
                rotate(225deg);
        }


        /* =====================================================
           MOBILE SECOND LEVEL
        ====================================================== */

        .header-area
        .main-nav
        .sub-menu
        .sub-menu {

            position:
                static;

            width:
                100%;

            margin:
                5px 0 5px 7px;

            padding:
                5px 4px 5px 12px;

            visibility:
                visible;

            opacity:
                1;

            pointer-events:
                auto;

            background:
                var(--zfi-white);

            border-left:
                2px solid var(--zfi-primary);
        }


        .header-area
        .main-nav
        .academic-program-menu
        li
        a {

            min-height:
                55px;

            padding:
                9px 10px 9px 22px;
        }


        .header-area
        .main-nav
        .academic-program-menu
        li
        a:hover {

            padding-left:
                22px;
        }


        .zfi-program-menu-icon {

            width:
                29px;

            height:
                29px;

            flex-basis:
                29px;

            margin-left:
                -8px;
        }


        /* =====================================================
           MOBILE ACTION LINKS
        ====================================================== */

        .header-area
        .main-nav
        > .nav
        > li.nav-action
        > a {

            justify-content:
                center;

            margin:
                7px 0 0;

            color:
                var(--zfi-white);
        }


        .header-area
        .main-nav
        > .nav
        > li:not(.nav-action)
        + li.nav-action {

            padding-top:
                6px;
        }

    }


    /* =========================================================
       SMALL MOBILE
    ========================================================== */

    @media (max-width: 575px) {

        .header-area,
        .header-area.is-scrolled {

            height:
                70px;
        }


        .header-area
        .main-nav
        .logo {

            max-width:
                175px;
        }


        .header-area
        .main-nav
        .logo img,

        .header-area.is-scrolled
        .main-nav
        .logo img {

            height:
                51px;
        }


        .header-area
        .main-nav
        > .nav {

            top:
                70px;

            max-height:
                calc(100vh - 70px);
        }

    }


    /* =========================================================
       MOBILE ANIMATIONS
    ========================================================== */

    @keyframes zfiMobileMenuOpen {

        from {

            opacity:
                0;

            transform:
                translateY(-10px);
        }

        to {

            opacity:
                1;

            transform:
                translateY(0);
        }

    }


    @keyframes zfiDropdownOpen {

        from {

            opacity:
                0;

            transform:
                translateY(-5px);
        }

        to {

            opacity:
                1;

            transform:
                translateY(0);
        }

    }


    /* =========================================================
       REDUCED MOTION
    ========================================================== */

    @media (prefers-reduced-motion: reduce) {

        .header-area,
        .header-area *,
        .header-area *::before,
        .header-area *::after {

            animation:
                none !important;

            transition:
                none !important;
        }

    }

</style>



<!-- =========================================================
     HEADER START
========================================================= -->

<header
    class="header-area header-sticky"
    id="zfi-header"
>

    <div class="container">

        <div class="row">

            <div class="col-12">

                <nav
                    class="main-nav"
                    aria-label="Main navigation"
                >


                    <!-- =================================================
                         LOGO
                    ================================================== -->

                    <a
                        href="{{ url('/') }}"
                        class="logo"
                        aria-label="Zakat Foundation Institute homepage"
                    >

                        <img
                            src="{{ asset('templates/assets/images/logo/logo-zfi-zfa.png') }}"
                            alt="Zakat Foundation Institute"
                        >

                    </a>



                    <!-- =================================================
                         NAVIGATION MENU
                    ================================================== -->

                    <ul
                        class="nav"
                        id="zfi-navigation-menu"
                    >


                        <!-- =============================================
                             HOME
                        ============================================== -->

                        <li>

                            <a
                                href="{{ url('/') }}"
                                class="active"
                            >
                                Home
                            </a>

                        </li>



                        <!-- =============================================
                             ABOUT US
                        ============================================== -->

                        <li class="has-sub">

                            <a
                                href="javascript:void(0)"
                                class="submenu-toggle"
                                aria-expanded="false"
                            >

                                <span>
                                    About Us
                                </span>


                                <span
                                    class="submenu-arrow"
                                    aria-hidden="true"
                                ></span>

                            </a>


                            <ul class="sub-menu">


                                <li>

                                    <a href="{{ route('who.we.are') }}">
                                        About Us
                                    </a>

                                </li>
                                <li>

                                    <a href="{{ route('our.ommitment') }}">
                                        Our Commitments
                                    </a>

                                </li>


                                <li>

                                    <a href="{{ route('management') }}">
                                        Management
                                    </a>

                                </li>


                                <li>

                                    <a href="{{ route('faculty') }}">
                                        Faculty
                                    </a>

                                </li>


                                <li>

                                    <a href="{{ route('partners') }}">
                                        Our Partners
                                    </a>

                                </li>


                            </ul>

                        </li>



                        <!-- =============================================
                             PROGRAMS
                        ============================================== -->

                        <li class="has-sub">

                            <a
                                href="javascript:void(0)"
                                class="submenu-toggle"
                                aria-expanded="false"
                            >

                                <span>
                                    Programs
                                </span>


                                <span
                                    class="submenu-arrow"
                                    aria-hidden="true"
                                ></span>

                            </a>


                            <ul class="sub-menu">


                                <!-- =====================================
                                     ACADEMIC PROGRAMS
                                ====================================== -->

                                <li class="has-sub">

                                    <a
                                        href="javascript:void(0)"
                                        class="submenu-toggle"
                                        aria-expanded="false"
                                    >

                                        <span>
                                            Academic Programs
                                        </span>


                                        <span
                                            class="submenu-arrow"
                                            aria-hidden="true"
                                        ></span>

                                    </a>



                                    <!-- =================================
                                         ACADEMIC PROGRAMS SUBMENU
                                    ================================== -->

                                    <ul
                                        class="
                                            sub-menu
                                            academic-program-menu
                                        "
                                    >


                                        <!-- =============================
                                             GRADUATE CERTIFICATE
                                        ============================== -->

                                        <li>

                                            <a
                                                href="{{ route('graducate.certificate') }}"
                                            >

                                                <span class="zfi-program-menu-icon">

                                                    <i
                                                        class="fa fa-certificate"
                                                        aria-hidden="true"
                                                    ></i>

                                                </span>


                                                <span class="zfi-program-menu-text">

                                                    <strong>
                                                        Graduate Certificate
                                                    </strong>


                                                    <small>
                                                        Build foundational expertise
                                                        in humanitarian leadership.
                                                    </small>

                                                </span>

                                            </a>

                                        </li>



                                        <!-- =============================
                                             MASTER OF ARTS
                                        ============================== -->

                                        <li>

                                            <a
                                                href="{{ route('master.of.arts') }}"
                                            >

                                                <span class="zfi-program-menu-icon">

                                                    <i
                                                        class="fa fa-graduation-cap"
                                                        aria-hidden="true"
                                                    ></i>

                                                </span>


                                                <span class="zfi-program-menu-text">

                                                    <strong>
                                                        Master of Arts
                                                    </strong>


                                                    <small>
                                                        Advanced graduate study in
                                                        humanitarian leadership.
                                                    </small>

                                                </span>

                                            </a>

                                        </li>



                                        <!-- =============================
                                             PROFESSIONAL DOCTORATE
                                        ============================== -->

                                        <li>

                                            <a
                                                href="{{ route('doctorate.program') }}"
                                            >

                                                <span class="zfi-program-menu-icon">

                                                    <i
                                                        class="fa fa-university"
                                                        aria-hidden="true"
                                                    ></i>

                                                </span>


                                                <span class="zfi-program-menu-text">

                                                    <strong>
                                                        Professional Doctorate
                                                    </strong>


                                                    <small>
                                                        Professional Doctorate in
                                                        Humanitarian Leadership.
                                                    </small>

                                                </span>

                                            </a>

                                        </li>



                                        <!-- =============================
                                             FELLOWSHIP
                                        ============================== -->

                                        <li>

                                            <a
                                                href="{{ route('fellowship.program') }}"
                                            >

                                                <span class="zfi-program-menu-icon">

                                                    <i
                                                        class="fa fa-users"
                                                        aria-hidden="true"
                                                    ></i>

                                                </span>


                                                <span class="zfi-program-menu-text">

                                                    <strong>
                                                        Fellowship
                                                    </strong>


                                                    <small>
                                                        Academic and professional
                                                        fellowship opportunities.
                                                    </small>

                                                </span>

                                            </a>

                                        </li>


                                    </ul>

                                </li>



                                <!-- =====================================
                                     TRAINING PROGRAMS
                                ====================================== -->

                                <li>

                                    <a
                                        href="{{ route('training.program') }}"
                                    >
                                        Training Programs
                                    </a>

                                </li>


                            </ul>

                        </li>



                        <!-- =============================================
                             RESOURCES
                        ============================================== -->

                        <li class="has-sub">

                            <a
                                href="javascript:void(0)"
                                class="submenu-toggle"
                                aria-expanded="false"
                            >

                                <span>
                                    Resources
                                </span>


                                <span
                                    class="submenu-arrow"
                                    aria-hidden="true"
                                ></span>

                            </a>


                            <ul class="sub-menu">

                                <li>

                                    <a
                                        href="{{ route('research.publication') }}"
                                    >
                                        Research & Publications
                                    </a>

                                </li>

                            </ul>

                        </li>



                        <!-- =============================================
                             ALUMNI
                        ============================================== -->

                        <li>

                            <a
                                href="{{ route('alumni.index') }}"
                            >
                                Alumni
                            </a>

                        </li>



                        <!-- =============================================
                             CONTACT
                        ============================================== -->

                        <li>

                            <a
                                href="{{ route('contact.us') }}"
                            >
                                Contact
                            </a>

                        </li>



                        <!-- =============================================
                             LIBRARY
                        ============================================== -->

                        <li class="nav-action">

                            <a href="{{ url('/library') }}">
                                Library
                            </a>

                        </li>



                        <!-- =============================================
                             LMS
                        ============================================== -->

                        <li class="nav-action">

                            <a href="{{ url('/lms') }}">
                                LMS
                            </a>

                        </li>


                    </ul>



                    <!-- =================================================
                         MOBILE MENU BUTTON
                    ================================================== -->

                    <a
                        href="javascript:void(0)"
                        class="menu-trigger"
                        id="zfi-menu-trigger"
                        aria-label="Open navigation menu"
                        aria-expanded="false"
                        aria-controls="zfi-navigation-menu"
                    >

                        <span>
                            Menu
                        </span>

                    </a>


                </nav>

            </div>

        </div>

    </div>

</header>

<!-- =========================================================
     HEADER END
========================================================= -->



<script>

    document.addEventListener(
        "DOMContentLoaded",
        function () {

            const header =
                document.getElementById(
                    "zfi-header"
                );


            const menuTrigger =
                document.getElementById(
                    "zfi-menu-trigger"
                );


            const navigationMenu =
                document.getElementById(
                    "zfi-navigation-menu"
                );


            const submenuItems =
                document.querySelectorAll(
                    "#zfi-navigation-menu .has-sub"
                );



            /* =====================================================
               CHECK MOBILE / TABLET
            ====================================================== */

            function isMobileNavigation() {

                return (
                    window.innerWidth <= 991
                );

            }



            /* =====================================================
               MOBILE MAIN MENU BUTTON
            ====================================================== */

            menuTrigger.addEventListener(
                "click",
                function (event) {

                    event.preventDefault();


                    const menuIsOpen =
                        navigationMenu.classList.toggle(
                            "mobile-menu-open"
                        );


                    menuTrigger.classList.toggle(
                        "is-active",
                        menuIsOpen
                    );


                    menuTrigger.setAttribute(
                        "aria-expanded",
                        String(menuIsOpen)
                    );


                    menuTrigger.setAttribute(
                        "aria-label",
                        menuIsOpen
                            ? "Close navigation menu"
                            : "Open navigation menu"
                    );


                    if (!menuIsOpen) {

                        closeAllSubmenus();

                    }

                }
            );



            /* =====================================================
               CLOSE ONE SUBMENU
            ====================================================== */

            function closeSubmenu(
                submenuItem
            ) {

                if (!submenuItem) {
                    return;
                }


                submenuItem.classList.remove(
                    "submenu-open"
                );


                const toggle =
                    submenuItem.querySelector(
                        ":scope > .submenu-toggle"
                    );


                if (toggle) {

                    toggle.setAttribute(
                        "aria-expanded",
                        "false"
                    );

                }



                /*
                |--------------------------------------------------------------------------
                | Close nested dropdowns inside it
                |--------------------------------------------------------------------------
                */

                const childSubmenus =
                    submenuItem.querySelectorAll(
                        ".has-sub.submenu-open"
                    );


                childSubmenus.forEach(
                    function (child) {

                        child.classList.remove(
                            "submenu-open"
                        );


                        const childToggle =
                            child.querySelector(
                                ":scope > .submenu-toggle"
                            );


                        if (childToggle) {

                            childToggle.setAttribute(
                                "aria-expanded",
                                "false"
                            );

                        }

                    }
                );

            }



            /* =====================================================
               CLOSE ALL SUBMENUS
            ====================================================== */

            function closeAllSubmenus() {

                submenuItems.forEach(
                    function (submenuItem) {

                        submenuItem.classList.remove(
                            "submenu-open"
                        );


                        const toggle =
                            submenuItem.querySelector(
                                ":scope > .submenu-toggle"
                            );


                        if (toggle) {

                            toggle.setAttribute(
                                "aria-expanded",
                                "false"
                            );

                        }

                    }
                );

            }



            /* =====================================================
               CLOSE SIBLING MOBILE SUBMENUS
            ====================================================== */

            function closeSiblingSubmenus(
                currentItem
            ) {

                const parentList =
                    currentItem.parentElement;


                if (!parentList) {
                    return;
                }


                Array.from(
                    parentList.children
                ).forEach(
                    function (sibling) {

                        if (
                            sibling === currentItem ||
                            !sibling.classList.contains(
                                "has-sub"
                            )
                        ) {
                            return;
                        }


                        closeSubmenu(
                            sibling
                        );

                    }
                );

            }



            /* =====================================================
               SUBMENU CLICK

               IMPORTANT:
               Desktop = NO CLICK LOGIC
               Mobile  = CLICK / TAP
            ====================================================== */

            submenuItems.forEach(
                function (submenuItem) {

                    const submenuToggle =
                        submenuItem.querySelector(
                            ":scope > .submenu-toggle"
                        );


                    if (!submenuToggle) {
                        return;
                    }


                    submenuToggle.addEventListener(
                        "click",
                        function (event) {


                            /*
                            |--------------------------------------------------------------------------
                            | DESKTOP
                            |
                            | Dropdown is controlled completely by CSS :hover.
                            | Clicking is not required.
                            |--------------------------------------------------------------------------
                            */

                            if (
                                !isMobileNavigation()
                            ) {

                                event.preventDefault();

                                return;

                            }



                            /*
                            |--------------------------------------------------------------------------
                            | MOBILE / TABLET
                            |--------------------------------------------------------------------------
                            */

                            event.preventDefault();

                            event.stopPropagation();


                            const submenuIsOpen =
                                submenuItem.classList.contains(
                                    "submenu-open"
                                );


                            closeSiblingSubmenus(
                                submenuItem
                            );


                            if (submenuIsOpen) {

                                closeSubmenu(
                                    submenuItem
                                );

                            }
                            else {

                                submenuItem.classList.add(
                                    "submenu-open"
                                );


                                submenuToggle.setAttribute(
                                    "aria-expanded",
                                    "true"
                                );

                            }

                        }
                    );

                }
            );



            /* =====================================================
               CLOSE MOBILE MENU AFTER REAL LINK
            ====================================================== */

            navigationMenu.addEventListener(
                "click",
                function (event) {

                    const selectedLink =
                        event.target.closest(
                            "a"
                        );


                    if (
                        !selectedLink ||
                        selectedLink.classList.contains(
                            "submenu-toggle"
                        )
                    ) {
                        return;
                    }


                    if (
                        isMobileNavigation()
                    ) {

                        navigationMenu.classList.remove(
                            "mobile-menu-open"
                        );


                        menuTrigger.classList.remove(
                            "is-active"
                        );


                        menuTrigger.setAttribute(
                            "aria-expanded",
                            "false"
                        );


                        menuTrigger.setAttribute(
                            "aria-label",
                            "Open navigation menu"
                        );


                        closeAllSubmenus();

                    }

                }
            );



            /* =====================================================
               CLICK OUTSIDE
               MOBILE ONLY
            ====================================================== */

            document.addEventListener(
                "click",
                function (event) {

                    if (
                        isMobileNavigation() &&
                        !header.contains(
                            event.target
                        )
                    ) {

                        navigationMenu.classList.remove(
                            "mobile-menu-open"
                        );


                        menuTrigger.classList.remove(
                            "is-active"
                        );


                        menuTrigger.setAttribute(
                            "aria-expanded",
                            "false"
                        );


                        menuTrigger.setAttribute(
                            "aria-label",
                            "Open navigation menu"
                        );


                        closeAllSubmenus();

                    }

                }
            );



            /* =====================================================
               ESCAPE KEY
            ====================================================== */

            document.addEventListener(
                "keydown",
                function (event) {

                    if (
                        event.key !== "Escape"
                    ) {
                        return;
                    }


                    navigationMenu.classList.remove(
                        "mobile-menu-open"
                    );


                    menuTrigger.classList.remove(
                        "is-active"
                    );


                    menuTrigger.setAttribute(
                        "aria-expanded",
                        "false"
                    );


                    menuTrigger.setAttribute(
                        "aria-label",
                        "Open navigation menu"
                    );


                    closeAllSubmenus();


                    if (
                        isMobileNavigation()
                    ) {

                        menuTrigger.focus();

                    }

                }
            );



            /* =====================================================
               HEADER SCROLL EFFECT
            ====================================================== */

            function updateHeaderOnScroll() {

                header.classList.toggle(
                    "is-scrolled",
                    window.scrollY > 40
                );

            }


            window.addEventListener(
                "scroll",
                updateHeaderOnScroll,
                {
                    passive: true
                }
            );


            updateHeaderOnScroll();



            /* =====================================================
               WINDOW RESIZE
            ====================================================== */

            window.addEventListener(
                "resize",
                function () {


                    /*
                    |--------------------------------------------------------------------------
                    | When returning to desktop remove all mobile states.
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !isMobileNavigation()
                    ) {

                        navigationMenu.classList.remove(
                            "mobile-menu-open"
                        );


                        menuTrigger.classList.remove(
                            "is-active"
                        );


                        menuTrigger.setAttribute(
                            "aria-expanded",
                            "false"
                        );


                        menuTrigger.setAttribute(
                            "aria-label",
                            "Open navigation menu"
                        );


                        closeAllSubmenus();

                    }

                }
            );

        }
    );

</script>

<!-- =========================================================
     ZFI PROFESSIONAL RESPONSIVE HEADER END
========================================================= -->