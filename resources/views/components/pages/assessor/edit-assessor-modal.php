<!-- Begin::Modal -->
<div class="modal fade" id="editAssessorModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title d-flex align-items-center">
                    <i class="fas fa-user-edit me-2"></i> Edit Assessor Details
                </h6>
                
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-3">
                <form id="editAssessorForm">
                    <input type="hidden" id="assessorid">

                    <!-- First Name -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">First Name</label>
                        <input type="text" class="form-control form-control-sm" id="efname" placeholder="Enter first name">
                    </div>

                    <!-- Middle Name -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Middle Name</label>
                        <input type="text" class="form-control form-control-sm" id="emname" placeholder="Enter middle name">
                    </div>

                    <!-- Last Name -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Last Name</label>
                        <input type="text" class="form-control form-control-sm" id="elname" placeholder="Enter last name">
                    </div>

                    <!-- Email Address -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control form-control-sm" id="eemail" placeholder="Enter email">
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> close
                </button>
                <button type="button" class="btn btn-success btn-sm" id="saveChangesAssessor">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
