async function studentConfirm(title, text, action, cancel = 'Cancel', destructive = true) {
    const result = await Swal.fire({
        titleText: title, text, icon: destructive ? 'warning' : 'question',
        showCancelButton: true, focusCancel: true,
        confirmButtonText: action, cancelButtonText: cancel,
        confirmButtonColor: destructive ? '#DC2626' : '#086B9C',
        cancelButtonColor: '#475569'
    });
    return !!(result.isConfirmed || result.value);
}

function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}




function error_alert(message, type){
    var row="";
    row += '<div class="alert alert-custom alert-notice alert-light-'+type+' fade show mb-5" role="alert">';
    row += '<div class="alert-icon"><i class="flaticon-warning"></i></div>';
    row += '<div class="alert-text">'+message+'</div>';
    row += '<div class="alert-close">';
        row += '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
            row += '<span aria-hidden="true"><i class="ki ki-close"></i></span>';
        row += '</button>';
    row += '</div>';
    return row;
}

$(function() {

    $('[data-toggle="tooltip"]').tooltip();
    getCurrentTime();
    setInterval(getCurrentTime, 1000);
    $('#export-pdf').click(function(){

        const element = document.getElementById('student-table');
        // Choose the element and save the PDF for your user.
        html2pdf().from(element).save();
    });

    $('#enrolled-table').on('click', '.view_enrolled_grades', function() {

        var enrollID = $(this)[0].getAttribute('data-id');
        let modalTitle = $(this)[0].getAttribute('data-modal-title');
        $('#enrollIDtext').val(enrollID);
        $('#inputViewCompGrades .modal-title').html(modalTitle);
        if ($.fn.DataTable.isDataTable('#student-grades-table')) {
            $('#student-grades-table').DataTable().destroy();
        }

        //datatable for viewgrades================================================================
        view_student_grades(enrollID);
        //datatable for viewgrades================================================================

        setTimeout(function(){
            $('#inputViewCompGrades').modal('show');
        }, 100)
    });
    function view_student_grades(enrollID){
        var average;
        var idenroll=[];
        $('#allID').val("");

        var enrolleegrade_colDefs = [
            { targets: [0] },
            {targets: [1] },
            {width: "150px",targets: [2] },
        ];

        var enrolleegrade_cols = [
            { data: 'comp_category', name: 'comp_category', title: 'Category' },
            { data: 'comp_desc', name: 'comp_desc', title: 'Description' },
            {
                data: 'grades',
                name: 'grades',
                title: 'Grade',
                width: '150px',
                render: function(data, type, row) {
                    // Check the status value and render the appropriate button
                    average = row.grades;

                    if (!idenroll.includes(row.enrollID)) {
                        idenroll.push(row.enrollID);
                        $('#allID').val($('#allID').val()+row.enrollID+",");
                    }

                    if (average == 0) {
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+row.enrollID+'">No Grade</span>';
                    }else {
                        if(average <= 3 && average >= 1){
                         return '<span class="label label-lg font-weight-bold label-inline label-light-success" id="inactive-'+row.enrollID+'">'+average+'</span>';
                        }else {
                            return '<span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+row.enrollID+'">'+average+'</span>';

                        }
                    }
                }
            }

        ];

       $('#student-grades-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/student/viewgrades/'+enrollID,
            columnDefs: enrolleegrade_colDefs,
            order: [[0, 'asc']],
            columns: enrolleegrade_cols,
        });

    }

    $('[data-toggle="tooltip"]').tooltip();
    var enrolled_colDefs = [
        { width: '100px', targets: [0] },
        { width: '100px', targets: [1] },
        { width: '100px', targets: [2] },
        { width: '100px', targets: [3] },
        { width: '100px', targets: [4] },
        { width: '100px', targets: [5] },
        { width: '100px', targets: [6] },
        { width: '100px', targets: [7] },

    ];
    var enrolled_cols = [
        { data: 'qual_description', name: 'qual_description', title: 'Qualifications', width: '200px', },
        {
            data: 'date_started',
            name: 'date_started',
            title: 'Date Started',
            render: function(data, type, row) {
                // Format the date using 'F j, Y' format
                if (type === 'display' || type === 'filter') {
                    return data ? new Date(data).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : '';
                }
                return data;
            }
        },
        {
            data: 'date_finished',
            name: 'date_finished',
            title: 'Date Finished',
            render: function(data, type, row) {
                // Format the date using 'F j, Y' format
                if (type === 'display' || type === 'filter') {
                    return data ? new Date(data).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : '';
                }
                return data;
            }
        },
        { data: 'sy', name: 'sy', title: 'SY', width: '100px', },
        {
            data: 'average',
            name: 'average',
            title: 'Trainer (Grade)',
            render: function(data, type, row) {
                return data ? parseFloat(data).toFixed(2) : '0.00'; // Ensures two decimal places
            }
        },
        { data: 'remarks', name: 'remarks', title: 'Trainer (Remarks)', width: '100px', },
        {
            data: 'average_ass',
            name: 'average_ass',
            title: 'Assessor (Grade)',
            render: function(data, type, row) {
                return data ? parseFloat(data).toFixed(2) : '0.00'; // Ensures two decimal places
            }
        },
        {
            data: 'remarks2',
            name: 'remarks2',
            title: 'Assessor (Remarks)',
            width: '100px',
            render: function(data, type, row) {
                var avg = parseFloat(row.average_ass).toFixed(2);
                if (!isNaN(avg)) {
                    return row.remarks;
                }else{
                    return '';
                }
            }
        }

        /* {
            data: null,
            title: 'Actions',
            sortable:false,
            render: function(data, type, row) {
                    return `
                    <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="javascript:void(0)" class="table-action view_enrolled_grades" data-id="${data.id}" data-modal-title="${data.qual_description}" data-modal-date="${data.date_started} to ${data.date_finished}"  title="View Grades">
                                <i class="la la-eye"></i>
                            </a>
                        </div>
                    </div>
                    `;

            }
        } */

    ];
    var student_colDefs = [
        { width: '10px', targets: [0] },
        { width: '80px', targets: [1] },
        { width: '80px', targets: [2] },
        { width: '100px', targets: [3] },
        { width: '30px', targets: [4] },
        { width: '50px', targets: [5] },
        { width: '50px', targets: [6] },
        { width: '50px', targets: [7] },
        { width: '120px', targets: [8] },
        { width: '120px', targets: [9] },
        { width: '100px', targets: [10] },
        { width: '50px', targets: [11] },

    ];
    var table = $('#enrolled-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/student/enrolled',
        columnDefs:enrolled_colDefs,
        order: [[0, 'asc']],
        columns: enrolled_cols
    });

    var student_cols = [
        { data: null, sortable:false, name: 'id', title: '',
            render: function(data, type, row) {
                var number = KTUtil.getRandomInt(1, 10);
                var gender = (row.profile && row.profile.gender) || row.gender || '';
                var normalizedGender = String(gender).trim().toLowerCase();

                    var avatarsGirl = {
                        1: {'file': '002-girl.svg'},
                        2: {'file': '003-girl-1.svg'},
                        3: {'file': '006-girl-3.svg'},
                        4: {'file': '012-girl-5.svg'},
                        5: {'file': '013-girl-6.svg'},
                        6: {'file': '019-girl-10.svg'},
                        7: {'file': '020-girl-11.svg'},
                        8: {'file': '030-girl-17.svg'},
                        9: {'file': '037-girl-20.svg'},
                        10: {'file': '039-girl-21.svg'}
                    };
                    var avatarsBoy = {
                        1: {'file': '001-boy.svg'},
                        2: {'file': '004-boy-1.svg'},
                        3: {'file': '011-boy-5.svg'},
                        4: {'file': '021-boy-8.svg'},
                        5: {'file': '032-boy-13.svg'},
                        6: {'file': '035-boy-15.svg'},
                        7: {'file': '040-boy-17.svg'},
                        8: {'file': '045-boy-20.svg'},
                        9: {'file': '049-boy-22.svg'},
                        10: {'file': '048-boy-21.svg'}
                    };

                    var user_img = '';
                    var profilePhoto = row.profile && row.profile.photo ? row.profile.photo : '';

                    if (['female', 'f'].includes(normalizedGender)) {
                        user_img = avatarsGirl[number].file;
                    } else {
                        user_img = avatarsBoy[number].file;
                    }
                    var avatar_image ='<img class="h-75 align-self-end list-photo" src="/assets/media/svg/avatars/' + user_img + '" alt="photo"/>';

                    if (profilePhoto) {
                        avatar_image = '<img class="h-75 align-self-end list-photo" src="'+profilePhoto+'" alt="photo"/>';
                    }

                    var output = '<div class="d-flex align-items-center">\
                        <div class="symbol symbol-50 symbol-sm flex-shrink-0">\
                            <div class="symbol-label">'+avatar_image+'</div>\
                        </div>\
                    </div>';

                    return output;
            }
        },

        { data: 'fname', name: 'fname', title: 'FIRST NAME'},
        { data: 'lname', name: 'lname', title: 'LAST NAME' },
        { data: 'mname', name: 'mname', title: 'MIDDLE NAME',},
        { data: 'ext', name: 'ext', title: 'Ext',},
        { data: 'email', name: 'email', title: 'EMAIL' },
        { data: 'profile.mobile', name: 'profile.mobile', title: 'MOBILE',
            render: function(data, type, row) {
                return "+63"+data;
            }
        },
        { data: 'profile.gender', name: 'profile.gender', title: 'GENDER' },
        { data: 'profile.civil_status', name: 'profile.civil_status', title: 'CIVIL STATUS' },
        {
            data: 'profile.birthdate',
            name: 'profile.birthdate',
            title: 'BIRTHDATE',
            render: function(data, type, row) {
                // Format the date using 'F j, Y' format
                if (type === 'display' || type === 'filter') {
                    return data ? new Date(data).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : '';
                }
                return data;
            }
        },
        {
            data: 'status',
            name: 'status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                    var id = row.id;
                    if (data === 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                    } else if (data === 0) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span><a/>';
                    }else if (data === 4) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning" id="not-verified-'+id+'">Not Verified</span><a/>';
                    }
                }
                return data;
            }
        },{
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                if (data.roles === "assessor") {
                    return ''; // No action buttons for "assessor"
                }else{
                var status = "Activate";
                if(data.status ==1){
                    status = "Deactivate"
                }
                return `
                <div id="table-action">
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                        <a href="/admin/student/schedules/${data.id}" class="table-action"  title="View Enrolled Qualifications">
                            <i class="la la-list text-success icon-lg" ></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                        <a href="/admin/student/enrolled-subjects/${data.id}" class="table-action"  title="View Enrolled Subjects">
                            <i class="far fa-clipboard text-success icon-lg" ></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Credited Subjects">
                        <a href="javascript:void(0)" class="table-action view-credited-subjects" data-student-id="${data.id}" data-student-name="${data.fname} ${data.lname}" title="View Credited Subjects">
                            <i class="fas fa-certificate text-info icon-lg" ></i>
                        </a>
                    </div>
                    <div class="" data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Student">
                        <a href="/admin/student/${data.id}" class="table-action" title="Edit Student" aria-label="Edit student">
                            <i class="la la-edit icon-lg"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Reset Password">
                        <a href="javascript:void(0)" title="Reset Password to Last Name" data-id="${data.id}" data-lname="${data.lname}" class="reset_password_action">
                            <i class="la la-key text-warning icon-lg"></i>
                        </a>
                    </div>
                    ${data.status == 0 || data.status ==1 ? `
                    <div data-toggle="tooltip" title="">
                        <a href="javascript:void(0)" title="${status} Student" id="${data.id}" status="${data.status}" class="trash_action">
                            <i class="la la-trash icon-lg"></i>
                        </a>
                    </div>
                    ` : ''}
                </div>
                `;
            }

            }
        }

        // Add more columns as needed
    ];


    var table = $('#student-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/students',
        columnDefs:student_colDefs,
        order: [[1, 'asc']],
        columns: student_cols
    });

    //filter status
    $('#status_filter').on('change',function(){
        reload_table('#student-table','students/'+$(this).val());
    });


    function getCurrentTime() {
        const now = Date.now();
        const performanceTime = performance.now();
        const accurateTimestamp = now + performanceTime % 1000;

        const dateObj = new Date(accurateTimestamp);
        const hours = dateObj.getHours();
        const minutes = dateObj.getMinutes();
        const seconds = dateObj.getSeconds();

        const amPm = hours >= 12 ? 'PM' : 'AM';
        const formattedHours = hours % 12 || 12;

        const formattedTime = `${padZero(formattedHours)}:${padZero(minutes)} ${amPm}`;
        (async () => {
          const timeElement = document.getElementById('current-time');
          if (timeElement) {
            const formated_date = await formatAndSetDate(now);
            timeElement.textContent = formated_date + " " + formattedTime;
          }
        })();
    }
    function padZero(value) {
        return value.toString().padStart(2, '0');
      }
      async function formatAndSetDate(now) {
        return new Promise((resolve) => {
        const formated_date = new Date(now).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        resolve(formated_date);
        });
    }
    function requestForm(){

        var row="";
        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/student/request_document',
            data:{
                doc_type: $('#doc_type').val(),
                purpose: $('#purpose').val()
            },
            success:function(res){
                $("#requestDocumentSubmit").html("Submit").fadeIn("slow");
                if( res.status == "success" ){
                    $("#purpose").val("");
                     toastr.success(res.message);
                    setTimeout(function(){
                        $('.modal-header .close').trigger('click');
                    }, 3000)
                }

            }, error:function(err){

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
                row += ERR;
                toastr.error(row);
                $("#requestDocumentSubmit").html("Submit").fadeIn("slow");
            }
        });
    }

    $("#requestDocumentSubmit").click(function(){
        $("#request-document-form").submit();
    });

        $("#request-document-form").submit(function (e) {

            e.preventDefault();
            toastr.clear();

            $('#requestDocumentSubmit').html("Processing...");
            var form = $(this)[0];
            if (form.checkValidity()) {
                requestForm();
            } else {
                form.reportValidity();

                $(this).find('input:invalid').addClass('invalid-input');
                $("#requestDocumentSubmit").html("Submit").fadeIn("slow");
            }
        });





    //datatable for requested documents=====================================================================
    var requested_docs_colDefs = [
        { width: '30px', targets: [0] },
        { width: '100px', targets: [1] },
        { width: '300px', targets: [2] },
        { width: '80px', targets: [3] },
        { width: '80px', targets: [4] },
        { width: '60px', targets: [5] },
        { width: '60px', targets: [6] }
    ];
    var requested_docs_cols = [
        {
            data: null,
            title: '#', // Column header for the row count
            render: function (data, type, row, meta) {
                // Calculate the row count and display it
                return meta.row + 1;
            }
        },
        { data: 'doc_type', name: 'doc_type', title: 'Document'},
        { data: 'purpose', name: 'purpose', title: 'Purpose' },
        { data: 'created_at', name: 'created_at', title: 'Requested' },
        { data: 'date_claim', name: 'date_claim', title: 'Claim' },
        {
            data: 'status',
            name: 'status',
            title: 'STATUS',
            render: function(data, type, row) {

                    // Check the status value and render the appropriate button
                    var id = row.id;
                    if (row.status == 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning" id="active-'+id+'" >Pending</span></a>';
                    } else if (row.status == 0) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Disapproved</span><a/>';
                    }else if (row.status == 2) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="not-verified-'+id+'">Approved</span><a/>';
                    }else if (row.status == 3) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="not-verified-'+id+'">Claimed</span><a/>';
                    }

            }
        },{
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(row.status == 1){
                    status = "Cancel"
                }
                if(row.status == 1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Request">
                            <button
                            data-id = "${data.id}"
                            data-doc-type = "${data.doc_type}"
                            data-purpose= "${data.purpose}"
                            style="border:none" class="editRequestDocumentModal table-action" title="Edit Request" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </button>
                        </div>


                    </div>
                    `;
                }else if(row.status == 0){
                    return `
                    `;
                }else if(row.status == 2){
                    return `
                    `;
                }else if(row.status == 3){
                    return `
                    `;
                }
            }
        }
        // Add more columns as needed
    ];
    var table_requested_documents = $('#requested-docs-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/requested-docs-datatables/'+$('#user').val(),
        columnDefs:requested_docs_colDefs,
        order: [[1, 'asc']],
        columns: requested_docs_cols
    });
    //datatable for requested documents=====================================================================

    //show edit request document modal
    $('#requested-docs-table').on('click', '.editRequestDocumentModal', function() {
        $('#edoc_type').val($(this)[0].getAttribute('data-doc-type'));
        $('#epurpose').val($(this)[0].getAttribute('data-purpose'));
        $('#eID').val($(this)[0].getAttribute('data-id'));
        setTimeout(function(){
            $('#editRequestDocModal').modal('show');
        }, 200)
    });
    //show edit request document modal

    //edit requested document
    $("#editrequestDocumentSubmit").click(function(){
        $("#edit-request-document-form").submit();
    });
    $("#edit-request-document-form").submit(function (e) {
        e.preventDefault();
        toastr.clear();
        $('#editrequestDocumentSubmit').html("Processing...");
        var form = $(this)[0];

        if (form.checkValidity() ) {
            editrequestDocumentSubmit();
        } else {
            form.reportValidity();

            $("#editrequestDocumentSubmit").html("Save").fadeIn("slow");
            setTimeout(function () {
            $("#edit-request-document-form input").removeClass('invalid-input');
            }, 2000);

        }
    });


    function editrequestDocumentSubmit(){
        var row="";
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
        var user = $('#user').val();

        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/student/save-changes-requested-documents',
            data:{
                doc_type: $('#edoc_type').val(),
                purpose: $('#epurpose').val(),
                id: $('#eID').val()
            },
            success:function(res){
                $("#editrequestDocumentSubmit").html("Save").fadeIn("slow");
                if( res.status == "success" ){
                    $('#requested-docs-table').DataTable().destroy();
                    $('#requested-docs-table').hide();
                    toastr.success(res.message);
                    setTimeout(function(){
                        reload_table2('#requested-docs-table','requested-docs-datatables/'+user, requested_docs_colDefs, requested_docs_cols, table_requested_documents, 1,"ASC");
                        //reload_table('#requested-docs-table','/requested-docs-datatables/'+user);
                        $('.modal-header .close').trigger('click');
                    }, 200)
                }

            }, error:function(err){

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
                row += ERR;
                toastr.error(row);
                $("#editrequestDocumentSubmit").html("Save").fadeIn("slow");
            }
        });
    }
    //edit requested document

    //Activate/Deactivate
    $('#student-table').on('click', '.trash_action', function(e) {
        var status =  $(this).attr('status');
        var id =  $(this).attr('id');
        const name = $(this).closest('tr').find('.view-credited-subjects').attr('data-student-name');
        const active = status === '1';
        const action = active ? 'Deactivate' : 'Activate';
        studentConfirm(action + ' ' + name + '?',
            active ? 'This disables the student account and keeps academic records.' : 'This restores access to the student account.',
            action, 'Cancel', active).then(function(confirmed) {
            if (confirmed) {
                $.ajax({
                    type:'GET',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:  baseUrlAction()+'/admin/update-status/'+id+'/'+status,
                    success:function(resp){

                        Swal.fire({
                            title: "Student successfully updated!",
                            text: "Updating list...",
                            icon: "success",
                            timer: 2000,
                            onOpen: function() {
                                Swal.showLoading()
                            }
                        }).then(function(result) {
                            if (result.dismiss === "timer") {
                                jQuery('#status_filter').val("");
                                reload_table('#student-table','students');
                            }
                        })
                    }, error:function(){
                        toastr.error('Unable to update the student account. Please try again.');
                    },
                });

            }
        });
    });

    // Reset student password
    $('#student-table').on('click', '.reset_password_action', function(e) {
        var studentId = $(this).attr('data-id');
        var lastName = $(this).attr('data-lname');

        studentConfirm('Reset password?', 'Reset the password to the student’s last name (' + lastName + ').',
            'Reset password').then(function(confirmed) {
            if (confirmed) {
                $.ajax({
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: baseUrlAction() + '/admin/reset-student-password',
                    data: {
                        student_id: studentId,
                        new_password: lastName
                    },
                    success: function(resp) {
                        Swal.fire({
                            title: "Password Reset!",
                            text: "The student's password has been reset to: " + lastName,
                            icon: "success",
                            timer: 3000
                        });
                    },
                    error: function(err) {

                        Swal.fire({
                            title: "Error!",
                            text: "Failed to reset password. Please try again.",
                            icon: "error"
                        });
                    }
                });
            }
        });
    });

    //reload table after add/updates
    function reload_table(tableid, url) {
          table.destroy();
        $(tableid).hide();


        setTimeout(function(){
            table = $(tableid).DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/'+url,
            columnDefs:student_colDefs,
            order: [[1, 'asc']],
            columns: student_cols
        });
            $(tableid).fadeIn('slow');
        },500);
    }

    function reload_table2(tableid, url, colDefs, cols, table, sortedColumn, arrangement) {
        var newTable;
        var currentTable = $(tableid).DataTable();
        var currentPage = currentTable.page();
        var currentSearch = currentTable.search();

        // Check if DataTable already exists
        if ($.fn.DataTable.isDataTable(tableid)) {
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

    //datatable for student enrolled subjects schedule================================================
    function percentToGrade(percent) {
        let equivalent = "-";
        let indication = "-";

        if (percent === 1000) {
            equivalent = 0;
            indication = "Incomplete";
        } else if (percent >= 95 && percent <= 100) {
            equivalent = 1.0;
            indication = "Excellent";
        } else if (percent === 94) {
            equivalent = 1.1;
            indication = "Very Good";
        } else if (percent === 93) {
            equivalent = 1.2;
            indication = "Very Good";
        } else if (percent === 92) {
            equivalent = 1.3;
            indication = "Very Good";
        } else if (percent === 91) {
            equivalent = 1.4;
            indication = "Very Good";
        } else if (percent === 90) {
            equivalent = 1.5;
            indication = "Very Good";
        } else if (percent === 89) {
            equivalent = 1.6;
            indication = "Good";
        } else if (percent === 88) {
            equivalent = 1.7;
            indication = "Good";
        } else if (percent === 87) {
            equivalent = 1.8;
            indication = "Good";
        } else if (percent === 86) {
            equivalent = 1.9;
            indication = "Good";
        } else if (percent === 85) {
            equivalent = 2.0;
            indication = "Good";
        } else if (percent === 84) {
            equivalent = 2.1;
            indication = "Fair";
        } else if (percent === 83) {
            equivalent = 2.2;
            indication = "Fair";
        } else if (percent === 82) {
            equivalent = 2.3;
            indication = "Fair";
        } else if (percent === 81) {
            equivalent = 2.4;
            indication = "Fair";
        } else if (percent === 80) {
            equivalent = 2.5;
            indication = "Fair";
        } else if (percent === 79) {
            equivalent = 2.6;
            indication = "Passed";
        } else if (percent === 78) {
            equivalent = 2.7;
            indication = "Passed";
        } else if (percent === 77) {
            equivalent = 2.8;
            indication = "Passed";
        } else if (percent === 76) {
            equivalent = 2.9;
            indication = "Passed";
        } else if (percent === 75) {
            equivalent = 3.0;
            indication = "Passed";
        } else if (percent < 75 && percent !== 0) {
            equivalent = 5.0;
        }
    }

    // ========== CREDITED SUBJECTS FUNCTIONALITY ==========
    var currentStudentId = null;
    var currentCreditedSubjectId = null;

    // Open credited subjects modal
    $(document).on('click', '.view-credited-subjects', function() {
        currentStudentId = $(this).data('student-id');
        var studentName = $(this).data('student-name');
        $('#credited_student_name').text(studentName);
        $('#creditedSubjectsModal').modal('show');
        loadCreditedSubjects(currentStudentId);
    });

    // Load credited subjects for a student
    function loadCreditedSubjects(studentId) {
        $.ajax({
            type: 'get',
            url: baseUrlAction() + '/admin/student/credited-subjects/' + studentId,
            success: function(response) {
                var tbody = $('#creditedSubjectsTableBody');
                tbody.empty();

                if (response.data && response.data.length > 0) {
                    $.each(response.data, function(index, item) {
                        const escape = value => $('<div>').text(value ?? '').html().replace(/"/g, '&quot;');
                        var row = `
                            <tr>
                                <td>${escape(item.subj_code || '')}</td>
                                <td>${escape(item.subj_description || '')}</td>
                                <td>${item.grade || ''}</td>
                                <td>${escape(item.source || '-')}</td>
                                <td>${escape(item.semester || '-')}</td>
                                <td>${escape(item.sy || '-')}</td>
                                <td>${escape(item.remarks || '-')}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-credited-subject"
                                        data-id="${item.id}"
                                        data-subject-id="${item.subjectID}"
                                        data-grade="${item.grade}"
                                        data-source="${escape(item.source || '')}"
                                        data-semester="${escape(item.semester || '')}"
                                        data-sy="${escape(item.sy || '')}"
                                        data-remarks="${escape(item.remarks || '')}">
                                        <i class="la la-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-credited-subject"
                                        data-id="${item.id}">
                                        <i class="la la-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        `;
                        tbody.append(row);
                    });
                } else {
                    tbody.append('<tr><td colspan="8" class="text-center">No credited subjects found</td></tr>');
                }
            },
            error: function(err) {

                toastr.error('Error loading credited subjects');
            }
        });
    }

    // Open add/edit modal
    $('#addCreditedSubjectBtn').click(function() {
        currentCreditedSubjectId = null;
        $('#addEditCreditedSubjectModalLabel').text('Add Credited Subject');
        $('#credited_student_id').val(currentStudentId);
        $('#addEditCreditedSubjectForm')[0].reset();
        $('#credited_subject_id').val('');
        loadSubjectsForSelect();
        $('#addEditCreditedSubjectModal').modal('show');
    });

    // Edit credited subject
    $(document).on('click', '.edit-credited-subject', function() {
        currentCreditedSubjectId = $(this).data('id');
        $('#addEditCreditedSubjectModalLabel').text('Edit Credited Subject');
        $('#credited_student_id').val(currentStudentId);
        $('#credited_subject_id').val(currentCreditedSubjectId);
        $('#credited_subject_select').val($(this).data('subject-id'));
        $('#credited_grade').val($(this).data('grade'));
        $('#credited_source').val($(this).data('source'));
        $('#credited_semester').val($(this).data('semester'));
        $('#credited_sy').val($(this).data('sy'));
        $('#credited_remarks').val($(this).data('remarks'));
        loadSubjectsForSelect();
        $('#addEditCreditedSubjectModal').modal('show');
    });

    // Load subjects for select dropdown
    function loadSubjectsForSelect() {
        $.ajax({
            type: 'get',
            url: baseUrlAction() + '/list-subjects',
            success: function(data) {
                $('#credited_subject_select').empty().append('<option value="">Select Subject</option>');
                if (data && data.length > 0) {
                    $.each(data, function(key, value) {
                        var name = value.subj_code + ' - ' + value.subj_description;
                        $('#credited_subject_select').append($('<option>', { value: value.id, text: name }));
                    });
                }
            },
            error: function(err) {

            }
        });
    }

    // Save credited subject
    $('#saveCreditedSubjectBtn').click(function() {
        var form = $('#addEditCreditedSubjectForm')[0];
        if (form.checkValidity()) {
            var isEdit = currentCreditedSubjectId !== null;
            var url = isEdit
                ? baseUrlAction() + '/admin/student/credited-subjects/' + currentCreditedSubjectId
                : baseUrlAction() + '/admin/student/credited-subjects';
            var method = isEdit ? 'PUT' : 'POST';

            $.ajax({
                type: method,
                url: url,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: {
                    user_id: $('#credited_student_id').val(),
                    subjectID: $('#credited_subject_select').val(),
                    grade: $('#credited_grade').val(),
                    source: $('#credited_source').val(),
                    semester: $('#credited_semester').val(),
                    sy: $('#credited_sy').val(),
                    remarks: $('#credited_remarks').val(),
                },
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success(response.message);
                        $('#addEditCreditedSubjectModal').modal('hide');
                        loadCreditedSubjects(currentStudentId);
                    } else {
                        toastr.error(response.message || 'Error saving credited subject');
                    }
                },
                error: function(err) {

                    var errorMsg = 'Error saving credited subject';
                    if (err.responseJSON && err.responseJSON.message) {
                        errorMsg = err.responseJSON.message;
                    }
                    toastr.error(errorMsg);
                }
            });
        } else {
            form.reportValidity();
        }
    });

    // Delete credited subject
    $(document).on('click', '.delete-credited-subject', async function() {
        const code = $(this).closest('tr').find('td:first').text();
        if (await studentConfirm('Remove credit for ' + code + '?', 'This removes the subject from the active credits for ' + $('#credited_student_name').text() + '.', 'Remove credit')) {
            var id = $(this).data('id');
            $.ajax({
                type: 'DELETE',
                url: baseUrlAction() + '/admin/student/credited-subjects/' + id,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success(response.message);
                        loadCreditedSubjects(currentStudentId);
                    } else {
                        toastr.error(response.message || 'Error deleting credited subject');
                    }
                },
                error: function(err) {

                    toastr.error('Error deleting credited subject');
                }
            });
        }
    });

    // Column widths - adjusted for new column count (0..7)
    var studentEnrolledSubjects_colDefs = [
        { width: '50px', targets: [0] },  // #
        { width: '80px', targets: [1] },  // Code
        { width: '20px', targets: [2] },  // Description (you may adjust)
        { width: '30px', targets: [3] },  // Semester
        { width: '30px', targets: [4] },  // SY
        { width: '20px', targets: [5] },  // Trainer
        { width: '60px', targets: [6] },  // Grade (bigger so multi-line fits)
        { width: '80px', targets: [7] }  // STATUS
    ];

    var studentEnrolledSubjects_cols = [
        {
            data: null,
            title: '#',
            render: function (data, type, row, meta) {
                return meta.row + 1;
            }
        },
        { data: 'subj_code', name: 'subj_code', title: 'Code' },
        { data: 'subj_description', name: 'subj_description', title: 'Description' },
        { data: 'adv_semester', name: 'adv_semester', title: 'Semester' },
        { data: 'adv_sy', name: 'adv_sy', title: 'SY' },
        { data: 'fullname', name: 'fullname', title: 'Trainer' },
        // GRADE column: shows numeric grade + equivalent + indication
        {
            data: 'grade',
            name: 'grade',
            title: 'Grade',
            render: function(data, type, row) {
                // Now get equivalent & indication from numeric grade
                var gradeValue = parseFloat(row.grade);
                var map = percentToGrade(gradeValue);
                var equivalent = (map.equivalent).toFixed(1);
                var indication = map.indication;
                if(gradeValue === 1000){ gradeValue = 'INC'; equivalent = '-'; }
                return `
                    <div style="line-height:1.1;">
                        <div><strong>${gradeValue}</strong></div>
                        <div style="font-size:0.85em;"><em>${equivalent}</em></div>
                        <div style="font-size:0.85em;">${indication}</div>
                    </div>
                `;
            }
        },
        {
            data: 'status',
            name: 'status',
            title: 'STATUS',
            render: function(data, type, row) {
                var idstat = row.status;
                var id = row.id || '';
                if (idstat == 1) {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-success">Active</span>';
                } else {
                    return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Inactive</span>';
                }
            }
        }
    ];
    // Get the URL and extract the value after the last slash
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop(); // This will give you the "1" in your example URL
    var id2= $('#user').val();

    if ($.fn.DataTable.isDataTable('#studentEnrolledSubjects-tables')) {
        $('#studentEnrolledSubjects-tables').DataTable().destroy();
    }
    var tableEnrolledSubjects_student = $('#studentEnrolledSubjects-tables').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: {
            url: baseUrlAction() + '/student/enrolled-subjects',
            data: function(d) {
                d.user_id = id2;
            }
        },
        columnDefs: studentEnrolledSubjects_colDefs,
        order: [[3, 'desc']],
        columns: studentEnrolledSubjects_cols,
        // Recalculate average of grades > 0 on every draw (current page)
        drawCallback: function(settings) {
            var api = this.api();
            var data = api.rows({ page: 'current' }).data();

            let total = 0;
            let count = 0;

            data.each(function(row) {
                let g = parseFloat(row.grade);
                if (!isNaN(g) && g > 0) {
                    total += g;
                    count++;
                }
            });

            let average = (count > 0) ? (total / count) : 0;
            let map = percentToGrade(average);

            let displayEquivalent = (map.equivalent === "-" ? "-" : map.equivalent.toFixed(1));
            let indication = map.indication;

            $("#avg-grade").html(`
                <strong>${average.toFixed(2)} %</strong><br>
                <em>Grade: ${displayEquivalent}</em><br>
                Remarks: ${indication}
            `);
        }
    });
    //datatable for student enrolled subjects schedule===================================================
});
