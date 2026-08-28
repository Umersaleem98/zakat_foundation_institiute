<!-- ================= SIDEBAR ================= -->
<aside class="sidebar" id="sidebar">
    <!-- Sidebar brand -->
    <div class="sidebar-brand">
        <div class="brand-mark">
            Z
        </div>

        <div class="brand-text">
            <div class="name">
                ZFI Admin
            </div>

            <div class="sub">
                Zakat Foundation Institute
            </div>
        </div>
    </div>

    <!-- Sidebar navigation -->
    <div class="sidebar-scroll">
        <!-- Overview -->
        <div class="nav-section-label">
            <span>Overview</span>
        </div>

        <!-- Real dashboard route -->
        <a href="{{ route('dashboard') }}"
            class="nav-item text-decoration-none
                {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>

            <span class="label">
                Dashboard
            </span>
        </a>

        <!-- Academics -->
        <div class="nav-section-label">
            <span>Academics</span>
        </div>

        <!-- Students dropdown -->
        <div class="nav-item has-sub" role="button" tabindex="0" data-submenu="studentsSubmenu"
            aria-expanded="false">
            <i class="bi bi-mortarboard"></i>

            <span class="label">
                Students
            </span>

            <span class="nav-badge">
                25
            </span>

            <i class="bi bi-chevron-right chev"></i>
        </div>

        <div class="submenu" id="studentsSubmenu">
            <a href="#" class="dummy-link">
                All Students
            </a>

            <a href="#" class="dummy-link">
                Add Student
            </a>

            <a href="#" class="dummy-link">
                Active Students
            </a>

            <a href="#" class="dummy-link">
                Student Records
            </a>
        </div>

        <!-- Community -->
        <div class="nav-section-label">
            <span>Community</span>
        </div>

        <!-- Alumni dropdown -->
        <div class="nav-item has-sub" role="button" tabindex="0" data-submenu="alumniSubmenu" aria-expanded="false">
            <i class="bi bi-globe-americas"></i>

            <span class="label">
                Alumni
            </span>

            <i class="bi bi-chevron-right chev"></i>
        </div>

        <div class="submenu" id="alumniSubmenu">
            <a href="#" class="dummy-link">
                Alumni Directory
            </a>

            <a href="#" class="dummy-link">
                Alumni Events
            </a>

            <a href="#" class="dummy-link">
                Alumni Network
            </a>
        </div>

        <!-- Organization -->
        <div class="nav-section-label">
            <span>Organization</span>
        </div>

      <!-- Team dropdown -->
<div
    class="nav-item has-sub
        {{ request()->routeIs('admin.teams.*') ? 'active' : '' }}"
    role="button"
    tabindex="0"
    data-submenu="teamSubmenu"
    aria-expanded="{{ request()->routeIs('admin.teams.*') ? 'true' : 'false' }}"
>
    <i class="bi bi-person-workspace"></i>

    <span class="label">
        Team
    </span>

    <i class="bi bi-chevron-right chev"></i>
</div>

<!-- Team submenu -->
<div
    class="submenu
        {{ request()->routeIs('admin.teams.*') ? 'show' : '' }}"
    id="teamSubmenu"
>
    <!-- All team members -->
    <a
        href="{{ route('admin.teams.index') }}"
        class="{{ request()->routeIs('admin.teams.index') ? 'active' : '' }}"
    >
        <i class="bi bi-people"></i>

        <span>All Team Members</span>
    </a>

    <!-- Management team -->
    <a
        href="{{ route('admin.teams.management') }}"
        class="{{ request()->routeIs('admin.teams.management') ? 'active' : '' }}"
    >
        <i class="bi bi-person-badge"></i>

        <span>Management</span>
    </a>

    <!-- Faculty team -->
    <a
        href="{{ route('admin.teams.faculty') }}"
        class="{{ request()->routeIs('admin.teams.faculty') ? 'active' : '' }}"
    >
        <i class="bi bi-mortarboard"></i>

        <span>Faculty</span>
    </a>

    <!-- Add team member -->
    <a
        href="{{ route('admin.teams.create') }}"
        class="{{ request()->routeIs('admin.teams.create') ? 'active' : '' }}"
    >
        <i class="bi bi-person-plus"></i>

        <span>Add Team Member</span>
    </a>
</div>
    </div>

    <!-- Sidebar footer -->
    <div class="sidebar-footer">
        <button type="button" class="collapse-btn" id="collapseBtn" aria-label="Collapse sidebar">
            <i class="bi bi-layout-sidebar-inset"></i>

            <span>Collapse</span>
        </button>
    </div>
</aside>
