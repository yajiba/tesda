<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Total Assessed Students Report'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Total Assessed Students Report</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Separated by Gender</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!-- Date Range Filter -->
                        <form method="GET" action="{{ route('admin.reports.assessed-students.view') }}" class="mb-5" id="dateFilterForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" name="from_date" id="from_date" class="form-control" value="{{ $data['from_date'] }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" name="to_date" id="to_date" class="form-control" value="{{ $data['to_date'] }}" required>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const fromDate = document.getElementById('from_date');
                                const toDate = document.getElementById('to_date');
                                const form = document.getElementById('dateFilterForm');

                                // Auto-submit when date changes
                                [fromDate, toDate].forEach(input => {
                                    input.addEventListener('change', function() {
                                        form.submit();
                                    });

                                    // Open date picker on click/focus
                                    input.addEventListener('click', function() {
                                        if (this.showPicker) {
                                            this.showPicker();
                                        }
                                    });
                                    
                                    input.addEventListener('focus', function() {
                                        if (this.showPicker) {
                                            this.showPicker();
                                        }
                                    });
                                });
                            });
                        </script>

                        <!-- Export Buttons -->
                        <div class="d-flex justify-content-end mb-5">
                            <a href="{{ route('admin.reports.assessed-students', 'pdf') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-danger mr-2">
                                <i class="fas fa-file-pdf mr-2"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.reports.assessed-students', 'excel') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-success">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </a>
                        </div>

                        <!-- Summary Statistics -->
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <div class="card card-custom bg-light-primary">
                                    <div class="card-body text-center">
                                        <h5 class="font-weight-bolder text-primary mb-2">Male</h5>
                                        <h2 class="font-weight-bolder text-primary">{{ $data['male'] }}</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-custom bg-light-warning">
                                    <div class="card-body text-center">
                                        <h5 class="font-weight-bolder text-warning mb-2">Female</h5>
                                        <h2 class="font-weight-bolder text-warning">{{ $data['female'] }}</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-custom bg-light-success">
                                    <div class="card-body text-center">
                                        <h5 class="font-weight-bolder text-success mb-2">Total</h5>
                                        <h2 class="font-weight-bolder text-success">{{ $data['total'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assessed Students Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Gender</th>
                                        <th>Qualification</th>
                                        <th>Assessment Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['details'] as $index => $student)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $student->student_name }}</td>
                                        <td>{{ $student->gender ?? 'N/A' }}</td>
                                        <td>{{ $student->qual_description }}</td>
                                        <td>{{ \Carbon\Carbon::parse($student->assessment_date)->format('M d, Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No records found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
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

