// Student Profile Form Handler
function initStudentProfileForm() {
    if ($('#student_profile_form').length) {
        // Initialize profile picture widget if available
        if (typeof KTImageInput !== 'undefined' && $('#kt_profile_avatar').length) {
            var avatar = new KTImageInput('kt_profile_avatar');
        }

        $('#student_profile_form').on('submit', function(e) {
            e.preventDefault();

            var submitBtn = $('#kt_profile_submit');
            var originalText = submitBtn.html();

            // Get photo data
            var photoData = '';
            var $photoElement = $('#profile_photo');
            if ($photoElement.length) {
                var backgroundImage = $photoElement.css('background-image');
                photoData = backgroundImage.replace(/^url\(['"](.+)['"]\)/, '$1');

                if (photoData === 'none' || photoData.includes('blank.png')) {
                    photoData = '';
                }
            }

            // Show loading state
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...').prop('disabled', true);

            $.ajax({
                url: '/student/profile/update',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    fname: $('input[name="fname"]').val(),
                    mname: $('input[name="mname"]').val(),
                    lname: $('input[name="lname"]').val(),
                    email: $('input[name="email"]').val(),
                    contact_no: $('input[name="contact_no"]').val(),
                    address: $('textarea[name="address"]').val(),
                    photo: photoData
                },
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success(response.message);
                        // Optionally reload the page to show updated data
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error('An error occurred while updating profile');
                    }
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON;
                    if (errors && errors.errors) {
                        $.each(errors.errors, function(key, value) {
                            toastr.error(value[0]);
                        });
                    } else if (errors && errors.message) {
                        toastr.error(errors.message);
                    } else {
                        toastr.error('An error occurred while updating profile');
                    }
                },
                complete: function() {
                    // Restore button state
                    submitBtn.html(originalText).prop('disabled', false);
                }
            });
        });
    }
}

// Student Password Form Handler
function initStudentPasswordForm() {
    $('#student_password_form').on('submit', function(e) {
        e.preventDefault();

        // Show loading state
        $('#student_password_submit').html('<i class="fas fa-spinner fa-spin"></i> Updating...');

        // Get form data
        var formData = $(this).serialize();

        // Send AJAX request
        $.ajax({
            url: '/student/password/update',
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Show success message
                toastr.success('Password updated successfully');

                // Reset form
                $('#student_password_form')[0].reset();

                // Reset button state
                $('#student_password_submit').html('<i class="fas fa-key"></i> Update Password');
            },
            error: function(xhr) {
                // Show error message
                var errors = xhr.responseJSON.errors;
                if (errors) {
                    Object.keys(errors).forEach(function(key) {
                        toastr.error(errors[key][0]);
                    });
                } else {
                    toastr.error('Error updating password');
                }

                // Reset button state
                $('#student_password_submit').html('<i class="fas fa-key"></i> Update Password');
            }
        });
    });
}

// Initialize all student profile functions when document is ready
$(document).ready(function() {
    // Initialize forms
    initStudentProfileForm();
    initStudentPasswordForm();
});
