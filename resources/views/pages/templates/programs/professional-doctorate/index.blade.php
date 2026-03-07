@include('layouts.templates.head')

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Admissions</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Admissions</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->


        <!-- Admissions Tabs Section -->
        <section class="section">
            <div class="container">

                <div class="row">

                    <!-- LEFT SIDE TABS -->
                    <div class="col-lg-3">

                        <div class="nav flex-column nav-pills me-3" id="admission-tabs" role="tablist">

                            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview"
                                type="button">
                                Overview
                            </button>

                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#eligibility" type="button">
                                Eligibility Criteria
                            </button>

                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#program-structure"
                                type="button">
                                Program Structure
                            </button>

                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#admission-process"
                                type="button">
                                Admission Process
                            </button>

                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#required-documents"
                                type="button">
                                Required Documents
                            </button>

                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#fee-structure"
                                type="button">
                                Fee Structure
                            </button>

                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#contact" type="button">
                                Contact Information
                            </button>

                        </div>

                    </div>


                    <!-- RIGHT SIDE CONTENT -->
                    <div class="col-lg-9">

                        <div class="tab-content">

                            <!-- Overview -->
                            <div class="tab-pane fade show active" id="overview">
                                <h3>Program Overview</h3>
                                <p>
                                    This graduate certificate program provides students with advanced knowledge and
                                    professional skills
                                    required for career development. The program focuses on practical learning, industry
                                    exposure,
                                    and academic excellence.
                                </p>
                            </div>


                            <!-- Eligibility -->
                            <div class="tab-pane fade" id="eligibility">
                                <h3>Eligibility Criteria</h3>
                                <p>
                                    Applicants must have completed a recognized undergraduate degree or equivalent
                                    qualification.
                                    Additional requirements may apply depending on the program specialization.
                                </p>
                            </div>


                            <!-- Program Structure -->
                            <div class="tab-pane fade" id="program-structure">
                                <h3>Program Structure</h3>
                                <p>
                                    The program consists of multiple academic modules including theoretical coursework,
                                    practical training, and project-based learning to ensure comprehensive knowledge.
                                </p>
                            </div>


                            <!-- Admission Process -->
                            <div class="tab-pane fade" id="admission-process">
                                <h3>Admission Process</h3>
                                <p>
                                    Students must submit an application form along with required documents. Applications
                                    are reviewed by the admissions committee and successful candidates will receive
                                    an official offer letter.
                                </p>
                            </div>


                            <!-- Required Documents -->
                            <div class="tab-pane fade" id="required-documents">
                                <h3>Required Documents</h3>

                                <ul>
                                    <li>Completed Application Form</li>
                                    <li>Academic Transcripts</li>
                                    <li>Copy of Identification / Passport</li>
                                    <li>Passport Size Photographs</li>
                                    <li>Resume or CV</li>
                                </ul>

                            </div>


                            <!-- Fee -->
                            <div class="tab-pane fade" id="fee-structure">
                                <h3>Fee Structure</h3>

                                <p>
                                    The program fee includes tuition, academic materials, and access to institutional
                                    resources. Payment options and installment plans may be available.
                                </p>

                            </div>


                            <!-- Contact -->
                            <div class="tab-pane fade" id="contact">
                                <h3>Contact Information</h3>

                                <p>
                                    For further information regarding admissions, please contact the admissions office.
                                </p>

                                <p>
                                    Email: admissions@zfinstitutes.com <br>
                                    Phone: +1 000 000 0000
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
