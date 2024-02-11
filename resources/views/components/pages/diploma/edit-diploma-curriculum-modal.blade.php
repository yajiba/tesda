<!--begin::Modal Content-->
<div class="modal fade" id="editDiplomaCurriculumModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Curriculum Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="editDiplomaCurriculumForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Diploma Name</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="hidden" id="diplomaCur_id"  />
                                <input class="form-control form-control-lg form-control-solid" type="text" id="ename" disabled="true" placeholder="Diploma in.." />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Date Approved</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg " type="text" value="<?php echo date('Y-m-d'); ?>" id="edate_finished_" readonly required/>
                            </div>   
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">SY Implemented</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control" id="esy_">
                                    
                                </select>
                            </div> 
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">PQF Level</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control" id="epqfz_level">
                                    <option value="Level I">Level I</option>
                                    <option value="Level II">Level II</option>
                                    <option value="Level III">Level III</option>
                                    <option value="Level IV">Level IV</option>
                                    <option value="Level V">Level V</option>
                                </select>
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
                <button type="submit" class="btn btn-primary font-weight-bold" id="saveChangesDiplomaCurriculum">Save</button>
            </div>
        </div>
    </div>
</div>
