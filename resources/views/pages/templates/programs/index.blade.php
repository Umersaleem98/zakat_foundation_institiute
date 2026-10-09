@include('layouts.home.head', ['pageStyle' => 'pages-templates-programs-index.css'])

<title>Academic Programs | Zakat Foundation Institute</title>






</head>
<body class="zfi-site">

@include('layouts.home.header')



<main id="main-content">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    @include('layouts.home.page-header', ['page' => 'programs-index'])



    {{-- =========================================================
         INTRODUCTION
    ========================================================== --}}

    <section class="zfi-program-intro">

        <div class="container">

            <div class="zfi-program-intro-content">

                


                <h2 class="zfi-section-title">
                    Preparing Leaders for Complex Global Challenges
                </h2>


                <p>
                    <strong>Zakat Foundation Institute</strong>
                    prepares the next generation of humanitarian and
                    philanthropic leaders to address the complex aid,
                    development, and social-impact challenges of the
                    21st century.
                </p>


                <div class="zfi-intro-highlight">

                    <p>
                        Our graduate learning experience brings together
                        applied researchers, seasoned practitioners, and
                        accomplished scholars to create a strong balance
                        between academic rigor and practical application.
                        ZFI also contributes to thought leadership and
                        public education on humanitarian aid, philanthropy,
                        development, and issues affecting Muslim societies.
                    </p>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         ACADEMIC PROGRAMS
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">


            {{-- SECTION HEADING --}}

            <div class="zfi-section-heading">

                


                <h2 class="zfi-section-title">
                    Our Academic Programs
                </h2>


                <p class="zfi-section-description">
                    Choose the graduate pathway that best aligns with your
                    academic interests, professional experience, and
                    leadership goals.
                </p>

            </div>



            {{-- =================================================
                 PROGRAM GRID
            ================================================== --}}

            <div class="zfi-program-grid">

                <div class="row">


                    {{-- =====================================================
                         Program
                         GRADUATE CERTIFICATE
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-program-column
                        "
                    >

                        <article class="zfi-program-card">


                            {{-- IMAGE --}}

                            <div class="zfi-program-image-wrapper">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/pic-13.jpg-1024x745.jpeg"
                                    alt="Graduate Certificate in Humanitarian Leadership"
                                    class="zfi-program-image"
                                    loading="lazy"
                                 decoding="async">


                                <span class="zfi-program-badge">
                                    Certificate
                                </span>

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-program-content">

                                <span class="zfi-program-type">
                                    Graduate Program
                                </span>


                                <h3>
                                    Graduate Certificate in Humanitarian Leadership
                                </h3>


                                <p class="zfi-program-description">
                                    A focused graduate pathway for professionals
                                    seeking to strengthen practical knowledge,
                                    strategic thinking, and leadership capacity
                                    within humanitarian service.
                                </p>



                                {{-- ACTIONS --}}

                                <div class="zfi-program-actions">

                                    <a
                                        href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-primary
                                        "
                                    >

                                        Apply Now

                                        <i
                                            class="fa fa-arrow-right"
                                            aria-hidden="true"
                                        ></i>

                                    </a>


                                    <a
                                        href="{{ route('graducate.certificate') }}"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-outline
                                        "
                                    >
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>



                    {{-- =====================================================
                         Program
                         MASTER OF ARTS
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-program-column
                        "
                    >

                        <article class="zfi-program-card">


                            {{-- IMAGE --}}

                            <div class="zfi-program-image-wrapper">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/05/Doctorate-in-Humanitarian-Leadership-1024x683.webp"
                                    alt="Master of Arts in Humanitarian Leadership"
                                    class="zfi-program-image"
                                    loading="lazy"
                                 decoding="async">


                                <span class="zfi-program-badge">
                                    Master's
                                </span>

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-program-content">

                                <span class="zfi-program-type">
                                    Graduate Program
                                </span>


                                <h3>
                                    Master of Arts in Humanitarian Leadership
                                </h3>


                                <p class="zfi-program-description">
                                    An advanced graduate pathway connecting
                                    rigorous academic study with the complex
                                    realities of humanitarian leadership,
                                    institutional development, and professional
                                    practice.
                                </p>



                                {{-- ACTIONS --}}

                                <div class="zfi-program-actions">

                                    <a
                                        href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-primary
                                        "
                                    >

                                        Apply Now

                                        <i
                                            class="fa fa-arrow-right"
                                            aria-hidden="true"
                                        ></i>

                                    </a>


                                    <a
                                        href="{{ route('master.of.arts') }}"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-outline
                                        "
                                    >
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>



                    {{-- =====================================================
                         Program
                         DOCTORATE
                    ====================================================== --}}

                    <div
                        class="
                            col-xl-4
                            col-lg-4
                            col-md-6
                            col-12
                            mb-4
                            zfi-program-column
                        "
                    >

                        <article class="zfi-program-card">


                            {{-- IMAGE --}}

                            <div class="zfi-program-image-wrapper">

                                <img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/05/ZFI-press-release-3-22-21-1024x576.webp"
                                    alt="Doctorate in Humanitarian Leadership"
                                    class="zfi-program-image"
                                    loading="lazy"
                                 decoding="async">


                                <span class="zfi-program-badge">
                                    Doctorate
                                </span>

                            </div>



                            {{-- CONTENT --}}

                            <div class="zfi-program-content">

                                <span class="zfi-program-type">
                                    Doctoral Program
                                </span>


                                <h3>
                                    Doctorate in Humanitarian Leadership
                                </h3>


                                <p class="zfi-program-description">
                                    A doctoral pathway for experienced
                                    professionals seeking to deepen
                                    research-informed leadership and contribute
                                    meaningful scholarship to humanitarian
                                    practice and institutional development.
                                </p>



                                {{-- ACTIONS --}}

                                <div class="zfi-program-actions">

                                    <a
                                        href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=32"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-primary
                                        "
                                    >

                                        Apply Now

                                        <i
                                            class="fa fa-arrow-right"
                                            aria-hidden="true"
                                        ></i>

                                    </a>


                                    <a
                                        href="{{ route('doctorate.program') }}"
                                        class="
                                            zfi-program-button
                                            zfi-program-button-outline
                                        "
                                    >
                                        Learn More
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         SIMPLE CLOSING NOTE
    ========================================================== --}}

    <section class="zfi-program-note">

        <div class="container">

            <div class="zfi-program-note-box">

                


                <h3>
                    Education Designed for Purposeful Leadership
                </h3>


                <p>
                    Each ZFI program is designed to combine academic
                    knowledge, professional practice, and leadership
                    development so graduates are better prepared to serve
                    organizations, communities, and the wider humanitarian
                    sector.
                </p>

            </div>

        </div>

    </section>

</main>


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

</body>
</html>