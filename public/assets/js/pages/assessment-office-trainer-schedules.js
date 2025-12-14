"use strict";

// Assessment Office - Trainer Qualification Schedules DataTable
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

    // Get trainer ID from URL
    var url = window.location.href;
    var parts = url.split('/');
    var trainerId = parts.pop();

    // Trainer Qualification Schedule Column Definitions
    var trainerQualSchedule_colDefs = [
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
        { width: '30px', targets: [11] }
    ];

    // Trainer Qualification Schedule Columns
    var trainerQualSchedule_cols = [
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
        { data: 'sy', name: 'sy', title: 'SY' },
        { data: 'learning_delivery', name: 'learning_delivery', title: 'Delivery' },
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
                        return '<span class="label label-lg font-weight-bold label-inline label-light-success">Ongoing</span>';
                    } else if (idstat == 0) {
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Completed</span>';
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
        {
            data: null,
            title: 'ACTIONS',
            sortable: false,
            render: function(data, type, row) {
                return `
                <div id="table-action">
                    <div data-toggle="tooltip" title="View Enrollees">
                        <a href="/assessment-office/trainer/schedules/qualification/${data.trainqualID}" class="" title="View Enrolled Students">
                            <i class="fa fa-list text-success icon-lg"></i>
                        </a>
                    </div>
                </div>
                `;
            }
        }
    ];

    // Initialize Assessment Office Trainer Qualification Schedule DataTable
    if ($('#assessment-office-schedules-table').length) {
        var table_assessment_office_schedules = $('#assessment-office-schedules-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: '/assessment-office/trainerqualification/schedules/' + trainerId,
            columnDefs: trainerQualSchedule_colDefs,
            order: [[3, 'desc']],
            columns: trainerQualSchedule_cols,
            language: {
                processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw text-primary"></i><span class="sr-only">Loading...</span>'
            }
        });
    }

    // Add new trainer qualification schedule modal
    var arrayListQualificationDesc = [];
    var arrayListQualificationType = [];
    var arrayListQualificationID = [];

    $('#addNewtrainerQualSchedule_').on('click', function() {
        $('#qual_code_').html("");
        $.ajax({
            type:'post',
            url: '/assessment-office/dropdownsubject',
            data:{},
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success:function(data){
                var row="";
                if(jQuery.isEmptyObject(data)){
                    row += '<option value="">No Data Available!</option> ';
                }else{
                    var count=0;
                    $.each(data, function(key,value){
                        row += '<option value="'+count+'">'+value.qual_code+'</option> ';
                        arrayListQualificationDesc.push(value.qual_description);
                        arrayListQualificationType.push(value.nc_type);
                        arrayListQualificationID.push(value.id);
                        count++;
                    });
                }
                $('#qual_code_').append(row);
                $('#qual_description_').val(arrayListQualificationDesc[0]);
                $('#nc_type_').val(arrayListQualificationType[0]);
                $('#qualid_').val(arrayListQualificationID[0]);
                $('#area_conducted_').val("DOPI");
            }, error:function(err){
                console.log(err);
            }
        });

        setTimeout(function(){
            $('#addTrainerQualSchedModal').modal('show');
        }, 200)
    });

    // Qualification dropdown change handler
    $(document).on('change', '#qual_code_', function() {
        var selectedIndex = $(this).val();
        $('#qual_description_').val(arrayListQualificationDesc[selectedIndex]);
        $('#nc_type_').val(arrayListQualificationType[selectedIndex]);
        $('#qualid_').val(arrayListQualificationID[selectedIndex]);
    });

    // Add new trainer qualification schedule form submission
    $("#addNewTrainersQualSchedule").off('click').on('click', function(){
        $("#addTrainersQualScheduleForm").submit();
    });

    $("#addTrainersQualScheduleForm").off('submit').on('submit', function (e) {
        e.preventDefault();
        toastr.clear();
        $('#addNewTrainersQualSchedule').html("Processing...");
        var form = $(this)[0];

        if (form.checkValidity()) {
            addNewTrainersQualSchedule();
        } else {
            form.reportValidity();
            $("#addNewTrainersQualSchedule").html("Add").fadeIn("slow");
            setTimeout(function () {
              $("#addTrainersQualScheduleForm input").removeClass('invalid-input');
            }, 2000);
        }
    });

    function addNewTrainersQualSchedule(){
        var row = "";
        var url = window.location.href;
        var parts = url.split('/');
        var trainerID = parts.pop();

        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: '/assessment-office/add-new-trainers-qualification-schedule-details',
            data:{
                trainerID: trainerID,
                qualificationID: $('#qualid_').val(),
                tq_status : 1,
                tq_type: 1,
                date_started: $('#date_started_').val(),
                date_finished: $('#date_finished_').val(),
                date_assessment: $('#date_assessment_').val(),
                area_conducted: $('#area_conducted_').val(),
                learning_delivery: $('#learning_delivery_').val(),
                category: $('#category_').val(),
                sy: $('#sy_').val()
            },
            success:function(res){
                $("#addNewTrainersQualSchedule").html("Add").fadeIn("slow");
                if(res.status == "success"){
                    $("#addTrainersQualScheduleForm input[type='text']").val("");
                    $('#assessment-office-schedules-table').DataTable().ajax.reload();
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
                    errorMsg += '<li>An error occurred while adding qualification schedule.</li>';
                }
                toastr.error(errorMsg);
                $("#addNewTrainersQualSchedule").html("Add").fadeIn("slow");
            }
        });
    }
});
