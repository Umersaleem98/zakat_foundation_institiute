@include('layouts.templates.head')

<body class="about-page">

@include('layouts.templates.header')


<main class="main">

    <!-- =========================
            Page Header
    ========================== -->
    <section class="position-relative d-flex align-items-center justify-content-center text-center text-white"
        style="
            background: url('{{ asset('templates/img/banners/about us.jpeg') }}') center center/cover no-repeat;
            height: 300px;
        ">


    </section>



    <!-- =========================
            About Section
    ========================== -->
    <section class="py-5 bg-white">

        <div class="container py-lg-5">

            <div class="row align-items-center g-5">

                <!-- Left Image -->
                <div class="col-lg-6" data-aos="fade-right">

                    <img src="{{ asset('templates/img/banners/Banner.jpeg') }}"
                         class="img-fluid rounded-4 shadow-lg w-100"
                         alt="About Image">

                </div>



                <!-- Right Content -->
                <div class="col-lg-6" data-aos="fade-left">

                    <span class="badge rounded-pill px-4 py-2 mb-3"
                          style="background:#e8f3f8;color:#00608C;">
                        About ZFI
                    </span>

                    <h2 class="fw-bold display-6 mb-4">
                        About Zakat Foundation Institute
                    </h2>

                    <!-- Short Content -->
                    <div id="shortContent">

                        <p class="text-muted lh-lg mb-4">
                            We are dedicated to transforming the landscape of social good sectors
                            through specialized education and empowerment. As an independent
                            professional graduate program, ZFI was founded by the Zakat Foundation
                            of America in 2020, providing a unique and hands-on training experience
                            for those serving the Muslim charitable sector.
                        </p>

                        <p class="text-muted lh-lg mb-4">
                            Our aim is to offer advanced degrees in humanitarian and development
                            studies, empowering charitable work leaders with specialized knowledge
                            and professional skills through world-class education and training.
                        </p>

                    </div>


                    <!-- Hidden Content -->
                    <div id="moreContent" style="display:none;">

                        <p class="text-muted lh-lg mb-4">
                            ZFI is accredited by the Indiana Board for Proprietary Education,
                            ensuring excellence in specialized educational programs. In partnership
                            with the Indiana University Lilly Family School of Philanthropy,
                            students gain access to cutting-edge coursework dedicated to the study
                            and teaching of philanthropy.
                        </p>

                        <p class="text-muted lh-lg mb-4">
                            We proudly award fully funded graduate fellowships annually to
                            professionals who have demonstrated dedication to the Muslim charitable
                            sector. Successful fellows also receive opportunities to continue into
                            the flagship MS in Philanthropic Studies program.
                        </p>

                        <p class="text-muted lh-lg mb-4">
                            Since welcoming our first cohort in Fall 2020, ZFI has built a global
                            learning community through online education, seminars, and internships,
                            bringing together fellows from across the world.
                        </p>

                    </div>


                    <!-- Buttons -->
                    <div class="mt-4">

                        <button class="btn btn-primary px-4 py-2 rounded-pill"
                                id="readMoreBtn"
                                onclick="showMore()">

                            Read More

                        </button>

                        <button class="btn btn-outline-primary px-4 py-2 rounded-pill d-none"
                                id="readLessBtn"
                                onclick="showLess()">

                            Read Less

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- =========================
            Mission Vision
    ========================== -->
    <section class="py-5">

        <div class="container">

            <div class="row g-4">

                <!-- Mission -->
                <div class="col-lg-6" data-aos="fade-up">

                    <div class="bg-white shadow rounded-4 p-5 h-100 border-top border-4 border-primary">

                        <div class="d-flex align-items-center mb-4">

                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width:70px;height:70px;">

                                <i class="bi bi-bullseye text-primary fs-3"></i>

                            </div>

                            <h3 class="fw-bold mb-0">
                                Our Mission
                            </h3>

                        </div>

                        <p class="text-muted lh-lg mb-0">
                            Our mission is to provide solution-oriented education
                            that empowers leaders in the humanitarian and social
                            good sectors with specialized knowledge and professional skills.
                        </p>

                    </div>

                </div>



                <!-- Vision -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">

                    <div class="bg-white shadow rounded-4 p-5 h-100 border-top border-4 border-warning">

                        <div class="d-flex align-items-center mb-4">

                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width:70px;height:70px;">

                                <i class="bi bi-eye text-warning fs-3"></i>

                            </div>

                            <h3 class="fw-bold mb-0">
                                Our Vision
                            </h3>

                        </div>

                        <p class="text-muted lh-lg mb-0">
                            We envision building a globally connected and socially
                            responsible community that inspires compassion,
                            innovation, and sustainable humanitarian impact.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- =========================
            Stats Section
    ========================== -->
    <section class="py-5">

        <div class="container">

            <div class="row text-center g-4">

                <div class="col-lg-3 col-md-6" data-aos="zoom-in">

                    <div class="bg-white rounded-4 shadow-sm p-5 h-100">

                        <h2 class="fw-bold text-primary mb-2">
                            20+
                        </h2>

                        <p class="text-muted mb-0">
                            Countries
                        </p>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">

                    <div class="bg-white rounded-4 shadow-sm p-5 h-100">

                        <h2 class="fw-bold text-primary mb-2">
                            100%
                        </h2>

                        <p class="text-muted mb-0">
                            Funded Fellowships
                        </p>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">

                    <div class="bg-white rounded-4 shadow-sm p-5 h-100">

                        <h2 class="fw-bold text-primary mb-2">
                            2020
                        </h2>

                        <p class="text-muted mb-0">
                            Established
                        </p>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">

                    <div class="bg-white rounded-4 shadow-sm p-5 h-100">

                        <h2 class="fw-bold text-primary mb-2">
                            Global
                        </h2>

                        <p class="text-muted mb-0">
                            Learning Community
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


@include('layouts.templates.footer')
@include('layouts.templates.script')


<!-- =========================
        Read More Script
========================== -->
<script>
    function showMore() {

        document.getElementById("moreContent").style.display = "block";

        document.getElementById("readMoreBtn").classList.add("d-none");

        document.getElementById("readLessBtn").classList.remove("d-none");
    }

    function showLess() {

        document.getElementById("moreContent").style.display = "none";

        document.getElementById("readMoreBtn").classList.remove("d-none");

        document.getElementById("readLessBtn").classList.add("d-none");
    }
</script>

</body>