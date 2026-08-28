<!-- AOS animation library CSS -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

<style>
    /* Keep sizing consistent inside WordPress themes */
    .main-banner,
    .main-banner *,
    .services,
    .services * {
        box-sizing: border-box;
    }

    .main-banner {
        position: relative;
        height: 100vh;
        min-height: 650px;
        overflow: hidden;
        margin-bottom: -7px;
    }

    #bg-video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #bg-video::-webkit-media-controls {
        display: none !important;
    }

    .video-overlay {
        position: absolute;
        inset: 0;
        width: 100%;
        background: linear-gradient(90deg, rgba(18, 31, 39, .88) 0%, rgba(31, 39, 43, .72) 55%, rgba(31, 39, 43, .48) 100%);
    }

    .main-banner .container,
    .services .container {
        width: min(1170px, calc(100% - 40px));
        margin: 0 auto;
    }

    .main-banner .container,
    .main-banner .row,
    .main-banner .col-lg-12 {
        height: 100%;
    }

    .main-banner .caption {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
    }

    .main-banner .caption h6 {
        margin: 0;
        color: #fff;
        font-family: "Poppins", sans-serif;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .main-banner .caption h2 {
        max-width: 780px;
        margin: 20px 0;
        color: #fff;
        font-family: "Poppins", sans-serif;
        font-size: clamp(36px, 4.3vw, 62px);
        font-weight: 800;
        letter-spacing: 1px;
        line-height: 1.14;
        text-transform: uppercase;
    }

    .main-banner .caption h2 em {
        color: #82b295;
        font-style: normal;
        font-weight: 900;
    }

    .main-banner .caption p {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .94);
        font-family: "Poppins", sans-serif;
        font-size: 14px;
        line-height: 1.8;
    }

    .main-banner .caption .main-button-red {
        margin-top: 30px;
    }

    .main-banner .caption .main-button-red a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        padding: 12px 25px;
        border-radius: 30px;
        background: #055296;
        color: #fff;
        font-family: "Poppins", sans-serif;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        text-transform: uppercase;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .22);
        transition: transform .3s ease, background-color .3s ease, box-shadow .3s ease;
    }

    .main-banner .caption .main-button-red a:hover {
        background: #82b295;
        transform: translateY(-3px);
        box-shadow: 0 16px 34px rgba(0, 0, 0, .28);
    }

    /* Mission, Vision and Motivation cards */
    .services {
        position: relative;
        z-index: 20;
        width: 100%;
        margin-top: -135px;
        padding: 0 0 70px;
    }

    .services .container {
        position: relative;
        z-index: 21;
    }

    .services-card-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        align-items: stretch;
    }

    .service-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 390px;
        overflow: hidden;
        padding: 35px 30px;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 20px;
        background: linear-gradient(145deg, #0661aa 0%, #055296 52%, #033f78 100%);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .15);
        text-align: center;
        transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
    }

    .service-card::before {
        position: absolute;
        top: -80px;
        right: -80px;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: rgba(130, 178, 149, .13);
        content: "";
        transition: transform .45s ease, background-color .45s ease;
    }

    .service-card::after {
        position: absolute;
        right: 28px;
        bottom: 0;
        left: 28px;
        height: 4px;
        border-radius: 4px 4px 0 0;
        background: #82b295;
        content: "";
        transform: scaleX(.25);
        transform-origin: center;
        transition: transform .35s ease;
    }

    /* Hover starts only after AOS finishes, preventing transform conflict */
    .service-card.aos-animate:hover {
        border-color: rgba(130, 178, 149, .55);
        box-shadow: 0 22px 45px rgba(0, 0, 0, .24);
        transform: translateY(-10px) !important;
    }

    .service-card:hover::before {
        background: rgba(130, 178, 149, .2);
        transform: scale(1.18);
    }

    .service-card:hover::after {
        transform: scaleX(1);
    }

    .service-card .icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 92px;
        height: 92px;
        margin: 0 auto 22px;
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        box-shadow: inset 0 0 0 8px rgba(255, 255, 255, .025);
    }

    .service-card.aos-animate .icon {
        animation: zfiIconPop .8s cubic-bezier(.2, .8, .2, 1) both;
    }

    .service-card:nth-child(2).aos-animate .icon {
        animation-delay: .15s;
    }

    .service-card:nth-child(3).aos-animate .icon {
        animation-delay: .3s;
    }

    .service-card .icon i {
        color: #82b295;
        font-size: 52px;
        line-height: 1;
        transition: color .35s ease, transform .35s ease;
    }

    .service-card:hover .icon i {
        color: #a3d1b5;
        transform: scale(1.1) rotate(-5deg);
    }

    .service-card .down-content {
        position: relative;
        z-index: 1;
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
    }

    .service-card .down-content h4 {
        margin: 0 0 15px;
        color: #fff;
        font-family: "Poppins", sans-serif;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.4;
    }

    .service-card .down-content p {
        margin: 0;
        color: rgba(255, 255, 255, .94);
        font-family: "Poppins", sans-serif;
        font-size: 14px;
        line-height: 1.8;
    }

    @keyframes zfiIconPop {
        0% {
            opacity: 0;
            transform: scale(.45) rotate(-14deg);
        }

        65% {
            opacity: 1;
            transform: scale(1.12) rotate(4deg);
        }

        100% {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @media (max-width: 991px) {
        .main-banner {
            min-height: 680px;
        }

        .services {
            margin-top: -100px;
            padding-bottom: 60px;
        }

        .services-card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .service-card {
            min-height: 390px;
            padding: 30px 25px;
        }

        .service-card:last-child {
            grid-column: 1 / -1;
            width: calc(50% - 12px);
            justify-self: center;
        }

        .service-card .down-content h4 {
            font-size: 20px;
        }
    }

    @media (max-width: 767px) {
        .main-banner {
            height: 85vh;
            min-height: 620px;
        }

        .main-banner .container,
        .services .container {
            width: calc(100% - 28px);
        }

        .main-banner .caption {
            right: 14px;
            left: 14px;
        }

        .main-banner .caption h6 {
            font-size: 13px;
            font-weight: 500;
        }

        .main-banner .caption h2 {
            font-size: clamp(30px, 9vw, 40px);
        }

        .main-banner .caption p {
            font-size: 13px;
            line-height: 1.7;
        }

        .services {
            margin-top: -55px;
            padding-bottom: 45px;
        }

        .services-card-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .service-card,
        .service-card:last-child {
            grid-column: auto;
            width: 100%;
            min-height: auto;
            padding: 30px 22px;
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

        .service-card .down-content h4 {
            font-size: 20px;
        }

        .service-card .down-content p {
            font-size: 13px;
            line-height: 1.7;
        }
    }

    @media (max-width: 480px) {
        .services {
            margin-top: -40px;
            padding-bottom: 40px;
        }

        .service-card {
            padding: 27px 18px;
        }

        .service-card .icon i {
            font-size: 43px;
        }
    }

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

<!-- Main Banner Area Start -->
<section class="section main-banner mb-5" id="top" data-section="section1">
    <video autoplay muted loop playsinline id="bg-video">
        <source src="templates/assets/images/course-video.mp4" type="video/mp4">
        Your browser does not support the video.
    </video>

    <div class="video-overlay header-text">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="caption">
                        <h6>Zakat Foundation Institute</h6>
                        <h2>Empowering the Future of Humanitarian Leadership</h2>
                        <p>Gain specialized knowledge, practical skills, and professional training to create meaningful
                            impact in the humanitarian and social-good sectors. Join a global learning community
                            committed to integrity, inclusion, and positive change.</p>
                        <div class="main-button-red"><a href="apply.html">Apply Now</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Main Banner Area End -->

<!-- Mission / Vision / Motivation Start -->
<section class="services" aria-label="Mission, vision and motivation">
    <div class="container">
        <div class="services-card-grid">

            <article class="service-card" data-aos="zoom-in-up" data-aos-duration="850" data-aos-delay="0"
                data-aos-offset="80" data-aos-once="true">
                <div class="icon"><i class="fa fa-bullseye" aria-hidden="true"></i></div>
                <div class="down-content">
                    <h4>Our Mission</h4>
                    <p>Our mission is to offer a solution-oriented educational experience that accelerates and empowers
                        the social good sector through specialized knowledge and professional skills, serving the goals
                        of global humanitarianism and philanthropy.</p>
                </div>
            </article>

            <article class="service-card" data-aos="zoom-in-up" data-aos-duration="850" data-aos-delay="150"
                data-aos-offset="80" data-aos-once="true">
                <div class="icon"><i class="fa fa-eye" aria-hidden="true"></i></div>
                <div class="down-content">
                    <h4>Our Vision</h4>
                    <p>We envision building a diverse, multi-generational alumni body that develops sustainable,
                        evolving, and socially responsive projects. These projects will foster inclusive cultures of
                        compassion and mutual respect and help change the world for the better.</p>
                </div>
            </article>

            <article class="service-card" data-aos="zoom-in-up" data-aos-duration="850" data-aos-delay="300"
                data-aos-offset="80" data-aos-once="true">
                <div class="icon"><i class="fa fa-heart" aria-hidden="true"></i></div>
                <div class="down-content">
                    <h4>Our Motivation</h4>
                    <p>No human being should be subjected to preventable poverty, hunger, or displacement when the world
                        possesses the knowledge, tools, resources, and ability required to respond effectively to
                        humanitarian challenges.</p>
                </div>
            </article>

        </div>
    </div>
</section>
<!-- Mission / Vision / Motivation End -->

<!-- AOS animation library JavaScript -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    (function() {
        "use strict";

        function initializeZfiAnimations() {
            if (typeof AOS === "undefined") return;

            AOS.init({
                once: true,
                duration: 850,
                easing: "ease-out-cubic",
                offset: 80,
                delay: 0,
                anchorPlacement: "top-bottom",
                disable: function() {
                    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
                }
            });

            setTimeout(function() {
                AOS.refresh();
            }, 300);
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", initializeZfiAnimations);
        } else {
            initializeZfiAnimations();
        }

        if (typeof jQuery !== "undefined") {
            jQuery(window).on("elementor/frontend/init", function() {
                setTimeout(initializeZfiAnimations, 400);
            });
        }
    })();
</script>
