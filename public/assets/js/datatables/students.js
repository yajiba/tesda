function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}

function getAddress(type,code,subtype) {
    if(code == null) {
        var settings = {
            "url": "https://psgc.gitlab.io/api/"+type+"/",
            "method": "GET",
            "timeout": 0,
          };
    }else{
        var settings = {
            "url": "https://psgc.gitlab.io/api/"+type+"/"+code+"/"+subtype,
            "method": "GET",
            "timeout": 0,
          };
    }


      return settings;

}
function build_options(params){
    var shtml = "";
    shtml += '<option value="">--Select Option--</option>';
    for(var i=0; i<params.length;i++){
        shtml += '<option value="' + params[i].code + '">';
        shtml +=  params[i].name ;
        shtml += '</option>';
    }
    return shtml
}

function regionHasNoProvinces(region_code) {
    return region_code === '130000000' || region_code === 130000000;
}

function handleRegionWithoutProvinces(region_code, provinceSelector, citySelector) {
    if (regionHasNoProvinces(region_code)) {
        $(provinceSelector)
            .html('<option value="">--No Province Available--</option>')
            .prop('disabled', true);
        fetchAndPopulate(citySelector, 'regions', region_code, 'cities-municipalities');
        return true;
    }
    $(provinceSelector).prop('disabled', false);
    return false;
}

async function fetchAndPopulate(field,type,code,subtype) {
    try {
        if ((code === null || code === undefined || code === '' || code === 'null' || code === 'undefined') && subtype) {
            return;
        }
        let region = getAddress(type,code,subtype);
        const response = await fetch(region.url);
        if (!response.ok) {
            throw new Error("Network error");
        }
        const data = await response.json();
        $(''+field+'').html(build_options(data));

       /*  if (['#birth_city', '#city', '#ecity'].includes(field) && code == 112500000) {
            if ($(''+field+' option[value="112509000"]').length === 0) {
                $(''+field+' option:first').after('<option value="112509000">Mati</option>');
            }
        } */

    } catch (error) {
        console.error('Error:', error);
    }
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

    $('.eclassification #eclassification-24').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.class_specify').fadeIn();
        } else {
            $('.class_specify').fadeOut();
        }

    });

    $('.classification #classification-9').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.ip_ethnicity').fadeIn();
        } else {
            $('.ip_ethnicity').fadeOut();
        }
    });

    $('.classification #eclassification-9').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.eip_ethnicity').fadeIn();
        } else {
            $('.eip_ethnicity').fadeOut();
        }
    });

    $('.esubdocuments #esubdocuments-17').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.doc_other').fadeIn();
        } else {
            $('.doc_other').fadeOut();
        }
    });
    $('.esubdocuments #esubdocuments-11').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.doc_tor').fadeIn();
        } else {
            $('.doc_tor').fadeOut();
        }
    });
    $('.esubdocuments #esubdocuments-16').click(function(){
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            $('.doc_note').fadeIn();
        } else {
            $('.doc_note').fadeOut();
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

                    if (data.profile && data.profile.photo !== null) {
                        avatar_image = '<img class="h-75 align-self-end list-photo" src="'+data.profile.photo+'" alt="photo"/>';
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
                        <button style="border:none"
                        data-id="${data.id}"
                        data-uli="${data.profile.uli}"
                        data-fname="${data.fname}"
                        data-mname="${data.mname}"
                        data-lname="${data.lname}"
                        data-ext="${data.ext}"
                        data-gender="${data.profile.gender}"
                        data-civil_status="${data.profile.civil_status}"
                        data-birthdate="${data.profile.birthdate}"
                        data-nationality="${data.profile.nationality}"
                        data-birth_region="${data.profile.birth_region}"
                        data-birth_province="${data.profile.birth_province}"
                        data-birth_city="${data.profile.birth_city}"
                        data-birth_postal="${data.profile.birth_postal}"
                        data-mobile="${data.profile.mobile}"
                        data-tel="${data.profile.tel}"
                        data-email="${data.email}"
                        data-street="${data.profile.street}"
                        data-region="${data.profile.region}"
                        data-province="${data.profile.province}"
                        data-city="${data.profile.city}"
                        data-barangay="${data.profile.barangay}"
                        data-postal="${data.profile.postal}"
                        data-add_region="${data.profile.add_region}"
                        data-add_province="${data.profile.add_province}"
                        data-add_city="${data.profile.add_city}"
                        data-add_barangay="${data.profile.add_barangay}"
                        data-guardian_name="${data.profile.guardian_name}"
                        data-guardian_address="${data.profile.guardian_address}"
                        data-elementary="${data.profile.elementary}"
                        data-elem_year_graduated="${data.profile.elem_year_graduated}"
                        data-highschool="${data.profile.highschool}"
                        data-high_year_graduated="${data.profile.high_year_graduated}"
                        data-educational_att="${data.profile.educational_att}"
                        data-last_school_att="${data.profile.last_school_att}"
                        data-last_school_att_year="${data.profile.last_school_att_year}"
                        data-classifications="${data.profile.classifications}"
                        data-submitted_documents="${data.profile.submitted_documents}"
                        data-other_class_desc="${data.profile.other_class_desc}"
                        data-other_doc_desc="${data.profile.other_doc_desc}"
                        data-doc_tor_desc="${data.profile.doc_tor_desc}"
                        data-doc_note_desc="${data.profile.doc_note_desc}"
                        data-remarks="${data.profile.remarks}"
                        data-photo="${data.profile.photo || ''}"
                        data-ip_ethnicity="${data.profile.ip_ethnicity || ''}"
                        class="editStudentModal table-action" title="Edit Student" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit icon-lg"></i>
                        </button>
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


    // Reset edit student modal when hidden
    $('#editStudentModalForm').on('hidden.bs.modal', function() {
        // Reset photo to blank
        var blankImageUrl = baseUrlAction() + '/assets/media/users/blank.png';
        $('#kt_image_edit_student .image-input-wrapper').css('background-image', 'url(' + blankImageUrl + ')');
        $('#edit_student_photo').val('');

        // Clear all checkboxes
        $("#editStudentForm input[type='checkbox']").prop("checked", false);
        $('.eclass_specify').hide();
        $('.eip_ethnicity').hide();
        $('.edoc_other').hide();
        $('.edoc_tor').hide();
        $('.edoc_note').hide();
    });

    // Initialize region dropdowns when add student modal is shown
    $('#addStudentModal').on('show.bs.modal', function() {
        // Populate birth region dropdown
        fetchAndPopulate('#birth_region', 'regions', null, null)
            .catch(error => {
                console.error('Error loading birth regions:', error);
            });

        // Populate address region dropdown
        fetchAndPopulate('#region', 'regions', null, null)
            .catch(error => {
                console.error('Error loading address regions:', error);
            });
    });

    // Cascade dropdowns for Add Student - Birth Place
    $('#birth_region').change(function() {
        var region_code = $(this).val();
        console.log(region_code);
        $('#birth_province').html('<option value="">--Select Province--</option>');
        $('#birth_city').html('<option value="">--Select Municipality--</option>');
        if (region_code) {
            if (!handleRegionWithoutProvinces(region_code, '#birth_province', '#birth_city')) {
                fetchAndPopulate('#birth_province', 'regions', region_code, 'provinces');
            }
        }
    });



    $('#birth_province').change(function() {
        var province_code = $(this).val();
        $('#birth_city').html('<option value="">--Select City--</option>');
        if (province_code) {
            fetchAndPopulate('#birth_city', 'provinces', province_code, 'cities-municipalities');
        }
    });

    // Cascade dropdowns for Add Student - Address
    $('#region').change(function() {
        var region_code = $(this).val();
        $('#province').html('<option value="">--Select Province--</option>');
        $('#city').html('<option value="">--Select City--</option>');
        $('#barangay').html('<option value="">--Select Barangay--</option>');
        if (region_code) {
            if (!handleRegionWithoutProvinces(region_code, '#province', '#city')) {
                fetchAndPopulate('#province', 'regions', region_code, 'provinces');
            }
        }
    });

    $('#province').change(function() {
        var province_code = $(this).val();
        $('#city').html('<option value="">--Select City--</option>');
        $('#barangay').html('<option value="">--Select Barangay--</option>');
        if (province_code) {
            fetchAndPopulate('#city', 'provinces', province_code, 'cities-municipalities');
        }
    });

    $('#city').change(function() {
        var city_code = $(this).val();
        $('#barangay').html('<option value="">--Select Barangay--</option>');
        if (city_code) {
            if(city_code == 112509000){
                fetchAndPopulate('#barangay', 'cities', city_code, 'barangays');

            }else {
                fetchAndPopulate('#barangay', 'cities-municipalities', city_code, 'barangays');

            }
        }
    });

    // Cascade dropdowns for Edit Student - Birth Place
    $('#ebirth_region').change(function() {
        var region_code = $(this).val();
        $('#ebirth_province').html('<option value="">--Select Province--</option>');
        $('#ebirth_city').html('<option value="">--Select City--</option>');
        if (region_code) {
            if (!handleRegionWithoutProvinces(region_code, '#ebirth_province', '#ebirth_city')) {
                fetchAndPopulate('#ebirth_province', 'regions', region_code, 'provinces');
            }
        }
    });

    $('#ebirth_province').change(function() {
        var province_code = $(this).val();
        $('#ebirth_city').html('<option value="">--Select City--</option>');
        if (province_code) {
            fetchAndPopulate('#ebirth_city', 'provinces', province_code, 'cities-municipalities');
        }
    });

    // Cascade dropdowns for Edit Student - Address
    $('#eregion').change(function() {
        var region_code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#eadd_region').val(selectedOptionHtml);
        $('#eprovince').html('<option value="">--Select Province--</option>');
        $('#ecity').html('<option value="">--Select City--</option>');
        $('#ebarangay').html('<option value="">--Select Barangay--</option>');
        if (region_code) {
            if (!handleRegionWithoutProvinces(region_code, '#eprovince', '#ecity')) {
                fetchAndPopulate('#eprovince', 'regions', region_code, 'provinces');
            }
        }
    });

    $('#eprovince').change(function() {
        var province_code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#eadd_province').val(selectedOptionHtml);
        $('#ecity').html('<option value="">--Select City--</option>');
        $('#ebarangay').html('<option value="">--Select Barangay--</option>');
        if (province_code) {
            fetchAndPopulate('#ecity', 'provinces', province_code, 'cities-municipalities');
        }
    });

    $('#ecity').change(function() {
        var city_code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#eadd_city').val(selectedOptionHtml);
        $('#ebarangay').html('<option value="">--Select Barangay--</option>');
         if(city_code == 112509000){
                fetchAndPopulate('#ebarangay', 'cities', city_code, 'barangays');
            }else {
                fetchAndPopulate('#ebarangay', 'municipalities', city_code, 'barangays');

            }
    });

    $('#ebarangay').change(function() {
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#eadd_barangay').val(selectedOptionHtml);
    });

    //show edit students modal
    $('#student-table').on('click', '.editStudentModal', function() {
        let mname = ($(this)[0].getAttribute('data-mname') !='null')?$(this)[0].getAttribute('data-mname'):'';
        $('#editStudentModalFormLabel').html('Update Information | '+$(this)[0].getAttribute('data-lname')+", "+$(this)[0].getAttribute('data-fname')+" "+mname);


        $('#ebirth_province').removeAttr('disabled');

            function normalizeCode(value) {
                if (value === null || value === undefined) {
                    return '';
                }
                var trimmed = String(value).trim();
                return (trimmed === '' || trimmed === 'null' || trimmed === 'undefined') ? '' : trimmed;
            }

            let birth_region_code = normalizeCode($(this)[0].getAttribute('data-birth_region'));
            let birth_province_code = normalizeCode($(this)[0].getAttribute('data-birth_province'));
            let birth_city_code = normalizeCode($(this)[0].getAttribute('data-birth_city'));

            let region_code = normalizeCode($(this)[0].getAttribute('data-region'));
            let province_code = normalizeCode($(this)[0].getAttribute('data-province'));
            let city_code = normalizeCode($(this)[0].getAttribute('data-city'));
            let brgy_code = normalizeCode($(this)[0].getAttribute('data-barangay'));

            // First populate birth region dropdown with all regions, then set value
            fetchAndPopulate('#ebirth_region', 'regions', null, null)
                .then(() => {
                    // Once regions are populated, set the birth region
                    $('#ebirth_region').val(birth_region_code);
                    if (!birth_region_code) {
                        return Promise.resolve();
                    }
                    if (regionHasNoProvinces(birth_region_code)) {
                        handleRegionWithoutProvinces(birth_region_code, '#ebirth_province', '#ebirth_city');
                        return fetchAndPopulate('#ebirth_city', 'regions', birth_region_code, 'cities-municipalities');
                    }
                    return fetchAndPopulate('#ebirth_province', 'regions', birth_region_code, 'provinces');
                })
                .then(() => {
                    $('#ebirth_province').val(birth_province_code);
                    if (!birth_province_code) {
                        return Promise.resolve();
                    }
                    return fetchAndPopulate('#ebirth_city', 'provinces', birth_province_code, 'cities-municipalities');
                })
                .then(() => {
                    $('#ebirth_city').val(birth_city_code);
                })
                .catch(error => {
                    console.error('Error during fetch and populate:', error);
                });

            // First populate address region dropdown with all regions, then set value
            fetchAndPopulate('#eregion', 'regions', null, null)
                .then(() => {
                    // Once regions are populated, set the region
                    $('#eregion').val(region_code);
                    $('#eadd_region').val($('#eregion option:selected').text());
                    if (!region_code) {
                        return Promise.resolve();
                    }
                    if (regionHasNoProvinces(region_code)) {
                        handleRegionWithoutProvinces(region_code, '#eprovince', '#ecity');
                        return fetchAndPopulate('#ecity', 'regions', region_code, 'cities-municipalities');
                    }
                    return fetchAndPopulate('#eprovince', 'regions', region_code, 'provinces');
                })
                .then(() => {
                    $('#eprovince').val(province_code);
                    $('#eadd_province').val($('#eprovince option:selected').text());
                    if (!province_code) {
                        return Promise.resolve();
                    }
                    return fetchAndPopulate('#ecity', 'provinces', province_code, 'cities-municipalities');
                })
                .then(() => {
                    $('#ecity').val(city_code);
                    $('#eadd_city').val($('#ecity option:selected').text());
                    if (!city_code) {
                        return Promise.resolve();
                    }
                    if (city_code == 112509000) {
                        return fetchAndPopulate('#ebarangay', 'cities', city_code, 'barangays');
                    }
                    return fetchAndPopulate('#ebarangay', 'cities-municipalities', city_code, 'barangays');
                }).then(() => {
                    $('#ebarangay').val(brgy_code);
                    $('#eadd_barangay').val($('#ebarangay option:selected').text());
                })
                .catch(error => {
                    console.error('Error during fetch and populate:', error);
                });





        /*  $('#ebirth_province').removeAttr('disabled');
        $('#ebirth_province').ph_locations( 'fetch_list', [{"region_code": $(this)[0].getAttribute('data-birth_region')}]);

        $('#ebirth_city').removeAttr('disabled');
        $('#ebirth_city').ph_locations( 'fetch_list', [{"province_code": $(this)[0].getAttribute('data-birth_province')}]);

        $('#eprovince').removeAttr('disabled');
        $('#eprovince').ph_locations( 'fetch_list', [{"region_code": $(this)[0].getAttribute('data-region')}]);

        $('#ecity').removeAttr('disabled');
        $('#ecity').ph_locations( 'fetch_list', [{"province_code": $(this)[0].getAttribute('data-province')}]);

        $('#ebarangay').removeAttr('disabled');
        $('#ebarangay').ph_locations( 'fetch_list', [{"city_code": $(this)[0].getAttribute('data-city')}]);
 */
        $('#eid').val($(this)[0].getAttribute('data-id'));
        $('#euli').val($(this)[0].getAttribute('data-uli'));
        $('#efname').val($(this)[0].getAttribute('data-fname'));
        $('#emname').val(($(this)[0].getAttribute('data-mname') !='null')?$(this)[0].getAttribute('data-mname'):'');
        $('#elname').val($(this)[0].getAttribute('data-lname'));
        $('#eext').val(($(this)[0].getAttribute('data-ext') !='null')?$(this)[0].getAttribute('data-ext'):'');
        $('#egender').val($(this)[0].getAttribute('data-gender')).attr("selected", "selected");
        $('#ecivil_status').val($(this)[0].getAttribute('data-civil_status')).attr("selected", "selected");
        $('#ebdate').val($(this)[0].getAttribute('data-birthdate'));
        $('#enationality').val($(this)[0].getAttribute('data-nationality'));

       /*  $('#ebirth_region').val($(this)[0].getAttribute('data-birth_region')).attr("selected", "selected");
        $('#ebirth_province').val($(this)[0].getAttribute('data-birth_province')).attr("selected", "selected");
        $('#ebirth_city').val($(this)[0].getAttribute('data-birth_city')).attr("selected", "selected");

 */
        $('#ebirth_postal').val($(this)[0].getAttribute('data-birth_postal'));
        $('#emobile').val($(this)[0].getAttribute('data-mobile'));
        $('#etel').val(($(this)[0].getAttribute('data-tel') !='null')?$(this)[0].getAttribute('data-tel'):'');
        $('#eemail').val($(this)[0].getAttribute('data-email'));

        $('#estreet').val($(this)[0].getAttribute('data-street'));
        /* $('#eregion').val($(this)[0].getAttribute('data-region')).attr("selected", "selected");
        $('#eprovince').val($(this)[0].getAttribute('data-province')).attr("selected", "selected");
        $('#ecity').val($(this)[0].getAttribute('data-city')).attr("selected", "selected");
        $('#ebarangay').val($(this)[0].getAttribute('data-barangay')).attr("selected", "selected");
         */$('#epostal').val($(this)[0].getAttribute('data-postal')).attr("selected", "selected");
        $('#eadd_region').val($(this)[0].getAttribute('data-add_region'));
        $('#eadd_province').val($(this)[0].getAttribute('data-add_province'));
        $('#eadd_city').val($(this)[0].getAttribute('data-add_city'));
        $('#eadd_barangay').val($(this)[0].getAttribute('data-add_barangay'));

        $('#eguardian_name').val($(this)[0].getAttribute('data-guardian_name'));
        $('#eguardian_address').val($(this)[0].getAttribute('data-guardian_address'));
        $('#eelementary').val($(this)[0].getAttribute('data-elementary'));
        $('#eelem_year').val($(this)[0].getAttribute('data-elem_year_graduated'));
        $('#ehighschool').val($(this)[0].getAttribute('data-highschool'));
        $('#ehigh_year').val($(this)[0].getAttribute('data-high_year_graduated'));
        $('#eeducational_att').val($(this)[0].getAttribute('data-educational_att'));
        $('#elast_school_att').val($(this)[0].getAttribute('data-last_school_att'));
        $('#elast_school_att_year').val($(this)[0].getAttribute('data-last_school_att_year'));
        let classification = JSON.parse($(this)[0].getAttribute('data-classifications'));
        let eother_class = ($(this)[0].getAttribute('data-other_class_desc') !='null')?$(this)[0].getAttribute('data-other_class_desc'):'';
        let edoc_class =($(this)[0].getAttribute('data-other_doc_desc') !='null')?$(this)[0].getAttribute('data-other_doc_desc'):'';
        let etor_school = ($(this)[0].getAttribute('data-doc_tor_desc') !='null')?$(this)[0].getAttribute('data-doc_tor_desc'):'';
        let eprom_note =($(this)[0].getAttribute('data-doc_note_desc') !='null')?$(this)[0].getAttribute('data-doc_note_desc'):'';
        let eremarks = ($(this)[0].getAttribute('data-remarks') !='null')?$(this)[0].getAttribute('data-remarks'):'';
        let eip_ethnicity = ($(this)[0].getAttribute('data-ip_ethnicity') !='null')?$(this)[0].getAttribute('data-ip_ethnicity'):'';
        classification.forEach(function(cls) {
            $('#eclassification-'+cls).prop("checked", true);
            if(cls == 24) {
                $('.eclass_specify').show();
                $('#eother_class').val(eother_class);
            }
            if(cls == 9) {
                $('.eip_ethnicity').show();
                $('#eip_ethnicity').val(eip_ethnicity);
            }
          });
        let documents = JSON.parse($(this)[0].getAttribute('data-submitted_documents'));
        documents.forEach(function(dcs) {
            $('#esubdocuments-'+dcs).prop("checked", true);
            if(dcs == 17) {
                $('.edoc_other ').show();
                $('#edoc_class').val(edoc_class);
            }
            if(dcs == 11) {
                $('.edoc_tor  ').show();
                $('#etor_school').val(etor_school);
            }
            if(dcs == 16) {
                $('.edoc_note    ').show();
                $('#eprom_note').val(eprom_note);
            }
         });
         $('#eremarks').val(eremarks);

        // Load existing photo if available
        var photoData = $(this)[0].getAttribute('data-photo');
        if (photoData && photoData !== 'null' && photoData.trim() !== '') {
            $('#kt_image_edit_student .image-input-wrapper').css('background-image', 'url(' + photoData + ')');
        } else {
            var blankImageUrl = baseUrlAction() + '/assets/media/users/blank.png';
            $('#kt_image_edit_student .image-input-wrapper').css('background-image', 'url(' + blankImageUrl + ')');
        }

        setTimeout(function(){
            $('#editStudentModalForm').modal('show');
        }, 200)

    });
    // Load subjects for credited subjects dropdown when modal opens
    $('#addStudentModal').on('shown.bs.modal', function () {
        // Initialize select2 for credited subjects
        if (!$('#credited_subjects').hasClass('select2-hidden-accessible')) {
            $('#credited_subjects').select2({
                placeholder: 'Select subjects to credit',
                allowClear: true,
                width: '100%'
            });
        }

        // Load subjects from API
        $.ajax({
            type: 'get',
            url: baseUrlAction() + '/list-subjects',
            data: {},
            success: function(data) {
                $('#credited_subjects').empty();
                if (jQuery.isEmptyObject(data)) {
                    $('#credited_subjects').append($('<option>', { value: '', text: 'No subjects available' }));
                } else {
                    $.each(data, function(key, value) {
                        var name = value.subj_code + ' - ' + value.subj_description;
                        $('#credited_subjects').append($('<option>', { value: value.id, text: name }));
                    });
                }
                $('#credited_subjects').select2('destroy').select2({
                    placeholder: 'Select subjects to credit',
                    allowClear: true,
                    width: '100%'
                });

                // Store subject data for later use
                window.creditedSubjectsData = {};
                $.each(data, function(key, value) {
                    window.creditedSubjectsData[value.id] = value;
                });
            },
            error: function(err) {
                console.log(err);
                $('#credited_subjects').empty().append($('<option>', { value: '', text: 'Error loading subjects' }));
            }
        });

        // Handle subject selection change to show grade inputs
        $('#credited_subjects').on('change', function() {
            updateCreditedSubjectsGradeInputs();
        });
    });

    // Function to update grade inputs based on selected subjects
    function updateCreditedSubjectsGradeInputs() {
        var selectedSubjects = $('#credited_subjects').val() || [];
        var gradeInputsContainer = $('#credited_subjects_grade_inputs');
        var gradesSection = $('#credited_subjects_grades');

        gradeInputsContainer.empty();

        if (selectedSubjects.length > 0) {
            gradesSection.show();

            // Create a row container for columns
            var rowHtml = '<div class="row">';

            $.each(selectedSubjects, function(index, subjectId) {
                var subjectData = window.creditedSubjectsData[subjectId];
                if (subjectData) {
                    var subjectName = subjectData.subj_code + ' - ' + subjectData.subj_description;
                    // Calculate column width based on number of subjects (max 4 per row)
                    var colWidth = selectedSubjects.length <= 4 ? Math.floor(12 / selectedSubjects.length) : 3;
                    var gradeInputHtml = `
                        <div class="col-xl-${colWidth} col-md-${colWidth} col-lg-${colWidth} mb-3">
                            <div class="form-group credited-subject-grade-row" data-subject-id="${subjectId}">
                                <label class="col-form-label font-weight-bold mb-2">${subjectName}</label>
                                <input class="form-control form-control-lg credited-subject-grade text-center"
                                    type="number"
                                    id="credit_grade_${subjectId}"
                                    name="credit_grade_${subjectId}"
                                    min="1"
                                    max="5"
                                    step="0.1"
                                    placeholder="1-5"
                                    value="3"
                                    required />
                                <span class="form-text text-muted small mt-1 d-block text-center">Grade (1-5)</span>
                            </div>
                        </div>
                    `;
                    rowHtml += gradeInputHtml;
                }
            });

            rowHtml += '</div>';
            gradeInputsContainer.append(rowHtml);
        } else {
            gradesSection.hide();
        }
    }

    // Clear credited subjects when modal is closed
    $('#addStudentModal').on('hidden.bs.modal', function () {
        $('#credited_subjects').val(null).trigger('change');
        $('#credit_source').val('');
        $('#credit_remarks').val('');
        $('#credited_subjects_grade_inputs').empty();
        $('#credited_subjects_grades').hide();
    });

    $("#addNewStudent").click(function(){
        $("#addStudentForm").submit();
    });

    //Add New Student
    $("#addStudentForm").submit(function (e) {
        e.preventDefault();
        toastr.clear();
        $('#addNewStudent').html("Processing...");
        var form = $(this)[0];
        var classification = form.querySelectorAll('input[name="classification[]"]');
        var documents = form.querySelectorAll('input[name="subdocuments[]"]');
        var checkedCountClass = Array.from(classification).filter(checkbox => checkbox.checked).length;
        var checkedCountDoc = Array.from(documents).filter(checkbox => checkbox.checked).length;

        if (form.checkValidity() && checkedCountClass > 0 && checkedCountDoc > 0) {
            addNewStudent();
        } else {
            form.reportValidity();
            if (checkedCountClass === 0) {
                toastr.error("Please select at least one classification.", "Error");
            }else if (checkedCountDoc === 0) {
                toastr.error("Please select at least one sumitted document.", "Error");
            }
            $(this).find('input:invalid').addClass('invalid-input');
            $("#addNewStudent").html("Submit").fadeIn("slow");
            setTimeout(function () {
              $("#addStudentForm input").removeClass('invalid-input');

            }, 2000);

        }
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
    // Initialize image input for add student photo
    var addStudentPhoto = new KTImageInput('kt_image_add_student');

    // Initialize image input for edit student photo
    var editStudentPhoto = new KTImageInput('kt_image_edit_student');

    function addNewStudent(){
        var classCheck = $('input[type="checkbox"][name="classification[]"]:checked');
        var documentCheck = $('input[type="checkbox"][name="subdocuments[]"]:checked');
        var selectedClassification = [];
        classCheck.each(function () {
            selectedClassification.push($(this).val());
        });

        var selectedDocs = [];
        documentCheck.each(function () {
            selectedDocs.push($(this).val());
        });

        // Get photo data
        var photoData = '';
        var photoInput = document.getElementById('add_student_photo');
        if (photoInput && photoInput.files && photoInput.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                photoData = e.target.result;
                submitStudentData(selectedClassification, selectedDocs, photoData);
            };
            reader.readAsDataURL(photoInput.files[0]);
        } else {
            submitStudentData(selectedClassification, selectedDocs, photoData);
        }
    }

    function submitStudentData(selectedClassification, selectedDocs, photoData){
        var row="";
        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/add-new-student-details',
            data:{
                uli: $('#uli').val(),
                fname: $('#fname').val(),
                mname: $('#mname').val(),
                lname: $('#lname').val(),
                ext: $('#ext').val(),
                gender: $('#gender').val(),
                civil_status: $('#civil_status').val(),
                birthdate: $('#bdate').val(),
                nationality: $('#nationality').val(),
                birth_region: $('#birth_region').val(),
                birth_province: $('#birth_province').val(),
                birth_city: $('#birth_city').val(),
                birth_postal: $('#birth_postal').val(),
                mobile: $('#mobile').val(),
                tel: $('#tel').val(),
                email: $('#email').val(),
                street: $('#street').val(),
                region: $('#region').val(),
                province: $('#province').val(),
                city: $('#city').val(),
                barangay: $('#barangay').val(),
                photo: photoData,
                postal: $('#postal').val(),
                 add_region: $('#add_region').val(),
                add_province: $('#add_province').val(),
                add_city: $('#add_city').val(),
                add_barangay: $('#add_barangay').val(),
                full_address: $('#street').val()+", "+$('#add_barangay').val()+", "+$('#add_city').val()+", "+$('#add_province').val()+", Philippines "+$('#postal').val(),
                guardian_name: $('#guardian_name').val(),
                guardian_address: $('#guardian_address').val(),
                educational_att: $('#educational_att').val(),
                last_school_att: $('#last_school_att').val(),
                last_school_att_year: $('#last_school_att_year').val(),
                highschool: $('#highschool').val(),
                high_year_graduated: $('#high_year').val(),
                elementary: $('#elementary').val(),
                elem_year_graduated: $('#elem_year').val(),
                classifications: JSON.stringify(selectedClassification),
                submitted_documents: JSON.stringify(selectedDocs),
                remarks:  $('#remarks').val(),
                other_class_desc:  $('#other_class').val(),
                other_doc_desc:  $('#doc_class').val(),
                doc_tor_desc:  $('#tor_school').val(),
                doc_note_desc:  $('#prom_note').val(),
                ip_ethnicity:  $('#ip_ethnicity').val(),
                photo: photoData,
                roles_id: 4,
                status: 4,
                credited_subjects: $('#credited_subjects').val() || [],
                credit_source: $('#credit_source').val() || 'Transfer',
                credit_remarks: $('#credit_remarks').val() || '',
                credit_semester: null, // Can be set if needed
                credit_sy: null, // Can be set if needed
                // Collect grades for each selected subject
                credited_subjects_grades: (function() {
                    var grades = {};
                    $('.credited-subject-grade').each(function() {
                        var subjectId = $(this).closest('.credited-subject-grade-row').data('subject-id');
                        var grade = $(this).val();
                        if (subjectId && grade) {
                            grades[subjectId] = grade;
                        }
                    });
                    return grades;
                })(),
            },
            success:function(res){

                $("#addNewStudent").html("Submit").fadeIn("slow");
                if( res.status == "success" ){
                    $("#addStudentForm input[type='text']").val("");
                    $("#addStudentForm input[type='email']").val("");
                    $("#addStudentForm input[type='tel']").val("");
                    $("#addStudentForm input[type='text']").val("");
                    $("#addStudentForm input[type='number']").val("");
                    $("#addStudentForm input[type='file']").val("");
                    $('.class_specify').fadeOut();
                    $('.ip_ethnicity').fadeOut();
                    $('.doc_other').fadeOut();
                    $('.doc_tor').fadeOut();
                    $('.doc_note').fadeOut();
                    $('#nationality').val("Filipino");
                    $("#addStudentForm input[type='checkbox']").prop("checked", false); // Uncheck checkboxes
                    // Reset photo widget
                    var blankImageUrl = baseUrlAction() + '/assets/media/users/blank.png';
                    $('#kt_image_add_student .image-input-wrapper').css('background-image', 'url(' + blankImageUrl + ')');
                  /*   reset_address(); */
                    $('#student-table').hide();
                     toastr.success(res.message);
                    setTimeout(function(){
                        reload_table('#student-table','students');
                        $('.modal-header .close').trigger('click');
                    }, 3000)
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
                $("#addNewStudent").html("Submit").fadeIn("slow");
            }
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
                $("#requestDocumentSubmit").html("Submit").fadeIn("slow");
            }
        });
    }

    $("#requestDocumentSubmit").click(function(){
        $("#request-document-form").submit();
    });

        $("#request-document-form").submit(function (e) {
            console.log("test");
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




    $("#editStudentForm").submit(function (e) {
        e.preventDefault();
        toastr.clear();

        $('#editStudent').html("Processing...");
        var form = $(this)[0];
        var classification = form.querySelectorAll('input[name="eclassification[]"]');
        var documents = form.querySelectorAll('input[name="esubdocuments[]"]');
        var checkedCountClass = Array.from(classification).filter(checkbox => checkbox.checked).length;
        var checkedCountDoc = Array.from(documents).filter(checkbox => checkbox.checked).length;

        if (form.checkValidity() && checkedCountClass > 0 && checkedCountDoc > 0) {
            // Get photo data before updating
            var photoData = '';
            var photoInput = document.getElementById('edit_student_photo');
            if (photoInput && photoInput.files && photoInput.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    photoData = e.target.result;
                    UpdateStudent(photoData);
                };
                reader.readAsDataURL(photoInput.files[0]);
            } else {
                UpdateStudent(photoData);
            }
        } else {
            form.reportValidity();
            if (checkedCountClass === 0) {
                toastr.error("Please select at least one classification.", "Error");
            }else if (checkedCountDoc === 0) {
                toastr.error("Please select at least one sumitted document.", "Error");
            }
            $(this).find('input:invalid').addClass('invalid-input');
            $("#editStudent").html("Submit").fadeIn("slow");
            setTimeout(function () {
              $("#editStudentForm input").removeClass('invalid-input');

            }, 2000);

        }
    });

    function UpdateStudent(photoData){

        var classCheck = $('input[type="checkbox"][name="eclassification[]"]:checked');
        var documentCheck = $('input[type="checkbox"][name="esubdocuments[]"]:checked');
        var selectedClassification = [];
        classCheck.each(function () {
            selectedClassification.push($(this).val());
        });

        var selectedDocs = [];
        documentCheck.each(function () {
            selectedDocs.push($(this).val());
        });

        var row="";
        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/edit-student-details',
            data:{
                id: $('#eid').val(),
                uli: $('#euli').val(),
                fname: $('#efname').val(),
                mname: $('#emname').val(),
                lname: $('#elname').val(),
                ext: $('#eext').val(),
                gender: $('#egender').val(),
                civil_status: $('#ecivil_status').val(),
                birthdate: $('#ebdate').val(),
                nationality: $('#enationality').val(),
                birth_region: $('#ebirth_region').val(),
                birth_province: $('#ebirth_province').val(),
                birth_city: $('#ebirth_city').val(),
                birth_postal: $('#ebirth_postal').val(),
                mobile: $('#emobile').val(),
                tel: $('#etel').val(),
                email: $('#eemail').val(),
                street: $('#estreet').val(),
                region: $('#eregion').val(),
                province: $('#eprovince').val(),
                city: $('#ecity').val(),
                barangay: $('#ebarangay').val(),
                postal: $('#epostal').val(),
                add_region: $('#eadd_region').val(),
                add_province: $('#eadd_province').val(),
                add_city: $('#eadd_city').val(),
                add_barangay: $('#eadd_barangay').val(),
                full_address: $('#estreet').val()+", "+$('#eadd_barangay').val()+", "+$('#eadd_city').val()+", "+$('#eadd_province').val()+", Philippines "+$('#epostal').val(),
                guardian_name: $('#eguardian_name').val(),
                guardian_address: $('#eguardian_address').val(),
                educational_att: $('#eeducational_att').val(),
                last_school_att: $('#elast_school_att').val(),
                last_school_att_year: $('#elast_school_att_year').val(),
                highschool: $('#ehighschool').val(),
                high_year_graduated: $('#ehigh_year').val(),
                elementary: $('#eelementary').val(),
                elem_year_graduated: $('#eelem_year').val(),
                classifications: JSON.stringify(selectedClassification),
                submitted_documents: JSON.stringify(selectedDocs),
                remarks:  $('#eremarks').val(),
                other_class_desc:  $('#eother_class').val(),
                other_doc_desc:  $('#edoc_class').val(),
                doc_tor_desc:  $('#teor_school').val(),
                doc_note_desc:  $('#eprom_note').val(),
                ip_ethnicity:  $('#eip_ethnicity').val(),
                photo: photoData

            },
            success:function(res){
                $("#editStudent").html("Submit").fadeIn("slow");
                if( res.status == "success" ){
                    $("#editStudentForm input[type='text']").val("");
                    $("#editStudentForm input[type='email']").val("");
                    $("#editStudentForm input[type='tel']").val("");
                    $("#editStudentForm input[type='text']").val("");
                    $("#editStudentForm input[type='number']").val("");
                    $('.eclass_specify').fadeOut();
                    $('.eip_ethnicity').fadeOut();
                    $('.edoc_other').fadeOut();
                    $('.edoc_tor').fadeOut();
                    $('.edoc_note').fadeOut();
                    $("#editStudentForm input[type='checkbox']").prop("checked", false); // Uncheck checkboxes
                   /*  reset_address(); */

                    // Reset photo widget
                    var blankImageUrl = baseUrlAction() + '/assets/media/users/blank.png';
                    $('#kt_image_edit_student .image-input-wrapper').css('background-image', 'url(' + blankImageUrl + ')');
                    $('#edit_student_photo').val('');

                    $('#student-table').hide();
                     toastr.success(res.message);
                    setTimeout(function(){
                        reload_table('#student-table','students');
                        $('.modal-header .close').trigger('click');
                    }, 3000)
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
                $("#editStudent").html("Submit").fadeIn("slow");
            }
        });
    }

    $("#editStudent").click(function(){
        $("#editStudentForm").submit();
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
                $("#editrequestDocumentSubmit").html("Save").fadeIn("slow");
            }
        });
    }
    //edit requested document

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

    // Reset student password
    $('#student-table').on('click', '.reset_password_action', function(e) {
        var studentId = $(this).attr('data-id');
        var lastName = $(this).attr('data-lname');

        Swal.fire({
            title: "Reset Password?",
            text: "The password will be reset to the student's last name: " + lastName,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, Reset Password",
            cancelButtonText: "Cancel"
        }).then(function(result) {
            if (result.value) {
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
                        console.log(err);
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
                        var row = `
                            <tr>
                                <td>${item.subj_code || ''}</td>
                                <td>${item.subj_description || ''}</td>
                                <td>${item.grade || ''}</td>
                                <td>${item.source || '-'}</td>
                                <td>${item.semester || '-'}</td>
                                <td>${item.sy || '-'}</td>
                                <td>${item.remarks || '-'}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-credited-subject"
                                        data-id="${item.id}"
                                        data-subject-id="${item.subjectID}"
                                        data-grade="${item.grade}"
                                        data-source="${item.source || ''}"
                                        data-semester="${item.semester || ''}"
                                        data-sy="${item.sy || ''}"
                                        data-remarks="${item.remarks || ''}">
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
                console.log(err);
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
                console.log(err);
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
                    console.log(err);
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
    $(document).on('click', '.delete-credited-subject', function() {
        if (confirm('Are you sure you want to delete this credited subject?')) {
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
                    console.log(err);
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
