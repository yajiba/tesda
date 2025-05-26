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
// Get the current URL path segments
var url = window.location.pathname;
var segments = url.split('/');
var id = segments[segments.length - 1];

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
//datatable for assessor qualification schedule enrollee================================================
var assessorQualSchedEnrollee_colDefs = [
    { width: '5px', targets: [0] },  //row number
    { width: '30px', targets: [1] }, //lastname
    { width: '30px', targets: [2] }, //firstname
    { width: '30px', targets: [3] }, //middlename
    { width: '30px', targets: [4] }, //scholarship
    { width: '30px', targets: [5] }, //Grade
    { width: '30px', targets: [6] },
    { width: '30px', targets: [7] }
];
var assessorQualSchedEnrollee_cols = [
    {
        data: null,
        title: '#', // Column header for the row count
        render: function (data, type, row, meta) {
            return meta.row + 1;
        }
    },
    { data: 'lname', name: 'lname', title: 'Last Name' },
    { data: 'fname', name: 'fname', title: 'Fisrt Name' },
    { data: 'mname', name: 'mname', title: 'Middle Name' },
    { data: 'scholarship', name: 'scholarship', title: 'Scholarship' },

    {
        data: 'average',
        name: 'average',
        title: 'Grade (Assessor)',
        render: function(data, type, row) {
            var avg = parseFloat(row.average_ass).toFixed(2);
            if (isNaN(avg)) {
                avg="0.00";
            }
            if(avg>0){
                if(row.resultss==1){
                    return '<a title="View grades from Assessor" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning view_add_grade_assessor" data-id="'+row.enroll_assessor_id+'" id="active-'+id+'" >'+avg+'</span></a>';
                }else{
                    return '<a title="View grades from Assessor" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success view_add_grade_assessor" data-id="'+row.enroll_assessor_id+'" id="active-'+id+'" >'+avg+'</span></a>';
                }
            }else{
                return '<a title="No grades from Assessor Yet!" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger view_add_grade_assessor" data-id="'+row.enroll_assessor_id+'" id="active-'+id+'" >'+avg+'</span></a>';
            }
        }
    },
    { data: 'remarks', name: 'remarks', title: 'Remarks' },
    {
        data: 'qe_status',
        name: 'qe_status',
        title: 'STATUS',
        render: function(data, type, row) {
            var idstat = row.qe_status;
            if (type === 'display' || type === 'filter') {
                // Check the status value and render the appropriate button
                var id = row.id;
                if (idstat == 1) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                } else if (idstat == 0) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span><a/>';
                }
            }
            return data;
        }
    }
    // Add more columns as needed
];
var tableQual_assessor = $('#qualificationsscheduleEnrollee-table').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    ajax: baseUrlAction()+'/assessor/qualification/schedules/enrollees/'+id,
    columnDefs: assessorQualSchedEnrollee_colDefs,
    order: [[1, 'asc']],
    columns: assessorQualSchedEnrollee_cols
});
$('#qualificationsscheduleEnrollee-table').on('click', '.view_add_grade_assessor', function() {

    var enrollID = $(this)[0].getAttribute('data-id');
    $('#enrollIDtext_assessor').val(enrollID);

    //datatable for viewgrades================================================================
    view_grades_assessor(enrollID);
    //datatable for viewgrades================================================================

    setTimeout(function(){
        $('#inputViewCompGradesAssessor').modal('show');
    }, 100)
});
function view_grades_assessor(enrollID){
    var average;
    var idenroll=[];
    $('#allID_assessor').val("");

    var enrolleegrade_colDefs = [
        { width: '10px', targets: [0] },
        { width: '50px', targets: [1] },
        { width: '50px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '20px', targets: [4] },
    ];

    var enrolleegrade_cols = [
        {
            data: null,
            title: '#',
            render: function (data, type, row, meta) {
                return meta.row + 1;
            },
            width: '30px'
        },
        { data: 'comp_category', name: 'comp_category', title: 'Category', width: '150px', },
        { data: 'comp_desc', name: 'comp_desc', title: 'Description', width: '190px', },
        {
            data: 'grades',
            name: 'grades',
            title: 'Grade',
            width: '40px',
            render: function(data, type, row) {
                // Check the status value and render the appropriate button
                average = row.grades;

                if (!idenroll.includes(row.ID)) {
                    idenroll.push(row.ID);
                    $('#allID_assessor').val($('#allID_assessor').val()+row.ID+",");
                }
                if (average <= 0) {
                    $('#saveEnrolleeGrades_assessor').show();
                    return '<input style="width: 70px" type="number" class="label label-lg font-weight-bold label-inline" id="input-ass'+row.ID+'" value="'+average+'" />';
                } else {
                    $('#saveEnrolleeGrades_assessor').hide();
                    return '<input style="width: 70px;display:none" type="number" class="label label-lg font-weight-bold label-inline" id="input-ass'+row.ID+'" value="'+average+'" /><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-ass'+row.ID+'">'+average+'</span>';
                }
            }
        },{
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(data.status ==1){
                    status = "Deactivate"
                }
                average = row.grades;

                if (average > 0) {
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="javascript:void(0)" class="table-action enable-edit_assessor" data-id="${row.ID}"  title="Edit Grade" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div style="display:none" id="save-ass${row.ID}"  data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                            <a href="javascript:void(0)" class="table-action saveIndividualGrade_assessor" data-id="${row.ID}"  title="View Schedules" >
                                <i class="la la-save text-primary icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }else{
                    return `No Actions Available`;
                }
            }
        }
        // Add more columns as needed
    ];

    if ($.fn.dataTable.isDataTable('#enrolleegrades-assessor-table')) {
        $('#enrolleegrades-assessor-table').DataTable().destroy(); // destroy if table was already initialized
    }

    var enrolleegrades = $('#enrolleegrades-assessor-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/trainer/schedules/qualification/viewgrades_assessor/'+enrollID,
        columnDefs: enrolleegrade_colDefs,
        order: [[1, 'asc']],
        columns: enrolleegrade_cols,
        pageLength:20
    });

}

