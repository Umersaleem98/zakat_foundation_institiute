@include('layouts.templates.head')

<style>
    /* Admission Tabs Styling */

    .admission-tabs .nav-link {
        border-radius: 8px;
        margin-bottom: 8px;
        font-weight: 500;
        color: #333;
        transition: all .3s ease;
    }

    .admission-tabs .nav-link:hover {
        background: #f5f7f9;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateX(4px);
    }

    .admission-tabs .nav-link.active {
        background: #005399;
        color: #fff;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }
</style>

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background py-4">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0 fw-bold">Admissions</h1>

                <nav class="breadcrumbs">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">Admissions</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->


        <section class="section py-5">
            <div class="container">

                <div class="row g-4">

                    <!-- LEFT TABS -->
                    <div class="col-lg-3">

                        <div class="card shadow-sm border-0">
                            <div class="card-body p-3">

                                <div class="nav flex-column nav-pills admission-tabs" role="tablist">

                                    <button class="nav-link active" id="overview-tab" data-bs-toggle="pill"
                                        data-bs-target="#overview" type="button" role="tab"
                                        aria-controls="overview" aria-selected="true">
                                        Introduction
                                    </button>

                                    <button class="nav-link" id="eligibility-tab" data-bs-toggle="pill"
                                        data-bs-target="#eligibility" type="button" role="tab"
                                        aria-controls="eligibility" aria-selected="false">
                                        Admission Requirements
                                    </button>

                                    <button class="nav-link" id="program-structure-tab" data-bs-toggle="pill"
                                        data-bs-target="#program-structure" type="button" role="tab"
                                        aria-controls="program-structure">
                                        Date to Remember
                                    </button>

                                    <button class="nav-link" id="admission-process-tab" data-bs-toggle="pill"
                                        data-bs-target="#admission-process" type="button" role="tab"
                                        aria-controls="admission-process">
                                        Courses
                                    </button>

                                    <button class="nav-link" id="required-documents-tab" data-bs-toggle="pill"
                                        data-bs-target="#required-documents" type="button" role="tab"
                                        aria-controls="required-documents">
                                        Fellowship
                                    </button>

                                    <button class="nav-link" id="fee-structure-tab" data-bs-toggle="pill"
                                        data-bs-target="#fee-structure" type="button" role="tab"
                                        aria-controls="fee-structure">
                                        FAQ
                                    </button>

                                    <button class="nav-link" id="contact-tab" data-bs-toggle="pill"
                                        data-bs-target="#contact" type="button" role="tab" aria-controls="contact">
                                        Academic Calendar
                                    </button>

                                </div>
                            </div>
                        </div>

                    </div>


                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-9">

                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">

                                <div class="tab-content">

                                    <!-- Overview -->
                                    <div class="tab-pane fade show active" id="overview" role="tabpanel"
                                        aria-labelledby="overview-tab">

                                        <h3 class="fw-semibold mb-3">GRADUATE CERTIFICATE – HUMANITARIAN LEADERSHIP</h3>

                                        <p class="text-muted">
                                            This course seeks to prepare learners to recognize and analyze emerging
                                            challenges in the humanitarian field.
                                            The course explores the ethical and professional principles that guide
                                            humanitarian response to the refugee crises.
                                        </p>

                                        <ul>
                                            <li>Addresses the significant difficulties posed by population movements and
                                                trains a new generation of professionals to manage the complex
                                                intersections of migration, displacement, and policy-making.</li>
                                            <li>It provides students with the knowledge and skills needed to understand,
                                                respond to, and positively impact the lives of those on the move.</li>
                                            <li>Advocate for global change and human rights in the field of migration.
                                            </li>
                                        </ul>

                                        <p class="text-muted">
                                            <b>Capstone Project:</b> A major component of this Humanitarian Leadership
                                            is the capstone course that requires students to apply what they have
                                            learned throughout the curriculum.
                                        </p>

                                        <a href="" class="btn btn-info">Apply Now</a>

                                    </div>


                                    <!-- Eligibility -->
                                    <div class="tab-pane fade" id="eligibility" role="tabpanel"
                                        aria-labelledby="eligibility-tab">

                                        <h3 class="fw-semibold mb-3">Admission Requirements</h3>

                                        <p class="text-muted">
                                            Please carefully review the Application Requirements and Procedures below.
                                            Once reviewed, submit your application and upload the necessary supporting
                                            documents.
                                        </p>

                                        <ul>
                                            <li>Personal Statement</li>
                                            <li>Resume or Curriculum Vitae</li>
                                            <li>Two Letters of Recommendation</li>
                                            <li>TOEFL 550 or IELTS 6.5 if English is not native</li>
                                            <li>Selected applicants will be invited for an interview</li>
                                        </ul>

                                        <a href="" class="btn btn-info">Apply Now</a>

                                    </div>


                                    <!-- Program Structure -->
                                    <div class="tab-pane fade" id="program-structure" role="tabpanel"
                                        aria-labelledby="program-structure-tab">

                                        <h2 class="fw-semibold text-center mb-1">Admission Timeline for Fall 2026</h2>
                                        <h3 class="fw-semibold mb-3">Graduate Certificate in Humanitarian Leadership
                                        </h3>

                                        <p class="text-muted">
                                            Table will appear here.
                                        </p>

                                    </div>


                                    <!-- Admission Process -->
                                    <div class="tab-pane fade" id="admission-process" role="tabpanel"
                                        aria-labelledby="admission-process-tab">

                                        <h3 class="fw-semibold mb-3">Graduate Certificate in Humanitarian Leadership
                                        </h3>

                                        <p class="text-muted">
                                            Courses table will appear here.
                                        </p>

                                    </div>


                                    <!-- Required Documents -->
                                    <div class="tab-pane fade" id="required-documents" role="tabpanel"
                                        aria-labelledby="required-documents-tab">

                                        <h2 class="fw-semibold text-center mb-3">Graduate Certificate</h2>

                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Program</th>
                                                    <th>Details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Humanitarian Leadership</td>
                                                    <td>Graduate Certificate Program</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>


                                    <!-- Fee Structure -->
                                    <div class="tab-pane fade" id="fee-structure" role="tabpanel"
                                        aria-labelledby="fee-structure-tab">

                                        <h3 class="fw-semibold mb-3">Frequently Asked Questions</h3>

                                        <p class="text-muted">
                                            FAQ content will appear here.
                                        </p>

                                    </div>


                                    <!-- Contact -->
                                    <div class="tab-pane fade" id="contact" role="tabpanel"
                                        aria-labelledby="contact-tab">

                                        <h3 class="fw-semibold mb-3">Academic Calendar - Fall Semester</h3>

                                        <p class="text-muted">
                                            Calendar table will appear here.
                                        </p>

                                    </div>


                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>

    </main>

    @include('layouts.templates.footer')
    @include('layouts.templates.script')
