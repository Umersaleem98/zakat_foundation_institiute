@include('layouts.admin.head')

<title>Add Student Story | ZFI Admin</title>

<body>

{{-- =========================================================
     SIDEBAR BACKDROP
========================================================= --}}
<div
    class="sidebar-backdrop"
    id="sidebarBackdrop"
></div>


{{-- =========================================================
     APP WRAPPER
========================================================= --}}
<div class="app-wrapper">


    {{-- =====================================================
         ADMIN SIDEBAR
    ====================================================== --}}
    @include('layouts.admin.sidebar')


    {{-- =====================================================
         MAIN WRAPPER
    ====================================================== --}}
    <div class="main-wrapper">


        {{-- =================================================
             ADMIN HEADER
        ================================================== --}}
        @include('layouts.admin.header')


        {{-- =================================================
             MAIN CONTENT
        ================================================== --}}
        <main class="content">


            {{-- =================================================
                 PAGE HEADER
            ================================================== --}}
            <div
                class="
                    page-head
                    fade-in
                    d-flex
                    flex-column
                    flex-md-row
                    justify-content-between
                    align-items-md-center
                    gap-3
                    mb-4
                "
            >

                <div>

                    <div
                        class="
                            d-flex
                            align-items-center
                            gap-2
                            mb-2
                        "
                    >
                        <span
                            class="
                                d-inline-flex
                                align-items-center
                                justify-content-center
                                rounded-circle
                                bg-primary-subtle
                                text-primary
                            "
                            style="
                                width: 42px;
                                height: 42px;
                            "
                        >
                            <i class="bi bi-person-video3"></i>
                        </span>

                        <div>

                            <h1 class="h3 fw-bold mb-1">
                                Add Student Story
                            </h1>

                            <p class="text-muted mb-0">
                                Create and publish a new student
                                success story.
                            </p>

                        </div>
                    </div>

                </div>


                {{-- Back Button --}}
                <a
                    href="{{ route('admin.student-stories.index') }}"
                    class="
                        btn
                        btn-outline-secondary
                        d-inline-flex
                        align-items-center
                        gap-1
                    "
                >
                    <i class="bi bi-arrow-left"></i>

                    Back to Stories
                </a>

            </div>


            {{-- =================================================
                 INFORMATION ALERT
            ================================================== --}}
            <div
                class="
                    alert
                    alert-primary
                    border-0
                    shadow-sm
                    d-flex
                    align-items-start
                    gap-3
                    mb-4
                "
                role="alert"
            >

                <div class="fs-4">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>

                    <h6 class="fw-bold mb-1">
                        Student Success Story
                    </h6>

                    <p class="mb-0 small">
                        Add student information, academic and
                        professional details, story content,
                        image or video media, and publishing
                        settings below.
                    </p>

                </div>

            </div>


            {{-- =================================================
                 VALIDATION ERRORS
            ================================================== --}}
            @if ($errors->any())

                <div
                    class="
                        alert
                        alert-danger
                        border-0
                        shadow-sm
                        mb-4
                    "
                >

                    <div
                        class="
                            d-flex
                            align-items-center
                            gap-2
                            fw-semibold
                            mb-2
                        "
                    >
                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Please correct the following errors:
                    </div>

                    <ul class="mb-0 ps-4">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- =================================================
                 CREATE STUDENT STORY FORM
            ================================================== --}}
            <form
                action="{{ route('admin.student-stories.store') }}"
                method="POST"
                enctype="multipart/form-data"
                id="studentStoryForm"
            >

                @csrf


                {{-- =============================================
                     SHARED STUDENT STORY FORM
                ============================================== --}}
                @include(
                    'pages.admins.students_stories._form',
                    [
                        'studentStory' => null,

                        'submitButtonText' =>
                            'Create Student Story',
                    ]
                )

            </form>


        </main>

    </div>

</div>


{{-- =========================================================
     THEME CUSTOMIZER
========================================================= --}}
@include('layouts.admin.themecustomize')


{{-- =========================================================
     ADMIN SCRIPTS
========================================================= --}}
@include('layouts.admin.script')


{{-- =========================================================
     PAGE SCRIPTS
========================================================= --}}
@stack('scripts')


</body>

</html>