@include('layouts.home.head')

<title>Academic Programs | Zakat Foundation Institute</title>

<style>
    :root {
        --zfi-blue: #07569b;
        --zfi-blue-dark: #073f70;
        --zfi-navy: #102f49;
        --zfi-green: #7caf8e;
        --zfi-green-dark: #56886a;
        --zfi-ink: #243746;
        --zfi-muted: #667783;
        --zfi-light: #f4f8fa;
        --zfi-white: #ffffff;
        --zfi-border: #dfe9ee;
        --zfi-shadow: 0 18px 48px rgba(16, 47, 73, 0.11);
    }

    * {
        box-sizing: border-box;
    }

    body {
        overflow-x: hidden;
    }

    .programs-page {
        color: var(--zfi-ink);
        font-family: "Poppins", sans-serif;
        background: var(--zfi-white);
    }

    .programs-page h1,
    .programs-page h2,
    .programs-page h3,
    .programs-page p {
        margin-top: 0;
    }

    .programs-container {
        width: min(1180px, calc(100% - 40px));
        margin-inline: auto;
    }

    /* Page header */
    .programs-hero {
        position: relative;
        isolation: isolate;
        display: grid;
        min-height: 350px;
        place-items: center;
        overflow: hidden;
        color: var(--zfi-white);
        text-align: center;
        background:
            linear-gradient(100deg, rgba(8, 44, 70, 0.92), rgba(7, 86, 155, 0.67)),
            url('https://www.zfinstitutes.com/wp-content/uploads/2026/05/Doctorate-in-Humanitarian-Leadership-1024x683.webp') center 45% / cover no-repeat;
    }

    .programs-hero::after {
        position: absolute;
        inset: auto 0 0;
        z-index: -1;
        height: 5px;
        content: "";
        background: linear-gradient(90deg, var(--zfi-green), #b9d8c4, var(--zfi-blue));
    }

    .programs-hero__content {
        max-width: 820px;
        padding: 54px 20px;
    }

    .programs-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 14px;
        color: #d9f0e0;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .programs-eyebrow::before {
        width: 28px;
        height: 2px;
        content: "";
        background: var(--zfi-green);
    }

    .programs-hero h1 {
        margin-bottom: 13px;
        color: var(--zfi-white);
        font-size: clamp(2.25rem, 5vw, 4rem);
        font-weight: 700;
        letter-spacing: -0.045em;
        line-height: 1.08;
    }

    .programs-hero p {
        max-width: 690px;
        margin: 0 auto 20px;
        color: rgba(255, 255, 255, 0.89);
        font-size: clamp(0.95rem, 1.7vw, 1.08rem);
        line-height: 1.75;
    }

    .programs-breadcrumbs {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        font-size: 0.86rem;
    }

    .programs-breadcrumbs a {
        color: #d9f0e0;
        text-decoration: none;
    }

    .programs-breadcrumbs a:hover {
        color: var(--zfi-white);
    }

    /* Intro */
    .programs-intro {
        padding: 78px 0 48px;
    }

    .programs-intro__grid {
        display: grid;
        grid-template-columns: minmax(0, 0.82fr) minmax(0, 1.35fr);
        gap: 58px;
        align-items: start;
    }

    .section-kicker {
        display: block;
        margin-bottom: 10px;
        color: var(--zfi-green-dark);
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
    }

    .section-title {
        margin-bottom: 16px;
        color: var(--zfi-navy);
        font-size: clamp(1.9rem, 3.5vw, 3rem);
        font-weight: 700;
        letter-spacing: -0.035em;
        line-height: 1.18;
    }

    .section-title::after {
        display: block;
        width: 58px;
        height: 4px;
        margin-top: 18px;
        border-radius: 999px;
        content: "";
        background: var(--zfi-green);
    }

    .programs-intro__copy {
        padding: 26px 30px;
        border: 1px solid var(--zfi-border);
        border-left: 4px solid var(--zfi-blue);
        border-radius: 0 18px 18px 0;
        background: var(--zfi-light);
        box-shadow: 0 12px 35px rgba(16, 47, 73, 0.06);
    }

    .programs-intro__copy p {
        margin-bottom: 0;
        color: var(--zfi-muted);
        font-size: 1rem;
        line-height: 1.9;
    }

    .programs-intro__copy strong {
        color: var(--zfi-navy);
    }

    /* Pathway */
    .programs-pathway {
        padding-bottom: 72px;
    }

    .pathway-list {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        margin: 0;
        padding: 0;
        overflow: hidden;
        border: 1px solid var(--zfi-border);
        border-radius: 18px;
        list-style: none;
        background: var(--zfi-white);
        box-shadow: var(--zfi-shadow);
    }

    .pathway-list li {
        position: relative;
        display: flex;
        align-items: center;
        gap: 16px;
        min-height: 112px;
        padding: 25px;
    }

    .pathway-list li + li {
        border-left: 1px solid var(--zfi-border);
    }

    .pathway-number {
        display: grid;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        place-items: center;
        border-radius: 50%;
        color: var(--zfi-white);
        font-size: 0.83rem;
        font-weight: 700;
        background: linear-gradient(145deg, var(--zfi-blue), var(--zfi-blue-dark));
    }

    .pathway-list small {
        display: block;
        margin-bottom: 4px;
        color: var(--zfi-green-dark);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .pathway-list strong {
        color: var(--zfi-navy);
        font-size: 0.96rem;
        line-height: 1.45;
    }

    /* Program cards */
    .programs-catalog {
        padding: 78px 0 88px;
        background:
            radial-gradient(circle at 5% 10%, rgba(124, 175, 142, 0.14), transparent 27%),
            var(--zfi-light);
    }

    .programs-section-heading {
        max-width: 710px;
        margin: 0 auto 42px;
        text-align: center;
    }

    .programs-section-heading .section-title::after {
        margin-inline: auto;
    }

    .programs-section-heading p {
        margin-bottom: 0;
        color: var(--zfi-muted);
        line-height: 1.75;
    }

    .programs-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .program-card {
        position: relative;
        display: flex;
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--zfi-border);
        border-radius: 20px;
        flex-direction: column;
        background: var(--zfi-white);
        box-shadow: 0 12px 34px rgba(16, 47, 73, 0.08);
        transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .program-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 54px rgba(16, 47, 73, 0.16);
    }

    .program-card__media {
        position: relative;
        height: 228px;
        overflow: hidden;
        background: #dce7eb;
    }

    .program-card__media::after {
        position: absolute;
        inset: 0;
        content: "";
        background: linear-gradient(to top, rgba(8, 44, 70, 0.45), transparent 58%);
    }

    .program-card__media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.55s ease;
    }

    .program-card:hover .program-card__media img {
        transform: scale(1.055);
    }

    .program-card__badge {
        position: absolute;
        right: 18px;
        bottom: 16px;
        z-index: 1;
        padding: 7px 11px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 999px;
        color: var(--zfi-white);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        background: rgba(7, 63, 112, 0.86);
        backdrop-filter: blur(6px);
    }

    .program-card__body {
        display: flex;
        flex: 1;
        padding: 27px 25px 25px;
        flex-direction: column;
    }

    .program-card__type {
        margin-bottom: 9px;
        color: var(--zfi-green-dark);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.11em;
        text-transform: uppercase;
    }

    .program-card h3 {
        margin-bottom: 13px;
        color: var(--zfi-navy);
        font-size: 1.28rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .program-card p {
        margin-bottom: 23px;
        color: var(--zfi-muted);
        font-size: 0.9rem;
        line-height: 1.75;
    }

    .program-card__actions {
        display: flex;
        gap: 10px;
        margin-top: auto;
    }

    .program-button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border: 1px solid var(--zfi-blue);
        border-radius: 9px;
        font-size: 0.79rem;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.25s ease, background 0.25s ease, transform 0.25s ease;
    }

    .program-button:hover {
        transform: translateY(-2px);
        text-decoration: none;
    }

    .program-button--primary {
        color: var(--zfi-white);
        background: var(--zfi-blue);
    }

    .program-button--primary:hover {
        color: var(--zfi-white);
        background: var(--zfi-blue-dark);
    }

    .program-button--secondary {
        color: var(--zfi-blue);
        background: transparent;
    }

    .program-button--secondary:hover {
        color: var(--zfi-white);
        background: var(--zfi-blue);
    }

    /* Benefits */
    .programs-benefits {
        padding: 86px 0;
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        margin-top: 38px;
    }

    .benefit-card {
        padding: 30px 26px;
        border: 1px solid var(--zfi-border);
        border-radius: 17px;
        background: var(--zfi-white);
        box-shadow: 0 10px 28px rgba(16, 47, 73, 0.06);
    }

    .benefit-card__icon {
        display: grid;
        width: 48px;
        height: 48px;
        margin-bottom: 19px;
        place-items: center;
        border-radius: 13px;
        color: var(--zfi-white);
        font-size: 1.2rem;
        font-weight: 700;
        background: linear-gradient(145deg, var(--zfi-green), var(--zfi-green-dark));
    }

    .benefit-card h3 {
        margin-bottom: 10px;
        color: var(--zfi-navy);
        font-size: 1.08rem;
    }

    .benefit-card p {
        margin-bottom: 0;
        color: var(--zfi-muted);
        font-size: 0.9rem;
        line-height: 1.75;
    }

    /* CTA */
    .programs-cta {
        padding: 0 0 88px;
    }

    .programs-cta__inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        padding: 42px 46px;
        overflow: hidden;
        border-radius: 22px;
        color: var(--zfi-white);
        background:
            radial-gradient(circle at 90% 10%, rgba(124, 175, 142, 0.45), transparent 35%),
            var(--zfi-navy);
        box-shadow: var(--zfi-shadow);
    }

    .programs-cta h2 {
        margin-bottom: 7px;
        color: var(--zfi-white);
        font-size: clamp(1.55rem, 3vw, 2.25rem);
    }

    .programs-cta p {
        max-width: 670px;
        margin-bottom: 0;
        color: rgba(255, 255, 255, 0.78);
        line-height: 1.7;
    }

    .programs-cta .program-button {
        flex: 0 0 auto;
        min-width: 145px;
        border-color: var(--zfi-green);
        color: var(--zfi-navy);
        background: #b5d7c0;
    }

    .programs-cta .program-button:hover {
        color: var(--zfi-navy);
        background: var(--zfi-white);
    }

    /* Scroll animation */
    .programs-reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .programs-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 991px) {
        .programs-hero {
            min-height: 320px;
        }

        .programs-intro__grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .programs-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .program-card:last-child {
            grid-column: 1 / -1;
            width: min(100%, 565px);
            justify-self: center;
        }

        .benefits-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .benefit-card:last-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 767px) {
        .programs-container {
            width: min(100% - 28px, 1180px);
        }

        .programs-hero {
            min-height: 290px;
        }

        .programs-hero__content {
            padding: 44px 14px;
        }

        .programs-intro,
        .programs-catalog,
        .programs-benefits {
            padding-top: 60px;
        }

        .programs-intro__copy {
            padding: 22px;
        }

        .pathway-list {
            grid-template-columns: 1fr;
        }

        .pathway-list li {
            min-height: 94px;
        }

        .pathway-list li + li {
            border-top: 1px solid var(--zfi-border);
            border-left: 0;
        }

        .programs-grid,
        .benefits-grid {
            grid-template-columns: 1fr;
        }

        .program-card:last-child,
        .benefit-card:last-child {
            grid-column: auto;
            width: 100%;
        }

        .program-card__actions {
            flex-direction: column;
        }

        .programs-cta__inner {
            padding: 34px 25px;
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .programs-reveal {
            opacity: 1;
            transform: none;
            transition: none;
        }

        .program-card,
        .program-card__media img,
        .program-button {
            transition: none;
        }
    }
</style>

<body>
    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main class="programs-page" id="content">
        <header class="programs-hero">
            <div class="programs-hero__content programs-reveal">
                <span class="programs-eyebrow">Education with purpose</span>
                <h1>Academic Programs</h1>
                <p>Graduate pathways designed to prepare thoughtful, capable leaders for humanitarian and philanthropic service.</p>
                <nav class="programs-breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Programs</span>
                </nav>
            </div>
        </header>

        <section class="programs-intro" aria-labelledby="programs-intro-title">
            <div class="programs-container programs-intro__grid">
                <div class="programs-reveal">
                    <span class="section-kicker">The ZFI experience</span>
                    <h2 class="section-title" id="programs-intro-title">Preparing leaders for complex global challenges</h2>
                </div>

                <div class="programs-intro__copy programs-reveal">
                    <p><strong>Zakat Foundation Institute</strong> is training the next generation of humanitarian and philanthropic leaders and innovators to take on the toughest aid and development challenges of the <strong>21st century</strong>. Our graduate education experience is led by applied researchers, seasoned practitioners, and accomplished scholars—creating a meaningful balance between academic rigor and practical application. ZFI also serves as a center for thought leadership and public education on issues related to aid and development in and around Muslim societies.</p>
                </div>
            </div>
        </section>

        <section class="programs-pathway" aria-label="Graduate program pathways">
            <div class="programs-container">
                <ol class="pathway-list programs-reveal">
                    <li>
                        <span class="pathway-number">01</span>
                        <span><small>Graduate pathway</small><strong>Graduate Certificate</strong></span>
                    </li>
                    <li>
                        <span class="pathway-number">02</span>
                        <span><small>Advanced pathway</small><strong>Master of Arts</strong></span>
                    </li>
                    <li>
                        <span class="pathway-number">03</span>
                        <span><small>Doctoral pathway</small><strong>Doctorate</strong></span>
                    </li>
                </ol>
            </div>
        </section>

        <section class="programs-catalog" aria-labelledby="programs-catalog-title">
            <div class="programs-container">
                <div class="programs-section-heading programs-reveal">
                    <span class="section-kicker">Explore your pathway</span>
                    <h2 class="section-title" id="programs-catalog-title">Our Programs</h2>
                    <p>Choose the graduate pathway that best aligns with your academic interests, professional experience, and leadership goals.</p>
                </div>

                <div class="programs-grid">
                    <article class="program-card programs-reveal">
                        <div class="program-card__media">
                            <img src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/pic-13.jpg-1024x745.jpeg" alt="Graduate Certificate in Humanitarian Leadership" loading="lazy">
                            <span class="program-card__badge">Certificate</span>
                        </div>
                        <div class="program-card__body">
                            <span class="program-card__type">Graduate Program</span>
                            <h3>Graduate Certificate in Humanitarian Leadership</h3>
                            <p>A focused graduate pathway for professionals seeking to strengthen practical knowledge and leadership capacity in humanitarian service.</p>
                            <div class="program-card__actions">
                                <a class="program-button program-button--primary" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Apply Now</a>
                                <a class="program-button program-button--secondary" href="https://www.zfinstitutes.com/program-graduate-certificate/">Learn More</a>
                            </div>
                        </div>
                    </article>

                    <article class="program-card programs-reveal">
                        <div class="program-card__media">
                            <img src="https://www.zfinstitutes.com/wp-content/uploads/2026/05/Doctorate-in-Humanitarian-Leadership-1024x683.webp" alt="Master of Arts in Humanitarian Leadership" loading="lazy">
                            <span class="program-card__badge">Master's</span>
                        </div>
                        <div class="program-card__body">
                            <span class="program-card__type">Graduate Program</span>
                            <h3>Master of Arts in Humanitarian Leadership</h3>
                            <p>An advanced graduate pathway connecting rigorous academic study with the complex realities of humanitarian leadership and practice.</p>
                            <div class="program-card__actions">
                                <a class="program-button program-button--primary" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=31" target="_blank" rel="noopener noreferrer">Apply Now</a>
                                <a class="program-button program-button--secondary" href="https://www.zfinstitutes.com/programs-masters-of-arts/">Learn More</a>
                            </div>
                        </div>
                    </article>

                    <article class="program-card programs-reveal">
                        <div class="program-card__media">
                            <img src="https://www.zfinstitutes.com/wp-content/uploads/2026/05/ZFI-press-release-3-22-21-1024x576.webp" alt="Doctorate in Humanitarian Leadership" loading="lazy">
                            <span class="program-card__badge">Doctorate</span>
                        </div>
                        <div class="program-card__body">
                            <span class="program-card__type">Doctoral Program</span>
                            <h3>Doctorate in Humanitarian Leadership</h3>
                            <p>A doctoral pathway for experienced professionals seeking to deepen research-informed leadership and contribute to humanitarian practice.</p>
                            <div class="program-card__actions">
                                <a class="program-button program-button--primary" href="https://zfinstitute.populiweb.com/router/admissions/onlineapplications/index?application_form=32" target="_blank" rel="noopener noreferrer">Apply Now</a>
                                <a class="program-button program-button--secondary" href="https://www.zfinstitutes.com/program-phd-2/">Learn More</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="programs-benefits" aria-labelledby="programs-benefits-title">
            <div class="programs-container">
                <div class="programs-section-heading programs-reveal">
                    <span class="section-kicker">Why ZFI</span>
                    <h2 class="section-title" id="programs-benefits-title">Learning grounded in purpose</h2>
                    <p>Our academic environment brings scholarship, professional insight, and public service into one focused learning experience.</p>
                </div>

                <div class="benefits-grid">
                    <article class="benefit-card programs-reveal">
                        <span class="benefit-card__icon" aria-hidden="true">01</span>
                        <h3>Academic Rigor</h3>
                        <p>Engage with graduate education that takes the intellectual and ethical dimensions of humanitarian leadership seriously.</p>
                    </article>
                    <article class="benefit-card programs-reveal">
                        <span class="benefit-card__icon" aria-hidden="true">02</span>
                        <h3>Practical Application</h3>
                        <p>Learn through perspectives shaped by applied researchers, seasoned practitioners, and accomplished scholars.</p>
                    </article>
                    <article class="benefit-card programs-reveal">
                        <span class="benefit-card__icon" aria-hidden="true">03</span>
                        <h3>Thought Leadership</h3>
                        <p>Join an institute committed to public education and informed discussion around aid, development, and Muslim societies.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="programs-cta" aria-label="Admissions call to action">
            <div class="programs-container">
                <div class="programs-cta__inner programs-reveal">
                    <div>
                        <h2>Ready to begin your ZFI journey?</h2>
                        <p>Explore the program that matches your goals, review its details, and take the next step toward humanitarian leadership.</p>
                    </div>
                    <a class="program-button" href="{{ url('/admissions') }}">View Admissions</a>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const items = document.querySelectorAll('.programs-reveal');

            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                items.forEach(function (item) {
                    item.classList.add('is-visible');
                });
                return;
            }

            const observer = new IntersectionObserver(function (entries, currentObserver) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -45px 0px'
            });

            items.forEach(function (item, index) {
                item.style.transitionDelay = Math.min(index % 3, 2) * 90 + 'ms';
                observer.observe(item);
            });
        });
    </script>
</body>
