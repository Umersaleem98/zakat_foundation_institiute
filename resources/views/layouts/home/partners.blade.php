<!-- ZFI PARTNERS: PRIME PARTNER + RESPONSIVE THREE-CARD GRID -->
<section class="zfi-partners-section" id="our-partners">
    <div class="zfi-partners-overlay"></div>
    <div class="zfi-partners-shape shape-one"></div>
    <div class="zfi-partners-shape shape-two"></div>

    <div class="container zfi-partners-container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="zfi-partners-heading">
                    <span class="zfi-partners-label">Building Impact Together</span>
                    <h2>Our Strategic Partners</h2>
                    <p>Zakat Foundation Institute collaborates with respected academic, humanitarian, and development
                        organizations to advance education, philanthropy, and sustainable global impact.</p>
                    <div class="zfi-partners-heading-line"></div>
                </div>
            </div>
        </div>

        <!-- Prime Partner: always visible above the partner slider -->
        <article class="zfi-prime-partner">
            <div class="zfi-prime-partner-badge">
                <i class="fa fa-star" aria-hidden="true"></i>
                Prime Partner
            </div>

            <div class="zfi-prime-partner-logo">
                <img
                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/01/zfi_usa.jpg"
                    alt="Zakat Foundation of America"
                >
            </div>

            <div class="zfi-prime-partner-content">
                <span>Our Foundational Humanitarian Partner</span>
                <h3>Zakat Foundation of America</h3>
                <p>
                    Zakat Foundation of America is ZFI's prime partner and a leading
                    international humanitarian organization. Its commitment to emergency
                    relief, education, sustainable development, and community empowerment
                    provides the foundation for our shared mission to prepare principled
                    leaders and create lasting global impact.
                </p>
                <a
                    href="https://www.zakat.org/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="zfi-prime-partner-button"
                >
                    Visit Zakat Foundation of America
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </article>

        <div class="zfi-network-heading">
            <span>Our Collaborative Network</span>
            <h3>Partners Advancing Our Shared Vision</h3>
            <p>Explore the organizations working alongside ZFI in education, development, and social impact.</p>
        </div>

        <div class="zfi-partners-grid" aria-label="Strategic partners">
            <div class="zfi-partners-grid-inner">

                    <div class="zfi-partner-slide">
                        <article class="zfi-partner-card">
                            <span class="zfi-partner-number">01</span>
                            <div class="zfi-partner-logo"><img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/01/lilly_family.jpg"
                                    alt="Lilly Family School of Philanthropy" loading="lazy"></div>
                            <div class="zfi-partner-content">
                                <span class="zfi-partner-category">Academic Partner</span>
                                <h3>Lilly Family School of Philanthropy</h3>
                                <p>The Indiana University Lilly Family School of Philanthropy advances education,
                                    research, and professional practice in philanthropy while preparing leaders to
                                    strengthen the social-good sector.</p>
                                <a href="https://philanthropy.indianapolis.iu.edu/index.html" target="_blank"
                                    rel="noopener noreferrer" class="zfi-partner-button">Visit Partner <i
                                        class="fa fa-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>

                    <div class="zfi-partner-slide">
                        <article class="zfi-partner-card">
                            <span class="zfi-partner-number">02</span>
                            <div class="zfi-partner-logo"><img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo-2.png"
                                    alt="NAMA Foundation" loading="lazy"></div>
                            <div class="zfi-partner-content">
                                <span class="zfi-partner-category">Development Partner</span>
                                <h3>NAMA Foundation</h3>
                                <p>NAMA Foundation supports education, institutional development, leadership, and
                                    community-focused initiatives that create sustainable opportunities and long-term
                                    positive social impact.</p>
                                <a href="https://namafoundation.com/" target="_blank" rel="noopener noreferrer"
                                    class="zfi-partner-button">Visit Partner <i class="fa fa-arrow-right"
                                        aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>

                    <div class="zfi-partner-slide">
                        <article class="zfi-partner-card">
                            <span class="zfi-partner-number">03</span>
                            <div class="zfi-partner-logo"><img
                                    src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo.png"
                                    alt="Africa Education and Development Trust" loading="lazy"></div>
                            <div class="zfi-partner-content">
                                <span class="zfi-partner-category">Education Partner</span>
                                <h3>Africa Education &amp; Development Trust</h3>
                                <p>Africa Education &amp; Development Trust supports education, professional
                                    development, and community-led initiatives designed to strengthen institutions and
                                    expand opportunities across Africa.</p>
                                <a href="#" class="zfi-partner-button"
                                    aria-label="Learn more about Africa Education and Development Trust">Learn More <i
                                        class="fa fa-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>

            </div>
        </div>
    </div>
</section>

<style>
    .zfi-partners-section {
        --blue: #055296;
        --dark: #17344b;
        --green: #82b295;
        --text: #5f6f7b;
        position: relative;
        overflow: hidden;
        padding: 105px 0 90px;
        background: linear-gradient(135deg, #edf4fa 0%, #fbfdff 50%, #e9f2f7 100%)
    }

    .zfi-partners-overlay {
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 8% 15%, rgba(130, 178, 149, .28), transparent 28%), radial-gradient(circle at 92% 85%, rgba(133, 167, 213, .3), transparent 30%)
    }

    .zfi-partners-container {
        position: relative;
        z-index: 2
    }

    .zfi-partners-shape {
        position: absolute;
        border-radius: 50%;
        pointer-events: none
    }

    .shape-one {
        top: -140px;
        right: -100px;
        width: 350px;
        height: 350px;
        border: 70px solid rgba(5, 82, 150, .07);
        animation: zfiFloat 8s ease-in-out infinite
    }

    .shape-two {
        bottom: -160px;
        left: -100px;
        width: 340px;
        height: 340px;
        background: rgba(130, 178, 149, .12);
        animation: zfiFloat 9s ease-in-out infinite reverse
    }

    .zfi-partners-heading {
        margin-bottom: 48px;
        text-align: center
    }

    .zfi-partners-label {
        display: inline-block;
        margin-bottom: 13px;
        padding: 8px 18px;
        border: 1px solid rgba(5, 82, 150, .13);
        border-radius: 50px;
        background: rgba(255, 255, 255, .62);
        box-shadow: 0 8px 25px rgba(5, 82, 150, .07);
        color: var(--green);
        font: 700 12px/1.4 "Poppins", sans-serif;
        letter-spacing: 1.7px;
        text-transform: uppercase;
        backdrop-filter: blur(12px)
    }

    .zfi-partners-heading h2 {
        margin: 0 0 17px;
        color: var(--blue);
        font: 700 43px/1.2 "Poppins", sans-serif
    }

    .zfi-partners-heading p {
        max-width: 760px;
        margin: auto;
        color: var(--text);
        font: 400 15px/1.85 "Poppins", sans-serif
    }

    .zfi-partners-heading-line {
        width: 78px;
        height: 4px;
        margin: 23px auto 0;
        border-radius: 20px;
        background: linear-gradient(90deg, var(--blue), var(--green))
    }

    /* Prime partner feature */

    .zfi-prime-partner {
        position: relative;
        display: grid;
        grid-template-columns: minmax(220px, .75fr) minmax(0, 1.6fr);
        align-items: center;
        gap: clamp(35px, 6vw, 76px);
        max-width: 1180px;
        margin: 0 auto 72px;
        padding: clamp(32px, 5vw, 58px);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 28px;
        background:
            linear-gradient(125deg, rgba(5,82,150,.97), rgba(18,62,91,.98));
        box-shadow: 0 28px 70px rgba(5,82,150,.22);
    }

    .zfi-prime-partner::before {
        position: absolute;
        top: -130px;
        right: -95px;
        width: 330px;
        height: 330px;
        border: 65px solid rgba(255,255,255,.045);
        border-radius: 50%;
        content: "";
    }

    .zfi-prime-partner::after {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 42%;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--green));
        content: "";
    }

    .zfi-prime-partner-badge {
        position: absolute;
        top: 22px;
        right: 24px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        background: rgba(255,255,255,.1);
        color: #d6eadf;
        font: 700 10px/1.3 "Poppins", sans-serif;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        backdrop-filter: blur(10px);
    }

    .zfi-prime-partner-badge i {
        color: #b8d9c5;
        font-size: 10px;
    }

    .zfi-prime-partner-logo {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 230px;
        padding: 35px;
        border: 1px solid rgba(255,255,255,.75);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 20px 45px rgba(0,0,0,.18);
    }

    .zfi-prime-partner-logo img {
        display: block;
        width: 100%;
        max-width: 270px;
        max-height: 150px;
        object-fit: contain;
    }

    .zfi-prime-partner-content {
        position: relative;
        z-index: 1;
        padding-top: 22px;
    }

    .zfi-prime-partner-content > span {
        display: block;
        margin-bottom: 9px;
        color: #a9d0b8;
        font: 700 10px/1.4 "Poppins", sans-serif;
        letter-spacing: 1.7px;
        text-transform: uppercase;
    }

    .zfi-prime-partner-content h3 {
        margin: 0 0 15px;
        color: #fff;
        font: 700 clamp(25px, 3vw, 34px)/1.25 "Poppins", sans-serif;
    }

    .zfi-prime-partner-content p {
        max-width: 660px;
        margin: 0 0 25px;
        color: rgba(255,255,255,.76);
        font: 400 13.5px/1.85 "Poppins", sans-serif;
    }

    .zfi-prime-partner-button {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        padding: 13px 20px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 9px;
        background: var(--green);
        color: var(--dark) !important;
        font: 700 10px/1.4 "Poppins", sans-serif;
        letter-spacing: .6px;
        text-decoration: none !important;
        text-transform: uppercase;
        transition: transform .3s, background-color .3s, box-shadow .3s;
    }

    .zfi-prime-partner-button:hover {
        background: #fff;
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(0,0,0,.18);
    }

    .zfi-prime-partner-button i {
        transition: transform .3s;
    }

    .zfi-prime-partner-button:hover i {
        transform: translateX(4px);
    }

    .zfi-network-heading {
        max-width: 760px;
        margin: 0 auto 32px;
        text-align: center;
    }

    .zfi-network-heading span {
        display: block;
        margin-bottom: 7px;
        color: var(--green);
        font: 700 10px/1.4 "Poppins", sans-serif;
        letter-spacing: 1.6px;
        text-transform: uppercase;
    }

    .zfi-network-heading h3 {
        margin: 0 0 9px;
        color: var(--dark);
        font: 700 26px/1.35 "Poppins", sans-serif;
    }

    .zfi-network-heading p {
        margin: 0;
        color: var(--text);
        font: 400 13px/1.7 "Poppins", sans-serif;
    }

    .zfi-slider {
        position: relative;
        max-width: 1180px;
        margin: auto
    }

    .zfi-slider-viewport {
        overflow: hidden;
        margin: -14px;
        padding: 14px;
        touch-action: pan-y;
        cursor: grab
    }

    .zfi-slider-viewport:active {
        cursor: grabbing
    }

    .zfi-slider-track {
        display: flex;
        margin: 0 -12px;
        transition: transform .65s cubic-bezier(.22, .75, .23, 1)
    }

    .zfi-partner-slide {
        flex: 0 0 50%;
        min-width: 0;
        padding: 0 12px
    }

    .zfi-partner-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 530px;
        overflow: hidden;
        padding: 34px;
        border: 1px solid rgba(255, 255, 255, .9);
        border-radius: 28px;
        background: rgba(255, 255, 255, .68);
        box-shadow: 0 20px 55px rgba(5, 82, 150, .11), inset 0 1px 0 #fff;
        backdrop-filter: blur(20px);
        transition: transform .4s, box-shadow .4s, border-color .4s
    }

    .zfi-partner-card:before {
        position: absolute;
        inset: 0 0 auto;
        height: 4px;
        background: linear-gradient(90deg, var(--blue), var(--green));
        content: ""
    }

    .zfi-partner-card:hover {
        border-color: rgba(130, 178, 149, .75);
        transform: translateY(-8px);
        box-shadow: 0 30px 75px rgba(5, 82, 150, .18)
    }

    .zfi-partner-number {
        position: absolute;
        top: 20px;
        right: 24px;
        color: rgba(5, 82, 150, .06);
        font: 800 72px/1 "Poppins", sans-serif
    }

    .zfi-partner-logo {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 185px;
        margin-bottom: 27px;
        padding: 25px;
        overflow: hidden;
        border: 1px solid rgba(5, 82, 150, .08);
        border-radius: 21px;
        background: rgba(255, 255, 255, .9);
        transition: .4s
    }

    .zfi-partner-logo:after {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 75px;
        height: 5px;
        border-radius: 20px 0 20px;
        background: var(--green);
        content: ""
    }

    .zfi-partner-logo img {
        display: block;
        max-width: 100%;
        max-height: 125px;
        object-fit: contain;
        transition: transform .4s
    }

    .zfi-partner-card:hover .zfi-partner-logo {
        border-color: rgba(130, 178, 149, .7);
        transform: translateY(-4px)
    }

    .zfi-partner-card:hover img {
        transform: scale(1.04)
    }

    .zfi-partner-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: flex-start
    }

    .zfi-partner-category {
        margin-bottom: 9px;
        color: var(--green);
        font: 700 10px/1.4 "Poppins", sans-serif;
        letter-spacing: 1.2px;
        text-transform: uppercase
    }

    .zfi-partner-content h3 {
        min-height: 62px;
        margin: 0 0 13px;
        color: var(--blue);
        font: 700 21px/1.45 "Poppins", sans-serif
    }

    .zfi-partner-content p {
        flex: 1;
        margin: 0 0 24px;
        color: var(--text);
        font: 400 13px/1.8 "Poppins", sans-serif
    }

    .zfi-partner-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 11px 20px;
        border: 1px solid var(--blue);
        border-radius: 50px;
        background: var(--blue);
        color: #fff;
        font: 600 11px/1.4 "Poppins", sans-serif;
        letter-spacing: .4px;
        text-decoration: none;
        text-transform: uppercase;
        transition: .3s
    }

    .zfi-partner-button i {
        transition: transform .3s
    }

    .zfi-partner-button:hover {
        border-color: var(--green);
        background: var(--green);
        color: var(--dark);
        transform: translateY(-3px)
    }

    .zfi-partner-button:hover i {
        transform: translateX(5px)
    }

    .zfi-slider-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 30px
    }

    .zfi-slider-dots {
        display: flex;
        align-items: center;
        gap: 9px
    }

    .zfi-slider-dot {
        width: 9px;
        height: 9px;
        padding: 0;
        border: 0;
        border-radius: 20px;
        background: rgba(5, 82, 150, .22);
        cursor: pointer;
        transition: .3s
    }

    .zfi-slider-dot.is-active {
        width: 34px;
        background: linear-gradient(90deg, var(--blue), var(--green))
    }

    .zfi-slider-arrows {
        display: flex;
        gap: 10px
    }

    .zfi-slider-arrow {
        display: grid;
        width: 48px;
        height: 48px;
        padding: 0;
        place-items: center;
        border: 1px solid rgba(5, 82, 150, .15);
        border-radius: 50%;
        background: rgba(255, 255, 255, .8);
        box-shadow: 0 10px 28px rgba(5, 82, 150, .1);
        color: var(--blue);
        cursor: pointer;
        transition: .3s
    }

    .zfi-slider-arrow:hover {
        background: var(--blue);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(5, 82, 150, .22)
    }

    .zfi-slider-arrow:focus-visible,
    .zfi-slider-dot:focus-visible,
    .zfi-partner-button:focus-visible {
        outline: 3px solid rgba(130, 178, 149, .65);
        outline-offset: 4px
    }

    .zfi-slider-status {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
        white-space: nowrap
    }

    @keyframes zfiFloat {

        0%,
        100% {
            transform: translateY(0) rotate(0)
        }

        50% {
            transform: translateY(30px) rotate(8deg)
        }
    }

    @media(max-width:991px) {
        .zfi-partners-section {
            padding: 85px 0 75px
        }

        .zfi-partners-heading h2 {
            font-size: 36px
        }

        .zfi-prime-partner {
            grid-template-columns: minmax(190px,.75fr) minmax(0,1.4fr);
            gap: 35px;
            margin-bottom: 60px;
            padding: 42px 34px;
        }

        .zfi-prime-partner-logo {
            min-height: 200px;
            padding: 25px;
        }

        .zfi-prime-partner-content h3 {
            font-size: 25px;
        }

        .zfi-partner-card {
            min-height: 550px;
            padding: 27px
        }

        .zfi-partner-logo {
            height: 155px
        }

        .zfi-partner-logo img {
            max-height: 105px
        }

        .zfi-partner-content h3 {
            font-size: 18px
        }
    }

    @media(max-width:767px) {
        .zfi-partners-section {
            padding: 70px 0 60px
        }

        .zfi-partners-heading {
            margin-bottom: 36px
        }

        .zfi-partners-heading h2 {
            font-size: 29px
        }

        .zfi-partners-heading p {
            font-size: 13px
        }

        .zfi-prime-partner {
            grid-template-columns: 1fr;
            gap: 28px;
            margin-bottom: 52px;
            padding: 64px 25px 30px;
            border-radius: 23px;
        }

        .zfi-prime-partner-badge {
            top: 18px;
            right: 18px;
        }

        .zfi-prime-partner-logo {
            min-height: 185px;
            padding: 25px;
        }

        .zfi-prime-partner-content {
            padding-top: 0;
            text-align: center;
        }

        .zfi-prime-partner-content p {
            font-size: 13px;
        }

        .zfi-prime-partner-button {
            justify-content: center;
        }

        .zfi-network-heading {
            margin-bottom: 25px;
            padding: 0 12px;
        }

        .zfi-network-heading h3 {
            font-size: 22px;
        }

        .zfi-partner-slide {
            flex-basis: 100%
        }

        .zfi-partner-card {
            min-height: 520px;
            padding: 25px;
            border-radius: 23px
        }

        .zfi-partner-content h3 {
            min-height: auto;
            font-size: 19px
        }

        .zfi-partner-number {
            font-size: 58px
        }
    }

    @media(max-width:420px) {
        .zfi-partners-heading h2 {
            font-size: 26px
        }

        .zfi-partner-card {
            min-height: 535px;
            padding: 20px
        }

        .zfi-prime-partner {
            padding-right: 20px;
            padding-left: 20px;
        }

        .zfi-prime-partner-logo {
            min-height: 160px;
            padding: 20px;
        }

        .zfi-prime-partner-button {
            width: 100%;
            font-size: 9px;
        }

        .zfi-slider-arrow {
            width: 43px;
            height: 43px
        }
    }

    @media(prefers-reduced-motion:reduce) {
        .zfi-partners-shape {
            animation: none
        }

        .zfi-slider-track,
        .zfi-partner-card,
        .zfi-partner-logo,
        .zfi-partner-logo img {
            transition: none
        }
    }

    /* =====================================================
       COMPACT THREE-CARD GRID REFINEMENT
    ====================================================== */

    .zfi-partners-section {
        padding: 78px 0 72px;
    }

    .zfi-partners-heading {
        margin-bottom: 35px;
    }

    .zfi-partners-heading h2 {
        font-size: clamp(30px, 4vw, 40px);
    }

    .zfi-partners-heading-line {
        margin-top: 18px;
    }

    .zfi-prime-partner {
        grid-template-columns: 205px minmax(0, 1fr);
        gap: 38px;
        margin-bottom: 42px;
        padding: 30px 38px;
        border-radius: 22px;
    }

    .zfi-prime-partner-logo {
        min-height: 150px;
        padding: 22px;
        border-radius: 16px;
    }

    .zfi-prime-partner-logo img {
        max-height: 105px;
    }

    .zfi-prime-partner-content {
        padding-top: 9px;
    }

    .zfi-prime-partner-content h3 {
        margin-bottom: 9px;
        font-size: clamp(23px, 2.8vw, 30px);
    }

    .zfi-prime-partner-content p {
        margin-bottom: 17px;
        font-size: 12.5px;
        line-height: 1.7;
    }

    .zfi-prime-partner-button {
        padding: 11px 17px;
    }

    .zfi-network-heading {
        margin-bottom: 24px;
    }

    .zfi-network-heading h3 {
        font-size: 23px;
    }

    .zfi-partners-grid {
        max-width: 1180px;
        margin: 0 auto;
    }

    .zfi-partners-grid-inner {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .zfi-partners-grid .zfi-partner-slide {
        min-width: 0;
        padding: 0;
    }

    .zfi-partners-grid .zfi-partner-card {
        min-height: 100%;
        padding: 23px;
        border: 1px solid rgba(5,82,150,.09);
        border-radius: 20px;
        background: rgba(255,255,255,.85);
        box-shadow: 0 14px 38px rgba(5,82,150,.09);
        backdrop-filter: blur(12px);
    }

    .zfi-partners-grid .zfi-partner-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 48px rgba(5,82,150,.14);
    }

    .zfi-partners-grid .zfi-partner-number {
        top: 16px;
        right: 18px;
        font-size: 54px;
    }

    .zfi-partners-grid .zfi-partner-logo {
        height: 128px;
        margin-bottom: 20px;
        padding: 20px;
        border-radius: 15px;
    }

    .zfi-partners-grid .zfi-partner-logo img {
        max-height: 83px;
    }

    .zfi-partners-grid .zfi-partner-content h3 {
        min-height: 52px;
        margin-bottom: 9px;
        font-size: 17px;
        line-height: 1.45;
    }

    .zfi-partners-grid .zfi-partner-content p {
        margin-bottom: 18px;
        font-size: 11.5px;
        line-height: 1.7;
    }

    .zfi-partners-grid .zfi-partner-button {
        padding: 9px 15px;
        font-size: 9.5px;
    }

    @media(max-width:991px) {
        .zfi-partners-section {
            padding: 68px 0 62px;
        }

        .zfi-prime-partner {
            grid-template-columns: 185px minmax(0, 1fr);
            gap: 28px;
            margin-bottom: 38px;
            padding: 28px;
        }

        .zfi-prime-partner-logo {
            min-height: 145px;
        }

        .zfi-partners-grid-inner {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .zfi-partners-grid .zfi-partner-content h3 {
            min-height: auto;
        }
    }

    @media(max-width:767px) {
        .zfi-partners-section {
            padding: 58px 0 55px;
        }

        .zfi-partners-heading {
            margin-bottom: 28px;
        }

        .zfi-prime-partner {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 58px 22px 25px;
        }

        .zfi-prime-partner-logo {
            min-height: 135px;
        }

        .zfi-prime-partner-content {
            padding-top: 0;
        }

        .zfi-prime-partner-content p {
            font-size: 12px;
        }

        .zfi-network-heading {
            margin-bottom: 20px;
        }

        .zfi-partners-grid-inner {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .zfi-partners-grid .zfi-partner-card {
            display: grid;
            grid-template-columns: 115px minmax(0, 1fr);
            gap: 18px;
            padding: 18px;
        }

        .zfi-partners-grid .zfi-partner-logo {
            height: 112px;
            margin: 0;
            padding: 13px;
        }

        .zfi-partners-grid .zfi-partner-content h3 {
            font-size: 16px;
        }

        .zfi-partners-grid .zfi-partner-content p {
            margin-bottom: 12px;
        }
    }

    @media(max-width:480px) {
        .zfi-partners-grid .zfi-partner-card {
            display: flex;
            padding: 20px;
        }

        .zfi-partners-grid .zfi-partner-logo {
            width: 100%;
            height: 115px;
            margin-bottom: 16px;
        }

        .zfi-prime-partner-button {
            width: 100%;
        }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".zfi-slider").forEach(function(slider) {
            const viewport = slider.querySelector(".zfi-slider-viewport"),
                track = slider.querySelector(".zfi-slider-track"),
                slides = [...slider.querySelectorAll(".zfi-partner-slide")],
                prev = slider.querySelector(".zfi-slider-prev"),
                next = slider.querySelector(".zfi-slider-next"),
                dots = slider.querySelector(".zfi-slider-dots"),
                status = slider.querySelector(".zfi-slider-status"),
                reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;
            let current = 0,
                perView = innerWidth <= 767 ? 1 : 2,
                timer, startX = 0,
                deltaX = 0;
            if (!slides.length) return;
            const max = () => Math.max(0, slides.length - perView);

            function buildDots() {
                dots.innerHTML = "";
                for (let i = 0; i <= max(); i++) {
                    const dot = document.createElement("button");
                    dot.type = "button";
                    dot.className = "zfi-slider-dot";
                    dot.setAttribute("role", "tab");
                    dot.setAttribute("aria-label", "Show slide " + (i + 1));
                    dot.onclick = () => {
                        go(i);
                        restart()
                    };
                    dots.appendChild(dot)
                }
            }

            function update() {
                track.style.transform = "translate3d(-" + (current * (100 / perView)) + "%,0,0)";
                dots.querySelectorAll("button").forEach((dot, i) => {
                    dot.classList.toggle("is-active", i === current);
                    dot.setAttribute("aria-selected", i === current)
                });
                slides.forEach((slide, i) => slide.setAttribute("aria-hidden", !(i >= current && i <
                    current + perView)));
                status.textContent = "Showing partners " + (current + 1) + " to " + Math.min(current +
                    perView, slides.length) + " of " + slides.length
            }

            function go(i) {
                current = i < 0 ? max() : i > max() ? 0 : i;
                update()
            }

            function start() {
                if (!reduced && slides.length > perView) {
                    clearInterval(timer);
                    timer = setInterval(() => go(current + 1), 4500)
                }
            }

            function stop() {
                clearInterval(timer)
            }

            function restart() {
                stop();
                start()
            }
            prev.onclick = () => {
                go(current - 1);
                restart()
            };
            next.onclick = () => {
                go(current + 1);
                restart()
            };
            slider.onmouseenter = stop;
            slider.onmouseleave = start;
            slider.onfocusin = stop;
            slider.onfocusout = start;
            slider.addEventListener("keydown", e => {
                if (e.key === "ArrowLeft") {
                    go(current - 1);
                    restart()
                }
                if (e.key === "ArrowRight") {
                    go(current + 1);
                    restart()
                }
            });
            viewport.addEventListener("pointerdown", e => {
                startX = e.clientX;
                deltaX = 0;
                viewport.setPointerCapture(e.pointerId)
            });
            viewport.addEventListener("pointermove", e => {
                if (viewport.hasPointerCapture(e.pointerId)) deltaX = e.clientX - startX
            });
            viewport.addEventListener("pointerup", () => {
                if (Math.abs(deltaX) > 50) go(current + (deltaX < 0 ? 1 : -1));
                restart()
            });
            addEventListener("resize", () => {
                const value = innerWidth <= 767 ? 1 : 2;
                if (value !== perView) {
                    perView = value;
                    current = Math.min(current, max());
                    buildDots();
                    update();
                    restart()
                }
            });
            buildDots();
            update();
            start();
        });
    });
</script>
