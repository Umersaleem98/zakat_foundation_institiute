@include('layouts.home.head')

<title>Alumni | Zakat Foundation Institute</title>

<style>
    :root {
        --a-blue: #07569b;
        --a-blue-dark: #063d6d;
        --a-navy: #102f49;
        --a-green: #7caf8e;
        --a-green-dark: #527e62;
        --a-ink: #263b49;
        --a-muted: #687985;
        --a-light: #f4f8fa;
        --a-white: #fff;
        --a-border: #dce7ec;
        --a-gold: #d4b16a;
        --a-shadow: 0 18px 48px rgba(16, 47, 73, .11)
    }

    * {
        box-sizing: border-box
    }

    html {
        scroll-behavior: smooth
    }

    body {
        overflow-x: hidden
    }

    .alumni-page {
        color: var(--a-ink);
        font-family: "Poppins", sans-serif;
        background: #fff
    }

    .alumni-page h1,
    .alumni-page h2,
    .alumni-page h3,
    .alumni-page p {
        margin-top: 0
    }

    .alumni-container {
        width: min(1180px, calc(100% - 40px));
        margin-inline: auto
    }

    .alumni-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        min-height: 350px;
        align-items: center;
        overflow: hidden;
        color: #fff;
        background: linear-gradient(90deg, rgba(7, 41, 67, .96), rgba(7, 63, 112, .8) 53%, rgba(7, 86, 155, .48)), url('https://www.zfinstitutes.com/wp-content/uploads/2026/05/ZFI-press-release-3-22-21-1024x576.webp') center 44%/cover no-repeat
    }

    .alumni-hero:after {
        position: absolute;
        inset: auto 0 0;
        z-index: -1;
        height: 5px;
        content: "";
        background: linear-gradient(90deg, var(--a-gold), var(--a-green), var(--a-blue))
    }

    .alumni-hero__content {
        max-width: 830px;
        padding: 54px 0
    }

    .alumni-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 14px;
        color: #e4f3e9;
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase
    }

    .alumni-eyebrow:before {
        width: 29px;
        height: 2px;
        content: "";
        background: var(--a-gold)
    }

    .alumni-hero h1 {
        margin-bottom: 14px;
        color: #fff;
        font-size: clamp(2.2rem, 5vw, 4rem);
        font-weight: 700;
        letter-spacing: -.045em;
        line-height: 1.08
    }

    .alumni-hero p {
        max-width: 690px;
        margin-bottom: 20px;
        color: rgba(255, 255, 255, .87);
        line-height: 1.75
    }

    .alumni-breadcrumbs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        font-size: .84rem
    }

    .alumni-breadcrumbs a {
        color: #dcf0e2;
        text-decoration: none
    }

    .alumni-breadcrumbs a:hover {
        color: #fff
    }

    .alumni-section {
        padding: 82px 0
    }

    .alumni-section--soft {
        background: var(--a-light)
    }

    .alumni-kicker {
        display: block;
        margin-bottom: 9px;
        color: var(--a-green-dark);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase
    }

    .alumni-title {
        margin-bottom: 16px;
        color: var(--a-navy);
        font-size: clamp(1.85rem, 3.4vw, 2.85rem);
        font-weight: 700;
        letter-spacing: -.035em;
        line-height: 1.2
    }

    .alumni-title:after {
        display: block;
        width: 56px;
        height: 4px;
        margin-top: 17px;
        border-radius: 99px;
        content: "";
        background: var(--a-green)
    }

    .alumni-center {
        max-width: 770px;
        margin: 0 auto 38px;
        text-align: center
    }

    .alumni-center .alumni-title:after {
        margin-inline: auto
    }

    .alumni-center p {
        margin-bottom: 0;
        color: var(--a-muted);
        line-height: 1.76
    }

    .alumni-intro {
        display: grid;
        grid-template-columns: .8fr 1.2fr;
        gap: 45px;
        align-items: start
    }

    .alumni-intro__copy {
        padding: 27px 30px;
        border: 1px solid var(--a-border);
        border-left: 4px solid var(--a-blue);
        border-radius: 0 17px 17px 0;
        background: var(--a-light);
        box-shadow: 0 10px 28px rgba(16, 47, 73, .06)
    }

    .alumni-intro__copy p {
        margin-bottom: 0;
        color: var(--a-muted);
        line-height: 1.88
    }

    .alumni-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-top: 30px
    }

    .alumni-stat {
        padding: 22px 18px;
        border: 1px solid var(--a-border);
        border-radius: 14px;
        text-align: center;
        background: #fff
    }

    .alumni-stat strong {
        display: block;
        margin-bottom: 4px;
        color: var(--a-blue);
        font-size: 1.6rem
    }

    .alumni-stat span {
        color: var(--a-muted);
        font-size: .76rem;
        font-weight: 600
    }

    .alumni-tools {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 29px
    }

    .alumni-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px
    }

    .alumni-filter {
        padding: 10px 15px;
        border: 1px solid var(--a-border);
        border-radius: 99px;
        color: var(--a-muted);
        font: 600 .76rem "Poppins", sans-serif;
        background: #fff;
        cursor: pointer
    }

    .alumni-filter.is-active {
        border-color: var(--a-blue);
        color: #fff;
        background: var(--a-blue)
    }

    .alumni-search {
        position: relative;
        width: min(100%, 320px)
    }

    .alumni-search input {
        width: 100%;
        height: 44px;
        padding: 10px 15px 10px 40px;
        border: 1px solid var(--a-border);
        border-radius: 10px;
        color: var(--a-ink);
        font: 400 .82rem "Poppins", sans-serif;
        background: #fff;
        outline: none
    }

    .alumni-search input:focus {
        border-color: var(--a-blue);
        box-shadow: 0 0 0 3px rgba(7, 86, 155, .1)
    }

    .alumni-search:before {
        position: absolute;
        top: 11px;
        left: 15px;
        color: var(--a-blue);
        content: "⌕";
        font-size: 1.1rem
    }

    .alumni-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        align-items: start
    }

    .alumni-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--a-border);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 11px 32px rgba(16, 47, 73, .07);
        transition: transform .3s ease, box-shadow .3s ease
    }

    .alumni-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 47px rgba(16, 47, 73, .14)
    }

    .alumni-card[hidden] {
        display: none
    }

    .alumni-card__head {
        position: relative;
        display: flex;
        min-height: 145px;
        align-items: center;
        gap: 18px;
        padding: 25px;
        color: #fff;
        background: radial-gradient(circle at 100% 0, rgba(124, 175, 142, .46), transparent 42%), var(--a-navy)
    }

    .alumni-avatar {
        display: grid;
        flex: 0 0 72px;
        width: 72px;
        height: 72px;
        place-items: center;
        border: 2px solid rgba(255, 255, 255, .28);
        border-radius: 50%;
        color: #fff;
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: .03em;
        background: linear-gradient(145deg, var(--a-blue), var(--a-green-dark));
        box-shadow: 0 10px 25px rgba(0, 0, 0, .18)
    }

    .alumni-card__head h3 {
        margin-bottom: 5px;
        color: #fff;
        font-size: 1.12rem;
        line-height: 1.35
    }

    .alumni-card__head p {
        margin-bottom: 0;
        color: rgba(255, 255, 255, .72);
        font-size: .76rem
    }

    .alumni-country {
        display: inline-flex;
        margin-top: 8px;
        padding: 5px 9px;
        border-radius: 99px;
        color: #e3f3e8;
        font-size: .66rem;
        font-weight: 700;
        background: rgba(255, 255, 255, .1)
    }

    .alumni-card__body {
        padding: 23px
    }

    .alumni-card__summary {
        display: -webkit-box;
        overflow: hidden;
        margin-bottom: 17px;
        color: var(--a-muted);
        font-size: .85rem;
        line-height: 1.72;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 4
    }

    .alumni-card details {
        border-top: 1px solid var(--a-border)
    }

    .alumni-card summary {
        position: relative;
        padding: 16px 25px;
        color: var(--a-blue);
        font-size: .78rem;
        font-weight: 700;
        cursor: pointer;
        list-style: none
    }

    .alumni-card summary::-webkit-details-marker {
        display: none
    }

    .alumni-card summary:after {
        position: absolute;
        right: 24px;
        content: "+"
    }

    .alumni-card details[open] summary:after {
        content: "−"
    }

    .alumni-card__story {
        padding: 0 24px 23px
    }

    .alumni-card__story p {
        color: var(--a-muted);
        font-size: .83rem;
        line-height: 1.72
    }

    .alumni-card__story p:last-child {
        margin-bottom: 0
    }

    .alumni-empty {
        display: none;
        padding: 35px;
        border: 1px dashed var(--a-border);
        border-radius: 15px;
        color: var(--a-muted);
        text-align: center;
        background: #fff
    }

    .alumni-empty.is-visible {
        display: block
    }

    .alumni-voice {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 30px;
        align-items: center;
        padding: 42px 45px;
        border-radius: 22px;
        color: #fff;
        background: radial-gradient(circle at 90% 0, rgba(212, 177, 106, .35), transparent 35%), var(--a-blue-dark);
        box-shadow: var(--a-shadow)
    }

    .alumni-voice h2 {
        margin-bottom: 9px;
        color: #fff;
        font-size: clamp(1.65rem, 3vw, 2.35rem)
    }

    .alumni-voice p {
        max-width: 690px;
        margin-bottom: 0;
        color: rgba(255, 255, 255, .79);
        line-height: 1.75
    }

    .alumni-button {
        display: inline-flex;
        min-height: 46px;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        border: 1px solid var(--a-green);
        border-radius: 9px;
        color: var(--a-navy);
        font-size: .82rem;
        font-weight: 700;
        text-decoration: none;
        background: #b9d9c4;
        transition: .25s ease
    }

    .alumni-button:hover {
        color: var(--a-navy);
        text-decoration: none;
        background: #fff;
        transform: translateY(-2px)
    }

    .alumni-reveal {
        opacity: 0;
        transform: translateY(25px);
        transition: opacity .7s ease, transform .7s ease
    }

    .alumni-reveal.is-visible {
        opacity: 1;
        transform: none
    }

    @media(max-width:991px) {
        .alumni-hero {
            min-height: 320px
        }

        .alumni-intro {
            grid-template-columns: 1fr
        }

        .alumni-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .alumni-voice {
            grid-template-columns: 1fr
        }
    }

    @media(max-width:767px) {
        .alumni-container {
            width: min(100% - 28px, 1180px)
        }

        .alumni-hero {
            min-height: 290px
        }

        .alumni-hero__content {
            padding: 44px 0
        }

        .alumni-section {
            padding: 60px 0
        }

        .alumni-stats,
        .alumni-grid {
            grid-template-columns: 1fr
        }

        .alumni-tools {
            align-items: stretch;
            flex-direction: column
        }

        .alumni-search {
            width: 100%
        }

        .alumni-voice {
            padding: 32px 24px
        }

        .alumni-button {
            width: 100%
        }
    }

    @media(prefers-reduced-motion:reduce) {
        html {
            scroll-behavior: auto
        }

        .alumni-reveal {
            opacity: 1;
            transform: none;
            transition: none
        }

        .alumni-card,
        .alumni-button {
            transition: none
        }
    }
</style>

<body>
    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main class="alumni-page" id="content">
        <header class="alumni-hero">
            <div class="alumni-container">
                <div class="alumni-hero__content alumni-reveal"><span class="alumni-eyebrow">Global community · Lasting
                        impact</span>
                    <h1>Our Alumni</h1>
                    <p>Meet ZFI fellows applying scholarship, leadership, and service to humanitarian and philanthropic
                        work around the world.</p>
                    <nav class="alumni-breadcrumbs" aria-label="Breadcrumb"><a
                            href="{{ url('/') }}">Home</a><span>/</span><span>Alumni</span></nav>
                </div>
            </div>
        </header>

        <section class="alumni-section">
            <div class="alumni-container alumni-intro">
                <div class="alumni-reveal"><span class="alumni-kicker">A community of change-makers</span>
                    <h2 class="alumni-title">Leadership beyond the classroom</h2>
                </div>
                <div>
                    <div class="alumni-intro__copy alumni-reveal">
                        <p>ZFI alumni contribute to humanitarian aid, philanthropy, nonprofit leadership, research,
                            education, healthcare, social justice, and community development across the world. Their
                            stories demonstrate how education rooted in purpose can strengthen organizations and improve
                            lives.</p>
                    </div>
                    <div class="alumni-stats alumni-reveal">
                        <div class="alumni-stat"><strong>15</strong><span>Featured Fellows</span></div>
                        <div class="alumni-stat"><strong>7</strong><span>Countries Represented</span></div>
                        <div class="alumni-stat"><strong>2020–24</strong><span>Featured Cohorts</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="alumni-section alumni-section--soft" aria-labelledby="alumni-title">
            <div class="alumni-container">
                <div class="alumni-center alumni-reveal"><span class="alumni-kicker">Meet the community</span>
                    <h2 class="alumni-title" id="alumni-title">ZFI Fellow Stories</h2>
                    <p>Filter by fellowship cohort or search by name, country, or professional interest.</p>
                </div>
                <div class="alumni-tools alumni-reveal">
                    <div class="alumni-filters" aria-label="Filter alumni by cohort"><button
                            class="alumni-filter is-active" type="button" data-filter="all">All Alumni</button><button
                            class="alumni-filter" type="button" data-filter="2020-2021">2020–2021</button><button
                            class="alumni-filter" type="button" data-filter="2021-2022">2021–2022</button><button
                            class="alumni-filter" type="button" data-filter="2022-2023">2022–2023</button><button
                            class="alumni-filter" type="button" data-filter="2023-2024">2023–2024</button></div><label
                        class="alumni-search"><span class="sr-only">Search alumni</span><input id="alumniSearch"
                            type="search" placeholder="Search alumni..."></label>
                </div>

                <div class="alumni-grid" id="alumniGrid">
                    <article class="alumni-card alumni-reveal" data-cohort="2020-2021"
                        data-search="afshan paarlberg united states legal aid philanthropy refugees">
                        <div class="alumni-card__head"><span class="alumni-avatar">AP</span>
                            <div>
                                <h3>Afshan Paarlberg, Esq.</h3>
                                <p>ZFI Fellow · 2020–2021</p><span class="alumni-country">United States</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Assistant research scholar exploring global philanthropy,
                                immigrant and refugee justice, and nonprofit legal aid.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Afshan is an assistant research scholar at the Indiana University Lilly Family School
                                    of Philanthropy. Her research and publications examine global philanthropy trends
                                    and access to justice for immigrant and refugee communities.</p>
                                <p>She holds a Doctor of Jurisprudence from the University of Houston Law Center and a
                                    BBA and BA from the University of Texas at Austin. Her doctoral research examines
                                    the strengths and limitations of nonprofit legal aid for U.S. asylum seekers. She
                                    also serves in leadership roles with The Appellate Project, the Institute for Social
                                    Policy and Understanding, and Exodus Refugee Immigration.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2020-2021"
                        data-search="arshia ali khan united states management process support">
                        <div class="alumni-card__head"><span class="alumni-avatar">AK</span>
                            <div>
                                <h3>Arshia Ali Khan</h3>
                                <p>ZFI Fellow · 2020–2021</p><span class="alumni-country">United States</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">A dynamic professional with strengths in management, process
                                development, problem-solving, and interpersonal communication.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Arshia brings broad hands-on and theoretical experience to demanding assignments. Her
                                    work reflects skill in operational support, process improvement, defect resolution,
                                    coordination, and synthesizing information.</p>
                                <p>She is recognized for strong management ability, methodical decision-making,
                                    adaptability, and the ability to complete complex work within critical timelines.
                                </p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2020-2021"
                        data-search="muhi khwaja united states fundraising nonprofit donor advised funds">
                        <div class="alumni-card__head"><span class="alumni-avatar">MK</span>
                            <div>
                                <h3>Muhi Khwaja</h3>
                                <p>ZFI Fellow · 2020–2021</p><span class="alumni-country">United States</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Fundraising leader, educator, and co-founder of the American
                                Muslim Community Foundation.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Muhi studied History and Psychology at the University of Michigan before completing
                                    an MPA focused on nonprofit management. He has more than 14 years of nonprofit and
                                    fundraising experience, became a Certified Fund Raising Executive, and teaches as
                                    adjunct faculty at the Lilly Family School of Philanthropy.</p>
                                <p>As co-founder of the American Muslim Community Foundation, he supports donor-advised
                                    funds, giving circles, grants, and endowments serving the American Muslim community.
                                    Since 2017, the organization has helped families distribute more than $10 million.
                                </p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2020-2021"
                        data-search="nausheena hussain united states social justice women nonprofit philanthropy">
                        <div class="alumni-card__head"><span class="alumni-avatar">NH</span>
                            <div>
                                <h3>Nausheena Hussain</h3>
                                <p>ZFI Fellow · 2020–2021</p><span class="alumni-country">United States</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Social justice advocate and nonprofit leader advancing
                                Muslim women’s leadership and community philanthropy.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Nausheena is principal of Nissa Consulting and co-founder and executive director
                                    emerita of Reviving the Islamic Sisterhood for Empowerment. She previously served as
                                    deputy director of CAIR Minnesota and serves on the board of the Center on Muslim
                                    Philanthropy.</p>
                                <p>She has co-founded several community initiatives and pursued doctoral study in
                                    philanthropic leadership at Indiana University. Her work has been recognized by the
                                    Minnesota Council of Nonprofits and Minnesota Women’s Press.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2021-2022"
                        data-search="iman fathima india refugees education political giving">
                        <div class="alumni-card__head"><span class="alumni-avatar">IF</span>
                            <div>
                                <h3>Iman Fathima</h3>
                                <p>ZFI Fellow · 2021–2022</p><span class="alumni-country">India</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Researcher and educator studying the relationship between
                                charitable giving and political dynamics.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Iman earned degrees in International Communication and Applied Linguistics from the
                                    International Islamic University Malaysia. Her community work includes educational
                                    support for refugees, student organizations, and research into societal views of
                                    Islam.</p>
                                <p>After completing the ZFI Fellowship, she continued doctoral study at IUPUI and became
                                    a Graduate Assistant with the Muslim Philanthropy Initiative.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2021-2022"
                        data-search="nida saleem united states nonprofit mentorship public health imana">
                        <div class="alumni-card__head"><span class="alumni-avatar">NS</span>
                            <div>
                                <h3>Nida Saleem</h3>
                                <p>ZFI Fellow · 2021–2022</p><span class="alumni-country">United States</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Nonprofit professional with more than 20 years of
                                experience in leadership, mentorship, events, and community health.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Nida has led major faith-based initiatives, including a convention serving 25,000
                                    attendees. Her background includes mentoring interns, supporting professional
                                    development, presenting at conferences, and contributing to books and journals.</p>
                                <p>She holds degrees in Cell and Molecular Biology, Epidemiology, and Nonprofit
                                    Management and Governance, as well as a Graduate Certificate in Philanthropy from
                                    Indiana University’s Lilly Family School of Philanthropy.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2022-2023"
                        data-search="jonayed hossain bangladesh health rohigya refugee dentistry epidemiology">
                        <div class="alumni-card__head"><span class="alumni-avatar">JH</span>
                            <div>
                                <h3>Jonayed Hossain</h3>
                                <p>ZFI Fellow · 2022–2023</p><span class="alumni-country">Bangladesh</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Healthcare and humanitarian professional serving vulnerable
                                communities, including Rohingya refugees.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Jonayed holds an MPH in Epidemiology and a Bachelor of Dental Surgery and has pursued
                                    graduate study in Philanthropic Studies. As Medical Coordinator at OBAT Helpers, he
                                    led health efforts during the COVID-19 pandemic in local communities and Rohingya
                                    refugee camps.</p>
                                <p>At the Refugee Crisis Foundation, he established the first dental clinic in the
                                    Rohingya camp. His work combines healthcare, community organization, advocacy,
                                    fundraising, and philanthropic leadership.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2022-2023"
                        data-search="lateef bello nigeria grants communications project management nonprofit">
                        <div class="alumni-card__head"><span class="alumni-avatar">LB</span>
                            <div>
                                <h3>Lateef Bello</h3>
                                <p>ZFI Fellow · 2022–2023</p><span class="alumni-country">Nigeria</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Communications, grants, and project management professional
                                strengthening nonprofit organizations and faith-based actors.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Lateef is a Graduate Research Assistant at the Lilly Family School of Philanthropy.
                                    His nonprofit leadership experience includes programs, policy, communication,
                                    operations, mental health initiatives, and child rights advocacy.</p>
                                <p>He has trained and consulted for numerous organizations, including projects supported
                                    by UNICEF and CIFF UK, and has worked with Muslim faith-based organizations across
                                    Nigeria. His focus includes philanthropy, diversity, equity, and inclusion.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2022-2023"
                        data-search="lawan bello nigeria islamic finance waqf research lecturer">
                        <div class="alumni-card__head"><span class="alumni-avatar">LB</span>
                            <div>
                                <h3>Lawan Bello</h3>
                                <p>ZFI Fellow · 2022–2023</p><span class="alumni-country">Nigeria</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Scholar and practitioner specializing in Islamic studies,
                                Islamic finance, zakat, waqf, and sustainable development.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Lawan holds advanced qualifications in Islamic Banking and Finance along with
                                    certifications in Islamic economics and research methodology. His experience
                                    includes teaching, lecturing, and volunteer service with the Association of Zakat
                                    and Waqf Operators in Nigeria.</p>
                                <p>His publications explore Islamic finance, economics, education, poverty alleviation,
                                    and sustainable development. He is known for strong analytical, organizational,
                                    interpersonal, and communication skills.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2022-2023"
                        data-search="rukkayya musa kinta nigeria welfare women empowerment food water orphan">
                        <div class="alumni-card__head"><span class="alumni-avatar">RM</span>
                            <div>
                                <h3>Rukkayya Musa Kinta</h3>
                                <p>ZFI Fellow · 2022–2023</p><span class="alumni-country">Nigeria</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Humanitarian practitioner advancing welfare, female
                                empowerment, food aid, water, orphan care, and education.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Rukkayya studied Microbiology at Usmanu Danfodiyo University and has supported
                                    nonprofit organizations since secondary school. Her experience spans volunteering,
                                    humanitarian outreach, project management, and fundraising.</p>
                                <p>As acting director of the welfare department at Islamic Education Trust in Nigeria,
                                    she works on food and water projects, orphan care, support for out-of-school
                                    children, and widows’ empowerment.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2022-2023"
                        data-search="saif algaamni yemen engineer refugees food medicine charity">
                        <div class="alumni-card__head"><span class="alumni-avatar">SA</span>
                            <div>
                                <h3>Saif Algaamni</h3>
                                <p>ZFI Fellow · 2022–2023</p><span class="alumni-country">Yemen</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Civil engineer and humanitarian practitioner supporting
                                vulnerable families, orphans, and war refugees in Yemen.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Saif moved from construction project management into philanthropy in 2020. At
                                    Al-Hikma Al-Yamania Association for Charity, he helped establish and deliver
                                    projects for impoverished communities, orphaned children, and war refugees.</p>
                                <p>He also formed a neighborhood team that collects local and international support to
                                    provide food and medicine to people facing hardship.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2022-2023"
                        data-search="zoha gardezi pakistan environmental research nonprofit philanthropy">
                        <div class="alumni-card__head"><span class="alumni-avatar">ZG</span>
                            <div>
                                <h3>Zoha Gardezi</h3>
                                <p>ZFI Fellow · 2022–2023</p><span class="alumni-country">Pakistan</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Philanthropic Studies graduate student connecting
                                environmental research, nonprofit service, and community development.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Zoha is from Lahore and has pursued an MA in Philanthropic Studies at Indiana
                                    University Indianapolis while serving as a Graduate Assistant at OverDose Lifeline.
                                    She holds a BS in Environmental Science from Forman Christian College University.
                                </p>
                                <p>Her experience with WWF and the Center for Economic Research in Pakistan helped her
                                    translate research into practical insight. She aims to establish a nonprofit
                                    addressing social challenges in Pakistan and internationally.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2023-2024"
                        data-search="muhammad yahya nigeria teacher arabic islamic studies author imam">
                        <div class="alumni-card__head"><span class="alumni-avatar">MY</span>
                            <div>
                                <h3>Muhammad Yahya</h3>
                                <p>ZFI Fellow · 2023–2024</p><span class="alumni-country">Nigeria</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Teacher, author, imam, and community leader working across
                                English, Arabic, Islamic studies, and humanitarian service.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Muhammad holds a bachelor’s degree in English and several Islamic studies
                                    certifications. Fluent in English, Arabic, Hausa, and Nupe, he has taught since 2006
                                    and serves as a Da’wah worker, Jumuah Imam, and community facilitator.</p>
                                <p>He has written nine books and numerous articles, poems, and stories, and has produced
                                    nearly 200 educational videos. His leadership includes service with the Muslim
                                    Students’ Society of Nigeria and other community associations.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2023-2024"
                        data-search="mohamed hegazy turkey istanbul consultant ngo management social entrepreneurship">
                        <div class="alumni-card__head"><span class="alumni-avatar">MH</span>
                            <div>
                                <h3>Mohamed Hegazy</h3>
                                <p>ZFI Fellow · 2023–2024</p><span class="alumni-country">Istanbul, Turkey</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Engineer, management consultant, and civil society leader
                                with extensive NGO and organizational development experience.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Mohamed trained as a mechanical engineer and works in communication and management
                                    consulting. He holds master’s degrees in Mechanical Engineering and Entrepreneurship
                                    and Development Management, with further study in social entrepreneurship,
                                    leadership, governance, and philanthropic studies.</p>
                                <p>He has more than ten years of consulting experience across NGO management, education,
                                    business development, organizational change, strategic communication, and crisis
                                    management. He has also co-founded civil society organizations and informal
                                    education initiatives.</p>
                            </div>
                        </details>
                    </article>

                    <article class="alumni-card alumni-reveal" data-cohort="2023-2024"
                        data-search="ismail ahmad nigeria islamic finance waqf research poetry journalism">
                        <div class="alumni-card__head"><span class="alumni-avatar">IA</span>
                            <div>
                                <h3>Ismail Ahmad</h3>
                                <p>ZFI Fellow · 2023–2024</p><span class="alumni-country">Nigeria</span>
                            </div>
                        </div>
                        <div class="alumni-card__body">
                            <p class="alumni-card__summary">Islamic finance researcher, writer, and volunteer advancing
                                scholarship in Islamic social finance.</p>
                        </div>
                        <details>
                            <summary>Read full story</summary>
                            <div class="alumni-card__story">
                                <p>Ismail earned first-class honors in Islamic Studies and holds a Master’s in Islamic
                                    Finance. He volunteers with the Association of Zakat and Waqf Operators in Nigeria
                                    and has participated in international courses and conferences.</p>
                                <p>He publishes research, contributes to the AZAWON newsletter, writes poetry and
                                    journalism, and leads research and publication activities for the Muslim Students’
                                    Society of Nigeria.</p>
                            </div>
                        </details>
                    </article>
                </div>
                <div class="alumni-empty" id="alumniEmpty">No alumni match your selected filters.</div>
            </div>
        </section>

        <section class="alumni-section">
            <div class="alumni-container">
                <div class="alumni-voice alumni-reveal">
                    <div><span class="alumni-eyebrow">Voice of ZFI</span>
                        <h2>Alumni stories and success</h2>
                        <p>Our graduates form a global community of researchers, nonprofit professionals, educators,
                            advocates, and humanitarian leaders committed to serving society.</p>
                    </div><a class="alumni-button" href="{{ url('/contact-us') }}">Connect With ZFI</a>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filters = document.querySelectorAll('.alumni-filter'),
                search = document.getElementById('alumniSearch'),
                cards = [...document.querySelectorAll('.alumni-card')],
                empty = document.getElementById('alumniEmpty');
            let active = 'all';

            function update() {
                const query = search.value.trim().toLowerCase();
                let visible = 0;
                cards.forEach(card => {
                    const cohortMatch = active === 'all' || card.dataset.cohort === active;
                    const searchMatch = !query || card.dataset.search.includes(query) || card.textContent
                        .toLowerCase().includes(query);
                    card.hidden = !(cohortMatch && searchMatch);
                    if (!card.hidden) visible++
                });
                empty.classList.toggle('is-visible', visible === 0)
            }
            filters.forEach(button => button.addEventListener('click', function() {
                filters.forEach(item => item.classList.remove('is-active'));
                this.classList.add('is-active');
                active = this.dataset.filter;
                update()
            }));
            search.addEventListener('input', update);
            const items = document.querySelectorAll('.alumni-reveal');
            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)')
                .matches) {
                items.forEach(i => i.classList.add('is-visible'));
                return
            }
            const observer = new IntersectionObserver((entries, current) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        current.unobserve(entry.target)
                    }
                })
            }, {
                threshold: .08,
                rootMargin: '0px 0px -35px 0px'
            });
            items.forEach((item, index) => {
                item.style.transitionDelay = Math.min(index % 3, 2) * 70 + 'ms';
                observer.observe(item)
            })
        });
    </script>
</body>
