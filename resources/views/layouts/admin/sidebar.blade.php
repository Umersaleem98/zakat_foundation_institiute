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

        <!-- ================= OVERVIEW ================= -->
        <div class="nav-section-label">
            <span>Overview</span>
        </div>

        <!-- Dashboard -->
        <a
            href="{{ route('dashboard') }}"
            class="nav-item text-decoration-none
                {{ request()->routeIs('dashboard') ? 'active' : '' }}"
        >
            <i class="bi bi-grid-1x2-fill"></i>

            <span class="label">
                Dashboard
            </span>
        </a>


        <!-- ================= ACADEMICS ================= -->
        <div class="nav-section-label">
            <span>Academics</span>
        </div>

        <!-- Students dropdown -->
        <div
            class="nav-item has-sub"
            role="button"
            tabindex="0"
            data-submenu="studentsSubmenu"
            aria-expanded="false"
        >
            <i class="bi bi-mortarboard"></i>

            <span class="label">
                Students
            </span>

            <span class="nav-badge">
                25
            </span>

            <i class="bi bi-chevron-right chev"></i>
        </div>

        <!-- Students submenu -->
        <div
            class="submenu"
            id="studentsSubmenu"
        >
            <a href="#" class="dummy-link">
                <i class="bi bi-people"></i>

                <span>
                    All Students
                </span>
            </a>

            <a href="#" class="dummy-link">
                <i class="bi bi-person-plus"></i>

                <span>
                    Add Student
                </span>
            </a>

            <a href="#" class="dummy-link">
                <i class="bi bi-person-check"></i>

                <span>
                    Active Students
                </span>
            </a>

            <a href="#" class="dummy-link">
                <i class="bi bi-folder2-open"></i>

                <span>
                    Student Records
                </span>
            </a>
        </div>


        <!-- Student Stories dropdown -->
        <div
            class="nav-item has-sub
                {{ request()->routeIs('admin.student-stories.*')
                    ? 'active'
                    : '' }}"
            role="button"
            tabindex="0"
            data-submenu="studentStoriesSubmenu"
            aria-expanded="{{
                request()->routeIs('admin.student-stories.*')
                    ? 'true'
                    : 'false'
            }}"
        >
            <i class="bi bi-camera-reels"></i>

            <span class="label">
                Student Stories
            </span>

            <i class="bi bi-chevron-right chev"></i>
        </div>

        <!-- Student Stories submenu -->
        <div
            class="submenu
                {{ request()->routeIs('admin.student-stories.*')
                    ? 'show'
                    : '' }}"
            id="studentStoriesSubmenu"
        >
            <!-- All student stories -->
            <a
                href="{{ route('admin.student-stories.index') }}"
                class="{{
                    request()->routeIs(
                        'admin.student-stories.index',
                        'admin.student-stories.edit'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-journals"></i>

                <span>
                    All Student Stories
                </span>
            </a>

            <!-- Add student story -->
            <a
                href="{{ route('admin.student-stories.create') }}"
                class="{{
                    request()->routeIs(
                        'admin.student-stories.create'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-plus-circle"></i>

                <span>
                    Add Student Story
                </span>
            </a>
        </div>


        <!-- ================= COMMUNITY ================= -->
        <div class="nav-section-label">
            <span>Community</span>
        </div>

        <!-- Alumni dropdown -->
        <div
            class="nav-item has-sub
                {{ request()->routeIs('admin.alumni.*')
                    ? 'active'
                    : '' }}"
            role="button"
            tabindex="0"
            data-submenu="alumniSubmenu"
            aria-expanded="{{
                request()->routeIs('admin.alumni.*')
                    ? 'true'
                    : 'false'
            }}"
        >
            <i class="bi bi-globe-americas"></i>

            <span class="label">
                Alumni
            </span>

            <i class="bi bi-chevron-right chev"></i>
        </div>

        <!-- Alumni submenu -->
        <div
            class="submenu
                {{ request()->routeIs('admin.alumni.*')
                    ? 'show'
                    : '' }}"
            id="alumniSubmenu"
        >
            <!-- All alumni -->
            <a
                href="{{ route('admin.alumni.index') }}"
                class="{{
                    request()->routeIs(
                        'admin.alumni.index',
                        'admin.alumni.show',
                        'admin.alumni.edit'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-people"></i>

                <span>
                    All Alumni
                </span>
            </a>

            <!-- Add alumni -->
            <a
                href="{{ route('admin.alumni.create') }}"
                class="{{
                    request()->routeIs('admin.alumni.create')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-person-plus"></i>

                <span>
                    Add Alumni Story
                </span>
            </a>

            <!-- Public alumni page -->
            <a
                href="{{ route('alumni.index') }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                <i class="bi bi-box-arrow-up-right"></i>

                <span>
                    View Alumni Page
                </span>
            </a>
        </div>


        <!-- ================= ORGANIZATION ================= -->
        <div class="nav-section-label">
            <span>Organization</span>
        </div>

        <!-- Team dropdown -->
        <div
            class="nav-item has-sub
                {{ request()->routeIs('admin.teams.*')
                    ? 'active'
                    : '' }}"
            role="button"
            tabindex="0"
            data-submenu="teamSubmenu"
            aria-expanded="{{
                request()->routeIs('admin.teams.*')
                    ? 'true'
                    : 'false'
            }}"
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
                {{ request()->routeIs('admin.teams.*')
                    ? 'show'
                    : '' }}"
            id="teamSubmenu"
        >
            <!-- All team members -->
            <a
                href="{{ route('admin.teams.index') }}"
                class="{{
                    request()->routeIs(
                        'admin.teams.index',
                        'admin.teams.show',
                        'admin.teams.edit'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-people"></i>

                <span>
                    All Team Members
                </span>
            </a>

            <!-- Management -->
            <a
                href="{{ route('admin.teams.management') }}"
                class="{{
                    request()->routeIs(
                        'admin.teams.management'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-person-badge"></i>

                <span>
                    Management
                </span>
            </a>

            <!-- Faculty -->
            <a
                href="{{ route('admin.teams.faculty') }}"
                class="{{
                    request()->routeIs(
                        'admin.teams.faculty'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-mortarboard"></i>

                <span>
                    Faculty
                </span>
            </a>

            <!-- Add team member -->
            <a
                href="{{ route('admin.teams.create') }}"
                class="{{
                    request()->routeIs('admin.teams.create')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-person-plus"></i>

                <span>
                    Add Team Member
                </span>
            </a>
        </div>

    </div>

    <!-- Sidebar footer -->
    <div class="sidebar-footer">
        <button
            type="button"
            class="collapse-btn"
            id="collapseBtn"
            aria-label="Collapse sidebar"
        >
            <i class="bi bi-layout-sidebar-inset"></i>

            <span>
                Collapse
            </span>
        </button>
    </div>

</aside>