@include('layouts.admin.head')

<title>Add Student Story | ZFI Admin</title>

<body>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="app-wrapper">

    @include('layouts.admin.sidebar')

    <div class="main-wrapper">

        @include('layouts.admin.header')

        <main class="content">

            <div
                class="page-head fade-in d-flex flex-column flex-md-row
                    justify-content-between align-items-md-center gap-3 mb-4"
            >
                <div>
                    <h1 class="h3 fw-bold mb-1">
                        Add Student Story
                    </h1>

                    <p class="text-muted mb-0">
                        Create an image or video success story.
                    </p>
                </div>

                <a
                    href="{{ route('admin.student-stories.index') }}"
                    class="btn btn-outline-secondary"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </a>
            </div>

            <form
                action="{{ route('admin.student-stories.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                @include(
                    'pages.admins.students_stories._form',
                    [
                        'studentStory' => null,
                        'submitButtonText' => 'Create Student Story',
                    ]
                )
            </form>

        </main>
    </div>
</div>

@include('layouts.admin.themecustomize')
@include('layouts.admin.script')

@stack('scripts')

</body>
</html>