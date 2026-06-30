@include('layouts.templates.head')

<style>
    body {
        overflow-x: hidden;
        font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial;
    }

    /* HERO */
    .page-hero {
        height: 300px;
        background: url('{{ asset('templates/img/banners/about us.jpeg') }}') center/cover no-repeat;
    }

    /* BADGE */
    .badge-custom {
        background: #81B294;
        color: #000;
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
    }

    /* TABLE */
    .table thead {
        background: #00608C;
        color: #fff;
    }

    /* TRAINER CARD */
    .trainer-card {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        transition: 0.3s ease;
        background: #fff;
    }

    .trainer-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
    }

    .trainer-img {
        height: 230px;
        width: 100%;
        object-fit: cover;
    }

    /* BUTTON */
    .btn-primary-custom {
        background: #00608C;
        color: #fff;
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 13px;
    }

    /* TABS */
    .nav-pills .nav-link {
        border-radius: 50px;
        padding: 8px 22px;
        font-weight: 600;
    }

    .nav-pills .nav-link.active {
        background: #00608C;
    }
</style>

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        <!-- HERO -->
        <section class="page-hero"></section>

        <!-- =========================
    INTRO SECTION
========================= -->
        <section class="py-5 text-center bg-white">
            <div class="container">

                <span class="badge badge-custom mb-3">Training Programs</span>

                <h2 style="color:#00608C;">
                    Our Training Programs
                </h2>

                <p class="mx-auto mt-3" style="max-width:900px;">
                    At ZFI Institutes, our Training Programs are designed to bring high-impact professional learning
                    directly to your fingertips. These sessions combine expert instruction with interactive learning
                    empowering educators, nonprofit professionals and organizational leaders to grow their skills
                    without geographical limits.
                </p>
                <p class="mx-auto mt-3" style="max-width:900px;">
                    Our Training Programs focus on relevant educational topics such as leadership, pedagogy, curriculum
                    design, instructional technology, assessment practices and competency-based professional development
                    all tailored to meet the evolving needs of the education sector.
                </p>

            </div>
        </section>

        <!-- =========================
    TABS SECTION
========================= -->
        <section class="py-5 bg-light">
            <div class="container">

                <ul class="nav nav-pills justify-content-center mb-4" id="trainingTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#upcoming">
                            Upcoming Trainings
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#previous">
                            Previous Trainings
                        </button>
                    </li>
                </ul>

                <div class="tab-content">

                    <!-- UPCOMING -->
                    <div class="tab-pane fade show active" id="upcoming">

                        <div class="table-responsive">
                            <table class="table table-hover bg-white rounded-4 overflow-hidden">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Date & Time</th>
                                        <th>Format</th>
                                        <th>Register</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Essentials of Volunteer Coordination</td>
                                        <td>Feb 13-14, 2026 – 9-13 AM EST</td>
                                        <td>Live Online</td>
                                        <td><a href="#" class="btn btn-primary-custom">Click Here</a></td>
                                    </tr>

                                    <tr>
                                        <td>2</td>
                                        <td>Where Does Muslim Philanthropy Fit?</td>
                                        <td>April 15-2026 – 10-00 AM EST</td>
                                        <td>Live Online</td>
                                        <td><a href="#" class="btn btn-primary-custom">Click Here</a></td>
                                    </tr>

                                    <tr>
                                        <td>3</td>
                                        <td>Philanthropy In Africa</td>
                                        <td>May 06-2026 – 10-00 AM EST</td>
                                        <td>Live Online</td>
                                        <td><a href="#" class="btn btn-primary-custom">Click Here</a></td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>

                    <!-- PREVIOUS -->
                    <div class="tab-pane fade" id="previous">

                        <div class="table-responsive">
                            <table class="table table-hover bg-white rounded-4 overflow-hidden">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Date & Time</th>
                                        <th>Format</th>
                                        <th>Register</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Past Training Example 1</td>
                                        <td>Jan 10-11, 2026</td>
                                        <td>Live Online</td>
                                        <td><a href="#" class="btn btn-secondary">Completed</a></td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>

            </div>
        </section>

        <!-- =========================
    TRAINERS SECTION (CARDS)
========================= -->
        <section class="py-5 bg-white">
            <div class="container">

                <div class="text-center mb-5">
                    <span class="badge badge-custom mb-3">Meet Our Trainers</span>
                    <h2 style="color:#00608C;">Expert Trainers</h2>
                </div>

                <div class="row g-4">

                    <!-- TRAINER 1 -->
                    <div class="col-lg-4 col-md-6">

                        <div class="trainer-card p-3 text-center">

                            <img src="{{ asset('templates/img/teams/default.jpg') }}"
                                class="trainer-img rounded-4 mb-3" alt="Trainer">

                            <h5 class="fw-bold">Selman Kesgin</h5>
                            <p class="text-muted">Director Research & Professional Development</p>

                            <button class="btn btn-primary-custom view-trainer" data-bs-toggle="modal"
                                data-bs-target="#trainerModal" data-name="Selman Kesgin"
                                data-designation="Director Research & Professional Development"
                                data-description="Expert in humanitarian training, research and leadership development programs."
                                data-photo="{{ asset('templates/img/trainers/trainer1.jpg') }}">
                                View Profile
                            </button>

                        </div>

                    </div>

                </div>

            </div>
        </section>

    </main>

    <!-- =========================
    MODAL
========================= -->
    <div class="modal fade" id="trainerModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content border-0 shadow-lg rounded-4">

                <div class="modal-header bg-primary text-white">
                    <h4 class="modal-title" id="trainerName"></h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">

                    <div class="row g-4 align-items-center">

                        <div class="col-md-4 text-center">
                            <img id="trainerPhoto" class="img-fluid rounded-4 shadow"
                                style="height:260px; width:100%; object-fit:cover;">
                        </div>

                        <div class="col-md-8">
                            <h5 id="trainerDesignation" class="text-success fw-bold mb-3"></h5>
                            <p id="trainerDescription" class="text-muted"></p>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    @include('layouts.templates.footer')
    @include('layouts.templates.script')

    <!-- JS -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll(".view-trainer").forEach(btn => {

                btn.addEventListener("click", function() {

                    document.getElementById("trainerName").innerText = this.dataset.name;
                    document.getElementById("trainerDesignation").innerText = this.dataset
                        .designation;
                    document.getElementById("trainerDescription").innerText = this.dataset
                        .description;
                    document.getElementById("trainerPhoto").src = this.dataset.photo;

                });

            });

        });
    </script>

</body>
