@include('layouts.home.head', ['pageStyle' => 'pages-templates-about-faculty.css'])

<title>Our Faculty | Zakat Foundation Institute</title>






</head>
<body class="zfi-site">

@include('layouts.home.header')



<main id="main-content">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    @include('layouts.home.page-header', ['page' => 'about-faculty'])



    {{-- =========================================================
         FACULTY DIRECTORY
    ========================================================== --}}

    <section
        class="zfi-section zfi-bg-light"
        id="faculty-members"
    >

        <div class="container">

            <div class="zfi-section-heading">

                


                <h2 class="zfi-section-title">
                    Meet Our Faculty
                </h2>


                <p class="zfi-section-description">
                    Meet the scholars and practitioners contributing
                    to teaching, research, academic development,
                    and professional learning at Zakat Foundation
                    Institute.
                </p>

            </div>


            <div class="zfi-faculty-grid">

                <div class="row">

                    @forelse ($facultyTeams as $faculty)

                        <div
                            class="
                                col-xl-4
                                col-lg-4
                                col-md-6
                                col-12
                                mb-4
                                zfi-faculty-column
                            "
                        >

                            <article class="zfi-faculty-card">


                                {{-- FACULTY IMAGE --}}

                                <div class="zfi-faculty-image-wrapper">

                                    @if ($faculty->image)

                                        <img
                                            src="{{ \App\Support\SiteAsset::url('templates/images/teams/' . $faculty->image) }}"
                                            alt="{{ $faculty->name }}"
                                            class="zfi-faculty-image"
                                            loading="lazy"
                                         decoding="async">

                                    @else

                                        <div class="zfi-faculty-placeholder">

                                            <i
                                                class="fa fa-user"
                                                aria-hidden="true"
                                            ></i>

                                        </div>

                                    @endif


                                    <span
                                        class="zfi-faculty-view-icon"
                                        aria-hidden="true"
                                    >

                                        <i class="fa fa-eye"></i>

                                    </span>

                                </div>


                                {{-- FACULTY CONTENT --}}

                                <div class="zfi-faculty-content">

                                    @if ($faculty->designation)

                                        <span class="zfi-faculty-role">
                                            {{ $faculty->designation }}
                                        </span>

                                    @endif


                                    <h3>
                                        {{ $faculty->name }}
                                    </h3>


                                    @if ($faculty->bio)

                                        <p class="zfi-faculty-summary">

                                            {{
                                                \Illuminate\Support\Str::limit(
                                                    strip_tags($faculty->bio),
                                                    160
                                                )
                                            }}

                                        </p>

                                    @else

                                        <p class="zfi-faculty-summary">
                                            {{ $faculty->name }}
                                            contributes to ZFI's academic
                                            community through teaching,
                                            research, scholarship, and
                                            professional development.
                                        </p>

                                    @endif


                                    {{-- OPTIONAL CONTACT INFO --}}

                                    @if ($faculty->email || $faculty->phone)

                                        <div class="zfi-faculty-card-meta">

                                            @if ($faculty->email)

                                                <div class="zfi-faculty-card-meta-item">

                                                    <i
                                                        class="fa fa-envelope"
                                                        aria-hidden="true"
                                                    ></i>

                                                    <span>
                                                        {{ $faculty->email }}
                                                    </span>

                                                </div>

                                            @endif


                                            @if ($faculty->phone)

                                                <div class="zfi-faculty-card-meta-item">

                                                    <i
                                                        class="fa fa-phone"
                                                        aria-hidden="true"
                                                    ></i>

                                                    <span>
                                                        {{ $faculty->phone }}
                                                    </span>

                                                </div>

                                            @endif

                                        </div>

                                    @endif


                                    {{-- VIEW PROFILE --}}

                                    <div class="zfi-faculty-card-footer">

                                        <button
                                            type="button"
                                            class="zfi-view-profile-button"
                                            data-faculty-open
                                            data-faculty-modal="zfi-faculty-modal-{{ $faculty->id }}"
                                        >

                                            View Profile

                                            <i
                                                class="fa fa-arrow-right"
                                                aria-hidden="true"
                                            ></i>

                                        </button>

                                    </div>

                                </div>

                            </article>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="zfi-faculty-empty">

                                <i
                                    class="fa fa-users"
                                    aria-hidden="true"
                                ></i>


                                <h3>
                                    Faculty Profiles Coming Soon
                                </h3>


                                <p>
                                    Our faculty information will be
                                    available soon.
                                </p>

                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </section>

</main>



{{-- =============================================================
     FACULTY PROFILE MODALS
============================================================= --}}

@foreach ($facultyTeams as $faculty)

    <div
        class="zfi-faculty-modal"
        id="zfi-faculty-modal-{{ $faculty->id }}"
        aria-hidden="true"
    >

        {{-- BACKDROP --}}

        <div
            class="zfi-faculty-modal-backdrop"
            data-faculty-close
        ></div>


        <div
            class="zfi-faculty-modal-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="zfi-faculty-name-{{ $faculty->id }}"
            tabindex="-1"
        >


            {{-- =================================================
                 TOOLBAR
            ================================================== --}}

            <div class="zfi-modal-toolbar">

                <div class="zfi-modal-toolbar-title">

                    <span class="zfi-modal-toolbar-icon">

                        <i
                            class="fa fa-graduation-cap"
                            aria-hidden="true"
                        ></i>

                    </span>


                    <div class="zfi-modal-toolbar-text">

                        <span>
                            ZFI Academic Faculty
                        </span>

                        <strong>
                            Faculty Profile
                        </strong>

                    </div>

                </div>


                <button
                    type="button"
                    class="zfi-modal-close"
                    data-faculty-close
                    aria-label="Close faculty profile"
                >

                    <i
                        class="fa fa-times"
                        aria-hidden="true"
                    ></i>

                </button>

            </div>



            {{-- =================================================
                 SCROLLABLE AREA
            ================================================== --}}

            <div class="zfi-modal-scroll">


                {{-- =================================================
                     PROFILE HERO
                ================================================== --}}

                <section class="zfi-modal-hero">


                    {{-- PHOTO --}}

                    <div class="zfi-modal-photo">

                        @if ($faculty->image)

                            <img
                                src="{{ \App\Support\SiteAsset::url('templates/images/teams/' . $faculty->image) }}"
                                alt="{{ $faculty->name }}"
                             loading="lazy" decoding="async">

                        @else

                            <i
                                class="fa fa-user"
                                aria-hidden="true"
                            ></i>

                        @endif

                    </div>


                    {{-- PROFILE IDENTITY --}}

                    <div class="zfi-modal-hero-content">

                        @if ($faculty->designation)

                            <span class="zfi-modal-role">
                                {{ $faculty->designation }}
                            </span>

                        @endif


                        <h2
                            id="zfi-faculty-name-{{ $faculty->id }}"
                        >
                            {{ $faculty->name }}
                        </h2>


                        @if ($faculty->bio)

                            <p class="zfi-modal-intro">

                                {{
                                    \Illuminate\Support\Str::limit(
                                        strip_tags($faculty->bio),
                                        230
                                    )
                                }}

                            </p>

                        @endif


                        {{-- ACTIONS --}}

                        @if ($faculty->email || $faculty->phone)

                            <div class="zfi-modal-actions">

                                @if ($faculty->email)

                                    <a
                                        href="mailto:{{ $faculty->email }}"
                                        class="
                                            zfi-modal-action
                                            zfi-modal-action-primary
                                        "
                                    >

                                        <i
                                            class="fa fa-envelope"
                                            aria-hidden="true"
                                        ></i>

                                        Email

                                    </a>

                                @endif


                                @if ($faculty->phone)

                                    <a
                                        href="tel:{{ $faculty->phone }}"
                                        class="zfi-modal-action"
                                    >

                                        <i
                                            class="fa fa-phone"
                                            aria-hidden="true"
                                        ></i>

                                        Call

                                    </a>

                                @endif

                            </div>

                        @endif

                    </div>

                </section>



                {{-- =================================================
                     PROFILE CONTENT
                ================================================== --}}

                <div class="zfi-modal-content-layout">


                    {{-- BIOGRAPHY --}}

                    <div class="zfi-modal-main">

                        <div class="zfi-modal-section-heading">

                            <span class="zfi-modal-section-icon">

                                <i
                                    class="fa fa-user"
                                    aria-hidden="true"
                                ></i>

                            </span>


                            <div>

                                <h3>
                                    About {{ $faculty->name }}
                                </h3>

                                <span>
                                    Academic and professional biography
                                </span>

                            </div>

                        </div>


                        @if ($faculty->bio)

                            <div class="zfi-modal-bio">

                                {!! nl2br(e($faculty->bio)) !!}

                            </div>

                        @else

                            <div class="zfi-modal-bio">

                                <p>
                                    Additional faculty biography
                                    information will be available soon.
                                </p>

                            </div>

                        @endif

                    </div>



                    {{-- =================================================
                         SIDEBAR
                    ================================================== --}}

                    <aside class="zfi-modal-sidebar">


                        {{-- ACADEMIC PROFILE --}}

                        @if ($faculty->designation)

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-university"
                                        aria-hidden="true"
                                    ></i>

                                    Academic Profile

                                </div>


                                <div class="zfi-profile-detail">

                                    <span class="zfi-profile-detail-icon">

                                        <i
                                            class="fa fa-id-badge"
                                            aria-hidden="true"
                                        ></i>

                                    </span>


                                    <div class="zfi-profile-detail-content">

                                        <span>
                                            Designation
                                        </span>

                                        <strong>
                                            {{ $faculty->designation }}
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- CONTACT INFORMATION --}}

                        @if ($faculty->email || $faculty->phone)

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-address-card"
                                        aria-hidden="true"
                                    ></i>

                                    Contact Information

                                </div>


                                @if ($faculty->email)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-envelope"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Email
                                            </span>

                                            <strong>

                                                <a
                                                    href="mailto:{{ $faculty->email }}"
                                                >
                                                    {{ $faculty->email }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif


                                @if ($faculty->phone)

                                    <div class="zfi-profile-detail">

                                        <span class="zfi-profile-detail-icon">

                                            <i
                                                class="fa fa-phone"
                                                aria-hidden="true"
                                            ></i>

                                        </span>


                                        <div class="zfi-profile-detail-content">

                                            <span>
                                                Phone
                                            </span>

                                            <strong>

                                                <a
                                                    href="tel:{{ $faculty->phone }}"
                                                >
                                                    {{ $faculty->phone }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        @endif



                        {{-- PROFESSIONAL NETWORKS --}}

                        @if (
                            $faculty->linkedin_url ||
                            $faculty->facebook_url
                        )

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-share-alt"
                                        aria-hidden="true"
                                    ></i>

                                    Professional Networks

                                </div>


                                <div class="zfi-modal-socials">

                                    @if ($faculty->linkedin_url)

                                        <a
                                            href="{{ $faculty->linkedin_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="{{ $faculty->name }} LinkedIn"
                                            title="LinkedIn"
                                        >

                                            <i
                                                class="fab fa-linkedin-in"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    @endif


                                    @if ($faculty->facebook_url)

                                        <a
                                            href="{{ $faculty->facebook_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="{{ $faculty->name }} Facebook"
                                            title="Facebook"
                                        >

                                            <i
                                                class="fab fa-facebook-f"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    @endif

                                </div>

                            </div>

                        @endif

                    </aside>

                </div>



                {{-- =================================================
                     MODAL FOOTER
                ================================================== --}}

                <div class="zfi-modal-footer">

                    <div class="zfi-modal-footer-note">

                        <i
                            class="fa fa-graduation-cap"
                            aria-hidden="true"
                        ></i>

                        <span>
                            Zakat Foundation Institute
                            Academic Faculty Directory
                        </span>

                    </div>


                    <button
                        type="button"
                        class="zfi-modal-footer-close"
                        data-faculty-close
                    >
                        Close Profile
                    </button>

                </div>

            </div>

        </div>

    </div>

@endforeach


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')



{{-- =============================================================
     FACULTY PROFILE MODAL JAVASCRIPT
============================================================= --}}

@include('layouts.home.page-scripts.pages-templates-about-faculty-0')

</body>
</html>