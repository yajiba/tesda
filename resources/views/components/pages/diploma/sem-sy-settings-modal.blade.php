<!--begin::Modal Content-->
<div class="modal fade" id="setSemSyModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Setup Semester and School Year</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="setSemSYForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        
                        
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Semester</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control" id="setsem">
                                    <option value="1st">1st</option>
                                    <option value="2nd">2nd</option>
                                    <option value="summer">Summer</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">School Year</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control" id="setsy">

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
                <button type="submit" class="btn btn-primary font-weight-bold" id="selectSemSy">Set</button>
            </div>
        </div>
    </div>
</div>
