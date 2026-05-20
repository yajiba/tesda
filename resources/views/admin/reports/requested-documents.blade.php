<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Requested Documents Report'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Requested Documents Report</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Diploma, TOR, Dismissal - Separated by Gender</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!-- Date Range Filter -->
                        <form method="GET" action="{{ route('admin.reports.requested-documents.view') }}" class="mb-5" id="dateFilterForm">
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
                            <a href="{{ route('admin.reports.requested-documents', 'pdf') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-danger mr-2">
                                <i class="fas fa-file-pdf mr-2"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.reports.requested-documents', 'excel') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-success">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </a>
                        </div>

                        <!-- Summary Statistics -->
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <div class="card card-custom bg-light-primary">
                                    <div class="card-body">
                                        <h5 class="font-weight-bolder text-primary mb-3">Male</h5>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Claimed:</span>
                                            <strong>{{ $data['male']['released'] }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Approved:</span>
                                            <strong>{{ $data['male']['unreleased'] }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Pending:</span>
                                            <strong>{{ $data['male']['pending'] }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Total:</span>
                                            <strong>{{ $data['male']['total'] }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card card-custom bg-light-warning">
                                    <div class="card-body">
                                        <h5 class="font-weight-bolder text-warning mb-3">Female</h5>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Claimed:</span>
                                            <strong>{{ $data['female']['released'] }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Approved:</span>
                                            <strong>{{ $data['female']['unreleased'] }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Pending:</span>
                                            <strong>{{ $data['female']['pending'] }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Total:</span>
                                            <strong>{{ $data['female']['total'] }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Male Table -->
                        <h4 class="font-weight-bolder text-dark mb-3">Male</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Document Type</th>
                                        <th>Purpose</th>
                                        <th>Status</th>
                                        <th>Date Requested</th>
                                        <th>Date Claimed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['male']['details'] as $index => $doc)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $doc->student_name }}</td>
                                        <td>{{ $doc->doc_type }}</td>
                                        <td>{{ $doc->purpose }}</td>
                                        <td>
                                            @if($doc->status == 3)
                                                <span class="label label-lg label-inline label-light-success font-weight-bold">Claimed</span>
                                            @elseif($doc->status == 2)
                                                <span class="label label-lg label-inline label-light-info font-weight-bold">Approved</span>
                                            @elseif($doc->status == 1)
                                                <span class="label label-lg label-inline label-light-warning font-weight-bold">Pending</span>
                                            @else
                                                <span class="label label-lg label-inline label-light-danger font-weight-bold">Disapproved</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                                        <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No records found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Female Table -->
                        <h4 class="font-weight-bolder text-dark mb-3 mt-10">Female</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Document Type</th>
                                        <th>Purpose</th>
                                        <th>Status</th>
                                        <th>Date Requested</th>
                                        <th>Date Claimed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['female']['details'] as $index => $doc)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $doc->student_name }}</td>
                                        <td>{{ $doc->doc_type }}</td>
                                        <td>{{ $doc->purpose }}</td>
                                        <td>
                                            @if($doc->status == 3)
                                                <span class="label label-lg label-inline label-light-success font-weight-bold">Claimed</span>
                                            @elseif($doc->status == 2)
                                                <span class="label label-lg label-inline label-light-info font-weight-bold">Approved</span>
                                            @elseif($doc->status == 1)
                                                <span class="label label-lg label-inline label-light-warning font-weight-bold">Pending</span>
                                            @else
                                                <span class="label label-lg label-inline label-light-danger font-weight-bold">Disapproved</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                                        <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No records found</td>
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

