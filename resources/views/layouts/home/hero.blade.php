
<style>

.main-banner {
  position: relative;
  max-height: 100%;
  overflow: hidden;
  margin-bottom: -7px;
}

#bg-video {
    min-width: 100%;
    min-height: 100vh;
    max-width: 100%;
    max-height: 100vh;
    object-fit: cover;
    z-index: -1;
}

#bg-video::-webkit-media-controls {
    display: none !important;
}

.video-overlay {
    position: absolute;
    background-color: rgba(31,39,43,0.75);
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    width: 100%;
}

.main-banner .caption {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
}

.main-banner .caption h6 {
  margin-top: 0px;
  font-size: 15px;
  text-transform: uppercase;
  font-weight: 600;
  color: #fff;
  letter-spacing: 1px;
}

.main-banner .caption h2 {
  margin-top: 20px;
  margin-bottom: 20px;
  font-size: 36px;
  text-transform: uppercase;
  font-weight: 800;
  color: #fff;
  letter-spacing: 1px;
}

.main-banner .caption h2 em {
  font-style: normal;
  color: #82B295;
  font-weight: 900;
}

.main-banner .caption p {
  color: #fff;
  font-size: 14px;
  max-width: 570px;
}

.main-banner .caption .main-button-red {
  margin-top: 30px;
}


/* =========================================================
   BANNER RESPONSIVE
========================================================= */

@media screen and (max-width: 767px) {

  .main-banner .caption h6 {
    font-weight: 500;
  }

  .main-banner .caption h2 {
    font-size: 36px;
  }

</style>


<!-- ***** Main Banner Area Start ***** -->

<section
  class="section main-banner"
  id="top"
  data-section="section1"
>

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


  <div class="video-overlay header-text">

    <div class="container">

      <div class="row">

        <div class="col-lg-12">

          <div class="caption">

            <h6>Zakat Foundation Institute</h6>

            <h2>
              Empowering the Future of Muslim Philanthropy
            </h2>

            <p>
              Gain specialized knowledge, practical skills, and professional
              training to create meaningful impact in the humanitarian and
              social-good sectors. Join a global learning community committed
              to integrity, inclusion, and positive change.
            </p>

            <div class="main-button-red">

              <a href="apply.html">
                Apply Now
              </a>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</section>

<!-- ***** Main Banner Area End ***** -->



<!-- =========================================================
     MISSION / VISION / MOTIVATION CSS
========================================================== -->

<style>

  /*
  |--------------------------------------------------------------------------
  | Services / Mission Vision Motivation
  |--------------------------------------------------------------------------
  */

  .services {

    position: relative;

    width: 100%;

    /*
     * Pull the cards upward over the bottom
     * portion of the banner.
     */
    margin-top: -135px;

    /*
     * Space below the cards so the next
     * section does not overlap.
     */
    margin-bottom: 0;

    padding: 0 0 70px;

    z-index: 20;

  }


  /*
  |--------------------------------------------------------------------------
  | Container
  |--------------------------------------------------------------------------
  */

  .services .container {

    position: relative;

    z-index: 21;

  }


  /*
  |--------------------------------------------------------------------------
  | Owl Carousel
  |--------------------------------------------------------------------------
  */

  .services .owl-service-item {

    position: relative;

    width: 100%;

  }


  /*
  |--------------------------------------------------------------------------
  | Equal Height Carousel
  |--------------------------------------------------------------------------
  */

  .services .owl-stage {

    display: flex;

    align-items: stretch;

  }


  .services .owl-item {

    display: flex;

    height: auto;

  }


  /*
  |--------------------------------------------------------------------------
  | Cards
  |--------------------------------------------------------------------------
  */

  .services .owl-service-item .item {

    display: flex;

    flex-direction: column;

    width: 100%;

    min-height: 390px;

    margin: 0 8px;

    padding: 35px 30px;

    border-radius: 20px;

    background-color: #055296;

    text-align: center;

    box-shadow:
      0 12px 30px rgba(0, 0, 0, 0.15);

    transition:
      transform 0.3s ease,
      box-shadow 0.3s ease;

  }


  /*
  |--------------------------------------------------------------------------
  | Card Hover
  |--------------------------------------------------------------------------
  */

  .services .owl-service-item .item:hover {

    transform: translateY(-6px);

    box-shadow:
      0 18px 38px rgba(0, 0, 0, 0.22);

  }


  /*
  |--------------------------------------------------------------------------
  | Card Icons
  |--------------------------------------------------------------------------
  */

  .services .owl-service-item .item .icon {

    display: flex;

    align-items: center;

    justify-content: center;

    min-height: 90px;

    margin-bottom: 20px;

  }


  .services .owl-service-item .item .icon img {

    display: block;

    width: 70px;

    height: 70px;

    object-fit: contain;

  }


  /*
  |--------------------------------------------------------------------------
  | Card Content
  |--------------------------------------------------------------------------
  */

  .services .owl-service-item .item .down-content {

    display: flex;

    flex: 1;

    flex-direction: column;

    align-items: center;

  }


  /*
  |--------------------------------------------------------------------------
  | Card Heading
  |--------------------------------------------------------------------------
  */

  .services .owl-service-item .item .down-content h4 {

    min-height: 36px;

    margin: 0 0 15px;

    color: #ffffff;

    font-family: "Poppins", sans-serif;

    font-size: 22px;

    font-weight: 700;

    line-height: 1.4;

  }


  /*
  |--------------------------------------------------------------------------
  | Card Paragraph
  |--------------------------------------------------------------------------
  */

  .services .owl-service-item .item .down-content p {

    margin: 0;

    color: #ffffff;

    font-family: "Poppins", sans-serif;

    font-size: 14px;

    line-height: 1.8;

  }


  /*
  |--------------------------------------------------------------------------
  | Owl Navigation
  |--------------------------------------------------------------------------
  */

  .services .owl-nav {

    display: inline-block !important;

    text-align: center;

    position: absolute;

    width: 100%;

    top: 50%;

    transform: translateY(-25px);

    pointer-events: none;

  }


  .services .owl-nav .owl-prev,
  .services .owl-nav .owl-next {

    pointer-events: auto;

    outline: none;

    position: absolute;

    width: 50px;

    height: 50px;

    border-radius: 50%;

    background-color: #ffffff !important;

    box-shadow:
      0 8px 20px rgba(0, 0, 0, 0.15);

    transition: all 0.3s ease;

  }


  /*
  |--------------------------------------------------------------------------
  | Previous Button
  |--------------------------------------------------------------------------
  */

  .services .owl-nav .owl-prev {

    left: -65px;

  }


  /*
  |--------------------------------------------------------------------------
  | Next Button
  |--------------------------------------------------------------------------
  */

  .services .owl-nav .owl-next {

    right: -65px;

  }


  /*
  |--------------------------------------------------------------------------
  | Hide Default Text
  |--------------------------------------------------------------------------
  */

  .services .owl-nav .owl-prev span,
  .services .owl-nav .owl-next span {

    opacity: 0;

  }


  /*
  |--------------------------------------------------------------------------
  | Previous Arrow
  |--------------------------------------------------------------------------
  */

  .services .owl-nav .owl-prev::before {

    display: inline-block;

    font-family: "FontAwesome";

    color: #1e1e1e;

    font-size: 25px;

    font-weight: 700;

    content: "\f104";

    width: 50px;

    height: 50px;

    border-radius: 50%;

    line-height: 50px;

  }


  /*
  |--------------------------------------------------------------------------
  | Next Arrow
  |--------------------------------------------------------------------------
  */

  .services .owl-nav .owl-next::before {

    display: inline-block;

    font-family: "FontAwesome";

    color: #1e1e1e;

    font-size: 25px;

    font-weight: 700;

    content: "\f105";

    width: 50px;

    height: 50px;

    border-radius: 50%;

    line-height: 50px;

  }


  /*
  |--------------------------------------------------------------------------
  | Navigation Hover
  |--------------------------------------------------------------------------
  */

  .services .owl-nav .owl-prev:hover,
  .services .owl-nav .owl-next:hover {

    background-color: #82B295 !important;

    transform: scale(1.08);

  }


  .services .owl-nav .owl-prev:hover::before,
  .services .owl-nav .owl-next:hover::before {

    color: #ffffff;

  }


  /*
  |--------------------------------------------------------------------------
  | TABLET
  |--------------------------------------------------------------------------
  */

  @media (max-width: 1199px) {

    .services .owl-nav .owl-prev {

      left: -25px;

    }

    .services .owl-nav .owl-next {

      right: -25px;

    }

  }


  @media (max-width: 991px) {

    .services {

      margin-top: -100px;

      padding-bottom: 60px;

    }


    .services .owl-service-item .item {

      min-height: 410px;

      padding: 30px 25px;

    }


    .services .owl-service-item .item .down-content h4 {

      font-size: 20px;

    }


    .services .owl-nav .owl-prev {

      left: -10px;

    }


    .services .owl-nav .owl-next {

      right: -10px;

    }

  }


  /*
  |--------------------------------------------------------------------------
  | MOBILE
  |--------------------------------------------------------------------------
  */

  @media (max-width: 767px) {

    .services {

      /*
       * Smaller overlap on mobile.
       */
      margin-top: -55px;

      padding-bottom: 45px;

    }


    .services .owl-service-item .item {

      min-height: 380px;

      margin: 0 5px;

      padding: 30px 22px;

      border-radius: 18px;

    }


    .services .owl-service-item .item .icon {

      min-height: 80px;

      margin-bottom: 15px;

    }


    .services .owl-service-item .item .icon img {

      width: 60px;

      height: 60px;

    }


    .services .owl-service-item .item .down-content h4 {

      min-height: auto;

      font-size: 20px;

    }


    .services .owl-service-item .item .down-content p {

      font-size: 13px;

      line-height: 1.7;

    }


    /*
     * Hide navigation arrows on mobile.
     */

    .services .owl-nav {

      display: none !important;

    }

  }


  /*
  |--------------------------------------------------------------------------
  | SMALL MOBILE
  |--------------------------------------------------------------------------
  */

  @media (max-width: 480px) {

    .services {

      margin-top: -40px;

      padding-bottom: 40px;

    }


    .services .owl-service-item .item {

      min-height: 400px;

      padding: 25px 18px;

    }

  }

</style>



<!-- =========================================================
     MISSION / VISION / MOTIVATION SECTION START
========================================================== -->

<section class="services">

  <div class="container">

    <div class="row">

      <div class="col-lg-12">

        <div class="owl-service-item owl-carousel">


          <!-- =================================================
               MISSION CARD
          ================================================== -->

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
                Our mission is to offer a solution-oriented educational
                experience that accelerates and empowers the social good sector
                through specialized knowledge and professional skills, serving
                the goals of global humanitarianism and philanthropy.
              </p>

            </div>

          </div>



          <!-- =================================================
               VISION CARD
          ================================================== -->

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
                We envision building a diverse, multi-generational alumni body
                that develops sustainable, evolving, and socially responsive
                projects. These projects will foster inclusive cultures of
                compassion and mutual respect and help change the world for the
                better.
              </p>

            </div>

          </div>



          <!-- =================================================
               MOTIVATION CARD
          ================================================== -->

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
                No human being should be subjected to preventable poverty,
                hunger, or displacement when the world possesses the knowledge,
                tools, resources, and ability required to respond effectively
                to humanitarian challenges.
              </p>

            </div>

          </div>


        </div>

      </div>

    </div>

  </div>

</section>

<!-- =========================================================
     MISSION / VISION / MOTIVATION SECTION END
========================================================== -->
```
