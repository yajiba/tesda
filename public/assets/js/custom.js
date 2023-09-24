$(function() {
    //datatable for diploma=====================================================================
    var diploma_colDefs = [
        { width: '40px', targets: [0] },
        { width: '190px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '20px', targets: [3] },
    ];
    var diploma_cols = [
        { data: 'name', name: 'name', title: 'Diploma'},
        { data: 'description', name: 'description', title: 'Description' },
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
                        <a href="/admin/diploma/prospectus/${data.id}" class="table-action"  title="View Prospectus" >
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Diploma">
                        <button style="border:none" 
                            data-id = "${data.id}"
                            data-name = "${data.name}"
                            data-description = "${data.description}" 
                            class="editDiplomaModal table-action" title="Edit Diploma" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit"></i>
                        </button>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="javascript:void(0)" title="${status} Dimploma" id="${data.id}" status="${data.status}" class="trash_action">
                            <i class="la la-trash"></i>
                        </a>
                    </div>
                </div>   
                `;  
            }
        }
        // Add more columns as needed
    ];
    var table_diploma = $('#diploma-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/diploma',
        columnDefs:diploma_colDefs,
        order: [[1, 'asc']],
        columns: diploma_cols
    });
    //datatable for diploma=====================================================================

    //datatable for subject=====================================================================
    var subject_colDefs = [
        { width: '10px', targets: [0] },
        { width: '220px', targets: [1] },
        { width: '30px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '20px', targets: [4] },
    ];
    var subject_cols = [
        { data: 'subj_code', name: 'subj_code', title: 'Code'},
        { data: 'subj_description', name: 'subj_description', title: 'Description' },
        { data: 'units', name: 'units', title: 'Units' },
        {
            data: 'subj_status',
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
                        <a href="/admin/diploma/prospectus/${data.id}" class="table-action"  title="View Prospectus" >
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Subject">
                        <button 
                        data-id = "${data.id}"
                        data-code = "${data.subj_code}"
                        data-units = "${data.units}"
                        data-description = "${data.subj_description}" 
                        style="border:none" class="editSubjectModal table-action" title="Edit Diploma" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit"></i>
                        </button>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="javascript:void(0)" title="${status} Dimploma" id="${data.id}" status="${data.subj_status}" class="trash_action">
                            <i class="la la-trash"></i>
                        </a>
                    </div>
                </div>   
                `;  
            }
        }
        // Add more columns as needed
    ];
    var table_subject = $('#subject-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/subject',
        columnDefs:subject_colDefs,
        order: [[1, 'asc']],
        columns: subject_cols
    });
    //datatable for subject=====================================================================

    //datatable for qualification===============================================================
    var qualification_colDefs = [
        { width: '220px', targets: [0] },
        { width: '100px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '20px', targets: [4] },
    ];
    var qualification_cols = [
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'qual_code', name: 'qual_code', title: 'Code' },
        { data: 'nc_type', name: 'nc_type', title: 'NC Type'},
        {
            data: 'qual_status',
            name: 'qual_status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                    var id = row.id;
                    if (data === 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                    } else if (data === 0) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span><a/>';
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
                        <a href="/admin/diploma/prospectus/${data.id}" class="table-action"  title="View Prospectus" >
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Subject">
                        <button 
                        data-id = "${data.id}"
                        data-code = "${data.qual_code}"
                        data-description = "${data.qual_description}"
                        data-status = "${data.qual_status}"
                        data-nc = "${data.nc_type}" 
                        style="border:none" class="editQualificationModal table-action" title="Edit Qualification" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit"></i>
                        </button>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="javascript:void(0)" title="${status} Dimploma" id="${data.id}" status="${data.qual_status}" class="trash_action">
                            <i class="la la-trash"></i>
                        </a>
                    </div>
                </div>   
                `;  
            }
        }
        // Add more columns as needed
    ];
    var table_qualification = $('#qualification-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/qualification',
        columnDefs:qualification_colDefs,
        order: [[1, 'asc']],
        columns: qualification_cols
    });
    //datatable for qualification================================================================

    //datatable for trainer================================================================
    var trainer_colDefs = [
        { width: '50px', targets: [0] },
        { width: '50px', targets: [1] },
        { width: '50px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '30px', targets: [5] },
    ];
    var trainer_cols = [
        { data: 't_fname', name: 't_fname', title: 'First Name' },
        { data: 't_mname', name: 't_mname', title: 'Middle Name' },
        { data: 't_lname', name: 't_lname', title: 'Last Name' },
        { data: 't_email', name: 't_email', title: 'Email' },
        {
            data: 't_status',
            name: 't_status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                    var id = row.id;
                    if (data === 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                    } else if (data === 0) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Inactive</span><a/>';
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
                        <a href="/admin/diploma/prospectus/${data.id}" class="table-action"  title="View Prospectus" >
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Subject">
                        <button 
                        data-id = "${data.id}"
                        data-fname = "${data.t_fname}"
                        data-mname = "${data.t_mname}"
                        data-lname = "${data.t_lname}"
                        data-email = "${data.t_email}"
                        data-status = "${data.t_status}"
                        style="border:none" class="editTrainerModal table-action" title="Edit Trainer" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit"></i>
                        </button>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="javascript:void(0)" title="${status} Dimploma" id="${data.id}" status="${data.t_status}" class="trash_action">
                            <i class="la la-trash"></i>
                        </a>
                    </div>
                </div>   
                `;  
            }
        }
        // Add more columns as needed
    ];
    var table_trainer = $('#trainer-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/trainer',
        columnDefs: trainer_colDefs,
        order: [[1, 'asc']],
        columns: trainer_cols
    });
    //datatable for trainer================================================================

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
    $('.region').ph_locations({'location_type': 'regions'});
    $('.province').ph_locations({'location_type': 'provinces'});
    $('.city').ph_locations({'location_type': 'cities'});
    $('.barangay').ph_locations({'location_type': 'barangays'});

    $('#birth_region').ph_locations('fetch_list');
    $('#region').ph_locations('fetch_list');
    
    $('#birth_province').ph_locations('fetch_list', [{"region_code": 15}]);
    $('#province').ph_locations('fetch_list', [{"region_code": 15}]);

    $('#birth_city').ph_locations('fetch_list', [{"province_code": 1507}]);
    $('#city').ph_locations('fetch_list', [{"province_code": 1507}]);

    $('#barangay').ph_locations('fetch_list', [{"city_code": 150708}]);

    $('#birth_region').on('change', function(){ 
        var region_code = $(this).val();
        $('#birth_province').removeAttr('disabled');
        $('#birth_province').ph_locations('fetch_list', [{"region_code": region_code}]);
    });

    $('#birth_province').on('change', function(){ 
        var province_code = $(this).val();
        $('#birth_city').removeAttr('disabled');
        $('#birth_city').ph_locations( 'fetch_list', [{"province_code": province_code}]);
    });
    

    $('#region').on('change', function(){ 
        var region_code = $(this).val();
        $('#province').removeAttr('disabled');
        $('#province').ph_locations('fetch_list', [{"region_code": region_code}]);
    });

    $('#province').on('change', function(){ 
        var province_code = $(this).val();
        $('#city').removeAttr('disabled');
        $('#city').ph_locations( 'fetch_list', [{"province_code": province_code}]);
    });
    $('#city').on('change', function(){ 
        var city_code = $(this).val();
        $('#barangay').removeAttr('disabled');
        $('#barangay').ph_locations( 'fetch_list', [{"city_code": city_code}]);
    });
        
    $('.classification #classification-24').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.class_specify').fadeIn();
            $('#other_class').attr('required','required')
        } else {
            $('.class_specify').fadeOut();
            $('#other_class').removeAttr('required')
        }
    });

    $('.eclassification #eclassification-24').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.eclass_specify').fadeIn();
            $('#eother_class').attr('required','required')
        } else {
            $('.eclass_specify').fadeOut();
            $('#eother_class').removeAttr('required')
            $('#eother_class').val('')
        }
    });

    $('.subdocuments #subdocuments-17').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.doc_other').fadeIn();
            $('#doc_class').attr('required','required')
        } else {
            $('.doc_other').fadeOut();
            $('#doc_class').removeAttr('required');
            $('#doc_class').val('')
        }
    });
    $('.esubdocuments #esubdocuments-17').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.edoc_other').fadeIn();
            $('#edoc_class').attr('required','required')
        } else {
            $('.edoc_other').fadeOut();
            $('#edoc_class').removeAttr('required');
            $('#edoc_class').val('')
        }
    });
    $('.subdocuments #subdocuments-11').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.doc_tor').fadeIn();
            $('#tor_school').attr('required','required')
        } else {
            $('.doc_tor').fadeOut();
            $('#tor_school').removeAttr('required');
            $('#tor_school').val('')
        }
    });
    $('.esubdocuments #esubdocuments-11').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.edoc_tor').fadeIn();
            $('#etor_school').attr('required','required')
        } else {
            $('.edoc_tor').fadeOut();
            $('#etor_school').removeAttr('required');
            $('#etor_school').val('')
        }
    });
    $('.subdocuments #subdocuments-16').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.doc_note').fadeIn();
            $('#prom_note').attr('required','required')
        } else {
            $('.doc_note').fadeOut();
            $('#prom_note').removeAttr('required')
            $('#prom_note').val('')
        }
    });
    $('.esubdocuments #esubdocuments-16').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.edoc_note').fadeIn();
            $('#eprom_note').attr('required','required')
        } else {
            $('.edoc_note').fadeOut();
            $('#eprom_note').removeAttr('required')
            $('#eprom_note').val('')
        }
    });
    $('[data-toggle="tooltip"]').tooltip();
    getCurrentTime();
    setInterval(getCurrentTime, 1000);
    $('#export-pdf').click(function(){
        console.log("Generating PDF.....")
        const element = document.getElementById('student-table');
        // Choose the element and save the PDF for your user.
        html2pdf().from(element).save();
    });

    function updateProfileForm() {
       
        var row="";
        var $element = $('#photo');
        var backgroundImage = $element.css('background-image');
        var base64DataURI = backgroundImage.replace(/^url\(['"](.+)['"]\)/, '$1');

        var photo = base64DataURI;
        if(photo == 'none'){
            photo = "";
        }
       
        $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/profile/update',
            data:{
                photo: photo,
                fname: $('#fname').val(),
                mname: $('#mname').val(),
                lname: $('#lname').val(),
                contact_no: $('#mobile').val(),
                gender: $('#gender').val(),
                civil_status: $('#civil_status').val(),
                birthdate: $('#bdate').val(),
                address: $('#address').val()
            },
            success:function(resp){
                console.log(resp);
                if(resp.status == "success") {
                    row += error_alert(resp.message,"success");
                    $("#updateProfile").html("Save Changes").fadeIn("slow");
                    $(".alert-area-display").html(row).fadeIn('slow');
                }
                setTimeout(function(){
                    $(".alert-area-display").fadeOut('slow'); 
                }, 3000)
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
                $("#updateProfile").html("Save Changes").fadeIn("slow");
            },
        });
      
    }

    $("#update-profile").submit(function (e) {
        e.preventDefault();
        $('#updateProfile').html("Saving...");
      
        if ($(this)[0].checkValidity()) {
          updateProfileForm();
        } else {
          $(this)[0].reportValidity();
          $("#updateProfile").html("Save Changes").fadeIn("slow");
        }
    });

    
    function updateProfilePassword() {
        var row="";
        var newpass = $('#password').val();
        var confirm = $('#confirm-password').val();
        var current_password = $('#current-password').val();
        if(newpass !== confirm){
            ERR="<li>Password did not match!</li>";
            row += error_alert(ERR,"warning");
            $(".alert-area-display").html(row).fadeIn('slow');
            $("#updateProfilePassword").html("Submit").fadeIn("slow");
        }else {
            $.ajax({
                type:'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url:  baseUrlAction()+'/profile/update-profile-password',
                data:{
                    current_password: current_password,
                    password: confirm,
                    password_confirmation: confirm
                },
                success:function(resp){
                    console.log(resp);
                    if(resp.status == "success") {
                        $('#confirm-password').val("");
                        $('#current-password').val("");
                        $('#password').val("");
                        row += error_alert(resp.message,"success");
                        $("#updateProfilePassword").html("Save Changes").fadeIn("slow");
                        $(".alert-area-display").html(row).fadeIn('slow');
                    }
                    setTimeout(function(){
                        $(".alert-area-display").fadeOut('slow'); 
                    }, 3000)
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
                    $("#updateProfilePassword").html("Save Changes").fadeIn("slow");
                },
            });
            }
    }

    //Update Profile Password

    $("#update-password-form").submit(function (e) {
        e.preventDefault();
        $('#updateProfilePassword').html("Saving...");
        if ($(this)[0].checkValidity()) {
          updateProfilePassword();
        } else {
          $(this)[0].reportValidity();
          $('#updateProfilePassword').html("Save Changes");
        }
    });
   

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
      const formated_date = await formatAndSetDate(now);
      document.getElementById('current-time').textContent = formated_date + " " + formattedTime;
    })();
}
  
 function padZero(value) {
    return value.toString().padStart(2, '0');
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

function setCookie(name, value, daysToExpire) {
    let cookieString = name + "=" + encodeURIComponent(value);

    if (daysToExpire) {
        const expirationDate = new Date();
        expirationDate.setTime(expirationDate.getTime() + (daysToExpire * 24 * 60 * 60 * 1000));
        cookieString += "; expires=" + expirationDate.toUTCString();
    }

    document.cookie = cookieString;
}
function getCookie(name) {
    const cookies = document.cookie.split(';');

    for (let i = 0; i < cookies.length; i++) {
        const cookie = cookies[i].trim();
        if (cookie.startsWith(name + '=')) {
            return decodeURIComponent(cookie.substring(name.length + 1));
        }
    }
    return null;
}

//Add New Diploma 
$("#addNewDiploma").click(function(){
    $("#addDiplomaForm").submit();
});

$("#addDiplomaForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewDiploma').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewDiploma();
    } else {
        form.reportValidity();
    
        $("#addNewDiploma").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addDiplomaForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

function addNewDiploma(){
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-diploma-details',
        data:{
            name: $('#name').val(),
            description: $('#description').val(),
            status: 1
        },
        success:function(res){
            $("#addNewDiploma").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addDiplomaForm input[type='text']").val("");
                $('#diploma-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#diploma-table','diploma', diploma_colDefs, diploma_cols, table_diploma);
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#addNewDiploma").html("Submit").fadeIn("slow");
        }
    }); 
}

//Add New Diploma 

//edit diploma
$("#saveChangesDiploma").click(function(){
    $("#editDiplomaForm").submit();
});
$("#editDiplomaForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesDiploma').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        saveChangesDiploma();
    } else {
        form.reportValidity();
    
        $("#saveChangesDiploma").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editDiplomaForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});
function saveChangesDiploma(){
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-diploma',
        data:{
            id: $('#dipid').val(),
            name: $('#ename').val(),
            description: $('#edescription').val(),
            status: 1
        },
        success:function(res){
            $("#saveChangesDiploma").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                $('#diploma-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#diploma-table','diploma', diploma_colDefs, diploma_cols, table_diploma);
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#saveChangesDiploma").html("Save").fadeIn("slow");
        }
    }); 
}
//edit diploma

//edit subject
$("#saveChangesSubject").click(function(){
    $("#editSubjectForm").submit();
});
$("#editSubjectForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesSubject').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        saveChangesSubject();
    } else {
        form.reportValidity();
    
        $("#saveChangesSubject").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editSubjectForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});
function saveChangesSubject(){
    var row="";
    
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-subject',
        data:{
            subj_id: $('#subjid').val(),
            subj_code: $('#esubj_code').val(),
            subj_description: $('#esubj_description').val(),
            units: $('#eunits').val(),
            subj_status: 1
        },
        success:function(res){

            $("#saveChangesSubject").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#subject-table','subject', subject_colDefs, subject_cols, table_subject);  
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#saveChangesSubject").html("Save").fadeIn("slow");
        }
    }); 
}
//edit subject

//edit qualification
$("#saveChangesQualification").click(function(){
    $("#editQualificationForm").submit();
});
$("#editQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesQualification').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        saveChangesQualification();
    } else {
        form.reportValidity();
    
        $("#saveChangesQualification").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editQualificationForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});
function saveChangesQualification(){
    var row="";
    
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-qualification',
        data:{
            qual_id: $('#qualid').val(),
            qual_code: $('#equal_code').val(),
            qual_description: $('#equal_description').val(),
            nc_type: $('#enc_type').val(),
            qual_status: 1
        },
        success:function(res){

            $("#saveChangesQualification").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#qualification-table','qualification', qualification_colDefs, qualification_cols, table_qualification);  
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#saveChangesQualification").html("Save").fadeIn("slow");
        }
    }); 
}
//edit qualification

//edit trainer
$("#saveChangesTrainer").click(function(){
    $("#editTrainerForm").submit();
});
$("#editTrainerForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesTrainer').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        saveChangesTrainer();
    } else {
        form.reportValidity();
    
        $("#saveChangesTrainer").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editTrainerForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});
function saveChangesTrainer(){
    var row="";
    
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-trainer',
        data:{
            t_fname: $('#efname').val(),
            t_mname: $('#emname').val(),
            t_lname: $('#elname').val(),
            t_email: $('#eemail').val(),
            t_status: 1
        },
        success:function(res){

            $("#saveChangesTrainer").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#trainer-table','trainer', trainer_colDefs, trainer_cols, table_trainer);  
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#saveChangesTrainer").html("Save").fadeIn("slow");
        }
    }); 
}
//edit trainer

//Add New Trainer 
$("#addNewTrainer").click(function(){
    $("#addTrainerForm").submit();
});

$("#addTrainerForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewTrainer').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewTrainer();
    } else {
        form.reportValidity();
    
        $("#addNewTrainer").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addTrainerForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

function addNewTrainer(){
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-trainer-details',
        data:{
            t_fname: $('#fname').val(),
            t_mname: $('#mname').val(),
            t_lname: $('#lname').val(),
            t_email: $('#email').val(),
            t_password: "Default123",
            t_status: 1
        },
        success:function(res){
            $("#addNewTrainer").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addTrainerForm input[type='text']").val("");
                $('#trainer-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#trainer-table','trainer', trainer_colDefs, trainer_cols, table_trainer);
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#addNewTrainer").html("Submit").fadeIn("slow");
        }
    }); 
}

//Add New Trainer 

//show edit diploma modal
$('#diploma-table').on('click', '.editDiplomaModal', function() {
    $('#ename').val($(this)[0].getAttribute('data-name'));
    $('#edescription').val($(this)[0].getAttribute('data-description'));
    $('#dipid').val($(this)[0].getAttribute('data-id'));

    setTimeout(function(){
        $('#editDiplomaModal').modal('show');
    }, 200)
});
//show edit diploma modal

//show edit subject modal
$('#subject-table').on('click', '.editSubjectModal', function() {
    $('#esubj_code').val($(this)[0].getAttribute('data-code'));
    $('#esubj_description').val($(this)[0].getAttribute('data-description'));
    $('#eunits').val($(this)[0].getAttribute('data-units'));
    $('#subjid').val($(this)[0].getAttribute('data-id'));

    setTimeout(function(){
        $('#editSubjectModal').modal('show');
    }, 200)
});
//show edit subject modal

//show edit qualification modal
$('#qualification-table').on('click', '.editQualificationModal', function() {
    $('#equal_description').val($(this)[0].getAttribute('data-description'));
    $('#equal_code').val($(this)[0].getAttribute('data-code'));
    $('#enc_type').val($(this)[0].getAttribute('data-nc'));
    $('#qualid').val($(this)[0].getAttribute('data-id'));

    setTimeout(function(){
        $('#editQualificationModal').modal('show');
    }, 200)
});                     
//show edit qualification modal

//show edit trainer modal
$('#trainer-table').on('click', '.editTrainerModal', function() {
    $('#trainerid').val($(this)[0].getAttribute('data-id'));
    $('#efname').val($(this)[0].getAttribute('data-fname'));
    $('#emname').val($(this)[0].getAttribute('data-mname'));
    $('#elname').val($(this)[0].getAttribute('data-lname')); 
    $('#eemail').val($(this)[0].getAttribute('data-email'));

    setTimeout(function(){
        $('#editTrainerModal').modal('show');
    }, 200)
});                     
//show edit trainer modal


//Add New Subject 
$("#addSubjectForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewSubject').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewSubject();
    } else {
        form.reportValidity();
    
        $("#addNewSubject").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addSubjectForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

function addNewSubject(){
    
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-subject-details',
        data:{
            subj_code: $('#subj_code').val(),
            subj_description: $('#subj_description').val(),
            units : $('#units').val(),
            status: 1
        },
        success:function(res){
            $("#addNewSubject").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addSubjectForm input[type='text']").val("");
                $('#subject-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#subject-table','subject', subject_colDefs, subject_cols, table_subject);
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#addNewSubject").html("Submit").fadeIn("slow");
        }
    }); 
}
$("#addNewSubject").click(function(){
    $("#addSubjectForm").submit();
});
//Add New Subject 

//Add New Qualification 
$("#addQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewQualification').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewQualification();
    } else {
        form.reportValidity();
    
        $("#addNewQualification").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addQualificationForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

function addNewQualification(){
    var row="";
    alert($('#qual_code').val());
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-qualification-details',
        data:{
            qual_description: $('#qual_description').val(),
            qual_code: $('#qual_code').val(),
            nc_type : $('#nc_type').val(),
            status: 1
        },
        success:function(res){
            $("#addNewQualification").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addQualificationForm input[type='text']").val("");
                $('#qualification-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#qualification-table','qualification', qualification_colDefs, qualification_cols, table_qualification);
                    $('.modal-header .close').trigger('click');
                }, 2000)
            }
            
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
            row += ERR;
            toastr.error(row);
            $("#addNewQualification").html("Submit").fadeIn("slow");
        }
    }); 
}
$("#addNewQualification").click(function(){
    $("#addQualificationForm").submit();
});
//Add New Qualification 

    //reload table after add/updates
    function reload_table(tableid, url, colDefs, cols, table) {
        var newTable;
    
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
            order: [[1, 'asc']],
            columns: cols,
            initComplete: function(settings, json) {
                $(tableid).fadeIn('slow');
            }
        });
    
        return newTable;
    }
      

});