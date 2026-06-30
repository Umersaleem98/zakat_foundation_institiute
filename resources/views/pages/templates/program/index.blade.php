@include('layouts.templates.head')

<style>
    body {
        overflow-x: hidden;
        font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    }

    /* =========================
   TYPOGRAPHY SYSTEM
========================= */
    h1,
    h2,
    h3,
    h4,
    h5 {
        font-weight: 700;
    }

    p {
        font-size: 16px;
        line-height: 1.8;
        color: #6c757d;
    }

    /* =========================
   INTRO SECTION
========================= */
    .section-padding {
        padding: 90px 0;
    }

    .badge-custom {
        background: #81B294;
        color: #000;
        font-weight: 600;
        font-size: 13px;
        padding: 8px 18px;
    }

    /* =========================
   CARDS
========================= */
    .program-card {
        border: 0;
        border-radius: 22px;
        overflow: hidden;
        transition: all 0.35s ease;
        background: #fff;
        height: 100%;
    }

    .program-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
    }

    .program-img {
        height: 260px;
        object-fit: cover;
        transition: 0.4s ease;
    }

    .program-card:hover .program-img {
        transform: scale(1.05);
    }

    /* =========================
   BUTTONS
========================= */
    .btn-primary-custom {
        background: #00608C;
        color: #fff;
        border-radius: 50px;
        padding: 10px 22px;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-outline-custom {
        border: 1px solid #00608C;
        color: #00608C;
        border-radius: 50px;
        padding: 10px 22px;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-primary-custom:hover {
        background: #005070;
        color: #fff;
    }

    /* =========================
   CTA
========================= */
    .cta-section {
        background: linear-gradient(135deg, #00608C, #0A7AAE);
        padding: 100px 0;
        color: #fff;
    }

    .cta-section p {
        color: rgba(255, 255, 255, 0.85);
        font-size: 18px;
        max-width: 750px;
        margin: 0 auto;
    }
</style>

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        <!-- =========================
    HERO
========================= -->
        <section class="position-relative d-flex align-items-center justify-content-center text-center text-white"
            style="background: url('{{ asset('templates/img/banners/about us.jpeg') }}') center/cover no-repeat; height: 300px;">
        </section>

        @include('layouts.templates.alerts')
        <!-- =========================
    INTRO SECTION
========================= -->
        <section class="section-padding bg-white">
            <div class="container text-center">

                <span class="badge badge-custom mb-4">
                    Academic Excellence
                </span>

                <h2 class="mb-4" style="color:#00608C;">
                    Preparing Humanitarian Leaders For The Future
                </h2>

                <p class="mx-auto" style="max-width: 900px;">
                    Zakat Foundation Institute is training the next generation of humanitarian and philanthropic leaders
                    and innovators to take on the toughest aid and development challenges in the 21st century. It
                    creates a graduate-level experience led by researchers, practitioners, and scholars, ensuring a
                    balance between theory and practice. The institute also serves as a global center for thought
                    leadership in humanitarian development.
                </p>

            </div>
        </section>

        <!-- =========================
    PROGRAMS
========================= -->
        <section class="section-padding" style="background:#f8fbfd;">
            <div class="container">

                <div class="text-center mb-5">
                    <span class="badge badge-custom mb-3">Explore Programs</span>
                    <h2 style="color:#00608C;">Our Academic Programs</h2>
                </div>

                <div class="row g-4">

                    <!-- CARD 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="program-card shadow-sm">

                            <img src="{{ asset('templates/img/programs/Graduate Certificate Humanitarian Leadeship.webp') }}"
                                class="img-fluid w-100 program-img" alt="Certificate">

                            <div class="p-4 d-flex flex-column">

                                <span class="badge badge-custom align-self-start mb-3">
                                    Certificate Program
                                </span>

                                <h4 style="color:#00608C;" class="mb-3">
                                    Graduate Certificate in Humanitarian Leadership
                                </h4>

                                <div class="mt-auto d-flex gap-2 flex-wrap">

                                    <a href="{{ route('graducate.application') }}" class="btn btn-primary-custom">
                                        Apply Now
                                    </a>

                                    <a href="#" class="btn btn-outline-custom">
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="program-card shadow-sm">

                            <img src="{{ asset('templates/img/programs/Master of Arts in Humanitarian Leadeship.webp') }}"
                                class="img-fluid w-100 program-img" alt="Master">

                            <div class="p-4 d-flex flex-column">

                                <span class="badge badge-custom align-self-start mb-3">
                                    Master Program
                                </span>

                                <h4 style="color:#00608C;" class="mb-3">
                                    Master of Arts in Humanitarian Leadership
                                </h4>

                                <div class="mt-auto d-flex gap-2 flex-wrap">

                                    <a href="{{ route('ma.application') }}" class="btn btn-primary-custom">
                                        Apply Now
                                    </a>

                                    <a href="#" class="btn btn-outline-custom">
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="program-card shadow-sm">

                            <img src="{{ asset('templates/img/programs/Doctorate.webp') }}"
                                class="img-fluid w-100 program-img" alt="Doctorate">

                            <div class="p-4 d-flex flex-column">

                                <span class="badge badge-custom align-self-start mb-3">
                                    Doctorate Program
                                </span>

                                <h4 style="color:#00608C;" class="mb-3">
                                    Doctorate in Humanitarian Leadership
                                </h4>

                                <div class="mt-auto d-flex gap-2 flex-wrap">

                                    <a href="{{ route('dhl.application') }}" class="btn btn-primary-custom">
                                        Apply Now
                                    </a>

                                    <a href="#" class="btn btn-outline-custom">
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- =========================
    CTA
========================= -->
        <section class="cta-section text-center">

            <div class="container">

                <h2 class="mb-4">
                    Start Your Humanitarian Leadership Journey
                </h2>

                <p class="mb-5">
                    Become part of a transformative educational experience focused on ethical leadership, humanitarian
                    excellence, and global impact.
                </p>

                <a href="#" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                    Apply Today
                </a>

            </div>

        </section>

    </main>

    @include('layouts.templates.footer')
    @include('layouts.templates.script')

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800
        });
    </script>

</body>
