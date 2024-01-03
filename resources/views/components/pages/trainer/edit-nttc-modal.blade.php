<!--begin::Modal Content-->
<div class="modal fade" id="editTrainerNTTCModalModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit NTTC Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="editTrainersNTTCForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-xl-6  col-md-6">
                                <input type="hidden" id="equalid_nttc" />
                                <input type="hidden" id="equalid2_nttc" />
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Code</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="equal_code_nttc">
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Description</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input disabled="true" class="form-control form-control-lg form-control-solid" type="text" id="equal_description_nttc" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">NC Type</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select disabled="true" class="form-control" id="enc_type_nttc">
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
                                        <input class="form-control form-control-lg form-control-solid" type="text" id="ecertification_nttc" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-xl-6  col-md-6">
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Level</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="elevel_nttc">
                                            <option value="I">I</option>
                                            <option value="II">II</option>
                                            <option value="III">III</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Issued On</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="2015-08-19" id="eissued_on_nttc" readonly required/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Valid Until</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="2015-08-19" id="evalid_until_nttc" readonly required/>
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
                <button type="button" class="btn btn-primary font-weight-bold" id="saveChangesTrainersNTTC">Save</button>
            </div>
        </div>
    </div>
</div>
