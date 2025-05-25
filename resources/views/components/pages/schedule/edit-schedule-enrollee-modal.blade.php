<!-- Begin::Modal -->
<div class="modal fade" id="editQualSchedEnrolleeModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
    <div class="modal-content shadow-lg">

      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="modalTitle">
          <i class="fas fa-user-edit me-2"></i> Edit Enrollee
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="ki ki-close"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <div data-scroll="true" data-height="400">
          <form class="form pt-5" id="editQualScheduleEnrolleeForm">
            <input type="hidden" id="equalid_" class="d-none" />

            <div class="form-group mb-8 alert-area-display"></div>

            <!-- Student Name -->
            <div class="form-group row">
              <label for="elistOfStudents" class="col-xl-3 col-lg-3 text-right col-form-label">Student Name</label>
              <div class="col-lg-9 col-xl-6">
                <input type="text" id="elistOfStudents" class="form-control form-control-lg form-control-solid" disabled />
                <small class="text-muted mt-1 d-block">
                  Search by <code>lastname, firstname, middlename</code>
                </small>
              </div>
            </div>

            <!-- Scholarship -->
            <div class="form-group row">
              <label for="escholarship" class="col-xl-3 col-lg-3 text-right col-form-label">Scholarship</label>
              <div class="col-lg-9 col-xl-6">
                <input type="text" id="escholarship" class="form-control form-control-lg form-control-solid" placeholder="Enter scholarship details" />
              </div>
            </div>

            <div class="separator separator-dashed my-10"></div>
            <div class="form-group alert-area-display"></div>
          </form>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
          <i class="fas fa-times"></i> Cancel
        </button>
        <button type="submit" form="editQualScheduleEnrolleeForm" class="btn btn-success font-weight-bold" id="saveChangesQualScheduleEnrollee">
          <i class="fas fa-save"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>
