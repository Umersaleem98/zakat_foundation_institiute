<style>
.profile-chip {
    appearance: none;
    font-family: inherit;
    color: inherit;
    background: transparent;
    cursor: pointer;
}

.profile-chip:focus {
    outline: none;
}

.profile-chip:focus-visible {
    box-shadow: 0 0 0 3px var(--accent-tint);
}</style>
@php
    $loggedInUser = auth()->user();

    $userInitials = collect(
        preg_split('/\s+/', trim($loggedInUser->name))
    )
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    $userTypeLabel = $loggedInUser->user_type->label();
@endphp

<!-- TOPBAR -->
<header class="topbar">
    <div class="topbar-left">
        <!-- Mobile sidebar button -->
        <button
            type="button"
            class="icon-btn d-lg-none"
            id="mobileToggle"
            aria-label="Open sidebar"
        >
            <i class="bi bi-list"></i>
        </button>

        <!-- Desktop sidebar collapse -->
        <button
            type="button"
            class="icon-btn d-none d-lg-flex"
            id="collapseBtnTop"
            aria-label="Collapse sidebar"
        >
            <i class="bi bi-layout-sidebar"></i>
        </button>

        <!-- Breadcrumb -->
        <div class="d-none d-md-block">
            <div class="breadcrumb-mini">
                Academics /
                <span class="current">
                    Dashboard
                </span>
            </div>
        </div>

        <!-- Search -->
        <div class="search-box d-none d-md-block">
            <i class="bi bi-search"></i>

            <input
                type="search"
                placeholder="Search applicants, programs, partners…"
                aria-label="Search"
            >
        </div>
    </div>

    <div class="topbar-right">
        <!-- Theme customizer -->
        <button
            type="button"
            class="icon-btn"
            id="customizerBtn"
            title="Theme customizer"
            aria-label="Open theme customizer"
        >
            <i class="bi bi-palette"></i>
        </button>

        <!-- Dark mode -->
        <button
            type="button"
            class="icon-btn"
            id="darkModeBtn"
            title="Toggle dark mode"
            aria-label="Toggle dark mode"
        >
            <i class="bi bi-moon-stars"></i>
        </button>

        <!-- Notifications -->
        <div class="dropdown">
            <button
                type="button"
                class="icon-btn position-relative"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                aria-label="Notifications"
            >
                <i class="bi bi-bell"></i>
                <span class="notif-dot"></span>
            </button>

            <ul
                class="dropdown-menu dropdown-menu-end p-2"
                style="width: 300px;"
            >
                <li class="px-2 py-1 fw-bold small">
                    Notifications
                </li>

                <li>
                    <a
                        class="dropdown-item small rounded-2 py-2"
                        href="#"
                    >
                        New application — Amina Yusuf (Fellowship)
                    </a>
                </li>

                <li>
                    <a
                        class="dropdown-item small rounded-2 py-2"
                        href="#"
                    >
                        Interview scheduled — MA Cohort 12
                    </a>
                </li>

                <li>
                    <a
                        class="dropdown-item small rounded-2 py-2"
                        href="#"
                    >
                        Partner MOU renewed — NAMA Foundation
                    </a>
                </li>
            </ul>
        </div>

        <!-- Authenticated user profile -->
        <div class="dropdown">
            <button
                type="button"
                class="profile-chip border-0"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <div class="avatar">
                    {{ $userInitials ?: 'U' }}
                </div>

                <div class="d-none d-sm-block text-start">
                    <div class="pname">
                        {{ $loggedInUser->name }}
                    </div>

                    <div class="prole">
                        {{ $userTypeLabel }}
                    </div>
                </div>

                <i
                    class="bi bi-chevron-down small text-muted d-none d-sm-block"
                ></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <!-- User information -->
                <li class="px-3 py-2">
                    <div class="fw-semibold">
                        {{ $loggedInUser->name }}
                    </div>

                    <div class="small text-muted text-break">
                        {{ $loggedInUser->email }}
                    </div>

                    <span class="badge bg-success mt-2">
                        {{ $userTypeLabel }}
                    </span>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <!-- Profile -->
                <li>
                    <a
                        class="dropdown-item"
                        href="#"
                    >
                        <i class="bi bi-person me-2"></i>
                        My Profile
                    </a>
                </li>

                <!-- Settings -->
                <li>
                    <a
                        class="dropdown-item"
                        href="#"
                    >
                        <i class="bi bi-gear me-2"></i>
                        Account Settings
                    </a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <!-- Secure logout -->
                <li>
                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="m-0"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="dropdown-item text-danger"
                        >
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Sign Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>