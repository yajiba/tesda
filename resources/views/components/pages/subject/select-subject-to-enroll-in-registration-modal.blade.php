<!--begin::Modal Content-->
<style>
    .modal-content {
        max-height: 100vh; /* Adjust the value as needed */
        overflow-y: auto;
    }
</style>
<!--begin::Modal Content-->
<!--begin::Modal Content-->
<div class="modal fade" id="selectSubjectOfferringtoRegistrationModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Subject</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form pt-9" id="addOfferedSubjectToAdvisedStudForm">
                    <div class="form-group mb-8 alert-area-display"> </div>

                    <input type="hidden" id="selectedStudentID" />
                    
                    <!-- Student Name -->
                    <div class="form-group row">
                        <label class="col-form-label text-right col-lg-3 col-sm-12">Offered Subjects</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                            <select id="listOfSubjectsOfferedReg" class="form-control selectpickerSubReg" data-size="5" data-live-search="true">
                                <option value="">Select</option>
                            </select>
                            <span class="form-text text-muted">You can search student name by  <code>lastname, firstname, and middlename</code> attribute</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="selectSubjectToEnrollButton">Select</button>
            </div>
        </div>
    </div>
</div>



