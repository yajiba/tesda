<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard'" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-xl-3">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-primary mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-clipboard-check text-primary icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4" id="total_assessments">
                                            {{ number_format($analytics['total_assessments']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Total Assessments</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-warning mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-clock text-warning icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4" id="pending_assessments">
                                            {{ number_format($analytics['pending_assessments']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Pending Assessments</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-success mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-check-circle text-success icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4" id="completion_rate">
                                            {{ $analytics['completion_rate'] }}%
                                        </span>
                                        <span class="text-muted font-weight-bold">Completion Rate</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-info mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-certificate text-info icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4" id="active_qualifications">
                                            {{ number_format($analytics['active_qualifications']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Active Qualifications</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row">
                    <!-- Assessment Trend Chart -->
                    <div class="col-xl-8">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-chart-line text-primary mr-2"></i>
                                    Assessment Trend (Last 6 Months)
                        </h3>
                            </div>
                            <div class="card-body">
                                <div id="assessment_trend_chart" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Competency Distribution -->
                    <div class="col-xl-4">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-chart-pie text-success mr-2"></i>
                                    Competency Distribution
                                </h3>
                            </div>
                            <div class="card-body">
                                <div id="competency_chart" style="height: 300px;"></div>
                                <div class="mt-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center">
                                            <span class="bullet bullet-dot bg-success mr-3"></span>
                                            <span class="text-dark font-weight-bold">Competent</span>
                                        </div>
                                        <span class="text-success font-weight-bolder font-size-h5" id="competent_count">
                                            {{ number_format($analytics['competent_count']) }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <span class="bullet bullet-dot bg-danger mr-3"></span>
                                            <span class="text-dark font-weight-bold">Not Yet Competent</span>
                                        </div>
                                        <span class="text-danger font-weight-bolder font-size-h5" id="not_competent_count">
                                            {{ number_format($analytics['not_competent_count']) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Statistics -->
                <div class="row">
                    <!-- Qualification Distribution -->
                    <div class="col-xl-6">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-chart-bar text-warning mr-2"></i>
                                    Top Qualifications Assessed
                                </h3>
                            </div>
                    <div class="card-body">
                                <div id="qualification_chart" style="height: 250px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Metrics -->
                    <div class="col-xl-6">
                        <div class="card card-custom gutter-b">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-tachometer-alt text-info mr-2"></i>
                                    Performance Metrics
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="bg-light-primary rounded p-4 text-center mb-4">
                                            <div class="font-size-h2 font-weight-bold text-primary" id="competency_rate">
                                                {{ $analytics['competency_rate'] }}%
                                            </div>
                                            <div class="text-muted font-weight-bold">Competency Rate</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bg-light-success rounded p-4 text-center mb-4">
                                            <div class="font-size-h2 font-weight-bold text-success" id="avg_completion_time">
                                                {{ $analytics['avg_completion_time'] }}
                                            </div>
                                            <div class="text-muted font-weight-bold">Avg. Days to Complete</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="bg-light-warning rounded p-4 text-center">
                                            <div class="font-size-h2 font-weight-bold text-warning" id="completed_assessments">
                                                {{ number_format($analytics['completed_assessments']) }}
                                            </div>
                                            <div class="text-muted font-weight-bold">Completed Assessments</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Statistics -->
                <div class="row mt-5">
                    <div class="col-12">
                <div class="card card-custom">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user-graduate text-primary mr-2"></i>
                                    Student Statistics
                        </h3>
                                <div class="card-toolbar">
                                    <a href="/assessor/analytics" class="btn btn-sm btn-light-primary">
                                        <i class="fas fa-chart-line mr-1"></i>
                                        View Detailed Analytics
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center bg-light-primary rounded p-5 mb-5">
                                            <div class="mr-5">
                                                <span class="svg-icon svg-icon-primary svg-icon-2x">
                                                    <i class="fas fa-users fa-2x text-primary"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <div class="font-weight-bolder font-size-h4 text-dark-75" id="total_students">
                                                    {{ number_format($analytics['total_students'] ?? 0) }}
                                                </div>
                                                <div class="text-muted font-weight-bold">
                                                    Total Students
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center bg-light-success rounded p-5 mb-5">
                                            <div class="mr-5">
                                                <span class="svg-icon svg-icon-success svg-icon-2x">
                                                    <i class="fas fa-user-check fa-2x text-success"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <div class="font-weight-bolder font-size-h4 text-dark-75" id="competent_students">
                                                    {{ number_format($analytics['competent_students'] ?? 0) }}
                                                </div>
                                                <div class="text-muted font-weight-bold">
                                                    Competent Students
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center bg-light-danger rounded p-5 mb-5">
                                            <div class="mr-5">
                                                <span class="svg-icon svg-icon-danger svg-icon-2x">
                                                    <i class="fas fa-user-times fa-2x text-danger"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <div class="font-weight-bolder font-size-h4 text-dark-75" id="not_competent_students">
                                                    {{ number_format($analytics['not_competent_students'] ?? 0) }}
                                                </div>
                                                <div class="text-muted font-weight-bold">
                                                    Not Yet Competent
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center bg-light-warning rounded p-5 mb-5">
                                            <div class="mr-5">
                                                <span class="svg-icon svg-icon-warning svg-icon-2x">
                                                    <i class="fas fa-user-clock fa-2x text-warning"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <div class="font-weight-bolder font-size-h4 text-dark-75" id="pending_students">
                                                    {{ number_format($analytics['pending_students'] ?? 0) }}
                                                </div>
                                                <div class="text-muted font-weight-bold">
                                                    Pending Assessment
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center bg-light-info rounded p-5">
                                            <div class="mr-5">
                                                <span class="svg-icon svg-icon-info svg-icon-2x">
                                                    <i class="fas fa-percentage fa-2x text-info"></i>
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column flex-grow-1">
                                                <div class="font-weight-bolder font-size-h4 text-dark-75" id="student_success_rate">
                                                    {{ $analytics['student_success_rate'] ?? 0 }}%
                                                </div>
                                                <div class="text-muted font-weight-bold">
                                                    Student Success Rate
                                                </div>
                                            </div>
                                            <div class="progress w-100px h-7px bg-light-info">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $analytics['student_success_rate'] ?? 0 }}%" aria-valuenow="{{ $analytics['student_success_rate'] ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center justify-content-between bg-light-primary rounded p-5">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-5">
                                                    <span class="svg-icon svg-icon-primary svg-icon-2x">
                                                        <i class="fas fa-trophy fa-2x text-primary"></i>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <div class="font-weight-bolder font-size-h4 text-dark-75">
                                                        Top Students
                                                    </div>
                                                    <div class="text-muted font-weight-bold">
                                                        View top performing students
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="/assessor/analytics#students" class="btn btn-primary">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-custom">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-bolt text-primary mr-2"></i>
                                    Quick Actions
                                </h3>
                            </div>
                    <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <a href="/assessor/schedules" class="btn btn-light-primary btn-block btn-lg mb-3">
                                            <i class="fas fa-calendar-check mr-2"></i>
                                            View Schedules
                                        </a>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="/assessor/qualification" class="btn btn-light-success btn-block btn-lg mb-3">
                                            <i class="fas fa-certificate mr-2"></i>
                                            My Qualifications
                                        </a>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="/assessor/students" class="btn btn-light-info btn-block btn-lg mb-3">
                                            <i class="fas fa-user-graduate mr-2"></i>
                                            View Students
                                        </a>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="/assessor/profile" class="btn btn-light-warning btn-block btn-lg mb-3">
                                            <i class="fas fa-user-edit mr-2"></i>
                                            Update Profile
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Assessments Table -->
                <div class="card card-custom">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list text-primary mr-2"></i>
                            Recent Assessments
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="recent_assessments_table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Qualification</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="5" class="text-center">Loading recent assessments...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize charts
            initializeCharts();

            // Initialize DataTables
            if (typeof $.fn.DataTable !== 'undefined') {
                if (typeof AssessorModule !== 'undefined' && typeof AssessorModule.initializeRecentAssessmentsTable === 'function') {
                    AssessorModule.initializeRecentAssessmentsTable();
                } else {
                    console.error('❌ AssessorModule or initialization function not found');
                }
            } else {
                console.error('❌ DataTables library not loaded');
            }
        });

        function initializeCharts() {
            const analytics = @json($analytics);

            // Assessment Trend Chart
            const trendOptions = {
                series: [{
                    name: 'Assessments',
                    data: analytics.monthly_trend.map(item => item.count)
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    area: {
                        fillTo: 'origin'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                xaxis: {
                    categories: analytics.monthly_trend.map(item => item.month)
                },
                colors: ['#3699FF'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.4,
                        opacityTo: 0.1,
                        stops: [0, 90, 100]
                    }
                }
            };

            // Competency Distribution Chart
            const competencyOptions = {
                series: [analytics.competent_count, analytics.not_competent_count],
                chart: {
                    type: 'donut',
                    height: 300
                },
                labels: ['Competent', 'Not Yet Competent'],
                colors: ['#1BC5BD', '#F64E60'],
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
                                        return analytics.competent_count + analytics.not_competent_count;
                                    }
                                }
                            }
                        }
                    }
                }
            };

            // Qualification Distribution Chart
            const qualificationData = analytics.qualification_distribution;
            const qualificationOptions = {
                series: [{
                    name: 'Assessments',
                    data: qualificationData.map(item => item.count)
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
                        horizontal: true,
                        columnWidth: '70%',
                        endingShape: 'rounded'
                    }
                },
                dataLabels: {
                    enabled: true
                },
                xaxis: {
                    categories: qualificationData.map(item => item.qual_description)
                },
                colors: ['#1BC5BD']
            };

            if (typeof ApexCharts !== 'undefined') {
                const trendChart = new ApexCharts(document.querySelector("#assessment_trend_chart"), trendOptions);
                const competencyChart = new ApexCharts(document.querySelector("#competency_chart"), competencyOptions);
                const qualificationChart = new ApexCharts(document.querySelector("#qualification_chart"), qualificationOptions);

                trendChart.render();
                competencyChart.render();
                qualificationChart.render();

                // Update student statistics if available
                if (analytics.total_students !== undefined) {
                    document.getElementById('total_students').textContent = analytics.total_students.toLocaleString();
                    document.getElementById('competent_students').textContent = analytics.competent_students.toLocaleString();
                    document.getElementById('not_competent_students').textContent = analytics.not_competent_students.toLocaleString();
                    document.getElementById('pending_students').textContent = analytics.pending_students.toLocaleString();
                    document.getElementById('student_success_rate').textContent = analytics.student_success_rate + '%';

                    // Update progress bar
                    const progressBar = document.querySelector('.progress-bar.bg-info');
                    if (progressBar) {
                        progressBar.style.width = analytics.student_success_rate + '%';
                        progressBar.setAttribute('aria-valuenow', analytics.student_success_rate);
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
