"use strict";

// Initialize DataTables for Assessor functionality
jQuery(document).ready(function($) {
    console.log('Assessor.js loaded - jQuery version:', $.fn.jquery);
    console.log('DataTables loaded:', typeof $.fn.DataTable !== 'undefined');

    // Initialize students DataTable
    initStudentsTable();

    // Block problematic AJAX calls
    setupAjaxBlocking();
});

function initStudentsTable() {
    var table = $('#kt_datatable_assessor_students');
    if (table.length) {
        table.DataTable({
            responsive: true,
            searchDelay: 500,
            processing: true,
            serverSide: true,
            order: [[0, 'asc']],
            ajax: {
                url: window.location.origin + '/assessor/students/datatable',
                type: 'GET',
                error: function(xhr, error, thrown) {
                    console.error('DataTable error:', error, thrown);
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Error loading student data. Please try again.');
                    }
                }
            },
            columns: [
                { data: 'full_name', name: 'full_name' },
                { data: 'email', name: 'email' },
                { data: 'qualification', name: 'qualification' },
                { data: 'date_assessment', name: 'date_assessment' },
                { data: 'grade', name: 'grade' },
                { data: 'competency_status', name: 'competency_status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                processing: '<div class="spinner spinner-primary spinner-left mr-3">Loading...</div>',
                search: "Search:",
                searchPlaceholder: "Type here...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ records",
                infoEmpty: "Showing 0 to 0 of 0 records",
                emptyTable: "No students found"
            }
        });
    }
}

function setupAjaxBlocking() {
    if (typeof $.ajax !== 'undefined') {
        var originalAjax = $.ajax;
        $.ajax = function(settings) {
            var url = settings.url || '';

            // List of URLs to block
            var blockedUrls = [
                '/count-pending-requests',
                '/get-sem-sy-userlogged',
                '/student-info-tor',
                '/qualification-info-tor',
                '/display-subjects-enrolled',
                '/admin/trainer/schedules/qualification/viewgrades2'
            ];

            // Check if the URL should be blocked
            if (blockedUrls.some(function(blocked) { return url.includes(blocked); })) {
                console.log('Blocked AJAX call to:', url);
                return $.Deferred().reject().promise();
            }

            return originalAjax.apply(this, arguments);
        };
    }
}

// ===== ASSESSOR-SPECIFIC INITIALIZATION - MUST RUN FIRST =====
var AssessorModule = (function() {
    // Base URL helper function
    function baseUrlAction() {
        return window.location.origin;
    }

    // Wait for both document ready and DataTables to be available
    function initializeWhenReady() {
        if (typeof $.fn.DataTable === 'undefined') {
            console.log('⏳ Waiting for DataTables to load...');
            setTimeout(initializeWhenReady, 100);
            return;
        }

        $(document).ready(function() {
            var userRole = $('#auth-user-role').val();

            if (userRole === 'assessor') {
                console.log('🛡️ Assessor-specific functionality enabled');

                // Block old custom.js calls while providing new functionality
                blockOldCalls();

                // Initialize assessor-specific dashboard functions
                initializeAssessorDashboard();

                // Initialize recent assessments table if it exists
                if ($('#recent_assessments_table').length) {
                    console.log('📊 Initializing recent assessments table...');
                    initializeRecentAssessmentsTable();
                }
            }
        });
    }

    function blockOldCalls() {
        // Override jQuery.ajax to block problematic old calls
        if (!window.originalAjaxForAssessor) {
            window.originalAjaxForAssessor = $.ajax;

            $.ajax = function(settings) {
                var options = typeof settings === 'string' ? arguments[1] || {} : settings || {};
                var url = typeof settings === 'string' ? settings : options.url || '';

                var blockedUrls = [
                    '/count-pending-requests',
                    '/display-subjects-enrolled',
                    '/get-sem-sy-userlogged',
                    '/student-info-tor',
                    '/qualification-info-tor',
                    '/admin/trainer/schedules/qualification/viewgrades2',
                    '/admin/set-sem-sy'
                ];

                var shouldBlock = blockedUrls.some(function(blockedUrl) {
                    // Don't block assessor-specific routes
                    if (url.includes('/assessor/')) {
                        return false;
                    }
                    return url.includes(blockedUrl);
                });

                if (shouldBlock) {
                    console.log('🚫 Blocked old call for assessor:', url);

                    // Special handling for set-sem-sy - call assessor function directly
                    if (url.includes('/admin/set-sem-sy')) {
                        window.selectSemSyAssessor();
                        var deferred = $.Deferred();
                        deferred.resolve([]);
                        return deferred.promise();
                    }

                    var deferred = $.Deferred();
                    setTimeout(function() {
                        if (options.success) {
                            options.success([]);
                        }
                        deferred.resolve([]);
                    }, 10);
                    return deferred.promise();
                }

                return window.originalAjaxForAssessor.apply(this, arguments);
            };
        }
    }

    function initializeAssessorDashboard() {
        // Count pending assessments (assessor-specific)
        $.ajax({
            type: 'post',
            url: baseUrlAction() + '/assessor/count-pending-assessments',
            success: function(data) {
                if (data > 0) {
                    $("#counterRequestPending").html(data).show();
                } else {
                    $("#counterRequestPending").hide();
                }
            },
            error: function(err) {
                console.log('Assessor pending count error:', err);
                $("#counterRequestPending").hide();
            }
        });

        // Get semester and school year for assessor
        $.ajax({
            type: 'post',
            url: baseUrlAction() + '/assessor/get-sem-sy-userlogged',
            success: function(data) {
                console.log('📊 Assessor Sem/SY Data:', data);
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        console.log('Setting sem/sy:', value.w_semester + " of " + value.w_sy);
                        $("#w_sem_sy").html(value.w_semester + " of " + value.w_sy).css('color', 'green');
                    });
                } else {
                    console.log('❌ No semester/SY data found for assessor');
                    $("#w_sem_sy").html("No semester and SY selected").css('color', 'red');
                }
            },
            error: function(err) {
                console.log('Assessor sem/sy error:', err);
                $("#w_sem_sy").html("Assessment Mode").css('color', 'blue');
            }
        });
    }

    function initializeRecentAssessmentsTable() {
        try {
            var table = $('#recent_assessments_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: baseUrlAction() + '/assessor/recent-assessments',
                    type: 'GET',
                    error: function(xhr, error, thrown) {
                        console.error('❌ Error loading recent assessments:', error);
                        $('#recent_assessments_table tbody').html('<tr><td colspan="5" class="text-center text-danger">Error loading data. Please try again.</td></tr>');
                    }
                },
                columns: [
                    { data: 'student_name', name: 'student_name' },
                    { data: 'qualification', name: 'qualification' },
                    { data: 'status', name: 'status' },
                    { data: 'date', name: 'date' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false }
                ],
                order: [[3, 'desc']],
                pageLength: 5,
                lengthMenu: [5, 10, 25],
                language: {
                    lengthMenu: "Show _MENU_",
                    search: "Search:",
                    searchPlaceholder: "Type here...",
                    processing: '<div class="spinner spinner-primary spinner-left mr-3">Loading...</div>',
                    emptyTable: "No recent assessments found"
                },
                drawCallback: function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();
                }
            });

            console.log('✅ Recent assessments table initialized');
            return table;
        } catch (error) {
            console.error('❌ Error initializing table:', error);
            return null;
        }
    }

    // Start initialization process
    initializeWhenReady();

    // Public API
    return {
        initializeRecentAssessmentsTable: initializeRecentAssessmentsTable,
        baseUrlAction: baseUrlAction
    };
})();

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
    { width: '30px', targets: [0] },
    { width: '30px', targets: [1] },
    { width: '10px', targets: [2] },
    { width: '20px', targets: [3] },
    { width: '35px', targets: [4] },
    { width: '35px', targets: [5] }
];
var assessorQualSchedEnrollee_cols = [
    { data: 'student_name', name: 'student_name', title: 'Student Name' },
    { data: 'qual_description', name: 'qual_description', title: 'Qualification' },
    { data: 'date_assessment', name: 'date_assessment', title: 'Assessment Date' },
    { data: 'average_ass', name: 'average_ass', title: 'Average' },
    {
        data: 'qe_status',
        name: 'qe_status',
        title: 'STATUS',
        render: function(data, type, row) {
            if (type === 'display' || type === 'filter') {
                var id = row.qe_status;
                if (id == 1) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning" id="active-'+id+'" >Pending</span></a>';
                } else if (id == 2) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="inactive-'+id+'">Completed</span><a/>';
                }
            }
            return data;
        }
    },
    {
        data: null,
        title: 'ACTIONS',
        orderable: false,
        render: function(data, type, row) {
            return '<div class="text-center">' +
                '<button type="button" class="btn btn-sm btn-clean btn-icon view_add_grade_assessor" data-id="' + row.id + '">' +
                '<i class="la la-edit"></i>' +
                '</button>' +
                '</div>';
        }
    }
];

// Global variable to track DataTable instance
var table_assessorQualSchedEnrollee;

// Function to initialize the DataTable
function initializeAssessorTable() {
    if (!table_assessorQualSchedEnrollee && $('#qualificationsscheduleEnrollee-table').length) {
        var url = window.location.href;
        var parts = url.split('/');
        var scheduleId = parts.pop();

        table_assessorQualSchedEnrollee = $('#qualificationsscheduleEnrollee-table').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
            ajax: baseUrlAction() + '/assessor/datatable-qualificationscheduleenrollee-list/' + scheduleId,
            columnDefs: [
                { width: '5px', targets: [0] },
                { width: '30px', targets: [1] },
                { width: '30px', targets: [2] },
                { width: '30px', targets: [3] },
                { width: '30px', targets: [4] },
                { width: '30px', targets: [5] },
                { width: '30px', targets: [6] }
            ],
    order: [[1, 'asc']],
            columns: [
                {
                    data: null,
                    title: '#',
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'lname', name: 'lname', title: 'Last Name' },
                { data: 'fname', name: 'fname', title: 'First Name' },
                { data: 'mname', name: 'mname', title: 'Middle Name' },
                { data: 'scholarship', name: 'scholarship', title: 'Scholarship' },
                {
                    data: 'average_ass',
                    name: 'average_ass',
                    title: 'Grade (Assessor)',
                    render: function(data, type, row) {
                        var avg = parseFloat(row.average_ass).toFixed(2);
                        if (isNaN(avg)) {
                            avg = "0.00";
                        }
                        if (avg > 0) {
                            if (row.resultss == 1) {
                                return '<a title="View grades from Assessor" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning view_add_grade_assessor" data-id="' + row.enroll_assessor_id + '">' + avg + '</span></a>';
                            } else {
                                return '<a title="View grades from Assessor" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success view_add_grade_assessor" data-id="' + row.enroll_assessor_id + '">' + avg + '</span></a>';
                            }
                        } else {
                            return '<a title="No grades from Assessor Yet!" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger view_add_grade_assessor" data-id="' + row.enroll_assessor_id + '">' + avg + '</span></a>';
                        }
                    }
                },
                { data: 'remarks', name: 'remarks', title: 'Remarks' }
            ]
        });

        // Add click handler for grade view
$('#qualificationsscheduleEnrollee-table').on('click', '.view_add_grade_assessor', function() {
            var enrollID = $(this).data('id');
    $('#enrollIDtext_assessor').val(enrollID);
    view_grades_assessor(enrollID);
    setTimeout(function(){
        $('#inputViewCompGradesAssessor').modal('show');
            }, 100);
        });
    }
}

// Initialize when document is ready
$(document).ready(function() {
    initializeAssessorTable();
});

function view_grades_assessor(enrollID){
    $.ajax({
        type: 'get',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction() + '/assessor/view-grades',
        data: { id: enrollID },
        success: function(data) {
            var tbody = $("#addAssessorGradeTablebody");
            tbody.empty(); // Clear the table

            data.forEach(function(item, index) {
                var tr = $("<tr>");

                // Add row number
                tr.append('<td class="text-center" style="width: 5%">' + (index + 1) + '</td>');

                // Add category
                tr.append('<td style="width: 20%">' + item.comp_category + '</td>');

                // Add description
                tr.append('<td style="width: 40%">' + item.comp_desc + '</td>');

                // Add grade with color-coded label
                var gradeLabel = '';
                var grade = parseFloat(item.grades);
                if (!isNaN(grade)) {
                    if (grade >= 1 && grade <= 3) {
                        gradeLabel = '<span class="label label-lg font-weight-bold label-inline label-light-success">' + grade + '</span>';
                    } else {
                        gradeLabel = '<span class="label label-lg font-weight-bold label-inline label-light-danger">' + grade + '</span>';
                    }
                }
                tr.append('<td class="text-center" style="width: 15%">' + gradeLabel + '</td>');

                // Add actions column
                tr.append('<td class="text-center" style="width: 20%">' +
                    '<button type="button" class="btn btn-sm btn-clean btn-icon edit-grade" data-id="' + item.ID + '">' +
                    '<i class="la la-edit"></i>' +
                    '</button>' +
                    '</td>');

                tbody.append(tr);
            });

            // Initialize DataTable
            if (!$.fn.DataTable.isDataTable('#kt_datatable_grades table')) {
                $('#kt_datatable_grades table').DataTable({
                    responsive: true,
                    dom: "<'row'<'col-sm-12'tr>>" +
                         "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    lengthChange: false,
                    pageLength: 10,
                    order: [[0, 'asc']],
                    columnDefs: [
                        {
                            targets: [0],
                            width: '5%',
                            className: 'text-center'
                        },
                        {
                            targets: [1],
                            width: '20%'
                        },
                        {
                            targets: [2],
                            width: '40%'
                        },
                        {
                            targets: [3],
                            width: '15%',
                            className: 'text-center'
                        },
                        {
                            targets: [4],
                            width: '20%',
                            className: 'text-center',
                            orderable: false
                        }
                    ]
                });
            } else {
                $('#kt_datatable_grades table').DataTable().draw();
            }

            // Handle show entries change
            $('#kt_datatable_grades_length').on('change', function() {
                var length = parseInt($(this).val());
                $('#kt_datatable_grades table').DataTable().page.len(length).draw();
            });

            // Handle search
            $('#kt_datatable_grades_search').on('keyup', function() {
                $('#kt_datatable_grades table').DataTable().search(this.value).draw();
            });

            // Update info text
            var table = $('#kt_datatable_grades table').DataTable();
            $('#kt_datatable_grades_info').text(
                (table.page.info().start + 1) + '-' +
                table.page.info().end + ' of ' +
                table.page.info().recordsTotal
            );

            setTimeout(function(){
                $('#inputViewCompGradesAssessor').modal('show');
            }, 100);
        },
        error: function(err) {
            console.error("Error fetching grades:", err);
            toastr.error("Failed to load grades. Please try again.");
        }
    });
}

// Add event handler for grade editing
$(document).on('click', '.edit-grade', function() {
    var gradeId = $(this).data('id');
    var currentGrade = $(this).closest('tr').find('td:eq(3)').text().trim();

    // Create input field
    var input = $('<input>', {
        type: 'number',
        class: 'form-control',
        value: currentGrade,
        min: '0',
        max: '5',
        step: '0.1'
    });

    var td = $(this).closest('tr').find('td:eq(3)');
    td.html(input);
    input.focus();

    // Save on enter or blur
    input.on('keypress blur', function(e) {
        if (e.type === 'blur' || e.which === 13) {
            var newGrade = $(this).val();
            saveGrade(gradeId, newGrade, td);
        }
    });
});

function saveGrade(gradeId, newGrade, td) {
    $.ajax({
        type: 'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction() + '/assessor/save-individual-grade',
        data: {
            id: gradeId,
            grade: newGrade
        },
        success: function(response) {
            if (response.status === 'success') {
                var gradeLabel = '';
                var grade = parseFloat(newGrade);
                if (grade >= 1 && grade <= 3) {
                    gradeLabel = '<span class="label label-lg font-weight-bold label-inline label-light-success">' + grade + '</span>';
                } else {
                    gradeLabel = '<span class="label label-lg font-weight-bold label-inline label-light-danger">' + grade + '</span>';
                }
                td.html(gradeLabel);
                toastr.success('Grade updated successfully');
            } else {
                toastr.error('Failed to update grade');
            }
        },
        error: function() {
            toastr.error('Failed to update grade');
        }
    });
}

// Override urlid for assessors to prevent errors
if (typeof window.urlid === 'undefined') {
    window.urlid = 'dashboard';
}

//datatable for assessor qualification=========================================================
var assessorQual_colDefs = [
    { width: '30px', targets: [0] },
    { width: '30px', targets: [1] },
    { width: '10px', targets: [2] },
    { width: '20px', targets: [3] },
    { width: '35px', targets: [4] },
    { width: '35px', targets: [5] }
];
var assessorQual_cols = [
    { data: 'qual_code', name: 'qual_code', title: 'Code' },
    { data: 'qual_description', name: 'qual_description', title: 'Description' },
    { data: 'accreditation_number', name: 'accreditation_number', title: 'Accreditation #' },
    { data: 'date_accreditation', name: 'date_accreditation', title: 'Date Accreditation' },
    { data: 'date_expiry', name: 'date_expiry', title: 'Expiry' },
    {
        data: 'aq_status',
        name: 'aq_status',
        title: 'STATUS',
        render: function(data, type, row) {
            if (type === 'display' || type === 'filter') {
                var id = row.aq_status;
                if (id == 1) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                } else if (id == 0) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span><a/>';
                }
            }
            return data;
        }
    }
    // Add more columns as needed
];

// Get the URL and extract the value after the last slash
var url = window.location.href;
var parts = url.split('/');
var id = parts.pop(); // This will give you the "1" in your example URL
let assessor_role = $('#auth-user-role').val();
let qassessorUrl = baseUrlAction()+'/assessorqualification/'+id;
if(assessor_role  == 'assessor') {
    id= $('#auth-user-id').val();
    qassessorUrl = baseUrlAction()+'/assessor/assessorqualification/'+id
}

var table_assessorQualifications = $('#assessor-qualifications-table').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    ajax: qassessorUrl,
    columnDefs: assessorQual_colDefs,
    order: [[1, 'asc']],
    columns: assessorQual_cols
});

//datatable for assessor NTTC=========================================================
var assessornttcQual_colDefs = [
    { width: '30px', targets: [0] },
    { width: '30px', targets: [1] },
    { width: '10px', targets: [2] },
    { width: '20px', targets: [3] },
    { width: '35px', targets: [4] },
    { width: '35px', targets: [5] }
];
var assessornttcQual_cols = [
    { data: 'qual_description', name: 'qual_description', title: 'Description' },
    { data: 'level', name: 'level', title: 'Level' },
    { data: 'certificate_no', name: 'certificate_no', title: 'Certificate #' },
    { data: 'issued_on', name: 'issued_on', title: 'Issued' },
    { data: 'valid_until', name: 'valid_until', title: 'Until' },
    {
        data: 'ta_status',
        name: 'ta_status',
        title: 'STATUS',
        render: function(data, type, row) {
            if (type === 'display' || type === 'filter') {
                // Check the status value and render the appropriate button
                var id = row.ta_status;
                if (id == 1) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                } else if (id == 0) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span><a/>';
                }
            }
            return data;
        }
    }
    // Add more columns as needed
];

// Get the URL and extract the value after the last slash
var url = window.location.href;
var parts = url.split('/');
var id = parts.pop(); // This will give you the "1" in your example URL
var user = parts.pop();

let nttcuser_role = $('#auth-user-role').val();
let assessorNttcUrl = baseUrlAction()+'/assessornttc/'+id;
if(nttcuser_role == 'assessor') {
    id = $('#auth-user-id').val();
    assessorNttcUrl = baseUrlAction()+'/assessor/assessornttc/'+id
}

var table_assessorNttc = $('#assessor-nttc-table').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    ajax: assessorNttcUrl,
    columnDefs: assessornttcQual_colDefs,
    order: [[3, 'desc']],
    columns: assessornttcQual_cols
});

//datatable for assessor TMC=========================================================
var assessortmcQual_colDefs = [
    { width: '30px', targets: [0] },
    { width: '30px', targets: [1] },
    { width: '10px', targets: [2] },
    { width: '20px', targets: [3] },
    { width: '35px', targets: [4] }
];
var assessortmcQual_cols = [
    {
        data: 'level',
        name: 'level',
        title: 'Level',
        render: function(data, type, row) {
            return "TMC "+row.level;
        }
    },
    { data: 'certificate_no', name: 'certificate_no', title: 'Certificate #' },
    { data: 'issued_on', name: 'issued_on', title: 'Issued' },
    { data: 'valid_until', name: 'valid_until', title: 'Until' },
    {
        data: 'ta_status',
        name: 'ta_status',
        title: 'STATUS',
        render: function(data, type, row) {
            if (type === 'display' || type === 'filter') {
                // Check the status value and render the appropriate button
                var id = row.ta_status;
                if (id == 1) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                } else if (id == 0) {
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span><a/>';
                }
            }
            return data;
        }
    }
    // Add more columns as needed
];

// Get the URL and extract the value after the last slash
var url = window.location.href;
var parts = url.split('/');
var id = parts.pop(); // This will give you the "1" in your example URL
var user = parts.pop();
let tmcuser_role = $('#auth-user-role').val();
let assessorTmcUrl = baseUrlAction()+'/assessortmc/'+id;
if(tmcuser_role == 'assessor') {
    id = $('#auth-user-id').val();
    assessorTmcUrl = baseUrlAction()+'/assessor/assessortmc/'+id
}

var table_assessorTmc = $('#assessor-tmc-table').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    ajax: assessorTmcUrl,
    columnDefs: assessortmcQual_colDefs,
    order: [[2, 'desc']],
    columns: assessortmcQual_cols
});

// Assessor Profile Form Handler with Photo Upload
function initProfileForm() {
    if ($('#assessor_profile_form').length) {
        // Initialize profile picture widget if available
        if (typeof KTImageInput !== 'undefined' && $('#assessor_profile_avatar').length) {
            var avatar = new KTImageInput('assessor_profile_avatar');
        }

        $('#assessor_profile_form').on('submit', function(e) {
            e.preventDefault();

            var submitBtn = $('#assessor_profile_submit');
            var originalText = submitBtn.html();

            // Show loading state
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...').prop('disabled', true);

            // Create FormData object
            var formData = new FormData(this);

            // Add profile photo if changed
            if (avatar && avatar.input.files[0]) {
                formData.append('profile_photo', avatar.input.files[0]);
            }

            $.ajax({
                url: '/assessor/profile/update',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        // Optionally reload the page to show updated data
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error('An error occurred while updating profile');
                    }
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON;
                    if (errors && errors.errors) {
                        $.each(errors.errors, function(key, value) {
                            toastr.error(value[0]);
                        });
                    } else if (errors && errors.message) {
                        toastr.error(errors.message);
                    } else {
                        toastr.error('An error occurred while updating profile');
                    }
                },
                complete: function() {
                    // Restore button state
                    submitBtn.html(originalText).prop('disabled', false);
                }
            });
        });
    }
}

// Initialize all assessor functions when document is ready
$(document).ready(function() {
    // Initialize forms
    initProfileForm();
});

// Profile form initialization
$(document).ready(function() {
    // Initialize profile avatar widget
    var avatar = new KTImageInput('assessor_profile_avatar');

    // Handle profile form submission
    $('#assessor_profile_form').on('submit', function(e) {
        e.preventDefault();

        // Show loading state
        $('#assessor_profile_submit').html('<i class="fas fa-spinner fa-spin"></i> Updating...');

        // Create FormData object
        var formData = new FormData(this);

        // Get profile photo if changed
        var photoInput = $(this).find('input[name="profile_photo"]')[0];
        if (photoInput.files.length > 0) {
            formData.append('photo', photoInput.files[0]);
        }

        // Send AJAX request
        $.ajax({
            url: window.assessorProfileData.updateUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Show success message
                toastr.success('Profile updated successfully');

                // Reset button state
                $('#assessor_profile_submit').html('<i class="fas fa-save"></i> Update Profile');

                // Reload page after a short delay
                setTimeout(function() {
                    window.location.reload();
                }, 1000);
            },
            error: function(xhr) {
                // Show error message
                toastr.error('Error updating profile');

                // Reset button state
                $('#assessor_profile_submit').html('<i class="fas fa-save"></i> Update Profile');
            }
        });
    });

    // Handle password form submission
    $('#assessor_password_form').on('submit', function(e) {
        e.preventDefault();

        // Show loading state
        $('#assessor_password_submit').html('<i class="fas fa-spinner fa-spin"></i> Updating...');

        // Get form data
        var formData = $(this).serialize();

        // Send AJAX request
        $.ajax({
            url: '/assessor/password/update',
            type: 'PUT',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': window.assessorProfileData.csrfToken
            },
            success: function(response) {
                // Show success message
                toastr.success('Password updated successfully');

                // Reset form
                $('#assessor_password_form')[0].reset();

                // Reset button state
                $('#assessor_password_submit').html('<i class="fas fa-key"></i> Update Password');
            },
            error: function(xhr) {
                // Show error message
                var errors = xhr.responseJSON.errors;
                if (errors) {
                    Object.keys(errors).forEach(function(key) {
                        toastr.error(errors[key][0]);
                    });
                } else {
                    toastr.error('Error updating password');
                }

                // Reset button state
                $('#assessor_password_submit').html('<i class="fas fa-key"></i> Update Password');
            }
        });
    });
});

// Initialize Assessor Students DataTable
function initAssessorStudentsDataTable() {
    var table = $('#kt_datatable_assessor_students');
    if (table.length) {
        table.DataTable({
            responsive: true,
            searchDelay: 500,
            processing: true,
            serverSide: true,
            order: [[0, 'asc']],
            ajax: {
                url: baseUrlAction() + '/assessor/students/datatable',
                type: 'GET',
            },
            columns: [
                { data: 'full_name', name: 'full_name' },
                { data: 'email', name: 'email' },
                { data: 'qualification', name: 'qualification' },
                { data: 'date_assessment', name: 'date_assessment' },
                { data: 'grade', name: 'grade' },
                { data: 'competency_status', name: 'competency_status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }
}

// Add to document ready
$(document).ready(function() {
    var userRole = $('#auth-user-role').val();
    if (userRole === 'assessor') {
        // Initialize the students DataTable
        initAssessorStudentsDataTable();
    }
});


        ajax: baseUrlAction() + '/assessor/recent-assessments',
        columns: [
            { data: 'student_name', name: 'student_name' },
            { data: 'qualification', name: 'qualification' },
            { data: 'status', name: 'status' },
            { data: 'date', name: 'date' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[3, 'desc']],
        pageLength: 5,
        lengthMenu: [5, 10, 25],
        language: {
            lengthMenu: "Show _MENU_",
            search: "Search:",
            searchPlaceholder: "Type here...",
            processing: '<div class="spinner spinner-primary spinner-left mr-3">Loading...</div>'
        },
        drawCallback: function(settings) {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
}


    if (!$('#recent_assessments_table').length) {
        return;
    }

    $('#recent_assessments_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: baseUrlAction() + '/assessor/recent-assessments',
        columns: [
            { data: 'student_name', name: 'student_name' },
            { data: 'qualification', name: 'qualification' },
            { data: 'status', name: 'status' },
            { data: 'date', name: 'date' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[3, 'desc']],
        pageLength: 5,
        lengthMenu: [5, 10, 25],
        language: {
            lengthMenu: "Show _MENU_",
            search: "Search:",
            searchPlaceholder: "Type here...",
            processing: '<div class="spinner spinner-primary spinner-left mr-3">Loading...</div>'
        },
        drawCallback: function(settings) {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
}



    });
}


