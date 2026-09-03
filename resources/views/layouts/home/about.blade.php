<!-- ***** Mission, Vision, Motivation & Academic Pathways Section Start ***** -->

<style>

/* =========================================================
   SECTION
========================================================= */

.services {
    padding: 60px 0;
    background: #ffffff;
}

.services .container {
    position: relative;
}


/* =========================================================
   BOOTSTRAP MT-5 CARD ALIGNMENT
========================================================= */

/*
|----------------------------------------------------------
| Both main card areas receive Bootstrap mt-5.
| This keeps the left and right sides aligned.
|----------------------------------------------------------
*/

.services-left.mt-5,
.academic-pathways.mt-5 {
    margin-top: 3rem !important;
}


/* =========================================================
   LEFT SIDE — MISSION / VISION / MOTIVATION
========================================================= */

.services-left {
    height: calc(100% - 3rem);
}


.services .owl-service-item {
    height: 100%;
}


/* Equal carousel card height */

.services .owl-stage {
    display: flex;
    align-items: stretch;
}


.services .owl-item {
    display: flex;
    height: auto;
}


/* =========================================================
   MISSION / VISION / MOTIVATION CARD
========================================================= */

.services .owl-service-item .item {

    position: relative;

    display: flex;
    flex-direction: column;

    width: 100%;

    min-height: 380px;

    margin: 0 7px;

    padding: 30px 25px;

    overflow: hidden;

    border:
        1px solid
        rgba(255, 255, 255, .10);

    border-radius: 18px;

    background:
        linear-gradient(
            145deg,
            #055296 0%,
            #0862a8 100%
        );

    box-shadow:
        0 12px 30px
        rgba(5, 82, 150, .12);

    text-align: center;

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        border-color .3s ease;
}


/* Decorative background */

.services .owl-service-item .item::before {

    position: absolute;

    top: -80px;
    right: -80px;

    width: 180px;
    height: 180px;

    border-radius: 50%;

    background:
        rgba(130, 178, 149, .12);

    content: "";

    pointer-events: none;

    transition:
        transform .4s ease,
        background .4s ease;
}


/* Bottom accent */

.services .owl-service-item .item::after {

    position: absolute;

    right: 30px;
    bottom: 0;
    left: 30px;

    height: 3px;

    border-radius:
        4px 4px 0 0;

    background: #82B295;

    content: "";

    transform:
        scaleX(.28);

    transition:
        transform .35s ease;
}


.services .owl-service-item .item:hover {

    transform:
        translateY(-6px);

    border-color:
        rgba(130, 178, 149, .30);

    box-shadow:
        0 20px 42px
        rgba(5, 82, 150, .18);
}


.services .owl-service-item .item:hover::before {

    transform:
        scale(1.15);

    background:
        rgba(130, 178, 149, .18);
}


.services .owl-service-item .item:hover::after {

    transform:
        scaleX(1);
}


/* =========================================================
   CARD ICON
========================================================= */

.services
.owl-service-item
.item
.icon {

    position: relative;
    z-index: 2;

    display: flex;

    align-items: center;
    justify-content: center;

    min-height: 75px;

    margin-bottom: 15px;
}


.services
.owl-service-item
.item
.icon img {

    display: block;

    width: 62px;
    height: 62px;

    object-fit: contain;

    transition:
        transform .3s ease;
}


.services
.owl-service-item
.item:hover
.icon img {

    transform:
        scale(1.07);
}


/* =========================================================
   CARD CONTENT
========================================================= */

.services
.owl-service-item
.item
.down-content {

    position: relative;
    z-index: 2;

    display: flex;

    flex: 1;

    flex-direction: column;

    align-items: center;
}


.services
.owl-service-item
.item
.down-content h4 {

    min-height: 32px;

    margin:
        0 0 13px;

    color: #ffffff;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 21px;

    font-weight: 700;

    line-height: 1.35;
}


.services
.owl-service-item
.item
.down-content p {

    margin: 0;

    color:
        rgba(255, 255, 255, .92);

    font-family:
        "Poppins",
        sans-serif;

    font-size: 13px;

    line-height: 1.75;
}


/* =========================================================
   RIGHT SIDE — ACADEMIC PATHWAYS
========================================================= */

.academic-pathways {

    position: relative;

    height: calc(100% - 3rem);

    padding:
        28px 28px 25px;

    overflow: hidden;

    border:
        1px solid
        rgba(5, 82, 150, .09);

    border-radius: 18px;

    background:
        linear-gradient(
            145deg,
            #f7fbfd 0%,
            #eef6f2 100%
        );

    box-shadow:
        0 12px 32px
        rgba(22, 50, 79, .08);

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        border-color .3s ease;
}


.academic-pathways:hover {

    transform:
        translateY(-4px);

    border-color:
        rgba(130, 178, 149, .35);

    box-shadow:
        0 20px 42px
        rgba(22, 50, 79, .11);
}


/* Decorative top line */

.academic-pathways::before {

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 3px;

    background:
        linear-gradient(
            90deg,
            #055296,
            #82B295
        );

    content: "";
}


/* Decorative circle */

.academic-pathways::after {

    position: absolute;

    top: -90px;
    right: -90px;

    width: 190px;
    height: 190px;

    border:
        1px solid
        rgba(130, 178, 149, .12);

    border-radius: 50%;

    content: "";

    pointer-events: none;
}


/* =========================================================
   ACADEMIC HEADER
========================================================= */

.academic-header {

    position: relative;
    z-index: 2;

    margin-bottom: 20px;
}


.academic-label {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 7px;

    color: #82B295;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 1.4px;

    text-transform: uppercase;
}


.academic-label::before {

    width: 22px;
    height: 2px;

    border-radius: 50px;

    background: #82B295;

    content: "";
}


.academic-header h3 {

    margin: 0;

    color: #055296;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 26px;

    font-weight: 700;

    line-height: 1.25;
}


.academic-header p {

    margin:
        7px 0 0;

    color: #687887;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 12.5px;

    line-height: 1.6;
}


/* =========================================================
   PROGRAM ACCORDION
========================================================= */

.academic-programs {

    position: relative;
    z-index: 2;

    display: flex;

    flex-direction: column;

    gap: 9px;
}


/* =========================================================
   PROGRAM ITEM
========================================================= */

.academic-program {

    position: relative;

    overflow: hidden;

    border:
        1px solid
        rgba(5, 82, 150, .09);

    border-radius: 12px;

    background: #ffffff;

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        background .25s ease;
}


.academic-program:hover {

    border-color:
        rgba(5, 82, 150, .18);

    box-shadow:
        0 7px 20px
        rgba(5, 82, 150, .07);
}


.academic-program.active {

    border-color:
        rgba(130, 178, 149, .55);

    background:
        linear-gradient(
            135deg,
            #ffffff,
            #f4faf7
        );

    box-shadow:
        0 8px 22px
        rgba(130, 178, 149, .10);
}


/* =========================================================
   PROGRAM TOGGLE
========================================================= */

.program-toggle {

    width: 100%;

    display: flex;

    align-items: center;

    padding:
        13px 14px;

    border: 0;

    background: transparent;

    text-align: left;

    cursor: pointer;
}


/* =========================================================
   PROGRAM NUMBER
========================================================= */

.program-number {

    flex:
        0 0 36px;

    width: 36px;
    height: 36px;

    display: flex;

    align-items: center;
    justify-content: center;

    margin-right: 12px;

    border-radius: 9px;

    background:
        rgba(5, 82, 150, .07);

    color: #055296;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 11px;

    font-weight: 700;

    transition:
        all .25s ease;
}


.academic-program.active
.program-number {

    background: #055296;

    color: #ffffff;
}


/* =========================================================
   PROGRAM TITLE
========================================================= */

.program-title {

    flex: 1;

    color: #16324F;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 13px;

    font-weight: 600;

    line-height: 1.4;
}


/* =========================================================
   PROGRAM ARROW
========================================================= */

.program-arrow {

    width: 28px;
    height: 28px;

    display: flex;

    align-items: center;
    justify-content: center;

    margin-left: 8px;

    border-radius: 50%;

    background:
        rgba(5, 82, 150, .06);

    color: #055296;

    font-size: 10px;

    transition:
        transform .3s ease,
        background .3s ease,
        color .3s ease;
}


.academic-program.active
.program-arrow {

    transform:
        rotate(180deg);

    background: #82B295;

    color: #ffffff;
}


/* =========================================================
   PROGRAM DROPDOWN CONTENT
========================================================= */

.program-content {

    display: grid;

    grid-template-rows: 0fr;

    transition:
        grid-template-rows .35s ease;
}


.program-content-inner {

    overflow: hidden;
}


.program-content-inner p {

    margin: 0;

    padding:
        0 18px 0 62px;

    color: #667786;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 11.5px;

    line-height: 1.65;

    opacity: 0;

    transition:
        opacity .25s ease,
        padding-bottom .35s ease;
}


.academic-program.active
.program-content {

    grid-template-rows: 1fr;
}


.academic-program.active
.program-content-inner p {

    padding-bottom: 14px;

    opacity: 1;
}


/* =========================================================
   ACADEMIC FOOTER
========================================================= */

.academic-footer {

    position: relative;
    z-index: 2;

    display: flex;

    align-items: center;

    gap: 8px;

    margin-top: 18px;

    padding-top: 14px;

    border-top:
        1px solid
        rgba(5, 82, 150, .08);
}


.academic-footer-icon {

    width: 28px;
    height: 28px;

    flex:
        0 0 28px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background:
        rgba(130, 178, 149, .13);

    color: #82B295;

    font-size: 10px;
}


.academic-footer span {

    color: #718191;

    font-family:
        "Poppins",
        sans-serif;

    font-size: 10.5px;

    line-height: 1.4;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 991px) {

    .services {

        padding:
            45px 0 50px;
    }


    /*
    |----------------------------------------------------------
    | On tablet both cards retain mt-5 alignment.
    |----------------------------------------------------------
    */

    .services-left.mt-5,
    .academic-pathways.mt-5 {

        margin-top:
            2.5rem !important;
    }


    .services-left {

        height: auto;

        margin-bottom: 0;
    }


    .services
    .owl-service-item
    .item {

        min-height: 360px;

        padding:
            28px 23px;
    }


    .services
    .owl-service-item
    .item
    .down-content h4 {

        font-size: 20px;
    }


    .academic-pathways {

        height: auto;

        padding: 25px;
    }


    .academic-header h3 {

        font-size: 24px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .services {

        padding:
            30px 0 40px;
    }


    /*
    |----------------------------------------------------------
    | Smaller mt-5 equivalent on mobile.
    | This prevents too much white space.
    |----------------------------------------------------------
    */

    .services-left.mt-5,
    .academic-pathways.mt-5 {

        margin-top:
            2rem !important;
    }


    .services
    .owl-service-item
    .item {

        min-height: 350px;

        margin:
            0 5px;

        padding:
            27px 20px;
    }


    .services
    .owl-service-item
    .item
    .icon {

        min-height: 70px;

        margin-bottom: 13px;
    }


    .services
    .owl-service-item
    .item
    .icon img {

        width: 58px;
        height: 58px;
    }


    .services
    .owl-service-item
    .item
    .down-content h4 {

        min-height: auto;

        font-size: 19px;
    }


    .services
    .owl-service-item
    .item
    .down-content p {

        font-size: 12.5px;

        line-height: 1.7;
    }


    /* ACADEMIC */

    .academic-pathways {

        padding:
            23px 18px 20px;

        border-radius: 16px;
    }


    .academic-header h3 {

        font-size: 22px;
    }


    .academic-header p {

        font-size: 11.5px;
    }


    .program-toggle {

        padding: 12px;
    }


    .program-number {

        flex-basis: 34px;

        width: 34px;
        height: 34px;

        margin-right: 10px;
    }


    .program-title {

        font-size: 12px;
    }


    .program-content-inner p {

        padding-left: 56px;

        font-size: 11px;
    }


    .academic-program.active
    .program-content-inner p {

        padding-bottom: 13px;
    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .services {

        padding:
            25px 0 35px;
    }


    .services-left.mt-5,
    .academic-pathways.mt-5 {

        margin-top:
            1.75rem !important;
    }


    .services
    .owl-service-item
    .item {

        min-height: 370px;

        padding:
            24px 17px;
    }


    .academic-pathways {

        padding:
            20px 15px;
    }


    .academic-header {

        margin-bottom: 16px;
    }


    .academic-header h3 {

        font-size: 20px;
    }


    .program-number {

        flex-basis: 31px;

        width: 31px;
        height: 31px;

        font-size: 10px;
    }


    .program-title {

        font-size: 11.5px;
    }


    .program-content-inner p {

        padding-left: 52px;

        font-size: 10.5px;
    }

}

</style>


<!-- =========================================================
     SECTION START
========================================================= -->

<section class="services">

    <div class="container">

        <div class="row align-items-stretch">


            <!-- =================================================
                 LEFT SIDE
                 MISSION / VISION / MOTIVATION
            ================================================== -->

            <div class="col-lg-7">

              

                <div class="services-left mt-5">

                    <div class="owl-service-item owl-carousel">


                        <!-- =====================================
                             MISSION
                        ====================================== -->

                        <div class="item">

                            <div class="icon">

                                <img
                                    src="templates/assets/images/service-icon-01.png"
                                    alt="ZFI Mission"
                                >

                            </div>


                            <div class="down-content">

                                <h4>
                                    Our Mission
                                </h4>


                                <p>

                                    Our mission is to offer a
                                    solution-oriented educational
                                    experience that accelerates and
                                    empowers the social good sector
                                    through specialized knowledge and
                                    professional skills, serving the
                                    goals of global humanitarianism
                                    and philanthropy.

                                </p>

                            </div>

                        </div>


                        <!-- =====================================
                             VISION
                        ====================================== -->

                        <div class="item">

                            <div class="icon">

                                <img
                                    src="templates/assets/images/service-icon-02.png"
                                    alt="ZFI Vision"
                                >

                            </div>


                            <div class="down-content">

                                <h4>
                                    Our Vision
                                </h4>


                                <p>

                                    We envision building a diverse,
                                    multi-generational alumni body
                                    that develops sustainable,
                                    evolving, and socially responsive
                                    projects. These projects will
                                    foster inclusive cultures of
                                    compassion and mutual respect and
                                    help change the world for the
                                    better.

                                </p>

                            </div>

                        </div>


                        <!-- =====================================
                             MOTIVATION
                        ====================================== -->

                        <div class="item">

                            <div class="icon">

                                <img
                                    src="templates/assets/images/service-icon-03.png"
                                    alt="ZFI Motivation"
                                >

                            </div>


                            <div class="down-content">

                                <h4>
                                    Our Motivation
                                </h4>


                                <p>

                                    No human being should be subjected
                                    to preventable poverty, hunger, or
                                    displacement when the world
                                    possesses the knowledge, tools,
                                    resources, and ability required to
                                    respond effectively to
                                    humanitarian challenges.

                                </p>

                            </div>

                        </div>


                    </div>

                </div>

            </div>



            <!-- =================================================
                 RIGHT SIDE
                 ACADEMIC PATHWAYS
            ================================================== -->

            <div class="col-lg-5">

                <!--
                    mt-5 applied directly to
                    Academic Pathways card
                -->

                <div class="academic-pathways mt-5">


                    <!-- =========================================
                         HEADER
                    ========================================== -->

                    <div class="academic-header">

                        <span class="academic-label">
                            Academic Pathways
                        </span>


                        <h3>
                            Choose Your Program
                        </h3>


                        <p>

                            Explore our academic pathways designed
                            to develop knowledge, leadership, and
                            professional expertise in humanitarian
                            service.

                        </p>

                    </div>



                    <!-- =========================================
                         PROGRAMS
                    ========================================== -->

                    <div class="academic-programs">


                        <!-- =====================================
                             PROGRAM 01
                        ====================================== -->

                        <div class="academic-program active">

                            <button
                                type="button"
                                class="program-toggle"
                                aria-expanded="true"
                            >

                                <span class="program-number">
                                    01
                                </span>


                                <span class="program-title">
                                    Graduate Certificate
                                </span>


                                <span class="program-arrow">

                                    <i
                                        class="fa fa-chevron-down"
                                        aria-hidden="true"
                                    ></i>

                                </span>

                            </button>


                            <div class="program-content">

                                <div class="program-content-inner">

                                    <p>

                                        A focused academic pathway
                                        designed to provide specialized
                                        knowledge and practical skills
                                        for professionals working in
                                        the social good, humanitarian,
                                        and philanthropic sectors.

                                    </p>

                                </div>

                            </div>

                        </div>



                        <!-- =====================================
                             PROGRAM 02
                        ====================================== -->

                        <div class="academic-program">

                            <button
                                type="button"
                                class="program-toggle"
                                aria-expanded="false"
                            >

                                <span class="program-number">
                                    02
                                </span>


                                <span class="program-title">
                                    Master of Arts
                                </span>


                                <span class="program-arrow">

                                    <i
                                        class="fa fa-chevron-down"
                                        aria-hidden="true"
                                    ></i>

                                </span>

                            </button>


                            <div class="program-content">

                                <div class="program-content-inner">

                                    <p>

                                        An advanced graduate pathway
                                        supporting deeper academic
                                        study, critical thinking, and
                                        professional preparation for
                                        leadership within humanitarian,
                                        nonprofit, and philanthropic
                                        organizations.

                                    </p>

                                </div>

                            </div>

                        </div>



                        <!-- =====================================
                             PROGRAM 03
                        ====================================== -->

                        <div class="academic-program">

                            <button
                                type="button"
                                class="program-toggle"
                                aria-expanded="false"
                            >

                                <span class="program-number">
                                    03
                                </span>


                                <span class="program-title">

                                    Professional Doctorate in
                                    Humanitarian Leadership

                                </span>


                                <span class="program-arrow">

                                    <i
                                        class="fa fa-chevron-down"
                                        aria-hidden="true"
                                    ></i>

                                </span>

                            </button>


                            <div class="program-content">

                                <div class="program-content-inner">

                                    <p>

                                        A professional doctoral
                                        pathway focused on advanced
                                        leadership, applied research,
                                        and innovative approaches to
                                        complex humanitarian and
                                        social challenges.

                                    </p>

                                </div>

                            </div>

                        </div>


                    </div>



                    <!-- =========================================
                         FOOTER
                    ========================================== -->

                    <div class="academic-footer">

                        <div class="academic-footer-icon">

                            <i
                                class="fa fa-graduation-cap"
                                aria-hidden="true"
                            ></i>

                        </div>


                        <span>

                            Develop knowledge.
                            Strengthen leadership.
                            Create lasting impact.

                        </span>

                    </div>


                </div>

            </div>


        </div>

    </div>

</section>

<!-- ***** Mission, Vision, Motivation & Academic Pathways Section End ***** -->


<!-- =========================================================
     ACADEMIC PATHWAYS JAVASCRIPT
========================================================= -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const programs =
            document.querySelectorAll(
                '.academic-program'
            );


        programs.forEach(
            function (program) {

                const button =
                    program.querySelector(
                        '.program-toggle'
                    );


                if (!button) {
                    return;
                }


                button.addEventListener(
                    'click',
                    function () {

                        const isActive =
                            program
                                .classList
                                .contains(
                                    'active'
                                );


                        /*
                        |--------------------------------------------------------------------------
                        | Close all programs
                        |--------------------------------------------------------------------------
                        */

                        programs.forEach(
                            function (item) {

                                item.classList.remove(
                                    'active'
                                );


                                const itemButton =
                                    item.querySelector(
                                        '.program-toggle'
                                    );


                                if (itemButton) {

                                    itemButton.setAttribute(
                                        'aria-expanded',
                                        'false'
                                    );

                                }

                            }
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | Open selected program
                        |--------------------------------------------------------------------------
                        */

                        if (!isActive) {

                            program.classList.add(
                                'active'
                            );


                            button.setAttribute(
                                'aria-expanded',
                                'true'
                            );

                        }

                    }
                );

            }
        );

    }
);

</script>