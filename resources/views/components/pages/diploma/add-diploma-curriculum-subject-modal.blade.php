<!--begin::Modal Content-->
<div class="modal fade" id="addDiplomaCurriculumSubjectModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Curriculum Subject</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addDiplomaCurriculumSubjectForm">
                        <div class="form-group mb-8 alert-area-display"> </div>

                        <div class="form-group row">

                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Subject</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="hidden" id="diplomaCurrID" />
                                <select id="listOfSubjects" class="form-control selectpicker" data-size="5" data-live-search="true">
                                    <option value="">Select</option>

                                </select>
                                <span class="form-text text-muted">You can search student name by  <code>lastname, firstname, and middlename</code> attribute</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Subject Category</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control" id="sub_category">
                                    <option value="major">Major</option>
                                    <option value="minor">Minor</option>
                                    <option value="resultant">Resultant</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Semester</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control" id="semester">
                                    <option value="1st">1st</option>
                                    <option value="2nd">2nd</option>
                                    <option value="summer">Summer</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Year Level</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control" id="year_level">
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                    <option value="3rd Year">3rd Year</option>
                                    <option value="4th Year">4th Year</option>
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
                <button type="submit" class="btn btn-primary font-weight-bold" id="addNewDiplomaCurriculumSubject">Submit</button>
            </div>
        </div>
    </div>
</div>
