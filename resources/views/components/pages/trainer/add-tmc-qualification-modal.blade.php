<!--begin::Modal Content-->
<div class="modal fade" id="addTrainerQualificationTMCModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New TMC Qualification</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addTrainersTMCQualificationForm">
                        <input type="hidden" id="qualid_" />
                        <div class="form-group mb-8 alert-area-display"></div>

                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Certificate #</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="certificate_number" placeholder="Enter certificate number" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Level</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="level">
                                    <option value="I">I</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Issued On</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="issued_on" value="2019-08-19" readonly required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Valid Until</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="valid_until" value="2019-08-19" readonly required />
                            </div>
                        </div>

                        <div class="separator separator-dashed my-10"></div>
                        <div class="form-group alert-area-display"></div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="addNewTrainersTMCQualification">Add TMC</button>
            </div>
        </div>
    </div>
</div>
