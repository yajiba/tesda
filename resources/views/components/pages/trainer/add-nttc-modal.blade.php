<!--begin::Modal Content-->
<div class="modal fade" id="addTrainerNTTCModal" tabindex="-1" role="dialog" aria-labelledby="nttcModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="nttcModalTitle">Add New NTTC</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addTrainersNTTCForm">
                        <input type="hidden" id="qualid2_nttc" />
                        <div class="form-group mb-8 alert-area-display"></div>

                        <div class="form-group row">
                            <label for="qual_code_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Code</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="qual_code_nttc">
                                    <!-- Dynamic options -->
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="qual_description_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Description</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="qual_description_nttc" disabled />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nc_type_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">NC Type</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="nc_type_nttc" disabled>
                                    <option value="NC I">NC I</option>
                                    <option value="NC II">NC II</option>
                                    <option value="NC III">NC III</option>
                                    <option value="NC IV">NC IV</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="certification_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Certification #</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="certification_nttc" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="level_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Level</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="level_nttc">
                                    <option value="I">I</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="issued_on_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Issued On</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="issued_on_nttc" value="2015-08-19" readonly required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="valid_until_nttc" class="col-xl-3 col-lg-3 text-right col-form-label">Valid Until</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="valid_until_nttc" value="2015-08-19" readonly required />
                            </div>
                        </div>

                        <div class="separator separator-dashed my-10"></div>
                        <div class="form-group alert-area-display"></div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="submit" form="addTrainersNTTCForm" class="btn btn-primary font-weight-bold" id="addNewTrainersNTTC">Add NTTC</button>
            </div>
        </div>
    </div>
</div>
