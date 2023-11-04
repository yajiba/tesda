<!--begin::Modal Content-->
<div class="modal fade" id="addQualSchedEnrolleeModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Enrollee</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addQualScheduleEnrolleeForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        
                                <input type="hidden" id="qualid_" />
                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Student Name</label>
                                    <div class="col-lg-9 col-md-9 col-sm-12">
                                        <select id="listOfStudents" class="form-control selectpicker" data-size="5" data-live-search="true">
                                            <option value="">Select</option>

                                        </select>
                                        <span class="form-text text-muted">You can search student name by  <code>lastname, firstname, and middlename</code> attribute</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Scholarship</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="" id="scholarship" />
                                    </div>
                                </div>
                       
                    </form>
                </div>     
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="addNewQualScheduleEnrollee">Enroll</button>
            </div>
        </div>
    </div>
</div>
