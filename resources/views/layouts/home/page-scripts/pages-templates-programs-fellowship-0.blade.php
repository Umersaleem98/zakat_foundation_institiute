<script>
document.addEventListener('DOMContentLoaded', function () {

        const tabs =
            document.querySelectorAll('.zfi-path-tab');

        const panels =
            document.querySelectorAll('.zfi-path-panel');


        tabs.forEach(function (tab) {

            tab.addEventListener('click', function () {


                tabs.forEach(function (currentTab) {

                    currentTab.classList.remove('is-active');

                    currentTab.setAttribute(
                        'aria-selected',
                        'false'
                    );

                });


                panels.forEach(function (panel) {

                    panel.classList.remove('is-active');

                });


                this.classList.add('is-active');

                this.setAttribute(
                    'aria-selected',
                    'true'
                );


                const target =
                    document.getElementById(
                        this.dataset.path
                    );


                if (target) {
                    target.classList.add('is-active');
                }

            });

        });

    });
</script>
