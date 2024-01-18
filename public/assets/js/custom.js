$(function() {
    //display TOR details =========================
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction()+'/student-info-tor',
        data:{
            id:urlid
        },
        success:function(data){
            $.each(data, function(key,value){  
                $("#tor_name").html(value.fname+" "+value.mname+" "+value.lname);
                $("#tor_address").html(value.street);
                $("#tor_guardian").html(value.guardian_name);
                $("#tor_elementary").html(value.guardian_name);
                $("#tor_birthdate").html(value.birthdate);   
            }); 
   
        }, error:function(err){
            console.log(err);
           /// alert("Naay Error!");
        }
    });    

    
    $.ajax({
        type:'get',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction()+'/trainer/schedules/qualification/viewgrades2/'+urlid,
        data:{
            id:urlid
        },
        success:function(data){
           
            var count=0;
            var allCategory = [];
            var rowCount=0;
            $.each(data, function(key,value){ 
                rowCount++;
            });
           
            $.each(data, function(key,value){  
                var row="";
                row +='<tr class="torGrades" style="margin-top: 20px; margin-bottom: 20px; padding-left: 10px">';
                    if(count==0){
                        row += '<td rowspan="'+rowCount+'" class="one" style="border-right: 1px solid black;border-left: 1px solid black; vertical-align: top; padding-left: 10px; border-top: 1px solid black; background; yellow" scope="row"><span id="qualificationame1"></span></td>';
                    }
                   
                        if(!allCategory.includes(value.comp_category)){
                            row += '<td class="two2" style="border-right: 1px solid black;height: auto;border-top: 1px solid black; padding-top: 10px; margin-top: 10px">';
                            row += '<b>'+value.comp_category+'</b><p></p>';
                        }else{
                            row += '<td class="two2" style="height:auto; border-right: 1px solid black; margin-top: -1px; " >';
                        }
                        row += '<div style="margin-left: 20px"><span>'+value.comp_desc+'</span></div>';
                        row += '</td>';
         
                        if(!allCategory.includes(value.comp_category)){
                            row += '<td class="three2" style="border-right: 1px solid black;border-top: 1px solid black; padding-top: 30px; margin-top: 10px" ><p style="color: white; "><b>&nbsp;&nbsp;</b></p>'+value.grades;
                        }else{
                            row += '<td class="three2" style="border-right: 1px solid black " ><p>'+value.grades+'</p>';
                        }
                        row += '</td>';

                        if(!allCategory.includes(value.comp_category)){
                            row += ( value.grades >= 5 )? '<td class="four2 remarks" style="border-right: 1px solid black;border-top: 1px solid black;padding-top: 30px; margin-top: 10px"><p ></p>Not Yet Competent</td>': '<td class="four2 remarks" style="border-right: 1px solid black;border-top: 1px solid black;padding-top: 30px; margin-top: 10px"><p></p>Competent</td>';
                        }else{
                            row += ( value.grades >= 5 )? '<td class="four2 remarks" style="border-right: 1px solid black;padding-top: 30px; margin-top: 10px">Not Yet Competent</td>': '<td class="four2 remarks" style="border-right: 1px solid black;">Competent</td>';
                        }

                        allCategory.push(value.comp_category);
                   
                row +='</tr>';
                count++;
                $("#table_TOR").append(row);
            }); 
            var row2="";
            row2 +='<tr>';
                row2 +='<td style="font-weight: bold;text-align:center; border-top: 1px solid black;border-left: 1px solid black;border-right: 1px solid black;" colspan="4" >GRADUATED: Conferred the Certificate of Training in <span id="qualificationName2"></span> on <input type="text" style="text-align: center;font-weight: bold;border: none; width: 150px"/> during the <input type="text" style="text-align: center;font-weight: bold;border: none; width: 40px"/> Commencement Exercises at Lupon School of Fisheries, Lupon, Davao Oriental  </td>';
            row2 +='</tr>';
            row2 +='<tr>';
                row2 +='<td style="text-align:center; border: 1px solid black;" colspan="4" >XXXXXXXXXXXXXXXXXXXXXXXXXXXXX <span style="color:red; font-weight:bold">Transcript Closed</span> XXXXXXXXXXXXXXXXXXXXXXXXXXXXX<br/> Anything below this line is not VALID</td>';
            row2 +='</tr>';
            row2 +='<tr>';
                row2 +='<td style="text-align:center; " colspan="4" >&nbsp;&nbsp;</td>';
            row2 +='</tr>';
            row2 +='<tr>';
                row2 +='<td style="text-align:center; " colspan="4" >&nbsp;&nbsp;</td>';
            row2 +='</tr>';
            row2 +='<tr>';
                row2 +='<td style="text-align:left;border:none; color: black" colspan="4" ><b>Remarks:</b>  <input type="text" style="width: 300px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;"/></td>';
            row2 +='</tr>';
            row2 +='<tr>';
                row2 +='<td colspan="4" id="seal" >';
                    row2 +='<img src="/assets/js/seal.png" style="max-width: 100%; height: auto;" />';
                row2 +='</td>';
            row2 +='</tr>';
            $("#table_TOR").append(row2);
              
        }, error:function(err){
            console.log(err);
          //  alert("Naay Error!");
        }
    });  

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction()+'/qualification-info-tor',
        data:{
            id:urlid
        },
        success:function(data){
            val="";
            val2="";
            $.each(data, function(key,value){  
                val = value.qual_description+" "+value.nc_type+" ("+value.hours+") SY-"+value.sy;
                val2 = value.qual_description+" "+value.nc_type;
                
                setTimeout(function(){
                    $("#qualificationame1").html(val); 
                    $("#qualificationName2").html(val2); 
                    
                }, 1000)
                
            }); 
            $("#table_TOR").attr('style','color:black;font-weight: 400;');
           
        }, error:function(err){
            console.log(err);
           // alert("Naay Error!");
        }
    });   
    $("#seal").attr('src', 'assets/js/Header2.png');
    //display TOR details =========================

    //datatable for student qualification schedule================================================
    var studentQualSched_colDefs = [
        { width: '50px', targets: [0] },
        { width: '80px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '30px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '10px', targets: [7] },
        { width: '30px', targets: [8] },

    ];
    var studentQualSched_cols = [
        { data: 'qual_code', name: 'qual_code', title: 'Code' },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { data: 'date_started', name: 'date_started', title: 'Started' },
        { data: 'date_finished', name: 'date_finished', title: 'Finished' },
        { data: 'sy', name: 'sy', title: 'SY' },
        { data: 'fullname', name: 'fullname', title: 'Trainer' },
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
        },
        {
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(data.tq_status ==1){
                    status = "Deactivate"
                }
                if(data.tq_status ==1){ //class="view_student_grades"
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/student/schedules/enrolled/${row.enrollID}"  data-id="${row.enrollID}"  title="View Enrolled Grades" status="" >
                                <i class="fa fa-eye text-success mr-1"></i>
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
                            data-sy = "${data.sy}"
                            data-qualType = "taught"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit text-warning mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash text-danger mr-1"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }else if(data.tq_status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/trainer/schedules/qualification/${data.trainqualID}" class=""  title="View Enrolled Students" status="" >
                                <i class="fa fa-user text-success mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="fa fa-redo text-info mr-1"></i>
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

    var tableQual_trainer = $('#studentqualificationsschedule-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/studentqualification/schedules/'+id,
        columnDefs: studentQualSched_colDefs,
        order: [[3, 'desc']],
        columns: studentQualSched_cols
    });
    //datatable for student qualification schedule===================================================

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

                if(row.status == 1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Diploma">
                            <button style="border:none" 
                                data-id = "${data.id}"
                                data-name = "${data.name}"
                                data-description = "${data.description}" 
                                class="editDiplomaModal table-action" title="Edit Diploma" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning mr-1"></i>
                            </button>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="javascript:void(0)" class="deact_diploma" title="${status} Diploma" id="${data.id}" status="${data.status}" class="trash_action">
                                <i class="la la-trash text-danger mr-1"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }else if(row.status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_diploma"  title="${status} Diploma" id="${data.id}" status="${data.status}" >
                                <i class="fa fa-redo text-info mr-1"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }    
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
                if(row.subj_status ==1){
                    status = "Deactivate"
                }
                if(row.subj_status == 1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Subject">
                            <button 
                            data-id = "${data.id}"
                            data-code = "${data.subj_code}"
                            data-units = "${data.units}"
                            data-description = "${data.subj_description}" 
                            style="border:none" class="editSubjectModal table-action" title="Edit Diploma" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning mr-1"></i>
                            </button>
                        </div>
                        
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_subject" title="${status} Subject" id="${data.id}" status="${data.subj_status}" class="trash_action">
                                <i class="la la-trash text-danger mr-1"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }else if(row.subj_status == 0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                        <a href="" class="deact_subject" title="${status} Subject" id="${data.id}" status="${data.subj_status}" class="trash_action">
                            <i class="fa fa-redo text-info mr-1"></i>
                        </a>
                        </div>
                    </div>   
                    `; 
                }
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
        { width: '20px', targets: [5] },
    ];
    var qualification_cols = [
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'qual_code', name: 'qual_code', title: 'Code' },
        { data: 'nc_type', name: 'nc_type', title: 'NC Type'},
        { data: 'hours', name: 'hours', title: 'Hours'},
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
                        data-hours = "${data.hours}"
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
        { width: '300px', targets: [1] },
        { width: '40px', targets: [2] },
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
                       
                        style="border:none" class="editQualificationCompModalButton table-action" title="Edit Qualification" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit"></i>
                        </button>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="" class="deact_qual_competency"  title="${status} Qualification Schedule" id="${data.id}" status="${row.comp_status}" >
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

    var table_qualification_competency = $('#qualification-competencies-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/qualification/competencies/'+id,
        columnDefs:qualification_competencies_colDefs,
        order: [[0, 'asc']],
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
        { data: 't_lname', name: 't_lname', title: 'Last Name' },
        { data: 't_fname', name: 't_fname', title: 'First Name' },
        { data: 't_mname', name: 't_mname', title: 'Middle Name' },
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
                if(data.t_status == 1){
                    status = "Deactivate"
                }
                if(row.t_status == 1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/trainer/${data.id}" class="table-action"  title="View Profile" >
                                <i class="la la-eye text-success mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                            <a href="/admin/trainer/schedules/${data.id}" class="table-action"  title="View Schedules" >
                                <i class="la la-list text-info mr-1"></i>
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
                                <i class="la la-edit text-warning mr-1"></i>
                            </button>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trainer"  title="${status} Trainer" id="${row.id}" status="${row.t_status}" class="trash_action">
                                <i class="la la-trash text-danger mr-1"></i>
                            </a>
                            
                        </div>
                    </div>   
                    `;  
                }else if(row.t_status == 0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/trainer/${data.id}" class="table-action"  title="View Profile" >
                                <i class="la la-eye text-success mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                            <a href="/admin/trainer/schedules/${data.id}" class="table-action"  title="View Schedules" >
                                <i class="la la-list text-info mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trainer"  title="${status} Trainer" id="${row.id}" status="${row.t_status}" class="trash_action">
                                <i class="fa fa-redo text-info mr-1"></i>
                            </a>
                            
                        </div>
                    </div>   
                    `;  
                }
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
        order: [[0, 'asc']],
        columns: trainer_cols
    });
    //datatable for trainer================================================================

    //datatable for trainer qualification=========================================================
    var trainerQual_colDefs = [
        { width: '30px', targets: [0] },
        { width: '30px', targets: [1] },
        { width: '10px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '35px', targets: [4] },
        { width: '35px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '20px', targets: [7] },
    ];
    var trainerQual_cols = [
        { data: 'qual_code', name: 'qual_code', title: 'Code' },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'area_conducted', name: 'area_conducted', title: 'Area' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { data: 'date_started', name: 'date_started', title: 'From' },
        { data: 'date_finished', name: 'date_finished', title: 'To' },
        {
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
                                <i class="la la-edit text-warning mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual"  title="${status} Qualification" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash text-danger mr-1"></i>
                            </a>
                        </div>
                    </div>   
                `;  
                }else if(row.tq_status == '0'){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_qual" title="${status} Qualification" id="${data.id}" status="${row.tq_status}" >
                                    <i class="fas fa-redo text-info mr-1"></i>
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
        order: [[4, 'desc']],
        columns: trainerQual_cols
    });
    //datatable for trainer qualification=========================================================

    //datatable for trainer qualification schedule================================================
    var trainerQualSched_colDefs = [
        { width: '50px', targets: [0] },
        { width: '80px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '30px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '10px', targets: [7] },
        { width: '10px', targets: [8] },
        { width: '30px', targets: [9] },

    ];
    var trainerQualSched_cols = [
        { data: 'qual_code', name: 'qual_code', title: 'Code' },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { data: 'date_started', name: 'date_started', title: 'Started' },
        { data: 'date_finished', name: 'date_finished', title: 'Finished' },
        { data: 'sy', name: 'sy', title: 'SY' },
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
                                <i class="fa fa-user text-success mr-1"></i>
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
                            data-sy = "${data.sy}"
                            data-qualType = "taught"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit text-warning mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash text-danger mr-1"></i>
                            </a>
                        </div>
                    </div>   
                    `;  
                }else if(data.tq_status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/trainer/schedules/qualification/${data.trainqualID}" class=""  title="View Enrolled Students" status="" >
                                <i class="fa fa-user text-success mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="fa fa-redo text-info mr-1"></i>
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
        order: [[3, 'desc']],
        columns: trainerQualSched_cols
    });
    //datatable for trainer qualification schedule===================================================

    //datatable for trainer qualification schedule enrollee================================================
    var trainerQualSchedEnrollee_colDefs = [
        { width: '5px', targets: [0] },  //row number
       /*  { width: '30px', targets: [1] }, //ULI */
        { width: '30px', targets: [1] }, //lastname
        { width: '30px', targets: [2] }, //firstname
        { width: '30px', targets: [3] }, //middlename
        { width: '30px', targets: [4] }, //scholarship
        { width: '30px', targets: [5] }, //Grade
        { width: '30px', targets: [6] },
        { width: '30px', targets: [7] },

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
       /*  {  
            data: 'uli', 
            name: 'uli', 
            title: 'ULI',
            render: function (data, type, row){
                return data.length > 15 ? data.slice(0, 15) + '...' : data;
            }
        }, */
        { data: 'lname', name: 'lname', title: 'Last Name' },
        { data: 'fname', name: 'fname', title: 'Fisrt Name' },
        { data: 'mname', name: 'mname', title: 'Middle Name' },
        { data: 'scholarship', name: 'scholarship', title: 'Scholarship' },
        { 
            data: 'qe_status', 
            name: 'qe_status', 
            title: 'Grade',
            render: function(data, type, row) {   
                var avg = parseFloat(row.average).toFixed(2);
                if(avg>0){
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >'+avg+'</span></a>';
                }else{
                    return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >'+avg+'</span></a>';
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
        },{
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(data.qe_status ==1){
                    status = "Deactivate"
                }
                
                var avg = parseFloat(row.average).toFixed(2);
                if(avg<=0){
                    if(data.qe_status ==1){
                        return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Enrollee ">
                                <a href="javascript:void(0)" class="editQualificationEnrolleeModal table-action"
                                data-id = "${row.enrollID}"
                                data-scholarship = "${row.scholarship}"
                                data-fname = "${row.fname}"
                                data-mname = "${row.mname}"
                                data-lname = "${row.lname}"
                                style="border:none" title="Edit Enrollee" >
                                    <i class="la la-edit text-warning mr-1"></i>
                                </a>
                            </div>
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_qual_sched_enrollee"  title="${status} Enrollee" id="${row.enrollID}" status="${row.qe_status}" >
                                    <i class="la la-trash text-danger mr-1"></i>
                                </a>
                            </div>
                        </div>   
                        `;  
                    }else if(data.qe_status ==0){
                        return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_qual_sched_enrollee"  title="${status} Enrollee" id="${row.enrollID}" status="${row.qe_status}" >
                                    <i class="fa fa-redo text-info mr-1"></i>
                                </a>
                            </div>
                        </div>   
                        `;  
                    }  
                }else{
                    return `No Actions`;  
                }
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
        order: [[2, 'asc']],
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
        var selectedOptionHtml = $(this).find('option:selected').html();
        $('#add_region').val(selectedOptionHtml);
        $('#province').removeAttr('disabled');
        $('#province').ph_locations('fetch_list', [{"region_code": region_code}]);
    });

    $('#province').on('change', function(){ 
        var province_code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').html();
        $('#add_province').val(selectedOptionHtml);
        $('#city').removeAttr('disabled');
        $('#city').ph_locations( 'fetch_list', [{"province_code": province_code}]);
    });
    $('#city').on('change', function(){ 
        var city_code = $(this).val();
        $('#barangay').removeAttr('disabled');
        var selectedOptionHtml = $(this).find('option:selected').html();
        $('#add_city').val(selectedOptionHtml);
        $('#barangay').ph_locations( 'fetch_list', [{"city_code": city_code}]);
    });
    $('#barangay').on('change', function(){ 
        var barangay_code = $(this).val();
        $('#barangay').removeAttr('disabled');
        var selectedOptionHtml = $(this).find('option:selected').html();
        $('#add_barangay').val(selectedOptionHtml);
     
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
                mobile: $('#mobile').val(),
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
    //save Enrollee Grades
    $('.modal-footer').on('click', '#saveEnrolleeGrades', function() {
        var arrayIDs = $('#allID').val().split(",");
        //alert(arrayIDs.length);
        var allgrades = [];
        for(var a=0; a< (arrayIDs.length-1); a++){
            var grade = $('#input-'+arrayIDs[a]).val();
            allgrades.push(grade);
        }
        var row="";
        //alert(allgrades);
        $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/trainer/schedules/qualification/input-grade',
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
                reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, table_trainer,2,"DESC");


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
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+row.enrollID+'">'+average+'</span>';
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
                                <a href="javascript:void(0)" class="table-action saveIndividualGrade" data-id="${row.enrollID}"  title="View Schedules" >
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
            ajax: baseUrlAction()+'/trainer/schedules/qualification/viewgrades/'+enrollID,
            columnDefs: enrolleegrade_colDefs,
            order: [[1, 'asc']],
            columns: enrolleegrade_cols,
            pageLength:20
        });

    }
    $('#enrolleegrades-table').on('click', '.saveIndividualGrade', function() {
        var id = $(this)[0].getAttribute('data-id');
        var newgrade = $('#input-'+id).val();
        var row;
        $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/save_changes_grade',
            data:{
                id: id,
                grades: newgrade
            },
            success:function(res){
                console.log(res);
                $('#enrolleegrades-table').hide();
                if(res.status == "success") {
                    toastr.success(res.message);
                    view_grades($('#enrollIDtext').val()); //reload table in modal
                }

                //reload table in background
                var url = window.location.href;
                var parts = url.split('/');
                var urlid = parts.pop();
                reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, table_trainer,2,"asc");

                $('#enrolleegrades-table').show(200);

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

    $('#enrolleegrades-table').on('click', '.enable-edit', function() {
        
        var id = $(this)[0].getAttribute('data-id'); 

        Swal.fire({
            title: "Are you sure want to edit this grade ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed to edit grade !"
        }).then(function(result) {
            if (result.value) {
                var oldhtml = $('#inactive-' + id).html();
                var newhtml = '<input style="width: 70px" type="number" class="label label-lg font-weight-bold label-inline" id="input-' + id + '" value="' + oldhtml + '" />';
                $('#inactive-' + id).html(newhtml);
                $('#save-' + id).fadeIn();
                $('#inactive-' + id).removeClass("label label-lg font-weight-bold label-inline label-light-danger");
                
                $('.enable-edit[data-id="' + id + '"]').html('<i class="la la-close">');
                $('.enable-edit[data-id="' + id + '"]').addClass("enable-close");
                $('.enable-edit[data-id="' + id + '"]').removeClass("enable-edit");
            }
        });

    });
    $('#enrolleegrades-table').on('click', '.enable-close', function() {

        var id = $(this)[0].getAttribute('data-id');
        var oldhtml = $('#input-'+id).val();
       
        $('#inactive-'+id).html(oldhtml);
        $(this).html('<i class="la la-edit"></i>');
        
        $(this).addClass("enable-edit");
        $(this).removeClass("enable-close");

        $('#save-'+id).fadeOut();
        $('#inactive-' + id).addClass("label label-lg font-weight-bold label-inline label-light-danger");
    });

    $('#studentqualificationsschedule-table').on('click', '.view_student_grades', function() {
       
        var enrollID = $(this)[0].getAttribute('data-id');
        $('#enrollIDtext').val(enrollID);

        //datatable for viewgrades================================================================
        view_grades(enrollID);
        //datatable for viewgrades================================================================ 

        setTimeout(function(){
            $('#inputViewCompGrades').modal('show');
        }, 100) 
    });

    $('#trainerqualificationsscheduleEnrollee-table').on('click', '.view_add_grade', function() {
       
        var enrollID = $(this)[0].getAttribute('data-id');
        $('#enrollIDtext').val(enrollID);

        //datatable for viewgrades================================================================
        view_grades(enrollID);
        //datatable for viewgrades================================================================ 

        setTimeout(function(){
            $('#inputViewCompGrades').modal('show');
        }, 100) 
    });

    $(document).on('click', '.deact_subject', function(event) {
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
        Swal.fire({
            title: "Are you sure want to "+$(this).attr('title')+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type:'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:  baseUrlAction()+'/admin/activate_deactivate_subject',
                    data:{
                        id: id,
                        subj_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#subject-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#subject-table','subject', subject_colDefs, subject_cols, table_subject,1,"ASC");  
                                $('.modal-header .close').trigger('click');
                            }, 500)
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
            }
        });

    });

    $(document).on('click', '.deact_diploma', function(event) {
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
        Swal.fire({
            title: "Are you sure want to "+$(this).attr('title')+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type:'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:  baseUrlAction()+'/admin/activate_deactivate_diploma',
                    data:{
                        id: id,
                        status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#diploma-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#diploma-table','diploma', diploma_colDefs, diploma_cols, table_diploma,0,"ASC");
                                $('.modal-header .close').trigger('click');
                            }, 100)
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
            }
        });

    });

    $(document).on('click', '.deact_trainer', function(event) {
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
        Swal.fire({
            title: "Are you sure want to "+$(this).attr('title')+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type:'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:  baseUrlAction()+'/admin/activate_deactivate_trainer',
                    data:{
                        id: id,
                        t_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#trainer-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#trainer-table','trainer', trainer_colDefs, trainer_cols, table_trainer,0,"ASC");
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
            }
        });

    });
    
    $(document).on('click', '.deact_trai_qual_sched_enrollee', function(event) {
        event.preventDefault(); 
        var row="";
        var id = $(this).attr('id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;
  
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();

        Swal.fire({
            title: "Are you sure want to "+$(this).attr('title')+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type:'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:  baseUrlAction()+'/admin/activate_deactivate_qual_sched_enrollee',
                    data:{
                        id: id,
                        qe_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#trainerqualificationsscheduleEnrollee-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){ 
                                reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, tableQual_trainer,2,"ASC");
                                $('.modal-header .close').trigger('click');
                            }, 100)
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
            }
        });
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
        Swal.fire({
            title: "Are you sure want to "+$(this).attr('title')+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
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
                            $('#trainerqualifications-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#trainerqualifications-table','trainerqualification/'+urlid, trainerQual_colDefs, trainerQual_cols, tableQual_trainer,4,"DESC");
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
            }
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

        Swal.fire({
            title: "Are you sure want to "+$(this).attr('title')+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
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
                            $('#trainerqualificationsschedule-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#trainerqualificationsschedule-table','trainerqualification/schedules/'+urlid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer,3,"DESC");
                                $('.modal-header .close').trigger('click');
                            }, 100)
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
            }
        });


    });
    $(document).on('click', '.deact_qual_competency', function(event) {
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
            url:  baseUrlAction()+'/admin/activate_deactivate_qual_competency',
            data:{
                id: id,
                comp_status: updatedStatus
            },
            success:function(res){
                console.log(res);
                if(res.status == "success") {
                    $('#qualification-competencies-table').hide();
                    toastr.success(res.message);
                    setTimeout(function(){
                        reload_table('#qualification-competencies-table','qualification/competencies/'+urlid, qualification_competencies_colDefs, qualification_competencies_cols, table_qualification_competency);
                        $('.modal-header .close').trigger('click');
                    }, 500)
                }
                setTimeout(function(){
                    $(".alert-area-display").fadeOut('slow'); 
                }, 600)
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
                    reload_table2('#diploma-table','diploma', diploma_colDefs, diploma_cols, table_diploma,0,"ASC");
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
            $("#subject-table").hide();
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#subject-table','subject', subject_colDefs, subject_cols, table_subject,1,"ASC");  
                    $('.modal-header .close').trigger('click');
                }, 500)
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


//edit enrollee
$("#saveChangesQualScheduleEnrollee").click(function(){
    $("#editQualScheduleEnrolleeForm").submit();
});
$("#editQualScheduleEnrolleeForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesQualScheduleEnrollee').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        saveChangesQualScheduleEnrollee();
    } else {
        form.reportValidity();
    
        $("#saveChangesQualScheduleEnrollee").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editQualScheduleEnrolleeForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});
function saveChangesQualScheduleEnrollee(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-enrollee',
        data:{
            id: $('#equalid_').val(),
            scholarship: $('#escholarship').val()
        },
        success:function(res){

            $("#saveChangesQualScheduleEnrollee").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){ 
                    reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, tableQual_trainer,2,"ASC");
                    $('.modal-header .close').trigger('click');
                }, 100)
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
            $("#saveChangesQualScheduleEnrollee").html("Save").fadeIn("slow");
        }
    }); 
}
//edit enrollee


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
            hours: $('#equal_hours').val(),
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
                }, 500)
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
                    reload_table2('#trainer-table','trainer', trainer_colDefs, trainer_cols, table_trainer,0,"ASC");  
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
            learning_delivery: $('#elearning_delivery_').val(),
            sy: $('#esy_').val()
        },
        success:function(res){

            $("#saveChangesTrainerQualification").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    if($('#qual_type').val()=="took" ){
                        reload_table2('#trainerqualifications-table','trainerqualification/'+tqid, trainerQual_colDefs, trainerQual_cols, tableQual_trainer,4,"DESC");
                    }else{
                        reload_table2('#trainerqualificationsschedule-table','trainerqualification/schedules/'+tqid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer,3,"DESC");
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

//add new enrollee


//add new enrollee
$("#addNewQualScheduleEnrollee").click(function(){
    $("#addQualScheduleEnrolleeForm").submit();
});

$("#addQualScheduleEnrolleeForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewQualScheduleEnrollee').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewQualScheduleEnrollee();
    } else {
        form.reportValidity();
    
        $("#addNewQualScheduleEnrollee").html("Enroll").fadeIn("slow");
        setTimeout(function () {
          $("#addQualScheduleEnrolleeForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

function addNewQualScheduleEnrollee(){
    
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-enrollee',
        data:{
            user_id: $('#listOfStudents').val(),
            trainer_qualID: urlid,
            scholarship: $('#scholarship').val(),
            qe_status: 1
        },
        success:function(res){
            $("#addNewQualScheduleEnrollee").html("Enroll").fadeIn("slow");
            if( res.status == "success" ){
                $("#addQualScheduleEnrolleeForm input[type='text']").val("");
                $('#trainerqualificationsscheduleEnrollee-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, table_trainer,2,"ASC");
                    $('.modal-header .close').trigger('click');
                }, 500)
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
            $("#addNewQualScheduleEnrollee").html("Enroll").fadeIn("slow");
        }
    }); 
}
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

//editQualificationEnrolleeModal
//show edit qualification enrollee modal
$('#trainerqualificationsscheduleEnrollee-table').on('click', '.editQualificationEnrolleeModal', function() {
    var name = $(this)[0].getAttribute('data-lname')+", "+$(this)[0].getAttribute('data-fname')+" "+$(this)[0].getAttribute('data-mname')
    $('#elistOfStudents').val(name);
    $('#escholarship').val($(this)[0].getAttribute('data-scholarship'));
    $('#equalid_').val($(this)[0].getAttribute('data-id'));
    
    setTimeout(function(){
        $('#editQualSchedEnrolleeModal').modal('show');
    }, 200)
});  
//show edit qualification enrollee modal
//show edit qualification modal
$('#qualification-table').on('click', '.editQualificationModal', function() {
    $('#equal_description').val($(this)[0].getAttribute('data-description'));
    $('#equal_code').val($(this)[0].getAttribute('data-code'));
    $('#enc_type').val($(this)[0].getAttribute('data-nc'));
    $('#qualid').val($(this)[0].getAttribute('data-id'));
    $('#equal_hours').val($(this)[0].getAttribute('data-hours'));
    setTimeout(function(){
        $('#editQualificationModal').modal('show');
    }, 200)
});                     
//show edit qualification modal

//show edit qualification competency modal
$('#qualification-competencies-table').on('click', '.editQualificationCompModalButton', function() {
    //alert($(this)[0].getAttribute('data-category'));
    $('#equalid').val($(this)[0].getAttribute('data-id'));
    $('#ecomp_category').val($(this)[0].getAttribute('data-category'));
    $('#ecomp_desc').val($(this)[0].getAttribute('data-description'));

    setTimeout(function(){
        $('#editQualificationCompModal').modal('show');
    }, 200)
});                     
//show edit qualification competency modal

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
    $('#esy_').html("");
    //dynamic SY dropdown
    // Get the select element
    var selectElement = document.getElementById("esy_");

    // Get the current year
    var currentYear = new Date().getFullYear();

    // Generate options for school years two years backward
    for (var i = currentYear - 2; i <= currentYear+1; i++) {
        // Determine the school year format (e.g., 2021-2022)
        var syStart = i;
        var syEnd = i + 1;
        var sy = syStart + "-" + syEnd;

        // Create an option element and set its value and text
        var option = document.createElement("option");
        option.value = sy;
        option.textContent = sy;

        // Append the option to the select element
        selectElement.appendChild(option);
    }
    //dynamic SY dropdown

    var qualcode = $(this)[0].getAttribute('data-code');
    var qualdesc = $(this)[0].getAttribute('data-description');
    var nctype = $(this)[0].getAttribute('data-nctype');
    var trianerqualID = $(this)[0].getAttribute('data-id');
    var qualID = $(this)[0].getAttribute('data-id2');
    var qualType = $(this)[0].getAttribute('data-qualType');
    var sy = $(this)[0].getAttribute('data-sy');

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
            $('#esy_').val(sy);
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
$('#addQualificationCompetencyModal').on('click',  function() {
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();

    $('#qualid').val(tqid);
    $('#addQualificationCompModal').modal('show');
}); 
////add new trainer qualification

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
//add new enrollee
$('#addNewrQualScheduleEnrollee_').on('click',  function() { 
     var newOptions = [];   
     var selectElement = $('.selectpicker'); 
     $.ajax({
        type:'get',
        url: baseUrlAction()+'/list-students',
        data:{},
        success:function(data){       			
            if(jQuery.isEmptyObject(data)){          
                selectElement.append( $('<option>',{ value: '', text: 'No suggestion available' }));
            }else{ 
                $.each(data, function(key,value){  
                    var name = value.lname+", "+value.fname;
                    if(value.mname != null) {
                        name+=" "+value.mname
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
        $('#addQualSchedEnrolleeModal').modal('show'); 
    }, 200)
}); 
//add new enrollee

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

    //dynamic SY dropdown
    // Get the select element
    var selectElement = document.getElementById("sy_");

    // Get the current year
    var currentYear = new Date().getFullYear();

    // Generate options for school years two years backward
    for (var i = currentYear - 2; i <= currentYear+1; i++) {
        // Determine the school year format (e.g., 2021-2022)
        var syStart = i;
        var syEnd = i + 1;
        var sy = syStart + "-" + syEnd;

        // Create an option element and set its value and text
        var option = document.createElement("option");
        option.value = sy;
        option.textContent = sy;

        // Append the option to the select element
        selectElement.appendChild(option);
    }
    //dynamic SY dropdown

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

//Add New Competency 
$("#addQualificationCompetencyForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewQualificationCompetency').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        addNewQualificationCompetency();
    } else {
        form.reportValidity();
    
        $("#addNewQualificationCompetency").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addQualificationCompetencyForm input").removeClass('invalid-input');
        }, 2000);
    }
});

function addNewQualificationCompetency(){
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-competency-details',
        data:{
            qual_id: $('#qualid').val(),
            comp_category: $('#comp_category').val(),
            comp_desc: $('#comp_desc').val(),
            comp_status: 1
        },
        success:function(res){
            $("#addNewQualificationCompetency").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addQualificationCompetencyForm input[type='text']").val("");
                $('#qualification-competencies-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#qualification-competencies-table','qualification/competencies/'+$('#qualid').val(), qualification_competencies_colDefs, qualification_competencies_cols, table_qualification_competency);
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
            $("#addNewQualificationCompetency").html("Submit").fadeIn("slow");
        }
    }); 
}
$("#addNewQualificationCompetency").click(function(){
    $("#addQualificationCompetencyForm").submit();
});
//Add New Competency 

//edit Competency
$("#saveChangesQualificationCompetency").click(function(){
    $("#editQualificationCompetencyForm").submit();
});
$("#editQualificationCompetencyForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesQualificationCompetency').html("Processing...");
    var form = $(this)[0];
   
    if (form.checkValidity() ) {
        saveChangesQualificationCompetency();
    } else {
        form.reportValidity();
    
        $("#saveChangesQualificationCompetency").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editQualificationCompetencyForm input").removeClass('invalid-input');
        }, 2000);
    
    }
});

   
function saveChangesQualificationCompetency(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-qualification-competency',
        data:{
            id: $('#equalid').val(),
            comp_category: $('#ecomp_category').val(),
            comp_desc: $('#ecomp_desc').val()
        },
        success:function(res){
            $("#saveChangesQualificationCompetency").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                $('#qualification-competencies-table').hide();
                 toastr.success(res.message);
                 setTimeout(function(){
                    reload_table('#qualification-competencies-table','qualification/competencies/'+urlid, qualification_competencies_colDefs, qualification_competencies_cols, table_qualification_competency);
                    $('.modal-header .close').trigger('click');
                }, 800)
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
            $("#saveChangesQualificationCompetency").html("Save").fadeIn("slow");
        }
    }); 
}
//edit Competency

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
            hours : $('#qual_hours').val(),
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
            $("#addNewTrainersQualification").html("Add").fadeIn("slow");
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
            $("#addNewTrainersQualification").html("Add").fadeIn("slow");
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
            learning_delivery: $('#learning_delivery_').val(),
            sy: $('#sy_').val()
        },
        success:function(res){
            $("#addNewTrainersQualSchedule").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addTrainersQualScheduleForm input[type='text']").val("");
                $('#trainerqualification-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#trainerqualificationsschedule-table','trainerqualification/schedules/'+tqid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer,3,"DESC");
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

    $("#downloadButton").click(function () {
        Swal.fire({
            title: "Are you sure want to print this Transcript ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed to printing !"
        }).then(function(result) {
            if (result.value) {
                
                var $printableDiv = $('#divtopdf').clone();

                var $printableDiv2 = $('#divtopdf').clone();
                $('#divtopdf').html("");
                // Add header to the cloned div
                /* var $header = $('<header>Your Header Content Goes Here</header>');
                $printableDiv.prepend($header); */
                //$('body').html("");
                // Append the cloned div to the body
                $printableDiv2.appendTo('body');
                
                // Trigger the print window
                window.print();
                // Remove the cloned div after printing
                $printableDiv2.remove();
                
                $('#masker').html($printableDiv);
              
            }
        });
        
        
    });
});