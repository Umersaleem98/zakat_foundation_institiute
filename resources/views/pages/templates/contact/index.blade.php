@include('layouts.home.head')
<title>Contact Us | Zakat Foundation Institute</title>

<body>

    @include('layouts.home.header')
    @include('layouts.home.preloader')

    <main>
        <!-- =====================================================
             CONTACT PAGE HEADER
        ====================================================== -->
        <section class="zfi-contact-hero" aria-labelledby="contact-page-title">
            <div class="zfi-contact-hero__pattern" aria-hidden="true"></div>

            <div class="container">
                <nav class="zfi-contact-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Contact Us</span>
                </nav>

                <div class="zfi-contact-hero__content">
                    <span class="zfi-contact-eyebrow zfi-contact-eyebrow--light">
                        Connect With ZFI
                    </span>
                    <h1 id="contact-page-title">Contact Us</h1>
                    <p>
                        Have a question about admissions, programs, fellowships,
                        professional training, or partnerships? Our team is ready
                        to help you find the information you need.
                    </p>
                    <a href="#contact-form" class="zfi-contact-hero__button">
                        Send Us a Message
                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             CONTACT INTRODUCTION AND METHODS
        ====================================================== -->
        <section class="zfi-contact-intro">
            <div class="container">
                <header class="zfi-contact-heading">
                    <span class="zfi-contact-eyebrow">We Are Here to Help</span>
                    <h2>Start a Conversation With ZFI</h2>
                    <p>
                        Choose the most convenient way to connect with our team.
                        For a detailed inquiry, complete the form below and select
                        the subject that best matches your question.
                    </p>
                </header>

                <div class="zfi-contact-methods">
                    <a href="tel:+13172238973" class="zfi-contact-method">
                        <span class="zfi-contact-method__icon">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                        </span>
                        <span class="zfi-contact-method__content">
                            <small>Call ZFI</small>
                            <strong>+1 317 223 8973</strong>
                            <em>Speak with our team</em>
                        </span>
                        <i class="fa fa-arrow-right zfi-contact-method__arrow" aria-hidden="true"></i>
                    </a>

                    <a href="mailto:Info@zfinstitute.com" class="zfi-contact-method">
                        <span class="zfi-contact-method__icon zfi-contact-method__icon--green">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                        </span>
                        <span class="zfi-contact-method__content">
                            <small>Email ZFI</small>
                            <strong>Info@zfinstitute.com</strong>
                            <em>Send a direct email</em>
                        </span>
                        <i class="fa fa-arrow-right zfi-contact-method__arrow" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- =====================================================
             CONTACT FORM
        ====================================================== -->
        <section class="zfi-contact-main" id="contact-form">
            <div class="container">
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-5">
                        <aside class="zfi-contact-guide">
                            <span class="zfi-contact-eyebrow zfi-contact-eyebrow--light">How Can We Help?</span>
                            <h2>Tell Us What You Need</h2>
                            <p>
                                Share a few details and direct your inquiry to the
                                right area. This helps our team provide a more relevant response.
                            </p>

                            <div class="zfi-contact-guide__items">
                                <div>
                                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                                    <span><strong>Programs &amp; Admissions</strong>Questions about applying, requirements, or academic pathways</span>
                                </div>
                                <div>
                                    <i class="fa fa-award" aria-hidden="true"></i>
                                    <span><strong>Fellowship Opportunities</strong>Information about funded study and eligibility</span>
                                </div>
                                <div>
                                    <i class="fa fa-users" aria-hidden="true"></i>
                                    <span><strong>Training &amp; Partnerships</strong>Professional development and institutional collaboration</span>
                                </div>
                                <div>
                                    <i class="fa fa-book" aria-hidden="true"></i>
                                    <span><strong>Research &amp; Publications</strong>Journal, research, and scholarly inquiries</span>
                                </div>
                            </div>

                            <div class="zfi-contact-guide__note">
                                <i class="fa fa-shield" aria-hidden="true"></i>
                                <p>Your information will only be used to respond to your inquiry.</p>
                            </div>
                        </aside>
                    </div>

                    <div class="col-lg-7">
                        <div class="zfi-contact-form-card">
                            <div class="zfi-contact-form-card__heading">
                                <div>
                                    <span class="zfi-contact-eyebrow">Contact Form</span>
                                    <h2>Send Us a Message</h2>
                                    <p>Fields marked with an asterisk (*) are required.</p>
                                </div>
                                <span class="zfi-contact-form-card__icon" aria-hidden="true">
                                    <i class="fa fa-paper-plane"></i>
                                </span>
                            </div>

                            @if (session('success'))
                                <div class="zfi-contact-alert zfi-contact-alert--success" role="status">
                                    <i class="fa fa-check-circle" aria-hidden="true"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="zfi-contact-alert zfi-contact-alert--error" role="alert">
                                    <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                                    <div>
                                        <strong>Please review the following:</strong>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <!-- Change this URL if your POST route uses a different endpoint. -->
                            <form
                                class="zfi-contact-form"
                                action="{{ url('/contact/submit') }}"
                                method="POST"
                                novalidate
                            >
                                @csrf

                                <!-- Honeypot field: keep visually hidden. -->
                                <div class="zfi-contact-honeypot" aria-hidden="true">
                                    <label for="website">Website</label>
                                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="zfi-contact-form__grid">
                                    <div class="zfi-form-group">
                                        <label for="full_name">Full Name <span>*</span></label>
                                        <div class="zfi-form-control">
                                            <i class="fa fa-user" aria-hidden="true"></i>
                                            <input
                                                id="full_name"
                                                name="full_name"
                                                type="text"
                                                value="{{ old('full_name') }}"
                                                placeholder="Enter your full name"
                                                autocomplete="name"
                                                required
                                            >
                                        </div>
                                    </div>

                                    <div class="zfi-form-group">
                                        <label for="email">Email Address <span>*</span></label>
                                        <div class="zfi-form-control">
                                            <i class="fa fa-envelope" aria-hidden="true"></i>
                                            <input
                                                id="email"
                                                name="email"
                                                type="email"
                                                value="{{ old('email') }}"
                                                placeholder="name@example.com"
                                                autocomplete="email"
                                                required
                                            >
                                        </div>
                                    </div>

                                    <div class="zfi-form-group">
                                        <label for="phone">Phone Number</label>
                                        <div class="zfi-form-control">
                                            <i class="fa fa-phone" aria-hidden="true"></i>
                                            <input
                                                id="phone"
                                                name="phone"
                                                type="tel"
                                                value="{{ old('phone') }}"
                                                placeholder="Include country code"
                                                autocomplete="tel"
                                            >
                                        </div>
                                    </div>

                                    <div class="zfi-form-group">
                                        <label for="inquiry_type">Inquiry Type <span>*</span></label>
                                        <div class="zfi-form-control zfi-form-control--select">
                                            <i class="fa fa-list" aria-hidden="true"></i>
                                            <select id="inquiry_type" name="inquiry_type" required>
                                                <option value="" disabled {{ old('inquiry_type') ? '' : 'selected' }}>Select an inquiry type</option>
                                                <option value="admissions" {{ old('inquiry_type') === 'admissions' ? 'selected' : '' }}>Admissions</option>
                                                <option value="programs" {{ old('inquiry_type') === 'programs' ? 'selected' : '' }}>Academic Programs</option>
                                                <option value="fellowship" {{ old('inquiry_type') === 'fellowship' ? 'selected' : '' }}>Fellowship</option>
                                                <option value="training" {{ old('inquiry_type') === 'training' ? 'selected' : '' }}>Training Programs</option>
                                                <option value="research" {{ old('inquiry_type') === 'research' ? 'selected' : '' }}>Research &amp; Publications</option>
                                                <option value="partnership" {{ old('inquiry_type') === 'partnership' ? 'selected' : '' }}>Partnership</option>
                                                <option value="technical" {{ old('inquiry_type') === 'technical' ? 'selected' : '' }}>Technical Support</option>
                                                <option value="other" {{ old('inquiry_type') === 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="zfi-form-group">
                                    <label for="subject">Subject <span>*</span></label>
                                    <div class="zfi-form-control">
                                        <i class="fa fa-pencil" aria-hidden="true"></i>
                                        <input
                                            id="subject"
                                            name="subject"
                                            type="text"
                                            value="{{ old('subject') }}"
                                            placeholder="Briefly describe your inquiry"
                                            required
                                        >
                                    </div>
                                </div>

                                <div class="zfi-form-group">
                                    <label for="message">Message <span>*</span></label>
                                    <div class="zfi-form-control zfi-form-control--textarea">
                                        <i class="fa fa-comment" aria-hidden="true"></i>
                                        <textarea
                                            id="message"
                                            name="message"
                                            rows="6"
                                            placeholder="How can we help you?"
                                            required
                                        >{{ old('message') }}</textarea>
                                    </div>
                                    <div class="zfi-message-counter" aria-live="polite">
                                        <span id="zfi-message-count">0</span>/2000 characters
                                    </div>
                                </div>

                                <label class="zfi-contact-consent">
                                    <input
                                        name="consent"
                                        type="checkbox"
                                        value="1"
                                        {{ old('consent') ? 'checked' : '' }}
                                        required
                                    >
                                    <span>
                                        I consent to ZFI using this information to respond to my inquiry. <strong>*</strong>
                                    </span>
                                </label>

                                <button class="zfi-contact-submit" type="submit">
                                    <span>Send Message</span>
                                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================
             QUICK ACCESS
        ====================================================== -->
        <section class="zfi-contact-resources">
            <div class="container">
                <header class="zfi-contact-heading">
                    <span class="zfi-contact-eyebrow">Quick Access</span>
                    <h2>Already Part of the ZFI Community?</h2>
                    <p>Access the learning and research services you need.</p>
                </header>

                <div class="zfi-contact-resources__grid">
                    <a href="https://zfinstitute.populiweb.com/" target="_blank" rel="noopener noreferrer" class="zfi-resource-card">
                        <span class="zfi-resource-card__icon"><i class="fa fa-laptop" aria-hidden="true"></i></span>
                        <span><small>Student &amp; Faculty Access</small><strong>Learning Management System</strong></span>
                        <i class="fa fa-external-link zfi-resource-card__arrow" aria-hidden="true"></i>
                    </a>

                    <a href="https://dtl2.libguides.com/home" target="_blank" rel="noopener noreferrer" class="zfi-resource-card">
                        <span class="zfi-resource-card__icon zfi-resource-card__icon--green"><i class="fa fa-book" aria-hidden="true"></i></span>
                        <span><small>Academic Resources</small><strong>Digital Library</strong></span>
                        <i class="fa fa-external-link zfi-resource-card__arrow" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.home.bot')
    @include('layouts.home.footer')
    @include('layouts.home.script')

    <style>
        :root {
            --zfi-contact-blue: #055296;
            --zfi-contact-navy: #10344f;
            --zfi-contact-green: #82b295;
            --zfi-contact-text: #566b7b;
            --zfi-contact-light: #f5f8fa;
            --zfi-contact-border: #e2eaf0;
            --zfi-contact-error: #b54747;
        }

        html { scroll-behavior: smooth; }

        /* Hero */

        .zfi-contact-hero {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 350px;
            height: 350px;
            overflow: hidden;
            padding: 50px 0 35px;
            background-image:
                linear-gradient(90deg,rgba(7,38,63,.95),rgba(5,82,150,.8) 55%,rgba(10,48,72,.5)),
                url("https://www.zfinstitutes.com/wp-content/uploads/2026/08/Through-education-leadership-development-and-collaboration-Zakat-Foundation-Institute-is-help-819x1024.jpg");
            background-position: center 42%;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .zfi-contact-hero__pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
            background-size: 48px 48px;
            opacity: .45;
            pointer-events: none;
        }

        .zfi-contact-hero .container { position: relative; z-index: 1; }

        .zfi-contact-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: rgba(255,255,255,.62);
            font: 500 11px/1.4 "Poppins",sans-serif;
        }

        .zfi-contact-breadcrumb a { color: rgba(255,255,255,.82); text-decoration: none; }
        .zfi-contact-breadcrumb i { font-size: 7px; }

        .zfi-contact-hero__content {
            max-width: 720px;
            animation: zfiContactHero .85s cubic-bezier(.2,.75,.25,1) both;
        }

        .zfi-contact-eyebrow {
            display: inline-block;
            margin-bottom: 9px;
            color: var(--zfi-contact-green);
            font: 700 10px/1.4 "Poppins",sans-serif;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .zfi-contact-eyebrow--light { color: #b6dcc5; }

        .zfi-contact-hero h1 {
            margin: 0 0 10px;
            color: #fff;
            font: 700 clamp(38px,5vw,54px)/1.1 "Poppins",sans-serif;
            letter-spacing: -1.4px;
        }

        .zfi-contact-hero__content > p {
            max-width: 650px;
            margin: 0 0 17px;
            color: rgba(255,255,255,.77);
            font: 400 13px/1.65 "Poppins",sans-serif;
        }

        .zfi-contact-hero__button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--zfi-contact-green);
            color: var(--zfi-contact-navy) !important;
            font: 700 10px/1.4 "Poppins",sans-serif;
            text-decoration: none !important;
            transition: transform .3s ease,background-color .3s ease;
        }

        .zfi-contact-hero__button:hover { background: #fff; transform: translateY(-3px); }

        /* Shared heading */

        .zfi-contact-heading {
            max-width: 760px;
            margin: 0 auto 32px;
            text-align: center;
        }

        .zfi-contact-heading h2,
        .zfi-contact-guide h2,
        .zfi-contact-form-card__heading h2 {
            margin: 0 0 10px;
            color: var(--zfi-contact-navy);
            font: 700 clamp(28px,3.7vw,40px)/1.25 "Poppins",sans-serif;
            letter-spacing: -.8px;
        }

        .zfi-contact-heading p {
            margin: 0;
            color: var(--zfi-contact-text);
            font: 400 13.5px/1.75 "Poppins",sans-serif;
        }

        /* Contact methods */

        .zfi-contact-intro { padding: 72px 0 55px; background: #fff; }

        .zfi-contact-methods {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 15px;
            max-width: 900px;
            margin: 0 auto;
        }

        .zfi-contact-method {
            display: grid;
            grid-template-columns: 52px minmax(0,1fr) auto;
            align-items: center;
            gap: 14px;
            padding: 18px;
            border: 1px solid var(--zfi-contact-border);
            border-radius: 14px;
            background: var(--zfi-contact-light);
            text-decoration: none !important;
            transition: transform .3s ease,border-color .3s ease,box-shadow .3s ease;
        }

        .zfi-contact-method:hover {
            border-color: rgba(130,178,149,.55);
            transform: translateY(-5px);
            box-shadow: 0 17px 35px rgba(16,52,79,.1);
        }

        .zfi-contact-method__icon {
            display: grid;
            width: 52px;
            height: 52px;
            place-items: center;
            border-radius: 12px;
            background: var(--zfi-contact-blue);
            color: #fff;
            font-size: 17px;
        }

        .zfi-contact-method__icon--green { background: var(--zfi-contact-green); color: var(--zfi-contact-navy); }
        .zfi-contact-method__content small,
        .zfi-contact-method__content strong,
        .zfi-contact-method__content em { display: block; }
        .zfi-contact-method__content small { margin-bottom: 3px; color: var(--zfi-contact-green); font: 700 8px/1.3 "Poppins",sans-serif; letter-spacing: .8px; text-transform: uppercase; }
        .zfi-contact-method__content strong { color: var(--zfi-contact-navy); font: 700 14px/1.4 "Poppins",sans-serif; overflow-wrap: anywhere; }
        .zfi-contact-method__content em { margin-top: 3px; color: var(--zfi-contact-text); font: normal 400 9px/1.4 "Poppins",sans-serif; }
        .zfi-contact-method__arrow { color: var(--zfi-contact-blue); font-size: 10px; transition: transform .3s ease; }
        .zfi-contact-method:hover .zfi-contact-method__arrow { transform: translateX(4px); }

        /* Main form area */

        .zfi-contact-main {
            padding: 65px 0 82px;
            background:
                linear-gradient(rgba(5,82,150,.02) 1px,transparent 1px),
                linear-gradient(90deg,rgba(5,82,150,.02) 1px,transparent 1px),
                var(--zfi-contact-light);
            background-size: 45px 45px;
        }

        .zfi-contact-guide {
            height: 100%;
            padding: 35px;
            border-radius: 20px;
            background: linear-gradient(135deg,var(--zfi-contact-navy),var(--zfi-contact-blue));
            box-shadow: 0 24px 60px rgba(5,82,150,.21);
        }

        .zfi-contact-guide h2 { color: #fff; font-size: 30px; }
        .zfi-contact-guide > p { margin: 0; color: rgba(255,255,255,.7); font: 400 11.5px/1.75 "Poppins",sans-serif; }

        .zfi-contact-guide__items { display: grid; gap: 11px; margin-top: 24px; }
        .zfi-contact-guide__items > div { display: flex; align-items: flex-start; gap: 11px; padding: 14px; border: 1px solid rgba(255,255,255,.1); border-radius: 11px; background: rgba(255,255,255,.065); }
        .zfi-contact-guide__items i { display: grid; flex: 0 0 31px; width: 31px; height: 31px; place-items: center; border-radius: 8px; background: rgba(130,178,149,.17); color: #b6dcc5; font-size: 11px; }
        .zfi-contact-guide__items span,
        .zfi-contact-guide__items strong { display: block; }
        .zfi-contact-guide__items strong { margin-bottom: 3px; color: #fff; font: 600 10px/1.4 "Poppins",sans-serif; }
        .zfi-contact-guide__items span { color: rgba(255,255,255,.62); font: 400 8.5px/1.55 "Poppins",sans-serif; }

        .zfi-contact-guide__note { display: flex; align-items: flex-start; gap: 9px; margin-top: 21px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,.12); }
        .zfi-contact-guide__note i { margin-top: 2px; color: var(--zfi-contact-green); }
        .zfi-contact-guide__note p { margin: 0; color: rgba(255,255,255,.58); font: 400 8.5px/1.55 "Poppins",sans-serif; }

        .zfi-contact-form-card {
            height: 100%;
            padding: 34px;
            border: 1px solid var(--zfi-contact-border);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 20px 55px rgba(16,52,79,.1);
        }

        .zfi-contact-form-card__heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; margin-bottom: 24px; padding-bottom: 19px; border-bottom: 1px solid var(--zfi-contact-border); }
        .zfi-contact-form-card__heading h2 { margin-bottom: 4px; font-size: 27px; }
        .zfi-contact-form-card__heading p { margin: 0; color: var(--zfi-contact-text); font: 400 9px/1.5 "Poppins",sans-serif; }
        .zfi-contact-form-card__icon { display: grid; flex: 0 0 47px; width: 47px; height: 47px; place-items: center; border-radius: 12px; background: rgba(5,82,150,.08); color: var(--zfi-contact-blue); }

        .zfi-contact-form__grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 15px; }
        .zfi-form-group { margin-bottom: 15px; }
        .zfi-form-group label { display: block; margin-bottom: 7px; color: var(--zfi-contact-navy); font: 600 9px/1.4 "Poppins",sans-serif; }
        .zfi-form-group label > span,
        .zfi-contact-consent strong { color: var(--zfi-contact-error); }

        .zfi-form-control { position: relative; }
        .zfi-form-control > i { position: absolute; top: 50%; left: 14px; color: #91a1ad; font-size: 11px; transform: translateY(-50%); pointer-events: none; }
        .zfi-form-control--textarea > i { top: 17px; transform: none; }

        .zfi-form-control input,
        .zfi-form-control select,
        .zfi-form-control textarea {
            display: block;
            width: 100%;
            border: 1px solid var(--zfi-contact-border);
            border-radius: 9px;
            background: var(--zfi-contact-light);
            color: var(--zfi-contact-navy);
            font: 400 10.5px/1.5 "Poppins",sans-serif;
            outline: none;
            transition: border-color .25s ease,background-color .25s ease,box-shadow .25s ease;
        }

        .zfi-form-control input,
        .zfi-form-control select { height: 46px; padding: 0 13px 0 38px; }
        .zfi-form-control textarea { min-height: 130px; padding: 13px 13px 13px 38px; resize: vertical; }
        .zfi-form-control select { appearance: none; cursor: pointer; }
        .zfi-form-control--select::after { position: absolute; top: 50%; right: 14px; border-top: 5px solid var(--zfi-contact-blue); border-right: 4px solid transparent; border-left: 4px solid transparent; content: ""; transform: translateY(-50%); pointer-events: none; }

        .zfi-form-control input:focus,
        .zfi-form-control select:focus,
        .zfi-form-control textarea:focus { border-color: rgba(5,82,150,.5); background: #fff; box-shadow: 0 0 0 3px rgba(5,82,150,.07); }

        .zfi-message-counter { margin-top: 5px; color: #8998a3; font: 400 8px/1.4 "Poppins",sans-serif; text-align: right; }

        .zfi-contact-consent { display: flex; align-items: flex-start; gap: 9px; margin: 4px 0 18px; color: var(--zfi-contact-text); font: 400 8.8px/1.55 "Poppins",sans-serif; cursor: pointer; }
        .zfi-contact-consent input { flex: 0 0 auto; width: 15px; height: 15px; margin-top: 1px; accent-color: var(--zfi-contact-blue); }

        .zfi-contact-submit { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-width: 155px; padding: 12px 18px; border: 0; border-radius: 8px; background: var(--zfi-contact-blue); color: #fff; font: 700 10px/1.4 "Poppins",sans-serif; cursor: pointer; box-shadow: 0 10px 24px rgba(5,82,150,.18); transition: background-color .3s ease,transform .3s ease; }
        .zfi-contact-submit:hover { background: var(--zfi-contact-green); color: var(--zfi-contact-navy); transform: translateY(-3px); }

        .zfi-contact-honeypot { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }

        .zfi-contact-alert { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 18px; padding: 13px; border-radius: 9px; font: 400 9.5px/1.55 "Poppins",sans-serif; }
        .zfi-contact-alert--success { border: 1px solid rgba(80,150,105,.25); background: rgba(130,178,149,.1); color: #426f52; }
        .zfi-contact-alert--error { border: 1px solid rgba(181,71,71,.2); background: rgba(181,71,71,.06); color: #8d3d3d; }
        .zfi-contact-alert ul { margin: 5px 0 0; padding-left: 17px; }

        /* Quick resources */

        .zfi-contact-resources { padding: 78px 0; background: #fff; }
        .zfi-contact-resources__grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 15px; max-width: 900px; margin: 0 auto; }
        .zfi-resource-card { display: grid; grid-template-columns: 52px minmax(0,1fr) auto; align-items: center; gap: 14px; padding: 19px; border: 1px solid var(--zfi-contact-border); border-radius: 14px; background: var(--zfi-contact-light); text-decoration: none !important; transition: transform .3s ease,border-color .3s ease,box-shadow .3s ease; }
        .zfi-resource-card:hover { border-color: rgba(130,178,149,.55); transform: translateY(-5px); box-shadow: 0 17px 35px rgba(16,52,79,.1); }
        .zfi-resource-card__icon { display: grid; width: 52px; height: 52px; place-items: center; border-radius: 12px; background: var(--zfi-contact-blue); color: #fff; }
        .zfi-resource-card__icon--green { background: var(--zfi-contact-green); color: var(--zfi-contact-navy); }
        .zfi-resource-card small,
        .zfi-resource-card strong { display: block; }
        .zfi-resource-card small { margin-bottom: 3px; color: var(--zfi-contact-green); font: 700 8px/1.3 "Poppins",sans-serif; text-transform: uppercase; }
        .zfi-resource-card strong { color: var(--zfi-contact-navy); font: 700 14px/1.4 "Poppins",sans-serif; }
        .zfi-resource-card__arrow { color: var(--zfi-contact-blue); font-size: 10px; }

        /* Animation */

        .zfi-contact-reveal { opacity: 0; transform: translateY(26px); transition: opacity .7s ease,transform .7s cubic-bezier(.2,.75,.25,1); }
        .zfi-contact-reveal.is-visible { opacity: 1; transform: translateY(0); }

        @keyframes zfiContactHero {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991px) {
            .zfi-contact-hero { min-height: 320px; height: 320px; padding: 42px 0 30px; }
            .zfi-contact-guide { padding: 30px; }
        }

        @media (max-width: 767px) {
            .zfi-contact-hero { min-height: 290px; height: 290px; padding: 34px 0 25px; background-position: 60% center; }
            .zfi-contact-hero h1 { font-size: 35px; }
            .zfi-contact-hero__content > p { font-size: 11.5px; }
            .zfi-contact-intro { padding: 58px 0 45px; }
            .zfi-contact-main { padding: 52px 0 62px; }
            .zfi-contact-resources { padding: 62px 0; }

            .zfi-contact-methods,
            .zfi-contact-resources__grid { grid-template-columns: 1fr; }
            .zfi-contact-form-card { padding: 27px 22px; }
            .zfi-contact-form__grid { grid-template-columns: 1fr; gap: 0; }
        }

        @media (max-width: 520px) {
            .zfi-contact-hero { min-height: 280px; height: 280px; }
            .zfi-contact-hero h1 { font-size: 30px; }
            .zfi-contact-method,
            .zfi-resource-card { grid-template-columns: 45px minmax(0,1fr); }
            .zfi-contact-method__icon,
            .zfi-resource-card__icon { width: 45px; height: 45px; }
            .zfi-contact-method__arrow,
            .zfi-resource-card__arrow { display: none; }
            .zfi-contact-method__content strong { font-size: 12px; }
            .zfi-contact-guide { padding: 27px 22px; }
            .zfi-contact-submit { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .zfi-contact-hero__content { animation: none; }
            .zfi-contact-reveal,
            .zfi-contact-reveal.is-visible { opacity: 1; transform: none; transition: none; }
            .zfi-contact-method,
            .zfi-resource-card,
            .zfi-contact-submit { transition: none; }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const message = document.getElementById("message");
            const counter = document.getElementById("zfi-message-count");

            if (message && counter) {
                message.setAttribute("maxlength", "2000");

                function updateMessageCount() {
                    counter.textContent = String(message.value.length);
                }

                message.addEventListener("input", updateMessageCount);
                updateMessageCount();
            }

            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const revealItems = Array.from(document.querySelectorAll(
                ".zfi-contact-heading, .zfi-contact-method, .zfi-contact-guide, " +
                ".zfi-contact-form-card, .zfi-resource-card"
            ));

            revealItems.forEach(function (item) { item.classList.add("zfi-contact-reveal"); });

            if (reduceMotion || !("IntersectionObserver" in window)) {
                revealItems.forEach(function (item) { item.classList.add("is-visible"); });
                return;
            }

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                });
            }, { threshold: .1, rootMargin: "0px 0px -35px 0px" });

            revealItems.forEach(function (item) { observer.observe(item); });
        });
    </script>

</body>
