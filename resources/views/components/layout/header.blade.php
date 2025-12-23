<div id="kt_header" class="header  header-fixed ">
    <!--begin::Container-->
    <input type="hidden" value="{{Auth::user()->roles->name}}" id="auth-user-role"/>
    <input type="hidden" value="{{Auth::id()}}" id="auth-user-id"/>
    <div class=" container-fluid  d-flex align-items-stretch justify-content-between">
        <!--begin::Header Menu Wrapper-->
        <div class="header-menu-wrapper header-menu-wrapper-left" id="kt_header_menu_wrapper">
            <!--begin::Header Menu-->
            <div id="kt_header_menu" class="header-menu header-menu-mobile  header-menu-layout-default ">
                <!--begin::Header Nav-->
                <ul class="menu-nav ">

                    <h3>{{ ucwords(Auth::user()->roles->name) }} Module | <span id="w_sem_sy"></span></h3>


                </ul>
                <!--end::Header Nav-->
            </div>
            <!--end::Header Menu-->
        </div>
        <!--end::Header Menu Wrapper-->

        <!--begin::Topbar-->
        <div class="topbar">
            <!--begin::Notifications-->
            <div class="dropdown">
                <!--begin::Toggle-->
                <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
                    <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1 pulse pulse-primary">
                        <span class="svg-icon svg-icon-xl svg-icon-primary">
                            <!--begin::Svg Icon | path:'/assets/media/svg/icons/Code/Compiling.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <path
                                        d="M2.56066017,10.6819805 L4.68198052,8.56066017 C5.26776695,7.97487373 6.21751442,7.97487373 6.80330086,8.56066017 L8.9246212,10.6819805 C9.51040764,11.267767 9.51040764,12.2175144 8.9246212,12.8033009 L6.80330086,14.9246212 C6.21751442,15.5104076 5.26776695,15.5104076 4.68198052,14.9246212 L2.56066017,12.8033009 C1.97487373,12.2175144 1.97487373,11.267767 2.56066017,10.6819805 Z M14.5606602,10.6819805 L16.6819805,8.56066017 C17.267767,7.97487373 18.2175144,7.97487373 18.8033009,8.56066017 L20.9246212,10.6819805 C21.5104076,11.267767 21.5104076,12.2175144 20.9246212,12.8033009 L18.8033009,14.9246212 C18.2175144,15.5104076 17.267767,15.5104076 16.6819805,14.9246212 L14.5606602,12.8033009 C13.9748737,12.2175144 13.9748737,11.267767 14.5606602,10.6819805 Z"
                                        fill="#000000" opacity="0.3"></path>
                                    <path
                                        d="M8.56066017,16.6819805 L10.6819805,14.5606602 C11.267767,13.9748737 12.2175144,13.9748737 12.8033009,14.5606602 L14.9246212,16.6819805 C15.5104076,17.267767 15.5104076,18.2175144 14.9246212,18.8033009 L12.8033009,20.9246212 C12.2175144,21.5104076 11.267767,21.5104076 10.6819805,20.9246212 L8.56066017,18.8033009 C7.97487373,18.2175144 7.97487373,17.267767 8.56066017,16.6819805 Z M8.56066017,4.68198052 L10.6819805,2.56066017 C11.267767,1.97487373 12.2175144,1.97487373 12.8033009,2.56066017 L14.9246212,4.68198052 C15.5104076,5.26776695 15.5104076,6.21751442 14.9246212,6.80330086 L12.8033009,8.9246212 C12.2175144,9.51040764 11.267767,9.51040764 10.6819805,8.9246212 L8.56066017,6.80330086 C7.97487373,6.21751442 7.97487373,5.26776695 8.56066017,4.68198052 Z"
                                        fill="#000000"></path>
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span> <span class="pulse-ring"></span>
                    </div>
                </div>
                <!--end::Toggle-->


            </div>
            <!--end::Notifications-->
            <!--begin::User-->
            <div class="topbar-item">
                <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Member Profile" data-placement="top">
                    <a href="#" class="d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="d-flex text-right">
                            <span class="text-muted font-weight-bold">Hi&nbsp;</span>
                            <span class="text-dark-75 font-weight-bold">{{ Auth::user()->fname }}</span>
                        </div>

                        <div class="symbol symbol-35 symbol-light-success ml-2">
                            @if(Auth::user()->roles->name === 'assessor')
                                <img alt="Pic" src="{{ route('assessor.profile.photo') }}" style="width: 35px; height: 35px; object-fit: cover; border-radius: 50%;"/>
                            @elseif(optional(Auth::user()->profile)->photo != null)
                                <img alt="Pic" src="{{Auth::user()->profile->photo}}" style="width: 35px; height: 35px; object-fit: cover; border-radius: 50%;"/>
                            @else
                                <span class="symbol-label">{{mb_substr(Auth::user()->fname, 0, 1)}}</span>
                            @endif
                        </div>
                        <i class="fa fa-angle-down ml-3" id="profile-arrow"></i>
                    </a>

                    <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right" id="user-profile">
                        <li class="navi-item">
                            <a href="{{ Auth::user()->roles->name == 'assessment_office' ? '/assessment-office/profile' : '/' . Auth::user()->roles->name . '/profile' }}" class="navi-link">
                                <span class="navi-icon"><i class="la la-user"></i></span>
                                <span class="navi-text">My Profile</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="javascript:void(0)" id="setSemSY" class="navi-link">
                                <span class="navi-icon"><i class="la la-calendar"></i></span>
                                <span id="setSemSY" class="navi-text">Sem|SY</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: inline; margin: 0; padding: 0;">
                                @csrf
                                <button type="submit" class="navi-link" style="background: none; border: none; cursor: pointer; width: 100%; text-align: left; padding: 0; margin: 0;" onclick="clearPWACache()">
                                    <span class="navi-icon"><i class="la la-sign-out"></i></span>
                                    <span class="navi-text">{{ __('Log Out') }}</span>
                                </button>
                            </form>
                        </li>

                    </div>
                </div>

            </div>
            <!--end::User-->
        </div>
        <!--end::Topbar-->
    </div>
    <!--end::Container-->
</div>
<x-pages.diploma.sem-sy-settings-modal />
