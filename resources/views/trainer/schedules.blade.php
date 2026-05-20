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
                            <!-- Trainers don't have permission to add schedules, so no button here -->
                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="trainerqualificationsschedule-table">
                        </table>

                    </div>
                    <x-pages.schedule.edit-trainer-qual-schedule-modal />
                    <x-pages.schedule.end-qualification-password-modal />
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container-->
        </div>

    </div>
    <!--end::Content-->
    
    @push('scripts')
    <script>
        $(document).ready(function() {
            // Column definitions for trainer qualification schedule
            var trainerQualSched_colDefs = [
                { width: '10px', targets: [0] },
                { width: '80px', targets: [1] },
                { width: '20px', targets: [2] },
                { width: '30px', targets: [3] },
                { width: '30px', targets: [4] },
                { width: '20px', targets: [5] },
                { width: '20px', targets: [6] },
                { width: '10px', targets: [7] },
                { width: '10px', targets: [8] },
                { width: '30px', targets: [9] },
                { width: '30px', targets: [10] },
                { width: '30px', targets: [11] },
            ];

            // Column definitions for trainer qualification schedule
            var trainerQualSched_cols = [
                {
                    data: null,
                    title: '#',
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'qual_description', name: 'qual_description', title: 'Description' },
                { data: 'nc_type', name: 'nc_type', title: 'NC' },
                { data: 'date_started', name: 'date_started', title: 'Started' },
                { data: 'date_finished', name: 'date_finished', title: 'Finished' },
                { data: 'date_assessment', name: 'date_assessment', title: 'Assessment' },
                {
                    data: 'COCorComplete',
                    name: 'COCorComplete',
                    title: 'COC / Complete',
                    render: function (data, type, row) {
                        if (data === 'coc') {
                            return 'COC – ' + (row.COCdetails ? row.COCdetails : 'No details');
                        }
                        return 'Complete Qualification';
                    }
                },
                { data: 'category', name: 'category', title: 'Category' },
                {
                    data: 'qual_status',
                    name: 'qual_status',
                    title: 'STATUS',
                    render: function(data, type, row) {
                        var idstat = row.tq_status;
                        if (type === 'display' || type === 'filter') {
                            var id = row.id;
                            if (idstat == 1) {
                                return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Ongoing</span></a>';
                            } else if (idstat == 0) {
                                return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Completed</span><a/>';
                            }
                        }
                        return data;
                    }
                },
                {
                    data: 'userCount',
                    name: 'userCount',
                    title: 'Enrolled',
                    render: function(data, type, row) {
                        return `<span class="text-danger mr-5"><b>${row.userCount}</b></span>`;
                    }
                },
                { data: 'learning_delivery', name: 'learning_delivery', title: 'Delivery' },
                { data: 'sy', name: 'sy', title: 'SY' },
                {
                    data: null,
                    title: 'ACTIONS',
                    sortable: false,
                    render: function(data, type, row) {
                        var status = "Activate";
                        if(data.tq_status == 1){
                            status = "Deactivate";
                        }
                        if(data.tq_status == 1){
                            return `
                            <div id="table-action">
                                <div data-toggle="tooltip" title="" >
                                    <a href="/trainer/schedules/qualification/${data.trainqualID}" class=""  title="View Enrolled Students" status="" >
                                        <i class="fa fa-list text-success icon-lg"></i>
                                    </a>
                                </div>
                                <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                                    <a href="javascript:void(0)" class="editTrainerQualificationModal table-action"
                                    data-id = "${row.trainqualID}"
                                    data-id2 = "${data.qualificationID}"
                                    data-code = "${data.qual_code}"
                                    data-started = "${data.date_started}"
                                    data-finished = "${data.date_finished}"
                                    data-assessment = "${data.date_assessment}"
                                    data-area = "${data.area_conducted}"
                                    data-delivery = "${data.learning_delivery}"
                                    data-description = "${data.qual_description}"
                                    data-nctype = "${data.nc_type}"
                                    data-category = "${data.category}"
                                    data-sy = "${data.sy}"
                                    data-COCorComplete = "${data.COCorComplete}"
                                    data-COCdetails = "${data.COCdetails}"
                                    data-qualType = "taught"
                                    style="border:none" title="Edit Qualification" >
                                        <i class="la la-edit text-warning icon-lg"></i>
                                    </a>
                                </div>
                                <div data-toggle="tooltip" title="" >
                                    <a href="" class="deact_trai_qual_sched"  title="End Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                        <i class="la la-flag-checkered text-danger icon-lg"></i>
                                    </a>
                                </div>
                            </div>
                            `;
                        } else if(data.tq_status == 0){
                            // For completed qualifications, trainers can only view enrolled students (no activate action)
                            return `
                            <div id="table-action">
                                <div data-toggle="tooltip" title="" >
                                    <a href="/trainer/schedules/qualification/${data.trainqualID}" class=""  title="View Enrolled Students" status="" >
                                        <i class="fa fa-list text-success icon-lg"></i>
                                    </a>
                                </div>
                            </div>
                            `;
                        }
                        return '';
                    }
                }
            ];

            // Initialize datatable for trainer schedules
            if ($('#trainerqualificationsschedule-table').length) {
                var tableQual_trainer = $('#trainerqualificationsschedule-table').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ url("/trainer/schedules/datatable") }}',
                        error: function(xhr, error, thrown) {
                            console.log('Datatable error:', error, thrown);
                            console.log('Response:', xhr.responseText);
                        }
                    },
                    columnDefs: trainerQualSched_colDefs,
                    order: [[3, 'desc']],
                    columns: trainerQualSched_cols,
                    drawCallback: function(settings) {
                        // Reinitialize tooltips after table draw
                        $('[data-toggle="tooltip"]').tooltip();
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>

