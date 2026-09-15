<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const filters =
            document.querySelectorAll(
                '.zfi-success-filter'
            );

        const stories =
            document.querySelectorAll(
                '.zfi-success-item'
            );


        filters.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        const filter =
                            this.dataset.filter;


                        filters.forEach(
                            function (item) {
                                item.classList.remove(
                                    'active'
                                );
                            }
                        );


                        this.classList.add(
                            'active'
                        );


                        stories.forEach(
                            function (story) {

                                const type =
                                    story.dataset.type;


                                if (
                                    filter === 'all' ||
                                    filter === type
                                ) {
                                    story.classList.remove(
                                        'zfi-hidden'
                                    );
                                } else {
                                    story.classList.add(
                                        'zfi-hidden'
                                    );
                                }
                            }
                        );
                    }
                );
            }
        );
    }
);

</script>
