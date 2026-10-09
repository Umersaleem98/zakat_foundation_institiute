@include('layouts.home.head', ['pageStyle' => 'pages-templates-about-management.css'])

<title>Our Management | Zakat Foundation Institute</title>






</head>
<body class="zfi-site">

@include('layouts.home.header')



<main id="main-content">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    @include('layouts.home.page-header', ['page' => 'about-management'])



    {{-- =========================================================
         FEATURED LEADER
    ========================================================== --}}

    @if ($featuredLeader)

        <section class="zfi-section zfi-bg-white">

            <div class="container">

                <div class="zfi-section-heading">

                    

                    <h2 class="zfi-section-title">
                        Leadership With Purpose
                    </h2>

                    <p class="zfi-section-description">
                        Our leadership combines professional expertise,
                        institutional experience, and a strong commitment
                        to education, research, humanitarian service,
                        and sustainable development.
                    </p>

                </div>


                <article class="zfi-featured-card">

                    <div class="row no-gutters align-items-stretch">


                        {{-- IMAGE --}}

                        <div class="col-lg-5">

                            <div class="zfi-featured-image-wrapper">

                                @if ($featuredLeader->image)

                                    <img
                                        src="{{ \App\Support\SiteAsset::url('templates/images/teams/' . $featuredLeader->image) }}"
                                        alt="{{ $featuredLeader->name }}"
                                        class="zfi-featured-image"
                                     loading="lazy" decoding="async">

                                @else

                                    <div class="zfi-image-placeholder">

                                        <i
                                            class="fa fa-user"
                                            aria-hidden="true"
                                        ></i>

                                    </div>

                                @endif

                            </div>

                        </div>


                        {{-- CONTENT --}}

                        <div class="col-lg-7">

                            <div class="zfi-featured-content">

                                @if ($featuredLeader->designation)

                                    <span class="zfi-leader-designation">
                                        {{ $featuredLeader->designation }}
                                    </span>

                                @endif


                                <h2>
                                    {{ $featuredLeader->name }}
                                </h2>


                                @if ($featuredLeader->bio)

                                    <p class="zfi-featured-bio">

                                        {{
                                            \Illuminate\Support\Str::limit(
                                                strip_tags($featuredLeader->bio),
                                                500
                                            )
                                        }}

                                    </p>

                                @endif


                                <button
                                    type="button"
                                    class="zfi-view-profile-button"
                                    data-profile-open
                                    data-profile-modal="zfi-profile-modal-{{ $featuredLeader->id }}"
                                >

                                    View Full Profile

                                    <i
                                        class="fa fa-arrow-right"
                                        aria-hidden="true"
                                    ></i>

                                </button>

                            </div>

                        </div>

                    </div>

                </article>

            </div>

        </section>

    @endif



    {{-- =========================================================
         MANAGEMENT TEAM
    ========================================================== --}}

    <section class="zfi-section zfi-bg-light">

        <div class="container">

            <div class="zfi-section-heading">

                


                <h2 class="zfi-section-title">
                    Meet Our Leadership Team
                </h2>


                <p class="zfi-section-description">
                    Meet the professionals supporting ZFI's academic
                    programs, administration, research, student services,
                    professional development, digital operations,
                    and institutional growth.
                </p>

            </div>


            @if ($managementMembers->isNotEmpty())

                <div class="zfi-management-grid">

                    <div class="row">

                        @foreach ($managementMembers as $member)

                            <div
                                class="
                                    col-xl-4
                                    col-lg-4
                                    col-md-6
                                    col-12
                                    mb-4
                                    zfi-team-column
                                "
                            >

                                <article class="zfi-team-card">


                                    {{-- IMAGE --}}

                                    <div class="zfi-team-image-wrapper">

                                        @if ($member->image)

                                            <img
                                                src="{{ \App\Support\SiteAsset::url('templates/images/teams/' . $member->image) }}"
                                                alt="{{ $member->name }}"
                                                class="zfi-team-image"
                                                loading="lazy"
                                             decoding="async">

                                        @else

                                            <div class="zfi-team-image-placeholder">

                                                <i
                                                    class="fa fa-user"
                                                    aria-hidden="true"
                                                ></i>

                                            </div>

                                        @endif


                                        <span
                                            class="zfi-card-view-icon"
                                            aria-hidden="true"
                                        >

                                            <i class="fa fa-eye"></i>

                                        </span>

                                    </div>


                                    {{-- CONTENT --}}

                                    <div class="zfi-team-content">

                                        @if ($member->designation)

                                            <span class="zfi-team-role">
                                                {{ $member->designation }}
                                            </span>

                                        @endif


                                        <h3>
                                            {{ $member->name }}
                                        </h3>


                                        @if ($member->bio)

                                            <p class="zfi-team-summary">

                                                {{
                                                    \Illuminate\Support\Str::limit(
                                                        strip_tags($member->bio),
                                                        165
                                                    )
                                                }}

                                            </p>

                                        @else

                                            <p class="zfi-team-summary">
                                                Professional profile information
                                                will be available soon.
                                            </p>

                                        @endif


                                        <div class="zfi-team-footer">

                                            <button
                                                type="button"
                                                class="zfi-view-profile-button"
                                                data-profile-open
                                                data-profile-modal="zfi-profile-modal-{{ $member->id }}"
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

                        @endforeach

                    </div>

                </div>

            @elseif (!$featuredLeader)

                <div class="zfi-empty-state">

                    <i
                        class="fa fa-users"
                        aria-hidden="true"
                    ></i>


                    <h3>
                        Management Profiles Coming Soon
                    </h3>


                    <p>
                        Our management team information will
                        be available soon.
                    </p>

                </div>

            @endif

        </div>

    </section>

</main>



{{-- =============================================================
     BUILD PROFILE COLLECTION
============================================================= --}}

@php

    $zfiProfileMembers = collect();

    if ($featuredLeader) {
        $zfiProfileMembers->push($featuredLeader);
    }

    if (isset($managementMembers)) {

        $zfiProfileMembers =
            $zfiProfileMembers->concat(
                $managementMembers
            );

    }

    $zfiProfileMembers =
        $zfiProfileMembers
            ->unique('id')
            ->values();

@endphp



{{-- =============================================================
     PROFILE MODALS
============================================================= --}}

@foreach ($zfiProfileMembers as $profile)

    <div
        class="zfi-profile-modal"
        id="zfi-profile-modal-{{ $profile->id }}"
        aria-hidden="true"
    >

        {{-- BACKDROP --}}

        <div
            class="zfi-profile-modal-backdrop"
            data-profile-close
        ></div>


        <div
            class="zfi-profile-modal-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="zfi-profile-name-{{ $profile->id }}"
            tabindex="-1"
        >


            {{-- =================================================
                 TOOLBAR
            ================================================== --}}

            <div class="zfi-modal-toolbar">

                <div class="zfi-modal-toolbar-title">

                    <span class="zfi-modal-toolbar-icon">

                        <i
                            class="fa fa-user"
                            aria-hidden="true"
                        ></i>

                    </span>


                    <div class="zfi-modal-toolbar-text">

                        <span>
                            Leadership Directory
                        </span>

                        <strong>
                            Professional Profile
                        </strong>

                    </div>

                </div>


                <button
                    type="button"
                    class="zfi-modal-close"
                    data-profile-close
                    aria-label="Close profile"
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

                        @if ($profile->image)

                            <img
                                src="{{ \App\Support\SiteAsset::url('templates/images/teams/' . $profile->image) }}"
                                alt="{{ $profile->name }}"
                             loading="lazy" decoding="async">

                        @else

                            <i
                                class="fa fa-user"
                                aria-hidden="true"
                            ></i>

                        @endif

                    </div>


                    {{-- IDENTITY --}}

                    <div class="zfi-modal-hero-content">

                        @if ($profile->designation)

                            <span class="zfi-modal-role">
                                {{ $profile->designation }}
                            </span>

                        @endif


                        <h2
                            id="zfi-profile-name-{{ $profile->id }}"
                        >
                            {{ $profile->name }}
                        </h2>


                        @if ($profile->bio)

                            <p class="zfi-modal-hero-intro">

                                {{
                                    \Illuminate\Support\Str::limit(
                                        strip_tags($profile->bio),
                                        220
                                    )
                                }}

                            </p>

                        @endif


                        {{-- CONTACT ACTIONS --}}

                        @if ($profile->email || $profile->phone)

                            <div class="zfi-modal-actions">

                                @if ($profile->email)

                                    <a
                                        href="mailto:{{ $profile->email }}"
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


                                @if ($profile->phone)

                                    <a
                                        href="tel:{{ $profile->phone }}"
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
                     CONTENT
                ================================================== --}}

                <div class="zfi-modal-content-layout">


                    {{-- BIOGRAPHY --}}

                    <div class="zfi-modal-main-content">

                        <div class="zfi-modal-content-heading">

                            <span class="zfi-modal-content-heading-icon">

                                <i
                                    class="fa fa-user"
                                    aria-hidden="true"
                                ></i>

                            </span>


                            <div>

                                <h3>
                                    About {{ $profile->name }}
                                </h3>

                                <span>
                                    Professional biography and background
                                </span>

                            </div>

                        </div>


                        @if ($profile->bio)

                            <div class="zfi-modal-bio">

                                {!! nl2br(e($profile->bio)) !!}

                            </div>

                        @else

                            <div class="zfi-modal-bio">

                                <p>
                                    Additional professional biography
                                    information will be available soon.
                                </p>

                            </div>

                        @endif

                    </div>



                    {{-- =================================================
                         SIDEBAR
                    ================================================== --}}

                    <aside class="zfi-modal-sidebar">


                        {{-- PROFESSIONAL DETAILS --}}

                        @if ($profile->designation)

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-briefcase"
                                        aria-hidden="true"
                                    ></i>

                                    Professional Details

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
                                            {{ $profile->designation }}
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- CONTACT INFORMATION --}}

                        @if ($profile->email || $profile->phone)

                            <div class="zfi-modal-sidebar-card">

                                <div class="zfi-modal-sidebar-title">

                                    <i
                                        class="fa fa-address-card"
                                        aria-hidden="true"
                                    ></i>

                                    Contact Information

                                </div>


                                @if ($profile->email)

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

                                                <a href="mailto:{{ $profile->email }}">
                                                    {{ $profile->email }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif


                                @if ($profile->phone)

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

                                                <a href="tel:{{ $profile->phone }}">
                                                    {{ $profile->phone }}
                                                </a>

                                            </strong>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        @endif



                        {{-- PROFESSIONAL NETWORKS --}}

                        @if (
                            $profile->linkedin_url ||
                            $profile->facebook_url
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

                                    @if ($profile->linkedin_url)

                                        <a
                                            href="{{ $profile->linkedin_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="LinkedIn"
                                            title="LinkedIn"
                                        >

                                            <i
                                                class="fab fa-linkedin-in"
                                                aria-hidden="true"
                                            ></i>

                                        </a>

                                    @endif


                                    @if ($profile->facebook_url)

                                        <a
                                            href="{{ $profile->facebook_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Facebook"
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
                            class="fa fa-info-circle"
                            aria-hidden="true"
                        ></i>

                        <span>
                            Zakat Foundation Institute
                            Leadership & Management Directory
                        </span>

                    </div>


                    <button
                        type="button"
                        class="zfi-modal-footer-close"
                        data-profile-close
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
     PROFILE MODAL JAVASCRIPT
============================================================= --}}

@include('layouts.home.page-scripts.pages-templates-about-management-0')

</body>
</html>