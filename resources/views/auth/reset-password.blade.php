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
				<img src="{{ asset('/assets/media/dopi-logo.png')}}" class="max-h-200px" alt=""/>
			</a>
            <!--end::Aside header-->

            <!--begin::Aside title-->
            <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #fff;">
                DAVAO ORIENTAL POLYTECHNIC INSTITUTE<br/>
               STUDENT INFORMATION SYSTEM
            </h3>
            <!--end::Aside title-->
        </div>
        <!--end::Aside Top-->

        <!--begin::Aside Bottom-->
        <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url({{ asset('/assets/media/front-1.png')}});background-size:100%"></div>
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
                <form class="form"  id="reset-password-form"  >
                   
                    <input type="hidden" id="token" value={{$id}}>
                    <div class="pb-13 pt-lg-0 pt-5">
                        <h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">Set your password</h3>
                       
                    </div>
                    <!--begin::Title-->

                    <!--begin::Form group-->
                    <div class="form-group">
                        <label class="font-size-h6 font-weight-bolder text-dark">Password</label>
                        <x-text-input class="form-control form-control-solid h-auto py-7 px-6 rounded-lg" id="password" type="password" name="password" placeholder="Password" required autofocus/>            
                        <span class="form-text text-muted"> Password must be at least 8 characters long and include at least one uppercase letter, one number, and one special character.</span>
                                                   
                    </div>
                    <!--end::Form group-->

                    <!--begin::Form group-->
                    <div class="form-group">
                        <div class="d-flex justify-content-between mt-n5">
                            <label class="font-size-h6 font-weight-bolder text-dark pt-5">Confirm Password</label>
                        </div>
                        <x-text-input  class="form-control form-control-solid h-auto py-7 px-6 rounded-lg"  id="confirm-password" type="password" name="confirm-password" placeholder="Confirm Password" required />
                     
                    </div>
                    <!--end::Form group-->
                    <div class="form-group  alert-area-display"></div>
                    <!--begin::Action-->
                    <div class="pb-lg-0 pb-5 text-right">
                        <button type="submit"  class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3" id="resetPasswordBtn">Submit</button>

                    </div>
                    <!--end::Action-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Signin-->

           
            </div>
            <!--end::Signup-->

         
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
    
</x-guest-layout>
