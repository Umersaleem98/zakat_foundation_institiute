<section class="zfi-home-hero" aria-labelledby="hero-title">
    <video class="zfi-hero-video" autoplay muted loop playsinline preload="metadata" aria-hidden="true" poster="{{ \App\Support\SiteAsset::url('templates/assets/images/heading-bg.jpg') }}">
        <source src="{{ \App\Support\SiteAsset::url('templates/assets/images/course-video.mp4') }}" type="video/mp4">
    </video>
    <div class="zfi-hero-shade"></div>
    <div class="container zfi-hero-content">
        <span class="zfi-eyebrow">Education with purpose</span>
        <h1 id="hero-title">Educating leaders.<br><span>Advancing humanitarian impact.</span></h1>
        <p>Connect knowledge with compassionate action. Explore education, professional development, and research for a more resilient humanitarian sector.</p>
        <div class="zfi-hero-actions">
            <a class="zfi-button" href="{{ route('programs.index') }}">Explore our programs <span aria-hidden="true">↗</span></a>
            <a class="zfi-button zfi-button-outline" href="{{ route('who.we.are') }}">Discover ZFI</a>
        </div>
    </div>
    <button class="zfi-video-toggle" type="button" aria-pressed="false">Pause background video</button>
</section>
<section class="zfi-purpose-section" aria-label="Our purpose">
    <div class="container zfi-purpose-grid">
        <article><span class="zfi-purpose-number">Our mission</span><h2>Knowledge into action.</h2><p>Build the practical skills and ethical judgment needed to respond to complex humanitarian challenges.</p></article>
        <article><span class="zfi-purpose-number">Our vision</span><h2>Leadership for lasting change.</h2><p>Connect a diverse community of learners who put compassion, dignity, and collaboration at the heart of their work.</p></article>
        <article><span class="zfi-purpose-number">Our motivation</span><h2>A stronger shared future.</h2><p>Bring education and service together to support thoughtful, sustainable responses to community needs.</p></article>
    </div>
</section>
