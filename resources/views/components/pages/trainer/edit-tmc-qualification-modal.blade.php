<!--begin::Modal Content-->
<div class="modal fade" id="editTrainerQualificationTMCModal" tabindex="-1" role="dialog" aria-labelledby="editTmcModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTmcModalTitle">
                    <i class="fas fa-edit me-2"></i> Edit TMC Qualification
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body">
                <div data-scroll="true" data-height="400">
                    <form class="form pt-3" id="editTrainersTMCForm">
                        <input type="hidden" id="TMCid_" />

                        <div class="form-group row mb-6">
                            <label for="certificate_number_" class="col-xl-3 col-lg-3 text-right col-form-label fw-semibold">Certificate #</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="certificate_number_" placeholder="Enter certificate number" />
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="level_" class="col-xl-3 col-lg-3 text-right col-form-label fw-semibold">Level</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="level_">
                                    <option value="I">I</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="issued_on_" class="col-xl-3 col-lg-3 text-right col-form-label fw-semibold">Issued On</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="issued_on_" value="2019-08-19" readonly required />
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="valid_until_" class="col-xl-3 col-lg-3 text-right col-form-label fw-semibold">Valid Until</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="valid_until_" value="2019-08-19" readonly required />
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-primary font-weight-bold" id="saveChangesTrainersTMC">
                    <i class="fas fa-save me-2"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
