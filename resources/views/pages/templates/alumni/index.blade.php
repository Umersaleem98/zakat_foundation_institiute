@include('layouts.templates.head')

<title>Alumni</title>

<style>

/* =========================
   BRAND CONSISTENT STYLES
========================= */

.section-badge {
    background-color: #81B294;
    color: white;
    font-weight: 600;
    font-size: 13px;
    padding: 6px 18px;
    border-radius: 30px;
    display: inline-block;
    margin-bottom: 10px;
}

/* IMPORTANT FIX: REMOVE ANY GLOBAL HEADING LINES */
.section-title {
    color: #00608C;
    font-weight: 700;
    margin: 0 !important;
    padding: 0 !important;
    border: none !important;
    outline: none !important;
    text-decoration: none !important;
    position: relative;
}

/* REMOVE ANY THEME / TEMPLATE BEFORE AFTER LINES */
.section-title::before,
.section-title::after,
h1::before,
h1::after,
h2::before,
h2::after {
    content: none !important;
    display: none !important;
    border: none !important;
}

/* OPTIONAL SAFE RESET (common theme fix) */
h1, h2, h3, h4, h5, h6 {
    border: none !important;
    box-shadow: none !important;
}

/* TEXT */
.section-text {
    color: #6c757d;
    margin-bottom: 0;
}

/* =========================
   STORIES SLIDER
========================= */

.stories-viewport {
    overflow: hidden;
    width: 100%;
    background: #f8fbfd;
    border-radius: 16px;
    padding: 14px;
}

.stories-track {
    display: flex;
    gap: 18px;
    width: max-content;
    animation: scrollX 28s linear infinite;
}

.story-card {
    min-width: 340px;
    background: #fff;
    border-radius: 14px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    cursor: pointer;
    transition: 0.3s ease;
    border: 1px solid #eef2f6;
}

.story-card:hover {
    transform: translateY(-4px);
    border-color: #00608C;
}

.story-card img {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 12px;
}

@keyframes scrollX {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* =========================
   VIDEO CARDS
========================= */

.video-card {
    border-radius: 14px;
    overflow: hidden;
    cursor: pointer;
    position: relative;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    transition: 0.3s ease;
    border: 1px solid #eef2f6;
}

.video-card:hover {
    transform: translateY(-5px);
    border-color: #00608C;
}

.video-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.play-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0, 96, 140, 0.85);
    color: #fff;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

</style>

<body>

@include('layouts.templates.header')

<main class="main">

<!-- PAGE HEADER -->
<section class="position-relative d-flex align-items-center justify-content-center text-center text-white"
    style="background: url('{{ asset('templates/img/banners/about us.jpeg') }}') center/cover no-repeat; height: 300px;">
</section>

<!-- SECTION 1 -->
<section class="py-5">

    <div class="container">

        <div class="text-center mb-4">

            <span class="section-badge">Alumni Stories</span>

            <h2 class="section-title">Student Experiences</h2>

            <p class="section-text">Real transformation stories from ZFI alumni</p>

        </div>

        <div class="stories-viewport">
            <div class="stories-track">

                <div class="story-card"
                    onclick="openStory('Ahmed Khan','ZFI changed my understanding of humanitarian leadership.','{{ asset('templates/img/team_1.jpg') }}')">
                    <img src="{{ asset('templates/img/team_1.jpg') }}">
                    <div>
                        <h6 class="mb-1 fw-bold">Ahmed Khan</h6>
                        <small class="text-muted">Click to read full story</small>
                    </div>
                </div>

                <div class="story-card"
                    onclick="openStory('Sara Ali','The program shaped my leadership journey.','{{ asset('templates/img/team_2.jpg') }}')">
                    <img src="{{ asset('templates/img/team_2.jpg') }}">
                    <div>
                        <h6 class="mb-1 fw-bold">Sara Ali</h6>
                        <small class="text-muted">Click to read full story</small>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- SECTION 2 -->
<section class="py-5" style="background:#f8fbfd;">

    <div class="container">

        <div class="text-center mb-4">

            <span class="section-badge">Video Stories</span>

            <h2 class="section-title">Alumni in Action</h2>

            <p class="section-text">Watch their journey</p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="video-card"
                    onclick="openVideo('https://www.youtube.com/embed/dQw4w9WgXcQ')">
                    <img src="{{ asset('templates/img/team_1.jpg') }}">
                    <div class="play-icon">▶</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="video-card"
                    onclick="openVideo('https://www.youtube.com/embed/dQw4w9WgXcQ')">
                    <img src="{{ asset('templates/img/team_2.jpg') }}">
                    <div class="play-icon">▶</div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- STORY MODAL -->
<div class="modal fade" id="storyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="storyName"></h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <img id="storyImg" width="70" height="70" class="rounded">
                    <h6 id="storyName2" class="mb-0 text-primary"></h6>
                </div>

                <p id="storyText" class="text-muted"></p>
            </div>

        </div>
    </div>
</div>

<!-- VIDEO MODAL -->
<div class="modal fade" id="videoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="videoFrame" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

</main>

@include('layouts.templates.footer')
@include('layouts.templates.script')

<script>
function openStory(name, story, img) {
    document.getElementById('storyName').innerText = name;
    document.getElementById('storyName2').innerText = name;
    document.getElementById('storyText').innerText = story;
    document.getElementById('storyImg').src = img;

    new bootstrap.Modal(document.getElementById('storyModal')).show();
}

function openVideo(url) {
    document.getElementById('videoFrame').src = url;
    new bootstrap.Modal(document.getElementById('videoModal')).show();
}

document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('videoFrame').src = "";
});
</script>

</body>
