<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'My Students - ' . $trainerName" />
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
                                        <i class="fas fa-user-graduate text-primary"></i>
                                    </span>
                                    <h3 class="card-label">My Students</h3>
                                </div>
                            </div>
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table table-bordered table-hover table-checkable" id="kt_datatable_students">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Qualification</th>
                                    <th>Enrolled Date</th>
                                    <th>Average Grade</th>
                                    <th>Competency Status</th>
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

    <!-- Credited Subjects Modal -->
    <x-pages.student.credited-subjects-modal />

    <script src="{{ asset('assets/js/datatables/trainer.js') }}"></script>
</x-app-layout>
