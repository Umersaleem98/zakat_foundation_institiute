@include('layouts.admin.head')

<title>{{ $pageTitle ?? 'Team Members' }} | ZFI Admin</title>

<body>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="app-wrapper">

    @include('layouts.admin.sidebar')

    <div class="main-wrapper">

        @include('layouts.admin.header')

        <main class="content">


            {{-- =========================================================
                 PAGE HEADING
            ========================================================== --}}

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



            {{-- =========================================================
                 SUCCESS MESSAGE
            ========================================================== --}}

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
                        aria-label="Close"
                    ></button>

                </div>

            @endif



            {{-- =========================================================
                 ERROR MESSAGE
            ========================================================== --}}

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
                        aria-label="Close"
                    ></button>

                </div>

            @endif



            {{-- =========================================================
                 CATEGORY NAVIGATION
            ========================================================== --}}

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <div class="d-flex flex-wrap gap-2">


                        {{-- ALL MEMBERS --}}

                        <a
                            href="{{ route('admin.teams.index') }}"
                            class="
                                btn
                                {{
                                    request()->routeIs('admin.teams.index')
                                        ? 'btn-primary'
                                        : 'btn-outline-primary'
                                }}
                            "
                        >

                            <i class="bi bi-people me-1"></i>

                            All Members

                        </a>



                        {{-- MANAGEMENT --}}

                        <a
                            href="{{ route('admin.teams.management') }}"
                            class="
                                btn
                                {{
                                    request()->routeIs('admin.teams.management')
                                        ? 'btn-primary'
                                        : 'btn-outline-primary'
                                }}
                            "
                        >

                            <i class="bi bi-person-badge me-1"></i>

                            Management

                        </a>



                        {{-- FACULTY --}}

                        <a
                            href="{{ route('admin.teams.faculty') }}"
                            class="
                                btn
                                {{
                                    request()->routeIs('admin.teams.faculty')
                                        ? 'btn-primary'
                                        : 'btn-outline-primary'
                                }}
                            "
                        >

                            <i class="bi bi-mortarboard me-1"></i>

                            Faculty

                        </a>

                    </div>

                </div>

            </div>



            {{-- =========================================================
                 SEARCH AND FILTERS
            ========================================================== --}}

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <form
                        action="{{ request()->url() }}"
                        method="GET"
                    >

                        <div class="row g-3 align-items-end">


                            {{-- SEARCH --}}

                            <div
                                class="
                                    {{
                                        request()->routeIs('admin.teams.index')
                                            ? 'col-lg-5'
                                            : 'col-lg-8'
                                    }}
                                    col-md-6
                                "
                            >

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
                                        placeholder="Search name, designation, email or phone"
                                    >

                                </div>

                            </div>



                            {{-- CATEGORY FILTER --}}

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
                                                request('category') ===
                                                'management'
                                            )
                                        >
                                            Management
                                        </option>


                                        <option
                                            value="faculty"
                                            @selected(
                                                request('category') ===
                                                'faculty'
                                            )
                                        >
                                            Faculty
                                        </option>

                                    </select>

                                </div>

                            @endif



                            {{-- STATUS FILTER --}}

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
                                            request('status') ===
                                            'active'
                                        )
                                    >
                                        Active
                                    </option>


                                    <option
                                        value="inactive"
                                        @selected(
                                            request('status') ===
                                            'inactive'
                                        )
                                    >
                                        Inactive
                                    </option>

                                </select>

                            </div>



                            {{-- FILTER BUTTONS --}}

                            <div class="col-lg-2 col-md-6">

                                <div class="d-flex gap-2">

                                    <button
                                        type="submit"
                                        class="btn btn-primary flex-grow-1"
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



            {{-- =========================================================
                 TEAM MEMBERS TABLE
            ========================================================== --}}

            <div class="card border-0 shadow-sm">


                {{-- TABLE HEADER --}}

                <div
                    class="
                        card-header
                        bg-white
                        border-bottom
                        d-flex
                        justify-content-between
                        align-items-center
                        flex-wrap
                        gap-2
                        py-3
                    "
                >

                    <div>

                        <h5 class="mb-1">
                            {{ $pageTitle ?? 'All Team Members' }}
                        </h5>


                        <small class="text-muted">

                            Showing
                            {{ $teams->firstItem() ?? 0 }}

                            to
                            {{ $teams->lastItem() ?? 0 }}

                            of
                            {{ $teams->total() }}

                            members

                        </small>

                    </div>


                    <span class="badge bg-primary rounded-pill px-3 py-2">

                        {{ $teams->total() }}

                    </span>

                </div>



                {{-- TABLE BODY --}}

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table
                            class="
                                table
                                table-hover
                                align-middle
                                mb-0
                            "
                        >

                            <thead class="table-light">

                                <tr>

                                    <th class="ps-4">
                                        #
                                    </th>

                                    <th>
                                        Member
                                    </th>

                                    <th>
                                        Category
                                    </th>

                                    <th>
                                        Designation
                                    </th>

                                    <th>
                                        Contact
                                    </th>

                                    <th class="text-center">
                                        Order
                                    </th>

                                    <th class="text-center">
                                        Status
                                    </th>

                                    <th class="text-end pe-4">
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                                @forelse ($teams as $team)

                                    <tr>


                                        {{-- =================================
                                             NUMBER
                                        ================================== --}}

                                        <td class="ps-4">

                                            {{
                                                ($teams->firstItem() ?? 1)
                                                +
                                                $loop->index
                                            }}

                                        </td>



                                        {{-- =================================
                                             MEMBER
                                        ================================== --}}

                                        <td>

                                            <div
                                                class="
                                                    d-flex
                                                    align-items-center
                                                    gap-3
                                                "
                                            >


                                                {{-- PROFILE IMAGE --}}

                                                @if (
                                                    $team->image &&
                                                    file_exists(
                                                        public_path(
                                                            'templates/images/teams/' .
                                                            $team->image
                                                        )
                                                    )
                                                )

                                                    <img
                                                        src="{{
                                                            asset(
                                                                'templates/images/teams/' .
                                                                $team->image
                                                            )
                                                        }}"
                                                        alt="{{ $team->name }}"
                                                        class="
                                                            rounded-circle
                                                            border
                                                            flex-shrink-0
                                                        "
                                                        width="52"
                                                        height="52"
                                                        loading="lazy"
                                                        style="
                                                            object-fit: cover;
                                                        "
                                                    >

                                                @else

                                                    <div
                                                        class="
                                                            rounded-circle
                                                            bg-primary-subtle
                                                            text-primary
                                                            d-flex
                                                            align-items-center
                                                            justify-content-center
                                                            fw-bold
                                                            flex-shrink-0
                                                        "
                                                        style="
                                                            width: 52px;
                                                            height: 52px;
                                                            min-width: 52px;
                                                            font-size: 18px;
                                                        "
                                                    >

                                                        {{
                                                            strtoupper(
                                                                substr(
                                                                    $team->name,
                                                                    0,
                                                                    1
                                                                )
                                                            )
                                                        }}

                                                    </div>

                                                @endif



                                                {{-- MEMBER INFORMATION --}}

                                                <div>

                                                    <h6 class="mb-1">

                                                        {{ $team->name }}

                                                    </h6>


                                                    @if ($team->email)

                                                        <small class="text-muted">

                                                            {{ $team->email }}

                                                        </small>

                                                    @elseif ($team->phone)

                                                        <small class="text-muted">

                                                            {{ $team->phone }}

                                                        </small>

                                                    @else

                                                        <small class="text-muted">

                                                            Team Member

                                                        </small>

                                                    @endif

                                                </div>

                                            </div>

                                        </td>



                                        {{-- =================================
                                             CATEGORY
                                        ================================== --}}

                                        <td>

                                            @if (
                                                $team->category ===
                                                'management'
                                            )

                                                <span
                                                    class="
                                                        badge
                                                        bg-primary-subtle
                                                        text-primary
                                                        px-2
                                                        py-2
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            bi
                                                            bi-person-badge
                                                            me-1
                                                        "
                                                    ></i>

                                                    Management

                                                </span>

                                            @elseif (
                                                $team->category ===
                                                'faculty'
                                            )

                                                <span
                                                    class="
                                                        badge
                                                        bg-info-subtle
                                                        text-info-emphasis
                                                        px-2
                                                        py-2
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            bi
                                                            bi-mortarboard
                                                            me-1
                                                        "
                                                    ></i>

                                                    Faculty

                                                </span>

                                            @else

                                                <span
                                                    class="
                                                        badge
                                                        bg-secondary-subtle
                                                        text-secondary-emphasis
                                                    "
                                                >

                                                    {{
                                                        ucfirst(
                                                            $team->category
                                                        )
                                                    }}

                                                </span>

                                            @endif

                                        </td>



                                        {{-- =================================
                                             DESIGNATION
                                        ================================== --}}

                                        <td>

                                            <div class="fw-semibold">

                                                {{ $team->designation }}

                                            </div>


                                            @if ($team->bio)

                                                <small
                                                    class="text-muted"
                                                    title="{{
                                                        strip_tags(
                                                            $team->bio
                                                        )
                                                    }}"
                                                >

                                                    {{
                                                        \Illuminate\Support\Str::limit(
                                                            strip_tags(
                                                                $team->bio
                                                            ),
                                                            55
                                                        )
                                                    }}

                                                </small>

                                            @endif

                                        </td>



                                        {{-- =================================
                                             CONTACT
                                        ================================== --}}

                                        <td>


                                            @if ($team->email)

                                                <div class="small mb-1">

                                                    <i
                                                        class="
                                                            bi
                                                            bi-envelope
                                                            me-1
                                                            text-muted
                                                        "
                                                    ></i>


                                                    <a
                                                        href="mailto:{{ $team->email }}"
                                                        class="text-decoration-none"
                                                    >

                                                        {{
                                                            \Illuminate\Support\Str::limit(
                                                                $team->email,
                                                                32
                                                            )
                                                        }}

                                                    </a>

                                                </div>

                                            @endif



                                            @if ($team->phone)

                                                <div class="small">

                                                    <i
                                                        class="
                                                            bi
                                                            bi-telephone
                                                            me-1
                                                            text-muted
                                                        "
                                                    ></i>


                                                    <a
                                                        href="tel:{{ $team->phone }}"
                                                        class="
                                                            text-decoration-none
                                                            text-muted
                                                        "
                                                    >

                                                        {{ $team->phone }}

                                                    </a>

                                                </div>

                                            @endif



                                            @if (
                                                !$team->email &&
                                                !$team->phone
                                            )

                                                <span class="text-muted">
                                                    —
                                                </span>

                                            @endif

                                        </td>



                                        {{-- =================================
                                             DISPLAY ORDER
                                        ================================== --}}

                                        <td class="text-center">

                                            <span
                                                class="
                                                    badge
                                                    bg-light
                                                    text-dark
                                                    border
                                                "
                                            >

                                                {{
                                                    $team->display_order ?? 0
                                                }}

                                            </span>

                                        </td>



                                        {{-- =================================
                                             STATUS
                                        ================================== --}}

                                        <td class="text-center">

                                            @if ($team->is_active)

                                                <span
                                                    class="
                                                        badge
                                                        bg-success
                                                        px-2
                                                        py-2
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            bi
                                                            bi-check-circle
                                                            me-1
                                                        "
                                                    ></i>

                                                    Active

                                                </span>

                                            @else

                                                <span
                                                    class="
                                                        badge
                                                        bg-secondary
                                                        px-2
                                                        py-2
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            bi
                                                            bi-x-circle
                                                            me-1
                                                        "
                                                    ></i>

                                                    Inactive

                                                </span>

                                            @endif

                                        </td>



                                        {{-- =================================
                                             ACTIONS
                                        ================================== --}}

                                        <td class="text-end pe-4">

                                            <div
                                                class="
                                                    d-inline-flex
                                                    align-items-center
                                                    gap-1
                                                "
                                            >


                                                {{-- EDIT --}}

                                                <a
                                                    href="{{
                                                        route(
                                                            'admin.teams.edit',
                                                            $team->id
                                                        )
                                                    }}"
                                                    class="
                                                        btn
                                                        btn-sm
                                                        btn-outline-primary
                                                    "
                                                    title="Edit team member"
                                                >

                                                    <i
                                                        class="
                                                            bi
                                                            bi-pencil-square
                                                        "
                                                    ></i>

                                                </a>



                                                {{-- STATUS CHANGE --}}

                                                <form
                                                    action="{{
                                                        route(
                                                            'admin.teams.status',
                                                            $team->id
                                                        )
                                                    }}"
                                                    method="POST"
                                                    class="d-inline"
                                                >

                                                    @csrf
                                                    @method('PATCH')


                                                    <input
                                                        type="hidden"
                                                        name="is_active"
                                                        value="{{
                                                            $team->is_active
                                                                ? 0
                                                                : 1
                                                        }}"
                                                    >


                                                    <button
                                                        type="submit"
                                                        class="
                                                            btn
                                                            btn-sm
                                                            {{
                                                                $team->is_active
                                                                    ? 'btn-outline-warning'
                                                                    : 'btn-outline-success'
                                                            }}
                                                        "
                                                        title="{{
                                                            $team->is_active
                                                                ? 'Deactivate'
                                                                : 'Activate'
                                                        }}"
                                                    >

                                                        @if ($team->is_active)

                                                            <i
                                                                class="
                                                                    bi
                                                                    bi-pause-circle
                                                                "
                                                            ></i>

                                                        @else

                                                            <i
                                                                class="
                                                                    bi
                                                                    bi-check-circle
                                                                "
                                                            ></i>

                                                        @endif

                                                    </button>

                                                </form>



                                                {{-- DELETE --}}

                                                <form
                                                    action="{{
                                                        route(
                                                            'admin.teams.destroy',
                                                            $team->id
                                                        )
                                                    }}"
                                                    method="POST"
                                                    class="
                                                        d-inline
                                                        delete-form
                                                    "
                                                    data-member-name="{{
                                                        $team->name
                                                    }}"
                                                >

                                                    @csrf
                                                    @method('DELETE')


                                                    <button
                                                        type="submit"
                                                        class="
                                                            btn
                                                            btn-sm
                                                            btn-outline-danger
                                                        "
                                                        title="Delete team member"
                                                    >

                                                        <i
                                                            class="
                                                                bi
                                                                bi-trash
                                                            "
                                                        ></i>

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>


                                @empty


                                    {{-- =====================================
                                         EMPTY STATE
                                    ====================================== --}}

                                    <tr>

                                        <td
                                            colspan="8"
                                            class="text-center py-5"
                                        >

                                            <div
                                                class="
                                                    d-flex
                                                    flex-column
                                                    align-items-center
                                                "
                                            >

                                                <div
                                                    class="
                                                        rounded-circle
                                                        bg-light
                                                        d-flex
                                                        align-items-center
                                                        justify-content-center
                                                        mb-3
                                                    "
                                                    style="
                                                        width: 90px;
                                                        height: 90px;
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            bi
                                                            bi-people
                                                            text-muted
                                                        "
                                                        style="
                                                            font-size: 38px;
                                                        "
                                                    ></i>

                                                </div>


                                                <h5 class="mb-2">

                                                    No Team Members Found

                                                </h5>


                                                <p
                                                    class="
                                                        text-muted
                                                        mb-3
                                                    "
                                                >

                                                    No team members match
                                                    your current search or
                                                    filter criteria.

                                                </p>


                                                <a
                                                    href="{{
                                                        route(
                                                            'admin.teams.create'
                                                        )
                                                    }}"
                                                    class="btn btn-primary"
                                                >

                                                    <i
                                                        class="
                                                            bi
                                                            bi-person-plus
                                                            me-1
                                                        "
                                                    ></i>

                                                    Add Team Member

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>



                {{-- =====================================================
                     PAGINATION
                ====================================================== --}}

                @if ($teams->hasPages())

                    <div class="card-footer bg-white py-3">

                        <div
                            class="
                                d-flex
                                justify-content-between
                                align-items-center
                                flex-wrap
                                gap-2
                            "
                        >

                            <small class="text-muted">

                                Page
                                {{ $teams->currentPage() }}

                                of
                                {{ $teams->lastPage() }}

                            </small>


                            <div>

                                {{ $teams->links() }}

                            </div>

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

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        |--------------------------------------------------------------------------
        | DELETE CONFIRMATION
        |--------------------------------------------------------------------------
        */

        const deleteForms =
            document.querySelectorAll(
                '.delete-form'
            );


        deleteForms.forEach(
            function (form) {

                form.addEventListener(
                    'submit',
                    function (event) {

                        const memberName =
                            form.dataset.memberName ||
                            'this member';


                        const confirmed =
                            confirm(
                                'Are you sure you want to delete "' +
                                memberName +
                                '"?\n\n' +
                                'This action cannot be undone.'
                            );


                        if (!confirmed) {

                            event.preventDefault();

                        }

                    }
                );

            }
        );

    }
);

</script>

</body>
</html>