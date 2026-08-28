@include('layouts.admin.head')

<title>Dashboard</title>

<body>

    @php
        $loggedInUser = auth()->user();

        $firstName = str($loggedInUser->name)->trim()->before(' ');

        $userTypeLabel = $loggedInUser->user_type->label();
    @endphp

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-wrapper">
        @include('layouts.admin.sidebar')

        <!-- ================= MAIN ================= -->
        <div class="main-wrapper">
            @include('layouts.admin.header')

            <!-- ================= CONTENT ================= -->
            <main class="content">
                <div class="page-head fade-in">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h1 class="page-title mb-0">
                                Assalamu alaikum, {{ $firstName }}
                            </h1>

                            <span class="badge rounded-pill text-bg-success">
                                {{ $userTypeLabel }}
                            </span>
                        </div>

                        <p class="page-sub">
                            Here's what's happening across ZFI's programs
                            and admissions today,
                            {{ now()->format('M d, Y') }}.
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <div class="range-toggle">
                            <button type="button" class="active">
                                Week
                            </button>

                            <button type="button">
                                Month
                            </button>

                            <button type="button">
                                Year
                            </button>
                        </div>

                        <button type="button" class="btn-outline-soft">
                            <i class="bi bi-download"></i>
                            Export
                        </button>

                        <button type="button" class="btn-accent">
                            <i class="bi bi-plus-lg"></i>
                            New Application
                        </button>
                    </div>
                </div>

                <!-- ================= STAT CARDS ================= -->
                <div class="stat-grid fade-in">
                    <!-- Students -->
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>

                            <svg class="stat-arc" viewBox="0 0 52 52">
                                <circle cx="26" cy="26" r="22" fill="none"
                                    stroke="var(--zfi-cream-100)" stroke-width="4" />

                                <circle cx="26" cy="26" r="22" fill="none" stroke="var(--accent)"
                                    stroke-width="4" stroke-linecap="round" stroke-dasharray="138"
                                    stroke-dashoffset="34" transform="rotate(-90 26 26)" />
                            </svg>
                        </div>

                        <div class="stat-value">
                            1,248
                        </div>

                        <div class="stat-label">
                            Currently Enrolled
                        </div>

                        <span class="stat-delta up">
                            <i class="bi bi-arrow-up-short"></i>
                            8.2% this term
                        </span>
                    </div>

                    <!-- Countries -->
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">
                                <i class="bi bi-globe-americas"></i>
                            </div>

                            <svg class="stat-arc" viewBox="0 0 52 52">
                                <circle cx="26" cy="26" r="22" fill="none"
                                    stroke="var(--zfi-cream-100)" stroke-width="4" />

                                <circle cx="26" cy="26" r="22" fill="none" stroke="var(--accent)"
                                    stroke-width="4" stroke-linecap="round" stroke-dasharray="138"
                                    stroke-dashoffset="60" transform="rotate(-90 26 26)" />
                            </svg>
                        </div>

                        <div class="stat-value">
                            64
                        </div>

                        <div class="stat-label">
                            Countries Represented
                        </div>

                        <span class="stat-delta up">
                            <i class="bi bi-arrow-up-short"></i>
                            3 new this year
                        </span>
                    </div>

                    <!-- Alumni -->
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">
                                <i class="bi bi-award-fill"></i>
                            </div>

                            <svg class="stat-arc" viewBox="0 0 52 52">
                                <circle cx="26" cy="26" r="22" fill="none"
                                    stroke="var(--zfi-cream-100)" stroke-width="4" />

                                <circle cx="26" cy="26" r="22" fill="none" stroke="var(--accent)"
                                    stroke-width="4" stroke-linecap="round" stroke-dasharray="138"
                                    stroke-dashoffset="20" transform="rotate(-90 26 26)" />
                            </svg>
                        </div>

                        <div class="stat-value">
                            3,560
                        </div>

                        <div class="stat-label">
                            Alumni Worldwide
                        </div>

                        <span class="stat-delta up">
                            <i class="bi bi-arrow-up-short"></i>
                            142 graduated
                        </span>
                    </div>

                    <!-- Applications -->
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">
                                <i class="bi bi-file-earmark-text-fill"></i>
                            </div>

                            <svg class="stat-arc" viewBox="0 0 52 52">
                                <circle cx="26" cy="26" r="22" fill="none"
                                    stroke="var(--zfi-cream-100)" stroke-width="4" />

                                <circle cx="26" cy="26" r="22" fill="none" stroke="var(--accent)"
                                    stroke-width="4" stroke-linecap="round" stroke-dasharray="138"
                                    stroke-dashoffset="95" transform="rotate(-90 26 26)" />
                            </svg>
                        </div>

                        <div class="stat-value">
                            327
                        </div>

                        <div class="stat-label">
                            Pending Applications
                        </div>

                        <span class="stat-delta down">
                            <i class="bi bi-arrow-down-short"></i>
                            Review by Fri
                        </span>
                    </div>
                </div>
            </main>
        </div>
    </div>


    @include('layouts.admin.themecustomize')
    @include('layouts.admin.script')
