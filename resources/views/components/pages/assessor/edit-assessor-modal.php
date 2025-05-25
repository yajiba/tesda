<!-- Begin::Modal -->
<div class="modal fade" id="editAssessorModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">
          <i class="fas fa-user-edit me-2"></i> Edit Assessor Details
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="ki ki-close"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <div data-scroll="true" data-height="600">
          <form class="form pt-9" id="editAssessorForm">
            <input type="hidden" id="assessorid">
            <div class="form-group mb-8 alert-area-display"></div>

            <!-- First Name -->
            <div class="form-group row">
              <label class="col-xl-3 col-lg-3 text-right col-form-label">First Name</label>
              <div class="col-lg-9 col-xl-6">
                <input type="text" class="form-control form-control-lg form-control-solid" id="efname" placeholder="Enter first name" />
              </div>
            </div>

            <!-- Middle Name -->
            <div class="form-group row">
              <label class="col-xl-3 col-lg-3 text-right col-form-label">Middle Name</label>
              <div class="col-lg-9 col-xl-6">
                <input type="text" class="form-control form-control-lg form-control-solid" id="emname" placeholder="Enter middle name" />
              </div>
            </div>

            <!-- Last Name -->
            <div class="form-group row">
              <label class="col-xl-3 col-lg-3 text-right col-form-label">Last Name</label>
              <div class="col-lg-9 col-xl-6">
                <input type="text" class="form-control form-control-lg form-control-solid" id="elname" placeholder="Enter last name" />
              </div>
            </div>

            <!-- Email -->
            <div class="form-group row">
              <label class="col-xl-3 col-lg-3 text-right col-form-label">Email Address</label>
              <div class="col-lg-9 col-xl-6">
                <input type="email" class="form-control form-control-lg form-control-solid" id="eemail" placeholder="Enter email" />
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
          <i class="fas fa-times"></i> Close
        </button>
        <button type="button" class="btn btn-success font-weight-bold" id="saveChangesAssessor">
          <i class="fas fa-save"></i> Save Changes
        </button>
      </div>

    </div>
  </div>
</div>
