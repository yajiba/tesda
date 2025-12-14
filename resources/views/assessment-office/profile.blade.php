<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Profile - ' . $user->fname . ' ' . $user->lname" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!--begin::Profile Card-->
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-user-cog text-primary"></i>
                                    </span>
                                    <h3 class="card-label">Profile Information</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                <form id="kt_profile_form" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-xl-3">
                                            <div class="text-center">
                                                <!-- Profile Picture Upload Widget -->
                                                <div class="image-input image-input-outline image-input-circle" id="kt_profile_avatar" style="background-image: url(/assets/media/users/blank.png)">
                                                    <div class="image-input-wrapper" id="profile_photo" style="background-image: url({{ $user->profile->photo ?? '/assets/media/users/blank.png' }})"></div>

                                                    <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="Change Profile Picture">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="file" name="profile_photo" accept=".png, .jpg, .jpeg" />
                                                        <input type="hidden" name="profile_photo_remove" id="profile_photo_remove" />
                                                    </label>

                                                    <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel">
                                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                    </span>

                                                    <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="Remove Profile Picture">
                                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                    </span>
                                                </div>

                                                <h4 class="font-weight-bold mt-5">{{ $user->fname }} {{ $user->lname }}</h4>
                                                <div class="text-muted">Assessment Office</div>
                                                <div class="mt-2">
                                                    <span class="label label-lg font-weight-bold label-light-primary label-inline">Active</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-9">
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>First Name <span class="text-danger">*</span></label>
                                                        <input class="form-control form-control-lg form-control-solid" type="text" name="fname" value="{{ $user->fname }}" placeholder="First Name" required />
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Middle Name</label>
                                                        <input class="form-control form-control-lg form-control-solid" type="text" name="mname" value="{{ $user->mname }}" placeholder="Middle Name" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Last Name <span class="text-danger">*</span></label>
                                                        <input class="form-control form-control-lg form-control-solid" type="text" name="lname" value="{{ $user->lname }}" placeholder="Last Name" required />
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Email <span class="text-danger">*</span></label>
                                                        <input class="form-control form-control-lg form-control-solid" type="email" name="email" value="{{ $user->email }}" placeholder="Email" required />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Contact Number</label>
                                                        <input class="form-control form-control-lg form-control-solid" type="text" name="contact_no" value="{{ $user->profile->mobile ?? '' }}" placeholder="Contact Number" />
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Member Since</label>
                                                        <input class="form-control form-control-lg form-control-solid" type="text" value="{{ date('M d, Y', strtotime($user->created_at)) }}" readonly />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="form-group">
                                                        <label>Address</label>
                                                        <textarea class="form-control form-control-lg form-control-solid" name="address" rows="3" placeholder="Complete Address">{{ $user->profile->full_address ?? '' }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <button type="submit" class="btn btn-primary font-weight-bold mr-2" id="kt_profile_submit">
                                                        <i class="fas fa-save"></i> Update Profile
                                                    </button>
                                                    <button type="reset" class="btn btn-clean font-weight-bold">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--end::Profile Card-->

                        <!--begin::Password Card-->
                        <div class="card card-custom">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-key text-primary"></i>
                                    </span>
                                    <h3 class="card-label">Change Password</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                <form id="assessment_office_password_form" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-xl-4">
                                            <div class="form-group">
                                                <label>Current Password <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-lg form-control-solid" type="password" name="current_password" placeholder="Enter current password" required />
                                            </div>
                                        </div>
                                        <div class="col-xl-4">
                                            <div class="form-group">
                                                <label>New Password <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-lg form-control-solid" type="password" name="password" placeholder="Enter new password" required />
                                            </div>
                                        </div>
                                        <div class="col-xl-4">
                                            <div class="form-group">
                                                <label>Confirm New Password <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-lg form-control-solid" type="password" name="password_confirmation" placeholder="Confirm new password" required />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <button type="submit" class="btn btn-primary font-weight-bold mr-2" id="assessment_office_password_submit">
                                                <i class="fas fa-key"></i> Update Password
                                            </button>
                                            <button type="reset" class="btn btn-clean font-weight-bold">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--end::Password Card-->
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

    @push('scripts')
    <script>
        // Global variables for profile data
        window.assessmentOfficeProfileData = {
            updateUrl: '/assessment-office/profile/update',
            passwordUrl: '/assessment-office/password/update',
            csrfToken: '{{ csrf_token() }}'
        };
    </script>
    <script src="{{ asset('assets/js/pages/assessment-office-profile.js') }}"></script>
    @endpush
</x-app-layout>
