@include('layouts.home.head')
<title>Our Partners | Zakat Foundation Institute</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main>
        <!-- =====================================================
             PARTNERS PAGE HEADER
        ====================================================== -->
        <section class="zfi-partners-hero" aria-labelledby="partners-page-title">
            <div class="zfi-partners-hero__pattern" aria-hidden="true"></div>

            <div class="container">
                <nav class="zfi-partners-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Our Partners</span>
                </nav>

                <div class="zfi-partners-hero__content">
                    <span class="zfi-partners-eyebrow zfi-partners-eyebrow--light">
                        Building Impact Together
                    </span>
                    <h1 id="partners-page-title">Our Partners</h1>
                    <p>
                        Meet the leading organizations that support ZFI's mission
                        to advance humanitarian and development education for
                        Muslim charitable-work leaders.
                    </p>
                    <a href="#partner-network" class="zfi-partners-hero__button">
                        Explore Our Partnerships
                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             INTRODUCTION
        ====================================================== -->
        <section class="zfi-partners-intro" id="partner-network">
            <div class="container">
                <header class="zfi-partners-heading">
                    <span class="zfi-partners-eyebrow">Strategic Collaboration</span>
                    <h2>Partnerships That Expand Opportunity</h2>
                    <p>
                        Our funding and educational partners help ZFI provide advanced
                        degrees, graduate fellowships, specialized learning, and sustainable
                        pathways for professionals serving Muslim charities and the wider
                        humanitarian sector.
                    </p>
                </header>

                <div class="zfi-partners-strengths" aria-label="Partnership contributions">
                    <div><i class="fa fa-graduation-cap" aria-hidden="true"></i><span>Graduate Education</span></div>
                    <div><i class="fa fa-award" aria-hidden="true"></i><span>Funded Fellowships</span></div>
                    <div><i class="fa fa-globe" aria-hidden="true"></i><span>Global Collaboration</span></div>
                    <div><i class="fa fa-hands-helping" aria-hidden="true"></i><span>Sustainable Impact</span></div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             PRIME FUNDING SPONSOR
        ====================================================== -->
        <section class="zfi-prime-sponsor">
            <div class="container">
                <article class="zfi-prime-sponsor__card">
                    <div class="zfi-prime-sponsor__logo">
                        <img
                            src="https://www.zfinstitutes.com/wp-content/uploads/al_opt_content/IMAGE/www.zfinstitutes.com/wp-content/uploads/2023/07/zfi_usa.jpg.bv.webp"
                            alt="Zakat Foundation of America"
                        >
                        <span><i class="fa fa-star" aria-hidden="true"></i> Prime Funding Sponsor</span>
                    </div>

                    <div class="zfi-prime-sponsor__content">
                        <span class="zfi-partners-eyebrow zfi-partners-eyebrow--light">Funding Sponsor</span>
                        <h2>Zakat Foundation of America</h2>
                        <p class="zfi-prime-sponsor__lead">
                            One of North America's leading Muslim nonprofits and the prime
                            sponsor of Zakat Foundation Institute.
                        </p>
                        <p>
                            Zakat Foundation of America generously funds ZFI's annual Graduate
                            Fellowships and supports eligible candidates pursuing the MS in
                            Philanthropic Studies at the Indiana University Lilly Family School
                            of Philanthropy.
                        </p>

                        <details class="zfi-partner-story zfi-partner-story--dark">
                            <summary>
                                Read the Full Partner Story
                                <i class="fa fa-chevron-down" aria-hidden="true"></i>
                            </summary>
                            <div>
                                <p>
                                    Founded in the United States in 2001 by Halil Demir, Zakat
                                    Foundation is inspired by the Muslim charitable practices of
                                    zakat and sadaqah and Islam's principles of stewardship and
                                    service to humanity.
                                </p>
                                <p>
                                    The foundation provides humanitarian aid that meets urgent needs
                                    while establishing long-term development projects for individual
                                    and community growth. Its sustainable approach reflects the spirit
                                    of cooperative internationalism needed in an increasingly unstable world.
                                </p>
                                <p>
                                    Guided by peace, dignity, and social justice, its leadership and staff
                                    bring hope and opportunity to communities in some of the world's most
                                    challenging regions. Its programming includes refugee support, mental
                                    health services, education, disaster assistance, and food assistance
                                    in the United States and internationally.
                                </p>
                            </div>
                        </details>

                        <a
                            href="https://www.zakat.org/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="zfi-prime-sponsor__button"
                        >
                            Visit Website
                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </div>
        </section>

        <!-- =====================================================
             PARTNER NETWORK
        ====================================================== -->
        <section class="zfi-partner-network">
            <div class="container">
                <header class="zfi-partner-network__heading">
                    <span class="zfi-partners-eyebrow">Our Collaborative Network</span>
                    <h2>Education and Development Partners</h2>
                    <p>
                        Three organizations extending ZFI's academic reach,
                        funding capacity, and sustainable community impact.
                    </p>
                </header>

                <div class="zfi-partner-grid">
                    <!-- Lilly Family School of Philanthropy -->
                    <article class="zfi-partner-card">
                        <div class="zfi-partner-card__logo">
                            <span class="zfi-partner-card__number">01</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/al_opt_content/IMAGE/www.zfinstitutes.com/wp-content/uploads/2023/07/lilly_family.jpg.bv.webp"
                                alt="Indiana University Lilly Family School of Philanthropy"
                                loading="lazy"
                            >
                        </div>

                        <div class="zfi-partner-card__content">
                            <span class="zfi-partner-card__type">Educational Partner</span>
                            <h3>Indiana University Lilly Family School of Philanthropy</h3>
                            <p>
                                The world's first school dedicated solely to the study and
                                teaching of philanthropy and a key academic pathway for ZFI fellows.
                            </p>

                            <details class="zfi-partner-story">
                                <summary>
                                    Read Full Story
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </summary>
                                <div>
                                    <p>
                                        After successfully completing the ZFI Graduate Fellowship,
                                        students may enroll in the fully funded flagship MS in
                                        Philanthropic Studies offered by the Lilly Family School.
                                    </p>
                                    <p>
                                        Established in 2012 and inaugurated in 2013, the school was
                                        named for one of America's great philanthropic families. Its
                                        history builds on the Center on Philanthropy at Indiana University,
                                        founded at IUPUI in 1987.
                                    </p>
                                    <p>
                                        Indiana University established the field of philanthropic studies,
                                        created the nation's first bachelor's, master's, and PhD degrees in
                                        the field, and developed the nation's first endowed chair in philanthropy.
                                    </p>
                                    <p>
                                        The center brought together Indiana University, The Fund Raising School,
                                        and Lilly Endowment to serve the nonprofit sector through teaching,
                                        research, and service grounded in the liberal arts. Lake Institute on
                                        Faith &amp; Giving followed in 2002, and the Women's Philanthropy Institute
                                        joined in 2004.
                                    </p>
                                    <p>
                                        Today, the school plays a leading role in advancing philanthropy across
                                        the United States and around the world.
                                    </p>
                                </div>
                            </details>

                            <a
                                href="https://philanthropy.iupui.edu/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-partner-card__button"
                            >
                                Visit Website
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- NAMA Foundation -->
                    <article class="zfi-partner-card">
                        <div class="zfi-partner-card__logo">
                            <span class="zfi-partner-card__number">02</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo-2.png"
                                alt="NAMA Foundation"
                                loading="lazy"
                            >
                        </div>

                        <div class="zfi-partner-card__content">
                            <span class="zfi-partner-card__type">Funding Sponsor</span>
                            <h3>NAMA Foundation</h3>
                            <p>
                                An international grant provider supporting sustainable development,
                                education, civil-society capacity, youth, and volunteerism.
                            </p>

                            <details class="zfi-partner-story">
                                <summary>
                                    Read Full Story
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </summary>
                                <div>
                                    <p>
                                        NAMA Foundation is a nonprofit company limited by guarantee,
                                        registered in Malaysia in 2004. It aspires to lead grants for
                                        sustainable development by empowering the education sector and
                                        building the capacity of civil society.
                                    </p>
                                    <p>
                                        Guided by five-year strategic plans and experience across several
                                        countries, NAMA supports beneficiaries in improving their well-being
                                        independently and sustainably. The foundation aims to remain a catalyst
                                        for positive change now and in the future.
                                    </p>
                                </div>
                            </details>

                            <a
                                href="https://namafoundation.org/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-partner-card__button"
                            >
                                Visit Website
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Africa Education and Development Trust -->
                    <article class="zfi-partner-card">
                        <div class="zfi-partner-card__logo">
                            <span class="zfi-partner-card__number">03</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo.png"
                                alt="Africa Education and Development Trust"
                                loading="lazy"
                            >
                        </div>

                        <div class="zfi-partner-card__content">
                            <span class="zfi-partner-card__type">Educational Partner</span>
                            <h3>Africa Education &amp; Development Trust</h3>
                            <p>
                                A Kenyan nonprofit uplifting communities through innovative,
                                sustainable education-financing solutions.
                            </p>

                            <details class="zfi-partner-story">
                                <summary>
                                    Read Full Story
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </summary>
                                <div>
                                    <p>
                                        The Africa Education and Development Trust is registered under
                                        Kenya's Trustees (Perpetual Succession) Act. It developed an
                                        interest-free study-loan model for postgraduate, undergraduate,
                                        and diploma students as a sustainable alternative to traditional
                                        scholarships and bursaries.
                                    </p>
                                    <p>
                                        Its revolving fund provides immediate assistance while allowing
                                        future generations to benefit from the same resources. What began
                                        as a pilot has grown into a successful program designed for possible
                                        replication in other regions and countries.
                                    </p>
                                    <p>
                                        AEDT has supported 2,838 beneficiaries across different education
                                        levels, each representing the life-changing potential of accessible
                                        and sustainable education financing.
                                    </p>
                                </div>
                            </details>

                            <a
                                href="https://www.elimishatrust.or.ke/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="zfi-partner-card__button"
                            >
                                Visit Website
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- =====================================================
             CTA
        ====================================================== -->
        <section class="zfi-partners-cta">
            <div class="container">
                <div class="zfi-partners-cta__card">
                    <div>
                        <span class="zfi-partners-eyebrow zfi-partners-eyebrow--light">Study at ZFI</span>
                        <h2>Partnerships Creating Educational Pathways</h2>
                        <p>Discover the programs and fellowship opportunities made possible through collaboration.</p>
                    </div>
                    <a href="{{ url('/programs') }}">
                        Explore Our Programs
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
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
            --zfi-partners-blue: #055296;
            --zfi-partners-navy: #10344f;
            --zfi-partners-green: #82b295;
            --zfi-partners-text: #566b7b;
            --zfi-partners-light: #f5f8fa;
            --zfi-partners-border: #e2eaf0;
        }

        html { scroll-behavior: smooth; }

        /* Hero */

        .zfi-partners-hero {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 350px;
            height: 350px;
            overflow: hidden;
            padding: 50px 0 35px;
            background-image:
                linear-gradient(90deg,rgba(7,38,63,.95),rgba(5,82,150,.8) 56%,rgba(10,48,72,.54)),
                url("https://www.zfinstitutes.com/wp-content/uploads/al_opt_content/IMAGE/www.zfinstitutes.com/wp-content/uploads/2023/07/zfi_usa.jpg.bv.webp");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .zfi-partners-hero__pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
            background-size: 48px 48px;
            opacity: .45;
            pointer-events: none;
        }

        .zfi-partners-hero .container { position: relative; z-index: 1; }

        .zfi-partners-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: rgba(255,255,255,.62);
            font: 500 11px/1.4 "Poppins",sans-serif;
        }

        .zfi-partners-breadcrumb a { color: rgba(255,255,255,.82); text-decoration: none; }
        .zfi-partners-breadcrumb i { font-size: 7px; }

        .zfi-partners-hero__content {
            max-width: 700px;
            animation: zfiPartnersHero .85s cubic-bezier(.2,.75,.25,1) both;
        }

        .zfi-partners-eyebrow {
            display: inline-block;
            margin-bottom: 9px;
            color: var(--zfi-partners-green);
            font: 700 10px/1.4 "Poppins",sans-serif;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .zfi-partners-eyebrow--light { color: #b6dcc5; }

        .zfi-partners-hero h1 {
            margin: 0 0 10px;
            color: #fff;
            font: 700 clamp(38px,5vw,54px)/1.1 "Poppins",sans-serif;
            letter-spacing: -1.4px;
        }

        .zfi-partners-hero__content > p {
            max-width: 650px;
            margin: 0 0 17px;
            color: rgba(255,255,255,.77);
            font: 400 13px/1.65 "Poppins",sans-serif;
        }

        .zfi-partners-hero__button,
        .zfi-prime-sponsor__button,
        .zfi-partner-card__button,
        .zfi-partners-cta a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none !important;
            transition: transform .3s ease,background-color .3s ease,color .3s ease;
        }

        .zfi-partners-hero__button {
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-partners-green);
            color: var(--zfi-partners-navy) !important;
            font: 700 10px/1.4 "Poppins",sans-serif;
        }

        .zfi-partners-hero__button:hover { background: #fff; transform: translateY(-3px); }

        /* Introduction */

        .zfi-partners-intro {
            padding: 72px 0 42px;
            background: #fff;
        }

        .zfi-partners-heading,
        .zfi-partner-network__heading {
            max-width: 780px;
            margin: 0 auto 31px;
            text-align: center;
        }

        .zfi-partners-heading h2,
        .zfi-partner-network__heading h2,
        .zfi-prime-sponsor h2 {
            margin: 0 0 12px;
            color: var(--zfi-partners-navy);
            font: 700 clamp(28px,3.7vw,40px)/1.25 "Poppins",sans-serif;
            letter-spacing: -.8px;
        }

        .zfi-partners-heading p,
        .zfi-partner-network__heading p {
            margin: 0;
            color: var(--zfi-partners-text);
            font: 400 13.5px/1.75 "Poppins",sans-serif;
        }

        .zfi-partners-strengths {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 12px;
            max-width: 930px;
            margin: 0 auto;
        }

        .zfi-partners-strengths div {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            border: 1px solid var(--zfi-partners-border);
            border-radius: 11px;
            background: var(--zfi-partners-light);
            color: var(--zfi-partners-navy);
            font: 600 10.5px/1.4 "Poppins",sans-serif;
            transition: transform .3s ease,border-color .3s ease,box-shadow .3s ease;
        }

        .zfi-partners-strengths div:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-4px);
            box-shadow: 0 13px 28px rgba(16,52,79,.08);
        }

        .zfi-partners-strengths i { color: var(--zfi-partners-green); }

        /* Prime sponsor */

        .zfi-prime-sponsor {
            padding: 42px 0 78px;
            background: #fff;
        }

        .zfi-prime-sponsor__card {
            display: grid;
            grid-template-columns: 330px minmax(0,1fr);
            overflow: hidden;
            border-radius: 23px;
            background: linear-gradient(125deg,var(--zfi-partners-navy),var(--zfi-partners-blue));
            box-shadow: 0 26px 65px rgba(5,82,150,.22);
        }

        .zfi-prime-sponsor__logo {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 450px;
            padding: 38px;
            background: #fff;
        }

        .zfi-prime-sponsor__logo img {
            width: 100%;
            max-width: 270px;
            max-height: 175px;
            object-fit: contain;
            transition: transform .5s ease;
        }

        .zfi-prime-sponsor__card:hover .zfi-prime-sponsor__logo img { transform: scale(1.045); }

        .zfi-prime-sponsor__logo > span {
            position: absolute;
            bottom: 24px;
            left: 24px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: var(--zfi-partners-navy);
            color: #fff;
            font: 700 8px/1.4 "Poppins",sans-serif;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .zfi-prime-sponsor__logo > span i { color: var(--zfi-partners-green); }

        .zfi-prime-sponsor__content {
            align-self: center;
            padding: 42px;
        }

        .zfi-prime-sponsor h2 { color: #fff; font-size: 31px; }

        .zfi-prime-sponsor__content > p {
            margin: 0 0 12px;
            color: rgba(255,255,255,.72);
            font: 400 12px/1.72 "Poppins",sans-serif;
        }

        .zfi-prime-sponsor__lead {
            color: #fff !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
        }

        .zfi-prime-sponsor__button {
            margin-top: 18px;
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-partners-green);
            color: var(--zfi-partners-navy) !important;
            font: 700 9.5px/1.4 "Poppins",sans-serif;
        }

        .zfi-prime-sponsor__button:hover { background: #fff; transform: translateY(-3px); }

        /* Stories */

        .zfi-partner-story {
            margin-top: 14px;
            border-top: 1px solid var(--zfi-partners-border);
        }

        .zfi-partner-story summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 13px;
            color: var(--zfi-partners-blue);
            font: 700 9.5px/1.4 "Poppins",sans-serif;
            cursor: pointer;
            list-style: none;
        }

        .zfi-partner-story summary::-webkit-details-marker { display: none; }
        .zfi-partner-story summary i { transition: transform .3s ease; }
        .zfi-partner-story[open] summary i { transform: rotate(180deg); }

        .zfi-partner-story > div {
            padding-top: 12px;
            animation: zfiPartnerStory .35s ease both;
        }

        .zfi-partner-story > div p {
            margin: 0 0 10px;
            color: var(--zfi-partners-text);
            font: 400 10.5px/1.7 "Poppins",sans-serif;
        }

        .zfi-partner-story--dark { border-color: rgba(255,255,255,.14); }
        .zfi-partner-story--dark summary { color: #b6dcc5; }
        .zfi-partner-story--dark > div p { color: rgba(255,255,255,.67); }

        /* Partner grid */

        .zfi-partner-network {
            padding: 78px 0 85px;
            background:
                linear-gradient(rgba(5,82,150,.02) 1px,transparent 1px),
                linear-gradient(90deg,rgba(5,82,150,.02) 1px,transparent 1px),
                radial-gradient(circle at 8% 14%,rgba(130,178,149,.13),transparent 25%),
                var(--zfi-partners-light);
            background-size: 45px 45px,45px 45px,auto,auto;
        }

        .zfi-partner-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 20px;
        }

        .zfi-partner-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--zfi-partners-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 15px 40px rgba(16,52,79,.09);
            transition: transform .35s ease,box-shadow .35s ease,border-color .35s ease;
        }

        .zfi-partner-card:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-6px);
            box-shadow: 0 25px 55px rgba(16,52,79,.14);
        }

        .zfi-partner-card__logo {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 175px;
            padding: 25px;
            border-bottom: 1px solid var(--zfi-partners-border);
            background: #fff;
        }

        .zfi-partner-card__logo img {
            max-width: 100%;
            max-height: 115px;
            object-fit: contain;
            transition: transform .5s ease;
        }

        .zfi-partner-card:hover .zfi-partner-card__logo img { transform: scale(1.045); }

        .zfi-partner-card__number {
            position: absolute;
            top: 13px;
            right: 17px;
            color: rgba(5,82,150,.065);
            font: 800 50px/1 "Poppins",sans-serif;
        }

        .zfi-partner-card__content {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: flex-start;
            padding: 24px;
        }

        .zfi-partner-card__type {
            margin-bottom: 6px;
            color: var(--zfi-partners-green);
            font: 700 8.5px/1.4 "Poppins",sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .zfi-partner-card h3 {
            min-height: 54px;
            margin: 0 0 9px;
            color: var(--zfi-partners-navy);
            font: 700 17px/1.45 "Poppins",sans-serif;
        }

        .zfi-partner-card__content > p {
            margin: 0;
            color: var(--zfi-partners-text);
            font: 400 10.5px/1.7 "Poppins",sans-serif;
        }

        .zfi-partner-card .zfi-partner-story { width: 100%; }

        .zfi-partner-card__button {
            margin-top: auto;
            padding-top: 17px;
            color: var(--zfi-partners-blue) !important;
            font: 700 9.5px/1.4 "Poppins",sans-serif;
        }

        .zfi-partner-card__button:hover { color: var(--zfi-partners-green) !important; }

        /* CTA */

        .zfi-partners-cta { padding: 70px 0; background: #fff; }

        .zfi-partners-cta__card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
            padding: 34px 38px;
            border-radius: 19px;
            background: linear-gradient(125deg,var(--zfi-partners-navy),var(--zfi-partners-blue));
            box-shadow: 0 22px 55px rgba(5,82,150,.19);
        }

        .zfi-partners-cta h2 {
            margin: 0 0 6px;
            color: #fff;
            font: 700 25px/1.3 "Poppins",sans-serif;
        }

        .zfi-partners-cta p {
            margin: 0;
            color: rgba(255,255,255,.68);
            font: 400 11.5px/1.6 "Poppins",sans-serif;
        }

        .zfi-partners-cta a {
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-partners-green);
            color: var(--zfi-partners-navy) !important;
            font: 700 10px/1.4 "Poppins",sans-serif;
            white-space: nowrap;
        }

        .zfi-partners-cta a:hover { background: #fff; transform: translateY(-3px); }

        /* Reveal animations */

        .zfi-partners-reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity .7s ease,transform .7s cubic-bezier(.2,.75,.25,1);
        }

        .zfi-partners-reveal.is-visible { opacity: 1; transform: translateY(0); }

        @keyframes zfiPartnersHero {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes zfiPartnerStory {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991px) {
            .zfi-partners-hero {
                min-height: 320px;
                height: 320px;
                padding: 42px 0 30px;
            }

            .zfi-partners-strengths { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .zfi-prime-sponsor__card { grid-template-columns: 260px minmax(0,1fr); }
            .zfi-prime-sponsor__logo { min-height: 470px; padding: 27px; }
            .zfi-prime-sponsor__content { padding: 32px; }
            .zfi-partner-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .zfi-partner-card:last-child { grid-column: 1/-1; max-width: calc(50% - 10px); width: 100%; justify-self: center; }
        }

        @media (max-width: 767px) {
            .zfi-partners-hero {
                min-height: 290px;
                height: 290px;
                padding: 34px 0 25px;
                background-position: 62% center;
            }

            .zfi-partners-hero h1 { font-size: 35px; }
            .zfi-partners-hero__content > p { font-size: 11.5px; }
            .zfi-partners-intro { padding: 58px 0 35px; }
            .zfi-prime-sponsor { padding: 32px 0 62px; }
            .zfi-partner-network { padding: 62px 0; }
            .zfi-partners-cta { padding: 55px 0; }

            .zfi-prime-sponsor__card { grid-template-columns: 1fr; }
            .zfi-prime-sponsor__logo { min-height: 220px; }
            .zfi-prime-sponsor__content { padding: 28px 23px; }

            .zfi-partner-grid { grid-template-columns: 1fr; }
            .zfi-partner-card:last-child { grid-column: auto; max-width: none; }
            .zfi-partner-card h3 { min-height: auto; }

            .zfi-partners-cta__card {
                align-items: flex-start;
                flex-direction: column;
                padding: 28px 24px;
            }
        }

        @media (max-width: 520px) {
            .zfi-partners-hero { min-height: 280px; height: 280px; }
            .zfi-partners-hero h1 { font-size: 30px; }
            .zfi-partners-strengths { grid-template-columns: 1fr; }
            .zfi-partners-cta a { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .zfi-partners-hero__content { animation: none; }
            .zfi-partners-reveal,
            .zfi-partners-reveal.is-visible { opacity: 1; transform: none; transition: none; }
            .zfi-partner-story > div { animation: none; }
            .zfi-partner-card,
            .zfi-partner-card img,
            .zfi-prime-sponsor__logo img,
            .zfi-partners-strengths div { transition: none; }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const revealItems = Array.from(document.querySelectorAll(
                ".zfi-partners-heading, .zfi-partners-strengths, .zfi-prime-sponsor__card, " +
                ".zfi-partner-network__heading, .zfi-partner-card, .zfi-partners-cta__card"
            ));

            revealItems.forEach(function (item) {
                item.classList.add("zfi-partners-reveal");
            });

            if (reduceMotion || !("IntersectionObserver" in window)) {
                revealItems.forEach(function (item) { item.classList.add("is-visible"); });
                return;
            }

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                });
            }, { threshold: .1, rootMargin: "0px 0px -35px 0px" });

            revealItems.forEach(function (item) { observer.observe(item); });

            document.querySelectorAll(".zfi-partner-story").forEach(function (story) {
                story.addEventListener("toggle", function () {
                    if (!story.open) return;
                    document.querySelectorAll(".zfi-partner-story[open]").forEach(function (other) {
                        if (other !== story) other.removeAttribute("open");
                    });
                });
            });
        });
    </script>

</body>
