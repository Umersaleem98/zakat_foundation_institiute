<!-- =========================================================
     ZFI PROFESSIONAL RESPONSIVE HEADER START
========================================================== -->

<style>
  /* =========================================================
     HEADER BASE
  ========================================================== */

  .header-area {
    position: relative;
    z-index: 1100;
    width: 100%;
    height: 88px;
    background: rgba(255, 255, 255, 0.97);
    border-bottom: 1px solid rgba(5, 82, 150, 0.09);
    box-shadow: 0 6px 25px rgba(5, 82, 150, 0.08);
    transition:
      background-color 0.3s ease,
      box-shadow 0.3s ease,
      height 0.3s ease;
  }

  .header-area.header-sticky {
    position: sticky;
    top: 0;
  }

  .header-area.is-scrolled {
    height: 76px;
    background: rgba(255, 255, 255, 0.96);
    box-shadow: 0 10px 35px rgba(5, 82, 150, 0.14);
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
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 100%;
  }

  /* =========================================================
     LOGO
  ========================================================== */

  .header-area .main-nav .logo {
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    width: auto;
    max-width: 250px;
    height: 100%;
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
    transition: height 0.3s ease;
  }

  .header-area.is-scrolled .main-nav .logo img {
    height: 56px;
  }

  /* =========================================================
     DESKTOP NAVIGATION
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
    display: flex;
    align-items: center;
    gap: 7px;
    min-height: 44px;
    padding: 10px 14px;
    border-radius: 8px;
    color: #243746;
    font-family: "Poppins", sans-serif;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    transition:
      background-color 0.3s ease,
      color 0.3s ease;
  }

  .header-area .main-nav > .nav > li > a:hover,
  .header-area .main-nav > .nav > li > a.active {
    background-color: rgba(5, 82, 150, 0.07);
    color: #055296;
  }

  /* Active link underline */

  .header-area .main-nav > .nav > li > a::after {
    position: absolute;
    right: 14px;
    bottom: 5px;
    left: 14px;
    height: 2px;
    border-radius: 10px;
    background-color: #82B295;
    content: "";
    transform: scaleX(0);
    transform-origin: right;
    transition: transform 0.3s ease;
  }

  .header-area .main-nav > .nav > li > a:hover::after,
  .header-area .main-nav > .nav > li > a.active::after {
    transform: scaleX(1);
    transform-origin: left;
  }

  /* Dropdown arrow */

  .header-area .main-nav .has-sub > a::before {
    display: inline-block;
    order: 2;
    margin-top: -3px;
    margin-left: 2px;
    border-top: 5px solid #055296;
    border-right: 4px solid transparent;
    border-left: 4px solid transparent;
    content: "";
    transition: transform 0.3s ease;
  }

  .header-area .main-nav .has-sub:hover > a::before,
  .header-area .main-nav .has-sub.submenu-open > a::before {
    transform: rotate(180deg);
  }

  /* =========================================================
     DESKTOP DROPDOWN
  ========================================================== */

  .header-area .main-nav .sub-menu {
    position: absolute;
    top: calc(100% + 12px);
    left: 0;
    z-index: 100;
    display: block;
    width: 245px;
    margin: 0;
    padding: 10px;
    visibility: hidden;
    border: 1px solid rgba(5, 82, 150, 0.1);
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 18px 50px rgba(5, 82, 150, 0.17);
    list-style: none;
    opacity: 0;
    transform: translateY(12px);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    transition:
      visibility 0.3s ease,
      opacity 0.3s ease,
      transform 0.3s ease;
  }

  .header-area .main-nav .sub-menu::before {
    position: absolute;
    top: -6px;
    left: 28px;
    width: 12px;
    height: 12px;
    border-top: 1px solid rgba(5, 82, 150, 0.1);
    border-left: 1px solid rgba(5, 82, 150, 0.1);
    background-color: #ffffff;
    content: "";
    transform: rotate(45deg);
  }

  .header-area .main-nav .has-sub:hover > .sub-menu,
  .header-area .main-nav .has-sub:focus-within > .sub-menu,
  .header-area .main-nav .has-sub.submenu-open > .sub-menu {
    visibility: visible;
    opacity: 1;
    transform: translateY(0);
  }

  .header-area .main-nav .sub-menu li {
    width: 100%;
    margin: 0;
    padding: 0;
  }

  .header-area .main-nav .sub-menu li a {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
    padding: 11px 13px 11px 28px;
    border-radius: 8px;
    color: #465866;
    font-family: "Poppins", sans-serif;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.5;
    text-decoration: none;
    transition:
      background-color 0.3s ease,
      color 0.3s ease,
      padding-left 0.3s ease;
  }

  .header-area .main-nav .sub-menu li a::before {
    position: absolute;
    left: 13px;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #82B295;
    content: "";
    transition:
      background-color 0.3s ease,
      transform 0.3s ease;
  }

  .header-area .main-nav .sub-menu li a:hover {
    padding-left: 33px;
    background-color: rgba(5, 82, 150, 0.07);
    color: #055296;
  }

  .header-area .main-nav .sub-menu li a:hover::before {
    background-color: #055296;
    transform: scale(1.25);
  }

  /* Library, LMS and Contact action links */

  .header-area .main-nav > .nav > li.nav-action > a {
    margin-left: 4px;
    padding: 12px 16px;
    border: 1px solid #055296;
    border-radius: 30px;
    background-color: #055296;
    color: #ffffff;
    font-weight: 600;
  }

  .header-area .main-nav > .nav > li.nav-action > a::after {
    display: none;
  }

  .header-area .main-nav > .nav > li.nav-action > a:hover {
    border-color: #82B295;
    background-color: #82B295;
    color: white;
  }

  /* =========================================================
     MOBILE MENU TRIGGER
  ========================================================== */

  .header-area .menu-trigger {
    position: relative;
    display: none;
    width: 44px;
    height: 38px;
    margin-left: auto;
    cursor: pointer;
    text-decoration: none;
  }

  .header-area .menu-trigger span,
  .header-area .menu-trigger span::before,
  .header-area .menu-trigger span::after {
    position: absolute;
    left: 8px;
    width: 28px;
    height: 2px;
    border-radius: 5px;
    background-color: #055296;
    content: "";
    transition:
      top 0.3s ease,
      transform 0.3s ease,
      opacity 0.3s ease;
  }

  .header-area .menu-trigger span {
    top: 18px;
    overflow: visible;
    color: transparent;
    font-size: 0;
  }

  .header-area .menu-trigger span::before {
    top: -8px;
    left: 0;
  }

  .header-area .menu-trigger span::after {
    top: 8px;
    left: 0;
  }

  .header-area .menu-trigger.is-active span {
    background-color: transparent;
  }

  .header-area .menu-trigger.is-active span::before {
    top: 0;
    transform: rotate(45deg);
  }

  .header-area .menu-trigger.is-active span::after {
    top: 0;
    transform: rotate(-45deg);
  }

  /* =========================================================
     MEDIUM DESKTOP
  ========================================================== */

  @media (min-width: 992px) and (max-width: 1199px) {
    .header-area .main-nav .logo {
      max-width: 205px;
    }

    .header-area .main-nav .logo img {
      height: 57px;
    }

    .header-area .main-nav > .nav {
      gap: 0;
    }

    .header-area .main-nav > .nav > li > a {
      padding-right: 9px;
      padding-left: 9px;
      font-size: 11px;
    }

    .header-area .main-nav > .nav > li.nav-action > a {
      margin-left: 2px;
      padding-right: 11px;
      padding-left: 11px;
      font-size: 10.5px;
    }
  }

  /* =========================================================
     TABLET AND MOBILE NAVIGATION
  ========================================================== */

  @media (max-width: 991px) {
    .header-area,
    .header-area.is-scrolled {
      height: 76px;
    }

    .header-area .main-nav .logo {
      max-width: 205px;
      padding: 7px 0;
    }

    .header-area .main-nav .logo img,
    .header-area.is-scrolled .main-nav .logo img {
      height: 58px;
    }

    .header-area .menu-trigger {
      display: block;
      flex: 0 0 44px;
    }

    .header-area .main-nav > .nav {
      position: absolute;
      top: 76px;
      right: 0;
      left: 0;
      z-index: 999;
      display: none;
      max-height: calc(100vh - 76px);
      margin: 0;
      padding: 13px;
      overflow-y: auto;
      border: 1px solid rgba(5, 82, 150, 0.1);
      border-top: 3px solid #82B295;
      border-radius: 0 0 15px 15px;
      background: rgba(255, 255, 255, 0.99);
      box-shadow: 0 20px 45px rgba(5, 82, 150, 0.18);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
    }

    .header-area .main-nav > .nav.mobile-menu-open {
      display: block;
      animation: zfiMobileMenuOpen 0.3s ease;
    }

    .header-area .main-nav > .nav > li {
      display: block;
      width: 100%;
      border-bottom: 1px solid rgba(5, 82, 150, 0.08);
    }

    .header-area .main-nav > .nav > li:last-child {
      padding-top: 10px;
      border-bottom: 0;
    }

    .header-area .main-nav > .nav > li > a {
      justify-content: space-between;
      width: 100%;
      min-height: 49px;
      padding: 13px 15px;
      border-radius: 8px;
      font-size: 13px;
    }

    .header-area .main-nav > .nav > li > a::after {
      display: none;
    }

    .header-area .main-nav > .nav > li.nav-action > a {
      justify-content: center;
      margin: 7px 0 0;
      color: #ffffff;
    }

    /* Mobile dropdowns */

    .header-area .main-nav .sub-menu {
      position: static;
      display: none;
      width: 100%;
      margin: 0 0 10px;
      padding: 5px 5px 5px 15px;
      visibility: visible;
      border: 0;
      border-left: 3px solid #82B295;
      border-radius: 0 8px 8px 0;
      background-color: rgba(5, 82, 150, 0.04);
      box-shadow: none;
      opacity: 1;
      transform: none;
      transition: none;
    }

    .header-area .main-nav .sub-menu::before {
      display: none;
    }

    .header-area .main-nav .has-sub:hover > .sub-menu,
    .header-area .main-nav .has-sub:focus-within > .sub-menu {
      display: none;
    }

    .header-area .main-nav .has-sub.submenu-open > .sub-menu {
      display: block;
      animation: zfiDropdownOpen 0.25s ease;
    }

    .header-area .main-nav .sub-menu li a {
      padding: 10px 12px 10px 27px;
      font-size: 12px;
    }

    .header-area .main-nav .sub-menu li a:hover {
      padding-left: 32px;
    }
  }

  /* =========================================================
     SMALL MOBILE
  ========================================================== */

  @media (max-width: 575px) {
    .header-area,
    .header-area.is-scrolled {
      height: 70px;
    }

    .header-area .main-nav .logo {
      max-width: 175px;
    }

    .header-area .main-nav .logo img,
    .header-area.is-scrolled .main-nav .logo img {
      height: 51px;
    }

    .header-area .main-nav > .nav {
      top: 70px;
      max-height: calc(100vh - 70px);
    }
  }

  /* =========================================================
     ANIMATIONS
  ========================================================== */

  @keyframes zfiMobileMenuOpen {
    from {
      opacity: 0;
      transform: translateY(-12px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes zfiDropdownOpen {
    from {
      opacity: 0;
      transform: translateY(-6px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .header-area,
    .header-area *,
    .header-area *::before,
    .header-area *::after {
      animation: none !important;
      transition: none !important;
    }
  }
</style>


<!-- ***** Header Area Start ***** -->
<header class="header-area header-sticky" id="zfi-header">
  <div class="container">
    <div class="row">
      <div class="col-12">

        <nav class="main-nav" aria-label="Main navigation">

          <!-- Logo -->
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

          <!-- Navigation Menu -->
          <ul class="nav" id="zfi-navigation-menu">

            <li>
              <a href="{{ url('/') }}" class="active">
                Home
              </a>
            </li>

            <!-- About Dropdown -->
            <li class="has-sub">
              <a
                href="javascript:void(0)"
                class="submenu-toggle"
                aria-expanded="false"
              >
                About Us
              </a>

              <ul class="sub-menu">
                <li>
                  <a href="{{ url('/about-us') }}">Who We Are</a>
                </li>

                <li>
                  <a href="{{ url('/mission-vision') }}">
                    Mission &amp; Vision
                  </a>
                </li>

                <li>
                  <a href="{{ url('/leadership') }}">Leadership</a>
                </li>

                <li>
                  <a href="{{ url('/faculty') }}">Faculty</a>
                </li>

                <li>
                  <a href="{{ url('/partners') }}">Our Partners</a>
                </li>
              </ul>
            </li>

            <!-- Programs Dropdown -->
            <li class="has-sub">
              <a
                href="javascript:void(0)"
                class="submenu-toggle"
                aria-expanded="false"
              >
                Programs
              </a>

              <ul class="sub-menu">
                <li>
                  <a href="{{ url('/programs') }}">
                    All Programs
                  </a>
                </li>

                <li>
                  <a href="{{ url('/program-graduate-certificate') }}">
                    Graduate Certificate
                  </a>
                </li>

                <li>
                  <a href="{{ url('/programs-masters-of-arts') }}">
                    Master of Arts
                  </a>
                </li>

                <li>
                  <a href="{{ url('/program-phd') }}">
                    Professional Doctorate-DHL
                  </a>
                </li>

                <li>
                  <a href="{{ url('/fellowship') }}">
                    Fellowship
                  </a>
                </li>
              </ul>
            </li>

            <!-- Admissions Dropdown -->
            <li class="has-sub">
              <a
                href="javascript:void(0)"
                class="submenu-toggle"
                aria-expanded="false"
              >
                Admissions
              </a>

              <ul class="sub-menu">
                <li>
                  <a href="{{ url('/admissions') }}">
                    Admission Overview
                  </a>
                </li>

                <li>
                  <a href="{{ url('/admission-requirements') }}">
                    Requirements
                  </a>
                </li>

                <li>
                  <a href="{{ url('/application-process') }}">
                    Application Process
                  </a>
                </li>

                <li>
                  <a href="{{ url('/tuition-fees') }}">
                    Tuition &amp; Fees
                  </a>
                </li>

                <li>
                  <a href="{{ url('/apply') }}">
                    Apply Now
                  </a>
                </li>
              </ul>
            </li>

            <!-- Resources Dropdown -->
            <li class="has-sub">
              <a
                href="javascript:void(0)"
                class="submenu-toggle"
                aria-expanded="false"
              >
                Resources
              </a>

              <ul class="sub-menu">
                <li>
                  <a href="{{ url('/research') }}">Research</a>
                </li>

                <li>
                  <a href="{{ url('/publications') }}">
                    Publications
                  </a>
                </li>

                <li>
                  <a href="{{ url('/news') }}">
                    News &amp; Updates
                  </a>
                </li>

                <li>
                  <a href="{{ url('/events') }}">Events</a>
                </li>

              </ul>
            </li>

             <li>
              <a href="{{ url('/') }}" class="active">
                Contact
              </a>
            </li>

            <!-- Direct Library Link -->
            <li class="nav-action">
              <a href="{{ url('/library') }}">
                Library
              </a>
            </li>

            <!-- Direct LMS Link -->
            <li class="nav-action">
              <a href="{{ url('/lms') }}">
                LMS
              </a>
            </li>

           

          </ul>

          <!-- Mobile Menu Trigger -->
          <a
            href="javascript:void(0)"
            class="menu-trigger"
            id="zfi-menu-trigger"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="zfi-navigation-menu"
          >
            <span>Menu</span>
          </a>

        </nav>

      </div>
    </div>
  </div>
</header>
<!-- ***** Header Area End ***** -->


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const header = document.getElementById("zfi-header");
    const menuTrigger = document.getElementById("zfi-menu-trigger");
    const navigationMenu = document.getElementById(
      "zfi-navigation-menu"
    );

    const submenuItems = document.querySelectorAll(
      "#zfi-navigation-menu .has-sub"
    );

    /* Mobile menu open and close */
    menuTrigger.addEventListener("click", function () {
      const menuIsOpen = navigationMenu.classList.toggle(
        "mobile-menu-open"
      );

      menuTrigger.classList.toggle("is-active", menuIsOpen);
      menuTrigger.setAttribute("aria-expanded", menuIsOpen);
      menuTrigger.setAttribute(
        "aria-label",
        menuIsOpen
          ? "Close navigation menu"
          : "Open navigation menu"
      );

      if (!menuIsOpen) {
        closeAllSubmenus();
      }
    });

    /* Mobile dropdown functionality */
    submenuItems.forEach(function (submenuItem) {
      const submenuToggle = submenuItem.querySelector(
        ":scope > .submenu-toggle"
      );

      if (!submenuToggle) return;

      submenuToggle.addEventListener("click", function (event) {
        if (window.innerWidth > 991) return;

        event.preventDefault();

        const submenuIsOpen = submenuItem.classList.contains(
          "submenu-open"
        );

        closeAllSubmenus(submenuItem);

        submenuItem.classList.toggle(
          "submenu-open",
          !submenuIsOpen
        );

        submenuToggle.setAttribute(
          "aria-expanded",
          String(!submenuIsOpen)
        );
      });
    });

    /* Close all dropdown menus */
    function closeAllSubmenus(exception) {
      submenuItems.forEach(function (submenuItem) {
        if (submenuItem === exception) return;

        submenuItem.classList.remove("submenu-open");

        const toggle = submenuItem.querySelector(
          ":scope > .submenu-toggle"
        );

        if (toggle) {
          toggle.setAttribute("aria-expanded", "false");
        }
      });
    }

    /* Close mobile menu when a normal link is selected */
    navigationMenu.addEventListener("click", function (event) {
      const selectedLink = event.target.closest("a");

      if (
        !selectedLink ||
        selectedLink.classList.contains("submenu-toggle")
      ) {
        return;
      }

      if (window.innerWidth <= 991) {
        navigationMenu.classList.remove("mobile-menu-open");
        menuTrigger.classList.remove("is-active");
        menuTrigger.setAttribute("aria-expanded", "false");
        menuTrigger.setAttribute(
          "aria-label",
          "Open navigation menu"
        );

        closeAllSubmenus();
      }
    });

    /* Close navigation after clicking outside */
    document.addEventListener("click", function (event) {
      if (
        window.innerWidth <= 991 &&
        !header.contains(event.target)
      ) {
        navigationMenu.classList.remove("mobile-menu-open");
        menuTrigger.classList.remove("is-active");
        menuTrigger.setAttribute("aria-expanded", "false");

        closeAllSubmenus();
      }
    });

    /* Close navigation with Escape key */
    document.addEventListener("keydown", function (event) {
      if (event.key !== "Escape") return;

      navigationMenu.classList.remove("mobile-menu-open");
      menuTrigger.classList.remove("is-active");
      menuTrigger.setAttribute("aria-expanded", "false");

      closeAllSubmenus();
      menuTrigger.focus();
    });

    /* Header appearance after scrolling */
    function updateHeaderOnScroll() {
      header.classList.toggle(
        "is-scrolled",
        window.scrollY > 40
      );
    }

    window.addEventListener("scroll", updateHeaderOnScroll, {
      passive: true
    });

    updateHeaderOnScroll();

    /* Reset mobile navigation when switching to desktop */
    window.addEventListener("resize", function () {
      if (window.innerWidth > 991) {
        navigationMenu.classList.remove("mobile-menu-open");
        menuTrigger.classList.remove("is-active");
        menuTrigger.setAttribute("aria-expanded", "false");

        closeAllSubmenus();
      }
    });
  });
</script>
<!-- =========================================================
     ZFI PROFESSIONAL RESPONSIVE HEADER END
========================================================== -->
