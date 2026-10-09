@include('layouts.home.head', ['pageStyle' => 'pages-templates-about-messagefromchairman.css'])

<title>Message From Chairman | Zakat Foundation Institute</title>






</head>
<body class="zfi-site">

@include('layouts.home.header')




<main id="main-content">


    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    @include('layouts.home.page-header', ['page' => 'about-messagefromchairman'])



    {{-- =========================================================
         MESSAGE FROM CHAIRMAN
    ========================================================== --}}

    <section
        class="zfi-leadership-section"
        id="chairman-message"
    >

        <div class="container">


            {{-- =================================================
                 SECTION HEADING
            ================================================== --}}

            <div class="zfi-leadership-heading">


            


                <h2>
                    Message from Chairman
                </h2>


                <p>
                    A reflection on Zakat Foundation Institute's
                    commitment to education, ethical leadership,
                    humanitarian service, and long-term social impact.
                </p>

            </div>



            {{-- =================================================
                 CHAIRMAN CONTENT
            ================================================== --}}

            <div class="zfi-leadership-content-wrapper">


                <article
                    class="zfi-leadership-panel is-active"
                    id="zfi-chairman-message"
                    aria-labelledby="zfi-chairman-name"
                >

                    <div class="row align-items-stretch">


                        {{-- =====================================
                             CHAIRMAN IMAGE
                        ====================================== --}}

                        <div class="col-lg-5 mb-4 mb-lg-0">

                            <div class="zfi-leader-image-card">


                                <img
                                    src="{{ \App\Support\SiteAsset::url('templates/assets/images/team/chairman.jpg.jpeg') }}"
                                    alt="Mr. Halil Demir - Chairman of Zakat Foundation Institute"
                                    class="zfi-leader-image"
                                 loading="lazy" decoding="async">



                                <div class="zfi-leader-image-info">

                                    <span>
                                        Chairman
                                    </span>


                                    <h3 id="zfi-chairman-name">
                                        Mr. Halil Demir
                                    </h3>


                                    <p>
                                        Zakat Foundation Institute
                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- =====================================
                             CHAIRMAN MESSAGE
                        ====================================== --}}

                        <div class="col-lg-7">

                            <div class="zfi-leadership-message-card">


                                {{-- MESSAGE BODY --}}

                                <div class="zfi-leadership-message-text">


                                    <p class="zfi-message-intro">

                                        Education is among the most enduring
                                        forms of empowerment.

                                    </p>



                                    <p>

                                        At Zakat Foundation Institute (ZFI),
                                        we believe that meaningful humanitarian
                                        progress begins with leaders who are
                                        intellectually prepared, ethically
                                        grounded, and deeply committed to
                                        service.

                                    </p>



                                    <p>

                                        ZFI was established to respond to a
                                        critical need within the humanitarian
                                        and nonprofit sectors: leadership that
                                        combines academic rigor with moral
                                        clarity and real-world relevance.
                                        Our programs are designed to cultivate
                                        individuals who can think critically,
                                        lead responsibly, and serve communities
                                        with integrity.

                                    </p>



                                    <p>

                                        This mission is made possible through
                                        the continued support of Zakat Foundation
                                        of America (ZFA). By investing in
                                        education, ZFA enables ZFI to develop
                                        programs that strengthen individuals,
                                        institutions, and communities for the
                                        long term.

                                    </p>



                                    <p>

                                        We are grateful to ZFA's donors whose
                                        trust and generosity support this vision.
                                        Their contributions help ensure that
                                        education remains a catalyst for ethical
                                        leadership and sustainable impact
                                        across the globe.

                                    </p>



                                    <p>

                                        As we continue to grow, our responsibility
                                        is not simply to provide academic
                                        instruction, but to cultivate a community
                                        of thoughtful professionals prepared to
                                        address complex humanitarian and social
                                        challenges with knowledge, integrity,
                                        compassion, and purpose.

                                    </p>

                                </div>



                                {{-- =================================
                                     MESSAGE FOOTER
                                ================================== --}}

                                <div class="zfi-leadership-message-footer">

                                    <span
                                        class="zfi-footer-line"
                                        aria-hidden="true"
                                    ></span>


                                    <p>

                                        Advancing education for ethical,
                                        responsible, and sustainable
                                        humanitarian leadership.

                                    </p>

                                </div>



                                {{-- =================================
                                     CHAIRMAN SIGNATURE
                                ================================== --}}

                                <div class="zfi-chairman-signature">

                                    <strong>
                                        Mr. Halil Demir
                                    </strong>


                                    <span>
                                        Chairman
                                    </span>


                                    <span>
                                        Zakat Foundation Institute
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </article>

            </div>

        </div>

    </section>


</main>


@include('layouts.home.bot')

@include('layouts.home.footer')

@include('layouts.home.script')


</body>

</html>