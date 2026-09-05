{{-- =========================================================
     FONT AWESOME 7
     Ideally place this link inside layouts.home.head
========================================================== --}}
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css"
>


<!-- =========================================================
     ZFI PROFESSIONAL FOOTER START
========================================================== -->
<footer class="zfi-footer">

    <!-- Decorative Background -->
    <div class="zfi-footer-decoration zfi-footer-circle-one"></div>
    <div class="zfi-footer-decoration zfi-footer-circle-two"></div>


    <div class="container zfi-footer-container">

        <!-- =====================================================
             MAIN FOOTER CONTENT
        ====================================================== -->
        <div class="row zfi-footer-main">

            <!-- =================================================
                 ABOUT / INTRODUCTION
            ================================================== -->
            <div class="col-lg-4 col-md-6">

                <div class="zfi-footer-about">

                    {{--
                    <a
                        href="https://www.zfinstitutes.com/"
                        class="zfi-footer-logo bg-light p-2"
                        aria-label="Zakat Foundation Institute homepage"
                    >
                        <img
                            src="https://www.zfinstitutes.com/wp-content/uploads/2025/12/logo-zfi-zfa.png"
                            alt="Zakat Foundation Institute"
                        >
                    </a>
                    --}}

                    <p>
                        Empowering humanitarian and philanthropic leaders through
                        specialized education, professional development, research,
                        and a diverse global learning community.
                    </p>


                    <!-- =========================================
                         SOCIAL MEDIA LINKS
                    ========================================== -->
                    <div class="zfi-footer-social">

                        <!-- Facebook -->
                        <a
                            href="https://www.facebook.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="ZFI on Facebook"
                            title="Facebook"
                        >
                            <i
                                class="fa-brands fa-facebook-f"
                                aria-hidden="true"
                            ></i>
                        </a>


                        <!-- Instagram -->
                        <a
                            href="https://www.instagram.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="ZFI on Instagram"
                            title="Instagram"
                        >
                            <i
                                class="fa-brands fa-instagram"
                                aria-hidden="true"
                            ></i>
                        </a>


                        <!-- LinkedIn -->
                        <a
                            href="https://www.linkedin.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="ZFI on LinkedIn"
                            title="LinkedIn"
                        >
                            <i
                                class="fa-brands fa-linkedin-in"
                                aria-hidden="true"
                            ></i>
                        </a>


                        <!-- X / Twitter -->
                        <a
                            href="https://x.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="ZFI on X"
                            title="X"
                        >
                            <i
                                class="fa-brands fa-x-twitter"
                                aria-hidden="true"
                            ></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 USEFUL LINKS
            ================================================== -->
            <div class="col-lg-2 col-md-6 col-sm-6">

                <div class="zfi-footer-column">

                    <h3>Useful Links</h3>

                    <ul>

                        <li>
                            <a href="https://www.zfinstitutes.com/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>Home</span>

                            </a>
                        </li>


                        <li>
                            <a href="https://www.zfinstitutes.com/admissions/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>Admissions</span>

                            </a>
                        </li>


                        <li>
                            <a href="https://www.zfinstitutes.com/programs/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>Programs</span>

                            </a>
                        </li>


                        <li>
                            <a href="https://www.zfinstitutes.com/research-publications/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>
                                    Research &amp; Publication
                                </span>

                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact.us') }}">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>
                                    Contact Us
                                </span>

                            </a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- =================================================
                 PROGRAMS
            ================================================== -->
            <div class="col-lg-3 col-md-6 col-sm-6">

                <div class="zfi-footer-column">

                    <h3>Programs</h3>

                    <ul>

                        <li>
                            <a href="https://www.zfinstitutes.com/program-graduate-certificate/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>
                                    Graduate Certificate
                                </span>

                            </a>
                        </li>


                        <li>
                            <a href="https://www.zfinstitutes.com/programs-masters-of-arts/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>
                                    Master of Arts
                                </span>

                            </a>
                        </li>


                        <li>
                            <a href="https://www.zfinstitutes.com/program-phd/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>
                                    Professional Doctorate-DHL
                                </span>

                            </a>
                        </li>


                        <li>
                            <a href="https://www.zfinstitutes.com/fellowship/">

                                <i
                                    class="fa-solid fa-angle-right"
                                    aria-hidden="true"
                                ></i>

                                <span>
                                    Fellowship
                                </span>

                            </a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- =================================================
                 CONTACT INFORMATION
            ================================================== -->
            <div class="col-lg-3 col-md-6">

                <div class="zfi-footer-column zfi-footer-contact">

                    <h3>Contact Us</h3>

                    <ul>

                        <!-- Phone -->
                        <li>

                            <span class="zfi-contact-icon">

                                <i
                                    class="fa-solid fa-phone"
                                    aria-hidden="true"
                                ></i>

                            </span>


                            <div>

                                <span>
                                    Call us
                                </span>

                                <a href="tel:+13172238973">
                                    +1 (317) 223-8973
                                </a>

                            </div>

                        </li>


                        <!-- Email -->
                        <li>

                            <span class="zfi-contact-icon">

                                <i
                                    class="fa-solid fa-envelope"
                                    aria-hidden="true"
                                ></i>

                            </span>


                            <div>

                                <span>
                                    Email us
                                </span>

                                <a href="mailto:info@zfiinstitute.com">
                                    info@zfiinstitute.com
                                </a>

                            </div>

                        </li>


                        <!-- Location -->
                        <li>

                            <span class="zfi-contact-icon">

                                <i
                                    class="fa-solid fa-location-dot"
                                    aria-hidden="true"
                                ></i>

                            </span>


                            <div>

                                <span>
                                    Visit us
                                </span>

                                <address>
                                    2498 Perry Crossing Way,<br>
                                    Suite 240, Plainfield, IN 46168
                                </address>

                            </div>

                        </li>

                    </ul>

                </div>

            </div>

        </div>


        <!-- =====================================================
             FOOTER BOTTOM
        ====================================================== -->
        <div class="zfi-footer-bottom text-center">

            <p>
                &copy;
                <span id="zfi-current-year">
                    {{ date('Y') }}
                </span>
                Zakat Foundation Institute.
                All Rights Reserved.
            </p>

        </div>

    </div>

</footer>
<!-- =========================================================
     ZFI PROFESSIONAL FOOTER END
========================================================== -->



<style>

    /* =========================================================
       ZFI PROFESSIONAL FOOTER
    ========================================================== */

    .zfi-footer {

        --zfi-blue: #055296;
        --zfi-light-blue: #85A7D5;
        --zfi-green: #82B295;
        --zfi-brown: #845A39;
        --zfi-white: #ffffff;

        position: relative;
        overflow: hidden;

        padding: 85px 0 0;

        background:
            radial-gradient(
                circle at 10% 10%,
                rgba(130, 178, 149, 0.18),
                transparent 27%
            ),
            radial-gradient(
                circle at 90% 90%,
                rgba(133, 167, 213, 0.18),
                transparent 30%
            ),
            linear-gradient(
                135deg,
                #033964 0%,
                #055296 55%,
                #064879 100%
            );

        color: var(--zfi-white);
    }



    /* =========================================================
       BACKGROUND DECORATION
    ========================================================== */

    .zfi-footer-decoration {

        position: absolute;

        border-radius: 50%;

        pointer-events: none;
    }


    .zfi-footer-circle-one {

        top: -170px;
        right: -130px;

        width: 390px;
        height: 390px;

        border: 75px solid rgba(130, 178, 149, 0.09);
    }


    .zfi-footer-circle-two {

        bottom: -210px;
        left: -140px;

        width: 420px;
        height: 420px;

        background: rgba(133, 167, 213, 0.07);
    }


    .zfi-footer-container {

        position: relative;

        z-index: 2;
    }



    /* =========================================================
       MAIN FOOTER
    ========================================================== */

    .zfi-footer-main {

        row-gap: 45px;

        padding-bottom: 65px;
    }



    /* =========================================================
       ABOUT
    ========================================================== */

    .zfi-footer-about {

        padding-right: 35px;
    }


    .zfi-footer-logo {

        display: inline-block;

        max-width: 280px;

        margin-bottom: 25px;
    }


    .zfi-footer-logo img {

        display: block;

        width: 100%;
        max-width: 280px;
        height: auto;

        object-fit: contain;
    }


    .zfi-footer-about > p {

        max-width: 370px;

        margin: 0 0 26px;

        color: rgba(255, 255, 255, 0.76);

        font-family: "Poppins", sans-serif;

        font-size: 13px;

        line-height: 1.9;
    }



    /* =========================================================
       SOCIAL MEDIA ICONS
    ========================================================== */

    .zfi-footer-social {

        display: flex;

        align-items: center;

        gap: 11px;
    }


    .zfi-footer-social a {

        display: inline-flex;

        align-items: center;
        justify-content: center;

        width: 43px;
        height: 43px;

        border: 1px solid rgba(255, 255, 255, 0.28);

        border-radius: 50%;

        background: rgba(255, 255, 255, 0.10);

        color: var(--zfi-white);

        font-size: 16px;

        line-height: 1;

        text-decoration: none;

        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);

        transition:
            background-color 0.3s ease,
            border-color 0.3s ease,
            color 0.3s ease,
            transform 0.3s ease,
            box-shadow 0.3s ease;
    }


    /*
    |--------------------------------------------------------------------------
    | Ensure Font Awesome icons remain centered
    |--------------------------------------------------------------------------
    */

    .zfi-footer-social a i {

        display: inline-flex;

        align-items: center;
        justify-content: center;

        width: 18px;
        height: 18px;

        font-size: 16px;

        line-height: 1;
    }


    .zfi-footer-social a:hover {

        border-color: var(--zfi-green);

        background-color: var(--zfi-green);

        color: var(--zfi-blue);

        transform: translateY(-5px);

        box-shadow:
            0 8px 18px
            rgba(0, 0, 0, 0.15);
    }



    /* =========================================================
       FOOTER COLUMNS
    ========================================================== */

    .zfi-footer-column h3 {

        position: relative;

        margin: 7px 0 28px;

        padding-bottom: 14px;

        color: var(--zfi-white);

        font-family: "Poppins", sans-serif;

        font-size: 18px;

        font-weight: 600;
    }


    .zfi-footer-column h3::after {

        position: absolute;

        bottom: 0;
        left: 0;

        width: 42px;
        height: 3px;

        border-radius: 10px;

        background:
            linear-gradient(
                90deg,
                var(--zfi-green),
                var(--zfi-light-blue)
            );

        content: "";
    }


    .zfi-footer-column ul {

        margin: 0;

        padding: 0;

        list-style: none;
    }


    .zfi-footer-column:not(.zfi-footer-contact) ul li {

        margin-bottom: 13px;
    }


    .zfi-footer-column:not(.zfi-footer-contact) ul li:last-child {

        margin-bottom: 0;
    }


    .zfi-footer-column:not(.zfi-footer-contact) ul li a {

        display: inline-flex;

        align-items: flex-start;

        gap: 8px;

        color: rgba(255, 255, 255, 0.76);

        font-family: "Poppins", sans-serif;

        font-size: 13px;

        line-height: 1.65;

        text-decoration: none;

        transition:
            color 0.3s ease,
            transform 0.3s ease;
    }


    /*
    |--------------------------------------------------------------------------
    | Updated Font Awesome solid arrow
    |--------------------------------------------------------------------------
    */

    .zfi-footer-column:not(.zfi-footer-contact) ul li a i {

        flex: 0 0 auto;

        margin-top: 5px;

        color: var(--zfi-green);

        font-size: 12px;

        transition:
            transform 0.3s ease;
    }


    .zfi-footer-column:not(.zfi-footer-contact) ul li a:hover {

        color: var(--zfi-white);

        transform: translateX(5px);
    }


    .zfi-footer-column:not(.zfi-footer-contact) ul li a:hover i {

        transform: translateX(3px);
    }



    /* =========================================================
       CONTACT INFORMATION
    ========================================================== */

    .zfi-footer-contact ul li {

        display: flex;

        align-items: flex-start;

        gap: 13px;

        margin-bottom: 19px;
    }


    .zfi-footer-contact ul li:last-child {

        margin-bottom: 0;
    }


    .zfi-contact-icon {

        display: inline-flex;

        flex: 0 0 40px;

        align-items: center;
        justify-content: center;

        width: 40px;
        height: 40px;

        border: 1px solid rgba(255, 255, 255, 0.22);

        border-radius: 12px;

        background: rgba(255, 255, 255, 0.10);

        color: var(--zfi-green);

        font-size: 15px;
    }


    /*
    |--------------------------------------------------------------------------
    | Font Awesome contact icons
    |--------------------------------------------------------------------------
    */

    .zfi-contact-icon i {

        display: inline-flex;

        align-items: center;
        justify-content: center;

        width: 18px;
        height: 18px;

        font-size: 15px;

        line-height: 1;
    }


    .zfi-footer-contact li > div {

        display: flex;

        flex-direction: column;
    }


    .zfi-footer-contact li > div > span {

        margin-bottom: 3px;

        color: var(--zfi-light-blue);

        font-family: "Poppins", sans-serif;

        font-size: 10px;

        font-weight: 600;

        letter-spacing: 0.7px;

        text-transform: uppercase;
    }


    .zfi-footer-contact a,
    .zfi-footer-contact address {

        margin: 0;

        color: rgba(255, 255, 255, 0.82);

        font-family: "Poppins", sans-serif;

        font-size: 12px;

        font-style: normal;

        line-height: 1.7;

        text-decoration: none;

        transition:
            color 0.3s ease;
    }


    .zfi-footer-contact a:hover {

        color: var(--zfi-green);
    }



    /* =========================================================
       FOOTER BOTTOM
    ========================================================== */

    .zfi-footer-bottom {

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 25px;

        min-height: 82px;

        padding: 20px 0;

        border-top:
            1px solid
            rgba(255, 255, 255, 0.16);
    }


    .zfi-footer-bottom p {

        margin: 0;

        color: rgba(255, 255, 255, 0.70);

        font-family: "Poppins", sans-serif;

        font-size: 12px;

        line-height: 1.7;

        text-align: center;
    }



    /* =========================================================
       LEGAL LINKS
    ========================================================== */

    .zfi-footer-legal {

        display: flex;

        align-items: center;

        gap: 14px;
    }


    .zfi-footer-legal span {

        width: 4px;
        height: 4px;

        border-radius: 50%;

        background-color: var(--zfi-green);
    }


    .zfi-footer-legal a {

        color: rgba(255, 255, 255, 0.70);

        font-family: "Poppins", sans-serif;

        font-size: 11px;

        text-decoration: none;

        transition:
            color 0.3s ease;
    }


    .zfi-footer-legal a:hover {

        color: var(--zfi-green);
    }



    /* =========================================================
       TABLET
    ========================================================== */

    @media (max-width: 991px) {

        .zfi-footer {

            padding-top: 70px;
        }


        .zfi-footer-about {

            padding-right: 0;
        }


        .zfi-footer-logo {

            max-width: 250px;
        }

    }



    /* =========================================================
       MOBILE
    ========================================================== */

    @media (max-width: 767px) {

        .zfi-footer {

            padding-top: 60px;
        }


        .zfi-footer-main {

            padding-bottom: 45px;
        }


        .zfi-footer-about {

            text-align: center;
        }


        .zfi-footer-about > p {

            margin-right: auto;

            margin-left: auto;
        }


        .zfi-footer-social {

            justify-content: center;
        }


        .zfi-footer-column h3 {

            margin-top: 0;
        }


        .zfi-footer-bottom {

            flex-direction: column;

            justify-content: center;

            min-height: 110px;

            text-align: center;
        }

    }



    /* =========================================================
       SMALL MOBILE
    ========================================================== */

    @media (max-width: 480px) {

        .zfi-footer-main {

            row-gap: 38px;
        }


        .zfi-footer-logo {

            max-width: 220px;
        }


        .zfi-footer-legal {

            flex-wrap: wrap;

            justify-content: center;
        }


        .zfi-footer-social {

            gap: 9px;
        }


        .zfi-footer-social a {

            width: 40px;
            height: 40px;

            font-size: 15px;
        }

    }

</style>



<script>

    document.addEventListener("DOMContentLoaded", function () {

        const yearElement =
            document.getElementById("zfi-current-year");

        if (yearElement) {

            yearElement.textContent =
                new Date().getFullYear();

        }

    });

</script>