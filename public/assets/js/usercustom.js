function error_alert(message, type) {
    var row = "";
    row +=
        '<div class="alert alert-custom alert-notice alert-light-' +
        type +
        ' fade show mb-5" role="alert">';
    row += '<div class="alert-icon"><i class="flaticon-warning"></i></div>';
    row += '<div class="alert-text">' + message + "</div>";
    row += '<div class="alert-close">';
    row +=
        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
    row += '<span aria-hidden="true"><i class="ki ki-close"></i></span>';
    row += "</button>";
    row += "</div>";
    return row;
}
function baseUrlAction() {
    return location.protocol + "//" + location.host + "";
}
$(function () {
    $("#kt_login_forgot_cancel").click(function () {
        $("#kt_login").removeClass("login-forgot-on");
        $("#kt_login").addClass(" login-signin-on");
    });
    function resetPasswordForm() {
        var row = "";
        var newpass = $("#password").val();
        var confirm = $("#confirm-password").val();
        if (newpass !== confirm) {
            ERR = "<li>Password did not match!</li>";
            row += error_alert(ERR, "warning");
            $(".alert-area-display").html(row).fadeIn("slow");
            $("#resetPasswordBtn").html("Submit").fadeIn("slow");
        } else {
            $.ajax({
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                url: baseUrlAction() + "/profile/update-password",
                data: {
                    token: $("#token").val(),
                    password: $("#password").val(),
                    password_confirmation: confirm,
                },
                success: function (resp) {
                    console.log(resp);
                    if (resp.status == "success") {
                        row += error_alert(resp.message, "success");
                        $("#resetPasswordBtn").html("Submit").fadeIn("slow");
                        $(".alert-area-display").html(row).fadeIn("slow");
                    }
                    setTimeout(function () {
                        window.location.href = baseUrlAction() + "/login";
                    }, 2000);
                },
                error: function (err) {
                    $("#resetPasswordBtn").html("Submit").fadeIn("slow");
                    console.log(err);
                    ERR = "";
                    if (err.responseJSON.errors) {
                        var error = err.responseJSON.errors;
                        var error_array = Object.keys(error).map((key) => [
                            key,
                            error[key],
                        ]);

                        for (var a = 0; a < error_array.length; a++) {
                            ERR += "<li>" + error_array[a][1] + "</li>";
                        }
                    } else {
                        ERR += "<li>" + err.responseJSON.message + "</li>";
                    }

                    row += error_alert(ERR, "warning");
                    $(".alert-area-display").html(row).fadeIn("slow");
                    $("#updateProfile").html("Update").fadeIn("slow");
                },
            });
        }
    }

    $("#reset-password-form").submit(function (e) {
        e.preventDefault();
        $("#resetPasswordBtn").html("Submitting...");

        if ($(this)[0].checkValidity()) {
            resetPasswordForm();
        } else {
            $(this)[0].reportValidity();
            $("#resetPasswordBtn").html("Submit");
        }
    });
    function forgotPasswordRequest() {
        var row = "";

        $.ajax({
            type: "POST",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            url: baseUrlAction() + "/profile/request-password",
            data: {
                email: $("#email").val(),
            },
            success: function (resp) {
                console.log(resp);
                if (resp.status == "success") {
                    $("#email").val(""),
                    row += error_alert(resp.message, "success");
                    $("#kt_login_forgot_submit").html("Submit").fadeIn("slow");
                    $(".alert-area-display").html(row).fadeIn("slow");
                }
                setTimeout(function(){
                    $(".alert-area-display").fadeOut('slow'); 
                }, 3000)
            },
            error: function (err) {
                $("#kt_login_forgot_submit").html("Submit").fadeIn("slow");
                console.log(err);
                ERR = "";
                if (err.responseJSON.errors) {
                    var error = err.responseJSON.errors;
                    var error_array = Object.keys(error).map((key) => [
                        key,
                        error[key],
                    ]);

                    for (var a = 0; a < error_array.length; a++) {
                        ERR += "<li>" + error_array[a][1] + "</li>";
                    }
                } else {
                    ERR += "<li>" + err.responseJSON.message + "</li>";
                }

                row += error_alert(ERR, "warning");
                $(".alert-area-display").html(row).fadeIn("slow");
                $("#updateProfile").html("Update").fadeIn("slow");
            },
        });
    }

    $("#forgot_password_form").submit(function (e) {
        e.preventDefault();
        $("#kt_login_forgot_submit").html("Submitting...");

        if ($(this)[0].checkValidity()) {
            forgotPasswordRequest();
        } else {
            $(this)[0].reportValidity();
            $("#kt_login_forgot_submit").html("Submit");
        }
    });
});
