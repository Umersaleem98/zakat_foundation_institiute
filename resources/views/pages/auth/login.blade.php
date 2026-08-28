<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sign In · ZFI Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --green-dark: #0a3b2e;
            --green: #146b4f;
            --gold: #c79a3b;
            --gold-dark: #b9862b;
            --cream: #f8f5ee;
            --white: #ffffff;
            --text: #1b231f;
            --muted: #657066;
            --border: #e6e0d2;
            --danger: #c24a3e;
        }

        [data-theme="dark"] {
            --cream: #0e1c18;
            --white: #132420;
            --text: #eef3ef;
            --muted: #93a79c;
            --border: #22372f;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            background: var(--cream);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .auth-screen {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .auth-visual {
            position: relative;
            overflow: hidden;
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background:
                radial-gradient(
                    circle at top left,
                    #146b4f,
                    #0a3b2e 60%,
                    #062219
                );
        }

        .auth-visual::after {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            right: -200px;
            bottom: -200px;
            border: 1px solid rgba(227, 195, 116, 0.25);
            border-radius: 50%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: var(--green-dark);
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(
                135deg,
                #e3c374,
                #b9862b
            );
        }

        .brand-name {
            font-size: 19px;
            font-weight: 700;
        }

        .brand-subtitle {
            color: #9fc2ae;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .quote {
            position: relative;
            z-index: 2;
            max-width: 450px;
        }

        .quote-mark {
            color: #e3c374;
            font-size: 60px;
            line-height: 1;
        }

        .quote p {
            font-size: 25px;
            line-height: 1.5;
        }

        .quote small {
            color: #9fc2ae;
        }

        .statistics {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 35px;
        }

        .stat-number {
            font-size: 25px;
            font-weight: 700;
        }

        .stat-label {
            color: #9fc2ae;
            font-size: 11px;
            text-transform: uppercase;
        }

        .form-panel {
            position: relative;
            padding: 40px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .theme-button {
            position: absolute;
            top: 25px;
            right: 25px;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            background: var(--white);
        }

        .login-card {
            width: 100%;
            max-width: 410px;
        }

        .login-card h1 {
            font-size: 34px;
            margin-bottom: 8px;
        }

        .login-card .subtitle {
            color: var(--muted);
            margin-bottom: 28px;
        }

        .eyebrow {
            margin-bottom: 10px;
            color: var(--gold-dark);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-label {
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 700;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            z-index: 2;
            color: var(--muted);
            transform: translateY(-50%);
        }

        .form-control-custom {
            width: 100%;
            padding: 13px 44px;
            color: var(--text);
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(199, 154, 59, 0.16);
        }

        .form-control-custom.is-invalid {
            border-color: var(--danger);
        }

        .password-button {
            position: absolute;
            top: 50%;
            right: 12px;
            border: none;
            color: var(--muted);
            background: transparent;
            transform: translateY(-50%);
        }

        .remember-row {
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--muted);
            font-size: 13px;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 11px;
            color: white;
            background: var(--gold);
            font-weight: 700;
        }

        .login-button:hover {
            background: var(--gold-dark);
        }

        .login-button:disabled {
            opacity: 0.7;
        }

        .alert-custom {
            margin-bottom: 20px;
            padding: 13px;
            display: flex;
            gap: 10px;
            color: var(--danger);
            background: #f7e5e2;
            border-radius: 10px;
        }

        .error-message {
            margin-top: 6px;
            color: var(--danger);
            font-size: 12px;
        }

        .security-note {
            margin-top: 25px;
            padding: 14px;
            display: flex;
            gap: 10px;
            color: var(--muted);
            background: rgba(199, 154, 59, 0.1);
            border-radius: 10px;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .auth-screen {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="auth-screen">
    <section class="auth-visual">
        <div class="brand">
            <div class="brand-icon">Z</div>

            <div>
                <div class="brand-name">ZFI Admin</div>

                <div class="brand-subtitle">
                    Zakat Foundation Institute
                </div>
            </div>
        </div>

        <div class="quote">
            <div class="quote-mark">&ldquo;</div>

            <p>
                Educating the leaders who turn compassion into
                capacity, and capacity into lasting change.
            </p>

            <small>
                — Office of the Executive Director
            </small>
        </div>

        <div class="statistics">
            <div>
                <div class="stat-number">1,248</div>
                <div class="stat-label">Enrolled</div>
            </div>

            <div>
                <div class="stat-number">64</div>
                <div class="stat-label">Countries</div>
            </div>

            <div>
                <div class="stat-number">3,560</div>
                <div class="stat-label">Alumni</div>
            </div>
        </div>
    </section>

    <main class="form-panel">
        <button
            type="button"
            class="theme-button"
            id="themeButton"
            aria-label="Change theme"
        >
            <i class="bi bi-moon-stars"></i>
        </button>

        <div class="login-card">
            <div class="eyebrow">Admin Console</div>

            <h1>Welcome back</h1>

            <p class="subtitle">
                Sign in to manage your dashboard and account.
            </p>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-custom" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <span>
                        {{ $errors->first() }}
                    </span>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('login.store') }}"
                id="loginForm"
            >
                @csrf

                <label class="form-label" for="email">
                    Email address
                </label>

                <div class="input-group-custom">
                    <i class="bi bi-envelope input-icon"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control-custom
                            @error('email') is-invalid @enderror"
                        placeholder="you@example.com"
                        autocomplete="username"
                        inputmode="email"
                        maxlength="255"
                        required
                        autofocus
                    >

                    @error('email')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <label class="form-label" for="password">
                    Password
                </label>

                <div class="input-group-custom">
                    <i class="bi bi-lock input-icon"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control-custom
                            @error('password') is-invalid @enderror"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        maxlength="255"
                        required
                    >

                    <button
                        type="button"
                        class="password-button"
                        id="passwordButton"
                        aria-label="Show password"
                    >
                        <i class="bi bi-eye"></i>
                    </button>

                    @error('password')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="remember-row">
                    <label>
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                        >

                        Remember me
                    </label>
                </div>

                <button
                    type="submit"
                    class="login-button"
                    id="loginButton"
                >
                    <span id="buttonText">
                        Sign In
                        <i class="bi bi-arrow-right"></i>
                    </span>

                    <span
                        id="buttonLoading"
                        class="d-none"
                    >
                        <span
                            class="spinner-border spinner-border-sm"
                        ></span>

                        Signing in...
                    </span>
                </button>
            </form>

            <div class="security-note">
                <i class="bi bi-shield-check"></i>

                <span>
                    This system is restricted to authorized users.
                    Login attempts are protected and rate limited.
                </span>
            </div>
        </div>
    </main>
</div>

<script>
    const themeButton = document.getElementById('themeButton');
    const passwordButton = document.getElementById('passwordButton');
    const passwordInput = document.getElementById('password');
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const buttonText = document.getElementById('buttonText');
    const buttonLoading = document.getElementById('buttonLoading');

    const savedTheme = localStorage.getItem('zfi-theme') || 'light';

    document.documentElement.setAttribute(
        'data-theme',
        savedTheme
    );

    updateThemeIcon(savedTheme);

    themeButton.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        const newTheme =
            currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute(
            'data-theme',
            newTheme
        );

        localStorage.setItem('zfi-theme', newTheme);

        updateThemeIcon(newTheme);
    });

    function updateThemeIcon(theme) {
        themeButton.innerHTML = theme === 'dark'
            ? '<i class="bi bi-sun"></i>'
            : '<i class="bi bi-moon-stars"></i>';
    }

    passwordButton.addEventListener('click', function () {
        const showPassword = passwordInput.type === 'password';

        passwordInput.type = showPassword
            ? 'text'
            : 'password';

        passwordButton.innerHTML = showPassword
            ? '<i class="bi bi-eye-slash"></i>'
            : '<i class="bi bi-eye"></i>';

        passwordButton.setAttribute(
            'aria-label',
            showPassword ? 'Hide password' : 'Show password'
        );
    });

    loginForm.addEventListener('submit', function () {
        loginButton.disabled = true;
        buttonText.classList.add('d-none');
        buttonLoading.classList.remove('d-none');
    });
</script>

</body>
</html>