@include('layouts.templates.head')


<body class="index-page">

    @include('layouts.templates.header')


<main class="main py-5" style="background:#f4f7fb; min-height:100vh;">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                <!-- Header -->
                <div class="text-center py-5"
                    style="background:linear-gradient(135deg,#0b3c6f,#145ea8);">

                    <!-- Logo -->
                    <img src="{{ asset('assets/img/zfi-logo.png') }}"
                        alt="ZFI Logo"
                        class="mb-3"
                        style="height:90px;">

                    <h2 class="text-white fw-bold mb-2">
                        Zakat Foundation Institute
                    </h2>

                    <p class="text-light mb-0">
                        M.A / Graduate Certificate Application Form
                    </p>

                </div>

                <div class="card-body p-5">

                    <form action="{{ route('gc-application.store') }}" method="POST">

                        @csrf

                        <!-- ========================= -->
                        <!-- Personal Information -->
                        <!-- ========================= -->

                        <h5 class="fw-bold mb-4 border-bottom pb-2">
                            Personal Information
                        </h5>

                        <div class="row g-4">

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="first_name"
                                        name="first_name"
                                        placeholder="First Name"
                                        required>
                                    <label>First Name *</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="middle_name"
                                        name="middle_name"
                                        placeholder="Middle Name">
                                    <label>Middle Name</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="last_name"
                                        name="last_name"
                                        placeholder="Last Name"
                                        required>
                                    <label>Last Name *</label>
                                </div>
                            </div>

                        </div>

                        <!-- ========================= -->
                        <!-- Contact -->
                        <!-- ========================= -->

                        <h5 class="fw-bold mt-5 mb-4 border-bottom pb-2">
                            Contact Information
                        </h5>

                        <div class="row g-4">

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input
                                        type="email"
                                        class="form-control"
                                        name="email"
                                        placeholder="Email"
                                        required>
                                    <label>Email *</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input
                                        type="email"
                                        class="form-control"
                                        name="confirm_email"
                                        placeholder="Confirm Email"
                                        required>
                                    <label>Confirm Email *</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input
                                        type="tel"
                                        class="form-control"
                                        name="phone"
                                        placeholder="Phone">
                                    <label>Phone Number</label>
                                </div>

                                <small class="text-muted">
                                    Use for text messaging (US/Canada only)
                                </small>

                            </div>

                        </div>

                        <!-- ========================= -->
                        <!-- Address -->
                        <!-- ========================= -->

                        <h5 class="fw-bold mt-5 mb-4 border-bottom pb-2">
                            Address Information
                        </h5>

                        <div class="row g-4">

                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="street"
                                        placeholder="Street">
                                    <label>Street Address</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="street2"
                                        placeholder="Street">
                                    <label>Apartment / Suite</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="city"
                                        placeholder="City">
                                    <label>City</label>
                                </div>
                            </div>

                            <div class="col-md-4">

                                <div class="form-floating">

                                    <select
                                        class="form-select"
                                        name="state">

                                        <option value="">Choose State</option>
                                        <option>Alabama</option>
                                        <option>California</option>
                                        <option>Florida</option>
                                        <option>Illinois</option>
                                        <option>New York</option>
                                        <option>Texas</option>

                                    </select>

                                    <label>State</label>

                                </div>

                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="zip"
                                        placeholder="ZIP">
                                    <label>ZIP Code</label>
                                </div>
                            </div>

                            <div class="col-md-12">

                                <div class="form-floating">

                                    <select
                                        class="form-select"
                                        name="country">

                                        <option selected>
                                            United States of America
                                        </option>

                                        <option>Canada</option>

                                    </select>

                                    <label>Country</label>

                                </div>

                            </div>

                        </div>

                        <!-- ========================= -->
                        <!-- Program -->
                        <!-- ========================= -->

                        <h5 class="fw-bold mt-5 mb-4 border-bottom pb-2">
                            Academic Information
                        </h5>

                        <div class="row g-4">

                            <div class="col-md-6">

                                <div class="form-floating">

                                    <select
                                        class="form-select"
                                        name="program">

                                        <option value="">
                                            Select Program
                                        </option>

                                        <option>
                                            Graduate Certificate
                                        </option>

                                        <option>
                                            Master of Arts
                                        </option>

                                    </select>

                                    <label>Program</label>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-floating">

                                    <select
                                        class="form-select"
                                        name="entrance_term">

                                        <option value="">Select Term</option>

                                        <option>Spring</option>

                                        <option>Summer</option>

                                        <option>Fall</option>

                                        <option>Winter</option>

                                    </select>

                                    <label>Entrance Term</label>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-floating">

                                    <select
                                        class="form-select"
                                        name="enrollment">

                                        <option>
                                            Full Time
                                        </option>

                                        <option>
                                            Part Time
                                        </option>

                                    </select>

                                    <label>Enrollment</label>

                                </div>

                            </div>

                        </div>

                        <!-- Button -->

                        <div class="text-center mt-5">

                            <button
                                class="btn btn-lg px-5 rounded-pill"
                                style="background:#145ea8;color:white;">

                                Submit Application

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</main>



    @include('layouts.templates.footer')
    @include('layouts.templates.script')

</body>
