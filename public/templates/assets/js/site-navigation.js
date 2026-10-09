(() => {
    'use strict';
    const toggle = document.querySelector('.zfi-menu-toggle');
    const nav = document.querySelector('.zfi-site-navigation');
    const groups = [...document.querySelectorAll('.zfi-nav-group')];
    function closeNavigation() {
        nav?.classList.remove('is-open');
        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.setAttribute('aria-label', 'Open navigation menu');
        groups.forEach(group => { group.open = false; });
    }
    toggle?.addEventListener('click', () => {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    });
    groups.forEach(group => group.addEventListener('toggle', () => {
        if (group.open) groups.forEach(other => { if (other !== group) other.open = false; });
    }));
    document.addEventListener('click', event => {
        if (!event.target.closest('.zfi-site-header')) closeNavigation();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            const openGroup = groups.find(group => group.open);
            if (openGroup) { openGroup.open = false; openGroup.querySelector('summary').focus(); }
            else { closeNavigation(); toggle?.focus(); }
        }
    });
    window.matchMedia('(min-width: 1101px)').addEventListener('change', closeNavigation);
    const video = document.querySelector('.zfi-hero-video');
    const videoToggle = document.querySelector('.zfi-video-toggle');
    function showVideoState() {
        if (!video || !videoToggle) return;
        videoToggle.textContent = video.paused ? 'Play background video' : 'Pause background video';
        videoToggle.setAttribute('aria-pressed', String(video.paused));
    }
    if (video) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) video.pause();
        video.addEventListener('play', showVideoState);
        video.addEventListener('pause', showVideoState);
        videoToggle?.addEventListener('click', () => {
            if (video.paused) video.play().catch(showVideoState); else video.pause();
            showVideoState();
        });
        showVideoState();
    }
})();
