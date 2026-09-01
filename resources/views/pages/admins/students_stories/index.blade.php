@include('layouts.admin.head')

<title>Student Stories | ZFI Admin</title>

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
                        Student Stories
                    </h1>

                    <p class="text-muted mb-0">
                        Manage professional image and video stories.
                    </p>
                </div>

                <a
                    href="{{ route('admin.student-stories.create') }}"
                    class="btn btn-primary"
                >
                    <i class="bi bi-plus-circle me-1"></i>
                    Add Student Story
                </a>
            </div>

            @if (session('success'))
                <div
                    class="alert alert-success alert-dismissible fade show"
                    role="alert"
                >
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form
                        method="GET"
                        action="{{ route('admin.student-stories.index') }}"
                    >
                        <div class="row g-3 align-items-end">

                            <div class="col-12 col-md-5">
                                <label for="search" class="form-label">
                                    Search
                                </label>

                                <input
                                    type="search"
                                    name="search"
                                    id="search"
                                    class="form-control"
                                    value="{{ request('search') }}"
                                    placeholder="Name, title, program or company"
                                >
                            </div>

                            <div class="col-12 col-md-3">
                                <label for="media_type" class="form-label">
                                    Media type
                                </label>

                                <select
                                    name="media_type"
                                    id="media_type"
                                    class="form-select"
                                >
                                    <option value="">All media</option>

                                    <option
                                        value="image"
                                        @selected(request('media_type') === 'image')
                                    >
                                        Image
                                    </option>

                                    <option
                                        value="video"
                                        @selected(request('media_type') === 'video')
                                    >
                                        Video
                                    </option>
                                </select>
                            </div>

                            <div class="col-12 col-md-2">
                                <label for="status" class="form-label">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-select"
                                >
                                    <option value="">All statuses</option>

                                    <option
                                        value="active"
                                        @selected(request('status') === 'active')
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="inactive"
                                        @selected(request('status') === 'inactive')
                                    >
                                        Inactive
                                    </option>
                                </select>
                            </div>

                            <div class="col-12 col-md-2">
                                <div class="d-flex gap-2">
                                    <button
                                        type="submit"
                                        class="btn btn-primary flex-grow-1"
                                    >
                                        Filter
                                    </button>

                                    <a
                                        href="{{ route(
                                            'admin.student-stories.index'
                                        ) }}"
                                        class="btn btn-outline-secondary"
                                    >
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Student</th>
                                <th>Story</th>
                                <th>Media</th>
                                <th>Status</th>
                                <th>Published</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($stories as $story)
                                <tr>
                                    <td class="ps-4">
                                        <div
                                            class="d-flex align-items-center gap-3"
                                        >
                                            @if ($story->image_url)
                                                <img
                                                    src="{{ $story->image_url }}"
                                                    alt="{{ $story->name }}"
                                                    width="52"
                                                    height="52"
                                                    class="rounded-circle
                                                        object-fit-cover border"
                                                >
                                            @else
                                                <div
                                                    class="rounded-circle
                                                        bg-primary-subtle
                                                        text-primary
                                                        d-flex align-items-center
                                                        justify-content-center
                                                        fw-bold"
                                                    style="width:52px;height:52px"
                                                >
                                                    {{ mb_strtoupper(
                                                        mb_substr(
                                                            $story->name,
                                                            0,
                                                            1
                                                        )
                                                    ) }}
                                                </div>
                                            @endif

                                            <div>
                                                <div class="fw-semibold">
                                                    {{ $story->name }}
                                                </div>

                                                <div class="small text-muted">
                                                    {{ $story->program ??
                                                        'Program not provided' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $story->story_title }}
                                        </div>

                                        <div
                                            class="small text-muted text-truncate"
                                            style="max-width:260px"
                                        >
                                            {{ $story->short_description }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($story->media_type === 'video')
                                            <span class="badge text-bg-danger">
                                                <i
                                                    class="bi bi-camera-video me-1"
                                                ></i>
                                                Video
                                            </span>
                                        @else
                                            <span class="badge text-bg-info">
                                                <i class="bi bi-image me-1"></i>
                                                Image
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span
                                            class="badge {{
                                                $story->is_active
                                                    ? 'text-bg-success'
                                                    : 'text-bg-secondary'
                                            }}"
                                        >
                                            {{ $story->is_active
                                                ? 'Active'
                                                : 'Inactive' }}
                                        </span>

                                        @if ($story->is_featured)
                                            <span
                                                class="badge text-bg-warning ms-1"
                                            >
                                                Featured
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $story->published_at
                                            ?->format('d M Y') ?? 'Immediately' }}
                                    </td>

                                    <td class="text-end pe-4">
                                        <a
                                            href="{{ route(
                                                'admin.student-stories.edit',
                                                $story
                                            ) }}"
                                            class="btn btn-sm
                                                btn-outline-primary"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'admin.student-stories.destroy',
                                                $story
                                            ) }}"
                                            class="d-inline"
                                            onsubmit="return confirm(
                                                'Delete this student story?'
                                            )"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm
                                                    btn-outline-danger"
                                                title="Delete"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="6"
                                        class="text-center text-muted py-5"
                                    >
                                        <i
                                            class="bi bi-journal-x d-block
                                                fs-1 mb-2"
                                        ></i>

                                        No student stories found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                @if ($stories->hasPages())
                    <div class="card-footer bg-white">
                        {{ $stories->links() }}
                    </div>
                @endif
            </div>

        </main>
    </div>
</div>

@include('layouts.admin.themecustomize')
@include('layouts.admin.script')

</body>
</html>