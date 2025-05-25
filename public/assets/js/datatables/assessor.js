function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}
//datatable for Assessor assessment schedule================================================
var assessorAssessmentSched_colDefs = [
    { width: '10px', targets: [0] },
    { width: '80px', targets: [1] },
    { width: '20px', targets: [2] },
    { width: '30px', targets: [3] },
    { width: '30px', targets: [4] },
    { width: '20px', targets: [5] },
    { width: '20px', targets: [6] },
    { width: '20px', targets: [7] },

];
var assessorAssessmentSched_cols = [
    {
        data: null,
        title: '#', // Column header for the row count
        render: function (data, type, row, meta) {
            // Calculate the row count and display it
            return meta.row + 1;
        }
    },
    { data: 'qual_description', name: 'qual_description', title: 'Description' },
    { data: 'trainer_name', name: 'trainer_name', title: 'Trainer' },
    { data: 'nc_type', name: 'nc_type', title: 'NC' },
    { data: 'date_assessment', name: 'date_assessment', title: 'Assessment' },
    { data: 'sy', name: 'sy', title: 'SY' },
    {
        data: 'tq_status',
        name: 'tq_status',
        title: 'STATUS',
        render: function(data, type, row) {
            var idstat = row.tq_status;
            if (type === 'display' || type === 'filter') {
                // Check the status value and render the appropriate button
               /*var id = row.id;
                if (idstat == 1) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Ongoing</span></a>';
                } else if (idstat == 0) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Completed</span><a/>';
                } */

                return displayStat(row.date_finished);

            }
            return data;
        }
    },
    {
        data: null,
        title: 'ACTIONS',
        sortable:false,
        render: function(data, type, row) {
            var status = "Activate";
            if(data.tq_status ==1){
                status = "Deactivate"
            }
            if(data.tq_status ==1){
                return `
                <div id="table-action">
                    <div data-toggle="tooltip" title="" >
                        <a href="/assessor/schedules/assessment/${row.trainer_qualID}" class=""  title="View Students" status="" >
                            <i class="fa fa-user text-success icon-lg"></i>
                        </a>
                    </div>
                    <!--<div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                        <a href="javascript:void(0)" class="editTrainerQualificationModal table-action"
                        data-id = "${row.trainer_qualID}"
                        data-id2 = "${data.qualificationID}"
                        data-code = "${data.qual_code}"
                        data-assessment = "${data.date_assessment}"
                        data-description = "${data.qual_description}"
                        data-nctype = "${data.nc_type}"
                        data-sy = "${data.sy}"
                        style="border:none" title="Edit Qualification" >
                            <i class="la la-edit text-warning icon-lg"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                            <i class="la la-trash text-danger icon-lg"></i>
                        </a>
                    </div> -->
                </div>
                `;
            }else if(data.tq_status ==0){
                return `
                <div id="table-action">
                    <div data-toggle="tooltip" title="" >
                        <a href="/admin/assessor/schedules/assessment/${row.trainer_qualID}/${row.assessor_id}" class=""  title="View Students" status="" >
                            <i class="fa fa-user text-success icon-lg"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                            <i class="fa fa-redo text-info icon-lg"></i>
                        </a>
                    </div>
                </div>
                `;
            }
        }
    }
    // Add more columns as needed
];
// Get the URL and extract the value after the last slash
var url = window.location.href;
var parts = url.split('/');
var id = parts.pop(); // This will give you the "1" in your example URL

var assessor_assessmentschedule_table = $('#assessor_assessmentschedule_table').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    ajax: baseUrlAction()+'/assessorassessment/schedules',
    columnDefs: assessorAssessmentSched_colDefs,
    order: [[4, 'desc']],
    columns: assessorAssessmentSched_cols
});


function displayStat(storedDate){

    var currentDate = new Date();

    // Set the timezone to 'Asia/Manila'
    var options = { timeZone: 'Asia/Manila', year: 'numeric', month: '2-digit', day: '2-digit' };

    // Format the date with the specified timezone
    var today = currentDate.toLocaleDateString('en-US', options);

    // Manually format to 'YYYY-MM-DD'
    today = today.replace(/(\d{1,4})[\/-](\d{1,2})[\/-](\d{1,4})/, function(match, p1, p2, p3) {
        return ('0' + p3).slice(-4)+ '-'+p1+'-'+('0' + p2).slice(-2);
    });

    // Compare dates
    if (today > storedDate) {
        return "Training Completed </br>"+today+" </br>  "+storedDate;
    } else if (today < storedDate) {
        return "Training Ongoing</br>"+today+" </br>  "+storedDate;
    } else {
        return "Training Ongoing</br>"+today+" </br>  "+storedDate;
    }
}
//datatable for Assessor assessment schedule===================================================