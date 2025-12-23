"use strict";

// Assessment Office - Trainer Qualification Schedule Enrollees DataTable
jQuery(document).ready(function($) {
    // Configure toastr
    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-full-width",
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    // Get trainer qualification ID from URL
    var url = window.location.href;
    var parts = url.split('/');
    var trainerQualId = parts.pop();

    // Enrollee Column Definitions
    var trainerQualSchedEnrollee_colDefs = [
        { width: '5px', targets: [0] },
        { width: '30px', targets: [1] },
        { width: '30px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '30px', targets: [4] },
        { width: '30px', targets: [5] },
        { width: '30px', targets: [6] },
        { width: '30px', targets: [7] },
        { width: '30px', targets: [8] },
        { width: '30px', targets: [9] }
    ];

    // Enrollee Columns
    var trainerQualSchedEnrollee_cols = [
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
        { 
            data: 'remarks', 
            name: 'remarks', 
            title: 'Remarks (Assessor)',
            render: function(data, type, row) {
                if (!data || data === '') {
                    return ''; // Leave empty if no remarks
                }
                if (data === 'Competent') {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-success">Competent</span>';
                } else if (data === 'Not Yet Competent') {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Not Yet Competent</span>';
                } else if (data === 'Absent') {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-warning">Absent</span>';
                }
                return data;
            }
        },
        {
            data: 'assessor_name',
            name: 'assessor_name',
            title: 'Assessor',
            render: function(data, type, row) {
                if(row.assessor_name != null){
                    return row.assessor_name;
                }else{
                    return 'No Assessor';
                }
            }
        },
        {
            data: 'qe_status',
            name: 'qe_status',
            title: 'STATUS',
            render: function(data, type, row) {
                var idstat = row.qe_status;
                if (type === 'display' || type === 'filter') {
                    var id = row.id;
                    if (idstat == 1) {
                        return '<span class="label label-lg font-weight-bold label-inline label-light-success">Active</span>';
                    } else if (idstat == 0) {
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Inactive</span>';
                    }
                }
                return data;
            }
        },
        {
            data: 'average',
            name: 'average',
            title: 'Grade (Trainer)',
            visible: false,
            render: function(data, type, row) {
                var avg = parseFloat(row.average || 0).toFixed(2);
                if(avg > 0){
                    if(row.resultss == 1){
                        return '<span class="label label-lg font-weight-bold label-inline label-light-warning">' + avg + '</span>';
                    }else{
                        return '<span class="label label-lg font-weight-bold label-inline label-light-success">' + avg + '</span>';
                    }
                }else{
                    return '<span class="label label-lg font-weight-bold label-inline label-light-danger">No Grade</span>';
                }
            }
        },
        {
            data: 'remarks_trainor',
            name: 'remarks_trainor',
            title: 'Remarks (Trainer)',
            render: function(data, type, row) {
                if (!data || data === '') {
                    return ''; // Leave empty if no remarks
                }
                if (data === 'Competent') {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-success">Competent</span>';
                } else if (data === 'Not Yet Competent') {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Not Yet Competent</span>';
                } else if (data === 'Absent') {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-warning">Absent</span>';
                }
                return data;
            }
        },
        {
            data: null,
            title: 'ACTIONS',
            sortable: false,
            render: function(data, type, row) {
                // Check if training is finished (tq_status = 0 means finished/completed)
                // Only show actions if training is finished
                if(row.tq_status != 0){
                    return '<span class="text-muted">Training Ongoing</span>';
                }

                var avg = parseFloat(row.average || 0).toFixed(2);
                var actions = '';

                // If training is finished, allow assigning assessor even without grades
                if(row.assessor_name == null){
                    // No assessor assigned - show assign assessor button
                    actions = `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="Assign Assessor" data-placement="left">
                                <a href="javascript:void(0)" class="addQualificationEnrolleeAssessorModal table-action"
                                data-id="${row.enrollID}"
                                style="border:none" title="Assign Assessor">
                                    <i class="far fa-plus-square text-success icon-lg"></i>
                                </a>
                            </div>
                        </div>
                    `;
                }else{
                    // Assessor already assigned - show view/edit grades button if grades exist
                    if(avg > 0){
                        actions = `
                            <div id="table-action" class="d-flex align-items-center">
                                <div data-toggle="tooltip" title="View/Edit Assessor Grades" data-placement="left" class="mr-2">
                                    <a href="javascript:void(0)" class="view_add_grade_assessor table-action"
                                    data-id="${row.enroll_assessor_id}"
                                    style="border:none" title="View/Edit Assessor Grades">
                                        <i class="fas fa-edit text-primary icon-lg"></i>
                                    </a>
                                </div>
                            </div>
                        `;
                    }else{
                        actions = '<span class="text-muted">Assessor Assigned - No Grades Yet</span>';
                    }
                }
                return actions;
            }
        }
    ];

    // Initialize Assessment Office Enrollees DataTable
    var table_assessment_office_enrollees;
    if ($('#assessment-office-enrollees-table').length) {
        table_assessment_office_enrollees = $('#assessment-office-enrollees-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: '/assessment-office/trainer/schedules/qualification/' + trainerQualId + '/datatable',
            columnDefs: trainerQualSchedEnrollee_colDefs,
            order: [], // Use server-side ordering (ID DESC)
            columns: trainerQualSchedEnrollee_cols,
            language: {
                processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw text-primary"></i><span class="sr-only">Loading...</span>'
            }
        });
    }

    // Unbind global handlers from custom.js to prevent conflicts
    $("#assignQualScheduleEnrolleeAssessor").off('click');
    $("#addQualScheduleEnrolleeAssessorForm").off('submit');

    // Show add qualification enrollee assessor modal
    $('#assessment-office-enrollees-table').on('click', '.addQualificationEnrolleeAssessorModal', function() {
        $('#equalidAs_').val($(this)[0].getAttribute('data-id'));

        var newOptions = [];
        $('.selectpicker').html("");
        var selectElement = $('.selectpicker');
        $.ajax({
           type:'get',
           url: '/assessment-office/list-assessor',
           data:{},
           success:function(data){
               if(jQuery.isEmptyObject(data)){
                   selectElement.append($('<option>',{ value: '', text: 'No assessors available' }));
               }else{
                   $.each(data, function(key,value){
                       var name = value.lname + ", " + value.fname;
                       if(value.mname != null) {
                           name += " " + value.mname
                       }
                       selectElement.append($('<option>', { value: value.id, text: name }));
                   });
               }
               selectElement.selectpicker('refresh');
           }, error:function(err){
               console.log(err);
           }
       });

        setTimeout(function(){
            $('#addQualSchedEnrolleeAssessorModal').modal('show');
        }, 200)
    });

    // Assign assessor button click
    $("#assignQualScheduleEnrolleeAssessor").click(function(){
        $("#addQualScheduleEnrolleeAssessorForm").submit();
    });

    $("#addQualScheduleEnrolleeAssessorForm").submit(function (e) {
        e.preventDefault();
        toastr.clear();
        $('#assignQualScheduleEnrolleeAssessor').html("Processing...");
        var form = $(this)[0];

        if (form.checkValidity()) {
            assignQualScheduleEnrolleeAssessor();
        } else {
            form.reportValidity();
            $("#assignQualScheduleEnrolleeAssessor").html("Assign").fadeIn("slow");
            setTimeout(function () {
              $("#addQualScheduleEnrolleeAssessorForm input").removeClass('invalid-input');
            }, 2000);
        }
    });

    function assignQualScheduleEnrolleeAssessor(){
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
        var row = "";

        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: '/assessment-office/assign-assessor',
            data:{
                assessor_id: $('#listOfAssessor').val(),
                qual_enrollee_id: $('#equalidAs_').val(),
                qual_enrollee_status: 1
            },
            success:function(res){
                $("#assignQualScheduleEnrolleeAssessor").html("Assign").fadeIn("slow");
                if(res.status == "success"){
                    $("#addQualScheduleEnrolleeAssessorForm input[type='text']").val("");
                    $('#assessment-office-enrollees-table').DataTable().ajax.reload();
                    toastr.success(res.message);
                    setTimeout(function(){
                        $('.modal-header .close').trigger('click');
                    }, 500)
                }
            },
            error:function(err){
                console.log(err);
                var errorMsg = "";
                if(err.responseJSON && err.responseJSON.errors) {
                    var error = err.responseJSON.errors;
                    var error_array = Object.keys(error).map((key) => [key, error[key]]);
                    for(var a=0; a<error_array.length; a++){
                        errorMsg += '<li>' + error_array[a][1] + '</li>';
                    }
                }else if(err.responseJSON && err.responseJSON.message){
                    errorMsg += '<li>' + err.responseJSON.message + '</li>';
                }else{
                    errorMsg += '<li>An error occurred while assigning assessor.</li>';
                }
                toastr.error(errorMsg);
                $("#assignQualScheduleEnrolleeAssessor").html("Assign").fadeIn("slow");
            }
        });
    }

    // Add click handler for viewing/editing assessor grades
    $('#assessment-office-enrollees-table').on('click', '.view_add_grade_assessor', function() {
        var enrollAssessorId = $(this).data('id');
        var row = table_assessment_office_enrollees.row($(this).closest('tr')).data();
        
        if (enrollAssessorId && row) {
            // Set the enrollee assessor ID
            $('#enrollIDtext_assessor').val(enrollAssessorId);
            
            // Get student name from row data
            var studentName = '';
            if (row.lname || row.fname) {
                var nameParts = [];
                if (row.lname) nameParts.push(row.lname);
                if (row.fname) nameParts.push(row.fname);
                if (row.mname) nameParts.push(row.mname);
                studentName = nameParts.join(', ');
            } else {
                studentName = 'Student';
            }
            
            // Update modal title with student name
            $('#modal-student-name').text(studentName);
            
            // Load assessor grades
            view_grades_assessor_assessment_office(enrollAssessorId);
            $('#inputViewCompGradesAssessor').modal('show');
        }
    });

    // Function to view assessor grades (assessment office version)
    function view_grades_assessor_assessment_office(enrollID) {
        var average;
        var idenroll = [];
        $('#allID_assessor').val("");

        var enrolleegrade_colDefs = [
            { width: '10px', targets: [0] },
            { width: '50px', targets: [1] },
            { width: '50px', targets: [2] },
            { width: '30px', targets: [3], orderable: false },
            { width: '20px', targets: [4], orderable: false },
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
                data: 'remarks',
                name: 'remarks',
                title: 'Grade',
                width: '40px',
                orderable: false,
                render: function(data, type, row) {
                    // Only render HTML for display, not for filtering/sorting
                    if (type === 'display' || type === 'type') {
                        average = row.remarks;

                        if (!idenroll.includes(row.ID)) {
                            idenroll.push(row.ID);
                            $('#allID_assessor').val($('#allID_assessor').val() + row.ID + ",");
                        }

                        if(average == "No Grade" || !average){
                            return `
                            <select style="width: 180px" class="form-control" id="input-ass${row.ID}">
                                <option value="No Grade" ${(average == "No Grade" || !average) ? 'selected' : ''}>No Grade</option>
                                <option value="Competent">Competent</option>
                                <option value="Not Yet Competent">Not Yet Competent</option>
                                <option value="Absent">Absent</option>
                            </select>`;
                        }else{
                            return `
                            <span id="gradeDisplay${row.ID}">${row.remarks}</span>
                            <select style="width: 180px; display:none" class="form-control" id="input-ass${row.ID}">
                                <option value="${row.remarks}" selected>${row.remarks}</option>
                                <option value="No Grade">No Grade</option>
                                <option value="Competent">Competent</option>
                                <option value="Not Yet Competent">Not Yet Competent</option>
                                <option value="Absent">Absent</option>
                            </select>`;
                        }
                    }
                    return data;
                }
            },
            {
                data: null,
                title: 'ACTIONS',
                sortable: false,
                render: function(data, type, row) {
                    average = row.remarks;
                    if(average != "No Grade"){
                        return `
                            <div id="table-action">
                                <div data-toggle="tooltip" title="Edit Grade" data-placement="left">
                                    <a href="javascript:void(0)" class="table-action enable-edit_assessor" data-id="${row.ID}" title="Edit Grade">
                                        <i class="la la-edit text-warning icon-lg"></i>
                                    </a>
                                </div>
                                <div style="display:none" id="save-ass${row.ID}" data-toggle="tooltip" title="Save" data-placement="left">
                                    <a href="javascript:void(0)" class="table-action saveIndividualGrade_assessor" data-id="${row.ID}" title="Save">
                                        <i class="la la-save text-primary icon-lg"></i>
                                    </a>
                                </div>
                            </div>`;
                    }else{
                        return `No Actions Available`;
                    }
                }
            }
        ];

        if ($.fn.dataTable.isDataTable('#enrolleegrades-assessor-table')) {
            $('#enrolleegrades-assessor-table').DataTable().destroy();
        }

        var enrolleegrades = $('#enrolleegrades-assessor-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: '/assessment-office/trainer/schedules/qualification/viewgrades_assessor/' + enrollID,
            columnDefs: enrolleegrade_colDefs,
            order: [[1, 'asc']],
            columns: enrolleegrade_cols,
            pageLength: 20,
            escape: false, // Allow HTML in cells
            error: function(xhr, error, thrown) {
                console.error('DataTables error:', error, thrown);
                toastr.error('Failed to load assessor grades. Please try again.');
            }
        });

        // Unbind any existing handlers from custom.js to prevent conflicts
        $('#enrolleegrades-assessor-table').off('click', '.saveIndividualGrade_assessor');
        $('#enrolleegrades-assessor-table').off('click', '.enable-edit_assessor');

        // Enable edit functionality
        $('#enrolleegrades-assessor-table').on('click', '.enable-edit_assessor', function(e) {
            e.stopPropagation();
            e.stopImmediatePropagation();
            var id = $(this).data('id');
            $('#gradeDisplay' + id).hide();
            $('#input-ass' + id).show();
            $('#save-ass' + id).show();
            $(this).hide();
        });

        // Save individual grade (update remarks)
        $('#enrolleegrades-assessor-table').on('click', '.saveIndividualGrade_assessor', function(e) {
            e.stopPropagation();
            e.stopImmediatePropagation();
            e.preventDefault();
            
            var id = $(this).data('id');
            var newRemarks = $('#input-ass' + id).val();
            
            if (!newRemarks) {
                toastr.warning('Please select a remark');
                return false;
            }
            
            $.ajax({
                type: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                url: '/assessment-office/trainer/schedules/qualification/input-grade-assessor',
                data: JSON.stringify({
                    allEnrollmentID: [id, ''],
                    allGrades: [newRemarks]
                }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(resp) {
                    if(resp && resp.status == "success") {
                        toastr.success(resp.message || 'Grade saved successfully');
                        $('#gradeDisplay' + id).text(newRemarks).show();
                        $('#input-ass' + id).hide();
                        $('#save-ass' + id).hide();
                        $('.enable-edit_assessor[data-id="' + id + '"]').show();
                        enrolleegrades.ajax.reload();
                    } else {
                        toastr.warning(resp.message || 'Grade saved but received unexpected response');
                    }
                },
                error: function(xhr, status, error) {
                    // Only show error if it's a real failure (not 200 with error in response)
                    if(xhr.status !== 200) {
                        console.error('Save error:', xhr, status, error);
                        var errorMsg = 'Failed to save grade';
                        if(xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if(xhr.status === 403 || xhr.status === 401) {
                            errorMsg = 'Unauthorized action. Please check your permissions.';
                        } else if(xhr.status === 422) {
                            errorMsg = 'Validation error. Please check your input.';
                        }
                        toastr.error(errorMsg);
                    }
                }
            });
        });
    }

    // Save all grades button handler (from modal footer)
    $('.modal-footer').on('click', '#saveEnrolleeGrades_assessor', function() {
        var arrayIDs = $('#allID_assessor').val().split(",");
        var allgrades = [];
        
        for(var a = 0; a < (arrayIDs.length - 1); a++) {
            var grade = $('#input-ass' + arrayIDs[a]).val();
            allgrades.push(grade);
        }

        $.ajax({
            type: 'POST',
            headers: { 
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            url: '/assessment-office/trainer/schedules/qualification/input-grade-assessor',
            data: JSON.stringify({
                allEnrollmentID: arrayIDs,
                allGrades: allgrades
            }),
            contentType: 'application/json',
            dataType: 'json',
            success: function(resp) {
                if(resp && resp.status == "success") {
                    $("#saveEnrolleeGrades_assessor").html("Save").fadeIn("slow");
                    toastr.success(resp.message || 'Grades saved successfully');
                    
                    // Close the modal after a short delay to show success message
                    setTimeout(function() {
                        $('#inputViewCompGradesAssessor').modal('hide');
                        
                        // Refresh the enrollees datatable
                        if (typeof table_assessment_office_enrollees !== 'undefined' && table_assessment_office_enrollees) {
                            table_assessment_office_enrollees.ajax.reload(null, false); // false = don't reset pagination
                        } else {
                            // Fallback: reload the table if variable not accessible
                            $('#assessment-office-enrollees-table').DataTable().ajax.reload(null, false);
                        }
                    }, 500);
                } else {
                    toastr.warning(resp.message || 'Grades saved but received unexpected response');
                    $("#saveEnrolleeGrades_assessor").html("Save").fadeIn("slow");
                }
            },
            error: function(xhr, status, error) {
                // Only show error if it's a real failure (not 200 with error in response)
                if(xhr.status !== 200) {
                    console.error('Save all grades error:', xhr, status, error);
                    var errorMsg = 'Failed to save grades';
                    if(xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if(xhr.status === 403 || xhr.status === 401) {
                        errorMsg = 'Unauthorized action. Please check your permissions.';
                    } else if(xhr.status === 422) {
                        errorMsg = 'Validation error. Please check your input.';
                    }
                    toastr.error(errorMsg);
                }
                $("#saveEnrolleeGrades_assessor").html("Save").fadeIn("slow");
            }
        });
    });
});
