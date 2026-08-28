@include('layouts.home.head')

<title>Our Faculty | Zakat Foundation Institute</title>

<body>

@include('layouts.home.header')
@include('layouts.home.preloader')

@php
    $heroFaculty = $facultyTeams->first();
@endphp

<main>

    <!-- =====================================================
         FACULTY PAGE HEADER
    ====================================================== -->
    <section
        class="zfi-faculty-hero"
        aria-labelledby="faculty-page-title"
        @if ($heroFaculty && $heroFaculty->image)
            style="
                background-image:
                    linear-gradient(
                        90deg,
                        rgba(7, 38, 63, .95),
                        rgba(5, 82, 150, .78) 54%,
                        rgba(10, 48, 72, .50)
                    ),
                    url('{{ asset(
                        'template/images/teams/' .
                        $heroFaculty->image
                    ) }}');
            "
        @endif
    >
        <div
            class="zfi-faculty-hero__pattern"
            aria-hidden="true"
        ></div>

        <div class="container">

            <nav
                class="zfi-faculty-breadcrumb"
                aria-label="Breadcrumb"
            >
                <a href="{{ url('/') }}">
                    Home
                </a>

                <i
                    class="fa fa-chevron-right"
                    aria-hidden="true"
                ></i>

                <span aria-current="page">
                    Faculty
                </span>
            </nav>

            <div class="zfi-faculty-hero__content">

                <span
                    class="zfi-faculty-eyebrow
                        zfi-faculty-eyebrow--light"
                >
                    Academic Community
                </span>

                <h1 id="faculty-page-title">
                    Meet Our Faculty
                </h1>

                <p>
                    Learn from scholars and practitioners whose research,
                    teaching and field experience connect knowledge with
                    meaningful humanitarian action.
                </p>

                <a
                    href="#faculty-members"
                    class="zfi-faculty-hero__button"
                >
                    Explore Faculty Profiles

                    <i
                        class="fa fa-arrow-down"
                        aria-hidden="true"
                    ></i>
                </a>

            </div>
        </div>
    </section>

    <!-- =====================================================
         FACULTY INTRODUCTION
    ====================================================== -->
    <section
        class="zfi-faculty-intro"
        id="faculty-members"
    >
        <div class="container">

            <header class="zfi-faculty-heading">

                <span class="zfi-faculty-eyebrow">
                    Faculty at ZFI
                </span>

                <h2>
                    Scholarship Grounded in Service
                </h2>

                <p>
                    Our faculty brings interdisciplinary expertise in
                    public policy, governance, philanthropy, religion,
                    migration, peacebuilding, higher education and
                    humanitarian studies.
                </p>

            </header>

            <div
                class="zfi-faculty-strengths"
                aria-label="Faculty strengths"
            >

                <div>
                    <i
                        class="fa fa-book-open"
                        aria-hidden="true"
                    ></i>

                    <span>Research-Led Teaching</span>
                </div>

                <div>
                    <i
                        class="fa fa-globe"
                        aria-hidden="true"
                    ></i>

                    <span>Global Perspective</span>
                </div>

                <div>
                    <i
                        class="fa fa-users"
                        aria-hidden="true"
                    ></i>

                    <span>Interdisciplinary Expertise</span>
                </div>

                <div>
                    <i
                        class="fa fa-hands-helping"
                        aria-hidden="true"
                    ></i>

                    <span>Practice With Purpose</span>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================
         FACULTY DIRECTORY
    ====================================================== -->
    <section class="zfi-faculty-directory">
        <div class="container">

            <div class="zfi-faculty-directory__heading">

                <span class="zfi-faculty-eyebrow">
                    Our Academic Team
                </span>

                <h2>
                    Faculty Members
                </h2>

                <p>
                    Meet the scholars and practitioners who contribute
                    to teaching, research and academic development at ZFI.
                </p>

            </div>

            <div class="row g-4">

                @forelse ($facultyTeams as $faculty)
                    <div class="col-xl-6">

                        <article class="zfi-faculty-card">

                            <!-- Faculty image -->
                            <div class="zfi-faculty-card__image">

                                @if ($faculty->image)
                                    <img
                                        src="{{ asset(
                                            'template/images/teams/' .
                                            $faculty->image
                                        ) }}"
                                        alt="{{ $faculty->name }},
                                            {{ $faculty->designation }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div
                                        class="zfi-faculty-image-placeholder"
                                    >
                                        <i
                                            class="fa fa-user"
                                            aria-hidden="true"
                                        ></i>
                                    </div>
                                @endif

                                <!-- Badge -->
                                <span class="zfi-faculty-card__badge">
                                    {{ $faculty->specialization
                                        ?: ($faculty->department
                                            ?: 'Faculty') }}
                                </span>

                            </div>

                            <!-- Faculty content -->
                            <div class="zfi-faculty-card__content">

                                <span class="zfi-faculty-card__role">
                                    {{ $faculty->designation }}
                                </span>

                                <h3>
                                    {{ $faculty->name }}
                                </h3>

                                <!-- Short profile -->
                                @if ($faculty->specialization)
                                    <p class="zfi-faculty-card__summary">
                                        {{ \Illuminate\Support\Str::limit(
                                            $faculty->specialization,
                                            180
                                        ) }}
                                    </p>
                                @elseif ($faculty->bio)
                                    <p class="zfi-faculty-card__summary">
                                        {{ \Illuminate\Support\Str::limit(
                                            strip_tags($faculty->bio),
                                            180
                                        ) }}
                                    </p>
                                @elseif ($faculty->qualification)
                                    <p class="zfi-faculty-card__summary">
                                        {{ $faculty->qualification }}
                                    </p>
                                @else
                                    <p class="zfi-faculty-card__summary">
                                        {{ $faculty->name }} contributes
                                        to ZFI's academic community as
                                        {{ $faculty->designation }}.
                                    </p>
                                @endif

                                <!-- Full profile -->
                                @if (
                                    $faculty->bio ||
                                    $faculty->qualification ||
                                    $faculty->specialization ||
                                    $faculty->experience ||
                                    $faculty->department ||
                                    $faculty->phone
                                )
                                    <details class="zfi-faculty-details">

                                        <summary>
                                            Read Full Profile

                                            <i
                                                class="fa fa-chevron-down"
                                                aria-hidden="true"
                                            ></i>
                                        </summary>

                                        <div>

                                            @if ($faculty->bio)
                                                <div
                                                    class="zfi-faculty-full-bio"
                                                >
                                                    {!! nl2br(
                                                        e($faculty->bio)
                                                    ) !!}
                                                </div>
                                            @endif

                                            @if ($faculty->qualification)
                                                <p>
                                                    <strong>
                                                        Qualification:
                                                    </strong>

                                                    {{ $faculty->qualification }}
                                                </p>
                                            @endif

                                            @if ($faculty->specialization)
                                                <p>
                                                    <strong>
                                                        Specialization:
                                                    </strong>

                                                    {{ $faculty->specialization }}
                                                </p>
                                            @endif

                                            @if ($faculty->experience)
                                                <p>
                                                    <strong>
                                                        Experience:
                                                    </strong>

                                                    {{ $faculty->experience }}
                                                    {{ \Illuminate\Support\Str::plural(
                                                        'year',
                                                        $faculty->experience
                                                    ) }}
                                                </p>
                                            @endif

                                            @if ($faculty->department)
                                                <p>
                                                    <strong>
                                                        Department:
                                                    </strong>

                                                    {{ $faculty->department }}
                                                </p>
                                            @endif

                                            @if ($faculty->phone)
                                                <p>
                                                    <strong>
                                                        Phone:
                                                    </strong>

                                                    <a
                                                        href="tel:{{ $faculty->phone }}"
                                                    >
                                                        {{ $faculty->phone }}
                                                    </a>
                                                </p>
                                            @endif

                                            <!-- Social links -->
                                            @if (
                                                $faculty->linkedin_url ||
                                                $faculty->facebook_url ||
                                                $faculty->twitter_url ||
                                                $faculty->website_url
                                            )
                                                <div
                                                    class="zfi-faculty-socials"
                                                >

                                                    @if ($faculty->linkedin_url)
                                                        <a
                                                            href="{{ $faculty->linkedin_url }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            aria-label="{{ $faculty->name }}
                                                                on LinkedIn"
                                                        >
                                                            <i
                                                                class="fab
                                                                    fa-linkedin-in"
                                                            ></i>
                                                        </a>
                                                    @endif

                                                    @if ($faculty->facebook_url)
                                                        <a
                                                            href="{{ $faculty->facebook_url }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            aria-label="{{ $faculty->name }}
                                                                on Facebook"
                                                        >
                                                            <i
                                                                class="fab
                                                                    fa-facebook-f"
                                                            ></i>
                                                        </a>
                                                    @endif

                                                    @if ($faculty->twitter_url)
                                                        <a
                                                            href="{{ $faculty->twitter_url }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            aria-label="{{ $faculty->name }}
                                                                on Twitter"
                                                        >
                                                            <i
                                                                class="fab
                                                                    fa-twitter"
                                                            ></i>
                                                        </a>
                                                    @endif

                                                    @if ($faculty->website_url)
                                                        <a
                                                            href="{{ $faculty->website_url }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            aria-label="{{ $faculty->name }}
                                                                website"
                                                        >
                                                            <i
                                                                class="fa
                                                                    fa-globe"
                                                            ></i>
                                                        </a>
                                                    @endif

                                                </div>
                                            @endif

                                        </div>
                                    </details>
                                @else
                                    <div class="zfi-faculty-card__notice">

                                        <i
                                            class="fa fa-info-circle"
                                            aria-hidden="true"
                                        ></i>

                                        <span>
                                            Additional faculty profile
                                            details will be available soon.
                                        </span>

                                    </div>
                                @endif

                                <!-- Email -->
                                @if ($faculty->email)
                                    <a
                                        class="zfi-faculty-card__email"
                                        href="mailto:{{ $faculty->email }}"
                                    >
                                        <i
                                            class="fa fa-envelope"
                                            aria-hidden="true"
                                        ></i>

                                        {{ $faculty->email }}
                                    </a>
                                @endif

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
    </section>

    <!-- =====================================================
         ACADEMIC CTA
    ====================================================== -->
    <section class="zfi-faculty-cta">
        <div class="container">

            <div class="zfi-faculty-cta__card">

                <div>
                    <span
                        class="zfi-faculty-eyebrow
                            zfi-faculty-eyebrow--light"
                    >
                        Learn With ZFI
                    </span>

                    <h2>
                        Study With Scholars and Practitioners
                    </h2>

                    <p>
                        Explore academic pathways designed for
                        meaningful humanitarian leadership.
                    </p>
                </div>

                <a href="{{ url('/programs') }}">
                    Explore Our Programs

                    <i
                        class="fa fa-arrow-right"
                        aria-hidden="true"
                    ></i>
                </a>

            </div>
        </div>
    </section>

</main>

@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

<style>
    :root {
        --zfi-faculty-blue: #055296;
        --zfi-faculty-navy: #10344f;
        --zfi-faculty-green: #82b295;
        --zfi-faculty-text: #566b7b;
        --zfi-faculty-light: #f5f8fa;
        --zfi-faculty-border: #e2eaf0;
    }

    html {
        scroll-behavior: smooth;
    }

    /* Faculty hero */

    .zfi-faculty-hero {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 350px;
        overflow: hidden;
        padding: 50px 0 35px;
        background-color: var(--zfi-faculty-navy);
        background-image:
            linear-gradient(
                90deg,
                rgba(7,38,63,.95),
                rgba(5,82,150,.78) 54%,
                rgba(10,48,72,.5)
            );
        background-position: center 28%;
        background-repeat: no-repeat;
        background-size: cover;
    }

    .zfi-faculty-hero__pattern {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(
                rgba(255,255,255,.035) 1px,
                transparent 1px
            ),
            linear-gradient(
                90deg,
                rgba(255,255,255,.035) 1px,
                transparent 1px
            );
        background-size: 48px 48px;
        opacity: .45;
        pointer-events: none;
    }

    .zfi-faculty-hero .container {
        position: relative;
        z-index: 1;
    }

    .zfi-faculty-breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        color: rgba(255,255,255,.62);
        font: 500 11px/1.4 "Poppins", sans-serif;
    }

    .zfi-faculty-breadcrumb a {
        color: rgba(255,255,255,.82);
        text-decoration: none;
    }

    .zfi-faculty-breadcrumb i {
        font-size: 7px;
    }

    .zfi-faculty-hero__content {
        max-width: 690px;
    }

    .zfi-faculty-eyebrow {
        display: inline-block;
        margin-bottom: 9px;
        color: var(--zfi-faculty-green);
        font: 700 10px/1.4 "Poppins", sans-serif;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .zfi-faculty-eyebrow--light {
        color: #b6dcc5;
    }

    .zfi-faculty-hero h1 {
        margin: 0 0 10px;
        color: #fff;
        font: 700 clamp(38px,5vw,54px)/1.1
            "Poppins", sans-serif;
        letter-spacing: -1.4px;
    }

    .zfi-faculty-hero__content > p {
        max-width: 620px;
        margin: 0 0 17px;
        color: rgba(255,255,255,.77);
        font: 400 13px/1.65 "Poppins", sans-serif;
    }

    .zfi-faculty-hero__button,
    .zfi-faculty-cta a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 11px 17px;
        border-radius: 8px;
        background: var(--zfi-faculty-green);
        color: var(--zfi-faculty-navy) !important;
        font: 700 10px/1.4 "Poppins", sans-serif;
        text-decoration: none !important;
        transition:
            transform .3s ease,
            background-color .3s ease;
    }

    .zfi-faculty-hero__button:hover,
    .zfi-faculty-cta a:hover {
        background: #fff;
        transform: translateY(-3px);
    }

    /* Faculty introduction */

    .zfi-faculty-intro {
        padding: 72px 0 48px;
        background: #fff;
    }

    .zfi-faculty-heading,
    .zfi-faculty-directory__heading {
        max-width: 760px;
        margin: 0 auto 34px;
        text-align: center;
    }

    .zfi-faculty-heading h2,
    .zfi-faculty-directory__heading h2 {
        margin: 0 0 12px;
        color: var(--zfi-faculty-navy);
        font: 700 clamp(28px,3.7vw,40px)/1.25
            "Poppins", sans-serif;
        letter-spacing: -.8px;
    }

    .zfi-faculty-heading p,
    .zfi-faculty-directory__heading p {
        margin: 0;
        color: var(--zfi-faculty-text);
        font: 400 13.5px/1.75 "Poppins", sans-serif;
    }

    .zfi-faculty-strengths {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 12px;
        max-width: 920px;
        margin: 0 auto;
    }

    .zfi-faculty-strengths div {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 15px;
        border: 1px solid var(--zfi-faculty-border);
        border-radius: 11px;
        background: var(--zfi-faculty-light);
        color: var(--zfi-faculty-navy);
        font: 600 10.5px/1.4 "Poppins", sans-serif;
        transition:
            transform .3s ease,
            border-color .3s ease,
            box-shadow .3s ease;
    }

    .zfi-faculty-strengths div:hover {
        border-color: rgba(130,178,149,.55);
        transform: translateY(-4px);
        box-shadow: 0 13px 28px rgba(16,52,79,.08);
    }

    .zfi-faculty-strengths i {
        color: var(--zfi-faculty-green);
    }

    /* Faculty directory */

    .zfi-faculty-directory {
        padding: 82px 0;
        background:
            radial-gradient(
                circle at 8% 15%,
                rgba(130,178,149,.13),
                transparent 25%
            ),
            var(--zfi-faculty-light);
    }

    .zfi-faculty-card {
        display: grid;
        grid-template-columns: 210px minmax(0,1fr);
        height: 100%;
        min-height: 375px;
        overflow: hidden;
        border: 1px solid var(--zfi-faculty-border);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 38px rgba(16,52,79,.08);
        transition:
            transform .35s ease,
            box-shadow .35s ease,
            border-color .35s ease;
    }

    .zfi-faculty-card:hover {
        border-color: rgba(130,178,149,.55);
        transform: translateY(-6px);
        box-shadow: 0 24px 52px rgba(16,52,79,.13);
    }

    .zfi-faculty-card__image {
        position: relative;
        min-height: 375px;
        overflow: hidden;
        background: #eaf0f4;
    }

    .zfi-faculty-card__image::after {
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        height: 5px;
        background:
            linear-gradient(
                90deg,
                var(--zfi-faculty-blue),
                var(--zfi-faculty-green)
            );
        content: "";
    }

    .zfi-faculty-card__image img {
        width: 100%;
        height: 100%;
        min-height: 375px;
        object-fit: cover;
        object-position: center top;
        transition: transform .6s ease;
    }

    .zfi-faculty-card:hover
    .zfi-faculty-card__image img {
        transform: scale(1.04);
    }

    .zfi-faculty-image-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        min-height: 375px;
        color: #8ca0ad;
        background: #eaf0f4;
        font-size: 80px;
    }

    .zfi-faculty-card__badge {
        position: absolute;
        right: 13px;
        bottom: 16px;
        z-index: 2;
        max-width: calc(100% - 26px);
        padding: 7px 10px;
        overflow: hidden;
        border-radius: 999px;
        background: rgba(5,82,150,.85);
        color: #fff;
        font: 700 8px/1.3 "Poppins", sans-serif;
        letter-spacing: .5px;
        text-overflow: ellipsis;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .zfi-faculty-card__content {
        align-self: center;
        padding: 27px;
    }

    .zfi-faculty-card__role {
        display: block;
        margin-bottom: 7px;
        color: var(--zfi-faculty-green);
        font: 700 8.5px/1.4 "Poppins", sans-serif;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .zfi-faculty-card h3 {
        margin: 0 0 10px;
        color: var(--zfi-faculty-navy);
        font: 700 20px/1.35 "Poppins", sans-serif;
    }

    .zfi-faculty-card__summary,
    .zfi-faculty-details p,
    .zfi-faculty-full-bio {
        margin: 0 0 11px;
        color: var(--zfi-faculty-text);
        font: 400 10.5px/1.72 "Poppins", sans-serif;
    }

    /* Details */

    .zfi-faculty-details {
        margin-top: 14px;
        border-top: 1px solid var(--zfi-faculty-border);
    }

    .zfi-faculty-details summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 14px 0 0;
        color: var(--zfi-faculty-blue);
        font: 700 9px/1.4 "Poppins", sans-serif;
        cursor: pointer;
        list-style: none;
    }

    .zfi-faculty-details summary::-webkit-details-marker {
        display: none;
    }

    .zfi-faculty-details summary i {
        transition: transform .3s ease;
    }

    .zfi-faculty-details[open] summary i {
        transform: rotate(180deg);
    }

    .zfi-faculty-details > div {
        padding-top: 14px;
    }

    .zfi-faculty-details a {
        color: var(--zfi-faculty-blue);
        text-decoration: none;
    }

    /* Notice */

    .zfi-faculty-card__notice {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 15px;
        padding: 12px;
        border: 1px solid var(--zfi-faculty-border);
        border-radius: 10px;
        background: var(--zfi-faculty-light);
        color: var(--zfi-faculty-text);
        font: 400 9.5px/1.6 "Poppins", sans-serif;
    }

    .zfi-faculty-card__notice i {
        margin-top: 2px;
        color: var(--zfi-faculty-green);
    }

    /* Email */

    .zfi-faculty-card__email {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        max-width: 100%;
        margin-top: 15px;
        color: var(--zfi-faculty-blue);
        font: 600 9.5px/1.5 "Poppins", sans-serif;
        text-decoration: none;
        word-break: break-word;
    }

    .zfi-faculty-card__email:hover {
        color: var(--zfi-faculty-green);
    }

    /* Social links */

    .zfi-faculty-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }

    .zfi-faculty-socials a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid var(--zfi-faculty-border);
        border-radius: 50%;
        background: #fff;
        color: var(--zfi-faculty-blue);
        text-decoration: none;
        transition:
            color .25s ease,
            background-color .25s ease,
            transform .25s ease;
    }

    .zfi-faculty-socials a:hover {
        color: #fff;
        background: var(--zfi-faculty-blue);
        transform: translateY(-3px);
    }

    /* Empty state */

    .zfi-faculty-empty {
        padding: 60px 20px;
        text-align: center;
    }

    .zfi-faculty-empty > i {
        color: var(--zfi-faculty-green);
        font-size: 60px;
    }

    .zfi-faculty-empty h3 {
        margin: 18px 0 8px;
        color: var(--zfi-faculty-navy);
        font: 700 25px/1.4 "Poppins", sans-serif;
    }

    .zfi-faculty-empty p {
        margin: 0;
        color: var(--zfi-faculty-text);
        font: 400 13px/1.7 "Poppins", sans-serif;
    }

    /* CTA */

    .zfi-faculty-cta {
        padding: 70px 0;
        background: #fff;
    }

    .zfi-faculty-cta__card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 35px;
        padding: 42px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                var(--zfi-faculty-navy),
                var(--zfi-faculty-blue)
            );
        box-shadow: 0 25px 60px rgba(16,52,79,.18);
    }

    .zfi-faculty-cta h2 {
        margin: 0 0 8px;
        color: #fff;
        font: 700 clamp(24px,3vw,35px)/1.3
            "Poppins", sans-serif;
    }

    .zfi-faculty-cta p {
        margin: 0;
        color: rgba(255,255,255,.72);
        font: 400 12px/1.7 "Poppins", sans-serif;
    }

    .zfi-faculty-cta a {
        flex-shrink: 0;
    }

    /* Responsive */

    @media (max-width: 991.98px) {
        .zfi-faculty-strengths {
            grid-template-columns: repeat(2, 1fr);
        }

        .zfi-faculty-cta__card {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 767.98px) {
        .zfi-faculty-hero {
            min-height: 390px;
            padding: 75px 0 45px;
        }

        .zfi-faculty-intro,
        .zfi-faculty-directory,
        .zfi-faculty-cta {
            padding: 55px 0;
        }

        .zfi-faculty-card {
            grid-template-columns: 1fr;
        }

        .zfi-faculty-card__image,
        .zfi-faculty-card__image img,
        .zfi-faculty-image-placeholder {
            min-height: 380px;
            height: 380px;
        }
    }

    @media (max-width: 575.98px) {
        .zfi-faculty-strengths {
            grid-template-columns: 1fr;
        }

        .zfi-faculty-card__image,
        .zfi-faculty-card__image img,
        .zfi-faculty-image-placeholder {
            min-height: 330px;
            height: 330px;
        }

        .zfi-faculty-card__content {
            padding: 23px 20px;
        }

        .zfi-faculty-cta__card {
            padding: 28px 22px;
        }
    }
</style>

</body>
</html>