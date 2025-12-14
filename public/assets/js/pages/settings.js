"use strict";

// App Settings Page Scripts
jQuery(document).ready(function($) {
    console.log('Settings.js loaded successfully');

    // Update debug info
    $('#jquery-status').text('✓ Yes');
    $('#form-status').text($('#settings-form').length > 0 ? '✓ Yes' : '✗ No');
    $('#script-status').text('✓ Yes');
    // $('#debug-info').show(); // Uncomment to show debug info

    // Logo upload handler
    var KTImageInput = function() {
        var initImageInput = function() {
            // Check if element exists
            if (!$('#kt_logo_upload').length) {
                console.warn('Logo upload element not found');
                return;
            }

            console.log('Initializing logo upload handler');

            // Simple image preview without KTImageInput dependency
            var $imageWrapper = $('#kt_logo_upload .image-input-wrapper');

            // Handle logo file change
            $('#logo_upload').on('change', function(e) {
                var file = e.target.files[0];
                if (file) {
                    // Validate file size (1MB limit for better performance)
                    if (file.size > 1048576) {
                        var sizeInMB = (file.size / 1048576).toFixed(2);
                        toastr.error('File size (' + sizeInMB + 'MB) exceeds 1MB limit. Please use a smaller image.', 'Error', {
                            closeButton: true,
                            progressBar: true,
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                        $(this).val(''); // Clear the input
                        return;
                    }

                    // Validate file type
                    var validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                    if (!validTypes.includes(file.type)) {
                        toastr.error('Only JPG, JPEG, and PNG files are allowed', 'Error', {
                            closeButton: true,
                            progressBar: true,
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                        $(this).val(''); // Clear the input
                        return;
                    }

                    // Read and convert to base64
                    var reader = new FileReader();
                    reader.onload = function(event) {
                        var base64 = event.target.result.split(',')[1];
                        $('#app_logo_base64').val(base64);

                        // Update preview image
                        if ($imageWrapper.length) {
                            $imageWrapper.css('background-image', 'url(' + event.target.result + ')');
                        }

                        toastr.success('Logo uploaded successfully. Click "Save Settings" to apply changes.', 'Success', {
                            closeButton: true,
                            progressBar: true,
                            positionClass: 'toast-top-right',
                            timeOut: 3000
                        });
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Handle remove button
            $('#kt_logo_upload').find('[data-action="remove"]').on('click', function() {
                $('#logo_upload').val('');
                $('#app_logo_base64').val('');
                if ($imageWrapper.length) {
                    $imageWrapper.css('background-image', 'url(' + window.location.origin + '/assets/media/users/blank.png)');
                }
                toastr.info('Logo removed. Click "Save Settings" to apply changes.', 'Info', {
                    closeButton: true,
                    progressBar: true,
                    positionClass: 'toast-top-right',
                    timeOut: 2000
                });
            });

            // Handle cancel button
            $('#kt_logo_upload').find('[data-action="cancel"]').on('click', function() {
                $('#logo_upload').val('');
                toastr.info('Upload cancelled', 'Info', {
                    closeButton: true,
                    progressBar: true,
                    positionClass: 'toast-top-right',
                    timeOut: 2000
                });
            });
        };

        return {
            init: function() {
                try {
                    initImageInput();
                } catch (error) {
                    console.error('Error initializing image input:', error);
                }
            }
        };
    }();

    // Settings Form Handler
    function initSettingsForm() {
        var form = $('#settings-form');

        if (form.length === 0) {
            console.error('Settings form not found!');
            return;
        }

        console.log('Attaching submit handler to settings form');

        form.on('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Form submit prevented - using AJAX');

            var formData = $(this).serialize();
            var submitBtn = $(this).find('button[type="submit"]');

            console.log('Form data:', formData);
            console.log('Update URL:', window.settingsData.updateUrl);

            // Disable submit button
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...');

            $.ajax({
                url: window.settingsData.updateUrl,
                type: 'POST',
                data: formData,
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': window.settingsData.csrfToken
                },
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success(response.message, 'Success', {
                            closeButton: true,
                            progressBar: true,
                            positionClass: 'toast-top-right',
                            timeOut: 2000
                        });

                        // Reload page after 1.5 seconds to show updated logo
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error(response.message || 'Failed to update settings', 'Error', {
                            closeButton: true,
                            progressBar: true,
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                        submitBtn.prop('disabled', false);
                        submitBtn.html('<i class="fas fa-save"></i> Save Settings');
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'Failed to update settings';

                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            // Handle validation errors
                            var errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors).flat().join('<br>');
                        }
                    }

                    toastr.error(errorMessage, 'Error', {
                        closeButton: true,
                        progressBar: true,
                        positionClass: 'toast-top-right',
                        timeOut: 5000,
                        escapeHtml: false
                    });

                    // Re-enable submit button
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="fas fa-save"></i> Save Settings');
                }
            });

            return false; // Prevent any default form submission
        });

        // Handle reset button
        $('#settings-form button[type="reset"]').on('click', function() {
            toastr.info('Form reset to original values', 'Info', {
                closeButton: true,
                progressBar: true,
                positionClass: 'toast-top-right',
                timeOut: 2000
            });
        });
    }

    // Initialize all functions
    console.log('Initializing KTImageInput...');
    KTImageInput.init();

    console.log('Initializing Settings Form...');
    initSettingsForm();

    console.log('Settings page initialization complete');
});
