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
        { data: 'remarks_trainor', name: 'remarks_trainor', title: 'Remarks' },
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
            data: 'remarks',
            name: 'remarks',
            title: 'Remarks (Trainer)',
            render: function(data, type, row) {
                return data ? data : 'N/A';
            }
        },
        {
            data: null,
            title: 'ACTIONS',
            sortable: false,
            render: function(data, type, row) {
                var avg = parseFloat(row.average || 0).toFixed(2);

                if(avg > 0){
                    if(row.assessor_name == null){
                        return `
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
                        return '<span class="text-muted">Assessor Assigned</span>';
                    }
                }else{
                    return '<span class="text-muted">No Grade Yet</span>';
                }
            }
        }
    ];

    // Initialize Assessment Office Enrollees DataTable
    if ($('#assessment-office-enrollees-table').length) {
        var table_assessment_office_enrollees = $('#assessment-office-enrollees-table').DataTable({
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
});
