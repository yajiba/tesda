<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Enrollee of ss' .$page_title" />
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
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">
                                <span class="Note">Note 1:  You can assign an Assessor if the training already ends.</span><br/>
                                <span class="Note">Note 2: You cannot update or delete an enrollee details once trainer grade was given already</span>
                            </span>
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
                                data-placement="left" >
                                <!--begin::Trigger Modal-->
                                @if($qual_status == 0)
                                    <span class="badge badge-danger">Training Finished</span>
                                @else
                                    <a href="JavaScript:void(0);" 
                                        id="addNewrQualScheduleEnrollee_" 
                                        class="btn btn-success font-weight-bolder font-size-sm"
                                        aria-haspopup="true" aria-expanded="false" data-toggle="modal">
                                            Add New Enrollee
                                    </a>
                                @endif

                                <x-pages.schedule.add-schedule-enrollee-modal />
                                {{-- <x-pages.student.add-student-modal-neil /> --}}
                                <!--views compoment-->
                            </div>


                            <!-- Download Grades Button -->
                            <a href="/admin/export-qualification-grades/{{ $trainerSchedId }}" class="btn btn-primary font-weight-bolder font-size-sm ml-2" title="Download Grades">
                                Download Grades
                            </a>
                            <!--end::Dropdown-->
                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->

                        {{-- <x-pages.student.datatable-filter/> --}}
                        <div class="table-responsive">
                            <table class="table datatable  datatable-bordered  datatable-head-custom" id="trainerqualificationsscheduleEnrollee-table">
                            </table>
                        </div>

                    </div>
                    <x-pages.schedule.edit-schedule-enrollee-modal />
                    <x-pages.schedule.add-schedule-enrollee-assessor-modal />
                    <x-pages.schedule.edit-schedule-enrollee-assessor-modal />
                    {{-- <x-pages.schedule.edit-trainer-qual-schedule-modal />  --}}
                    <x-pages.schedule.input-view-comp-grade-modal /> <!--Trainer -->
                    <x-pages.schedule.input-view-comp-grade-modal-assessor />
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container-->
        </div>



    </div>
    <!--end::Content-->
</x-app-layout>

