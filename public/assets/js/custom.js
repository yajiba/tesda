jQuery(document).ready(function($) {
    var BASE_URL = 'http://127.0.0.1:8000/';

    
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
