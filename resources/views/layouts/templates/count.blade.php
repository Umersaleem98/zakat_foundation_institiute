<style>
/* ===============================
   Counter Section
=================================*/
.counter-section {
    position: relative;
    padding: 100px 0;
    background: url('{{ asset("templates/img/count-banner/count.png") }}') center center/cover no-repeat;
    overflow: hidden;
}

/* Dark Overlay */
.counter-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        135deg,
        rgba(0, 96, 140, 0.88),
        rgba(84, 120, 147, 0.82)
    );
}

/* Content */
.counter-section .container {
    position: relative;
    z-index: 2;
}

/* Heading */
.counter-heading {
    margin-bottom: 70px;
}

.counter-heading h1 {
    font-size: 48px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 20px;
}

.counter-heading p {
    max-width: 760px;
    margin: auto;
    color: rgba(255,255,255,0.85);
    font-size: 17px;
    line-height: 1.8;
}

/* Counter Cards */
.counter-card {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.18);
    backdrop-filter: blur(2px);
    border-radius: 24px;
    padding: 45px 25px;
    text-align: center;
    transition: all .35s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

/* Hover Effect */
.counter-card:hover {
    transform: translateY(-10px);
    background: rgba(255,255,255,0.18);
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
}

/* Icon */
.counter-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 25px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
}

.counter-icon i {
    font-size: 34px;
    color: #81B294;
}

/* Counter Number */
.counter-card h2 {
    font-size: 52px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 10px;
}

/* Text */
.counter-card p {
    color: rgba(255,255,255,0.9);
    margin: 0;
    font-size: 17px;
    font-weight: 500;
}

/* Responsive */
@media(max-width:768px){

    .counter-section{
        padding: 70px 0;
    }

    .counter-heading h1{
        font-size: 34px;
    }

    .counter-card h2{
        font-size: 40px;
    }
}
</style>


<section class="counter-section">

    <div class="container">

        <!-- Heading -->
        <div class="row">
            <div class="col-lg-10 mx-auto text-center counter-heading">

                <h1>
                    ZFI Global Footprint
                </h1>

                <p>
                    Bringing together students and alumni from around the world,
                    ZFI continues to create a diverse international network focused
                    on leadership, education, and humanitarian impact.
                </p>

            </div>
        </div>


        <!-- Counter Cards -->
        <div class="row g-4">

            <!-- Countries -->
            <div class="col-lg-4 col-md-6">
                <div class="counter-card">

                    <div class="counter-icon">
                        <i class="bi bi-globe2"></i>
                    </div>

                    <h2 class="counter" data-target="20">0</h2>

                    <p>Countries</p>

                </div>
            </div>


            <!-- Current Enrolled -->
            <div class="col-lg-4 col-md-6">
                <div class="counter-card">

                    <div class="counter-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <h2 class="counter" data-target="42">0</h2>

                    <p>Current Enrolled</p>

                </div>
            </div>


            <!-- Alumni -->
            <div class="col-lg-4 col-md-6">
                <div class="counter-card">

                    <div class="counter-icon">
                        <i class="bi bi-award-fill"></i>
                    </div>

                    <h2 class="counter" data-target="45">0</h2>

                    <p>Alumni</p>

                </div>
            </div>

        </div>

    </div>

</section>


<script>
document.addEventListener("DOMContentLoaded", () => {

    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {

        const target = +counter.getAttribute('data-target');
        let count = 0;

        const updateCounter = () => {

            const increment = target / 100;

            if (count < target) {

                count += increment;

                counter.innerText = Math.ceil(count);

                requestAnimationFrame(updateCounter);

            } else {

                counter.innerText = target + "+";
            }
        };

        updateCounter();
    });

});
</script>