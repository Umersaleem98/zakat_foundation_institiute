@include('layouts.templates.head')

<style>
    /* Admission Tabs Styling */

.admission-tabs .nav-link{
border-radius:8px;
margin-bottom:8px;
font-weight:500;
color:#333;
transition:all .3s ease;
}

.admission-tabs .nav-link:hover{
background:#f5f7f9;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
transform:translateX(4px);
}

.admission-tabs .nav-link.active{
background:#005399;
color:#fff;
box-shadow:0 6px 16px rgba(0,0,0,0.15);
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


        <!-- Admissions Section -->
        <section class="section py-5">
            <div class="container">

                <div class="row g-4">

                    <!-- LEFT TABS -->
                    <div class="col-lg-3">

                        <div class="card shadow-sm border-0">
                            <div class="card-body p-3">

                                <div class="nav flex-column nav-pills admission-tabs" role="tablist">

                                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview">
                                        Overview
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#eligibility">
                                        Eligibility Criteria
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#program-structure">
                                        Program Structure
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#admission-process">
                                        Admission Process
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#required-documents">
                                        Required Documents
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#fee-structure">
                                        Fee Structure
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#contact">
                                        Contact Information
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
                                    <div class="tab-pane fade show active" id="overview">
                                        <h3 class="fw-semibold mb-3">Program Overview</h3>

                                        <p class="text-muted">
                                            This graduate certificate program provides students with advanced knowledge
                                            and professional skills required for career development. The program focuses
                                            on practical learning, industry exposure, and academic excellence.
                                        </p>
                                    </div>


                                    <!-- Eligibility -->
                                    <div class="tab-pane fade" id="eligibility">

                                        <h3 class="fw-semibold mb-3">Eligibility Criteria</h3>

                                        <p class="text-muted">
                                            Applicants must have completed a recognized undergraduate degree or
                                            equivalent qualification. Additional requirements may apply depending on the
                                            program specialization.
                                        </p>

                                    </div>


                                    <!-- Program Structure -->
                                    <div class="tab-pane fade" id="program-structure">

                                        <h3 class="fw-semibold mb-3">Program Structure</h3>

                                        <p class="text-muted">
                                            The program consists of multiple academic modules including theoretical
                                            coursework, practical training, and project-based learning to ensure
                                            comprehensive knowledge.
                                        </p>

                                    </div>


                                    <!-- Admission Process -->
                                    <div class="tab-pane fade" id="admission-process">

                                        <h3 class="fw-semibold mb-3">Admission Process</h3>

                                        <p class="text-muted">
                                            Students must submit an application form along with required documents.
                                            Applications are reviewed by the admissions committee and successful
                                            candidates will receive an official offer letter.
                                        </p>

                                    </div>


                                    <!-- Required Documents -->
                                    <div class="tab-pane fade" id="required-documents">

                                        <h3 class="fw-semibold mb-3">Required Documents</h3>

                                        <ul class="list-group list-group-flush">

                                            <li class="list-group-item">Completed Application Form</li>

                                            <li class="list-group-item">Academic Transcripts</li>

                                            <li class="list-group-item">Copy of Identification / Passport</li>

                                            <li class="list-group-item">Passport Size Photographs</li>

                                            <li class="list-group-item">Resume or CV</li>

                                        </ul>

                                    </div>


                                    <!-- Fee Structure -->
                                    <div class="tab-pane fade" id="fee-structure">

                                        <h3 class="fw-semibold mb-3">Fee Structure</h3>

                                        <p class="text-muted">
                                            The program fee includes tuition, academic materials, and access to
                                            institutional resources. Payment options and installment plans may be
                                            available.
                                        </p>

                                    </div>


                                    <!-- Contact -->
                                    <div class="tab-pane fade" id="contact">

                                        <h3 class="fw-semibold mb-3">Contact Information</h3>

                                        <p class="text-muted">
                                            For further information regarding admissions, please contact the admissions
                                            office.
                                        </p>

                                        <p class="text-muted">
                                            <strong>Email:</strong> admissions@zfinstitutes.com <br>
                                            <strong>Phone:</strong> +1 000 000 0000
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
