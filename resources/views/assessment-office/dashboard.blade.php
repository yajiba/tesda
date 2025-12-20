<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Assessment Office Dashboard'" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">

                <!-- Main Statistics Cards -->
                <div class="row">
                    <div class="col-xl-3 col-lg-6">
                        <a href="/assessment-office/assessments" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 150px; cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-primary mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-clipboard-list text-primary icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Total Assessments</span>
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{ number_format($stats['total_assessments']) }}</span>
                                            <div class="d-flex align-items-center mt-2">
                                                <span class="text-muted font-weight-bold font-size-sm">
                                                    <span class="text-success">{{ number_format($stats['completed_assessments']) }}</span> completed
                                                    <span class="mx-2">•</span>
                                                    <span class="text-warning">{{ number_format($stats['pending_assessments']) }}</span> pending
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b card-hover-scale" style="height: 150px; cursor: pointer;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-60 symbol-light-success mr-5">
                                        <span class="symbol-label">
                                            <i class="fas fa-user-graduate text-success icon-2x"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 mb-1 font-size-lg font-weight-bolder">Total Students</span>
                                        <span class="text-dark-75 font-weight-bolder font-size-2x">{{ number_format($stats['total_students']) }}</span>
                                        <div class="d-flex align-items-center mt-2">
                                            <span class="text-muted font-weight-bold font-size-sm">
                                                <span class="text-success">{{ number_format($stats['competent_enrollees']) }}</span> competent
                                                <span class="mx-2">•</span>
                                                <span class="text-danger">{{ number_format($stats['not_yet_competent']) }}</span> not yet
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b card-hover-scale" style="height: 150px; cursor: pointer;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-60 symbol-light-info mr-5">
                                        <span class="symbol-label">
                                            <i class="fas fa-chalkboard-teacher text-info icon-2x"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 mb-1 font-size-lg font-weight-bolder">Active Staff</span>
                                        <div class="d-flex align-items-center mt-2">
                                            <span class="text-dark-75 font-weight-bolder font-size-h5">
                                                <i class="fas fa-user-tie text-primary mr-2"></i>{{ number_format($stats['total_trainers']) }} Trainers
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="text-dark-75 font-weight-bolder font-size-h5">
                                                <i class="fas fa-user-check text-success mr-2"></i>{{ number_format($stats['total_assessors']) }} Assessors
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b card-hover-scale" style="height: 150px; cursor: pointer;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-60 symbol-light-warning mr-5">
                                        <span class="symbol-label">
                                            <i class="fas fa-chart-line text-warning icon-2x"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 mb-1 font-size-lg font-weight-bolder">Performance Rates</span>
                                        <div class="d-flex align-items-center mt-2">
                                            <span class="text-dark-75 font-weight-bolder font-size-h5">
                                                <span class="text-primary">{{ number_format($stats['completion_rate'], 1) }}%</span> Completion
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="text-dark-75 font-weight-bolder font-size-h5">
                                                <span class="text-success">{{ number_format($stats['competency_rate'], 1) }}%</span> Competency
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Statistics Row -->
                <div class="row mt-5">
                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-success mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-check-double text-success icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4">
                                            {{ number_format($stats['competent_enrollees']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Competent Enrollees</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-info mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-certificate text-info icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4">
                                            {{ number_format($stats['active_qualifications']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Active Qualifications</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-primary mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-history text-primary icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4">
                                            {{ number_format($stats['recent_assessments']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Recent (7 days)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b" style="height: 140px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-warning mr-4">
                                        <span class="symbol-label">
                                            <i class="fas fa-calendar-alt text-warning icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4">
                                            {{ number_format($stats['upcoming_assessment_dates']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Upcoming Assessments</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Required Cards -->
                <div class="row mt-5">
                    <div class="col-xl-12">
                        <h3 class="font-weight-bolder text-dark mb-3">Action Required</h3>
                        <p class="text-muted mb-5">These cards highlight tasks that need your attention. Click on a card to view and manage the related items.</p>
                    </div>
                    
                    <!-- Need Assessor Assignment -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/assessment-office/assessments" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #ffc107;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-warning mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-user-plus text-warning icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Assign Assessor</span>
                                            <span class="text-muted font-weight-bold">Need assessor assignment</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{ number_format($stats['need_assessor']) }}</span>
                                            <span class="text-muted font-weight-bold ml-2">enrollees</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Assessment Dates -->
                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #17a2b8;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-60 symbol-light-info mr-5">
                                        <span class="symbol-label">
                                            <i class="fas fa-calendar-check text-info icon-2x"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Assessment Dates</span>
                                        <span class="text-muted font-weight-bold">Upcoming (30 days)</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-5">
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark-75 font-weight-bolder font-size-2x">{{ number_format($stats['upcoming_assessment_dates']) }}</span>
                                        <span class="text-muted font-weight-bold ml-2">scheduled</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Not Yet Competent -->
                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #dc3545;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-60 symbol-light-danger mr-5">
                                        <span class="symbol-label">
                                            <i class="fas fa-exclamation-triangle text-danger icon-2x"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Not Yet Competent</span>
                                        <span class="text-muted font-weight-bold">Requires attention</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-5">
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark-75 font-weight-bolder font-size-2x">{{ number_format($stats['not_yet_competent']) }}</span>
                                        <span class="text-muted font-weight-bold ml-2">enrollees</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assign Grade -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/assessment-office/assessments" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #28a745;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-success mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-edit text-success icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Assign Grade</span>
                                            <span class="text-muted font-weight-bold">Need grade assignment</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{ number_format($stats['need_grade_assignment']) }}</span>
                                            <span class="text-muted font-weight-bold ml-2">enrollees</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Analytics & Reports Section -->
                <div class="row mt-10">
                    <!-- Top Qualifications -->
                    <div class="col-xl-6">
                        <div class="card card-custom gutter-b">
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Top Qualifications</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">By enrollment count</span>
                                </h3>
                            </div>
                            <div class="card-body pt-2">
                                @if($stats['top_qualifications']->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-head-custom table-vertical-center">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Qualification</th>
                                                <th class="text-right">Enrollments</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($stats['top_qualifications'] as $index => $qual)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <span class="text-dark-75 font-weight-bolder d-block font-size-sm">
                                                        {{ $qual->qual_description }}
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <span class="label label-lg label-light-primary label-inline font-weight-bolder">
                                                        {{ number_format($qual->enrollment_count) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @else
                                <div class="text-center py-10">
                                    <i class="fas fa-certificate fa-3x text-muted mb-5"></i>
                                    <p class="text-muted font-size-lg">No qualification data available</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Trend Chart -->
                    <div class="col-xl-6">
                        <div class="card card-custom gutter-b">
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Assessment Trend</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Last 6 months</span>
                                </h3>
                            </div>
                            <div class="card-body pt-2">
                                <canvas id="assessmentTrendChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Performance Metrics -->
                <div class="row mt-5">
                    <div class="col-xl-12">
                        <div class="card card-custom gutter-b">
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Performance Metrics</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Key performance indicators</span>
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-3 col-lg-6 text-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-dark-75 font-weight-bolder font-size-h1">{{ number_format($stats['completion_rate'], 1) }}%</span>
                                            <span class="text-muted font-weight-bold font-size-lg">Completion Rate</span>
                                            <div class="progress progress-xs mt-3 mb-2" style="height: 8px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $stats['completion_rate'] }}%" aria-valuenow="{{ $stats['completion_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="text-muted font-size-sm">{{ number_format($stats['completed_assessments']) }} of {{ number_format($stats['total_assessments']) }}</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-6 text-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-dark-75 font-weight-bolder font-size-h1">{{ number_format($stats['competency_rate'], 1) }}%</span>
                                            <span class="text-muted font-weight-bold font-size-lg">Competency Rate</span>
                                            <div class="progress progress-xs mt-3 mb-2" style="height: 8px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $stats['competency_rate'] }}%" aria-valuenow="{{ $stats['competency_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="text-muted font-size-sm">{{ number_format($stats['competent_enrollees']) }} competent</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-6 text-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-dark-75 font-weight-bolder font-size-h1">{{ number_format($stats['total_students']) }}</span>
                                            <span class="text-muted font-weight-bold font-size-lg">Total Students</span>
                                            <div class="d-flex justify-content-center mt-3">
                                                <span class="label label-lg label-light-success label-inline mr-2">
                                                    {{ number_format($stats['competent_enrollees']) }} Competent
                                                </span>
                                                <span class="label label-lg label-light-danger label-inline">
                                                    {{ number_format($stats['not_yet_competent']) }} Not Yet
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-6 text-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-dark-75 font-weight-bolder font-size-h1">{{ number_format($stats['active_qualifications']) }}</span>
                                            <span class="text-muted font-weight-bold font-size-lg">Active Qualifications</span>
                                            <div class="d-flex justify-content-center mt-3">
                                                <span class="text-muted font-size-sm">
                                                    <i class="fas fa-chart-bar text-primary mr-1"></i>
                                                    {{ number_format($stats['top_qualifications']->count()) }} top programs
                                                </span>
                                            </div>
                                        </div>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Assessment Trend Chart
    var ctx = document.getElementById('assessmentTrendChart');
    if (ctx) {
        var monthlyData = @json($stats['monthly_trend']);
        var months = monthlyData.map(item => item.month);
        var completedData = monthlyData.map(item => item.completed);
        var competentData = monthlyData.map(item => item.competent);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Completed Assessments',
                    data: completedData,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1,
                    fill: true
                }, {
                    label: 'Competent Assessments',
                    data: competentData,
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
</script>
@endpush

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
