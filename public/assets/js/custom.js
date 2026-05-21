
// Password Verification for Comply Modal
$(document).on('submit', '#passwordVerificationForm', function(e) {
    e.preventDefault();
    var password = $('#verifyPassword').val();
    var advEnrolledSubID = $('#advEnrolledSubID').val();

    $.ajax({
        type: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction() + '/admin/verify-password-comply',
        data: JSON.stringify({
            password: password,
            advEnrolledSubID: advEnrolledSubID
        }),
        contentType: 'application/json',
        success: function(resp) {
            if(resp.success) {
                // Hide verification step, show grade input step
                $('#passwordVerificationStep').fadeOut('fast', function() {
                    $('#gradeInputStep').fadeIn('fast');
                });

                // Toggle buttons
                $('#verifyPasswordBtn').hide();
                $('#backToVerificationBtn').show();
                $('#saveComplyGradeBtn').show();

                toastr.success('Password verified successfully');
            } else {
                var errorMsg = resp.message || 'Password verification failed';
                $('.alert-area-password').html(
                    '<div class="alert alert-danger alert-sm" role="alert">' +
                    '<i class="fas fa-exclamation-circle mr-2"></i>' +
                    errorMsg +
                    '</div>'
                ).fadeIn('fast');
            }
        },
        error: function(err) {
            var errorMsg = 'An error occurred. Please try again.';
            if(err.responseJSON && err.responseJSON.message) {
                errorMsg = err.responseJSON.message;
            }
            $('.alert-area-password').html(
                '<div class="alert alert-danger alert-sm" role="alert">' +
                '<i class="fas fa-exclamation-circle mr-2"></i>' +
                errorMsg +
                '</div>'
            ).fadeIn('fast');
            console.log(err);
        }
    });
});

// Save grades
$(document).on('submit', '#editComplyGradesForm', function(e) {
    e.preventDefault();

    var advEnrolledSubID = $('#advEnrolledSubID').val();
    var newGrade = $('#newGrade').val();

    // Validation
    if(!advEnrolledSubID || advEnrolledSubID === '') {
        toastr.error('Invalid enrollment record');
        return;
    }

    if(!newGrade || newGrade === '') {
        toastr.error('Please enter a grade');
        return;
    }

    var gradeNum = parseFloat(newGrade);
    if(isNaN(gradeNum) || gradeNum < 0 || gradeNum > 100) {
        toastr.error('Grade must be a valid number between 0 and 100');
        return;
    }

    // Disable save button during submission
    $('#saveComplyGradeBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

    $.ajax({
        type: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction() + '/admin/save-comply-grades',
        data: JSON.stringify({
            advEnrolledSubID: advEnrolledSubID,
            grade: gradeNum
        }),
        contentType: 'application/json',
        success: function(resp) {
            $('#saveComplyGradeBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save');

            if(resp.success) {
                toastr.success(resp.message || 'Grade saved successfully');

                // Reset form and close modal after 1.5 seconds
                setTimeout(function() {
                    $('#complyINCModal').modal('hide');
                    $('#editComplyGradesForm')[0].reset();
                    $('#passwordVerificationForm')[0].reset();
                    $('#verifyPassword').val('');
                    $('#newGrade').val('');

                    // Reset to password verification step
                    $('#gradeInputStep').hide();
                    $('#passwordVerificationStep').show();
                    $('#verifyPasswordBtn').show();
                    $('#backToVerificationBtn').hide();
                    $('#saveComplyGradeBtn').hide();

                    // Reload the studentEnrolledSubjects table
                    if($('#studentEnrolledSubjects-table').length) {
                        $('#studentEnrolledSubjects-table').DataTable().ajax.reload();
                    }
                }, 1500);
            } else {
                toastr.error(resp.message || 'Failed to save grade');
            }
        },
        error: function(err) {
            $('#saveComplyGradeBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save');
            var errorMsg = 'An error occurred while saving';
            if(err.responseJSON && err.responseJSON.message) {
                errorMsg = err.responseJSON.message;
            }
            toastr.error(errorMsg);
            console.log(err);
        }
    });
});

// Back to verification button
$(document).on('click', '#backToVerificationBtn', function() {
    $('#gradeInputStep').fadeOut('fast', function() {
        $('#passwordVerificationStep').fadeIn('fast');
    });

    // Toggle buttons
    $('#verifyPasswordBtn').show();
    $('#backToVerificationBtn').hide();
    $('#saveComplyGradeBtn').hide();

    // Clear password field
    $('#verifyPassword').val('');
    $('.alert-area-password').html('');
});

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
$(function() {
    async function fetchAndPopulate(field,type,code,subtype) {
        try {
            let region = getAddress(type,code,subtype);
            const response = await fetch(region.url);
            if (!response.ok) {
                throw new Error("Network error");
            }
            const data = await response.json();
            $(''+field+'').html(build_options(data));

            if (['#birth_city', '#city', '#ecity'].includes(field) && code == 112500000) {
                if ($(''+field+' option[value="112509000"]').length === 0) {
                    $(''+field+' option:first').after('<option value="112509000">Mati</option>');
                }
            }

        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Only fetch regions if the region field exists on the page
    if ($('.region').length > 0) {
        fetchAndPopulate('.region','regions',null,null);
    }

    $('#birth_region').on('change', function(){
        let code = $(this).val();
        console.log(code);
        $('#birth_province').removeAttr('disabled');
        fetchAndPopulate('#birth_province','regions',code,'provinces');
    });
    $('#ebirth_region').on('change', function(){
        let code = $(this).val();

        $('#ebirth_province').removeAttr('disabled');
        fetchAndPopulate('#ebirth_province','regions',code,'provinces');
    });

    $('#region').on('change', function(){
        let code = $(this).val();
        let selectedOptionHtml = $(this).find('option:selected').text();
        console.log(selectedOptionHtml);
        $('#add_region').val(selectedOptionHtml);
        $('#province').removeAttr('disabled');
        fetchAndPopulate('#province','regions',code,'provinces');
    });
    $('#eregion').on('change', function(){
        let code = $(this).val();
        $('#eprovince').removeAttr('disabled');
        let selectedOptionHtml = $(this).find('option:selected').text();
        $('#add_region').val(selectedOptionHtml);
        fetchAndPopulate('#eprovince','regions',code,'provinces');
    });

    $('#birth_province').on('change', function(){
        let code = $(this).val();
        $('#birth_city').removeAttr('disabled');
        fetchAndPopulate('#birth_city','provinces',code,'cities-municipalities');
    });
    $('#ebirth_province').on('change', function(){
        let code = $(this).val();
        $('#ebirth_city').removeAttr('disabled');
        fetchAndPopulate('#ebirth_city','provinces',code,'cities-municipalities');
    });

    $('#province').on('change', function(){
        let code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#add_province').val(selectedOptionHtml);
        $('#city').removeAttr('disabled');
        fetchAndPopulate('#city','provinces',code,'cities-municipalities');
    });

    $('#eprovince').on('change', function(){
        let code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#add_province').val(selectedOptionHtml);
        $('#ecity').removeAttr('disabled');
        fetchAndPopulate('#ecity','provinces',code,'cities-municipalities');
    });

    $('#city').on('change', function(){
        let code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#add_city').val(selectedOptionHtml);
        $('#barangay').removeAttr('disabled');
        fetchAndPopulate('#barangay','municipalities',code,'barangays');
    });
    $('#ecity').on('change', function(){
        let code = $(this).val();
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#add_city').val(selectedOptionHtml);
        $('#ebarangay').removeAttr('disabled');
        fetchAndPopulate('#ebarangay','municipalities',code,'barangays');
    });

    $('#barangay').on('change', function(){
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#add_barangay').val(selectedOptionHtml);
    });
    $('#ebarangay').on('change', function(){
        var selectedOptionHtml = $(this).find('option:selected').text();
        $('#add_barangay').val(selectedOptionHtml);
    });

    $('input[name="qualification_type"]').on('change', function () {
        if ($(this).val() === 'coc') {
            $('#cocTextAreaDiv').show();
        } else {
            $('#cocTextAreaDiv').hide();
            $('#coc_details_').val('');
        }
    });

    $('input[name="equalification_type"]').on('change', function () {
        var oldval = $('#ecoc_details_').val();
        if ($(this).val() === 'coc') {
            $('#ecocTextAreaDiv').show();
            $('#ecoc_details_').html(oldval);
        } else {
            $('#ecocTextAreaDiv').hide();
            $('#ecoc_details_').html('');
        }
    });

    // Get user role from header
    var userRole = $('#auth-user-role').val();

    //display TOR details =========================
    //used in registratin and advising
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    if(urlid=="registration"){
        dropdown_students();
        dropdown_diploma();
    }
    //used in registratin and advising

    // Only load enrolled subjects for non-trainers
    if (userRole !== 'trainer') {
        $.ajax({
            type: 'get',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: baseUrlAction() + '/admin/display-subjects-enrolled',
            data: { id: urlid },
            success: function(data) {
                // Sort data by school year, semester, and year level
                data.sort((a, b) => {
                    // Sort by school year
                    const syA = parseInt(a.adv_sy.split('-')[0], 10);
                    const syB = parseInt(b.adv_sy.split('-')[0], 10);
                    if (syA !== syB) return syA - syB;

                    // Sort by semester
                    const semesterOrder = { "1st": 1, "2nd": 2 };
                    const semesterA = semesterOrder[a.adv_semester];
                    const semesterB = semesterOrder[b.adv_semester];
                    if (semesterA !== semesterB) return semesterA - semesterB;

                    // Sort by year level
                    const yearLevelA = parseInt(a.adv_year_level.match(/\d+/)[0], 10);
                    const yearLevelB = parseInt(b.adv_year_level.match(/\d+/)[0], 10);
                    return yearLevelA - yearLevelB;
                });

                $("#tableTOR").empty(); // Clear the table
                processSemesterData(data);
            },
            error: function(err) {
                console.error("Error fetching enrolled subjects:", err);
            }
        });
    }

    // Function to process and append semesters with subjects
    function processSemesterData(data) {
        let index = 0;

        function processNext() {
            if (index >= data.length) return; // All semesters processed

            const semester = data[index];
            index++;

            // Add semester header
            const semesterHeader = `
                <tr>
                    <td colspan="5" class="text-center semYearLevel">
                        ${semester.adv_year_level} (${semester.adv_semester}) ${semester.adv_sy}
                    </td>
                </tr>
            `;
            $("#tableTOR").append(semesterHeader);

            // Fetch and append subjects for the semester
            $.ajax({
                type: 'get',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: baseUrlAction() + '/admin/display-subjects-enrolled-perSem',
                data: { id: semester.id },
                success: function(subjects) {
                    let subjectRows = "";
                    $.each(subjects, function(_, subject) {
                        //const remarks = (subject.grade > 74) ? "Competent" : "Not Competent";
                       /*  if (numericGrade >= 95 && numericGrade <= 100) {
                            gradePoint = 1.0;
                            indication = 'Excellent';
                        } else if (numericGrade >= 90 && numericGrade <= 94) {
                            gradePoint = 1.1;
                            indication = 'Very Good';
                        } else if (numericGrade >= 85 && numericGrade <= 89) {
                            gradePoint = 1.6;
                            indication = 'Good';
                        } else if (numericGrade >= 80 && numericGrade <= 84) {
                            gradePoint = 2.1;
                            indication = 'Fair';
                        } else if (numericGrade >= 75 && numericGrade <= 79) {
                            gradePoint = 2.6;
                            indication = 'Passed';
                        } else if (numericGrade < 75 && numericGrade != 0) {
                            gradePoint = 5.0;
                            indication = 'Failed';
                        } */
                        var gradeValue = parseFloat(subject.grade);
                        var map = percentToGrade(gradeValue);
                        var equivalent = (map.equivalent).toFixed(1);
                        var indication = map.indication;
                        if(gradeValue === 1000){ gradeValue = 'INC'; equivalent = '-'; }

                        subjectRows += `
                            <tr>
                                <td>${subject.subj_code}</td>
                                <td>${subject.subj_description}</td>
                                <td>${equivalent || 0}</td>
                                <td>${subject.units || 0}</td>
                                <td>${indication}</td>
                            </tr>
                        `;
                    });

                    // Append subjects for this semester and move to the next
                    $("#tableTOR").append(subjectRows);
                    processNext();
                },
                error: function(err) {
                    console.error("Error fetching subjects for semester:", err);
                    processNext(); // Continue even if an error occurs
                }
            });
        }

        // Start processing the first semester
        processNext();
    }

    //count pending requests (role-specific)
    var countPendingUrl = baseUrlAction() + '/count-pending-requests';
    if (userRole === 'trainer') {
        countPendingUrl = baseUrlAction() + '/trainer/count-pending-requests';
    } else if (userRole === 'assessor') {
        countPendingUrl = baseUrlAction() + '/assessor/count-pending-assessments';
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: countPendingUrl,
        data:{ },
        success:function(data){

            if (data > 0) {
                    $("#counterRequestPending").html(data);
            } else {
                $("#counterRequestPending").hide();
            }

        }, error:function(err){
            console.log(err);
        }
    });
    //count pending requests

    //count pending requested documents (for admin)
    if (userRole === 'admin') {
        $.ajax({
            type:'post',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: baseUrlAction() + '/count-pending-requested-documents',
            data:{ },
            success:function(data){
                if (data > 0) {
                    $("#counterRequestedDocumentsPending").html(data).show();
                } else {
                    $("#counterRequestedDocumentsPending").hide();
                }
            }, error:function(err){
                console.log(err);
            }
        });
    }
    //count pending requested documents

    //get sem and sy of user logged (role-specific)
    var semSyUrl = baseUrlAction() + '/get-sem-sy-userlogged';
    if (userRole === 'trainer') {
        semSyUrl = baseUrlAction() + '/trainer/get-sem-sy-userlogged';
    } else if (userRole === 'assessor') {
        semSyUrl = baseUrlAction() + '/assessor/get-sem-sy-userlogged';
    } else if (userRole === 'student') {
        semSyUrl = baseUrlAction() + '/student/get-sem-sy-userlogged';
    } else if (userRole === 'assessment_office') {
        semSyUrl = baseUrlAction() + '/assessment-office/get-sem-sy-userlogged';
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: semSyUrl,
        data:{ },
        success:function(data){
            if (data.length > 0) {
                // If there are results
                $.each(data, function (key, value) {
                    $("#w_sem_sy").html(value.w_semester + " of " + value.w_sy).css('color', 'green');
                });
            } else {
                // If there are no results
                $("#w_sem_sy").html("No semester and SY selected").css('color', 'red');
            }

        }, error:function(err){
            console.log(err);
        }
    });
    //get sem and sy of user logged

    //display TOR details ========================= (skip for trainers)
    if (userRole !== 'trainer') {
        /*     var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
     */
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
                    $("#tor_elementary").html(value.elementary);
                    $("#tor_highschool").html(value.highschool);
                    $("#tor_birthdate").html(value.birthdate);
                    $("#tor_highschool_year").html(value.high_year_graduated);
                    $("#tor_elementary_year").html(value.elem_year_graduated);
                });

            }, error:function(err){
                console.log(err);
               /// alert("Naay Error!");
            }
        });

        $.ajax({
            type:'get',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: baseUrlAction()+'/admin/trainer/schedules/qualification/viewgrades2/'+urlid,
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
                                row += '<td class="two2" style="border-right: 1px solid black;height: auto;border-top: 1px solid black; padding-top: 3px; margin-top: 10px">';
                                row += '<b>'+value.comp_category+'</b><p></p>';
                            }else{
                                row += '<td class="two2" style="height:auto; border-right: 1px solid black; margin-top: -1px; " >';
                            }
                            row += '<div style="margin-left: 20px"><span>'+value.comp_desc+'</span></div>';
                            row += '</td>';

                            if(!allCategory.includes(value.comp_category)){
                                row += '<td class="three2" style="border-right: 1px solid black;border-top: 1px solid black; padding-top: 15px; margin-top: 10px" ><p style="color: white; "><b>&nbsp;&nbsp;</b></p>'+value.grades;
                            }else{
                                row += '<td class="three2" style="border-right: 1px solid black " ><p>'+value.grades+'</p>';
                            }
                            row += '</td>';

                            if(!allCategory.includes(value.comp_category)){
                                row += ( value.grades >= 5 )? '<td class="four2 remarks" style="border-right: 1px solid black;border-top: 1px solid black;padding-top: 10px; margin-top: 5px"><p ></p>Not Yet Competent</td>': '<td class="four2 remarks" style="border-right: 1px solid black;border-top: 1px solid black;padding-top: 10px; margin-top: 10px"><p></p>Competent</td>';
                            }else{
                                row += ( value.grades >= 5 )? '<td class="four2 remarks" style="border-right: 1px solid black;padding-top: 0px; margin-top: 5px">Not Yet Competent</td>': '<td class="four2 remarks" style="border-right: 1px solid black;">Competent</td>';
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
                        $("#qualification3").html(val2);

                    }, 1000)

                });
                $("#table_TOR").attr('style','color:black;font-weight: 400;');

            }, error:function(err){
                console.log(err);
               // alert("Naay Error!");
            }
        });
        $("#seal").attr('src', 'assets/js/Header2.png');
    } // Close the if condition for non-trainer roles
    //display TOR details =========================

    //datatable for student qualification schedule================================================
    var studentQualSched_colDefs = [
        { width: '80px', targets: [0] },
        { width: '50px', targets: [1] },
        { width: '40px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '150px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] }
    ];
    var studentQualSched_cols = [

        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { data: 'date_started', name: 'date_started', title: 'Started' },
        { data: 'sy', name: 'sy', title: 'SY' },
        { data: 'fullname', name: 'fullname', title: 'Trainer' },
        {
            data: 'trainor_grade',
            name: 'trainor_grade',
            title: 'Trainor Grade',
            render: function(data, type, row) {
                return data ? parseFloat(data).toFixed(2) : '0.00'; // Ensures two decimal places
            }
        },
        { data: 'remarks_trainor', name: 'remarks_trainor', title: 'Remarks (Trainor)' },
        { data: 'assessor_grade_remarks', name: 'assessor_grade_remarks', title: 'Remarks (Assessor)' }
    ];
    // Get the URL and extract the value after the last slash
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop(); // This will give you the "1" in your example URL

    var tableQual_trainer = $('#studentqualificationsschedule-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/admin/studentqualification/schedules/'+id,
        columnDefs: studentQualSched_colDefs,
        order: [[3, 'desc']],
        columns: studentQualSched_cols
    });
    //datatable for student qualification schedule===================================================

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
            indication = "Failed";
        } else if (percent === 0) {
            equivalent = 0;
            indication = "No Grade";
        }
        return { equivalent, indication };
    }


    // Column widths - adjusted for new column count (0..8)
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
            render: function (data, type, row) {

                /* ================================
                1. EXPIRY DATE (STRING-BASED)
                ================================ */
                let newDate = '';

                if (row.xdate) {
                    // "2024-11-22 13:25:09"
                    const [datePart] = row.xdate.split(' '); // "2024-11-22"
                    const [year, month, day] = datePart.split('-');

                    // EXACTLY +1 year (NO Date object)
                    newDate = (parseInt(year) + 1 ) + '-' + month + '-' + day;
                }
                console.log(newDate+"------------------------------");
                /* ================================
                2. GRADE MAPPING
                ================================ */
                let gradeValue = parseFloat(row.grade);
                let map = percentToGrade(gradeValue);

                let equivalent = map.equivalent;
                let indication = map.indication;

                if (!isNaN(equivalent)) {
                    equivalent = Number(equivalent).toFixed(1);
                }

                if (gradeValue === 1000) {
                    gradeValue = 'INC';
                    equivalent = '-';
                }

                /* ================================
                3. EXPIRY DATE COLOR (OVERDUE)
                ================================ */
                let expiryHtml = '';

                if (gradeValue === 'INC' && newDate) {
                    // Today in YYYY-MM-DD
                    const today = new Date();
                    const todayStr =
                        today.getFullYear() + '-' +
                        String(today.getMonth() + 1).padStart(2, '0') + '-' +
                        String(today.getDate()).padStart(2, '0');

                    // String comparison works for YYYY-MM-DD
                    const isOverdue = newDate < todayStr;

                    expiryHtml = `
                        <div style="font-size:0.85em; color:${isOverdue ? 'red' : 'inherit'}">
                            ${newDate}
                        </div>
                    `;
                }

                /* ================================
                4. FINAL DISPLAY
                ================================ */
                return `
                    <div style="line-height:1.1;">
                        <div>
                            <strong style="color:${gradeValue === 'INC' ? 'red' : 'inherit'}">
                                ${gradeValue}
                            </strong>
                        </div>

                        <div style="font-size:0.85em;"><em>${equivalent}</em></div>
                        <div style="font-size:0.85em;">${indication}</div>

                        ${expiryHtml}
                    </div>
                `;
            }
        },
        {
            data: 'status',
            name: 'status',
            title: 'Action',
            orderable: false,
            searchable: false,
            render: function (data, type, row) {

                let buttons = '';

                /* ================================
                1. CHECK IF GRADE IS INC
                ================================ */
                const isINC = parseFloat(row.grade) === 1000;

                /* ================================
                2. CALCULATE EXPIRY DATE (STRING-BASED)
                ================================ */
                let isOverdue = false;

                if (isINC && row.xdate) {
                    const [datePart] = row.xdate.split(' ');
                    const [year, month, day] = datePart.split('-');

                    const expiryDate = (parseInt(year) + 1) + '-' + month + '-' + day;

                    // Today YYYY-MM-DD
                    const today = new Date();
                    const todayStr =
                        today.getFullYear() + '-' +
                        String(today.getMonth() + 1).padStart(2, '0') + '-' +
                        String(today.getDate()).padStart(2, '0');

                    isOverdue = expiryDate < todayStr;
                }

                /* ================================
                3. SHOW COMPLY BUTTON IF NOT OVERDUE
                ================================ */
                if (isINC && !isOverdue) {
                    buttons += `
                        <button
                            class="btn btn-sm btn-light-primary complyButton"
                            data-id="${row.id}"
                            title="Comply requirement">
                            Comply
                        </button>

                    `;
                }

                /* ================================
                4. STATUS LABEL (OPTIONAL)
                ================================ */
                return `
                    <div class="d-flex align-items-center gap-1">
                        ${buttons}
                    </div>
                `;
            }
        }

    ];

    // Extract id from URL (same as your previous approach)
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop() || parts.pop(); // handles trailing slash edge case

    var tableEnrolledSubjects_student = $('#studentEnrolledSubjects-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction() + '/admin/student/enrolled-subjects-sch/' + id,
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
                if (!isNaN(g) && g > 0 ) {
                    if(g === 1000){
                        count++;
                    }else{
                        total += g;
                        count++;
                    }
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

    //datatable for diploma=====================================================================
    var diploma_colDefs = [
        { width: '100px', targets: [0] },
        { width: '190px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '20px', targets: [4] }
    ];
    var diploma_cols = [
        { data: 'name', name: 'name', title: 'Diploma'},
        { data: 'description', name: 'description', title: 'Description' },
        { data: 'pqf_level', name: 'pqf_level', title: 'PQF Level' },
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
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="">
                            <a href="/admin/diploma/curriculum/${data.id}" class="table-action"  title="View Curriculums" >
                                <i class="la la-eye text-primary icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Diploma">
                            <button style="border:none"
                                data-id = "${data.id}"
                                data-name = "${data.name}"
                                data-pqf-level = "${data.pqf_level}"
                                data-description = "${data.description}"
                                class="editDiplomaModal table-action" title="Edit Diploma" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </button>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="javascript:void(0)" class="deact_diploma" title="${status} Diploma" id="${data.id}" status="${data.status}" class="trash_action">
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }else if(row.status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_diploma"  title="${status} Diploma" id="${data.id}" status="${data.status}" >
                                <i class="fa fa-redo text-info icon-lg"></i>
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

    //datatable for diploma curriculum========================================================
    var diploma_cur_colDefs = [
        { width: '200px', targets: [0] },
        { width: '20px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '20px', targets: [5] }
    ];
    var diploma_cur_cols = [
        { data: 'name', name: 'name', title: 'Diploma'},
        { data: 'date_approved', name: 'date_approved', title: 'Approved' },
        { data: 'sy_first_implemented', name: 'sy_first_implemented', title: 'Implemented' },
        { data: 'pqf_level', name: 'pqf_level', title: 'PQF Level' },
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
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="">
                            <a href="/admin/diploma/curriculum/subjects/${data.pqf_level}/${data.id}" class="table-action"  title="View Prospectus" >
                                <i class="la la-eye text-primary icon-lg"></i>
                            </a>
                        </div>
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="">
                            <a href="/admin/diploma/curriculum/subjects_offering/${data.pqf_level}/${data.id}" class="table-action"  title="Course Offering" >
                                <i class="far fa-plus-square text-primary icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Curriculum">
                            <button style="border:none"
                                data-id = "${data.id}"
                                data-diploma-id = "${data.diplomaID}"
                                data-diploma-name = "${data.name}"
                                data-approved = "${data.date_approved}"
                                data-implemented = "${data.sy_first_implemented}"
                                data-pqf-level = "${data.pqf_level}"
                                class="editDiplomaCurriculumModal table-action" title="Edit Curriculum" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </button>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="javascript:void(0)" class="deact_diploma_curriculum" title="${status} Diploma" id="${data.id}" status="${data.status}" class="trash_action">
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }else if(row.status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_diploma_curriculum"  title="${status} Diploma" id="${data.id}" status="${data.status}" >
                                <i class="fa fa-redo text-primary icon-md"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }
            }
        }
        // Add more columns as needed
    ];

    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop();

    if ($.fn.DataTable.isDataTable('#diploma-curriculum-table')) {
        $('#diploma-curriculum-table').DataTable().destroy();
    }
        var table_diploma_curriculum = $('#diploma-curriculum-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/diploma/curriculum/'+id,
            columnDefs:diploma_cur_colDefs,
            order: [[1, 'asc']],
            columns: diploma_cur_cols
        });
    //datatable for diploma curriculum========================================================

    //datatable for diploma curriculum subjects=================================================
    var diploma_cur_sub_colDefs = [
        { width: '40px', targets: [0] },
        { width: '200px', targets: [1] },
        { width: '200px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '20px', targets: [7] },
        { width: '20px', targets: [8] },
        { width: '20px', targets: [9] }
    ];
    var diploma_cur_sub_cols = [
        { data: 'subj_code', name: 'subj_code', title: 'Course Code'},
        { data: 'subj_description', name: 'subj_description', title: 'Course Title' },
        { data: 'sub_category', name: 'sub_category', title: 'Category' },
        { data: 'semester', name: 'semester', title: 'Semester' },
        { data: 'year_level', name: 'year_level', title: 'Year Level' },
        { data: 'lec_units', name: 'lec_units', title: 'Lec' },
        { data: 'lab_units', name: 'lab_units', title: 'Lab' },
        { data: 'credit', name: 'credit', title: 'Credit' },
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
                    status = "Delete"
                }

                if(row.status == 1){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Subject">
                                <button style="border:none"
                                    data-id = "${data.id}"
                                    data-subjec-id = "${data.subjectID}"
                                    data-subjec-category = "${data.sub_category}"
                                    data-semester = "${data.semester}"
                                    data-year-level = "${data.year_level}"
                                    data-lec-units = "${data.lec_units}"
                                    data-leb-units = "${data.lab_units}"
                                    class="editDiplomaCurriculumSubjectModal table-action" title="Edit Curriculum" aria-haspopup="true" aria-expanded="false" >
                                    <i class="la la-edit text-warning icon-lg"></i>
                                </button>
                            </div>
                            <div data-toggle="tooltip" title="" >
                                <a href="javascript:void(0)" class="remove_curriculum_subject" title="${status} Subject" id="${data.id}" status="${data.status}" class="trash_action">
                                    <i class="la la-trash text-danger icon-lg"></i>
                                </a>
                            </div>
                        </div>
                    `;
                }else if(row.status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="remove_curriculum_subject"  title="${status} Subject" id="${data.id}" status="${data.status}" >
                                <i class="fa fa-redo text-info icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }
            }
        }
        // Add more columns as needed
    ];

    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop();
    var table_diploma_curriculum_subject = $('#diploma-curriculum-subject-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/diploma/curriculum/subjects/'+id,
        columnDefs:diploma_cur_sub_colDefs,
        order: [[1, 'asc']],
        columns: diploma_cur_sub_cols
    });
    //datatable for diploma curriculum subjects===========================================

    //datatable for diploma curriculum subjects offering=================================================
    var diploma_cur_sub_off_colDefs = [
        { width: '40px', targets: [0] },
        { width: '200px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '20px', targets: [7] }
    ];
    var diploma_cur_sub_off_cols = [
        { data: 'subj_code', name: 'subj_code', title: 'Course Code'},
        { data: 'subj_description', name: 'subj_description', title: 'Course Title' },
        { data: 'section', name: 'section', title: 'Section' },
        { data: 'semester', name: 'semester', title: 'Semester' },
        { data: 'sy', name: 'year_level', title: 'Year Level' },
        { data: 'trainer_name', name: 'trainer_name', title: 'Trainer' },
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
                    status = "Delete"
                }

                if(row.status == 1){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Subject Offering">
                                <button style="border:none"
                                    data-id = "${data.id}"
                                    data-subjec-id = "${data.subjectID}"
                                    data-semester = "${data.semester}"
                                    data-sy = "${data.sy}"
                                    data-trainer-id = "${data.trainerID}"
                                    data-section = "${data.section}"
                                    class="editDiplomaCurriculumSubjectOfferingModal table-action" title="Edit Subject Offering" aria-haspopup="true" aria-expanded="false" >
                                    <i class="la la-edit text-warning mr-1"></i>
                                </button>
                            </div>
                            <div data-toggle="tooltip" title="" >
                                <a href="javascript:void(0)" class="remove_curriculum_subject_offering" title="${status} Subject" id="${data.id}" status="${data.status}" class="trash_action">
                                    <i class="la la-trash text-danger mr-1"></i>
                                </a>
                            </div>
                        </div>
                    `;
                }else if(row.status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="remove_curriculum_subject_offering"  title="${status} Subject" id="${data.id}" status="${data.status}" >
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

    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop();
    var table_diploma_curriculum_subject_offering = $('#diploma-curriculum-subject-offering-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/diploma/curriculum/subjects_offering/'+id,
        columnDefs:diploma_cur_sub_off_colDefs,
        order: [[1, 'asc']],
        columns: diploma_cur_sub_off_cols
    });
    //datatable for diploma curriculum subjects offering===========================================


    //datatable for subject=====================================================================
    var subject_colDefs = [
        { width: '10px', targets: [0] },
        { width: '220px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '80px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '20px', targets: [7] }
    ];
    var subject_cols = [
        { data: 'subj_code', name: 'subj_code', title: 'Code'},
        { data: 'subj_description', name: 'subj_description', title: 'Description' },
        { data: 'lec_units', name: 'lec_units', title: 'Lec' },
        { data: 'lab_units', name: 'lab_units', title: 'Lab' },
        { data: 'credit', name: 'credit', title: 'Credits' },
        { data: 'prerequisites', name: 'prerequisites', title: 'Prerequisites', render: function(data, type, row) {
                var prerequisitesText = data || '';
                if (row.custom_prerequisite) {
                    if (prerequisitesText) {
                        prerequisitesText += ' ; ' + row.custom_prerequisite;
                    } else {
                        prerequisitesText = row.custom_prerequisite;
                    }
                }
                return prerequisitesText;
            }
        },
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
                            data-lec-units = "${data.lec_units}"
                            data-lab-units = "${data.lab_units}"
                            data-description = "${data.subj_description}"
                            style="border:none" class="editSubjectModal table-action" title="Edit Diploma" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </button>
                        </div>

                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_subject" title="${status} Subject" id="${data.id}" status="${data.subj_status}" class="trash_action">
                                <i class="la la-trash text-danger icon-lg"></i>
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
        { width: '20px', targets: [6] }
    ];
    var qualification_cols = [
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'qual_code', name: 'qual_code', title: 'CTPR Number' },
        { data: 'nc_type', name: 'nc_type', title: 'NC Level'},
        { data: 'nominal_hours', name: 'nominal_hours', title: 'Nominal Hours'},
        { data: 'actual_hours', name: 'actual_hours', title: 'Actual Hours'},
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
                if(data.qual_status ==1){
                    status = "Deactivate"
                }
                return `
                <div id="table-action">

                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                        <a href="/admin/qualification/competencies/${data.id}" class="table-action"  title="View Competencies" >
                            <i class="la la-eye text-primary icon-lg"></i>
                        </a>
                    </div>
                    <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Subject">
                        <button
                        data-id = "${data.id}"
                        data-code = "${data.qual_code}"
                        data-description = "${data.qual_description}"
                        data-status = "${data.qual_status}"
                        data-nc = "${data.nc_type}"
                        data-nominal_hours = "${data.nominal_hours}"
                        data-actual_hours = "${data.actual_hours}"
                        style="border:none" class="editQualificationModal table-action" title="Edit Qualification" aria-haspopup="true" aria-expanded="false" >
                            <i class="la la-edit text-warning icon-lg"></i>
                        </button>
                    </div>
                    <div data-toggle="tooltip" title="" >
                        <a href="javascript:void(0)" class="deact_qualification" title="${status} Qualification" id="${data.id}" status="${data.qual_status}" >
                            <i class="la la-trash text-danger icon-lg"></i>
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
        ajax: baseUrlAction()+'/admin/qualification_list',
        columnDefs:qualification_colDefs,
        order: [[1, 'asc']],
        columns: qualification_cols
    });
    //datatable for qualification================================================================

    //datatable for active qualification===============================================================
    var active_qualification_colDefs = [
        { width: '220px', targets: [0] },
        { width: '100px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '20px', targets: [5] }
    ];
    var active_qualification_cols = [
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'qual_code', name: 'qual_code', title: 'CTPR Number' },
        { data: 'nc_type', name: 'nc_type', title: 'NC Level'},
        { data: 'nominal_hours', name: 'nominal_hours', title: 'Nominal Hours'},
        { data: 'actual_hours', name: 'actual_hours', title: 'Actual Hours'},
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
        }
        // Add more columns as needed
    ];
    var table_qualification = $('#active-qualification-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/active-qualification',
        columnDefs: active_qualification_colDefs,
        order: [[1, 'asc']],
        columns: active_qualification_cols
    });
    //datatable for active qualification================================================================

    //datatable for diploma courses================================================================
    var diploma_courses_colDefs = [
        { width: '30%', targets: [0] },
        { width: '35%', targets: [1] },
        { width: '10%', targets: [2] },
        { width: '10%', targets: [3] },
        { width: '15%', targets: [4] }
    ];
    var diploma_courses_cols = [
        { data: 'name', name: 'name', title: 'Course Name' },
        { data: 'description', name: 'description', title: 'Description' },
        { data: 'pqf_level', name: 'pqf_level', title: 'PQF Level' },
        {
            data: 'status',
            name: 'status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    if (data == 1) {
                        return '<span class="label label-lg font-weight-bold label-inline label-light-success">Active</span>';
                    } else if (data == 0) {
                        return '<span class="label label-lg font-weight-bold label-inline label-light-danger">Inactive</span>';
                    }
                }
                return data;
            }
        },
        {
            data: 'created_at',
            name: 'created_at',
            title: 'Date Added',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    return new Date(data).toLocaleDateString();
                }
                return data;
            }
        }
    ];
    var table_diploma_courses = $('#diploma-courses-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/admin/dashboard_diploma_courses',
        columnDefs: diploma_courses_colDefs,
        order: [[0, 'asc']],
        columns: diploma_courses_cols
    });
    //datatable for diploma courses================================================================

     //datatable for user request================================================================
    var user_request_colDefs = [
        { width: '80px', targets: [0] },
        { width: '60px', targets: [1] },
        { width: '300', targets: [2] },
        { width: '60px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '20px', targets: [5] }

    ];
    var user_request_cols = [
        { data: 'accountID', name: 'accountID', title: 'User' },
        { data: 'account_type', name: 'account_type', title: 'Type' },
        { data: 'request', name: 'request', title: 'Request'},
        { data: 'created_at', name: 'created_at', title: 'Date'},
        {
            data: 'status',
            name: 'status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                    var id = row.id;
                    if (data === 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning" id="active-'+id+'" >Pending</span></a>';
                    } else if (data === 0) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Disapproved</span><a/>';
                    } else if (data === 2) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="inactive-'+id+'">Approved</span><a/>';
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
                if(data.status == 1){
                    return `
                    <div id="table-action">

                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/user-request/${data.id}" class="table-action"  title="View Queries" >
                                <i class="la la-eye text-primary icon-lg"></i>
                            </a>
                        </div>

                        <div data-toggle="tooltip" title="" >
                            <a href="javascript:void(0)" class="approve_disapprove_request_edit" title="Approve" id="${data.id}" status="2">
                                <i class="la la-thumbs-up text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="javascript:void(0)" class="approve_disapprove_request_edit" title="Disapprove" id="${data.id}" status="0" >
                                <i class="la la-thumbs-down text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }else if( data.status == 2 || data.status == 0 ){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/user-request/${data.id}" class="table-action"  title="View Queries" >
                                <i class="la la-eye text-primary icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }
            }
        }
        // Add more columns as needed
    ];
    var table_user_request = $('#user-request-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/user-request',
        columnDefs:user_request_colDefs,
        order: [[1, 'asc']],
        columns: user_request_cols
    });
    //datatable for user request================================================================



    //datatable for requested documents=====================================================================
    var requested_docs_colDefs = [
        { width: '30px', targets: [0] },
        { width: '200px', targets: [1] },
        { width: '100px', targets: [2] },
        { width: '300px', targets: [3] },
        { width: '80px', targets: [4] },
        { width: '60px', targets: [5] },
        { width: '60px', targets: [6] },
        { width: '60px', targets: [7] }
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
        { data: 'student_name', name: 'student_name', title: 'Student'},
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
                            data-action = "Approve"
                            style="border:none" class="approveStudDocumentRequest table-action" title="Approve Request" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-thumbs-up text-success icon-lg"></i>
                            </button>
                        </div>

                        <div data-toggle="tooltip" title="" >
                            <a href="javascript:void(0);"  data-id = "${data.id}"  data-action = "Disapprove" class="approveStudDocumentRequest" title="Disapprove Request" id="${data.id}" status="${data.status}" class="trash_action">
                            <i class="la la-thumbs-down text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }else if(row.status == 0){
                    return `
                    `;
                }else if(row.status == 2){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Request">
                            <button
                            data-id = "${data.id}"
                            data-action = "Approve"
                            style="border:none" class="markClaimed table-action" title="Mark as claimed" aria-haspopup="true" aria-expanded="false" >
                                <i class="fas fa-check-double text-success icon-lg"></i>
                            </button>
                        </div>
                    </div>
                    `;
                }else if(row.status == 3){
                    return `
                    `;
                }
            }
        }
        // Add more columns as needed
    ];
    var table_student_requested_docs = $('#student-requested-documents-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/student-requested-docs-datatables',
        columnDefs:requested_docs_colDefs,
        order: [[1, 'asc']],
        columns: requested_docs_cols
    });
    //datatable for requested documents=====================================================================

    //datatable for user request query================================================================
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop();

    var user_request_query_colDefs = [
        { width: '20px', targets: [0] },
        { width: '300', targets: [1] },
        { width: '80', targets: [2] }
    ];
    var user_request_query_cols = [
        {
            data: null,
            title: '#', // Column header for the row count
            render: function (data, type, row, meta) {
                // Calculate the row count and display it
                return meta.row + 1;
            }
        },
        {
            data: 'query',
            name: 'query',
            title: 'Query',
            render: function (data, type, row) {

                if (data && data.toString().includes('1000')) {
                    return data.toString().replace(/1000/g, 'INC');
                }

                return data;
            }
        },
        { data: 'created_at', name: 'created_at', title: 'Date' },
        // Add more columns as needed
    ];
    var table_user_request = $('#user-request-query-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/user-request/'+id,
        columnDefs:user_request_query_colDefs,
        order: [[1, 'asc']],
        columns: user_request_query_cols
    });
    //datatable for user request================================================================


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
                if(data.comp_status ==1){
                    status = "Deactivate"
                }

                if(data.comp_status == 1){
                    return `
                        <div id="table-action" class="d-flex align-items-center gap-2">
                            <!-- Edit Button (Small with space) -->
                            <button
                                data-id="${data.id}"
                                data-category="${data.comp_category}"
                                data-description="${data.comp_desc}"
                                data-status="${data.comp_status}"
                                style="background: none; border: none;"
                                class="editQualificationCompModalButton table-action"
                                title="Edit Competency"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="la la-edit icon-lg"></i>
                            </button>

                            <button
                                class="deact_qual_competency table-action"
                                id="${data.id}"
                                status="${row.comp_status}"
                                data-toggle="tooltip"
                                style="background: none; border: none;"
                                title="Deactivate Qualification Schedule">
                                <i class="la la-trash"></i>
                            </button>
                        </div>
                    `;
                }else{
                    return `
                        <div id="table-action" class="d-flex align-items-center gap-2">
                            <!-- Edit Button (Small with space) -->
                            <button
                                data-id="${data.id}"
                                data-category="${data.comp_category}"
                                data-description="${data.comp_desc}"
                                data-status="${data.comp_status}"
                                style="background: none; border: none;"
                                class="editQualificationCompModalButton table-action"
                                title="Edit Competency"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="la la-edit icon-lg"></i>
                            </button>

                            <button
                                class="deact_qual_competency table-action"
                                id="${data.id}"
                                status="${row.comp_status}"
                                data-toggle="tooltip"
                                style="background: none; border: none;"
                                title="Activate Qualification Schedule">
                                <i class="fa fa-redo text-info icon-lg"></i>
                            </button>
                        </div>
                    `;
                }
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
        { data: 'lname', name: 'lname', title: 'Last Name' },
        { data: 'fname', name: 'fname', title: 'First Name' },
        { data: 'mname', name: 'mname', title: 'Middle Name' },
        { data: 'email', name: 'email', title: 'Email' },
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
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(data.status == 1){
                    status = "Deactivate"
                }
                if(row.status == 1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/trainer/${data.id}" class="table-action"  title="View Profile" >
                                <i class="la la-eye text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                            <a href="/admin/trainer/schedules/${data.id}" class="table-action"  title="View Qualification Schedules" >
                                <i class="la la-list-ul text-info icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Subject Schedules">
                            <a href="/admin/trainer/subject-schedules/${data.id}" class="table-action"  title="View Subject Schedules" >
                                <i class="la la-list-alt text-info icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Trainer">
                            <button
                            data-id = "${data.id}"
                            data-fname = "${data.fname}"
                            data-mname = "${data.mname}"
                            data-lname = "${data.lname}"
                            data-email = "${data.email}"
                            data-status = "${data.status}"
                            style="border:none" class="editTrainerModal table-action" title="Edit Trainer" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </button>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trainer"  title="${status} Trainer" id="${row.id}" status="${row.status}" class="trash_action">
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>

                        </div>
                    </div>
                    `;
                }else if(row.status == 0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/trainer/${data.id}" class="table-action"  title="View Profile" >
                                <i class="la la-eye text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                            <a href="/admin/trainer/schedules/${data.id}" class="table-action"  title="View Schedules" >
                                <i class="la la-list text-info icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trainer"  title="${status} Trainer" id="${row.id}" status="${row.status}" class="trash_action">
                                <i class="fa fa-redo text-info icon-lg"></i>
                            </a>

                        </div>
                    </div>
                    `;
                }
            }
        }
        // Add more columns as needed
    ];
    // Only initialize trainer table for admin, not for assessment_office
    if ($('#trainer-table').length && userRole !== 'assessment_office') {
        var table_trainer = $('#trainer-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/admin/trainer_list',
            columnDefs: trainer_colDefs,
            order: [[0, 'asc']],
            columns: trainer_cols
        });
    }
    //datatable for trainer================================================================

    //datatable for assessment================================================================
    var dashboard_assessment_colDefs = [];
    var dashboard_assessment_cols = [
        {
            data: 'date_assessment',
            name: 'date_assessment',
            title: 'Date of Assessment',
            render: function(data, type, row) {
                // Format the date using 'F j, Y' format
                if (type === 'display' || type === 'filter') {
                    return data ? new Date(data).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : '';
                }
                return data;
            }
        },
        { data: 'trainer_full_name', name: 'lname', title: 'Trainer' },
        { data: 'qual_code', name: 'qual_code', title: 'CTPR Number' },
        { data: 'qual_description', name: 'qual_description', title: 'Qualification Description' },
        { data: 'nc_type', name: 'nc_type', title: 'NC Level' },
        /* { data: 'trainer_qualID', name: 'trainer_qualID', title: 'TrainerQual ID' }, */
        {
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {

                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/trainer/trainer-qualification-enrollee/${data.trainer_qualID}" class=""  title="View Enrolled Students" status="" >
                            <a href="/admin/trainer/subject-schedules/offering-enrolled-students/${data.trainer_qualID}" class=""  title="View Enrolled Students ${data.trainer_qualID}" status="" >
                                <i class="fa fa-user text-success mr-1"></i>
                            </a>
                        </div>
                    </div>
                    `;

            }
        }


        // Add more columns as needed
    ];
    var table_dashboard_assessment = $('#assessment-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/admin/dashboard_assessment',
        columnDefs: dashboard_assessment_colDefs,
        order: [[0, 'asc']],
        columns: dashboard_assessment_cols
    });
    //datatable for assessment================================================================

    //datatable for assessor================================================================
    var assessor_colDefs = [
        { width: '50px', targets: [0] },
        { width: '50px', targets: [1] },
        { width: '50px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '30px', targets: [5] },
    ];
    var assessor_cols = [
        { data: 'lname', name: 'lname', title: 'Last Name' },
        { data: 'fname', name: 'fname', title: 'First Name' },
        { data: 'mname', name: 'mname', title: 'Middle Name' },
        { data: 'email', name: 'email', title: 'Email' },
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
            sortable:false,
            render: function(data, type, row) {
                var status = "Activate";
                if(data.status == 1){
                    status = "Deactivate"
                }
                if(row.status == 1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/assessor/${data.id}" class="table-action"  title="View Profile" >
                                <i class="la la-eye text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                            <a href="/admin/assessor/schedules/${data.id}" class="table-action"  title="View Schedules" >
                                <i class="la la-list text-info icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Trainer">
                            <button
                            data-id = "${data.id}"
                            data-fname = "${data.fname}"
                            data-mname = "${data.mname}"
                            data-lname = "${data.lname}"
                            data-email = "${data.email}"
                            data-status = "${data.status}"
                            style="border:none" class="editAssessorModal table-action" title="Edit Assessor" aria-haspopup="true" aria-expanded="false" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </button>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_assessor"  title="${status} Assessor" id="${row.id}" status="${row.status}" class="trash_action">
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>

                        </div>
                    </div>
                    `;
                }else if(row.status == 0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                            <a href="/admin/trainer/${data.id}" class="table-action"  title="View Profile" >
                                <i class="la la-eye text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                            <a href="/admin/trainer/schedules/${data.id}" class="table-action"  title="View Schedules" >
                                <i class="la la-list text-info icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_assessor"  title="${status} Assessor" id="${row.id}" status="${row.status}" class="trash_action">
                                <i class="fa fa-redo text-info icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }
            }
        }
        // Add more columns as needed
    ];
    var table_assessor = $('#assessor-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/admin/assessor_list',
        columnDefs: assessor_colDefs,
        order: [[0, 'asc']],
        columns: assessor_cols
    });
    //datatable for assessor================================================================

    //datatable for users================================================================
    var users_colDefs = [
        { width: '50px', targets: [0] },
        { width: '50px', targets: [1] },
        { width: '50px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '30px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '30px', targets: [6] },
    ];
    var users_cols = [
        { data: 'lname', name: 'lname', title: 'Last Name' },
        { data: 'fname', name: 'fname', title: 'First Name' },
        { data: 'mname', name: 'mname', title: 'Middle Name' },
        { data: 'email', name: 'email', title: 'Email' },
        {
            data: 'roles',
            name: 'roles.description',
            title: 'Role',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    return data ? (data.description || data.name) : '';
                }
                return data ? (data.description || data.name) : '';
            }
        },
        {
            data: 'status',
            name: 'status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    var id = row.id;
                    if (data === 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Active</span></a>';
                    } else if (data === 0) {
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
                if(data.status == 1){
                    status = "Deactivate"
                }
                var actions = '';
                if(row.status == 1){
                    actions = `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="Reset Password to Last Name">
                            <a href="javascript:void(0)" title="Reset Password to Last Name" data-id="${data.id}" data-lname="${data.lname}" class="reset_user_password_action">
                                <i class="la la-key text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_user"  title="${status} User" id="${row.id}" status="${row.status}" class="trash_action">
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }else if(row.status == 0){
                    actions = `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="Reset Password to Last Name">
                            <a href="javascript:void(0)" title="Reset Password to Last Name" data-id="${data.id}" data-lname="${data.lname}" class="reset_user_password_action">
                                <i class="la la-key text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_user"  title="${status} User" id="${row.id}" status="${row.status}" class="trash_action">
                                <i class="fa fa-redo text-info icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }
                return actions;
            }
        }
        // Add more columns as needed
    ];
    if ($('#users-table').length) {
        var table_users = $('#users-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/admin/users_list',
            columnDefs: users_colDefs,
            order: [[0, 'asc']],
            columns: users_cols
        });
    }
    //datatable for users================================================================

    //datatable for assessor qualification=========================================================
    var assessorQual_colDefs = [
        { width: '30px', targets: [0] },
        { width: '30px', targets: [1] },
        { width: '10px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '35px', targets: [4] },
        { width: '35px', targets: [5] },
        { width: '20px', targets: [6] }
    ];
    var assessorQual_cols = [
        { data: 'qual_code', name: 'qual_code', title: 'CTPR number' },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'accreditation_number', name: 'accreditation_number', title: 'Accreditation #' },
        { data: 'date_accreditation', name: 'date_accreditation', title: 'Date Accreditation' },
        { data: 'date_expiry', name: 'date_expiry', title: 'Expiry' },
        {
            data: 'aq_status',
            name: 'aq_status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    var id = row.aq_status;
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
                if(row.aq_status ==1){
                    status = "Deactivate"
                }

                if(row.aq_status == '1'){
                return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Assessor">
                            <a href="javascript:void(0)" class="editAssessorQualificationModal table-action"
                            data-id = "${row.assessqualID}"
                            data-id2 = "${data.qualificationID}"
                            data-code = "${data.qual_code}"
                            data-accred_num = "${data.accreditation_number}"
                            data-started = "${data.date_accreditation}"
                            data-finished = "${data.date_expiry}"
                            data-description = "${data.qual_description}"
                            data-nctype = "${data.nc_type}"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit text-warning mr-1"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_assessor_qual"  title="${status} Qualification" id="${row.assessqualID}" status="${row.aq_status}" >
                                <i class="la la-trash text-danger mr-1"></i>
                            </a>
                        </div>
                    </div>
                `;
                }else if(row.aq_status == '0'){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_assessor_qual" title="${status} Qualification" id="${data.assessqualID}" status="${row.aq_status}" >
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
    let assessor_role = $('#auth-user-role').val();
    let qassessorUrl = baseUrlAction()+'/assessorqualification/'+id;
    if(assessor_role  == 'assessor') {
        id= $('#auth-user-id').val();
        qassessorUrl = baseUrlAction()+'/assessor/assessorqualification/'+id
    }


    var table_assessorQual = $('#assessorqualifications-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: qassessorUrl,
        columnDefs: assessorQual_colDefs,
        order: [[1, 'asc']],
        columns: assessorQual_cols
    });
    //datatable for assessor qualification=========================================================

     //datatable for trainer nttc=========================================================
     var trainernttcQual_colDefs = [
        { width: '30px', targets: [0] },
        { width: '30px', targets: [1] },
        { width: '10px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '35px', targets: [4] },
        { width: '35px', targets: [5] },
        { width: '20px', targets: [6] },
    ];
    var trainernttcQual_cols = [
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'level', name: 'level', title: 'Level' },
        { data: 'certificate_no', name: 'certificate_no', title: 'Certificate #' },
        { data: 'issued_on', name: 'issued_on', title: 'Issued' },
        { data: 'valid_until', name: 'valid_until', title: 'Until' },
        {
            data: 'ta_status',
            name: 'ta_status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                    var id = row.ta_status;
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
                if(row.ta_status ==1){
                    status = "Deactivate"
                }

                if(row.ta_status == '1'){
                return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                            <a href="javascript:void(0)" class="editTrainerNTTCModal table-action"
                            data-id = "${row.id}"
                            data-id2 = "${data.qualificationID}"
                            data-code = "${data.qual_code}"
                            data-description = "${data.qual_description}"
                            data-nc_type = "${data.nc_type}"
                            data-owner = "${data.owner_type}"
                            data-certificate = "${data.certificate_no}"
                            data-issued = "${data.issued_on}"
                            data-valid = "${data.valid_until}"
                            data-level = "${data.level}"
                            style="border:none" title="Edit NTTC" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_assess_nttc"  title="${status} NTTC" id="${row.id}" status="${row.ta_status}" >
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                `;
                }else if(row.ta_status == '0'){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_assess_nttc" title="${status} NTTC" id="${data.id}" status="${row.ta_status}" >
                                    <i class="fas fa-redo text-info icon-lg"></i>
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
    var user = parts.pop();

    let nttcuser_role = $('#auth-user-role').val();
    let trainerUrl = baseUrlAction()+'/trainernttc/'+id;
    let assessorUrl = baseUrlAction()+'/assessornttc/'+id;
    if(nttcuser_role == 'trainer') {
        id = $('#auth-user-id').val();
        trainerUrl = baseUrlAction()+'/trainer/trainernttc/'+id
    }else if(nttcuser_role == 'assessor') {
        id = $('#auth-user-id').val();
        assessorUrl = baseUrlAction()+'/assessor/assessornttc/'+id
    }


    if( user==="trainer" ){
        var table_trainernttc = $('#nttc-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: trainerUrl,
            columnDefs: trainernttcQual_colDefs,
            order: [[3, 'desc']],
            columns: trainernttcQual_cols
        });
    }else if( user==="assessor" ){
        var table_trainernttc = $('#nttc-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: assessorUrl,
            columnDefs: trainernttcQual_colDefs,
            order: [[3, 'desc']],
            columns: trainernttcQual_cols
        });
    }else {

        var table_trainernttc = $('#nttc-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/trainernttc/'+id,
            columnDefs: trainernttcQual_colDefs,
            order: [[3, 'desc']],
            columns: trainernttcQual_cols
        });
    }
    //datatable for trainer nttc=========================================================

    //datatable for trainer tmc=========================================================
    var trainertmcQual_colDefs = [
        { width: '30px', targets: [0] },
        { width: '30px', targets: [1] },
        { width: '10px', targets: [2] },
        { width: '20px', targets: [3] },
        { width: '35px', targets: [4] },
        { width: '35px', targets: [5] },
    ];
    var trainertmcQual_cols = [
        {
            data: 'level',
            name: 'level',
            title: 'Level',
            render: function(data, type, row) {
                return "TMC "+row.level;
            }
        },
        { data: 'certificate_no', name: 'certificate_no', title: 'Certificate #' },
        { data: 'issued_on', name: 'issued_on', title: 'Issued' },
        { data: 'valid_until', name: 'valid_until', title: 'Until' },
        {
            data: 'ta_status',
            name: 'ta_status',
            title: 'STATUS',
            render: function(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                    var id = row.ta_status;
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
                if(row.ta_status ==1){
                    status = "Deactivate"
                }

                if(row.ta_status == '1'){
                return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                            <a href="javascript:void(0)" class="editTMCQualificationModal table-action"
                            data-id = "${row.train_assessor_tmcID_table}"
                            data-id2 = "${data.train_assessor_tmcID}"
                            data-owner = "${data.owner_type}"
                            data-certificate = "${data.certificate_no}"
                            data-issued = "${data.issued_on}"
                            data-valid = "${data.valid_until}"
                            data-level = "${data.level}"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_tmc"  title="${status} TMC" id="${row.train_assessor_tmcID_table}" status="${row.ta_status}" >
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                `;
                }else if(row.ta_status == '0'){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_tmc" title="${status} TMC" id="${row.train_assessor_tmcID_table}" status="${row.ta_status}" >
                                    <i class="fas fa-redo text-info icon-lg"></i>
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
    var user = parts.pop();
    let user_role = $('#auth-user-role').val();
    let dt_url = baseUrlAction()+'/trainertmc/'+id;
    let tmcURL = baseUrlAction()+'/assessortmc/'+id;
    if(user_role == 'trainer') {
        id = $('#auth-user-id').val();
        dt_url = baseUrlAction()+'/trainer/trainertmc/'+id
    }else if(user_role == 'assessor') {
        id = $('#auth-user-id').val();
        tmcURL = baseUrlAction()+'/assessor/assessortmc/'+id
    }



    if( user==="trainer" ){
        var table_trainertmc = $('#tmc-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: dt_url,
            columnDefs: trainertmcQual_colDefs,
            order: [[2, 'desc']],
            columns: trainertmcQual_cols
        });
    }else if( user==="assessor" ){
        var table_trainertmc = $('#tmc-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: tmcURL,
            columnDefs: trainertmcQual_colDefs,
            order: [[2, 'desc']],
            columns: trainertmcQual_cols
        });
    }
    //datatable for trainer tmc=========================================================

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
        { width: '20px', targets: [8] },
        { width: '20px', targets: [9] }
    ];
    var trainerQual_cols = [
        { data: 'qual_code', name: 'qual_code', title: 'CTPR number' },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'area_conducted', name: 'area_conducted', title: 'Area' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { data: 'date_started', name: 'date_started', title: 'From' },
        { data: 'date_finished', name: 'date_finished', title: 'To' },
        { data: 'date_assessment', name: 'date_assessment', title: 'Assessment' },
        { data: 'sy', name: 'sy', title: 'SY' },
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
                            data-assessment = "${data.date_assessment}"
                            data-area = "${data.area_conducted}"
                            data-delivery = "${data.learning_delivery}"
                            data-description = "${data.qual_description}"
                            data-nctype = "${data.nc_type}"
                            data-sy = "${data.sy}"
                            data-qualType = "took"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual"  title="${status} Qualification" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                `;
                }else if(row.tq_status == '0'){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_qual" title="${status} Qualification" id="${data.id}" status="${row.tq_status}" >
                                    <i class="fas fa-redo text-info icon-lg"></i>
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
    let quser_role = $('#auth-user-role').val();
    let tqurl = baseUrlAction()+'/trainerqualification/'+id;
    if(quser_role  == 'trainer') {
        id= $('#auth-user-id').val();
        tqurl = baseUrlAction()+'/trainer/trainerqualification/'+id
    }

    var table_trainer = $('#trainerqualifications-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: tqurl,
        columnDefs: trainerQual_colDefs,
        order: [[4, 'desc']],
        columns: trainerQual_cols
    });
    //datatable for trainer qualification=========================================================

    //datatable for trainer qualification schedule================================================
    var trainerQualSched_colDefs = [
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
        { width: '30px', targets: [11] },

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
        {
            data: 'COCorComplete',
            name: 'COCorComplete',
            title: 'COC / Complete',
            render: function (data, type, row) {

                if (data === 'coc') {
                    return 'COC – ' + (row.COCdetails ? row.COCdetails : 'No details');
                }

                return 'Complete Qualification';
            }
        },
        { data: 'category', name: 'category', title: 'Category' },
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
        },
        { data: 'learning_delivery', name: 'learning_delivery', title: 'Delivery' },
        { data: 'sy', name: 'sy', title: 'SY' },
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
                                <i class="fa fa-list text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                            <a href="javascript:void(0)" class="editTrainerQualificationModal table-action"
                            data-id = "${row.trainqualID}"
                            data-id2 = "${data.qualificationID}"
                            data-code = "${data.qual_code}"
                            data-started = "${data.date_started}"
                            data-finished = "${data.date_finished}"
                            data-assessment = "${data.date_assessment}"
                            data-area = "${data.area_conducted}"
                            data-delivery = "${data.learning_delivery}"
                            data-description = "${data.qual_description}"
                            data-nctype = "${data.nc_type}"
                            data-category = "${data.category}"
                            data-sy = "${data.sy}"
                            data-COCorComplete = "${data.COCorComplete}"
                            data-COCdetails = "${data.COCdetails}"
                            data-qualType = "taught"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="End Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-flag-checkered text-danger icon-lg"></i>
                            </a>
                        </div>
                    </div>
                    `;
                }else if(data.tq_status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/trainer/schedules/qualification/${data.trainqualID}" class=""  title="View Enrolled Students" status="" >
                                <i class="fa fa-list text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="fa fa-redo text-info icon-lg"></i>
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

    //datatable for trainer subject schedule================================================
    if ($('#trainerqualificationsSubjectschedule-table').length) {
        var trainerSubjectSched_colDefs = [
            { width: '10px', targets: [0] },
            { width: '50px', targets: [1] },
            { width: '80px', targets: [2] },
            { width: '50px', targets: [3] },
            { width: '30px', targets: [4] },
            { width: '20px', targets: [5] },
            { width: '40px', targets: [6] },
            { width: '10px', targets: [7] }

        ];
        var trainerSubjectSched_cols = [
            {
                data: null,
                title: '#', // Column header for the row count
                render: function (data, type, row, meta) {
                    // Calculate the row count and display it
                    return meta.row + 1;
                }
            },
            { data: 'diploma_name', name: 'diploma_name', title: 'Diploma' },
            { data: 'subj_code', name: 'subj_code', title: 'Subject' },
            {
                data: null,
                name: 'fname',
                title: 'Trainer',
                render: function (data, type, full, meta) {
                    var fullName = full.fname + ' ' + full.mname + ' ' + full.lname;
                    return fullName.trim();
                }
            },
            { data: 'section', name: 'section', title: 'Section' },
            { data: 'semester', name: 'semester', title: 'Semester' },
            { data: 'sy', name: 'sy', title: 'SY' },
            {
                data: null,
                title: 'ACTIONS',
                sortable:false,
                render: function(data, type, row) {
                    var status = "Activate";
                    if(data.status ==1){
                        status = "Deactivate"
                    }
                    var enrolledStudentsUrl = '/admin/trainer/subject-schedules/offering-enrolled-students/' + data.subOfferingID;
                    if ($('#auth-user-role').val() == 'trainer') {
                        enrolledStudentsUrl = '/trainer/class-schedules/offering-enrolled-students/' + data.subOfferingID;
                    }
                    if(data.status ==1){
                        return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="${enrolledStudentsUrl}" class=""  title="View Enrolled Students" status="" >
                                    <i class="fa fa-user text-success mr-1"></i>
                                </a>
                            </div>
                        </div>
                        `;
                    }else if(data.status ==0){
                        return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" >
                                <a href="/admin/trainer/schedules/qualification/${data.id}" class=""  title="View Enrolled Students" status="" >
                                    <i class="fa fa-user text-success mr-1"></i>
                                </a>
                            </div>
                            <div data-toggle="tooltip" title="" >
                                <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.id}" status="${row.status}" >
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
        var subjectSchedParts = window.location.href.split('/');
        var subjectSchedId = subjectSchedParts.pop();
        var subjectSchedUrl = baseUrlAction()+'/trainerqualification/subject-schedules/'+subjectSchedId;
        if ($('#auth-user-role').val() == 'trainer') {
            subjectSchedUrl = baseUrlAction()+'/trainer/class-schedules/datatable';
        }

        var tableSubjectSched_trainer = $('#trainerqualificationsSubjectschedule-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: subjectSchedUrl,
            columnDefs: trainerSubjectSched_colDefs,
            order: [[3, 'desc']],
            columns: trainerSubjectSched_cols
        });
    }
    //datatable for trainer subject schedule===================================================

    //datatable for trainer subject schedule enrollee================================================
    var trainerSubjectSchedEnrollee_colDefs = [
        { width: '10px', targets: [0] },
        { width: '80px', targets: [1] },
        { width: '80px', targets: [2] },
        { width: '50px', targets: [3] }

    ];
    var trainerSubjectSchedEnrollee_cols = [
        {
            data: null,
            title: '#', // Column header for the row count
            render: function (data, type, row, meta) {
                // Calculate the row count and display it
                return meta.row + 1;
            }
        },
        { data: 'fullname', name: 'fullname', title: 'Student' },
        { data: 'adv_year_level', name: 'adv_year_level', title: 'Year Level' },
        {
            data: 'grade',
            name: 'grade',
            title: 'Grade',
            render: function (data, type, row) {

                let displayGrade = (row.grade == 1000) ? 'INC' : row.grade;

                return `
                    <a title="Edit grade" href="javascript:void(0)">
                        <span
                            class="label label-lg font-weight-bold label-inline label-light-danger display-grade"
                            id="display-${row.aesID}">
                            ${displayGrade}
                        </span>
                        <input
                            type="text"
                            id="inputSubjGrade-${row.aesID}"
                            value="${displayGrade}"
                            data-id="${row.aesID}"
                            style="width: 60px; display:none"
                            class="edit-grade" />
                    </a>
                `;
            }

        }
        // Add more columns as needed
    ];

    if ($('#trainerSubjectScheduleEnrollee-table').length) {
    var enrolleeParts = window.location.href.split('/');
    var enrolleeId = enrolleeParts.pop();
    var subjectSchedEnrolleeUrl = baseUrlAction()+'/admin/trainer/subject-schedules/offering-enrolled-students/data/'+enrolleeId;
    if ($('#auth-user-role').val() == 'trainer') {
        subjectSchedEnrolleeUrl = baseUrlAction()+'/trainer/class-schedules/offering-enrolled-students/data/'+enrolleeId;
    }

    var tableSubjectSchedEnrollee_trainer = $('#trainerSubjectScheduleEnrollee-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: subjectSchedEnrolleeUrl,
        columnDefs: trainerSubjectSchedEnrollee_colDefs,
        order: [[1, 'asc']],
        columns: trainerSubjectSchedEnrollee_cols,
        pageLength: 50,
        //dom: 'Bfrtip', // << Add this
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print' // Include the export buttons
        ]
    });
    }

    //datatable for trainer subject schedule enrollee===================================================

    function displayStat(storedDate){

        var currentDate = new Date();

        // Set the timezone to 'Asia/Manila'
        var options = { timeZone: 'Asia/Manila', year: 'numeric', month: '2-digit', day: '2-digit' };

        // Format the date with the specified timezone
        var today = currentDate.toLocaleDateString('en-US', options);

        // Manually format to 'YYYY-MM-DD'
        today = today.replace(/(\d{1,4})[\/-](\d{1,2})[\/-](\d{1,4})/, function(match, p1, p2, p3) {
            return ('0' + p3).slice(-4)+ '-'+p1+'-'+('0' + p2).slice(-2);
        });

        // Compare dates
        if (today > storedDate) {
            return "Training Completed </br>"+today+" </br>  "+storedDate;
        } else if (today < storedDate) {
            return "Training Ongoing</br>"+today+" </br>  "+storedDate;
        } else {
            return "Training Ongoing</br>"+today+" </br>  "+storedDate;
        }
    }
    //datatable for Assessor assessment schedule================================================
    var assessorAssessmentSched_colDefs = [
        { width: '10px', targets: [0] },
        { width: '80px', targets: [1] },
        { width: '20px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '30px', targets: [4] },
        { width: '20px', targets: [5] },
        { width: '20px', targets: [6] },
        { width: '20px', targets: [7] },

    ];
    var assessorAssessmentSched_cols = [
        {
            data: null,
            title: '#', // Column header for the row count
            render: function (data, type, row, meta) {
                // Calculate the row count and display it
                return meta.row + 1;
            }
        },
        { data: 'qual_description', name: 'qual_description', title: 'Description' },
        { data: 'trainer_name', name: 'trainer_name', title: 'Trainer' },
        { data: 'nc_type', name: 'nc_type', title: 'NC' },
        { data: 'date_assessment', name: 'date_assessment', title: 'Assessment' },
        { data: 'sy', name: 'sy', title: 'SY' },
        {
            data: 'tq_status',
            name: 'tq_status',
            title: 'STATUS',
            render: function(data, type, row) {
                var idstat = row.tq_status;
                if (type === 'display' || type === 'filter') {
                    // Check the status value and render the appropriate button
                   /*var id = row.id;
                    if (idstat == 1) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success" id="active-'+id+'" >Ongoing</span></a>';
                    } else if (idstat == 0) {
                        return '<a href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-'+id+'">Completed</span><a/>';
                    } */

                    return displayStat(row.date_finished);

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
                if(data.tq_status ==1){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/assessor/schedules/assessment/${row.trainer_qualID}/${row.assessor_id}" class=""  title="View Students" status="" >
                                <i class="fa fa-user text-success icon-lg"></i>
                            </a>
                        </div>
                        <!--<div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Qualification ">
                            <a href="javascript:void(0)" class="editTrainerQualificationModal table-action"
                            data-id = "${row.trainer_qualID}"
                            data-id2 = "${data.qualificationID}"
                            data-code = "${data.qual_code}"
                            data-assessment = "${data.date_assessment}"
                            data-description = "${data.qual_description}"
                            data-nctype = "${data.nc_type}"
                            data-sy = "${data.sy}"
                            style="border:none" title="Edit Qualification" >
                                <i class="la la-edit text-warning icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="la la-trash text-danger icon-lg"></i>
                            </a>
                        </div> -->
                    </div>
                    `;
                }else if(data.tq_status ==0){
                    return `
                    <div id="table-action">
                        <div data-toggle="tooltip" title="" >
                            <a href="/admin/assessor/schedules/assessment/${row.trainer_qualID}/${row.assessor_id}" class=""  title="View Students" status="" >
                                <i class="fa fa-user text-success icon-lg"></i>
                            </a>
                        </div>
                        <div data-toggle="tooltip" title="" >
                            <a href="" class="deact_trai_qual_sched"  title="${status} Qualification Schedule" id="${row.trainqualID}" status="${row.tq_status}" >
                                <i class="fa fa-redo text-info icon-lg"></i>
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

    var tableQual_trainer = $('#assessorassessmentschedule-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/assessorassessment/schedules/'+id,
        columnDefs: assessorAssessmentSched_colDefs,
        order: [[4, 'desc']],
        columns: assessorAssessmentSched_cols
    });
    //datatable for Assessor assessment schedule===================================================

    //datatable for trainer qualification schedule enrollee================================================
    var trainerQualSchedEnrollee_colDefs = [
        { width: '40px', targets: [0] },  //row number
        { width: '120px', targets: [1] }, //lastname
        { width: '120px', targets: [2] }, //firstname
        { width: '120px', targets: [3] }, //middlename
        { width: '150px', targets: [4] }, //assessor
        { width: '80px', targets: [5] },  //status
        { width: '100px', targets: [6] }, //grade trainer
        { width: '120px', targets: [7] }, //remarks trainer
        { width: '100px', targets: [8] }  //actions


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
        // { data: 'scholarship', name: 'scholarship', title: 'Scholarship' },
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
        {
            data: 'average',
            name: 'average',
            title: 'Grade (Trainer)',
            render: function(data, type, row) {
                if(row.remarks_trainor == 'No Grade'){
                    return '<a title="No grades from Trainer Yet!" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-danger view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >View</span></a>';
                }else if(row.remarks_trainor == 'Competent'){
                    return '<a title="View grades from Trainer" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >View</span></a>';
                }else{
                    return '<a title="View grades from Trainer" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-warning view_add_grade" data-id="'+row.enrollID+'" id="active-'+id+'" >View</span></a>';
                }
            }
        },
        {
            data: 'remarks_trainor',
            name: 'remarks_trainor',
            title: 'Remarks (Trainer)',
            render: function(data, type, row) {
                if (data === 'No Grade' || data === null || data === '' ) {
                    return 'No Grade';
                }
                return data;
            }
        },
        {
            data: null,
            title: 'ACTIONS',
            sortable:false,
            render: function(data, type, row) {
                var avg = parseFloat(row.average).toFixed(2);

                var status = "Activate";
                if(data.qe_status ==1){
                    status = "Deactivate";
                }

                if(row.tqq_status==0){
                    if(row.assessor_name==null && row.logged_role_id == 1){
                        return `
                            <div id="table-action">
                                <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Enrollee ">
                                    <a href="javascript:void(0)" class="addQualificationEnrolleeAssessorModal table-action"
                                    data-id = "${row.enrollID}"
                                    style="border:none" title="Assign Assessor " >
                                        <i class="far fa-plus-square text-success mr-1"></i>
                                    </a>
                                </div>
                            </div>
                        `;
                    }else{
                        return `
                            <div id="table-action">
                                <div data-toggle="tooltip" title="" data-placement="left" data-original-title="Edit Assessor ">
                                    <a href="javascript:void(0)" class="editQualificationEnrolleeAssessorModal table-action"
                                    data-id = "${row.enrollID}"
                                    data-assessor-name = "${row.assessor_name}"
                                    data-assessor-id = "${row.assessor_id}"
                                    data-enroll-assessor-id = "${row.enroll_assessor_id}"
                                    style="border:none" title="Edit Assessor" >
                                        <i class="fas fa-pen-alt text-success mr-1"></i>
                                    </a>
                                </div>
                            </div>
                        `;
                    }
                }else{
                    if(row.remarks_trainor == 'No Grade'){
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
                    }else{
                         return `No actions`;
                    }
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
    //var tableQual_trainer = $('#trainerqualificationsscheduleEnrollee-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: baseUrlAction()+'/trainerqualification/schedules/qualification/'+id,
        columnDefs: trainerQualSchedEnrollee_colDefs,
        order: [[1, 'asc']],
        columns: trainerQualSchedEnrollee_cols
    });

    //datatable for trainer qualification schedule enrollee===================================================

    //datatable for assessor qualification schedule enrollee================================================
    var assessorQualSchedEnrollee_colDefs = [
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
    var assessorQualSchedEnrollee_cols = [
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
            data: 'assessor_remarks',
            name: 'assessor_remarks',
            title: 'Grade (Assessor)',
            render: function(data, type, row) {
                var avg = row.assessor_remarks;
                return '<a title="View grades from Assessor" href="javascript:void(0)"><span class="label label-lg font-weight-bold label-inline label-light-success view_add_grade_assessor" data-id="'+row.enroll_assessor_id+'" id="active-'+id+'" >View</span></a>';
            }
        },
        {
            data: 'assessor_remarks',
            name: 'assessor_remarks',
            title: 'Remarks',
            render: function(data, type, row) {
                if(row.NoGradeCount>0 ){
                    return 'No Grade';
                }else{
                    if(row.assessor_remarks == 0){
                        return 'Competent';
                    }else{
                        return 'Not Yet Competent';
                    }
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
        }
        // Add more columns as needed
    ];
    // Get the URL and extract the value after the last slash
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop(); // This will give you the "1" in your example URL
    var id2 = parts.pop();

    var tableQual_assessor = $('#assessorqualificationsscheduleEnrollee-table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: baseUrlAction()+'/assessorqualification/schedules/enrollees/'+id2+'/'+id,
        columnDefs: assessorQualSchedEnrollee_colDefs,
        order: [[1, 'asc']],
        columns: assessorQualSchedEnrollee_cols
    });

    //datatable for assessor qualification schedule enrollee===================================================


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
   /*  $('.region').ph_locations({'location_type': 'regions'});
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

    }); */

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

    $(document).on('click', '#setSemSY', function(event) {
        $('#setSemSyModal').modal('show');

        syDropDown("setsy");
    });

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
                }, 3000);
            },
            error: function(err) {
                console.log(err);
                var ERR="";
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
            }
        });
    }

    // Add form submission handler
    $("#update-profile").submit(function (e) {
        e.preventDefault();
        $('#updateProfile').html("Saving...");
        if ($(this)[0].checkValidity()) {
            updateProfileForm();
        } else {
            $(this)[0].reportValidity();
            $('#updateProfile').html("Save Changes");
        }
    });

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

                reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, table_trainer,2,"ASC");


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

    //save Enrollee Grades Assessor
    $('.modal-footer').on('click', '#saveEnrolleeGrades_assessor', function() {
        var arrayIDs = $('#allID_assessor').val().split(",");
        //alert("ID: "+arrayIDs.length);
        var allgrades = [];
        for(var a=0; a< (arrayIDs.length-1); a++){
            var grade = $('#input-ass'+arrayIDs[a]).val();
            allgrades.push(grade);
        }

        var row="";

        $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/trainer/schedules/qualification/input-grade-assessor',
            data: JSON.stringify({
                allEnrollmentID: arrayIDs,
                allGrades: allgrades
            }),
            contentType: 'application/json',
            success:function(resp){
                console.log(resp);
                if(resp.status == "success") {
                    $("#saveEnrolleeGrades_assessor").html("Save").fadeIn("slow");
                    toastr.success(resp.message);
                }
                setTimeout(function(){
                    $(".alert-area-display").fadeOut('slow');
                }, 3000)

               view_grades_assessor($('#enrollIDtext_assessor').val()); //reload table in modal

                var url = window.location.href;
                var parts = url.split('/');
                var urlid = parts.pop();
                var urlid2 = parts.pop();


                //Moreload and table sa back then, mochange pd ang overall remarks
                reload_table2('#assessorqualificationsscheduleEnrollee-table','assessorqualification/schedules/enrollees/'+urlid2+'/'+urlid, assessorQualSchedEnrollee_colDefs, assessorQualSchedEnrollee_cols, tableQual_assessor,1,"ASC");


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
                $("#saveEnrolleeGrades_assessor").html("Save").fadeIn("slow");
            },
        });

    });
    //save Enrollee Grades Assessor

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
                                <a href="javascript:void(0)" class="table-action saveIndividualGrade" data-id="${row.enrollID}"  title="Save Grade" >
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
            ajax: baseUrlAction()+'/admin/trainer/schedules/qualification/viewgrades/'+enrollID,
            columnDefs: enrolleegrade_colDefs,
            order: [[1, 'asc']],
            columns: enrolleegrade_cols,
            pageLength:20
        });

    }

    //view_add_grade_assessor
    function view_grades_assessor(enrollID){
        var average;
        var idenroll=[];
        $('#allID_assessor').val("");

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
                data: 'remarks',
                name: 'remarks',
                title: 'Grade',
                width: '40px',
                render: function(data, type, row) {
                    // Check the status value and render the appropriate button
                    average = row.remarks;

                    if (!idenroll.includes(row.ID)) {
                        idenroll.push(row.ID);
                        $('#allID_assessor').val($('#allID_assessor').val() + row.ID + ",");
                    }

                    if(average == "No Grade"){
                        return `

                        <select style="width: 180px"
                                class=""
                                id="input-ass${row.ID}">
                            <option value="${row.remarks}">${row.remarks}</option>
                            <option value="No Grade">No Grade</option>
                            <option value="Competent">Competent</option>
                            <option value="Not Yet Competent">Not Yet Competent</option>
                            <option value="Absent">Absent</option>
                        </select>`;
                    }else{
                         return `
                        <span id="gradeDisplay${row.ID}" >${row.remarks}</span>
                        <select style="width: 180px; display:none"
                                class=""
                                id="input-ass${row.ID}">
                            <option value="${row.remarks}">${row.remarks}</option>
                            <option value="No Grade">No Grade</option>
                            <option value="Competent">Competent</option>
                            <option value="Not Yet Competent">Not Yet Competent</option>
                            <option value="Absent">Absent</option>
                        </select>`;
                    }

                    /*  if (average <= 0) {
                        $('#saveEnrolleeGrades_assessor').show();
                        return '<input style="width: 70px" type="number" class="label label-lg font-weight-bold label-inline" id="input-ass'+row.ID+'" value="'+average+'" />';
                    } else {
                        $('#saveEnrolleeGrades_assessor').hide();
                        return '<input style="width: 70px;display:none" type="number" class="label label-lg font-weight-bold label-inline" id="input-ass'+row.ID+'" value="'+average+'" /><span class="label label-lg font-weight-bold label-inline label-light-danger" id="inactive-ass'+row.ID+'">'+average+'</span>';
                    } */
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
                    average = row.remarks;
                    if(average != "No Grade"){
                    return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                                <a href="javascript:void(0)" class="table-action enable-edit_assessor" data-id="${row.ID}"  title="Edit Grade" >
                                    <i class="la la-edit text-warning icon-lg"></i>
                                </a>
                            </div>
                            <div style="display:none" id="save-ass${row.ID}"  data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                                <a href="javascript:void(0)" class="table-action saveIndividualGrade_assessor" data-id="${row.ID}"  title="View Schedules" >
                                    <i class="la la-save text-primary icon-lg"></i>
                                </a>
                            </div>
                        </div>
                        `;
                    }else{
                        return `No Actions Available`;
                    }

                    /* if (average > 0) {
                        return `
                        <div id="table-action">
                            <div data-toggle="tooltip" title="" data-placement="left" data-original-title="View Grades">
                                <a href="javascript:void(0)" class="table-action enable-edit_assessor" data-id="${row.ID}"  title="Edit Grade" >
                                    <i class="la la-edit text-warning icon-lg"></i>
                                </a>
                            </div>
                            <div style="display:none" id="save-ass${row.ID}"  data-toggle="tooltip" title="" data-placement="left" data-original-title="View Schedules">
                                <a href="javascript:void(0)" class="table-action saveIndividualGrade_assessor" data-id="${row.ID}"  title="View Schedules" >
                                    <i class="la la-save text-primary icon-lg"></i>
                                </a>
                            </div>
                        </div>
                        `;
                    }else{
                        return `No Actions Available`;
                    } */
                }
            }
            // Add more columns as needed
        ];

        if ($.fn.dataTable.isDataTable('#enrolleegrades-assessor-table')) {
            $('#enrolleegrades-assessor-table').DataTable().destroy(); // destroy if table was already initialized
        }

        var enrolleegrades = $('#enrolleegrades-assessor-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: baseUrlAction()+'/admin/trainer/schedules/qualification/viewgrades_assessor/'+enrollID,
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
                reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, table_trainer,1,"asc");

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

    $('#enrolleegrades-assessor-table').on('click', '.saveIndividualGrade_assessor', function() {
        var id = $(this)[0].getAttribute('data-id');
        var newgrade = $('#input-ass'+id).val();

        var row;
        $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/save_changes_grade_assessor',
            data:{
                id: id,
                grades: newgrade
            },
            success:function(res){
                console.log(res);
                $('#enrolleegrades-assessor-table').hide();
                if(res.status == "success") {
                    toastr.success(res.message);
                    view_grades_assessor($('#enrollIDtext_assessor').val()); //reload table in modal
                }

                //reload table in background

                var url = window.location.href;
                var parts = url.split('/');
                var urlid = parts.pop();
                var urlid2 = parts.pop();

                reload_table2('#assessorqualificationsscheduleEnrollee-table','assessorqualification/schedules/enrollees/'+urlid2+'/'+urlid, assessorQualSchedEnrollee_colDefs, assessorQualSchedEnrollee_cols, tableQual_assessor,1,"ASC");
                $('#enrolleegrades-assessor-table').show(200);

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

                $('#input-' + id).show();
                $('#inactive-' + id).hide();
                $('#save-' + id).fadeIn();
                $('.enable-edit[data-id="' + id + '"]').html('<i class="la la-close">');
                $('.enable-edit[data-id="' + id + '"]').addClass("enable-close");
                $('.enable-edit[data-id="' + id + '"]').removeClass("enable-edit");

            }
        });

    });
    $('#enrolleegrades-assessor-table').on('click', '.enable-edit_assessor', function() {

        var id = $(this)[0].getAttribute('data-id');

        Swal.fire({
            title: "Are you sure want to edit this grade ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed to edit grade !"
        }).then(function(result) {
            if (result.value) {

                $('#input-ass' + id).show();
                $('#gradeDisplay' + id).hide();
                //$('#save-ass' + id).fadeIn();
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

    $('#edit_grade_subject_offering').on('click', function() {
        $('.display-grade').hide();
        $('#edit_grade_subject_offering').hide();
        $('.edit-grade').fadeIn();
        $('#cancel_edit_grade_subject_offering').fadeIn();
        $('#save_grade_subject_offering').fadeIn();

    });
    $('#cancel_edit_grade_subject_offering').on('click', function() {
        $('.edit-grade').hide();
        $('#cancel_edit_grade_subject_offering').hide();
        $('.display-grade').fadeIn();
        $('#edit_grade_subject_offering').fadeIn();
        $('#save_grade_subject_offering').hide();
    });

    $('#save_grade_subject_offering').on('click', function() {
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
        var row="";

        Swal.fire({
            title: "Are you sure want to save the grades ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, save the grades !"
        }).then(function(result) {

            if (result.value) {
                var tableSubjectSchedEnrollee_trainer = $('#trainerSubjectScheduleEnrollee-table').DataTable();

                var count=0;
                tableSubjectSchedEnrollee_trainer.rows().every(function() {
                    var data = this.data();
                    var nnewGrade = $('#inputSubjGrade-'+data.aesID).val();
                    var newGrade = ( nnewGrade === "INC")? 1000 : nnewGrade ;

                    count++;
                    $.ajax({
                        type:'POST',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        url:  baseUrlAction()+'/admin/update_enrolled_subOffering_grade', //activate_deactivate_subject
                        data:{
                            id: data.aesID,
                            grade: newGrade,
                            count: count
                        },
                        success:function(res){
                            console.log(res);
                            if(res.status == "success") {
                                $('#trainerSubjectScheduleEnrollee-table').hide();
                                toastr.success(res.message);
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
                setTimeout(function(){
                    var enrolleeReloadPath = 'admin/trainer/subject-schedules/offering-enrolled-students/data/'+urlid;
                    if ($('#auth-user-role').val() == 'trainer') {
                        enrolleeReloadPath = 'trainer/class-schedules/offering-enrolled-students/data/'+urlid;
                    }
                    reload_table2('#trainerSubjectScheduleEnrollee-table', enrolleeReloadPath, trainerSubjectSchedEnrollee_colDefs, trainerSubjectSchedEnrollee_cols, tableSubjectSchedEnrollee_trainer,1,"ASC");
                }, 80)
            }

        });
        $('.edit-grade').hide();
        $('#cancel_edit_grade_subject_offering').hide();
        $('.display-grade').fadeIn();
        $('#edit_grade_subject_offering').fadeIn();
        $('#save_grade_subject_offering').hide();
    });
    $('#assessorqualificationsscheduleEnrollee-table').on('click', '.view_add_grade_assessor', function() {

        var enrollID = $(this)[0].getAttribute('data-id');
        $('#enrollIDtext_assessor').val(enrollID);
        //alert(enrollID);

        //datatable for viewgrades================================================================
        view_grades_assessor(enrollID);
        //datatable for viewgrades================================================================

        setTimeout(function(){
            $('#inputViewCompGradesAssessor').modal('show');
        }, 100)
    });
    $(document).on('click', '.markClaimed', function(event) {
        event.preventDefault();
        var row="";
        var id = $(this).attr('data-id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;
        //alert(id);
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
       // alert(urlid);
        Swal.fire({
            title: "Are you sure want to Mark as claimed this request ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+$(this).attr('title')+" !"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type:'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:  baseUrlAction()+'/admin/markas_claimed',
                    data:{
                        id: id,
                        status: 3
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#subject-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#student-requested-documents-table','student-requested-docs-datatables', requested_docs_colDefs, requested_docs_cols, table_student_requested_docs,1,"ASC");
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

    $(document).on('click', '.deact_qualification', function(event) {
        event.preventDefault();
        var row="";
        var id = $(this).attr('id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;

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
                    url:  baseUrlAction()+'/admin/activate_deactivate_qualification',
                    data:{
                        id: id,
                        qual_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#qualification-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#qualification-table','admin/qualification_list', qualification_colDefs, qualification_cols, table_qualification,1,"ASC");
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

    $(document).on('click', '.deact_diploma_curriculum', function(event) {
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
                    url:  baseUrlAction()+'/admin/activate_deactivate_diploma_curriculum',
                    data:{
                        id: id,
                        status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#diploma-curriculum-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#diploma-curriculum-table','diploma/curriculum/'+urlid, diploma_cur_colDefs, diploma_cur_cols, table_diploma_curriculum,1,"ASC");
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

    $(document).on('click', '.remove_curriculum_subject', function(event) {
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
            title: "Are you sure you want to " + $(this).attr('title') + " ?",
            html: "Please enter your password to confirm: <input type='password' id='verificationPassword' class='swal2-input'>",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, " + $(this).attr('title') + " !"
        }).then(function(result) {
            if (result.value) {
                // Get the entered password
                var enteredPassword = $('#verificationPassword').val();

                // Perform AJAX request to verify the password on the server
                $.ajax({
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: baseUrlAction() + '/admin/verify_the_password',
                    data: {
                        password: enteredPassword
                    },
                    success: function(verificationResult) {
                        if (verificationResult.status === 'success') {
                            // Password verification successful, proceed with subject removal
                            $.ajax({
                                type:'POST',
                                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                url:  baseUrlAction()+'/admin/remove_curriculum_subjects',
                                data:{
                                    id: id,
                                    status: updatedStatus
                                },
                                success:function(res){
                                    console.log(res);
                                    if(res.status == "success") {
                                        $('#diploma-curriculum-subject-table').hide();
                                        toastr.success(res.message);
                                        setTimeout(function(){
                                            reload_table2('#diploma-curriculum-subject-table','diploma/curriculum/subjects/'+urlid, diploma_cur_sub_colDefs, diploma_cur_sub_cols, table_diploma_curriculum_subject,1,"ASC");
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
                        } else {
                            // Password verification failed
                            Swal.fire('Error', 'Invalid password. Please try again.', 'error');
                        }
                    },
                    error: function(err) {
                        // ... (handle AJAX error)
                    },
                });
            }
        });

    });

    $(document).on('click', '.remove_curriculum_subject_offering', function(event) {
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
            title: "Are you sure you want to " + $(this).attr('title') + " ?",
            html: "Please enter your password to confirm: <input type='password' id='verificationPassword' class='swal2-input'>",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, " + $(this).attr('title') + " !"
        }).then(function(result) {
            if (result.value) {
                // Get the entered password
                var enteredPassword = $('#verificationPassword').val();

                // Perform AJAX request to verify the password on the server
                $.ajax({
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: baseUrlAction() + '/admin/verify_the_password',
                    data: {
                        password: enteredPassword
                    },
                    success: function(verificationResult) {
                        if (verificationResult.status === 'success') {
                            // Password verification successful, proceed with subject removal
                            $.ajax({
                                type:'POST',
                                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                url:  baseUrlAction()+'/admin/remove_curriculum_subjects_offering',
                                data:{
                                    id: id,
                                    status: updatedStatus
                                },
                                success:function(res){
                                    console.log(res);
                                    if(res.status == "success") {
                                        $('#diploma-curriculum-subject-offering-table').hide();
                                        toastr.success(res.message);
                                        setTimeout(function(){
                                            reload_table2('#diploma-curriculum-subject-offering-table','diploma/curriculum/subjects_offering/'+urlid, diploma_cur_sub_off_colDefs, diploma_cur_sub_off_cols,table_diploma_curriculum_subject_offering,1,"ASC");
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
                        } else {
                            // Password verification failed
                            Swal.fire('Error', 'Invalid password. Please try again.', 'error');
                        }
                    },
                    error: function(err) {
                        // ... (handle AJAX error)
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
                    url:  baseUrlAction()+'/admin/activate_deactivate_trainer',
                    data:{
                        id: id,
                        status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#trainer-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#trainer-table','admin/trainer_list', trainer_colDefs, trainer_cols, table_trainer,0,"ASC");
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

    $(document).on('click', '.deact_assessor', function(event) {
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
                    url:  baseUrlAction()+'/admin/activate_deactivate_assessor',
                    data:{
                        id: id,
                        status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#assessor-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#assessor-table','admin/assessor_list', assessor_colDefs, assessor_cols, table_assessor,0,"ASC");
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

    // Reset user password
    $(document).on('click', '.reset_user_password_action', function(e) {
        var userId = $(this).attr('data-id');
        var lastName = $(this).attr('data-lname');

        Swal.fire({
            title: "Reset Password?",
            text: "The password will be reset to the user's last name: " + lastName,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, Reset Password",
            cancelButtonText: "Cancel"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: baseUrlAction() + '/admin/reset-user-password',
                    data: {
                        user_id: userId,
                        new_password: lastName
                    },
                    success: function(resp) {
                        Swal.fire({
                            title: "Password Reset!",
                            text: "The user's password has been reset to: " + lastName,
                            icon: "success",
                            timer: 3000
                        });
                    },
                    error: function(err) {
                        console.log(err);
                        var errorMsg = "Failed to reset password. Please try again.";
                        if(err.responseJSON && err.responseJSON.message) {
                            errorMsg = err.responseJSON.message;
                        }
                        Swal.fire({
                            title: "Error!",
                            text: errorMsg,
                            icon: "error"
                        });
                    }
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

    // Password verification for ending qualification schedule (trainer only)
    $(document).on('submit', '#endQualificationPasswordForm', function(e) {
        e.preventDefault();
        var password = $('#endQualPassword').val();
        var trainerQualID = $('#endQualTrainerQualID').val();
        var updatedStatus = $('#endQualStatus').val();

        // Only trainers use this form, so always use trainer endpoints
        var verifyUrl = baseUrlAction() + '/trainer/verify-password-end-qual';
        var endpointUrl = baseUrlAction() + '/trainer/activate_deactivate_trainerqual';

        // Clear previous errors
        $('.alert-area-end-qual-password').html('').hide();

        // Verify password first
        $.ajax({
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: verifyUrl,
            data: JSON.stringify({
                password: password,
                trainerQualID: trainerQualID
            }),
            contentType: 'application/json',
            success: function(resp) {
                if(resp.success) {
                    // Password verified, now proceed with deactivation
                    $.ajax({
                        type:'POST',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        url: endpointUrl,
                        data:{
                            id: trainerQualID,
                            tq_status: updatedStatus
                        },
                        success:function(res){
                            if(res.status == "success") {
                                $('#endQualificationPasswordModal').modal('hide');
                                toastr.success(res.message);

                                // Reload trainer tables (this form is only for trainers)
                                setTimeout(function(){
                                    if ($.fn.DataTable.isDataTable('#trainer_qualification_schedules_table')) {
                                        $('#trainer_qualification_schedules_table').DataTable().ajax.reload();
                                    }
                                    if ($.fn.DataTable.isDataTable('#trainerqualificationsschedule-table')) {
                                        $('#trainerqualificationsschedule-table').DataTable().ajax.reload();
                                    }
                                }, 100);
                            }
                        },
                        error:function(err){
                            console.log(err);
                            var ERR = "";
                            if(err.responseJSON && err.responseJSON.errors) {
                                var error = err.responseJSON.errors;
                                var error_array = Object.keys(error).map((key) => [key, error[key]]);
                                for(var a=0; a<error_array.length; a++ ){
                                    ERR +='<li>' + error_array[a][1] +'</li>';
                                }
                            } else if(err.responseJSON && err.responseJSON.message) {
                                ERR += '<li>' + err.responseJSON.message + '</li>';
                            } else {
                                ERR += '<li>An error occurred</li>';
                            }
                            $('.alert-area-end-qual-password').html(
                                '<div class="alert alert-danger alert-sm" role="alert">' +
                                '<i class="fas fa-exclamation-circle mr-2"></i>' +
                                '<ul class="mb-0">' + ERR + '</ul>' +
                                '</div>'
                            ).fadeIn('fast');
                        }
                    });
                } else {
                    var errorMsg = resp.message || 'Password verification failed';
                    $('.alert-area-end-qual-password').html(
                        '<div class="alert alert-danger alert-sm" role="alert">' +
                        '<i class="fas fa-exclamation-circle mr-2"></i>' +
                        errorMsg +
                        '</div>'
                    ).fadeIn('fast');
                }
            },
            error: function(xhr) {
                var errorMsg = 'Password verification failed';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                $('.alert-area-end-qual-password').html(
                    '<div class="alert alert-danger alert-sm" role="alert">' +
                    '<i class="fas fa-exclamation-circle mr-2"></i>' +
                    errorMsg +
                    '</div>'
                ).fadeIn('fast');
            }
        });
    });

    $(document).on('click', '.deact_user', function(event) {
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
                    url:  baseUrlAction()+'/admin/activate_deactivate_user',
                    data:{
                        id: id,
                        status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            toastr.success(res.message);
                            setTimeout(function(){
                                if ($.fn.DataTable.isDataTable('#users-table')) {
                                    $('#users-table').DataTable().ajax.reload(null, false);
                                }
                                $('.modal-header .close').trigger('click');
                            }, 500);
                        }
                    },
                    error:function(err){
                        console.log(err);
                        var ERR = '<ul>';
                        if(err.responseJSON.errors){
                            var error_array = Object.entries(err.responseJSON.errors);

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

    $(document).on('click', '.deact_assessor_qual', function(event) {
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
                    url:  baseUrlAction()+'/admin/activate_deactivate_assessorqual',
                    data:{
                        id: id,
                        aq_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#assessorqualifications-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table('#assessorqualifications-table','assessorqualification/'+urlid, assessorQual_colDefs, assessorQual_cols, table_assessorQual);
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
        var id = $(this).attr('id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;
        var title = $(this).attr('title');

        // Check if we're on a trainer page (not admin/trainer routes)
        var isTrainerPage = window.location.pathname.indexOf('/trainer/') !== -1 && window.location.pathname.indexOf('/admin/trainer/') === -1;
        var endpointUrl = isTrainerPage
            ? baseUrlAction() + '/trainer/activate_deactivate_trainerqual'
            : baseUrlAction() + '/admin/activate_deactivate_trainerqual';

        // If ending qualification (status == 1) and on trainer page, show password in SweetAlert
        if (status == 1 && isTrainerPage && title && title.toLowerCase().indexOf('end') !== -1) {
            Swal.fire({
                title: "Are you sure want to " + title + " ?",
                icon: "warning",
                html: '<p class="mb-3">Please enter your password to confirm this action.</p>' +
                      '<input type="password" id="swal-password" class="swal2-input" placeholder="Enter your password" autocomplete="current-password">' +
                      '<div id="swal-password-error" class="text-danger mt-2" style="display:none;"></div>',
                showCancelButton: true,
                confirmButtonText: "Yes, " + title + " !",
                cancelButtonText: "Cancel",
                focusConfirm: false,
                preConfirm: function() {
                    var password = document.getElementById('swal-password').value;
                    if (!password) {
                        document.getElementById('swal-password-error').textContent = 'Password is required';
                        document.getElementById('swal-password-error').style.display = 'block';
                        return false;
                    }
                    return password;
                }
            }).then(function(result) {
                if (result.value) {
                    var password = result.value;
                    // Verify password first
                    $.ajax({
                        type: 'POST',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        url: baseUrlAction() + '/trainer/verify-password-end-qual',
                        data: JSON.stringify({
                            password: password,
                            trainerQualID: id
                        }),
                        contentType: 'application/json',
                        success: function(resp) {
                            if(resp.success) {
                                // Password verified, now proceed with deactivation
                                $.ajax({
                                    type:'POST',
                                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                    url: endpointUrl,
                                    data:{
                                        id: id,
                                        tq_status: updatedStatus
                                    },
                                    success:function(res){
                                        if(res.status == "success") {
                                            toastr.success(res.message);
                                            // Reload trainer tables
                                            setTimeout(function(){
                                                if ($.fn.DataTable.isDataTable('#trainer_qualification_schedules_table')) {
                                                    $('#trainer_qualification_schedules_table').DataTable().ajax.reload();
                                                }
                                                if ($.fn.DataTable.isDataTable('#trainerqualificationsschedule-table')) {
                                                    $('#trainerqualificationsschedule-table').DataTable().ajax.reload();
                                                }
                                            }, 100);
                                        }
                                    },
                                    error:function(err){
                                        console.log(err);
                                        var ERR = "";
                                        if(err.responseJSON && err.responseJSON.errors) {
                                            var error = err.responseJSON.errors;
                                            var error_array = Object.keys(error).map((key) => [key, error[key]]);
                                            for(var a=0; a<error_array.length; a++ ){
                                                ERR +='<li>' + error_array[a][1] +'</li>';
                                            }
                                        } else if(err.responseJSON && err.responseJSON.message) {
                                            ERR += err.responseJSON.message;
                                        } else {
                                            ERR += 'An error occurred';
                                        }
                                        toastr.error(ERR);
                                    }
                                });
                            } else {
                                toastr.error(resp.message || 'Password verification failed');
                            }
                        },
                        error: function(xhr) {
                            var errorMsg = 'Password verification failed';
                            if(xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            toastr.error(errorMsg);
                        }
                    });
                }
            });
            return;
        }

        // For other cases (activate or admin), use the normal flow
        var row="";
        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();

        Swal.fire({
            title: "Are you sure want to "+title+" ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, "+title+" !"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type:'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: endpointUrl,
                    data:{
                        id: id,
                        tq_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            toastr.success(res.message);
                            setTimeout(function(){
                                // Reload the appropriate table based on page
                                if (isTrainerPage) {
                                    // Reload trainer qualification schedules table
                                    if ($.fn.DataTable.isDataTable('#trainer_qualification_schedules_table')) {
                                        $('#trainer_qualification_schedules_table').DataTable().ajax.reload();
                                    }
                                    if ($.fn.DataTable.isDataTable('#trainerqualificationsschedule-table')) {
                                        $('#trainerqualificationsschedule-table').DataTable().ajax.reload();
                                    }
                                } else {
                                    // Admin page - reload admin table
                                    reload_table2('#trainerqualificationsschedule-table','trainerqualification/schedules/'+urlid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer,3,"DESC");
                                    $('.modal-header .close').trigger('click');
                                }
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
    $(document).on('click', '.deact_trai_tmc', function(event) {
        event.preventDefault();
        var row="";
        var id = $(this).attr('id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;

        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
        var users = parts.pop();
        var userType="";

        if( users === "trainer"){ userType="trainertmc" }else if( users === "assessor" ){ userType="assessortmc" }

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
                    url:  baseUrlAction()+'/admin/activate_deactivate_tmc',
                    data:{
                        id: id,
                        ta_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#tmc-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#tmc-table',userType+'/'+urlid, trainertmcQual_colDefs, trainertmcQual_cols, table_trainertmc,2,"DESC");
                                $('.modal-header .close').trigger('click');
                            }, 400)
                        }
                        setTimeout(function(){
                            $(".alert-area-display").fadeOut('slow');
                        }, 1000)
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
    $(document).on('click', '.deact_trai_assess_nttc', function(event) {
        event.preventDefault();
        var row="";
        var id = $(this).attr('id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;

        var url = window.location.href;
        var parts = url.split('/');
        var urlid = parts.pop();
        var users = parts.pop();
        var userType="";

        if( users === "trainer"){ userType="trainernttc" }else if( users === "assessor" ){ userType="assessornttc" }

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
                    url:  baseUrlAction()+'/admin/activate_deactivate_nttc',
                    data:{
                        id: id,
                        ta_status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#nttc-table').hide();
                            toastr.success(res.message);
                            setTimeout(function(){
                                reload_table2('#nttc-table',userType+'/'+urlid, trainernttcQual_colDefs, trainernttcQual_cols, table_trainernttc,2,"DESC");
                                $('.modal-header .close').trigger('click');
                            }, 400)
                        }
                        setTimeout(function(){
                            $(".alert-area-display").fadeOut('slow');
                        }, 1000)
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

    $(document).on('click', '.approve_disapprove_request_edit', function(event) {
        event.preventDefault();
        var row="";
        var id = $(this).attr('id');
        var status = $(this).attr('status');

         $.ajax({
            type:'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url:  baseUrlAction()+'/admin/approve_disapprove_request_edit_q',
            data:{
                id: id,
                status: status
            },
            success:function(res){
                console.log(res);
                if(res.status == "success") {
                    $('#user-request-table').hide();
                    toastr.success(res.message);

                    setTimeout(function(){
                        reload_table2('#user-request-table','user-request', user_request_colDefs, user_request_cols, table_user_request, 1, "ASC");
                        $('.modal-header .close').trigger('click');
                    }, 400)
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
function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}

// Coming Soon function for trainer menu items
function showComingSoon(featureName) {
    toastr.info(`${featureName} feature is coming soon! This will be available in a future update.`, 'Coming Soon', {
        timeOut: 5000,
        closeButton: true,
        progressBar: true
    });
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

//approve student document request
$("#approveStudentRequestedDocumentsButtonModal").click(function(){
    $("#approve-document-request-form").submit();
});

$("#approve-document-request-form").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#approveStudentRequestedDocumentsButtonModal').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        approveStudentRequestedDocuments();
    } else {
        form.reportValidity();

        $("#approveStudentRequestedDocumentsButtonModal").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#approve-document-request-form input").removeClass('invalid-input');
        }, 2000);

    }
});

function approveStudentRequestedDocuments(){
    var row="";
    var id = $('#requestDocsID').val();
    var date_claim = $('#date_claim').val();

    $.ajax({
        type:'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/approve_student_requested_docs',
        data:{
            id: id,
            status: 2,
            date_claim: date_claim
        },
        success:function(res){
            console.log(res);
            if(res.status == "success") {
                $('#student-requested-documents-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#student-requested-documents-table','student-requested-docs-datatables', requested_docs_colDefs, requested_docs_cols, table_student_requested_docs,1,"ASC");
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
            $("#approveStudentRequestedDocumentsButtonModal").html("Submit").fadeIn("slow");
        },
    });
}
//approve student document request

//
function disapproveStudentRequestedDocuments(id){
    var row="";
    var id = id;

    $.ajax({
        type:'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/disapprove_student_requested_docs',
        data:{
            id: id,
            status: 0
        },
        success:function(res){
            console.log(res);
            if(res.status == "success") {
                $('#student-requested-documents-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#student-requested-documents-table','student-requested-docs-datatables', requested_docs_colDefs, requested_docs_cols, table_student_requested_docs,1,"ASC");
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
//

//Advise
$("#advise").click(function(){
    $("#advisingForm").submit();
});

$("#advisingForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#advise').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        advise();
    } else {
        form.reportValidity();

        $("#advise").html("Advise").fadeIn("slow");
        setTimeout(function () {
          $("#advisingForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function advise(){
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/advising',
        data:{
            user_id: $('#listOfStudents').val(),
            diplomaID: $('#listOfDiploma').val(),
            adv_year_level: $('#year_level').val(),
            status: 1
        },
        success:function(res){
            $("#advise").html("Advise").fadeIn("slow");
            if( res.status == "success" ){
                $("#advisingForm input[type='text']").val("");

                 toastr.success(res.message);
                setTimeout(function(){
                   /*  reload_table('#diploma-table','diploma', diploma_colDefs, diploma_cols, table_diploma);
                    $('.modal-header .close').trigger('click'); */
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
            $("#advise").html("Advise").fadeIn("slow");
        }
    });
}

//Advise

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
            pqf_level: $('#pqf_level').val(),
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

//Add New Diploma Curriculum
$("#addNewDiplomaCurriculum").click(function(){
    $("#addDiplomaCurriculumForm").submit();
});

$("#addDiplomaCurriculumForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewDiplomaCurriculum').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewDiplomaCurriculum();
    } else {
        form.reportValidity();

        $("#addNewDiplomaCurriculum").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addDiplomaCurriculumForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewDiplomaCurriculum(){

    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-diploma-curriculum',
        data:{
            diplomaID: $('#diploma_id').val(),
            date_approved: $('#date_finished_').val(),
            sy_first_implemented: $('#sy_').val(),
            pqf_level: $('#pqfz_level').val(),
            status: 1
        },
        success:function(res){
            $("#addNewDiplomaCurriculum").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addDiplomaCurriculumForm input[type='text']").val("");
                $('#diploma-curriculum-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    //reload_table('#diploma-curriculum-table','diploma', diploma_colDefs, diploma_cols, table_diploma);
                    reload_table2('#diploma-curriculum-table','diploma/curriculum/'+urlid, diploma_cur_colDefs, diploma_cur_cols, table_diploma_curriculum,1,"ASC");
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
            $("#addNewDiplomaCurriculum").html("Submit").fadeIn("slow");
        }
    });
}

//Add New Diploma Curriculum

//Add New Diploma Curriculum Subject
$("#addNewDiplomaCurriculumSubject").click(function(){
    $("#addDiplomaCurriculumSubjectForm").submit();
});

$("#addDiplomaCurriculumSubjectForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewDiplomaCurriculumSubject').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewDiplomaCurriculumSubject();
    } else {
        form.reportValidity();

        $("#addNewDiplomaCurriculumSubject").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addDiplomaCurriculumSubjectForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewDiplomaCurriculumSubject(){

    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-diploma-curriculum-subject',
        data:{
            diplomaCurriculumID: $('#diplomaCurrID').val(),
            subjectID: $('#listOfSubjects').val(),
            sub_category: $('#sub_category').val(),
            semester: $('#semester').val(),
            year_level: $('#year_level').val(),
            status: 1
        },
        success:function(res){
            $("#addNewDiplomaCurriculumSubject").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addDiplomaCurriculumSubjectForm input[type='text']").val("");
                $('#diploma-curriculum-subject-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#diploma-curriculum-subject-table','diploma/curriculum/subjects/'+urlid, diploma_cur_sub_colDefs, diploma_cur_sub_cols, table_diploma_curriculum_subject,1,"ASC");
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
            $("#addNewDiplomaCurriculumSubject").html("Submit").fadeIn("slow");
        }
    });
}

//Add New Diploma Curriculum Subject


//Add New Diploma Curriculum Subject Offering
$("#addNewDiplomaCurriculumSubjectOffering").click(function(){
    $("#addDiplomaCurriculumSubjectOfferingForm").submit();
});

$("#addDiplomaCurriculumSubjectOfferingForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewDiplomaCurriculumSubjectOffering').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewDiplomaCurriculumSubjectOffering();
    } else {
        form.reportValidity();

        $("#addNewDiplomaCurriculumSubjectOffering").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addDiplomaCurriculumSubjectOfferingForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewDiplomaCurriculumSubjectOffering(){

    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-diploma-curriculum-subject-offering',
        data:{
            diplomaCurriculumID: $('#diplomaCurrID').val(),
            subjectID: $('#listOfSubjectsOf').val(),
            trainerID: $('#listOfTrainerOf').val(),
            semester: $('#semesterOf').val(),
            sy: $('#syOf').val(),
            section: $('#sectionOf').val(),
            status: 1
        },
        success:function(res){
            $("#addNewDiplomaCurriculumSubjectOffering").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addDiplomaCurriculumSubjectOfferingForm input[type='text']").val("");
                $('#diploma-curriculum-subject-offering-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#diploma-curriculum-subject-offering-table','diploma/curriculum/subjects_offering/'+urlid, diploma_cur_sub_off_colDefs, diploma_cur_sub_off_cols,table_diploma_curriculum_subject_offering,1,"ASC");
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
            $("#addNewDiplomaCurriculumSubjectOffering").html("Submit").fadeIn("slow");
        }
    });
}
//Add New Diploma Curriculum Subject Offering

//set sem sy
$("#selectSemSy").click(function(){
    $("#setSemSYForm").submit();
});

$("#setSemSYForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#selectSemSy').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        selectSemSy();
    } else {
        form.reportValidity();
        setTimeout(function () {
          $("#setSemSYForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function selectSemSy(){

    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    // Determine the correct endpoint based on user role
    var setSemSyUrl = baseUrlAction() + '/admin/set-sem-sy';
    if (userRole === 'trainer') {
        setSemSyUrl = baseUrlAction() + '/trainer/set-sem-sy';
    } else if (userRole === 'assessor') {
        setSemSyUrl = baseUrlAction() + '/assessor/set-sem-sy';
    } else if (userRole === 'student') {
        setSemSyUrl = baseUrlAction() + '/student/set-sem-sy';
    } else if (userRole === 'assessment_office') {
        setSemSyUrl = baseUrlAction() + '/assessment-office/set-sem-sy';
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: setSemSyUrl,
        data:{
            w_semester: $('#setsem').val(),
            w_sy: $('#setsy').val(),
            status: 1
        },
        success:function(res){
            if( res.status == "success" ){
                $("#setSemSYForm input[type='text']").val("");
                 toastr.success(res.message);
                setTimeout(function(){
                    window.location.href = url;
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
            $("#selectSemSy").html("Set").fadeIn("slow");
        }
    });
}

//set sem sy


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
            pqf_level: $('#epqf_level').val(),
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

//edit diploma Curriculum
$("#saveChangesDiplomaCurriculum").click(function(){
    $("#editDiplomaCurriculumForm").submit();
});
$("#editDiplomaCurriculumForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesDiplomaCurriculum').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveChangesDiplomaCurriculum();
    } else {
        form.reportValidity();

        $("#saveChangesDiplomaCurriculum").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editDiplomaCurriculumForm input").removeClass('invalid-input');
        }, 2000);

    }
});
function saveChangesDiplomaCurriculum(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-diploma-curriculum',
        data:{
            id: $('#diplomaCur_id').val(),
            date_approved: $('#edate_finished_').val(),
            sy_first_implemented: $('#esy_').val(),
            pqf_level: $('#epqfz_level').val()
        },
        success:function(res){
            $("#saveChangesDiplomaCurriculum").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                $('#diploma-curriculum-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#diploma-curriculum-table','diploma/curriculum/'+urlid, diploma_cur_colDefs, diploma_cur_cols, table_diploma_curriculum,1,"ASC");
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
            $("#saveChangesDiplomaCurriculum").html("Save").fadeIn("slow");
        }
    });
}
//edit diploma Curriculum

//edit diploma Curriculum Subject
$("#saveDiplomaCurriculumSubject").click(function(){
    $("#editDiplomaCurriculumSubjectForm").submit();
});
$("#editDiplomaCurriculumSubjectForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveDiplomaCurriculumSubject').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveDiplomaCurriculumSubject();
    } else {
        form.reportValidity();

        $("#saveDiplomaCurriculumSubject").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editDiplomaCurriculumSubjectForm input").removeClass('invalid-input');
        }, 2000);

    }
});
function saveDiplomaCurriculumSubject(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();
    var diplm_level = $('#diplm_level').val();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-diploma-curriculum-subject',
        data:{
            id: $('#currSubjectID').val(),
            subjectID: $('#elistOfSubjects').val(),
            sub_category: $('#esub_category').val(),
            semester: $('#esemester').val(),
            year_level: $('#eyear_level').val()
        },
        success:function(res){
            $("#saveDiplomaCurriculumSubject").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                $('#diploma-curriculum-subject-table').hide();
                 toastr.success(res.message);
                 setTimeout(function(){
                    reload_table2('#diploma-curriculum-subject-table','diploma/curriculum/subjects/'+urlid, diploma_cur_sub_colDefs, diploma_cur_sub_cols, table_diploma_curriculum_subject,1,"ASC");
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
            $("#saveDiplomaCurriculumSubject").html("Save").fadeIn("slow");
        }
    });
}
//edit diploma Curriculum Subject

//edit diploma Curriculum Subject Offering
$("#saveChangesSubjectOffering").click(function(){
    $("#editDiplomaCurriculumSubjectOfferingForm").submit();
});
$("#editDiplomaCurriculumSubjectOfferingForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesSubjectOffering').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveChangesSubjectOffering();
    } else {
        form.reportValidity();

        $("#saveChangesSubjectOffering").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editDiplomaCurriculumSubjectOfferingForm input").removeClass('invalid-input');
        }, 2000);

    }
});
function saveChangesSubjectOffering(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-diploma-curriculum-subject-offering',
        data:{
            id: $('#e_subjectOfferingID').val(),
            subjectID: $('#e_listOfSubjectsOf').val(),
            trainerID: $('#e_listOfTrainerOf').val(),
            semester: $('#e_semesterOf').val(),
            sy: $('#e_syOf').val(),
            section: $('#e_sectionOf').val()
        },
        success:function(res){
            $("#saveChangesSubjectOffering").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                $('#diploma-curriculum-subject-offering-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#diploma-curriculum-subject-offering-table','diploma/curriculum/subjects_offering/'+urlid, diploma_cur_sub_off_colDefs, diploma_cur_sub_off_cols,table_diploma_curriculum_subject_offering,1,"ASC");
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
            $("#saveChangesSubjectOffering").html("Save").fadeIn("slow");
        }
    });
}
//edit diploma Curriculum Subject Offering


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
    // Get the values of lec_units and lab_units
    var lecUnits = parseFloat($('#elec_units').val()) || 0;
    var labUnits = parseFloat($('#elab_units').val()) || 0;

    // Calculate the total units
    var totalUnits = lecUnits + labUnits;
    var prerequisites = $('#edit_prerequisites').val() || [];
    var customPrerequisite = $('#edit_custom_prerequisite').val() || null;

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-subject',
        data:{
            subj_id: $('#subjid').val(),
            subj_code: $('#esubj_code').val(),
            subj_description: $('#esubj_description').val(),
            lec_units: lecUnits,
            lab_units: labUnits,
            units: totalUnits,
            credit: $('#ecredit').val(),
            prerequisites: prerequisites,
            custom_prerequisite: customPrerequisite,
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
            nominal_hours: $('#equal_nominal_hours').val(),
            actual_hours: $('#equal_actual_hours').val(),
            nc_type: $('#enc_type').val(),
            qual_status: 1
        },
        success:function(res){

            $("#saveChangesQualification").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#qualification-table','admin/qualification_list', qualification_colDefs, qualification_cols, table_qualification, 0, 'ASC');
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
            fname: $('#efname').val(),
            mname: $('#emname').val(),
            lname: $('#elname').val(),
            email: $('#eemail').val(),

        },
        success:function(res){

            $("#saveChangesTrainer").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#trainer-table','admin/trainer_list', trainer_colDefs, trainer_cols, table_trainer,0,"ASC");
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

//edit trainer TMC
$("#saveChangesTrainersTMC").click(function(){
    $("#editTrainersTMCForm").submit();
});
$("#editTrainersTMCForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesTrainersTMC').prop('disabled', true).html('Processing...');

    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveChangesTrainersTMC();
    } else {
        form.reportValidity();

        $('#saveChangesTrainersTMC').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
        setTimeout(function () {
          $("#editTrainersTMCForm input").removeClass('invalid-input');
        }, 2000);

    }
});
function saveChangesTrainersTMC(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop();

    var users = parts.pop();
    var userType="",urlproceed="";

    if( users === "trainer"){
        userType="trainertmc" ;
        urlproceed = "save-changes-tmc-trainer";
    }else if( users === "assessor" ){
        userType="assessortmc" ;
        urlproceed = "save-changes-tmc-assessor";
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/'+urlproceed,
        data:{
            trainer_assessor_tmcID: $('#TMCid_').val(),
            trainer_assessor_tmcID2: id,
            certificate_no: $('#certificate_number_').val(),
            level: $('#level_').val(),
            issued_on: $('#issued_on_').val(),
            valid_until: $('#valid_until_').val()
        },
        success:function(res){

            $('#saveChangesTrainersTMC').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#tmc-table', userType+'/'+id, trainertmcQual_colDefs, trainertmcQual_cols, table_trainertmc,2,"DESC");
                    $('#editTrainerQualificationTMCModal').modal('hide');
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
            $('#editTrainerQualificationTMCModal').modal('hide');
            $('#saveChangesTrainersTMC').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
        }
    });
}
//edit trainer TMC

//edit trainer NTTC
$("#saveChangesTrainersNTTC").click(function(){
    $("#editTrainersNTTCForm").submit();
});
$("#editTrainersNTTCForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();

    $('#saveChangesTrainersNTTC').prop('disabled', true).html('Processing...');
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveChangesTrainersNTTC();
    } else {
        form.reportValidity();

        $('#saveChangesTrainersNTTC').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
        setTimeout(function () {
          $("#editTrainersNTTCForm input").removeClass('invalid-input');
        }, 2000);

    }
});
function saveChangesTrainersNTTC(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var id = parts.pop();
    var user = parts.pop();
    var user_url="",user_type="";

    if( user==="trainer" ){
        user_url = "trainernttc";
        user_type = "Trainer";
    }else if(  user==="assessor"  ){
        user_url = "assessornttc";
        user_type = "Assessor";
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-nttc-trainer',
        data:{
            id: $('#equalid_nttc').val(),
            qualificationID: $('#equalid2_nttc').val(),
            certificate_no: $('#ecertification_nttc').val(),
            level: $('#elevel_nttc').val(),
            issued_on: $('#eissued_on_nttc').val(),
            valid_until: $('#evalid_until_nttc').val(),
            owner_type: user_type
        },
        success:function(res){

            $('#saveChangesTrainersNTTC').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#nttc-table',user_url+'/'+id, trainernttcQual_colDefs, trainernttcQual_cols, table_trainernttc,2,"DESC");
                    $('.modal-header .close').trigger('click');
                    $('#editTrainerNTTCModalModal').modal('hide');
                }, 400)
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
            $('#editTrainerNTTCModalModal').modal('hide');
            $('#saveChangesTrainersNTTC').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
        }
    });
}
//edit trainer NTTC

//edit assessor
$("#saveChangesAssessor").click(function(){
    $("#editAssessorForm").submit();
});
$("#editAssessorForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesAssessor').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveChangesAssessor();
    } else {
        form.reportValidity();

        $("#saveChangesAssessor").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editAssessorForm input").removeClass('invalid-input');
        }, 2000);

    }
});
function saveChangesAssessor(){
    var row="";

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-assessor',
        data:{
            assessorid: $('#assessorid').val(),
            fname: $('#efname').val(),
            mname: $('#emname').val(),
            lname: $('#elname').val(),
            email: $('#eemail').val()
        },
        success:function(res){

            $("#saveChangesAssessor").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#assessor-table','admin/assessor_list', assessor_colDefs, assessor_cols, table_assessor,0,"ASC");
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
            $("#saveChangesAssessor").html("Save").fadeIn("slow");
        }
    });
}
//edit assessor

//edit trainer Qualification
$("#saveChangesTrainerQualification").click(function(){
    $("#editTrainerQualificationForm").submit();
});
$("#editTrainerQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();

    $('#saveChangesTrainerQualification').prop('disabled', true).html('Processing...');
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveChangesTrainerQualification();
    } else {
        form.reportValidity();

        $('#saveChangesTrainerQualification').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
        setTimeout(function () {
          $("#editTrainerQualificationForm input").removeClass('invalid-input');
          $('#editTrainerQualificationModal').modal('hide');
        }, 2000);


    }
});

function saveChangesTrainerQualification(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();

    var selectedType = $('input[name="equalification_type"]:checked').val();
    var COCDetails = "";
    if(selectedType === "coc"){
        COCDetails = $('#ecoc_details_').val();
    }else{
        COCDetails = "";
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-trainer-qualification',
        data:{
            trainerqualid: $('#equalid_').val(),
            qualificationID: $('#equalid2_').val(),
            date_started: $('#edate_started_').val(),
            date_finished: $('#edate_finished_').val(),
            date_assessment: $('#edate_assessment_').val(),
            area_conducted: $('#earea_conducted_').val(),
            learning_delivery: $('#elearning_delivery_').val(),
            category: $('#ecategory_').val(),
            sy: $('#esy_').val(),
            COCdetails: COCDetails,
            COCorComplete: $('input[name="equalification_type"]:checked').val()
        },
        success:function(res){

            $('#saveChangesTrainerQualification').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    if($('#qual_type').val()=="took" ){
                        reload_table2('#trainerqualifications-table','trainerqualification/'+tqid, trainerQual_colDefs, trainerQual_cols, tableQual_trainer,4,"DESC");
                    }else{
                        reload_table2('#trainerqualificationsschedule-table','trainerqualification/schedules/'+tqid, trainerQualSched_colDefs, trainerQualSched_cols, tableQual_trainer,3,"DESC");
                    }
                    $('.modal-header .close').trigger('click');
                    $('#editTrainerQualificationModal').modal('hide');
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
            $('#editTrainerQualificationModal').modal('hide');
            $('#saveChangesTrainerQualification').prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
        }
    });
}
//edit trainer Qualification

//edit assessor Qualification
$("#saveChangesAssessorQualification").click(function(){
    $("#editAssessorQualificationForm").submit();
});
$("#editAssessorQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveChangesAssessorQualification').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveChangesAssessorQualification();
    } else {
        form.reportValidity();

        $("#saveChangesAssessorQualification").html("Save").fadeIn("slow");
        setTimeout(function () {
          $("#editAssessorQualificationForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function saveChangesAssessorQualification(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-changes-assessor-qualification',
        data:{
            assessorqualid: $('#equalid_').val(),
            assessorid: $('#assessorID').val(),
            qualificationID: $('#equalid2_').val(),
            accreditation_number: $('#eaccreditation_num_').val(),
            date_accredited: $('#edate_started_').val(),
            date_expiry: $('#edate_finished_').val()
        },
        success:function(res){

            $("#saveChangesAssessorQualification").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#assessorqualifications-table','assessorqualification/'+tqid, assessorQual_colDefs, assessorQual_cols, table_assessorQual);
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
            $("#saveChangesAssessorQualification").html("Save").fadeIn("slow");
        }
    });
}
//edit assessor Qualification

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

        $("#addNewQualScheduleEnrollee").html('<i class="fas fa-user-plus"></i> Enroll').fadeIn("slow");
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
            $("#addNewQualScheduleEnrollee").html('<i class="fas fa-user-plus"></i> Enroll').fadeIn("slow");
            if( res.status == "success" ){
                $("#addQualScheduleEnrolleeForm input[type='text']").val("");
                $('#trainerqualificationsscheduleEnrollee-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+urlid, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, table_trainer,2,"ASC");
                    $('.modal-header .close').trigger('click');
                    $('#addQualSchedEnrolleeModal').modal('hide');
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
            $('#addQualSchedEnrolleeModal').modal('hide');
            $("#addNewQualScheduleEnrollee").html('<i class="fas fa-user-plus"></i> Enroll').fadeIn("slow");
        }
    });
}

//assign enrollee assessor
$("#assignQualScheduleEnrolleeAssessor").click(function(){
    $("#addQualScheduleEnrolleeAssessorForm").submit();
});

$("#addQualScheduleEnrolleeAssessorForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#assignQualScheduleEnrolleeAssessor').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        assignQualScheduleEnrolleeAssessor();
    } else {
        form.reportValidity();

        $("#assignQualScheduleEnrolleeAssessor").html("Assign").fadeIn("slow");
        setTimeout(function () {
          $("#addQualScheduleEnrolleeAssessorForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function assignQualScheduleEnrolleeAssessor(){

    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/assign-assessor',
        data:{
            assessor_id: $('#listOfAssessor').val(),
            qual_enrollee_id: $('#equalidAs_').val(),
            qual_enrollee_status: 1
        },
        success:function(res){
            $("#assignQualScheduleEnrolleeAssessor").html("Enroll").fadeIn("slow");
            if( res.status == "success" ){
                $("#addQualScheduleEnrolleeAssessorForm input[type='text']").val("");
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
            $("#assignQualScheduleEnrolleeAssessor").html("Assign").fadeIn("slow");
        }
    });
}

//save changes enrollee assessor
$("#saveQualScheduleEnrolleeAssessor").click(function(){
    $("#editQualScheduleEnrolleeAssessorForm").submit();
});

$("#editQualScheduleEnrolleeAssessorForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#saveQualScheduleEnrolleeAssessor').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        saveQualScheduleEnrolleeAssessor();
    } else {
        form.reportValidity();

        $("#saveQualScheduleEnrolleeAssessor").html("Assign").fadeIn("slow");
        setTimeout(function () {
          $("#editQualScheduleEnrolleeAssessorForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function saveQualScheduleEnrolleeAssessor(){

    var url = window.location.href;
    var parts = url.split('/');
    var urlid = parts.pop();

    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/save-assign-assessor',
        data:{
            assessor_id: $('#listOfAssessore').val(),
            id: $('#enrollassessor_id').val()
        },
        success:function(res){
            $("#saveQualScheduleEnrolleeAssessor").html("Save").fadeIn("slow");
            if( res.status == "success" ){
                $("#editQualScheduleEnrolleeAssessorForm input[type='text']").val("");
                $('#assessorqualificationsscheduleEnrollee-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#trainerqualificationsscheduleEnrollee-table','trainerqualification/schedules/qualification/'+id, trainerQualSchedEnrollee_colDefs, trainerQualSchedEnrollee_cols, tableQual_trainer ,1,"ASC");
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
            $("#saveQualScheduleEnrolleeAssessor").html("Save").fadeIn("slow");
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

        $("#addNewTrainer").html('<i class="fas fa-user-check"></i> Add').fadeIn("slow");
        setTimeout(function () {
          $("#addTrainerForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewTrainer(){
    var row="";
    var currentYear = new Date().getFullYear();
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-trainer-details',
        data:{
            fname: $('#fname').val(),
            mname: $('#mname').val(),
            lname: $('#lname').val(),
            email: $('#email').val(),
            password: $('#lname').val()+$('#fname').val()+currentYear,
            status: 1,
            roles_id: 5
        },
        success:function(res){
            $("#addNewTrainer").html('<i class="fas fa-user-check"></i> Add').fadeIn("slow");
            if( res.status == "success" ){
                $("#addTrainerForm input[type='text']").val("");
                $('#trainer-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#trainer-table','admin/trainer_list', trainer_colDefs, trainer_cols, table_trainer);
                    $('.modal-header .close').trigger('click');
                    $('#addTrainerModal').modal('hide');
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
            $("#addNewTrainer").html('<i class="fas fa-user-check"></i> Add').fadeIn("slow");
            $('#addTrainerModal').modal('hide');
        }
    });
}
//Add New Trainer

//Add New Assessor
$("#addNewAssessor").click(function(){
    $("#addAssessorForm").submit();
});

$("#addAssessorForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewAssessor').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewAssessor();
    } else {
        form.reportValidity();

        $("#addNewAssessor").html('<i class="fas fa-user-check"></i> Add').fadeIn("slow");
        setTimeout(function () {
          $("#addAssessorForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewAssessor(){
    var row="";
    var currentYear = new Date().getFullYear();
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-assessor-details',
        data:{
            fname: $('#fname').val(),
            mname: $('#mname').val(),
            lname: $('#lname').val(),
            email: $('#email').val(),
            password: $('#lname').val()+$('#fname').val()+currentYear,
            status: 1,
            roles_id: 6
        },
        success:function(res){
            $("#addNewAssessor").html('<i class="fas fa-user-check"></i> Add').fadeIn("slow");
            if( res.status == "success" ){
                $("#addAssessorForm input[type='text']").val("");
                $('#assessor-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#assessor-table','admin/assessor_list', assessor_colDefs, assessor_cols, table_assessor, 0, 'ASC');
                    $('.modal-header .close').trigger('click');
                    $('#addAssessorModal').modal('hide');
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
            $("#addNewAssessor").html('<i class="fas fa-user-check"></i> Add').fadeIn("slow");
            $('#addAssessorModal').modal('hide');
        }
    });
}
//Add New Assessor

//Add New User
$("#addNewUser").click(function(){
    $("#addUserForm").submit();
});

$("#addUserForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewUser').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewUser();
    } else {
        form.reportValidity();

        $("#addNewUser").html("Add").fadeIn("slow");
        setTimeout(function () {
          $("#addUserForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewUser(){
    var row="";
    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-user-details',
        data:{
            fname: $('#user_fname').val(),
            mname: $('#user_mname').val(),
            lname: $('#user_lname').val(),
            email: $('#user_email').val(),
            roles_id: $('#user_role').val(),
            status: 1
        },
        success:function(res){
            $("#addNewUser").html("Add").fadeIn("slow");
            if( res.status == "success" ){
                $("#addUserForm input[type='text']").val("");
                $("#addUserForm input[type='email']").val("");
                $("#addUserForm select").val("");
                $('#users-table').hide();
                 toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#users-table','admin/users_list', users_colDefs, users_cols, table_users);
                    $('.modal-header .close').trigger('click');
                    $('#addUserModal').modal('hide');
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
            $("#addNewUser").html("Add").fadeIn("slow");
            $('#addUserModal').modal('hide');
        }
    });
}
//Add New User

//show edit diploma curriculum modal
$('#diploma-curriculum-table').on('click', '.editDiplomaCurriculumModal', function() {
    syDropDown("esy_");
    $('#ename').val($(this)[0].getAttribute('data-diploma-name'));
    $('#edate_finished_').val($(this)[0].getAttribute('data-approved'));
    $('#esy_').val($(this)[0].getAttribute('data-implemented'));
    $('#epqfz_level').val($(this)[0].getAttribute('data-pqf-level'));
    $('#diplomaCur_id').val($(this)[0].getAttribute('data-id'));

    setTimeout(function(){
        $('#editDiplomaCurriculumModal').modal('show');
    }, 200)
});
//show edit diploma curriculum modal

//show edit diploma curriculum subject modal
$('#diploma-curriculum-subject-table').on('click', '.editDiplomaCurriculumSubjectModal', function() {
    $('#currSubjectID').val($(this)[0].getAttribute('data-id'));
    $('#esemester').val($(this)[0].getAttribute('data-semester'));
    $('#esub_category').val($(this)[0].getAttribute('data-subjec-category'));
    $('#eyear_level').val($(this)[0].getAttribute('data-year-level'));
    $('#diplm_level').val($('#diplomaLevel').val());
    var currentSubject = $(this)[0].getAttribute('data-subjec-id');
    $('.selectpicker2').html("");
     var selectElement = $('.selectpicker2');
     $.ajax({
        type:'get',
        url: baseUrlAction()+'/list-subjects',
        data:{},
        success:function(data){
            if(jQuery.isEmptyObject(data)){
                selectElement.append( $('<option>',{ value: '', text: 'No suggestion available' }));
            }else{
                $.each(data, function(key,value){
                    var name = value.subj_code+"  -  "+value.subj_description;

                    selectElement.append($('<option>', { value: value.id, text: name }));

                });
                //$('#elistOfSubjects option:contains("' + currentSubjectText + '")').prop('selected', true);
                $('#elistOfSubjects').val(currentSubject);
            }
            selectElement.selectpicker('refresh');
        }, error:function(err){
            console.log(err);
        }
    });

    //$('#elistOfSubjects').val();

    setTimeout(function(){
        $('#editDiplomaCurriculumSubjectModal').modal('show');
    }, 200)
});
//show edit diploma curriculum subject modal

//show edit diploma curriculum subject offering modal
$('#diploma-curriculum-subject-offering-table').on('click', '.editDiplomaCurriculumSubjectOfferingModal', function() {
    $('#e_subjectOfferingID').val($(this)[0].getAttribute('data-id'));
    $('#e_semesterOf').val($(this)[0].getAttribute('data-semester'));
    $('#e_sectionOf').val($(this)[0].getAttribute('data-section'));
    syDropDown("e_syOf");
    $('#e_syOf').val($(this)[0].getAttribute('data-sy'));

    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();

    var currentSubject = $(this)[0].getAttribute('data-subjec-id');
    $('.selectpicker').html("");
     var selectElement = $('.selectpicker');
     $.ajax({
        type:'get',
        url: baseUrlAction()+'/list-subjects-in-curriculum/'+tqid,
        data:{},
        success:function(data){
            if(jQuery.isEmptyObject(data)){
                selectElement.append( $('<option>',{ value: '', text: 'No suggestion available' }));
            }else{
                $.each(data, function(key,value){
                    var name = value.subj_code+"  -  "+value.subj_description;
                    selectElement.append($('<option>', { value: value.id, text: name }));
                });
                $('#e_listOfSubjectsOf').val(currentSubject);
            }
            selectElement.selectpicker('refresh');
        }, error:function(err){
            console.log(err);
        }
    });

    var currentTrainer = $(this)[0].getAttribute('data-trainer-id');
    $('.selectpickerT').html("");
    var selectElementT = $('.selectpickerT');
    $.ajax({
       type:'get',
       url: baseUrlAction()+'/list-trainer',
       data:{},
       success:function(data){
           if(jQuery.isEmptyObject(data)){
                selectElementT.append( $('<option>',{ value: '', text: 'No suggestion available' }));
           }else{
               $.each(data, function(key,value){
                   var name = value.lname+", "+value.fname;
                   if(value.mname != null) {
                       name+=" "+value.mname
                   }
                   selectElementT.append($('<option>', { value: value.id, text: name }));
               });
               $('#e_listOfTrainerOf').val(currentTrainer);
           }
           selectElementT.selectpicker('refresh');
       }, error:function(err){
           console.log(err);
       }
   });

    setTimeout(function(){
        $('#editDiplomaCurriculumSubjectOfferingModal').modal('show');
    }, 200)
});
//show edit diploma curriculum subject offering modal

//show edit diploma modal
$('#diploma-table').on('click', '.editDiplomaModal', function() {
    $('#ename').val($(this)[0].getAttribute('data-name'));
    $('#edescription').val($(this)[0].getAttribute('data-description'));
    $('#epqf_level').val($(this)[0].getAttribute('data-pqf-level'));
    $('#dipid').val($(this)[0].getAttribute('data-id'));

    setTimeout(function(){
        $('#editDiplomaModal').modal('show');
    }, 200)
});
//show edit diploma modal

//show edit subject modal
$('#subject-table').on('click', '.editSubjectModal', function() {
    var subjectId = $(this)[0].getAttribute('data-id');
    $('#subjid').val(subjectId);
    $('#esubj_code').val('');
    $('#esubj_description').val('');
    $('#elec_units').val(0);
    $('#elab_units').val(0);
    $('#ecredit').val(0);
    $('#edit_custom_prerequisite').val('');
    destroyPrerequisiteSelect2('#edit_prerequisites');
    $('#edit_prerequisites').empty();

    $.ajax({
        type: 'get',
        url: baseUrlAction() + '/admin/get-subject-details/' + subjectId,
        success: function(res) {
            $('#esubj_code').val(res.subj_code || '');
            $('#esubj_description').val(res.subj_description || '');
            $('#elec_units').val(res.lec_units || 0);
            $('#elab_units').val(res.lab_units || 0);
            $('#ecredit').val(res.credit || 0);
            $('#edit_custom_prerequisite').val(res.custom_prerequisite || '');

            loadPrerequisiteSubjects('#edit_prerequisites', res.prerequisite_ids || [], subjectId);

            setTimeout(function(){
                $('#editSubjectModal').modal('show');
            }, 200);
        },
        error: function(err) {
            console.log('Unable to load subject details', err);
            toastr.error('Unable to load subject details for editing.');
        }
    });
});
//show edit subject modal


//show approve student document request modal
$('#student-requested-documents-table').on('click', '.approveStudDocumentRequest', function() {
    var action = $(this)[0].getAttribute('data-action');
    var reqID = $(this)[0].getAttribute('data-id');
    if(action=="Approve"){
        $('#requestDocsID').val( reqID );
        setTimeout(function(){
            $('#approveDisapproveDocsRequestModal').modal('show');
        }, 200)
    }else{
        disapproveStudentRequestedDocuments(reqID);
    }
});
//show approve student document request modal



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

//show add qualification enrollee assessor modal
$('#trainerqualificationsscheduleEnrollee-table').on('click', '.addQualificationEnrolleeAssessorModal', function() {
    $('#equalidAs_').val($(this)[0].getAttribute('data-id'));

    var newOptions = [];
    $('.selectpicker').html("");
    var selectElement = $('.selectpicker');
    $.ajax({
       type:'get',
       url: baseUrlAction()+'/list-assessor',
       data:{},
       success:function(data){

           if(jQuery.isEmptyObject(data)){
               selectElement.append( $('<option>',{ value: '', text: 'No suggestions available' }));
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
        $('#addQualSchedEnrolleeAssessorModal').modal('show');
    }, 200)
});
//show add qualification enrollee assessor modal

//show edit qualification enrollee assessor modal
$('#trainerqualificationsscheduleEnrollee-table').on('click', '.editQualificationEnrolleeAssessorModal', function() {
    $('#equalidAsE_').val($(this)[0].getAttribute('data-id'));
    var name = $(this)[0].getAttribute('data-assessor-name');
    var assessor_id = $(this)[0].getAttribute('data-assessor-id');
    $('#enrollassessor_id').val($(this)[0].getAttribute('data-enroll-assessor-id'));

    $('.selectpicker').html("");
    var selectElement = $('.selectpicker');
    selectElement.append($('<option>', { value: assessor_id, text: name }));
    $.ajax({
       type:'get',
       url: baseUrlAction()+'/list-assessor',
       data:{},
       success:function(data){
        console.log(data);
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
        $('#editQualSchedEnrolleeAssessorModal').modal('show');
    }, 200)
});
//show edit qualification enrollee assessor modal


$('#qualification-table').on('click', '.editQualificationModal', function() {
    $('#equal_description').val($(this)[0].getAttribute('data-description'));
    $('#equal_code').val($(this)[0].getAttribute('data-code'));
    $('#enc_type').val($(this)[0].getAttribute('data-nc'));
    $('#qualid').val($(this)[0].getAttribute('data-id'));
    $('#equal_nominal_hours').val($(this)[0].getAttribute('data-nominal_hours'));
    $('#equal_actual_hours').val($(this)[0].getAttribute('data-actual_hours'));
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

//comply INC Modal
$('#studentEnrolledSubjects-table').on('click', '.complyButton', function() {
    var enrolledSubId = $(this)[0].getAttribute('data-id');
    console.log('Opening comply modal with ID:', enrolledSubId);
    $('#advEnrolledSubID').val(enrolledSubId);
    console.log('Hidden input value set to:', $('#advEnrolledSubID').val());

    setTimeout(function(){
        $('#complyINCModal').modal('show');
    }, 200)
});
//comply INC Modal

//show edit assessor modal
$('#assessor-table').on('click', '.editAssessorModal', function() {
    $('#assessorid').val($(this)[0].getAttribute('data-id'));
    $('#efname').val($(this)[0].getAttribute('data-fname'));
    $('#emname').val($(this)[0].getAttribute('data-mname'));
    $('#elname').val($(this)[0].getAttribute('data-lname'));
    $('#eemail').val($(this)[0].getAttribute('data-email'));

    setTimeout(function(){
        $('#editAssessorModal').modal('show');
    }, 200)
});
//show edit assessor modal

//show edit trainer TMC modal
$('#tmc-table').on('click', '.editTMCQualificationModal', function() {
    $('#certificate_number_').val($(this)[0].getAttribute('data-certificate'));
    $('#level_').val($(this)[0].getAttribute('data-level'));
    $('#issued_on_').val($(this)[0].getAttribute('data-issued'));
    $('#valid_until_').val($(this)[0].getAttribute('data-valid'));
    $('#TMCid_').val($(this)[0].getAttribute('data-id'));

    setTimeout(function(){
        $('#editTrainerQualificationTMCModal').modal('show');
    }, 200)
});
//show edit trainer TMC modal

function syDropDown(id){
    $('#'+id).html("");
    //dynamic SY dropdown

    // Get the select element
    var selectElement = document.getElementById(id);

    // Get the current year
    var currentYear = new Date().getFullYear();

    // Generate options for school years two years backward
    for (var i = currentYear - 8; i <= currentYear+1; i++) {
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
}


//show edit trainer qualification modal
var earrayListQualificationDesc = [];
var earrayListQualificationType = [];
var earrayListQualificationID = [];

$(document).on('click', '.editTrainerQualificationModal', function(event) {

    $('#equal_code_').html("");

    syDropDown("esy_");

    //get sem and sy of user logged
    var semSyUrl = baseUrlAction() + '/get-sem-sy-userlogged';
    if (userRole === 'trainer') {
        semSyUrl = baseUrlAction() + '/trainer/get-sem-sy-userlogged';
    } else if (userRole === 'assessor') {
        semSyUrl = baseUrlAction() + '/assessor/get-sem-sy-userlogged';
    } else if (userRole === 'student') {
        semSyUrl = baseUrlAction() + '/student/get-sem-sy-userlogged';
    } else if (userRole === 'assessment_office') {
        semSyUrl = baseUrlAction() + '/assessment-office/get-sem-sy-userlogged';
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: semSyUrl,
        data:{ },
        success:function(data){
            if (data.length > 0) {
                // If there are results
                $.each(data, function (key, value) {
                    $("#esy_").val(value.w_sy);
                });
            } else {
                $("#esy_").val("2023-2024");
            }

        }, error:function(err){
            console.log(err);
        }
    });
    //get sem and sy of user logged

    var qualcode = $(this)[0].getAttribute('data-code');
    var qualdesc = $(this)[0].getAttribute('data-description');
    var nctype = $(this)[0].getAttribute('data-nctype');
    var trianerqualID = $(this)[0].getAttribute('data-id');
    var qualID = $(this)[0].getAttribute('data-id2');
    var qualType = $(this)[0].getAttribute('data-qualType');
    var sy = $(this)[0].getAttribute('data-sy');
    var category = $(this)[0].getAttribute('data-category');
    var COCorComplete = $(this)[0].getAttribute('data-COCorComplete');
    var COCdetails = $(this)[0].getAttribute('data-COCdetails');
    if(COCorComplete=="coc"){
        $('#ecocTextAreaDiv').show();
    }else{
        $('#ecocTextAreaDiv').hide();
        $('#ecoc_details_').html("");
    }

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
            $('#ecategory_').val(category);
            $('input[name="equalification_type"][value="'+COCorComplete+'"]').prop('checked', true);
            $('#ecoc_details_').val(COCdetails);



        }, error:function(err){
            console.log(err);
        }
    });

    $('#qual_type').val(qualType);
    $('#equalid_').val($(this)[0].getAttribute('data-id'));
    $('#edate_started_').val($(this)[0].getAttribute('data-started'));
    $('#edate_finished_').val($(this)[0].getAttribute('data-finished'));
    $('#edate_assessment_').val($(this)[0].getAttribute('data-assessment'));
    $('#earea_conducted_').val($(this)[0].getAttribute('data-area'));
    $('#elearning_delivery_').val($(this)[0].getAttribute('data-delivery'));
    $('#ecategory_').val($(this)[0].getAttribute('data-category'));

    setTimeout(function(){
        $('#editTrainerQualificationModal').modal('show');
    }, 200)
});
//show edit trainer qualification modal

//show edit trainer nttc modal
var earrayListQualificationDesc_nttc = [];
var earrayListQualificationType_nttc = [];
var earrayListQualificationID_nttc = [];

$(document).on('click', '.editTrainerNTTCModal', function(event) {

    $('#equal_code_nttc').html("");
    var qualcode = $(this)[0].getAttribute('data-code');
    var qualdesc = $(this)[0].getAttribute('data-description');
    var nctype = $(this)[0].getAttribute('data-nc_type');
    var certification = $(this)[0].getAttribute('data-certificate');
    var trianerqualID = $(this)[0].getAttribute('data-id');
    var qualID = $(this)[0].getAttribute('data-id2');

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
                    earrayListQualificationDesc_nttc.push(value.qual_description);
                    earrayListQualificationType_nttc.push(value.nc_type);
                    earrayListQualificationID_nttc.push(value.id);
                    count++;
                });
            }
            $('#equal_code_nttc').append(row);
            $('#equal_description_nttc').val(qualdesc);
            $('#enc_type_nttc').val(nctype);
            $('#equalid_nttc').val(trianerqualID);
            $('#equalid2_nttc').val(qualID);

        }, error:function(err){
            console.log(err);
        }
    });

    $('#evalid_until_nttc').val($(this)[0].getAttribute('data-valid'));
    $('#eissued_on_nttc').val($(this)[0].getAttribute('data-issued'));
    $('#ecertification_nttc').val(certification);
    $('#elevel_nttc').val($(this)[0].getAttribute('data-level'));



    setTimeout(function(){
        $('#editTrainerNTTCModalModal').modal('show');
    }, 200)
});
//show edit trainer nttc modal

//show edit assessor qualification modal
var earrayListQualificationDesc = [];
var earrayListQualificationType = [];
var earrayListQualificationID = [];

$(document).on('click', '.editAssessorQualificationModal', function(event) {
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();

    $('#equal_code_').html("");
    //dynamic SY dropdown

    var accred_num = $(this)[0].getAttribute('data-accred_num');
    var qualcode = $(this)[0].getAttribute('data-code');
    var qualdesc = $(this)[0].getAttribute('data-description');
    var nctype = $(this)[0].getAttribute('data-nctype');
    var assessorqualID = $(this)[0].getAttribute('data-id');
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
            $('#equalid_').val(assessorqualID);
            $('#equalid2_').val(qualID);
            $('#assessorID').val(tqid);


        }, error:function(err){
            console.log(err);
        }
    });

    $('#qual_type').val(qualType);
    $('#equalid_').val($(this)[0].getAttribute('data-id'));
    $('#eaccreditation_num_').val(accred_num);
    $('#edate_started_').val($(this)[0].getAttribute('data-started'));
    $('#edate_finished_').val($(this)[0].getAttribute('data-finished'));


    setTimeout(function(){
        $('#editAssessorQualificationModal').modal('show');
    }, 200)
});
//show edit assessor qualification modal

$('#equal_code_nttc').on('change',  function() {

    $('#equal_description_nttc').val(earrayListQualificationDesc_nttc[$(this).val()]);
    $('#enc_type_nttc').val(earrayListQualificationType_nttc[$(this).val()]);
    $('#equalid2_nttc').val(earrayListQualificationID_nttc[$(this).val()]);
});

$('#qual_code_nttc').on('change',  function() {
    $('#qual_description_nttc').val(arrayListQualificationDescnttc[$(this).val()]);
    $('#nc_type_nttc').val(arrayListQualificationTypenttc[$(this).val()]);
    $('#qualid2_nttc').val(arrayListQualificationIDnttc[$(this).val()]);
});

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

    //dynamic SY dropdown
    syDropDown("sy_");

    setTimeout(function(){
        $('#addTrainerQualificationModal').modal('show');
    }, 200)
});
////add new trainer qualification

////add new nttc
var arrayListQualificationDescnttc = [];
var arrayListQualificationTypenttc = [];
var arrayListQualificationIDnttc = [];

$('#addNewtrainerNTTC_').on('click',  function() {

    $('#qual_code_nttc').html("");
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
                    arrayListQualificationDescnttc.push(value.qual_description);
                    arrayListQualificationTypenttc.push(value.nc_type);
                    arrayListQualificationIDnttc.push(value.id);
                    count++;
                });
            }
            $('#qual_code_nttc').append(row);
            $('#qual_description_nttc').val(arrayListQualificationDescnttc[0]);
            $('#nc_type_nttc').val(arrayListQualificationTypenttc[0]);
            $('#qualid2_nttc').val(arrayListQualificationIDnttc[0]);
        }, error:function(err){
            console.log(err);
        }
    });

    setTimeout(function(){
        $('#addTrainerNTTCModal').modal('show');
    }, 200)
});
////add new nttc

//add new trainer TMC qualification
var arrayListQualificationDesc = [];
var arrayListQualificationType = [];
var arrayListQualificationID = [];

$('#addNewtrainerTMCQualification_').on('click',  function() {

    setTimeout(function(){
        $('#addTrainerQualificationTMCModal').modal('show');
    }, 200)
});
////add new trainer TMC qualification

//add new assessor qualification
var arrayListQualificationDesc = [];
var arrayListQualificationType = [];
var arrayListQualificationID = [];

$('#addNewAssessorQualification_').on('click',  function() {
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
        $('#addAssessorQualificationModal').modal('show');
    }, 200)
});
////add new assessor qualification

$('#qual_code_').on('change',  function() {
    $('#qual_description_').val(arrayListQualificationDesc[$(this).val()]);
    $('#nc_type_').val(arrayListQualificationType[$(this).val()]);
    $('#qualid_').val(arrayListQualificationID[$(this).val()]);
});

function dropdown_students(){
    var newOptions = [];
    $('.selectpicker').html("");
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
}

function dropdown_diploma(){
    var newOptions = [];
    $('.selectpickerD').html("");
    var selectElement = $('.selectpickerD');
    $.ajax({
       type:'get',
       url: baseUrlAction()+'/list-diploma',
       data:{},
       success:function(data){
           if(jQuery.isEmptyObject(data)){
               selectElement.append( $('<option>',{ value: '', text: 'No suggestion available' }));
           }else{
               $.each(data, function(key,value){
                   selectElement.append($('<option>', { value: value.id, text: value.name }));
               });
           }
           selectElement.selectpicker('refresh');
       }, error:function(err){
           console.log(err);
       }
   });
}

//add new enrollee
$('#addNewrQualScheduleEnrollee_').on('click',  function() {
    dropdown_students();
    setTimeout(function(){
        $('#addQualSchedEnrolleeModal').modal('show');
        // Ensure selectpicker has proper color styling after modal is shown
        setTimeout(function(){
            $('#listOfStudents').selectpicker('refresh');
            // Apply color to the selectpicker button
            $('#listOfStudents').next('.bootstrap-select').find('.dropdown-toggle').css('background-color', '#f3f6f9');
        }, 300);
    }, 200)
});

// Apply color styling when modal is shown
$('#addQualSchedEnrolleeModal').on('shown.bs.modal', function() {
    setTimeout(function(){
        $('#listOfStudents').selectpicker('refresh');
        // Apply color to the selectpicker button
        $('#listOfStudents').next('.bootstrap-select').find('.dropdown-toggle').css('background-color', '#f3f6f9');
    }, 100);
});
//add new enrollee


$('#addDiplomaCurriculum').on('click',  function() {

    var diploma_name = $(this)[0].getAttribute('diploma-name');
    var diploma_id = $(this)[0].getAttribute('diploma-id');
    $('#name').val(diploma_name);
    $('#diploma_id').val(diploma_id);

    //alert(diploma_name);
    syDropDown("sy_");

    setTimeout(function(){
        $('#addDiplomaCurriculumModal').modal('show');
    }, 200)
});

$('#addCurriculumSubject').on('click',  function() {
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();
    var newOptions = [];
     $('.selectpicker').html("");
     var selectElement = $('.selectpicker');
     $.ajax({
        type:'get',
        url: baseUrlAction()+'/list-subjects',
        data:{},
        success:function(data){
            if(jQuery.isEmptyObject(data)){
                selectElement.append( $('<option>',{ value: '', text: 'No suggestion available' }));
            }else{
                $.each(data, function(key,value){
                    var name = value.subj_code+"  -  "+value.subj_description;
                    selectElement.append($('<option>', { value: value.id, text: name }));
                });
            }
            selectElement.selectpicker('refresh');
        }, error:function(err){
            console.log(err);
        }
    });

    $('#diplomaCurrID').val(tqid);

    setTimeout(function(){
        $('#addDiplomaCurriculumSubjectModal').modal('show');
    }, 200)
});

$('#addCurriculumSubjectOffering').on('click',  function() {
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();
    var newOptions = [];

     $('.selectpicker').html("");
     var selectElement = $('.selectpicker');
     $.ajax({
        type:'get',
        url: baseUrlAction()+'/list-subjects-in-curriculum/'+tqid,
        data:{},
        success:function(data){
            if(jQuery.isEmptyObject(data)){
                selectElement.append( $('<option>',{ value: '', text: 'No suggestion available' }));
            }else{
                $.each(data, function(key,value){
                    var name = value.subj_code+"  -  "+value.subj_description;
                    selectElement.append($('<option>', { value: value.id, text: name }));
                });
            }
            selectElement.selectpicker('refresh');
        }, error:function(err){
            console.log(err);
        }
    });


    $('.selectpickerT').html("");
    var selectElementT = $('.selectpickerT');
    $.ajax({
       type:'get',
       url: baseUrlAction()+'/list-trainer',
       data:{},
       success:function(data){
           if(jQuery.isEmptyObject(data)){
                selectElementT.append( $('<option>',{ value: '', text: 'No suggestion available' }));
           }else{
               $.each(data, function(key,value){
                   var name = value.lname+", "+value.fname;
                   if(value.mname != null) {
                       name+=" "+value.mname
                   }
                   selectElementT.append($('<option>', { value: value.id, text: name }));
               });
           }
           selectElementT.selectpicker('refresh');
       }, error:function(err){
           console.log(err);
       }
   });

   //get sem and sy of user logged
   var semSyUrl = baseUrlAction() + '/get-sem-sy-userlogged';
   if (userRole === 'trainer') {
       semSyUrl = baseUrlAction() + '/trainer/get-sem-sy-userlogged';
   } else if (userRole === 'assessor') {
       semSyUrl = baseUrlAction() + '/assessor/get-sem-sy-userlogged';
   } else if (userRole === 'student') {
       semSyUrl = baseUrlAction() + '/student/get-sem-sy-userlogged';
   } else if (userRole === 'assessment_office') {
       semSyUrl = baseUrlAction() + '/assessment-office/get-sem-sy-userlogged';
   }

   $.ajax({
    type:'post',
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    url: semSyUrl,
    data:{ },
    success:function(data){
        if (data.length > 0) {
            // If there are results
            $.each(data, function (key, value) {
                $("#semesterOf").val(value.w_semester);
                $("#syOf").val(value.w_sy);
            });
        } else {
            $("#semesterOf").val("1st");
            $("#syOf").val("2023-2024");
        }

    }, error:function(err){
        console.log(err);
    }
});
//get sem and sy of user logged

    $('#diplomaCurrID').val(tqid);
    syDropDown("syOf");

    setTimeout(function(){
        $('#addDiplomaCurriculumSubjectOfferingModal').modal('show');
    }, 200)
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

    //dynamic SY dropdown
    syDropDown("sy_");

    //get sem and sy of user logged
    var semSyUrl = baseUrlAction() + '/get-sem-sy-userlogged';
    if (userRole === 'trainer') {
        semSyUrl = baseUrlAction() + '/trainer/get-sem-sy-userlogged';
    } else if (userRole === 'assessor') {
        semSyUrl = baseUrlAction() + '/assessor/get-sem-sy-userlogged';
    } else if (userRole === 'student') {
        semSyUrl = baseUrlAction() + '/student/get-sem-sy-userlogged';
    } else if (userRole === 'assessment_office') {
        semSyUrl = baseUrlAction() + '/assessment-office/get-sem-sy-userlogged';
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: semSyUrl,
        data:{ },
        success:function(data){
            if (data.length > 0) {
                // If there are results
                $.each(data, function (key, value) {
                    $("#sy_").val(value.w_sy);
                });
            } else {
                $("#sy_").val("2023-2024");
            }

        }, error:function(err){
            console.log(err);
        }
    });
    //get sem and sy of user logged

    setTimeout(function(){
        $('#addTrainerQualSchedModal').modal('show');
    }, 200)
});
//add new trainer qualification


//datatable for student enrolled subjects===================================================
var studentStudentEnrolledSubjects_colDefs = [
    { width: '50px', targets: [0] },
    { width: '80px', targets: [1] },
    { width: '20px', targets: [2] },
    { width: '30px', targets: [3] },
    { width: '30px', targets: [4] },
    { width: '20px', targets: [5] }
];
var studentStudentEnrolledSubjects_cols = [
    { data: 'subj_code', name: 'subj_code', title: 'Code' },
    { data: 'subj_description', name: 'subj_description', title: 'Description' },
    { data: 'units', name: 'units', title: 'Units' },
    { data: 'section', name: 'section', title: 'Section' },
    {
        data: null,
        title: 'Trainer',
        render: function(data, type, row) {
            return data.fname + ' ' + (data.mname ? data.mname + ' ' : '') + data.lname;
        }
    },
    {
        data: null,
        title: 'ACTIONS',
        sortable:false,
        render: function(data, type, row) {
            var status = "Activate";
            if(data.status ==1){
                status = "Deactivate"
            }

            return `
            <button type="button" class="btn btn-light-primary font-weight-bold font-size-6 px-4 py-1 mr-1 dropdown-toggle"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Actions
            </button>
            <div id="table-action">
                <div data-toggle="tooltip" title="" >
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                <!--begin::Navigation-->
                <ul class="navi flex-column navi-hover py-2">
                    <li
                        class="navi-header font-weight-bolder text-uppercase font-size-sm text-primary pb-2">
                        Choose an option:
                    </li>
                    <li class="navi-item">
                        <a class="removeEnrolledSubject" status="${data.aes_status}" href="javascript:void(0)" data-id="${data.aesID}" data-advising="${data.advisingID}" class="navi-link">
                            <span class="navi-icon"><i class="la la-trash-o"></i></span>
                            <span class="navi-text">Remove</span>
                        </a>
                    </li>

                </ul>
                <!--end::Navigation-->
            </div>
            `;

        }
    }
    // Add more columns as needed
];
var tableStudentEnrolledSubjects_advising="";
//datatable for student enrolled subjects===================================================

$('#selectStudentforRegistrationButton').on('click',  function() {
    var studID = $('#listOfStudentsReg').val();
    $('#student-enrolled-curriculum-subject-offering-table').html("");

    $.ajax({
        type:'get',
        url: baseUrlAction()+'/retrieve-student-name-and-diploma/'+studID,
        data:{
            id: studID
        },
        success:function(data){

            // Destroy the existing DataTable instance
            if ($.fn.DataTable.isDataTable('#student-enrolled-curriculum-subject-offering-table')) {
                $('#student-enrolled-curriculum-subject-offering-table').DataTable().destroy();
            }

            var name = "";

            if(data.mname != null) {
                name = data.fname+" "+data.mname+" "+data.lname;
            }else{
                name = data.fname+" "+data.lname;
            }

            $('#studentReg').html("ID:"+data.user_id+"-"+name);
            $('#studentReg').data('id', data.user_id);
            $('#studentRegYear').html(data.adv_year_level+" - "+data.name);
            $('#advisingID').val(data.advisingID);
            $('#advisingDiplomaID').val(data.diplomaID);
            $('#student-enrolled-curriculum-subject-offering-table').fadeIn();

            // Show Enroll to Block button
            $('#enrollToBlockButton').show();

            //datatable for student enrolled subjects===================================================
            tableStudentEnrolledSubjects_advising = $('#student-enrolled-curriculum-subject-offering-table').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: baseUrlAction()+'/studentenrolledsubjets/registration/'+data.advisingID,
                columnDefs: studentStudentEnrolledSubjects_colDefs,
                order: [[3, 'desc']],
                columns: studentStudentEnrolledSubjects_cols,
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    // Calculate total units
                    var totalUnits = api
                        .column(2) // column index of 'units'
                        .data()
                        .reduce(function(a, b) {
                            return parseFloat(a) + parseFloat(b);
                        }, 0);

                    // Append the total units row to the table footer
                    $('#totalUnits').html("Total Units: "+totalUnits);

                    // Show/hide Remove from Block button based on whether student has enrollments
                    if(data.length > 0) {
                        $('#removeToBlockButton').show();
                    } else {
                        $('#removeToBlockButton').hide();
                    }
                }
            });
            //datatable for student enrolled subjects===================================================

        }, error:function(err){
            console.log(err);
        }
    });

    $('.modal-header .close').trigger('click');
});

$(document).on('click', '.removeEnrolledSubject', function() {
    //alert($(this)[0].getAttribute('data-id'));
    //alert($(this)[0].getAttribute('data-advising'));

    event.preventDefault();
        var adv_id = $(this)[0].getAttribute('data-advising');
        var row="";
        var id = $(this)[0].getAttribute('data-id');
        var status = $(this).attr('status');
        var updatedStatus = (status==1)? 0 : 1 ;

        Swal.fire({
            title: "Are you sure want to remove this subject?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, remove this subject !"
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type:'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:  baseUrlAction()+'/admin/remove_Enrolled_Subject',
                    data:{
                        id: id,
                        status: updatedStatus
                    },
                    success:function(res){
                        console.log(res);
                        if(res.status == "success") {
                            $('#student-enrolled-curriculum-subject-offering-table').hide();
                            toastr.success(res.message);

                             // Destroy the existing DataTable instance
                            if ($.fn.DataTable.isDataTable('#student-enrolled-curriculum-subject-offering-table')) {
                                $('#student-enrolled-curriculum-subject-offering-table').DataTable().destroy();

                                setTimeout(function(){
                                    //datatable for student enrolled subjects===================================================
                                   var tableStudentEnrolledSubjects_advising = $('#student-enrolled-curriculum-subject-offering-table').DataTable({
                                       responsive: true,
                                       processing: true,
                                       serverSide: true,
                                       ajax: baseUrlAction()+'/studentenrolledsubjets/registration/'+adv_id,
                                       columnDefs: studentStudentEnrolledSubjects_colDefs,
                                       order: [[3, 'desc']],
                                       columns: studentStudentEnrolledSubjects_cols,
                                       footerCallback: function(row, data, start, end, display) {
                                           var api = this.api();

                                           // Calculate total units
                                           var totalUnits = api
                                               .column(2) // column index of 'units'
                                               .data()
                                               .reduce(function(a, b) {
                                                   return parseFloat(a) + parseFloat(b);
                                               }, 0);

                                           // Append the total units row to the table footer
                                           $('#totalUnits').html("Total Units: "+totalUnits);
                                       }
                                   });
                                   $('#student-enrolled-curriculum-subject-offering-table').fadeIn();
                                   //datatable for student enrolled subjects===================================================
                                   $('.modal-header .close').trigger('click');
                               }, 100)
                            }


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


//select student registration
$('#selectStudentRegistration').on('click',  function() {

    $('.selectpickerReg').html("");
    var selectElement = $('.selectpickerReg');
    $.ajax({
       type:'get',
       url: baseUrlAction()+'/list-students-advised',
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
                   selectElement.append($('<option>', { value: value.user_id, text: name }));
               });
           }
           selectElement.selectpicker('refresh');
       }, error:function(err){
           console.log(err);
       }
   });

    setTimeout(function(){
        $('#selectStudentRegistrationModal').modal('show');
    }, 100)
});
//select student registration

//select subject offering to enroll
$('#enrollNewSubjectOffering').on('click',  function() {
    var test = $('#studentReg').data('id');
    if(test!=""){
        $('.selectpickerSubReg').html("");
        var selectElement = $('.selectpickerSubReg');
        $.ajax({
            type:'get',
            url: baseUrlAction()+'/list-subjects-offered',
            data:{},
            success:function(data){
                if(jQuery.isEmptyObject(data)){
                    selectElement.append( $('<option>',{ value: '', text: 'No suggestion available' }));
                }else{
                    $.each(data, function(key,value){
                        selectElement.append($('<option>', { value: value.csoID, text: value.subj_code+" - "+value.subj_description+" - "+value.section }));
                    });
                }
                selectElement.selectpicker('refresh');
                $('#selectSubjectOfferringtoRegistrationModal').modal('show');
                $('#selectedStudentID').val($('#advisingID').val());
            }, error:function(err){
                console.log(err);
            }
        });

       // setTimeout(function(){
            $('#selectSubjectOfferringtoRegistrationModal').modal('show');
        //}, 100)

        //$('#selectedStudentID').val($('#advisingID').val());
    }else{
        Swal.fire({
            icon: 'warning',
            title: 'No selected Student',
            text: 'A student must be selected first before enrolling a subject!',
        });
    }
});
//select subject offering to enroll

//Enroll to Block button click handler
$('#enrollToBlockButton').on('click', function() {
    var test = $('#studentReg').data('id');
    if(test!=""){
        var diplomaID = $('#advisingDiplomaID').val();
        
        if(diplomaID == "" || diplomaID == null){
            Swal.fire({
                icon: 'warning',
                title: 'No selected Program',
                text: 'A student must be selected first!',
            });
            return;
        }

        $('.selectpickerSectionBlock').html("");
        var selectElement = $('.selectpickerSectionBlock');
        
        $.ajax({
            type:'get',
            url: baseUrlAction()+'/list-sections-by-diploma/'+diplomaID,
            data:{},
            success:function(data){
                    if(jQuery.isEmptyObject(data)){
                        selectElement.append($('<option>',{ value: '', text: 'No sections available' }));
                    }else{
                        $.each(data, function(key,value){
                            selectElement.append($('<option>', { value: value.section, text: value.section }));
                        });
                    }

                    selectElement.selectpicker('refresh');
                    $('#selectSectionToEnrollToBlockModal').modal('show');
                    $('#selectedAdvisingIDBlock').val($('#advisingID').val());
                }, error:function(err){
                console.log(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load sections',
                });
            }
        });
    }else{
        Swal.fire({
            icon: 'warning',
            title: 'No selected Student',
            text: 'A student must be selected first before enrolling to a block!',
        });
    }
});
//Enroll to Block button click handler

//Remove to Block button click handler
$('#removeToBlockButton').on('click', function() {
    var test = $('#studentReg').data('id');
    if(test!=""){
        var diplomaID = $('#advisingDiplomaID').val();
        
        if(diplomaID == "" || diplomaID == null){
            Swal.fire({
                icon: 'warning',
                title: 'No selected Program',
                text: 'A student must be selected first!',
            });
            return;
        }

        $('.selectpickerSectionBlockRemove').html("");
        var selectElement = $('.selectpickerSectionBlockRemove');
        
        $.ajax({
            type:'get',
            url: baseUrlAction()+'/list-sections-by-diploma/'+diplomaID,
            data:{},
            success:function(data){
                    if(jQuery.isEmptyObject(data)){
                        selectElement.append($('<option>',{ value: '', text: 'No sections available' }));
                    }else{
                        $.each(data, function(key,value){
                            selectElement.append($('<option>', { value: value.section, text: value.section }));
                        });
                    }

                    selectElement.selectpicker('refresh');
                    $('#selectSectionToRemoveBlockModal').modal('show');
                    $('#selectedAdvisingIDBlockRemove').val($('#advisingID').val());
                }, error:function(err){
                console.log(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load sections',
                });
            }
        });
    }else{
        Swal.fire({
            icon: 'warning',
            title: 'No selected Student',
            text: 'A student must be selected first before removing from a block!',
        });
    }
});
//Remove to Block button click handler

//Add New Subject offered subject in registration
$("#selectSubjectToEnrollButton").click(function(){
    $("#addOfferedSubjectToAdvisedStudForm").submit();
});

//Enroll to Block submit handler
$("#enrollToBlockSelectButton").click(function(){
    $("#enrollToBlockForm").submit();
});

$("#enrollToBlockForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#enrollToBlockSelectButton').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        enrollToBlock();
    } else {
        form.reportValidity();
        $("#enrollToBlockSelectButton").html("Enroll").fadeIn("slow");
        setTimeout(function () {
          $("#enrollToBlockForm input").removeClass('invalid-input');
        }, 2000);
    }
});

function enrollToBlock(){
    var advisingID = $('#selectedAdvisingIDBlock').val();
    var section = $('#listOfSectionsBlock').val();

    if(section == "" || section == null){
        toastr.warning("Please select a section");
        $("#enrollToBlockSelectButton").html("Enroll").fadeIn("slow");
        return;
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/enroll-to-block',
        data:{
            advisingID: advisingID,
            section: section
        },
        success:function(res){
            $("#enrollToBlockSelectButton").html("Enroll").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                $('#student-enrolled-curriculum-subject-offering-table').hide();
                
                // Destroy the existing DataTable instance
                if ($.fn.DataTable.isDataTable('#student-enrolled-curriculum-subject-offering-table')) {
                    $('#student-enrolled-curriculum-subject-offering-table').DataTable().destroy();

                    setTimeout(function(){
                        //datatable for student enrolled subjects===================================================
                       var tableStudentEnrolledSubjects_advising = $('#student-enrolled-curriculum-subject-offering-table').DataTable({
                           responsive: true,
                           processing: true,
                           serverSide: true,
                           ajax: baseUrlAction()+'/studentenrolledsubjets/registration/'+advisingID,
                           columnDefs: studentStudentEnrolledSubjects_colDefs,
                           order: [[3, 'desc']],
                           columns: studentStudentEnrolledSubjects_cols,
                           footerCallback: function(row, data, start, end, display) {
                               var api = this.api();

                               // Calculate total units
                               var totalUnits = api
                                   .column(2) // column index of 'units'
                                   .data()
                                   .reduce(function(a, b) {
                                       return parseFloat(a) + parseFloat(b);
                                   }, 0);

                               // Append the total units row to the table footer
                               $('#totalUnits').html("Total Units: "+totalUnits);
                           }
                       });
                       $('#student-enrolled-curriculum-subject-offering-table').fadeIn();
                       //datatable for student enrolled subjects===================================================
                       $('.modal-header .close').trigger('click');
                   }, 100)
                }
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
            toastr.error(ERR);
            $("#enrollToBlockSelectButton").html("Enroll").fadeIn("slow");
        }
    });
}
//Enroll to Block submit handler

//Remove to Block submit handler
$("#removeFromBlockSelectButton").click(function(){
    $("#removeFromBlockForm").submit();
});

$("#removeFromBlockForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#removeFromBlockSelectButton').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        removeFromBlock();
    } else {
        form.reportValidity();
        $("#removeFromBlockSelectButton").html("Remove").fadeIn("slow");
        setTimeout(function () {
          $("#removeFromBlockForm input").removeClass('invalid-input');
        }, 2000);
    }
});

function removeFromBlock(){
    var advisingID = $('#selectedAdvisingIDBlockRemove').val();
    var section = $('#listOfSectionsBlockRemove').val();

    if(section == "" || section == null){
        toastr.warning("Please select a section");
        $("#removeFromBlockSelectButton").html("Remove").fadeIn("slow");
        return;
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/remove-from-block',
        data:{
            advisingID: advisingID,
            section: section
        },
        success:function(res){
            $("#removeFromBlockSelectButton").html("Remove").fadeIn("slow");
            if( res.status == "success" ){
                toastr.success(res.message);
                $('#student-enrolled-curriculum-subject-offering-table').hide();
                
                // Destroy the existing DataTable instance
                if ($.fn.DataTable.isDataTable('#student-enrolled-curriculum-subject-offering-table')) {
                    $('#student-enrolled-curriculum-subject-offering-table').DataTable().destroy();

                    setTimeout(function(){
                        //datatable for student enrolled subjects===================================================
                       var tableStudentEnrolledSubjects_advising = $('#student-enrolled-curriculum-subject-offering-table').DataTable({
                           responsive: true,
                           processing: true,
                           serverSide: true,
                           ajax: baseUrlAction()+'/studentenrolledsubjets/registration/'+advisingID,
                           columnDefs: studentStudentEnrolledSubjects_colDefs,
                           order: [[3, 'desc']],
                           columns: studentStudentEnrolledSubjects_cols,
                           footerCallback: function(row, data, start, end, display) {
                               var api = this.api();

                               // Calculate total units
                               var totalUnits = api
                                   .column(2) // column index of 'units'
                                   .data()
                                   .reduce(function(a, b) {
                                       return parseFloat(a) + parseFloat(b);
                                   }, 0);

                               // Append the total units row to the table footer
                               $('#totalUnits').html("Total Units: "+totalUnits);
                           }
                       });
                       $('#student-enrolled-curriculum-subject-offering-table').fadeIn();
                       //datatable for student enrolled subjects===================================================
                       $('.modal-header .close').trigger('click');
                   }, 100)
                }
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
            toastr.error(ERR);
            $("#removeFromBlockSelectButton").html("Remove").fadeIn("slow");
        }
    });
}
//Remove to Block submit handler

$("#addOfferedSubjectToAdvisedStudForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#selectSubjectToEnrollButton').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        selectSubjectToEnrollButton();
    } else {
        form.reportValidity();

        $("#selectSubjectToEnrollButton").html("Submit").fadeIn("slow");
        setTimeout(function () {
          $("#addOfferedSubjectToAdvisedStudForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function selectSubjectToEnrollButton(){

    var row="";
    var advisingID = $('#selectedStudentID').val();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/enroll-new-offered-subject-details',
        data:{
            advisingID: advisingID,
            subjectOfferingID: $('#listOfSubjectsOfferedReg').val(),
            grade: 0,
            status: 0
        },
        success:function(res){
            $("#selectSubjectToEnrollButton").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addOfferedSubjectToAdvisedStudForm input[type='text']").val("");
                $('#student-enrolled-curriculum-subject-offering-table').hide();
                toastr.success(res.message);
                 // Destroy the existing DataTable instance
                 if ($.fn.DataTable.isDataTable('#student-enrolled-curriculum-subject-offering-table')) {
                    $('#student-enrolled-curriculum-subject-offering-table').DataTable().destroy();

                    setTimeout(function(){
                        //datatable for student enrolled subjects===================================================
                       var tableStudentEnrolledSubjects_advising = $('#student-enrolled-curriculum-subject-offering-table').DataTable({
                           responsive: true,
                           processing: true,
                           serverSide: true,
                           ajax: baseUrlAction()+'/studentenrolledsubjets/registration/'+advisingID,
                           columnDefs: studentStudentEnrolledSubjects_colDefs,
                           order: [[3, 'desc']],
                           columns: studentStudentEnrolledSubjects_cols,
                           footerCallback: function(row, data, start, end, display) {
                               var api = this.api();

                               // Calculate total units
                               var totalUnits = api
                                   .column(2) // column index of 'units'
                                   .data()
                                   .reduce(function(a, b) {
                                       return parseFloat(a) + parseFloat(b);
                                   }, 0);

                               // Append the total units row to the table footer
                               $('#totalUnits').html("Total Units: "+totalUnits);
                           }
                       });
                       $('#student-enrolled-curriculum-subject-offering-table').fadeIn();
                       //datatable for student enrolled subjects===================================================
                       $('.modal-header .close').trigger('click');
                   }, 100)
                }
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
            $("#selectSubjectToEnrollButton").html("Submit").fadeIn("slow");
        }
    });
}

//Add New Subject offered subject in registration

//Add New Subject
$("#addNewSubject").click(function(){
    $("#addSubjectForm").submit();
});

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
    // Get the values of lec_units and lab_units
    var lecUnits = parseFloat($('#lec_units').val()) || 0;
    var labUnits = parseFloat($('#lab_units').val()) || 0;

    // Calculate the total units
    var totalUnits = lecUnits + labUnits;

    // Get selected prerequisites
    var prerequisites = $('#prerequisites').val() || [];

    // Get custom prerequisite text
    var customPrerequisite = $('#custom_prerequisite').val() || null;

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-subject-details',
        data:{
            subj_code: $('#subj_code').val(),
            subj_description: $('#subj_description').val(),
            lec_units: lecUnits,
            lab_units: labUnits,
            units: totalUnits, // Add the total units
            credit: $('#credit').val(),
            prerequisites: prerequisites,
            custom_prerequisite: customPrerequisite,
            status: 1
        },
        success:function(res){
            $("#addNewSubject").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addSubjectForm input[type='text']").val("");
                $("#addSubjectForm input[type='number']").val("");
                $('#prerequisites').val(null).trigger('change');
                $('#custom_prerequisite').val("");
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

// Load prerequisites on modal show
$(document).on('show.bs.modal', '#addSubjectModal', function() {
    loadPrerequisiteSubjects('#prerequisites');
});

$(document).on('hidden.bs.modal', '#addSubjectModal, #editSubjectModal', function() {
    destroyPrerequisiteSelect2('#prerequisites');
    destroyPrerequisiteSelect2('#edit_prerequisites');
});

function destroyPrerequisiteSelect2(selectSelector) {
    var $select = $(selectSelector);
    if ($select.length && $select.hasClass('select2-hidden-accessible')) {
        $select.select2('destroy');
    }
}

function getPrerequisiteDropdownParent(selectSelector) {
    var $modal = $(selectSelector).closest('.modal');
    return $modal.length ? $modal : $(document.body);
}

function initPrerequisiteSelect2(selectSelector) {
    var $select = $(selectSelector);
    if (!$select.length || typeof $.fn.select2 !== 'function') {
        return;
    }

    destroyPrerequisiteSelect2(selectSelector);

    $select.select2({
        placeholder: 'Search and select prerequisites...',
        allowClear: true,
        width: '100%',
        closeOnSelect: false,
        dropdownParent: getPrerequisiteDropdownParent(selectSelector)
    });
}

function loadPrerequisiteSubjects(selectSelector, selectedIds = [], excludeId = null){
    var prerequisitesSelect = $(selectSelector);
    destroyPrerequisiteSelect2(selectSelector);
    prerequisitesSelect.empty();

    var url = baseUrlAction() + '/list-subjects';
    if (excludeId) {
        url += '?exclude=' + encodeURIComponent(excludeId);
    }

    $.ajax({
        type:'get',
        url: url,
        success:function(res){
            if(!res || res.length === 0){
                prerequisitesSelect.append('<option value="" disabled>No subjects available</option>');
            } else {
                $.each(res, function(key, subject){
                    var code = subject.subj_code || subject.code || '';
                    var desc = subject.subj_description || subject.description || '';
                    prerequisitesSelect.append('<option value="' + subject.id + '">' + code + ' - ' + desc + '</option>');
                });
            }

            initPrerequisiteSelect2(selectSelector);

            if (selectedIds && selectedIds.length > 0) {
                prerequisitesSelect.val(selectedIds.map(String)).trigger('change');
            }
        },
        error:function(err){
            console.log('Error loading subjects:', err);
        }
    });
}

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
            nominal_hours : $('#nominal_hours').val(),
            actual_hours : $('#actual_hours').val(),
            status: 1
        },
        success:function(res){
            $("#addNewQualification").html("Submit").fadeIn("slow");
            if( res.status == "success" ){
                $("#addQualificationForm input[type='text']").val("");
                $('#qualification-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#qualification-table','admin/qualification_list', qualification_colDefs, qualification_cols, table_qualification,1,"ASC");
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

$("#addTrainersQualificationForm").submit(function (e) {
    e.preventDefault();

    toastr.clear();
    $('#addNewTrainersQualification').prop('disabled', true).html("Processing...");
    //$('#addNewTrainersQualification').html("Processing...");
    var form = $(this)[0];


    if (form.checkValidity()) {
        addNewTrainersQualification();
    } else {
        form.reportValidity();
        $("#addNewTrainersQualification").html("Add Qualification").fadeIn("slow");

        setTimeout(function () {
            $("#addTrainersQualificationForm input").removeClass('invalid-input');
        }, 2000);

    }
    return false; // Prevent accidental re-trigger
});



function addNewTrainersQualification(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();


    $.ajax({
        type: 'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: baseUrlAction() + '/admin/add-new-trainers-qualification-details',
        data: {
            trainerID: tqid,
            qualificationID: $('#qualid_').val(),
            tq_status : 1,
            tq_type: 2, //1=taugh ("Handled Subjects") | 2=took ("Educ Background")
            date_started: $('#date_started_').val(),
            date_finished: $('#date_finished_').val(),
            date_assessment: $('#date_assessment_').val(),
            area_conducted: $('#area_conducted_').val(),
            sy: $('#sy_').val(),
            learning_delivery: $('#learning_delivery_').val()
        },
        success: function (res) {
            toastr.clear();

            if (res.status === "success") {
                $("#addTrainersQualificationForm")[0].reset();
                toastr.success(res.message);
                $('#trainerqualification-table').hide();

                setTimeout(function () {
                    reload_table('#trainerqualifications-table', 'trainerqualification/' + tqid, trainerQual_colDefs, trainerQual_cols, tableQual_trainer);

                }, 2000);
                $('#addNewTrainersQualification').prop('disabled', false).html("Add Qualification");
                $('#addTrainerQualificationModal').modal('hide'); // Use .modal('hide') instead of .trigger('click')
            }
        },
        error: function (err) {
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
            $('#addNewTrainersQualification').prop('disabled', false).html("Add Qualification");
        }
    });
}

$("#addNewTrainersQualification").click(function(){
    $("#addTrainersQualificationForm").submit();
});
//Add New Trainers Qualification

//Add New Trainers NTTC
$("#addTrainersNTTCForm").submit(function (e) {
    e.preventDefault();

    toastr.clear();
    $('#addNewTrainersNTTC').prop('disabled', true).html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewTrainersNTTC();
    } else {
        form.reportValidity();

        $('#addNewTrainersNTTC').prop('disabled', false).html('<i class="fas fa-plus"></i> Add NTTC');
        setTimeout(function () {
          $("#addTrainersNTTCForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewTrainersNTTC(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();
    var user = parts.pop();
    var owner_type = "", url_type="";

    if(user==="trainer"){
        owner_type = "Trainer";
        url_type = "trainernttc";
    }else if(user==="assessor"){
        owner_type = "Assessor";
        url_type = "assessornttc";
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-trainers-nttc-details',
        data:{
            trainer_assessor_ID: tqid,
            qualificationID: $('#qualid2_nttc').val(),
            owner_type: owner_type,
            certificate_no: $('#certification_nttc').val(),
            issued_on: $('#issued_on_nttc').val(),
            valid_until: $('#valid_until_nttc').val(),
            level: $('#level_nttc').val(),
            ta_status : 1
        },
        success:function(res){
            $('#addNewTrainersNTTC').prop('disabled', false).html('<i class="fas fa-plus"></i> Add NTTC');
            if( res.status == "success" ){
                $("#addTrainersNTTCForm input[type='text']").val("");
                $('#nttc-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table('#nttc-table',url_type+'/'+tqid, trainernttcQual_colDefs, trainernttcQual_cols, table_trainernttc);
                    $('.modal-header .close').trigger('click');
                }, 2000)
                $('#addTrainerNTTCModal').modal('hide');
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
            $('#addNewTrainersNTTC').prop('disabled', false).html('<i class="fas fa-plus"></i> Add NTTC');
            $('#addTrainerNTTCModal').modal('hide');
        }
    });
}
$("#addNewTrainersNTTC").click(function(){
    $("#addTrainersNTTCForm").submit();
});
//Add New Trainers NTTC

//Add New Trainers TMCCC Qualification
$("#addTrainersTMCQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();

    $('#addNewTrainersTMCQualification').prop('disabled', true).html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewTrainersTMCQualification();
    } else {
        form.reportValidity();

        $('#addNewTrainersTMCQualification').prop('disabled', false).html('<i class="fas fa-plus"></i> Add TMC');
        setTimeout(function () {
          $("#addTrainersTMCQualificationForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewTrainersTMCQualification(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();
    var user = parts.pop() ;
    var userType = "",userProceed="";

    if( user==="trainer" ){
        userType="Trainer" ;
        userProceed = "trainertmc";
    }else if( user==="assessor" ){
        userType="Assessor" ;
        userProceed = "assessortmc";
    }

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-trainers-TMC-qualification-details',
        data:{
            trainer_assessor_tmcID: tqid,
            certificate_no: $('#certificate_number').val(),
            level: $('#level').val(),
            issued_on: $('#issued_on').val(),
            valid_until: $('#valid_until').val(),
            owner_type: userType,
            ta_status: 1
        },
        success:function(res){

            if( res.status == "success" ){
                $("#addTrainersTMCQualificationForm input[type='text']").val("");
                $('#trainerqualification-table').hide();
                toastr.success(res.message);
                setTimeout(function(){
                    reload_table2('#tmc-table',userProceed+'/'+tqid, trainertmcQual_colDefs, trainertmcQual_cols, table_trainertmc,2,"DESC");
                    $('.modal-header .close').trigger('click');
                }, 2000)
                $('#addNewTrainersTMCQualification').prop('disabled', false).html('<i class="fas fa-plus"></i> Add TMC');
                $('#addTrainerQualificationTMCModal').modal('hide');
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
            $('#addNewTrainersTMCQualification').prop('disabled', false).html('<i class="fas fa-plus"></i> Add TMC');
            $('#addTrainerQualificationTMCModal').modal('hide');
        }

    });
}
$("#addNewTrainersTMCQualification").click(function(){
    $("#addTrainersTMCQualificationForm").submit();
});
//Add New Trainers TMCCC Qualification

//Add New Assessor Qualification
$("#addAssessorQualificationForm").submit(function (e) {
    e.preventDefault();
    toastr.clear();
    $('#addNewAssessorsQualification').html("Processing...");
    var form = $(this)[0];

    if (form.checkValidity() ) {
        addNewAssessorsQualification();
    } else {
        form.reportValidity();

        $("#addNewAssessorsQualification").html("Add").fadeIn("slow");
        setTimeout(function () {
          $("#addAssessorQualificationForm input").removeClass('invalid-input');
        }, 2000);

    }
});

function addNewAssessorsQualification(){
    var row="";
    var url = window.location.href;
    var parts = url.split('/');
    var tqid = parts.pop();

    $.ajax({
        type:'post',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url:  baseUrlAction()+'/admin/add-new-assessor-qualification-details',
        data:{
            assessorID: tqid,
            qualificationID: $('#qualid_').val(),
            aq_status : 1,
            date_accreditation: $('#date_started_').val(),
            date_expiry: $('#date_finished_').val(),
            accreditation_number: $('#accreditation_number').val()
        },
        success:function(res){
            $("#addNewAssessorsQualification").html("Add").fadeIn("slow");
            if( res.status == "success" ){
                $("#addAssessorQualificationForm input[type='text']").val("");
                $('#assessorqualifications-table').hide();
                toastr.success(res.message);

                setTimeout(function(){
                    reload_table('#assessorqualifications-table','assessorqualification/'+tqid, assessorQual_colDefs, assessorQual_cols, table_assessorQual);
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
            $("#addNewAssessorsQualification").html("Add").fadeIn("slow");
        }
    });
}
$("#addNewAssessorsQualification").click(function(){
    $("#addAssessorQualificationForm").submit();
});
//Add New Assessor Qualification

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
            date_assessment: $('#date_assessment_').val(),
            area_conducted: $('#area_conducted_').val(),
            learning_delivery: $('#learning_delivery_').val(),
            category: $('#category_').val(), ////1=Mobile Training Program | 2=Institution-based Training
            COCorComplete: $('input[name="qualification_type"]:checked').val(),
            COCdetails: $('#coc_details_').val(),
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
            scrollX: true,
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
    function saveDocumentToFile(doc, fileName) {
        const packer = new Packer();
        const mimeType =
        "application/vnd.openxmlformats-officedocument.wordprocessingml.document";
        packer.toBlob(doc).then(blob => {
        const docblob = blob.slice(0, blob.size, mimeType);
        saveAs(docblob, fileName);
        });
    }
    $("#downloadTORDiploma").click(function () {
        Swal.fire({
            title: "Are you sure want to download this Transcript ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed to downloading !"
        }).then(function(result) {
            /* if (result.value) {

                //var $printableDiv = $('.pageTOR').clone();

                $('.card-title').hide();
                $('.subheader').hide();
                $('.dropdown-inline').hide();
                $('#kt_subheader').hide();
                $('.topbar').hide();

                var $pprintableDiv2 = $('.pageTORR').clone();

                $('body').css({"margin-top":"-40px", "padding-left": "10px", "padding-right": "20px","margin-left": "-10px","font-size":"12pt"});
                // Trigger the print window
                $('.info').css({"font-size":"12pt"});
                $('.table-responsive').css({"font-size":"12pt"});
                $('table thead tr th').css({"border":"1px solid black"});

                var printStyle = $('<style>@media print {td {background-color: #032596 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact;}}</style>');

                // Append the style to the head
                $('body').append(printStyle);

                // Apply styles using jQuery to ensure immediate visual feedback
                $('.semYearLevel').css('background-color', '#032596');


                //window.setTimeout(function() {
                    window.print();
                 // }, 100);

                // Remove the cloned div after printing
                $pprintableDiv2.remove();
                $('.card-title').show();
                $('.subheader').show();
                $('.dropdown-inline').show();
                $('#kt_subheader').show();
                $('.topbar').show();
                $('body').css({"margin-top":"0px", "padding-left": "0px", "padding-right": "0px","margin-left": "0px","font-size":"10pt"});
                $('.info').css({"font-size":"10pt"});
                $('.table-responsive').css({"font-size":"10pt"});
                $('#masker').html($pprintableDiv2);

            } */

                var url = window.location.href;
                var parts = url.split('/');
                var tqid = parts.pop();

                window.location.href =  baseUrlAction()+'/admin/export-word_2/'+tqid;
        });
    });

    $("#downloadHD").click(function () {
        Swal.fire({
            title: "Are you sure want to download this HD ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed to downloading !"
        }).then(function(result) {
            if (result.value) {
                var url = window.location.href;
                var parts = url.split('/');
                var tqid = parts.pop();

                window.location.href =  baseUrlAction()+'/admin/export-word_HD/'+tqid;
            }
        });

    });

    // DataTable for Subject Completions
    if ($('#subject-completion-table').length) {
        var subject_completion_cols = [
            {
                data: null,
                title: '#',
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'id', name: 'id', title: 'ID', visible: false },
            { data: 'studentName', name: 'studentName', title: 'Student Name' },
            { data: 'completionType', name: 'completionType', title: 'Completion Type' },
            { data: 'trainerName', name: 'trainerName', title: 'Trainer Name' },
            { data: 'subject', name: 'subject', title: 'Subject' },
            { data: 'sySem', name: 'sySem', title: 'SY & Sem' },
            { data: 'previousGrade', name: 'previousGrade', title: 'Previous Grade' },
            { data: 'compliedGrade', name: 'compliedGrade', title: 'New Grade' },
            { data: 'date', name: 'date', title: 'Date' },
            { data: 'time', name: 'time', title: 'Time' }
        ];

        var subject_completion_colDefs = [
            { targets: 0, orderable: false, searchable: false }
        ];

        var table_subject_completion = $('#subject-completion-table').DataTable({
            'processing': true,
            'serverSide': true,
            'ajax': {
                'url': baseUrlAction() + '/admin/subject-completions',
                'type': 'GET'
            },
            'columns': subject_completion_cols,
            'columnDefs': subject_completion_colDefs,
            'order': [[ 1, 'desc' ]],
            'lengthMenu': [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            'pageLength': 10,
            'language': {
                'processing': '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> '
            }
        });
    }

});
