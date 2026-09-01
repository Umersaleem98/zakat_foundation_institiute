@include('layouts.admin.head')

<title>Alumni Management | ZFI Admin</title>

<body>

    <!-- Mobile sidebar backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-wrapper">

        <!-- Sidebar -->
        @include('layouts.admin.sidebar')

        <!-- ================= MAIN ================= -->
        <div class="main-wrapper">

            <!-- Header -->
            @include('layouts.admin.header')

            <!-- ================= CONTENT ================= -->
            <main class="content">

                <!-- Page heading -->
                <div
                    class="page-head fade-in d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center gap-3 mb-4"
                >
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">
                            Alumni Management
                        </h1>

                        <p class="text-muted mb-0">
                            Manage alumni profiles and success stories.
                        </p>
                    </div>

                    <div>
                        <a
                            href="{{ route('admin.alumni.create') }}"
                            class="btn btn-primary d-inline-flex align-items-center gap-2"
                        >
                            <i class="bi bi-person-plus-fill"></i>
                            Add Alumni Story
                        </a>
                    </div>
                </div>

                <!-- Success alert -->
                @if (session('success'))
                    <div
                        class="alert alert-success alert-dismissible fade show shadow-sm"
                        role="alert"
                    >
                        <i class="bi bi-check-circle-fill me-2"></i>

                        {{ session('success') }}

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"
                        ></button>
                    </div>
                @endif

                <!-- Error alert -->
                @if (session('error'))
                    <div
                        class="alert alert-danger alert-dismissible fade show shadow-sm"
                        role="alert"
                    >
                        <i class="bi bi-exclamation-circle-fill me-2"></i>

                        {{ session('error') }}

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"
                        ></button>
                    </div>
                @endif

                <!-- Validation errors -->
                @if ($errors->any())
                    <div
                        class="alert alert-danger alert-dismissible fade show shadow-sm"
                        role="alert"
                    >
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>

                            <strong>Please correct the following errors:</strong>
                        </div>

                        <ul class="mb-0 ps-4">
                            @foreach ($errors->all() as $error)
                                <li>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"
                        ></button>
                    </div>
                @endif

                <!-- Statistics cards -->
                <div class="row g-3 mb-4">

                    <!-- Total alumni -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-1">
                                            Total Alumni
                                        </p>

                                        <h3 class="fw-bold mb-0">
                                            {{ $alumni->total() }}
                                        </h3>
                                    </div>

                                    <div
                                        class="bg-primary bg-opacity-10 text-primary
                                            rounded-circle d-flex align-items-center
                                            justify-content-center"
                                        style="width: 48px; height: 48px;"
                                    >
                                        <i class="bi bi-people-fill fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current page records -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-1">
                                            Current Results
                                        </p>

                                        <h3 class="fw-bold mb-0">
                                            {{ $alumni->count() }}
                                        </h3>
                                    </div>

                                    <div
                                        class="bg-info bg-opacity-10 text-info
                                            rounded-circle d-flex align-items-center
                                            justify-content-center"
                                        style="width: 48px; height: 48px;"
                                    >
                                        <i class="bi bi-list-ul fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current page -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-1">
                                            Current Page
                                        </p>

                                        <h3 class="fw-bold mb-0">
                                            {{ $alumni->currentPage() }}
                                        </h3>
                                    </div>

                                    <div
                                        class="bg-warning bg-opacity-10 text-warning
                                            rounded-circle d-flex align-items-center
                                            justify-content-center"
                                        style="width: 48px; height: 48px;"
                                    >
                                        <i class="bi bi-file-earmark-text-fill fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Last page -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-1">
                                            Total Pages
                                        </p>

                                        <h3 class="fw-bold mb-0">
                                            {{ $alumni->lastPage() }}
                                        </h3>
                                    </div>

                                    <div
                                        class="bg-success bg-opacity-10 text-success
                                            rounded-circle d-flex align-items-center
                                            justify-content-center"
                                        style="width: 48px; height: 48px;"
                                    >
                                        <i class="bi bi-journals fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Search and filters -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <form
                            action="{{ route('admin.alumni.index') }}"
                            method="GET"
                        >
                            <div class="row g-3 align-items-end">

                                <!-- Search -->
                                <div class="col-12 col-md-6">
                                    <label
                                        for="search"
                                        class="form-label fw-semibold"
                                    >
                                        Search Alumni
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-white">
                                            <i class="bi bi-search"></i>
                                        </span>

                                        <input
                                            type="search"
                                            name="search"
                                            id="search"
                                            class="form-control"
                                            value="{{ request('search') }}"
                                            placeholder="Name, program, company or year"
                                        >
                                    </div>
                                </div>

                                <!-- Status filter -->
                                <div class="col-12 col-md-3">
                                    <label
                                        for="status"
                                        class="form-label fw-semibold"
                                    >
                                        Status
                                    </label>

                                    <select
                                        name="status"
                                        id="status"
                                        class="form-select"
                                    >
                                        <option value="">
                                            All statuses
                                        </option>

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

                                <!-- Filter buttons -->
                                <div class="col-12 col-md-3">
                                    <div class="d-flex gap-2">
                                        <button
                                            type="submit"
                                            class="btn btn-primary flex-grow-1"
                                        >
                                            <i class="bi bi-funnel me-1"></i>
                                            Filter
                                        </button>

                                        @if (request()->filled('search') || request()->filled('status'))
                                            <a
                                                href="{{ route('admin.alumni.index') }}"
                                                class="btn btn-outline-secondary"
                                                title="Clear filters"
                                            >
                                                <i class="bi bi-x-lg"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <!-- Alumni table -->
                <div class="card border-0 shadow-sm">

                    <!-- Card header -->
                    <div
                        class="card-header bg-white border-bottom
                            d-flex justify-content-between align-items-center py-3"
                    >
                        <div>
                            <h2 class="h5 fw-bold mb-1">
                                Alumni Stories
                            </h2>

                            <p class="small text-muted mb-0">
                                Showing
                                {{ $alumni->firstItem() ?? 0 }}
                                to
                                {{ $alumni->lastItem() ?? 0 }}
                                of
                                {{ $alumni->total() }}
                                records
                            </p>
                        </div>
                    </div>

                    @if ($alumni->count() > 0)

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="width: 70px;">
                                            #
                                        </th>

                                        <th>
                                            Alumni
                                        </th>

                                        <th>
                                            Academic Details
                                        </th>

                                        <th>
                                            Professional Details
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th>
                                            Featured
                                        </th>

                                        <th class="text-end pe-4">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($alumni as $item)
                                        <tr>
                                            <!-- Record number -->
                                            <td class="ps-4 text-muted">
                                                {{ $alumni->firstItem() + $loop->index }}
                                            </td>

                                            <!-- Alumni information -->
                                            <td>
                                                <div class="d-flex align-items-center gap-3">

                                                    @if ($item->image)
                                                        <img
                                                            src="{{ asset(
                                                                'templates/images/alumni/' .
                                                                $item->image
                                                            ) }}"
                                                            alt="{{ $item->name }}"
                                                            class="rounded-circle border object-fit-cover"
                                                            width="52"
                                                            height="52"
                                                            loading="lazy"
                                                        >
                                                    @else
                                                        <div
                                                            class="rounded-circle bg-primary
                                                                bg-opacity-10 text-primary
                                                                d-flex align-items-center
                                                                justify-content-center fw-bold"
                                                            style="width: 52px; height: 52px;"
                                                        >
                                                            {{ strtoupper(
                                                                mb_substr($item->name, 0, 1)
                                                            ) }}
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <h6 class="fw-semibold mb-1">
                                                            {{ $item->name }}
                                                        </h6>

                                                        @if ($item->story_title)
                                                            <div
                                                                class="small text-muted text-truncate"
                                                                style="max-width: 220px;"
                                                                title="{{ $item->story_title }}"
                                                            >
                                                                {{ $item->story_title }}
                                                            </div>
                                                        @endif

                                                        @if ($item->email)
                                                            <div class="small text-muted">
                                                                <i class="bi bi-envelope me-1"></i>
                                                                {{ $item->email }}
                                                            </div>
                                                        @endif
                                                    </div>

                                                </div>
                                            </td>

                                            <!-- Academic information -->
                                            <td>
                                                @if ($item->program)
                                                    <div class="fw-medium">
                                                        {{ $item->program }}
                                                    </div>
                                                @else
                                                    <div class="text-muted">
                                                        Not provided
                                                    </div>
                                                @endif

                                                @if ($item->department)
                                                    <div class="small text-muted">
                                                        {{ $item->department }}
                                                    </div>
                                                @endif

                                                @if ($item->graduation_year)
                                                    <span
                                                        class="badge text-bg-light border mt-1"
                                                    >
                                                        Class of
                                                        {{ $item->graduation_year }}
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Professional information -->
                                            <td>
                                                @if ($item->job_title)
                                                    <div class="fw-medium">
                                                        {{ $item->job_title }}
                                                    </div>
                                                @else
                                                    <div class="text-muted">
                                                        Not provided
                                                    </div>
                                                @endif

                                                @if ($item->company)
                                                    <div class="small text-muted">
                                                        <i class="bi bi-building me-1"></i>
                                                        {{ $item->company }}
                                                    </div>
                                                @endif

                                                @if ($item->location)
                                                    <div class="small text-muted">
                                                        <i class="bi bi-geo-alt me-1"></i>
                                                        {{ $item->location }}
                                                    </div>
                                                @endif
                                            </td>

                                            <!-- Active status -->
                                            <td>
                                                @if ($item->is_active)
                                                    <span
                                                        class="badge rounded-pill
                                                            bg-success-subtle text-success
                                                            border border-success-subtle"
                                                    >
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Active
                                                    </span>
                                                @else
                                                    <span
                                                        class="badge rounded-pill
                                                            bg-secondary-subtle text-secondary
                                                            border border-secondary-subtle"
                                                    >
                                                        <i class="bi bi-pause-circle me-1"></i>
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Featured status -->
                                            <td>
                                                @if ($item->is_featured)
                                                    <span
                                                        class="badge rounded-pill
                                                            bg-warning-subtle text-warning-emphasis
                                                            border border-warning-subtle"
                                                    >
                                                        <i class="bi bi-star-fill me-1"></i>
                                                        Featured
                                                    </span>
                                                @else
                                                    <span class="text-muted small">
                                                        No
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Actions -->
                                            <td class="text-end pe-4">
                                                <div
                                                    class="d-inline-flex align-items-center gap-1"
                                                >
                                                    <!-- Show -->
                                                    <a
                                                        href="{{ route(
                                                            'admin.alumni.show',
                                                            $item
                                                        ) }}"
                                                        class="btn btn-sm btn-outline-info"
                                                        title="View alumni"
                                                    >
                                                        <i class="bi bi-eye"></i>
                                                        <span class="visually-hidden">
                                                            View
                                                        </span>
                                                    </a>

                                                    <!-- Edit -->
                                                    <a
                                                        href="{{ route(
                                                            'admin.alumni.edit',
                                                            $item
                                                        ) }}"
                                                        class="btn btn-sm btn-outline-primary"
                                                        title="Edit alumni"
                                                    >
                                                        <i class="bi bi-pencil-square"></i>
                                                        <span class="visually-hidden">
                                                            Edit
                                                        </span>
                                                    </a>

                                                    <!-- Delete -->
                                                    <form
                                                        action="{{ route(
                                                            'admin.alumni.destroy',
                                                            $item
                                                        ) }}"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm(
                                                            'Are you sure you want to delete this alumni story?'
                                                        );"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete alumni"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                            <span class="visually-hidden">
                                                                Delete
                                                            </span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($alumni->hasPages())
                            <div
                                class="card-footer bg-white border-top
                                    d-flex flex-column flex-md-row
                                    justify-content-between align-items-md-center
                                    gap-3 py-3"
                            >
                                <p class="small text-muted mb-0">
                                    Showing
                                    {{ $alumni->firstItem() }}
                                    to
                                    {{ $alumni->lastItem() }}
                                    of
                                    {{ $alumni->total() }}
                                    results
                                </p>

                                <div>
                                    {{ $alumni->links() }}
                                </div>
                            </div>
                        @endif

                    @else

                        <!-- Empty state -->
                        <div class="card-body text-center py-5">
                            <div
                                class="bg-light rounded-circle d-inline-flex
                                    align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;"
                            >
                                <i class="bi bi-people text-muted fs-1"></i>
                            </div>

                            @if (request()->filled('search') || request()->filled('status'))
                                <h3 class="h5 fw-bold">
                                    No alumni found
                                </h3>

                                <p class="text-muted mb-3">
                                    No records match the selected search or filter.
                                </p>

                                <a
                                    href="{{ route('admin.alumni.index') }}"
                                    class="btn btn-outline-secondary"
                                >
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Clear Filters
                                </a>
                            @else
                                <h3 class="h5 fw-bold">
                                    No alumni stories yet
                                </h3>

                                <p class="text-muted mb-3">
                                    Add your first alumni profile and success story.
                                </p>

                                <a
                                    href="{{ route('admin.alumni.create') }}"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-person-plus-fill me-1"></i>
                                    Add Alumni Story
                                </a>
                            @endif
                        </div>

                    @endif

                </div>

            </main>
        </div>
    </div>

    <!-- Theme customizer -->
    @include('layouts.admin.themecustomize')

    <!-- Scripts -->
    @include('layouts.admin.script')

</body>
</html>