<x-app-layout>
    <x-slot name="pageTitle">{{$page_title}}</x-slot>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="$page_title" />
        <!--end::Subheader-->
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class=" container{{($user->roles->name !=='student')? '-fluid':''}} ">
                <!--begin::Education-->
                <div class="d-flex flex-row">
                    <!--begin::Aside-->
                    @if($user->roles->name !=='student')
                        <x-pages.side-profile :$user />
                    @endif
                    
                    <!--end::Aside-->

                    <!--begin::Content-->
                    <div class="flex-row-fluid ml-lg-8">
                        <!--begin::Card-->
                        <div class="card card-custom gutter-bs">
                            <!--Begin::Header-->
                            <div class="card-header card-header-tabs-line">
                                <div class="card-toolbar">
                                    <ul class="nav nav-tabs nav-tabs-space-lg nav-tabs-line nav-tabs-bold nav-tabs-line-3x "
                                        role="tablist">
                                        <li class="nav-item mr-3" >
                                            <a class="nav-link active" data-toggle="tab" href="#personal-tab"">
                                                <span class="nav-icon mr-2">
                                                    <span class="svg-icon mr-3">
                                                        <!--begin::Svg Icon | path:/assets/media/svg/icons/Communication/Chat-check.svg--><svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                            height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none"
                                                                fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24"
                                                                    height="24" />
                                                                <path
                                                                    d="M4.875,20.75 C4.63541667,20.75 4.39583333,20.6541667 4.20416667,20.4625 L2.2875,18.5458333 C1.90416667,18.1625 1.90416667,17.5875 2.2875,17.2041667 C2.67083333,16.8208333 3.29375,16.8208333 3.62916667,17.2041667 L4.875,18.45 L8.0375,15.2875 C8.42083333,14.9041667 8.99583333,14.9041667 9.37916667,15.2875 C9.7625,15.6708333 9.7625,16.2458333 9.37916667,16.6291667 L5.54583333,20.4625 C5.35416667,20.6541667 5.11458333,20.75 4.875,20.75 Z"
                                                                    fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                                <path
                                                                    d="M2,11.8650466 L2,6 C2,4.34314575 3.34314575,3 5,3 L19,3 C20.6568542,3 22,4.34314575 22,6 L22,15 C22,15.0032706 21.9999948,15.0065399 21.9999843,15.009808 L22.0249378,15 L22.0249378,19.5857864 C22.0249378,20.1380712 21.5772226,20.5857864 21.0249378,20.5857864 C20.7597213,20.5857864 20.5053674,20.4804296 20.317831,20.2928932 L18.0249378,18 L12.9835977,18 C12.7263047,14.0909841 9.47412135,11 5.5,11 C4.23590829,11 3.04485894,11.3127315 2,11.8650466 Z M6,7 C5.44771525,7 5,7.44771525 5,8 C5,8.55228475 5.44771525,9 6,9 L15,9 C15.5522847,9 16,8.55228475 16,8 C16,7.44771525 15.5522847,7 15,7 L6,7 Z"
                                                                    fill="#000000" />
                                                            </g>
                                                        </svg>
                                                        <!--end::Svg Icon-->
                                                    </span> </span>
                                                <span class="nav-text font-weight-bold">Personal</span>
                                            </a>
                                        </li>
                                        <li class="nav-item mr-3">
                                            <a class="nav-link" data-toggle="tab" href="#account-tab">
                                                <span class="nav-icon mr-2">
                                                    <span
                                                        class="svg-icon mr-3"><!--begin::Svg Icon | path:assets/media/svg/icons/Devices/Display1.svg--><svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                            height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none"
                                                                fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24"
                                                                    height="24" />
                                                                <path
                                                                    d="M11,20 L11,17 C11,16.4477153 11.4477153,16 12,16 C12.5522847,16 13,16.4477153 13,17 L13,20 L15.5,20 C15.7761424,20 16,20.2238576 16,20.5 C16,20.7761424 15.7761424,21 15.5,21 L8.5,21 C8.22385763,21 8,20.7761424 8,20.5 C8,20.2238576 8.22385763,20 8.5,20 L11,20 Z"
                                                                    fill="#000000" opacity="0.3" />
                                                                <path
                                                                    d="M3,5 L21,5 C21.5522847,5 22,5.44771525 22,6 L22,16 C22,16.5522847 21.5522847,17 21,17 L3,17 C2.44771525,17 2,16.5522847 2,16 L2,6 C2,5.44771525 2.44771525,5 3,5 Z M4.5,8 C4.22385763,8 4,8.22385763 4,8.5 C4,8.77614237 4.22385763,9 4.5,9 L13.5,9 C13.7761424,9 14,8.77614237 14,8.5 C14,8.22385763 13.7761424,8 13.5,8 L4.5,8 Z M4.5,10 C4.22385763,10 4,10.2238576 4,10.5 C4,10.7761424 4.22385763,11 4.5,11 L7.5,11 C7.77614237,11 8,10.7761424 8,10.5 C8,10.2238576 7.77614237,10 7.5,10 L4.5,10 Z"
                                                                    fill="#000000" />
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span> </span>
                                                <span class="nav-text font-weight-bold">Account</span>
                                            </a>
                                        </li>{{--  --}}

                                    </ul>
                                </div>
                            </div>
                            <!--end::Header-->

                            <!--Begin::Body-->
                            <div class="card-body px-0">
                                <div class="tab-content pt-5">
                                    <!--begin::Tab Content-->
                                    <div class="tab-pane active" id="personal-tab" role="tabpanel">
                                        <form class="form" id="update-profile">
                                            <input type="hidden" value="{{ $user->id }}" id="userid" />
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-9 col-xl-6 offset-xl-2">
                                                    <h3 class="font-size-h6 mb-5">Personal Information:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label">Photo</label>
                                                <div class="col-lg-9 col-xl-9">
                                                    <div class="image-input image-input-outline image-input-circle"
                                                        id="kt_user_avatar"
                                                        style="background-image: url(/assets/media/users/blank.png)">
                                                        <div class="image-input-wrapper" id="photo"
                                                            style="background-image: url({{ $user->photo }})">
                                                        </div>

                                                        <label
                                                            class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                            data-action="change" data-toggle="tooltip" title=""
                                                            data-original-title="Change avatar">
                                                            <i class="fa fa-pen icon-sm text-muted"></i>
                                                            <input type="file" name="profile_avatar"
                                                                accept=".png, .jpg, .jpeg" />
                                                            <input type="hidden" name="profile_avatar_remove"
                                                                id="profile_avatar_remove" />
                                                        </label>

                                                        <span
                                                            class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                            data-action="cancel" data-toggle="tooltip"
                                                            title="Cancel avatar">
                                                            <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                        </span>

                                                        <span
                                                            class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                            data-action="remove" data-toggle="tooltip"
                                                            title="Remove avatar">
                                                            <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Firstname</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input class="form-control form-control-lg form-control-solid"
                                                        type="text" value="{{ $user->fname }}" id="fname"
                                                        required />
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Middlename</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input class="form-control form-control-lg form-control-solid"
                                                        type="text" value="{{ $user->mname }}" id="mname" />
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Lastname</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input class="form-control form-control-lg form-control-solid"
                                                        type="text" value="{{ $user->lname }}" id="lname"
                                                        required />
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Gender</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <select class="form-control form-control-lg form-control-solid"
                                                            id="gender" required>
                                                            <option value="Male"
                                                                {{ $user->gender == 'Male' ? 'selected' : '' }}>Male
                                                            </option>
                                                            <option value="Female"
                                                                {{ $user->gender == 'Female' ? 'selected' : '' }}>Female
                                                            </option>
                                                        </select>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Civil Status</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <select class="form-control form-control-lg form-control-solid"
                                                            id="civil_status" required>
                                                            <option value="Single"
                                                                {{ $user->civil_status == 'Single' ? 'selected' : '' }}>Single
                                                            </option>
                                                            <option value="Married"
                                                                {{ $user->civil_status == 'Married' ? 'selected' : '' }}>Married
                                                            </option>
                                                            <option value="Separated"
                                                                {{ $user->civil_status == 'Separated' ? 'selected' : '' }}>Separated
                                                            </option>
                                                            <option value="Widowed"
                                                                {{ $user->civil_status == 'Widowed' ? 'selected' : '' }}>Widowed
                                                            </option>
                                                        </select>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Birthdate</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group date">
                                                        <input type="text"
                                                            class="form-control form-control-lg form-control-solid"
                                                            readonly="" id="bdate"
                                                            value="{{ $user->birthdate }}" required>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">
                                                                <i class="la la-calendar"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="separator separator-dashed my-10"></div>

                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-9 col-xl-6 offset-xl-3">
                                                    <h3 class="font-size-h6 mb-5">Contact Information</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->

                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Address</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="la la-location-arrow"></i></span></div>
                                                        <textarea id="address" class="form-control form-control-solid" rows="3"
                                                            placeholder="Prk. Kapwa Poblacion Lupon Davao Oriental" required>{{ $user->address }}</textarea>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label">Mobile
                                                    <b>(+63)</b></label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="la la-mobile"></i></span></div>
                                                        <input type="tel" id="mobile"
                                                            class="form-control form-control-lg form-control-solid"
                                                            minlength="10" maxlength="10" placeholder="9091434467"
                                                            value="{{ $user->contact_no }}" required />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label">Email
                                                    Address</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="la la-at"></i></span></div>
                                                        <input type="text"
                                                            class="form-control form-control-lg form-control-solid"
                                                            id="email" placeholder="jonh@gmail.com"
                                                            value="{{ $user->email }}" readonly />
                                                    </div> <span class="form-text text-muted">We'll never share your
                                                        email with anyone else.</span>

                                                </div>

                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label"></label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="form-group  alert-area-display"></div>
                                                </div>
                                            </div>
                                            <div class="separator separator-dashed my-10"></div>

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label"></label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg profile-btn">
                                                        <button type="submit"
                                                            class="btn btn-success font-weight-bold"
                                                            id="updateProfile">Save Changes</button>

                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                    <!--end::Tab Content-->
                                    <!--begin::Tab Content-->
                                    <div class="tab-pane" id="account-tab" role="tabpanel">
                                        <form class="form" id="update-password-form">
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-9 col-xl-6 offset-xl-3  mb-5">
                                                    <h3 class="font-size-h6">Change Password:</h3>
                                                    <span class="text-muted font-weight-bold font-size-sm mt-1">Change your account password</span>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">Current Password</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="la la-lock"></i></span></div>
                                                        <input type="password" class="form-control form-control-lg form-control-solid" placeholder="Current Password" id="current-password"  required/>
                                                    </div>
                                                       
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label
                                                    class="col-xl-3 col-lg-3 text-right col-form-label">New Password</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="la la-lock"></i></span></div>
                                                        <input type="password" class="form-control form-control-lg form-control-solid" placeholder="New Password" id="password"  required/>
                                                    </div>
                                                    <span class="form-text text-muted"> Password must be at least 8 characters long and include at least one uppercase letter, one number, and one special character.</span>
                                                       
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label">Verify Password</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg input-group-solid">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="la la-lock"></i></span></div>
                                                            <input type="password" class="form-control form-control-lg form-control-solid" placeholder="Verify Password" id="confirm-password" required />
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label"></label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="form-group  alert-area-display"></div>
                                                </div>
                                            </div>
                                            <div class="separator separator-dashed my-10"></div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label"></label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group input-group-lg profile-btn">
                                                        <button type="submit"
                                                            class="btn btn-success font-weight-bold"
                                                            id="updateProfilePassword">Save Changes</button>
                                                    </div>
                                                </div>
                                            </div>

                                           
                                        </form>
                                    </div>
                                    <!--end::Tab Content-->
                                </div>
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Education-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->



    </div>
    <!--end::Content-->



</x-app-layout>
