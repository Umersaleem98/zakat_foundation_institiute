<!-- AOS animation library CSS -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

<!-- ***** ZFI Global Footprint Section Start ***** -->
<section class="zfi-footprint" id="global-footprint">
  <div class="zfi-footprint-overlay"></div>

  <div class="container zfi-footprint-container">

    <!-- Section Heading -->
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="zfi-footprint-heading">
          <span class="zfi-small-title">Our Global Community</span>

          <h2>ZFI Global Footprint</h2>

          <p>
            From every corner of the globe, ZFI alumni and currently enrolled
            students unite in diversity. Discover where our growing global
            community comes from.
          </p>
        </div>
      </div>
    </div>

    <!-- Statistics -->
    <div class="row justify-content-center zfi-stats-row">

      <!-- Countries -->
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div
          class="zfi-stat-card"
          data-aos="zoom-in-up"
          data-aos-duration="850"
          data-aos-delay="0"
          data-aos-offset="80"
          data-aos-once="true"
        >
          <div class="zfi-stat-icon">
            <i class="fa fa-globe"></i>
          </div>

          <div class="zfi-stat-number">
            <span class="zfi-counter" data-target="20">0</span>
            <span class="zfi-plus">+</span>
          </div>

          <h3>Countries</h3>

          <p>A diverse community reaching across the world.</p>
        </div>
      </div>

      <!-- Currently Enrolled -->
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div
          class="zfi-stat-card"
          data-aos="zoom-in-up"
          data-aos-duration="850"
          data-aos-delay="150"
          data-aos-offset="80"
          data-aos-once="true"
        >
          <div class="zfi-stat-icon">
            <i class="fa fa-graduation-cap"></i>
          </div>

          <div class="zfi-stat-number">
            <span class="zfi-counter" data-target="42">0</span>
            <span class="zfi-plus">+</span>
          </div>

          <h3>Currently Enrolled</h3>

          <p>Future leaders developing knowledge and skills.</p>
        </div>
      </div>

      <!-- Alumni -->
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div
          class="zfi-stat-card"
          data-aos="zoom-in-up"
          data-aos-duration="850"
          data-aos-delay="300"
          data-aos-offset="80"
          data-aos-once="true"
        >
          <div class="zfi-stat-icon">
            <i class="fa fa-users"></i>
          </div>

          <div class="zfi-stat-number">
            <span class="zfi-counter" data-target="45">0</span>
            <span class="zfi-plus">+</span>
          </div>

          <h3>Alumni</h3>

          <p>Professionals creating positive humanitarian impact.</p>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- ***** ZFI Global Footprint Section End ***** -->

<style>
  /* =============================================
     ZFI GLOBAL FOOTPRINT
  ============================================= */

  .zfi-footprint {
    position: relative;
    overflow: hidden;
    padding: 110px 0;
    background-image: url("templates/assets/images/global facts.jpg");
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    background-attachment: fixed;
  }

  .zfi-footprint,
  .zfi-footprint * {
    box-sizing: border-box;
  }

  /* Background overlay */

  .zfi-footprint-overlay {
    position: absolute;
    inset: 0;
    background:
      linear-gradient(
        135deg,
        rgba(5, 82, 150, 0.94),
        rgba(5, 82, 150, 0.72)
      );
  }

  /* Decorative background glow */

  .zfi-footprint::before,
  .zfi-footprint::after {
    position: absolute;
    z-index: 1;
    width: 320px;
    height: 320px;
    border-radius: 50%;
    content: "";
    filter: blur(10px);
    opacity: 0.3;
    animation: zfiFloat 7s ease-in-out infinite;
  }

  .zfi-footprint::before {
    top: -130px;
    left: -100px;
    background-color: #82B295;
  }

  .zfi-footprint::after {
    right: -100px;
    bottom: -150px;
    background-color: #85A7D5;
    animation-delay: 2s;
  }

  .zfi-footprint-container {
    position: relative;
    z-index: 2;
  }

  /* Section heading */

  .zfi-footprint-heading {
    margin-bottom: 50px;
    text-align: center;
  }

  .zfi-footprint-heading .zfi-small-title {
    display: inline-block;
    margin-bottom: 12px;
    color: #82B295;
    font-family: "Poppins", sans-serif;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
  }

  .zfi-footprint-heading h2 {
    margin: 0 0 18px;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 42px;
    font-weight: 700;
    line-height: 1.2;
  }

  .zfi-footprint-heading p {
    max-width: 750px;
    margin: 0 auto;
    color: rgba(255, 255, 255, 0.9);
    font-family: "Poppins", sans-serif;
    font-size: 16px;
    line-height: 1.8;
  }

  /* Statistics cards */

  .zfi-stats-row {
    row-gap: 30px;
  }

  .zfi-stats-row > div {
    display: flex;
  }

  .zfi-stat-card {
    position: relative;
    width: 100%;
    min-height: 330px;
    overflow: hidden;
    padding: 42px 30px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.13);
    box-shadow: 0 20px 50px rgba(0, 28, 58, 0.25);
    text-align: center;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    transition:
      transform 0.4s ease,
      background-color 0.4s ease,
      border-color 0.4s ease,
      box-shadow 0.4s ease;
  }

  .zfi-stat-card.aos-animate:hover {
    border-color: rgba(130, 178, 149, 0.85);
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 25px 60px rgba(0, 28, 58, 0.35);
    transform: translateY(-12px) !important;
  }

  /* Icons */

  .zfi-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 78px;
    height: 78px;
    margin: 0 auto 22px;
    border-radius: 50%;
    background-color: #82B295;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
    color: #055296;
    font-size: 31px;
    transition:
      transform 0.4s ease,
      background-color 0.4s ease;
  }

  .zfi-stat-card:hover .zfi-stat-icon {
    background-color: #ffffff;
    transform: rotateY(360deg);
  }

  /* Icon pop starts after each card enters the viewport */

  .zfi-stat-card.aos-animate .zfi-stat-icon {
    animation: zfiIconPop 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) both;
  }

  .zfi-stats-row > div:nth-child(2) .zfi-stat-card.aos-animate .zfi-stat-icon {
    animation-delay: 0.15s;
  }

  .zfi-stats-row > div:nth-child(3) .zfi-stat-card.aos-animate .zfi-stat-icon {
    animation-delay: 0.3s;
  }

  /* Numbers */

  .zfi-stat-number {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    margin-bottom: 8px;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 58px;
    font-weight: 800;
    line-height: 1;
  }

  .zfi-plus {
    margin-top: 5px;
    margin-left: 3px;
    color: #82B295;
    font-size: 30px;
    font-weight: 700;
  }

  .zfi-stat-card h3 {
    min-height: 34px;
    margin: 0 0 12px;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 21px;
    font-weight: 600;
  }

  .zfi-stat-card p {
    margin: 0;
    color: rgba(255, 255, 255, 0.8);
    font-family: "Poppins", sans-serif;
    font-size: 14px;
    line-height: 1.7;
  }

  /* Animations */

  @keyframes zfiIconPop {
    0% {
      opacity: 0;
      transform: scale(0.45) rotate(-14deg);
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

  @keyframes zfiFloat {
    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(25px);
    }
  }

  /* Tablet */

  @media (max-width: 991px) {
    .zfi-footprint {
      padding: 85px 0;
      background-attachment: scroll;
    }

    .zfi-footprint-heading h2 {
      font-size: 36px;
    }

    .zfi-stat-card {
      min-height: 320px;
    }
  }

  /* Mobile */

  @media (max-width: 767px) {
    .zfi-footprint {
      padding: 70px 0;
    }

    .zfi-footprint-heading {
      margin-bottom: 35px;
    }

    .zfi-footprint-heading h2 {
      font-size: 30px;
    }

    .zfi-footprint-heading p {
      font-size: 14px;
    }

    .zfi-stat-card {
      max-width: 420px;
      min-height: 300px;
      margin: 0 auto;
      padding: 35px 25px;
    }

    .zfi-stat-number {
      font-size: 50px;
    }

    .zfi-stat-card h3 {
      min-height: auto;
    }
  }

  /* Reduced motion accessibility */

  @media (prefers-reduced-motion: reduce) {
    .zfi-footprint::before,
    .zfi-footprint::after,
    .zfi-stat-card {
      animation: none;
    }

    .zfi-stat-card,
    .zfi-stat-icon {
      transition: none;
    }

    [data-aos] {
      opacity: 1 !important;
      transform: none !important;
      transition: none !important;
    }
  }
</style>

<!-- AOS animation library JavaScript -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
  (function () {
    "use strict";

    function initializeZfiFootprint() {
    const footprintSection = document.getElementById("global-footprint");

    if (!footprintSection || footprintSection.dataset.initialized === "true") {
      if (typeof AOS !== "undefined") AOS.refresh();
      return;
    }

    footprintSection.dataset.initialized = "true";

    const counters = footprintSection.querySelectorAll(".zfi-counter");
    let countersStarted = false;

    if (typeof AOS !== "undefined") {
      AOS.init({
        once: true,
        duration: 850,
        easing: "ease-out-cubic",
        offset: 80,
        anchorPlacement: "top-bottom",
        disable: function () {
          return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        }
      });

      setTimeout(function () {
        AOS.refresh();
      }, 300);
    }

    function startCounters() {
      if (countersStarted) return;

      countersStarted = true;

      counters.forEach(function (counter) {
        const target = Number(counter.getAttribute("data-target"));
        const duration = 1800;
        const startingTime = performance.now();

        function updateCounter(currentTime) {
          const elapsedTime = currentTime - startingTime;
          const progress = Math.min(elapsedTime / duration, 1);

          /* Smooth ease-out animation */
          const easedProgress = 1 - Math.pow(1 - progress, 3);
          const currentValue = Math.floor(easedProgress * target);

          counter.textContent = currentValue;

          if (progress < 1) {
            requestAnimationFrame(updateCounter);
          } else {
            counter.textContent = target;
          }
        }

        requestAnimationFrame(updateCounter);
      });
    }

    if ("IntersectionObserver" in window) {
      const footprintObserver = new IntersectionObserver(
        function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              startCounters();
              observer.unobserve(entry.target);
            }
          });
        },
        {
          threshold: 0.3
        }
      );

      if (footprintSection) {
        footprintObserver.observe(footprintSection);
      }
    } else {
      startCounters();
    }
    }

    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", initializeZfiFootprint);
    } else {
      initializeZfiFootprint();
    }

    if (typeof jQuery !== "undefined") {
      jQuery(window).on("elementor/frontend/init", function () {
        setTimeout(initializeZfiFootprint, 400);
      });
    }
  })();
</script>
