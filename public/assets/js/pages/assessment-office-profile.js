"use strict";

// Assessment Office Profile Page Scripts
jQuery(document).ready(function($) {
    // Assessment Office Profile Form Handler with Photo Upload
    function initProfileForm() {
        if ($('#kt_profile_form').length) {
            // Initialize profile picture widget if available
            if (typeof KTImageInput !== 'undefined' && $('#kt_profile_avatar').length) {
                var avatar = new KTImageInput('kt_profile_avatar');
            }

            $('#kt_profile_form').on('submit', function(e) {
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
                    url: window.assessmentOfficeProfileData ? window.assessmentOfficeProfileData.updateUrl : '/assessment-office/profile/update',
                    method: 'POST',
                    data: {
                        _token: window.assessmentOfficeProfileData ? window.assessmentOfficeProfileData.csrfToken : $('meta[name="csrf-token"]').attr('content'),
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

    // Handle password form submission
    function initPasswordForm() {
        if ($('#assessment_office_password_form').length) {
            $('#assessment_office_password_form').on('submit', function(e) {
                e.preventDefault();

                var submitBtn = $('#assessment_office_password_submit');
                var originalText = submitBtn.html();

                // Show loading state
                submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...').prop('disabled', true);

                // Get form data
                var formData = {
                    _token: window.assessmentOfficeProfileData ? window.assessmentOfficeProfileData.csrfToken : $('meta[name="csrf-token"]').attr('content'),
                    current_password: $('input[name="current_password"]').val(),
                    new_password: $('input[name="password"]').val(),
                    confirm_password: $('input[name="password_confirmation"]').val()
                };

                // Send AJAX request
                $.ajax({
                    url: window.assessmentOfficeProfileData ? window.assessmentOfficeProfileData.passwordUrl : '/assessment-office/password/update',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success || response.status === 'success') {
                            // Show success message
                            toastr.success(response.message || 'Password updated successfully');

                            // Reset form
                            $('#assessment_office_password_form')[0].reset();
                        } else {
                            toastr.error(response.message || 'Error updating password');
                        }
                    },
                    error: function(xhr) {
                        // Show error message
                        var errors = xhr.responseJSON;
                        if (errors && errors.errors) {
                            Object.keys(errors.errors).forEach(function(key) {
                                toastr.error(errors.errors[key][0]);
                            });
                        } else if (errors && errors.message) {
                            toastr.error(errors.message);
                        } else {
                            toastr.error('Error updating password');
                        }
                    },
                    complete: function() {
                        // Reset button state
                        submitBtn.html(originalText).prop('disabled', false);
                    }
                });
            });
        }
    }

    // Initialize all functions
    initProfileForm();
    initPasswordForm();
});
