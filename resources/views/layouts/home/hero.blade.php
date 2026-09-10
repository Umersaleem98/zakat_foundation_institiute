


<style>

/* ==========================================================
   GLOBAL BOX SIZING
========================================================== */

.main-banner,
.main-banner *,
.services,
.services * {
    box-sizing: border-box;
}


/* ==========================================================
   MAIN BANNER
========================================================== */

.main-banner {
    position: relative;

    width: 100%;
    height: 72vh;
    min-height: 560px;
    max-height: 680px;

    overflow: hidden;

    margin-bottom: -7px;

    background: #111c23;
}


/* ==========================================================
   BACKGROUND VIDEO
========================================================== */

#bg-video {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: cover;
    object-position: center;
}


#bg-video::-webkit-media-controls {
    display: none !important;
}


/* ==========================================================
   VIDEO OVERLAY
========================================================== */

.video-overlay {
    position: absolute;

    inset: 0;

    width: 100%;
    height: 100%;

    background:
        linear-gradient(
            90deg,
            rgba(8, 25, 37, .94) 0%,
            rgba(12, 42, 62, .87) 36%,
            rgba(21, 42, 54, .67) 67%,
            rgba(19, 35, 44, .47) 100%
        );
}


/* subtle background glow */

.video-overlay::before {
    position: absolute;

    top: -170px;
    left: -170px;

    width: 520px;
    height: 520px;

    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(130, 178, 149, .16) 0%,
            rgba(130, 178, 149, .06) 45%,
            transparent 72%
        );

    content: "";

    pointer-events: none;
}


/* bottom gradient depth */

.video-overlay::after {
    position: absolute;

    right: 0;
    bottom: 0;
    left: 0;

    height: 210px;

    background:
        linear-gradient(
            to top,
            rgba(8, 27, 39, .55),
            transparent
        );

    content: "";

    pointer-events: none;
}


/* ==========================================================
   CONTAINER
========================================================== */

.main-banner .container,
.services .container {
    width: min(
        1170px,
        calc(100% - 40px)
    );

    margin: 0 auto;
}


.main-banner .container,
.main-banner .row,
.main-banner .col-lg-12 {
    height: 100%;
}


/* ==========================================================
   HERO CAPTION
========================================================== */

.main-banner .caption {
    position: absolute;

    top: 45%;

    z-index: 5;

    width: 100%;
    max-width: 890px;

    transform: translateY(-50%);
}


/* ==========================================================
   HERO EYEBROW
========================================================== */

.hero-eyebrow {
    display: inline-flex;

    align-items: center;

    gap: 11px;

    margin-bottom: 18px;

    padding:
        8px 15px;

    border:
        1px solid
        rgba(130, 178, 149, .32);

    border-radius: 30px;

    background:
        rgba(130, 178, 149, .09);

    color: #b8dec6;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: 1.6px;

    text-transform: uppercase;

    backdrop-filter:
        blur(8px);

    -webkit-backdrop-filter:
        blur(8px);
}


.hero-eyebrow i {
    color: #82B295;

    font-size: 12px;

    animation:
        zfiPulseIcon
        2.3s
        ease-in-out
        infinite;
}


/* ==========================================================
   MAIN HERO HEADING
========================================================== */

.main-banner .caption h1 {
    max-width: 880px;

    margin:
        0 0 20px;

    color: #ffffff;

    font-family:
        "Poppins",
        sans-serif;

    font-size:
        clamp(
            39px,
            4.15vw,
            60px
        );

    font-weight: 800;

    letter-spacing: -1.6px;

    line-height: 1.12;
}


/* normal line */

.main-banner .caption h1 .hero-heading-light {
    display: block;

    color: #ffffff;
}


/* highlighted line */

.main-banner .caption h1 .hero-heading-highlight {
    position: relative;

    display: inline-block;

    color: #9bc6ab;
}


/* animated underline */

.main-banner .caption h1
.hero-heading-highlight::after {
    position: absolute;

    right: 3px;
    bottom: -7px;
    left: 3px;

    height: 3px;

    border-radius: 5px;

    background:
        linear-gradient(
            90deg,
            #82B295,
            rgba(130, 178, 149, .25)
        );

    content: "";

    transform:
        scaleX(0);

    transform-origin:
        left center;

    animation:
        zfiUnderlineReveal
        1.1s
        .75s
        ease
        forwards;
}


/* ==========================================================
   HERO DESCRIPTION
========================================================== */

.hero-description {
    max-width: 720px;

    margin:
        0 0 0;

    color:
        rgba(
            255,
            255,
            255,
            .84
        );

    font-family:
        "Poppins",
        sans-serif;

    font-size: 14px;

    font-weight: 400;

    line-height: 1.85;
}


.hero-description strong {
    color: #ffffff;

    font-weight: 600;
}


/* ==========================================================
   HERO ACTIONS
========================================================== */

.hero-actions {
    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 12px;

    margin-top: 27px;
}


/* ==========================================================
   PRIMARY BUTTON
========================================================== */

.hero-primary-button {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    min-height: 50px;

    padding:
        12px 24px;

    border-radius: 30px;

    background: #0C4A79;

    color: #ffffff !important;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .45px;

    text-decoration: none !important;

    text-transform: uppercase;

    box-shadow:
        0 12px 28px
        rgba(0, 0, 0, .22);

    transition:
        transform .3s ease,
        background .3s ease,
        box-shadow .3s ease;
}


.hero-primary-button:hover {
    background: #82B295;

    color: #ffffff !important;

    transform:
        translateY(-3px);

    box-shadow:
        0 17px 34px
        rgba(0, 0, 0, .27);
}


.hero-primary-button i {
    font-size: 10px;

    transition:
        transform .3s ease;
}


.hero-primary-button:hover i {
    transform:
        translateX(4px);
}


/* ==========================================================
   SECONDARY BUTTON
========================================================== */

.hero-secondary-button {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    min-height: 50px;

    padding:
        11px 23px;

    color: #ffffff !important;

    background:
        rgba(
            255,
            255,
            255,
            .07
        );

    border:
        1px solid
        rgba(
            255,
            255,
            255,
            .22
        );

    border-radius: 30px;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .45px;

    text-decoration: none !important;

    text-transform: uppercase;

    backdrop-filter:
        blur(7px);

    -webkit-backdrop-filter:
        blur(7px);

    transition:
        background .3s ease,
        border-color .3s ease,
        transform .3s ease;
}


.hero-secondary-button:hover {
    color: #ffffff !important;

    background:
        rgba(
            130,
            178,
            149,
            .18
        );

    border-color:
        rgba(
            130,
            178,
            149,
            .70
        );

    transform:
        translateY(-3px);
}


/* ==========================================================
   HERO FEATURE / TRUST ITEMS
========================================================== */

.hero-features {
    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap:
        12px 27px;

    margin-top: 24px;
}


.hero-feature {
    position: relative;

    display: inline-flex;

    align-items: center;

    gap: 8px;

    color:
        rgba(
            255,
            255,
            255,
            .72
        );

    font-family:
        "Poppins",
        sans-serif;

    font-size: 10.5px;

    font-weight: 600;

    letter-spacing: .2px;
}


.hero-feature i {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    width: 22px;
    height: 22px;

    border-radius: 50%;

    background:
        rgba(
            130,
            178,
            149,
            .14
        );

    color: #82B295;

    font-size: 9px;
}


/* ==========================================================
   HERO SIDE DECORATIVE LINE
========================================================== */

.hero-accent-line {
    position: absolute;

    top: 50%;
    left: -30px;

    width: 3px;
    height: 115px;

    border-radius: 5px;

    background:
        linear-gradient(
            to bottom,
            transparent,
            #82B295,
            transparent
        );

    opacity: .65;

    transform:
        translateY(-50%);
}


/* ==========================================================
   SERVICES SECTION
========================================================== */

.services {
    position: relative;

    z-index: 20;

    width: 100%;

    margin-top: -105px;

    padding:
        0 0 70px;
}


.services .container {
    position: relative;

    z-index: 21;
}


/* ==========================================================
   SERVICES GRID
========================================================== */

.services-card-grid {
    display: grid;

    grid-template-columns:
        repeat(
            3,
            minmax(0, 1fr)
        );

    gap: 24px;

    align-items: stretch;
}


/* ==========================================================
   SERVICE CARD
========================================================== */

.service-card {
    position: relative;

    display: flex;

    flex-direction: column;

    min-height: 400px;

    overflow: hidden;

    padding:
        38px 30px 34px;

    border:
        1px solid
        rgba(
            255,
            255,
            255,
            .14
        );

    border-radius: 20px;

    background:
        linear-gradient(
            145deg,
            #0661aa 0%,
            #055296 52%,
            #033f78 100%
        );

    box-shadow:
        0 13px 32px
        rgba(
            0,
            0,
            0,
            .16
        );

    text-align: center;

    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}


/* Decorative circle */

.service-card::before {
    position: absolute;

    top: -80px;
    right: -80px;

    width: 190px;
    height: 190px;

    border-radius: 50%;

    background:
        rgba(
            130,
            178,
            149,
            .13
        );

    content: "";

    transition:
        transform .45s ease,
        background-color .45s ease;
}


/* bottom green accent */

.service-card::after {
    position: absolute;

    right: 28px;
    bottom: 0;
    left: 28px;

    height: 4px;

    border-radius:
        4px 4px 0 0;

    background: #82B295;

    content: "";

    transform:
        scaleX(.25);

    transform-origin:
        center;

    transition:
        transform .35s ease;
}


/* ==========================================================
   CARD HOVER
========================================================== */

.service-card.aos-animate:hover {
    border-color:
        rgba(
            130,
            178,
            149,
            .60
        );

    box-shadow:
        0 24px 48px
        rgba(
            0,
            0,
            0,
            .25
        );

    transform:
        translateY(-10px)
        !important;
}


.service-card:hover::before {
    background:
        rgba(
            130,
            178,
            149,
            .20
        );

    transform:
        scale(1.2);
}


.service-card:hover::after {
    transform:
        scaleX(1);
}


/* ==========================================================
   CARD NUMBER
========================================================== */

.service-card-number {
    position: absolute;

    top: 20px;
    left: 23px;

    color:
        rgba(
            255,
            255,
            255,
            .18
        );

    font-family:
        "Poppins",
        sans-serif;

    font-size: 13px;

    font-weight: 700;

    letter-spacing: 2px;
}


/* ==========================================================
   SERVICE ICON
========================================================== */

.service-card .icon {
    position: relative;

    z-index: 1;

    display: flex;

    align-items: center;

    justify-content: center;

    width: 92px;
    height: 92px;

    margin:
        0 auto 22px;

    border:
        1px solid
        rgba(
            255,
            255,
            255,
            .14
        );

    border-radius: 50%;

    background:
        rgba(
            255,
            255,
            255,
            .08
        );

    box-shadow:
        inset 0 0 0 8px
        rgba(
            255,
            255,
            255,
            .025
        );

    transition:
        transform .35s ease,
        background .35s ease;
}


.service-card.aos-animate .icon {
    animation:
        zfiIconPop
        .8s
        cubic-bezier(
            .2,
            .8,
            .2,
            1
        )
        both;
}


.service-card:nth-child(2).aos-animate .icon {
    animation-delay: .15s;
}


.service-card:nth-child(3).aos-animate .icon {
    animation-delay: .30s;
}


.service-card .icon i {
    color: #82B295;

    font-size: 49px;

    line-height: 1;

    transition:
        color .35s ease,
        transform .35s ease;
}


.service-card:hover .icon {
    background:
        rgba(
            130,
            178,
            149,
            .12
        );

    transform:
        translateY(-4px);
}


.service-card:hover .icon i {
    color: #a6d4b8;

    transform:
        scale(1.08)
        rotate(-4deg);
}


/* ==========================================================
   CARD CONTENT
========================================================== */

.service-card .down-content {
    position: relative;

    z-index: 1;

    display: flex;

    flex: 1;

    flex-direction: column;

    align-items: center;
}


/* mini label */

.service-card-label {
    margin-bottom: 9px;

    color: #a8d1b7;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 1.6px;

    text-transform: uppercase;
}


.service-card .down-content h4 {
    position: relative;

    margin:
        0 0 18px;

    padding-bottom: 14px;

    color: #ffffff;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 22px;

    font-weight: 700;

    line-height: 1.35;
}


/* heading underline */

.service-card .down-content h4::after {
    position: absolute;

    bottom: 0;
    left: 50%;

    width: 35px;
    height: 2px;

    border-radius: 4px;

    background: #82B295;

    content: "";

    transform:
        translateX(-50%);

    transition:
        width .35s ease;
}


.service-card:hover
.down-content h4::after {
    width: 62px;
}


.service-card .down-content p {
    margin: 0;

    color:
        rgba(
            255,
            255,
            255,
            .90
        );

    font-family:
        "Poppins",
        sans-serif;

    font-size: 13.5px;

    font-weight: 400;

    line-height: 1.82;
}


/* ==========================================================
   CARD BOTTOM MICRO TEXT
========================================================== */

.service-card-footer {
    position: relative;

    z-index: 1;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    margin-top: 22px;

    color:
        rgba(
            255,
            255,
            255,
            .60
        );

    font-family:
        "Poppins",
        sans-serif;

    font-size: 9px;

    font-weight: 600;

    letter-spacing: .3px;
}


.service-card-footer i {
    color: #82B295;

    font-size: 8px;
}


/* ==========================================================
   ANIMATIONS
========================================================== */

@keyframes zfiIconPop {

    0% {
        opacity: 0;

        transform:
            scale(.45)
            rotate(-14deg);
    }

    65% {
        opacity: 1;

        transform:
            scale(1.12)
            rotate(4deg);
    }

    100% {
        opacity: 1;

        transform:
            scale(1)
            rotate(0);
    }

}


@keyframes zfiUnderlineReveal {

    0% {
        transform:
            scaleX(0);
    }

    100% {
        transform:
            scaleX(1);
    }

}


@keyframes zfiPulseIcon {

    0%,
    100% {
        opacity: .7;

        transform:
            scale(1);
    }

    50% {
        opacity: 1;

        transform:
            scale(1.18);
    }

}


/* ==========================================================
   TABLET
========================================================== */

@media (max-width: 991px) {

    .main-banner {
        height: 70vh;
        min-height: 590px;
        max-height: 650px;
    }


    .main-banner .caption {
        top: 45%;
    }


    .main-banner .caption h1 {
        max-width: 740px;

        font-size:
            clamp(
                37px,
                6vw,
                52px
            );
    }


    .hero-description {
        max-width: 650px;
    }


    .hero-accent-line {
        display: none;
    }


    .services {
        margin-top: -90px;

        padding-bottom: 60px;
    }


    .services-card-grid {
        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );
    }


    .service-card {
        min-height: 405px;

        padding:
            34px 26px;
    }


    .service-card:last-child {
        grid-column:
            1 / -1;

        width:
            calc(
                50% - 12px
            );

        justify-self:
            center;
    }

}


/* ==========================================================
   MOBILE
========================================================== */

@media (max-width: 767px) {

    .main-banner {
        height: auto;

        min-height: 650px;

        max-height: none;
    }


    .main-banner .container,
    .services .container {
        width:
            calc(
                100% - 28px
            );
    }


    .main-banner .caption {
        top: 44%;

        right: 14px;
        left: 14px;

        width: auto;
    }


    .hero-eyebrow {
        margin-bottom: 15px;

        padding:
            7px 12px;

        font-size: 9px;

        letter-spacing: 1.1px;
    }


    .main-banner .caption h1 {
        margin-bottom: 17px;

        font-size:
            clamp(
                30px,
                9vw,
                40px
            );

        letter-spacing: -.8px;

        line-height: 1.17;
    }


    .hero-description {
        max-width: 570px;

        font-size: 12.5px;

        line-height: 1.72;
    }


    .hero-actions {
        margin-top: 22px;
    }


    .hero-primary-button,
    .hero-secondary-button {
        min-height: 44px;

        padding:
            10px 18px;

        font-size: 9px;
    }


    .hero-features {
        margin-top: 19px;

        gap:
            9px 15px;
    }


    .hero-feature {
        font-size: 9px;
    }


    /* SERVICES */

    .services {
        margin-top: -55px;

        padding-bottom: 45px;
    }


    .services-card-grid {
        grid-template-columns:
            1fr;

        gap: 20px;
    }


    .service-card,
    .service-card:last-child {
        grid-column: auto;

        width: 100%;

        min-height: auto;

        padding:
            33px 23px;

        border-radius: 18px;
    }


    .service-card .icon {
        width: 82px;
        height: 82px;

        margin-bottom: 18px;
    }


    .service-card .icon i {
        font-size: 43px;
    }


    .service-card
    .down-content h4 {
        font-size: 20px;
    }


    .service-card
    .down-content p {
        font-size: 13px;

        line-height: 1.75;
    }

}


/* ==========================================================
   SMALL MOBILE
========================================================== */

@media (max-width: 480px) {

    .main-banner {
        min-height: 680px;
    }


    .main-banner .caption {
        top: 44%;
    }


    .main-banner .caption h1 {
        font-size: 31px;
    }


    .hero-actions {
        align-items: flex-start;
    }


    .hero-primary-button,
    .hero-secondary-button {
        width: 100%;
    }


    .hero-features {
        display: grid;

        grid-template-columns:
            1fr;

        gap: 8px;
    }


    .services {
        margin-top: -42px;

        padding-bottom: 40px;
    }


    .service-card {
        padding:
            30px 20px;
    }


    .service-card .icon i {
        font-size: 41px;
    }

}


/* ==========================================================
   REDUCED MOTION
========================================================== */

@media (prefers-reduced-motion: reduce) {

    [data-aos] {
        opacity: 1 !important;

        transform: none !important;

        transition: none !important;
    }


    .hero-eyebrow i,
    .main-banner .caption h1
    .hero-heading-highlight::after,
    .service-card,
    .service-card .icon,
    .service-card .icon i,
    .service-card::before,
    .service-card::after {
        animation: none !important;

        transition: none !important;
    }


    .main-banner .caption h1
    .hero-heading-highlight::after {
        transform:
            scaleX(1);
    }

}

</style>



<!-- =========================================================
     MAIN BANNER AREA START
========================================================= -->

<section
    class="section main-banner mb-5"
    id="top"
    data-section="section1"
>

    <!-- =====================================================
         BACKGROUND VIDEO
    ====================================================== -->

    <video
        autoplay
        muted
        loop
        playsinline
        id="bg-video"
    >

        <source
            src="{{ asset('templates/assets/images/course-video.mp4') }}"
            type="video/mp4"
        >

        Your browser does not support the video.

    </video>


    <!-- =====================================================
         VIDEO OVERLAY
    ====================================================== -->

    <div class="video-overlay header-text">

        <div class="container">

            <div class="row">

                <div class="col-lg-12">

                    <!-- =========================================
                         HERO CONTENT
                    ========================================== -->

                    <div class="caption">

                        <span class="hero-accent-line"></span>


                        <!-- =====================================
                             EYEBROW LABEL
                        ====================================== -->

                        <div
                            class="hero-eyebrow"
                            data-aos="fade-down"
                            data-aos-duration="650"
                            data-aos-once="true"
                        >

                            <i
                                class="fa fa-globe"
                                aria-hidden="true"
                            ></i>

                            Zakat Foundation Institute

                        </div>


                        <!-- =====================================
                             MAIN HEADING
                        ====================================== -->

                        <h1
                            data-aos="fade-right"
                            data-aos-duration="850"
                            data-aos-delay="100"
                            data-aos-once="true"
                        >

                            <span class="hero-heading-light">
                                Educating Leaders.
                            </span>

                            <span class="hero-heading-highlight">
                                Advancing Humanitarian Impact.
                            </span>

                        </h1>


                        <!-- =====================================
                             DESCRIPTION
                        ====================================== -->

                        <p
                            class="hero-description"
                            data-aos="fade-right"
                            data-aos-duration="850"
                            data-aos-delay="220"
                            data-aos-once="true"
                        >

                            Building the next generation of
                            <strong>
                                knowledgeable, ethical, and
                                compassionate humanitarian leaders
                            </strong>
                            through specialized education,
                            professional development, research,
                            and meaningful global collaboration.

                        </p>


                        <!-- =====================================
                             ACTION BUTTONS
                        ====================================== -->

                        <div
                            class="hero-actions"
                            data-aos="fade-up"
                            data-aos-duration="800"
                            data-aos-delay="340"
                            data-aos-once="true"
                        >

                            <a
                                href="#"
                                class="hero-primary-button"
                            >

                                Explore Our Programs

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true"
                                ></i>

                            </a>


                            <a
                                href="{{ route('who.we.are') }}"
                                class="hero-secondary-button"
                            >

                                <i
                                    class="fa fa-university"
                                    aria-hidden="true"
                                ></i>

                                Discover ZFI

                            </a>

                        </div>


                       

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     MAIN BANNER AREA END
========================================================= -->



<!-- =========================================================
     MISSION / VISION / MOTIVATION START
========================================================= -->

<section
    class="services"
    aria-label="Mission, vision and motivation"
>

    <div class="container">

        <div class="services-card-grid">


            <!-- =================================================
                 OUR MISSION
            ================================================== -->

            <article
                class="service-card"
                data-aos="zoom-in-up"
                data-aos-duration="850"
                data-aos-delay="0"
                data-aos-offset="80"
                data-aos-once="true"
            >

                <span class="service-card-number">
                    01
                </span>


                <div class="icon">

                    <i
                        class="fa fa-bullseye"
                        aria-hidden="true"
                    ></i>

                </div>


                <div class="down-content">

                    <span class="service-card-label">
                        Our Purpose
                    </span>


                    <h4>
                        Our Mission
                    </h4>


                    <p>

                        To deliver a solution-oriented educational
                        experience that equips humanitarian and
                        philanthropic professionals with specialized
                        knowledge, practical skills, and ethical
                        leadership capabilities needed to create
                        meaningful and sustainable social impact.

                    </p>

                </div>


                <div class="service-card-footer">

                    <i
                        class="fa fa-circle"
                        aria-hidden="true"
                    ></i>

                    Knowledge • Skills • Impact

                </div>

            </article>



            <!-- =================================================
                 OUR VISION
            ================================================== -->

            <article
                class="service-card"
                data-aos="zoom-in-up"
                data-aos-duration="850"
                data-aos-delay="150"
                data-aos-offset="80"
                data-aos-once="true"
            >

                <span class="service-card-number">
                    02
                </span>


                <div class="icon">

                    <i
                        class="fa fa-eye"
                        aria-hidden="true"
                    ></i>

                </div>


                <div class="down-content">

                    <span class="service-card-label">
                        Our Future
                    </span>


                    <h4>
                        Our Vision
                    </h4>


                    <p>

                        To cultivate a diverse and
                        multi-generational community of leaders who
                        design sustainable, innovative, and socially
                        responsive initiatives while advancing a
                        global culture of compassion, dignity,
                        collaboration, and mutual respect.

                    </p>

                </div>


                <div class="service-card-footer">

                    <i
                        class="fa fa-circle"
                        aria-hidden="true"
                    ></i>

                    Leadership • Collaboration • Change

                </div>

            </article>



            <!-- =================================================
                 OUR MOTIVATION
            ================================================== -->

            <article
                class="service-card"
                data-aos="zoom-in-up"
                data-aos-duration="850"
                data-aos-delay="300"
                data-aos-offset="80"
                data-aos-once="true"
            >

                <span class="service-card-number">
                    03
                </span>


                <div class="icon">

                    <i
                        class="fa fa-heart"
                        aria-hidden="true"
                    ></i>

                </div>


                <div class="down-content">

                    <span class="service-card-label">
                        What Drives Us
                    </span>


                    <h4>
                        Our Motivation
                    </h4>


                    <p>

                        We believe preventable poverty, hunger, and
                        displacement should never define a person's
                        future. By connecting knowledge with action,
                        we prepare professionals to use available
                        resources responsibly and respond to complex
                        humanitarian challenges with competence and
                        compassion.

                    </p>

                </div>


                <div class="service-card-footer">

                    <i
                        class="fa fa-circle"
                        aria-hidden="true"
                    ></i>

                    Compassion • Responsibility • Humanity

                </div>

            </article>


        </div>

    </div>

</section>

<!-- =========================================================
     MISSION / VISION / MOTIVATION END
========================================================= -->



<!-- =========================================================
     AOS JAVASCRIPT
========================================================= -->

<script
    src="https://unpkg.com/aos@2.3.1/dist/aos.js"
></script>


<script>

(function () {

    "use strict";


    /* =========================================================
       INITIALIZE AOS
    ========================================================= */

    function initializeZfiAnimations() {

        if (typeof AOS === "undefined") {
            return;
        }


        AOS.init({

            once: true,

            duration: 850,

            easing: "ease-out-cubic",

            offset: 80,

            delay: 0,

            anchorPlacement: "top-bottom",

            disable: function () {

                return window
                    .matchMedia(
                        "(prefers-reduced-motion: reduce)"
                    )
                    .matches;

            }

        });


        setTimeout(
            function () {

                AOS.refresh();

            },
            300
        );

    }


    /* =========================================================
       DOCUMENT READY
    ========================================================= */

    if (
        document.readyState ===
        "loading"
    ) {

        document.addEventListener(
            "DOMContentLoaded",
            initializeZfiAnimations
        );

    } else {

        initializeZfiAnimations();

    }


    /* =========================================================
       ELEMENTOR SUPPORT
    ========================================================= */

    if (
        typeof jQuery !== "undefined"
    ) {

        jQuery(window).on(
            "elementor/frontend/init",
            function () {

                setTimeout(
                    initializeZfiAnimations,
                    400
                );

            }
        );

    }

})();

</script>