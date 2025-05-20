<!-- Begin::Modal -->
<div class="modal fade" id="addAssessorModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title d-flex align-items-center">
                    <i class="fas fa-user-plus me-2"></i> New Assessor Details
                </h6>
              
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-3">
                <form id="addAssessorForm">
                    <input type="hidden" id="qualid">

                    <!-- First Name -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">First Name</label>
                        <input type="text" class="form-control form-control-sm" id="fname" placeholder="Enter first name">
                    </div>

                    <!-- Middle Name -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Middle Name</label>
                        <input type="text" class="form-control form-control-sm" id="mname" placeholder="Enter middle name">
                    </div>

                    <!-- Last Name -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Last Name</label>
                        <input type="text" class="form-control form-control-sm" id="lname" placeholder="Enter last name">
                    </div>

                    <!-- Email Address -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control form-control-sm" id="email" placeholder="Enter email">
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-success btn-sm" id="addNewAssessor">
                    <i class="fas fa-user-check"></i> Add
                </button>
            </div>
        </div>
    </div>
</div>
