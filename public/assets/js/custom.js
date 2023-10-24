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
                        <a href="/admin/qualification/competencies/${data.id}" class="table-action"  title="View Competencies" >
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

    //datatable for qualification competencies===================================================
    var qualification_competencies_colDefs = [
        { width: '30px', targets: [0] },
        { width: '100px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '30px', targets: [3] },
    ];
    var qualification_competencies_cols = [
        { data: 'comp_category', name: 'comp_category', title: 'Category' },
        { data: 'comp_desc', name: 'comp_desc', title: 'Description' },
        {
            data: 'comp_status',
            name: 'comp_status',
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
                        <a href="/admin/qualification/competencies/${data.id}" class="table-action"  title="View Competencies" >
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Competency">
                        <button 
                        data-id = "${data.id}"
                        data-category = "${data.comp_category}"
                        data-description = "${data.comp_desc}"
                        data-status = "${data.comp_status}"
                       
                        style="border:none" class="editQualificationModal table-action" title="Edit Qualification" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit"></i>
                        </button>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="javascript:void(0)" title="${status} Dimploma" id="${data.id}" status="${data.comp_status}" class="trash_action">
                            <i class="la la-trash"></i>
                        </a>
                    </div>
                </div>   
                `;  
            }
        }
        // Add more columns as needed
    ];

    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop(); 

    var table_qualification = $('#qualification-competencies-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/qualification/competencies/'+id,
        columnDefs:qualification_competencies_colDefs,
        order: [[1, 'asc']],
        columns: qualification_competencies_cols
    });
    //datatable for qualification competencies===================================================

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
                        <a href="/admin/trainer/${data.id}" class="table-action"  title="View Profile" >
                            <i class="la la-eye"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                        <a href="/admin/trainer/schedules/${data.id}" class="table-action"  title="View Schedules" >
                            <i class="la la-list"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Trainer">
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

    //datatable for trainer qualification=========================================================
    var trainerQual_colDefs = [
        { width: '30px', targets: [0] },
        { width: '30px', targets: [1] },
        { width: '10px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '70px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] },
    ];
    var trainerQual_cols = [
        { data: 'qual_code', name: 'qual_code', title: 'Code' },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'area_conducted', name: 'area_conducted', title: 'Area' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { 
            data: null, 
            name: 'nc_type', 
            title: 'Period', 
            render: function (data, type, row) {
                // Concatenate qual_code and nc_type
                return data.date_started + ' to ' + data.date_finished;
            }
        },{
            data: 'qual_status',
            name: 'qual_status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                    var id = row.tq_status;
                    if (id == 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                    } else if (id == 0) {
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
                if(row.tq_status ==1){
                    status = "Deactivate"
                }

                if(row.tq_status == '1'){
                return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                            <a href="javascript:void(0)" class="editTrainerQualificationModal table-action"
                            data-id = "${row.trainqualID}"
                            data-id2 = "${data.qualificationID}"
                            data-code = "${data.qual_code}"
                            data-started = "${data.date_started}"
                            data-finished = "${data.date_finished}"
                            data-area = "${data.area_conducted}"
                            data-delivery = "${data.learning_delivery}"
                            data-description = "${data.qual_description}"
                            data-nctype = "${data.nc_type}"
                            data-qualType = "took"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual"  title="${status} Qualification" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash"></i>
                            </a>
                        </div>
                    </div>   
                `;  
                }else if(row.tq_status == '0'){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                                <a href="/admin/trainer/${data.id}" class="table-action"  title="View Profile" >
                                    <i class="la la-eye"></i>
                                </a>
                            </div>
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_qual" title="${status} Qualification" id="${data.id}" status="${row.tq_status}" >
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>   
                    `;    
                } 
            }
        }
        // Add more columns as needed
    ];
    // Get the URL and extract the value after the last slash
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop(); // This will give you the "1" in your example URL

    var table_trainer = $('#trainerqualifications-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/trainerqualification/'+id,
        columnDefs: trainerQual_colDefs,
        order: [[1, 'asc']],
        columns: trainerQual_cols
    });
    //datatable for trainer qualification=========================================================

    //datatable for trainer qualification schedule================================================
    var trainerQualSched_colDefs = [
        { width: '50px', targets: [0] },
        { width: '50px', targets: [1] },
        { width: '50px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '30px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '20px', targets: [7] },
        { width: '20px', targets: [8] },

    ];
    var trainerQualSched_cols = [
        { data: 'qual_code', name: 'qual_code', title: 'Code' },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { data: 'date_started', name: 'date_started', title: 'Started' },
        { data: 'date_finished', name: 'date_finished', title: 'Finished' },
        { data: 'area_conducted', name: 'area_conducted', title: 'Area' },
        { data: 'learning_delivery', name: 'learning_delivery', title: 'Delivery' },
        {
            data: 'qual_status',
            name: 'qual_status',
            title: 'STATUS',
            render: function(data, type, row) {
                var idstat = row.tq_status;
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
        },{
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(data.tq_status ==1){
                    status = "Deactivate"
                }
                if(data.tq_status ==1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/trainer/schedules/qualification/${data.trainqualID}" class=""  title="View Enrolled Students" status="" >
                                <i class="far fa-eye"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                            <a href="javascript:void(0)" class="editTrainerQualificationModal table-action"
                            data-id = "${row.trainqualID}"
                            data-id2 = "${data.qualificationID}"
                            data-code = "${data.qual_code}"
                            data-started = "${data.date_started}"
                            data-finished = "${data.date_finished}"
                            data-area = "${data.area_conducted}"
                            data-delivery = "${data.learning_delivery}"
                            data-description = "${data.qual_description}"
                            data-nctype = "${data.nc_type}"
                            data-qualType = "taught"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule ${row.trainqualID}" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }else if(data.tq_status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Enrolled Students">
                            <a href="/admin/trainer/${data.id}" class="table-action"  title="Enrolled Students" >
                                <i class="la la-eye"></i>
                            </a>
                        </div>
                        
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule ${row.trainqualID}" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="fa fa-redo"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }    
            }
        }
        // Add more columns as needed
    ];
    // Get the URL and extract the value after the last slash
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop(); // This will give you the "1" in your example URL

    var tableQual_trainer = $('#trainerqualificationsschedule-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/trainerqualification/schedules/'+id,
        columnDefs: trainerQualSched_colDefs,
        order: [[1, 'asc']],
        columns: trainerQualSched_cols
    });
    //datatable for trainer qualification schedule===================================================

    //datatable for trainer qualification schedule enrollee================================================
    var trainerQualSchedEnrollee_colDefs = [
        { width: '5px', targets: [0] },  //row number
        { width: '30px', targets: [1] }, //ULI
        { width: '30px', targets: [2] }, //lastname
        { width: '30px', targets: [3] }, //firstname
        { width: '30px', targets: [4] }, //middlename
        { width: '30px', targets: [5] }, //scholarship
        { width: '30px', targets: [6] }, //Grade
        { width: '30px', targets: [7] },
        { width: '30px', targets: [8] },

    ];
    var trainerQualSchedEnrollee_cols = [
        {
            data: null,
            title: '#', // Column header for the row count
            render: function (data, type, row, meta) {
                // Calculate the row count and display it
                return meta.row + 1;
            }
        },
        {  
            data: 'uli', 
            name: 'uli', 
            title: 'ULI',
            render: function (data, type, row){
                return data.length > 15 ? data.slice(0, 15) + '...' : data;
            }
        },
        { data: 'lname', name: 'lname', title: 'Last Name' },
        { data: 'fname', name: 'fname', title: 'Fisrt Name' },
        { data: 'mname', name: 'mname', title: 'Middle Name' },
        { data: 'scholarship', name: 'scholarship', title: 'Scholarship' },
        { 
            data: 'qe_status', 
            name: 'qe_status', 
            title: 'Grade',
            render: function(data, type, row) {   
                return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >1.00</span></a>';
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
        },{
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(data.tq_status ==1){
                    status = "Deactivate"
                }
                return `
                    <div id="table-action">Test</div>
                    `; 
                /* if(data.tq_status ==1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/trainer/schedules/qualification/${row.trainqualID}" class=""  title="View Enrolled Students" status="" >
                                <i class="far fa-eye"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                            <a href="javascript:void(0)" class="editTrainerQualificationModal table-action"
                            data-id = "${row.trainqualID}"
                            data-id2 = "${data.qualificationID}"
                            data-code = "${data.qual_code}"
                            data-started = "${data.date_started}"
                            data-finished = "${data.date_finished}"
                            data-area = "${data.area_conducted}"
                            data-delivery = "${data.learning_delivery}"
                            data-description = "${data.qual_description}"
                            data-nctype = "${data.nc_type}"
                            data-qualType = "taught"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule ${row.trainqualID}" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }else if(data.tq_status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Enrolled Students">
                            <a href="/admin/trainer/${data.id}" class="table-action"  title="Enrolled Students" >
                                <i class="la la-eye"></i>
                            </a>
                        </div>
                        
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule ${row.trainqualID}" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="fa fa-redo"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }     */
            }
        }
        // Add more columns as needed
    ];
    // Get the URL and extract the value after the last slash
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop(); // This will give you the "1" in your example URL

    var tableQual_trainer = $('#trainerqualificationsscheduleEnrollee-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/trainerqualification/schedules/qualification/'+id,
        columnDefs: trainerQualSchedEnrollee_colDefs,
        order: [[1, 'asc']],
        columns: trainerQualSchedEnrollee_cols
    });
    //datatable for trainer qualification schedule enrollee===================================================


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
    //view_add_grade
    $(document).on('click', '.view_add_grade', function(event) {
        event.preventDefault(); 
        alert("Add  or View Grades for enroll ID "+ $(this)[0].getAttribute('data-id'));
    });
    $(document).on('click', '.deact_trai_qual', function(event) {
        event.preventDefault(); 
        var row="";
        var id = $(this).attr('id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;
       // alert(id);
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
       // alert(urlid);
         $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/activate_deactivate_trainerqual',
            data:{
                id: id,
                tq_status: updatedStatus
            },
            success:function(res){
                console.log(res);
                if(res.status == "success") {
                    $('#trainerqualification-table').hide();
                    toastr.success(res.message);
                    setTimeout(function(){
                        reload_table('#trainerqualifications-table','trainerqualification/'+urlid, trainerQual_colDefs, trainerQual_cols, tableQual_trainer);
                        $('.modal-header .close').trigger('click');
                    }, 200)
                }
                setTimeout(function(){
                    $(".alert-area-display").fadeOut('slow'); 
                }, 1500)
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
            },
        });

    });

    $(document).on('click', '.deact_trai_qual_sched', function(event) {
        event.preventDefault(); 
        var row="";
        var id = $(this).attr('id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;
  
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();

         $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/activate_deactivate_trainerqual',
            data:{
                id: id,
                tq_status: updatedStatus
            },
            success:function(res){
                console.log(res);
                if(res.status == "success") {
                    $('#trainerqualification-table').hide();
                    toastr.success(res.message);
                    setTimeout(function(){
                        reload_table('#trainerqualificationsschedule-table','trainerqualification/schedules/'+urlid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer);
                        $('.modal-header .close').trigger('click');
                    }, 200)
                }
                setTimeout(function(){
                    $(".alert-area-display").fadeOut('slow'); 
                }, 1500)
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
            },
        });

    });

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
            trainerid: $('#trainerid').val(),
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

//edit trainer Qualification
$("#saveChangesTrainerQualification").click(function(){
    $("#editTrainersQualificationForm").submit();
});
$("#editTrainersQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesTrainerQualification').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        saveChangesTrainerQualification();
    } else {
        form.reportValidity();
    
        $("#saveChangesTrainerQualification").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editTrainersQualificationForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});
function saveChangesTrainerQualification(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();
   
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-trainer-qualification',
        data:{
            trainerqualid: $('#equalid_').val(),
            qualificationID: $('#equalid2_').val(),
            date_started: $('#edate_started_').val(),
            date_finished: $('#edate_finished_').val(),
            area_conducted: $('#earea_conducted_').val(),
            learning_delivery: $('#elearning_delivery_').val()
        },
        success:function(res){

            $("#saveChangesTrainerQualification").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    if($('#qual_type').val()=="took" ){
                        reload_table('#trainerqualifications-table','trainerqualification/'+tqid, trainerQual_colDefs, trainerQual_cols, tableQual_trainer);
                    }else{
                        reload_table('#trainerqualificationsschedule-table','trainerqualification/schedules/'+tqid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer);
                    }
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
            $("#saveChangesTrainerQualification").html("Save").fadeIn("slow");
        }
    }); 
}
//edit trainer Qualification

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

//show edit trainer qualification modal
var earrayListQualificationDesc = [];
var earrayListQualificationType = [];
var earrayListQualificationID = [];

$(document).on('click', '.editTrainerQualificationModal', function(event) {
    
    $('#equal_code_').html("");
    var qualcode = $(this)[0].getAttribute('data-code');
    var qualdesc = $(this)[0].getAttribute('data-description');
    var nctype = $(this)[0].getAttribute('data-nctype');
    var trianerqualID = $(this)[0].getAttribute('data-id');
    var qualID = $(this)[0].getAttribute('data-id2');
    var qualType = $(this)[0].getAttribute('data-qualType');

    $.ajax({
        type:'post',
        url: baseUrlAction()+'/admin/dropdownsubject',
        data:{},
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include the CSRF token in the headers
        },
        success:function(data){
            var row=""; 
            if(jQuery.isEmptyObject(data)){     
                    row += '<option value="">No Data Available!</option> ';
            }else{ 
                var count=0;
                row += '<option value="'+qualcode+'">'+qualcode+'</option> '; 
                 $.each(data, function(key,value){  
                    row += '<option value="'+count+'">'+value.qual_code+'</option> '; 
                    earrayListQualificationDesc.push(value.qual_description);
                    earrayListQualificationType.push(value.nc_type);
                    earrayListQualificationID.push(value.id);
                    count++;
                }); 
            } 
            $('#equal_code_').append(row);
            $('#equal_description_').val(qualdesc);
            $('#enc_type_').val(nctype);
            $('#equalid_').val(trianerqualID);
            $('#equalid2_').val(qualID);
        }, error:function(err){
            console.log(err);
        }
    });  

    $('#qual_type').val(qualType);
    $('#equalid_').val($(this)[0].getAttribute('data-id'));
    $('#edate_started_').val($(this)[0].getAttribute('data-started'));
    $('#edate_finished_').val($(this)[0].getAttribute('data-finished')); 
    $('#earea_conducted_').val($(this)[0].getAttribute('data-area'));
    $('#elearning_delivery_').val($(this)[0].getAttribute('data-delivery'));
    
    setTimeout(function(){
        $('#editTrainerQualificationModal').modal('show');
    }, 200)
});  
//show edit trainer qualification modal


$('#equal_code_').on('change',  function() {  
    $('#equal_description_').val(earrayListQualificationDesc[$(this).val()]);
    $('#enc_type_').val(earrayListQualificationType[$(this).val()]);
    $('#equalid2_').val(earrayListQualificationID[$(this).val()]);
}); 

//add new trainer qualification
var arrayListQualificationDesc = [];
var arrayListQualificationType = [];
var arrayListQualificationID = [];
$('#addNewtrainerQualification_').on('click',  function() {
    $('#qual_code_').html("");
    $.ajax({
        type:'post',
        url: baseUrlAction()+'/admin/dropdownsubject',
        data:{},
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include the CSRF token in the headers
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
        }, error:function(err){
            console.log(err);
        }
    });  

    setTimeout(function(){
        $('#addTrainerQualificationModal').modal('show');
    }, 200)
}); 
////add new trainer qualification


$('#qual_code_').on('change',  function() {  
    $('#qual_description_').val(arrayListQualificationDesc[$(this).val()]);
    $('#nc_type_').val(arrayListQualificationType[$(this).val()]);
    $('#qualid_').val(arrayListQualificationID[$(this).val()]);
}); 

//add new trainer qualification
var arrayListQualificationDesc = [];
var arrayListQualificationType = [];
var arrayListQualificationID = [];
$('#addNewtrainerQualSchedule_').on('click',  function() {
    $('#qual_code_').html("");
    $.ajax({
        type:'post',
        url: baseUrlAction()+'/admin/dropdownsubject',
        data:{},
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include the CSRF token in the headers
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
////add new trainer qualification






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
    //alert($('#qual_code').val());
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

//Add New Trainers Qualification 
$("#addTrainersQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewTrainersQualification').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewTrainersQualification();
    } else {
        form.reportValidity();
    
        $("#addNewTrainersQualification").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addTrainersQualificationForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

function addNewTrainersQualification(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();
   
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-trainers-qualification-details',
        data:{
            trainerID: tqid,
            qualificationID: $('#qualid_').val(),
            tq_status : 1, 
            tq_type: 2, //1=taugh ("Handled Subjects") | 2=took ("Educ Background")
            date_started: $('#date_started_').val(),
            date_finished: $('#date_finished_').val(),
            area_conducted: $('#area_conducted_').val(),
            learning_delivery: $('#learning_delivery_').val()
        },
        success:function(res){
            $("#addNewTrainersQualification").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addTrainersQualificationForm input[type='text']").val("");
                $('#trainerqualification-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#trainerqualifications-table','trainerqualification/'+tqid, trainerQual_colDefs, trainerQual_cols, tableQual_trainer);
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
$("#addNewTrainersQualification").click(function(){
    $("#addTrainersQualificationForm").submit();
});
//Add New Trainers Qualification 

//Add New Trainers Qualification Schedule 
$("#addTrainersQualScheduleForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewTrainersQualSchedule').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewTrainersQualSchedule();
    } else {
        form.reportValidity();
    
        $("#addNewTrainersQualSchedule").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addTrainersQualScheduleForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

function addNewTrainersQualSchedule(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();
   
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-trainers-qualification-schedule-details',
        data:{
            trainerID: tqid,
            qualificationID: $('#qualid_').val(),
            tq_status : 1, 
            tq_type: 1, //1=taugh ("Handled Subjects") | 2=took ("Educ Background")
            date_started: $('#date_started_').val(),
            date_finished: $('#date_finished_').val(),
            area_conducted: $('#area_conducted_').val(),
            learning_delivery: $('#learning_delivery_').val()
        },
        success:function(res){
            $("#addNewTrainersQualSchedule").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addTrainersQualScheduleForm input[type='text']").val("");
                $('#trainerqualification-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#trainerqualificationsschedule-table','trainerqualification/schedules/'+tqid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer);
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
            $("#addNewTrainersQualSchedule").html("Submit").fadeIn("slow");
        }
    });
}
$("#addNewTrainersQualSchedule").click(function(){
    $("#addTrainersQualScheduleForm").submit();
});
//Add New Trainers Qualification  Schedule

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