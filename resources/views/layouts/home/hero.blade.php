<!-- =========================================================
     AOS ANIMATION LIBRARY CSS
========================================================= -->

<link
    rel="stylesheet"
    href="https://unpkg.com/aos@2.3.1/dist/aos.css"
>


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
   HERO / MAIN BANNER
========================================================== */

.main-banner {
    position: relative;

    width: 100%;

    /*
    |--------------------------------------------------------------------------
    | Reduced Hero Height
    |--------------------------------------------------------------------------
    |
    | Previously:
    | height: 100vh;
    | min-height: 650px;
    |
    */

    height: 72vh;
    min-height: 540px;
    max-height: 660px;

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
            rgba(18, 31, 39, .91) 0%,
            rgba(31, 39, 43, .78) 48%,
            rgba(31, 39, 43, .52) 100%
        );
}


/* subtle bottom depth */

.video-overlay::after {
    position: absolute;

    right: 0;
    bottom: 0;
    left: 0;

    height: 170px;

    background:
        linear-gradient(
            to top,
            rgba(14, 25, 31, .35),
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
    width:
        min(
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

    top: 46%;

    width: 100%;
    max-width: 820px;

    transform:
        translateY(-50%);
}


/* ==========================================================
   SMALL LABEL
========================================================== */

.main-banner .caption h6 {
    display: inline-flex;

    align-items: center;

    gap: 10px;

    margin: 0 0 16px;

    color: #82B295;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 13px;

    font-weight: 700;

    letter-spacing: 1.5px;

    text-transform: uppercase;
}


/* little line before label */

.main-banner .caption h6::before {
    display: inline-block;

    width: 32px;
    height: 2px;

    background: #82B295;

    content: "";
}


/* ==========================================================
   MAIN HEADING
========================================================== */

.main-banner .caption h2 {
    max-width: 820px;

    margin:
        0 0 20px;

    color: #ffffff;

    font-family:
        "Poppins",
        sans-serif;

    font-size:
        clamp(
            38px,
            4.2vw,
            59px
        );

    font-weight: 800;

    letter-spacing: -.5px;

    line-height: 1.12;

    text-transform: none;
}


/* highlighted text */

.main-banner .caption h2 em {
    color: #82B295;

    font-style: normal;

    font-weight: 800;
}


/* ==========================================================
   HERO DESCRIPTION
========================================================== */

.main-banner .caption p {
    max-width: 680px;

    margin: 0;

    color:
        rgba(
            255,
            255,
            255,
            .88
        );

    font-family:
        "Poppins",
        sans-serif;

    font-size: 14px;

    font-weight: 400;

    line-height: 1.8;
}


/* ==========================================================
   HERO BUTTONS
========================================================== */

.main-banner .hero-actions {
    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 12px;

    margin-top: 27px;
}


/* PRIMARY BUTTON */

.main-banner .caption .main-button-red {
    margin: 0;
}


.main-banner .caption .main-button-red a {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    min-height: 48px;

    padding:
        12px 23px;

    border-radius: 30px;

    background: #0C4A79;

    color: #ffffff;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .4px;

    text-decoration: none;

    text-transform: uppercase;

    box-shadow:
        0 12px 28px
        rgba(0, 0, 0, .20);

    transition:
        transform .3s ease,
        background-color .3s ease,
        box-shadow .3s ease;
}


.main-banner .caption
.main-button-red a:hover {
    background: #82B295;

    color: #ffffff;

    transform:
        translateY(-3px);

    box-shadow:
        0 16px 34px
        rgba(0, 0, 0, .28);
}


.main-banner .caption
.main-button-red a i {
    font-size: 10px;

    transition:
        transform .3s ease;
}


.main-banner .caption
.main-button-red a:hover i {
    transform:
        translateX(3px);
}


/* ==========================================================
   SECONDARY BUTTON
========================================================== */

.hero-secondary-button {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    min-height: 48px;

    padding:
        11px 22px;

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

    letter-spacing: .4px;

    text-decoration: none !important;

    text-transform: uppercase;

    backdrop-filter:
        blur(5px);

    -webkit-backdrop-filter:
        blur(5px);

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
            .65
        );

    transform:
        translateY(-3px);
}


/* ==========================================================
   HERO SMALL FEATURES
========================================================== */

.hero-features {
    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 10px 24px;

    margin-top: 25px;
}


.hero-feature {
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

    font-size: 10px;

    font-weight: 600;
}


.hero-feature i {
    color: #82B295;

    font-size: 10px;
}


/* ==========================================================
   MISSION / VISION / MOTIVATION
========================================================== */

.services {
    position: relative;

    z-index: 20;

    width: 100%;

    /*
    |--------------------------------------------------------------------------
    | Maintains same overlapping card effect
    |--------------------------------------------------------------------------
    */

    margin-top: -105px;

    padding:
        0 0 70px;
}


.services .container {
    position: relative;

    z-index: 21;
}


/* ==========================================================
   SERVICE CARD GRID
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

    min-height: 390px;

    overflow: hidden;

    padding:
        35px 30px;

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
        0 12px 30px
        rgba(
            0,
            0,
            0,
            .15
        );

    text-align: center;

    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}


/* ==========================================================
   CARD DECORATIVE CIRCLE
========================================================== */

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


/* ==========================================================
   BOTTOM ACCENT
========================================================== */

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
            .55
        );

    box-shadow:
        0 22px 45px
        rgba(
            0,
            0,
            0,
            .24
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
        scale(1.18);
}


.service-card:hover::after {
    transform:
        scaleX(1);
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
            .13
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


.service-card:nth-child(2)
.aos-animate .icon {
    animation-delay: .15s;
}


.service-card:nth-child(3)
.aos-animate .icon {
    animation-delay: .30s;
}


.service-card .icon i {
    color: #82B295;

    font-size: 52px;

    line-height: 1;

    transition:
        color .35s ease,
        transform .35s ease;
}


.service-card:hover .icon i {
    color: #a3d1b5;

    transform:
        scale(1.1)
        rotate(-5deg);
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


.service-card .down-content h4 {
    margin:
        0 0 15px;

    color: #ffffff;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 22px;

    font-weight: 700;

    line-height: 1.4;
}


.service-card .down-content p {
    margin: 0;

    color:
        rgba(
            255,
            255,
            255,
            .94
        );

    font-family:
        "Poppins",
        sans-serif;

    font-size: 14px;

    line-height: 1.8;
}


/* ==========================================================
   ICON ANIMATION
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


/* ==========================================================
   TABLET
========================================================== */

@media (max-width: 991px) {

    .main-banner {
        height: 68vh;
        min-height: 570px;
        max-height: 620px;
    }


    .main-banner .caption {
        top: 45%;
    }


    .main-banner .caption h2 {
        max-width: 720px;

        font-size:
            clamp(
                37px,
                6vw,
                52px
            );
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
        min-height: 390px;

        padding:
            30px 25px;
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


    .service-card
    .down-content h4 {
        font-size: 20px;
    }

}


/* ==========================================================
   MOBILE
========================================================== */

@media (max-width: 767px) {

    .main-banner {
        height: auto;

        min-height: 560px;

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
        top: 46%;

        right: 14px;
        left: 14px;

        width: auto;
    }


    .main-banner .caption h6 {
        margin-bottom: 13px;

        font-size: 10px;

        letter-spacing: 1px;
    }


    .main-banner .caption h6::before {
        width: 22px;
    }


    .main-banner .caption h2 {
        margin-bottom: 16px;

        font-size:
            clamp(
                30px,
                9vw,
                40px
            );

        line-height: 1.15;
    }


    .main-banner .caption p {
        max-width: 570px;

        font-size: 12.5px;

        line-height: 1.7;
    }


    .main-banner .hero-actions {
        margin-top: 21px;
    }


    .main-banner .caption
    .main-button-red a,
    .hero-secondary-button {
        min-height: 44px;

        padding:
            10px 18px;

        font-size: 9px;
    }


    .hero-features {
        margin-top: 19px;

        gap:
            8px 15px;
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
            30px 22px;

        border-radius: 18px;
    }


    .service-card .icon {
        width: 82px;
        height: 82px;

        margin-bottom: 18px;
    }


    .service-card .icon i {
        font-size: 46px;
    }


    .service-card
    .down-content h4 {
        font-size: 20px;
    }


    .service-card
    .down-content p {
        font-size: 13px;

        line-height: 1.7;
    }

}


/* ==========================================================
   SMALL MOBILE
========================================================== */

@media (max-width: 480px) {

    .main-banner {
        min-height: 590px;
    }


    .main-banner .caption {
        top: 45%;
    }


    .main-banner .caption h2 {
        font-size: 31px;
    }


    .hero-actions {
        display: flex;

        align-items: flex-start;
    }


    .hero-features {
        display: grid;

        grid-template-columns:
            1fr;
    }


    .services {
        margin-top: -40px;

        padding-bottom: 40px;
    }


    .service-card {
        padding:
            27px 18px;
    }


    .service-card .icon i {
        font-size: 43px;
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


    .service-card,
    .service-card .icon,
    .service-card .icon i,
    .service-card::before,
    .service-card::after {
        animation: none !important;

        transition: none !important;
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
            src="templates/assets/images/course-video.mp4"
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

                    <div
                        class="caption"
                        data-aos="fade-right"
                        data-aos-duration="900"
                        data-aos-once="true"
                    >


                        <h6>
                            Zakat Foundation Institute
                        </h6>


                        <h2>

                            Empowering the Future of

                            <em>
                                Humanitarian Leadership
                            </em>

                        </h2>


                    
                        <!-- =====================================
                             HERO FEATURES
                        ====================================== -->

                        <div class="hero-features">


                            <span class="hero-feature">

                                <i
                                    class="fa fa-check-circle"
                                    aria-hidden="true"
                                ></i>

                                Specialized Education

                            </span>


                            <span class="hero-feature">

                                <i
                                    class="fa fa-check-circle"
                                    aria-hidden="true"
                                ></i>

                                Leadership Development

                            </span>


                            <span class="hero-feature">

                                <i
                                    class="fa fa-check-circle"
                                    aria-hidden="true"
                                ></i>

                                Global Social Impact

                            </span>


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
                 MISSION
            ================================================== -->

            <article
                class="service-card"
                data-aos="zoom-in-up"
                data-aos-duration="850"
                data-aos-delay="0"
                data-aos-offset="80"
                data-aos-once="true"
            >

                <div class="icon">

                    <i
                        class="fa fa-bullseye"
                        aria-hidden="true"
                    ></i>

                </div>


                <div class="down-content">

                    <h4>
                        Our Mission
                    </h4>


                    <p>

                        Our mission is to offer a
                        solution-oriented educational experience
                        that accelerates and empowers the social
                        good sector through specialized knowledge
                        and professional skills, serving the goals
                        of global humanitarianism and philanthropy.

                    </p>

                </div>

            </article>



            <!-- =================================================
                 VISION
            ================================================== -->

            <article
                class="service-card"
                data-aos="zoom-in-up"
                data-aos-duration="850"
                data-aos-delay="150"
                data-aos-offset="80"
                data-aos-once="true"
            >

                <div class="icon">

                    <i
                        class="fa fa-eye"
                        aria-hidden="true"
                    ></i>

                </div>


                <div class="down-content">

                    <h4>
                        Our Vision
                    </h4>


                    <p>

                        We envision building a diverse,
                        multi-generational alumni body that develops
                        sustainable, evolving, and socially responsive
                        projects. These projects will foster inclusive
                        cultures of compassion and mutual respect and
                        help change the world for the better.

                    </p>

                </div>

            </article>



            <!-- =================================================
                 MOTIVATION
            ================================================== -->

            <article
                class="service-card"
                data-aos="zoom-in-up"
                data-aos-duration="850"
                data-aos-delay="300"
                data-aos-offset="80"
                data-aos-once="true"
            >

                <div class="icon">

                    <i
                        class="fa fa-heart"
                        aria-hidden="true"
                    ></i>

                </div>


                <div class="down-content">

                    <h4>
                        Our Motivation
                    </h4>


                    <p>

                        No human being should be subjected to
                        preventable poverty, hunger, or displacement
                        when the world possesses the knowledge,
                        tools, resources, and ability required to
                        respond effectively to humanitarian
                        challenges.

                    </p>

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


    function initializeZfiAnimations() {

        if (
            typeof AOS === "undefined"
        ) {
            return;
        }


        AOS.init({

            once: true,

            duration: 850,

            easing: "ease-out-cubic",

            offset: 80,

            delay: 0,

            anchorPlacement:
                "top-bottom",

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


    /*
    |--------------------------------------------------------------------------
    | Elementor Support
    |--------------------------------------------------------------------------
    */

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