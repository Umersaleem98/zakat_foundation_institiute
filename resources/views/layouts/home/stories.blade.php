{{-- =========================================================
     ZFI STUDENT SUCCESS STORIES
     Homepage Component

     Path:
     resources/views/layouts/home/stories.blade.php
========================================================= --}}

<section
    class="zfi-success-section"
    id="student-success-stories"
>

    <div class="zfi-success-decoration zfi-success-decoration-one"></div>
    <div class="zfi-success-decoration zfi-success-decoration-two"></div>


    <div class="container position-relative">


        {{-- =====================================================
             SECTION HEADER
        ====================================================== --}}
        <div class="row justify-content-center">

            <div class="col-xl-9 col-lg-10">

                <div class="zfi-success-header">

                    <span class="zfi-success-eyebrow">
                        <i class="fa fa-graduation-cap"></i>
                        Student Experiences
                    </span>


                    <h2>
                        Student
                        <span>Success Stories</span>
                    </h2>


                    <p>
                        Discover the journeys, achievements, and experiences
                        of students whose learning at ZFI has helped them
                        develop professionally, grow personally, and create
                        meaningful impact in their communities.
                    </p>


                    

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
             STORIES GRID
        ====================================================== --}}
        @if (
            isset($studentStories) &&
            $studentStories->isNotEmpty()
        )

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
                    Please check back soon for new student
                    experiences and success stories.
                </p>

            </div>

        @endif


       

    </div>

<div class="zfi-story-all-link"><a class="zfi-button" href="{{ route('student-stories.index') }}">View all student stories →</a></div>
</section>


{{-- Shared Styling --}}
@include(
    'pages.templates.student_stories._styles'
)


{{-- Filter JavaScript --}}
@include(
    'pages.templates.student_stories._filters-script'
)
