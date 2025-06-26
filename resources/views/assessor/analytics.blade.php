<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Analytics & Reports'" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">

                <!-- Filter Section -->
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-filter text-primary mr-2"></i>
                            Filter Reports
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Semester</label>
                                <select class="form-control" id="semester_filter">
                                    <option value="">All Semesters</option>
                                    <option value="1st Semester" {{ $semester == '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                    <option value="2nd Semester" {{ $semester == '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                    <option value="Summer" {{ $semester == 'Summer' ? 'selected' : '' }}>Summer</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">School Year</label>
                                <select class="form-control" id="school_year_filter">
                                    <option value="">All School Years</option>
                                    @for($year = date('Y') + 1; $year >= date('Y') - 5; $year--)
                                        @php
                                            $sy_option = ($year - 1) . '-' . $year;
                                        @endphp
                                        <option value="{{ $sy_option }}" {{ $sy == $sy_option ? 'selected' : '' }}>
                                            {{ $sy_option }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Report Type</label>
                                <select class="form-control" id="report_type">
                                    <option value="overview">Overview</option>
                                    <option value="performance">Performance Analysis</option>
                                    <option value="qualifications">Qualifications Report</option>
                                    <option value="timeline">Timeline Analysis</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-primary" id="generate_report">
                                    <i class="fas fa-chart-bar mr-2"></i>Generate Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview_section">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card card-custom gutter-b">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-line text-primary mr-2"></i>
                                        Assessment Performance Trend
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div id="performance_trend_chart" style="min-height: 350px; position: relative;">
                                        <div class="d-flex justify-content-center align-items-center" style="height: 350px;">
                                            <div class="spinner spinner-primary"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="card card-custom gutter-b">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-pie text-success mr-2"></i>
                                        Assessment Status Distribution
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div id="status_distribution_chart" style="min-height: 350px; position: relative;">
                                        <div class="d-flex justify-content-center align-items-center" style="height: 350px;">
                                            <div class="spinner spinner-primary"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card card-custom gutter-b">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-bar text-warning mr-2"></i>
                                        Monthly Assessment Volume
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div id="monthly_volume_chart" style="min-height: 300px; position: relative;">
                                        <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                            <div class="spinner spinner-primary"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4">
                            <div class="card card-custom gutter-b">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-tachometer-alt text-info mr-2"></i>
                                        Key Performance Indicators
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted font-weight-bold">Completion Rate</span>
                                            <span class="text-primary font-weight-bolder font-size-h5" data-kpi="completion_rate">{{ $analytics['completion_rate'] }}%</span>
                                        </div>
                                        <div class="progress mt-2" style="height: 8px;">
                                            <div class="progress-bar bg-primary" style="width: {{ $analytics['completion_rate'] }}%"></div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted font-weight-bold">Competency Rate</span>
                                            <span class="text-success font-weight-bolder font-size-h5" data-kpi="competency_rate">{{ $analytics['competency_rate'] }}%</span>
                                        </div>
                                        <div class="progress mt-2" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: {{ $analytics['competency_rate'] }}%"></div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted font-weight-bold">Avg. Completion Time</span>
                                            <span class="text-warning font-weight-bolder font-size-h5" data-kpi="avg_completion_time">{{ $analytics['avg_completion_time'] }} days</span>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted font-weight-bold">Active Qualifications</span>
                                            <span class="text-info font-weight-bolder font-size-h5" data-kpi="active_qualifications">{{ $analytics['active_qualifications'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Statistics Section -->
                <div class="row mt-5" id="students">
                    <div class="col-12">
                        <h2 class="text-dark font-weight-bold mb-4">
                            <i class="fas fa-user-graduate text-primary mr-2"></i>
                            Student Statistics
                        </h2>
                    </div>
                </div>

                <div class="row">
                    <!-- Student Statistics Cards -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card card-custom bg-light-primary gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-primary">
                                    <i class="fas fa-users fa-3x text-primary"></i>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3" data-student-stat="total_students">{{ $analytics['total_students'] }}</div>
                                <div class="text-muted font-weight-bold mt-1">Total Students Assessed</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card card-custom bg-light-success gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-success">
                                    <i class="fas fa-check-circle fa-3x text-success"></i>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3" data-student-stat="competent_students">{{ $analytics['competent_students'] }}</div>
                                <div class="text-muted font-weight-bold mt-1">Students with Competent Status</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card card-custom bg-light-danger gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-danger">
                                    <i class="fas fa-times-circle fa-3x text-danger"></i>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3" data-student-stat="not_competent_students">{{ $analytics['not_competent_students'] }}</div>
                                <div class="text-muted font-weight-bold mt-1">Students Not Yet Competent</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card card-custom bg-light-warning gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-warning">
                                    <i class="fas fa-clock fa-3x text-warning"></i>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3" data-student-stat="pending_students">{{ $analytics['pending_students'] }}</div>
                                <div class="text-muted font-weight-bold mt-1">Students with Pending Assessment</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Student Success Rate -->
                    <div class="col-xl-4">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-chart-pie text-primary mr-2"></i>
                                    Student Success Rate
                                </h3>
                            </div>
                            <div class="card-body">
                                <div id="student_success_chart" style="height: 250px;"></div>
                                <div class="d-flex justify-content-center mt-4">
                                    <div class="d-flex align-items-center mr-5">
                                        <div class="mr-2" style="width: 15px; height: 15px; background-color: #1BC5BD; border-radius: 3px;"></div>
                                        <div>Competent</div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="mr-2" style="width: 15px; height: 15px; background-color: #F64E60; border-radius: 3px;"></div>
                                        <div>Not Yet Competent</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Students -->
                    <div class="col-xl-8">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-trophy text-warning mr-2"></i>
                                    Top Performing Students
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <thead>
                                            <tr>
                                                <th class="pl-0 font-weight-bold text-muted text-uppercase">Student</th>
                                                <th class="text-right font-weight-bold text-muted text-uppercase">Competent Assessments</th>
                                                <th class="text-right font-weight-bold text-muted text-uppercase">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($analytics['top_students'] as $student)
                                            <tr>
                                                <td class="pl-0">
                                                    <span class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">
                                                        {{ $student->fname }} {{ $student->lname }}
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <span class="text-dark-75 font-weight-bolder d-block font-size-lg">
                                                        {{ $student->competent_count }}
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <span class="label label-lg label-light-success label-inline">
                                                        Competent
                                                    </span>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="3" class="text-center">
                                                    <span class="text-muted">No data available</span>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Performance Analysis Section (Hidden by default) -->
                <div id="performance_section" style="display: none;">
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-area text-primary mr-2"></i>
                                Detailed Performance Analysis
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-dark font-weight-bold mb-4">Assessment Efficiency</h5>
                                    <div id="efficiency_chart" style="height: 250px;"></div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-dark font-weight-bold mb-4">Qualification Performance</h5>
                                    <div id="qualification_performance_chart" style="height: 250px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Qualifications Report Section (Hidden by default) -->
                <div id="qualifications_section" style="display: none;">
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-certificate text-success mr-2"></i>
                                Qualifications Assessment Report
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Qualification</th>
                                            <th>Total Assessments</th>
                                            <th>Completed</th>
                                            <th>Competent</th>
                                            <th>Not Yet Competent</th>
                                            <th>Success Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody id="qualifications_table_body">
                                        @foreach($analytics['qualification_distribution'] as $qual)
                                        <tr>
                                            <td>{{ $qual->qual_description }}</td>
                                            <td>{{ $qual->count }}</td>
                                            <td>{{ $qual->count }}</td>
                                            <td>{{ $qual->count }}</td>
                                            <td>0</td>
                                            <td>100%</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Student Qualifications Report -->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user-graduate text-primary mr-2"></i>
                                Student Qualifications Report
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card card-custom card-stretch gutter-b bg-light-primary">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between mb-5">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-40 symbol-light-primary mr-5">
                                                        <span class="symbol-label">
                                                            <i class="fas fa-user-check text-primary"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h3 class="font-weight-bolder mb-0">Student Success Rate</h3>
                                                        <div class="text-muted font-weight-bold">Percentage of students with competent status</div>
                                                    </div>
                                                </div>
                                                <div class="font-weight-bolder font-size-h1 text-primary">{{ $analytics['student_success_rate'] }}%</div>
                                            </div>
                                            <div class="progress progress-xs mt-3">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $analytics['student_success_rate'] }}%" aria-valuenow="{{ $analytics['student_success_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card card-custom card-stretch gutter-b bg-light-warning">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between mb-5">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-40 symbol-light-warning mr-5">
                                                        <span class="symbol-label">
                                                            <i class="fas fa-user-clock text-warning"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h3 class="font-weight-bolder mb-0">Student Completion Rate</h3>
                                                        <div class="text-muted font-weight-bold">Ratio of students with completed assessments</div>
                                                    </div>
                                                </div>
                                                <div class="font-weight-bolder font-size-h1 text-warning">
                                                    @php
                                                        $completionRate = $analytics['total_students'] > 0 ?
                                                            round((($analytics['competent_students'] + $analytics['not_competent_students']) / $analytics['total_students']) * 100, 1) : 0;
                                                    @endphp
                                                    {{ $completionRate }}%
                                                </div>
                                            </div>
                                            <div class="progress progress-xs mt-3">
                                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $completionRate }}%" aria-valuenow="{{ $completionRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline Analysis Section (Hidden by default) -->
                <div id="timeline_section" style="display: none;">
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-calendar-alt text-warning mr-2"></i>
                                Timeline Analysis
                            </h3>
                        </div>
                        <div class="card-body">
                            <div id="timeline_chart" style="height: 400px;"></div>
                        </div>
                    </div>
                </div>

                <!-- Export Section -->
                <div class="card card-custom">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-download text-primary mr-2"></i>
                            Export Reports
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <button type="button" class="btn btn-light-primary btn-block" onclick="exportReport('pdf')">
                                    <i class="fas fa-file-pdf mr-2"></i>Export as PDF
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-light-success btn-block" onclick="exportReport('excel')">
                                    <i class="fas fa-file-excel mr-2"></i>Export as Excel
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-light-info btn-block" onclick="exportReport('csv')">
                                    <i class="fas fa-file-csv mr-2"></i>Export as CSV
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-light-warning btn-block" onclick="printReport()">
                                    <i class="fas fa-print mr-2"></i>Print Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

    <!-- Add these script tags before the closing </x-app-layout> tag -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('/assets/js/analytics.js') }}"></script>

    <!-- Initialize charts with data -->
    <script>
    // Debug logging
    console.log('Analytics Data:', @json($analytics));

    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Content Loaded');

        // Get initial data from PHP
        const initialData = @json($analytics);
        console.log('Initial Data:', initialData);

        // Initialize charts with the data
        if (typeof initializeCharts === 'function') {
            console.log('Initializing charts...');
            initializeCharts(initialData);
        } else {
            console.error('initializeCharts function not found!');
        }
    });
    </script>

    @push('scripts')
        <script src="{{ asset('/assets/js/analytics.js') }}"></script>
    @endpush

</x-app-layout>
