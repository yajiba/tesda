function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}
 //datatable for trainer qualification schedule================================================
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

];
var trainerQualSched_cols = [
    {
        data: null,
        title: '#', // Column header for the row count
        render: function (data, type, row, meta) {
            // Calculate the row count and display it
            return meta.row + 1;
        }
    },
    { data: 'qual_description', name: 'qual_description', title: 'Description' },
    { data: 'nc_type', name: 'nc_type', title: 'NC' },
    { data: 'date_started', name: 'date_started', title: 'Started' },
    { data: 'date_finished', name: 'date_finished', title: 'Finished' },
    { data: 'date_assessment', name: 'date_assessment', title: 'Assessment' },
    { data: 'sy', name: 'sy', title: 'SY' },
    { data: 'learning_delivery', name: 'learning_delivery', title: 'Delivery' },
    {
        data: 'qual_status',
        name: 'qual_status',
        title: 'STATUS',
        render: function(data, type, row) {
            var idstat = row.tq_status;
            if (type === 'display' || type === 'filter') {
                // Check the status value and render the appropriate button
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
            //var modifiedUserCount = sumpayan(row.userCount);
            return `<span class="text-danger mr-5"><b>${row.userCount}</b></span>`;
        }
    },{
        data: null,
        title: 'ACTIONS',
        sortable:false,
        render: function(data, type, row) {


                return `
                <div id="table-action">
                    <div data-toggle="tooltip" title="" >
                        <a href="/admin/trainer/subject-schedules/offering-enrolled-students/${data.subOfferingID}" class=""  title="View Enrolled Students" status="" >
                            <i class="fa fa-user text-success mr-1"></i>
                        </a>
                    </div>
                </div>
                `;

        }
    }

    // Add more columns as needed
];
var tableQual_trainer = $('#trainer_qualification_schedules_table').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    ajax: baseUrlAction()+'/trainer/qualification/schedules',
    columnDefs: trainerQualSched_colDefs,
    order: [[3, 'desc']],
    columns: trainerQualSched_cols
});