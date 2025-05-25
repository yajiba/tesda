<!-- Begin::Modal -->
<div class="modal fade" id="editTrainerNTTCModalModal" tabindex="-1" role="dialog" aria-labelledby="nttcEditModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
      <div class="modal-content">
        
        <!-- Modal Header -->
        <div class="modal-header">
          <h5 class="modal-title" id="nttcEditModalTitle">Edit NTTC Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>
        
        <!-- Modal Body -->
        <div class="modal-body">
          <div data-scroll="true" data-height="600">
            <form class="form pt-9" id="editTrainersNTTCForm">
              <input type="hidden" id="equalid_nttc" />
              <input type="hidden" id="equalid2_nttc" />
              <div class="form-group mb-8 alert-area-display"></div>
              
              <!-- Code -->
              <div class="form-group row">
                <label for="equal_code_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Code</label>
                <div class="col-lg-9 col-xl-6">
                  <select class="form-control form-control-lg form-control-solid" id="equal_code_nttc">
                    <!-- Dynamic options -->
                  </select>
                </div>
              </div>
              
              <!-- Description -->
              <div class="form-group row">
                <label for="equal_description_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Description</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="equal_description_nttc" disabled />
                </div>
              </div>
              
              <!-- NC Type -->
              <div class="form-group row">
                <label for="enc_type_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">NC Type</label>
                <div class="col-lg-9 col-xl-6">
                  <select class="form-control form-control-lg form-control-solid" id="enc_type_nttc" disabled>
                    <option value="NC I">NC I</option>
                    <option value="NC II">NC II</option>
                    <option value="NC III">NC III</option>
                    <option value="NC IV">NC IV</option>
                  </select>
                </div>
              </div>
              
              <!-- Certification Number -->
              <div class="form-group row">
                <label for="ecertification_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Certification #</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="ecertification_nttc" />
                </div>
              </div>
              
              <!-- Level -->
              <div class="form-group row">
                <label for="elevel_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Level</label>
                <div class="col-lg-9 col-xl-6">
                  <select class="form-control form-control-lg form-control-solid" id="elevel_nttc">
                    <option value="I">I</option>
                    <option value="II">II</option>
                    <option value="III">III</option>
                  </select>
                </div>
              </div>
              
              <!-- Issued On -->
              <div class="form-group row">
                <label for="eissued_on_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Issued On</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="eissued_on_nttc" value="2015-08-19" readonly required />
                </div>
              </div>
              
              <!-- Valid Until -->
              <div class="form-group row">
                <label for="evalid_until_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Valid Until</label>
                <div class="col-lg-9 col-xl-6">
                  <input type="text" class="form-control form-control-lg form-control-solid" id="evalid_until_nttc" value="2015-08-19" readonly required />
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
          <button type="submit" form="editTrainersNTTCForm" class="btn btn-primary font-weight-bold" id="saveChangesTrainersNTTC">Save Changes</button>
        </div>
        
      </div>
    </div>
  </div>
  