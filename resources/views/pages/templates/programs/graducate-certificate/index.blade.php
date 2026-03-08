@include('layouts.templates.head')


<style>
    /* PAGE HEADER BACKGROUND */

    .page-title {
        position: relative;
        background: url('{{ asset('templates/assets/img/banner/Webinar Training Program Banner.jpeg') }}') center/cover no-repeat;
        padding: 80px 0;
        color: #fff;
    }

    .page-title::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.55);
    }

    .page-title .container {
        position: relative;
        z-index: 2;
    }

    .page-title h1 {
        color: #fff;
    }

    .page-title .breadcrumb a {
        color: #ddd;
    }

    .page-title .breadcrumb-item.active {
        color: #fff;
    }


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

        <!-- PAGE HEADER -->

        <div class="page-title">

            <div class="container d-lg-flex justify-content-between align-items-center">

                <div>
                    <h1 class="mb-2 mb-lg-0 fw-bold">Admissions</h1>
                    <p class="mb-0">Start your journey with our Graduate Certificate Programs</p>
                </div>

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

        <!-- END PAGE HEADER -->


        <!-- Admissions Section -->
        <section class="section py-5">
            <div class="container-fluid">

                <div class="row g-4">

                    <!-- LEFT TABS -->
                    <div class="col-lg-3">

                        <div class="card shadow-sm border-0">
                            <div class="card-body p-3">

                                <div class="nav flex-column nav-pills admission-tabs" role="tablist">

                                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview">
                                        Introduction
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#eligibility">
                                        Admission Requirements
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#program-structure">
                                        Date to Remember
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#admission-process">
                                        Courses
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#required-documents">
                                        Felowship
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#fee-structure">
                                        FAQ
                                    </button>

                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#contact">
                                        Academic Calender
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
                                        <h3 class="fw-semibold mb-3">GRADUATE CERTIFICATE – HUMANITARIAN LEADERSHIP</h3>

                                        <p class="text-muted">
                                            This course seeks to prepare learners to recognize and analyze emerging
                                            challenges in the humanitarian field. The course explores the ethical and
                                            professional principles that guide humanitarian response to the refugee
                                            crises.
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
                                            learned throughout the curriculum. The capstone course’s overall goal is to
                                            allow students to build on their theoretical preparation. The capacity to
                                            network and build partnerships is a necessary skill set. To address this
                                            need, the student will review the working of organizations that are
                                            addressing a need linked to their cognate and will benchmark their
                                            interventions against the curriculum’s concepts, methodologies, and
                                            knowledge.
                                        </p>

                                        <a href="" class="btn btn-info">Apply Now</a>
                                    </div>


                                    <!-- Eligibility -->
                                    <div class="tab-pane fade" id="eligibility">

                                        <h3 class="fw-semibold mb-3">Admission Requirements</h3>

                                        <p class="text-muted">
                                            Please carefully review the Application Requirements and Procedures below.
                                            Once reviewed, submit your application and upload the necessary supporting
                                            documents as outlined. If you have any questions, contact Sheraz Tariq at
                                            admissions@zfinstitute.com
                                        </p>
                                        <small>Please combine the following materials into one PDF document:</small>
                                        <ul>
                                            <li>Personal Statement</li>
                                            <li>Resume or Curriculum Vitae</li>
                                            <li>Two Letters of Recommendation. At least one of these references should
                                                be from a former professor or instructor and the other from a colleague,
                                                supervisor, or other professional references.</li>
                                            <li>
                                                Applicants whose native language is not English should pass the TOEFL
                                                with a score of 550 or higher, an IELTS score of 6.5 before the end of
                                                Semester I or take the G513 English course offered at ZFI.
                                            </li>
                                            <li>
                                                Upon review of these materials, the Zakat Foundation Institute
                                                admissions committee will contact select applicants to conduct an oral
                                                interview.
                                            </li>
                                        </ul>


                                        <h3 class="fw-semibold mb-3">Statement of Purpose​​</h3>

                                        <small>Please provide your answer in approximately 500 words or two pages
                                            double-spaced:</small>
                                        <p class="text-muted">
                                            The Zakat Foundation Institute is dedicated to furthering our understanding
                                            and practice of the global aid and development sector in general, and in
                                            particular as it relates to regions that are part of the historically Muslim
                                            world. This includes developmental and humanitarian studies and improving
                                            its practice. Describe how you expect your education with the Zakat
                                            Foundation Institute to further your professional and personal goals.
                                        </p>

                                        <h3 class="fw-semibold mb-3">Program Restrictions:​​</h3>
                                        <ul>
                                            <li>Students enrolled in a certificate program must complete it with 18
                                                credit hours of approved coursework with a minimum cumulative GPA of 3.0
                                            </li>
                                            <li>
                                                Failure to do so results in automatic dismissal from the certificate
                                                program.
                                            </li>
                                            <li>
                                                Transfer credit, course substitutions, or course waivers are not
                                                accepted.
                                            </li>
                                            <li>
                                                Admission to or successful completion of a certificate program does not
                                                guarantee subsequent admission to a Philanthropic Studies graduate
                                                degree program.
                                            </li>
                                            <li>
                                                Students enrolled in the certificate program who apply to Philanthropic
                                                Studies graduate degree programs must meet all existing admission
                                                requirements.
                                            </li>
                                            <li>
                                                Students must complete the certificate in one year.
                                            </li>
                                        </ul>

                                        <a href="" class="btn btn-info">Apply Now</a>
                                    </div>


                                    <!-- Program Structure -->
                                    <div class="tab-pane fade" id="program-structure">

                                        <h2 class="fw-semibold text-center mb-1">Admission Timeline for Fall 2026</h2>
                                        <h3 class="fw-semibold mb-3">Graduate Certificate in Humanitarian Leadership
                                        </h3>

                                        <table class="table">
                                            <thead>
                                                <th>#</th>
                                                <th>Milestone/Activities</th>
                                                <th>Date/Deadline</th>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Admission Application Opens</td>
                                                    <td>April 15, 2026 (Wednesday)</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Application Submission Deadline</td>
                                                    <td>June 15, 2026 (Monday)</td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>Admission Committee Review & Interviews</td>
                                                    <td>June 20 – July 10, 2026</td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>Issuance of Provisional Admission Offers</td>
                                                    <td>July 15, 2026 (Wednesday)</td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>Commitment Deposit Due</td>
                                                    <td>July 25, 2026 (Saturday)</td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>Commitment Deposit Due</td>
                                                    <td>August 5, 2026 (Wednesday)</td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>Orientation</td>
                                                    <td>August 20, 2026 (Thursday)</td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>Fall 2026 Term Commences</td>
                                                    <td>August 30, 2026 (Sunday) (Tentative)</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>


                                    <!-- Admission Process -->
                                    <div class="tab-pane fade" id="admission-process">

                                        <h3 class="fw-semibold mb-3">Graduate Certificate in Humanitarian Leadership
                                        </h3>

                                        <table class="table">
                                            <tr>
                                                <th>#</th>
                                                <th>Course Name</th>
                                                <th>Credits</th>
                                                <th>Insttution</th>
                                            </tr>
                                            <tr>
                                                <th>1</th>
                                                <th>Realizing the Localization agenda</th>
                                                <th>3 Credits</th>
                                                <th>ZFI</th>
                                            </tr>
                                            <tr>
                                                <th>1</th>
                                                <th>Understanding the Global Institutions of Aid and Development</th>
                                                <th>3 Credits</th>
                                                <th>ZFI</th>
                                            </tr>
                                            <tr>
                                                <th>1</th>
                                                <th>Muslim Humanitarianism *</th>
                                                <th>3 Credits</th>
                                                <th>Indiana University</th>
                                            </tr>
                                            <tr>
                                                <th>1</th>
                                                <th>Muslim Philanthropy *</th>
                                                <th>3 Credits</th>
                                                <th>Indiana University</th>
                                            </tr>
                                            <tr>
                                                <th>1</th>
                                                <th>Muslim Humanitarianism (Capstone)*</th>
                                                <th>3 Credits</th>
                                                <th>Indiana University</th>
                                            </tr>
                                        </table>

                                        <h3 class="text-center fs-3">Total Credits (CrH): 15</h3>

                                        <ul>
                                            <li class="text-secondary">
                                                <h4>Credits for courses studied at IU are transfered to ZFI</h4>
                                            </li>
                                        </ul>
                                    </div>


                                    <!-- Required Documents -->
                                    <div class="tab-pane fade" id="required-documents">

                                        <h2 class="fw-semibold text-center mb-3">Graduate Certificate​</h2>
                                        <h3 class="fw-semibold mb-3">The ZFI Fellowship​</h3>
                                        <p>
                                            Generously funded by the Zakat Foundation of America, the ZFI Fellowship is
                                            a prestigious opportunity offered in collaboration with the Center on Muslim
                                            Philanthropy. This transformative program is designed to equip students with
                                            the expertise and skills necessary to lead impactful philanthropic
                                            initiatives in their communities and beyond. Participants benefit from
                                            world-class education and practical training, preparing them to address
                                            global humanitarian challenges effectively.
                                        </p>
                                        <p>
                                        <table></table>

                                        <a href="" class="btn btn-primary">Click here for more details </a>
                                    </div>


                                    <!-- Fee Structure -->
                                    <div class="tab-pane fade" id="fee-structure">

                                        <h3 class="fw-semibold mb-3">Frequently Asked Questions regarding the Admission,
                                            Academic Programs and Financial Aid</h3>

                                        <h4>Admission / Application</h4>
                                        <p class="text-muted">
                                            FAQ
                                        </p>

                                    </div>


                                    <!-- Contact -->
                                    <div class="tab-pane fade" id="contact">

                                        <h3 class="fw-semibold mb-3">Academic Calendar- Fall 2025 Semester</h3>

                                        <table class="table table-sm">
                                            <tr>
                                                <th>#</th>
                                                <th>Activity</th>
                                                <th>First 8 weeks First Half</th>
                                                <th>Second 8 weeks Second Half</th>
                                            </tr>
                                            <tr>
                                                <td>1</td>
                                                <td>
                                                    Orientation (s)</td>
                                                <td>
                                                    29 & 30 Aug 2025</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>First Day of Classes</td>
                                                <td>Sunday, August 31, 2025</td>
                                                <td>Sunday, October 26, 2025</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Last Day to drop course without Grade of "W" </td>
                                                <td>
                                                    Saturday, September 6, 2025</td>
                                                <td>Saturday, November 1, 2025</td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>
                                                    Commitment Deposit deadline</td>
                                                <td>
                                                    Wednesday, September 10, 2025</td>
                                                <td>Content</td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>Student Engagement Feedback Activity</td>
                                                <td></td>
                                                <td>20-21 November, 2025 10 am (EST) to 11 AM (EST)</td>
                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td>Workshop / Webinar Alumni Talk Series</td>
                                                <td>Between 14 & 20 September, 2025</td>
                                                <td>Between 9 & 15 to November, 2025</td>
                                            </tr>
                                            <tr>
                                                <td>7</td>
                                                <td>
                                                    Last day of classes</td>
                                                <td>
                                                    Saturday, October 25, 2025</td>
                                                <td>
                                                    Saturday, December 20, 2025</td>
                                            </tr>
                                            <tr>
                                                <td>8</td>
                                                <td>
                                                    Final Grades Entry Deadline </td>
                                                <td>Wednesday, October 29, 2025</td>
                                                <td>Wednesday, December 24, 2025</td>
                                            </tr>
                                            <tr>
                                                <td>9</td>
                                                <td>Transcripts available with official grades</td>
                                                <td>Saturday, November 1, 2025</td>
                                                <td>Saturday, December 27, 2025</td>
                                            </tr>
                                        </table>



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
