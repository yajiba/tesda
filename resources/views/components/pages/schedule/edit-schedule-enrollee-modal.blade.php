<!-- Begin::Modal -->
<div class="modal fade" id="editQualSchedEnrolleeModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title d-flex align-items-center">
                    <i class="fas fa-user-edit me-2"></i> Edit Enrollee
                </h6>
               
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-3">
                <form id="editQualScheduleEnrolleeForm">
                    <input type="hidden" id="equalid_">

                    <!-- Student Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Student Name</label>
                        <input type="text" id="elistOfStudents" class="form-control form-control-sm" disabled>
                        <small class="text-muted">Search by <code>lastname, firstname, middlename</code></small>
                    </div>

                    <!-- Scholarship -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Scholarship</label>
                        <input type="text" id="escholarship" class="form-control form-control-sm">
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-success btn-sm" id="saveChangesQualScheduleEnrollee">
                    <i class="fas fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
