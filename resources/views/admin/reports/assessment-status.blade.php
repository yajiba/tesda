<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Assessment Status Report'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Assessment Status Report</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Assessed, Ongoing, Completed - Separated by Gender</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!-- Date Range Filter -->
                        <form method="GET" action="{{ route('admin.reports.assessment-status.view') }}" class="mb-5" id="dateFilterForm">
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
                            <a href="{{ route('admin.reports.assessment-status', 'pdf') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-danger mr-2">
                                <i class="fas fa-file-pdf mr-2"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.reports.assessment-status', 'excel') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-success">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </a>
                        </div>

                        <!-- Summary Statistics -->
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <div class="card card-custom bg-light-info">
                                    <div class="card-body text-center">
                                        <h5 class="font-weight-bolder text-info mb-2">Assessed</h5>
                                        <div class="d-flex justify-content-around mt-3">
                                            <div>
                                                <span class="text-muted font-size-sm">Male: </span>
                                                <strong class="text-dark">{{ $data['assessed']['male'] }}</strong>
                                            </div>
                                            <div>
                                                <span class="text-muted font-size-sm">Female: </span>
                                                <strong class="text-dark">{{ $data['assessed']['female'] }}</strong>
                                            </div>
                                        </div>
                                        <h2 class="font-weight-bolder text-info mt-3">{{ $data['assessed']['total'] }}</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-custom bg-light-warning">
                                    <div class="card-body text-center">
                                        <h5 class="font-weight-bolder text-warning mb-2">Ongoing</h5>
                                        <div class="d-flex justify-content-around mt-3">
                                            <div>
                                                <span class="text-muted font-size-sm">Male: </span>
                                                <strong class="text-dark">{{ $data['ongoing']['male'] }}</strong>
                                            </div>
                                            <div>
                                                <span class="text-muted font-size-sm">Female: </span>
                                                <strong class="text-dark">{{ $data['ongoing']['female'] }}</strong>
                                            </div>
                                        </div>
                                        <h2 class="font-weight-bolder text-warning mt-3">{{ $data['ongoing']['total'] }}</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-custom bg-light-success">
                                    <div class="card-body text-center">
                                        <h5 class="font-weight-bolder text-success mb-2">Completed</h5>
                                        <div class="d-flex justify-content-around mt-3">
                                            <div>
                                                <span class="text-muted font-size-sm">Male: </span>
                                                <strong class="text-dark">{{ $data['completed']['male'] }}</strong>
                                            </div>
                                            <div>
                                                <span class="text-muted font-size-sm">Female: </span>
                                                <strong class="text-dark">{{ $data['completed']['female'] }}</strong>
                                            </div>
                                        </div>
                                        <h2 class="font-weight-bolder text-success mt-3">{{ $data['completed']['total'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Table -->
                        <div class="table-responsive mb-10">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Assessment Status</th>
                                        <th class="text-center">Male</th>
                                        <th class="text-center">Female</th>
                                        <th class="text-center">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Assessed</strong></td>
                                        <td class="text-center">{{ $data['assessed']['male'] }}</td>
                                        <td class="text-center">{{ $data['assessed']['female'] }}</td>
                                        <td class="text-center"><strong>{{ $data['assessed']['total'] }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ongoing</strong></td>
                                        <td class="text-center">{{ $data['ongoing']['male'] }}</td>
                                        <td class="text-center">{{ $data['ongoing']['female'] }}</td>
                                        <td class="text-center"><strong>{{ $data['ongoing']['total'] }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Completed</strong></td>
                                        <td class="text-center">{{ $data['completed']['male'] }}</td>
                                        <td class="text-center">{{ $data['completed']['female'] }}</td>
                                        <td class="text-center"><strong>{{ $data['completed']['total'] }}</strong></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td><strong>TOTAL</strong></td>
                                        <td class="text-center"><strong>{{ $data['assessed']['male'] + $data['ongoing']['male'] + $data['completed']['male'] }}</strong></td>
                                        <td class="text-center"><strong>{{ $data['assessed']['female'] + $data['ongoing']['female'] + $data['completed']['female'] }}</strong></td>
                                        <td class="text-center"><strong>{{ $data['assessed']['total'] + $data['ongoing']['total'] + $data['completed']['total'] }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Assessed Students Table -->
                        <h4 class="font-weight-bolder text-dark mb-3">Assessed Students</h4>
                        <div class="table-responsive mb-10">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Gender</th>
                                        <th>Qualification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['assessed']['details'] as $index => $student)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $student->student_name }}</td>
                                        <td>{{ $student->gender ?? 'N/A' }}</td>
                                        <td>{{ $student->qual_description }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No records found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Ongoing Students Table -->
                        <h4 class="font-weight-bolder text-dark mb-3">Ongoing Assessment Students</h4>
                        <div class="table-responsive mb-10">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Gender</th>
                                        <th>Qualification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['ongoing']['details'] as $index => $student)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $student->student_name }}</td>
                                        <td>{{ $student->gender ?? 'N/A' }}</td>
                                        <td>{{ $student->qual_description }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No records found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Completed Students Table -->
                        <h4 class="font-weight-bolder text-dark mb-3">Completed Assessment Students</h4>
                        <div class="table-responsive mb-10">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Gender</th>
                                        <th>Qualification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['completed']['details'] as $index => $student)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $student->student_name }}</td>
                                        <td>{{ $student->gender ?? 'N/A' }}</td>
                                        <td>{{ $student->qual_description }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No records found</td>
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

