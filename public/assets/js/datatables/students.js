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

    var student_cols = [
        { data: null, sortable:false, name: 'id', title: '',
            render: function(data, type, row) {
                var number = KTUtil.getRandomInt(1, 10);
                    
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
                  
                    if (data.gender == 'Female') {
                        user_img = avatarsGirl[number].file;
                    } else {
                        user_img = avatarsBoy[number].file;
                    }
                    var avatar_image ='<img class="h-75 align-self-end list-photo" src="/assets/media/svg/avatars/' + user_img + '" alt="photo"/>';
                          
                    if(data.profile.photo !== null){
                        avatar_image = '<img class="h-75 align-self-end list-photo" src="'+data.photo+'" alt="photo"/>';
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
                var status = "Activate";
                if(data.status ==1){
                    status = "Deactivate"
                }
                return `
                <div id="table-action">
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                        <a href="/admin/student/grades/${data.id}" class="table-action"  title="View Grades">
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div class="editStudentModal" aria-label="${data.id}||${data.fname}||${data.mname}||${data.lname}||${data.gender}||${data.civil_status}||${data.birthdate}||${data.address}||${data.contact_no}||${data.email}" data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Student">
                        <button style="border:none" class="editStudentModal table-action" title="Edit Student" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit"></i>
                        </button>
                    </div>
                    ${data.status == 0 || data.status ==1 ? `
                    <div data-toggle="tooltip" title="">
                        <a href="javascript:void(0)" title="${status} Student" id="${data.id}" status="${data.status}" class="trash_action">
                            <i class="la la-trash"></i>
                        </a>
                    </div>
                    ` : ''}
                </div>
                `;
                
                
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
    
    //show edit students modal
    $('#student-table').on('click', '.editStudentModal', function() {
        var details = $(this).attr('aria-label');
        setTimeout(function(){
        if(details!=undefined){
            var currenDetails = details.split("||");
            $('#eid').val(currenDetails[0]);
            $('#efname').val(currenDetails[1]);
            $('#emname').val((currenDetails[2] !='null')?currenDetails[2]:'');
            $('#elname').val(currenDetails[3]);
            $('#egender').val(currenDetails[4]).attr("selected", "selected");
            $('#ecivil_status').val(currenDetails[5]).attr("selected", "selected");
            $('#ebdate').val(currenDetails[6]);
            $('#eaddress').html(currenDetails[7]);
            $('#emobile').val(currenDetails[8]);
            $('#eemail').val(currenDetails[9]);
            $('#editStudentModalForm').modal('show');
        }
    }, 200)
        
    })

   
    //Add New Student 
    $("#addNewStudent").click(function(){
        $("#addNewStudent").html("Processing...");
        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/add-new-student-details',
            data:{
                fname: $('#fname').val(),
                mname: $('#mname').val(),
                lname: $('#lname').val(),
                email: $('#email').val(),
                mobile: $('#mobile').val(),
                gender: $('#gender').val(),
                civil_status: $('#civil_status').val(),
                bday: $('#bdate').val(),
                address: $('#address').val()
            },
            success:function(resp){
                var row="";
                if( $.trim(resp) == "true" ){
                    row += error_alert("New user details has been added","success");
                    setTimeout(function(){
                        $('#fname').val("");
                        $('#mname').val("");
                        $('#lname').val("");
                        $('#email').val("");
                        $('#mobile').val("");
                        $('#address').val("");
                        $('#student-table').hide();

                        reload_table('#student-table','students');

                        $(".alert-area-display").fadeOut('slow');
                        $('.modal-header .close').trigger('click');
                    }, 3000)
                }else if( $.trim(resp) =="false" ){
                    console.log("Not Added");
                }else{
                    count=0;
                        ERR="";
                        for(var a=0; a<resp.length; a++ ){
                            ERR +='<li>' + resp[a] +'</li>';
                        }
                        row += error_alert(ERR,"warning");
                } 
                setTimeout(function(){
                    $(".alert-area-display").html(row).fadeIn('slow');
                    $("#addNewStudent").html("Submit").fadeIn("slow");
                }, 500);
            }, error:function(err){
                alert(err.responseJSON.message);
                console.log(err);
            }
        }); 
    });

   
    //Edit Student (Save Changes)
    $("#editStudent").click(function(){
        $("#editStudent").html("Processing...");
        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/edit-student-details',
            data:{
                sid: $('#eid').val(),
                fname: $('#efname').val(),
                mname: $('#emname').val(),
                lname: $('#elname').val(),
                mobile: $('#emobile').val(),
                gender: $('#egender').val(),
                civil_status: $('#ecivil_status').val(),
                bday: $('#ebdate').val(),
                address: $('#eaddress').val()
            },
            success:function(resp){
                console.log(resp);
                var row="";
                if( $.trim(resp) == "true" ){
                    row += error_alert("Student details has been updated","success");
                    setTimeout(function(){
                        reload_table('#student-table','students');

                        $(".alert-area-display").fadeOut('slow');
                        $('.modal-header .close').trigger('click');
                    }, 3000)
                }else if( $.trim(resp) =="false" ){
                    console.log("Not Added");
                }else{
                    count=0;
                        ERR="";
                        for(var a=0; a<resp.length; a++ ){
                            ERR +='<li>' + resp[a] +'</li>';
                        }
                        row += error_alert(ERR,"warning");
                } 
                setTimeout(function(){
                    $(".alert-area-display").html(row).fadeIn('slow');
                    $("#editStudent").html("Save Changes").fadeIn("slow");
                }, 500);
            }, error:function(err){
                alert(err.responseJSON.message);
                console.log(err);
            }
        }); 
    });

    //Activate/Deactivate
    $('#student-table').on('click', '.trash_action', function(e) {
        var status =  $(this).attr('status');
        var id =  $(this).attr('id');
        Swal.fire({
            title: "Are you sure want to "+$(this).attr('title')+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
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
                    }, error:function(err){
                        console.log(err);
                       
                    },
                });
                
            }
        });
    });

    //reload table after add/updates
    function reload_table(tableid, url) {
        $(tableid).hide();
        table.destroy();
        table = $(tableid).DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/'+url,
            columnDefs:student_colDefs,
            order: [[1, 'asc']],
            columns: student_cols
        });
        setTimeout(function(){
            $(tableid).fadeIn('slow');
        },300);
    }
});
