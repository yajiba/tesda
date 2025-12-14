<!-- Begin::Modal -->
<div class="modal fade" id="complyINCModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-edit mr-2"></i> Input Grade
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <!-- STEP 1: Password Verification -->
                <div id="passwordVerificationStep" class="verification-step">
                    <form class="form" id="passwordVerificationForm">
                        <input type="hidden" id="advEnrolledSubID" />
                        <div class="form-group mb-4 alert-area-password"></div>

                        <div class="alert alert-info alert-sm" role="alert">
                            <i class="fas fa-lock mr-2"></i>
                            <strong>Verify Password</strong>
                        </div>

                        <!-- Password Input -->
                        <div class="form-group mb-5">
                            <label for="verifyPassword" class="form-label">Password</label>
                            <input type="password" class="form-control form-control-solid" id="verifyPassword" placeholder="Enter your password" required />
                        </div>
                    </form>
                </div>

                <!-- STEP 2: Grade Input (Hidden until verified) -->
                <div id="gradeInputStep" class="verification-step" style="display: none;">
                    <form class="form" id="editComplyGradesForm">
                        <div class="form-group mb-4 alert-area-display"></div>

                        <div class="alert alert-success alert-sm" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>
                            <strong>Verified</strong>
                        </div>

                        <!-- Grade Input -->
                        <div class="form-group mb-5">
                            <label for="newGrade" class="form-label">
                                Grade
                            </label>
                            <input type="number" class="form-control form-control-solid" id="newGrade" placeholder="0-100" min="0" max="100" step="0.01" required />
                            <small class="form-text text-muted d-block mt-1">Enter grade between 0 and 100</small>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <!-- Step 1: Verify Button -->
                <button type="submit" form="passwordVerificationForm" class="btn btn-info font-weight-bold btn-sm" id="verifyPasswordBtn">
                    <i class="fas fa-lock"></i> Verify
                </button>
                <!-- Step 2: Back Button (Hidden) -->
                <button type="button" class="btn btn-warning font-weight-bold btn-sm" id="backToVerificationBtn" style="display: none;">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <!-- Step 2: Save Button (Hidden) -->
                <button type="submit" form="editComplyGradesForm" class="btn btn-success font-weight-bold btn-sm" id="saveComplyGradeBtn" style="display: none;">
                    <i class="fas fa-save"></i> Save
                </button>
            </div>

        </div>
    </div>
</div>
