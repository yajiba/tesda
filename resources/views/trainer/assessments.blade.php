<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Assessments - ' . $trainerName" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!--begin::Card-->
                        <div class="card card-custom">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-clipboard-check text-primary"></i>
                                    </span>
                                    <h3 class="card-label">Assessments & Training Schedules</h3>
                                </div>
                            </div>
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table table-bordered table-hover table-checkable" id="kt_datatable_assessments">
                            <thead>
                                <tr>
                                    <th>Qualification Code</th>
                                    <th>Description</th>
                                    <th>Assessment Date</th>
                                    <th>Total Students</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
                                        <!--end::Card-->
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

        <script src="{{ asset('assets/js/datatables/trainer.js') }}"></script>
</x-app-layout>
