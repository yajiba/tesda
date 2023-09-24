$(function() {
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