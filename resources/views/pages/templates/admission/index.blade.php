@include('layouts.templates.head')

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        <!-- PAGE HEADER BANNER -->
        <section class="position-relative d-flex align-items-center justify-content-center text-center text-white overflow-hidden"
            style="
                background: linear-gradient(rgba(0,96,140,0.75), rgba(0,96,140,0.75)),
                url('{{ asset('templates/img/banners/about us.jpeg') }}') center center/cover no-repeat;
                height: 320px;
            ">

            <div class="container position-relative z-2">

                <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">
                    About ZFI
                </h1>

                <p class="lead animate__animated animate__fadeInUp">
                    Empowering Future Leaders in Philanthropy & Social Impact
                </p>

            </div>

        </section>



        <!-- ABOUT SECTION -->
        <section class="py-5">

            <div class="container">

                <div class="row align-items-center g-5">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-6"
                        data-aos="fade-right"
                        data-aos-duration="1200">

                        <span class="badge rounded-pill px-4 py-2 mb-3"
                            style="background-color:#81B294; color:#000;">
                            Our Mission
                        </span>

                        <h2 class="fw-bold mb-4"
                            style="color:#00608C;">

                            Shaping The Future of Giving

                        </h2>

                        <p class="text-muted fs-5 mb-4">

                            Zakat Foundation Institute (ZFI) is a pioneering educational institution dedicated to advancing the field of philanthropy and preparing students for impactful careers in social responsibility.

                        </p>

                        <p class="text-muted mb-4">

                            As a school rooted in the principles of social good and community service, ZFI is uniquely designed to provide an academic experience that combines rigorous studies in philanthropy, nonprofit management, and ethical financial stewardship.

                        </p>

                        <p class="text-muted">

                            Our programs are crafted to educate and inspire individuals who are passionate about creating positive change through strategic giving, resource mobilization, and impactful community engagement.

                        </p>

                    </div>



                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-6"
                        data-aos="fade-left"
                        data-aos-duration="1200">

                        <div class="p-5 rounded-5 shadow-lg border-0 h-100"
                            style="
                                background: linear-gradient(135deg, #00608C 0%, #0A7AAE 100%);
                            ">

                            <span class="badge rounded-pill px-4 py-2 mb-3"
                                style="background-color:#81B294; color:#000;">
                                Educational Excellence
                            </span>

                            <h3 class="fw-bold text-white mb-4">

                                Our All Encompassing Educational Approach

                            </h3>

                            <p class="text-white mb-0 fs-5">

                                At Zakat Foundation Institute (ZFI), we believe that a comprehensive understanding of philanthropy requires a blend of historical context, theoretical knowledge, and practical application.

                                Our unique educational framework is designed to cultivate well-rounded leaders in the field of philanthropy and nonprofit management.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        <!-- FEATURE CARDS -->
        <section class="py-5"
            style="background-color:#f8fbfd;">

            <div class="container">

                <div class="text-center mb-5"
                    data-aos="fade-up">

                    <span class="badge rounded-pill px-4 py-2 mb-3"
                        style="background-color:#81B294; color:#000;">

                        Core Learning Areas

                    </span>

                    <h2 class="fw-bold"
                        style="color:#00608C;">

                        Learning & Impact Areas

                    </h2>

                </div>



                <div class="row g-4">

                    <!-- CARD 1 -->
                    <div class="col-md-6 col-lg-3"
                        data-aos="zoom-in"
                        data-aos-delay="100">

                        <div class="card border-0 shadow-lg rounded-5 h-100 p-4 bg-white">

                            <div class="mb-4">

                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                    style="
                                        width:70px;
                                        height:70px;
                                        background-color:#00608C;
                                    ">

                                    <i class="bi bi-book text-white fs-3"></i>

                                </div>

                            </div>

                            <h5 class="fw-bold mb-3"
                                style="color:#00608C;">

                                Learning the History and Theory of Philanthropy

                            </h5>

                            <p class="text-muted mb-0">

                                Gain a deep understanding of the roots, evolution, and guiding principles of philanthropy.

                            </p>

                        </div>

                    </div>



                    <!-- CARD 2 -->
                    <div class="col-md-6 col-lg-3"
                        data-aos="zoom-in"
                        data-aos-delay="200">

                        <div class="card border-0 shadow-lg rounded-5 h-100 p-4 bg-white">

                            <div class="mb-4">

                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                    style="
                                        width:70px;
                                        height:70px;
                                        background-color:#81B294;
                                    ">

                                    <i class="bi bi-lightbulb text-dark fs-3"></i>

                                </div>

                            </div>

                            <h5 class="fw-bold mb-3"
                                style="color:#00608C;">

                                Practical Application through Experiential Learning

                            </h5>

                            <p class="text-muted mb-0">

                                Engage in hands-on projects and real-world case studies that connect theory with practice.

                            </p>

                        </div>

                    </div>



                    <!-- CARD 3 -->
                    <div class="col-md-6 col-lg-3"
                        data-aos="zoom-in"
                        data-aos-delay="300">

                        <div class="card border-0 shadow-lg rounded-5 h-100 p-4 bg-white">

                            <div class="mb-4">

                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                    style="
                                        width:70px;
                                        height:70px;
                                        background-color:#00608C;
                                    ">

                                    <i class="bi bi-globe text-white fs-3"></i>

                                </div>

                            </div>

                            <h5 class="fw-bold mb-3"
                                style="color:#00608C;">

                                Focus on Muslim Philanthropy

                            </h5>

                            <p class="text-muted mb-0">

                                Explore the rich traditions of Islamic giving including Zakat, Sadaqah, and Waqf.

                            </p>

                        </div>

                    </div>



                    <!-- CARD 4 -->
                    <div class="col-md-6 col-lg-3"
                        data-aos="zoom-in"
                        data-aos-delay="400">

                        <div class="card border-0 shadow-lg rounded-5 h-100 p-4 bg-white">

                            <div class="mb-4">

                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                    style="
                                        width:70px;
                                        height:70px;
                                        background-color:#81B294;
                                    ">

                                    <i class="bi bi-people text-dark fs-3"></i>

                                </div>

                            </div>

                            <h5 class="fw-bold mb-3"
                                style="color:#00608C;">

                                Opportunities for Engagement and Impact

                            </h5>

                            <p class="text-muted mb-0">

                                Collaborate with organizations and apply learning to real humanitarian challenges.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        <!-- CAREER PATHWAYS SECTION -->
        <section class="py-5">

            <div class="container">

                <div class="row align-items-center g-5">

                    <!-- LEFT IMAGE -->
                    <div class="col-lg-6"
                        data-aos="fade-right">

                        <img src="{{ asset('templates/img/about/career.jpg') }}"
                            class="img-fluid rounded-5 shadow-lg w-100"
                            alt="Career Pathways"

                            onerror="this.onerror=null;this.src='{{ asset('templates/assets/img/profiles/dummy.png') }}';">

                    </div>



                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-6"
                        data-aos="fade-left">

                        <span class="badge rounded-pill px-4 py-2 mb-3"
                            style="background-color:#81B294; color:#000;">

                            Career Opportunities

                        </span>

                        <h2 class="fw-bold mb-4"
                            style="color:#00608C;">

                            Discover Diverse Career Pathways!

                        </h2>

                        <p class="text-muted fs-5">

                            At ZFI, we prepare our students to become leaders in philanthropy and social enterprise, equipping them with the skills needed to drive ethical financial management and effective charitable initiatives.

                        </p>

                        <p class="text-muted">

                            Through our degree programs, students delve deeply into the study of philanthropy, understanding the complexities of financial aid, community support structures, and the socio-economic dynamics of giving.

                        </p>

                        <p class="text-muted">

                            With access to financial aid and a curriculum tailored to foster real-world impact, our graduates leave ready to contribute in nonprofit organizations, foundations, social impact initiatives, and community development projects.

                        </p>

                    </div>

                </div>

            </div>

        </section>



        <!-- PROGRAM SECTION -->
        <section class="py-5"
            style="background-color:#f8fbfd;">

            <div class="container">

                <div class="row align-items-center g-5">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-6"
                        data-aos="fade-right">

                        <span class="badge rounded-pill px-4 py-2 mb-3"
                            style="background-color:#81B294; color:#000;">

                            Programs For Everyone

                        </span>

                        <h2 class="fw-bold mb-4"
                            style="color:#00608C;">

                            THE PROGRAM FOR EVERYONE!

                        </h2>

                        <p class="text-muted fs-5">

                            At ZFI, we recognize that each student’s journey is unique. Whether you’re a newcomer eager to learn the ropes or a veteran seeking to enhance your impact, we have a program that’s right for you.

                        </p>

                        <p class="text-muted">

                            Our flexible curriculum, supportive faculty, and collaborative environment ensure that all students are empowered to achieve their goals and make a lasting difference in their communities.

                        </p>

                    </div>



                    <!-- RIGHT IMAGE -->
                    <div class="col-lg-6"
                        data-aos="fade-left">

                        <img src="{{ asset('templates/img/about/program.jpg') }}"
                            class="img-fluid rounded-5 shadow-lg w-100"
                            alt="Programs"

                            onerror="this.onerror=null;this.src='{{ asset('templates/assets/img/profiles/dummy.png') }}';">

                    </div>

                </div>

            </div>

        </section>

        <!-- PROGRAM TIMELINE SECTION -->
<section class="py-5 overflow-hidden"
    style="
        background: linear-gradient(180deg, #f8fbfd 0%, #ffffff 100%);
    ">

    <div class="container">

        <!-- HEADING -->
        <div class="text-center mb-5"
            data-aos="fade-up">

            <span class="badge rounded-pill px-4 py-2 mb-3"
                style="background-color:#81B294; color:#000;">

                Academic Journey

            </span>

            <h2 class="fw-bold mb-3"
                style="color:#00608C;">

                Our Program Timeline

            </h2>

            <p class="text-muted fs-5">

                Explore the structured academic journey designed to develop future humanitarian and philanthropic leaders.

            </p>

        </div>



        <!-- TIMELINE -->
        <div class="position-relative">

            <!-- ROW 1 -->
            <div class="row align-items-center mb-5">

                <!-- LEFT -->
                <div class="col-lg-5"
                    data-aos="fade-right">

                    <div class="card border-0 shadow-lg rounded-5 p-4 h-100">

                        <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                            style="background-color:#00608C;">

                            <span class="text-white fw-semibold">
                                Fall 2025
                            </span>

                        </span>

                        <h4 class="fw-bold mb-3"
                            style="color:#00608C;">

                            Realizing the Localization Agenda

                        </h4>

                        <p class="text-muted mb-0">

                            Humanitarian Leadership Writing I (3 Cr)

                        </p>

                    </div>

                </div>

                <!-- CENTER DOT -->
                <div class="col-lg-2 text-center d-none d-lg-block">

                    <div class="mx-auto rounded-circle shadow"
                        style="
                            width:22px;
                            height:22px;
                            background-color:#81B294;
                            border:5px solid #00608C;
                        ">
                    </div>

                </div>

                <!-- EMPTY -->
                <div class="col-lg-5"></div>

            </div>



            <!-- ROW 2 -->
            <div class="row align-items-center mb-5">

                <div class="col-lg-5"></div>

                <div class="col-lg-2 text-center d-none d-lg-block">

                    <div class="mx-auto rounded-circle shadow"
                        style="
                            width:22px;
                            height:22px;
                            background-color:#81B294;
                            border:5px solid #00608C;
                        ">
                    </div>

                </div>

                <div class="col-lg-5"
                    data-aos="fade-left">

                    <div class="card border-0 shadow-lg rounded-5 p-4 h-100">

                        <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                            style="background-color:#00608C;">

                            <span class="text-white fw-semibold">
                                Spring 2026
                            </span>

                        </span>

                        <h4 class="fw-bold mb-3"
                            style="color:#00608C;">

                            Understanding the Global Institutions

                        </h4>

                        <p class="text-muted mb-0">

                            Humanitarian Leadership Writing II (3 Cr)

                        </p>

                    </div>

                </div>

            </div>



            <!-- ROW 3 -->
            <div class="row align-items-center mb-5">

                <div class="col-lg-5"
                    data-aos="fade-right">

                    <div class="card border-0 shadow-lg rounded-5 p-4 h-100">

                        <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                            style="background-color:#00608C;">

                            <span class="text-white fw-semibold">
                                Summer 2026
                            </span>

                        </span>

                        <h4 class="fw-bold mb-3"
                            style="color:#00608C;">

                            Nonprofit and Voluntary Sector

                        </h4>

                        <p class="text-muted mb-0">

                            Ethics and Values (3 Cr)

                        </p>

                    </div>

                </div>

                <div class="col-lg-2 text-center d-none d-lg-block">

                    <div class="mx-auto rounded-circle shadow"
                        style="
                            width:22px;
                            height:22px;
                            background-color:#81B294;
                            border:5px solid #00608C;
                        ">
                    </div>

                </div>

                <div class="col-lg-5"></div>

            </div>



            <!-- ROW 4 -->
            <div class="row align-items-center mb-5">

                <div class="col-lg-5"></div>

                <div class="col-lg-2 text-center d-none d-lg-block">

                    <div class="mx-auto rounded-circle shadow"
                        style="
                            width:22px;
                            height:22px;
                            background-color:#81B294;
                            border:5px solid #00608C;
                        ">
                    </div>

                </div>

                <div class="col-lg-5"
                    data-aos="fade-left">

                    <div class="card border-0 shadow-lg rounded-5 p-4 h-100">

                        <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                            style="background-color:#00608C;">

                            <span class="text-white fw-semibold">
                                Fall 2026
                            </span>

                        </span>

                        <h4 class="fw-bold mb-3"
                            style="color:#00608C;">

                            Muslim Humanitarianism

                        </h4>

                        <p class="text-muted mb-0">

                            Muslim Philanthropy (3 Cr)

                        </p>

                    </div>

                </div>

            </div>



            <!-- ROW 5 -->
            <div class="row align-items-center mb-5">

                <div class="col-lg-5"
                    data-aos="fade-right">

                    <div class="card border-0 shadow-lg rounded-5 p-4 h-100">

                        <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                            style="background-color:#00608C;">

                            <span class="text-white fw-semibold">
                                Spring 2027
                            </span>

                        </span>

                        <h4 class="fw-bold mb-3"
                            style="color:#00608C;">

                            Fundraising Principles

                        </h4>

                        <p class="text-muted mb-0">

                            Capstone

                        </p>

                    </div>

                </div>

                <div class="col-lg-2 text-center d-none d-lg-block">

                    <div class="mx-auto rounded-circle shadow"
                        style="
                            width:22px;
                            height:22px;
                            background-color:#81B294;
                            border:5px solid #00608C;
                        ">
                    </div>

                </div>

                <div class="col-lg-5"></div>

            </div>



            <!-- ROW 6 -->
            <div class="row align-items-center">

                <div class="col-lg-5"></div>

                <div class="col-lg-2 text-center d-none d-lg-block">

                    <div class="mx-auto rounded-circle shadow"
                        style="
                            width:22px;
                            height:22px;
                            background-color:#81B294;
                            border:5px solid #00608C;
                        ">
                    </div>

                </div>

                <div class="col-lg-5"
                    data-aos="fade-left">

                    <div class="card border-0 shadow-lg rounded-5 p-4 h-100">

                        <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start"
                            style="background-color:#00608C;">

                            <span class="text-white fw-semibold">
                                Summer 2027
                            </span>

                        </span>

                        <h4 class="fw-bold mb-3"
                            style="color:#00608C;">

                            Leadership Portfolio

                        </h4>

                        <p class="text-muted mb-0">

                            6 Credits

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

    </main>



    @include('layouts.templates.footer')
    @include('layouts.templates.script')



    <!-- AOS -->
    <link rel="stylesheet"
        href="https://unpkg.com/aos@2.3.4/dist/aos.css">

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        AOS.init({
            once: true,
            duration: 1000
        });
    </script>



    <!-- ANIMATE CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

</body>
