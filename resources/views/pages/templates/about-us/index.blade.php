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
            height: 300px;">
    </section>


    <!-- =========================
            About Us Section
    ========================== -->
    <section class="py-5 bg-light">
        <div class="container">

            <div class="row align-items-center g-5">

                <!-- Left Image -->
                <div class="col-md-4">
                    <div class="overflow-hidden rounded-4 shadow">
                        <img src="{{ asset('templates/img/about/about-zfi.jpg') }}"
                             alt="About Zakat Foundation Institute"
                             class="img-fluid w-100"
                             style="height: 100%; object-fit: cover;">
                    </div>
                </div>

                <!-- Right Content -->
                <div class="col-md-8">

                    <span class="badge bg-primary px-3 py-2 mb-3">
                        About Us
                    </span>

                    <h2 class="fw-bold mb-4">
                        About <span class="text-primary">Zakat Foundation Institute</span>
                    </h2>

                    <p class="text-muted">
                        We are dedicated to transforming the landscape of the social goods sector
                        through specialized education, prprofessional development, and leadership
                        empowerment. Established by the Zakat Foundation of America in 2020,
                        Zakat Foundation Institute (ZFI) provides an independent graduate
                        education experience designed specifically for professionals serving
                        the Muslim charitable sector.
                    </p>

                    <p class="text-muted">
                        Accredited by the Indiana Board for Proprietary Education, ZFI partners
                        with the Indiana University Lilly Family School of Philanthropy—the
                        world's first school dedicated exclusively to the study and teaching of
                        philanthropy. Together, we provide advanced academic programs and
                        specialized coursework that prepare leaders to create lasting impact in
                        humanitarian and development initiatives.
                    </p>

                    <p class="text-muted">
                        Through fully funded graduate fellowships sponsored by the Zakat
                        Foundation of America, outstanding professionals gain access to
                        world-class education, including opportunities to pursue the flagship
                        Master of Science in Philanthropic Studies at Indiana University.
                    </p>

                    <p class="text-muted mb-4">
                        Since welcoming our first cohort in 2020, ZFI has brought together
                        fellows from across the United States and around the world. With
                        primarily online instruction complemented by in-person seminars and
                        internships, we continue to equip leaders with the knowledge, skills,
                        and values needed to strengthen Muslim charitable organizations and
                        address today's global humanitarian challenges.
                    </p>

                    <a href="#" class="btn btn-success px-4 py-2 rounded-pill">
                        Learn More
                    </a>

                </div>

            </div>

        </div>
    </section>

</main>

@include('layouts.templates.footer')

</body>
