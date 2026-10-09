<script>
document.addEventListener('DOMContentLoaded', function() {

            const tabs =
                document.querySelectorAll('.zfi-training-tab');

            const panels =
                document.querySelectorAll('.zfi-training-panel');


            function activateTrainingTab(selectedTab) {

                const targetId =
                    selectedTab.dataset.trainingTab;


                tabs.forEach(function(tab) {

                    const isSelected =
                        tab === selectedTab;


                    tab.classList.toggle(
                        'is-active',
                        isSelected
                    );


                    tab.setAttribute(
                        'aria-selected',
                        isSelected ? 'true' : 'false'
                    );


                    tab.setAttribute(
                        'tabindex',
                        isSelected ? '0' : '-1'
                    );

                });


                panels.forEach(function(panel) {

                    const isSelected =
                        panel.id === targetId;


                    panel.classList.toggle(
                        'is-active',
                        isSelected
                    );


                    panel.hidden = !isSelected;

                });

            }


            tabs.forEach(function(tab, index) {

                tab.addEventListener(
                    'click',
                    function() {

                        activateTrainingTab(tab);

                    }
                );


                tab.addEventListener(
                    'keydown',
                    function(event) {

                        if (
                            event.key !== 'ArrowLeft' &&
                            event.key !== 'ArrowRight'
                        ) {
                            return;
                        }


                        event.preventDefault();


                        const direction =
                            event.key === 'ArrowRight' ?
                            1 :
                            -1;


                        const nextIndex =
                            (
                                index +
                                direction +
                                tabs.length
                            ) % tabs.length;


                        activateTrainingTab(
                            tabs[nextIndex]
                        );


                        tabs[nextIndex].focus();

                    }
                );

            });

        });
</script>
