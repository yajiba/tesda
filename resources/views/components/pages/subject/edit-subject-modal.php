<!--begin::Modal Content-->
<div class="modal fade" id="editSubjectModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Subject Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="editSubjectForm">
                        <input type="hidden" id="subjid" />
                        <div class="form-group mb-8 alert-area-display"> </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Subject Code</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text" id="esubj_code" placeholder="Ex. ITC 100" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Subject Description</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text" id="esubj_description" placeholder="Introduction to.." />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Lecture Units</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control" type="number" value="3" id="elec_units"/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Laboratory Units</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control" type="number" value="3" id="elab_units"/>
                            </div>
                        </div>
                        <div class="form-group row justify-content-center">
                            <div class="col-xl-2 col-md-3">
                                <label class="d-block col-form-label text-center mb-2">Credit</label>
                                <input class="form-control" type="number" value="0" id="ecredit"/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Prerequisites</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg" id="edit_prerequisites" multiple>
                                </select>
                                <small class="form-text text-muted mt-2">Select multiple prerequisites from the list above</small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Custom Prerequisites</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg" type="text" id="edit_custom_prerequisite" placeholder="Enter custom prerequisite text (Optional)" />
                                <small class="form-text text-muted mt-2">Add any additional prerequisite information not in the list</small>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <div class="form-group  alert-area-display"></div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="saveChangesSubject">Save</button>
            </div>
        </div>
    </div>
</div>
