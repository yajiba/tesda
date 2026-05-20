<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Scholarship Report'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Scholarship Report</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Separated by Gender</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!-- Date Range Filter -->
                        <form method="GET" action="{{ route('admin.reports.scholarship.view') }}" class="mb-5" id="dateFilterForm">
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
                            <a href="{{ route('admin.reports.scholarship', 'pdf') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-danger mr-2">
                                <i class="fas fa-file-pdf mr-2"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.reports.scholarship', 'excel') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-success">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </a>
                        </div>

                        <!-- Summary Table by Scholarship -->
                        <div class="table-responsive mb-10">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Scholarship Type</th>
                                        <th class="text-center">Male</th>
                                        <th class="text-center">Female</th>
                                        <th class="text-center">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $totalMale = 0;
                                        $totalFemale = 0;
                                        $grandTotal = 0;
                                    @endphp
                                    @foreach($data['scholarships'] as $scholarship => $scholarshipData)
                                    @php
                                        $totalMale += $scholarshipData['male'];
                                        $totalFemale += $scholarshipData['female'];
                                        $grandTotal += $scholarshipData['total'];
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $scholarship ?: 'Not Specified' }}</strong></td>
                                        <td class="text-center">{{ $scholarshipData['male'] }}</td>
                                        <td class="text-center">{{ $scholarshipData['female'] }}</td>
                                        <td class="text-center"><strong>{{ $scholarshipData['total'] }}</strong></td>
                                    </tr>
                                    @endforeach
                                    @if(count($data['scholarships']) > 0)
                                    <tr class="bg-light">
                                        <td><strong>TOTAL</strong></td>
                                        <td class="text-center"><strong>{{ $totalMale }}</strong></td>
                                        <td class="text-center"><strong>{{ $totalFemale }}</strong></td>
                                        <td class="text-center"><strong>{{ $grandTotal }}</strong></td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Detailed Tables by Scholarship -->
                        @foreach($data['scholarships'] as $scholarship => $scholarshipData)
                        <h4 class="font-weight-bolder text-dark mb-3">{{ $scholarship ?: 'Not Specified' }}</h4>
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
                                    @forelse($scholarshipData['details']->unique('user_id') as $index => $enrollee)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $enrollee->student_name }}</td>
                                        <td>{{ $enrollee->gender ?? 'N/A' }}</td>
                                        <td>{{ $enrollee->qual_description }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No records found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @endforeach

                        @if(count($data['scholarships']) == 0)
                        <div class="alert alert-info">
                            <strong>No Data Found:</strong> No scholarship records found for the selected date range.
                        </div>
                        @endif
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

