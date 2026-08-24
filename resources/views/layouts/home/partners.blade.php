<!-- =========================================================
     ZFI PARTNERS SECTION START
========================================================== -->
<section class="zfi-partners-section" id="our-partners">

  <div class="zfi-partners-overlay"></div>

  <div class="zfi-partners-shape zfi-partners-shape-one"></div>
  <div class="zfi-partners-shape zfi-partners-shape-two"></div>

  <div class="container zfi-partners-container">

    <!-- Section Heading -->
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="zfi-partners-heading">

          <span class="zfi-partners-label">
            Building Impact Together
          </span>

          <h2>Our Strategic Partners</h2>

          <p>
            Zakat Foundation Institute collaborates with respected academic,
            humanitarian, and development organizations to advance education,
            philanthropy, and sustainable global impact.
          </p>

          <div class="zfi-partners-heading-line"></div>

        </div>
      </div>
    </div>

    <!-- Partners Grid: Two Cards Per Row -->
    <div class="row zfi-partners-grid">

      <!-- Partner 1: Lilly Family School -->
      <div class="col-lg-6 col-md-6 col-sm-12">
        <article class="zfi-partner-card">

          <div class="zfi-partner-number">01</div>

          <div class="zfi-partner-logo">
            <img
              src="https://www.zfinstitutes.com/wp-content/uploads/2026/01/lilly_family.jpg"
              alt="Lilly Family School of Philanthropy"
              loading="lazy"
            >
          </div>

          <div class="zfi-partner-content">

            <span class="zfi-partner-category">
              Academic Partner
            </span>

            <h3>Lilly Family School of Philanthropy</h3>

            <p>
              The Indiana University Lilly Family School of Philanthropy
              advances education, research, and professional practice in
              philanthropy while preparing leaders to strengthen the
              social-good sector.
            </p>

            <a
              href="https://philanthropy.indianapolis.iu.edu/index.html"
              target="_blank"
              rel="noopener noreferrer"
              class="zfi-partner-button"
            >
              Visit Partner
              <i class="fa fa-arrow-right"></i>
            </a>

          </div>

        </article>
      </div>

      <!-- Partner 2: Zakat Foundation of America -->
      <div class="col-lg-6 col-md-6 col-sm-12">
        <article class="zfi-partner-card">

          <div class="zfi-partner-number">02</div>

          <div class="zfi-partner-logo">
            <img
              src="https://www.zfinstitutes.com/wp-content/uploads/2026/01/zfi_usa.jpg"
              alt="Zakat Foundation of America"
              loading="lazy"
            >
          </div>

          <div class="zfi-partner-content">

            <span class="zfi-partner-category">
              Humanitarian Partner
            </span>

            <h3>Zakat Foundation of America</h3>

            <p>
              Zakat Foundation of America is an international humanitarian
              organization delivering emergency relief, education, sustainable
              development, and support to vulnerable communities around the
              world.
            </p>

            <a
              href="https://www.zakat.org/"
              target="_blank"
              rel="noopener noreferrer"
              class="zfi-partner-button"
            >
              Visit Partner
              <i class="fa fa-arrow-right"></i>
            </a>

          </div>

        </article>
      </div>

      <!-- Partner 3: NAMA Foundation -->
      <div class="col-lg-6 col-md-6 col-sm-12">
        <article class="zfi-partner-card">

          <div class="zfi-partner-number">03</div>

          <div class="zfi-partner-logo">
            <img
              src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo-2.png"
              alt="NAMA Foundation"
              loading="lazy"
            >
          </div>

          <div class="zfi-partner-content">

            <span class="zfi-partner-category">
              Development Partner
            </span>

            <h3>NAMA Foundation</h3>

            <p>
              NAMA Foundation supports education, institutional development,
              leadership, and community-focused initiatives that create
              sustainable opportunities and long-term positive social impact.
            </p>

            <a
              href="https://namafoundation.com/"
              target="_blank"
              rel="noopener noreferrer"
              class="zfi-partner-button"
            >
              Visit Partner
              <i class="fa fa-arrow-right"></i>
            </a>

          </div>

        </article>
      </div>

      <!-- Partner 4: AEDT -->
      <div class="col-lg-6 col-md-6 col-sm-12">
        <article class="zfi-partner-card">

          <div class="zfi-partner-number">04</div>

          <div class="zfi-partner-logo">
            <img
              src="https://www.zfinstitutes.com/wp-content/uploads/2026/08/logo.png"
              alt="Africa Education and Development Trust"
              loading="lazy"
            >
          </div>

          <div class="zfi-partner-content">

            <span class="zfi-partner-category">
              Education Partner
            </span>

            <h3>Africa Education &amp; Development Trust</h3>

            <p>
              Africa Education &amp; Development Trust supports education,
              professional development, and community-led initiatives designed
              to strengthen institutions and expand opportunities across
              Africa.
            </p>

            <a
              href="#"
              class="zfi-partner-button"
              aria-label="Learn more about Africa Education and Development Trust"
            >
              Learn More
              <i class="fa fa-arrow-right"></i>
            </a>

          </div>

        </article>
      </div>

    </div>

  </div>
</section>
<!-- =========================================================
     ZFI PARTNERS SECTION END
========================================================== -->


<style>
  /* =========================================================
     ZFI PARTNERS SECTION
  ========================================================== */

  .zfi-partners-section {
    --zfi-blue: #055296;
    --zfi-light-blue: #85A7D5;
    --zfi-green: #82B295;
    --zfi-brown: #845A39;
    --zfi-white: #ffffff;
    --zfi-dark: #17344b;
    --zfi-text: #5f6f7b;

    position: relative;
    overflow: hidden;
    padding: 105px 0;
    background:
      linear-gradient(
        135deg,
        #edf4fa 0%,
        #f8fbfd 50%,
        #e9f2f7 100%
      );
  }

  /* Glass background */

  .zfi-partners-overlay {
    position: absolute;
    inset: 0;
    background:
      radial-gradient(
        circle at 8% 15%,
        rgba(130, 178, 149, 0.28),
        transparent 28%
      ),
      radial-gradient(
        circle at 92% 85%,
        rgba(133, 167, 213, 0.3),
        transparent 30%
      );
  }

  .zfi-partners-container {
    position: relative;
    z-index: 3;
  }

  /* Decorative shapes */

  .zfi-partners-shape {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
  }

  .zfi-partners-shape-one {
    top: -140px;
    right: -100px;
    width: 350px;
    height: 350px;
    border: 70px solid rgba(5, 82, 150, 0.07);
    animation: zfiPartnersFloat 8s ease-in-out infinite;
  }

  .zfi-partners-shape-two {
    bottom: -160px;
    left: -100px;
    width: 340px;
    height: 340px;
    background-color: rgba(130, 178, 149, 0.12);
    animation: zfiPartnersFloat 9s ease-in-out infinite reverse;
  }

  /* Heading */

  .zfi-partners-heading {
    margin-bottom: 55px;
    text-align: center;
  }

  .zfi-partners-label {
    display: inline-block;
    margin-bottom: 13px;
    padding: 8px 18px;
    border: 1px solid rgba(5, 82, 150, 0.13);
    border-radius: 50px;
    background: rgba(255, 255, 255, 0.55);
    box-shadow: 0 8px 25px rgba(5, 82, 150, 0.07);
    color: var(--zfi-green);
    font-family: "Poppins", sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.7px;
    text-transform: uppercase;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }

  .zfi-partners-heading h2 {
    margin: 0 0 17px;
    color: var(--zfi-blue);
    font-family: "Poppins", sans-serif;
    font-size: 43px;
    font-weight: 700;
    line-height: 1.2;
  }

  .zfi-partners-heading p {
    max-width: 760px;
    margin: 0 auto;
    color: var(--zfi-text);
    font-family: "Poppins", sans-serif;
    font-size: 15px;
    line-height: 1.85;
  }

  .zfi-partners-heading-line {
    width: 78px;
    height: 4px;
    margin: 23px auto 0;
    border-radius: 20px;
    background: linear-gradient(
      90deg,
      var(--zfi-blue),
      var(--zfi-green)
    );
  }

  /* Two cards in each row */

  .zfi-partners-grid {
    row-gap: 30px;
  }

  .zfi-partners-grid > div {
    display: flex;
  }

  /* Equal-size partner cards */

  .zfi-partner-card {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    min-height: 530px;
    overflow: hidden;
    padding: 34px;
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 28px;
    background: rgba(255, 255, 255, 0.58);
    box-shadow:
      0 20px 60px rgba(5, 82, 150, 0.12),
      inset 0 1px 0 rgba(255, 255, 255, 0.9);
    opacity: 0;
    transform: translateY(45px);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    transition:
      border-color 0.4s ease,
      background-color 0.4s ease,
      box-shadow 0.4s ease,
      opacity 0.7s ease,
      transform 0.7s ease;
  }

  .zfi-partner-card.zfi-partner-visible {
    opacity: 1;
    transform: translateY(0);
  }

  .zfi-partners-grid > div:nth-child(2) .zfi-partner-card,
  .zfi-partners-grid > div:nth-child(4) .zfi-partner-card {
    transition-delay: 0.15s;
  }

  .zfi-partner-card.zfi-partner-visible:hover {
    border-color: rgba(130, 178, 149, 0.85);
    background: rgba(255, 255, 255, 0.78);
    box-shadow:
      0 30px 75px rgba(5, 82, 150, 0.2),
      inset 0 1px 0 rgba(255, 255, 255, 0.95);
    transform: translateY(-10px);
  }

  /* Background card number */

  .zfi-partner-number {
    position: absolute;
    top: 20px;
    right: 24px;
    color: rgba(5, 82, 150, 0.07);
    font-family: "Poppins", sans-serif;
    font-size: 72px;
    font-weight: 800;
    line-height: 1;
  }

  /* Logo container */

  .zfi-partner-logo {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 185px;
    margin-bottom: 27px;
    padding: 25px;
    overflow: hidden;
    border: 1px solid rgba(5, 82, 150, 0.08);
    border-radius: 21px;
    background: rgba(255, 255, 255, 0.84);
    transition:
      border-color 0.4s ease,
      transform 0.4s ease;
  }

  .zfi-partner-logo::after {
    position: absolute;
    right: 0;
    bottom: 0;
    width: 75px;
    height: 5px;
    border-radius: 20px 0 20px;
    background-color: var(--zfi-green);
    content: "";
  }

  .zfi-partner-card:hover .zfi-partner-logo {
    border-color: rgba(130, 178, 149, 0.7);
    transform: translateY(-4px);
  }

  .zfi-partner-logo img {
    display: block;
    width: auto;
    max-width: 100%;
    height: auto;
    max-height: 125px;
    object-fit: contain;
    transition:
      filter 0.4s ease,
      transform 0.4s ease;
  }

  .zfi-partner-card:hover .zfi-partner-logo img {
    transform: scale(1.04);
  }

  /* Partner content */

  .zfi-partner-content {
    display: flex;
    flex: 1;
    flex-direction: column;
    align-items: flex-start;
  }

  .zfi-partner-category {
    display: inline-block;
    margin-bottom: 9px;
    color: var(--zfi-green);
    font-family: "Poppins", sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
  }

  .zfi-partner-content h3 {
    min-height: 62px;
    margin: 0 0 13px;
    color: var(--zfi-blue);
    font-family: "Poppins", sans-serif;
    font-size: 21px;
    font-weight: 700;
    line-height: 1.45;
  }

  .zfi-partner-content p {
    flex: 1;
    margin: 0 0 24px;
    color: var(--zfi-text);
    font-family: "Poppins", sans-serif;
    font-size: 13px;
    line-height: 1.8;
  }

  /* Partner button */

  .zfi-partner-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 11px 20px;
    border: 1px solid var(--zfi-blue);
    border-radius: 50px;
    background-color: var(--zfi-blue);
    color: var(--zfi-white);
    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.4px;
    text-decoration: none;
    text-transform: uppercase;
    transition:
      background-color 0.3s ease,
      border-color 0.3s ease,
      color 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-partner-button i {
    transition: transform 0.3s ease;
  }

  .zfi-partner-button:hover {
    border-color: var(--zfi-green);
    background-color: var(--zfi-green);
    color: var(--zfi-blue);
    transform: translateY(-3px);
  }

  .zfi-partner-button:hover i {
    transform: translateX(5px);
  }

  /* Floating animation */

  @keyframes zfiPartnersFloat {
    0%,
    100% {
      transform: translateY(0) rotate(0);
    }

    50% {
      transform: translateY(30px) rotate(8deg);
    }
  }

  /* Tablet */

  @media (max-width: 991px) {
    .zfi-partners-section {
      padding: 85px 0;
    }

    .zfi-partners-heading h2 {
      font-size: 36px;
    }

    .zfi-partner-card {
      min-height: 560px;
      padding: 27px;
    }

    .zfi-partner-logo {
      height: 155px;
    }

    .zfi-partner-logo img {
      max-height: 105px;
    }

    .zfi-partner-content h3 {
      font-size: 18px;
    }
  }

  /* Mobile: one card per row */

  @media (max-width: 767px) {
    .zfi-partners-section {
      padding: 70px 0;
    }

    .zfi-partners-heading {
      margin-bottom: 38px;
    }

    .zfi-partners-heading h2 {
      font-size: 29px;
    }

    .zfi-partners-heading p {
      font-size: 13px;
    }

    .zfi-partner-card {
      max-width: 540px;
      min-height: auto;
      margin: 0 auto;
      padding: 25px;
      border-radius: 23px;
    }

    .zfi-partner-logo {
      height: 155px;
      margin-bottom: 23px;
    }

    .zfi-partner-content h3 {
      min-height: auto;
      font-size: 19px;
    }

    .zfi-partner-number {
      font-size: 58px;
    }
  }

  /* Reduced motion accessibility */

  @media (prefers-reduced-motion: reduce) {
    .zfi-partners-shape {
      animation: none;
    }

    .zfi-partner-card {
      opacity: 1;
      transform: none;
      transition: none;
    }
  }
</style>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const partnerCards = document.querySelectorAll(
      ".zfi-partner-card"
    );

    if (!partnerCards.length) return;

    const reducedMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)"
    ).matches;

    if ("IntersectionObserver" in window && !reducedMotion) {
      const partnerObserver = new IntersectionObserver(
        function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add(
                "zfi-partner-visible"
              );

              observer.unobserve(entry.target);
            }
          });
        },
        {
          threshold: 0.15
        }
      );

      partnerCards.forEach(function (card) {
        partnerObserver.observe(card);
      });
    } else {
      partnerCards.forEach(function (card) {
        card.classList.add("zfi-partner-visible");
      });
    }
  });
</script>