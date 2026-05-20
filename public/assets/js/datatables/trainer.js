function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}

// Wait for jQuery to be available
(function() {
    'use strict';
    
    // Function to execute when jQuery is ready
    function initTrainerScript($) {
        // Skip initialization if we're in the admin view
        if (window.isAdminView) {
            return;
        }
        
        // Get user role
        var userRole = $('#auth-user-role').val();

        // Only initialize trainer-specific tables if not admin
        if (userRole !== 'admin') {


        //datatable for trainer qualification schedule================================================
        var trainerQualSched_colDefs = [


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
                data: 'tq_status',
                name: 'tq_status',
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
            },            {
                data: null,
                title: 'ACTIONS',
                sortable:false,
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

            // Add more columns as needed
        ];
        if($('#trainer_qualification_schedules_table').length) {
            var tableQual_trainer = $('#trainer_qualification_schedules_table').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction()+'/trainer/qualification/schedules',
                columnDefs: trainerQualSched_colDefs,
                order: [[3, 'desc']],
                columns: trainerQualSched_cols
            });
        }

        // Datatable for trainer TMC ================================================
        var trainer_tmc_colDefs = [
            { width: '30%', targets: [0] },
            { width: '15%', targets: [1] },
            { width: '25%', targets: [2] },
            { width: '20%', targets: [3] },
            { width: '10%', targets: [4] }
        ];

        var trainer_tmc_cols = [
            { data: 'certificate_no', name: 'certificate_no', title: 'Certificate No.' },
            { data: 'level', name: 'level', title: 'Level' },
            { data: 'issued_on', name: 'issued_on', title: 'Issued On' },
            { data: 'valid_until', name: 'valid_until', title: 'Valid Until' },
            {
                data: 'ta_status',
                name: 'ta_status',
                title: 'STATUS',
                render: function(data, type, row) {
                    if(row.ta_status == '1'){
                        return '<span class="label label-lg font-weight-bold label-inline label-light-success">Active</span>';
                    }else if(row.ta_status == '0'){
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Inactive</span>';
                    }
                }
            }
        ];

        if($('#trainer-tmc-table').length) {
            var table_trainer_tmc = $('#trainer-tmc-table').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction()+'/trainer/tmc',
                columnDefs: trainer_tmc_colDefs,
                order: [[2, 'desc']],
                columns: trainer_tmc_cols
            });
        }

        // Datatable for trainer qualifications ================================================
        var trainer_qual_colDefs = [
            { width: '12%', targets: [0] },
            { width: '25%', targets: [1] },
            { width: '12%', targets: [2] },
            { width: '8%', targets: [3] },
            { width: '12%', targets: [4] },
            { width: '12%', targets: [5] },
            { width: '10%', targets: [6] },
            { width: '9%', targets: [7] },
            { width: '0%', targets: [8] }
        ];

        var trainer_qual_cols = [
            { data: 'qual_code', name: 'qual_code', title: 'Code' },
            { data: 'qual_description', name: 'qual_description', title: 'Description' },
            { data: 'area_conducted', name: 'area_conducted', title: 'Area' },
            { data: 'nc_type', name: 'nc_type', title: 'NC' },
            { data: 'date_started', name: 'date_started', title: 'From' },
            { data: 'date_finished', name: 'date_finished', title: 'To' },
            { data: 'date_assessment', name: 'date_assessment', title: 'Assessment' },
            { data: 'sy', name: 'sy', title: 'SY' },
            {
                data: 'tq_status',
                name: 'tq_status',
                title: 'STATUS',
                render: function(data, type, row) {
                    if(row.tq_status == '1'){
                        return '<span class="label label-lg font-weight-bold label-inline label-light-success">Active</span>';
                    }else if(row.tq_status == '0'){
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Inactive</span>';
                    }
                }
            }
        ];

        if($('#trainer-qualifications-table').length) {
            var table_trainer_qualifications = $('#trainer-qualifications-table').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction()+'/trainer/qualifications',
                columnDefs: trainer_qual_colDefs,
                order: [[1, 'asc']],
                columns: trainer_qual_cols
            });
        }

        // Datatable for trainer NTTC ================================================
        var trainer_nttc_colDefs = [
            { width: '15%', targets: [0] },
            { width: '30%', targets: [1] },
            { width: '10%', targets: [2] },
            { width: '20%', targets: [3] },
            { width: '12%', targets: [4] },
            { width: '13%', targets: [5] },
            { width: '0%', targets: [6] }
        ];

        var trainer_nttc_cols = [
            { data: 'qual_code', name: 'qual_code', title: 'Code' },
            { data: 'qual_description', name: 'qual_description', title: 'Description' },
            { data: 'nc_type', name: 'nc_type', title: 'NC' },
            { data: 'certificate_no', name: 'certificate_no', title: 'Certificate No.' },
            { data: 'issued_on', name: 'issued_on', title: 'Issued On' },
            { data: 'valid_until', name: 'valid_until', title: 'Valid Until' },
            {
                data: 'ta_status',
                name: 'ta_status',
                title: 'STATUS',
                render: function(data, type, row) {
                    if(row.ta_status == '1'){
                        return '<span class="label label-lg font-weight-bold label-inline label-light-success">Active</span>';
                    }else if(row.ta_status == '0'){
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Inactive</span>';
                    }
                }
            }
        ];

        if($('#trainer-nttc-table').length) {
            var table_trainer_nttc = $('#trainer-nttc-table').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction()+'/trainer/nttc',
                columnDefs: trainer_nttc_colDefs,
                order: [[3, 'desc']],
                columns: trainer_nttc_cols
            });
        }

        // Reload table function for trainer datatables
        function reload_trainer_table(tableid, url, colDefs, cols, table) {
            if (table) {
                table.destroy();
            }
            table = $(tableid).DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction() + '/' + url,
                columnDefs: colDefs,
                order: [[0, 'asc']],
                columns: cols
            });
            $(tableid).show();
            return table;
        }

        function reload_trainer_table2(tableid, url, colDefs, cols, table, sortedColumn, arrangement) {
            if (table) {
                table.destroy();
            }
            table = $(tableid).DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction() + '/' + url,
                columnDefs: colDefs,
                order: [[sortedColumn, arrangement]],
                columns: cols
            });
            $(tableid).show();
            return table;
        }

        // Trainer Qualification Schedule Enrollee DataTable

        if ($('#trainer-qualification-schedule-enrollee-table').length) {

            var trainerQualSchedEnrollee_colDefs = [
                { width: '40px', targets: [0] },  //row number
                { width: '120px', targets: [1] }, //lastname
                { width: '120px', targets: [2] }, //firstname
                { width: '120px', targets: [3] }, //middlename
                { width: '100px', targets: [4] }, //remarks
                { width: '150px', targets: [5] }, //assessor
                { width: '80px', targets: [6] },  //status
                { width: '100px', targets: [7] }, //grade trainer
                { width: '120px', targets: [8] }  //remarks trainer
            ];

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
                    title: 'Remarks',
                    render: function(data, type, row) {
                        // Display assessor remarks
                        if (!data || data === '') {
                            return '<span class="text-muted">No Assessor Remarks</span>';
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
                        } else {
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
                                return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                            } else if (idstat == 0) {
                                return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span></a>';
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
                                return '<a title="View grades from Trainer" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning trainer_view_add_grade" data-id="'+row.enrollID+'" id="active-'+row.enrollID+'" >View</span></a>';
                            } else {
                                return '<a title="View grades from Trainer" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success trainer_view_add_grade" data-id="'+row.enrollID+'" id="active-'+row.enrollID+'" >View</span></a>';
                            }
                        } else {
                            return '<a title="No grades from Trainer Yet!" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger trainer_view_add_grade" data-id="'+row.enrollID+'" id="active-'+row.enrollID+'" >View</span></a>';
                        }
                    }
                },
                { data: 'remarks_trainor', name: 'remarks_trainor', title: 'Remarks (Trainer)' }
            ];

            if ($('#trainer-qualification-schedule-enrollee-table').length) {
                // Destroy existing DataTable if it exists
                if ($.fn.dataTable.isDataTable('#trainer-qualification-schedule-enrollee-table')) {
                    $('#trainer-qualification-schedule-enrollee-table').DataTable().destroy();
                }

                var table_trainerQualSchedEnrollee = $('#trainer-qualification-schedule-enrollee-table').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: baseUrlAction() + '/trainer/schedules/qualification/' + window.location.pathname.split('/').pop() + '/datatable',
                    columnDefs: trainerQualSchedEnrollee_colDefs,
                    order: [[1, 'asc']],
                    columns: trainerQualSchedEnrollee_cols,
                    language: {
                        processing: '<div class="spinner spinner-primary spinner-left mr-3">Loading...</div>',
                        search: "Search:",
                        searchPlaceholder: "Type here...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ records",
                        infoEmpty: "Showing 0 to 0 of 0 records",
                        emptyTable: "No enrollees found"
                    }
                });
            }

        }
        //save Enrollee Grades
    $('.modal-footer').on('click', '#saveEnrolleeGrades_Trainer', function() {
        var arrayIDs = $('#allID').val().split(",");
        $('#enrolleegrades-table').hide();
        var allgrades = [];
        for(var a=0; a< (arrayIDs.length-1); a++){
            var grade = $('#input-'+arrayIDs[a]).val();
            allgrades.push(grade);
        }
        var row="";

        $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/trainer/trainer/schedules/qualification/input-grade',
            data: JSON.stringify({
                allEnrollmentID: arrayIDs,
                allGrades: allgrades
            }),
            contentType: 'application/json',
            success:function(resp){
                console.log(resp);

                if(resp.status == "success") {
                    $("#saveEnrolleeGrades").html("Save").fadeIn("slow");
                    toastr.success(resp.message);
                }
                setTimeout(function(){
                    $(".alert-area-display").fadeOut('slow');
                }, 3000)

                view_grades($('#enrollIDtext').val()); //reload table in modal

                var url = window.location.href;
                var parts = url.split('/');
                var urlid = parts.pop();
                reload_table2('#trainer-qualification-enrollees-table','trainer/trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, "",2,"ASC");
                $('#enrolleegrades-table').show(3000);

            }, error:function(err){
                console.log(err);
                ERR="";
                if(err.responseJSON.errors) {
                    var error = err.responseJSON.errors;
                    var error_array = Object.keys(error).map((key) => [key, error[key]]);

                    for(var a=0; a<error_array.length; a++ ){
                        ERR +='<li>' + error_array[a][1] +'</li>';
                    }
                }else {
                    ERR +='<li>' + err.responseJSON.message +'</li>';
                }

                row += error_alert(ERR,"warning");
                $(".alert-area-display").html(row).fadeIn('slow');
                $("#saveEnrolleeGrades").html("Save").fadeIn("slow");
            },
        });

    });
    //save Enrollee Grades

        // Grade viewing functionality for trainers
        $(document).on('click', '.trainer_view_add_grade', function() {
            var enrollID = $(this).attr('data-id');
            $('#enrollIDtext').val(enrollID);
            trainer_view_grades(enrollID);
            $('#trainerGradeModal').modal('show');
        });

        // Save enrollee grades for trainers
        $(document).on('click', '#trainerSaveEnrolleeGrades', function() {
            var arrayIDs = $('#allID').val().split(",");
            var allgrades = [];
            for(var a=0; a< (arrayIDs.length-1); a++){
                var grade = $('#trainer-input-'+arrayIDs[a]).val();
                allgrades.push(grade);
            }

            $.ajax({
                type:'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: baseUrlAction()+'/trainer/schedules/qualification/input-grade',
                data: JSON.stringify({
                    allEnrollmentID: arrayIDs,
                    allGrades: allgrades
                }),
                contentType: 'application/json',
                success:function(resp){
                    if(resp.status == "success") {
                        $("#trainerSaveEnrolleeGrades").html("Save").fadeIn("slow");
                        toastr.success(resp.message);
                        trainer_view_grades($('#enrollIDtext').val()); // reload table in modal

                        // Reload main table
                        if ($.fn.DataTable.isDataTable('#trainer-qualification-schedule-enrollee-table')) {
                            $('#trainer-qualification-schedule-enrollee-table').DataTable().ajax.reload();
                        }
                    }
                    setTimeout(function(){
                        $(".alert-area-display").fadeOut('slow');
                    }, 3000);
                },
                error:function(err){
                    var ERR = "";
                    if(err.responseJSON && err.responseJSON.errors) {
                        var error = err.responseJSON.errors;
                        var error_array = Object.keys(error).map((key) => [key, error[key]]);
                        for(var a=0; a<error_array.length; a++ ){
                            ERR +='<li>' + error_array[a][1] +'</li>';
                        }
                    } else if(err.responseJSON && err.responseJSON.message) {
                        ERR +='<li>' + err.responseJSON.message +'</li>';
                    } else {
                        ERR +='<li>An error occurred</li>';
                    }

                    var row = '<div class="alert alert-warning" role="alert"><ul>' + ERR + '</ul></div>';
                    $(".alert-area-display").html(row).fadeIn('slow');
                    $("#trainerSaveEnrolleeGrades").html("Save").fadeIn("slow");
                }
            });
        });

        // View grades function for trainers
        function trainer_view_grades(enrollID){
            var average;
            var idenroll=[];
            $('#allID').val("");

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
                { data: 'comp_category', name: 'comp_category', title: 'Category', width: '150px' },
                { data: 'comp_desc', name: 'comp_desc', title: 'Description', width: '190px' },
                {
                    data: 'grades',
                    name: 'grades',
                    title: 'Grade',
                    width: '40px',
                    render: function(data, type, row) {
                        average = row.grades;

                        if (!idenroll.includes(row.enrollID)) {
                            idenroll.push(row.enrollID);
                            $('#allID').val($('#allID').val()+row.enrollID+",");
                        }

                        if (average <= 0) {
                            $('#trainerSaveEnrolleeGrades').show();
                            return '<input style="width: 70px" type="number" class="label label-lg font-weight-bold label-inline" id="trainer-input-'+row.enrollID+'" value="'+average+'" min="1" max="5" step="0.01" />';
                        } else {
                            $('#trainerSaveEnrolleeGrades').hide();
                            return '<input style="width: 70px;display:none" type="number" class="label label-lg font-weight-bold label-inline" id="trainer-input-'+row.enrollID+'" value="'+average+'" data-original-value="'+average+'" min="1" max="5" step="0.01" /><span class="label label-lg font-weight-bold label-inline label-light-danger" id="trainer-inactive-'+row.enrollID+'">'+average+'</span>';
                        }
                    }
                },
                {
                    data: null,
                    title: 'ACTIONS',
                    sortable: false,
                    render: function(data, type, row) {
                        average = row.grades;
                        if (average > 0) {
                            return `
                            <div id="table-action">
                                <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Grade">
                                    <a href="javascript:void(0)" class="table-action trainer-enable-edit" data-id="${row.enrollID}" title="Edit Grade">
                                        <i class="la la-edit"></i>
                                    </a>
                                </div>
                                <div style="display:none" id="trainer-save-${row.enrollID}" data-toggle="tooltip" title="" data-placement="left" data-original-title="Save Grade">
                                    <a href="javascript:void(0)" class="table-action trainerSaveIndividualGrade" data-id="${row.enrollID}" title="Save Grade">
                                        <i class="la la-save"></i>
                                    </a>
                                </div>
                            </div>
                            `;
                        } else {
                            return `No Actions Available`;
                        }
                    }
                }
            ];

            if ($.fn.dataTable.isDataTable('#trainer-enrolleegrades-table')) {
                $('#trainer-enrolleegrades-table').DataTable().destroy();
            }

            var enrolleegrades = $('#trainer-enrolleegrades-table').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction()+'/trainer/schedules/qualification/viewgrades/'+enrollID+'/modal',
                columnDefs: enrolleegrade_colDefs,
                order: [[1, 'asc']],
                columns: enrolleegrade_cols,
                pageLength: 20
            });
        }

        // Enable edit for individual grade
        $(document).on('click', '.trainer-enable-edit', function() {
            var id = $(this).attr('data-id');

            Swal.fire({
                title: "Are you sure want to edit this grade ?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, proceed to edit grade !"
            }).then(function(result) {
                if (result.value) {
                    $('#trainer-input-' + id).show();
                    $('#trainer-inactive-' + id).hide();
                    $('#trainer-save-' + id).show();
                    $('.trainer-enable-edit[data-id="' + id + '"]').parent().hide();
                }
            });
        });

        // Close edit for individual grade
        $(document).on('click', '.trainer-enable-close', function() {
            var id = $(this).attr('data-id');
            var oldValue = $('#trainer-input-' + id).attr('data-original-value') || $('#trainer-inactive-' + id).text();
            $('#trainer-input-' + id).val(oldValue);
            $('#trainer-input-' + id).hide();
            $('#trainer-inactive-' + id).show();
            $('#trainer-save-' + id).hide();
            $(this).html('<i class="la la-edit"></i>');
            $(this).addClass("trainer-enable-edit");
            $(this).removeClass("trainer-enable-close");
        });

        // Save individual grade for trainers
        $(document).on('click', '.trainerSaveIndividualGrade', function() {
            var id = $(this).attr('data-id');
            var newgrade = $('#trainer-input-'+id).val();

            var row;
            $.ajax({
                type:'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url:  baseUrlAction()+'/trainer/save_changes_grade',
                data:{
                    id: id,
                    grades: newgrade
                },
                success:function(res){
                    console.log(res);
                    $('#trainer-enrolleegrades-table').hide();

                    if(res.status == "success") {
                        toastr.success(res.message);
                        trainer_view_grades($('#enrollIDtext').val()); //reload table in modal

                        // Reload main table if it exists
                        if ($.fn.DataTable.isDataTable('#trainer-qualification-schedule-enrollee-table')) {
                            $('#trainer-qualification-schedule-enrollee-table').DataTable().ajax.reload();
                        }
                    }

                    $('#trainer-enrolleegrades-table').show(200);

                    setTimeout(function(){
                        $(".alert-area-display").fadeOut('slow');
                    }, 1500)
                }, error:function(err){
                    console.log(err);
                    var ERR = "";
                    if(err.responseJSON && err.responseJSON.errors) {
                        var error = err.responseJSON.errors;
                        var error_array = Object.keys(error).map((key) => [key, error[key]]);

                        for(var a=0; a<error_array.length; a++ ){
                            ERR +='<li>' + error_array[a][1] +'</li>';
                        }
                    } else if(err.responseJSON && err.responseJSON.message) {
                        ERR +='<li>' + err.responseJSON.message +'</li>';
                    } else {
                        ERR +='<li>An error occurred</li>';
                    }
                    toastr.error(ERR);
                },
            });
        });

        // Reload function for trainer qualification schedule enrollee table
        function reloadTrainerQualificationScheduleEnrolleeTable() {
            if ($.fn.dataTable.isDataTable('#trainer-qualification-schedule-enrollee-table')) {
                $('#trainer-qualification-schedule-enrollee-table').DataTable().ajax.reload();
            }
        }

        // Trainer Students DataTable
        function initStudentsDataTable() {
            if ($('#kt_datatable_students').length) {
                // Destroy existing DataTable if it exists
                if ($.fn.dataTable.isDataTable('#kt_datatable_students')) {
                    $('#kt_datatable_students').DataTable().destroy();
                }
                
                $('#kt_datatable_students').DataTable({
                    responsive: true,
                    searchDelay: 500,
                    processing: true,
                    serverSide: true,
                    order: [[0, 'asc']],
                    ajax: {
                        url: '/trainer/students/datatable',
                        type: 'GET',
                    },
                    columns: [
                        { data: 'full_name', name: 'full_name' },
                        { data: 'email', name: 'email' },
                        {
                            data: 'qual_description',
                            name: 'qual_description',
                            render: function(data, type, row) {
                                return '<span class="font-weight-bold">' + row.qual_code + '</span><br><small>' + data + '</small>';
                            }
                        },
                        { data: 'enrolled_date', name: 'enrolled_date' },
                        {
                            data: 'average_grade',
                            name: 'average_grade',
                            className: 'text-center'
                        },
                                                        {
                            data: 'competency_status',
                            name: 'competency_status',
                            className: 'text-center'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],
                    columnDefs: [
                        {
                            targets: [4, 5, 6],
                            className: 'text-center'
                        }
                    ]
                });
            }
        }

        // Trainer Credited Subjects functionality
        var currentStudentId = null;

        // Override the credited subjects handler on trainer pages
        // This runs after students.js is loaded, so we unbind and rebind with our own handler
        $(document).ready(function() {
            // Only override on trainer pages
            if (window.location.pathname.indexOf('/trainer/') !== -1) {
                // Unbind the handler from students.js
                $(document).off('click', '.view-credited-subjects');
                
                // Bind our trainer-specific handler
                $(document).on('click', '.view-credited-subjects', function(e) {
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    
                    currentStudentId = $(this).data('student-id');
                    var studentName = $(this).data('student-name');
                    $('#credited_student_name').text(studentName);
                    
                    // Hide add/edit buttons for trainers (read-only view)
                    $('#addCreditedSubjectBtn').hide();
                    $('#creditedSubjectsTable thead th:last-child, #creditedSubjectsTable tbody td:last-child').hide();
                    
                    $('#creditedSubjectsModal').modal('show');
                    loadCreditedSubjectsTrainer(currentStudentId);
                    
                    return false;
                });
            }
        });

        // Load credited subjects for a student (trainer-specific)
        function loadCreditedSubjectsTrainer(studentId) {
            $.ajax({
                type: 'get',
                url: '/trainer/student/credited-subjects/' + studentId,
                success: function(response) {
                    var tbody = $('#creditedSubjectsTableBody');
                    tbody.empty();

                    if (response.data && response.data.length > 0) {
                        $.each(response.data, function(index, item) {
                            var row = `
                                <tr>
                                    <td>${item.subj_code || ''}</td>
                                    <td>${item.subj_description || ''}</td>
                                    <td>${item.grade || ''}</td>
                                    <td>${item.source || '-'}</td>
                                    <td>${item.semester || '-'}</td>
                                    <td>${item.sy || '-'}</td>
                                    <td>${item.remarks || '-'}</td>
                                    <td></td>
                                </tr>
                            `;
                            tbody.append(row);
                        });
                    } else {
                        tbody.append('<tr><td colspan="8" class="text-center">No credited subjects found</td></tr>');
                    }
                },
                error: function(err) {
                    console.log(err);
                    var tbody = $('#creditedSubjectsTableBody');
                    tbody.empty();
                    tbody.append('<tr><td colspan="8" class="text-center text-danger">Error loading credited subjects</td></tr>');
                    toastr.error('Error loading credited subjects');
                }
            });
        }

        // Trainer Assessments DataTable
        function initAssessmentsDataTable() {
            if ($('#kt_datatable_assessments').length) {
                // Destroy existing DataTable if it exists
                if ($.fn.dataTable.isDataTable('#kt_datatable_assessments')) {
                    $('#kt_datatable_assessments').DataTable().destroy();
                }
                
                $('#kt_datatable_assessments').DataTable({
                    responsive: true,
                    searchDelay: 500,
                    processing: true,
                    serverSide: true,
                    order: [[2, 'desc']],
                    ajax: {
                        url: '/trainer/assessments/datatable',
                        type: 'GET',
                    },
                    columns: [
                        {
                            data: 'qual_code',
                            name: 'qual_code',
                            render: function(data, type, row) {
                                return '<span class="font-weight-bold text-primary">' + data + '</span>';
                            }
                        },
                        {
                            data: 'qual_description',
                            name: 'qual_description',
                            render: function(data, type, row) {
                                return data.length > 50 ? data.substring(0, 50) + '...' : data;
                            }
                        },
                        { data: 'date_assessment', name: 'date_assessment' },
                        {
                            data: 'total_students',
                            name: 'total_students',
                            className: 'text-center'
                        },
                        {
                            data: 'progress',
                            name: 'progress',
                            className: 'text-center',
                            render: function(data, type, row) {
                                var percentage = row.total_students > 0 ? (row.competent_students / row.total_students * 100) : 0;
                                var colorClass = percentage >= 80 ? 'success' : percentage >= 60 ? 'warning' : 'danger';
                                return '<div class="progress" style="height: 20px;">' +
                                       '<div class="progress-bar bg-' + colorClass + '" role="progressbar" style="width: ' + percentage + '%" aria-valuenow="' + percentage + '" aria-valuemin="0" aria-valuemax="100">' +
                                       '<span class="text-white font-weight-bold">' + data + '</span>' +
                                       '</div></div>';
                            }
                        },
                        {
                            data: 'status',
                            name: 'status',
                            className: 'text-center'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ]
                });
            }
        }

        // Trainer Grades DataTable
        function initGradesDataTable() {
            if ($('#kt_datatable_grades').length) {
                // Destroy existing DataTable if it exists
                if ($.fn.dataTable.isDataTable('#kt_datatable_grades')) {
                    $('#kt_datatable_grades').DataTable().destroy();
                }
                
                $('#kt_datatable_grades').DataTable({
                    responsive: true,
                    searchDelay: 500,
                    processing: true,
                    serverSide: true,
                    order: [[5, 'desc']],
                    ajax: {
                        url: '/trainer/grades/datatable',
                        type: 'GET',
                    },
                    columns: [
                        { data: 'student_name', name: 'student_name' },
                        {
                            data: 'qual_code',
                            name: 'qual_code',
                            render: function(data, type, row) {
                                return '<span class="font-weight-bold text-primary">' + data + '</span>';
                            }
                        },
                        {
                            data: 'comp_desc',
                            name: 'comp_desc',
                            render: function(data, type, row) {
                                return data.length > 40 ? data.substring(0, 40) + '...' : data;
                            }
                        },
                        {
                            data: 'grades',
                            name: 'grades',
                            className: 'text-center',
                            render: function(data, type, row) {
                                if (data && data > 0) {
                                    return '<span class="font-weight-bold">' + parseFloat(data).toFixed(2) + '</span>';
                                } else {
                                    return '<span class="text-muted">Not graded</span>';
                                }
                            }
                        },
                        {
                            data: 'grade_status',
                            name: 'grade_status',
                            className: 'text-center'
                        },
                        { data: 'updated_at', name: 'updated_at' }
                    ],
                    columnDefs: [
                        {
                            targets: [3, 4],
                            className: 'text-center'
                        }
                    ]
                });
            }
        }

        // Trainer Profile Form Handler with Photo Upload
        function initProfileForm() {
            // Only run this for trainers
            var userRole = $('#auth-user-role').val();
            if (userRole !== 'trainer') {
                return;
            }

            if ($('#kt_profile_form').length) {
                // Initialize profile picture widget if available
                if (typeof KTImageInput !== 'undefined' && $('#kt_profile_avatar').length) {
                    var avatar = new KTImageInput('kt_profile_avatar');
                }

                $('#kt_profile_form').on('submit', function(e) {
                    e.preventDefault();

                    var submitBtn = $('#kt_profile_submit');
                    var originalText = submitBtn.html();

                    // Get photo data
                    var photoData = '';
                    var $photoElement = $('#profile_photo');
                    if ($photoElement.length) {
                        var backgroundImage = $photoElement.css('background-image');
                        photoData = backgroundImage.replace(/^url\(['"](.+)['"]\)/, '$1');

                        if (photoData === 'none' || photoData.includes('blank.png')) {
                            photoData = '';
                        }
                    }

                    // Show loading state
                    submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...').prop('disabled', true);

                    $.ajax({
                        url: '/trainer/profile/update',
                        method: 'POST',
                        data: {
                            _token: window.trainerProfileData ? window.trainerProfileData.csrfToken : $('meta[name="csrf-token"]').attr('content'),
                            fname: $('input[name="fname"]').val(),
                            mname: $('input[name="mname"]').val(),
                            lname: $('input[name="lname"]').val(),
                            email: $('input[name="email"]').val(),
                            contact_no: $('input[name="contact_no"]').val(),
                            address: $('textarea[name="address"]').val(),
                            photo: photoData
                        },
                        success: function(response) {
                            if (response.status === 'success') {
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

        // Student Grades View DataTable
        function initStudentGradesDataTable(enrolleeId) {
            if ($('#kt_datatable_student_grades').length) {
                // Check if DataTables is loaded
                if (typeof $.fn.DataTable === 'undefined') {
                    console.error('DataTables is not loaded');
                    return;
                }
                
                // Destroy existing DataTable if it exists
                if ($.fn.dataTable.isDataTable('#kt_datatable_student_grades')) {
                    $('#kt_datatable_student_grades').DataTable().destroy();
                }
                
                $('#kt_datatable_student_grades').DataTable({
                    responsive: true,
                    searchDelay: 500,
                    processing: true,
                    serverSide: true,
                    order: [[0, 'asc']],
                    ajax: {
                        url: '/trainer/schedules/qualification/viewgrades/' + enrolleeId + '/datatable',
                        type: 'GET',
                    },
                    columns: [
                        { data: 'comp_category', name: 'comp_category' },
                        { data: 'comp_desc', name: 'comp_desc' },
                        { data: 'grades', name: 'grades', className: 'text-center' },
                        { data: 'status', name: 'status', className: 'text-center' },
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                    ]
                });
            }
        }

        // Edit grade function
        function editGrade(gradeId, currentGrade) {
            $('#gradeId').val(gradeId);
            $('#gradeValue').val(currentGrade || '');
            $('#editGradeModal').modal('show');
        }

        // Initialize grade form handler
        function initGradeFormHandler() {
            if ($('#editGradeForm').length) {
                $('#editGradeForm').on('submit', function(e) {
                    e.preventDefault();

                    var submitBtn = $(this).find('button[type="submit"]');
                    var originalText = submitBtn.html();

                    // Show loading state
                    submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...').prop('disabled', true);

                    $.ajax({
                        url: '/trainer/save_changes_grade',
                        method: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            if (response.status === 'success') {
                                toastr.success(response.message);
                                $('#editGradeModal').modal('hide');
                                $('#kt_datatable_student_grades').DataTable().ajax.reload();
                            } else {
                                toastr.error('An error occurred while saving the grade');
                            }
                        },
                        error: function(xhr) {
                            var errors = xhr.responseJSON;
                            if (errors && errors.message) {
                                toastr.error(errors.message);
                            } else {
                                toastr.error('An error occurred while saving the grade');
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

        // Handle password form submission
        $('#trainer_password_form').on('submit', function(e) {
            e.preventDefault();

            // Show loading state
            $('#trainer_password_submit').html('<i class="fas fa-spinner fa-spin"></i> Updating...');

            // Get form data
            var formData = $(this).serialize();

            // Send AJAX request
            $.ajax({
                url: '/trainer/password/update',
                type: 'PUT',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': window.trainerProfileData.csrfToken
                },
                success: function(response) {
                    // Show success message
                    toastr.success('Password updated successfully');

                    // Reset form
                    $('#trainer_password_form')[0].reset();

                    // Reset button state
                    $('#trainer_password_submit').html('<i class="fas fa-key"></i> Update Password');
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
                    $('#trainer_password_submit').html('<i class="fas fa-key"></i> Update Password');
                }
            });
        });

        // Handle activate/deactivate trainer qualification for trainers
        $(document).on('click', '.deact_trai_qual_sched', function(event) {
            event.preventDefault();
            var id = $(this).attr('id');
            var status = $(this).attr('status');
            var updatedStatus = (status == 1) ? 0 : 1;

            Swal.fire({
                title: "Are you sure want to " + $(this).attr('title') + " ?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, " + $(this).attr('title') + " !"
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        type: 'POST',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        url: baseUrlAction() + '/trainer/activate_deactivate_trainerqual',
                        data: {
                            id: id,
                            tq_status: updatedStatus
                        },
                        success: function(res) {
                            if (res.status == "success") {
                                toastr.success(res.message);
                                // Reload the appropriate table
                                if ($.fn.DataTable.isDataTable('#trainer_qualification_schedules_table')) {
                                    $('#trainer_qualification_schedules_table').DataTable().ajax.reload();
                                }
                                if ($.fn.DataTable.isDataTable('#trainerqualificationsschedule-table')) {
                                    $('#trainerqualificationsschedule-table').DataTable().ajax.reload();
                                }
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            var ERR = "";
                            if (err.responseJSON && err.responseJSON.errors) {
                                var error = err.responseJSON.errors;
                                var error_array = Object.keys(error).map((key) => [key, error[key]]);
                                for (var a = 0; a < error_array.length; a++) {
                                    ERR += '<li>' + error_array[a][1] + '</li>';
                                }
                            } else if (err.responseJSON && err.responseJSON.message) {
                                ERR += '<li>' + err.responseJSON.message + '</li>';
                            } else {
                                ERR += '<li>An error occurred</li>';
                            }
                            toastr.error(ERR);
                        }
                    });
                }
            });
        });

        // Initialize all trainer functions when document is ready
        $(document).ready(function() {
            // Initialize DataTables
            initStudentsDataTable();
            initAssessmentsDataTable();
            initGradesDataTable();

            // Initialize forms
            initProfileForm();
            initGradeFormHandler();

            // Initialize student grades page if enrollee ID is available
            if (typeof window.enrolleeId !== 'undefined') {
                // Wait for DataTables to be available
                if (typeof $.fn.DataTable !== 'undefined') {
                    initStudentGradesDataTable(window.enrolleeId);
                } else {
                    // Wait a bit for DataTables to load
                    var checkDataTables = setInterval(function() {
                        if (typeof $.fn.DataTable !== 'undefined') {
                            clearInterval(checkDataTables);
                            initStudentGradesDataTable(window.enrolleeId);
                        }
                    }, 50);
                    
                    // Stop checking after 3 seconds
                    setTimeout(function() {
                        clearInterval(checkDataTables);
                    }, 3000);
                }
            }

            // Debug: Check if jQuery and DataTables are loaded
            console.log('Trainer.js loaded - jQuery version:', $.fn.jquery);
            console.log('DataTables loaded:', typeof $.fn.DataTable !== 'undefined');
            
            // Initialize trainer qualification enrollees table if it exists
            if ($('#trainer-qualification-enrollees-table').length) {
                // Get the URL and extract the value after the last slash
                var url = window.location.href;
                var parts = url.split('/');
                var id = parts.pop();
                
                var tableQual_trainer = $('#trainer-qualification-enrollees-table').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: baseUrlAction()+'/trainer/trainerqualification/schedules/qualification/'+id,
                    columnDefs: trainerQualSchedEnrollee_colDefs,
                    order: [[1, 'asc']],
                    columns: trainerQualSchedEnrollee_cols
                });
                
                // Event handler for view/add grade button
                $('#trainer-qualification-enrollees-table').on('click', '.view_add_grade', function() {
                    var enrollID = $(this)[0].getAttribute('data-id');
                    $('#enrollIDtext').val(enrollID);
                    view_grades(enrollID);
                    setTimeout(function(){
                        $('#inputViewCompGrades').modal('show');
                    }, 100);
                });
            }
        });
        } // End of if (userRole !== 'admin')
    } // End of initTrainerScript function
    
    // Code that doesn't need to be inside initTrainerScript but needs jQuery
    // These variables are defined here but used inside functions that have jQuery access
    //datatable for trainer qualification schedule enrollee================================================
    var trainerQualSchedEnrollee_colDefs = [
        { width: '5px', targets: [0] },  //row number
        { width: '30px', targets: [1] }, //lastname
        { width: '30px', targets: [2] }, //firstname
        { width: '30px', targets: [3] }, //middlename
        { width: '30px', targets: [4] }, //scholarship
        { width: '30px', targets: [5] }, //Grade
        { width: '30px', targets: [6] },
        { width: '30px', targets: [7] },
        { width: '30px', targets: [8] }


    ];
    var trainerQualSchedEnrollee_cols = [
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
            title: 'Grade (Trainer)',
            render: function(data, type, row) {
                var avg = parseFloat(row.average).toFixed(2);
               /*  if(avg>0){
                    if(row.resultss==1){
                        return '<a title="View grades from Trainer" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >View</span></a>';
                    }else{
                        return '<a title="View grades from Trainer" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >View</span></a>';
                    }

                }else{

                } */
                var color = "";
                var label = "";
                if(row.remarks == "Not Yet Graded" ){
                    color = "warning";
                    label = "Not Yet Graded";
                }else if(row.remarks == "Not Yet Competent" ){
                    color = "danger";
                    label = "Not Yet Competent";
                }else{
                    color = "success";
                    label = "Competent";
                }
                return '<a title="'+label+'!" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-'+color+' view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >View</span></a>';
            }
        },
        { 
            data: 'remarks', 
            name: 'remarks', 
            title: 'Remarks',
            render: function(data, type, row) {
                // Display assessor remarks
                if (!data || data === '') {
                    return '<span class="text-muted">No Assessor Remarks</span>';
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
                if(row.assessor_name!=null){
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
        },


        // Add more columns as needed
    ];
    
    //view_add_grade
    function view_grades(enrollID){
        var average;
        var idenroll=[];
        $('#allID').val("");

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

                    if (!idenroll.includes(row.enrollID)) {
                        idenroll.push(row.enrollID);
                        $('#allID').val($('#allID').val()+row.enrollID+",");
                    }

                    if (average <= 0) {
                        $('#saveEnrolleeGrades').show();
                        return '<input style="width: 70px" type="number" class="label label-lg font-weight-bold label-inline" id="input-'+row.enrollID+'" value="'+average+'" />';
                    } else {
                        $('#saveEnrolleeGrades').hide();
                        return '<input style="width: 70px;display:none" type="number" class="label label-lg font-weight-bold label-inline" id="input-'+row.enrollID+'" value="'+average+'" /><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+row.enrollID+'">'+average+'</span>';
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
                                <a href="javascript:void(0)" class="table-action enable-edit" data-id="${row.enrollID}"  title="Edit Grade" >
                                    <i class="la la-edit"></i>
                                </a>
                            </div>
                            <div style="display:none" id="save-${row.enrollID}"  data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                                <a href="javascript:void(0)" class="table-action trainerSaveIndividualGrade" data-id="${row.enrollID}"  title="Save Gradesssss" >
                                    <i class="la la-save"></i>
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

        if ($.fn.dataTable.isDataTable('#enrolleegrades-table')) {
            $('#enrolleegrades-table').DataTable().destroy(); // destroy if table was already initialized
        }

        var enrolleegrades = $('#enrolleegrades-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/trainer/schedules/qualification/viewgrades/'+enrollID+'/datatable',
            columnDefs: enrolleegrade_colDefs,
            order: [[1, 'asc']],
            columns: enrolleegrade_cols,
            pageLength:20
        });

    }

    function reload_table2(tableid, url, colDefs, cols, table, sortedColumn, arrangement) {
        var newTable;
        var currentPage = 0;
        var currentSearch = '';

        // Check if DataTable already exists
        if ($.fn.DataTable.isDataTable(tableid)) {
            var currentTable = $(tableid).DataTable();
            currentPage = currentTable.page();
            currentSearch = currentTable.search();
            // If the DataTable already exists, destroy it
            $(tableid).DataTable().destroy();
        }

        // Initialize the DataTable
        newTable = $(tableid).DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: baseUrlAction() + '/' + url,
                type: 'GET', // You may need to specify the HTTP method (GET or POST) based on your server-side script.
            },
            columnDefs: colDefs,
            order: [[sortedColumn, arrangement]],
            columns: cols,
            initComplete: function(settings, json) {
                $(tableid).fadeIn('slow');
            }
        });

        newTable.page(currentPage).search(currentSearch).draw(false);

        return newTable;
    }
    
    // Initialize when jQuery is available
    function initializeWithJQuery() {
        var $ = (typeof jQuery !== 'undefined') ? jQuery : (typeof window.$ !== 'undefined') ? window.$ : null;
        
        if ($) {
            $(document).ready(function() {
                initTrainerScript($);
            });
        } else {
            // Wait for jQuery to load
            var checkJQuery = setInterval(function() {
                $ = (typeof jQuery !== 'undefined') ? jQuery : (typeof window.$ !== 'undefined') ? window.$ : null;
                if ($) {
                    clearInterval(checkJQuery);
                    $(document).ready(function() {
                        initTrainerScript($);
                    });
                }
            }, 50);
            
            // Stop checking after 5 seconds
            setTimeout(function() {
                clearInterval(checkJQuery);
            }, 5000);
        }
    }
    
    // Start initialization
    initializeWithJQuery();
})();
