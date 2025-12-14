<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Assessment Office Dashboard'" />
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
                                            <i class="fas fa-clipboard-list text-primary icon-xl"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <span class="text-dark-75 font-weight-bolder font-size-h4" id="total_assessments">
                                            {{ number_format($stats['total_assessments']) }}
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
                                            {{ number_format($stats['pending_assessments']) }}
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
                                        <span class="text-dark-75 font-weight-bolder font-size-h4" id="completed_assessments">
                                            {{ number_format($stats['completed_assessments']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Completed Assessments</span>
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
                                            {{ number_format($stats['active_qualifications']) }}
                                        </span>
                                        <span class="text-muted font-weight-bold">Active Qualifications</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card card-custom gutter-b">
                            <div class="card-body text-center py-10">
                                <i class="fas fa-building fa-4x text-primary mb-5"></i>
                                <h3 class="font-weight-bold mb-3">Welcome to Assessment Office Dashboard</h3>
                                <p class="text-muted mb-0">Monitor and manage assessment activities.</p>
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
