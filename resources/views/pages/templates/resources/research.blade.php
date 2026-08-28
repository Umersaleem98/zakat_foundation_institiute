r@include('layouts.home.head')
<title>Research & Publications | Zakat Foundation Institute</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main>
        <!-- =====================================================
             PAGE HEADER
        ====================================================== -->
        <section class="zfi-research-hero" aria-labelledby="research-page-title">
            <div class="zfi-research-hero__pattern" aria-hidden="true"></div>

            <div class="container">
                <nav class="zfi-research-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Research &amp; Publications</span>
                </nav>

                <div class="zfi-research-hero__content">
                    <span class="zfi-research-eyebrow zfi-research-eyebrow--light">
                        Knowledge for Social Impact
                    </span>
                    <h1 id="research-page-title">Research &amp; Publications</h1>
                    <p>
                        Explore ZFI-sponsored journals and research authored by our team
                        across humanitarianism, philanthropy, governance, education,
                        nonprofit leadership, and public affairs.
                    </p>
                    <a href="#published-journals" class="zfi-research-hero__button">
                        Explore Our Research
                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             INTRODUCTION
        ====================================================== -->
        <section class="zfi-research-intro">
            <div class="container">
                <header class="zfi-research-heading">
                    <span class="zfi-research-eyebrow">Research at ZFI</span>
                    <h2>Scholarship That Informs Humanitarian Practice</h2>
                    <p>
                        ZFI supports open academic dialogue and interdisciplinary research
                        that helps scholars, practitioners, civil-society leaders, and
                        humanitarian organizations respond to complex global challenges.
                    </p>
                </header>

                <div class="zfi-research-strengths" aria-label="Research strengths">
                    <div><i class="fa fa-book" aria-hidden="true"></i><span>Peer-Reviewed Scholarship</span></div>
                    <div><i class="fa fa-unlock-alt" aria-hidden="true"></i><span>Open Access</span></div>
                    <div><i class="fa fa-university" aria-hidden="true"></i><span>Academic Collaboration</span></div>
                    <div><i class="fa fa-globe" aria-hidden="true"></i><span>Global Relevance</span></div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             PUBLISHED JOURNAL
        ====================================================== -->
        <section class="zfi-journal-section" id="published-journals">
            <div class="container">
                <header class="zfi-journal-section__heading">
                    <span class="zfi-research-eyebrow">Our Published Journal</span>
                    <h2>Muslim Humanitarianism Review</h2>
                    <p>
                        An open-access platform advancing research and dialogue in
                        Muslim humanitarianism and related fields.
                    </p>
                </header>

                <article class="zfi-journal-feature">
                    <div class="zfi-journal-feature__cover">
                        <img
                            src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/Muslim-Humanitarianism-Review.png"
                            alt="Muslim Humanitarianism Review journal cover"
                        >
                        <span>Open Access Journal</span>
                    </div>

                    <div class="zfi-journal-feature__content">
                        <span class="zfi-research-eyebrow">Published Twice Annually</span>
                        <h3>Muslim Humanitarianism Review (MHR)</h3>
                        <p class="zfi-journal-feature__lead">
                            MHR fosters scholarly dialogue and advances research in humanitarian
                            affairs, philanthropy, civil society, public affairs, and Muslim
                            humanitarianism.
                        </p>
                        <p>
                            The peer-reviewed journal is published in September and March and is
                            sponsored by Zakat Foundation Institute. Editorial operations bring
                            together ZFI and the Muslim Philanthropy Initiative at the Indiana
                            University Lilly Family School of Philanthropy, with publication by
                            Indiana University Press.
                        </p>

                        <div class="zfi-journal-meta">
                            <div><i class="fa fa-check-circle" aria-hidden="true"></i><span>Peer Reviewed</span></div>
                            <div><i class="fa fa-calendar" aria-hidden="true"></i><span>March &amp; September</span></div>
                            <div><i class="fa fa-unlock" aria-hidden="true"></i><span>Open Access</span></div>
                        </div>

                        <div class="zfi-journal-issues">
                            <a
                                href="https://scholarworks.iu.edu/iupjournals/index.php/mhr/issue/view/204"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span>Journal Issue</span>
                                <strong>Explore Issue 204</strong>
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>

                            <a
                                href="https://scholarworks.iu.edu/iupjournals/index.php/mhr/issue/view/212"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span>Featured Issue</span>
                                <strong>Explore Issue 212</strong>
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <aside class="zfi-journal-editor">
                        <img
                            src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/Amjad-Mohamed-Saleem.png"
                            alt="Amjad Mohamed-Saleem"
                            loading="lazy"
                        >
                        <span>Journal Contributor</span>
                        <strong>Amjad Mohamed-Saleem</strong>
                        <p>Muslim Humanitarianism Review</p>
                    </aside>
                </article>
            </div>
        </section>

        <!-- =====================================================
             TEAM PUBLICATIONS
        ====================================================== -->
        <section class="zfi-publications-section">
            <div class="container">
                <header class="zfi-publications-heading">
                    <span class="zfi-research-eyebrow">Selected Scholarship</span>
                    <h2>Publications Co-Authored by ZFI Team Members</h2>
                    <p>
                        Research spanning governance, education, political participation,
                        nonprofit leadership, public administration, and migration.
                    </p>
                </header>

                <div class="zfi-publications-grid">
                    <!-- Publication 01 -->
                    <article class="zfi-publication-card">
                        <div class="zfi-publication-card__image">
                            <span>2020</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-6.jpg"
                                alt="Public administration and ICT research publication"
                                loading="lazy"
                            >
                        </div>
                        <div class="zfi-publication-card__content">
                            <span class="zfi-publication-card__authors">Ataee, M. A., &amp; Farhat, Z. (2020)</span>
                            <h3>Role of ICT in Improving Efficiency of Public Administration</h3>
                            <p>
                                A case study of Herat Province, Afghanistan. Journal of Foreign
                                Languages, 8(1), 52–64.
                            </p>
                            <a href="https://jflcc.com/vol-8-no-1-june-2020-abstract-6-jflcc" target="_blank" rel="noopener noreferrer">
                                Read Publication <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Publication 02 -->
                    <article class="zfi-publication-card">
                        <div class="zfi-publication-card__image">
                            <span>2019</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-5.jpg"
                                alt="Education access and residential segregation research publication"
                                loading="lazy"
                            >
                        </div>
                        <div class="zfi-publication-card__content">
                            <span class="zfi-publication-card__authors">Farhat, Z., &amp; Farhat, Z. (2019)</span>
                            <h3>Accessing Education Among Muslims in India</h3>
                            <p>
                                Residential Segregation in Urban Landscape. Think India Journal,
                                22(12), 366–377.
                            </p>
                            <a href="https://thinkindiaquarterly.org/index.php/think-india/article/view/20121" target="_blank" rel="noopener noreferrer">
                                Read Publication <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Publication 03 -->
                    <article class="zfi-publication-card">
                        <div class="zfi-publication-card__image">
                            <span>2019</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/online-research-publication.jpg"
                                alt="Political participation and gender-gap research publication"
                                loading="lazy"
                            >
                        </div>
                        <div class="zfi-publication-card__content">
                            <span class="zfi-publication-card__authors">Farhat, Z. (2019)</span>
                            <h3>The Gender Gap in Political Participation</h3>
                            <p>
                                The Gender Gap in Political Participation in Nagaland Politics:
                                A Question of “Mind-Set”.
                            </p>
                            <a href="https://www.researchgate.net/publication/367559625_The_Gender_Gap_in_the_Political_Participation_in_Nagaland_Politics_A_question_of_Mind-Set" target="_blank" rel="noopener noreferrer">
                                Read Publication <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Publication 04 -->
                    <article class="zfi-publication-card">
                        <div class="zfi-publication-card__image">
                            <span>2016</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/Best-Online-Journals-for-Research-Publication-in-2025-Free-Paid-Options.jpg"
                                alt="Quality education in urban Rajasthan research publication"
                                loading="lazy"
                            >
                        </div>
                        <div class="zfi-publication-card__content">
                            <span class="zfi-publication-card__authors">Farhat, Z., &amp; Sole, N. A. (2016)</span>
                            <h3>Quality Education in Urban Areas</h3>
                            <p>
                                The Status of Rajasthan. International Journal of Research in
                                Social Sciences, 6(6), 104–119.
                            </p>
                            <a href="https://indianjournals.com/article/ijrss-6-6-008" target="_blank" rel="noopener noreferrer">
                                Read Publication <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Publication 05 -->
                    <article class="zfi-publication-card">
                        <div class="zfi-publication-card__image">
                            <span>2021</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-3.jpg"
                                alt="Bureaucratic leadership research publication"
                                loading="lazy"
                            >
                        </div>
                        <div class="zfi-publication-card__content">
                            <span class="zfi-publication-card__authors">Nag, D., &amp; Farhat, Z. (2021)</span>
                            <h3>Bureaucratic Leadership at Ground Level</h3>
                            <p>
                                A case study of Block Development Officers in West Bengal, India.
                                Indian Journal of Public Administration, 67(2), 188–200.
                            </p>
                            <a href="https://journals.sagepub.com/doi/abs/10.1177/00195561211025976" target="_blank" rel="noopener noreferrer">
                                Read Publication <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Publication 06 -->
                    <article class="zfi-publication-card">
                        <div class="zfi-publication-card__image">
                            <span>2021</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-2.jpg"
                                alt="Muslim-American nonprofits and COVID-19 research publication"
                                loading="lazy"
                            >
                        </div>
                        <div class="zfi-publication-card__content">
                            <span class="zfi-publication-card__authors">Noor, Z., Wasif, R., Siddiqui, S., &amp; Khan, S. (2021)</span>
                            <h3>Racialized Minorities, Trust, and Crisis</h3>
                            <p>
                                Muslim-American nonprofits, their leadership, and government
                                relations during COVID-19. Nonprofit Management and Leadership.
                            </p>
                            <a href="https://onlinelibrary.wiley.com/doi/10.1002/nml.21486" target="_blank" rel="noopener noreferrer">
                                Read Publication <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Publication 07 -->
                    <article class="zfi-publication-card zfi-publication-card--last">
                        <div class="zfi-publication-card__image">
                            <span>2021</span>
                            <img
                                src="https://www.zfinstitutes.com/wp-content/uploads/2026/06/images-4.jpg"
                                alt="Ethnic organizations and immigrant engineers research publication"
                                loading="lazy"
                            >
                        </div>
                        <div class="zfi-publication-card__content">
                            <span class="zfi-publication-card__authors">Sabharwal, M., Varma, R., &amp; Noor, Z. (2021)</span>
                            <h3>Ethnic Organizations and Adaptation</h3>
                            <p>
                                A case study of Indian immigrant engineers in the US. Perspectives
                                on Global Development and Technology, 20(4), 317–335.
                            </p>
                            <a href="https://brill.com/view/journals/pgdt/20/4/article-p317_2.xml" target="_blank" rel="noopener noreferrer">
                                Read Publication <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- =====================================================
             CTA
        ====================================================== -->
        <section class="zfi-research-cta">
            <div class="container">
                <div class="zfi-research-cta__card">
                    <div>
                        <span class="zfi-research-eyebrow zfi-research-eyebrow--light">Advance Knowledge</span>
                        <h2>Study Humanitarian Leadership at ZFI</h2>
                        <p>Explore programs that connect rigorous scholarship with real-world service.</p>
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
            --zfi-research-blue: #055296;
            --zfi-research-navy: #10344f;
            --zfi-research-green: #82b295;
            --zfi-research-text: #566b7b;
            --zfi-research-light: #f5f8fa;
            --zfi-research-border: #e2eaf0;
        }

        html { scroll-behavior: smooth; }

        /* Hero */

        .zfi-research-hero {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 350px;
            height: 350px;
            overflow: hidden;
            padding: 50px 0 35px;
            background-image:
                linear-gradient(90deg,rgba(7,38,63,.96),rgba(5,82,150,.82) 56%,rgba(10,48,72,.52)),
                url("https://www.zfinstitutes.com/wp-content/uploads/2026/08/Muslim-Humanitarianism-Review.png");
            background-position: center 36%;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .zfi-research-hero__pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
            background-size: 48px 48px;
            opacity: .45;
            pointer-events: none;
        }

        .zfi-research-hero .container { position: relative; z-index: 1; }

        .zfi-research-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: rgba(255,255,255,.62);
            font: 500 11px/1.4 "Poppins",sans-serif;
        }

        .zfi-research-breadcrumb a { color: rgba(255,255,255,.82); text-decoration: none; }
        .zfi-research-breadcrumb i { font-size: 7px; }

        .zfi-research-hero__content {
            max-width: 760px;
            animation: zfiResearchHero .85s cubic-bezier(.2,.75,.25,1) both;
        }

        .zfi-research-eyebrow {
            display: inline-block;
            margin-bottom: 9px;
            color: var(--zfi-research-green);
            font: 700 10px/1.4 "Poppins",sans-serif;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .zfi-research-eyebrow--light { color: #b6dcc5; }

        .zfi-research-hero h1 {
            margin: 0 0 10px;
            color: #fff;
            font: 700 clamp(36px,5vw,52px)/1.1 "Poppins",sans-serif;
            letter-spacing: -1.4px;
        }

        .zfi-research-hero__content > p {
            max-width: 680px;
            margin: 0 0 17px;
            color: rgba(255,255,255,.77);
            font: 400 13px/1.65 "Poppins",sans-serif;
        }

        .zfi-research-hero__button,
        .zfi-research-cta a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-research-green);
            color: var(--zfi-research-navy) !important;
            font: 700 10px/1.4 "Poppins",sans-serif;
            text-decoration: none !important;
            transition: transform .3s ease,background-color .3s ease;
        }

        .zfi-research-hero__button:hover,
        .zfi-research-cta a:hover { background: #fff; transform: translateY(-3px); }

        /* Intro */

        .zfi-research-intro {
            padding: 72px 0 48px;
            background: #fff;
        }

        .zfi-research-heading,
        .zfi-journal-section__heading,
        .zfi-publications-heading {
            max-width: 790px;
            margin: 0 auto 32px;
            text-align: center;
        }

        .zfi-research-heading h2,
        .zfi-journal-section__heading h2,
        .zfi-publications-heading h2 {
            margin: 0 0 12px;
            color: var(--zfi-research-navy);
            font: 700 clamp(28px,3.7vw,40px)/1.25 "Poppins",sans-serif;
            letter-spacing: -.8px;
        }

        .zfi-research-heading p,
        .zfi-journal-section__heading p,
        .zfi-publications-heading p {
            margin: 0;
            color: var(--zfi-research-text);
            font: 400 13.5px/1.75 "Poppins",sans-serif;
        }

        .zfi-research-strengths {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 12px;
            max-width: 940px;
            margin: 0 auto;
        }

        .zfi-research-strengths div {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            border: 1px solid var(--zfi-research-border);
            border-radius: 11px;
            background: var(--zfi-research-light);
            color: var(--zfi-research-navy);
            font: 600 10.5px/1.4 "Poppins",sans-serif;
            transition: transform .3s ease,border-color .3s ease,box-shadow .3s ease;
        }

        .zfi-research-strengths div:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-4px);
            box-shadow: 0 13px 28px rgba(16,52,79,.08);
        }

        .zfi-research-strengths i { color: var(--zfi-research-green); }

        /* Journal */

        .zfi-journal-section {
            padding: 48px 0 82px;
            background: #fff;
        }

        .zfi-journal-feature {
            display: grid;
            grid-template-columns: 280px minmax(0,1fr) 170px;
            overflow: hidden;
            border: 1px solid var(--zfi-research-border);
            border-radius: 23px;
            background: var(--zfi-research-light);
            box-shadow: 0 24px 62px rgba(16,52,79,.13);
        }

        .zfi-journal-feature__cover {
            position: relative;
            min-height: 520px;
            overflow: hidden;
            background: var(--zfi-research-navy);
        }

        .zfi-journal-feature__cover img {
            width: 100%;
            height: 100%;
            min-height: 520px;
            object-fit: cover;
            object-position: center;
            transition: transform .65s ease;
        }

        .zfi-journal-feature:hover .zfi-journal-feature__cover img { transform: scale(1.035); }

        .zfi-journal-feature__cover > span {
            position: absolute;
            bottom: 20px;
            left: 18px;
            padding: 8px 11px;
            border-radius: 999px;
            background: rgba(5,82,150,.82);
            color: #fff;
            font: 700 8px/1.4 "Poppins",sans-serif;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .zfi-journal-feature__content {
            align-self: center;
            padding: 38px;
        }

        .zfi-journal-feature__content h3 {
            margin: 0 0 12px;
            color: var(--zfi-research-navy);
            font: 700 27px/1.3 "Poppins",sans-serif;
        }

        .zfi-journal-feature__content > p {
            margin: 0 0 12px;
            color: var(--zfi-research-text);
            font: 400 11.5px/1.72 "Poppins",sans-serif;
        }

        .zfi-journal-feature__lead {
            padding-left: 14px;
            border-left: 3px solid var(--zfi-research-green);
            color: var(--zfi-research-navy) !important;
            font-size: 13px !important;
            font-weight: 500 !important;
        }

        .zfi-journal-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 18px 0;
        }

        .zfi-journal-meta div {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 9px;
            border: 1px solid var(--zfi-research-border);
            border-radius: 999px;
            background: #fff;
            color: var(--zfi-research-blue);
            font: 600 8px/1.3 "Poppins",sans-serif;
        }

        .zfi-journal-meta i { color: var(--zfi-research-green); }

        .zfi-journal-issues {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 10px;
        }

        .zfi-journal-issues a {
            position: relative;
            display: block;
            padding: 13px 34px 13px 13px;
            border: 1px solid var(--zfi-research-border);
            border-radius: 10px;
            background: #fff;
            text-decoration: none !important;
            transition: transform .3s ease,border-color .3s ease,box-shadow .3s ease;
        }

        .zfi-journal-issues a:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(16,52,79,.08);
        }

        .zfi-journal-issues span,
        .zfi-journal-issues strong { display: block; }

        .zfi-journal-issues span {
            margin-bottom: 3px;
            color: var(--zfi-research-green);
            font: 700 7.5px/1.3 "Poppins",sans-serif;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .zfi-journal-issues strong {
            color: var(--zfi-research-navy);
            font: 700 10px/1.4 "Poppins",sans-serif;
        }

        .zfi-journal-issues i {
            position: absolute;
            top: 50%;
            right: 13px;
            color: var(--zfi-research-blue);
            font-size: 9px;
            transform: translateY(-50%);
        }

        .zfi-journal-editor {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 20px;
            border-left: 1px solid var(--zfi-research-border);
            background: #fff;
            text-align: center;
        }

        .zfi-journal-editor img {
            width: 108px;
            height: 108px;
            margin-bottom: 13px;
            border: 4px solid var(--zfi-research-light);
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 10px 25px rgba(16,52,79,.13);
        }

        .zfi-journal-editor span {
            color: var(--zfi-research-green);
            font: 700 7.5px/1.3 "Poppins",sans-serif;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .zfi-journal-editor strong {
            margin: 5px 0 3px;
            color: var(--zfi-research-navy);
            font: 700 12px/1.4 "Poppins",sans-serif;
        }

        .zfi-journal-editor p {
            margin: 0;
            color: var(--zfi-research-text);
            font: 400 8.5px/1.5 "Poppins",sans-serif;
        }

        /* Publications */

        .zfi-publications-section {
            padding: 82px 0;
            background:
                linear-gradient(rgba(5,82,150,.02) 1px,transparent 1px),
                linear-gradient(90deg,rgba(5,82,150,.02) 1px,transparent 1px),
                radial-gradient(circle at 8% 14%,rgba(130,178,149,.13),transparent 25%),
                var(--zfi-research-light);
            background-size: 45px 45px,45px 45px,auto,auto;
        }

        .zfi-publications-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 20px;
        }

        .zfi-publication-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--zfi-research-border);
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 14px 38px rgba(16,52,79,.08);
            transition: transform .35s ease,box-shadow .35s ease,border-color .35s ease;
        }

        .zfi-publication-card:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-6px);
            box-shadow: 0 24px 52px rgba(16,52,79,.13);
        }

        .zfi-publication-card__image {
            position: relative;
            height: 155px;
            overflow: hidden;
            background: #e9f0f4;
        }

        .zfi-publication-card__image::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,rgba(8,42,67,.3),transparent 58%);
            content: "";
        }

        .zfi-publication-card__image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s ease;
        }

        .zfi-publication-card:hover .zfi-publication-card__image img { transform: scale(1.05); }

        .zfi-publication-card__image > span {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 2;
            padding: 6px 9px;
            border-radius: 999px;
            background: rgba(5,82,150,.86);
            color: #fff;
            font: 700 8px/1.3 "Poppins",sans-serif;
        }

        .zfi-publication-card__content {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: flex-start;
            padding: 21px;
        }

        .zfi-publication-card__authors {
            margin-bottom: 7px;
            color: var(--zfi-research-green);
            font: 700 8px/1.45 "Poppins",sans-serif;
            letter-spacing: .25px;
        }

        .zfi-publication-card h3 {
            margin: 0 0 8px;
            color: var(--zfi-research-navy);
            font: 700 16px/1.45 "Poppins",sans-serif;
        }

        .zfi-publication-card p {
            margin: 0 0 15px;
            color: var(--zfi-research-text);
            font: 400 10.5px/1.7 "Poppins",sans-serif;
        }

        .zfi-publication-card a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
            color: var(--zfi-research-blue) !important;
            font: 700 9.5px/1.4 "Poppins",sans-serif;
            text-decoration: none !important;
        }

        .zfi-publication-card a:hover { color: var(--zfi-research-green) !important; }

        .zfi-publication-card--last { grid-column: 2; }

        /* CTA */

        .zfi-research-cta { padding: 70px 0; background: #fff; }

        .zfi-research-cta__card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
            padding: 34px 38px;
            border-radius: 19px;
            background: linear-gradient(125deg,var(--zfi-research-navy),var(--zfi-research-blue));
            box-shadow: 0 22px 55px rgba(5,82,150,.19);
        }

        .zfi-research-cta h2 {
            margin: 0 0 6px;
            color: #fff;
            font: 700 25px/1.3 "Poppins",sans-serif;
        }

        .zfi-research-cta p {
            margin: 0;
            color: rgba(255,255,255,.68);
            font: 400 11.5px/1.6 "Poppins",sans-serif;
        }

        .zfi-research-cta a { white-space: nowrap; }

        /* Animations */

        .zfi-research-reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity .7s ease,transform .7s cubic-bezier(.2,.75,.25,1);
        }

        .zfi-research-reveal.is-visible { opacity: 1; transform: translateY(0); }

        @keyframes zfiResearchHero {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991px) {
            .zfi-research-hero { min-height: 320px; height: 320px; padding: 42px 0 30px; }
            .zfi-research-strengths { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .zfi-journal-feature { grid-template-columns: 240px minmax(0,1fr); }
            .zfi-journal-editor { grid-column: 1/-1; flex-direction: row; gap: 12px; padding: 16px; border-top: 1px solid var(--zfi-research-border); border-left: 0; }
            .zfi-journal-editor img { width: 62px; height: 62px; margin: 0; }
            .zfi-publications-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .zfi-publication-card--last { grid-column: auto; }
        }

        @media (max-width: 767px) {
            .zfi-research-hero { min-height: 290px; height: 290px; padding: 34px 0 25px; background-position: 60% center; }
            .zfi-research-hero h1 { font-size: 31px; }
            .zfi-research-hero__content > p { font-size: 11.5px; }
            .zfi-research-intro { padding: 58px 0 38px; }
            .zfi-journal-section { padding: 38px 0 62px; }
            .zfi-publications-section { padding: 62px 0; }
            .zfi-research-cta { padding: 55px 0; }

            .zfi-journal-feature { grid-template-columns: 1fr; }
            .zfi-journal-feature__cover,
            .zfi-journal-feature__cover img { min-height: 420px; height: 420px; }
            .zfi-journal-feature__content { padding: 27px 23px; }

            .zfi-publications-grid { grid-template-columns: 1fr; }

            .zfi-research-cta__card { align-items: flex-start; flex-direction: column; padding: 28px 24px; }
        }

        @media (max-width: 520px) {
            .zfi-research-hero { min-height: 280px; height: 280px; }
            .zfi-research-hero h1 { font-size: 27px; }
            .zfi-research-strengths { grid-template-columns: 1fr; }
            .zfi-journal-feature__cover,
            .zfi-journal-feature__cover img { min-height: 355px; height: 355px; }
            .zfi-journal-issues { grid-template-columns: 1fr; }
            .zfi-research-cta a { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .zfi-research-hero__content { animation: none; }
            .zfi-research-reveal,
            .zfi-research-reveal.is-visible { opacity: 1; transform: none; transition: none; }
            .zfi-publication-card,
            .zfi-publication-card img,
            .zfi-journal-feature__cover img,
            .zfi-research-strengths div { transition: none; }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const revealItems = Array.from(document.querySelectorAll(
                ".zfi-research-heading, .zfi-research-strengths, .zfi-journal-section__heading, " +
                ".zfi-journal-feature, .zfi-publications-heading, .zfi-publication-card, .zfi-research-cta__card"
            ));

            revealItems.forEach(function (item) { item.classList.add("zfi-research-reveal"); });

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
        });
    </script>

</body>
