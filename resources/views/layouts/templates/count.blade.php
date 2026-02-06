
<style>
/* Counter Section */
.counter-section {
    min-height: 100vh;
    padding: 100px 0;
    background: url('templates/assets/img/count.png') no-repeat center center / cover;
    position: relative;
    display: flex;
    align-items: center;
}

/* BLUE Overlay */
.counter-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 83, 153, 0.75); /* #005399 */
}

/* Content above overlay */
.counter-section .container {
    position: relative;
    z-index: 2;
}

/* Transparent Card */
.counter-card {
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 40px 20px;
    border-radius: 12px;
    backdrop-filter: blur(6px);
    transition: transform 0.3s ease;
    border-left: 4px solid #81B294;
}

.counter-card:hover {
    transform: translateY(-8px);
}

/* Counter Number */
.counter-card h2 {
    font-size: 48px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 10px;
}

/* Title */
.counter-card p {
    color: #e6e6e6;
    font-size: 16px;
    margin: 0;
}

/* Section heading */
.counter-heading h1 {
    font-weight: 700;
}

.counter-heading p {
    max-width: 700px;
    margin: 0 auto 40px;
    color: #f1f1f1;
}
</style>


<section class="counter-section">
    <div class="container">

        <!-- Heading -->
        <div class="row mb-5 counter-heading">
            <div class="col-12 text-center text-light">
                <h1 class="text-light text-bold">ZFI Global Footprint</h1>
                <p>
                    From every corner of the globe, ZFI alumni and current enrolled students unite in diversity.
                    See where they're all from in this vibrant infographic!
                </p>
            </div>
        </div>

        <!-- Counters -->
        <div class="row text-center g-4">

            <div class="col-md-4 col-sm-6">
                <div class="counter-card">
                    <h2 class="counter" data-target="20">0</h2>
                    <p>Countries</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="counter-card">
                    <h2 class="counter" data-target="42">0</h2>
                    <p>Current Enrolled</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="counter-card">
                    <h2 class="counter" data-target="45">0</h2>
                    <p>Alumni</p>
                </div>
            </div>

        </div>

    </div>
</section>

<script>
const counters = document.querySelectorAll('.counter');
const speed = 200;

counters.forEach(counter => {
    const target = +counter.dataset.target;
    let count = 0;

    const updateCount = () => {
        const increment = target / speed;

        if (count < target) {
            count += increment;
            counter.innerText = Math.ceil(count);
            setTimeout(updateCount, 20);
        } else {
            counter.innerText = target;
        }
    };

    updateCount();
});
</script>

