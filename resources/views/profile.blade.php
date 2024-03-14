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
                                        <form class="form p-4" id="update-profile">
                                            <input type="hidden" value="{{ $user->id }}" id="userid" />
                                            <!--begin::Heading-->
                                            <div class="form-group row">
                                                <label class="col-xl-1 col-lg-1 text-right col-form-label">Photo</label>
                                                <div class="col-lg-9 col-xl-9">
                                                    <div class="image-input image-input-outline image-input-circle"
                                                        id="kt_user_avatar"
                                                        style="background-image: url(/assets/media/users/blank.png)">
                                                      
                                                      
                                                        <div class="image-input-wrapper" id="photo"
                                                            style="background-image: url({{ $profile->photo }})">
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
                                            <div class="separator separator-dashed my-10"></div>
                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12 ">
                                                    <h3 class="font-size-h5 mb-5">Personal Information:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class="form-group row">
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">ULI</label>
                                                <div class="col-xl-3 col-md-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="uli" placeholder="Enter ULI" value="{{ $profile->uli }}" disabled/>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">First Name</label>
                                                <div class="col-xl-2 col-md-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="fname" placeholder="Jonh" value="{{ $user->fname }}" disabled />
                                                </div>
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Middle Name</label>
                                                <div class="col-xl-2 col-md-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="mname" placeholder="Mayer"  value="{{ $user->mname }}"/>
                                                </div>
                                                <label class="col-xl-1 col-lg-2 col-md-2 text-right col-form-label">Last Name</label>
                                                <div class="col-xl-2 col-md-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="lname" placeholder="Doe" value="{{ $user->lname }}"disabled/>
                                                </div>
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Extension</label>
                                                <div class="col-xl-2  col-md-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="ext" placeholder="Jr., Sr." value="{{ $user->ext }}"/>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Gender</label>
                                                <div class="col-xl-2 col-md-4">
                                                    <div class="input-group input-group-lg ">
                                                        <select class="form-control form-control-lg " id="gender" disabled>
                                                        <option value="Male"
                                                                {{ $profile->gender == 'Male' ? 'selected' : '' }}>Male
                                                            </option>
                                                            <option value="Female"
                                                                {{ $profile->gender == 'Female' ? 'selected' : '' }}>Female
                                                            </option>
                                                        </select>

                                                    </div>
                                                </div>
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Civil Status</label>
                                                <div class="col-xl-2 col-md-4">
                                                    <div class="input-group input-group-lg ">
                                                        <select class="form-control form-control-lg " id="civil_status"
                                                        disabled>
                                                           <option value="Single"
                                                                {{ $profile->civil_status == 'Single' ? 'selected' : '' }}>Single
                                                            </option>
                                                            <option value="Married"
                                                                {{ $profile->civil_status == 'Married' ? 'selected' : '' }}>Married
                                                            </option>
                                                            <option value="Separated"
                                                                {{ $profile->civil_status == 'Separated' ? 'selected' : '' }}>Separated
                                                            </option>
                                                            <option value="Widowed"
                                                                {{ $profile->civil_status == 'Widowed' ? 'selected' : '' }}>Widowed
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Birtdate</label>
                                                <div class="col-xl-2 col-md-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                    value="{{ $profile->birthdate }}" id="bdate" readonly disabled/>
                                                </div>
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Nationality</label>
                                                <div class="col-xl-2 col-md-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                    value="{{ $profile->nationality }}"placeholder="Filipino" id="nationality" disabled/>
                                                </div>
                                            </div>
                                        
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12">
                                                    <h3 class="font-size-h5 mb-5">Birth Place:</h3>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                               
                                            </div>
                                        
                                            <!--end::Heading-->
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12">
                                                    <h3 class="font-size-h5 mb-5">Contact Information:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->

                                            <div class="form-group row">
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Mobile <b>(+63)</b></label>
                                                <div class="col-xl-3 col-md-3">
                                                    <div class="input-group input-group-lg ">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                                    class="la la-mobile"></i></span></div>
                                                        <input type="tel" id="mobile"
                                                            class="form-control form-control-lg "
                                                            placeholder="9091434467" value="{{ $profile->mobile }}" maxlength="10" minlength="10" disabled />
                                                    </div>

                                                </div>
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Tel.</label>
                                                <div class="col-xl-3 col-md-3">
                                                    <div class="input-group input-group-lg ">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                                    class="la la-phone"></i></span></div>
                                                        <input type="tel" id="tel"
                                                            class="form-control form-control-lg "
                                                            placeholder="212-456-7890" value="{{ $profile->tel }}" disabled/>
                                                    </div>

                                                </div>
                                               
                                            </div>
                                            
                                            <div class="form-group row">
                                            <label class="col-xl-2 col-md-2 text-right col-form-label">Email Address</label>
                                                <div class="col-xl-3 col-md-4">
                                                    <div class="input-group input-group-lg ">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                                    class="la la-at"></i></span></div>
                                                        <input type="email" class="form-control form-control-lg "
                                                            id="email" placeholder="jonh@gmail.com" value="{{ $user->email }}" disabled/>
                                                    </div>
                                                    <span class="form-text text-muted">We'll never share your email with anyone
                                                        else.</span>
                                                </div>
                                            </div>
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12">
                                                    <h3 class="font-size-h5 mb-5">Complete Permanent Mailing Address:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class="form-group row">
                                                <label class="col-xl-12 col-md-12  col-form-label ">{{$profile->address}}</label>
                                                
                                            </div>
                                            
                                          
                                        
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12">
                                                    <h3 class="font-size-h5 mb-5">Parents/Guardian:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class="form-group row">
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Full Name</label>
                                                <div class="col-md-4 col-xl-3">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="guardian_name" placeholder="Jonh Doe" value="{{$profile->guardian_name}}" disabled/>

                                                </div>
                                               
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Address</label>
                                                <div class="col-md-8 col-xl-8">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="guardian_address" value="{{$profile->guardian_address}}" placeholder="Poblacion Lupon Davao Oriental" disabled/>
                                                </div>
                                            </div>
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12">
                                                    <h3 class="font-size-h5 mb-5">Educational Background:</h3>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">High School</label>
                                                <div class="col-md-5 col-xl-5">
                                                    <input class="form-control form-control-lg " type="text"
                                                        placeholder="High School" id="highschool"   value="{{$profile->highschool}}" disabled/>
                                                </div>
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Year Graduated</label>
                                                <div class="col-md-2 col-xl-2">
                                                    <input class="form-control form-control-lg " type="text"
                                                        placeholder="Year Graduated" id="high_year" value="{{$profile->high_year_graduated}}"   disabled/>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Elementary</label>
                                                <div class="col-md-5 col-xl-5">
                                                    <input class="form-control form-control-lg " type="text"
                                                        placeholder="Elementary" id="elementary" value="{{$profile->elementary}}" disabled/>
                                                </div>
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Year Graduated</label>
                                                <div class="col-md-2 col-xl-2">
                                                    <input class="form-control form-control-lg " type="number"
                                                        placeholder="Year Graduated" id="elem_year"  value="{{$profile->elem_year_graduated}}"   disabled/>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Last School Attended</label>
                                                <div class="col-md-5 col-xl-5">
                                                    <input class="form-control form-control-lg " type="text"
                                                        placeholder="Davao Oriental State University" id="last_school_att" value="{{$profile->last_school_att}}" disabled />
                                                </div>
                                                <label class="col-xl-2 col-md-2 text-right col-form-label">Year</label>
                                                <div class="col-md-2 col-xl-2">
                                                    <input class="form-control form-control-lg " type="text"
                                                        placeholder="2023-2024" id="last_school_att_year"   value="{{$profile->last_school_att_year}}" disabled/>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12">
                                                    <h3 class="font-size-h5 mb-5">Educational Attainment Before the Training:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class="form-group row">
                                            
                                                <div class="col-md-4 col-xl-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        placeholder="College Undergraduate" id="educational_att" disabled />
                                                </div>
                                            </div>
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-9 col-xl-9 ">
                                                    <h3 class="font-size-h5 mb-5">Learner/Trainee/Student (Clients) Classification:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class=" row">
                                            @if($classifications !== null)
                                                @if($classifications->count() > 0)
                                                            <ul>
                                                                @foreach($classifications as $classification)
                                                                    <li>{{ $classification->name }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <p>No classifications found.</p>
                                                        @endif
                                                @endif
                                            </div>
                                            <div class="form-group row class_specify mt-5 " style="display: none">
                                                
                                                <label class="col-xl-3 col-md-5 text-right col-form-label">Please Specify</label>
                                                <div class="col-md-4 col-xl-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="other_class" />
                                                </div>
                                            </div>
                                            <div class="separator separator-dashed my-10"></div>
                                            <!--begin::Heading-->
                                            <div class="row">
                                                <div class="col-lg-9 col-xl-9 ">
                                                    <h3 class="font-size-h5 mb-5">Submitted Documents:</h3>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <div class=" row">
                                            @if($documents !== null)
                                            @if($documents->count() > 0)
                                                    <ul>
                                                        @foreach($documents as $document)
                                                            <li>{{ $document->name }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p>No classifications found.</p>
                                                @endif
                                            @endif
                                            </div>
                                            <div class="form-group row doc_other " style="display: none">
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Please Specify</label>
                                                <div class="col-md-4 col-xl-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="doc_class"  />
                                                </div>
                                                
                                            </div>
                                            <div class="form-group row doc_tor " style="display: none">
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Please Specify what School</label>
                                                <div class="col-md-4 col-xl-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="tor_school" />
                                                </div>
                                            </div>
                                            <div class="form-group row doc_note " style="display: none">
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Note</label>
                                                <div class="col-md-4 col-xl-4">
                                                    <input class="form-control form-control-lg " type="text"
                                                        id="prom_note" />
                                                </div>
                                            </div>
                                            @if($profile->remarks != null)
                                            <div class="form-group row doc_note ">
                                                <label class="col-xl-1 col-md-2 text-right col-form-label">Remarks:<span style="font-style:italic">(Lacking)</span></label>
                                                <div class="col-md-4 col-xl-4">
                                                {{$profile->remarks}}
                                                </div>
                                            </div>
                                            @endif
                                            <div class="separator separator-dashed my-10"></div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 text-right col-form-label"></label>
                                                <div class="col-lg-12 col-xl-12">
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
