<!--begin::Modal Content-->
<div class="modal fade" id="addQualSchedEnrolleeModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content shadow-lg">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white d-flex align-items-center justify-content-between">
                <h5 class="modal-title fw-bold" id="modalTitle">
                    <i class="fas fa-user-plus me-2"></i> Add New Enrollee
                </h5>
                
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                <form id="addQualScheduleEnrolleeForm">
                    <input type="hidden" id="qualid_" class="d-none" />

                    <!-- Student Name -->
                    <div class="mb-3">
                        <label for="listOfStudents" class="form-label fw-semibold">Student Name</label>
                        <select id="listOfStudents" class="form-select w-100 selectpicker" data-size="5" data-live-search="true">
                            <option value="">Select</option>
                        </select>
                        <small class="text-muted d-block mt-1">
                            Search by <code>lastname, firstname, middlename</code>
                        </small>
                    </div>

                    <!-- Scholarship -->
                    <div class="mb-3">
                        <label for="scholarship" class="form-label fw-semibold">Scholarship</label>
                        <input type="text" class="form-control w-100" id="scholarship" placeholder="Enter scholarship details">
                    </div>
                </form>
            </div>


            <!-- Modal Footer -->
            <div class="modal-footer d-flex justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" id="addNewQualScheduleEnrollee">
                    <i class="fas fa-user-plus"></i> Enroll
                </button>
            </div>
        </div>
    </div>
</div>
