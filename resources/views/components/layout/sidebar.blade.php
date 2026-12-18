<div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">
    <!--begin::Menu Container-->
    <div id="kt_aside_menu" class="aside-menu my-4 " data-menu-vertical="1" data-menu-scroll="1"
        data-menu-dropdown-timeout="500">
        <!--begin::Menu Nav-->
        <?php
        $currentURL = request()->url();
        $page = explode('/', $currentURL);
        ?>
        <ul class="menu-nav ">
            <!-- Dashboard - Universal for all roles -->
            <li class="menu-item  {{ $page[4] == 'dashboard' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="{{ Auth::user()->roles->name == 'assessment_office' ? '/assessment-office/dashboard' : '/' . Auth::user()->roles->name . '/dashboard' }}" class="menu-link "><span
                        class="svg-icon menu-icon">
                        <i class="fas fa-tachometer-alt text-primary"></i>
                    </span><span class="menu-text">Dashboard</span></a>
            </li>

            @if (Auth::user()->roles->name != 'student')
                @if (Auth::user()->roles->name == 'assessment_office')
                <!-- Assessment Office Menu Items -->
                <li class="menu-item {{ $page[4] == 'assessments' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/assessment-office/assessments" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-clipboard-check text-success"></i></span>
                    <span class="menu-text">Assessments</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'profile' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/assessment-office/profile" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-user-edit text-secondary"></i></span>
                    <span class="menu-text">Profile</span></a>
                </li>
                @endif

                @if (Auth::user()->roles->name == 'assessor')
                <!-- Assessor Menu Items -->
                <li class="menu-item {{ $page[4] == 'schedules' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/schedules" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-calendar-check text-info"></i></span>
                    <span class="menu-text">Schedules</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'students' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/students" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-user-graduate text-primary"></i></span>
                    <span class="menu-text">My Students</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'qualification' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/qualification" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-certificate text-success"></i></span>
                    <span class="menu-text">My Qualifications</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'analytics' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/analytics" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-chart-line text-warning"></i></span>
                    <span class="menu-text">Analytics & Reports</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'profile' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/profile" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-user-edit text-secondary"></i></span>
                    <span class="menu-text">Profile</span></a>
                </li>
                @endif

                @if (Auth::user()->roles->name == 'trainer')
                <!-- Trainer Menu Items -->
                <li class="menu-item {{ $page[4] == 'class-schedules' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/class-schedules" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-calendar-alt text-success"></i></span>
                    <span class="menu-text">Class Schedules</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'qualification_schedules' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/qualification_schedules" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-calendar-alt text-success"></i></span>
                    <span class="menu-text">Assessment Schedules</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'students' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/students" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-user-graduate text-primary"></i></span>
                    <span class="menu-text">My Students</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'assessments' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/assessments" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-clipboard-check text-warning"></i></span>
                    <span class="menu-text">Assessments</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'grades' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/grades" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-chart-line text-info"></i></span>
                    <span class="menu-text">Grades & Progress</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'my-qualifications' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/my-qualifications" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-certificate text-success"></i></span>
                    <span class="menu-text">My Qualifications</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'profile' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/profile" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-user-edit text-secondary"></i></span>
                    <span class="menu-text">Profile</span></a>
                </li>
                @endif

                @if (Auth::user()->roles->name == 'admin')
                <!-- Admin Menu Items -->
                <li class="menu-item {{ $page[4] == 'students' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                    href="/{{ Auth::user()->roles->name }}/students" class="menu-link "><span class="svg-icon menu-icon">
                    <i class="fas fa-user-graduate text-primary"></i></span>
                    <span class="menu-text">Students</span></a>
                </li>
                <li class="menu-item {{ $page[4] == 'trainer' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/trainer" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-chalkboard-teacher text-success"></i></span>
                        <span class="menu-text">Trainer</span>
                    </a>
                </li>
                <li class="menu-item {{ $page[4] == 'assessor' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/assessor" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-user-check text-info"></i></span>
                        <span class="menu-text">Assessor</span>
                    </a>
                </li>
                <li class="menu-item {{ $page[4] == 'users' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/users" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-users text-primary"></i></span>
                        <span class="menu-text">Users</span>
                    </a>
                </li>

                <li class="menu-item {{ $page[4] == 'diploma' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/diploma" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-graduation-cap text-primary"></i></span>
                        <span class="menu-text">Diploma Program</span>
                    </a>
                </li>
                <li class="menu-item {{ $page[4] == 'subject' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/subject" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-book text-warning"></i></span>
                        <span class="menu-text">Subject</span>
                    </a>
                </li>

                <li class="menu-item {{ $page[4] == 'qualification' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/qualification" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-medal text-warning"></i></span>
                        <span class="menu-text">Qualifications</span>
                    </a>
                </li>
                <li class="menu-item {{ $page[4] == 'registration' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/registration" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-user-plus text-success"></i></span>
                        <span class="menu-text">Registration</span>
                    </a>
                </li>
                <li class="menu-item {{ $page[4] == 'user-request' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/user-request" class="menu-link d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="svg-icon menu-icon"><i class="fas fa-inbox text-danger"></i></span>
                            <span class="menu-text">User Request</span>
                        </div>
                        <span class="badge badge-danger ml-2" id="counterRequestPending">{{-- {{ $userRequestCount }} --}}</span>
                    </a>
                </li>
                <li class="menu-item {{ $page[4] == 'subject-completions' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/subject-completions-list" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-check-circle text-success"></i></span>
                        <span class="menu-text">Subject Completions</span>
                    </a>
                </li>
                <li class="menu-item {{ $page[4] == 'requested-documents' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/student-requested-documents" class="menu-link d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="svg-icon menu-icon"><i class="fas fa-file-download text-info"></i></span>
                            <span class="menu-text">Requested Documents</span>
                        </div>
                        <span class="badge badge-warning ml-2" id="counterRequestedDocumentsPending" style="display: none;">0</span>
                    </a>
                </li>
                <li class="menu-item {{ request()->is('admin/reports*') ? ' menu-item-active' : '' }}">
                    <a href="{{ route('admin.reports') }}" class="menu-link" @if(request()->routeIs('admin.reports')) aria-current="page" @endif>
                        <span class="svg-icon menu-icon"><i class="fas fa-file-alt text-warning"></i></span>
                        <span class="menu-text">Reports Center</span>
                    </a>
                </li>

                <!-- Settings -->
                <li class="menu-section">
                    <h4 class="menu-text">System</h4>
                    <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                </li>
                <li class="menu-item {{ $page[4] == 'settings' ? ' menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/{{ Auth::user()->roles->name }}/settings" class="menu-link">
                        <span class="svg-icon menu-icon"><i class="fas fa-cog text-secondary"></i></span>
                        <span class="menu-text">App Settings</span>

                @endif
            @endif

            @if (Auth::user()->roles->name == 'student')
            <!-- Student Menu Items -->
            <li class="menu-item {{ $page[4] == 'profile' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                href="/{{ Auth::user()->roles->name }}/profile" class="menu-link "><span class="svg-icon menu-icon">
                <i class="fas fa-user-circle text-primary"></i></span>
                <span class="menu-text">Profile</span></a>
            </li>
            <li class="menu-item {{ $page[4] == 'requested-docs' ? ' menu-item-active' : '' }}" aria-haspopup="true"><a
                href="/{{ Auth::user()->roles->name }}/requested-docs" class="menu-link "><span class="svg-icon menu-icon">
                <i class="fas fa-file-alt text-info"></i></span>
                <span class="menu-text">Requests</span></a>
            </li>
            @endif
        </ul>
        <!--end::Menu Nav-->
    </div>
    <!--end::Menu Container-->
</div>
