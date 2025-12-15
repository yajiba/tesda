<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Enrollees of ' .$page_title" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> Enrollees of {{ $page_title }}</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($trainerqualificationscheduleEnrollee)) }} Enrollee(s)</span>
                        </h3>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table table-bordered table-hover table-checkable" id="trainer-qualification-schedule-enrollee-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Last Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Scholarship</th>
                                    <th>Grade (Trainer)</th>
                                    <th>Remarks</th>
                                    <th>Assessor</th>
                                    <th>STATUS</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!--end::Body-->

                    <!-- Trainer Grade Input Modal -->

                    <div class="modal fade" id="trainerGradeModal" tabindex="-1" role="dialog" aria-labelledby="trainerGradeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="trainerGradeModalLabel">View/Input Grades</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="alert-area-display"></div>
                                    <input type="hidden" id="enrollIDtext" value="">
                                    <input type="hidden" id="allID" value="">
                                    <table class="table datatable datatable-bordered datatable-head-custom" id="trainer-enrolleegrades-table">
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-success" id="trainerSaveEnrolleeGrades" style="display:none">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Begin::Modal -->
                    <!--Trainer in Trainer Account-->
                    <div class="modal fade" id="inputViewCompGrades" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <!-- Modal Header -->
                                <div class="modal-header text-white">
                                    <h5 class="modal-title d-flex align-items-center">
                                        <i class="fas fa-graduation-cap me-2"></i> Grades 1
                                    </h5>
                                </div>

                                <!-- Modal Body -->
                                <div class="modal-body">
                                    <br/>
                                    <input type="hidden" id="enrollIDtext">
                                    <input type="hidden" id="allID">

                                    <!-- Table Container -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" id="enrolleegrades-table"></table>
                                    </div>
                                </div>

                                <!-- Modal Footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                                        <i class="fas fa-times"></i> Close
                                    </button>
                                    <button type="button" class="btn btn-success" id="saveEnrolleeGrades_Trainer">
                                        <i class="fas fa-save"></i> Save
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Container-->
            <x-pages.schedule.input-view-comp-grade-modal /> <!--Trainer in Admin Account-->
        </div>
    </div>
    <!--end::Content-->
</x-app-layout>

@push('scripts')
<script src="{{ asset('public/assets/js/datatables/trainer.js') }}"></script>
@endpush
