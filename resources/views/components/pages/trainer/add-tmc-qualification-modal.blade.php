<!-- Begin::Modal -->
<div class="modal fade" id="addTrainerQualificationTMCModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title d-flex align-items-center">
                    <i class="fas fa-certificate me-2"></i> Add New TMC Qualification
                </h6>
                
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-3">
                <form id="addTrainersTMCQualificationForm">
                    <input type="hidden" id="qualid_">

                    <!-- Certificate Number -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Certificate #</label>
                        <input type="text" class="form-control form-control-sm" id="certificate_number" placeholder="Enter certificate number">
                    </div>

                    <!-- Level -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Level</label>
                        <select class="form-control form-control-sm" id="level">
                            <option value="I">I</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                        </select>
                    </div>

                    <!-- Issued On -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Issued On</label>
                        <input type="text" class="form-control form-control-sm" id="issued_on" value="2019-08-19" readonly required>
                    </div>

                    <!-- Valid Until -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Valid Until</label>
                        <input type="text" class="form-control form-control-sm" id="valid_until" value="2019-08-19" readonly required>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-success btn-sm" id="addNewTrainersTMCQualification">
                    <i class="fas fa-plus"></i> Add Qualification
                </button>
            </div>
        </div>
    </div>
</div>
