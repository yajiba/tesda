<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">



                <!-- Enhanced Statistics Cards Row -->
                <div class="row">
                    <!-- Total Students Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/students" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-primary mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-users text-primary icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Total Students</span>
                                            <span class="text-muted font-weight-bold">Active registrations</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($total_users)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">registered</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-success font-weight-bold font-size-sm">
                                                <i class="fas fa-arrow-up"></i>
                                                {{$recent_registrations}} this month
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Active Trainers Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/trainer" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-success mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-chalkboard-teacher text-success icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Active Trainers</span>
                                            <span class="text-muted font-weight-bold">Teaching staff</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($active_trainers)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">active</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-info font-weight-bold font-size-sm">
                                                <i class="fas fa-certificate"></i>
                                                {{$active_qualifications}} qualifications
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Active Assessors Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/assessor" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-warning mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-user-check text-warning icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Active Assessors</span>
                                            <span class="text-muted font-weight-bold">Assessment staff</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($active_assessors)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">active</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-warning font-weight-bold font-size-sm">
                                                <i class="fas fa-clock"></i>
                                                {{$upcoming_assessments}} upcoming
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Courses Offered Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/diploma" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-info mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-graduation-cap text-info icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Courses Offered</span>
                                            <span class="text-muted font-weight-bold">Active programs</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($course_offered)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">programs</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-info font-weight-bold font-size-sm">
                                                <i class="fas fa-user-graduate"></i>
                                                {{$current_enrollments}} enrolled
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Secondary Statistics Row -->
                <div class="row">
                    <!-- Completion Rate Card -->
                    <div class="col-xl-4">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-success mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-chart-line text-success icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4">{{$completion_rate}}%</span>
                                        <span class="text-muted font-weight-bold">Course Completion Rate</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Registrations Card -->
                    <div class="col-xl-4">
                        <a href="/admin/students" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 140px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-warning mr-4">
                                            <span class="symbol-label">
                                                <i class="fas fa-hourglass-half text-warning icon-xl"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 font-weight-bolder font-size-h4">{{number_format($pending_registrations)}}</span>
                                            <span class="text-muted font-weight-bold">Pending Registrations</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Monthly Registrations Chart -->
                    <div class="col-xl-4">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-primary mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-chart-bar text-primary icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4">
                                            {{array_sum(array_column($monthly_registrations, 'count'))}}
                                        </span>
                                        <span class="text-muted font-weight-bold">Total Registrations (6 months)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Row -->
                <div class="row">
                    <!-- Recent Activities Section -->
                    <div class="col-xl-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Recent Activities</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Latest system activities</span>
                                </h3>
                                <div class="card-toolbar">
                                    <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <div class="timeline timeline-3">
                                    <div class="timeline-items">
                                        @foreach($recent_activities as $activity)
                                        <div class="timeline-item">
                                            <div class="timeline-media">
                                                <div class="symbol symbol-40 symbol-light-{{$activity['color']}}">
                                                    <span class="symbol-label">
                                                        <i class="fas {{$activity['icon']}} text-{{$activity['color']}} icon-lg"></i>
                                                    </span>
                                                </div>
                                            </div>
                                                                        <div class="timeline-content">
                                @if($activity['type'] == 'grade_update')
                                <!-- Grade Update Display -->
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex align-items-center">
                                        <span class="label label-{{$activity['system_type'] == 'TESDA' ? 'primary' : 'info'}} label-inline font-weight-bold mr-2">
                                            {{$activity['system_type']}}
                                        </span>
                                        <span class="text-dark-75 font-size-sm font-weight-bold">{{$activity['student_name']}}</span>
                                    </div>
                                    <span class="text-muted font-size-xs">{{$activity['time']}}</span>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted font-size-sm">{{$activity['subject']}}</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted font-size-xs">
                                        <span class="label label-dot label-{{$activity['color']}}"></span>
                                        <strong>Grade {{$activity['grade']}}</strong>
                                    </div>
                                    <span class="label label-{{$activity['color']}} label-inline font-weight-bolder">
                                        {{$activity['status']}}
                                    </span>
                                </div>
                                @else
                                <!-- Other Activity Types -->
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="text-dark-75 font-size-sm font-weight-bolder">
                                        @if(isset($activity['description']))
                                            {{$activity['description']}}
                                        @else
                                            {{ucfirst(str_replace('_', ' ', $activity['type']))}}
                                        @endif
                                    </div>
                                    <span class="text-muted font-size-xs">{{$activity['time']}}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted font-size-xs">
                                        @if($activity['type'] == 'registration')
                                            <span class="label label-dot label-info"></span>
                                            <strong>New Registration</strong>
                                        @elseif($activity['type'] == 'qualification')
                                            <span class="label label-dot label-warning"></span>
                                            <strong>Trainer Qualification</strong>
                                        @elseif($activity['type'] == 'enrollment')
                                            <span class="label label-dot label-primary"></span>
                                            <strong>Course Enrollment</strong>
                                        @else
                                            <span class="label label-dot label-secondary"></span>
                                            <strong>{{ucfirst(str_replace('_', ' ', $activity['type']))}}</strong>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                                        </div>
                                        @endforeach
                                        @if(empty($recent_activities))
                                        <div class="d-flex align-items-center justify-content-center py-10">
                                            <div class="text-center">
                                                <i class="fas fa-calendar-alt text-muted icon-3x mb-5"></i>
                                                <div class="text-muted font-weight-bold">No recent activities</div>
                                                <div class="text-muted font-size-xs mt-2">Grade updates and system activities will appear here</div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="col-xl-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Registration Trend</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Last 6 months performance</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <!-- Registration Summary -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-info-circle text-info mr-3"></i>
                                                <div>
                                                    <strong>Registration Summary:</strong>
                                                    Total of {{array_sum(array_column($monthly_registrations, 'count'))}} registrations in the last 6 months.
                                                    @php
                                                        $maxMonth = collect($monthly_registrations)->max('count');
                                                        $maxMonthData = collect($monthly_registrations)->where('count', $maxMonth)->first();
                                                    @endphp
                                                    @if($maxMonthData)
                                                        <br><small class="text-muted">Peak month: {{$maxMonthData['month']}} with {{$maxMonthData['count']}} registrations</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Registration Chart -->
                                <div id="registration_chart" style="height: 250px;"></div>

                                {{-- Remove the Monthly Breakdown table below the registration trend chart --}}

                                <!-- Gender Distribution Section -->
                                <div class="mt-6">
                                    <h5 class="text-dark font-weight-bolder mb-4 text-center">Gender Distribution</h5>
                                    <div class="d-flex justify-content-center mb-4">
                                        <div id="gender_chart" style="height: 280px; width: 280px;"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center p-3 bg-light-primary rounded">
                                                <div class="d-flex align-items-center">
                                                    <span class="bullet bullet-dot bg-primary mr-3"></span>
                                                    <span class="text-dark font-weight-bold">Male Students</span>
                                                </div>
                                                <span class="text-primary font-weight-bolder font-size-h4">{{$gender_data['Male']}}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center p-3 bg-light-warning rounded">
                                                <div class="d-flex align-items-center">
                                                    <span class="bullet bullet-dot bg-warning mr-3"></span>
                                                    <span class="text-dark font-weight-bold">Female Students</span>
                                                </div>
                                                <span class="text-warning font-weight-bolder font-size-h4">{{$gender_data['Female']}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Analytics Section -->
                <div class="row">
                    <!-- Age Distribution -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Age Distribution</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Student age groups</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <div id="age_chart" style="height: 200px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Educational Attainment -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Educational Background</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Student education levels</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                @foreach($education_data as $education => $count)
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="d-flex align-items-center">
                                        <span class="symbol symbol-35 symbol-light-primary mr-3">
                                            <span class="symbol-label font-weight-bold">
                                                @if($education == 'College')
                                                    <i class="fas fa-graduation-cap text-primary"></i>
                                                @elseif($education == 'High School' || $education == 'Highschool')
                                                    <i class="fas fa-school text-warning"></i>
                                                @elseif($education == 'Elementary')
                                                    <i class="fas fa-book text-info"></i>
                                                @else
                                                    <i class="fas fa-user-graduate text-success"></i>
                                                @endif
                                            </span>
                                        </span>
                                        <span class="text-dark font-weight-bold">{{$education}}</span>
                                    </div>
                                    <span class="text-dark font-weight-bolder font-size-lg">{{$count}}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Popular Qualifications -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Popular Qualifications</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Top 5 by enrollment</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                @foreach($popular_qualifications as $index => $qual)
                                <div class="d-flex align-items-center mb-4">
                                    <div class="symbol symbol-40 symbol-light-{{ $index == 0 ? 'success' : ($index == 1 ? 'primary' : 'warning') }} mr-3">
                                        <span class="symbol-label font-weight-bolder">{{ $index + 1 }}</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="text-dark font-weight-bold font-size-sm">{{$qual->qual_description}}</div>
                                    </div>
                                    <span class="label label-{{ $index == 0 ? 'success' : ($index == 1 ? 'primary' : 'warning') }} label-inline font-weight-bold">
                                        {{$qual->enrollment_count}}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Civil Status Distribution -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Civil Status Distribution</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Student marital status</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    @foreach($civil_status_data as $status => $count)
                                    <div class="col-6 mb-4">
                                        <div class="text-center">
                                            <div class="symbol symbol-60 symbol-light-{{ $status == 'Single' ? 'info' : ($status == 'Married' ? 'success' : 'warning') }} mx-auto mb-3">
                                                <span class="symbol-label">
                                                    @if($status == 'Single')
                                                        <i class="fas fa-user text-info icon-2x"></i>
                                                    @elseif($status == 'Married')
                                                        <i class="fas fa-heart text-success icon-2x"></i>
                                                    @elseif($status == 'Divorced')
                                                        <i class="fas fa-user-slash text-warning icon-2x"></i>
                                                    @else
                                                        <i class="fas fa-user-times text-danger icon-2x"></i>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="text-dark font-weight-bold font-size-lg">{{$count}}</div>
                                            <div class="text-muted font-size-sm">{{$status}}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats Summary -->
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Quick Insights</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Key demographic insights</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <div class="mb-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="bullet bullet-dot bg-primary mr-3"></span>
                                        <span class="text-muted">Most common age group:</span>
                                        <span class="text-dark font-weight-bold ml-auto">
                                            {{ collect($age_data)->where('>', 0)->keys()->first() ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="bullet bullet-dot bg-success mr-3"></span>
                                        <span class="text-muted">Gender ratio (M:F):</span>
                                        <span class="text-dark font-weight-bold ml-auto">
                                            {{ $gender_data['Male'] }}:{{ $gender_data['Female'] }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="bullet bullet-dot bg-warning mr-3"></span>
                                        <span class="text-muted">Most popular qualification:</span>
                                        <span class="text-dark font-weight-bold ml-auto">
                                            {{ $popular_qualifications->first()->qual_description ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="bullet bullet-dot bg-info mr-3"></span>
                                        <span class="text-muted">Completion rate:</span>
                                        <span class="text-dark font-weight-bold ml-auto">{{ $completion_rate }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <!-- DataTables Section -->
                <div class="row">
                    <!-- Current & Upcoming Assessments -->
                    <div class="col-md-12">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Current & Upcoming Assessments</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Assessment schedules and trainer assignments</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/admin/trainer" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i>
                                        Manage Trainers
                                    </a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="assessment-table">
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Active Qualifications -->
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Active Qualifications</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Currently offered certification programs</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/admin/qualification" class="btn btn-light-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                        View All
                                    </a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="active-qualification-table">
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Active Diploma Courses -->
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Active Diploma Courses</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Available diploma programs and enrollment</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/admin/diploma" class="btn btn-light-success btn-sm">
                                        <i class="fas fa-plus"></i>
                                        Add Course
                                    </a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="diploma-courses-table">
                                </table>
                            </div>
                        </div>
                    </div>
                </div> --}}

            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

    <!-- Custom CSS for Card Hover Effects -->
    <style>
        .card-hover-scale:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }

        .card-hover-scale {
            transition: all 0.3s ease !important;
        }

        .text-decoration-none:hover .text-hover-primary {
            color: #3699FF !important;
        }
    </style>

    <!-- Chart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Registration trend chart
            const registrationData = @json($monthly_registrations);
            const genderData = @json($gender_data);
            const ageData = @json($age_data);

            if (typeof ApexCharts !== 'undefined') {
                // Registration trend chart
                const registrationOptions = {
                    series: [{
                        name: 'Registrations',
                        data: registrationData.map(item => item.count)
                    }],
                    chart: {
                        type: 'bar',
                        height: 250,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            columnWidth: '70%',
                            endingShape: 'rounded'
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: '12px',
                            fontWeight: 'bold'
                        },
                        formatter: function(val) {
                            return val > 0 ? val : '';
                        }
                    },
                    stroke: {
                        width: 0
                    },
                    xaxis: {
                        categories: registrationData.map(item => item.month),
                        labels: {
                            style: {
                                fontSize: '12px'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                fontSize: '12px'
                            }
                        },
                        min: 0,
                        tickAmount: 5
                    },
                    colors: ['#3699FF'],
                    fill: {
                        type: 'solid',
                        opacity: 0.8
                    },
                    grid: {
                        borderColor: '#e7eaed',
                        strokeDashArray: 5
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + ' registrations';
                            }
                        }
                    }
                };

                // Gender distribution donut chart
                const genderOptions = {
                    series: [genderData.Male, genderData.Female],
                    chart: {
                        type: 'donut',
                        height: 280
                    },
                    labels: ['Male', 'Female'],
                    colors: ['#3699FF', '#FFA800'],
                    legend: {
                        show: false
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: '14px',
                            fontWeight: 'bold'
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '60%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        showAlways: true,
                                        label: 'Total',
                                        fontSize: '16px',
                                        fontWeight: 600,
                                        color: '#373d3f',
                                        formatter: function (w) {
                                            return genderData.Male + genderData.Female;
                                        }
                                    }
                                }
                            }
                        }
                    }
                };

                                // Age distribution bar chart
                const ageOptions = {
                    series: [{
                        name: 'Students',
                        data: Object.values(ageData)
                    }],
                    chart: {
                        type: 'bar',
                        height: 200,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            columnWidth: '70%',
                            endingShape: 'rounded'
                        }
                    },
                    dataLabels: {
                        enabled: true
                    },
                    xaxis: {
                        categories: Object.keys(ageData)
                    },
                    colors: ['#1BC5BD'],
                    grid: {
                        borderColor: '#e7eaed'
                    }
                };

                const registrationChart = new ApexCharts(document.querySelector("#registration_chart"), registrationOptions);
                const genderChart = new ApexCharts(document.querySelector("#gender_chart"), genderOptions);
                const ageChart = new ApexCharts(document.querySelector("#age_chart"), ageOptions);

                registrationChart.render();
                genderChart.render();
                ageChart.render();
            } else {
                // Fallback for basic chart display
                document.getElementById('registration_chart').innerHTML =
                    '<div class="d-flex align-items-center justify-content-center h-100">' +
                    '<div class="text-center">' +
                    '<i class="fas fa-chart-area text-muted icon-3x mb-3"></i>' +
                    '<div class="text-muted">Chart library not loaded</div>' +
                    '</div></div>';

                document.getElementById('gender_chart').innerHTML =
                    '<div class="d-flex align-items-center justify-content-center h-100">' +
                    '<div class="text-center">' +
                    '<i class="fas fa-chart-pie text-muted icon-2x mb-2"></i>' +
                    '<div class="text-muted">Chart library not loaded</div>' +
                    '</div></div>';
            }
        });
    </script>

    <!-- Reports Section -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <span class="card-icon">
                            <i class="fas fa-file-alt text-primary"></i>
                        </span>
                        <h3 class="card-label">Reports</h3>
                    </div>
                    <div class="card-toolbar">
                        <span class="text-muted font-weight-bold font-size-sm">Generate and export reports</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Student Reports -->
                        <div class="col-md-4 mb-4">
                            <div class="card card-custom card-stretch h-100">
                                <div class="card-body text-center">
                                    <div class="symbol symbol-60 symbol-light-primary mb-4 mx-auto">
                                        <span class="symbol-label">
                                            <i class="fas fa-users text-primary icon-2x"></i>
                                        </span>
                                    </div>
                                    <h4 class="font-weight-bolder text-dark mb-3">Student Reports</h4>
                                    <div class="d-flex flex-column">
                                        <a href="/admin/reports/students/pdf" class="btn btn-light-primary btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Student List (PDF)
                                        </a>
                                        <a href="/admin/reports/students/excel" class="btn btn-light-success btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-excel"></i> Student List (Excel)
                                        </a>
                                        <a href="/admin/reports/enrollments/pdf" class="btn btn-light-info btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Enrollment Report (PDF)
                                        </a>
                                        <a href="/admin/reports/enrollments/excel" class="btn btn-light-warning btn-sm" target="_blank">
                                            <i class="fas fa-file-excel"></i> Enrollment Report (Excel)
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Trainer Reports -->
                        <div class="col-md-4 mb-4">
                            <div class="card card-custom card-stretch h-100">
                                <div class="card-body text-center">
                                    <div class="symbol symbol-60 symbol-light-success mb-4 mx-auto">
                                        <span class="symbol-label">
                                            <i class="fas fa-chalkboard-teacher text-success icon-2x"></i>
                                        </span>
                                    </div>
                                    <h4 class="font-weight-bolder text-dark mb-3">Trainer Reports</h4>
                                    <div class="d-flex flex-column">
                                        <a href="/admin/reports/trainers/pdf" class="btn btn-light-primary btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Trainer List (PDF)
                                        </a>
                                        <a href="/admin/reports/trainers/excel" class="btn btn-light-success btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-excel"></i> Trainer List (Excel)
                                        </a>
                                        <a href="/admin/reports/trainer-schedules/pdf" class="btn btn-light-info btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Schedule Report (PDF)
                                        </a>
                                        <a href="/admin/reports/trainer-schedules/excel" class="btn btn-light-warning btn-sm" target="_blank">
                                            <i class="fas fa-file-excel"></i> Schedule Report (Excel)
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assessment & Statistics Reports -->
                        <div class="col-md-4 mb-4">
                            <div class="card card-custom card-stretch h-100">
                                <div class="card-body text-center">
                                    <div class="symbol symbol-60 symbol-light-warning mb-4 mx-auto">
                                        <span class="symbol-label">
                                            <i class="fas fa-chart-bar text-warning icon-2x"></i>
                                        </span>
                                    </div>
                                    <h4 class="font-weight-bolder text-dark mb-3">Statistics Reports</h4>
                                    <div class="d-flex flex-column">
                                        <a href="/admin/reports/statistics/pdf" class="btn btn-light-primary btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Dashboard Statistics (PDF)
                                        </a>
                                        <a href="/admin/reports/statistics/excel" class="btn btn-light-success btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-excel"></i> Dashboard Statistics (Excel)
                                        </a>
                                        <a href="/admin/reports/completion/pdf" class="btn btn-light-info btn-sm mb-2" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Completion Rate (PDF)
                                        </a>
                                        <a href="/admin/reports/completion/excel" class="btn btn-light-warning btn-sm" target="_blank">
                                            <i class="fas fa-file-excel"></i> Completion Rate (Excel)
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
