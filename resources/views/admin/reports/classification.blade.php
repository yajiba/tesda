<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Classification of Learners Report'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Classification of Learners Report</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Separated by Gender</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!-- Date Range Filter -->
                        <form method="GET" action="{{ route('admin.reports.classification.view') }}" class="mb-5" id="dateFilterForm">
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
                            <a href="{{ route('admin.reports.classification', 'pdf') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-danger mr-2">
                                <i class="fas fa-file-pdf mr-2"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.reports.classification', 'excel') }}?from_date={{ $data['from_date'] }}&to_date={{ $data['to_date'] }}" class="btn btn-success">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </a>
                        </div>

                        <!-- Classification Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Classification</th>
                                        <th class="text-center">Male</th>
                                        <th class="text-center">Female</th>
                                        <th class="text-center">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['classifications'] as $classification)
                                    @php
                                        $maleCount = $data['male'][$classification] ?? 0;
                                        $femaleCount = $data['female'][$classification] ?? 0;
                                        $total = $maleCount + $femaleCount;
                                    @endphp
                                    <tr>
                                        <td>{{ $classification }}</td>
                                        <td class="text-center">{{ $maleCount }}</td>
                                        <td class="text-center">{{ $femaleCount }}</td>
                                        <td class="text-center"><strong>{{ $total }}</strong></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bolder">
                                        <td>Total</td>
                                        <td class="text-center">{{ array_sum($data['male']) }}</td>
                                        <td class="text-center">{{ array_sum($data['female']) }}</td>
                                        <td class="text-center">{{ array_sum($data['male']) + array_sum($data['female']) }}</td>
                                    </tr>
                                </tfoot>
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

