<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
        <!--begin::Login-->
<div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-white" id="kt_login">
    <!--begin::Aside-->
    <div class="login-aside d-flex flex-column flex-row-auto" style="background-color: #429dc4;">
        <!--begin::Aside Top-->
        <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
            <!--begin::Aside header-->
            <a href="#" class="text-center mb-10">
				@if(!empty($appSettings['app_logo']))
                    @php
                        $logoSrc = $appSettings['app_logo'];
                        // Check if logo starts with data: URI scheme, if not add it
                        if (!str_starts_with($logoSrc, 'data:image')) {
                            $logoSrc = 'data:image/png;base64,' . $logoSrc;
                        }
                    @endphp
                    <img src="{{ $logoSrc }}" class="max-h-200px" alt="{{ $appSettings['app_name'] ?? 'Logo' }}"/>
                @else
                    <img src="assets/media/dopi-logo.png" class="max-h-200px" alt=""/>
                @endif
			</a>
            <!--end::Aside header-->

            <!--begin::Aside title-->
            <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #fff;">
                {{ strtoupper($appSettings['app_name'] ?? 'DOPI STUDENT INFORMATION MANAGEMENT SYSTEM') }}
            </h3>
            <!--end::Aside title-->
        </div>
        <!--end::Aside Top-->

        <!--begin::Aside Bottom-->
        <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url(assets/media/front-1.png);background-size:100%"></div>
        <!--end::Aside Bottom-->
    </div>
    <!--begin::Aside-->

    <!--begin::Content-->
    <div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
        <!--begin::Content body-->
        <div class="d-flex flex-column-fluid flex-center">
            <!--begin::Signin-->
            <div class="login-form login-signin">
                <!--begin::Form-->
                <form class="form" id="kt_login_signin_form" action="{{ route('login') }}" method="POST">
                    @csrf
                    <!--begin::Title-->
                    <div class="pb-13 pt-lg-0 pt-5">
<h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">Welcome to {{ $appSettings['app_name'] ?? 'DOPI Student Information Management System' }}</h3>

                    </div>
                    <!--begin::Title-->

                    <!--begin::Form group-->
                    <div class="form-group">
                        <label class="font-size-h6 font-weight-bolder text-dark">Email</label>
                        <x-text-input class="form-control form-control-solid h-auto py-7 px-6 rounded-lg" id="login-email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <!--end::Form group-->

                    <!--begin::Form group-->
                    <div class="form-group">
                        <div class="d-flex justify-content-between mt-n5">
                            <label class="font-size-h6 font-weight-bolder text-dark pt-5">Password</label>
                        </div>
                        <x-text-input  class="form-control form-control-solid h-auto py-7 px-6 rounded-lg"  id="login-password" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <!--end::Form group-->

                    <!--begin::Action-->
                    <div class="form-group d-flex flex-wrap justify-content-between align-items-center px-8 opacity-60">
						<div class="checkbox-inline">
							<label class="checkbox checkbox-outline  text-primary font-size-h6 font-weight-bolder text-hover-primary pt-5 ">
								<input type="checkbox" name="remember" id="remember_me" >
								<span></span>
								Remember me
							</label>
						</div>
						<a href="javascript:;" id="kt_login_forgot" class="text-primary font-size-h6 font-weight-bolder text-hover-primary pt-5">Forget Password ?</a>
					</div>
                    <div class="pb-lg-0 pb-5 text-right">


                        <button type="submit"  class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3">Log in</button>

                    </div>
                    <!--end::Action-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Signin-->

            <!--begin::Signup-->
            <div class="login-form login-signup">

            </div>
            <!--end::Signup-->

            <!--begin::Forgot-->
            <div class="login-form login-forgot">
                <!--begin::Form-->
                <form class="form" novalidate="novalidate" id="forgot_password_form">
                    <!--begin::Title-->
                    <div class="pb-13 pt-lg-0 pt-5">
                        <h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">Forgotten Password ?</h3>
                        <p class="text-muted font-weight-bold font-size-h4">Enter your email to reset your password</p>
                    </div>
                    <!--end::Title-->

                    <!--begin::Form group-->
                    <div class="form-group">
                        <input class="form-control form-control-solid h-auto py-7 px-6 rounded-lg font-size-h6" type="email" placeholder="Email" id="email" name="email" autocomplete="off"/>
                    </div>

                    <div class="form-group  alert-area-display"></div>
                    <!--end::Form group-->

                    <!--begin::Form group-->
                    <div class="form-group d-flex flex-wrap pb-lg-0">
                        <button type="submit" id="kt_login_forgot_submit" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-4">Submit</button>
                        <button type="button" id="kt_login_forgot_cancel" class="btn btn-light-primary font-weight-bolder font-size-h6 px-8 py-4 my-3">Cancel</button>
                    </div>
                    <!--end::Form group-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Forgot-->
        </div>
        <!--end::Content body-->

        <!--begin::Content footer-->
        <div class="d-flex justify-content-lg-start justify-content-center align-items-end py-7 py-lg-0">
            <a href="#" class="text-primary font-weight-bolder font-size-h5">Terms</a>
            <a href="#" class="text-primary ml-10 font-weight-bolder font-size-h5">Plans</a>
            <a href="#" class="text-primary ml-10 font-weight-bolder font-size-h5">Contact Us</a>
        </div>

        <!--end::Content footer-->
    </div>
    <!--end::Content-->
</div>
<!--end::Login-->

<script>
// Ensure login form submits properly with CSRF token
document.addEventListener('DOMContentLoaded', function() {
    var loginForm = document.getElementById('kt_login_signin_form');
    if (loginForm) {
        // Verify CSRF token exists
        var csrfToken = loginForm.querySelector('input[name="_token"]');
        if (!csrfToken || !csrfToken.value) {
            console.error('CSRF token missing on page load!');
            // Try to get from meta tag
            var metaToken = document.querySelector('meta[name="csrf-token"]');
            if (metaToken && metaToken.content) {
                // Add token to form if missing
                if (!csrfToken) {
                    var hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = '_token';
                    hiddenInput.value = metaToken.content;
                    loginForm.insertBefore(hiddenInput, loginForm.firstChild);
                } else {
                    csrfToken.value = metaToken.content;
                }
            }
        }
        
        // Ensure form submits normally - don't prevent default
        loginForm.addEventListener('submit', function(e) {
            // Verify token is still present before submit
            var token = loginForm.querySelector('input[name="_token"]');
            if (!token || !token.value) {
                console.error('CSRF token missing on submit!');
                e.preventDefault();
                alert('Security token missing. Please refresh the page and try again.');
                window.location.reload();
                return false;
            }
            // Let form submit naturally
        }, true);
    }
});
</script>

</x-guest-layout>
