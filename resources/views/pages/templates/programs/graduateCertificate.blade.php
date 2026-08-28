@include('layouts.home.head')

<title>Graduate Certificate in Humanitarian Leadership | ZFI</title>

<style>
    :root {
        --gc-blue: #07569b;
        --gc-blue-dark: #063d6d;
        --gc-navy: #102f49;
        --gc-green: #7caf8e;
        --gc-green-dark: #517d61;
        --gc-ink: #263b49;
        --gc-muted: #687985;
        --gc-light: #f4f8fa;
        --gc-white: #fff;
        --gc-border: #dce7ec;
        --gc-warning: #fff8e7;
        --gc-shadow: 0 18px 48px rgba(16, 47, 73, .11);
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { overflow-x: hidden; }

    .gc-page {
        color: var(--gc-ink);
        font-family: "Poppins", sans-serif;
        background: var(--gc-white);
    }

    .gc-page h1, .gc-page h2, .gc-page h3, .gc-page p { margin-top: 0; }
    .gc-container { width: min(1180px, calc(100% - 40px)); margin-inline: auto; }

    /* Hero */
    .gc-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        min-height: 350px;
        align-items: center;
        overflow: hidden;
        color: var(--gc-white);
        background:
            linear-gradient(90deg, rgba(7, 41, 67, .94) 0%, rgba(7, 63, 112, .80) 53%, rgba(7, 86, 155, .53) 100%),
            url('https://www.zfinstitutes.com/wp-content/uploads/2026/08/pic-13.jpg-1024x745.jpeg') center 42% / cover no-repeat;
    }

    .gc-hero::after {
        position: absolute;
        inset: auto 0 0;
        z-index: -1;
        height: 5px;
        content: "";
        background: linear-gradient(90deg, var(--gc-green), #c0ddca, var(--gc-blue));
    }

    .gc-hero__content { max-width: 820px; padding: 55px 0; }
    .gc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 14px;
        color: #d9f1e1;
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .gc-eyebrow::before { width: 29px; height: 2px; content: ""; background: var(--gc-green); }
    .gc-hero h1 {
        max-width: 760px;
        margin-bottom: 14px;
        color: var(--gc-white);
        font-size: clamp(2.15rem, 5vw, 4rem);
        font-weight: 700;
        letter-spacing: -.045em;
        line-height: 1.08;
    }

    .gc-hero p { max-width: 680px; margin-bottom: 21px; color: rgba(255,255,255,.86); line-height: 1.75; }
    .gc-breadcrumbs { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: .84rem; }
    .gc-breadcrumbs a { color: #d9f1e1; text-decoration: none; }
    .gc-breadcrumbs a:hover { color: var(--gc-white); }

    /* Anchor navigation */
    .gc-jump-wrap { position: sticky; top: 0; z-index: 20; border-bottom: 1px solid var(--gc-border); background: rgba(255,255,255,.96); box-shadow: 0 8px 24px rgba(16,47,73,.06); backdrop-filter: blur(12px); }
    .gc-jump { display: flex; gap: 6px; padding: 11px 0; overflow-x: auto; scrollbar-width: thin; }
    .gc-jump a { flex: 0 0 auto; padding: 9px 13px; border-radius: 7px; color: var(--gc-muted); font-size: .75rem; font-weight: 600; text-decoration: none; }
    .gc-jump a:hover { color: var(--gc-blue); background: var(--gc-light); }

    /* Shared */
    .gc-section { padding: 82px 0; scroll-margin-top: 78px; }
    .gc-section--soft { background: var(--gc-light); }
    .gc-kicker { display: block; margin-bottom: 9px; color: var(--gc-green-dark); font-size: .75rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .gc-title { margin-bottom: 16px; color: var(--gc-navy); font-size: clamp(1.85rem, 3.4vw, 2.85rem); font-weight: 700; letter-spacing: -.035em; line-height: 1.2; }
    .gc-title::after { display: block; width: 56px; height: 4px; margin-top: 17px; border-radius: 99px; content: ""; background: var(--gc-green); }
    .gc-lead { color: var(--gc-muted); font-size: 1rem; line-height: 1.88; }
    .gc-heading-center { max-width: 750px; margin: 0 auto 38px; text-align: center; }
    .gc-heading-center .gc-title::after { margin-inline: auto; }
    .gc-heading-center p { margin-bottom: 0; color: var(--gc-muted); line-height: 1.75; }

    .gc-button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; padding: 11px 20px; border: 1px solid var(--gc-blue); border-radius: 9px; color: var(--gc-white); font-size: .82rem; font-weight: 700; text-decoration: none; background: var(--gc-blue); transition: transform .25s ease, background .25s ease; }
    .gc-button:hover { color: var(--gc-white); text-decoration: none; background: var(--gc-blue-dark); transform: translateY(-2px); }
    .gc-button--light { border-color: var(--gc-green); color: var(--gc-navy); background: #b9d9c4; }
    .gc-button--light:hover { color: var(--gc-navy); background: var(--gc-white); }

    /* Overview */
    .gc-overview-grid { display: grid; grid-template-columns: minmax(0,1.2fr) minmax(320px,.8fr); gap: 42px; align-items: start; }
    .gc-overview-copy > p { color: var(--gc-muted); line-height: 1.9; }
    .gc-outcomes { display: grid; gap: 14px; margin-top: 25px; }
    .gc-outcome { display: grid; grid-template-columns: 42px 1fr; gap: 14px; padding: 19px 20px; border: 1px solid var(--gc-border); border-radius: 14px; background: var(--gc-white); box-shadow: 0 8px 25px rgba(16,47,73,.05); }
    .gc-outcome span { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 50%; color: var(--gc-white); font-size: .78rem; font-weight: 700; background: var(--gc-blue); }
    .gc-outcome p { margin: 0; color: var(--gc-muted); font-size: .9rem; line-height: 1.7; }

    .gc-capstone { position: sticky; top: 84px; padding: 31px; overflow: hidden; border-radius: 20px; color: var(--gc-white); background: radial-gradient(circle at 100% 0, rgba(124,175,142,.45), transparent 35%), var(--gc-navy); box-shadow: var(--gc-shadow); }
    .gc-capstone__label { display: inline-block; margin-bottom: 16px; padding: 7px 11px; border-radius: 99px; color: #dff2e5; font-size: .7rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; background: rgba(255,255,255,.1); }
    .gc-capstone h3 { color: var(--gc-white); font-size: 1.5rem; }
    .gc-capstone p { color: rgba(255,255,255,.78); font-size: .91rem; line-height: 1.78; }

    /* Admissions */
    .gc-admission-grid { display: grid; grid-template-columns: .85fr 1.15fr; gap: 28px; }
    .gc-contact-card, .gc-panel { padding: 29px; border: 1px solid var(--gc-border); border-radius: 18px; background: var(--gc-white); box-shadow: 0 10px 30px rgba(16,47,73,.06); }
    .gc-contact-card h3, .gc-panel h3 { margin-bottom: 11px; color: var(--gc-navy); font-size: 1.25rem; }
    .gc-contact-card p, .gc-panel p { color: var(--gc-muted); font-size: .91rem; line-height: 1.75; }
    .gc-contact-card a { color: var(--gc-blue); font-weight: 700; overflow-wrap: anywhere; }
    .gc-checklist { display: grid; gap: 12px; margin: 20px 0 0; padding: 0; list-style: none; }
    .gc-checklist li { position: relative; padding: 15px 17px 15px 47px; border-radius: 11px; color: var(--gc-muted); font-size: .88rem; line-height: 1.65; background: var(--gc-light); }
    .gc-checklist li::before { position: absolute; top: 16px; left: 17px; display: grid; width: 21px; height: 21px; place-items: center; border-radius: 50%; color: var(--gc-white); content: "✓"; font-size: .7rem; font-weight: 700; background: var(--gc-green-dark); }
    .gc-sop { margin-top: 28px; padding: 27px 29px; border-left: 4px solid var(--gc-green); border-radius: 0 16px 16px 0; background: #eef6f1; }
    .gc-sop h3 { margin-bottom: 9px; color: var(--gc-navy); }
    .gc-sop p { margin-bottom: 0; color: var(--gc-muted); line-height: 1.82; }

    /* Restrictions */
    .gc-restrictions { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 14px; margin: 26px 0 0; padding: 0; list-style: none; }
    .gc-restrictions li { position: relative; min-height: 98px; padding: 22px 20px 20px 52px; border: 1px solid var(--gc-border); border-radius: 14px; color: var(--gc-muted); font-size: .89rem; line-height: 1.65; background: var(--gc-white); }
    .gc-restrictions li::before { position: absolute; top: 22px; left: 19px; color: var(--gc-blue); content: "◆"; font-size: .8rem; }

    /* Tables */
    .gc-table-card { overflow: hidden; border: 1px solid var(--gc-border); border-radius: 18px; background: var(--gc-white); box-shadow: var(--gc-shadow); }
    .gc-table-scroll { width: 100%; overflow-x: auto; }
    .gc-table { width: 100%; min-width: 720px; border-collapse: collapse; }
    .gc-table th { padding: 16px 18px; color: var(--gc-white); font-size: .76rem; font-weight: 700; letter-spacing: .04em; text-align: left; text-transform: uppercase; background: var(--gc-navy); }
    .gc-table td { padding: 16px 18px; border-bottom: 1px solid var(--gc-border); color: var(--gc-muted); font-size: .86rem; line-height: 1.55; vertical-align: top; }
    .gc-table tbody tr:nth-child(even) { background: #f8fbfc; }
    .gc-table tbody tr:hover { background: #eef6f1; }
    .gc-table tbody tr:last-child td { border-bottom: 0; }
    .gc-table td:first-child { width: 54px; color: var(--gc-blue); font-weight: 700; }
    .gc-table-summary { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 12px; padding: 17px 19px; border-top: 1px solid var(--gc-border); color: var(--gc-navy); font-size: .88rem; font-weight: 700; background: #edf5f8; }
    .gc-note { margin-top: 18px; padding: 17px 19px; border: 1px solid #eddaa0; border-radius: 12px; color: #755b13; font-size: .84rem; line-height: 1.65; background: var(--gc-warning); }

    /* Fellowship */
    .gc-fellowship { display: grid; grid-template-columns: minmax(0,1.3fr) auto; gap: 30px; align-items: center; padding: 40px 43px; border-radius: 22px; color: var(--gc-white); background: radial-gradient(circle at 90% 0, rgba(124,175,142,.5), transparent 35%), var(--gc-blue-dark); box-shadow: var(--gc-shadow); }
    .gc-fellowship h2 { margin-bottom: 10px; color: var(--gc-white); font-size: clamp(1.7rem,3vw,2.4rem); }
    .gc-fellowship p { margin-bottom: 0; color: rgba(255,255,255,.79); line-height: 1.78; }

    /* CTA */
    .gc-cta { padding: 0 0 88px; }
    .gc-cta__inner { display: flex; align-items: center; justify-content: space-between; gap: 25px; padding: 39px 43px; border-radius: 20px; background: #edf5f8; }
    .gc-cta h2 { margin-bottom: 6px; color: var(--gc-navy); font-size: clamp(1.5rem,3vw,2.1rem); }
    .gc-cta p { margin-bottom: 0; color: var(--gc-muted); }

    /* Reveal */
    .gc-reveal { opacity: 0; transform: translateY(26px); transition: opacity .7s ease, transform .7s ease; }
    .gc-reveal.is-visible { opacity: 1; transform: none; }

    @media (max-width: 991px) {
        .gc-hero { min-height: 320px; }
        .gc-overview-grid, .gc-admission-grid { grid-template-columns: 1fr; }
        .gc-capstone { position: relative; top: auto; }
        .gc-fellowship { grid-template-columns: 1fr; }
    }

    @media (max-width: 767px) {
        .gc-container { width: min(100% - 28px,1180px); }
        .gc-hero { min-height: 290px; }
        .gc-hero__content { padding: 44px 0; }
        .gc-section { padding: 60px 0; }
        .gc-restrictions { grid-template-columns: 1fr; }
        .gc-contact-card, .gc-panel, .gc-capstone { padding: 24px 21px; }
        .gc-fellowship { padding: 32px 24px; }
        .gc-cta__inner { padding: 31px 24px; align-items: flex-start; flex-direction: column; }
        .gc-cta .gc-button { width: 100%; }
    }

    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
        .gc-reveal { opacity: 1; transform: none; transition: none; }
        .gc-button { transition: none; }
    }
</style>

<body>
    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main class="gc-page" id="content">
        <header class="gc-hero">
            <div class="gc-container">
                <div class="gc-hero__content gc-reveal">
                    <span class="gc-eyebrow">Graduate Certificate</span>
                    <h1>Humanitarian Leadership</h1>
                    <p>Develop the knowledge, ethical grounding, and applied leadership skills needed to respond to emerging humanitarian challenges.</p>
                    <nav class="gc-breadcrumbs" aria-label="Breadcrumb">
                        <a href="{{ url('/') }}">Home</a><span>/</span>
                        <a href="{{ url('/programs') }}">Programs</a><span>/</span>
                        <span>Graduate Certificate</span>
                    </nav>
                </div>
            </div>
        </header>

        <div class="gc-jump-wrap" aria-label="Page navigation">
            <nav class="gc-container gc-jump">
                <a href="#overview">Overview</a>
                <a href="#admissions">Admissions</a>
                <a href="#restrictions">Requirements</a>
                <a href="#timeline">Timeline</a>
                <a href="#curriculum">Curriculum</a>
                <a href="#fellowship">Fellowship</a>
                <a href="#calendar">Calendar</a>
            </nav>
        </div>

        <section class="gc-section" id="overview" aria-labelledby="overview-title">
            <div class="gc-container gc-overview-grid">
                <div class="gc-overview-copy gc-reveal">
                    <span class="gc-kicker">Program overview</span>
                    <h2 class="gc-title" id="overview-title">Lead with knowledge, ethics, and purpose</h2>
                    <p>This course prepares learners to recognize and analyze emerging challenges in the humanitarian field. It explores the ethical and professional principles that guide humanitarian responses to refugee crises.</p>
                    <p>To prepare students for this vision of humanitarian policy, the curriculum prioritizes learning within and across three areas:</p>

                    <div class="gc-outcomes">
                        <article class="gc-outcome">
                            <span>01</span>
                            <p>Address the significant challenges posed by population movements and prepare a new generation of professionals to manage the intersections of migration, displacement, and policy-making.</p>
                        </article>
                        <article class="gc-outcome">
                            <span>02</span>
                            <p>Build the knowledge and skills required to understand, respond to, and positively affect the lives of people on the move.</p>
                        </article>
                        <article class="gc-outcome">
                            <span>03</span>
                            <p>Advocate for global change and human rights in the field of migration.</p>
                        </article>
                    </div>
                </div>

                <aside class="gc-capstone gc-reveal">
                    <span class="gc-capstone__label">Applied learning</span>
                    <h3>Capstone Project</h3>
                    <p>A major component of Humanitarian Leadership is the capstone course, which asks students to apply learning from across the curriculum. Students build on their theoretical preparation, examine organizations addressing a need connected to their cognate area, and benchmark those interventions against the curriculum’s concepts, methodologies, and knowledge.</p>
                    <p>The experience also develops the essential ability to network and build effective partnerships.</p>
                    <a class="gc-button gc-button--light" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Apply Now</a>
                </aside>
            </div>
        </section>

        <section class="gc-section gc-section--soft" id="admissions" aria-labelledby="admissions-title">
            <div class="gc-container">
                <div class="gc-heading-center gc-reveal">
                    <span class="gc-kicker">Graduate Certificate</span>
                    <h2 class="gc-title" id="admissions-title">Admission Requirements</h2>
                    <p>Review the requirements carefully, combine the requested materials into one PDF, and upload that document with your application.</p>
                </div>

                <div class="gc-admission-grid">
                    <aside class="gc-contact-card gc-reveal">
                        <h3>Questions about admission?</h3>
                        <p>Contact Sheraz Tariq for support with the application requirements and process.</p>
                        <p><a href="mailto:admissions@zfinstitute.com">admissions@zfinstitute.com</a></p>
                        <a class="gc-button" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Start Application</a>
                    </aside>

                    <div class="gc-panel gc-reveal">
                        <h3>Application Checklist</h3>
                        <ul class="gc-checklist">
                            <li>Personal Statement</li>
                            <li>Resume or Curriculum Vitae</li>
                            <li>Two letters of recommendation: at least one from a former professor or instructor and one from a colleague, supervisor, or other professional reference.</li>
                            <li>Applicants whose native language is not English should pass TOEFL with a score of 550 or higher, achieve IELTS 6.5 before the end of Semester I, or take the G513 English course offered at ZFI.</li>
                            <li>Selected applicants will be contacted by the ZFI admissions committee for an oral interview after their materials have been reviewed.</li>
                        </ul>
                    </div>
                </div>

                <div class="gc-sop gc-reveal">
                    <h3>Statement of Purpose</h3>
                    <p><strong>Length:</strong> approximately 500 words or two double-spaced pages. Describe how an education with the Zakat Foundation Institute will further your professional and personal goals. Your response should reflect ZFI’s focus on improving understanding and practice in global aid and development, particularly in relation to regions that are part of the historically Muslim world.</p>
                </div>
            </div>
        </section>

        <section class="gc-section" id="restrictions" aria-labelledby="restrictions-title">
            <div class="gc-container">
                <div class="gc-reveal">
                    <span class="gc-kicker">Academic standards</span>
                    <h2 class="gc-title" id="restrictions-title">Program Requirements &amp; Restrictions</h2>
                </div>
                <ul class="gc-restrictions">
                    <li class="gc-reveal">Students must complete 18 credit hours of approved coursework with a minimum cumulative GPA of 3.0.</li>
                    <li class="gc-reveal">Failure to meet the completion and GPA requirements results in automatic dismissal from the certificate program.</li>
                    <li class="gc-reveal">Transfer credit, course substitutions, and course waivers are not accepted.</li>
                    <li class="gc-reveal">Admission to or successful completion of the certificate does not guarantee subsequent admission to a Philanthropic Studies graduate degree program.</li>
                    <li class="gc-reveal">Certificate students applying to Philanthropic Studies graduate degree programs must meet all existing admission requirements.</li>
                    <li class="gc-reveal">Students must complete the certificate within one year.</li>
                </ul>
            </div>
        </section>

        <section class="gc-section gc-section--soft" id="timeline" aria-labelledby="timeline-title">
            <div class="gc-container">
                <div class="gc-heading-center gc-reveal">
                    <span class="gc-kicker">Fall 2026 admission</span>
                    <h2 class="gc-title" id="timeline-title">Admission Timeline</h2>
                    <p>Graduate Certificate in Humanitarian Leadership</p>
                </div>
                <div class="gc-table-card gc-reveal">
                    <div class="gc-table-scroll">
                        <table class="gc-table">
                            <thead><tr><th>#</th><th>Milestone / Activity</th><th>Date / Deadline</th></tr></thead>
                            <tbody>
                                <tr><td>1</td><td>Admission Application Opens</td><td>April 15, 2026 (Wednesday)</td></tr>
                                <tr><td>2</td><td>Application Submission Deadline</td><td>June 15, 2026 (Monday)</td></tr>
                                <tr><td>3</td><td>Admission Committee Review &amp; Interviews</td><td>June 20 – July 10, 2026</td></tr>
                                <tr><td>4</td><td>Issuance of Provisional Admission Offers</td><td>July 15, 2026 (Wednesday)</td></tr>
                                <tr><td>5</td><td>Commitment Deposit Due</td><td>July 25, 2026 (Saturday)</td></tr>
                                <tr><td>6</td><td>Issuance of Admission Confirmations</td><td>August 5, 2026 (Wednesday)</td></tr>
                                <tr><td>7</td><td>Orientation</td><td>August 20, 2026 (Thursday)</td></tr>
                                <tr><td>8</td><td>Fall 2026 Term Commences</td><td>August 30, 2026 (Sunday) — Tentative</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section class="gc-section" id="curriculum" aria-labelledby="curriculum-title">
            <div class="gc-container">
                <div class="gc-heading-center gc-reveal">
                    <span class="gc-kicker">Course plan</span>
                    <h2 class="gc-title" id="curriculum-title">Program Curriculum</h2>
                    <p>Graduate Certificate in Humanitarian Leadership</p>
                </div>
                <div class="gc-table-card gc-reveal">
                    <div class="gc-table-scroll">
                        <table class="gc-table">
                            <thead><tr><th>#</th><th>Course Name</th><th>Credits</th><th>Institution</th></tr></thead>
                            <tbody>
                                <tr><td>1</td><td>Realizing the Localization Agenda</td><td>3 credits</td><td>ZFI</td></tr>
                                <tr><td>2</td><td>Understanding the Global Institutions of Aid and Development</td><td>3 credits</td><td>ZFI</td></tr>
                                <tr><td>3</td><td>Muslim Humanitarianism *</td><td>3 credits</td><td>Indiana University</td></tr>
                                <tr><td>4</td><td>Muslim Philanthropy *</td><td>3 credits</td><td>Indiana University</td></tr>
                                <tr><td>5</td><td>Muslim Humanitarianism (Capstone) *</td><td>3 credits</td><td>Indiana University</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="gc-table-summary"><span>Total Credits (CrH): 15</span><span>* Indiana University credits are transferred to ZFI</span></div>
                </div>
                <p class="gc-note gc-reveal"><strong>Publishing check:</strong> The supplied program restrictions state that students must complete 18 credit hours, while the listed curriculum totals 15 credit hours. Please confirm the official requirement and update one of these figures before publishing.</p>
            </div>
        </section>

        <section class="gc-section gc-section--soft" id="fellowship" aria-labelledby="fellowship-title">
            <div class="gc-container">
                <div class="gc-fellowship gc-reveal">
                    <div>
                        <span class="gc-eyebrow">Graduate Certificate</span>
                        <h2 id="fellowship-title">The ZFI Fellowship</h2>
                        <p>Generously funded by the Zakat Foundation of America and offered in collaboration with the Center on Muslim Philanthropy, the ZFI Fellowship equips students with the knowledge and practical skills to lead meaningful philanthropic initiatives. Participants receive education and applied training designed to help them address global humanitarian challenges effectively.</p>
                    </div>
                    <a class="gc-button gc-button--light" href="https://www.zfinstitutes.com/fellowship/">Fellowship Details</a>
                </div>
            </div>
        </section>

        <section class="gc-section" id="calendar" aria-labelledby="calendar-title">
            <div class="gc-container">
                <div class="gc-heading-center gc-reveal">
                    <span class="gc-kicker">Important dates</span>
                    <h2 class="gc-title" id="calendar-title">Academic Calendar — Fall 2025</h2>
                    <p>The semester is organized into two eight-week sessions.</p>
                </div>
                <div class="gc-table-card gc-reveal">
                    <div class="gc-table-scroll">
                        <table class="gc-table">
                            <thead><tr><th>#</th><th>Activity</th><th>First 8 Weeks</th><th>Second 8 Weeks</th></tr></thead>
                            <tbody>
                                <tr><td>1</td><td>Orientation(s)</td><td>August 29 &amp; 30, 2025</td><td>—</td></tr>
                                <tr><td>2</td><td>First Day of Classes</td><td>Sunday, August 31, 2025</td><td>Sunday, October 26, 2025</td></tr>
                                <tr><td>3</td><td>Last Day to Drop Course Without Grade of “W”</td><td>Saturday, September 6, 2025</td><td>Saturday, November 1, 2025</td></tr>
                                <tr><td>4</td><td>Commitment Deposit Deadline</td><td>Wednesday, September 10, 2025</td><td>Not specified</td></tr>
                                <tr><td>5</td><td>Student Engagement Feedback Activity</td><td>—</td><td>November 20–21, 2025, 10:00–11:00 AM EST</td></tr>
                                <tr><td>6</td><td>Workshop / Webinar Alumni Talk Series</td><td>Between September 14 &amp; 20, 2025</td><td>Between November 9 &amp; 15, 2025</td></tr>
                                <tr><td>7</td><td>Last Day of Classes</td><td>Saturday, October 25, 2025</td><td>Saturday, December 20, 2025</td></tr>
                                <tr><td>8</td><td>Final Grades Entry Deadline</td><td>Wednesday, October 29, 2025</td><td>Wednesday, December 24, 2025</td></tr>
                                <tr><td>9</td><td>Transcripts Available with Official Grades</td><td>Saturday, November 1, 2025</td><td>Saturday, December 27, 2025</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section class="gc-cta" aria-label="Application call to action">
            <div class="gc-container">
                <div class="gc-cta__inner gc-reveal">
                    <div><h2>Take the next step in humanitarian leadership</h2><p>Prepare your supporting documents and submit your Graduate Certificate application.</p></div>
                    <a class="gc-button" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Apply Now</a>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const elements = document.querySelectorAll('.gc-reveal');
            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                elements.forEach(function (element) { element.classList.add('is-visible'); });
                return;
            }
            const observer = new IntersectionObserver(function (entries, currentObserver) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: .1, rootMargin: '0px 0px -40px 0px' });
            elements.forEach(function (element, index) {
                element.style.transitionDelay = Math.min(index % 3, 2) * 80 + 'ms';
                observer.observe(element);
            });
        });
    </script>
</body>
