@include('layouts.home.head')

<title>Our Management | Zakat Foundation Institute</title>

<body>

@include('layouts.home.header')
@include('layouts.home.preloader')

<main>

    <!-- =====================================================
         MANAGEMENT PAGE HEADER
    ====================================================== -->
    <section
        class="zfi-management-hero"
        aria-labelledby="management-page-title"
        @if ($featuredLeader && $featuredLeader->image)
            style="
                background-image:
                    linear-gradient(
                        90deg,
                        rgba(7, 38, 63, .94),
                        rgba(5, 82, 150, .76) 55%,
                        rgba(10, 48, 72, .48)
                    ),
                    url('{{ asset(
                        'template/images/teams/' .
                        $featuredLeader->image
                    ) }}');
            "
        @endif
    >
        <div
            class="zfi-management-hero__pattern"
            aria-hidden="true"
        ></div>

        <div class="container">

            <nav
                class="zfi-management-breadcrumb"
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
                    Our Management
                </span>
            </nav>

            <div class="zfi-management-hero__content">

                <span
                    class="zfi-management-eyebrow
                        zfi-management-eyebrow--light"
                >
                    Leadership at ZFI
                </span>

                <h1 id="management-page-title">
                    Our Management
                </h1>

                <p>
                    Meet the accomplished academic and professional
                    leaders guiding ZFI's mission, programs, research
                    and student experience.
                </p>

                <a
                    href="#management-team"
                    class="zfi-management-hero__button"
                >
                    Meet Our Leadership

                    <i
                        class="fa fa-arrow-down"
                        aria-hidden="true"
                    ></i>
                </a>

            </div>
        </div>
    </section>

    <!-- =====================================================
         INTRODUCTION
    ====================================================== -->
    <section
        class="zfi-management-intro"
        id="management-team"
    >
        <div class="container">

            <header class="zfi-management-heading">

                <span class="zfi-management-eyebrow">
                    Leadership With Purpose
                </span>

                <h2>
                    Experience That Strengthens Our Mission
                </h2>

                <p>
                    Our management team brings together expertise in
                    philosophy, humanitarian action, academic leadership,
                    research, admissions, student services and
                    institutional operations.
                </p>

            </header>

            <div
                class="zfi-management-values"
                aria-label="Management strengths"
            >

                <div>
                    <i
                        class="fa fa-university"
                        aria-hidden="true"
                    ></i>

                    <span>Academic Excellence</span>
                </div>

                <div>
                    <i
                        class="fa fa-globe"
                        aria-hidden="true"
                    ></i>

                    <span>Global Experience</span>
                </div>

                <div>
                    <i
                        class="fa fa-hands-helping"
                        aria-hidden="true"
                    ></i>

                    <span>Humanitarian Purpose</span>
                </div>

                <div>
                    <i
                        class="fa fa-lightbulb"
                        aria-hidden="true"
                    ></i>

                    <span>Strategic Leadership</span>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================
         FEATURED LEADER
    ====================================================== -->
    @if ($featuredLeader)
        <section class="zfi-featured-leader">
            <div class="container">

                <article class="zfi-featured-leader__card">

                    <!-- Featured leader image -->
                    <div class="zfi-featured-leader__image">

                        @if ($featuredLeader->image)
                            <img
                                src="{{ asset(
                                    'template/images/teams/' .
                                    $featuredLeader->image
                                ) }}"
                                alt="{{ $featuredLeader->name }},
                                    {{ $featuredLeader->designation }}"
                            >
                        @else
                            <div
                                class="zfi-management-image-placeholder"
                            >
                                <i
                                    class="fa fa-user"
                                    aria-hidden="true"
                                ></i>
                            </div>
                        @endif

                        <span>
                            Executive Leadership
                        </span>
                    </div>

                    <!-- Featured leader information -->
                    <div class="zfi-featured-leader__content">

                        <span class="zfi-management-eyebrow">
                            {{ $featuredLeader->designation }}
                        </span>

                        <h2>
                            {{ $featuredLeader->name }}
                        </h2>

                        @if ($featuredLeader->specialization)
                            <p class="zfi-featured-leader__lead">
                                {{ $featuredLeader->specialization }}
                            </p>
                        @elseif ($featuredLeader->qualification)
                            <p class="zfi-featured-leader__lead">
                                {{ $featuredLeader->qualification }}
                            </p>
                        @endif

                        @if ($featuredLeader->bio)
                            <div class="zfi-featured-leader__bio">
                                {!! nl2br(e($featuredLeader->bio)) !!}
                            </div>
                        @endif

                        <!-- Expertise -->
                        @if ($featuredLeader->specialization)
                            <div
                                class="zfi-featured-leader__expertise"
                            >
                                @foreach (
                                    explode(
                                        ',',
                                        $featuredLeader->specialization
                                    ) as $expertise
                                )
                                    @if (trim($expertise))
                                        <span>
                                            {{ trim($expertise) }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <!-- Additional information -->
                        @if (
                            $featuredLeader->qualification ||
                            $featuredLeader->experience ||
                            $featuredLeader->department
                        )
                            <div class="zfi-leader-information">

                                @if ($featuredLeader->qualification)
                                    <div>
                                        <i class="fa fa-graduation-cap"></i>

                                        <span>
                                            <strong>Qualification:</strong>
                                            {{ $featuredLeader->qualification }}
                                        </span>
                                    </div>
                                @endif

                                @if ($featuredLeader->experience)
                                    <div>
                                        <i class="fa fa-briefcase"></i>

                                        <span>
                                            <strong>Experience:</strong>

                                            {{ $featuredLeader->experience }}
                                            {{ \Illuminate\Support\Str::plural(
                                                'year',
                                                $featuredLeader->experience
                                            ) }}
                                        </span>
                                    </div>
                                @endif

                                @if ($featuredLeader->department)
                                    <div>
                                        <i class="fa fa-building"></i>

                                        <span>
                                            <strong>Department:</strong>
                                            {{ $featuredLeader->department }}
                                        </span>
                                    </div>
                                @endif

                            </div>
                        @endif

                        <!-- Contact and social links -->
                        @if (
                            $featuredLeader->email ||
                            $featuredLeader->phone ||
                            $featuredLeader->linkedin_url ||
                            $featuredLeader->facebook_url ||
                            $featuredLeader->twitter_url ||
                            $featuredLeader->website_url
                        )
                            <div class="zfi-management-socials">

                                @if ($featuredLeader->email)
                                    <a
                                        href="mailto:{{ $featuredLeader->email }}"
                                        aria-label="Email {{ $featuredLeader->name }}"
                                    >
                                        <i class="fa fa-envelope"></i>
                                    </a>
                                @endif

                                @if ($featuredLeader->phone)
                                    <a
                                        href="tel:{{ $featuredLeader->phone }}"
                                        aria-label="Call {{ $featuredLeader->name }}"
                                    >
                                        <i class="fa fa-phone"></i>
                                    </a>
                                @endif

                                @if ($featuredLeader->linkedin_url)
                                    <a
                                        href="{{ $featuredLeader->linkedin_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="LinkedIn"
                                    >
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                @endif

                                @if ($featuredLeader->facebook_url)
                                    <a
                                        href="{{ $featuredLeader->facebook_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Facebook"
                                    >
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                @endif

                                @if ($featuredLeader->twitter_url)
                                    <a
                                        href="{{ $featuredLeader->twitter_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Twitter"
                                    >
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                @endif

                                @if ($featuredLeader->website_url)
                                    <a
                                        href="{{ $featuredLeader->website_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Website"
                                    >
                                        <i class="fa fa-globe"></i>
                                    </a>
                                @endif

                            </div>
                        @endif

                    </div>
                </article>

            </div>
        </section>
    @endif

    <!-- =====================================================
         MANAGEMENT PROFILES
    ====================================================== -->
    <section class="zfi-management-profiles">
        <div class="container">

            <div class="zfi-management-profiles__heading">

                <span class="zfi-management-eyebrow">
                    Management Team
                </span>

                <h2>
                    Leaders Across Every Area of ZFI
                </h2>

                <p>
                    Select “Read Full Profile” to explore each
                    leader's complete experience.
                </p>

            </div>

            @if ($managementMembers->isNotEmpty())
                <div class="row g-4">

                    @foreach ($managementMembers as $member)
                        <div class="col-xl-6">

                            <article class="zfi-profile-card">

                                <!-- Member image -->
                                <div class="zfi-profile-card__image">

                                    @if ($member->image)
                                        <img
                                            src="{{ asset(
                                                'template/images/teams/' .
                                                $member->image
                                            ) }}"
                                            alt="{{ $member->name }},
                                                {{ $member->designation }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <div
                                            class="zfi-management-image-placeholder"
                                        >
                                            <i
                                                class="fa fa-user"
                                                aria-hidden="true"
                                            ></i>
                                        </div>
                                    @endif

                                </div>

                                <!-- Member content -->
                                <div class="zfi-profile-card__content">

                                    <span class="zfi-profile-card__role">
                                        {{ $member->designation }}
                                    </span>

                                    <h3>
                                        {{ $member->name }}
                                    </h3>

                                    @if ($member->specialization)
                                        <p>
                                            {{ \Illuminate\Support\Str::limit(
                                                $member->specialization,
                                                180
                                            ) }}
                                        </p>
                                    @elseif ($member->bio)
                                        <p>
                                            {{ \Illuminate\Support\Str::limit(
                                                strip_tags($member->bio),
                                                180
                                            ) }}
                                        </p>
                                    @elseif ($member->qualification)
                                        <p>
                                            {{ $member->qualification }}
                                        </p>
                                    @endif

                                    @if (
                                        $member->bio ||
                                        $member->qualification ||
                                        $member->experience ||
                                        $member->department ||
                                        $member->email ||
                                        $member->phone
                                    )
                                        <details class="zfi-profile-details">

                                            <summary>
                                                Read Full Profile

                                                <i
                                                    class="fa fa-chevron-down"
                                                    aria-hidden="true"
                                                ></i>
                                            </summary>

                                            <div>

                                                @if ($member->bio)
                                                    <div
                                                        class="zfi-profile-full-bio"
                                                    >
                                                        {!! nl2br(
                                                            e($member->bio)
                                                        ) !!}
                                                    </div>
                                                @endif

                                                @if ($member->qualification)
                                                    <p>
                                                        <strong>
                                                            Qualification:
                                                        </strong>

                                                        {{ $member->qualification }}
                                                    </p>
                                                @endif

                                                @if ($member->experience)
                                                    <p>
                                                        <strong>
                                                            Experience:
                                                        </strong>

                                                        {{ $member->experience }}
                                                        {{ \Illuminate\Support\Str::plural(
                                                            'year',
                                                            $member->experience
                                                        ) }}
                                                    </p>
                                                @endif

                                                @if ($member->department)
                                                    <p>
                                                        <strong>
                                                            Department:
                                                        </strong>

                                                        {{ $member->department }}
                                                    </p>
                                                @endif

                                                @if ($member->email)
                                                    <p>
                                                        <strong>Email:</strong>

                                                        <a
                                                            href="mailto:{{ $member->email }}"
                                                        >
                                                            {{ $member->email }}
                                                        </a>
                                                    </p>
                                                @endif

                                                @if ($member->phone)
                                                    <p>
                                                        <strong>Phone:</strong>

                                                        <a
                                                            href="tel:{{ $member->phone }}"
                                                        >
                                                            {{ $member->phone }}
                                                        </a>
                                                    </p>
                                                @endif

                                                <!-- Member social links -->
                                                @if (
                                                    $member->linkedin_url ||
                                                    $member->facebook_url ||
                                                    $member->twitter_url ||
                                                    $member->website_url
                                                )
                                                    <div
                                                        class="zfi-management-socials"
                                                    >

                                                        @if ($member->linkedin_url)
                                                            <a
                                                                href="{{ $member->linkedin_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="LinkedIn"
                                                            >
                                                                <i
                                                                    class="fab
                                                                        fa-linkedin-in"
                                                                ></i>
                                                            </a>
                                                        @endif

                                                        @if ($member->facebook_url)
                                                            <a
                                                                href="{{ $member->facebook_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="Facebook"
                                                            >
                                                                <i
                                                                    class="fab
                                                                        fa-facebook-f"
                                                                ></i>
                                                            </a>
                                                        @endif

                                                        @if ($member->twitter_url)
                                                            <a
                                                                href="{{ $member->twitter_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="Twitter"
                                                            >
                                                                <i
                                                                    class="fab
                                                                        fa-twitter"
                                                                ></i>
                                                            </a>
                                                        @endif

                                                        @if ($member->website_url)
                                                            <a
                                                                href="{{ $member->website_url }}"
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                aria-label="Website"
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
                                    @endif

                                </div>
                            </article>

                        </div>
                    @endforeach

                </div>
            @elseif (!$featuredLeader)
                <div class="zfi-management-empty">

                    <i
                        class="fa fa-users"
                        aria-hidden="true"
                    ></i>

                    <h3>
                        Management Profiles Coming Soon
                    </h3>

                    <p>
                        Our management team information will be
                        available soon.
                    </p>

                </div>
            @endif

        </div>
    </section>

    <!-- =====================================================
         CLOSING CTA
    ====================================================== -->
    <section class="zfi-management-cta">
        <div class="container">

            <div class="zfi-management-cta__card">

                <div>
                    <span
                        class="zfi-management-eyebrow
                            zfi-management-eyebrow--light"
                    >
                        Discover ZFI
                    </span>

                    <h2>
                        Leadership Dedicated to Education and Service
                    </h2>

                    <p>
                        Explore the programs and opportunities our
                        management team helps make possible.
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
        --zfi-management-blue: #055296;
        --zfi-management-navy: #10344f;
        --zfi-management-green: #82b295;
        --zfi-management-text: #566b7b;
        --zfi-management-light: #f5f8fa;
        --zfi-management-border: #e2eaf0;
    }

    html {
        scroll-behavior: smooth;
    }

    /* Hero */

    .zfi-management-hero {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 350px;
        overflow: hidden;
        padding: 50px 0 35px;
        background-color: var(--zfi-management-navy);
        background-image:
            linear-gradient(
                90deg,
                rgba(7, 38, 63, .94),
                rgba(5, 82, 150, .76) 55%,
                rgba(10, 48, 72, .48)
            );
        background-position: center 25%;
        background-repeat: no-repeat;
        background-size: cover;
    }

    .zfi-management-hero__pattern {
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

    .zfi-management-hero .container {
        position: relative;
        z-index: 1;
    }

    .zfi-management-breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        color: rgba(255,255,255,.62);
        font: 500 11px/1.4 "Poppins", sans-serif;
    }

    .zfi-management-breadcrumb a {
        color: rgba(255,255,255,.82);
        text-decoration: none;
    }

    .zfi-management-breadcrumb i {
        font-size: 7px;
    }

    .zfi-management-hero__content {
        max-width: 690px;
    }

    .zfi-management-eyebrow {
        display: inline-block;
        margin-bottom: 9px;
        color: var(--zfi-management-green);
        font: 700 10px/1.4 "Poppins", sans-serif;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .zfi-management-eyebrow--light {
        color: #b6dcc5;
    }

    .zfi-management-hero h1 {
        margin: 0 0 10px;
        color: #fff;
        font: 700 clamp(38px, 5vw, 54px)/1.1
            "Poppins", sans-serif;
        letter-spacing: -1.4px;
    }

    .zfi-management-hero__content > p {
        max-width: 610px;
        margin: 0 0 17px;
        color: rgba(255,255,255,.76);
        font: 400 13px/1.65 "Poppins", sans-serif;
    }

    .zfi-management-hero__button,
    .zfi-management-cta a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 11px 17px;
        border-radius: 8px;
        background: var(--zfi-management-green);
        color: var(--zfi-management-navy) !important;
        font: 700 10px/1.4 "Poppins", sans-serif;
        text-decoration: none !important;
        transition:
            transform .3s ease,
            background-color .3s ease;
    }

    .zfi-management-hero__button:hover,
    .zfi-management-cta a:hover {
        background: #fff;
        transform: translateY(-3px);
    }

    /* Introduction */

    .zfi-management-intro {
        padding: 72px 0 35px;
        background: #fff;
    }

    .zfi-management-heading,
    .zfi-management-profiles__heading {
        max-width: 750px;
        margin: 0 auto 32px;
        text-align: center;
    }

    .zfi-management-heading h2,
    .zfi-management-profiles__heading h2,
    .zfi-featured-leader__content h2 {
        margin: 0 0 12px;
        color: var(--zfi-management-navy);
        font: 700 clamp(28px, 3.7vw, 40px)/1.25
            "Poppins", sans-serif;
        letter-spacing: -.8px;
    }

    .zfi-management-heading p,
    .zfi-management-profiles__heading p {
        margin: 0;
        color: var(--zfi-management-text);
        font: 400 13.5px/1.75 "Poppins", sans-serif;
    }

    .zfi-management-values {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        max-width: 920px;
        margin: 0 auto;
    }

    .zfi-management-values div {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 15px;
        border: 1px solid var(--zfi-management-border);
        border-radius: 11px;
        background: var(--zfi-management-light);
        color: var(--zfi-management-navy);
        font: 600 10.5px/1.4 "Poppins", sans-serif;
        transition:
            transform .3s ease,
            border-color .3s ease,
            box-shadow .3s ease;
    }

    .zfi-management-values div:hover {
        border-color: rgba(130,178,149,.55);
        transform: translateY(-4px);
        box-shadow: 0 13px 28px rgba(16,52,79,.08);
    }

    .zfi-management-values i {
        color: var(--zfi-management-green);
    }

    /* Featured leader */

    .zfi-featured-leader {
        padding: 45px 0 80px;
        background: #fff;
    }

    .zfi-featured-leader__card {
        display: grid;
        grid-template-columns:
            minmax(320px, .82fr)
            minmax(0, 1.18fr);
        min-height: 570px;
        overflow: hidden;
        border: 1px solid var(--zfi-management-border);
        border-radius: 24px;
        background: var(--zfi-management-light);
        box-shadow: 0 25px 65px rgba(16,52,79,.13);
    }

    .zfi-featured-leader__image {
        position: relative;
        min-height: 570px;
        overflow: hidden;
        background: var(--zfi-management-navy);
    }

    .zfi-featured-leader__image::after {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                to top,
                rgba(8,40,63,.7),
                transparent 55%
            );
        content: "";
    }

    .zfi-featured-leader__image img {
        width: 100%;
        height: 100%;
        min-height: 570px;
        object-fit: cover;
        object-position: center top;
        transition: transform .7s ease;
    }

    .zfi-featured-leader__card:hover
    .zfi-featured-leader__image img {
        transform: scale(1.035);
    }

    .zfi-featured-leader__image > span {
        position: absolute;
        bottom: 25px;
        left: 25px;
        z-index: 2;
        padding: 8px 13px;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 999px;
        background: rgba(5,82,150,.55);
        color: #fff;
        font: 700 9px/1.4 "Poppins", sans-serif;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .zfi-featured-leader__content {
        padding: 48px;
    }

    .zfi-featured-leader__lead {
        padding-left: 15px;
        border-left: 3px solid var(--zfi-management-green);
        color: var(--zfi-management-navy);
        font: 500 14px/1.75 "Poppins", sans-serif;
    }

    .zfi-featured-leader__bio {
        margin-top: 15px;
        color: var(--zfi-management-text);
        font: 400 12.5px/1.8 "Poppins", sans-serif;
    }

    .zfi-featured-leader__expertise {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin: 20px 0;
    }

    .zfi-featured-leader__expertise span {
        padding: 7px 10px;
        border: 1px solid rgba(5,82,150,.1);
        border-radius: 999px;
        background: #fff;
        color: var(--zfi-management-blue);
        font: 600 8.5px/1.3 "Poppins", sans-serif;
    }

    .zfi-leader-information {
        display: grid;
        gap: 10px;
        margin-top: 20px;
        padding: 18px;
        border: 1px solid var(--zfi-management-border);
        border-radius: 12px;
        background: #fff;
    }

    .zfi-leader-information div {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: var(--zfi-management-text);
        font: 400 11px/1.6 "Poppins", sans-serif;
    }

    .zfi-leader-information i {
        margin-top: 3px;
        color: var(--zfi-management-green);
    }

    /* Profile grid */

    .zfi-management-profiles {
        padding: 82px 0;
        background:
            radial-gradient(
                circle at 8% 15%,
                rgba(130,178,149,.13),
                transparent 25%
            ),
            var(--zfi-management-light);
    }

    .zfi-profile-card {
        display: grid;
        grid-template-columns: 190px minmax(0, 1fr);
        height: 100%;
        min-height: 330px;
        overflow: hidden;
        border: 1px solid var(--zfi-management-border);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 38px rgba(16,52,79,.08);
        transition:
            transform .35s ease,
            box-shadow .35s ease,
            border-color .35s ease;
    }

    .zfi-profile-card:hover {
        border-color: rgba(130,178,149,.55);
        transform: translateY(-6px);
        box-shadow: 0 24px 52px rgba(16,52,79,.13);
    }

    .zfi-profile-card__image {
        position: relative;
        min-height: 330px;
        overflow: hidden;
        background: #eaf0f4;
    }

    .zfi-profile-card__image::after {
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        height: 5px;
        background:
            linear-gradient(
                90deg,
                var(--zfi-management-blue),
                var(--zfi-management-green)
            );
        content: "";
    }

    .zfi-profile-card__image img {
        width: 100%;
        height: 100%;
        min-height: 330px;
        object-fit: cover;
        object-position: center top;
        transition: transform .6s ease;
    }

    .zfi-profile-card:hover
    .zfi-profile-card__image img {
        transform: scale(1.04);
    }

    .zfi-management-image-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        min-height: inherit;
        color: #8ca0ad;
        background: #eaf0f4;
        font-size: 80px;
    }

    .zfi-featured-leader__image
    .zfi-management-image-placeholder {
        color: rgba(255,255,255,.65);
        background: var(--zfi-management-navy);
        font-size: 120px;
    }

    .zfi-profile-card__content {
        align-self: center;
        padding: 25px;
    }

    .zfi-profile-card__role {
        display: block;
        margin-bottom: 6px;
        color: var(--zfi-management-green);
        font: 700 8.5px/1.4 "Poppins", sans-serif;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .zfi-profile-card h3 {
        margin: 0 0 9px;
        color: var(--zfi-management-navy);
        font: 700 19px/1.35 "Poppins", sans-serif;
    }

    .zfi-profile-card__content > p,
    .zfi-profile-details p,
    .zfi-profile-full-bio {
        margin: 0 0 10px;
        color: var(--zfi-management-text);
        font: 400 10.5px/1.7 "Poppins", sans-serif;
    }

    .zfi-profile-details {
        margin-top: 13px;
        border-top: 1px solid var(--zfi-management-border);
    }

    .zfi-profile-details summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 0 0;
        color: var(--zfi-management-blue);
        font: 700 9px/1.4 "Poppins", sans-serif;
        cursor: pointer;
        list-style: none;
    }

    .zfi-profile-details summary::-webkit-details-marker {
        display: none;
    }

    .zfi-profile-details summary i {
        transition: transform .3s ease;
    }

    .zfi-profile-details[open] summary i {
        transform: rotate(180deg);
    }

    .zfi-profile-details > div {
        padding-top: 14px;
    }

    .zfi-profile-details a {
        color: var(--zfi-management-blue);
        text-decoration: none;
    }

    /* Social links */

    .zfi-management-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 18px;
    }

    .zfi-management-socials a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border: 1px solid var(--zfi-management-border);
        border-radius: 50%;
        background: #fff;
        color: var(--zfi-management-blue);
        text-decoration: none;
        transition:
            color .25s ease,
            background-color .25s ease,
            transform .25s ease;
    }

    .zfi-management-socials a:hover {
        color: #fff;
        background: var(--zfi-management-blue);
        transform: translateY(-3px);
    }

    /* Empty state */

    .zfi-management-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .zfi-management-empty > i {
        color: var(--zfi-management-green);
        font-size: 60px;
    }

    .zfi-management-empty h3 {
        margin: 18px 0 8px;
        color: var(--zfi-management-navy);
        font-family: "Poppins", sans-serif;
        font-weight: 700;
    }

    .zfi-management-empty p {
        color: var(--zfi-management-text);
        font-family: "Poppins", sans-serif;
    }

    /* CTA */

    .zfi-management-cta {
        padding: 70px 0;
        background: #fff;
    }

    .zfi-management-cta__card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 35px;
        padding: 42px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                var(--zfi-management-navy),
                var(--zfi-management-blue)
            );
        box-shadow: 0 25px 60px rgba(16,52,79,.18);
    }

    .zfi-management-cta h2 {
        margin: 0 0 8px;
        color: #fff;
        font: 700 clamp(24px, 3vw, 35px)/1.3
            "Poppins", sans-serif;
    }

    .zfi-management-cta p {
        margin: 0;
        color: rgba(255,255,255,.72);
        font: 400 12px/1.7 "Poppins", sans-serif;
    }

    .zfi-management-cta a {
        flex-shrink: 0;
    }

    /* Responsive */

    @media (max-width: 991.98px) {
        .zfi-management-values {
            grid-template-columns: repeat(2, 1fr);
        }

        .zfi-featured-leader__card {
            grid-template-columns: 1fr;
        }

        .zfi-featured-leader__image,
        .zfi-featured-leader__image img {
            min-height: 450px;
        }

        .zfi-management-cta__card {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 767.98px) {
        .zfi-management-hero {
            min-height: 390px;
            padding: 75px 0 45px;
        }

        .zfi-management-intro,
        .zfi-management-profiles,
        .zfi-management-cta {
            padding: 55px 0;
        }

        .zfi-featured-leader {
            padding: 30px 0 55px;
        }

        .zfi-featured-leader__content {
            padding: 28px 22px;
        }

        .zfi-profile-card {
            grid-template-columns: 1fr;
        }

        .zfi-profile-card__image,
        .zfi-profile-card__image img {
            min-height: 370px;
            height: 370px;
        }
    }

    @media (max-width: 575.98px) {
        .zfi-management-values {
            grid-template-columns: 1fr;
        }

        .zfi-featured-leader__card {
            border-radius: 16px;
        }

        .zfi-featured-leader__image,
        .zfi-featured-leader__image img {
            min-height: 360px;
        }

        .zfi-profile-card__image,
        .zfi-profile-card__image img {
            min-height: 330px;
            height: 330px;
        }

        .zfi-management-cta__card {
            padding: 28px 22px;
        }
    }
</style>

</body>
</html>