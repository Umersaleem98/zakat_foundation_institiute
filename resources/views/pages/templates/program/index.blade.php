@include('layouts.templates.head')



<body class="index-page overflow-x-hidden">

    @include('layouts.templates.header')



    <main class="main">

        <!-- =========================
            HERO BANNER
        ========================== -->
        <section class="position-relative d-flex align-items-center justify-content-center text-center text-white overflow-hidden"
            style="
                background:
                linear-gradient(rgba(0,96,140,0.80), rgba(0,96,140,0.80)),
                url('{{ asset('templates/img/banners/about us.jpeg') }}') center center/cover no-repeat;
                min-height: 380px;
            ">

            <div class="container position-relative z-2">

                <span class="badge rounded-pill px-4 py-2 mb-4 fw-semibold"
                    style="background-color:#FAAF19; color:#000;">

                    ZFI Academic Programs

                </span>

                <h1 class="fw-bold display-4 display-lg-2 mb-4 animate__animated animate__fadeInDown">

                    Programs

                </h1>

                <p class="lead mx-auto animate__animated animate__fadeInUp"
                    style="max-width:850px;">

                    Empowering future humanitarian leaders through academic excellence, ethical leadership, and global impact.

                </p>

            </div>

        </section>



        <!-- =========================
            INTRO SECTION
        ========================== -->
        <section class="py-5"
            style="
                padding-top:100px;
                padding-bottom:100px;
                background-color:#ffffff;
            ">

            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-lg-10 text-center"
                        data-aos="fade-up">

                        <span class="badge rounded-pill px-4 py-2 mb-4"
                            style="background-color:#FAAF19;color:#000;">

                            Academic Excellence

                        </span>

                        <h2 class="fw-bold mb-4"
                            style="color:#00608C;">

                            Preparing Humanitarian Leaders For The Future

                        </h2>

                        <p class="text-muted fs-5 lh-lg">

                            Zakat Foundation Institute is training the next generation of humanitarian and philanthropic leaders and innovators to take on the toughest aid and development challenges in the 21st century.

                            It does so by creating a graduate education experience for professional students that is led by applied researchers, seasoned practitioners, and accomplished scholars, thereby ensuring a balance between academic rigor and practical application.

                            Zakat Foundation Institute also serves as a center for thought leadership and public education on issues related to aid and development in and around Muslim societies.

                        </p>

                    </div>

                </div>

            </div>

        </section>



        <!-- =========================
            PROGRAM CARDS
        ========================== -->
        <section class="py-5"
            style="
                background-color:#f8fbfd;
                padding-top:100px;
                padding-bottom:100px;
            ">

            <div class="container">

                <!-- HEADING -->
                <div class="text-center mb-5"
                    data-aos="fade-up">

                    <span class="badge rounded-pill px-4 py-2 mb-3"
                        style="background-color:#FAAF19;color:#000;">

                        Explore Programs

                    </span>

                    <h2 class="fw-bold"
                        style="color:#00608C;">

                        Our Academic Programs

                    </h2>

                </div>



                <div class="row g-4">

                    <!-- ================= CARD 1 ================= -->
                    <div class="col-lg-4 col-md-6"
                        data-aos="zoom-in"
                        data-aos-delay="100">

                        <div class="card border-0 shadow-lg rounded-5 overflow-hidden h-100 bg-white"
                            style="
                                transition:all 0.4s ease;
                            "
                            onmouseover="this.style.transform='translateY(-10px)'"
                            onmouseout="this.style.transform='translateY(0px)'">

                            <!-- IMAGE -->
                            <div class="overflow-hidden position-relative">

                                <img loading="lazy"
                                    src="{{ asset('templates/img/programs/Graduate Certificate Humanitarian Leadeship.webp') }}"
                                    class="img-fluid w-100"
                                    style="
                                        height:280px;
                                        object-fit:cover;
                                        transition:0.5s ease;
                                    "
                                    alt="Graduate Certificate"

                                    onerror="this.onerror=null;this.src='{{ asset('templates/assets/img/profiles/dummy.png') }}';">

                                <!-- OVERLAY -->
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                    style="
                                        background:linear-gradient(rgba(0,96,140,0.2), rgba(0,96,140,0.7));
                                    ">
                                </div>

                            </div>



                            <!-- BODY -->
                            <div class="card-body p-5 d-flex flex-column">

                                <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                                    style="
                                        background-color:#FAAF19;
                                        color:#000;
                                    ">

                                    Certificate Program

                                </span>

                                <h3 class="fw-bold mb-3"
                                    style="color:#00608C;">

                                    Graduate Certificate In Humanitarian Leadership

                                </h3>




                                <!-- BUTTONS -->
                                <div class="mt-auto d-flex gap-3 flex-wrap">

                                    <a href="#"
                                        class="btn rounded-pill px-4 py-2 fw-semibold"
                                        style="
                                            background-color:#00608C;
                                            color:#fff;
                                        ">

                                        Apply Now

                                    </a>

                                    <a href="#"
                                        class="btn rounded-pill px-4 py-2 fw-semibold border"
                                        style="
                                            border-color:#00608C;
                                            color:#00608C;
                                        ">

                                        Learn More

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- ================= CARD 2 ================= -->
                    <div class="col-lg-4 col-md-6"
                        data-aos="zoom-in"
                        data-aos-delay="200">

                        <div class="card border-0 shadow-lg rounded-5 overflow-hidden h-100 bg-white"
                            style="
                                transition:all 0.4s ease;
                            "
                            onmouseover="this.style.transform='translateY(-10px)'"
                            onmouseout="this.style.transform='translateY(0px)'">

                            <!-- IMAGE -->
                            <div class="overflow-hidden position-relative">

                                <img loading="lazy"
                                    src="{{ asset('templates/img/programs/Master of Arts in Humanitarian Leadeship.webp') }}"
                                    class="img-fluid w-100"
                                    style="
                                        height:280px;
                                        object-fit:cover;
                                    "
                                    alt="Master Program"

                                    onerror="this.onerror=null;this.src='{{ asset('templates/assets/img/profiles/dummy.png') }}';">

                                <!-- OVERLAY -->
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                    style="
                                        background:linear-gradient(rgba(0,96,140,0.2), rgba(0,96,140,0.7));
                                    ">
                                </div>

                            </div>



                            <!-- BODY -->
                            <div class="card-body p-5 d-flex flex-column">

                                <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                                    style="
                                        background-color:#FAAF19;
                                        color:#000;
                                    ">

                                    Master Program

                                </span>

                                <h3 class="fw-bold mb-3"
                                    style="color:#00608C;">

                                    Master of Arts in Humanitarian Leadership

                                </h3>

                               


                                <!-- BUTTONS -->
                                <div class="mt-auto d-flex gap-3 flex-wrap">

                                    <a href="#"
                                        class="btn rounded-pill px-4 py-2 fw-semibold"
                                        style="
                                            background-color:#00608C;
                                            color:#fff;
                                        ">

                                        Apply Now

                                    </a>

                                    <a href="#"
                                        class="btn rounded-pill px-4 py-2 fw-semibold border"
                                        style="
                                            border-color:#00608C;
                                            color:#00608C;
                                        ">

                                        Learn More

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- ================= CARD 3 ================= -->
                    <div class="col-lg-4 col-md-6"
                        data-aos="zoom-in"
                        data-aos-delay="300">

                        <div class="card border-0 shadow-lg rounded-5 overflow-hidden h-100 bg-white"
                            style="
                                transition:all 0.4s ease;
                            "
                            onmouseover="this.style.transform='translateY(-10px)'"
                            onmouseout="this.style.transform='translateY(0px)'">

                            <!-- IMAGE -->
                            <div class="overflow-hidden position-relative">

                                <img loading="lazy"
                                    src="{{ asset('templates/img/programs/Doctorate.webp')}}"
                                    class="img-fluid w-100"
                                    style="
                                        height:280px;
                                        object-fit:cover;
                                    "
                                    alt="Doctorate Program"

                                    onerror="this.onerror=null;this.src='{{ asset('templates/assets/img/profiles/dummy.png') }}';">

                                <!-- OVERLAY -->
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                    style="
                                        background:linear-gradient(rgba(0,96,140,0.2), rgba(0,96,140,0.7));
                                    ">
                                </div>

                            </div>



                            <!-- BODY -->
                            <div class="card-body p-5 d-flex flex-column">

                                <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                                    style="
                                        background-color:#FAAF19;
                                        color:#000;
                                    ">

                                    Doctorate Program

                                </span>

                                <h3 class="fw-bold mb-3"
                                    style="color:#00608C;">

                                    Doctorate in Humanitarian Leadership

                                </h3>

                                <!-- BUTTONS -->
                                <div class="mt-auto d-flex gap-3 flex-wrap">

                                    <a href="#"
                                        class="btn rounded-pill px-4 py-2 fw-semibold"
                                        style="
                                            background-color:#00608C;
                                            color:#fff;
                                        ">

                                        Apply Now

                                    </a>

                                    <a href="#"
                                        class="btn rounded-pill px-4 py-2 fw-semibold border"
                                        style="
                                            border-color:#00608C;
                                            color:#00608C;
                                        ">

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
            CTA SECTION
        ========================== -->
        <section class="py-5 text-center text-white"
            style="
                background: linear-gradient(135deg,#00608C 0%,#0A7AAE 100%);
                padding-top:100px;
                padding-bottom:100px;
            ">

            <div class="container">

                <h2 class="fw-bold mb-4"
                    data-aos="fade-up">

                    Start Your Humanitarian Leadership Journey

                </h2>

                <p class="fs-5 mb-5 mx-auto"
                    style="max-width:700px;"
                    data-aos="fade-up">

                    Become part of a transformative educational experience focused on ethical leadership, humanitarian excellence, and social impact.

                </p>

                <a href="#"
                    class="btn btn-lg rounded-pill px-5 py-3 fw-semibold shadow"
                    style="
                        background-color:#FAAF19;
                        color:#000;
                    "
                    data-aos="zoom-in">

                    Apply Today

                </a>

            </div>

        </section>

    </main>



    @include('layouts.templates.footer')
    @include('layouts.templates.script')



    <!-- AOS SCRIPT -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        AOS.init({
            once: true,
            duration: 800,
            offset: 80,
            easing: 'ease-in-out'
        });
    </script>

</body>