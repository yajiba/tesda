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
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Viewing
                                {{ number_format(count($trainerqualificationschedule)) }} Trainer Qualifications Schedules</span>
                        </h3>
                        <div class="card-toolbar">
                            <a href="JavaScript:void(0);" id="addNewtrainerQualSchedule_" class="btn btn-success font-weight-bolder font-size-sm mr-2" data-toggle="modal">
                                <i class="fas fa-plus"></i> Add Qualification Schedule
                            </a>
                            <a href="/assessment-office/assessments" class="btn btn-light-primary font-weight-bolder font-size-sm">
                                <i class="fas fa-arrow-left"></i> Back to Trainers
                            </a>
                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="assessment-office-schedules-table">
                        </table>
                    </div>
                    <x-pages.schedule.add-trainer-qual-schedule-modal />
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container-->
        </div>

    </div>
    <!--end::Content-->

    @push('scripts')
    <script src="{{ asset('assets/js/pages/assessment-office-trainer-schedules.js') }}"></script>
    @endpush
</x-app-layout>
