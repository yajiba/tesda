<!-- Begin::Modal -->
<div class="modal fade" id="endQualificationPasswordModal" tabindex="-1" role="dialog" aria-labelledby="endQualModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="endQualModalTitle">
                    <i class="fas fa-lock mr-2"></i> Confirm Password
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form class="form" id="endQualificationPasswordForm">
                    <input type="hidden" id="endQualTrainerQualID" />
                    <input type="hidden" id="endQualStatus" />
                    <div class="form-group mb-4 alert-area-end-qual-password"></div>

                    <div class="alert alert-warning alert-sm" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>End Qualification Schedule</strong>
                        <p class="mb-0 mt-2">Please enter your password to confirm this action.</p>
                    </div>

                    <!-- Password Input -->
                    <div class="form-group mb-5">
                        <label for="endQualPassword" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control form-control-solid" id="endQualPassword" placeholder="Enter your password" required autocomplete="current-password" />
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="submit" form="endQualificationPasswordForm" class="btn btn-danger font-weight-bold btn-sm" id="verifyEndQualPasswordBtn">
                    <i class="fas fa-lock"></i> Verify & End
                </button>
            </div>
        </div>
    </div>
</div>

