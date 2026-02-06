<style>
/* Partners Section */
.partners-section {
    padding: 100px 0;
    background: #f8f9fa;
}

/* Section Heading */
.partners-heading h2 {
    font-weight: 700;
    color: #005399;
}

.partners-heading p {
    max-width: 700px;
    margin: 0 auto 50px;
    color: #555;
}

/* Partner Card */
.partner-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: all 0.35s ease;
    height: 100%;
}

.partner-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,83,153,0.2);
}

/* Partner Image */
.partner-card img {
    max-height: 80px;
    object-fit: contain;
    filter: grayscale(100%);
    transition: all 0.3s ease;
}

.partner-card:hover img {
    filter: grayscale(0%);
}

/* Optional Title */
.partner-card h5 {
    margin-top: 20px;
    font-size: 18px;
    font-weight: 600;
    color: #333;
}
</style>

<section class="partners-section">
    <div class="container">

        <!-- Heading -->
        <div class="row partners-heading text-center">
            <div class="col-12">
                <h1 class="fw-bold">Our Partners</h1>
                <p>
                    We proudly collaborate with trusted partners and organizations
                    who share our vision for excellence and innovation.
                </p>
            </div>
        </div>

        <!-- Partner Cards -->
        <div class="row g-4 text-center">

            <!-- Partner 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="partner-card">
                    <img src="templates/assets/img/partners/zfi_usa.jpg" class="img-fluid" alt="Partner 1">
                    {{-- <h5>Partner Name One</h5> --}}
                </div>
            </div>

            <!-- Partner 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="partner-card">
                    <img src="templates/assets/img/partners/lilly_family.jpg" class="img-fluid" alt="Partner 2">
                    {{-- <h5>Partner Name Two</h5> --}}
                </div>
            </div>

            <!-- Partner 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="partner-card">
                    <img src="templates/assets/img/partners/CMP-logo.png" class="img-fluid" alt="Partner 3">
                    {{-- <h5>Partner Name Three</h5> --}}
                </div>
            </div>

        </div>

    </div>
</section>
