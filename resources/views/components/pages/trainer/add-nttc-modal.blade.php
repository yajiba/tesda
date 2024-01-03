<!--begin::Modal Content-->
<div class="modal fade" id="addTrainerNTTCModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New NTTC</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addTrainersNTTCForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-xl-6  col-md-6">
                                <input type="hidden" id="qualid2_nttc" />
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Code</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="qual_code_nttc">
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Description</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input disabled="true" class="form-control form-control-lg form-control-solid" type="text" id="qual_description_nttc" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">NC Type</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select disabled="true" class="form-control" id="nc_type_nttc">
                                            <option value="NC I">NC I</option>
                                            <option value="NC II">NC II</option>
                                            <option value="NC III">NC III</option>
                                            <option value="NC IV">NC IV</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Certification #</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg form-control-solid" type="text" id="certification_nttc" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-xl-6  col-md-6">
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Level</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="level_nttc">
                                            <option value="I">I</option>
                                            <option value="II">II</option>
                                            <option value="III">III</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Issued On</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="2015-08-19" id="issued_on_nttc" readonly required/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Valid Until</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="2015-08-19" id="valid_until_nttc" readonly required/>
                                    </div>   
                                </div>
                               
                                <div class="separator separator-dashed my-10"></div>
                                <div class="form-group  alert-area-display"></div>
                            </div>
                        </div>
                    </form>
                </div>     
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="addNewTrainersNTTC">Add</button>
            </div>
        </div>
    </div>
</div>
