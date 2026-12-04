@props(['initialMode' => 'login', 'initialOpen' => false])

<section
    class="auth-experience"
    data-auth-experience
    data-auth-mode="{{ $initialMode }}"
    data-auth-open="{{ $initialOpen ? 'true' : 'false' }}"
    aria-hidden="{{ $initialOpen ? 'false' : 'true' }}"
    aria-busy="false"
>
    <button type="button" class="auth-experience__backdrop" data-auth-close aria-label="Close account panel" tabindex="-1"></button>

    <aside class="auth-dialog" role="dialog" aria-modal="true" aria-label="Log in or register" aria-hidden="{{ $initialOpen ? 'false' : 'true' }}" @if (!$initialOpen) inert @endif>
        <div class="auth-dialog__content">
            <div class="auth-mode-switch" role="group" aria-label="Choose an account form">
                <button
                    type="button"
                    class="auth-mode-switch__button{{ $initialMode === 'login' ? ' is-active' : '' }}"
                    data-auth-switch="login"
                    aria-pressed="{{ $initialMode === 'login' ? 'true' : 'false' }}"
                >
                    Log in
                </button>
                <button
                    type="button"
                    class="auth-mode-switch__button{{ $initialMode === 'register' ? ' is-active' : '' }}"
                    data-auth-switch="register"
                    aria-pressed="{{ $initialMode === 'register' ? 'true' : 'false' }}"
                >
                    Register
                </button>
            </div>

            <div class="auth-form-views" data-auth-form-views>
                <section
                    id="auth-login-panel"
                    class="auth-form-view{{ $initialMode === 'login' ? ' is-active' : '' }}"
                    data-auth-form="login"
                    aria-label="Log in"
                    aria-hidden="{{ $initialMode === 'login' ? 'false' : 'true' }}"
                >
                    <p class="theatre-kicker">MEMBER ENTRANCE</p>
                    <h2 class="auth-form-title">Welcome back.</h2>

                    <form method="POST" action="{{ route('login.store') }}" class="theatre-form">
                        @csrf

                        <div class="theatre-form-field">
                            <label for="auth-login-email">Email</label>
                            <input id="auth-login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="theatre-input">
                            @if ($initialMode === 'login')
                                @error('email')
                                    <p class="theatre-form-error">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div class="theatre-form-field">
                            <label for="auth-login-password">Password</label>
                            <input id="auth-login-password" name="password" type="password" autocomplete="current-password" required class="theatre-input">
                        </div>

                        <button type="submit" class="theatre-action w-full">Sign in</button>
                    </form>
                </section>

                <section
                    id="auth-register-panel"
                    class="auth-form-view{{ $initialMode === 'register' ? ' is-active' : '' }}"
                    data-auth-form="register"
                    aria-label="Registration"
                    aria-hidden="{{ $initialMode === 'register' ? 'false' : 'true' }}"
                >
                    <p class="theatre-kicker">CREATE YOUR PASS</p>
                    <h2 class="auth-form-title">Join the archive.</h2>

                    <form method="POST" action="{{ route('register.store') }}" class="theatre-form">
                        @csrf

                        <div class="theatre-form-field">
                            <label for="auth-register-name">Name</label>
                            <input id="auth-register-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required class="theatre-input">
                            @if ($initialMode === 'register')
                                @error('name')
                                    <p class="theatre-form-error">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div class="theatre-form-field">
                            <label for="auth-register-email">Email</label>
                            <input id="auth-register-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="theatre-input">
                            @if ($initialMode === 'register')
                                @error('email')
                                    <p class="theatre-form-error">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div class="theatre-form-field">
                            <label for="auth-register-password">Password</label>
                            <input id="auth-register-password" name="password" type="password" autocomplete="new-password" required class="theatre-input">
                            @if ($initialMode === 'register')
                                @error('password')
                                    <p class="theatre-form-error">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div class="theatre-form-field">
                            <label for="auth-register-password-confirmation">Confirm password</label>
                            <input id="auth-register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="theatre-input">
                        </div>

                        <button type="submit" class="theatre-action w-full">Create account</button>
                    </form>
                </section>
            </div>
        </div>
    </aside>
</section>

<noscript>
    <style>
        .auth-experience[data-auth-open='true'] .auth-dialog {
            transform: none !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
    </style>
</noscript>
