<x-guest-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/pages/login/portal.css') }}">
    @php
        $logo = $appSettings['app_logo'] ?? null;
        if ($logo && !str_starts_with($logo, 'data:image')) {
            $logo = 'data:image/png;base64,' . $logo;
        }
    @endphp
    <main class="portal">
        <div class="portal-card login login-1 login-signin-on" id="kt_login">
            <aside class="portal-brand">
                <svg class="portal-waves" viewBox="0 0 490 632" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="wave" x2="0.3" y2="1">
                            <stop stop-color="#52dcff" stop-opacity=".7"/>
                            <stop offset="1" stop-color="#009bd6" stop-opacity=".05"/>
                        </linearGradient>
                    </defs>
                    <path fill="url(#wave)" d="M0 0H200Q90 105 0 140Z M490 285C390 330 280 520 0 490V632H490Z"/>
                    <path fill="url(#wave)" d="M0 0H164Q66 82 0 99Z M490 340C340 380 275 550 0 502V632H490Z"/>
                    <path fill="#003458" opacity=".72" d="M0 519C170 566 269 640 490 611V632H0Z"/>
                    <path fill="var(--portal-gold)" d="M0 575C80 570 161 633 301 622C161 638 75 583 0 592Z"/>
                    <path fill="url(#wave)" d="M490 570Q335 634 208 622L490 635Z"/>
                </svg>
                <img class="portal-logo" src="{{ $logo ?: asset('assets/media/dopi-logo.png') }}" alt="">
                <strong>Davao Oriental<br>Polytechnic Institute</strong>
                <b>DOPI-SIMS</b>
                <span>{{ preg_replace('/^DOPI\s+/i', '', $appSettings['app_name'] ?? 'Student Information Management System') }}</span>
                <div class="portal-divider" aria-hidden="true"><i class="la la-graduation-cap"></i></div>
                <p>Connecting students, faculty,<br>and academic services.</p>
                <img class="portal-campus" src="{{ asset('assets/media/front-1.png') }}" alt="Davao Oriental Polytechnic Institute campus">
            </aside>
            <section class="portal-access">
                <div class="portal-caption">Academic portal</div>
                <form class="login-signin" id="kt_login_signin_form" action="{{ route('login') }}" method="POST">
                    @csrf
                    <h1>Welcome back</h1>
                    <p>Sign in to access your DOPI-SIMS account.</p>
                    <x-auth-session-status class="mb-4 text-success" :status="session('status')" />
                    <label for="login-email">Email address</label>
                    <div class="portal-field">
                        <i class="far fa-envelope" aria-hidden="true"></i>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your email address">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                    <label for="login-password">Password</label>
                    <div class="portal-field">
                        <i class="la la-lock" aria-hidden="true"></i>
                        <input id="login-password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                        <button type="button" id="toggle-password" aria-label="Show password" aria-controls="login-password">
                            <i class="far fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                    <div class="portal-options">
                        <label><input type="checkbox" name="remember" id="remember_me" @checked(old('remember'))> Remember me</label>
                        <a href="{{ route('password.request') }}" id="kt_login_forgot">Forgot password?</a>
                    </div>
                    <button type="submit">Sign in <i class="la la-arrow-right" aria-hidden="true"></i></button>
                </form>
                <div class="login-forgot" id="kt_login_forgot_form">
                    <form id="forgot_password_form">
                        <h1>Reset password</h1>
                        <p>Enter your email to reset your password.</p>
                        <label for="email">Email address</label>
                        <div class="portal-field">
                            <i class="far fa-envelope" aria-hidden="true"></i>
                            <input type="email" id="email" name="email" required autocomplete="email" placeholder="Enter your email address">
                        </div>
                        <div class="alert-area-display my-4" role="status"></div>
                        <button type="submit" id="kt_login_forgot_submit">Submit</button>
                        <button type="button" class="btn btn-link mt-3" id="kt_login_forgot_cancel">Back to sign in</button>
                    </form>
                </div>
                @if(!empty($appSettings['app_email']))
                    <div class="portal-support">
                        <i class="la la-headset" aria-hidden="true"></i>
                        <span>Having trouble signing in? <a href="mailto:{{ $appSettings['app_email'] }}">Contact support</a></span>
                    </div>
                @endif
                <footer>
                    &copy; {{ date('Y') }} Davao Oriental Polytechnic Institute. All rights reserved.
                    @if (!empty($appSettings['privacy_url']))
                        <a href="{{ $appSettings['privacy_url'] }}">Privacy Policy</a>
                    @endif
                    @if (!empty($appSettings['terms_url']))
                        <a href="{{ $appSettings['terms_url'] }}">Terms of Use</a>
                    @endif
                    <div class="portal-credit">
                        Powered by <a href="https://apmexitsolutions.com/" target="_blank" rel="noopener noreferrer">APMEX</a>
                    </div>
                </footer>
            </section>
        </div>
    </main>
    <script>
        document.getElementById('toggle-password').addEventListener('click', function () {
            const field = document.getElementById('login-password');
            const show = field.type === 'password';
            field.type = show ? 'text' : 'password';
            this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            this.firstElementChild.className = show ? 'far fa-eye-slash' : 'far fa-eye';
        });
    </script>
</x-guest-layout>
