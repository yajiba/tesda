jQuery(document).ready(function($) {
    var BASE_URL = 'http://127.0.0.1:8000/';
    var student_colDefs = [
        { width: '10px', targets: [0] },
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

                    if (data.gender == 'F') {
                        user_img = avatarsGirl[number].file;
                    } else {
                        user_img = avatarsBoy[number].file;
                    }

                    var output = '<div class="d-flex align-items-center">\
                        <div class="symbol symbol-50 symbol-sm flex-shrink-0">\
                            <div class="symbol-label">\
                                <img class="h-75 align-self-end" src="/assets/media/svg/avatars/' + user_img + '" alt="photo"/>\
                            </div>\
                        </div>\
                    </div>';

                    return output;
            }
        },
        
        { data: 'fname', name: 'fname', title: 'FIRST NAME'},
        { data: 'lname', name: 'lname', title: 'LAST NAME' },
        { data: 'mname', name: 'mname', title: 'MIDDLE NAME' },
        { data: 'email', name: 'email', title: 'EMAIL' },
        { data: 'contact_no', name: 'contact_no', title: 'MOBILE' },
        { data: 'gender', name: 'gender', title: 'GENDER' },
        {
            data: 'birthdate',
            name: 'birthdate',
            title: 'BIRTHDATE',
            render: function(data, type, row) {
                // Format the date using 'F j, Y' format
                if (type === 'display' || type === 'filter') {
                    return data ? new Date(data).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : '';
                }
                return data;
            }
        }, { data: 'address', name: 'address', title: 'ADDRESS' },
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
                    }
                }
                return data;
            }
        },{
            data: null,
            title: 'ACTIONS',
            render: function(data, type, row) {
                return `
                <div id="table-action">
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                        <a href="/admin/student/grades/${data.id}" class="table-action"  title="View Grades" >
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Student">
                        <a href="/admin/student/${data.id}" class="table-action" title="Edit Student">
                            <i class="la la-edit"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Delete Student">
                        <a href="/delete/${data.id}" title="Delete Student" onclick="return confirm('Are you sure you want to delete this student?');">
                            <i class="la la-trash"></i>
                        </a>
                    </div>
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
        ajax: BASE_URL+'students',
        columnDefs:student_colDefs,
        order: [[1, 'asc']],
        columns: student_cols
    });
    
    $('#status_filter').on('change',function(){
       table.destroy();
       table = $('#student-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: BASE_URL+'students/'+$(this).val(),
            columnDefs:student_colDefs,
            order: [[1, 'asc']],
            columns: student_cols
        });
    });
});
