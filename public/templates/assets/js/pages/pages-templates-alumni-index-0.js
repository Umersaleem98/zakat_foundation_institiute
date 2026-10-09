document.addEventListener(
        'DOMContentLoaded',
        function () {

            const slider =
                document.getElementById(
                    'zfiAlumniSlider'
                );


            const viewport =
                document.getElementById(
                    'zfiAlumniViewport'
                );


            const track =
                document.getElementById(
                    'zfiAlumniTrack'
                );


            const slides =
                Array.from(
                    document.querySelectorAll(
                        '[data-zfi-alumni-slide]'
                    )
                );


            const dots =
                Array.from(
                    document.querySelectorAll(
                        '[data-zfi-alumni-dot]'
                    )
                );


            const previousButton =
                document.getElementById(
                    'zfiAlumniPrevious'
                );


            const nextButton =
                document.getElementById(
                    'zfiAlumniNext'
                );


            const pauseButton =
                document.getElementById(
                    'zfiAlumniPause'
                );


            const counter =
                document.getElementById(
                    'zfiAlumniCurrent'
                );


            const progress =
                document.getElementById(
                    'zfiAlumniProgress'
                );


            if (
                !slider ||
                !viewport ||
                !track ||
                !slides.length
            ) {
                return;
            }


            const totalSlides =
                slides.length;


            const autoPlayDelay =
                9000;


            let currentIndex =
                0;


            let timer =
                null;


            let manuallyPaused =
                false;


            let touchStartX =
                0;


            let touchEndX =
                0;


            function formatNumber(number) {

                return String(number)
                    .padStart(
                        2,
                        '0'
                    );

            }


            function updateCounter() {

                if (!counter) {
                    return;
                }


                counter.textContent =
                    formatNumber(
                        currentIndex + 1
                    );

            }


            function updateProgress() {

                if (!progress) {
                    return;
                }


                const percentage =
                    (
                        (currentIndex + 1) /
                        totalSlides
                    ) * 100;


                progress.style.width =
                    percentage + '%';

            }


            function updateSlides() {

                slides.forEach(
                    function (
                        slide,
                        index
                    ) {

                        slide.setAttribute(
                            'aria-hidden',
                            index === currentIndex
                                ? 'false'
                                : 'true'
                        );

                    }
                );


                dots.forEach(
                    function (
                        dot,
                        index
                    ) {

                        const active =
                            index === currentIndex;


                        dot.classList.toggle(
                            'is-active',
                            active
                        );


                        dot.setAttribute(
                            'aria-current',
                            active
                                ? 'true'
                                : 'false'
                        );

                    }
                );

            }


            function resetStoryScroll() {

                const currentSlide =
                    slides[currentIndex];


                if (!currentSlide) {
                    return;
                }


                const storyArea =
                    currentSlide.querySelector(
                        '.zfi-alumni-story-scroll'
                    );


                if (storyArea) {

                    storyArea.scrollTop =
                        0;

                }

            }


            function goToSlide(
                index,
                restart = true
            ) {

                if (index < 0) {

                    currentIndex =
                        totalSlides - 1;

                }
                else if (
                    index >= totalSlides
                ) {

                    currentIndex =
                        0;

                }
                else {

                    currentIndex =
                        index;

                }


                track.style.transform =
                    'translate3d(' +
                    (
                        currentIndex *
                        -100
                    ) +
                    '%, 0, 0)';


                updateCounter();

                updateProgress();

                updateSlides();

                resetStoryScroll();


                if (
                    restart &&
                    !manuallyPaused
                ) {

                    restartAutoPlay();

                }

            }


            function nextSlide(
                restart = true
            ) {

                if (
                    totalSlides <= 1
                ) {
                    return;
                }


                goToSlide(
                    currentIndex + 1,
                    restart
                );

            }


            function previousSlide() {

                if (
                    totalSlides <= 1
                ) {
                    return;
                }


                goToSlide(
                    currentIndex - 1
                );

            }


            function startAutoPlay() {

                if (
                    totalSlides <= 1 ||
                    manuallyPaused
                ) {
                    return;
                }


                stopAutoPlay();


                timer =
                    window.setInterval(
                        function () {

                            nextSlide(
                                false
                            );

                        },
                        autoPlayDelay
                    );

            }


            function stopAutoPlay() {

                if (!timer) {
                    return;
                }


                window.clearInterval(
                    timer
                );


                timer =
                    null;

            }


            function restartAutoPlay() {

                stopAutoPlay();

                startAutoPlay();

            }


            if (previousButton) {

                previousButton.addEventListener(
                    'click',
                    previousSlide
                );

            }


            if (nextButton) {

                nextButton.addEventListener(
                    'click',
                    function () {

                        nextSlide();

                    }
                );

            }


            dots.forEach(
                function (dot) {

                    dot.addEventListener(
                        'click',
                        function () {

                            const index =
                                Number(
                                    this.dataset
                                        .zfiAlumniDot
                                );


                            if (
                                Number.isInteger(
                                    index
                                )
                            ) {

                                goToSlide(
                                    index
                                );

                            }

                        }
                    );

                }
            );


            function updatePauseButton() {

                if (!pauseButton) {
                    return;
                }


                const icon =
                    pauseButton.querySelector(
                        'i'
                    );


                const text =
                    pauseButton.querySelector(
                        'span'
                    );


                if (manuallyPaused) {

                    pauseButton.setAttribute(
                        'aria-label',
                        'Play alumni slider'
                    );


                    if (icon) {

                        icon.className =
                            'fa fa-play';

                    }


                    if (text) {

                        text.textContent =
                            'Play';

                    }

                }
                else {

                    pauseButton.setAttribute(
                        'aria-label',
                        'Pause alumni slider'
                    );


                    if (icon) {

                        icon.className =
                            'fa fa-pause';

                    }


                    if (text) {

                        text.textContent =
                            'Pause';

                    }

                }

            }


            if (pauseButton) {

                pauseButton.addEventListener(
                    'click',
                    function () {

                        manuallyPaused =
                            !manuallyPaused;


                        if (manuallyPaused) {

                            stopAutoPlay();

                        }
                        else {

                            startAutoPlay();

                        }


                        updatePauseButton();

                    }
                );

            }


            slider.addEventListener(
                'keydown',
                function (event) {

                    if (
                        event.key ===
                        'ArrowRight'
                    ) {

                        event.preventDefault();

                        nextSlide();

                    }


                    if (
                        event.key ===
                        'ArrowLeft'
                    ) {

                        event.preventDefault();

                        previousSlide();

                    }

                }
            );


            slider.addEventListener(
                'mouseenter',
                function () {

                    if (
                        !manuallyPaused
                    ) {

                        stopAutoPlay();

                    }

                }
            );


            slider.addEventListener(
                'mouseleave',
                function () {

                    if (
                        !manuallyPaused
                    ) {

                        startAutoPlay();

                    }

                }
            );


            slider.addEventListener(
                'focusin',
                function () {

                    if (
                        !manuallyPaused
                    ) {

                        stopAutoPlay();

                    }

                }
            );


            slider.addEventListener(
                'focusout',
                function (event) {

                    if (
                        !manuallyPaused &&
                        !slider.contains(
                            event.relatedTarget
                        )
                    ) {

                        startAutoPlay();

                    }

                }
            );


            viewport.addEventListener(
                'touchstart',
                function (event) {

                    if (
                        !event.touches ||
                        !event.touches.length
                    ) {
                        return;
                    }


                    touchStartX =
                        event.touches[0]
                            .clientX;


                    touchEndX =
                        touchStartX;

                },
                {
                    passive: true
                }
            );


            viewport.addEventListener(
                'touchmove',
                function (event) {

                    if (
                        !event.touches ||
                        !event.touches.length
                    ) {
                        return;
                    }


                    touchEndX =
                        event.touches[0]
                            .clientX;

                },
                {
                    passive: true
                }
            );


            viewport.addEventListener(
                'touchend',
                function () {

                    const distance =
                        touchEndX -
                        touchStartX;


                    const minimumDistance =
                        55;


                    if (
                        Math.abs(distance) <
                        minimumDistance
                    ) {
                        return;
                    }


                    if (distance < 0) {

                        nextSlide();

                    }
                    else {

                        previousSlide();

                    }

                },
                {
                    passive: true
                }
            );


            document.addEventListener(
                'visibilitychange',
                function () {

                    if (
                        document.hidden
                    ) {

                        stopAutoPlay();

                    }
                    else if (
                        !manuallyPaused
                    ) {

                        startAutoPlay();

                    }

                }
            );


            if (
                totalSlides === 1
            ) {

                if (previousButton) {

                    previousButton.disabled =
                        true;

                }


                if (nextButton) {

                    nextButton.disabled =
                        true;

                }


                stopAutoPlay();

            }


            const reduceMotion =
                window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                );


            if (
                reduceMotion.matches
            ) {

                manuallyPaused =
                    true;


                stopAutoPlay();

            }


            goToSlide(
                0,
                false
            );


            updatePauseButton();


            if (
                !manuallyPaused
            ) {

                startAutoPlay();

            }

        }
    );