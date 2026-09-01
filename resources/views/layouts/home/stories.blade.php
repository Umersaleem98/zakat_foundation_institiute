<!-- =========================================================
     ZFI STUDENT STORIES SECTION
========================================================== -->
<section class="zfi-stories-section" id="student-stories">

  <div class="zfi-stories-background"></div>

  <div class="container zfi-stories-content">

    <!-- Section Heading -->
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="zfi-stories-heading">

          <span class="zfi-section-label">
            Voices of Our Community
          </span>

          <h2>Student Success Stories</h2>

          <p>
            Explore the experiences, achievements, and inspiring journeys of
            ZFI students as they grow, lead, and create meaningful impact.
          </p>

          <div class="zfi-title-line"></div>

        </div>
      </div>
    </div>

    <!-- Professional story filters -->
    <div class="zfi-story-tabs" role="tablist" aria-label="Filter student stories">
      <button
        type="button"
        class="zfi-story-tab is-active"
        data-filter="all"
        role="tab"
        aria-selected="true"
      >
        <i class="fa fa-th-large"></i>
        All Stories
      </button>

      <button
        type="button"
        class="zfi-story-tab"
        data-filter="video"
        role="tab"
        aria-selected="false"
      >
        <i class="fa fa-video-camera"></i>
        Video Stories
      </button>

      <button
        type="button"
        class="zfi-story-tab"
        data-filter="image"
        role="tab"
        aria-selected="false"
      >
        <i class="fa fa-picture-o"></i>
        Image Stories
      </button>
    </div>

  </div>

  <!-- Stories Slider -->
  <div class="zfi-stories-slider">

    <!-- Previous Button -->
    <button
      type="button"
      class="zfi-slider-arrow zfi-previous-story"
      aria-label="Show previous story"
    >
      <i class="fa fa-chevron-left"></i>
    </button>

    <!-- Slider Viewport -->
    <div class="zfi-stories-viewport">

      <div class="zfi-stories-track">

        @forelse ($studentStories as $story)
          @php
            // Every card uses the same professional thumbnail.
            $thumbnail = asset('templates/images/student-stories/female.png');
            $storyImage = $story->image_url ?: $thumbnail;
            $externalVideoUrl = $story->video_url;
            $videoEmbedUrl = $externalVideoUrl;

            if ($externalVideoUrl) {
                if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([^&?/]+)~', $externalVideoUrl, $matches)) {
                    $videoEmbedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                } elseif (preg_match('~vimeo\.com/(\d+)~', $externalVideoUrl, $matches)) {
                    $videoEmbedUrl = 'https://player.vimeo.com/video/' . $matches[1];
                }
            }
          @endphp

          <article
            class="zfi-story-card"
            data-media-type="{{ $story->media_type }}"
            data-image-url="{{ $storyImage }}"
            data-video-file="{{ $story->video_file_url }}"
            data-video-url="{{ $videoEmbedUrl }}"
            data-social-url="{{ $story->social_post_url }}"
            data-professional-url="{{ $story->professional_url }}"
            data-title="{{ $story->story_title }}"
            data-name="{{ $story->name }}"
            tabindex="0"
            role="button"
            aria-label="Open {{ $story->story_title }}"
          >
            <div class="zfi-story-type">
              <i class="fa {{ $story->media_type === 'video' ? 'fa-video-camera' : 'fa-picture-o' }}"></i>
              <span>{{ $story->media_type === 'video' ? 'Video Story' : 'Image Story' }}</span>
            </div>

            <div class="zfi-story-embed zfi-story-thumbnail">
              <img
                src="{{ $thumbnail }}"
                alt="{{ $story->name }} — {{ $story->story_title }}"
                loading="lazy"
              >
            </div>

            <button
              type="button"
              class="zfi-story-overlay"
              aria-label="Open {{ $story->story_title }}"
            >
              <span class="zfi-story-play">
                <i class="fa {{ $story->media_type === 'video' ? 'fa-play' : 'fa-eye' }}"></i>
              </span>

              <span class="zfi-view-story">
                {{ $story->media_type === 'video' ? 'Watch Story' : 'View Story' }}
              </span>
            </button>

            <div class="zfi-story-information">
              <span>{{ $story->story_title }}</span>
              <strong>{{ $story->name }}</strong>
            </div>
          </article>
        @empty
          <div class="zfi-no-stories">
            Student stories will be available soon.
          </div>
        @endforelse
      </div>
    </div>

    <!-- Next Button -->
    <button
      type="button"
      class="zfi-slider-arrow zfi-next-story"
      aria-label="Show next story"
    >
      <i class="fa fa-chevron-right"></i>
    </button>

  </div>



</section>


<!-- =========================================================
     STUDENT STORY POPUP
========================================================== -->
<div
  class="zfi-story-modal"
  id="zfi-story-modal"
  aria-hidden="true"
>
  <div class="zfi-modal-backdrop"></div>

  <div
    class="zfi-modal-dialog"
    role="dialog"
    aria-modal="true"
    aria-labelledby="zfi-modal-title"
  >

    <!-- Modal Header -->
    <div class="zfi-modal-header">

      <div class="zfi-modal-title-area">
        <span class="zfi-modal-media-icon">
          <i class="fa fa-graduation-cap"></i>
        </span>

        <div>
          <h3 id="zfi-modal-title">ZFI Community Story</h3>
          <p>Student and alumni experiences</p>
        </div>
      </div>

      <button
        type="button"
        class="zfi-modal-close"
        aria-label="Close story popup"
      >
        <i class="fa fa-times"></i>
      </button>

    </div>

    <!-- Modal Body -->
    <div class="zfi-modal-body">

      <div
        class="zfi-modal-loading"
        id="zfi-modal-loading"
      >
        <span class="zfi-loading-spinner"></span>
        <p>Loading story...</p>
      </div>

      <div
        class="zfi-modal-media"
        id="zfi-modal-media"
      ></div>

    </div>

    <!-- Modal Footer -->
    <div class="zfi-modal-footer">

      <p>
        Discover more student experiences and achievements.
      </p>

      <a
        href="#"
        id="zfi-original-story-link"
        target="_blank"
        rel="noopener noreferrer"
      >
        <i class="fa fa-external-link"></i>
        View Original
        <i class="fa fa-external-link"></i>
      </a>

    </div>

  </div>
</div>


<style>
  /* =========================================================
     ZFI STUDENT STORIES SECTION
  ========================================================== */

  .zfi-stories-section {
    --zfi-blue: #055296;
    --zfi-light-blue: #85A7D5;
    --zfi-green: #82B295;
    --zfi-brown: #845A39;
    --zfi-white: #ffffff;
    --zfi-dark: #15324a;

    position: relative;
    overflow: hidden;
    padding: 105px 0 80px;
    background-color: var(--zfi-blue);
    background-image: url("templates/assets/images/student-stories-background.jpg");
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    background-attachment: fixed;
  }

  /* Background glass overlay */

  .zfi-stories-background {
    position: absolute;
    inset: 0;
    background:
      radial-gradient(
        circle at 12% 20%,
        rgba(130, 178, 149, 0.35),
        transparent 30%
      ),
      radial-gradient(
        circle at 88% 80%,
        rgba(133, 167, 213, 0.38),
        transparent 32%
      ),
      linear-gradient(
        135deg,
        rgba(5, 82, 150, 0.94),
        rgba(5, 82, 150, 0.72)
      );
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
  }

  .zfi-stories-background::before,
  .zfi-stories-background::after {
    position: absolute;
    border-radius: 50%;
    content: "";
    opacity: 0.35;
    animation: zfiFloatingShape 8s ease-in-out infinite;
  }

  .zfi-stories-background::before {
    top: -150px;
    right: -80px;
    width: 360px;
    height: 360px;
    border: 70px solid var(--zfi-green);
  }

  .zfi-stories-background::after {
    bottom: -160px;
    left: -90px;
    width: 330px;
    height: 330px;
    background-color: var(--zfi-light-blue);
    animation-delay: 2s;
  }

  .zfi-stories-content {
    position: relative;
    z-index: 3;
  }

  /* Heading */

  .zfi-stories-heading {
    margin-bottom: 45px;
    text-align: center;
  }

  .zfi-section-label {
    display: inline-flex;
    align-items: center;
    margin-bottom: 13px;
    padding: 8px 18px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 40px;
    background: rgba(255, 255, 255, 0.12);
    color: var(--zfi-green);
    font-family: "Poppins", sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }

  .zfi-stories-heading h2 {
    margin: 0 0 17px;
    color: var(--zfi-white);
    font-family: "Poppins", sans-serif;
    font-size: 43px;
    font-weight: 700;
    line-height: 1.2;
  }

  .zfi-stories-heading p {
    max-width: 720px;
    margin: 0 auto;
    color: rgba(255, 255, 255, 0.84);
    font-family: "Poppins", sans-serif;
    font-size: 15px;
    line-height: 1.8;
  }

  .zfi-title-line {
    width: 75px;
    height: 4px;
    margin: 22px auto 0;
    border-radius: 20px;
    background: linear-gradient(
      90deg,
      var(--zfi-green),
      var(--zfi-light-blue)
    );
  }

  /* Professional media tabs */

  .zfi-story-tabs {
    position: relative;
    z-index: 6;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin: -18px auto 28px;
  }

  .zfi-story-tab {
    display: inline-flex;
    min-height: 44px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 19px;
    border: 1px solid rgba(255, 255, 255, .34);
    border-radius: 50px;
    color: rgba(255, 255, 255, .88);
    font: 600 12px "Poppins", sans-serif;
    background: rgba(255, 255, 255, .12);
    cursor: pointer;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    transition: background .25s ease, color .25s ease, transform .25s ease;
  }

  .zfi-story-tab:hover,
  .zfi-story-tab:focus-visible,
  .zfi-story-tab.is-active {
    border-color: var(--zfi-green);
    color: var(--zfi-blue);
    background: var(--zfi-green);
    outline: none;
    transform: translateY(-2px);
  }

  .zfi-story-tab i {
    font-size: 14px;
  }

  /* Slider */

  .zfi-stories-slider {
    position: relative;
    z-index: 4;
    display: flex;
    align-items: center;
    width: 100%;
    max-width: 1540px;
    margin: 0 auto;
    padding: 0 26px;
  }

  .zfi-stories-viewport {
    width: 100%;
    overflow: hidden;
    padding: 20px 10px 35px;
  }

  .zfi-stories-track {
    display: flex;
    align-items: stretch;
    gap: 25px;
    width: max-content;
    will-change: transform;
  }

  /* Equal story cards */

  .zfi-story-card {
    position: relative;
    flex: 0 0 340px;
    width: 340px;
    height: 545px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 26px;
    outline: none;
    background: rgba(255, 255, 255, 0.14);
    box-shadow: 0 22px 55px rgba(0, 24, 52, 0.3);
    cursor: pointer;
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    transition:
      border-color 0.4s ease,
      box-shadow 0.4s ease,
      transform 0.4s ease;
  }

  .zfi-story-card:hover,
  .zfi-story-card:focus-visible {
    border-color: var(--zfi-green);
    box-shadow: 0 30px 70px rgba(0, 24, 52, 0.45);
    transform: translateY(-10px);
  }

  /* Platform badge */

  .zfi-story-type {
    position: absolute;
    top: 15px;
    left: 15px;
    z-index: 25;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 50px;
    background: rgba(5, 82, 150, 0.9);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.22);
    color: var(--zfi-white);
    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 600;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
  }

  .zfi-story-type i {
    color: var(--zfi-green);
    font-size: 17px;
  }

  /* Professional story thumbnail */

  .zfi-story-embed {
    width: 100%;
    height: 470px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.95);
  }

  .zfi-story-embed iframe {
    display: block !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    border: 0 !important;
  }

  .zfi-story-embed > img,
  .zfi-story-embed > video {
    display: block;
    width: 100%;
    height: 100%;
    border: 0;
    object-fit: cover;
  }

  .zfi-story-thumbnail {
    position: relative;
  }

  .zfi-story-thumbnail::after {
    position: absolute;
    inset: 0;
    content: "";
    background: linear-gradient(180deg, transparent 48%, rgba(5, 45, 80, .32));
    pointer-events: none;
  }

  .zfi-story-placeholder {
    display: flex;
    width: 100%;
    height: 100%;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 18px;
    padding: 40px;
    color: #055296;
    text-align: center;
    background: linear-gradient(145deg, #f8fbfd, #dfeaf2);
  }

  .zfi-story-placeholder i {
    font-size: 65px;
    color: #82B295;
  }

  .zfi-story-placeholder span {
    font: 500 13px/1.7 "Poppins", sans-serif;
  }

  .zfi-no-stories {
    width: min(700px, calc(100vw - 40px));
    padding: 45px;
    border: 1px solid rgba(255, 255, 255, .3);
    border-radius: 22px;
    color: #fff;
    text-align: center;
    font: 500 15px "Poppins", sans-serif;
    background: rgba(255, 255, 255, .12);
  }

  /* Clickable overlay */

  .zfi-story-overlay {
    position: absolute;
    inset: 0 0 75px;
    z-index: 20;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 13px;
    width: 100%;
    border: 0;
    background:
      linear-gradient(
        180deg,
        rgba(5, 82, 150, 0.05),
        rgba(5, 82, 150, 0.72)
      );
    color: var(--zfi-white);
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.35s ease;
  }

  .zfi-story-card:hover .zfi-story-overlay,
  .zfi-story-card:focus-within .zfi-story-overlay {
    opacity: 1;
  }

  .zfi-story-play {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 68px;
    height: 68px;
    padding-left: 4px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 50%;
    background: rgba(130, 178, 149, 0.94);
    box-shadow: 0 14px 35px rgba(0, 0, 0, 0.3);
    color: var(--zfi-blue);
    font-size: 23px;
    transition: transform 0.3s ease;
  }

  .zfi-story-overlay:hover .zfi-story-play {
    transform: scale(1.1);
  }

  .zfi-view-story {
    font-family: "Poppins", sans-serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.6px;
    text-transform: uppercase;
  }

  /* Card information */

  .zfi-story-information {
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    z-index: 26;
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 76px;
    padding: 12px 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.3);
    background: rgba(5, 82, 150, 0.92);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
  }

  .zfi-story-information span {
    color: var(--zfi-green);
    font-family: "Poppins", sans-serif;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.8px;
    text-transform: uppercase;
  }

  .zfi-story-information strong {
    margin-top: 3px;
    color: var(--zfi-white);
    font-family: "Poppins", sans-serif;
    font-size: 15px;
    font-weight: 600;
  }

  /* Slider arrows */

  .zfi-slider-arrow {
    position: relative;
    z-index: 30;
    flex: 0 0 50px;
    width: 50px;
    height: 50px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 0 12px 35px rgba(0, 20, 45, 0.24);
    color: var(--zfi-white);
    cursor: pointer;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    transition:
      background-color 0.3s ease,
      color 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-slider-arrow:hover {
    background-color: var(--zfi-green);
    color: var(--zfi-blue);
    transform: scale(1.08);
  }

  .zfi-previous-story {
    margin-right: 8px;
  }

  .zfi-next-story {
    margin-left: 8px;
  }

  /* Social footer */

  .zfi-stories-social {
    position: relative;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    margin-top: 22px;
  }

  .zfi-stories-social > span {
    color: rgba(255, 255, 255, 0.85);
    font-family: "Poppins", sans-serif;
    font-size: 13px;
    font-weight: 500;
  }

  .zfi-social-icons {
    display: flex;
    gap: 10px;
  }

  .zfi-social-icons a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 41px;
    height: 41px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.14);
    color: var(--zfi-white);
    text-decoration: none;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    transition:
      background-color 0.3s ease,
      color 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-social-icons a:hover {
    background-color: var(--zfi-green);
    color: var(--zfi-blue);
    transform: translateY(-5px);
  }

  /* =========================================================
     POPUP MODAL
  ========================================================== */

  body.zfi-modal-open {
    overflow: hidden;
  }

  .zfi-story-modal {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
    visibility: hidden;
    opacity: 0;
    transition:
      visibility 0.35s ease,
      opacity 0.35s ease;
  }

  .zfi-story-modal.is-visible {
    visibility: visible;
    opacity: 1;
  }

  .zfi-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(1, 25, 48, 0.84);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }

  .zfi-modal-dialog {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    width: min(560px, 100%);
    max-height: calc(100vh - 50px);
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 26px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow: 0 35px 100px rgba(0, 0, 0, 0.45);
    transform: translateY(35px) scale(0.96);
    transition: transform 0.4s ease;
  }

  .zfi-story-modal.is-visible .zfi-modal-dialog {
    transform: translateY(0) scale(1);
  }

  /* Modal header */

  .zfi-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 17px 20px;
    background: linear-gradient(135deg, #055296, #0c68ad);
  }

  .zfi-modal-title-area {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .zfi-modal-media-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    border-radius: 50%;
    background-color: var(--zfi-green, #82B295);
    color: #055296;
    font-size: 20px;
  }

  .zfi-modal-title-area h3 {
    margin: 0;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 16px;
    font-weight: 600;
  }

  .zfi-modal-title-area p {
    margin: 2px 0 0;
    color: rgba(255, 255, 255, 0.72);
    font-family: "Poppins", sans-serif;
    font-size: 11px;
  }

  .zfi-modal-close {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
    cursor: pointer;
    transition:
      background-color 0.3s ease,
      color 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-modal-close:hover {
    background-color: #82B295;
    color: #055296;
    transform: rotate(90deg);
  }

  /* Modal content */

  .zfi-modal-body {
    position: relative;
    flex: 1;
    min-height: 400px;
    overflow-y: auto;
    background-color: #ffffff;
  }

  .zfi-modal-media {
    width: 100%;
    min-height: 400px;
  }

  .zfi-modal-media iframe {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
  }

  .zfi-modal-media > img,
  .zfi-modal-media > video {
    display: block;
    width: 100%;
    max-height: 70vh;
    margin: 0 auto;
    object-fit: contain;
    background: #000;
  }

  .zfi-modal-media > iframe {
    display: block;
    width: 100% !important;
    min-height: 520px;
    border: 0;
  }

  /* Loading indicator */

  .zfi-modal-loading {
    position: absolute;
    inset: 0;
    z-index: 5;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background-color: #ffffff;
  }

  .zfi-modal-loading.is-hidden {
    display: none;
  }

  .zfi-loading-spinner {
    width: 44px;
    height: 44px;
    border: 4px solid rgba(5, 82, 150, 0.15);
    border-top-color: #055296;
    border-radius: 50%;
    animation: zfiSpinner 0.8s linear infinite;
  }

  .zfi-modal-loading p {
    margin: 13px 0 0;
    color: #055296;
    font-family: "Poppins", sans-serif;
    font-size: 13px;
  }

  /* Modal footer */

  .zfi-modal-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 14px 20px;
    border-top: 1px solid rgba(5, 82, 150, 0.1);
    background-color: #f7f9fc;
  }

  .zfi-modal-footer p {
    margin: 0;
    color: #6c7480;
    font-family: "Poppins", sans-serif;
    font-size: 11px;
  }

  .zfi-modal-footer a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    padding: 10px 17px;
    border-radius: 40px;
    background-color: #055296;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition:
      background-color 0.3s ease,
      color 0.3s ease;
  }

  .zfi-modal-footer a:hover {
    background-color: #82B295;
    color: #055296;
  }

  /* Animations */

  @keyframes zfiFloatingShape {
    0%,
    100% {
      transform: translateY(0) rotate(0);
    }

    50% {
      transform: translateY(30px) rotate(8deg);
    }
  }

  @keyframes zfiSpinner {
    to {
      transform: rotate(360deg);
    }
  }

  /* Tablet */

  @media (max-width: 991px) {
    .zfi-stories-section {
      padding: 85px 0 65px;
      background-attachment: scroll;
    }

    .zfi-stories-heading h2 {
      font-size: 36px;
    }

    .zfi-story-card {
      flex-basis: 320px;
      width: 320px;
      height: 525px;
    }

    .zfi-story-embed {
      height: 450px;
    }
  }

  /* Mobile */

  @media (max-width: 767px) {
    .zfi-stories-section {
      padding: 70px 0 55px;
    }

    .zfi-stories-heading {
      margin-bottom: 30px;
      padding: 0 15px;
    }

    .zfi-stories-heading h2 {
      font-size: 29px;
    }

    .zfi-stories-heading p {
      font-size: 13px;
    }

    .zfi-stories-slider {
      padding: 0;
    }

    .zfi-stories-viewport {
      padding-right: 15px;
      padding-left: 15px;
    }

    .zfi-story-card {
      flex-basis: 290px;
      width: 290px;
      height: 500px;
    }

    .zfi-story-embed {
      height: 425px;
    }

    .zfi-story-overlay {
      opacity: 1;
      background:
        linear-gradient(
          180deg,
          transparent 35%,
          rgba(5, 82, 150, 0.65)
        );
    }

    .zfi-story-play {
      width: 58px;
      height: 58px;
      font-size: 19px;
    }

    .zfi-slider-arrow {
      position: absolute;
      top: 50%;
      width: 42px;
      height: 42px;
      transform: translateY(-50%);
    }

    .zfi-slider-arrow:hover {
      transform: translateY(-50%) scale(1.05);
    }

    .zfi-previous-story {
      left: 6px;
      margin: 0;
    }

    .zfi-next-story {
      right: 6px;
      margin: 0;
    }

    .zfi-stories-social {
      flex-direction: column;
      gap: 12px;
    }

    .zfi-story-modal {
      padding: 12px;
    }

    .zfi-modal-dialog {
      max-height: calc(100vh - 24px);
      border-radius: 20px;
    }

    .zfi-modal-header {
      padding: 13px 15px;
    }

    .zfi-modal-footer {
      flex-direction: column;
      align-items: stretch;
      text-align: center;
    }

    .zfi-modal-footer a {
      justify-content: center;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .zfi-stories-background::before,
    .zfi-stories-background::after,
    .zfi-loading-spinner {
      animation: none;
    }

    .zfi-story-card,
    .zfi-slider-arrow,
    .zfi-modal-dialog {
      transition: none;
    }
  }
</style>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const viewport = document.querySelector(".zfi-stories-viewport");
    const track = document.querySelector(".zfi-stories-track");
    const previousButton = document.querySelector(".zfi-previous-story");
    const nextButton = document.querySelector(".zfi-next-story");
    const tabs = document.querySelectorAll(".zfi-story-tab");
    const modal = document.getElementById("zfi-story-modal");

    if (!viewport || !track || !modal) return;

    const modalBackdrop = modal.querySelector(".zfi-modal-backdrop");
    const modalClose = modal.querySelector(".zfi-modal-close");
    const modalContent = document.getElementById("zfi-modal-media");
    const modalLoading = document.getElementById("zfi-modal-loading");
    const originalLink = document.getElementById("zfi-original-story-link");
    const modalTitle = document.getElementById("zfi-modal-title");
    const modalSubtitle = modal.querySelector(".zfi-modal-title-area p");
    const sourceCards = Array.from(track.querySelectorAll(".zfi-story-card"))
      .map(card => card.cloneNode(true));

    let visibleCards = [];
    let lastFocusedElement = null;
    let position = 0;
    let originalTrackWidth = 0;
    let previousTime = performance.now();
    let sliderPaused = false;
    let manualTimer = null;
    const sliderSpeed = 28;

    function renderStories(filter) {
      const matches = sourceCards.filter(card =>
        filter === "all" || card.dataset.mediaType === filter
      );

      track.innerHTML = "";
      position = 0;
      track.style.transform = "translate3d(0,0,0)";

      if (!matches.length) {
        const empty = document.createElement("div");
        empty.className = "zfi-no-stories";
        empty.textContent = "No stories are available in this category.";
        track.appendChild(empty);
        visibleCards = [];
        previousButton.hidden = true;
        nextButton.hidden = true;
        return;
      }

      visibleCards = matches.map(card => card.cloneNode(true));
      visibleCards.forEach(card => track.appendChild(card));
      visibleCards.forEach(card => {
        const clone = card.cloneNode(true);
        clone.setAttribute("aria-hidden", "true");
        clone.removeAttribute("tabindex");
        track.appendChild(clone);
      });

      previousButton.hidden = false;
      nextButton.hidden = false;
      window.requestAnimationFrame(calculateTrackWidth);
    }

    function calculateTrackWidth() {
      const gap = parseFloat(window.getComputedStyle(track).columnGap) || 0;
      originalTrackWidth = visibleCards.reduce((total, card) =>
        total + card.getBoundingClientRect().width + gap, 0
      );
    }

    function animateSlider(currentTime) {
      const elapsed = Math.min(currentTime - previousTime, 50);
      previousTime = currentTime;

      if (!sliderPaused && originalTrackWidth > 0) {
        position -= sliderSpeed * (elapsed / 1000);
        if (Math.abs(position) >= originalTrackWidth) position += originalTrackWidth;
        track.style.transform = "translate3d(" + position + "px,0,0)";
      }

      window.requestAnimationFrame(animateSlider);
    }

    function moveSlider(direction) {
      const card = track.querySelector(".zfi-story-card");
      if (!card || !originalTrackWidth) return;

      const gap = parseFloat(window.getComputedStyle(track).columnGap) || 0;
      sliderPaused = true;
      position += direction * (card.getBoundingClientRect().width + gap);

      if (position > 0) position -= originalTrackWidth;
      if (Math.abs(position) >= originalTrackWidth) position += originalTrackWidth;

      track.style.transition = "transform .5s ease";
      track.style.transform = "translate3d(" + position + "px,0,0)";
      window.clearTimeout(manualTimer);
      manualTimer = window.setTimeout(function () {
        track.style.transition = "none";
        sliderPaused = false;
        previousTime = performance.now();
      }, 900);
    }

    function openStory(card) {
      const mediaType = card.dataset.mediaType;
      const imageUrl = card.dataset.imageUrl || "";
      const videoFile = card.dataset.videoFile || "";
      const videoUrl = card.dataset.videoUrl || "";
      const socialUrl = card.dataset.socialUrl || "";
      const professionalUrl = card.dataset.professionalUrl || "";
      const title = card.dataset.title || "Student Story";
      const name = card.dataset.name || "ZFI Student";

      lastFocusedElement = document.activeElement;
      sliderPaused = true;
      modalContent.innerHTML = "";
      modalLoading.classList.remove("is-hidden");
      modalTitle.textContent = title;
      modalSubtitle.textContent = name;

      if (mediaType === "video" && videoFile) {
        const video = document.createElement("video");
        video.src = videoFile;
        video.poster = imageUrl;
        video.controls = true;
        video.autoplay = true;
        video.playsInline = true;
        modalContent.appendChild(video);
      } else if (mediaType === "video" && videoUrl) {
        const iframe = document.createElement("iframe");
        iframe.src = videoUrl;
        iframe.title = title;
        iframe.allow = "autoplay; encrypted-media; picture-in-picture";
        iframe.allowFullscreen = true;
        modalContent.appendChild(iframe);
      } else {
        const image = document.createElement("img");
        image.src = imageUrl;
        image.alt = title;
        modalContent.appendChild(image);
      }

      const destination = socialUrl || professionalUrl;
      originalLink.href = destination || "#";
      originalLink.style.display = destination ? "inline-flex" : "none";
      originalLink.innerHTML = '<i class="fa fa-external-link"></i> View Related Post';

      modal.classList.add("is-visible");
      modal.setAttribute("aria-hidden", "false");
      document.body.classList.add("zfi-modal-open");
      window.setTimeout(() => modalClose.focus(), 80);
      window.setTimeout(() => modalLoading.classList.add("is-hidden"), 500);
    }

    function closeStory() {
      modal.classList.remove("is-visible");
      modal.setAttribute("aria-hidden", "true");
      document.body.classList.remove("zfi-modal-open");
      modalContent.querySelectorAll("video").forEach(video => video.pause());
      window.setTimeout(function () {
        modalContent.innerHTML = "";
        modalLoading.classList.remove("is-hidden");
      }, 300);
      sliderPaused = false;
      previousTime = performance.now();
      lastFocusedElement?.focus();
    }

    tabs.forEach(tab => tab.addEventListener("click", function () {
      tabs.forEach(item => {
        item.classList.remove("is-active");
        item.setAttribute("aria-selected", "false");
      });
      this.classList.add("is-active");
      this.setAttribute("aria-selected", "true");
      renderStories(this.dataset.filter);
    }));

    previousButton.addEventListener("click", () => moveSlider(1));
    nextButton.addEventListener("click", () => moveSlider(-1));
    viewport.addEventListener("mouseenter", () => sliderPaused = true);
    viewport.addEventListener("mouseleave", function () {
      if (!modal.classList.contains("is-visible")) {
        sliderPaused = false;
        previousTime = performance.now();
      }
    });
    track.addEventListener("click", function (event) {
      const card = event.target.closest(".zfi-story-card");
      if (card) { event.preventDefault(); openStory(card); }
    });
    track.addEventListener("keydown", function (event) {
      const card = event.target.closest(".zfi-story-card");
      if (card && (event.key === "Enter" || event.key === " ")) {
        event.preventDefault(); openStory(card);
      }
    });
    modalClose.addEventListener("click", closeStory);
    modalBackdrop.addEventListener("click", closeStory);
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && modal.classList.contains("is-visible")) closeStory();
    });
    window.addEventListener("resize", calculateTrackWidth);

    renderStories("all");
    window.requestAnimationFrame(animateSlider);
  });
</script>
