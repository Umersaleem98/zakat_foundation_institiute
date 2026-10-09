<script>
document.addEventListener(
            'DOMContentLoaded',
            function() {

                const tabs =
                    document.querySelectorAll(
                        '.zfi-year-tab'
                    );


                const panels =
                    document.querySelectorAll(
                        '.zfi-year-panel'
                    );



                tabs.forEach(
                    function(tab) {

                        tab.addEventListener(
                            'click',
                            function() {


                                /* =========================================
                                   REMOVE EXISTING ACTIVE STATE
                                ========================================== */

                                tabs.forEach(
                                    function(currentTab) {

                                        currentTab.classList.remove(
                                            'is-active'
                                        );


                                        currentTab.setAttribute(
                                            'aria-selected',
                                            'false'
                                        );

                                    }
                                );


                                panels.forEach(
                                    function(panel) {

                                        panel.classList.remove(
                                            'is-active'
                                        );

                                    }
                                );



                                /* =========================================
                                   ACTIVATE SELECTED TAB
                                ========================================== */

                                this.classList.add(
                                    'is-active'
                                );


                                this.setAttribute(
                                    'aria-selected',
                                    'true'
                                );



                                /* =========================================
                                   ACTIVATE CORRESPONDING PANEL
                                ========================================== */

                                const targetPanel =
                                    document.getElementById(
                                        this.dataset.year
                                    );


                                if (targetPanel) {

                                    targetPanel.classList.add(
                                        'is-active'
                                    );

                                }

                            }
                        );

                    }
                );

            }
        );
</script>
