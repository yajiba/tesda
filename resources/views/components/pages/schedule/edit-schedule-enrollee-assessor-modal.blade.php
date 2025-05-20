<!-- Begin::Modal -->
<div class="modal fade" id="editQualSchedEnrolleeAssessorModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title d-flex align-items-center">
                    <i class="fas fa-user-check me-2"></i> Edit Assessor
                </h6>
                
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-3">
                <form id="editQualScheduleEnrolleeAssessorForm">
                    <input type="hidden" id="equalidAsE_">
                    <input type="hidden" id="enrollassessor_id">

                    <!-- Assessor Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Assessor Name</label>
                        <select id="listOfAssessore" class="form-select selectpicker w-100" data-size="5" data-live-search="true">
                            <option value="">Select</option>
                        </select>
                        <small class="text-muted">Search by <code>lastname, firstname, middlename</code></small>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-success btn-sm" id="saveQualScheduleEnrolleeAssessor">
                    <i class="fas fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
