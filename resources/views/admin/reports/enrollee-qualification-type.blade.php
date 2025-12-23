<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Enrollee by Qualification Type Report'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Enrollee by Qualification Type Report</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Mobile Training Program, Institution-based Training, Community-based Training, Enterprise-based Training - Separated by Gender</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!-- Date Range Filter -->
                        <form method="GET" action="{{ route('admin.reports.enrollee-qualification-type.view') }}" class="mb-5" id="dateFilterForm">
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
                            <a href="{{ route('admin.reports.enrollee-qualification-type', 'pdf') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-danger mr-2">
                                <i class="fas fa-file-pdf mr-2"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.reports.enrollee-qualification-type', 'excel') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-success">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </a>
                        </div>

                        <!-- Summary Table by Category -->
                        <div class="table-responsive mb-10">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Qualification Type</th>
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
                                    @foreach($data['categories'] as $category => $categoryData)
                                    @php
                                        $totalMale += $categoryData['male'];
                                        $totalFemale += $categoryData['female'];
                                        $grandTotal += $categoryData['total'];
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $category ?: 'Not Specified' }}</strong></td>
                                        <td class="text-center">{{ $categoryData['male'] }}</td>
                                        <td class="text-center">{{ $categoryData['female'] }}</td>
                                        <td class="text-center"><strong>{{ $categoryData['total'] }}</strong></td>
                                    </tr>
                                    @endforeach
                                    <tr class="bg-light">
                                        <td><strong>TOTAL</strong></td>
                                        <td class="text-center"><strong>{{ $totalMale }}</strong></td>
                                        <td class="text-center"><strong>{{ $totalFemale }}</strong></td>
                                        <td class="text-center"><strong>{{ $grandTotal }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Detailed Tables by Category -->
                        @foreach($data['categories'] as $category => $categoryData)
                        <h4 class="font-weight-bolder text-dark mb-3">{{ $category ?: 'Not Specified' }}</h4>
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
                                    @forelse($categoryData['details']->unique('user_id') as $index => $enrollee)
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

