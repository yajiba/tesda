<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Reports'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">System Reports</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Generate and download various system reports</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        @if($w_semester && $w_sy)
                            <div class="alert alert-info d-flex align-items-center p-5 mb-10">
                                <i class="fas fa-info-circle icon-2x mr-4"></i>
                                <div>
                                    <h5 class="alert-heading">Current Selection</h5>
                                    <p class="mb-0">Reports are generated for: <strong>{{ $w_semester }} - {{ $w_sy }}</strong></p>
                                </div>
                            </div>
                        @endif

                        <!-- Reports with Date Range (Separated by Gender) - First Section -->
                        <div class="mb-5">
                            <h3 class="font-weight-bolder text-dark mb-2">Reports with Date Range (Separated by Gender)</h3>
                            <p class="text-muted font-size-sm mb-0">These reports allow you to filter data by date range and view statistics separated by gender (Male/Female).</p>
                        </div>
                        
                        <div class="row">
                            <!-- Requested Documents Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-primary mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-file-alt text-primary icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Requested Documents</h4>
                                                <span class="text-muted font-size-sm">Diploma, TOR, Dismissal</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Report of requested documents (Diploma, TOR, Dismissal) showing released and unreleased status, separated by gender.</p>
                                        <div class="d-flex flex-column mt-auto">
                                            <a href="{{ route('admin.reports.requested-documents.view') }}" class="btn btn-sm btn-light-primary font-weight-bolder">
                                                <i class="fas fa-eye mr-2"></i>View Report
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Classification Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-success mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-users-cog text-success icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Classification of Learners</h4>
                                                <span class="text-muted font-size-sm">Student classifications</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Report showing classification of learners (4Ps, OFW, etc.) separated by gender.</p>
                                        <div class="d-flex flex-column mt-auto">
                                            <a href="{{ route('admin.reports.classification.view') }}" class="btn btn-sm btn-light-success font-weight-bolder">
                                                <i class="fas fa-eye mr-2"></i>View Report
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Assessed Students Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-info mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-user-check text-info icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Total Assessed Students</h4>
                                                <span class="text-muted font-size-sm">Assessment statistics</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Report of total assessed students separated by gender.</p>
                                        <div class="d-flex flex-column mt-auto">
                                            <a href="{{ route('admin.reports.assessed-students.view') }}" class="btn btn-sm btn-light-info font-weight-bolder">
                                                <i class="fas fa-eye mr-2"></i>View Report
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Enrollee by Qualification Type Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-warning mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-graduation-cap text-warning icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Enrollee by Qualification Type</h4>
                                                <span class="text-muted font-size-sm">Mobile, Institutional, etc.</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Report of total enrollees per qualification type (Mobile Training, Institution-based, etc.) separated by gender.</p>
                                        <div class="d-flex flex-column mt-auto">
                                            <a href="{{ route('admin.reports.enrollee-qualification-type.view') }}" class="btn btn-sm btn-light-warning font-weight-bolder">
                                                <i class="fas fa-eye mr-2"></i>View Report
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Separator -->
                        <div class="separator separator-dashed my-10"></div>
                        
                        <!-- Other Reports Section -->
                        <h3 class="font-weight-bolder text-dark mb-5">Other Reports</h3>

                        <!--begin::Reports Grid-->
                        <div class="row">
                            <!-- Students Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-primary mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-user-graduate text-primary icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Students Report</h4>
                                                <span class="text-muted font-size-sm">List of all registered students</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Generate a comprehensive list of all students including their contact information and registration details.</p>
                                        <div class="d-flex justify-content-between mt-auto">
                                            <a href="{{ route('admin.reports.students', 'pdf') }}" class="btn btn-sm btn-light-danger font-weight-bolder">
                                                <i class="fas fa-file-pdf mr-2"></i>PDF
                                            </a>
                                            <a href="{{ route('admin.reports.students', 'excel') }}" class="btn btn-sm btn-light-success font-weight-bolder">
                                                <i class="fas fa-file-excel mr-2"></i>Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Enrollments Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-success mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-clipboard-list text-success icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Enrollments Report</h4>
                                                <span class="text-muted font-size-sm">Student enrollment details</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">View all student enrollments with subject details, grades, and enrollment status.</p>
                                        <div class="d-flex justify-content-between mt-auto">
                                            <a href="{{ route('admin.reports.enrollments', 'pdf') }}" class="btn btn-sm btn-light-danger font-weight-bolder">
                                                <i class="fas fa-file-pdf mr-2"></i>PDF
                                            </a>
                                            <a href="{{ route('admin.reports.enrollments', 'excel') }}" class="btn btn-sm btn-light-success font-weight-bolder">
                                                <i class="fas fa-file-excel mr-2"></i>Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Trainers Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-info mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-chalkboard-teacher text-info icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Trainers Report</h4>
                                                <span class="text-muted font-size-sm">List of all trainers</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Export a complete list of all active trainers with their contact information.</p>
                                        <div class="d-flex justify-content-between mt-auto">
                                            <a href="{{ route('admin.reports.trainers', 'pdf') }}" class="btn btn-sm btn-light-danger font-weight-bolder">
                                                <i class="fas fa-file-pdf mr-2"></i>PDF
                                            </a>
                                            <a href="{{ route('admin.reports.trainers', 'excel') }}" class="btn btn-sm btn-light-success font-weight-bolder">
                                                <i class="fas fa-file-excel mr-2"></i>Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Trainer Schedules Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-warning mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-calendar-alt text-warning icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Trainer Schedules</h4>
                                                <span class="text-muted font-size-sm">Training schedules report</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Generate a report of all trainer schedules including subjects, sections, and time slots.</p>
                                        <div class="d-flex justify-content-between mt-auto">
                                            <a href="{{ route('admin.reports.trainer-schedules', 'pdf') }}" class="btn btn-sm btn-light-danger font-weight-bolder">
                                                <i class="fas fa-file-pdf mr-2"></i>PDF
                                            </a>
                                            <a href="{{ route('admin.reports.trainer-schedules', 'excel') }}" class="btn btn-sm btn-light-success font-weight-bolder">
                                                <i class="fas fa-file-excel mr-2"></i>Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistics Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-danger mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-chart-bar text-danger icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Statistics Report</h4>
                                                <span class="text-muted font-size-sm">System statistics overview</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">Get a comprehensive overview of system statistics including students, trainers, assessors, and enrollments.</p>
                                        <div class="d-flex justify-content-between mt-auto">
                                            <a href="{{ route('admin.reports.statistics', 'pdf') }}" class="btn btn-sm btn-light-danger font-weight-bolder">
                                                <i class="fas fa-file-pdf mr-2"></i>PDF
                                            </a>
                                            <a href="{{ route('admin.reports.statistics', 'excel') }}" class="btn btn-sm btn-light-success font-weight-bolder">
                                                <i class="fas fa-file-excel mr-2"></i>Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Completion Report -->
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-5">
                                <div class="card card-custom card-stretch shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-5">
                                            <div class="symbol symbol-60 symbol-light-success mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-check-circle text-success icon-2x"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <h4 class="text-dark font-weight-bolder mb-1">Completion Report</h4>
                                                <span class="text-muted font-size-sm">Course completion rates</span>
                                            </div>
                                        </div>
                                        <p class="text-dark-50 mb-5">View completion statistics including completed, pending, and overall completion rates.</p>
                                        <div class="d-flex justify-content-between mt-auto">
                                            <a href="{{ route('admin.reports.completion', 'pdf') }}" class="btn btn-sm btn-light-danger font-weight-bolder">
                                                <i class="fas fa-file-pdf mr-2"></i>PDF
                                            </a>
                                            <a href="{{ route('admin.reports.completion', 'excel') }}" class="btn btn-sm btn-light-success font-weight-bolder">
                                                <i class="fas fa-file-excel mr-2"></i>Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Reports Grid-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->
</x-app-layout>

