@include('layouts.admin.head')

<title>Edit Alumni Story | ZFI Admin</title>

<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-wrapper">

        @include('layouts.admin.sidebar')

        <!-- ================= MAIN ================= -->
        <div class="main-wrapper">

            @include('layouts.admin.header')

            <!-- ================= CONTENT ================= -->
            <main class="content">

                <!-- Page heading -->
                <div
                    class="page-head fade-in d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center gap-3 mb-4"
                >
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb small mb-2">
                                <li class="breadcrumb-item">
                                    <a
                                        href="{{ route('admin.alumni.index') }}"
                                        class="text-decoration-none"
                                    >
                                        Alumni
                                    </a>
                                </li>

                                <li class="breadcrumb-item">
                                    <a
                                        href="{{ route(
                                            'admin.alumni.show',
                                            $alumni
                                        ) }}"
                                        class="text-decoration-none"
                                    >
                                        {{ $alumni->name }}
                                    </a>
                                </li>

                                <li
                                    class="breadcrumb-item active"
                                    aria-current="page"
                                >
                                    Edit
                                </li>
                            </ol>
                        </nav>

                        <h1 class="h3 fw-bold text-dark mb-1">
                            Edit Alumni Story
                        </h1>

                        <p class="text-muted mb-0">
                            Update the profile and story of
                            <strong>{{ $alumni->name }}</strong>.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a
                            href="{{ route('admin.alumni.show', $alumni) }}"
                            class="btn btn-outline-primary"
                        >
                            <i class="bi bi-eye me-1"></i>
                            View
                        </a>

                        <a
                            href="{{ route('admin.alumni.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            <i class="bi bi-arrow-left me-1"></i>
                            Back to Alumni
                        </a>
                    </div>
                </div>

                <!-- Update form -->
                <form
                    action="{{ route('admin.alumni.update', $alumni) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    @include('pages.admins.alumni._form', [
                        'alumni' => $alumni,
                        'submitButtonText' => 'Update Alumni Story',
                    ])
                </form>

            </main>
        </div>
    </div>

    @include('layouts.admin.themecustomize')
    @include('layouts.admin.script')

    <!-- Image preview -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imageInput = document.getElementById('image');
            const previewContainer = document.getElementById(
                'imagePreviewContainer'
            );
            const previewImage = document.getElementById('imagePreview');

            if (!imageInput) {
                return;
            }

            imageInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) {
                    previewContainer.classList.add('d-none');
                    previewImage.src = '';
                    return;
                }

                previewImage.src = URL.createObjectURL(file);
                previewContainer.classList.remove('d-none');
            });
        });
    </script>

</body>
</html>