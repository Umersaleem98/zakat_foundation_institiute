<style>
.footer{
    background: #004C8B;
    color: rgba(255,255,255,0.8);
    padding-top: 90px;
}

.footer-logo{
    max-height: 70px;
    margin-bottom: 25px;
}

.footer-title{
    color: #fff;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 25px;
}

.footer-text{
    line-height: 1.8;
    margin-bottom: 25px;
}

.footer-links a{
    display: block;
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    margin-bottom: 14px;
    transition: .3s;
}

.footer-links a:hover{
    color: #81B294;
    padding-left: 5px;
}

.footer-social a{
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    transition: .3s;
    text-decoration: none;
}

.footer-social a:hover{
    background: #81B294;
    color: #111;
    transform: translateY(-3px);
}

.footer-contact p{
    margin-bottom: 18px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.footer-contact i{
    color: #81B294;
    margin-top: 5px;
}

.footer-bottom{
    border-top: 1px solid rgba(255,255,255,0.1);
    margin-top: 60px;
    padding: 25px 0;
}

.footer-bottom p{
    margin: 0;
    color: rgba(255,255,255,0.7);
}
</style>


<!-- Footer Start -->
<footer class="footer">

    <div class="container">

        <div class="row g-5">

            <!-- Logo & About -->
            <div class="col-lg-3 col-md-6">

                <img src="{{ asset('templates/img/logo/logo.png') }}"
                     class="img-fluid footer-logo"
                     alt="Logo">

                <p class="footer-text">
                    Empowering future humanitarian leaders through education,
                    innovation, and global collaboration.
                </p>

                <div class="footer-social">

                    <a href="#">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <a href="#">
                        <i class="fab fa-twitter"></i>
                    </a>

                    <a href="#">
                        <i class="fab fa-linkedin-in"></i>
                    </a>

                    <a href="#">
                        <i class="fab fa-youtube"></i>
                    </a>

                </div>

            </div>


            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6">

                <h4 class="footer-title">
                    Quick Links
                </h4>

                <div class="footer-links">

                    <a href="#">About Us</a>

                    <a href="#">Admissions</a>

                    <a href="#">Scholarships</a>

                    <a href="#">Events</a>

                    <a href="#">Contact Us</a>

                </div>

            </div>


            <!-- Programs -->
            <div class="col-lg-3 col-md-6">

                <h4 class="footer-title">
                    Programs
                </h4>

                <div class="footer-links">

                    <a href="#">Graduate Certificate</a>

                    <a href="#">Master Programs</a>

                    <a href="#">Leadership Training</a>

                    <a href="#">Research Programs</a>

                    <a href="#">Online Learning</a>

                </div>

            </div>


            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">

                <h4 class="footer-title">
                    Contact Info
                </h4>

                <div class="footer-contact">

                    <p>
                        <i class="fa fa-map-marker-alt"></i>
                        Chicago, Illinois, USA
                    </p>

                    <p>
                        <i class="fa fa-phone-alt"></i>
                        +1 234 567 890
                    </p>

                    <p>
                        <i class="fa fa-envelope"></i>
                        info@example.com
                    </p>

                </div>

            </div>

        </div>


        <!-- Footer Bottom -->
        <div class="footer-bottom">

            <div class="row align-items-center">

                <div class="col-md-6 text-center text-md-start">
                    <p>
                        © 2026 ZFI. All Rights Reserved.
                    </p>
                </div>

                <div class="col-md-6 text-center text-md-end">

                    <div class="footer-links d-inline-flex gap-4">

                        <a href="#">Privacy Policy</a>

                        <a href="#">Terms</a>

                        <a href="#">Support</a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</footer>
<!-- Footer End -->
