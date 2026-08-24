<!-- ***** Mission, Vision and Motivation Section Start ***** -->
<style>
  .services {
    padding: 60px 0;
  }

  /* Make all carousel cards equal height */
  .services .owl-stage {
    display: flex;
    align-items: stretch;
  }

  .services .owl-item {
    display: flex;
    height: auto;
  }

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
  }

  /* Card icons */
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

  /* Equal card content */
  .services .owl-service-item .item .down-content {
    display: flex;
    flex: 1;
    flex-direction: column;
    align-items: center;
  }

  .services .owl-service-item .item .down-content h4 {
    min-height: 36px;
    margin: 0 0 15px;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.4;
  }

  .services .owl-service-item .item .down-content p {
    margin: 0;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 14px;
    line-height: 1.8;
  }

  /* Tablet */
  @media (max-width: 991px) {
    .services {
      padding: 50px 0;
    }

    .services .owl-service-item .item {
      min-height: 410px;
      padding: 30px 25px;
    }

    .services .owl-service-item .item .down-content h4 {
      font-size: 20px;
    }
  }

  /* Mobile */
  @media (max-width: 767px) {
    .services {
      padding: 40px 0;
    }

    .services .owl-service-item .item {
      min-height: 380px;
      margin: 0 5px;
      padding: 30px 22px;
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
  }

  /* Small mobile */
  @media (max-width: 480px) {
    .services .owl-service-item .item {
      min-height: 400px;
      padding: 25px 18px;
    }
  }
</style>

<section class="services">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">

        <div class="owl-service-item owl-carousel">

          <!-- Mission Card -->
          <div class="item">
            <div class="icon">
              <img
                src="templates/assets/images/service-icon-01.png"
                alt="ZFI Mission"
              >
            </div>

            <div class="down-content">
              <h4>Our Mission</h4>

              <p>
                Our mission is to offer a solution-oriented educational
                experience that accelerates and empowers the social good sector
                through specialized knowledge and professional skills, serving
                the goals of global humanitarianism and philanthropy.
              </p>
            </div>
          </div>

          <!-- Vision Card -->
          <div class="item">
            <div class="icon">
              <img
                src="templates/assets/images/service-icon-02.png"
                alt="ZFI Vision"
              >
            </div>

            <div class="down-content">
              <h4>Our Vision</h4>

              <p>
                We envision building a diverse, multi-generational alumni body
                that develops sustainable, evolving, and socially responsive
                projects. These projects will foster inclusive cultures of
                compassion and mutual respect and help change the world for the
                better.
              </p>
            </div>
          </div>

          <!-- Motivation Card -->
          <div class="item">
            <div class="icon ">
              <img
                src="templates/assets/images/service-icon-03.png"
                alt="ZFI Motivation"
              >
            </div>

            <div class="down-content">
              <h4>Our Motivation</h4>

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
<!-- ***** Mission, Vision and Motivation Section End ***** -->