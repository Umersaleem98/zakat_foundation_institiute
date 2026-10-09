@include('layouts.home.head', ['pageStyle' => 'pages-templates-contact-index.css'])

<title>Contact Us | Zakat Foundation Institute</title>






</head>
<body class="zfi-site">

    @include('layouts.home.header')
    


    <main id="main-content">

        {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

        @include('layouts.home.page-header', ['page' => 'contact-index'])



        {{-- =========================================================
         CONTACT INFORMATION
    ========================================================== --}}

        <section class="zfi-section zfi-bg-white">

            <div class="container">


                <div class="zfi-section-heading">

                    


                    <h2 class="zfi-section-title">
                        Start a Conversation With ZFI
                    </h2>


                    <p class="zfi-section-description">
                        Contact our team directly or complete the
                        inquiry form below so your message can be
                        directed to the appropriate area.
                    </p>

                </div>



                <div class="zfi-contact-methods">

                    <div class="row">


                        {{-- =================================================
                         PHONE
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-contact-method-column
                        ">

                            <a href="tel:+13172238973" class="zfi-contact-method">

                                <span class="zfi-contact-method-icon">

                                    <i class="fa fa-phone" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-contact-method-content">

                                    <small>
                                        Call ZFI
                                    </small>


                                    <strong>
                                        +1 317 223 8973
                                    </strong>


                                    <span>
                                        Speak directly with our team
                                    </span>

                                </span>


                                <i class="
                                    fa
                                    fa-arrow-right
                                    zfi-contact-method-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>



                        {{-- =================================================
                         EMAIL
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-contact-method-column
                        ">

                            <a href="mailto:Info@zfinstitute.com" class="zfi-contact-method">

                                <span
                                    class="
                                    zfi-contact-method-icon
                                    zfi-green
                                ">

                                    <i class="fa fa-envelope" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-contact-method-content">

                                    <small>
                                        Email ZFI
                                    </small>


                                    <strong>
                                        Info@zfinstitute.com
                                    </strong>


                                    <span>
                                        Send us a direct email
                                    </span>

                                </span>


                                <i class="
                                    fa
                                    fa-arrow-right
                                    zfi-contact-method-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- =========================================================
         CONTACT FORM
    ========================================================== --}}

        <section class="zfi-contact-section" id="contact-form">

            <div class="container">

                <div class="row align-items-stretch">


                    {{-- =================================================
                     LEFT INFORMATION PANEL
                ================================================== --}}

                    <div class="col-lg-5 mb-4 mb-lg-0">

                        <aside class="zfi-contact-guide">

                            <div class="zfi-contact-guide-content">

                                <span class="zfi-contact-guide-label">
                                    How Can We Help?
                                </span>


                                <h2>
                                    Tell Us What You Need
                                </h2>


                                <p>
                                    Share a few details and select the
                                    category that best matches your inquiry.
                                    This helps our team provide a more
                                    relevant response.
                                </p>



                                {{-- =====================================
                                 HELP AREAS
                            ====================================== --}}

                                <div class="zfi-contact-help-list">


                                    {{-- PROGRAMS --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-graduation-cap" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Programs & Admissions
                                            </strong>


                                            <span>
                                                Questions about applying,
                                                requirements, or academic
                                                pathways.
                                            </span>

                                        </div>

                                    </div>



                                    {{-- FELLOWSHIP --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-certificate" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Fellowship Opportunities
                                            </strong>


                                            <span>
                                                Information about funded
                                                study opportunities and
                                                eligibility.
                                            </span>

                                        </div>

                                    </div>



                                    {{-- TRAINING --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-users" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Training & Partnerships
                                            </strong>


                                            <span>
                                                Professional development
                                                and institutional collaboration.
                                            </span>

                                        </div>

                                    </div>



                                    {{-- RESEARCH --}}

                                    <div class="zfi-contact-help-item">

                                        <span class="zfi-contact-help-icon">

                                            <i class="fa fa-book" aria-hidden="true"></i>

                                        </span>


                                        <div class="zfi-contact-help-content">

                                            <strong>
                                                Research & Publications
                                            </strong>


                                            <span>
                                                Journal, research, publication,
                                                and scholarly inquiries.
                                            </span>

                                        </div>

                                    </div>

                                </div>



                                {{-- =====================================
                                 PRIVACY NOTE
                            ====================================== --}}

                                <div class="zfi-contact-privacy">

                                    <i class="fa fa-shield" aria-hidden="true"></i>


                                    <p>
                                        Your information will only be used
                                        to respond to your inquiry.
                                    </p>

                                </div>

                            </div>

                        </aside>

                    </div>



                    {{-- =================================================
                     CONTACT FORM
                ================================================== --}}

                    <div class="col-lg-7">

                        <div class="zfi-contact-form-card">


                            {{-- =========================================
                             FORM HEADING
                        ========================================== --}}

                            <div class="zfi-contact-form-heading">

                                <div>

                                    


                                    <h2>
                                        Send Us a Message
                                    </h2>


                                    <p>
                                        Fields marked with an asterisk (*)
                                        are required.
                                    </p>

                                </div>


                                <span class="zfi-contact-form-heading-icon" aria-hidden="true">

                                    <i class="fa fa-paper-plane"></i>

                                </span>

                            </div>



                            {{-- =========================================
                             SUCCESS MESSAGE
                        ========================================== --}}

                            @if (session('success'))
                                <div class="
                                    zfi-contact-alert
                                    zfi-contact-alert-success
                                "
                                    role="status">

                                    <i class="fa fa-check-circle" aria-hidden="true"></i>


                                    <span>
                                        {{ session('success') }}
                                    </span>

                                </div>
                            @endif



                            {{-- =========================================
                             VALIDATION ERRORS
                        ========================================== --}}

                            @if ($errors->any())

                                <div class="
                                    zfi-contact-alert
                                    zfi-contact-alert-error
                                "
                                    role="alert">

                                    <i class="fa fa-exclamation-circle" aria-hidden="true"></i>


                                    <div>

                                        <strong>
                                            Please review the following:
                                        </strong>


                                        <ul>

                                            @foreach ($errors->all() as $error)
                                                <li>
                                                    {{ $error }}
                                                </li>
                                            @endforeach

                                        </ul>

                                    </div>

                                </div>

                            @endif



                            {{-- =========================================
                             FORM
                        ========================================== --}}

                            <form action="{{ route('contact.submit') }}" method="POST" class="zfi-contact-form">

                                @csrf


                                {{-- =========================================================
         HONEYPOT
    ========================================================== --}}

                                <div class="zfi-contact-honeypot" aria-hidden="true">

                                    <label for="website">
                                        Website
                                    </label>

                                    <input id="website" name="website" type="text" tabindex="-1"
                                        autocomplete="off">

                                </div>


                                {{-- =========================================================
         NAME + EMAIL
    ========================================================== --}}

                                <div class="zfi-form-row">

                                    <div class="zfi-form-group">

                                        <label for="full_name">

                                            Full Name

                                            <span class="zfi-required">
                                                *
                                            </span>

                                        </label>


                                        <div class="zfi-form-control-wrap">

                                            <i class="fa fa-user" aria-hidden="true"></i>


                                            <input id="full_name" name="full_name" type="text"
                                                value="{{ old('full_name') }}" placeholder="Enter your full name"
                                                autocomplete="name" maxlength="150" required>

                                        </div>

                                    </div>


                                    <div class="zfi-form-group">

                                        <label for="email">

                                            Email Address

                                            <span class="zfi-required">
                                                *
                                            </span>

                                        </label>


                                        <div class="zfi-form-control-wrap">

                                            <i class="fa fa-envelope" aria-hidden="true"></i>


                                            <input id="email" name="email" type="email"
                                                value="{{ old('email') }}" placeholder="name@example.com"
                                                autocomplete="email" maxlength="255" required>

                                        </div>

                                    </div>

                                </div>


                                {{-- =========================================================
         PHONE + INQUIRY TYPE
    ========================================================== --}}

                                <div class="zfi-form-row">

                                    <div class="zfi-form-group">

                                        <label for="phone">
                                            Phone Number
                                        </label>


                                        <div class="zfi-form-control-wrap">

                                            <i class="fa fa-phone" aria-hidden="true"></i>


                                            <input id="phone" name="phone" type="tel"
                                                value="{{ old('phone') }}" placeholder="Include country code"
                                                autocomplete="tel" maxlength="50">

                                        </div>

                                    </div>


                                    <div class="zfi-form-group">

                                        <label for="inquiry_type">

                                            Inquiry Type

                                            <span class="zfi-required">
                                                *
                                            </span>

                                        </label>


                                        <div
                                            class="
                    zfi-form-control-wrap
                    zfi-form-select
                ">

                                            <i class="fa fa-list" aria-hidden="true"></i>


                                            <select id="inquiry_type" name="inquiry_type" required>

                                                <option value="" disabled
                                                    {{ old('inquiry_type') ? '' : 'selected' }}>
                                                    Select an inquiry type
                                                </option>


                                                <option value="admissions"
                                                    {{ old('inquiry_type') === 'admissions' ? 'selected' : '' }}>
                                                    Admissions
                                                </option>


                                                <option value="programs"
                                                    {{ old('inquiry_type') === 'programs' ? 'selected' : '' }}>
                                                    Academic Programs
                                                </option>


                                                <option value="fellowship"
                                                    {{ old('inquiry_type') === 'fellowship' ? 'selected' : '' }}>
                                                    Fellowship
                                                </option>


                                                <option value="training"
                                                    {{ old('inquiry_type') === 'training' ? 'selected' : '' }}>
                                                    Training Programs
                                                </option>


                                                <option value="research"
                                                    {{ old('inquiry_type') === 'research' ? 'selected' : '' }}>
                                                    Research & Publications
                                                </option>


                                                <option value="partnership"
                                                    {{ old('inquiry_type') === 'partnership' ? 'selected' : '' }}>
                                                    Partnership
                                                </option>


                                                <option value="technical"
                                                    {{ old('inquiry_type') === 'technical' ? 'selected' : '' }}>
                                                    Technical Support
                                                </option>


                                                <option value="other"
                                                    {{ old('inquiry_type') === 'other' ? 'selected' : '' }}>
                                                    Other
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                </div>


                                {{-- =========================================================
         SUBJECT
    ========================================================== --}}

                                <div class="zfi-form-group">

                                    <label for="subject">

                                        Subject

                                        <span class="zfi-required">
                                            *
                                        </span>

                                    </label>


                                    <div class="zfi-form-control-wrap">

                                        <i class="fa fa-pencil" aria-hidden="true"></i>


                                        <input id="subject" name="subject" type="text"
                                            value="{{ old('subject') }}" placeholder="Briefly describe your inquiry"
                                            maxlength="255" required>

                                    </div>

                                </div>


                                {{-- =========================================================
         MESSAGE
    ========================================================== --}}

                                <div class="zfi-form-group">

                                    <label for="message">

                                        Message

                                        <span class="zfi-required">
                                            *
                                        </span>

                                    </label>


                                    <div
                                        class="
                zfi-form-control-wrap
                zfi-form-control-textarea
            ">

                                        <i class="fa fa-comment" aria-hidden="true"></i>


                                        <textarea id="message" name="message" rows="6" maxlength="2000" placeholder="How can we help you?"
                                            required>{{ old('message') }}</textarea>

                                    </div>


                                    <div class="zfi-message-counter" aria-live="polite">

                                        <span id="zfi-message-count">
                                            0
                                        </span>

                                        /2000 characters

                                    </div>

                                </div>


                                {{-- =========================================================
         CONSENT
    ========================================================== --}}

                                <label class="zfi-contact-consent">

                                    <input name="consent" type="checkbox" value="1"
                                        {{ old('consent') ? 'checked' : '' }} required>

                                    <span>

                                        I consent to ZFI using this information
                                        to respond to my inquiry.

                                        <strong>
                                            *
                                        </strong>

                                    </span>

                                </label>


                                {{-- =========================================================
         SUBMIT
    ========================================================== --}}

                                <button class="zfi-contact-submit" type="submit">

                                    <span>
                                        Send Message
                                    </span>

                                    <i class="fa fa-paper-plane" aria-hidden="true"></i>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- =========================================================
         QUICK ACCESS
    ========================================================== --}}

        <section class="zfi-section zfi-bg-white">

            <div class="container">


                <div class="zfi-section-heading">

                    


                    <h2 class="zfi-section-title">
                        Already Part of the ZFI Community?
                    </h2>


                    <p class="zfi-section-description">
                        Access ZFI learning and academic research
                        resources directly.
                    </p>

                </div>



                <div class="zfi-resource-wrapper">

                    <div class="row">


                        {{-- =================================================
                         LMS
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-resource-column
                        ">

                            <a href="https://zfinstitute.populiweb.com/" target="_blank" rel="noopener noreferrer"
                                class="zfi-resource-card">

                                <span class="zfi-resource-icon">

                                    <i class="fa fa-laptop" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-resource-content">

                                    <small>
                                        Student & Faculty Access
                                    </small>


                                    <strong>
                                        Learning Management System
                                    </strong>

                                </span>


                                <i class="
                                    fa
                                    fa-external-link
                                    zfi-resource-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>



                        {{-- =================================================
                         LIBRARY
                    ================================================== --}}

                        <div
                            class="
                            col-lg-6
                            col-md-6
                            col-12
                            mb-4
                            zfi-resource-column
                        ">

                            <a href="https://dtl2.libguides.com/home" target="_blank" rel="noopener noreferrer"
                                class="zfi-resource-card">

                                <span
                                    class="
                                    zfi-resource-icon
                                    zfi-green
                                ">

                                    <i class="fa fa-book" aria-hidden="true"></i>

                                </span>


                                <span class="zfi-resource-content">

                                    <small>
                                        Academic Resources
                                    </small>


                                    <strong>
                                        Digital Library
                                    </strong>

                                </span>


                                <i class="
                                    fa
                                    fa-external-link
                                    zfi-resource-arrow
                                "
                                    aria-hidden="true"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>


    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')


    {{-- =============================================================
     MESSAGE CHARACTER COUNTER

     Only functional JavaScript required for this page.
     Scroll reveal animations removed.
============================================================= --}}

    @include('layouts.home.page-scripts.pages-templates-contact-index-0')

</body>

</html>
