@include('layouts.home.head')

<title>Master of Arts in Humanitarian Leadership | ZFI</title>

<style>
    :root {
        --ma-blue:#07569b; --ma-blue-dark:#063d6d; --ma-navy:#102f49;
        --ma-green:#7caf8e; --ma-green-dark:#527e62; --ma-ink:#263b49;
        --ma-muted:#687985; --ma-light:#f4f8fa; --ma-white:#fff;
        --ma-border:#dce7ec; --ma-shadow:0 18px 48px rgba(16,47,73,.11);
    }
    *{box-sizing:border-box} html{scroll-behavior:smooth} body{overflow-x:hidden}
    .ma-page{color:var(--ma-ink);font-family:"Poppins",sans-serif;background:var(--ma-white)}
    .ma-page h1,.ma-page h2,.ma-page h3,.ma-page p{margin-top:0}
    .ma-container{width:min(1180px,calc(100% - 40px));margin-inline:auto}

    .ma-hero{position:relative;isolation:isolate;display:flex;min-height:350px;align-items:center;overflow:hidden;color:#fff;background:linear-gradient(90deg,rgba(7,41,67,.95),rgba(7,63,112,.79) 55%,rgba(7,86,155,.5)),url('https://www.zfinstitutes.com/wp-content/uploads/2026/05/Doctorate-in-Humanitarian-Leadership-1024x683.webp') center 44%/cover no-repeat}
    .ma-hero:after{position:absolute;inset:auto 0 0;z-index:-1;height:5px;content:"";background:linear-gradient(90deg,var(--ma-green),#c1dfcb,var(--ma-blue))}
    .ma-hero__content{max-width:830px;padding:54px 0}
    .ma-eyebrow{display:inline-flex;align-items:center;gap:9px;margin-bottom:14px;color:#daf1e2;font-size:.76rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase}
    .ma-eyebrow:before{width:29px;height:2px;content:"";background:var(--ma-green)}
    .ma-hero h1{max-width:790px;margin-bottom:14px;color:#fff;font-size:clamp(2.15rem,5vw,4rem);font-weight:700;letter-spacing:-.045em;line-height:1.08}
    .ma-hero p{max-width:690px;margin-bottom:20px;color:rgba(255,255,255,.87);line-height:1.75}
    .ma-breadcrumbs{display:flex;flex-wrap:wrap;gap:8px;align-items:center;font-size:.84rem}.ma-breadcrumbs a{color:#daf1e2;text-decoration:none}.ma-breadcrumbs a:hover{color:#fff}

    .ma-jump-wrap{position:sticky;top:0;z-index:20;border-bottom:1px solid var(--ma-border);background:rgba(255,255,255,.96);box-shadow:0 8px 24px rgba(16,47,73,.06);backdrop-filter:blur(12px)}
    .ma-jump{display:flex;gap:5px;padding:11px 0;overflow-x:auto;scrollbar-width:thin}.ma-jump a{flex:0 0 auto;padding:9px 13px;border-radius:7px;color:var(--ma-muted);font-size:.75rem;font-weight:600;text-decoration:none}.ma-jump a:hover{color:var(--ma-blue);background:var(--ma-light)}

    .ma-section{padding:82px 0;scroll-margin-top:76px}.ma-section--soft{background:var(--ma-light)}
    .ma-kicker{display:block;margin-bottom:9px;color:var(--ma-green-dark);font-size:.75rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase}
    .ma-title{margin-bottom:16px;color:var(--ma-navy);font-size:clamp(1.85rem,3.4vw,2.85rem);font-weight:700;letter-spacing:-.035em;line-height:1.2}
    .ma-title:after{display:block;width:56px;height:4px;margin-top:17px;border-radius:99px;content:"";background:var(--ma-green)}
    .ma-center{max-width:760px;margin:0 auto 38px;text-align:center}.ma-center .ma-title:after{margin-inline:auto}.ma-center p{margin-bottom:0;color:var(--ma-muted);line-height:1.76}
    .ma-button{display:inline-flex;min-height:46px;align-items:center;justify-content:center;padding:11px 20px;border:1px solid var(--ma-blue);border-radius:9px;color:#fff;font-size:.82rem;font-weight:700;text-decoration:none;background:var(--ma-blue);transition:.25s ease}
    .ma-button:hover{color:#fff;text-decoration:none;background:var(--ma-blue-dark);transform:translateY(-2px)}.ma-button--light{border-color:var(--ma-green);color:var(--ma-navy);background:#b9d9c4}.ma-button--light:hover{color:var(--ma-navy);background:#fff}

    .ma-overview{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(310px,.75fr);gap:42px;align-items:start}
    .ma-overview__copy p{color:var(--ma-muted);line-height:1.9}
    .ma-principles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px;margin-top:24px}
    .ma-principle{padding:19px;border:1px solid var(--ma-border);border-radius:13px;background:#fff;box-shadow:0 8px 25px rgba(16,47,73,.05)}
    .ma-principle span{display:block;margin-bottom:5px;color:var(--ma-blue);font-size:.69rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase}.ma-principle strong{color:var(--ma-navy);font-size:.95rem}
    .ma-focus{position:sticky;top:84px;padding:31px;border-radius:20px;color:#fff;background:radial-gradient(circle at 100% 0,rgba(124,175,142,.45),transparent 36%),var(--ma-navy);box-shadow:var(--ma-shadow)}
    .ma-focus h3{color:#fff;font-size:1.45rem}.ma-focus p{color:rgba(255,255,255,.79);font-size:.9rem;line-height:1.78}.ma-focus ul{margin:18px 0 24px;padding:0;list-style:none}.ma-focus li{position:relative;padding:8px 0 8px 25px;color:rgba(255,255,255,.84);font-size:.86rem}.ma-focus li:before{position:absolute;left:0;color:#b9d9c4;content:"✓";font-weight:700}

    .ma-admission-grid{display:grid;grid-template-columns:.78fr 1.22fr;gap:27px}.ma-panel{padding:29px;border:1px solid var(--ma-border);border-radius:18px;background:#fff;box-shadow:0 10px 30px rgba(16,47,73,.06)}
    .ma-panel h3{margin-bottom:11px;color:var(--ma-navy);font-size:1.23rem}.ma-panel p{color:var(--ma-muted);font-size:.9rem;line-height:1.75}.ma-panel a:not(.ma-button){color:var(--ma-blue);font-weight:700}
    .ma-checklist{display:grid;gap:12px;margin:17px 0 0;padding:0;list-style:none}.ma-checklist li{position:relative;padding:15px 17px 15px 47px;border-radius:11px;color:var(--ma-muted);font-size:.88rem;line-height:1.65;background:var(--ma-light)}
    .ma-checklist li:before{position:absolute;top:16px;left:17px;display:grid;width:21px;height:21px;place-items:center;border-radius:50%;color:#fff;content:"✓";font-size:.7rem;font-weight:700;background:var(--ma-green-dark)}
    .ma-sop{margin-top:27px;padding:27px 29px;border-left:4px solid var(--ma-green);border-radius:0 16px 16px 0;background:#eef6f1}.ma-sop h3{margin-bottom:8px;color:var(--ma-navy)}.ma-sop p{margin-bottom:0;color:var(--ma-muted);line-height:1.82}

    .ma-table-card{overflow:hidden;border:1px solid var(--ma-border);border-radius:18px;background:#fff;box-shadow:var(--ma-shadow)}.ma-table-scroll{width:100%;overflow-x:auto}
    .ma-table{width:100%;min-width:720px;border-collapse:collapse}.ma-table th{padding:16px 18px;color:#fff;font-size:.76rem;font-weight:700;letter-spacing:.04em;text-align:left;text-transform:uppercase;background:var(--ma-navy)}
    .ma-table td{padding:16px 18px;border-bottom:1px solid var(--ma-border);color:var(--ma-muted);font-size:.86rem;line-height:1.55;vertical-align:top}.ma-table tbody tr:nth-child(even){background:#f8fbfc}.ma-table tbody tr:hover{background:#eef6f1}.ma-table tbody tr:last-child td{border-bottom:0}.ma-table td:first-child{width:54px;color:var(--ma-blue);font-weight:700}
    .ma-table-summary{display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;padding:17px 19px;border-top:1px solid var(--ma-border);color:var(--ma-navy);font-size:.88rem;font-weight:700;background:#edf5f8}

    .ma-fellowship{display:grid;grid-template-columns:minmax(0,1.25fr) auto;gap:30px;align-items:center;padding:40px 43px;border-radius:22px;color:#fff;background:radial-gradient(circle at 90% 0,rgba(124,175,142,.5),transparent 35%),var(--ma-blue-dark);box-shadow:var(--ma-shadow)}
    .ma-fellowship h2{margin-bottom:10px;color:#fff;font-size:clamp(1.7rem,3vw,2.4rem)}.ma-fellowship p{margin-bottom:0;color:rgba(255,255,255,.79);line-height:1.78}

    .ma-faq{display:grid;gap:12px;max-width:920px;margin:0 auto}.ma-faq details{overflow:hidden;border:1px solid var(--ma-border);border-radius:13px;background:#fff;box-shadow:0 7px 21px rgba(16,47,73,.05)}
    .ma-faq summary{position:relative;padding:19px 52px 19px 21px;color:var(--ma-navy);font-size:.92rem;font-weight:700;cursor:pointer;list-style:none}.ma-faq summary::-webkit-details-marker{display:none}.ma-faq summary:after{position:absolute;top:17px;right:18px;display:grid;width:28px;height:28px;place-items:center;border-radius:50%;color:var(--ma-blue);content:"+";background:var(--ma-light)}.ma-faq details[open] summary:after{content:"−"}.ma-faq__answer{padding:0 21px 20px;color:var(--ma-muted);font-size:.88rem;line-height:1.74}

    .ma-cta{padding:0 0 88px}.ma-cta__inner{display:flex;align-items:center;justify-content:space-between;gap:25px;padding:39px 43px;border-radius:20px;background:#edf5f8}.ma-cta h2{margin-bottom:6px;color:var(--ma-navy);font-size:clamp(1.5rem,3vw,2.1rem)}.ma-cta p{margin-bottom:0;color:var(--ma-muted)}
    .ma-reveal{opacity:0;transform:translateY(26px);transition:opacity .7s ease,transform .7s ease}.ma-reveal.is-visible{opacity:1;transform:none}
    @media(max-width:991px){.ma-hero{min-height:320px}.ma-overview,.ma-admission-grid{grid-template-columns:1fr}.ma-focus{position:relative;top:auto}.ma-fellowship{grid-template-columns:1fr}}
    @media(max-width:767px){.ma-container{width:min(100% - 28px,1180px)}.ma-hero{min-height:290px}.ma-hero__content{padding:44px 0}.ma-section{padding:60px 0}.ma-principles{grid-template-columns:1fr}.ma-panel,.ma-focus{padding:24px 21px}.ma-fellowship{padding:32px 24px}.ma-cta__inner{padding:31px 24px;align-items:flex-start;flex-direction:column}.ma-cta .ma-button{width:100%}}
    @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.ma-reveal{opacity:1;transform:none;transition:none}.ma-button{transition:none}}
</style>

<body>
@include('layouts.home.header')
@include('layouts.home.preloader')

<main class="ma-page" id="content">
    <header class="ma-hero">
        <div class="ma-container"><div class="ma-hero__content ma-reveal">
            <span class="ma-eyebrow">Graduate Degree</span>
            <h1>Master of Arts in Humanitarian Leadership</h1>
            <p>Prepare for principled leadership in complex humanitarian settings through rigorous study, applied research, and practical experience.</p>
            <nav class="ma-breadcrumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span>/</span><a href="{{ url('/programs') }}">Programs</a><span>/</span><span>Master of Arts</span></nav>
        </div></div>
    </header>

    <div class="ma-jump-wrap"><nav class="ma-container ma-jump" aria-label="Page navigation">
        <a href="#overview">Overview</a><a href="#admissions">Admissions</a><a href="#timeline">Timeline</a><a href="#curriculum">Courses</a><a href="#fellowship">Fellowship</a><a href="#faq">FAQ</a><a href="#calendar">Calendar</a>
    </nav></div>

    <section class="ma-section" id="overview" aria-labelledby="overview-title"><div class="ma-container ma-overview">
        <div class="ma-overview__copy ma-reveal">
            <span class="ma-kicker">Program introduction</span><h2 class="ma-title" id="overview-title">Leadership for humanitarian action</h2>
            <p>The Master of Arts in Humanitarian Leadership equips students with the skills and knowledge needed for leadership roles in humanitarian organizations and initiatives. The program emphasizes the understanding and application of the core humanitarian principles of humanity, neutrality, impartiality, and independence.</p>
            <p>Students examine the social, political, and economic factors that influence humanitarian contexts while developing cultural sensitivity and effective communication skills for diverse settings. Collaboration with local communities and an understanding of their specific needs are integral to the curriculum.</p>
            <p>Research methodologies enable students to analyze data and trends in humanitarian crises. A concluding project or practical experience gives students the opportunity to apply their learning in a real-world context.</p>
            <div class="ma-principles">
                <div class="ma-principle"><span>Principle 01</span><strong>Humanity</strong></div><div class="ma-principle"><span>Principle 02</span><strong>Neutrality</strong></div>
                <div class="ma-principle"><span>Principle 03</span><strong>Impartiality</strong></div><div class="ma-principle"><span>Principle 04</span><strong>Independence</strong></div>
            </div>
        </div>
        <aside class="ma-focus ma-reveal"><span class="ma-eyebrow">Program focus</span><h3>From scholarship to practice</h3><p>The program develops graduates who can interpret complex humanitarian environments and lead with ethical clarity.</p>
            <ul><li>Humanitarian principles and ethics</li><li>Social, political, and economic analysis</li><li>Community-centered collaboration</li><li>Research and practical application</li></ul>
            <a class="ma-button ma-button--light" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Apply Now</a>
        </aside>
    </div></section>

    <section class="ma-section ma-section--soft" id="admissions" aria-labelledby="admissions-title"><div class="ma-container">
        <div class="ma-center ma-reveal"><span class="ma-kicker">Application information</span><h2 class="ma-title" id="admissions-title">Admission Requirements</h2><p>Applications are accepted throughout the year. New students may begin in August, January, or May.</p></div>
        <div class="ma-admission-grid">
            <aside class="ma-panel ma-reveal"><h3>Academic Eligibility</h3><p>A bachelor’s degree from an accredited college or university is required, normally with a minimum overall GPA of 3.0 on a 4.0 scale and a minimum 3.0 GPA in the applicant’s major field.</p><p>Applicants below 3.0 may still be considered based on the strength of the rest of their application.</p><p>Questions: <a href="mailto:admissions@zfinstitute.com">admissions@zfinstitute.com</a></p><a class="ma-button" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Start Application</a></aside>
            <div class="ma-panel ma-reveal"><h3>Application Checklist</h3><ul class="ma-checklist">
                <li>Completed online application with supporting documents.</li><li>Statement of Purpose of approximately 500 words or two double-spaced pages.</li><li>Resume or Curriculum Vitae.</li><li>Two letters of recommendation: one from a former professor or instructor and one from a colleague, supervisor, or other professional reference.</li><li>Selected applicants will be contacted by the ZFI admissions committee for an oral interview.</li><li>Admission remains conditional until all requirements have been met. Readmission is limited to one time and depends on available space.</li>
            </ul></div>
        </div>
        <div class="ma-sop ma-reveal"><h3>Statement of Purpose</h3><p>Describe how your education with Zakat Foundation Institute will further your professional and personal goals. Your response should reflect ZFI’s commitment to understanding and improving the global aid and development sector, especially in relation to historically Muslim regions and the practice of developmental and humanitarian studies.</p></div>
    </div></section>

    <section class="ma-section" id="timeline" aria-labelledby="timeline-title"><div class="ma-container">
        <div class="ma-center ma-reveal"><span class="ma-kicker">Fall 2026 admission</span><h2 class="ma-title" id="timeline-title">Dates to Remember</h2><p>M.A. in Humanitarian Leadership</p></div>
        <div class="ma-table-card ma-reveal"><div class="ma-table-scroll"><table class="ma-table"><thead><tr><th>#</th><th>Milestone / Activity</th><th>Date / Deadline</th></tr></thead><tbody>
            <tr><td>1</td><td>Admission Application Opens</td><td>April 15, 2026 (Wednesday)</td></tr><tr><td>2</td><td>Application Submission Deadline</td><td>June 30, 2026 (Tuesday)</td></tr><tr><td>3</td><td>Admission Committee Review &amp; Interviews</td><td>July 1–10, 2026</td></tr><tr><td>4</td><td>Issuance of Provisional Admission Offers</td><td>July 15, 2026 (Wednesday)</td></tr><tr><td>5</td><td>Commitment Deposit Due</td><td>July 25, 2026 (Saturday)</td></tr><tr><td>6</td><td>Issuance of Admission Confirmations</td><td>August 5, 2026 (Wednesday)</td></tr><tr><td>7</td><td>Orientation</td><td>August 20, 2026 (Thursday)</td></tr><tr><td>8</td><td>Fall 2026 Term Commences</td><td>August 30, 2026 (Sunday) — Tentative</td></tr>
        </tbody></table></div></div>
    </div></section>

    <section class="ma-section ma-section--soft" id="curriculum" aria-labelledby="curriculum-title"><div class="ma-container">
        <div class="ma-center ma-reveal"><span class="ma-kicker">Degree plan</span><h2 class="ma-title" id="curriculum-title">Program Courses</h2><p>A 30-credit curriculum combining ZFI coursework, Indiana University coursework, applied writing, a capstone, internship, and leadership portfolio.</p></div>
        <div class="ma-table-card ma-reveal"><div class="ma-table-scroll"><table class="ma-table"><thead><tr><th>#</th><th>Course Name</th><th>Credits</th><th>Institution</th></tr></thead><tbody>
            <tr><td>1</td><td>Realizing the Localization Agenda</td><td>3 credits</td><td>ZFI</td></tr><tr><td>2</td><td>Understanding the Global Institutions of Aid and Development</td><td>3 credits</td><td>ZFI</td></tr><tr><td>3</td><td>Humanitarian Leadership Writing I</td><td>3 credits</td><td>ZFI</td></tr><tr><td>4</td><td>Humanitarian Leadership Writing II</td><td>3 credits</td><td>ZFI</td></tr><tr><td>5</td><td>Muslim Humanitarianism *</td><td>3 credits</td><td>Indiana University</td></tr><tr><td>6</td><td>Muslim Philanthropy *</td><td>3 credits</td><td>Indiana University</td></tr><tr><td>7</td><td>Muslim Humanitarianism (Capstone) *</td><td>3 credits</td><td>Indiana University</td></tr><tr><td>8</td><td>Internship at Indiana University *</td><td>3 credits</td><td>Indiana University</td></tr><tr><td>9</td><td>Muslim Humanitarianism Leadership Portfolio</td><td>6 credits</td><td>ZFI</td></tr>
        </tbody></table></div><div class="ma-table-summary"><span>Total Credits (CrH): 30</span><span>* Indiana University credits are transferred to ZFI</span></div></div>
    </div></section>

    <section class="ma-section" id="fellowship" aria-labelledby="fellowship-title"><div class="ma-container"><div class="ma-fellowship ma-reveal">
        <div><span class="ma-eyebrow">Master of Arts</span><h2 id="fellowship-title">The ZFI Fellowship</h2><p>Generously funded by the Zakat Foundation of America and offered in collaboration with the Center on Muslim Philanthropy, the ZFI Fellowship prepares students to lead impactful philanthropic initiatives through advanced education and practical training.</p></div>
        <a class="ma-button ma-button--light" href="https://www.zfinstitutes.com/fellowship/">Fellowship Details</a>
    </div></div></section>

    <section class="ma-section ma-section--soft" id="faq" aria-labelledby="faq-title"><div class="ma-container">
        <div class="ma-center ma-reveal"><span class="ma-kicker">Helpful information</span><h2 class="ma-title" id="faq-title">Frequently Asked Questions</h2></div>
        <div class="ma-faq">
            <details class="ma-reveal"><summary>How can I apply for admission to ZFI?</summary><div class="ma-faq__answer">Complete the online application and attach soft copies of the required supporting documents. Documents submitted later may be emailed to admissions@zfinstitute.com.</div></details>
            <details class="ma-reveal"><summary>What is an official academic document?</summary><div class="ma-faq__answer">An official transcript, examination result, or degree certificate is an academic record issued by the original college, university, examining board, or secondary school in its standard official language and format.</div></details>
            <details class="ma-reveal"><summary>Is conditional admission available without English proficiency?</summary><div class="ma-faq__answer">Yes. A conditionally admitted student must demonstrate the required level of English proficiency before the beginning of the second semester.</div></details>
            <details class="ma-reveal"><summary>Can the degree plan change?</summary><div class="ma-faq__answer">Minor changes may be made to course order, and optional classes may be added, but the core courses are expected to remain the same.</div></details>
            <details class="ma-reveal"><summary>What happens if a student is not selected for admission to Indiana University?</summary><div class="ma-faq__answer">ZFI states that it will provide the courses originally planned for Indiana University, allowing students to complete the M.A. in Humanitarian Leadership through ZFI.</div></details>
        </div>
    </div></section>

    <section class="ma-section" id="calendar" aria-labelledby="calendar-title"><div class="ma-container">
        <div class="ma-center ma-reveal"><span class="ma-kicker">Important dates</span><h2 class="ma-title" id="calendar-title">Academic Calendar — Fall 2025</h2><p>The semester is organized into two eight-week sessions.</p></div>
        <div class="ma-table-card ma-reveal"><div class="ma-table-scroll"><table class="ma-table"><thead><tr><th>#</th><th>Activity</th><th>First 8 Weeks</th><th>Second 8 Weeks</th></tr></thead><tbody>
            <tr><td>1</td><td>Orientation(s)</td><td>August 29 &amp; 30, 2025</td><td>—</td></tr><tr><td>2</td><td>First Day of Classes</td><td>Sunday, August 31, 2025</td><td>Sunday, October 26, 2025</td></tr><tr><td>3</td><td>Last Day to Drop Without Grade of “W”</td><td>Saturday, September 6, 2025</td><td>Saturday, November 1, 2025</td></tr><tr><td>4</td><td>Commitment Deposit Deadline</td><td>Wednesday, September 10, 2025</td><td>Not specified</td></tr><tr><td>5</td><td>Student Engagement Feedback Activity</td><td>—</td><td>November 20–21, 2025, 10:00–11:00 AM EST</td></tr><tr><td>6</td><td>Workshop / Webinar Alumni Talk Series</td><td>Between September 14 &amp; 20, 2025</td><td>Between November 9 &amp; 15, 2025</td></tr><tr><td>7</td><td>Last Day of Classes</td><td>Saturday, October 25, 2025</td><td>Saturday, December 20, 2025</td></tr><tr><td>8</td><td>Final Grades Entry Deadline</td><td>Wednesday, October 29, 2025</td><td>Wednesday, December 24, 2025</td></tr><tr><td>9</td><td>Transcripts Available with Official Grades</td><td>Saturday, November 1, 2025</td><td>Saturday, December 27, 2025</td></tr>
        </tbody></table></div></div>
    </div></section>

    <section class="ma-cta"><div class="ma-container"><div class="ma-cta__inner ma-reveal"><div><h2>Advance your humanitarian leadership journey</h2><p>Prepare your supporting documents and begin your Master of Arts application.</p></div><a class="ma-button" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Apply Now</a></div></div></section>
</main>

@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')
<script>
document.addEventListener('DOMContentLoaded',function(){const items=document.querySelectorAll('.ma-reveal');if(!('IntersectionObserver' in window)||window.matchMedia('(prefers-reduced-motion: reduce)').matches){items.forEach(i=>i.classList.add('is-visible'));return}const observer=new IntersectionObserver((entries,current)=>{entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');current.unobserve(entry.target)}})},{threshold:.1,rootMargin:'0px 0px -40px 0px'});items.forEach((item,index)=>{item.style.transitionDelay=Math.min(index%3,2)*80+'ms';observer.observe(item)})});
</script>
</body>
