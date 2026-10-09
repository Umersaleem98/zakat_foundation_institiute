<!-- =========================================================
     ZFI PROFESSIONAL WEBSITE PRELOADER
     Logo Only - 2 Seconds
========================================================== -->

<div class="zfi-preloader" id="zfiPreloader" role="status" aria-live="polite" aria-label="Website is loading">

  <img
    class="zfi-loader-logo"
    src="{{ \App\Support\SiteAsset::url('templates/assets/images/logo/logo-zfi-zfa.png') }}"
    alt="Zakat Foundation Institute — A Project of Zakat Foundation of America"
  >

  <noscript>
    <style>
      .zfi-preloader {
        display: none !important;
      }
    </style>
  </noscript>

</div>


<style>

  /* =========================================================
     ZFI LOGO-ONLY PRELOADER
  ========================================================== */

  body.zfi-page-loading {
    overflow: hidden;
  }

  .zfi-preloader,
  .zfi-preloader * {
    box-sizing: border-box;
  }

  .zfi-preloader {
    position: fixed;
    inset: 0;
    z-index: 999999;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    min-height: 100vh;
    min-height: 100dvh;

    overflow: hidden;

    background: #ffffff;

    opacity: 1;
    visibility: visible;

    transition:
      opacity .4s ease,
      visibility .4s ease;
  }


  /* =========================================================
     PRELOADER EXIT
  ========================================================== */

  .zfi-preloader.is-leaving {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }


  /* =========================================================
     ZFI LOGO
  ========================================================== */

  .zfi-loader-logo {
    display: block;

    width: min(75vw, 420px);
    height: auto;

    object-fit: contain;

    animation: zfiLogoReveal .6s ease-out both;
  }


  /* =========================================================
     LOGO ANIMATION
  ========================================================== */

  @keyframes zfiLogoReveal {

    from {
      opacity: 0;
      transform: scale(.92);
    }

    to {
      opacity: 1;
      transform: scale(1);
    }

  }


  /* =========================================================
     MOBILE
  ========================================================== */

  @media (max-width: 600px) {

    .zfi-loader-logo {
      width: min(82vw, 360px);
    }

  }


  /* =========================================================
     REDUCED MOTION
  ========================================================== */

  @media (prefers-reduced-motion: reduce) {

    .zfi-preloader,
    .zfi-loader-logo {
      animation: none !important;
      transition-duration: .15s !important;
    }

  }

</style>


<script>

(function () {

  "use strict";

  var preloader = document.getElementById("zfiPreloader");

  if (!preloader) return;


  /* Prevent scrolling while preloader is visible */
  document.body.classList.add("zfi-page-loading");


  /* =========================================================
     HIDE PRELOADER AFTER 2 SECONDS
  ========================================================== */

  function hidePreloader() {

    preloader.classList.add("is-leaving");

    document.body.classList.remove("zfi-page-loading");

    /* Remove from DOM after fade-out */
    window.setTimeout(function () {

      if (preloader && preloader.parentNode) {

        preloader.parentNode.removeChild(preloader);

      }

    }, 450);

  }


  /* =========================================================
     2 SECOND DISPLAY TIME
  ========================================================== */

  window.setTimeout(hidePreloader, 2000);


})();

</script>