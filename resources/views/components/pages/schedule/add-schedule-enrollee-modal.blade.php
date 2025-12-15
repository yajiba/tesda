<!-- Begin::Modal -->
<div class="modal fade" id="addQualSchedEnrolleeModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
      <div class="modal-content shadow-lg">

        <!-- Modal Header -->
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="modalTitle">
            <i class="fas fa-user-plus me-2"></i> Add Enrollee
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i class="ki ki-close"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
          <div data-scroll="true" data-height="400">
            <form class="form pt-5" id="addQualScheduleEnrolleeForm">
              <input type="hidden" id="qualid_" class="d-none" />

              <div class="form-group mb-8 alert-area-display"></div>

              <!-- Student Name -->
              <div class="form-group row">
                <label for="listOfStudents" class="col-xl-3 col-lg-3 text-right col-form-label">Student Name</label>
                <div class="col-lg-9 col-xl-6">
                  <select id="listOfStudents" class="form-control form-control-lg form-control-solid selectpicker" data-size="5" data-live-search="true" style="background-color: #f3f6f9 !important;">
                    <option value="">Select</option>
                  </select>
                  <small class="text-muted mt-1 d-block">
                    Search by <code>lastname, firstname, middlename</code>
                  </small>
                </div>
              </div>

              <!-- Scholarship -->
              <div class="form-group row">
                <label for="scholarship" class="col-xl-3 col-lg-3 text-right col-form-label">Scholarship</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="scholarship" placeholder="Enter scholarship details" />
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
          <button type="button" class="btn btn-primary font-weight-bold" id="addNewQualScheduleEnrollee">
            <i class="fas fa-user-plus"></i> Enroll
          </button>
        </div>
      </div>
    </div>
  </div>
