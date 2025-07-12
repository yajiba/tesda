<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard'" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">

                <!-- Statistics Cards Row -->
                <div class="row">
                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M21,2H3C1.895,2,1,2.895,1,4v16c0,1.105,0.895,2,2,2h18c1.105,0,2-0.895,2-2V4C23,2.895,22.105,2,21,2z M21,20H3V4h18V20z M17,12H15v-2c0-0.552-0.448-1-1-1s-1,0.448-1,1v2h-2c-0.552,0-1,0.448-1,1s0.448,1,1,1h2v2c0,0.552,0.448,1,1,1s1-0.448,1-1v-2h2c0.552,0,1-0.448,1-1S17.552,12,17,12z"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['totalEnrolled'] }}</div>
                                <a href="/student/enrolled" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Enrolled Qualifications</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M13,16 L11,16 L11,10 L13,10 L13,16 Z M12,8.5 C11.1715729,8.5 10.5,7.8284271 10.5,7 C10.5,6.1715729 11.1715729,5.5 12,5.5 C12.8284271,5.5 13.5,6.1715729 13.5,7 C13.5,7.8284271 12.8284271,8.5 12,8.5 Z" fill="#000000"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['completedQualifications'] }}</div>
                                <a href="/student/enrolled" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Completed Qualifications</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M12,2 C13.1045695,2 14,2.8954305 14,4 L14,8 L16,8 C17.1045695,8 18,8.8954305 18,10 L18,20 C18,21.1045695 17.1045695,22 16,22 L8,22 C6.8954305,22 6,21.1045695 6,20 L6,10 C6,8.8954305 6.8954305,8 8,8 L10,8 L10,4 C10,2.8954305 10.8954305,2 12,2 Z" fill="#000000"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['avgGrade'] }}</div>
                                <a href="#" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Average Grade</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-info">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M13,16 L11,16 L11,10 L13,10 L13,16 Z M12,8.5 C11.1715729,8.5 10.5,7.8284271 10.5,7 C10.5,6.1715729 11.1715729,5.5 12,5.5 C12.8284271,5.5 13.5,6.1715729 13.5,7 C13.5,7.8284271 12.8284271,8.5 12,8.5 Z" fill="#000000"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['passRate'] }}%</div>
                                <a href="#" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Pass Rate</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic Progress and Upcoming Assessments (moved to top) -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-chart-line text-primary"></i>
                                    </span>
                                    <h3 class="card-label">Academic Progress</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                @if($academicProgress->count() > 0)
                                    @foreach($academicProgress as $progress)
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 font-weight-bolder font-size-lg">{{ $progress->qual_code }}</span>
                                            <span class="text-muted font-weight-bold font-size-sm">{{ Str::limit($progress->qual_description, 40) }}</span>
                                        </div>
                                        <div class="d-flex flex-column text-right">
                                            <span class="text-dark-75 font-weight-bolder font-size-lg">{{ $progress->progress_percentage }}%</span>
                                            <span class="text-muted font-weight-bold font-size-sm">{{ $progress->completed_competencies }}/{{ $progress->total_competencies }} competencies</span>
                                        </div>
                                    </div>
                                    <div class="progress mb-3" style="height: 8px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $progress->progress_percentage }}%" aria-valuenow="{{ $progress->progress_percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">No academic progress data available</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-calendar-alt text-warning"></i>
                                    </span>
                                    <h3 class="card-label">Upcoming Assessments</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                @if($upcomingAssessments->count() > 0)
                                    @foreach($upcomingAssessments as $assessment)
                                    <div class="d-flex align-items-center bg-light-warning rounded p-3 mb-3">
                                        <span class="svg-icon svg-icon-warning mr-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                <path d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M13,16 L11,16 L11,10 L13,10 L13,16 Z M12,8.5 C11.1715729,8.5 10.5,7.8284271 10.5,7 C10.5,6.1715729 11.1715729,5.5 12,5.5 C12.8284271,5.5 13.5,6.1715729 13.5,7 C13.5,7.8284271 12.8284271,8.5 12,8.5 Z" fill="#000000"/>
                                            </svg>
                                        </span>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <div class="text-dark-75 font-weight-bolder font-size-sm">{{ $assessment->qual_code }}</div>
                                            <div class="text-muted font-weight-bold font-size-xs">{{ Str::limit($assessment->qual_description, 30) }}</div>
                                            <div class="text-muted font-weight-bold font-size-xs">{{ date('M d, Y', strtotime($assessment->date_assessment)) }}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">No upcoming assessments</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enrolled Qualifications and Recent Grades -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">My Enrolled Qualifications</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Current academic year {{ $sy }}</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/student/enrolled" class="btn btn-light-primary font-weight-bolder btn-sm">View All</a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                @if($enrolledQualifications->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-vertical-center">
                                            <thead>
                                                <tr>
                                                    <th class="pl-0 border-0">Qualification</th>
                                                    <th class="border-0">Average Grade</th>
                                                    <th class="border-0">Assessment Date</th>
                                                    <th class="border-0">Status</th>
                                                    <th class="pr-0 border-0">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($enrolledQualifications as $qualification)
                                                <tr>
                                                    <td class="pl-0">
                                                        <div class="d-flex align-items-center">
                                                            <div class="ml-0">
                                                                <a href="/student/viewgrades/{{ $qualification->enrollment_id }}" class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">{{ $qualification->qual_code }}</a>
                                                                <div class="text-muted font-weight-bold">{{ Str::limit($qualification->qual_description, 50) }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($qualification->average_grade)
                                                            <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $qualification->average_grade }}</span>
                                                            @if($qualification->average_grade < 4.0)
                                                                <span class="label label-sm font-weight-bold label-light-success label-inline">Competent</span>
                                                            @else
                                                                <span class="label label-sm font-weight-bold label-light-danger label-inline">Not Yet Competent</span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted font-weight-bold">No grades yet</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ date('M d, Y', strtotime($qualification->date_assessment)) }}</span>
                                                    </td>
                                                    <td>
                                                        @if($qualification->tq_status == 1)
                                                            <span class="label label-lg font-weight-bold label-light-primary label-inline">Active</span>
                                                        @else
                                                            <span class="label label-lg font-weight-bold label-light-success label-inline">Completed</span>
                                                        @endif
                                                    </td>
                                                    <td class="pr-0">
                                                        <a href="/student/viewgrades/{{ $qualification->enrollment_id }}" class="btn btn-icon btn-light btn-hover-primary btn-sm">
                                                            <span class="svg-icon svg-icon-md svg-icon-primary">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                                    <path d="M22,12c0,5.421-4.579,10-10,10s-10-4.579-10-10s4.579-10,10-10S22,6.579,22,12z M12,13c-0.552,0-1-0.448-1-1s0.448-1,1-1 s1,0.448,1,1S12.552,13,12,13z"/>
                                                                </svg>
                                                            </span>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">No enrolled qualifications found</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Recent Grades -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Recent Grades</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Latest grade updates</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                @if($recentGrades->count() > 0)
                                    @foreach($recentGrades->take(5) as $grade)
                                    <div class="d-flex align-items-center bg-light-success rounded p-3 mb-3">
                                        <span class="svg-icon svg-icon-success mr-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                <path d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M15.5355339,8.46446609 L10,14 L8.46446609,12.4644661 C8.07394161,12.0739416 7.44077736,12.0739416 7.05025253,12.4644661 C6.65972771,12.8549906 6.65972771,13.4881549 7.05025253,13.8786794 L9.29289322,16.1213203 C9.68341751,16.5118446 10.3165818,16.5118446 10.7071061,16.1213203 L16.9497475,9.87867966 C17.3402718,9.48815538 17.3402718,8.85499116 16.9497475,8.46446609 C16.5592232,8.07394161 15.9260584,8.07394161 15.5355339,8.46446609 Z" fill="#000000"/>
                                            </svg>
                                        </span>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <div class="text-dark-75 font-weight-bolder font-size-sm">{{ $grade->qual_code }}</div>
                                            <div class="text-muted font-weight-bold font-size-xs">{{ Str::limit($grade->comp_desc, 30) }}</div>
                                            <div class="text-muted font-weight-bold font-size-xs">Grade: {{ $grade->grades }}</div>
                                            <div class="text-muted font-weight-bold font-size-xs">{{ \Carbon\Carbon::parse($grade->updated_at)->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center">
                                        <div class="text-muted">No recent grades</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enrolled Subjects Table -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-book text-info"></i>
                                    </span>
                                    <h3 class="card-label">Enrolled Subjects</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="hidden" value="{{$user}}" id="user" />
                                        <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="studentEnrolledSubjects-tables">
                                        </table>
                                        <x-pages.student.edit-request-document-modal />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Qualification Table -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-certificate text-success"></i>
                                    </span>
                                    <h3 class="card-label">Qualifications</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="hidden" value="{{$user}}" id="user" />
                                        <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="enrolled-table">
                                        </table>
                                        <x-pages.student.edit-request-document-modal />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->
</x-app-layout>

@push('scripts')
<script src="{{ asset('public/assets/js/datatables/students.js') }}"></script>
<script src="{{ asset('public/assets/js/datatables/student-enrolled-subjects.js') }}"></script>
@endpush
