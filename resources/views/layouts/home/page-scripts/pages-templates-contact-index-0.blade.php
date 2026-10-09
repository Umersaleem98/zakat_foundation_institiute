<script>
document.addEventListener(
            'DOMContentLoaded',
            function() {

                const message =
                    document.getElementById(
                        'message'
                    );


                const counter =
                    document.getElementById(
                        'zfi-message-count'
                    );


                if (
                    message &&
                    counter
                ) {

                    function updateMessageCount() {

                        counter.textContent =
                            String(
                                message.value.length
                            );

                    }


                    message.addEventListener(
                        'input',
                        updateMessageCount
                    );


                    updateMessageCount();

                }

            }
        );
</script>
