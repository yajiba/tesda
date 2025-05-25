<!-- Begin::Modal -->
<div class="modal fade" id="editTrainerQualificationModal" tabindex="-1" role="dialog" aria-labelledby="editQualificationModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
      <div class="modal-content">
        
        <!-- Modal Header -->
        <div class="modal-header">
          <h5 class="modal-title" id="editQualificationModalTitle">Edit Qualification</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>
        
        <!-- Modal Body -->
        <div class="modal-body">
          <div data-scroll="true" data-height="600">
            <form class="form pt-9" id="editTrainerQualificationForm">
              <input type="hidden" id="equalid_" />
              <input type="hidden" id="equalid2_" />
              <input type="hidden" id="qual_type" />
              <div class="form-group mb-8 alert-area-display"></div>
              
              <!-- Code -->
              <div class="form-group row">
                <label for="equal_code_" class="col-xl-3 col-lg-3 text-right col-form-label">Code</label>
                <div class="col-lg-9 col-xl-6">
                  <select class="form-control form-control-lg form-control-solid" id="equal_code_">
                    <!-- Options populated dynamically -->
                  </select>
                </div>
              </div>
              
              <!-- Description -->
              <div class="form-group row">
                <label for="equal_description_" class="col-xl-3 col-lg-3 text-right col-form-label">Description</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="equal_description_" disabled />
                </div>
              </div>
              
              <!-- NC Type -->
              <div class="form-group row">
                <label for="enc_type_" class="col-xl-3 col-lg-3 text-right col-form-label">NC Type</label>
                <div class="col-lg-9 col-xl-6">
                  <select class="form-control form-control-lg form-control-solid" id="enc_type_" disabled>
                    <option value="NC I">NC I</option>
                    <option value="NC II">NC II</option>
                    <option value="NC III">NC III</option>
                    <option value="NC IV">NC IV</option>
                  </select>
                </div>
              </div>
              
              <!-- Area Conducted -->
              <div class="form-group row">
                <label for="earea_conducted_" class="col-xl-3 col-lg-3 text-right col-form-label">Area Conducted</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="earea_conducted_" />
                </div>
              </div>
              
              <!-- School Year -->
              <div class="form-group row">
                <label for="esy_" class="col-xl-3 col-lg-3 text-right col-form-label">School Year</label>
                <div class="col-lg-9 col-xl-6">
                  <select class="form-control form-control-lg form-control-solid" id="esy_">
                    <!-- Options populated dynamically -->
                  </select>
                </div>
              </div>
              
              <!-- Date Started -->
              <div class="form-group row">
                <label for="edate_started_" class="col-xl-3 col-lg-3 text-right col-form-label">Date Started</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="edate_started_" readonly required />
                </div>
              </div>
              
              <!-- Date Finished -->
              <div class="form-group row">
                <label for="edate_finished_" class="col-xl-3 col-lg-3 text-right col-form-label">Date Finished</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="edate_finished_" readonly required />
                </div>
              </div>
              
              <!-- Date Assessment -->
              <div class="form-group row">
                <label for="edate_assessment_" class="col-xl-3 col-lg-3 text-right col-form-label">Date Assessment</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="edate_assessment_" readonly required />
                </div>
              </div>
              
              <!-- Learning Delivery -->
              <div class="form-group row">
                <label for="elearning_delivery_" class="col-xl-3 col-lg-3 text-right col-form-label">Learning Delivery</label>
                <div class="col-lg-9 col-xl-6">
                  <select class="form-control form-control-lg form-control-solid" id="elearning_delivery_">
                    <option value="Face to Face">Face to Face</option>
                    <option value="Online">Online</option>
                    <option value="Blended">Blended</option>
                  </select>
                </div>
              </div>
              
              <div class="separator separator-dashed my-10"></div>
              <div class="form-group alert-area-display"></div>
            </form>
          </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancel</button>
          <button type="submit" form="editTrainerQualificationForm" class="btn btn-primary font-weight-bold" id="saveChangesTrainerQualification">Save Changes</button>
        </div>
        
      </div>
    </div>
  </div>
  