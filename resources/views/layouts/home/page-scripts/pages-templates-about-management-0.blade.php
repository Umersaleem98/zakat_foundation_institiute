<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        let activeModal = null;
        let previousFocusedElement = null;


        /*
        |--------------------------------------------------------------------------
        | OPEN MODAL
        |--------------------------------------------------------------------------
        */

        function openProfileModal(modalId) {

            if (!modalId) {
                return;
            }

            const modal =
                document.getElementById(modalId);

            if (!modal) {
                return;
            }

            previousFocusedElement =
                document.activeElement;

            activeModal = modal;

            modal.classList.add('is-open');

            modal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.classList.add(
                'zfi-profile-modal-open'
            );


            const scrollArea =
                modal.querySelector(
                    '.zfi-modal-scroll'
                );

            if (scrollArea) {
                scrollArea.scrollTop = 0;
            }


            const panel =
                modal.querySelector(
                    '.zfi-profile-modal-panel'
                );

            if (panel) {

                window.setTimeout(
                    function () {
                        panel.focus();
                    },
                    30
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | CLOSE MODAL
        |--------------------------------------------------------------------------
        */

        function closeProfileModal(modal) {

            if (!modal) {
                return;
            }

            modal.classList.remove(
                'is-open'
            );

            modal.setAttribute(
                'aria-hidden',
                'true'
            );

            document.body.classList.remove(
                'zfi-profile-modal-open'
            );

            activeModal = null;


            if (
                previousFocusedElement &&
                typeof previousFocusedElement.focus === 'function'
            ) {

                previousFocusedElement.focus();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | CLICK EVENTS
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'click',
            function (event) {

                const openButton =
                    event.target.closest(
                        '[data-profile-open]'
                    );

                if (openButton) {

                    event.preventDefault();

                    openProfileModal(
                        openButton.dataset.profileModal
                    );

                    return;
                }


                const closeButton =
                    event.target.closest(
                        '[data-profile-close]'
                    );

                if (closeButton) {

                    const modal =
                        closeButton.closest(
                            '.zfi-profile-modal'
                        );

                    closeProfileModal(modal);

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | KEYBOARD EVENTS
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'keydown',
            function (event) {

                /*
                |--------------------------------------------------------------------------
                | ESCAPE
                |--------------------------------------------------------------------------
                */

                if (
                    event.key === 'Escape' &&
                    activeModal
                ) {

                    event.preventDefault();

                    closeProfileModal(
                        activeModal
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | FOCUS TRAP
                |--------------------------------------------------------------------------
                */

                if (
                    event.key === 'Tab' &&
                    activeModal
                ) {

                    const focusable =
                        Array.from(
                            activeModal.querySelectorAll(
                                `
                                a[href],
                                button:not([disabled]),
                                [tabindex]:not([tabindex="-1"])
                                `
                            )
                        ).filter(
                            function (element) {

                                return (
                                    element.offsetWidth > 0 ||
                                    element.offsetHeight > 0
                                );

                            }
                        );


                    if (!focusable.length) {
                        return;
                    }


                    const first =
                        focusable[0];

                    const last =
                        focusable[
                            focusable.length - 1
                        ];


                    if (
                        event.shiftKey &&
                        document.activeElement === first
                    ) {

                        event.preventDefault();

                        last.focus();

                    } else if (
                        !event.shiftKey &&
                        document.activeElement === last
                    ) {

                        event.preventDefault();

                        first.focus();

                    }

                }

            }
        );

    }
);
</script>
