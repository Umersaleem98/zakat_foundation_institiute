<style>
.partners-section{
    padding: 90px 0;
    background: #f8fbff;
}

.partner-card{
    background: #fff;
    border-radius: 20px;
    padding: 40px 25px;
    transition: .3s;
    height: 100%;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}

.partner-card:hover{
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(0,96,140,0.12);
}

.partner-card img{
    max-height: 90px;
    object-fit: contain;
    filter: grayscale(100%);
    transition: .3s;
}

.partner-card:hover img{
    filter: grayscale(0%);
}
</style>


<section class="partners-section">

    <div class="container">

        <!-- Heading -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">

                <h2 class="fw-bold mb-3 text-dark">
                    Our Partners
                </h2>

                <p class="text-muted mb-0">
                    We proudly collaborate with trusted organizations and partners
                    who share our commitment to education, leadership, and global impact.
                </p>

            </div>
        </div>


        <!-- Partners -->
        <div class="row g-4 justify-content-center">

        

            <!-- Partner 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="partner-card text-center d-flex align-items-center justify-content-center">

                    <img src="{{ asset('templates/img/partners/zfi_usa.jpg') }}"
                         class="img-fluid"
                         alt="Lilly Family">

                </div>
            </div>


            <!-- Partner 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="partner-card text-center d-flex align-items-center justify-content-center">

                    <img src="{{ asset('templates/img/partners/lilly_family.jpg') }}"
                         class="img-fluid"
                         alt="CMP Logo">

                </div>
            </div>

        </div>

    </div>

</section>