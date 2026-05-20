<style>
    /*** =========================
        Topbar
========================== ***/
    .topbar {
        background: #00608C;
        color: #fff;
        padding: 10px 0;
        font-size: 14px;
    }

    .topbar a {
        color: #fff;
        text-decoration: none;
        transition: .3s;
    }

    .topbar a:hover {
        color: #81B294;
    }


    /*** =========================
        Navbar
========================== ***/
    .navbar {
        padding: 0;
        background: #fff;
    }

    .navbar-brand img {
        max-height: 65px;
    }

    /* Navbar Nav */
    .navbar .navbar-nav {
        align-items: center;
        gap: 8px;
    }

    /* Nav Links */
    .navbar-light .navbar-nav .nav-link {
        position: relative;
        padding: 30px 14px;
        color: #222;
        font-size: 15px;
        font-weight: 600;
        text-transform: capitalize;
        transition: .3s;
    }

    /* Active & Hover */
    .navbar-light .navbar-nav .nav-link:hover,
    .navbar-light .navbar-nav .nav-link.active {
        color: #00608C;
    }

    /* Bottom Line Hover */
    .navbar-light .navbar-nav .nav-link::before {
        content: "";
        position: absolute;
        left: 14px;
        bottom: 20px;
        width: 0;
        height: 2px;
        background: #00608C;
        transition: .3s;
    }

    .navbar-light .navbar-nav .nav-link:hover::before,
    .navbar-light .navbar-nav .nav-link.active::before {
        width: calc(100% - 28px);
    }


    /*** Dropdown Icon ***/
    .navbar .dropdown-toggle::after {
        border: none;
        content: "\f107";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        vertical-align: middle;
        margin-left: 8px;
        font-size: 13px;
    }


    /*** Dropdown Menu ***/
    .navbar .dropdown-menu {
        border: 0;
        border-radius: 14px;
        padding: 12px;
        min-width: 240px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    }

    /* Dropdown Item */
    .navbar .dropdown-item {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 500;
        transition: .3s;
    }

    /* Dropdown Hover */
    .navbar .dropdown-item:hover {
        background: #00608C;
        color: #fff;
        padding-left: 20px;
    }


    /*** Desktop Dropdown Animation ***/
    @media (min-width: 992px) {

        .navbar .nav-item .dropdown-menu {
            display: block;
            opacity: 0;
            visibility: hidden;
            top: 120%;
            transition: .4s ease;
            margin-top: 0;
        }

        .navbar .nav-item:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            top: 100%;
        }
    }


    /*** Sticky Navbar ***/
    .navbar-light.sticky-top {
        top: 0;
        transition: .4s;
        z-index: 999;
    }


    /*** =========================
        Mobile Responsive
========================== ***/
    @media (max-width: 991.98px) {

        .navbar {
            padding: 10px 0;
        }

        .navbar-collapse {
            background: #fff;
            margin-top: 15px;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        .navbar-light .navbar-nav {
            gap: 0;
            align-items: flex-start;
        }

        .navbar-light .navbar-nav .nav-link {
            padding: 12px 0;
            margin: 0;
            width: 100%;
            border-bottom: 1px solid #f1f1f1;
        }

        .navbar-light .navbar-nav .nav-link::before {
            display: none;
        }

        .navbar .dropdown-menu {
            border: none;
            box-shadow: none;
            padding: 0 0 0 15px;
            margin-top: 5px;
        }

        .navbar .dropdown-item {
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .navbar-toggler {
            border: none;
            box-shadow: none !important;
        }
    }
</style>



<!-- =========================
        Topbar Start
========================== -->
<div class="container-fluid topbar px-0 d-none d-lg-block">

    <div class="row gx-0 align-items-center">

        <!-- Left -->
        <div class="col-lg-6 px-5 text-start">

            <small class="me-4">
                <i class="fa fa-envelope me-2"></i>
                info@example.com
            </small>

            <small>
                <i class="fa fa-phone-alt me-2"></i>
                +92 300 1234567
            </small>

        </div>

        <!-- Right -->
        <div class="col-lg-6 px-5 text-end">

            <a href="#" class="me-3">
                LMS
            </a>

            <span>|</span>

            <a href="#" class="ms-3">
                Library
            </a>

        </div>

    </div>

</div>
<!-- =========================
        Topbar End
========================== -->



<!-- =========================
        Navbar Start
========================== -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow sticky-top">

    <div class="container-fluid px-4 px-lg-5">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center">

            <img src="{{ asset('templates/img/logo/logo.png') }}" alt="Logo">

        </a>


        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- Navbar -->
        <div class="collapse navbar-collapse" id="navbarCollapse">

            <div class="navbar-nav ms-auto">

                <!-- Home -->
                <a href="{{ route('home') }}" class="nav-item nav-link active">
                    Home
                </a>


                <!-- About -->
                <div class="nav-item dropdown">

                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                        About
                    </a>

                    <div class="dropdown-menu">

                        <a href="{{ route('about.us') }}" class="dropdown-item">
                            About Us
                        </a>

                        <a href="{{ route('faculty') }}" class="dropdown-item">
                            Faculty
                        </a>

                        <a href="{{ route('management') }}" class="dropdown-item">
                            Management
                        </a>

                        <a href="#" class="dropdown-item">
                            Our Partners
                        </a>

                    </div>

                </div>

                 <a href="{{ route('admission') }}" class="nav-item nav-link">
                    Admission
                </a>


                <!-- Admission -->
                <div class="nav-item dropdown">

                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                        Progranms
                    </a>

                    <div class="dropdown-menu">

                        <a href="{{ route('programs') }}" class="dropdown-item">
                            Programs
                        </a>

                        <a href="{{ route('graducate.certificate') }}" class="dropdown-item">
                            Graduate Certificate
                        </a>

                        <a href="{{ route('master-of-arts') }}" class="dropdown-item">
                            Master of Arts
                        </a>

                        <a href="{{ route('Professional-Doctorate') }}" class="dropdown-item">
                            DDL Program
                        </a>

                        <a href="{{ route('fellowshp') }}" class="dropdown-item">
                            Fellowship
                        </a>

                    </div>

                </div>


                <!-- Research -->
                <a href="{{ route('research.and.publication') }}" class="nav-item nav-link">
                    Research & Publication
                </a>


                <!-- Training -->
                <div class="nav-item dropdown">

                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                        Training Programs
                    </a>

                    <div class="dropdown-menu">

                        <a href="{{ route('professional.developement') }}" class="dropdown-item">
                            Professional Development
                        </a>

                        <a href="{{ route('webinar.training') }}" class="dropdown-item">
                            Webinar Training
                        </a>

                    </div>

                </div>


                <!-- Alumni -->
                <a href="{{ route('alumni') }}" class="nav-item nav-link">
                    Alumni
                </a>

            </div>

        </div>

    </div>

</nav>
<!-- =========================
        Navbar End
========================== -->
