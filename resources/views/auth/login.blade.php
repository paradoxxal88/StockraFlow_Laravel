<!DOCTYPE html>
<html lang="en" class="login-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockraFlow — Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <link href="{{ asset('css/stockraflow.css') }}" rel="stylesheet">
</head>
<body class="login-page">

<div class="login-wrap">

    {{-- LEFT: Form --}}
    <div class="left-panel">
        <h1>Sign In</h1>
        <p class="subtitle">Enter your credentials to access StockraFlow.</p>

        {{-- Server-side error (Laravel Breeze) --}}
        @if ($errors->any())
            <div class="alert-error">
                <i data-feather="alert-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
            @csrf

            {{-- Email --}}
            <div class="form-group">
                <x-input-label for="email" value="Email Address" />
                <div class="input-wrap">
                    <x-text-input
                        type="email"
                        id="email"
                        name="email"
                        :value="old('email')"
                        placeholder="you@example.com"
                        autocomplete="email"
                        class="{{ $errors->has('email') ? 'is-error' : '' }}"
                        required
                    />
                </div>
                <div class="error-msg {{ $errors->has('email') ? 'show' : '' }}" id="emailErr">
                    {{ $errors->first('email') ?? 'Valid email required.' }}
                </div>
            </div>

            {{-- Password --}}
            <div class="form-group">
                <x-input-label for="password" value="Password" />
                <div class="input-wrap" style="position:relative;">
                    <x-text-input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        class="{{ $errors->has('password') ? 'is-error' : '' }}"
                        style="padding-right:40px;"
                        required
                    />
                    <button type="button" id="togglePassword"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;cursor:pointer;padding:0;
                                   display:flex;align-items:center;opacity:0.55;"
                            aria-pressed="false"
                            aria-label="Show password">
                        <i data-feather="eye" id="eyeIcon" style="width:16px;height:16px;stroke:rgba(255,255,255,0.8);"></i>
                    </button>
                </div>
                <div class="error-msg {{ $errors->has('password') ? 'show' : '' }}" id="passErr">
                    {{ $errors->first('password') ?? 'Password is required.' }}
                </div>
            </div>

            {{-- Forgot --}}
            <div class="forgot-row">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <x-primary-button class="btn-signin">Sign In</x-primary-button>
        </form>

        <div class="access-note">
            Access is granted by your administrator. Self-registration is not available.
        </div>
    </div>

    {{-- RIGHT: Branding --}}
    <div class="right-panel">
             <img src="{{ asset('images/Logo.png') }}" alt="StockraFlow">


        <div class="brand-name">STOCKRA<span>FLOW</span></div>
        <div class="tagline">Inventory Management System</div>
        <div class="divider"></div>
        <p class="right-note">
            Accounts are managed by your system administrator.<br>
            <strong>Self-registration is not available.</strong>
        </p>
    </div>

</div>

<script>
    feather.replace();

    const toggleBtn = document.getElementById('togglePassword');
    const passField = document.getElementById('password');
    const eyeIcon   = document.getElementById('eyeIcon');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const isHidden = passField.type === 'password';
            passField.type = isHidden ? 'text' : 'password';
            eyeIcon.setAttribute('data-feather', isHidden ? 'eye-off' : 'eye');
            feather.replace();
        });
    }

    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passInput  = document.getElementById('password');
    const emailErr   = document.getElementById('emailErr');
    const passErr    = document.getElementById('passErr');

    function setError(input, errEl, show) {
        input.classList.toggle('is-error', show);
        errEl.classList.toggle('show', show);
    }

    form.addEventListener('submit', function(e) {
        let valid = true;

        if (!emailInput.value.trim()) {
            setError(emailInput, emailErr, true);
            emailErr.textContent = 'Email is required.';
            valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value)) {
            setError(emailInput, emailErr, true);
            emailErr.textContent = 'Enter a valid email address.';
            valid = false;
        } else {
            setError(emailInput, emailErr, false);
        }

        if (!passInput.value) {
            setError(passInput, passErr, true);
            passErr.textContent = 'Password is required.';
            valid = false;
        } else {
            setError(passInput, passErr, false);
        }

        if (!valid) e.preventDefault();
    });

    emailInput.addEventListener('input', () => setError(emailInput, emailErr, false));
    passInput.addEventListener('input',  () => setError(passInput,  passErr,  false));
</script>

</body>
</html>