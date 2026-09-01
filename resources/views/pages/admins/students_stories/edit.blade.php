@include('layouts.admin.head')

<title>Edit Student Story | ZFI Admin</title>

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
                        Edit Student Story
                    </h1>

                    <p class="text-muted mb-0">
                        Update the story for
                        <strong>{{ $studentStory->name }}</strong>.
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
                action="{{ route(
                    'admin.student-stories.update',
                    $studentStory
                ) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                @include(
                    'pages.admins.students_stories._form',
                    [
                        'studentStory' => $studentStory,
                        'submitButtonText' => 'Update Student Story',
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