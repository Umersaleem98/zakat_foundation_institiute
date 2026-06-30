@include('layouts.admin.head')

<body class="auth-body">

    <button class="icon-button theme-toggle auth-theme-toggle" type="button"
        data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
        <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
    </button>

    <main class="auth-page">
        <section class="auth-card">

            <a class="auth-brand" href="{{ url('/') }}">
                <span class="brand-icon">
                    <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                </span>
                <span>
                    <strong>adminHMD</strong>
                    <small>Sign in to your admin workspace.</small>
                </span>
            </a>

            <div class="auth-visual">
                <img src="{{ asset('admin/assets/images/png/dasher-ui-bootstrap-5.jpg') }}"
                    alt="adminHMD dashboard interface">
            </div>

            {{-- LOGIN FORM --}}
            <form method="POST" action="{{ route('login.submit') }}" class="mt-4">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Enter your email"
                           value="{{ old('email') }}"
                           required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Enter your password"
                           required>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>

                    <a href="#" class="small text-decoration-none">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
            </form>

            <div class="auth-footer mt-4">
                New here? <a href="register.html">Create an account</a>
            </div>

        </section>
    </main>

@include('layouts.admin.script')
