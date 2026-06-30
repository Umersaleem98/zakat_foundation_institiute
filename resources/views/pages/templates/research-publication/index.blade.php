@include('layouts.templates.head')

<style>
    body {
        overflow-x: hidden;
        font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial;
    }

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

    .section-padding {
        padding: 90px 0;
    }

    .badge-custom {
        background: #81B294;
        color: #000;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 13px;
    }

    /* =========================
   FEATURE BOX
========================= */
    .feature-box {
        background: #fff;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    }

    /* =========================
   PUBLICATION CARDS
========================= */
    .pub-card {
        border: 0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        transition: 0.3s ease;
        height: 100%;
    }

    .pub-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
    }

    .pub-title {
        color: #00608C;
        font-weight: 700;
    }

    .btn-read {
        background: #00608C;
        color: #fff;
        border-radius: 50px;
        padding: 8px 18px;
        font-size: 13px;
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

        <!-- =========================
    SECTION 1 (IMAGE LEFT + CONTENT RIGHT)
========================= -->
        <section class="section-padding bg-white">
            <div class="container">

                <div class="row align-items-center g-5">

                    <!-- LEFT IMAGE -->
                    <div class="col-lg-4">
                        <img src="{{ asset('templates/img/research/research-1.jpg') }}" class="img-fluid rounded-4 shadow"
                            style="width:100%; height:420px; object-fit:cover;" alt="Research Overview">
                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-8">

                        <span class="badge badge-custom mb-3">Research & Publications</span>

                        <h2 class="mb-4" style="color:#00608C;">
                            Advancing Knowledge in Muslim Humanitarian Studies
                        </h2>

                        <p>
                            Zakat Foundation Institute fosters scholarly dialogue and research in humanitarian affairs,
                            philanthropy, civil society, and Muslim humanitarianism. Our research platform connects
                            academics,
                            practitioners, and global institutions to generate impactful knowledge and policy-relevant
                            insights.
                        </p>

                    </div>

                </div>

            </div>
        </section>

        <!-- =========================
    SECTION 2 (CONTENT LEFT + IMAGE RIGHT)
========================= -->
        <section class="section-padding" style="background:#f8fbfd;">
            <div class="container">

                <div class="row align-items-center g-5">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-8">

                        <span class="badge badge-custom mb-3">Journal Highlight</span>

                        <h3 style="color:#00608C;">
                            Muslim Humanitarianism Review (MHR)
                        </h3>

                        <p>
                            Muslim Humanitarianism Review (MHR) Journal is dedicated to fostering scholarly dialogue and
                            advancing research in humanitarian affairs, philanthropy, civil society, public affairs and
                            Muslim humanitarianism. It is an open-access, peer-reviewed journal published twice a year.
                        </p>

                        <p>
                            Its editorial operations are a collaboration between ZFI and MPI with publication by Indiana
                            University Press.
                        </p>

                        <a href="#" class="btn btn-read mt-2">
                            Read More
                        </a>

                    </div>

                    <!-- RIGHT IMAGE -->
                    <div class="col-lg-4">
                        <img src="{{ asset('templates/img/research/mhr.jpg') }}" class="img-fluid rounded-4 shadow"
                            style="width:100%; height:420px; object-fit:cover;" alt="MHR Journal">
                    </div>

                </div>

            </div>
        </section>

        <!-- =========================
    SECTION 3 (CARDS - SAME AS BEFORE)
========================= -->
        <section class="section-padding bg-white">
            <div class="container">

                <div class="text-center mb-5">

                    <span class="badge badge-custom mb-3">
                        Academic Output
                    </span>

                    <h2 style="color:#00608C;">
                        Publications (Co-authored by ZFI Team)
                    </h2>

                </div>

                <div class="row g-4">

                    <!-- CARD 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="pub-card p-4">

                            <div class="pub-title mb-2">
                                Role of ICT in Improving Efficiency of Public Administration
                            </div>

                            <div class="pub-authors mb-2">
                                Ataee, M. A., & Farhat, Z. (2020)
                            </div>

                            <p>
                                Journal of Foreign Languages, 8(1), 52-64
                            </p>

                            <a href="#" class="btn btn-read mt-2">
                                Read More
                            </a>

                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="pub-card p-4">

                            <div class="pub-title mb-2">
                                Accessing Education among Muslims in India
                            </div>

                            <div class="pub-authors mb-2">
                                Farhat, Z. (2019)
                            </div>

                            <p>
                                Think India Journal, 22(12), 366-377
                            </p>

                            <a href="#" class="btn btn-read mt-2">
                                Read More
                            </a>

                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="pub-card p-4">

                            <div class="pub-title mb-2">
                                The Gender Gap in Political Participation
                            </div>

                            <div class="pub-authors mb-2">
                                Farhat, Z. (2019)
                            </div>

                            <p>
                                Political Science Research Article
                            </p>

                            <a href="#" class="btn btn-read mt-2">
                                Read More
                            </a>

                        </div>
                    </div>

                    <!-- CARD 4 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="pub-card p-4">

                            <div class="pub-title mb-2">
                                Quality Education in Urban Areas
                            </div>

                            <div class="pub-authors mb-2">
                                Farhat, Z., & Sole, N. A. (2016)
                            </div>

                            <p>
                                International Journal of Research in Social Sciences
                            </p>

                            <a href="#" class="btn btn-read mt-2">
                                Read More
                            </a>

                        </div>
                    </div>

                    <!-- CARD 5 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="pub-card p-4">

                            <div class="pub-title mb-2">
                                Bureaucratic Leadership at Ground Level
                            </div>

                            <div class="pub-authors mb-2">
                                Nag, D., & Farhat, Z. (2021)
                            </div>

                            <p>
                                Indian Journal of Public Administration
                            </p>

                            <a href="#" class="btn btn-read mt-2">
                                Read More
                            </a>

                        </div>
                    </div>

                    <!-- CARD 6 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="pub-card p-4">

                            <div class="pub-title mb-2">
                                Nonprofit Leadership During COVID-19
                            </div>

                            <div class="pub-authors mb-2">
                                Noor, Z., Wasif, R., Siddiqui, S., & Khan, S. (2021)
                            </div>

                            <p>
                                Nonprofit Management and Leadership
                            </p>

                            <a href="#" class="btn btn-read mt-2">
                                Read More
                            </a>

                        </div>
                    </div>

                </div>

            </div>
        </section>

    </main>

    @include('layouts.templates.footer')
    @include('layouts.templates.script')

</body>
