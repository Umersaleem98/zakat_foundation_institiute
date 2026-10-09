@include('layouts.home.head')

<title>Student Success Stories | Zakat Foundation Institute</title>

</head>
<body class="zfi-site">

@include('layouts.home.header')
<main id="main-content">
@include('layouts.home.page-header', ['page' => 'stories'])



<section
    class="zfi-success-section"
    id="all-student-success-stories"
>

    <div class="zfi-success-decoration zfi-success-decoration-one"></div>
    <div class="zfi-success-decoration zfi-success-decoration-two"></div>


    <div class="container position-relative">


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}
        <div class="row justify-content-center">

            <div class="col-xl-9 col-lg-10">

                <div class="zfi-success-header">

                    <span class="zfi-success-eyebrow">
                        <i class="fa fa-graduation-cap"></i>
                        Student Experiences
                    </span>


                    <h2>
                        All Student
                        <span>Success Stories</span>
                    </h2>


                    <p>
                        Explore the journeys, achievements, professional
                        growth, and community impact of ZFI students.
                    </p>


                    <div class="zfi-success-heading-line">
                        <span></span>
                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             FILTER BUTTONS
        ====================================================== --}}
        <div
            class="zfi-success-filters"
            role="group"
            aria-label="Filter student success stories"
        >

            <button
                type="button"
                class="zfi-success-filter active"
                data-filter="all"
            >
                <i class="fa fa-th-large"></i>
                All Stories
            </button>


            <button
                type="button"
                class="zfi-success-filter"
                data-filter="video"
            >
                <i class="fa fa-play-circle"></i>
                Video Stories
            </button>


            <button
                type="button"
                class="zfi-success-filter"
                data-filter="image"
            >
                <i class="fa fa-picture-o"></i>
                Image Stories
            </button>

        </div>


        {{-- =====================================================
             ALL STORIES
        ====================================================== --}}
        @if ($studentStories->isNotEmpty())

            <div class="row g-4 zfi-success-grid">

                @foreach ($studentStories as $story)

                    @include(
                        'pages.templates.student_stories._card',
                        [
                            'story' => $story
                        ]
                    )

                @endforeach

            </div>

        @else

            <div class="zfi-success-empty text-center">

                <i
                    class="fa fa-graduation-cap"
                    aria-hidden="true"
                ></i>

                <h3>
                    No student stories available yet.
                </h3>

                <p>
                    Please check back soon.
                </p>

            </div>

        @endif


        {{-- =====================================================
             BACK HOME CTA
        ====================================================== --}}
        <div class="zfi-success-bottom">

            <div class="zfi-success-bottom-icon">
                <i class="fa fa-home"></i>
            </div>


            <div class="zfi-success-bottom-content">

                <span>
                    ZFI
                </span>

                <h3>
                    Return to the ZFI homepage.
                </h3>

            </div>


            <a
                href="{{ route('home') }}"
                class="zfi-success-bottom-button"
            >
                Back to Home

                <i class="fa fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


@include(
    'pages.templates.student_stories._styles'
)

@include(
    'pages.templates.student_stories._filters-script'
)


</main>
@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

</body>
</html>
