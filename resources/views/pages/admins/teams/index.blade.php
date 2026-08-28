@include('layouts.admin.head')

<title>{{ $pageTitle ?? 'Team Members' }} | ZFI Admin</title>

<body>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="app-wrapper">

    @include('layouts.admin.sidebar')

    <div class="main-wrapper">

        @include('layouts.admin.header')

        <main class="content">

            <!-- Page heading -->
            <div class="page-head fade-in mb-4">
                <div>
                    <h2 class="mb-1">
                        {{ $pageTitle ?? 'Team Members' }}
                    </h2>

                    <p class="text-muted mb-0">
                        Manage management and faculty team members.
                    </p>
                </div>

                <a
                    href="{{ route('admin.teams.create') }}"
                    class="btn btn-primary"
                >
                    <i class="bi bi-person-plus me-1"></i>
                    Add Team Member
                </a>
            </div>

            <!-- Success message -->
            @if (session('success'))
                <div
                    class="alert alert-success alert-dismissible fade show"
                    role="alert"
                >
                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>
                </div>
            @endif

            <!-- Error message -->
            @if (session('error'))
                <div
                    class="alert alert-danger alert-dismissible fade show"
                    role="alert"
                >
                    <i class="bi bi-exclamation-circle-fill me-2"></i>

                    {{ session('error') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>
                </div>
            @endif

            <!-- Category navigation -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">

                        <a
                            href="{{ route('admin.teams.index') }}"
                            class="btn
                                {{ request()->routeIs('admin.teams.index')
                                    ? 'btn-primary'
                                    : 'btn-outline-primary' }}"
                        >
                            <i class="bi bi-people me-1"></i>
                            All Members
                        </a>

                        <a
                            href="{{ route('admin.teams.management') }}"
                            class="btn
                                {{ request()->routeIs('admin.teams.management')
                                    ? 'btn-primary'
                                    : 'btn-outline-primary' }}"
                        >
                            <i class="bi bi-person-badge me-1"></i>
                            Management
                        </a>

                        <a
                            href="{{ route('admin.teams.faculty') }}"
                            class="btn
                                {{ request()->routeIs('admin.teams.faculty')
                                    ? 'btn-primary'
                                    : 'btn-outline-primary' }}"
                        >
                            <i class="bi bi-mortarboard me-1"></i>
                            Faculty
                        </a>

                    </div>
                </div>
            </div>

            <!-- Search and filters -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <form
                        action="{{ request()->url() }}"
                        method="GET"
                    >
                        <div class="row g-3 align-items-end">

                            <!-- Search -->
                            <div class="col-lg-5 col-md-6">
                                <label
                                    for="search"
                                    class="form-label"
                                >
                                    Search Team Members
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>

                                    <input
                                        type="text"
                                        name="search"
                                        id="search"
                                        value="{{ request('search') }}"
                                        class="form-control"
                                        placeholder="Name, designation or department"
                                    >
                                </div>
                            </div>

                            <!-- Category -->
                            @if (request()->routeIs('admin.teams.index'))
                                <div class="col-lg-3 col-md-6">
                                    <label
                                        for="category"
                                        class="form-label"
                                    >
                                        Category
                                    </label>

                                    <select
                                        name="category"
                                        id="category"
                                        class="form-select"
                                    >
                                        <option value="">
                                            All Categories
                                        </option>

                                        <option
                                            value="management"
                                            @selected(
                                                request('category') === 'management'
                                            )
                                        >
                                            Management
                                        </option>

                                        <option
                                            value="faculty"
                                            @selected(
                                                request('category') === 'faculty'
                                            )
                                        >
                                            Faculty
                                        </option>
                                    </select>
                                </div>
                            @endif

                            <!-- Status -->
                            @if (request()->routeIs('admin.teams.index'))
                                <div class="col-lg-2 col-md-6">
                                    <label
                                        for="status"
                                        class="form-label"
                                    >
                                        Status
                                    </label>

                                    <select
                                        name="status"
                                        id="status"
                                        class="form-select"
                                    >
                                        <option value="">
                                            All Status
                                        </option>

                                        <option
                                            value="active"
                                            @selected(
                                                request('status') === 'active'
                                            )
                                        >
                                            Active
                                        </option>

                                        <option
                                            value="inactive"
                                            @selected(
                                                request('status') === 'inactive'
                                            )
                                        >
                                            Inactive
                                        </option>
                                    </select>
                                </div>
                            @endif

                            <!-- Buttons -->
                            <div class="col-lg-2 col-md-6">
                                <div class="d-flex gap-2">
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                    >
                                        <i class="bi bi-funnel me-1"></i>
                                        Filter
                                    </button>

                                    <a
                                        href="{{ request()->url() }}"
                                        class="btn btn-outline-secondary"
                                        title="Reset filters"
                                    >
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

            <!-- Team members table -->
            <div class="card border-0 shadow-sm">

                <div
                    class="card-header bg-white border-bottom
                        d-flex justify-content-between
                        align-items-center py-3"
                >
                    <div>
                        <h5 class="mb-1">
                            {{ $pageTitle ?? 'All Team Members' }}
                        </h5>

                        <small class="text-muted">
                            Showing {{ $teams->firstItem() ?? 0 }}
                            to {{ $teams->lastItem() ?? 0 }}
                            of {{ $teams->total() }} members
                        </small>
                    </div>

                    <span class="badge bg-primary rounded-pill">
                        {{ $teams->total() }}
                    </span>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Member</th>
                                    <th>Category</th>
                                    <th>Designation</th>
                                    <th>Contact</th>
                                    <th class="text-center">Order</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($teams as $team)
                                    <tr>

                                        <!-- Number -->
                                        <td class="ps-4">
                                            {{ $teams->firstItem() + $loop->index }}
                                        </td>

                                        <!-- Image and member name -->
                                        <td>
                                            <div
                                                class="d-flex
                                                    align-items-center gap-3"
                                            >
                                                @if (
                                                    $team->image &&
                                                    file_exists(
                                                        public_path(
                                                            'template/images/teams/' .
                                                            $team->image
                                                        )
                                                    )
                                                )
                                                    <img
                                                        src="{{ asset(
                                                            'template/images/teams/' .
                                                            $team->image
                                                        ) }}"
                                                        alt="{{ $team->name }}"
                                                        class="rounded-circle border"
                                                        width="52"
                                                        height="52"
                                                        style="object-fit: cover;"
                                                    >
                                                @else
                                                    <div
                                                        class="rounded-circle
                                                            bg-primary-subtle
                                                            text-primary
                                                            d-flex
                                                            align-items-center
                                                            justify-content-center
                                                            fw-bold"
                                                        style="
                                                            width: 52px;
                                                            height: 52px;
                                                            min-width: 52px;
                                                        "
                                                    >
                                                        {{ strtoupper(
                                                            substr($team->name, 0, 1)
                                                        ) }}
                                                    </div>
                                                @endif

                                                <div>
                                                    <h6 class="mb-1">
                                                        {{ $team->name }}
                                                    </h6>

                                                    @if ($team->qualification)
                                                        <small class="text-muted">
                                                            {{ $team->qualification }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td>
                                            @if ($team->category === 'management')
                                                <span
                                                    class="badge
                                                        bg-primary-subtle
                                                        text-primary"
                                                >
                                                    <i
                                                        class="bi
                                                            bi-person-badge me-1"
                                                    ></i>
                                                    Management
                                                </span>
                                            @else
                                                <span
                                                    class="badge
                                                        bg-info-subtle
                                                        text-info-emphasis"
                                                >
                                                    <i
                                                        class="bi
                                                            bi-mortarboard me-1"
                                                    ></i>
                                                    Faculty
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Designation -->
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $team->designation }}
                                            </div>

                                            @if ($team->department)
                                                <small class="text-muted">
                                                    {{ $team->department }}
                                                </small>
                                            @endif
                                        </td>

                                        <!-- Contact -->
                                        <td>
                                            @if ($team->email)
                                                <div class="small mb-1">
                                                    <i
                                                        class="bi
                                                            bi-envelope me-1"
                                                    ></i>

                                                    <a
                                                        href="mailto:{{ $team->email }}"
                                                        class="text-decoration-none"
                                                    >
                                                        {{ $team->email }}
                                                    </a>
                                                </div>
                                            @endif

                                            @if ($team->phone)
                                                <div class="small text-muted">
                                                    <i
                                                        class="bi
                                                            bi-telephone me-1"
                                                    ></i>

                                                    {{ $team->phone }}
                                                </div>
                                            @endif

                                            @if (!$team->email && !$team->phone)
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>

                                        <!-- Display order -->
                                        <td class="text-center">
                                            <span
                                                class="badge bg-light
                                                    text-dark border"
                                            >
                                                {{ $team->display_order }}
                                            </span>
                                        </td>

                                        <!-- Status -->
                                        <td class="text-center">
                                            @if ($team->is_active)
                                                <span class="badge bg-success">
                                                    <i
                                                        class="bi
                                                            bi-check-circle me-1"
                                                    ></i>
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i
                                                        class="bi
                                                            bi-x-circle me-1"
                                                    ></i>
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td class="text-end pe-4">
                                            <div class="d-inline-flex gap-1">

                                                <!-- Edit -->
                                                <a
                                                    href="{{ route(
                                                        'admin.teams.edit',
                                                        $team->id
                                                    ) }}"
                                                    class="btn btn-sm
                                                        btn-outline-primary"
                                                    title="Edit team member"
                                                >
                                                    <i
                                                        class="bi
                                                            bi-pencil-square"
                                                    ></i>
                                                </a>

                                                <!-- Change status -->
                                                <form
                                                    action="{{ route(
                                                        'admin.teams.status',
                                                        $team->id
                                                    ) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <input
                                                        type="hidden"
                                                        name="is_active"
                                                        value="{{ $team->is_active
                                                            ? 0
                                                            : 1 }}"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm
                                                            {{ $team->is_active
                                                                ? 'btn-outline-warning'
                                                                : 'btn-outline-success' }}"
                                                        title="{{ $team->is_active
                                                            ? 'Deactivate'
                                                            : 'Activate' }}"
                                                    >
                                                        @if ($team->is_active)
                                                            <i
                                                                class="bi
                                                                    bi-pause-circle"
                                                            ></i>
                                                        @else
                                                            <i
                                                                class="bi
                                                                    bi-check-circle"
                                                            ></i>
                                                        @endif
                                                    </button>
                                                </form>

                                                <!-- Delete -->
                                                <form
                                                    action="{{ route(
                                                        'admin.teams.destroy',
                                                        $team->id
                                                    ) }}"
                                                    method="POST"
                                                    class="d-inline delete-form"
                                                    data-member-name="{{ $team->name }}"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm
                                                            btn-outline-danger"
                                                        title="Delete team member"
                                                    >
                                                        <i
                                                            class="bi
                                                                bi-trash"
                                                        ></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td
                                            colspan="8"
                                            class="text-center py-5"
                                        >
                                            <i
                                                class="bi bi-people
                                                    display-4 text-muted"
                                            ></i>

                                            <h5 class="mt-3">
                                                No team members found
                                            </h5>

                                            <p class="text-muted">
                                                Add your first team member.
                                            </p>

                                            <a
                                                href="{{ route(
                                                    'admin.teams.create'
                                                ) }}"
                                                class="btn btn-primary"
                                            >
                                                <i
                                                    class="bi
                                                        bi-person-plus me-1"
                                                ></i>
                                                Add Team Member
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>

                    </div>
                </div>

                <!-- Pagination -->
                @if ($teams->hasPages())
                    <div class="card-footer bg-white py-3">
                        <div class="d-flex justify-content-end">
                            {{ $teams->links() }}
                        </div>
                    </div>
                @endif

            </div>

        </main>
    </div>
</div>

@include('layouts.admin.themecustomize')
@include('layouts.admin.script')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteForms =
            document.querySelectorAll('.delete-form');

        deleteForms.forEach(function (form) {
            form.addEventListener('submit', function (event) {
                const memberName =
                    form.dataset.memberName || 'this member';

                const confirmed = confirm(
                    'Are you sure you want to delete ' +
                    memberName +
                    '?'
                );

                if (!confirmed) {
                    event.preventDefault();
                }
            });
        });
    });
</script>

</body>
</html>