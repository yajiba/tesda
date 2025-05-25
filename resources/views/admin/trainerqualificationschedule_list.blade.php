<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Schedules of ' .$page_title" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> Qualifications Schedule of {{ $page_title }}</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($trainerqualificationschedule)) }} Trainer Qualifications Schedules</span>
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
                                data-placement="left" >
                                <!--begin::Trigger Modal-->
                                <a href="JavaScript:void(0);" id="addNewtrainerQualSchedule_" class="btn btn-success font-weight-bolder font-size-sm"
                                    aria-haspopup="true" aria-expanded="false" data-toggle="modal">
                                    New Qualification Schedule
                                </a>
                                <x-pages.schedule.add-trainer-qual-schedule-modal /> 
                                {{-- <x-pages.student.add-student-modal-neil /> --}}
                                <!--views compoment-->
                            </div>
                          
                            <!--end::Dropdown-->


                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        {{-- <x-pages.student.datatable-filter/> --}}
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="trainerqualificationsschedule-table">
                        </table>
                         
                    </div>
                    <x-pages.schedule.edit-trainer-qual-schedule-modal /> 
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container--> 
        </div>

    </div>
    <!--end::Content-->
</x-app-layout>
      
