jQuery(document).ready(function($) {
    $('[data-toggle="tooltip"]').tooltip();
    var base_url = 'http://127.0.0.1:8000/';
    
    var table = $('#student-table').DataTable({
        // ... other DataTable options ...
        dom: '<"top d-flex justify-content-between"lf>rt<"bottom"ip><"clear">', // Custom DataTable layout with Bootstrap form controls
        language: {
            search: '<div class="input-group"><span class="input-group-text"><i class="fa fa-search"></i></span>_INPUT_</div>', // Add Bootstrap search input
            searchPlaceholder: 'Search...', // Search input placeholder text
        },
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All']
        ],
        drawCallback: function () {
            // Apply Bootstrap classes to pagination and other components
            var dataTable = table.table().container();
            $(dataTable)
                .find('.paginate_button')
                .addClass('btn btn-outline-secondary');
                
            // Apply Bootstrap classes to the search input
            $(dataTable)
                .find('.dataTables_filter input[type="search"]')
                .addClass('form-control');
            
            // Apply Bootstrap classes to the select elements
            $(dataTable)
                .find('select.custom-select')
                .removeClass('custom-select')
                .addClass('form-select form control');
        },
        processing: true,
        serverSide: true,
        ajax: base_url+'student/list',
        columnDefs: [
            { width: '20px', targets: [0] },
            { width: '80px', targets: [1] },
            { width: '80px', targets: [2] },
            { width: '100px', targets: [3] },
            { width: '90px', targets: [4] },
            { width: '50px', targets: [5] },
            { width: '50px', targets: [6] },
            { width: '120px', targets: [7] },
            { width: '300px', targets: [8] },
            { width: '50px', targets: [9] },
            { width: '50px', targets: [10] },
           
        ],
        order: [[1, 'asc']],
        columns: [
            { data: 'id', name: 'id', title: 'ID' },
            { data: 'fname', name: 'fname', title: 'First Name' },
            { data: 'lname', name: 'lname', title: 'Last Name' },
            { data: 'mname', name: 'mname', title: 'Middle Name' },
            { data: 'email', name: 'email', title: 'Email' },
            { data: 'contact_no', name: 'contact_no', title: 'Mobile' },
            { data: 'gender', name: 'gender', title: 'Gender' },
            {
                data: 'birthdate',
                name: 'birthdate',
                title: 'Birthdate',
                render: function(data, type, row) {
                    // Format the date using 'F j, Y' format
                    if (type === 'display' || type === 'filter') {
                        return data ? new Date(data).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : '';
                    }
                    return data;
                }
            }, { data: 'address', name: 'address', title: 'Address' },
            {
                data: 'status',
                name: 'status',
                title: 'Status',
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
                title: 'Actions',
                render: function(data, type, row) {
                    return `
                        <div id="table-action">
                            <a href="/admin/student/grades/${data.id}" class="table-action" data-toggle="tooltip" data-placement="top" title="View Grades">
                                <i class="la la-eye"></i>
                            </a>
                            <a href="/admin/student/${data.id}" class="table-action" data-toggle="tooltip" data-placement="top" title="Edit Student">
                                <i class="la la-edit"></i>
                            </a>
                            <a href="/delete/${data.id}" data-toggle="tooltip" data-placement="top" title="Delete Student" onclick="return confirm('Are you sure you want to delete this student?');">
                                <i class="la la-trash"></i>
                            </a>
                        </div>
                    `;
                }
            }
            // Add more columns as needed
        ]
    });
});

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
                }, 1000)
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
            }, 500) 
        }, error:function(err){
            console.log(err);
        }
    }); 
});