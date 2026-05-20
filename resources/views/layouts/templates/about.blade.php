<style>
/* Hero Section */
.hero-section {
    padding: 90px 0;
    background: #f8fbff;
}

/* Feature Cards */
.feature-card {
    background: #fff;
    padding: 40px 30px;
    border-radius: 20px;
    height: 100%;
    transition: all .35s ease;
    border-top: 4px solid #00608C;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 18px 40px rgba(0,96,140,0.15);
}

.feature-icon {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: rgba(0,96,140,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
}

.feature-icon i {
    font-size: 32px;
    color: #00608C;
}

.feature-content h3 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 15px;
    color: #111;
}

.feature-content p {
    color: #666;
    line-height: 1.8;
    margin: 0;
    font-size: 15px;
}

/* Event Box */
.event-box {
    margin-top: 70px;
    background: linear-gradient(135deg, #00608C, #0088c2);
    border-radius: 22px;
    padding: 35px;
    color: #fff;
    overflow: hidden;
    transition: .3s;
}

.event-box:hover {
    transform: translateY(-5px);
}

.event-date {
    width: 90px;
    height: 90px;
    border-radius: 18px;
    background: rgba(255,255,255,0.15);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.event-date .day {
    font-size: 32px;
    font-weight: 700;
    line-height: 1;
}

.event-date .month {
    font-size: 14px;
    letter-spacing: 2px;
}

.btn-event {
    background: #81B294;
    color: #111;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: .3s;
    display: inline-block;
}

.btn-event:hover {
    background: #fff;
    color: #00608C;
}

.countdown {
    display: block;
    margin-top: 12px;
    font-size: 14px;
    opacity: .9;
}
</style>


<section class="hero-section">

    <div class="container">

        <!-- Cards Row -->
        <div class="row g-4">

            <!-- Mission -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>

                    <div class="feature-content">
                        <h3>Mission</h3>

                        <p>
                            Our mission is to provide solution-oriented education that empowers humanitarian leaders
                            with professional skills, specialized knowledge, and global collaboration opportunities.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Vision -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-eye"></i>
                    </div>

                    <div class="feature-content">
                        <h3>Vision</h3>

                        <p>
                            We envision a diverse global community creating sustainable and socially responsive
                            initiatives that inspire compassion, inclusion, and positive global change.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Motivation -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-heart"></i>
                    </div>

                    <div class="feature-content">
                        <h3>Motivation</h3>

                        <p>
                            No individual should suffer from preventable poverty, hunger, or displacement when the
                            world has the resources, knowledge, and ability to respond effectively.
                        </p>
                    </div>

                </div>
            </div>

        </div>


        <!-- Upcoming Event -->
        <div class="event-box mt-5">

            <div class="row align-items-center gy-4">

                <!-- Date -->
                <div class="col-lg-2 text-center">
                    <div class="event-date mx-auto">
                        <span class="day">15</span>
                        <span class="month">NOV</span>
                    </div>
                </div>

                <!-- Info -->
                <div class="col-lg-7">
                    <h3 class="fw-bold mb-3">
                        Spring Semester Open House
                    </h3>

                    <p class="mb-0">
                        Join us to explore campus facilities, connect with faculty members,
                        and discover scholarship opportunities for future leaders.
                    </p>
                </div>

                <!-- Action -->
                <div class="col-lg-3 text-lg-end text-center">
                    <a href="#" class="btn-event">
                        RSVP Now
                    </a>

                    <span class="countdown">
                        Starts in 3 weeks
                    </span>
                </div>

            </div>

        </div>

    </div>

</section>