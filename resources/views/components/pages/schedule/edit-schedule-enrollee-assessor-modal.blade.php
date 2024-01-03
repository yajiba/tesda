<!--begin::Modal Content-->
<div class="modal fade" id="editQualSchedEnrolleeAssessorModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Assessor</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="editQualScheduleEnrolleeAssessorForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                                <input type="hidden" id="equalidAsE_" />
                                <input type="hidden" id="enrollassessor_id" />
                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Assessor Name</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select id="listOfAssessore" class="form-control selectpicker" data-size="5" data-live-search="true">
                                            <option value="">Select</option>

                                        </select>
                                        <span class="form-text text-muted">You can search Assessor name by  <code>lastname, firstname, and middlename</code> attribute</span>
                                    </div>
                                </div>
                    </form>
                </div>     
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="saveQualScheduleEnrolleeAssessor">Save</button>
            </div>
        </div>
    </div>
</div>
